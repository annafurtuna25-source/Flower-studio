<?php

require_once __DIR__ . '/../config/database.php';

class ProductQueryRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = getConnection();
    }

    public function getProducts(array $params): array
    {
        // Validarea parametrilor de paginare
        $page = filter_var(
            $params['page'] ?? 1,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $limit = filter_var(
            $params['limit'] ?? 10,
            FILTER_VALIDATE_INT,
            ['options' => [
                'min_range' => 1,
                'max_range' => 100
            ]]
        );

        if ($page === false) {
            throw new InvalidArgumentException(
                'Parametrul page trebuie sa fie un numar intreg pozitiv.'
            );
        }

        if ($limit === false) {
            throw new InvalidArgumentException(
                'Parametrul limit trebuie sa fie intre 1 si 100.'
            );
        }

        if ($page > intdiv(PHP_INT_MAX, $limit)) {
            throw new InvalidArgumentException(
                'Numarul paginii este prea mare.'
            );
        }

        $offset = ($page - 1) * $limit;

        // Campurile permise pentru sortare
        $allowedSort = [
            'id_produs',
            'denumire',
            'pret_lei',
            'stoc',
            'data_adaugare'
        ];

        $sort = $params['sort'] ?? 'id_produs';

        if (!in_array($sort, $allowedSort, true)) {
            throw new InvalidArgumentException(
                'Campul de sortare nu este valid.'
            );
        }

        $orderValue = $params['order'] ?? 'asc';

        if (!is_string($orderValue)) {
            throw new InvalidArgumentException(
                'Parametrul order nu este valid.'
            );
        }

        $order = strtoupper($orderValue);

        if (!in_array($order, ['ASC', 'DESC'], true)) {
            throw new InvalidArgumentException(
                'Ordinea trebuie sa fie asc sau desc.'
            );
        }

        $conditions = [];
        $values = [];

        // Cautare dupa denumire sau descriere
        if (isset($params['q'])) {
            if (!is_string($params['q'])) {
                throw new InvalidArgumentException(
                    'Parametrul q trebuie sa fie text.'
                );
            }

            $q = trim($params['q']);

            if ($q !== '') {
                $conditions[] =
                    '(denumire LIKE :q1 OR descriere LIKE :q2)';

                $values['q1'] = '%' . $q . '%';
                $values['q2'] = '%' . $q . '%';
            }
        }

        // Filtrare dupa categorie
        if (isset($params['categorie'])) {
            $categorie = filter_var(
                $params['categorie'],
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($categorie === false) {
                throw new InvalidArgumentException(
                    'Categoria trebuie sa fie un ID valid.'
                );
            }

            $conditions[] = 'id_categorie = :categorie';
            $values['categorie'] = $categorie;
        }

        // Filtrare dupa culoare si ocazie
        foreach (['culoare', 'ocazie'] as $field) {
            if (isset($params[$field])) {
                if (!is_string($params[$field])) {
                    throw new InvalidArgumentException(
                        "Parametrul $field trebuie sa fie text."
                    );
                }

                if (trim($params[$field]) !== '') {
                    $conditions[] = "$field = :$field";
                    $values[$field] = trim($params[$field]);
                }
            }
        }

        // Filtrare dupa pret
        foreach (['pret_min', 'pret_max'] as $field) {
            if (isset($params[$field])) {
                if (
                    !is_numeric($params[$field]) ||
                    !is_finite((float) $params[$field]) ||
                    (float) $params[$field] < 0
                ) {
                    throw new InvalidArgumentException(
                        "Parametrul $field trebuie sa fie numeric si pozitiv sau zero."
                    );
                }

                $values[$field] = (float) $params[$field];

                $operator = $field === 'pret_min'
                    ? '>='
                    : '<=';

                $conditions[] =
                    "pret_lei $operator :$field";
            }
        }

        if (
            isset($values['pret_min'], $values['pret_max']) &&
            $values['pret_min'] > $values['pret_max']
        ) {
            throw new InvalidArgumentException(
                'Pretul minim nu poate depasi pretul maxim.'
            );
        }

        // Construirea conditiei WHERE
        $where = empty($conditions)
            ? ''
            : ' WHERE ' . implode(' AND ', $conditions);

        // Numarul total de produse filtrate
        $countSql = "SELECT COUNT(*) FROM products $where";

        $countStmt = $this->pdo->prepare($countSql);
        $countStmt->execute($values);

        $total = (int) $countStmt->fetchColumn();

        // Sortare stabila pentru paginare
        $orderBy = "$sort $order";

        if ($sort !== 'id_produs') {
            $orderBy .= ', id_produs ASC';
        }

        // Selectarea produselor pentru pagina curenta
        $sql = "SELECT * FROM products
                $where
                ORDER BY $orderBy
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);

        foreach ($values as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        $stmt->bindValue(
            ':limit',
            $limit,
            PDO::PARAM_INT
        );

        $stmt->bindValue(
            ':offset',
            $offset,
            PDO::PARAM_INT
        );

        $stmt->execute();

        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $products,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'total_pages' => (int) ceil($total / $limit)
            ]
        ];
    }
}
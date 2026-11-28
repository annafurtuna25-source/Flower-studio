<?php

class ProdusRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Afisarea tuturor produselor
    public function findAll(): array
    {
        $sql = "SELECT * FROM products ORDER BY id_produs";

        return $this->pdo
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Afisarea unui produs dupa ID
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM products
                WHERE id_produs = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $produs = $stmt->fetch(PDO::FETCH_ASSOC);

        return $produs ?: null;
    }

    // Adaugarea unui produs
    public function create(array $data): array
    {
        $sql = "INSERT INTO products (
                    id_categorie,
                    id_ambalaj,
                    id_panglica,
                    denumire,
                    descriere,
                    pret_lei,
                    imagine,
                    culoare,
                    ocazie,
                    stoc,
                    recomandat,
                    activ
                ) VALUES (
                    :id_categorie,
                    :id_ambalaj,
                    :id_panglica,
                    :denumire,
                    :descriere,
                    :pret_lei,
                    :imagine,
                    :culoare,
                    :ocazie,
                    :stoc,
                    :recomandat,
                    :activ
                )";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        $id = (int) $this->pdo->lastInsertId();

        return $this->findById($id);
    }

    // Modificarea unui produs
    public function update(int $id, array $data): ?array
    {
        $sql = "UPDATE products SET
                    id_categorie = :id_categorie,
                    id_ambalaj = :id_ambalaj,
                    id_panglica = :id_panglica,
                    denumire = :denumire,
                    descriere = :descriere,
                    pret_lei = :pret_lei,
                    imagine = :imagine,
                    culoare = :culoare,
                    ocazie = :ocazie,
                    stoc = :stoc,
                    recomandat = :recomandat,
                    activ = :activ
                WHERE id_produs = :id";

        $data['id'] = $id;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        return $this->findById($id);
    }

    // Stergerea unui produs
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM products
                WHERE id_produs = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
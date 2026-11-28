
<?php

require_once __DIR__ . '/../config/database.php';

class CrudRepository
{
    private PDO $pdo;
    private string $table;
    private string $primary;
    private array $fields;
    private array $hidden;

    public function __construct(array $config)
    {
        $this->pdo = getConnection();
        $this->table = $config['table'];
        $this->primary = $config['primary'];
        $this->fields = $config['fields'];
        $this->hidden = $config['hidden'] ?? [];
    }

    // Ascunderea campurilor sensibile
    private function sanitize(array $row): array
    {
        foreach ($this->hidden as $field) {
            unset($row[$field]);
        }

        return $row;
    }

    // Selectarea campurilor permise
    private function filterData(array $data): array
    {
        return array_intersect_key(
            $data,
            array_flip($this->fields)
        );
    }

    // READ - Lista tuturor inregistrarilor
    public function findAll(): array
    {
        $sql = "SELECT * FROM `{$this->table}`
                ORDER BY `{$this->primary}` ASC";

        $stmt = $this->pdo->query($sql);

        return array_map(
            fn($row) => $this->sanitize($row),
            $stmt->fetchAll()
        );
    }

    // READ - Inregistrare dupa ID
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM `{$this->table}`
                WHERE `{$this->primary}` = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        return $row ? $this->sanitize($row) : null;
    }

    // CREATE - Adaugarea unei inregistrari
    public function create(array $data): array
    {
        $data = $this->filterData($data);

        if (empty($data)) {
            throw new InvalidArgumentException(
                'Nu au fost furnizate campuri valide.'
            );
        }

        $columns = array_keys($data);

        $columnNames = implode(
            ', ',
            array_map(fn($column) => "`$column`", $columns)
        );

        $placeholders = implode(
            ', ',
            array_map(fn($column) => ":$column", $columns)
        );

        $sql = "INSERT INTO `{$this->table}`
                ($columnNames)
                VALUES ($placeholders)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        $id = (int) $this->pdo->lastInsertId();

        return $this->findById($id);
    }

    // UPDATE - Modificarea unei inregistrari
    public function update(int $id, array $data): ?array
    {
        if ($this->findById($id) === null) {
            return null;
        }

        $data = $this->filterData($data);

        if (empty($data)) {
            throw new InvalidArgumentException(
                'Nu exista campuri valide pentru modificare.'
            );
        }

        $assignments = [];

        foreach ($data as $column => $value) {
            $assignments[] = "`$column` = :$column";
        }

        $set = implode(', ', $assignments);

        $sql = "UPDATE `{$this->table}`
                SET $set
                WHERE `{$this->primary}` = :record_id";

        $data['record_id'] = $id;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        return $this->findById($id);
    }

    // DELETE - Stergerea unei inregistrari
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM `{$this->table}`
                WHERE `{$this->primary}` = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    // Selectarea inregistrarilor dupa o relatie
    public function findByField(
        string $field,
        int $value
    ): array {
        if (!in_array($field, $this->fields, true)) {
            throw new InvalidArgumentException(
                'Campul relatiei nu este valid.'
            );
        }

        $sql = "SELECT * FROM `{$this->table}`
                WHERE `$field` = :value";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(['value' => $value]);

        return array_map(
            fn($row) => $this->sanitize($row),
            $stmt->fetchAll()
        );
    }
}

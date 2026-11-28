<?php

require_once __DIR__ . '/../repositories/CrudRepository.php';
require_once __DIR__ . '/../validators/Validator.php';

class CrudService
{
    private CrudRepository $repository;
    private array $rules;
    private array $fields;
    private string $table;

    public function __construct(array $config)
    {
        $this->repository = new CrudRepository($config);
        $this->rules = $config['rules'] ?? [];
        $this->fields = $config['fields'];
        $this->table = $config['table'];
    }

    private function validateData(
        array $data,
        bool $partial = false
    ): void {

        foreach ($data as $field => $value) {
            if (!in_array($field, $this->fields, true)) {
                throw new InvalidArgumentException(
                    "Campul $field nu este permis."
                );
            }
        }

        Validator::validate(
            $data,
            $this->rules,
            $partial
        );
    }

    private function validateRelations(array $data): void
    {
        if (in_array($this->table, [
            'cart_items', 'order_items'
        ], true)) {

            $hasProduct = isset($data['id_produs']);
            $hasBouquet = isset($data['id_buchet']);

            if ($hasProduct === $hasBouquet) {
                throw new InvalidArgumentException(
                    'Selectati un produs sau un buchet personalizat, nu ambele.'
                );
            }
        }

        if ($this->table === 'promotions' &&
            isset($data['data_inceput'], $data['data_sfarsit']) &&
            $data['data_sfarsit'] < $data['data_inceput']) {

            throw new InvalidArgumentException(
                'Data de sfarsit nu poate preceda data de inceput.'
            );
        }
    }

    public function getAll(): array
    {
        return $this->repository->findAll();
    }

    public function getById(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): array
    {
        $this->validateData($data);
        $this->validateRelations($data);

        return $this->repository->create($data);
    }

    public function update(
        int $id,
        array $data,
        bool $partial = false
    ): ?array {

        $existing = $this->repository->findById($id);

        if ($existing === null) {
            return null;
        }

        if (empty($data)) {
            throw new InvalidArgumentException(
                'Nu au fost furnizate date pentru modificare.'
            );
        }

        $this->validateData($data, $partial);

        $this->validateRelations(
            array_replace($existing, $data)
        );

        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getRelated(
        string $field,
        int $id
    ): array {

        return $this->repository->findByField(
            $field,
            $id
        );
    }
}
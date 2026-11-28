<?php

require_once __DIR__ . '/../repositories/ProdusRepository.php';

class ProdusService
{
    private ProdusRepository $repository;

    public function __construct(ProdusRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(): array
    {
        return $this->repository->findAll();
    }

    public function getById(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    private function validate(array $data): array
    {
        if (
            !isset($data['denumire']) ||
            !is_string($data['denumire']) ||
            trim($data['denumire']) === ''
        ) {
            throw new InvalidArgumentException(
                'Denumirea este obligatorie'
            );
        }

        if (
            !isset($data['pret_lei']) ||
            !is_numeric($data['pret_lei']) ||
            $data['pret_lei'] < 0
        ) {
            throw new InvalidArgumentException(
                'Pretul este invalid'
            );
        }

        if (
            !isset($data['stoc']) ||
            filter_var(
                $data['stoc'],
                FILTER_VALIDATE_INT
            ) === false ||
            $data['stoc'] < 0
        ) {
            throw new InvalidArgumentException(
                'Stocul este invalid'
            );
        }

        foreach (
            ['id_categorie', 'id_ambalaj', 'id_panglica']
            as $camp
        ) {
            if (
                !isset($data[$camp]) ||
                filter_var(
                    $data[$camp],
                    FILTER_VALIDATE_INT
                ) === false ||
                $data[$camp] <= 0
            ) {
                throw new InvalidArgumentException(
                    "Camp invalid: $camp"
                );
            }
        }

        return [
            'id_categorie' => (int) $data['id_categorie'],
            'id_ambalaj' => (int) $data['id_ambalaj'],
            'id_panglica' => (int) $data['id_panglica'],
            'denumire' => trim($data['denumire']),
            'descriere' => $data['descriere'] ?? '',
            'pret_lei' => $data['pret_lei'],
            'imagine' => $data['imagine'] ?? '',
            'culoare' => $data['culoare'] ?? '',
            'ocazie' => $data['ocazie'] ?? '',
            'stoc' => (int) $data['stoc'],
            'recomandat' => (int) ($data['recomandat'] ?? 0),
            'activ' => (int) ($data['activ'] ?? 1)
        ];
    }

    public function create(array $data): array
    {
        return $this->repository->create(
            $this->validate($data)
        );
    }

    public function update(int $id, array $data): ?array
    {
        $produs = $this->repository->findById($id);

        if (!$produs) {
            return null;
        }

        $data = array_merge($produs, $data);

        return $this->repository->update(
            $id,
            $this->validate($data)
        );
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
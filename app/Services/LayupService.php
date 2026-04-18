<?php

namespace App\Services;

use App\Interfaces\LayupRepositoryInterface;

class LayupService
{
    public function __construct(
        protected LayupRepositoryInterface $layupRepository
    ) {}

    public function getAllBySupplier(int $supplierId)
    {
        return $this->layupRepository->getAllBySupplier($supplierId);
    }

    public function findById(int $id)
    {
        return $this->layupRepository->findById($id);
    }

    public function create(int $supplierId, array $data)
    {
        $data['supplier_id'] = $supplierId;
        return $this->layupRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->layupRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->layupRepository->delete($id);
    }
}
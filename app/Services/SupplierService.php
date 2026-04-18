<?php

namespace App\Services;

use App\Interfaces\SupplierRepositoryInterface;

class SupplierService
{
    public function __construct(
        protected SupplierRepositoryInterface $supplierRepository
    ) {}

    public function getAll()
    {
        return $this->supplierRepository->getAll();
    }

    public function findById(int $id)
    {
        return $this->supplierRepository->findById($id);
    }

    public function create(array $data)
    {
        return $this->supplierRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->supplierRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->supplierRepository->delete($id);
    }
}
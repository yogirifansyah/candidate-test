<?php

namespace App\Repositories;

use App\Models\Supplier;
use App\Interfaces\SupplierRepositoryInterface;

class SupplierRepository implements SupplierRepositoryInterface
{
    public function __construct(protected Supplier $model) {}

    public function getAll()
    {
        return $this->model->with('layups.layers')->latest()->get();
    }

    public function findById(int $id)
    {
        return $this->model->with('layups.layers')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $supplier = $this->model->findOrFail($id);
        $supplier->update($data);
        return $supplier;
    }

    public function delete(int $id)
    {
        $supplier = $this->model->findOrFail($id);
        $supplier->delete();
        return $supplier;
    }
}
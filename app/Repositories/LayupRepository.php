<?php

namespace App\Repositories;

use App\Models\Layup;
use App\Interfaces\LayupRepositoryInterface;

class LayupRepository implements LayupRepositoryInterface
{
    public function __construct(protected Layup $model) {}

    public function getAllBySupplier(int $supplierId)
    {
        return $this->model->with('layers')
            ->where('supplier_id', $supplierId)
            ->latest()
            ->get();
    }

    public function findById(int $id)
    {
        return $this->model->with('layers')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $layup = $this->model->findOrFail($id);
        $layup->update($data);
        return $layup;
    }

    public function delete(int $id)
    {
        $layup = $this->model->findOrFail($id);
        $layup->delete();
        return $layup;
    }
}
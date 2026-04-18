<?php

namespace App\Repositories;

use App\Models\Layer;
use App\Interfaces\LayerRepositoryInterface;

class LayerRepository implements LayerRepositoryInterface
{
    public function __construct(protected Layer $model) {}

    public function getAllByLayup(int $layupId)
    {
        return $this->model->where('layup_id', $layupId)
            ->orderBy('layer_order')
            ->get();
    }

    public function findById(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $layer = $this->model->findOrFail($id);
        $layer->update($data);
        return $layer;
    }

    public function delete(int $id)
    {
        $layer = $this->model->findOrFail($id);
        $layer->delete();
        return $layer;
    }
}
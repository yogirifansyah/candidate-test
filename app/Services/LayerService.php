<?php

namespace App\Services;

use App\Interfaces\LayerRepositoryInterface;

class LayerService
{
    public function __construct(
        protected LayerRepositoryInterface $layerRepository
    ) {}

    public function getAllByLayup(int $layupId)
    {
        return $this->layerRepository->getAllByLayup($layupId);
    }

    public function findById(int $id)
    {
        return $this->layerRepository->findById($id);
    }

    public function create(int $layupId, array $data)
    {
        $data['layup_id'] = $layupId;
        return $this->layerRepository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->layerRepository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->layerRepository->delete($id);
    }
}
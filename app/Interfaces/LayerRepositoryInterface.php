<?php

namespace App\Interfaces;

interface LayerRepositoryInterface
{
    public function getAllByLayup(int $layupId);
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
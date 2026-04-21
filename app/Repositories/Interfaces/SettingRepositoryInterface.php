<?php

namespace App\Repositories\Interfaces;

interface SettingRepositoryInterface
{
    public function all();
    public function findByKey(string $key);
    public function updateOrCreate(string $key, array $data);
    public function getByGroup(string $group);
}

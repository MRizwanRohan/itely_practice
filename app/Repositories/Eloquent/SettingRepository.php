<?php

namespace App\Repositories\Eloquent;

use App\Models\Setting;
use App\Repositories\Interfaces\SettingRepositoryInterface;

class SettingRepository implements SettingRepositoryInterface
{
    public function all()
    {
        return Setting::all();
    }

    public function findByKey(string $key)
    {
        return Setting::where('key', $key)->first();
    }

    public function updateOrCreate(string $key, array $data)
    {
        return Setting::updateOrCreate(['key' => $key], $data);
    }

    public function getByGroup(string $group)
    {
        return Setting::where('group', $group)->get();
    }
}

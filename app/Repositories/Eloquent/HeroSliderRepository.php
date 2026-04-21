<?php

namespace App\Repositories\Eloquent;

use App\Models\HeroSlider;
use App\Repositories\Interfaces\HeroSliderRepositoryInterface;

class HeroSliderRepository implements HeroSliderRepositoryInterface
{
    public function all()
    {
        return HeroSlider::orderBy('order')->get();
    }

    public function find(int $id)
    {
        return HeroSlider::findOrFail($id);
    }

    public function create(array $data)
    {
        return HeroSlider::create($data);
    }

    public function update(int $id, array $data)
    {
        $slider = $this->find($id);
        $slider->update($data);
        return $slider;
    }

    public function delete(int $id)
    {
        $slider = $this->find($id);
        return $slider->delete();
    }

    public function getActive()
    {
        return HeroSlider::where('status', true)->orderBy('order')->get();
    }
}

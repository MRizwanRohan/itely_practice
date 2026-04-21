<?php

namespace App\Services;

use App\Repositories\Interfaces\HeroSliderRepositoryInterface;
use Illuminate\Http\UploadedFile;

class HeroSliderService
{
    protected $heroSliderRepository;
    protected $imageUploadService;

    public function __construct(
        HeroSliderRepositoryInterface $heroSliderRepository,
        ImageUploadService $imageUploadService
    ) {
        $this->heroSliderRepository = $heroSliderRepository;
        $this->imageUploadService = $imageUploadService;
    }

    public function getAllSliders()
    {
        return $this->heroSliderRepository->all();
    }

    public function getActiveSliders()
    {
        return $this->heroSliderRepository->getActive();
    }

    public function storeSlider(array $data)
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image_path'] = $this->imageUploadService->uploadToPublicDir($data['image'], 'uploads/sliders');
            unset($data['image']);
        }

        return $this->heroSliderRepository->create($data);
    }

    public function updateSlider(int $id, array $data)
    {
        $slider = $this->heroSliderRepository->find($id);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($slider->image_path) {
                $this->imageUploadService->deleteFromPublicDir($slider->image_path);
            }
            $data['image_path'] = $this->imageUploadService->uploadToPublicDir($data['image'], 'uploads/sliders');
            unset($data['image']);
        }

        return $this->heroSliderRepository->update($id, $data);
    }

    public function deleteSlider(int $id)
    {
        $slider = $this->heroSliderRepository->find($id);
        if ($slider->image_path) {
            $this->imageUploadService->deleteFromPublicDir($slider->image_path);
        }
        return $this->heroSliderRepository->delete($id);
    }
}

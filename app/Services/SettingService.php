<?php

namespace App\Services;

use App\Repositories\Interfaces\SettingRepositoryInterface;
use Illuminate\Http\UploadedFile;

class SettingService
{
    protected $settingRepository;
    protected $imageUploadService;

    public function __construct(
        SettingRepositoryInterface $settingRepository,
        ImageUploadService $imageUploadService
    ) {
        $this->settingRepository = $settingRepository;
        $this->imageUploadService = $imageUploadService;
    }

    public function getAllSettings()
    {
        return $this->settingRepository->all();
    }

    public function getSettingsByGroup(string $group = 'general')
    {
        return $this->settingRepository->getByGroup($group);
    }

    public function getSetting(string $key, $default = null)
    {
        $setting = $this->settingRepository->findByKey($key);
        return $setting ? $setting->value : $default;
    }

    public function updateSettings(array $settings, string $group = 'general')
    {
        foreach ($settings as $key => $value) {
            if (in_array($key, ['logo', 'favicon']) && empty($value)) {
                continue;
            }

            if ($value instanceof UploadedFile) {
                $oldValue = $this->getSetting($key);
                if ($oldValue) {
                    $this->imageUploadService->deleteFromPublicDir($oldValue);
                }
                $value = $this->imageUploadService->uploadToPublicDir($value, 'uploads/settings');
            }
            
            $this->settingRepository->updateOrCreate($key, [
                'value' => $value,
                'group' => $group
            ]);
        }
    }
}

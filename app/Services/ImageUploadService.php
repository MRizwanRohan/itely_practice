<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function uploadToPublicDir(UploadedFile $file, string $directory = 'uploads/services'): string
    {
        $filename = sprintf('%s-%s.%s', now()->format('YmdHis'), Str::random(8), $file->getClientOriginalExtension());
        $path = public_path(trim($directory, '/'));

        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }

        $file->move($path, $filename);

        return trim($directory, '/') . '/' . $filename;
    }

    public function deleteFromPublicDir(string $path): void
    {
        $fullPath = public_path(ltrim($path, '/'));

        if (file_exists($fullPath) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

<?php

namespace App\Services;

class WatermarkService
{
    public function applyWatermark(string $imagePath, string $watermarkText = 'Era Bali'): string
    {
        if (!extension_loaded('gd')) {
            return $imagePath;
        }

        $image = imagecreatefromstring(file_get_contents($imagePath));
        $color = imagecolorallocatealpha($image, 255, 255, 255, 100);
        $fontSize = 5;

        imagettftext($image, $fontSize, 0, 10, 20, $color, storage_path('fonts/Inter-Bold.ttf'), $watermarkText);

        imagepng($image, $imagePath);
        imagedestroy($image);

        return $imagePath;
    }

    public function generatePreview(string $imagePath, int $width = 800): string
    {
        if (!extension_loaded('gd')) {
            return $imagePath;
        }

        $image = imagecreatefromstring(file_get_contents($imagePath));
        $height = imagesy($image) * ($width / imagesx($image));

        $preview = imagecreatetruecolor($width, $height);
        imagecopyresampled($preview, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

        $previewPath = str_replace(
            ['uploads/', '/original/'],
            ['uploads/previews/', '/'],
            $imagePath
        );

        imagejpeg($preview, $previewPath, 80);
        imagedestroy($preview);
        imagedestroy($image);

        return $previewPath;
    }
}
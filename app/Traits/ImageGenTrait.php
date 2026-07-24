<?php

namespace App\Traits;

use Illuminate\Support\Facades\File;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

trait ImageGenTrait
{
    /**
     * Generate image with presets
     */
    public function imageGenrator($image, $imgMain, $imageSizes, $path): string
    {
        // Create directory if not exists
        if (! File::exists(public_path($path))) {
            File::makeDirectory(public_path($path), 0755, true);
        }

        $manager = new ImageManager(new Driver());

        $code = hexdec(uniqid());

        $extension = $image->getClientOriginalExtension();

        $mainImageName = $code . '.' . $extension;

        $mainImagePath = public_path($path . $mainImageName);

        $img = $manager->read($image);

        // Main image resize
        if ($imgMain->width > 0 || $imgMain->height > 0) {

            $img->resize(
                width: $imgMain->width ?: null,
                height: $imgMain->height ?: null
            );
        }

        $img->save($mainImagePath);

        // Generate preset images
        foreach ($imageSizes as $size) {

            $presetImage = $manager->read($image);

            $presetImageName = $code . '_' . strtolower($size->name) . '.' . $extension;

            $presetImagePath = public_path($path . $presetImageName);

            $presetImage->resize(
                width: $size->width ?: null,
                height: $size->height ?: null
            );

            $presetImage->save($presetImagePath);
        }

        return $path . $mainImageName;
    }

    /**
     * Remove images
     */
    public function imageRemove(?string $image = null, $imageSizes = []): void
    {
        if (! $image) {
            return;
        }

        $mainImagePath = public_path($image);

        // Remove main image
        if (File::exists($mainImagePath)) {
            File::delete($mainImagePath);
        }

        $filename = pathinfo($image, PATHINFO_FILENAME);
        $extension = pathinfo($image, PATHINFO_EXTENSION);

        // Remove preset images
        foreach ($imageSizes as $img) {

            $presetImage = public_path(
                dirname($image) . '/' .
                $filename . '_' . strtolower($img->name) . '.' . $extension
            );

            if (File::exists($presetImage)) {
                File::delete($presetImage);
            }
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Admin\Services\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class MediaService
{
    /**
     * Store an uploaded file and return its public path.
     */
    public function store(UploadedFile $file, string $directory = 'admin'): string
    {
        $disk = config('admin.media.disk', 'local');

        return $file->store($directory, $disk);
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        Storage::disk(config('admin.media.disk', 'local'))->delete($path);
    }

    /**
     * @return array<string, int>
     */
    public function limits(): array
    {
        return [
            'max_file_size' => (int) config('admin.media.max_file_size', 2048),
        ];
    }

    /**
     * @return array<int, string>
     */
    public function allowedMimes(): array
    {
        return (array) config('admin.media.allowed_mimes', []);
    }

    public function validate(UploadedFile $file): bool
    {
        $max = (int) config('admin.media.max_file_size', 2048) * 1024;

        if ($file->getSize() > $max) {
            return false;
        }

        $allowed = $this->allowedMimes();

        return $allowed === [] || in_array($file->getMimeType(), $allowed, true);
    }
}

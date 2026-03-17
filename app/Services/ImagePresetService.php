<?php

namespace App\Services;

use App\Models\ImagePresets;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ImagePresetService
{
    public function all(): Collection
    {
        return Cache::rememberForever('image-presets.all', function (): Collection {
            return ImagePresets::query()
                ->select(['id', 'name', 'width', 'height', 'status'])
                ->get()
                ->keyBy('id');
        });
    }

    public function main(int $id): ?ImagePresets
    {
        return $this->all()->get($id);
    }

    public function sizes(array $ids): Collection
    {
        return $this->all()->only($ids)->values();
    }

    public function forget(): void
    {
        Cache::forget('image-presets.all');
    }
}

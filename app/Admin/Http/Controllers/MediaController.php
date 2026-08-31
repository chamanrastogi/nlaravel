<?php

declare(strict_types=1);

namespace App\Admin\Http\Controllers;

use App\Admin\Http\Requests\MediaUploadRequest;
use App\Admin\Services\Media\MediaService;
use App\Admin\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class MediaController
{
    public function __construct(
        private readonly MediaService $media,
    ) {}

    public function upload(MediaUploadRequest $request): JsonResponse
    {
        $file = $request->file('file');

        if (! $this->media->validate($file)) {
            throw ValidationException::withMessages([
                'file' => 'File exceeds size or MIME type restrictions.',
            ]);
        }

        $directory = $request->input('directory', 'admin');

        $path = $this->media->store($file, $directory);

        $disk = config('admin.media.disk', 'local');

        return ApiResponse::success([
            'path' => $path,
            'url' => Storage::disk($disk)->url($path),
            'disk' => $disk,
        ], 'File uploaded.', 201);
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:2048'],
        ]);

        $file = $request->file('image');

        $path = $this->media->store($file, 'admin/images');

        $disk = config('admin.media.disk', 'local');

        return ApiResponse::success([
            'path' => $path,
            'url' => Storage::disk($disk)->url($path),
        ], 'Image uploaded.', 201);
    }
}

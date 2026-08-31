<?php

declare(strict_types=1);

namespace App\Admin\Http\Resources;

use App\Admin\DTOs\ResourceDefinition;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class AdminResourceResource extends JsonResource
{
    /**
     * @var ResourceDefinition
     */
    public $resource;

    public function toArray(Request $request): array
    {
        return $this->resource->toArray();
    }
}

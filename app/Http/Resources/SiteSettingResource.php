<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiteSettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'logo' => $this->logo,
            'favicon' => $this->favicon,
            'site_title' => $this->site_title,
            'app_name' => $this->app_name,
            'phone' => $this->phone,
            'email' => $this->email,
        ];
    }
}

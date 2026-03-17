<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'logo' => ['sometimes', 'nullable', 'string', 'max:100'],
            'favicon' => ['sometimes', 'nullable', 'string', 'max:100'],
            'site_title' => ['sometimes', 'required', 'string', 'max:20'],
            'app_name' => ['sometimes', 'nullable', 'string', 'max:20'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'email' => ['sometimes', 'nullable', 'email', 'max:50'],
        ];
    }
}

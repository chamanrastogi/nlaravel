<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateImagePresetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $imagePreset = $this->route('imagePreset');

        return [
            'name' => ['required', 'string', 'max:200', Rule::unique('image_presets', 'name')->ignore($imagePreset?->id)],
            'width' => ['required', 'integer', 'min:0'],
            'height' => ['required', 'integer', 'min:0'],
        ];
    }
}

<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class StoreRolePermissionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'permission' => ['nullable', 'array'],
            'permission.*' => ['integer', 'exists:permissions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'role_id.required' => 'Please select a role before saving permissions.',
            'role_id.exists' => 'The selected role could not be found.',
            'permission.*.exists' => 'One of the selected permissions is invalid.',
        ];
    }
}

<?php

namespace App\Http\Requests\Backend;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('id');

        return [
            'username' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique((new User)->getTable(), 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:20'],
            'about' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            'password' => ['nullable', Password::defaults()],
            'roles' => ['nullable', 'integer', 'exists:roles,id'],
            'top' => ['nullable', 'boolean'],
        ];
    }
}

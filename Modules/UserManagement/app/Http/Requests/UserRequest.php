<?php

namespace Modules\UserManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'role'     => 'required|in:admin,user',
            'password' => $this->isMethod('post') ? 'required|string|min:6' : 'nullable|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Nama pengguna wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah digunakan akun lain.',
            'role.required'     => 'Role pengguna wajib dipilih.',
            'password.required' => 'Password wajib diisi untuk akun baru.',
            'password.min'      => 'Password minimal 6 karakter.',
        ];
    }
}

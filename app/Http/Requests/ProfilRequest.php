<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class ProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:100'],
            'username'     => ['required', 'string', 'max:50', 'unique:users,username,' . auth()->id()],
            'password'     => ['nullable', Password::min(6)],
            'password_confirmation' => ['nullable', 'same:password'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                  => 'Nama lengkap wajib diisi.',
            'username.required'              => 'Username wajib diisi.',
            'username.unique'                => 'Username sudah digunakan, pilih yang lain.',
            'password.min'                   => 'Password minimal 6 karakter.',
            'password_confirmation.same'     => 'Konfirmasi password tidak cocok.',
        ];
    }
}

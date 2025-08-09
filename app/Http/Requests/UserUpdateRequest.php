<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'username' => 'required|string|max:255|unique:users,username,' . $this->user,
            'email' => 'required|string|email|max:255|unique:users,email,' . $this->user,
            'mobile_number' => [
                'required',
                'string',
                'regex:/^01[0-2,5]{1}[0-9]{8}$/',
                'unique:users,mobile_number,' . $this->user,
            ],
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'The mobile number must be a valid Egyptian mobile number (e.g., 01012345678).',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }
}

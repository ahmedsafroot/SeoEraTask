<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class RegisterRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'mobile_number' => [
                'required',
                'string',
                'regex:/^01[0-2,5]{1}[0-9]{8}$/', // Egyptian mobile number format
                'unique:users,mobile_number',
            ],
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'The mobile number must be a valid Egyptian mobile number (e.g., 01012345678).',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }

}

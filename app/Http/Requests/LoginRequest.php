<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mobile_number' => [
                'required',
                'string',
                'regex:/^01[0-2,5]{1}[0-9]{8}$/', // Egyptian mobile number format
            ],
            'password' => 'required|string',
        ];
    }
    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'The mobile number must be a valid Egyptian mobile number (e.g., 01012345678).',
        ];
    }}

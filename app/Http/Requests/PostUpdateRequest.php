<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2048',
            'contact_mobile_number' => [
                'required',
                'string',
                'regex:/^01[0-2,5]{1}[0-9]{8}$/', // Egyptian mobile number format
            ],
        ];
    }
    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'contact_mobile_number.regex' => 'The mobile number must be a valid Egyptian mobile number (e.g., 01012345678).',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'statusId' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.string' => 'Name is required.',
            'name.max' => 'Name must be at most 255 characters.',
            'email.required' => 'Email is required.',
            'email.string' => 'Email must be a valid email address.',
            'email.email' => 'Email must be a valid email address.',
            'email.max' => 'Email must be at most 255 characters.',
            'statusId.integer' => 'Selected status does not exist.',
            'statusId.min' => 'Selected status does not exist.',
        ];
    }
}

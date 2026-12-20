<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexUsersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'status_id' => ['nullable', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'q.string' => 'The search text must be a single value.',
            'q.max' => 'The search text must be at most 255 characters.',
            'status_id.integer' => 'Status filter must be a whole number.',
            'status_id.min' => 'Status filter must be a positive number.',
            'page.integer' => 'Page must be a whole number.',
            'page.min' => 'Page must be 1 or more.',
        ];
    }
}

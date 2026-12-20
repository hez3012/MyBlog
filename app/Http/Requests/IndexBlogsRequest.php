<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexBlogsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'author_id' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'tag_id' => ['nullable', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'q.string' => 'The search text must be a single value.',
            'q.max' => 'The search text must be at most 255 characters.',
            'author_id.integer' => 'Author filter must be a whole number.',
            'author_id.min' => 'Author filter must be a positive number.',
            'category_id.integer' => 'Category filter must be a whole number.',
            'category_id.min' => 'Category filter must be a positive number.',
            'tag_id.integer' => 'Tag filter must be a whole number.',
            'tag_id.min' => 'Tag filter must be a positive number.',
            'page.integer' => 'Page must be a whole number.',
            'page.min' => 'Page must be 1 or more.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'userId' => ['required', 'integer', 'min:1'],
            'categoryId' => ['nullable', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:200000'],
            'tagIds' => ['nullable', 'array'],
            'tagIds.*' => ['integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'userId.required' => 'Author is required.',
            'userId.integer' => 'Selected author is not available.',
            'userId.min' => 'Selected author is not available.',
            'categoryId.integer' => 'Selected category does not exist.',
            'categoryId.min' => 'Selected category does not exist.',
            'title.required' => 'Title is required.',
            'title.string' => 'Title is required.',
            'title.max' => 'Title must be at most 255 characters.',
            'description.string' => 'Description must be a single text value.',
            'description.max' => 'Description must be at most 255 characters.',
            'body.required' => 'Body is required.',
            'body.string' => 'Body is required.',
            'body.max' => 'Body must be at most 200,000 characters.',
            'tagIds.array' => 'One or more selected tags do not exist.',
            'tagIds.*.integer' => 'One or more selected tags do not exist.',
            'tagIds.*.min' => 'One or more selected tags do not exist.',
        ];
    }
}

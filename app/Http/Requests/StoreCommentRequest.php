<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'userId' => ['required', 'integer', 'min:1'],
            'body' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'userId.required' => 'Commenter is required.',
            'userId.integer' => 'Selected commenter is not available.',
            'userId.min' => 'Selected commenter is not available.',
            'body.required' => 'Comment is required.',
            'body.string' => 'Comment is required.',
            'body.max' => 'Comment must be at most 1000 characters.',
        ];
    }
}

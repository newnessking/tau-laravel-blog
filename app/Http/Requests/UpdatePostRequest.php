<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can(
            'update', $this->route('post')
        ) ?? false;
    }

    public function rules(): array
    {
        $required = $this->isMethod('PATCH')
            ? 'sometimes|required'
            : 'required';

        return [
            'title' => $required . '|string|max:255',
            'body' => $required . '|string',
            'category_id' => $required . '|integer|exists:categories,id',
            'status' => 'sometimes|required|in:draft,published',
        ];
    }
}
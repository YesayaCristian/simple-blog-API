<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'slug' => ['nullable', 'string', 'unique:posts,slug'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->slug) {
            $this->merge([
                'slug' => Str::slug($this->slug),
            ]);
            return;
        }

        if ($this->title) {
            $this->merge([
                'slug' => Str::slug($this->title),
            ]);
        }
    }
}
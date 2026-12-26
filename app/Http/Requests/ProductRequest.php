<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:1',
            'categories' => 'array',
            'categories.*' => 'integer|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ];
    }
}

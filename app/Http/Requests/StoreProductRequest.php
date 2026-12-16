<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create-product') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:1000'],
            'product_type_id' => ['required', 'integer', 'exists:product_types,id'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,gif', 'max:2048', 'dimensions:max_width=4096,max_height=4096'],
        ];
    }
}

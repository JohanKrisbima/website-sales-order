<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'code')->ignore($productId),
            ],
            'description' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:20'],
            'cubic_unit' => ['required', 'string', 'max:20'],
            'weight_kg_per_carton' => ['required', 'numeric', 'min:0'],
            'volume_m3_per_carton' => ['required', 'numeric', 'min:0'],
            'conversion' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
        ];
    }
}

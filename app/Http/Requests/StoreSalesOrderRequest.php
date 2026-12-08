<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSalesOrderRequest extends FormRequest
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
        return [
            'order_date' => ['required', 'date'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'expedition_ids' => ['required', 'array', 'min:1'],
            'expedition_ids.*' => ['required', 'integer', 'exists:expeditions,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'order_date.required' => 'Tanggal Surat Pesanan wajib diisi.',
            'customer_id.required' => 'Customer wajib dipilih.',
            'items.required' => 'Minimal harus ada 1 baris produk.',
            'items.min' => 'Minimal harus ada 1 baris produk.',
            'items.*.product_id.required' => 'Produk pada setiap baris wajib dipilih.',
            'items.*.product_id.distinct' => 'Produk yang sama tidak boleh dipilih lebih dari satu kali.',
            'items.*.qty.required' => 'Kuantitas produk wajib diisi.',
            'items.*.qty.min' => 'Kuantitas produk minimal 1.',
            'expedition_ids.required' => 'Pilih minimal 1 ekspedisi pengiriman.',
            'expedition_ids.min' => 'Pilih minimal 1 ekspedisi pengiriman.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ExpeditionRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'rate_per_kg' => ['nullable', 'numeric', 'min:0'],
            'rate_per_m3' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('rate_per_kg') === null && $this->input('rate_per_m3') === null) {
                    $validator->errors()->add(
                        'rate_per_kg',
                        'Minimal salah satu tarif (Tarif per Kg atau Tarif per m3) wajib diisi.'
                    );
                }
            },
        ];
    }
}

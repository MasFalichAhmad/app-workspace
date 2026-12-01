<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSparepartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
        public function rules(): array
        {
            return [
                'kode_part' => 'required|string|max:50',
                'nama_part' => 'required|string|max:150',
                'kategori' => 'required|string|max:100',
                'harga' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
            ];
        }
}

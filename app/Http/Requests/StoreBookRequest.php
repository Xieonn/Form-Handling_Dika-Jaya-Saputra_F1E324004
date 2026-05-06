<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    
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
            'title'         => 'required|string|min:3|max:255',
            'author'        => 'required|string|max:100',
            'isbn'          => 'required|string|unique:books,isbn|max:20',
            'price'         => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'description'   => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'  => 'Judul buku wajib diisi.',
            'title.min'       => 'Judul minimal :min karakter.',
            'author.required' => 'Nama penulis wajib diisi.',
            'isbn.required'   => 'ISBN wajib diisi.',
            'isbn.unique'     => 'ISBN :input sudah terdaftar di sistem.',
            'price.required'  => 'Harga wajib diisi.',
            'price.numeric'   => 'Harga harus berupa angka.',
            'price.min'       => 'Harga tidak boleh negatif.',
            'stock.required'  => 'Stok wajib diisi.',
            'stock.integer'   => 'Stok harus berupa bilangan bulat.',
        ];

    }

    public function attributes(): array
    {
        return [
            'title'  => 'Judul',
            'author' => 'Penulis',
            'isbn'   => 'ISBN',
            'price'  => 'Harga',
            'stock'  => 'Stok',
        ];
    }
}

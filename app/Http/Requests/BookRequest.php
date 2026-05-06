<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required',
            'title'       => 'required',
            'author'      => 'required',
            'publisher'   => 'required',
            'year'        => 'required|integer',
            'stock'       => 'required|integer',
            'cover'       => 'image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih',
            'title.required'       => 'Judul buku wajib diisi',
            'author.required'      => 'Penulis wajib diisi',
            'publisher.required'   => 'Penerbit wajib diisi',
            'year.required'        => 'Tahun terbit wajib diisi',
            'year.integer'         => 'Tahun terbit harus berupa angka',
            'stock.required'       => 'Stok wajib diisi',
            'stock.integer'        => 'Stok harus berupa angka',
            'cover.image'          => 'Cover harus berupa gambar',
            'cover.mimes'          => 'Format cover harus jpeg, png, jpg',
            'cover.max'            => 'Ukuran cover maksimal 2MB',
            'description.required' => 'Deskripsi wajib diisi',
        ];
    }
}
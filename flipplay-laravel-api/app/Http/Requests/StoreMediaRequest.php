<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Demo modul belum meminta autentikasi/otorisasi.
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20', 'alpha_dash', 'unique:media,code'],
            'title' => ['required', 'string', 'max:255', 'unique:media,title'],
            'type' => ['required', Rule::in(['video', 'digital_reading'])],
            'genre' => ['required', 'string', 'max:100'],
            'category' => ['required_if:type,video', 'nullable', Rule::in(['anime', 'drama'])],
            'duration' => ['required_if:type,video', 'nullable', 'string', 'max:40'],
            'resolution' => ['nullable', 'string', 'max:30'],
            'reading_type' => ['required_if:type,digital_reading', 'nullable', Rule::in(['manga', 'light_novel'])],
            'total_pages' => ['required_if:type,digital_reading', 'nullable', 'integer', 'min:1'],
            'volume' => ['required_if:type,digital_reading', 'nullable', 'integer', 'min:1'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'thumbnail.image' => 'Thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Thumbnail harus JPG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
            'code.required' => 'Kode media wajib diisi.',
            'code.unique' => 'Kode media sudah digunakan.',
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah terdaftar.',
            'type.in' => 'Jenis media harus video atau digital_reading.',
            'genre.required' => 'Genre wajib diisi.',
            'category.required_if' => 'Kategori wajib diisi untuk media video.',
            'duration.required_if' => 'Durasi wajib diisi untuk media video.',
            'reading_type.required_if' => 'Jenis bacaan wajib diisi untuk digital reading.',
            'total_pages.required_if' => 'Jumlah halaman wajib diisi untuk digital reading.',
            'volume.required_if' => 'Volume wajib diisi untuk digital reading.',
        ];
    }
}

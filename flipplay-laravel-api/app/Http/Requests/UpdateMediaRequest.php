<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $media = $this->route('media');
        $mediaId = $media?->id;

        return [
            'code' => ['sometimes', 'required', 'string', 'max:20', 'alpha_dash', Rule::unique('media', 'code')->ignore($mediaId)],
            'title' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('media', 'title')->ignore($mediaId)],
            'type' => ['sometimes', 'required', Rule::in(['video', 'digital_reading'])],
            'genre' => ['sometimes', 'required', 'string', 'max:100'],
            'category' => ['required_if:type,video', 'sometimes', 'nullable', Rule::in(['anime', 'drama'])],
            'duration' => ['required_if:type,video', 'sometimes', 'nullable', 'string', 'max:40'],
            'resolution' => ['sometimes', 'nullable', 'string', 'max:30'],
            'reading_type' => ['required_if:type,digital_reading', 'sometimes', 'nullable', Rule::in(['manga', 'light_novel'])],
            'total_pages' => ['required_if:type,digital_reading', 'sometimes', 'nullable', 'integer', 'min:1'],
            'volume' => ['required_if:type,digital_reading', 'sometimes', 'nullable', 'integer', 'min:1'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'thumbnail.image' => 'Thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Thumbnail harus JPG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
            'title.unique' => 'Judul media sudah digunakan oleh media lain.',
            'category.required_if' => 'Kategori wajib diisi ketika jenis media diubah menjadi video.',
            'duration.required_if' => 'Durasi wajib diisi ketika jenis media diubah menjadi video.',
            'reading_type.required_if' => 'Jenis bacaan wajib diisi ketika jenis media diubah menjadi digital reading.',
            'total_pages.required_if' => 'Jumlah halaman wajib diisi ketika jenis media diubah menjadi digital reading.',
            'volume.required_if' => 'Volume wajib diisi ketika jenis media diubah menjadi digital reading.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        // 3.4: Pastikan hanya admin (sesuaikan logic role di webmu, ganti true demi kemudahan testing)
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'tanggal_waktu' => 'required|date|after:now',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            
            // Rules untuk Tiket (array)
            'tikets' => 'required|array|min:1',
            'tikets.*.tipe' => 'required|in:reguler,premium',
            'tikets.*.harga' => 'required|numeric|min:0',
            'tikets.*.stok' => 'required|integer|min:0',
            'tikets.*.id' => 'nullable|exists:tikets,id',
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul event wajib diisi.',
            'deskripsi.required' => 'Deskripsi event wajib diisi.',
            'lokasi.required' => 'Lokasi event wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'tanggal_waktu.after' => 'Tanggal dan waktu harus di masa depan.',
            'gambar.image' => 'File harus berupa gambar.',
            'tikets.required' => 'Minimal harus menambahkan satu tiket.',
        ];
    }
}
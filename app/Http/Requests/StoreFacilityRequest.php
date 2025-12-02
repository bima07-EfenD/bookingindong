<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('admin');
    }

    public function rules()
    {
        return [
            'category_id' => 'required|exists:facility_categories,id',
            'nama' => 'required|string|max:255|unique:facilities,nama',
            'deskripsi' => 'required|string|min:20',
            'alamat' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1|max:10000',
            'harga_per_hari' => 'required|numeric|min:0|max:999999',
            'lokasi_gps' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'status' => 'nullable|boolean'
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'Kategori fasilitas harus dipilih',
            'nama.required' => 'Nama fasilitas tidak boleh kosong',
            'nama.unique' => 'Nama fasilitas sudah terdaftar',
            'deskripsi.required' => 'Deskripsi fasilitas diperlukan',
            'deskripsi.min' => 'Deskripsi minimal 20 karakter',
            'alamat.required' => 'Alamat fasilitas harus diisi',
            'kapasitas.required' => 'Kapasitas fasilitas harus diisi',
            'kapasitas.integer' => 'Kapasitas harus berupa angka',
            'harga_per_hari.required' => 'Harga per hari harus diisi',
            'harga_per_hari.numeric' => 'Harga harus berupa angka',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.max' => 'Ukuran gambar maksimal 10MB'
        ];
    }
}

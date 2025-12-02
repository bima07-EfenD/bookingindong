<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->hasRole('admin');
    }

    public function rules()
    {
        return [
            'nama' => 'required|string|unique:facility_categories,nama|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:50'
        ];
    }

    public function messages()
    {
        return [
            'nama.required' => 'Nama kategori harus diisi',
            'nama.unique' => 'Nama kategori sudah ada',
            'nama.max' => 'Nama kategori maksimal 255 karakter',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter',
            'icon.max' => 'Icon name maksimal 50 karakter'
        ];
    }
}

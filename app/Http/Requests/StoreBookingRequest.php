<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'facility_id' => 'required|exists:facilities,id',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'tipe_penyewa' => 'required|in:EO,Komunitas,UMKM,Masyarakat Umum',
            'catatan' => 'nullable|string|max:500'
        ];
    }

    public function messages()
    {
        return [
            'facility_id.required' => 'Pilih fasilitas yang ingin dipesan',
            'facility_id.exists' => 'Fasilitas yang dipilih tidak ditemukan',
            'tanggal_booking.required' => 'Tanggal pemesanan harus diisi',
            'tanggal_booking.date' => 'Format tanggal tidak valid',
            'tanggal_booking.after_or_equal' => 'Tanggal booking tidak boleh lebih awal dari hari ini',
            'tipe_penyewa.required' => 'Tipe penyewa harus dipilih',
            'tipe_penyewa.in' => 'Tipe penyewa tidak valid',
            'catatan.max' => 'Catatan maksimal 500 karakter'
        ];
    }
}

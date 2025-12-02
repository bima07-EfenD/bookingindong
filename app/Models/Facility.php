<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $table = 'facilities';

    protected $fillable = [
        'category_id',
        'nama',
        'deskripsi',
        'alamat',
        'kapasitas',
        'harga_per_hari',
        'lokasi_gps',
        'status',
        'gambar'
    ];

    protected $casts = [
        'status' => 'boolean',
        'harga_per_hari' => 'decimal:2',
        'kapasitas' => 'integer'
    ];

    public function category()
    {
        return $this->belongsTo(FacilityCategory::class, 'category_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'facility_id');
    }

    /**
     * Cek ketersediaan fasilitas pada tanggal tertentu
     */
    public function isAvailableOnDate($date)
    {
        return !$this->bookings()
            ->where('tanggal_mulai', '<=', $date)
            ->where('tanggal_selesai', '>=', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
    }

    /**
     * Get bookings on a specific date
     */
    public function getBookingsOnDate($date)
    {
        return $this->bookings()
            ->where('tanggal_mulai', '<=', $date)
            ->where('tanggal_selesai', '>=', $date)
            ->get();
    }
}

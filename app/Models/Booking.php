<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'facility_id',
        'order_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'tipe_penyewa',
        'harga_per_hari',
        'total_harga',
        'status',
        'payment_status',
        'paid_at',
        'catatan',
        'approval_note'
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime:Y-m-d',
        'tanggal_selesai' => 'datetime:Y-m-d',
        'paid_at' => 'datetime',
        'total_harga' => 'decimal:2',
        'harga_per_hari' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    /**
     * Scope untuk filter booking berdasarkan status
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Cek konflik dengan booking lain pada tanggal dan fasilitas yang sama
     */
    public function hasConflict()
    {
        return self::where('facility_id', $this->facility_id)
            ->whereBetween('tanggal_mulai', [$this->tanggal_mulai, $this->tanggal_selesai])
            ->orWhereBetween('tanggal_selesai', [$this->tanggal_mulai, $this->tanggal_selesai])
            ->whereIn('status', ['pending', 'approved'])
            ->where('id', '!=', $this->id ?? 0)
            ->exists();
    }

    /**
     * Hitung jumlah hari pemesanan
     */
    public function getJumlahHariAttribute()
    {
        try {
            if ($this->tanggal_mulai && $this->tanggal_selesai) {
                // Ensure both dates are Carbon instances
                $mulai = $this->tanggal_mulai instanceof \Carbon\Carbon
                    ? $this->tanggal_mulai
                    : \Carbon\Carbon::parse($this->tanggal_mulai);

                $selesai = $this->tanggal_selesai instanceof \Carbon\Carbon
                    ? $this->tanggal_selesai
                    : \Carbon\Carbon::parse($this->tanggal_selesai);

                // Calculate days difference (inclusive)
                $days = $selesai->diffInDays($mulai) + 1;

                // Return at least 1 day
                return max(1, intval($days));
            }
        } catch (\Exception $e) {
            // If any error, return 1
            return 1;
        }

        return 1;
    }

    /**
     * Hitung dan simpan jumlah hari secara langsung
     */
    public function calculateAndSaveDays()
    {
        try {
            if ($this->tanggal_mulai && $this->tanggal_selesai) {
                $mulai = \Carbon\Carbon::parse($this->tanggal_mulai);
                $selesai = \Carbon\Carbon::parse($this->tanggal_selesai);

                // Hitung jumlah hari secara inklusif (termasuk hari pertama dan terakhir)
                $days = $selesai->diffInDays($mulai) + 1;
                $days = max(1, intval($days));

                // Hitung total harga yang benar
                $totalHarga = $this->harga_per_hari * $days;

                // Update database
                $this->update([
                    'total_harga' => max(0, $totalHarga) // Pastikan tidak negatif
                ]);

                return $days;
            }
        } catch (\Exception $e) {
            return 1;
        }

        return 1;
    }

    /**
     * ✅ Helper method: Cek apakah booking sudah dibayar
     */
    public function isPaid()
    {
        return $this->payment_status === 'settlement' && $this->paid_at !== null;
    }

    /**
     * ✅ Helper method: Cek apakah booking bisa dibayar
     * Booking bisa dibayar jika:
     * - Status booking = pending ATAU approved (belum settle pembayaran)
     * - Payment status BUKAN settlement (belum dibayar)
     * - Belum pernah dibayar (paid_at = null)
     */
    public function canBePaid()
    {
        // ❌ TIDAK bisa dibayar jika sudah settlement (sudah dibayar)
        if ($this->payment_status === 'settlement') {
            return false;
        }

        // ✅ BISA dibayar jika:
        // 1. Status pending (menunggu approval) DAN belum dibayar
        // 2. ATAU status approved (sudah di-approve) DAN belum dibayar
        $validStatus = in_array($this->status, ['pending', 'approved']);
        return $validStatus && $this->paid_at === null;
    }

    /**
     * ✅ Helper method: Cek apakah booking sudah di-approve
     */
    public function isApproved()
    {
        return $this->status === 'approved' && $this->payment_status === 'settlement';
    }
}

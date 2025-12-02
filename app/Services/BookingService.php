<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Facility;

class BookingService
{
    /**
     * Buat booking baru dengan validasi
     */
    public function createBooking($userId, $facilityId, $tanggalMulai, $tanggalSelesai, $tipePenyewa, $catatan = null)
    {
        $facility = Facility::findOrFail($facilityId);

        // Cek konflik
        if ($this->hasConflict($facilityId, $tanggalMulai, $tanggalSelesai)) {
            throw new \Exception('Fasilitas sudah dipesan pada tanggal tersebut');
        }

        // Hitung jumlah hari dan total harga
        $tanggalMulaiCarbon = \Carbon\Carbon::parse($tanggalMulai);
        $tanggalSelesaiCarbon = \Carbon\Carbon::parse($tanggalSelesai);
        $jumlahHari = $tanggalSelesaiCarbon->diffInDays($tanggalMulaiCarbon) + 1;
        $totalHarga = $facility->harga_per_hari * $jumlahHari;

        return Booking::create([
            'user_id' => $userId,
            'facility_id' => $facilityId,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'tipe_penyewa' => $tipePenyewa,
            'harga_per_hari' => $facility->harga_per_hari,
            'total_harga' => $totalHarga,
            'status' => 'pending',
            'catatan' => $catatan
        ]);
    }

    /**
     * Cek konflik booking
     */
    public function hasConflict($facilityId, $tanggalMulai, $tanggalSelesai, $excludeBookingId = null)
    {
        $query = Booking::where('facility_id', $facilityId)
            ->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
            ->orWhere(function ($q) use ($tanggalMulai, $tanggalSelesai, $facilityId) {
                $q->where('facility_id', $facilityId)
                  ->whereBetween('tanggal_selesai', [$tanggalMulai, $tanggalSelesai]);
            })
            ->whereIn('status', ['pending', 'approved']);

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->exists();
    }

    /**
     * Approve booking dengan catatan
     */
    public function approveBooking(Booking $booking, $approvalNote = null)
    {
        $booking->update([
            'status' => 'approved',
            'approval_note' => $approvalNote
        ]);

        return $booking;
    }

    /**
     * Reject/cancel booking
     */
    public function rejectBooking(Booking $booking, $approvalNote = null)
    {
        $booking->update([
            'status' => 'cancelled',
            'approval_note' => $approvalNote
        ]);

        return $booking;
    }

    /**
     * Complete booking
     */
    public function completeBooking(Booking $booking)
    {
        $booking->update(['status' => 'completed']);
        return $booking;
    }

    /**
     * Get booking statistics
     */
    public function getBookingStats($userId = null)
    {
        $query = Booking::query();

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return [
            'total' => $query->count(),
            'pending' => $query->clone()->where('status', 'pending')->count(),
            'approved' => $query->clone()->where('status', 'approved')->count(),
            'completed' => $query->clone()->where('status', 'completed')->count(),
            'cancelled' => $query->clone()->where('status', 'cancelled')->count(),
            'total_revenue' => $query->clone()->where('status', 'approved')->sum('total_harga')
        ];
    }
}

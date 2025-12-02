<?php

namespace App\Services;

use App\Models\Facility;
use App\Models\Booking;
use Carbon\Carbon;

class FacilityService
{
    /**
     * Cek ketersediaan fasilitas pada range tanggal tertentu
     */
    public function checkAvailability(Facility $facility, $tanggalMulai, $tanggalSelesai)
    {
        return !$facility->bookings()
            ->where(function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
                  ->orWhereBetween('tanggal_selesai', [$tanggalMulai, $tanggalSelesai]);
            })
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
    }

    /**
     * Dapatkan fasilitas yang tersedia pada range tanggal tertentu
     */
    public function getAvailableFacilities($tanggalMulai, $tanggalSelesai, $categoryId = null, $maxPrice = null)
    {
        $query = Facility::where('status', true)
            ->with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($maxPrice) {
            $query->where('harga_per_hari', '<=', $maxPrice);
        }

        $facilities = $query->get();

        // Filter hanya yang tersedia
        return $facilities->filter(function ($facility) use ($tanggalMulai, $tanggalSelesai) {
            return $this->checkAvailability($facility, $tanggalMulai, $tanggalSelesai);
        });
    }

    /**
     * Dapatkan stats fasilitas
     */
    public function getFacilityStats($facilityId)
    {
        $facility = Facility::findOrFail($facilityId);

        return [
            'total_bookings' => $facility->bookings()->count(),
            'approved_bookings' => $facility->bookings()->where('status', 'approved')->count(),
            'pending_bookings' => $facility->bookings()->where('status', 'pending')->count(),
            'total_revenue' => $facility->bookings()
                ->where('status', 'approved')
                ->sum('total_harga'),
            'average_rating' => 4.5, // Placeholder
            'last_booking' => $facility->bookings()
                ->where('status', 'approved')
                ->latest('created_at')
                ->first()
        ];
    }

    /**
     * Generate ketersediaan untuk bulan tertentu
     */
    public function generateMonthlyAvailability($facilityId, $month, $year)
    {
        $facility = Facility::findOrFail($facilityId);
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $availability = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($year, $month, $day);
            $startOfDay = $date->copy()->startOfDay();
            $endOfDay = $date->copy()->endOfDay();
            $availability[$day] = $this->checkAvailability($facility, $startOfDay, $endOfDay);
        }

        return $availability;
    }
}

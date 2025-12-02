<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\FacilityCategory;
use Illuminate\Http\Request;

class CustomerFacilityController extends Controller
{
    /**
     * Tampilkan daftar semua fasilitas publik untuk pelanggan
     */
    public function index(Request $request)
    {
        $query = Facility::with('category')->where('status', true);

        // Filter berdasarkan kategori
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Search berdasarkan nama
        if ($request->has('search') && $request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        $facilities = $query->paginate(12);
        $categories = FacilityCategory::all();

        return view('customer.facility.index', compact('facilities', 'categories'));
    }

    /**
     * Tampilkan detail fasilitas publik
     */
    public function show(Facility $facility)
    {
        if (!$facility->status) {
            abort(404);
        }

        $facility->load('category');
        $bookingHistory = $facility->bookings()
            ->where('status', 'approved')
            ->latest()
            ->limit(5)
            ->get();

        return view('customer.facility.show', compact('facility', 'bookingHistory'));
    }

    /**
     * Cek ketersediaan fasilitas pada tanggal tertentu
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'facility_id' => 'required|exists:facilities,id',
            'date' => 'required|date|after_or_equal:today'
        ]);

        $facility = Facility::findOrFail($request->facility_id);
        $isAvailable = $facility->isAvailableOnDate($request->date);

        return response()->json([
            'available' => $isAvailable,
            'facility_id' => $facility->id,
            'date' => $request->date,
            'price' => $facility->harga_per_hari
        ]);
    }

    /**
     * Cek ketersediaan fasilitas pada range tanggal
     */
    public function checkDateRangeAvailability(Request $request)
    {
        $request->validate([
            'facility_id' => 'required|exists:facilities,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai'
        ]);

        $facility = Facility::findOrFail($request->facility_id);

        // Cek konflik booking dengan status approved atau pending
        $conflictingBookings = \App\Models\Booking::where('facility_id', $request->facility_id)
            ->whereIn('status', ['approved', 'pending'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                      ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('tanggal_mulai', '<=', $request->tanggal_mulai)
                            ->where('tanggal_selesai', '>=', $request->tanggal_selesai);
                      });
            })
            ->get();

        if ($conflictingBookings->count() > 0) {
            return response()->json([
                'available' => false,
                'message' => 'Fasilitas tidak tersedia pada tanggal yang dipilih',
                'conflictDates' => $conflictingBookings->map(function ($booking) {
                    return [
                        'tanggal_mulai' => $booking->tanggal_mulai->format('Y-m-d'),
                        'tanggal_selesai' => $booking->tanggal_selesai->format('Y-m-d'),
                        'status' => $booking->status
                    ];
                })
            ], 200);
        }

        return response()->json([
            'available' => true,
            'message' => 'Fasilitas tersedia untuk tanggal yang dipilih'
        ], 200);
    }

    /**
     * Cari fasilitas berdasarkan kriteria
     */
    public function search(Request $request)
    {
        $query = Facility::with('category')->where('status', true);

        if ($request->has('keyword') && $request->keyword) {
            $query->where('nama', 'like', '%' . $request->keyword . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->keyword . '%')
                  ->orWhere('alamat', 'like', '%' . $request->keyword . '%');
        }

        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('min_capacity') && $request->min_capacity) {
            $query->where('kapasitas', '>=', $request->min_capacity);
        }

        if ($request->has('max_price') && $request->max_price) {
            $query->where('harga_per_hari', '<=', $request->max_price);
        }

        $facilities = $query->paginate(12);

        return view('customer.facility.search', compact('facilities'));
    }
}

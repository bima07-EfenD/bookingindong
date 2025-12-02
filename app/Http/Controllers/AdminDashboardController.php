<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Ambil semua data fasilitas
        $facilities = Facility::withCount('bookings')->get();

        // Hitung total booking
        $totalBooking = Booking::count();

        // Hitung total pendapatan
        $totalPendapatan = Booking::where('status', 'approved')->sum('total_harga');

        return view('admin.dashboard', compact('facilities', 'totalBooking', 'totalPendapatan'));
    }
}

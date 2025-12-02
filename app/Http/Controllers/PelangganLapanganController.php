<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class PelangganLapanganController extends Controller
{
    public function index()
    {
        $facilities = Facility::where('status', true)->get();
        return view('pelanggan.lapangan.index', compact('facilities'));
    }

    public function show(Facility $facility)
    {
        return view('pelanggan.lapangan.show', compact('facility'));
    }

    public function search(Request $request)
    {
        $keyword = $request->search;

        $facilities = Facility::query()
            ->where('status', true)
            ->when($keyword, function($query) use ($keyword) {
                return $query->where(function($q) use ($keyword) {
                    $q->where('nama', 'like', '%' . $keyword . '%')
                      ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            })
            ->get();

        return view('pelanggan.lapangan.index', compact('facilities'));
    }
}

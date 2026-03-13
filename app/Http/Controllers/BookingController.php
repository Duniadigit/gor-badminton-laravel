<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Menampilkan semua booking
    public function index()
    {
        // with() = eager loading untuk ambil data relasi
        // sekaligus court yang terhubung ke tiap booking
        $bookings = Booking::with(['court', 'user'])
                           ->orderBy('date', 'desc')
                           ->get();

        return view('bookings.index', compact('bookings'));
    }

    // Menampilkan form tambah booking	
    public function create()
    {
        $courts = Court::where('status', 'available')->get();
        return view('bookings.create', compact('courts'));
    }
}

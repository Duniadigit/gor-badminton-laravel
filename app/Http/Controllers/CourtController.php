<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    // Menampilkan daftar semua lapangan
    public function index()
    {
        // Mengambil semua data lapangan dari database
        $courts = Court::all();

        // Mengirim data ke view courts.index
        return view('courts.index', compact('courts'));
    }

    // Menampilkan detail satu lapangan
    public function show($id)
    {
        $court = Court::findOrFail($id);
        return view('courts.show', compact('court'));
    }
}

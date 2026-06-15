<?php

namespace App\Http\Controllers;

use App\Models\Surat;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMasuk = Surat::where('jenis_surat', 'masuk')->count();
        $totalKeluar = Surat::where('jenis_surat', 'keluar')->count();
        $totalSurat = Surat::count();
        $suratTerbaru = Surat::latest()->take(5)->get();

        return view('dashboard.index', compact('totalMasuk', 'totalKeluar', 'totalSurat', 'suratTerbaru'));
    }
}

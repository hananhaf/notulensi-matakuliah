<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Jadwal;
use App\Models\Notulensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil jadwal untuk hari ini
        $hariIni = Carbon::now()->locale('id')->dayName;
        $jadwalHariIni = Jadwal::with('mataKuliah')
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        // Ambil notulensi terbaru (5 terakhir)
        $notulensiTerbaru = Notulensi::with(['jadwal.mataKuliah'])
            ->terbaru()
            ->limit(5)
            ->get();

        // Statistik
        $totalMataKuliah = MataKuliah::count();
        $totalJadwal = Jadwal::count();
        $totalNotulensi = Notulensi::count();

        return view('dashboard', compact(
            'jadwalHariIni',
            'notulensiTerbaru',
            'totalMataKuliah',
            'totalJadwal',
            'totalNotulensi'
        ));
    }
}

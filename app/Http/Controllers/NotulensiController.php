<?php

namespace App\Http\Controllers;

use App\Models\Notulensi;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class NotulensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notulensis = Notulensi::with(['jadwal.mataKuliah'])
            ->terbaru()
            ->paginate(10);

        return view('notulensi.index', compact('notulensis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jadwals = Jadwal::with('mataKuliah')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('notulensi.create', compact('jadwals'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'tanggal_kuliah' => 'required|date',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string'
        ]);

        Notulensi::create($request->all());

        return redirect()->route('notulensi.index')
            ->with('success', 'Notulensi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Notulensi $notulensi)
    {
        $notulensi->load(['jadwal.mataKuliah']);
        
        return view('notulensi.show', compact('notulensi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notulensi $notulensi)
    {
        $jadwals = Jadwal::with('mataKuliah')
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('notulensi.edit', compact('notulensi', 'jadwals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notulensi $notulensi)
    {
        $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'tanggal_kuliah' => 'required|date',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string'
        ]);

        $notulensi->update($request->all());

        return redirect()->route('notulensi.index')
            ->with('success', 'Notulensi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notulensi $notulensi)
    {
        $notulensi->delete();

        return redirect()->route('notulensi.index')
            ->with('success', 'Notulensi berhasil dihapus!');
    }

    /**
     * Generate PDF for the specified notulensi.
     */
    public function pdf(Notulensi $notulensi)
    {
        $notulensi->load(['jadwal.mataKuliah']);
        
        $pdf = Pdf::loadView('notulensi.pdf', compact('notulensi'));
        
        return $pdf->download('notulensi-' . $notulensi->id . '.pdf');
    }
}

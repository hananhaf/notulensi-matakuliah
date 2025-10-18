<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tugass = Tugas::with('mataKuliah')
            ->orderBy('deadline')
            ->orderBy('prioritas', 'desc')
            ->get();

        return view('tugas.index', compact('tugass'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mataKuliahs = MataKuliah::orderBy('nama_matkul')->get();
        
        return view('tugas.create', compact('mataKuliahs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date|after_or_equal:today',
            'jam_deadline' => 'nullable|date_format:H:i',
            'status' => 'required|in:belum_dikerjakan,sedang_dikerjakan,selesai',
            'prioritas' => 'required|integer|min:1|max:3'
        ]);

        Tugas::create($request->all());

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tugas $tugas)
    {
        $tugas->load('mataKuliah');
        
        return view('tugas.show', compact('tugas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tugas $tugas)
    {
        $mataKuliahs = MataKuliah::orderBy('nama_matkul')->get();
        
        return view('tugas.edit', compact('tugas', 'mataKuliahs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tugas $tugas)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
            'jam_deadline' => 'nullable|date_format:H:i',
            'status' => 'required|in:belum_dikerjakan,sedang_dikerjakan,selesai',
            'prioritas' => 'required|integer|min:1|max:3'
        ]);

        $tugas->update($request->all());

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tugas $tugas)
    {
        $tugas->delete();

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus!');
    }

    /**
     * Update task status.
     */
    public function updateStatus(Request $request, Tugas $tugas)
    {
        $request->validate([
            'status' => 'required|in:belum_dikerjakan,sedang_dikerjakan,selesai'
        ]);

        $tugas->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status tugas berhasil diperbarui!'
        ]);
    }
}

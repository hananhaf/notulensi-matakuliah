@extends('layouts.app')

@section('title', 'Detail Mata Kuliah - Sistem Notulensi Perkuliahan')

@section('content')
<!-- Page Header -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $mataKuliah->nama_matkul }}</h1>
            <p class="text-gray-600">{{ $mataKuliah->nama_dosen }} • {{ $mataKuliah->sks }} SKS • Semester {{ $mataKuliah->semester }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('mata-kuliah.edit', $mataKuliah) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded-lg text-sm transition-colors">
                <i class="fas fa-edit mr-1"></i>
                Edit
            </a>
            <a href="{{ route('jadwal.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm transition-colors">
                <i class="fas fa-plus mr-1"></i>
                Tambah Jadwal
            </a>
        </div>
    </div>
</div>

<!-- Simple Stats -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
        <div class="text-2xl font-bold text-blue-600">{{ $mataKuliah->jadwals->count() }}</div>
        <div class="text-sm text-gray-600">Jadwal</div>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
        <div class="text-2xl font-bold text-purple-600">{{ $mataKuliah->notulensis->count() }}</div>
        <div class="text-sm text-gray-600">Notulensi</div>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
        <div class="text-2xl font-bold text-green-600">{{ $mataKuliah->sks }}</div>
        <div class="text-sm text-gray-600">SKS</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Jadwal -->
    <div class="bg-white rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Jadwal Kuliah</h2>
                <a href="{{ route('jadwal.create') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    <i class="fas fa-plus mr-1"></i>
                    Tambah
                </a>
            </div>
        </div>
        
        <div class="p-6">
            @if($mataKuliah->jadwals->count() > 0)
                <div class="space-y-3">
                    @foreach($mataKuliah->jadwals as $jadwal)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <div class="font-medium text-gray-900">{{ $jadwal->hari }}</div>
                                <div class="text-sm text-gray-600">{{ $jadwal->waktu }}</div>
                                <div class="text-xs text-gray-500">{{ $jadwal->ruangan }}</div>
                            </div>
                            <div class="flex space-x-1">
                                <a href="{{ route('jadwal.edit', $jadwal) }}" 
                                   class="p-2 text-gray-400 hover:text-blue-600 transition-colors"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST" class="inline" 
                                      onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="p-2 text-gray-400 hover:text-red-600 transition-colors"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-calendar-times text-gray-400 text-3xl mb-3"></i>
                    <p class="text-gray-600 font-medium">Belum ada jadwal</p>
                    <p class="text-gray-500 text-sm mt-1">Tambahkan jadwal untuk mata kuliah ini</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Notulensi -->
    <div class="bg-white rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Notulensi Terbaru</h2>
                <a href="{{ route('notulensi.create') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                    <i class="fas fa-plus mr-1"></i>
                    Tambah
                </a>
            </div>
        </div>
        
        <div class="p-6">
            @if($mataKuliah->notulensis->count() > 0)
                <div class="space-y-3">
                    @foreach($mataKuliah->notulensis->take(5) as $notulensi)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-gray-900 truncate">{{ $notulensi->judul }}</div>
                                <div class="text-sm text-gray-500">{{ $notulensi->tanggalFormatted }}</div>
                            </div>
                            <div class="flex space-x-1 ml-3">
                                <a href="{{ route('notulensi.show', $notulensi) }}" 
                                   class="p-2 text-gray-400 hover:text-blue-600 transition-colors"
                                   title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('notulensi.pdf', $notulensi) }}" 
                                   class="p-2 text-gray-400 hover:text-red-600 transition-colors"
                                   title="PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                    
                    @if($mataKuliah->notulensis->count() > 5)
                        <div class="text-center pt-3">
                            <a href="{{ route('notulensi.index') }}" 
                               class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                                Lihat {{ $mataKuliah->notulensis->count() - 5 }} lainnya
                                <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-sticky-note text-gray-400 text-3xl mb-3"></i>
                    <p class="text-gray-600 font-medium">Belum ada notulensi</p>
                    <p class="text-gray-500 text-sm mt-1">Mulai buat notulensi untuk mata kuliah ini</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Back Button -->
<div class="mt-6">
    <a href="{{ route('mata-kuliah.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>
        Kembali ke Daftar Mata Kuliah
    </a>
</div>
@endsection
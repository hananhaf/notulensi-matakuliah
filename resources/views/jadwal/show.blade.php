@extends('layouts.app')

@section('title', 'Detail Jadwal - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $jadwal->mataKuliah->nama_matkul }}</h1>
                <p class="text-blue-100 text-lg">{{ $jadwal->hari }} • {{ $jadwal->waktu }} • {{ $jadwal->ruangan }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('jadwal.edit', $jadwal) }}" class="btn-secondary">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
                <a href="{{ route('notulensi.create') }}" class="btn-primary">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Notulensi
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="stat-card">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-4 rounded-2xl shadow-lg">
                    <i class="fas fa-graduation-cap text-white text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $jadwal->mataKuliah->sks }}</h3>
                    <p class="text-gray-600 font-semibold">SKS</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-4 rounded-2xl shadow-lg">
                    <i class="fas fa-sticky-note text-white text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $jadwal->notulensis->count() }}</h3>
                    <p class="text-gray-600 font-semibold">Total Notulensi</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-green-500 to-green-600 p-4 rounded-2xl shadow-lg">
                    <i class="fas fa-calendar-day text-white text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $jadwal->hari }}</h3>
                    <p class="text-gray-600 font-semibold">Hari Kuliah</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Informasi Jadwal -->
        <div class="card">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-info-circle mr-3 text-blue-600"></i>
                Informasi Jadwal
            </h2>
            
            <div class="space-y-6">
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-book text-blue-600 mr-3"></i>
                        <span class="font-semibold text-gray-700">Mata Kuliah</span>
                    </div>
                    <p class="text-gray-900 font-medium">{{ $jadwal->mataKuliah->nama_matkul }}</p>
                </div>
                
                <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-user-tie text-green-600 mr-3"></i>
                        <span class="font-semibold text-gray-700">Dosen</span>
                    </div>
                    <p class="text-gray-900 font-medium">{{ $jadwal->mataKuliah->nama_dosen }}</p>
                </div>
                
                <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-clock text-purple-600 mr-3"></i>
                        <span class="font-semibold text-gray-700">Waktu</span>
                    </div>
                    <p class="text-gray-900 font-medium">{{ $jadwal->waktu }}</p>
                </div>
                
                <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-4 border border-orange-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-map-marker-alt text-orange-600 mr-3"></i>
                        <span class="font-semibold text-gray-700">Ruangan</span>
                    </div>
                    <p class="text-gray-900 font-medium">{{ $jadwal->ruangan }}</p>
                </div>
            </div>
        </div>

        <!-- Notulensi -->
        <div class="card">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-sticky-note mr-3 text-purple-600"></i>
                    Notulensi Terbaru
                </h2>
                <a href="{{ route('notulensi.create') }}" class="text-purple-600 hover:text-purple-800 font-semibold text-sm">
                    Tambah Notulensi
                    <i class="fas fa-plus ml-1"></i>
                </a>
            </div>
            
            @if($jadwal->notulensis->count() > 0)
                <div class="space-y-4">
                    @foreach($jadwal->notulensis->sortByDesc('tanggal_kuliah') as $notulensi)
                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200 hover:shadow-md transition-all duration-200">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-900 mb-1">{{ $notulensi->judul }}</h3>
                                    <p class="text-gray-500 text-xs">{{ $notulensi->tanggalFormatted }}</p>
                                </div>
                                <div class="flex space-x-2 ml-4">
                                    <a href="{{ route('notulensi.pdf', $notulensi) }}" 
                                       class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-lg transition-colors duration-200">
                                        <i class="fas fa-file-pdf text-sm"></i>
                                    </a>
                                    <a href="{{ route('notulensi.show', $notulensi) }}" 
                                       class="bg-purple-600 hover:bg-purple-700 text-white p-2 rounded-lg transition-colors duration-200">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    <a href="{{ route('notulensi.edit', $notulensi) }}" 
                                       class="bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 p-2 rounded-lg transition-colors duration-200">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-sticky-note text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-600 font-semibold">Belum ada notulensi</p>
                    <p class="text-gray-500 text-sm mt-2">Mulai buat notulensi untuk jadwal ini</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-8 flex items-center justify-between">
        <a href="{{ route('jadwal.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Jadwal
        </a>
        
        <div class="flex items-center space-x-3">
            <a href="{{ route('jadwal.edit', $jadwal) }}" class="btn-secondary">
                <i class="fas fa-edit mr-2"></i>
                Edit Jadwal
            </a>
            <a href="{{ route('notulensi.create') }}" class="btn-primary">
                <i class="fas fa-plus mr-2"></i>
                Tambah Notulensi
            </a>
        </div>
    </div>
</div>
@endsection
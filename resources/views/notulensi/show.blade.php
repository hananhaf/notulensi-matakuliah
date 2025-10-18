@extends('layouts.app')

@section('title', 'Detail Notulensi - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ $notulensi->judul }}</h1>
                <p class="text-blue-100 text-lg">{{ $notulensi->jadwal->mataKuliah->nama_matkul }} • {{ $notulensi->tanggalFormatted }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('notulensi.pdf', $notulensi) }}" class="btn-danger">
                    <i class="fas fa-file-pdf mr-2"></i>
                    Download PDF
                </a>
                <a href="{{ route('notulensi.edit', $notulensi) }}" class="btn-secondary">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stat-card">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-3 rounded-xl shadow-lg">
                    <i class="fas fa-graduation-cap text-white text-lg"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-bold text-gray-900">{{ $notulensi->jadwal->mataKuliah->sks }}</h3>
                    <p class="text-gray-600 text-sm font-semibold">SKS</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-green-500 to-green-600 p-3 rounded-xl shadow-lg">
                    <i class="fas fa-calendar-day text-white text-lg"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-bold text-gray-900">{{ $notulensi->jadwal->hari }}</h3>
                    <p class="text-gray-600 text-sm font-semibold">Hari</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-3 rounded-xl shadow-lg">
                    <i class="fas fa-clock text-white text-lg"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-bold text-gray-900">{{ $notulensi->jadwal->waktu }}</h3>
                    <p class="text-gray-600 text-sm font-semibold">Waktu</p>
                </div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-3 rounded-xl shadow-lg">
                    <i class="fas fa-map-marker-alt text-white text-lg"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-lg font-bold text-gray-900">{{ $notulensi->jadwal->ruangan }}</h3>
                    <p class="text-gray-600 text-sm font-semibold">Ruangan</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Informasi Kuliah -->
        <div class="lg:col-span-1">
            <div class="card">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-info-circle mr-3 text-blue-600"></i>
                    Informasi Kuliah
                </h2>
                
                <div class="space-y-4">
                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-book text-blue-600 mr-3"></i>
                            <span class="font-semibold text-gray-700">Mata Kuliah</span>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $notulensi->jadwal->mataKuliah->nama_matkul }}</p>
                    </div>
                    
                    <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-user-tie text-green-600 mr-3"></i>
                            <span class="font-semibold text-gray-700">Dosen</span>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $notulensi->jadwal->mataKuliah->nama_dosen }}</p>
                    </div>
                    
                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-calendar-day text-purple-600 mr-3"></i>
                            <span class="font-semibold text-gray-700">Tanggal Kuliah</span>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $notulensi->tanggalFormatted }}</p>
                    </div>
                    
                    <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-4 border border-orange-200">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-clock text-orange-600 mr-3"></i>
                            <span class="font-semibold text-gray-700">Waktu</span>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $notulensi->jadwal->hari }} {{ $notulensi->jadwal->waktu }}</p>
                    </div>
                    
                    <div class="bg-gradient-to-r from-red-50 to-red-100 rounded-xl p-4 border border-red-200">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-map-marker-alt text-red-600 mr-3"></i>
                            <span class="font-semibold text-gray-700">Ruangan</span>
                        </div>
                        <p class="text-gray-900 font-medium">{{ $notulensi->jadwal->ruangan }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Isi Notulensi -->
        <div class="lg:col-span-2">
            <div class="card">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-sticky-note mr-3 text-purple-600"></i>
                    Isi Notulensi
                </h2>
                
                <div class="prose max-w-none">
                    <div class="whitespace-pre-wrap text-gray-700 leading-relaxed text-lg bg-gray-50 rounded-xl p-6 border border-gray-200">
                        {{ $notulensi->isi }}
                    </div>
                </div>
                
                <!-- Metadata -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-plus mr-2"></i>
                            <span>Dibuat: {{ $notulensi->created_at->format('d F Y H:i') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar-check mr-2"></i>
                            <span>Diperbarui: {{ $notulensi->updated_at->format('d F Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-8 flex items-center justify-between">
        <a href="{{ route('notulensi.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Notulensi
        </a>
        
        <div class="flex items-center space-x-3">
            <a href="{{ route('notulensi.edit', $notulensi) }}" class="btn-secondary">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('notulensi.pdf', $notulensi) }}" class="btn-danger">
                <i class="fas fa-file-pdf mr-2"></i>
                Download PDF
            </a>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Dashboard - Sistem Notulensi Perkuliahan')

@section('content')
<!-- Page Header -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-600">Selamat datang di sistem notulensi perkuliahan Anda</p>
        </div>
        <div class="text-right">
            <div class="text-sm text-gray-600">{{ now()->format('d F Y') }}</div>
            <div class="text-xs text-gray-500">{{ now()->format('H:i') }}</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-4 md:mb-6">
    <!-- Mobile: Grid layout -->
    <div class="grid grid-cols-1 gap-3 md:hidden">
        <a href="{{ route('notulensi.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-3 rounded-lg transition-colors flex items-center justify-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Notulensi
        </a>
        <a href="{{ route('mata-kuliah.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg transition-colors flex items-center justify-center">
            <i class="fas fa-book mr-2"></i>
            Tambah Mata Kuliah
        </a>
        <a href="{{ route('jadwal.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-3 rounded-lg transition-colors flex items-center justify-center">
            <i class="fas fa-calendar-plus mr-2"></i>
            Tambah Jadwal
        </a>
    </div>
    
    <!-- Desktop: Flex layout -->
    <div class="hidden md:flex flex-wrap gap-3">
        <a href="{{ route('notulensi.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Tambah Notulensi
        </a>
        <a href="{{ route('mata-kuliah.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-book mr-2"></i>
            Tambah Mata Kuliah
        </a>
        <a href="{{ route('jadwal.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-calendar-plus mr-2"></i>
            Tambah Jadwal
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-3 gap-2 md:gap-4 mb-4 md:mb-6">
    <div class="bg-white rounded-lg border border-gray-200 p-3 md:p-4">
        <div class="flex flex-col md:flex-row items-center md:items-center">
            <div class="w-8 h-8 md:w-10 md:h-10 bg-blue-100 rounded-lg flex items-center justify-center mb-2 md:mb-0 md:mr-3">
                <i class="fas fa-book text-blue-600 text-sm md:text-base"></i>
            </div>
            <div class="text-center md:text-left">
                <div class="text-lg md:text-2xl font-bold text-gray-900">{{ $totalMataKuliah }}</div>
                <div class="text-xs md:text-sm text-gray-600">Mata Kuliah</div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg border border-gray-200 p-3 md:p-4">
        <div class="flex flex-col md:flex-row items-center md:items-center">
            <div class="w-8 h-8 md:w-10 md:h-10 bg-orange-100 rounded-lg flex items-center justify-center mb-2 md:mb-0 md:mr-3">
                <i class="fas fa-calendar-alt text-orange-600 text-sm md:text-base"></i>
            </div>
            <div class="text-center md:text-left">
                <div class="text-lg md:text-2xl font-bold text-gray-900">{{ $totalJadwal }}</div>
                <div class="text-xs md:text-sm text-gray-600">Jadwal</div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg border border-gray-200 p-3 md:p-4">
        <div class="flex flex-col md:flex-row items-center md:items-center">
            <div class="w-8 h-8 md:w-10 md:h-10 bg-purple-100 rounded-lg flex items-center justify-center mb-2 md:mb-0 md:mr-3">
                <i class="fas fa-sticky-note text-purple-600 text-sm md:text-base"></i>
            </div>
            <div class="text-center md:text-left">
                <div class="text-lg md:text-2xl font-bold text-gray-900">{{ $totalNotulensi }}</div>
                <div class="text-xs md:text-sm text-gray-600">Notulensi</div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
    <!-- Jadwal Hari Ini -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-calendar-day mr-2 text-orange-600 text-sm md:text-base"></i>
                    Jadwal Hari Ini
                </h2>
                <a href="{{ route('jadwal.index') }}" class="text-xs md:text-sm text-gray-600 hover:text-gray-800">
                    Lihat Semua →
                </a>
            </div>
        </div>
        
        <div class="p-4 md:p-6">
            @if($jadwalHariIni->count() > 0)
                <div class="space-y-3">
                    @foreach($jadwalHariIni as $jadwal)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $jadwal->mataKuliah->nama_matkul }}</h3>
                                    <p class="text-sm text-gray-600">{{ $jadwal->mataKuliah->nama_dosen }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="bg-orange-100 text-orange-700 px-2 py-1 rounded-full text-xs font-medium">
                                        {{ $jadwal->waktu }}
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">{{ $jadwal->ruangan }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-calendar-times text-gray-400"></i>
                    </div>
                    <p class="text-gray-600 font-medium">Tidak ada jadwal hari ini</p>
                    <p class="text-sm text-gray-500 mt-1">Nikmati hari libur Anda!</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Notulensi Terbaru -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="px-4 md:px-6 py-3 md:py-4 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-clock mr-2 text-purple-600 text-sm md:text-base"></i>
                    Notulensi Terbaru
                </h2>
                <a href="{{ route('notulensi.index') }}" class="text-xs md:text-sm text-gray-600 hover:text-gray-800">
                    Lihat Semua →
                </a>
            </div>
        </div>
        
        <div class="p-4 md:p-6">
            @if($notulensiTerbaru->count() > 0)
                <div class="space-y-3">
                    @foreach($notulensiTerbaru as $notulensi)
                        <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900 truncate">{{ $notulensi->judul }}</h3>
                                    <p class="text-sm text-gray-600">{{ $notulensi->jadwal->mataKuliah->nama_matkul }}</p>
                                    <p class="text-xs text-gray-500">{{ $notulensi->tanggalFormatted }}</p>
                                </div>
                                <div class="flex items-center space-x-1 ml-3">
                                    <a href="{{ route('notulensi.show', $notulensi) }}" 
                                       class="p-2 text-gray-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-colors"
                                       title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('notulensi.pdf', $notulensi) }}" 
                                       class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                       title="PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-sticky-note text-gray-400"></i>
                    </div>
                    <p class="text-gray-600 font-medium">Belum ada notulensi</p>
                    <p class="text-sm text-gray-500 mt-1">Mulai buat notulensi pertama Anda!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
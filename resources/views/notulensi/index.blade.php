@extends('layouts.app')

@section('title', 'Notulensi - Sistem Notulensi Perkuliahan')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Notulensi</h1>
            <p class="text-gray-600 mt-2">Kelola notulensi perkuliahan Anda</p>
        </div>
        <div>
            <a href="{{ route('notulensi.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg transition-colors shadow-lg hover:shadow-xl">
                <i class="fas fa-plus mr-2"></i>
                Tambah Notulensi
            </a>
        </div>
    </div>
</div>

<!-- Notulensi List -->
@if($notulensis->count() > 0)
    <div class="space-y-6">
        @foreach($notulensis as $notulensi)
            <div class="bg-white rounded-xl border border-gray-200 hover:border-purple-300 hover:shadow-lg transition-all duration-300 p-6 w-full">
                <div class="flex items-start justify-between">
                    <div class="flex-1 min-w-0 pr-6">
                        <!-- Title -->
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            {{ $notulensi->judul }}
                        </h3>
                        
                        <!-- Course & Date -->
                        <div class="flex items-center text-sm text-gray-600 mb-4">
                            <div class="flex items-center bg-blue-100 text-blue-700 px-3 py-1 rounded-full mr-3">
                                <i class="fas fa-book mr-2"></i>
                                <span class="font-medium">{{ $notulensi->jadwal->mataKuliah->nama_matkul }}</span>
                            </div>
                            <div class="flex items-center bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                <i class="fas fa-calendar mr-2"></i>
                                <span>{{ $notulensi->tanggalFormatted }}</span>
                            </div>
                        </div>
                        
                        <!-- Content Preview -->
                        <div class="bg-gray-50 rounded-lg p-4 mb-4">
                            <p class="text-gray-700 text-sm leading-relaxed">
                                {{ Str::limit(strip_tags($notulensi->isi), 200) }}
                            </p>
                        </div>
                        
                        <!-- Meta Info -->
                        <div class="flex items-center text-xs text-gray-500 space-x-6">
                            <div class="flex items-center">
                                <i class="fas fa-clock mr-2 text-orange-500"></i>
                                <span>{{ $notulensi->jadwal->hari }} {{ $notulensi->jadwal->waktu }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                                <span>{{ $notulensi->jadwal->ruangan }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-user mr-2 text-purple-500"></i>
                                <span>{{ $notulensi->jadwal->mataKuliah->nama_dosen }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('notulensi.show', $notulensi) }}" 
                           class="p-3 text-gray-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-colors"
                           title="Lihat Detail">
                            <i class="fas fa-eye text-lg"></i>
                        </a>
                        <a href="{{ route('notulensi.edit', $notulensi) }}" 
                           class="p-3 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                           title="Edit">
                            <i class="fas fa-edit text-lg"></i>
                        </a>
                        <a href="{{ route('notulensi.pdf', $notulensi) }}" 
                           class="p-3 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                           title="Export PDF">
                            <i class="fas fa-file-pdf text-lg"></i>
                        </a>
                        <form action="{{ route('notulensi.destroy', $notulensi) }}" 
                              method="POST" 
                              class="inline" 
                              onsubmit="return confirm('Hapus notulensi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="p-3 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    title="Hapus">
                                <i class="fas fa-trash text-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $notulensis->links() }}
    </div>
@else
    <div class="text-center py-16">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-sticky-note text-gray-400 text-2xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">Belum ada notulensi</h3>
        <p class="text-gray-600 mb-8">Mulai dengan membuat notulensi pertama Anda</p>
        <a href="{{ route('notulensi.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg transition-colors shadow-lg hover:shadow-xl">
            <i class="fas fa-plus mr-2"></i>
            Tambah Notulensi
        </a>
    </div>
@endif

@endsection
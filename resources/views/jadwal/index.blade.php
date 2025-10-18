@extends('layouts.app')

@section('title', 'Jadwal Kuliah - Sistem Notulensi Perkuliahan')

@section('content')
<!-- Page Header -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Jadwal Kuliah</h1>
            <p class="text-gray-600">Kelola jadwal perkuliahan Anda</p>
        </div>
        <div class="flex items-center space-x-3">
            <!-- Filter Semester -->
            <div class="relative">
                <select id="semester_filter" class="block w-40 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    <option value="">Semua Semester</option>
                    @for($i = 1; $i <= 8; $i++)
                        <option value="{{ $i }}">Semester {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <a href="{{ route('jadwal.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Tambah Jadwal
            </a>
        </div>
    </div>
</div>

<!-- Jadwal List -->
@if($jadwals->count() > 0)
    <div class="space-y-4">
        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
            @php
                $jadwalHari = $jadwals->where('hari', $hari);
            @endphp
            
            @if($jadwalHari->count() > 0)
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                    <!-- Day Header -->
                    <div class="px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-calendar-day text-orange-600"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">{{ $hari }}</h2>
                                <p class="text-sm text-gray-600">{{ $jadwalHari->count() }} mata kuliah</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Schedule Cards -->
                    <div class="p-6">
                        <div class="space-y-3">
                            @foreach($jadwalHari as $jadwal)
                                <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors" data-semester="{{ $jadwal->mataKuliah->semester }}">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1 min-w-0">
                                            <!-- Course Info -->
                                            <div class="flex items-center mb-2">
                                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                    <i class="fas fa-book text-blue-600 text-sm"></i>
                                                </div>
                                                <div>
                                                    <h3 class="font-semibold text-gray-900">{{ $jadwal->mataKuliah->nama_matkul }}</h3>
                                                    <p class="text-sm text-gray-600">{{ $jadwal->mataKuliah->nama_dosen }}</p>
                                                </div>
                                            </div>
                                            
                                            <!-- Time & Room -->
                                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">
                                                    {{ $jadwal->waktu }}
                                                </span>
                                                <span class="flex items-center">
                                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                                    {{ $jadwal->ruangan }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <!-- Actions -->
                                        <div class="flex items-center space-x-1 ml-4">
                                            <a href="{{ route('jadwal.show', $jadwal) }}" 
                                               class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                               title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('jadwal.edit', $jadwal) }}" 
                                               class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-50 rounded-lg transition-colors"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST" class="inline" 
                                                  onsubmit="return confirm('Hapus jadwal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                        title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@else
    <div class="text-center py-12">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-calendar-alt text-gray-400 text-xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada jadwal</h3>
        <p class="text-gray-600 mb-6">Mulai dengan menambahkan jadwal kuliah pertama Anda</p>
        <a href="{{ route('jadwal.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Tambah Jadwal
        </a>
    </div>
@endif

<script>
// Filter jadwal berdasarkan semester
document.getElementById('semester_filter').addEventListener('change', function() {
    const selectedSemester = this.value;
    const jadwalCards = document.querySelectorAll('[data-semester]');
    const daySections = document.querySelectorAll('.bg-white.rounded-lg.border.border-gray-200.shadow-sm');
    
    jadwalCards.forEach(card => {
        const semester = card.getAttribute('data-semester');
        if (selectedSemester === '' || semester === selectedSemester) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Hide/show day sections based on visible cards
    daySections.forEach(section => {
        const visibleCards = section.querySelectorAll('[data-semester]:not([style*="display: none"])');
        if (visibleCards.length === 0) {
            section.style.display = 'none';
        } else {
            section.style.display = 'block';
        }
    });
});
</script>
@endsection
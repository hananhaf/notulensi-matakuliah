@extends('layouts.app')

@section('title', 'Mata Kuliah - Sistem Notulensi Perkuliahan')

@section('content')
<!-- Page Header -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Mata Kuliah</h1>
            <p class="text-gray-600">Kelola daftar mata kuliah yang Anda ikuti</p>
        </div>
        <div>
            <a href="{{ route('mata-kuliah.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Tambah Mata Kuliah
            </a>
        </div>
    </div>
</div>

<!-- Mata Kuliah List by Semester -->
@if($semesters->count() > 0)
    <div class="space-y-6">
        @foreach($semesters as $semester)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                <!-- Semester Header -->
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-calendar-alt text-orange-600"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Semester {{ $semester }}</h2>
                                <p class="text-sm text-gray-600">{{ $mataKuliahsBySemester[$semester]->count() }} Mata Kuliah</p>
                            </div>
                        </div>
                        <button onclick="toggleSemester({{ $semester }})" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas fa-chevron-down text-lg semester-toggle-{{ $semester }}"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Semester Content -->
                <div class="semester-content-{{ $semester }} hidden">
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach($mataKuliahsBySemester[$semester] as $mataKuliah)
                                <div class="bg-gray-50 rounded-lg border border-gray-200 hover:border-blue-300 hover:shadow-md transition-all duration-200 p-4">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1 min-w-0">
                                            <!-- Course Info -->
                                            <div class="flex items-center mb-3">
                                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                    <i class="fas fa-book text-blue-600 text-sm"></i>
                                                </div>
                                                <div>
                                                    <h3 class="text-base font-semibold text-gray-900">{{ $mataKuliah->nama_matkul }}</h3>
                                                    <p class="text-sm text-gray-600">{{ $mataKuliah->nama_dosen }}</p>
                                                </div>
                                            </div>
                                            
                                            <!-- Stats -->
                                            <div class="flex items-center space-x-3 text-sm text-gray-500">
                                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">
                                                    {{ $mataKuliah->sks }} SKS
                                                </span>
                                                <span>{{ $mataKuliah->jadwals_count }} Jadwal</span>
                                                <span>{{ $mataKuliah->notulensis_count }} Notulensi</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Actions -->
                                        <div class="flex items-center space-x-1 ml-4">
                                            <a href="{{ route('mata-kuliah.show', $mataKuliah) }}" 
                                               class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                               title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('mata-kuliah.edit', $mataKuliah) }}" 
                                               class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-50 rounded-lg transition-colors"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('mata-kuliah.destroy', $mataKuliah) }}" method="POST" class="inline" 
                                                  onsubmit="return confirm('Hapus mata kuliah ini?')">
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
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-12">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-book text-gray-400 text-xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada mata kuliah</h3>
        <p class="text-gray-600 mb-6">Mulai dengan menambahkan mata kuliah pertama Anda</p>
        <a href="{{ route('mata-kuliah.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Tambah Mata Kuliah
        </a>
    </div>
@endif

<script>
function toggleSemester(semester) {
    const content = document.querySelector(`.semester-content-${semester}`);
    const toggle = document.querySelector(`.semester-toggle-${semester}`);
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        toggle.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        toggle.style.transform = 'rotate(0deg)';
    }
}

// Auto-expand first semester on page load
document.addEventListener('DOMContentLoaded', function() {
    const firstSemester = document.querySelector('.semester-content-1');
    const firstToggle = document.querySelector('.semester-toggle-1');
    
    if (firstSemester && firstToggle) {
        firstSemester.classList.remove('hidden');
        firstToggle.style.transform = 'rotate(180deg)';
    }
});
</script>
@endsection
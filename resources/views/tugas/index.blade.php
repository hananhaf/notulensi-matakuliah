@extends('layouts.app')

@section('title', 'Tugas Kuliah - Sistem Notulensi Perkuliahan')

@section('content')
<!-- Page Header -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tugas Kuliah</h1>
            <p class="text-gray-600">Kelola tugas dan deadline perkuliahan Anda</p>
        </div>
        <div class="flex items-center space-x-3">
            <!-- Filter Status -->
            <div class="relative">
                <select id="status_filter" class="block w-40 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    <option value="">Semua Status</option>
                    <option value="belum_dikerjakan">Belum Dikerjakan</option>
                    <option value="sedang_dikerjakan">Sedang Dikerjakan</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
            <a href="{{ route('tugas.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Tambah Tugas
            </a>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
        <div class="text-2xl font-bold text-red-600">{{ $tugass->where('status', 'belum_dikerjakan')->count() }}</div>
        <div class="text-sm text-gray-600">Belum Dikerjakan</div>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
        <div class="text-2xl font-bold text-yellow-600">{{ $tugass->where('status', 'sedang_dikerjakan')->count() }}</div>
        <div class="text-sm text-gray-600">Sedang Dikerjakan</div>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
        <div class="text-2xl font-bold text-green-600">{{ $tugass->where('status', 'selesai')->count() }}</div>
        <div class="text-sm text-gray-600">Selesai</div>
    </div>
    <div class="bg-white rounded-lg border border-gray-200 p-4 text-center">
        <div class="text-2xl font-bold text-orange-600">{{ $tugass->where('is_deadline_mendekati', true)->count() }}</div>
        <div class="text-sm text-gray-600">Deadline Mendekati</div>
    </div>
</div>

<!-- Tugas List -->
@if($tugass->count() > 0)
    <div class="space-y-4">
        @foreach($tugass as $tugas)
            <div class="bg-white rounded-lg border border-gray-200 hover:border-red-300 hover:shadow-md transition-all duration-200 p-5" 
                 data-status="{{ $tugas->status }}">
                <div class="flex items-start justify-between">
                    <div class="flex-1 min-w-0">
                        <!-- Task Info -->
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 
                                @if($tugas->prioritas == 3) bg-red-100 @elseif($tugas->prioritas == 2) bg-yellow-100 @else bg-green-100 @endif">
                                <i class="fas fa-tasks text-sm 
                                    @if($tugas->prioritas == 3) text-red-600 @elseif($tugas->prioritas == 2) text-yellow-600 @else text-green-600 @endif"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $tugas->judul }}</h3>
                                <p class="text-sm text-gray-600">{{ $tugas->mataKuliah->nama_matkul }} - {{ $tugas->mataKuliah->nama_dosen }}</p>
                            </div>
                        </div>
                        
                        <!-- Task Details -->
                        <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">
                                {{ $tugas->prioritas_label }}
                            </span>
                            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded-full text-xs font-medium">
                                {{ $tugas->status_label }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                {{ $tugas->deadline_lengkap }}
                            </span>
                            @if($tugas->is_deadline_mendekati)
                                <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded-full text-xs font-medium">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    Deadline Mendekati
                                </span>
                            @endif
                            @if($tugas->is_deadline_terlambat)
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    Terlambat
                                </span>
                            @endif
                        </div>
                        
                        <!-- Description -->
                        @if($tugas->deskripsi)
                            <p class="text-sm text-gray-600 mb-3">{{ Str::limit($tugas->deskripsi, 150) }}</p>
                        @endif
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center space-x-2 ml-4">
                        <!-- Status Update -->
                        <div class="relative">
                            <select class="status-select text-xs border border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                    data-tugas-id="{{ $tugas->id }}">
                                <option value="belum_dikerjakan" {{ $tugas->status == 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                                <option value="sedang_dikerjakan" {{ $tugas->status == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                                <option value="selesai" {{ $tugas->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        
                        <a href="{{ route('tugas.show', $tugas) }}" 
                           class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                           title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('tugas.edit', $tugas) }}" 
                           class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                           title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('tugas.destroy', $tugas) }}" method="POST" class="inline" 
                              onsubmit="return confirm('Hapus tugas ini?')">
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
@else
    <div class="text-center py-12">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-tasks text-gray-400 text-xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada tugas</h3>
        <p class="text-gray-600 mb-6">Mulai dengan menambahkan tugas pertama Anda</p>
        <a href="{{ route('tugas.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Tambah Tugas
        </a>
    </div>
@endif

<script>
// Filter tugas berdasarkan status
document.getElementById('status_filter').addEventListener('change', function() {
    const selectedStatus = this.value;
    const tugasCards = document.querySelectorAll('[data-status]');
    
    tugasCards.forEach(card => {
        const status = card.getAttribute('data-status');
        if (selectedStatus === '' || status === selectedStatus) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Update status tugas
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const tugasId = this.getAttribute('data-tugas-id');
        const newStatus = this.value;
        
        fetch(`/tugas/${tugasId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                status: newStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload page to update stats
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal memperbarui status tugas');
        });
    });
});
</script>
@endsection


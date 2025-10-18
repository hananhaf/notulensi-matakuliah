@extends('layouts.app')

@section('title', 'Detail Tugas - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $tugas->judul }}</h1>
                <p class="text-gray-600">{{ $tugas->mataKuliah->nama_matkul }} - {{ $tugas->mataKuliah->nama_dosen }}</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('tugas.edit', $tugas) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded-lg text-sm transition-colors">
                    <i class="fas fa-edit mr-1"></i>
                    Edit
                </a>
                <a href="{{ route('tugas.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Task Details -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Detail Tugas</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Tugas</label>
                        <p class="text-gray-900">{{ $tugas->judul }}</p>
                    </div>
                    
                    @if($tugas->deskripsi)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <div class="text-gray-900 whitespace-pre-wrap">{{ $tugas->deskripsi }}</div>
                    </div>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deadline</label>
                            <p class="text-gray-900">{{ $tugas->deadline_lengkap }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($tugas->status == 'selesai') bg-green-100 text-green-800
                                @elseif($tugas->status == 'sedang_dikerjakan') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $tugas->status_label }}
                            </span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($tugas->prioritas == 3) bg-red-100 text-red-800
                            @elseif($tugas->prioritas == 2) bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800 @endif">
                            {{ $tugas->prioritas_label }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Course Info -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Mata Kuliah</h3>
                
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Mata Kuliah</label>
                        <p class="text-gray-900">{{ $tugas->mataKuliah->nama_matkul }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dosen</label>
                        <p class="text-gray-900">{{ $tugas->mataKuliah->nama_dosen }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">SKS</label>
                        <p class="text-gray-900">{{ $tugas->mataKuliah->sks }} SKS</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Semester</label>
                        <p class="text-gray-900">Semester {{ $tugas->mataKuliah->semester }}</p>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <a href="{{ route('mata-kuliah.show', $tugas->mataKuliah) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-eye mr-1"></i>
                        Lihat Detail Mata Kuliah
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                
                <div class="space-y-3">
                    <!-- Status Update -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                        <select class="status-select w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                data-tugas-id="{{ $tugas->id }}">
                            <option value="belum_dikerjakan" {{ $tugas->status == 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                            <option value="sedang_dikerjakan" {{ $tugas->status == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                            <option value="selesai" {{ $tugas->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    
                    <div class="space-y-2">
                        <a href="{{ route('tugas.edit', $tugas) }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors text-center block">
                            <i class="fas fa-edit mr-2"></i>
                            Edit Tugas
                        </a>
                        
                        <form action="{{ route('tugas.destroy', $tugas) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                <i class="fas fa-trash mr-2"></i>
                                Hapus Tugas
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Deadline Alert -->
            @if($tugas->is_deadline_mendekati || $tugas->is_deadline_terlambat)
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Peringatan Deadline</h3>
                
                @if($tugas->is_deadline_terlambat)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-600 mr-2"></i>
                            <div>
                                <p class="text-red-800 font-medium">Deadline Terlambat!</p>
                                <p class="text-red-600 text-sm">Tugas ini sudah melewati deadline</p>
                            </div>
                        </div>
                    </div>
                @elseif($tugas->is_deadline_mendekati)
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-orange-600 mr-2"></i>
                            <div>
                                <p class="text-orange-800 font-medium">Deadline Mendekati!</p>
                                <p class="text-orange-600 text-sm">Tinggal {{ $tugas->deadline->diffInDays(now()) }} hari lagi</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<script>
// Update status tugas
document.querySelector('.status-select').addEventListener('change', function() {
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
            // Reload page to update status
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal memperbarui status tugas');
    });
});
</script>
@endsection


@extends('layouts.app')

@section('title', 'Edit Tugas - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Tugas</h1>
                <p class="text-gray-600">Perbarui informasi tugas kuliah</p>
            </div>
            <div>
                <a href="{{ route('tugas.show', $tugas) }}" class="text-gray-600 hover:text-gray-800 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form action="{{ route('tugas.update', $tugas) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Mata Kuliah -->
                <div>
                    <label for="mata_kuliah_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Mata Kuliah
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-book text-gray-400"></i>
                        </div>
                        <select name="mata_kuliah_id" 
                                id="mata_kuliah_id" 
                                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('mata_kuliah_id') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                required>
                            <option value="">Pilih Mata Kuliah</option>
                            @foreach($mataKuliahs as $mataKuliah)
                                <option value="{{ $mataKuliah->id }}" {{ old('mata_kuliah_id', $tugas->mata_kuliah_id) == $mataKuliah->id ? 'selected' : '' }}>
                                    {{ $mataKuliah->nama_matkul }} - {{ $mataKuliah->nama_dosen }} (Semester {{ $mataKuliah->semester }})
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                    </div>
                    @error('mata_kuliah_id')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Judul Tugas -->
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">
                        Judul Tugas
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-tasks text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="judul" 
                               id="judul" 
                               value="{{ old('judul', $tugas->judul) }}"
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('judul') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                               placeholder="Contoh: Tugas Akhir Semester"
                               required>
                    </div>
                    @error('judul')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi Tugas
                    </label>
                    <div class="relative">
                        <div class="absolute top-3 left-3 pointer-events-none">
                            <i class="fas fa-align-left text-gray-400"></i>
                        </div>
                        <textarea name="deskripsi" 
                                  id="deskripsi" 
                                  rows="4"
                                  class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('deskripsi') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                  placeholder="Deskripsikan detail tugas yang harus dikerjakan...">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                    </div>
                    @error('deskripsi')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Deadline -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Deadline
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                            <input type="date" 
                                   name="deadline" 
                                   id="deadline" 
                                   value="{{ old('deadline', $tugas->deadline->format('Y-m-d')) }}"
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('deadline') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                   required>
                        </div>
                        @error('deadline')
                            <div class="mt-2 flex items-center text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div>
                        <label for="jam_deadline" class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Deadline (Opsional)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                            <input type="time" 
                                   name="jam_deadline" 
                                   id="jam_deadline" 
                                   value="{{ old('jam_deadline', $tugas->jam_deadline ? \Carbon\Carbon::parse($tugas->jam_deadline)->format('H:i') : '') }}"
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('jam_deadline') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
                        </div>
                        @error('jam_deadline')
                            <div class="mt-2 flex items-center text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Status dan Prioritas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Status Tugas
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-flag text-gray-400"></i>
                            </div>
                            <select name="status" 
                                    id="status" 
                                    class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('status') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                    required>
                                <option value="">Pilih Status</option>
                                <option value="belum_dikerjakan" {{ old('status', $tugas->status) == 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                                <option value="sedang_dikerjakan" {{ old('status', $tugas->status) == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                                <option value="selesai" {{ old('status', $tugas->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        @error('status')
                            <div class="mt-2 flex items-center text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div>
                        <label for="prioritas" class="block text-sm font-medium text-gray-700 mb-2">
                            Prioritas
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-exclamation-triangle text-gray-400"></i>
                            </div>
                            <select name="prioritas" 
                                    id="prioritas" 
                                    class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('prioritas') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                    required>
                                <option value="">Pilih Prioritas</option>
                                <option value="1" {{ old('prioritas', $tugas->prioritas) == '1' ? 'selected' : '' }}>Rendah</option>
                                <option value="2" {{ old('prioritas', $tugas->prioritas) == '2' ? 'selected' : '' }}>Sedang</option>
                                <option value="3" {{ old('prioritas', $tugas->prioritas) == '3' ? 'selected' : '' }}>Tinggi</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        @error('prioritas')
                            <div class="mt-2 flex items-center text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <a href="{{ route('tugas.show', $tugas) }}" class="px-4 py-2 text-gray-600 hover:text-gray-900 transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Perbarui Tugas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection


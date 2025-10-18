@extends('layouts.app')

@section('title', 'Edit Mata Kuliah - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Mata Kuliah</h1>
                <p class="text-gray-600">Perbarui informasi mata kuliah</p>
            </div>
            <div>
                <a href="{{ route('mata-kuliah.index') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg border border-gray-200">
        <form action="{{ route('mata-kuliah.update', $mataKuliah) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="p-6 space-y-6">
                <!-- Nama Mata Kuliah -->
                <div>
                    <label for="nama_matkul" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Mata Kuliah
                    </label>
                    <input type="text" 
                           name="nama_matkul" 
                           id="nama_matkul" 
                           value="{{ old('nama_matkul', $mataKuliah->nama_matkul) }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_matkul') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                           placeholder="Contoh: Kecerdasan Buatan"
                           required>
                    @error('nama_matkul')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nama Dosen -->
                <div>
                    <label for="nama_dosen" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Dosen
                    </label>
                    <input type="text" 
                           name="nama_dosen" 
                           id="nama_dosen" 
                           value="{{ old('nama_dosen', $mataKuliah->nama_dosen) }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_dosen') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                           placeholder="Contoh: Dr. Budi Santoso"
                           required>
                    @error('nama_dosen')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- SKS -->
                <div>
                    <label for="sks" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah SKS
                    </label>
                    <select name="sks" 
                            id="sks" 
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('sks') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                            required>
                        <option value="">Pilih jumlah SKS</option>
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" {{ old('sks', $mataKuliah->sks) == $i ? 'selected' : '' }}>
                                {{ $i }} SKS
                            </option>
                        @endfor
                    </select>
                    @error('sks')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Semester -->
                <div>
                    <label for="semester" class="block text-sm font-medium text-gray-700 mb-2">
                        Semester
                    </label>
                    <select name="semester" 
                            id="semester" 
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('semester') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                            required>
                        <option value="">Pilih semester</option>
                        @for($i = 1; $i <= 8; $i++)
                            <option value="{{ $i }}" {{ old('semester', $mataKuliah->semester) == $i ? 'selected' : '' }}>
                                Semester {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('semester')
                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <a href="{{ route('mata-kuliah.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-900 transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Perbarui Mata Kuliah
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Edit Jadwal - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Edit Jadwal</h1>
                <p class="text-blue-100 text-lg">Perbarui informasi jadwal kuliah</p>
            </div>
            <div>
                <a href="{{ route('jadwal.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="card">
        <form action="{{ route('jadwal.update', $jadwal) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-8">
                <!-- Mata Kuliah -->
                <div>
                    <label for="mata_kuliah_id" class="form-label">
                        <i class="fas fa-book mr-2 text-blue-600"></i>
                        Mata Kuliah
                    </label>
                    <select name="mata_kuliah_id" 
                            id="mata_kuliah_id" 
                            class="form-input @error('mata_kuliah_id') border-red-300 focus:ring-red-500 @enderror"
                            required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($mataKuliahs as $mataKuliah)
                            <option value="{{ $mataKuliah->id }}" {{ old('mata_kuliah_id', $jadwal->mata_kuliah_id) == $mataKuliah->id ? 'selected' : '' }}>
                                {{ $mataKuliah->nama_matkul }} - {{ $mataKuliah->nama_dosen }}
                            </option>
                        @endforeach
                    </select>
                    @error('mata_kuliah_id')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Hari -->
                <div>
                    <label for="hari" class="form-label">
                        <i class="fas fa-calendar-day mr-2 text-green-600"></i>
                        Hari
                    </label>
                    <select name="hari" 
                            id="hari" 
                            class="form-input @error('hari') border-red-300 focus:ring-red-500 @enderror"
                            required>
                        <option value="">Pilih Hari</option>
                        @foreach($hariOptions as $key => $value)
                            <option value="{{ $key }}" {{ old('hari', $jadwal->hari) == $key ? 'selected' : '' }}>{{ $value }}</option>
                        @endforeach
                    </select>
                    @error('hari')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Waktu -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Jam Mulai -->
                    <div>
                        <label for="jam_mulai" class="form-label">
                            <i class="fas fa-clock mr-2 text-purple-600"></i>
                            Jam Mulai
                        </label>
                        <input type="time" 
                               name="jam_mulai" 
                               id="jam_mulai" 
                               value="{{ old('jam_mulai', $jadwal->jam_mulai->format('H:i')) }}"
                               class="form-input @error('jam_mulai') border-red-300 focus:ring-red-500 @enderror"
                               required>
                        @error('jam_mulai')
                            <div class="mt-2 flex items-center text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Jam Selesai -->
                    <div>
                        <label for="jam_selesai" class="form-label">
                            <i class="fas fa-clock mr-2 text-orange-600"></i>
                            Jam Selesai
                        </label>
                        <input type="time" 
                               name="jam_selesai" 
                               id="jam_selesai" 
                               value="{{ old('jam_selesai', $jadwal->jam_selesai->format('H:i')) }}"
                               class="form-input @error('jam_selesai') border-red-300 focus:ring-red-500 @enderror"
                               required>
                        @error('jam_selesai')
                            <div class="mt-2 flex items-center text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Ruangan -->
                <div>
                    <label for="ruangan" class="form-label">
                        <i class="fas fa-map-marker-alt mr-2 text-red-600"></i>
                        Ruangan
                    </label>
                    <input type="text" 
                           name="ruangan" 
                           id="ruangan" 
                           value="{{ old('ruangan', $jadwal->ruangan) }}"
                           class="form-input @error('ruangan') border-red-300 focus:ring-red-500 @enderror"
                           placeholder="Contoh: Gedung A Ruang 301"
                           required>
                    @error('ruangan')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-10 flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('jadwal.index') }}" class="btn-secondary">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    Perbarui Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
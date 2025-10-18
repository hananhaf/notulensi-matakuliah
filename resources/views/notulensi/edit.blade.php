@extends('layouts.app')

@section('title', 'Edit Notulensi - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Edit Notulensi</h1>
                <p class="text-blue-100 text-lg">Perbarui notulensi perkuliahan Anda</p>
            </div>
            <div>
                <a href="{{ route('notulensi.show', $notulensi) }}" class="btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="card">
        <form action="{{ route('notulensi.update', $notulensi) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-8">
                <!-- Jadwal Kuliah -->
                <div>
                    <label for="jadwal_id" class="form-label">
                        <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>
                        Jadwal Kuliah
                    </label>
                    <select name="jadwal_id" 
                            id="jadwal_id" 
                            class="form-input @error('jadwal_id') border-red-300 focus:ring-red-500 @enderror"
                            required>
                        <option value="">Pilih Jadwal Kuliah</option>
                        @foreach($jadwals as $jadwal)
                            <option value="{{ $jadwal->id }}" {{ old('jadwal_id', $notulensi->jadwal_id) == $jadwal->id ? 'selected' : '' }}>
                                {{ $jadwal->mataKuliah->nama_matkul }} - {{ $jadwal->hari }} {{ $jadwal->waktu }} ({{ $jadwal->ruangan }})
                            </option>
                        @endforeach
                    </select>
                    @error('jadwal_id')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Tanggal Kuliah -->
                <div>
                    <label for="tanggal_kuliah" class="form-label">
                        <i class="fas fa-calendar-day mr-2 text-green-600"></i>
                        Tanggal Kuliah
                    </label>
                    <input type="date" 
                           name="tanggal_kuliah" 
                           id="tanggal_kuliah" 
                           value="{{ old('tanggal_kuliah', $notulensi->tanggal_kuliah->format('Y-m-d')) }}"
                           class="form-input @error('tanggal_kuliah') border-red-300 focus:ring-red-500 @enderror"
                           required>
                    @error('tanggal_kuliah')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Judul Notulensi -->
                <div>
                    <label for="judul" class="form-label">
                        <i class="fas fa-heading mr-2 text-purple-600"></i>
                        Judul Notulensi
                    </label>
                    <input type="text" 
                           name="judul" 
                           id="judul" 
                           value="{{ old('judul', $notulensi->judul) }}"
                           class="form-input @error('judul') border-red-300 focus:ring-red-500 @enderror"
                           placeholder="Contoh: Pertemuan 3: Algoritma Genetika"
                           required>
                    @error('judul')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Isi Notulensi -->
                <div>
                    <label for="isi" class="form-label">
                        <i class="fas fa-edit mr-2 text-orange-600"></i>
                        Isi Notulensi
                    </label>
                    <textarea name="isi" 
                              id="isi" 
                              rows="20"
                              class="form-input @error('isi') border-red-300 focus:ring-red-500 @enderror"
                              placeholder="Tuliskan isi notulensi Anda di sini..."
                              required>{{ old('isi', $notulensi->isi) }}</textarea>
                    <div class="mt-2 text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Tips: Gunakan paragraf yang jelas dan terstruktur untuk notulensi yang mudah dibaca
                    </div>
                    @error('isi')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-10 flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('notulensi.show', $notulensi) }}" class="btn-secondary">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    Perbarui Notulensi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
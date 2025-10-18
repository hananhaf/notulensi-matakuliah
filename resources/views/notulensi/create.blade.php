@extends('layouts.app')

@section('title', 'Tambah Notulensi - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Tambah Notulensi</h1>
                <p class="text-blue-100 text-lg">Buat notulensi untuk perkuliahan Anda</p>
            </div>
            <div>
                <a href="{{ route('notulensi.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

    <!-- Progress Steps -->
    <div class="mb-8">
        <div class="flex items-center justify-center space-x-8">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
                <span class="ml-3 text-sm font-semibold text-gray-700">Pilih Jadwal</span>
            </div>
            <div class="w-16 h-1 bg-blue-200 rounded"></div>
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-200 text-gray-500 rounded-full flex items-center justify-center font-bold">2</div>
                <span class="ml-3 text-sm font-semibold text-gray-500">Isi Detail</span>
            </div>
            <div class="w-16 h-1 bg-blue-200 rounded"></div>
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-200 text-gray-500 rounded-full flex items-center justify-center font-bold">3</div>
                <span class="ml-3 text-sm font-semibold text-gray-500">Simpan</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form -->
        <div class="lg:col-span-2">
            <div class="card">
                <form action="{{ route('notulensi.store') }}" method="POST" id="notulensiForm">
                    @csrf
                    
                    <div class="space-y-8">
                        <!-- Step 1: Jadwal Kuliah -->
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl p-6 border border-blue-200">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-calendar-alt text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Pilih Jadwal Kuliah</h3>
                                    <p class="text-gray-600">Pilih mata kuliah yang akan dibuat notulensinya</p>
                                </div>
                            </div>
                            
                            <div>
                                <label for="jadwal_id" class="form-label">
                                    <i class="fas fa-book mr-2 text-blue-600"></i>
                                    Mata Kuliah & Jadwal
                                </label>
                                
                                @if($jadwals->count() > 0)
                                    <div class="relative">
                                        <select name="jadwal_id" 
                                                id="jadwal_id" 
                                                class="form-input @error('jadwal_id') border-red-300 focus:ring-red-500 @enderror"
                                                required>
                                            <option value="">-- Pilih Jadwal Kuliah --</option>
                                            @foreach($jadwals as $jadwal)
                                                <option value="{{ $jadwal->id }}" {{ old('jadwal_id') == $jadwal->id ? 'selected' : '' }}>
                                                    {{ $jadwal->mataKuliah->nama_matkul }} - {{ $jadwal->hari }} {{ $jadwal->waktu }} ({{ $jadwal->ruangan }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <i class="fas fa-chevron-down text-gray-400"></i>
                                        </div>
                                    </div>
                                    
                                    <!-- Preview Selected Jadwal -->
                                    <div id="jadwal-preview" class="mt-4 p-4 bg-white rounded-xl border border-gray-200 shadow-sm hidden">
                                        <div class="flex items-center mb-3">
                                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-book text-blue-600"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900" id="preview-matkul">-</h4>
                                                <p class="text-sm text-gray-600" id="preview-dosen">-</p>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4 text-sm">
                                            <div class="flex items-center">
                                                <i class="fas fa-calendar-day text-green-600 mr-2"></i>
                                                <span id="preview-hari">-</span>
                                            </div>
                                            <div class="flex items-center">
                                                <i class="fas fa-clock text-purple-600 mr-2"></i>
                                                <span id="preview-waktu">-</span>
                                            </div>
                                            <div class="flex items-center">
                                                <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                                                <span id="preview-ruangan">-</span>
                                            </div>
                                            <div class="flex items-center">
                                                <i class="fas fa-graduation-cap text-orange-600 mr-2"></i>
                                                <span id="preview-sks">- SKS</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="p-6 bg-yellow-50 border border-yellow-200 rounded-xl">
                                        <div class="flex items-center">
                                            <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                                            <div>
                                                <h4 class="font-semibold text-yellow-800">Belum ada jadwal kuliah</h4>
                                                <p class="text-sm text-yellow-700 mt-1">Anda perlu menambahkan jadwal kuliah terlebih dahulu</p>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex space-x-3">
                                            <a href="{{ route('jadwal.create') }}" class="btn-primary text-sm">
                                                <i class="fas fa-plus mr-2"></i>
                                                Tambah Jadwal
                                            </a>
                                            <a href="{{ route('mata-kuliah.create') }}" class="btn-secondary text-sm">
                                                <i class="fas fa-book mr-2"></i>
                                                Tambah Mata Kuliah
                                            </a>
                                        </div>
                                    </div>
                                @endif
                                
                                @error('jadwal_id')
                                    <div class="mt-2 flex items-center text-red-600">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                                
                                @if($jadwals->count() > 0)
                                    <div class="mt-2 text-xs text-gray-500">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Pilih jadwal kuliah yang sesuai dengan mata kuliah yang akan dibuat notulensinya
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Step 2: Detail Notulensi -->
                        <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-2xl p-6 border border-purple-200">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-edit text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Detail Notulensi</h3>
                                    <p class="text-gray-600">Isi informasi dan konten notulensi</p>
                                </div>
                            </div>
                            
                            <div class="space-y-8">
                                <!-- Tanggal Kuliah -->
                                <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
                                    <div class="flex items-center mb-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-calendar-day text-green-600"></i>
                                        </div>
                                        <div>
                                            <label for="tanggal_kuliah" class="form-label mb-0">
                                                Tanggal Kuliah
                                            </label>
                                            <p class="text-xs text-gray-500">Kapan kuliah dilaksanakan?</p>
                                        </div>
                                    </div>
                                    <input type="date" 
                                           name="tanggal_kuliah" 
                                           id="tanggal_kuliah" 
                                           value="{{ old('tanggal_kuliah') }}"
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
                                <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
                                    <div class="flex items-center mb-3">
                                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-heading text-purple-600"></i>
                                        </div>
                                        <div>
                                            <label for="judul" class="form-label mb-0">
                                                Judul Notulensi
                                            </label>
                                            <p class="text-xs text-gray-500">Beri judul yang deskriptif dan mudah diingat</p>
                                        </div>
                                    </div>
                                    <input type="text" 
                                           name="judul" 
                                           id="judul" 
                                           value="{{ old('judul') }}"
                                           class="form-input @error('judul') border-red-300 focus:ring-red-500 @enderror"
                                           placeholder="Contoh: Pertemuan 3: Algoritma Genetika"
                                           required>
                                    <div class="mt-2 flex items-center text-blue-600">
                                        <i class="fas fa-lightbulb mr-2"></i>
                                        <span class="text-xs">Tips: Gunakan format "Pertemuan X: Topik Materi" untuk konsistensi</span>
                                    </div>
                                    @error('judul')
                                        <div class="mt-2 flex items-center text-red-600">
                                            <i class="fas fa-exclamation-circle mr-2"></i>
                                            <span class="text-sm">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>

                                <!-- Isi Notulensi -->
                                <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
                                    <div class="flex items-center mb-3">
                                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-file-alt text-orange-600"></i>
                                        </div>
                                        <div>
                                            <label for="isi" class="form-label mb-0">
                                                Isi Notulensi
                                            </label>
                                            <p class="text-xs text-gray-500">Tuliskan konten notulensi dengan struktur yang jelas</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Character Counter -->
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs text-gray-500">Konten notulensi</span>
                                        <span class="text-xs text-gray-400" id="char-count">0 karakter</span>
                                    </div>
                                    
                                    <textarea name="isi" 
                                              id="isi" 
                                              rows="18"
                                              class="form-input @error('isi') border-red-300 focus:ring-red-500 @enderror"
                                              placeholder="Tuliskan isi notulensi Anda di sini..."
                                              required>{{ old('isi') }}</textarea>
                                    
                                    <!-- Writing Tips -->
                                    <div class="mt-3 bg-blue-50 rounded-lg p-3 border border-blue-200">
                                        <div class="flex items-start">
                                            <i class="fas fa-info-circle text-blue-600 mr-2 mt-0.5"></i>
                                            <div class="text-xs text-blue-800">
                                                <p class="font-semibold mb-1">Tips Menulis Notulensi yang Baik:</p>
                                                <ul class="space-y-1 text-xs">
                                                    <li>• Gunakan paragraf yang jelas dan terstruktur</li>
                                                    <li>• Sertakan poin-poin penting dari materi</li>
                                                    <li>• Tambahkan contoh atau ilustrasi jika ada</li>
                                                    <li>• Catat pertanyaan atau diskusi yang penting</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @error('isi')
                                        <div class="mt-2 flex items-center text-red-600">
                                            <i class="fas fa-exclamation-circle mr-2"></i>
                                            <span class="text-sm">{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-10 flex items-center justify-between pt-6 border-t border-gray-200">
                        <a href="{{ route('notulensi.index') }}" class="btn-secondary">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Notulensi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Help -->
        <div class="lg:col-span-1">
            <div class="space-y-6">
                <!-- Tips Card -->
                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                        Tips Membuat Notulensi
                    </h3>
                    <div class="space-y-3 text-sm text-gray-600">
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Pilih jadwal yang sesuai dengan mata kuliah</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Gunakan judul yang deskriptif dan mudah diingat</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Strukturkan konten dengan paragraf yang jelas</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Sertakan poin-poin penting dari materi</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-bolt mr-2 text-blue-500"></i>
                        Aksi Cepat
                    </h3>
                    <div class="space-y-3">
                        <a href="{{ route('mata-kuliah.create') }}" class="flex items-center p-3 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">
                            <i class="fas fa-plus text-blue-600 mr-3"></i>
                            <span class="text-sm font-semibold text-blue-800">Tambah Mata Kuliah</span>
                        </a>
                        <a href="{{ route('jadwal.create') }}" class="flex items-center p-3 bg-green-50 rounded-xl hover:bg-green-100 transition-colors">
                            <i class="fas fa-calendar-plus text-green-600 mr-3"></i>
                            <span class="text-sm font-semibold text-green-800">Tambah Jadwal</span>
                        </a>
                        <a href="{{ route('notulensi.index') }}" class="flex items-center p-3 bg-purple-50 rounded-xl hover:bg-purple-100 transition-colors">
                            <i class="fas fa-list text-purple-600 mr-3"></i>
                            <span class="text-sm font-semibold text-purple-800">Lihat Semua Notulensi</span>
                        </a>
                    </div>
                </div>

                <!-- Preview Card -->
                <div class="card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-eye mr-2 text-purple-500"></i>
                        Preview
                    </h3>
                    <div class="text-sm text-gray-600">
                        <p class="mb-2">Setelah disimpan, notulensi akan:</p>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span>Tersimpan di daftar notulensi</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span>Dapat diekspor ke PDF</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-2"></i>
                                <span>Dapat diedit kapan saja</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk interaksi -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data jadwal untuk preview
    const jadwalData = {
        @foreach($jadwals as $jadwal)
        {{ $jadwal->id }}: {
            matkul: "{{ $jadwal->mataKuliah->nama_matkul }}",
            dosen: "{{ $jadwal->mataKuliah->nama_dosen }}",
            hari: "{{ $jadwal->hari }}",
            waktu: "{{ $jadwal->waktu }}",
            ruangan: "{{ $jadwal->ruangan }}",
            sks: "{{ $jadwal->mataKuliah->sks }}"
        },
        @endforeach
    };
    
    // Auto-fill tanggal hari ini jika kosong
    const tanggalInput = document.getElementById('tanggal_kuliah');
    if (!tanggalInput.value) {
        const today = new Date().toISOString().split('T')[0];
        tanggalInput.value = today;
    }
    
    // Update preview jadwal
    function updateJadwalPreview() {
        const jadwalId = document.getElementById('jadwal_id').value;
        const preview = document.getElementById('jadwal-preview');
        
        if (jadwalId && jadwalData[jadwalId]) {
            const data = jadwalData[jadwalId];
            document.getElementById('preview-matkul').textContent = data.matkul;
            document.getElementById('preview-dosen').textContent = data.dosen;
            document.getElementById('preview-hari').textContent = data.hari;
            document.getElementById('preview-waktu').textContent = data.waktu;
            document.getElementById('preview-ruangan').textContent = data.ruangan;
            document.getElementById('preview-sks').textContent = data.sks + ' SKS';
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    }
    
    // Update progress steps
    function updateProgress() {
        const jadwal = document.getElementById('jadwal_id').value;
        const judul = document.getElementById('judul').value;
        const isi = document.getElementById('isi').value;
        
        const steps = document.querySelectorAll('.w-10.h-10');
        const step1 = steps[0];
        const step2 = steps[1];
        const step3 = steps[2];
        
        if (jadwal) {
            step1.className = 'w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold';
        }
        
        if (jadwal && judul && isi) {
            step2.className = 'w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold';
            step3.className = 'w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold';
        }
    }
    
    // Character counter untuk textarea
    function updateCharCount() {
        const textarea = document.getElementById('isi');
        const counter = document.getElementById('char-count');
        const count = textarea.value.length;
        
        counter.textContent = count + ' karakter';
        
        // Change color based on length
        if (count < 50) {
            counter.className = 'text-xs text-red-400';
        } else if (count < 200) {
            counter.className = 'text-xs text-yellow-500';
        } else {
            counter.className = 'text-xs text-green-500';
        }
    }
    
    // Auto-resize textarea
    function autoResizeTextarea() {
        const textarea = document.getElementById('isi');
        textarea.style.height = 'auto';
        textarea.style.height = Math.min(textarea.scrollHeight, 400) + 'px';
    }
    
    // Event listeners
    document.getElementById('jadwal_id').addEventListener('change', function() {
        updateJadwalPreview();
        updateProgress();
    });
    document.getElementById('judul').addEventListener('input', updateProgress);
    document.getElementById('isi').addEventListener('input', function() {
        updateCharCount();
        autoResizeTextarea();
        updateProgress();
    });
    
    // Initial update
    updateJadwalPreview();
    updateProgress();
    updateCharCount();
});
</script>
@endsection
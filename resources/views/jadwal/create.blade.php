@extends('layouts.app')

@section('title', 'Tambah Jadwal - Sistem Notulensi Perkuliahan')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Tambah Jadwal</h1>
                <p class="text-gray-600">Masukkan informasi jadwal kuliah</p>
            </div>
            <div>
                <a href="{{ route('jadwal.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form action="{{ route('jadwal.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="space-y-6">
                <!-- Filter Semester -->
                <div>
                    <label for="semester_filter" class="block text-sm font-medium text-gray-700 mb-2">
                        Filter berdasarkan Semester
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-alt text-gray-400"></i>
                        </div>
                        <select name="semester_filter" 
                                id="semester_filter" 
                                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                            <option value="">Semua Semester</option>
                            @for($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}" {{ old('semester_filter') == $i ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Pilih semester untuk memfilter mata kuliah yang tersedia</p>
                </div>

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
                                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('mata_kuliah_id') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                required>
                            <option value="">Pilih Mata Kuliah</option>
                            @foreach($mataKuliahs as $mataKuliah)
                                <option value="{{ $mataKuliah->id }}" 
                                        data-semester="{{ $mataKuliah->semester }}"
                                        {{ old('mata_kuliah_id') == $mataKuliah->id ? 'selected' : '' }}>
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

                <!-- Hari -->
                <div>
                    <label for="hari" class="block text-sm font-medium text-gray-700 mb-2">
                        Hari
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-day text-gray-400"></i>
                        </div>
                        <select name="hari" 
                                id="hari" 
                                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('hari') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                required>
                            <option value="">Pilih Hari</option>
                            @foreach($hariOptions as $key => $value)
                                <option value="{{ $key }}" {{ old('hari') == $key ? 'selected' : '' }}>{{ $value }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                    </div>
                    @error('hari')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Sesi Jam -->
                <div>
                    <label for="sesi_jam" class="block text-sm font-medium text-gray-700 mb-2">
                        Sesi Jam Kuliah
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-clock text-gray-400"></i>
                        </div>
                        <select name="sesi_jam" 
                                id="sesi_jam" 
                                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('sesi_jam') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                                required>
                            <option value="">Pilih Sesi Jam</option>
                            <option value="1" {{ old('sesi_jam') == '1' ? 'selected' : '' }}>Sesi 1: 06:30 - 07:20</option>
                            <option value="2" {{ old('sesi_jam') == '2' ? 'selected' : '' }}>Sesi 2: 07:20 - 08:10</option>
                            <option value="3" {{ old('sesi_jam') == '3' ? 'selected' : '' }}>Sesi 3: 08:10 - 09:00</option>
                            <option value="4" {{ old('sesi_jam') == '4' ? 'selected' : '' }}>Sesi 4: 09:00 - 09:50</option>
                            <option value="5" {{ old('sesi_jam') == '5' ? 'selected' : '' }}>Sesi 5: 09:50 - 10:40</option>
                            <option value="6" {{ old('sesi_jam') == '6' ? 'selected' : '' }}>Sesi 6: 10:40 - 11:30</option>
                            <option value="7" {{ old('sesi_jam') == '7' ? 'selected' : '' }}>Sesi 7: 12:30 - 13:20</option>
                            <option value="8" {{ old('sesi_jam') == '8' ? 'selected' : '' }}>Sesi 8: 13:20 - 14:10</option>
                            <option value="9" {{ old('sesi_jam') == '9' ? 'selected' : '' }}>Sesi 9: 14:10 - 15:00</option>
                            <option value="10" {{ old('sesi_jam') == '10' ? 'selected' : '' }}>Sesi 10: 15:30 - 16:20</option>
                            <option value="11" {{ old('sesi_jam') == '11' ? 'selected' : '' }}>Sesi 11: 16:20 - 17:10</option>
                            <option value="12" {{ old('sesi_jam') == '12' ? 'selected' : '' }}>Sesi 12: 17:10 - 18:00</option>
                            <option value="13" {{ old('sesi_jam') == '13' ? 'selected' : '' }}>Sesi *13: 18:30 - 19:20 (Opsional)</option>
                            <option value="14" {{ old('sesi_jam') == '14' ? 'selected' : '' }}>Sesi *14: 19:20 - 20:10 (Opsional)</option>
                            <option value="15" {{ old('sesi_jam') == '15' ? 'selected' : '' }}>Sesi *15: 20:10 - 21:00 (Opsional)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                    </div>
                    @error('sesi_jam')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                    
                    <!-- Info Pedoman Jam -->
                    <div class="mt-2 p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-600 mt-0.5 mr-2"></i>
                            <div class="text-sm text-blue-800">
                                <p class="font-medium">Tips:</p>
                                <ul class="mt-1 space-y-1 text-xs">
                                    <li>• Pilih sesi jam sesuai dengan pedoman jam kuliah</li>
                                    <li>• Sesi 1-6: Pagi (06:30-11:30)</li>
                                    <li>• Sesi 7-9: Siang (12:30-15:00)</li>
                                    <li>• Sesi 10-12: Sore (15:30-18:00)</li>
                                    <li>• Sesi *13-*15: Malam opsional (18:30-21:00)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Multiple Sesi (Opsional) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Multiple Sesi (Opsional)
                    </label>
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="flex items-start">
                            <i class="fas fa-lightbulb text-yellow-600 mt-0.5 mr-2"></i>
                            <div class="text-sm text-gray-700">
                                <p class="font-medium">Untuk kelas yang berlangsung beberapa sesi berturut-turut:</p>
                                <p class="mt-1 text-xs">Contoh: Kelas 3 jam = Sesi 1-3 (06:30-09:00), Kelas 2 jam = Sesi 4-5 (09:00-10:40)</p>
                                <div class="mt-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" id="multiple_sesi" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                        <span class="ml-2 text-sm">Gunakan multiple sesi</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Multiple Sesi Input (Hidden by default) -->
                        <div id="multiple_sesi_input" class="mt-4 hidden">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="sesi_awal" class="block text-xs font-medium text-gray-600 mb-1">Sesi Awal</label>
                                    <select name="sesi_awal" id="sesi_awal" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                        <option value="">Pilih sesi awal</option>
                                        @for($i = 1; $i <= 15; $i++)
                                            <option value="{{ $i }}">Sesi {{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div>
                                    <label for="sesi_akhir" class="block text-xs font-medium text-gray-600 mb-1">Sesi Akhir</label>
                                    <select name="sesi_akhir" id="sesi_akhir" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                        <option value="">Pilih sesi akhir</option>
                                        @for($i = 1; $i <= 15; $i++)
                                            <option value="{{ $i }}">Sesi {{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div id="waktu_preview" class="mt-2 p-2 bg-white rounded border text-sm text-gray-600 hidden">
                                <i class="fas fa-clock mr-1"></i>
                                <span id="waktu_text"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hidden inputs for jam_mulai and jam_selesai -->
                <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}">
                <input type="hidden" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai') }}">

                <!-- Ruangan -->
                <div>
                    <label for="ruangan" class="block text-sm font-medium text-gray-700 mb-2">
                        Ruangan
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-map-marker-alt text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="ruangan" 
                               id="ruangan" 
                               value="{{ old('ruangan') }}"
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 @error('ruangan') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror"
                               placeholder="Contoh: Gedung A Ruang 301"
                               required>
                    </div>
                    @error('ruangan')
                        <div class="mt-2 flex items-center text-red-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span class="text-sm">{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('jadwal.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Filter mata kuliah berdasarkan semester
document.getElementById('semester_filter').addEventListener('change', function() {
    const selectedSemester = this.value;
    const mataKuliahSelect = document.getElementById('mata_kuliah_id');
    const options = mataKuliahSelect.querySelectorAll('option');
    
    // Reset mata kuliah selection
    mataKuliahSelect.value = '';
    
    options.forEach(option => {
        if (option.value === '') {
            // Keep the default option
            option.style.display = 'block';
        } else {
            const semester = option.getAttribute('data-semester');
            if (selectedSemester === '' || semester === selectedSemester) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        }
    });
});

// Data sesi jam kuliah
const sesiJam = {
    1: { mulai: '06:30', selesai: '07:20' },
    2: { mulai: '07:20', selesai: '08:10' },
    3: { mulai: '08:10', selesai: '09:00' },
    4: { mulai: '09:00', selesai: '09:50' },
    5: { mulai: '09:50', selesai: '10:40' },
    6: { mulai: '10:40', selesai: '11:30' },
    7: { mulai: '12:30', selesai: '13:20' },
    8: { mulai: '13:20', selesai: '14:10' },
    9: { mulai: '14:10', selesai: '15:00' },
    10: { mulai: '15:30', selesai: '16:20' },
    11: { mulai: '16:20', selesai: '17:10' },
    12: { mulai: '17:10', selesai: '18:00' },
    13: { mulai: '18:30', selesai: '19:20' },
    14: { mulai: '19:20', selesai: '20:10' },
    15: { mulai: '20:10', selesai: '21:00' }
};

// Update waktu berdasarkan sesi yang dipilih
document.getElementById('sesi_jam').addEventListener('change', function() {
    const sesi = this.value;
    const jamMulaiInput = document.getElementById('jam_mulai');
    const jamSelesaiInput = document.getElementById('jam_selesai');
    
    if (sesi && sesiJam[sesi]) {
        jamMulaiInput.value = sesiJam[sesi].mulai;
        jamSelesaiInput.value = sesiJam[sesi].selesai;
    } else {
        jamMulaiInput.value = '';
        jamSelesaiInput.value = '';
    }
});

// Toggle multiple sesi
document.getElementById('multiple_sesi').addEventListener('change', function() {
    const multipleInput = document.getElementById('multiple_sesi_input');
    const sesiJamSelect = document.getElementById('sesi_jam');
    
    if (this.checked) {
        multipleInput.classList.remove('hidden');
        sesiJamSelect.required = false;
    } else {
        multipleInput.classList.add('hidden');
        sesiJamSelect.required = true;
        // Reset multiple sesi inputs
        document.getElementById('sesi_awal').value = '';
        document.getElementById('sesi_akhir').value = '';
        document.getElementById('waktu_preview').classList.add('hidden');
    }
});

// Update waktu preview untuk multiple sesi
function updateMultipleSesiPreview() {
    const sesiAwal = document.getElementById('sesi_awal').value;
    const sesiAkhir = document.getElementById('sesi_akhir').value;
    const preview = document.getElementById('waktu_preview');
    const waktuText = document.getElementById('waktu_text');
    
    if (sesiAwal && sesiAkhir && sesiJam[sesiAwal] && sesiJam[sesiAkhir]) {
        const jamMulai = sesiJam[sesiAwal].mulai;
        const jamSelesai = sesiJam[sesiAkhir].selesai;
        
        waktuText.textContent = `${jamMulai} - ${jamSelesai}`;
        preview.classList.remove('hidden');
        
        // Update hidden inputs
        document.getElementById('jam_mulai').value = jamMulai;
        document.getElementById('jam_selesai').value = jamSelesai;
    } else {
        preview.classList.add('hidden');
    }
}

document.getElementById('sesi_awal').addEventListener('change', updateMultipleSesiPreview);
document.getElementById('sesi_akhir').addEventListener('change', updateMultipleSesiPreview);

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const multipleSesi = document.getElementById('multiple_sesi').checked;
    const sesiJam = document.getElementById('sesi_jam').value;
    const sesiAwal = document.getElementById('sesi_awal').value;
    const sesiAkhir = document.getElementById('sesi_akhir').value;
    
    if (multipleSesi) {
        if (!sesiAwal || !sesiAkhir) {
            e.preventDefault();
            alert('Pilih sesi awal dan sesi akhir untuk multiple sesi');
            return;
        }
        if (parseInt(sesiAwal) >= parseInt(sesiAkhir)) {
            e.preventDefault();
            alert('Sesi awal harus lebih kecil dari sesi akhir');
            return;
        }
    } else {
        if (!sesiJam) {
            e.preventDefault();
            alert('Pilih sesi jam kuliah');
            return;
        }
    }
});
</script>
@endsection
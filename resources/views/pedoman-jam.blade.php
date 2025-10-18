@extends('layouts.app')

@section('title', 'Pedoman Jam Kuliah - Sistem Notulensi Perkuliahan')

@section('content')
<!-- Page Header -->
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pedoman Jam Kuliah</h1>
            <p class="text-gray-600">Referensi waktu untuk input jadwal kuliah</p>
        </div>
        <div>
            <a href="{{ route('jadwal.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Buat Jadwal Baru
            </a>
        </div>
    </div>
</div>

<!-- Pedoman Jam Kuliah -->
<div class="bg-white rounded-lg border border-gray-200 shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-900 flex items-center">
            <i class="fas fa-clock mr-3 text-blue-600"></i>
            Jadwal Jam Kuliah Harian
        </h2>
        <p class="text-sm text-gray-600 mt-1">Gunakan tabel ini sebagai referensi saat membuat jadwal kuliah</p>
    </div>
    
    <div class="p-6">
        <!-- Tabel Jam Kuliah -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-yellow-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Jam ke
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Waktu Mulai
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Waktu Selesai
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Keterangan
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Sesi Pagi -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">1</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">06:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">07:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Pagi</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">2</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">07:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08:10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Pagi</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">3</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">08:10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">09:00</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Pagi</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">4</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">09:00</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">09:50</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Pagi</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">5</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">09:50</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">10:40</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Pagi</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">6</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">10:40</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">11:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Pagi</td>
                    </tr>
                    
                    <!-- Sholat Dhuhur & Istirahat -->
                    <tr class="bg-blue-50 hover:bg-blue-100">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-900">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-900">11:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-900">12:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-700 font-medium">Sholat Dhuhur Berjamaah & Istirahat</td>
                    </tr>
                    
                    <!-- Sesi Siang -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">7</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">12:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">13:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Siang</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">8</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">13:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">14:10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Siang</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">9</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">14:10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15:00</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Siang</td>
                    </tr>
                    
                    <!-- Sholat Ashar -->
                    <tr class="bg-blue-50 hover:bg-blue-100">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-900">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-900">15:00</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-900">15:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-700 font-medium">Sholat Ashar Berjamaah</td>
                    </tr>
                    
                    <!-- Sesi Sore -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">16:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Sore</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">11</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">16:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">17:10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Sore</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">12</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">17:10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">18:00</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sesi Sore</td>
                    </tr>
                    
                    <!-- Sholat Maghrib -->
                    <tr class="bg-blue-50 hover:bg-blue-100">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-900">-</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-900">18:00</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-900">18:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-700 font-medium">Sholat Maghrib</td>
                    </tr>
                    
                    <!-- Sesi Malam (Opsional) -->
                    <tr class="hover:bg-gray-50 bg-orange-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-orange-900">*13</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-900">18:30</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-900">19:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-700 font-medium">Sesi Malam (Opsional)</td>
                    </tr>
                    <tr class="hover:bg-gray-50 bg-orange-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-orange-900">*14</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-900">19:20</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-900">20:10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-700 font-medium">Sesi Malam (Opsional)</td>
                    </tr>
                    <tr class="hover:bg-gray-50 bg-orange-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-orange-900">*15</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-900">20:10</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-900">21:00</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-orange-700 font-medium">Sesi Malam (Opsional)</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Catatan -->
        <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-900 mb-2 flex items-center">
                <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                Catatan Penting
            </h3>
            <ul class="text-sm text-gray-700 space-y-1">
                <li>• Waktu perkuliahan untuk Program S2 dan S3 menyesuaikan dengan jadwal kuliah yang selama ini berjalan</li>
                <li>• Sesi dengan tanda (*) adalah sesi opsional untuk program khusus</li>
                <li>• Waktu sholat dan istirahat tidak dapat digunakan untuk jadwal kuliah</li>
                <li>• Gunakan waktu yang tepat sesuai dengan sesi yang tersedia</li>
            </ul>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
    <a href="{{ route('jadwal.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-lg transition-colors text-center">
        <i class="fas fa-plus text-2xl mb-2"></i>
        <div class="font-semibold">Buat Jadwal Baru</div>
        <div class="text-sm opacity-90">Gunakan pedoman ini untuk membuat jadwal</div>
    </a>
    
    <a href="{{ route('jadwal.index') }}" class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-lg transition-colors text-center">
        <i class="fas fa-calendar-alt text-2xl mb-2"></i>
        <div class="font-semibold">Lihat Jadwal</div>
        <div class="text-sm opacity-90">Kelola jadwal yang sudah ada</div>
    </a>
    
    <a href="{{ route('mata-kuliah.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white p-4 rounded-lg transition-colors text-center">
        <i class="fas fa-book text-2xl mb-2"></i>
        <div class="font-semibold">Mata Kuliah</div>
        <div class="text-sm opacity-90">Kelola daftar mata kuliah</div>
    </a>
</div>

<!-- Back Button -->
<div class="mt-6">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>
        Kembali ke Dashboard
    </a>
</div>
@endsection

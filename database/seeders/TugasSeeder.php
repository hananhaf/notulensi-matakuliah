<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tugas;
use App\Models\MataKuliah;
use Carbon\Carbon;

class TugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mataKuliahs = MataKuliah::all();
        
        if ($mataKuliahs->isEmpty()) {
            $this->command->info('Tidak ada mata kuliah yang tersedia. Jalankan MataKuliahSeeder terlebih dahulu.');
            return;
        }

        $tugass = [
            [
                'mata_kuliah_id' => $mataKuliahs->first()->id,
                'judul' => 'Implementasi Algoritma Machine Learning',
                'deskripsi' => 'Implementasikan algoritma machine learning menggunakan Python untuk klasifikasi data. Gunakan dataset yang disediakan dan bandingkan performa beberapa algoritma.',
                'deadline' => Carbon::now()->addDays(7),
                'jam_deadline' => '23:59',
                'status' => 'belum_dikerjakan',
                'prioritas' => 3
            ],
            [
                'mata_kuliah_id' => $mataKuliahs->first()->id,
                'judul' => 'Proyek Website E-commerce',
                'deskripsi' => 'Buat website e-commerce lengkap dengan fitur CRUD produk, keranjang belanja, dan sistem pembayaran. Gunakan framework Laravel dan Bootstrap.',
                'deadline' => Carbon::now()->addDays(14),
                'jam_deadline' => '23:59',
                'status' => 'sedang_dikerjakan',
                'prioritas' => 2
            ],
            [
                'mata_kuliah_id' => $mataKuliahs->first()->id,
                'judul' => 'Desain Database Sistem Perpustakaan',
                'deskripsi' => 'Desain database untuk sistem perpustakaan dengan ERD, normalisasi, dan implementasi menggunakan MySQL. Sertakan laporan analisis.',
                'deadline' => Carbon::now()->addDays(5),
                'jam_deadline' => '16:00',
                'status' => 'belum_dikerjakan',
                'prioritas' => 3
            ],
            [
                'mata_kuliah_id' => $mataKuliahs->first()->id,
                'judul' => 'Analisis Kompleksitas Algoritma',
                'deskripsi' => 'Analisis kompleksitas waktu dan ruang dari algoritma sorting dan searching. Implementasikan dalam bahasa C++ dan bandingkan performanya.',
                'deadline' => Carbon::now()->addDays(10),
                'jam_deadline' => '23:59',
                'status' => 'belum_dikerjakan',
                'prioritas' => 2
            ],
            [
                'mata_kuliah_id' => $mataKuliahs->first()->id,
                'judul' => 'Studi Kasus Implementasi ERP',
                'deskripsi' => 'Studi kasus implementasi sistem ERP di perusahaan. Analisis kebutuhan, proses bisnis, dan dampak implementasi.',
                'deadline' => Carbon::now()->addDays(21),
                'jam_deadline' => '23:59',
                'status' => 'selesai',
                'prioritas' => 1
            ],
            [
                'mata_kuliah_id' => $mataKuliahs->first()->id,
                'judul' => 'Presentasi Paper Deep Learning',
                'deskripsi' => 'Presentasikan paper tentang deep learning yang telah dipilih. Siapkan slide presentasi dan demo implementasi.',
                'deadline' => Carbon::now()->addDays(3),
                'jam_deadline' => '10:00',
                'status' => 'sedang_dikerjakan',
                'prioritas' => 3
            ]
        ];

        foreach ($tugass as $tugas) {
            Tugas::create($tugas);
        }

        $this->command->info('TugasSeeder berhasil dijalankan!');
    }
}

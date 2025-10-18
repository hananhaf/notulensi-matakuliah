<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MataKuliah;
use App\Models\Jadwal;
use App\Models\Notulensi;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample Mata Kuliah
        $mataKuliahs = [
            [
                'nama_matkul' => 'Kecerdasan Buatan',
                'nama_dosen' => 'Dr. Budi Santoso',
                'sks' => 3,
                'semester' => 6,
            ],
            [
                'nama_matkul' => 'Pemrograman Web',
                'nama_dosen' => 'Prof. Dr. Siti Aminah',
                'sks' => 3,
                'semester' => 5,
            ],
            [
                'nama_matkul' => 'Basis Data',
                'nama_dosen' => 'Dr. Ahmad Wijaya',
                'sks' => 3,
                'semester' => 4,
            ],
            [
                'nama_matkul' => 'Algoritma dan Struktur Data',
                'nama_dosen' => 'Dr. Maria Magdalena',
                'sks' => 4,
                'semester' => 3,
            ],
            [
                'nama_matkul' => 'Sistem Informasi',
                'nama_dosen' => 'Dr. John Doe',
                'sks' => 3,
                'semester' => 7,
            ],
        ];

        foreach ($mataKuliahs as $data) {
            $mataKuliah = MataKuliah::create($data);

            // Sample Jadwal untuk setiap mata kuliah
            $jadwal = Jadwal::create([
                'mata_kuliah_id' => $mataKuliah->id,
                'hari' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'][array_rand(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])],
                'jam_mulai' => ['08:00', '10:00', '13:00', '15:00'][array_rand(['08:00', '10:00', '13:00', '15:00'])],
                'jam_selesai' => ['10:00', '12:00', '15:00', '17:00'][array_rand(['10:00', '12:00', '15:00', '17:00'])],
                'ruangan' => 'Gedung A Ruang ' . rand(100, 500),
            ]);

            // Sample Notulensi untuk setiap jadwal
            Notulensi::create([
                'jadwal_id' => $jadwal->id,
                'tanggal_kuliah' => now()->subDays(rand(1, 30)),
                'judul' => 'Pertemuan ' . rand(1, 10) . ': ' . $mataKuliah->nama_matkul,
                'isi' => "Ini adalah contoh notulensi untuk mata kuliah " . $mataKuliah->nama_matkul . ".\n\n" .
                        "Materi yang dibahas:\n" .
                        "1. Pengenalan konsep dasar\n" .
                        "2. Implementasi praktis\n" .
                        "3. Studi kasus\n\n" .
                        "Catatan penting:\n" .
                        "- Pastikan memahami konsep dasar\n" .
                        "- Latihan mandiri diperlukan\n" .
                        "- Tugas akan diberikan minggu depan\n\n" .
                        "Dosen: " . $mataKuliah->nama_dosen,
            ]);
        }
    }
}
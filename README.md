# Sistem Notulensi Perkuliahan

Aplikasi web sederhana untuk mencatat, mengelola, dan mengekspor notulensi perkuliahan ke dalam format PDF. Dibangun menggunakan Laravel 11 dan Tailwind CSS.

## Fitur Utama

- **Dashboard**: Ringkasan jadwal kuliah hari ini dan notulensi terbaru
- **Manajemen Mata Kuliah**: CRUD untuk data mata kuliah (nama, dosen, SKS, semester)
- **Manajemen Jadwal**: CRUD untuk jadwal kuliah dengan relasi ke mata kuliah dan pedoman jam
- **Manajemen Notulensi**: CRUD untuk notulensi dengan rich text editor
- **Manajemen Tugas**: CRUD untuk tugas kuliah dengan deadline, prioritas, dan status tracking
- **Pedoman Jam Kuliah**: Referensi waktu sesi kuliah untuk input jadwal
- **Ekspor PDF**: Generate PDF dari notulensi dengan format yang rapi
- **Responsive Design**: Interface yang mobile-friendly menggunakan Tailwind CSS

## Teknologi yang Digunakan

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: SQLite (default) atau MySQL
- **PDF Generation**: barryvdh/laravel-dompdf
- **Build Tool**: Vite

## Instalasi (Mac)

### Prerequisites

- PHP 8.2 atau lebih tinggi
- Composer
- Node.js dan npm
- SQLite (default)

### Langkah-langkah Instalasi

1. **Clone atau download proyek**
   ```bash
   cd /path/to/your/project
   ```

2. **Jalankan setup otomatis**
   ```bash
   ./start.sh
   ```
   
   Script ini akan otomatis:
   - Install dependencies PHP dan Node.js
   - Setup environment
   - Setup database SQLite
   - Jalankan migrasi
   - Menambahkan data sample
   - Menjalankan server dan membuka browser

3. **Akses aplikasi**
   - Browser akan terbuka otomatis di `http://localhost:8000`
   - Atau buka manual: `http://localhost:8000`

## Struktur Database

### Tabel `mata_kuliahs`
- `id` (Primary Key)
- `nama_matkul` (String)
- `nama_dosen` (String)
- `sks` (Integer)
- `created_at`, `updated_at`

### Tabel `jadwals`
- `id` (Primary Key)
- `mata_kuliah_id` (Foreign Key)
- `hari` (String)
- `jam_mulai` (Time)
- `jam_selesai` (Time)
- `ruangan` (String)
- `created_at`, `updated_at`

### Tabel `notulensis`
- `id` (Primary Key)
- `jadwal_id` (Foreign Key)
- `tanggal_kuliah` (Date)
- `judul` (String)
- `isi` (Long Text)
- `created_at`, `updated_at`

## Cara Penggunaan

### 1. Dashboard
- Halaman utama menampilkan ringkasan jadwal hari ini
- Statistik total mata kuliah, jadwal, dan notulensi
- Akses cepat untuk menambah data baru

### 2. Mata Kuliah
- Tambah mata kuliah baru dengan informasi nama, dosen, dan SKS
- Edit atau hapus mata kuliah yang sudah ada
- Lihat detail mata kuliah beserta jadwal dan notulensi terkait

### 3. Jadwal
- Tambah jadwal kuliah dengan memilih mata kuliah
- Atur hari, waktu mulai, waktu selesai, dan ruangan
- Lihat jadwal berdasarkan hari dalam seminggu

### 4. Notulensi
- Buat notulensi baru dengan memilih jadwal kuliah
- Tulis judul dan isi notulensi
- Edit atau hapus notulensi yang sudah ada
- **Download PDF**: Klik tombol PDF untuk mengunduh notulensi dalam format PDF

## Fitur PDF

Notulensi dapat diekspor ke PDF dengan format yang rapi dan profesional:
- Header dengan informasi mata kuliah, dosen, hari, waktu, ruangan, dan tanggal
- Isi notulensi dengan formatting yang baik
- Footer dengan informasi pembuatan

## ✨ Modernisasi UI/UX

Aplikasi telah dimodernisasi dengan design yang clean dan user-friendly:

### 🎨 Fitur Design Modern:
- **Gradient Backgrounds**: Menggunakan gradient yang elegan untuk header dan komponen
- **Rounded Corners**: Border radius yang konsisten untuk tampilan yang modern
- **Shadow Effects**: Shadow yang halus untuk depth dan hierarchy
- **Hover Animations**: Transisi smooth saat hover untuk interaksi yang responsif
- **Color Coding**: Warna yang konsisten untuk setiap jenis informasi
- **Typography**: Font yang clean dan mudah dibaca
- **Card-based Layout**: Layout berbasis card untuk organisasi yang baik
- **Floating Action Buttons**: Tombol aksi yang mudah diakses
- **Responsive Design**: Tampilan yang optimal di semua ukuran layar
- **Modern Sidebar**: Sidebar dengan design yang clean dan fitur quick stats
- **Mobile-First**: Mobile menu yang konsisten dengan design desktop
- **User-Friendly Forms**: Form create notulensi dengan progress steps dan panduan yang jelas
- **Interactive Elements**: Auto-fill tanggal dan progress indicator yang responsif
- **Smart Dropdown**: Kolom jadwal dengan preview detail dan handling untuk kasus kosong

### 🚀 Cara Menjalankan dengan Tampilan Modern:
```bash
# Jalankan aplikasi dengan kolom jadwal yang sudah diperbaiki
./run-jadwal-improved.sh

# Jalankan aplikasi dengan halaman create yang sudah diperbaiki
./run-create-improved.sh

# Jalankan aplikasi dengan sidebar yang sudah diperbaiki
./run-sidebar-fixed.sh

# Jalankan aplikasi dengan tampilan modern
./run-modern.sh

# Atau gunakan script biasa
./start.sh
```

### 📱 Akses Aplikasi:
- **URL**: http://localhost:8000
- **Dashboard**: Tampilan modern dengan statistik dan quick actions
- **Mata Kuliah**: Card-based layout dengan informasi yang jelas
- **Jadwal**: Organisasi per hari dengan design yang menarik
- **Notulensi**: Layout yang clean untuk membaca dan mengelola notulensi

## Commands (Mac)

### Script yang Tersedia

```bash
# Jalankan aplikasi dengan fitur tugas (terbaru)
./run-tugas.sh

# Jalankan aplikasi dengan pedoman jam terintegrasi
./run-jadwal-pedoman.sh

# Jalankan aplikasi dengan kolom jadwal yang sudah diperbaiki
./run-jadwal-improved.sh

# Jalankan aplikasi dengan halaman create yang sudah diperbaiki
./run-create-improved.sh

# Jalankan aplikasi dengan sidebar yang sudah diperbaiki
./run-sidebar-fixed.sh

# Jalankan aplikasi dengan tampilan modern
./run-modern.sh

# Jalankan aplikasi (production mode)
./start.sh

# Jalankan aplikasi (development mode dengan asset watcher)
./dev.sh

# Testing aplikasi
./test.sh

# Database management
./db.sh backup    # Backup database
./db.sh restore   # Restore database dari backup
./db.sh reset     # Reset database ke kondisi awal
./db.sh list      # Tampilkan daftar backup

# Help dan dokumentasi
./help.sh
```

```bash
# Server development
php artisan serve

# Asset watcher
npm run dev

# Build assets
npm run build

# Database
php artisan migrate
php artisan db:seed
php artisan migrate:fresh
```

## Customization

### Mengubah Tema Warna
Edit konfigurasi Tailwind CSS di `resources/views/layouts/app.blade.php`:
```javascript
colors: {
  primary: {
    // Ubah warna primary sesuai keinginan
  }
}
```

### Menambah Fitur
- Tambah controller baru untuk fitur tambahan
- Buat migrasi untuk tabel baru
- Tambah route di `routes/web.php`
- Buat view dengan Tailwind CSS

## Troubleshooting

### Error "Class not found"
```bash
composer dump-autoload
```

### Error CSS tidak muncul / Styling seperti HTML biasa
Aplikasi menggunakan Tailwind CSS melalui CDN untuk memastikan styling berfungsi dengan baik. Jika Anda ingin menggunakan Vite:

1. **Untuk CDN (Default - Recommended):**
   - Aplikasi sudah dikonfigurasi untuk menggunakan Tailwind CSS melalui CDN
   - Tidak perlu build assets
   - Langsung jalankan `php artisan serve`

2. **Untuk Vite (Development):**
   ```bash
   # Install dependencies
   npm install
   
   # Jalankan development mode
   npm run dev
   
   # Atau build untuk production
   npm run build
   ```

3. **Jika ada masalah dengan Vite:**
   - Gunakan CDN (default) - tidak perlu konfigurasi tambahan
   - Atau jalankan `./restore-vite.sh` untuk mengembalikan ke konfigurasi Vite

### Error database
- Pastikan database sudah dibuat
- Cek konfigurasi di `.env`
- Jalankan `php artisan migrate:fresh` untuk reset database

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran dan dapat digunakan secara bebas.

## Kontribusi

Silakan buat issue atau pull request untuk perbaikan dan fitur baru.
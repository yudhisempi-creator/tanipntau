# TaniPantau Fullstack Application

Aplikasi monitoring lahan pertanian dan kunjungan petugas lapangan. Dibuat untuk memenuhi kualifikasi UAS Pemrograman Web.

## Struktur Project

- `backend/`: Laravel 12 (REST API & Admin Panel)
- `frontend/`: PHP Native (Public View)

## Teknologi Yang Digunakan

- **Backend**: Laravel 12, MySQL, REST API, Bootstrap 5.
- **Frontend**: PHP Native, Bootstrap 5, cURL (Consuming API).

## Cara Instalasi

### 1. Database
- Buat database baru bernama `tanipantau` di phpMyAdmin atau MySQL.

### 2. Konfigurasi Backend
- Buka folder `backend/`.
- Edit file `.env`, sesuaikan query database:
  ```env
  DB_DATABASE=tanipantau
  DB_USERNAME=root
  DB_PASSWORD=
  ```
- Jalankan perintah berikut di terminal:
  ```bash
  composer install
  php artisan key:generate
  php artisan migrate:fresh --seed
  php artisan storage:link
  php artisan serve
  ```

### 3. Konfigurasi Frontend
- Buka folder `frontend/includes/api.php`.
- Pastikan `API_BASE_URL` sesuai dengan alamat backend (Default: `http://localhost:8000/api`).

## Akun Login (Admin Panel)

- **Admin**:
  - Email: `admin@example.com`
  - Password: `password`
- **Petugas**:
  - Email: `petugas@example.com`
  - Password: `password`

## Fitur Utama

### Admin Panel (Backend)
- Dashboard Statistik (Total Petani, Lahan, Kunjungan).
- CRUD Petani (Nama, NIK, Alamat, dll).
- CRUD Lahan (Komoditas, Lokasi, Tanggal Tanam).
- Input Kunjungan (Kondisi lahan, Catatan, Foto Dokumentasi).
- Fitur update otomatis Fase Lahan saat input kunjungan.

### Frontend (User)
- Landing page dengan Hero Banner & Statistik.
- Pencarian lahan dan petani.
- Detail lahan lengkap dengan histori kunjungan petugas.
- Link Google Maps untuk lokasi lahan.

## Catatan
- Pastikan Laravel server berjalan (`php artisan serve`) agar frontend dapat mengambil data.
- Foto dokumentasi disimpan di `backend/storage/app/public/kunjungan`.

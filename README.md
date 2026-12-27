# Sistem Informasi Kelola Pemberkasan — Modul Penjadwalan Proyek

Aplikasi web Laravel 12 untuk **mengelola dan menjadwalkan proyek pengembangan aplikasi**,
dibuat dari materi **Pertemuan 6 (Bab 4): Tool Kelola dan Penjadwalan Pengembangan Aplikasi**.

Studi kasus mengikuti modul: **Proyek Pengembangan Sistem Informasi Kelola Pemberkasan**
(Tabel 4.2) dengan aktivitas A–J, durasi, aktivitas pendahulu, Gantt chart, diagram
jaringan proyek, dan analisis jalur kritis.

> **Ruang lingkup.** Materi Bab 4 hanya menjelaskan penjadwalan proyek: GanttProject
> sebagai alat, work breakdown structure, diagram jaringan, dan jalur kritis. Materi tidak
> menjelaskan fitur pengelolaan berkas. Karena itu aplikasi ini adalah **modul penjadwalan
> proyek** untuk kasus tersebut, bukan aplikasi arsip. Bukti dan analisis lengkap ada di
> [`docs/analisis-kebutuhan-pertemuan6.md`](docs/analisis-kebutuhan-pertemuan6.md).

## Tujuan

1. Menerapkan materi Bab 4 menjadi aplikasi web yang berfungsi, bukan hanya tampilan.
2. Memungkinkan pengguna mencatat aktivitas proyek (WBS) beserta durasi dan pendahulunya.
3. Menghitung jadwal proyek otomatis: Early Start/Finish, Late Start/Finish, kelonggaran, dan jalur kritis.
4. Menampilkan hasil perhitungan dalam Gantt chart, diagram jaringan proyek, dan tabel analisis jalur kritis.
5. Memakai data Tabel 4.2 dari modul sebagai data contoh: 33 hari kerja dengan jalur kritis B–E–H–J.

## Fitur

| Fitur | Keterangan |
|---|---|
| Autentikasi | Registrasi, login, logout, password ter-hash (bawaan Laravel), data tiap akun terpisah |
| Proyek | Tambah, lihat, ubah, hapus proyek; pencarian nama/deskripsi; tanggal mulai |
| Aktivitas (WBS) | Kode, nama, durasi (hari kerja), urutan, status milestone, aktivitas pendahulu |
| Validasi | Kode unik per proyek, durasi ≥ 0, pendahulu harus milik proyek yang sama |
| Deteksi siklus | Relasi pendahulu yang berputar ditolak, data lama dikembalikan |
| Penjadwalan | ES, EF, LS, LF, kelonggaran, dan status kritis dihitung otomatis |
| Gantt chart | Batang per hari kerja Senin–Jumat; aktivitas kritis merah; penanda milestone |
| Analisis jalur kritis | Tabel ES/EF/LS/LF/kelonggaran/status dan total durasi proyek |
| Diagram jaringan | SVG node aktivitas dan panah pendahulu; jalur kritis disorot merah |
| Dashboard | Jumlah proyek, jumlah aktivitas, durasi proyek terakhir, jalur kritis terakhir |

## Teknologi

- Laravel 12 dan PHP 8.2+ (diuji pada PHP 8.3.38)
- SQLite
- Blade, Tailwind CSS 4, Vite 7
- PHPUnit 11

## Screenshot

Semua screenshot diambil dari aplikasi yang benar-benar berjalan pada 28 Desember 2026,
bukan mockup. Folder: [`screenshots/`](screenshots).

### 1. Halaman login
![Halaman login](screenshots/login.png)

### 2. Dashboard
![Dashboard](screenshots/dashboard.png)

### 3. Daftar proyek dan pencarian
![Daftar proyek](screenshots/daftar-proyek.png)

### 4. Tabel aktivitas proyek (WBS)
![Tabel aktivitas](screenshots/tabel-aktivitas.png)

### 5. Form tambah aktivitas (kode, durasi, pendahulu)
![Form aktivitas](screenshots/form-aktivitas.png)

### 6. Gantt chart
![Gantt chart](screenshots/gantt-chart.png)

### 7. Analisis jalur kritis
![Analisis jalur kritis](screenshots/jalur-kritis.png)

### 8. Diagram jaringan proyek
![Diagram jaringan](screenshots/diagram-jaringan.png)

### 9. Halaman jadwal proyek lengkap
![Halaman jadwal proyek](screenshots/jadwal-proyek.png)

## Hasil pengujian

Perintah yang dijalankan pada 28 Desember 2026:

| Perintah | Hasil |
|---|---|
| `php artisan test` | **18 test lulus** (56 assertion) |
| `php artisan route:list` | 19 route terdaftar |
| `npm run build` | Berhasil, aset Vite dibuat |

Skenario pengujian otomatis di [`tests/Feature/ProjectSchedulingTest.php`](tests/Feature/ProjectSchedulingTest.php):

| No | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Tamu membuka dashboard atau daftar proyek | Dialihkan ke halaman login | PASS |
| 2 | Login dengan kredensial benar | Masuk, diarahkan ke dashboard | PASS |
| 3 | Tambah, lihat, ubah, hapus proyek | Data tersimpan dan berubah sesuai input | PASS |
| 4 | Proyek tanpa nama atau tanggal mulai | Gagal validasi | PASS |
| 5 | Tambah aktivitas dengan pendahulu | Tersimpan dengan relasi benar | PASS |
| 6 | Kode aktivitas duplikat dalam satu proyek | Gagal validasi | PASS |
| 7 | Durasi negatif | Gagal validasi | PASS |
| 8 | Proyek Tabel 4.2 (A–J) | Durasi 33 hari, jalur kritis B–E–H–J | PASS |
| 9 | Pendahulu membentuk siklus | Ditolak, relasi lama tidak berubah | PASS |
| 10 | Pengguna lain membuka proyek orang lain | 404 | PASS |
| 11 | Pencarian proyek | Hasil terfilter sesuai kata kunci | PASS |
| 12 | Ringkasan dashboard | Jumlah proyek 1, aktivitas 10 | PASS |
| 13 | Hapus aktivitas J | Durasi 30 hari, jalur kritis B–E–H | PASS |
| 14 | Logout | Sesi berakhir | PASS |
| 15 | Tanggal kerja melewati akhir pekan | Jumat + 1 hari kerja = Senin | PASS |

Pemeriksaan manual lewat HTTP pada server lokal:

| Halaman | Hasil |
|---|---|
| `/login` | 200 |
| Login akun demo | 302 ke `/dashboard` |
| `/dashboard` | 200 |
| `/projects` | 200 |
| `/projects/1` | 200, menampilkan 33 hari dan jalur kritis `B – E – H – J` |
| `/projects/1/activities/create` | 200 |

## Instalasi

Kebutuhan: PHP 8.2+ dengan ekstensi `mbstring`, `openssl`, `pdo_sqlite`, `zip`, `fileinfo`, `curl`;
Composer; Node.js 20+.

> Catatan untuk komputer ini: `C:\xampp\php\php.exe` (PHP 8.1) diblokir kebijakan Device Guard
> dan versinya tidak memenuhi syarat Laravel 12. PHP 8.3 portable yang dipakai ada di
> `C:\Users\acer\php83\php.exe`. Di komputer lain cukup gunakan `php`.

```bash
git clone <URL-REPOSITORY> sistem-informasi-pemberkasan
cd sistem-informasi-pemberkasan

# Dependensi
C:/Users/acer/php83/php.exe C:/composer/composer.phar install
npm install
npm run build

# Konfigurasi
cp .env.example .env
# ubah APP_NAME="Kelola Pemberkasan" dan pastikan DB_CONNECTION=sqlite
touch database/database.sqlite
C:/Users/acer/php83/php.exe artisan key:generate

# Database dan data contoh
C:/Users/acer/php83/php.exe artisan migrate --seed
```

## Menjalankan aplikasi

```bash
C:/Users/acer/php83/php.exe artisan serve
```

Buka **http://127.0.0.1:8000** di browser.

### Akun demo

| Email | Password |
|---|---|
| `mahasiswa@contoh.id` | `password` |

Akun ini sudah berisi proyek **"Pengembangan Sistem Informasi Kelola Pemberkasan"** dengan
10 aktivitas A–J sesuai Tabel 4.2. Anda juga dapat membuat proyek baru dari menu
**Proyek Baru**.

## Informasi database

Database SQLite di `database/database.sqlite` (tidak diunggah ke GitHub karena berisi data lokal).

| Tabel | Isi |
|---|---|
| `users` | Akun pengguna (name, email, password hash) |
| `projects` | `id`, `user_id`, `nama`, `deskripsi`, `tanggal_mulai` |
| `activities` | `id`, `project_id`, `kode`, `nama`, `durasi`, `is_milestone`, `urutan` |
| `activity_dependencies` | `activity_id`, `predecessor_id` (relasi "mendahului") |

Tabel lama domain keuangan (`transactions`, `savings`, `saving_settings`) tetap ada di
database asal tetapi tidak dipakai kode aplikasi.

### Rumus penjadwalan (`app/Support/Schedule.php`)

1. Aktivitas diurutkan secara topologis berdasarkan pendahulu.
2. **ES** = EF terbesar dari pendahulu; **EF** = ES + durasi.
3. Durasi proyek = EF terbesar.
4. **LF** = LS terkecil penerus, atau durasi proyek bila tanpa penerus; **LS** = LF − durasi.
5. Kelonggaran = LS − ES. Kelonggaran 0 berarti aktivitas **kritis**.
6. Tanggal kalender memakai hari kerja Senin–Jumat.

Contoh hasil Tabel 4.2: durasi **33 hari kerja**, jalur kritis **B–E–H–J**, selesai
3 Februari 2027 bila mulai 21 Desember 2026.

## Struktur proyek

```
app/
  Http/Controllers/
    AuthController.php        # login, register, logout
    DashboardController.php   # ringkasan
    ProjectController.php     # CRUD proyek
    ActivityController.php    # CRUD aktivitas + validasi siklus
  Models/                     # User, Project, Activity
  Support/
    Schedule.php              # mesin penjadwalan
    Icons.php                 # ikon SVG
database/
  migrations/                 # 3 migrasi modul penjadwalan
  seeders/DatabaseSeeder.php  # akun demo + proyek Tabel 4.2
resources/views/
  dashboard.blade.php
  projects/{index,form,show}.blade.php
  activities/form.blade.php
  partials/{flash,gantt,network}.blade.php
  layouts/{app,guest}.blade.php
screenshots/                  # screenshot aplikasi berjalan
docs/                         # analisis materi + skrip bantu screenshot
tests/Feature/ProjectSchedulingTest.php
```

## Sumber materi

Video Pertemuan 6 (Bab 4) pada folder Drive dosen, berkas `@ BAB 4 merged.mp4`, berisi modul
*Teknik Perancangan ARSI (Lengkap)* halaman 56–71. Data Tabel 4.2 diambil dari halaman 70.

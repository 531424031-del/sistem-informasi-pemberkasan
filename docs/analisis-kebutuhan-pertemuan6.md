# Analisis Materi dan Audit Source Code
## Proyek: Sistem Informasi Kelola Pemberkasan (Laravel 12)

Tanggal: 28 Desember 2026
Status: **Disetujui dan sudah diimplementasikan.** Pemilik proyek memilih Kemungkinan A:
modul penjadwalan proyek berdasarkan Bab 4. Ringkasan implementasi ada di bagian 7.

---

## 1. Bahan yang sudah diperiksa

| Bahan | Cara dibaca | Hasil |
|---|---|---|
| Folder Drive `pertemuan 6` → `@ BAB 4 merged.mp4` (210 MB, 86 menit) | Diunduh; audio tidak dapat didengar, jadi 86 cuplikan gambar (1 per menit) diambil dan dibaca, plus zoom pada halaman tabel | Modul PDF **"Teknik Perancangan ARSI (Lengkap)"** halaman 56–71 |
| Folder Drive `pertemuan 7` → `@ Bab 5 merged.mp4` (361 MB, 127 menit) | Diunduh; 64 cuplikan gambar (1 per 2 menit) dibaca | Modul yang sama, halaman 72 ke atas (BAB 5) |
| Folder Drive `pertemuan 7` → `Latihan CD, DRD, ERD v.03.pdf` | Diunduh; teks diekstrak penuh (969 baris) | Lembar tugas BAB 5, berisi 30+ studi kasus untuk Kelas A–E |

---

## 2. Isi materi yang benar-benar terbaca (bukti)

### 2.1 Video `@ BAB 4 merged.mp4`

| Lokasi | Isi yang terbaca |
|---|---|
| hlm. 56 | Judul BAB 4: **"Tool Kelola dan Penjadwalan Pengembangan Aplikasi"**. Perencanaan dan penjadwalan membuat pekerjaan terukur dan pengguna tahu kapan aplikasi siap dipakai. |
| hlm. 56–57 | Microsoft Project (berbayar) vs **GanttProject (gratis)**; asal diagram Gantt (Henry Gantt). |
| hlm. 57–68 | Praktik GanttProject: instalasi, proyek baru, aktivitas/WBS, durasi, relasi, resource, milestone, kalender, Gantt chart, jalur kritis. |
| hlm. 69 §4.9 | Kasus nyata: "proyek pengadaan **Sistem Informasi Kelola Pemberkasan** di salah satu kota besar di Indonesia". Manajer proyek menugaskan personel: (1) mendefinisikan aktivitas, (2) pengurutan aktivitas, (3) estimasi lama aktivitas, (4) penyusunan jadwal, (5) diagram jaringan proyek, (6) Gantt chart, (7) analisis jalur kritis. |
| hlm. 70 | **Tabel 4.2 Jadwal proyek untuk Proyek Pengembangan Sistem Informasi Kelola Pemberkasan** (A–J). |
| hlm. 70–71 | Diagram jaringan proyek (Gambar 4.27) dan **Tabel 4.3 Analisis Jalur Kritis**: Path I A–D–H–J = 30; **Path II B–E–H–J = 33 (kritis)**; Path III B–F–J = 9; Path IV C–G–I–J = 20. Estimasi proyek **33 hari**. |
| hlm. 71 | Penutup: alat penjadwalan dipakai terlepas dari objek proyek. Lalu pembuka BAB 5. |

Tabel 4.2:

| No | Aktivitas | Kode | Pendahulu | Durasi (hari) |
|---|---|---|---|---|
| 1 | Analisis Kebutuhan Software | A | – | 1 |
| 2 | Pemodelan Sistem | B | – | 2 |
| 3 | Analisis Kebutuhan Hardware | C | – | 3 |
| 4 | Pengadaan & Instalasi DBMS | D | A | 5 |
| 5 | Desain Input Output | E | B | 7 |
| 6 | Desain Interface ke User | F | B | 4 |
| 7 | Pengadaan Hardware | G | C | 12 |
| 8 | Programming | H | D, E | 21 |
| 9 | Instalasi Hardware | I | G | 2 |
| 10 | Implementasi | J | F, H, I | 3 |

### 2.2 Video `@ Bab 5 merged.mp4` dan PDF latihan

- BAB 5 membahas **permodelan terstruktur**: diagram konteks, DFD level 0/1/2 (breakdown), ERD, dan penggambaran dengan aplikasi (Gambar 5.21).
- Contoh kasus di modul: **Sistem Perpustakaan SMA XYZ** dan ERD Mahasiswa–Mata Kuliah. Tidak ada contoh pemberkasan.
- PDF latihan: tugas membuat diagram konteks, DFD level 0 + breakdown, dan ERD untuk **studi kasus pilihan sesuai kelas dan nomor urut mahasiswa**.
- Saya periksa seluruh daftar studi kasus pada PDF latihan (Kelas A–E): **tidak ada** studi kasus bernama "Sistem Informasi Kelola Pemberkasan" atau sejenis pemberkasan/arsip.

---

## 3. Kesimpulan analisis materi

### 3.1 Yang terbukti dari materi
1. "Sistem Informasi Kelola Pemberkasan" disebut **satu kali** sebagai objek proyek pada kasus penjadwalan BAB 4 §4.9.
2. Materi BAB 4 mengajarkan **cara mengelola dan menjadwalkan proyek** (GanttProject, WBS, diagram jaringan, jalur kritis) — ini alat perencanaan, bukan sistem yang dibangun.
3. Materi BAB 5 mengajarkan **cara memodelkan sistem** (CD, DFD, ERD) dengan contoh perpustakaan.

### 3.2 Yang tidak dijelaskan materi (tidak boleh saya karang)
| Bagian | Status |
|---|---|
| Daftar fitur/menu aplikasi pemberkasan | Tidak dijelaskan |
| Aktor dan hak akses | Tidak dijelaskan (yang disebut hanya "manajer proyek" dan "personel" pada konteks penjadwalan) |
| Alur proses bisnis pemberkasan (surat masuk, disposisi, arsip, retensi) | Tidak dijelaskan |
| Struktur data pemberkasan (entitas, atribut, relasi) | Tidak dijelaskan |
| Aturan validasi, format nomor berkas, jenis file | Tidak dijelaskan |
| Laporan yang harus tersedia | Tidak dijelaskan |

Karena itu, kebutuhan fungsional aplikasi **belum dapat ditetapkan** dari materi. Daftar fitur versi saya sebelumnya sudah dihapus dari dokumen ini dan tidak dipakai.

---

## 4. Audit source code proyek (tetap berlaku)

Stack: Laravel 12, PHP ^8.2, SQLite, Blade + Tailwind v4, Vite, PHPUnit 11.

| Lapisan | Isi | Keputusan |
|---|---|---|
| Autentikasi | `AuthController` (register/login/logout, `session()->regenerate()`, password hashed, query dibatasi `user_id`) | Pertahankan |
| Layout & UI | `layouts/app`, `layouts/guest`, `partials/flash`, `errors/403,404,419,500` | Pertahankan, ganti menu |
| Helper | `icon()`, `tanggal_indo()`, `Icons::path()` | Pertahankan; `format_rupiah()` tidak dipakai |
| Pola kode | `scopeForUser`, `scopeSearch`, validasi `$request->validate`, pola index/form/show | Pertahankan sebagai pola |
| Model | `User` / `Transaction`, `Saving`, `SavingSetting` | `User` pertahankan; sisanya ganti |
| Controller | `Dashboard`, `Transaction`, `Saving` | Ganti |
| Migrasi | `users`, `cache`, `jobs` / `transactions`, `savings`, `saving_settings` | Pertahankan yang inti; tabel keuangan lama dibiarkan sesuai keputusan Anda |
| View | `dashboard`, `transactions/*`, `savings/*`, `welcome` | Ganti |
| Test | `FinanceTest` (10 test) | Ganti |

Catatan: Anda memilih **tabel lama dibiarkan** (tidak dihapus). Tabel keuangan akan tidak dipakai, tanpa `migrate:fresh`.

---

## 5. Dua kemungkinan pekerjaan (perlu keputusan Anda)

### Kemungkinan A — Materi BAB 4 dipakai apa adanya
Yang dapat dibangun hanya **modul perencanaan proyek**: data aktivitas, durasi, pendahulu, jadwal, Gantt chart, dan jalur kritis, memakai Tabel 4.2 sebagai data awal.
Ini bukan GanttProject tiruan; ini aplikasi web untuk mencatat dan menghitung jadwal proyek.
**Catatan:** isi aplikasi ini adalah perencanaan proyek, bukan pengelolaan berkas.

### Kemungkinan B — Aplikasi Kelola Pemberkasan
Ini objek yang Anda minta, tetapi **rincian fiturnya tidak ada di materi**. Saya perlu daftar kebutuhan dari Anda atau dari dosen (misalnya penjelasan lisan di kelas, file RPS/modul lain, atau studi kasus pada daftar latihan yang menjadi bagian Anda).

---

## 6. Pertanyaan yang harus dijawab sebelum kode diubah

1. Mana yang sesuai instruksi dosen: **Kemungkinan A** (modul penjadwalan proyek) atau **Kemungkinan B** (aplikasi kelola pemberkasan)?
2. Jika B: dari mana daftar fiturnya? Materi yang ada tidak memuat fitur pemberkasan.
3. Jika B: siapa aktornya dan apa hak aksesnya?
4. Jika B: data apa saja yang dicatat (nomor berkas, jenis, tanggal, status, file)?
5. Nama aplikasi untuk `APP_NAME` dan nama proyek pada judul halaman.

---

## 7. Keputusan dan implementasi (28 Desember 2026)

**Keputusan:** Kemungkinan A — modul penjadwalan proyek. Tidak ada fitur pemberkasan yang
 dibuat karena materi tidak menjelaskannya.

Yang dibangun, semuanya bersumber dari Bab 4:

| Isi materi | Wujud di aplikasi |
|---|---|
| WBS: kode, nama, durasi aktivitas (Tabel 4.2) | Tabel `activities`, CRUD aktivitas, seeder A–J |
| Relasi aktivitas pendahulu (4.7) | Tabel `activity_dependencies`, pilihan pendahulu di form |
| Gantt chart (4.8) | `partials/gantt.blade.php`, batang per hari kerja, warna merah untuk aktivitas kritis |
| Diagram jaringan proyek (Gambar 4.27) | `partials/network.blade.php` (SVG node + panah) |
| Analisis jalur kritis (Tabel 4.3) | `app/Support/Schedule.php` + tabel ES/EF/LS/LF/kelonggaran |
| Durasi proyek 33 hari, jalur kritis B–E–H–J | Hasil terverifikasi di test dan tampilan |
| Milestone (4.5) | Kolom `is_milestone`, penanda wajik di Gantt |

Hasil pengujian: `php artisan test` → 18 test lulus, `npm run build` berhasil.
Tabel keuangan lama dibiarkan ada di database, tidak dipakai kode.

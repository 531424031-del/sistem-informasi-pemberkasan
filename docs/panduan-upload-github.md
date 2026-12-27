# Panduan Mengunggah ke GitHub Publik

Panduan ini dipakai setelah aplikasi selesai diuji. Jangan mengunggah `.env`, database
lokal, `vendor`, `node_modules`, atau riwayat chat.

## 1. Periksa file sensitif

Jalankan di folder proyek:

```bash
git status --short
git check-ignore -v .env database/database.sqlite vendor/autoload.php
```

Semua perintah di atas harus menunjukkan file tersebut **diabaikan** (ignored).

## 2. Buat repository baru di GitHub

1. Buka https://github.com/new
2. Nama repository: `sistem-informasi-pemberkasan`
3. Visibilitas: **Public**
4. Jangan centang "Add a README file", "Add .gitignore", atau license.
5. Klik **Create repository**.

## 3. Hubungkan folder proyek

```bash
cd D:/Tugas-Nazwa/Sistem-Informasi-Pemberkasan
git config user.name "Nama Anda"
git config user.email "email@anda.com"
git add -A
git commit -m "Sistem informasi kelola pemberkasan: modul penjadwalan proyek"
git branch -M main
git remote add origin https://github.com/USERNAME/sistem-informasi-pemberkasan.git
git push -u origin main
```

Ganti `USERNAME` dengan akun GitHub Anda. Saat diminta, masukkan Personal Access Token
sebagai password (bukan password akun).

## 4. Periksa hasil unggahan

1. Buka halaman repository di browser.
2. Pastikan `README.md` tampil dan semua gambar di folder `screenshots/` muncul.
3. Pastikan **tidak ada** file `.env`, `database.sqlite`, `vendor/`, `node_modules/`.
4. Salin URL repository, lalu kumpulkan ke AIDEV dosen.

## 5. Jika sudah pernah push dan ingin memperbarui

```bash
git add -A
git commit -m "Perbarui dokumentasi dan screenshot"
git push
```

## 6. Riwayat chat Freebuff

Riwayat chat **tidak** diunggah ke repository publik. Simpan file `chat-messages.json`
atau folder sesi Freebuff terpisah, lalu kompres menjadi ZIP untuk dikumpulkan bersama
tugas. Jangan masukkan `node_modules`, `vendor`, file `.env`, atau video/gambar aplikasi
ke dalam ZIP tersebut.

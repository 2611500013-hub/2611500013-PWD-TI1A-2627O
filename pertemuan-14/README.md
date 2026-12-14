# Pertemuan 14 — Baseline Pertemuan 13

Folder ini menyalin seluruh berkas aplikasi dan database dari `pertemuan-13`
sebagai baseline. Implementasi dan konfigurasi database tetap sama dengan
Pertemuan 13: database `db_pwd_2611500013` dan tabel
`tbl_kontak_2611500013`.

## Berkas aplikasi

- `index.php` memuat logika halaman, lalu menghubungkan `fungsi.php` dan
  `koneksi.php` dengan `require_once`.
- `indexGet.php` berisi contoh pemrosesan data GET; formulir mengirim kembali
  ke halaman ini, dan output GET dibersihkan melalui `fungsi.php`.
- Kedua halaman memakai `style.css`, `script.js`, dan
  `img/foto-profil.jpg`.
- `tbl_db_2611500013.sql` menyiapkan database dan data contoh.

## Implementasi baseline

- **Persiapan (B):** seluruh berkas dan aset P12 disalin ke P13, kemudian
  baseline P13 disalin ke folder ini.
- **Tautan Edit (D):** setiap baris tabel kontak menampilkan primary key
  database dan tautan `Edit` dengan URL `index.php?id=<id>#contact`.
- **Validasi ID (E):** nilai GET `id` harus berupa integer non-negatif; nilai
  tidak valid dan record yang tidak ditemukan menampilkan pesan di bawah
  formulir.
- **SELECT aman (F):** satu record dibaca dengan prepared statement dan
  parameter integer. Kegagalan prepare, bind, execute, atau pengambilan hasil
  dilaporkan, dan resource ditutup.
- **Prefill (G):** formulir menggunakan data record yang ditemukan; checkbox
  minat diurai dari string database. Form Edit dapat menyimpan perubahan
  melalui prepared statement dan tetap memakai validasi server.
- **Validasi duplikasi email:** data baru tidak dapat memakai email yang sudah
  terdaftar. Saat mengedit, pemeriksaan mengecualikan ID record yang sedang
  diedit sehingga email yang sama tetap dapat dipertahankan; email milik record
  lain ditolak. Tabel kontak tidak memiliki kolom NIM, jadi validasi unik
  diterapkan pada email.
- **Pesan dan alur error:** hasil penyimpanan mengikuti pola POST/Redirect/GET.
  Jika validasi gagal, pesan kesalahan dan input formulir dipertahankan, lalu
  pengguna dikembalikan ke record Edit yang sama.
- **ID database mulai dari 0:** P12, P13, dan baseline P14 menampilkan primary
  key sebenarnya. Jika tabel kosong, INSERT pertama menyimpan ID 0;
  `NO_AUTO_VALUE_ON_ZERO` mencegah MySQL mengubahnya menjadi ID otomatis.
  INSERT berikutnya memakai AUTO_INCREMENT dan dimulai dari 1.
- Kartu hasil Rencana Kegiatan Mahasiswa diletakkan kembali di dalam bagian
  Rencana Kegiatan, bukan di bawah tabel kontak.

## Database dan menjalankan aplikasi

`tbl_db_2611500013.sql` berisi database `db_pwd_2611500013` dengan contoh ID
kontak 0 dan 1. Impor melalui phpMyAdmin untuk menyiapkan database. Database
Laragon yang sedang digunakan sudah dimigrasikan dan memiliki ID kontak 0–3,
dengan AUTO_INCREMENT berikutnya 4.

Untuk instalasi lain yang sudah memiliki data dengan ID mulai dari 1, buat
cadangan lalu jalankan migrasi berikut sekali melalui phpMyAdmin:

```sql
UPDATE tbl_kontak_2611500013 SET id = id - 1 ORDER BY id ASC;
ALTER TABLE tbl_kontak_2611500013 AUTO_INCREMENT = 2;
```

Jangan jalankan migrasi tersebut pada dump yang sudah memiliki ID 0 dan 1.
Jalankan Apache dan MySQL melalui Laragon, lalu buka folder `pertemuan-14` di
browser.

# Pertemuan 13 — Memilih Data untuk Diedit

Folder ini menyalin seluruh berkas aplikasi dari `pertemuan-12` sebagai
baseline. Konfigurasi personal tetap menggunakan database
`db_pwd_2611500013` dan tabel `tbl_kontak_2611500013`.

## Implementasi

- **Persiapan (B):** seluruh berkas dan aset P12 disalin ke folder ini.
- **Tautan Edit (D):** setiap baris tabel kontak menampilkan primary key
  database dan tautan `Edit` dengan URL `index.php?id=<id>#contact`.
- **Validasi ID (E):** nilai GET `id` harus berupa integer non-negatif; nilai
  tidak valid dan record yang tidak ditemukan menampilkan pesan di bawah
  formulir.
- **SELECT aman (F):** satu record dibaca dengan prepared statement dan
  parameter integer. Kegagalan prepare, bind, execute, atau pengambilan hasil
  dilaporkan, dan resource ditutup.
- **Prefill (G):** formulir menggunakan data record yang ditemukan; checkbox
  minat diurai dari string database. Dalam mode edit, tombol Kirim/Batal
  disembunyikan dan submit dinonaktifkan. Fitur UPDATE belum menjadi bagian
  praktikum ini.
- **ID database mulai dari 0:** P12 dan P13 menampilkan primary key sebenarnya.
  Jika tabel kosong, INSERT pertama menyimpan ID 0; `NO_AUTO_VALUE_ON_ZERO`
  mencegah MySQL mengubahnya menjadi ID otomatis. INSERT berikutnya memakai
  AUTO_INCREMENT dan dimulai dari 1.
- Kartu hasil Rencana Kegiatan Mahasiswa diletakkan kembali di dalam bagian
  Rencana Kegiatan, bukan di bawah tabel kontak.

## Pengujian

- Lint PHP P12 dan P13 lulus; tidak ada kesalahan sintaks pada file yang diubah.
- Dump SQL diperiksa: tabel `tbl_kontak_2611500013` memiliki kolom `id`
  bertipe `INT`, `AUTO_INCREMENT`, dan `PRIMARY KEY`; data contoh memakai ID
  0 dan 1 dengan AUTO_INCREMENT berikutnya 2.
- Database Laragon dimigrasikan tanpa kehilangan data: ID yang sebelumnya
  1–4 kini 0–3 dan AUTO_INCREMENT berikutnya 4.
- Pengujian runtime halaman Edit lulus untuk ID 0 (record Andi berhasil
  diprefill), ID 5 (record tidak ditemukan), dan ID -1 (ID tidak valid).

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
Jalankan Apache dan MySQL melalui Laragon, lalu buka folder `pertemuan-13` di
browser.
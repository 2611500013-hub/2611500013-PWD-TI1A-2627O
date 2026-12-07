# Pertemuan 13 — Memilih Data untuk Diedit

Folder ini menyalin seluruh berkas aplikasi dari `pertemuan-12` sebagai
baseline. Konfigurasi personal tetap menggunakan database
`db_pwd_2611500013` dan tabel `tbl_kontak_2611500013`.

## Implementasi

- **Persiapan (B):** seluruh berkas dan aset P12 disalin ke folder ini.
- **Tautan Edit (D):** setiap baris tabel kontak menampilkan primary key
  database dan tautan `Edit` dengan URL `index.php?id=<id>#contact`.
- **Validasi ID (E):** nilai GET `id` harus berupa integer positif; nilai
  tidak valid dan record yang tidak ditemukan menampilkan pesan di bawah
  formulir.
- **SELECT aman (F):** satu record dibaca dengan prepared statement dan
  parameter integer. Kegagalan prepare, bind, execute, atau pengambilan hasil
  dilaporkan, dan resource ditutup.
- **Prefill (G):** formulir menggunakan data record yang ditemukan; checkbox
  minat diurai dari string database. Dalam mode edit, tombol Kirim/Batal
  disembunyikan dan submit dinonaktifkan. Fitur UPDATE belum menjadi bagian
  praktikum ini.
- Kartu hasil Rencana Kegiatan Mahasiswa diletakkan kembali di dalam bagian
  Rencana Kegiatan, bukan di bawah tabel kontak.

## Pengujian

- `php -l pertemuan-13/index.php` — lulus, tidak ada kesalahan sintaks.
- Struktur SQL salinan diperiksa: tabel `tbl_kontak_2611500013` memiliki
  kolom `id` bertipe `INT`, `AUTO_INCREMENT`, dan `PRIMARY KEY`.
- Pengujian GET (ID valid, ID tidak valid, serta ID yang tidak ditemukan)
  belum dapat dijalankan karena MySQL lokal tidak aktif saat pemeriksaan
  (koneksi ke `127.0.0.1` ditolak). Jalankan Laragon/MySQL dan impor SQL untuk
  menyelesaikan pengujian runtime.

## Database dan menjalankan aplikasi

`tbl_db_2611500013.sql` adalah salinan ekspor database dari P12, bukan ekspor
baru hasil pengujian P13. Impor file tersebut melalui phpMyAdmin untuk
menyiapkan `db_pwd_2611500013`, lalu jalankan Apache dan MySQL melalui Laragon
dan buka folder `pertemuan-13` di browser.
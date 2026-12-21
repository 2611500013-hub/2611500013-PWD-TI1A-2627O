# Pertemuan 15 — Baseline Pertemuan 14

Menyalin artefak pertemuan-14 ke pertemuan-15.

Folder ini menyalin seluruh berkas aplikasi dan database dari `pertemuan-13`
sebagai baseline. Database tetap menggunakan `db_pwd_2611500013` dan tabel
`tbl_kontak_2611500013`; tabel kontak kini memiliki kolom
`nim VARCHAR(15) NOT NULL` untuk menyimpan NIM.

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
- **Validasi duplikasi NIM dan email:** data baru tidak dapat memakai NIM atau
  email yang sudah terdaftar. Saat mengedit, pemeriksaan mengecualikan ID
  record yang sedang diedit sehingga NIM dan email miliknya sendiri tetap
  dapat dipertahankan; nilai milik record lain ditolak. NIM disimpan sebagai
  `VARCHAR(15)`, wajib diisi angka dengan panjang maksimal 15 digit.
- **Pesan dan alur error:** hasil penyimpanan mengikuti pola POST/Redirect/GET.
  Jika validasi gagal, pesan kesalahan dan input formulir dipertahankan, lalu
  pengguna dikembalikan ke record Edit yang sama.
- **ID database mulai dari 0:** P12, P13, dan baseline P14 menampilkan primary
  key sebenarnya. Jika tabel kosong, INSERT pertama menyimpan ID 0;
  `NO_AUTO_VALUE_ON_ZERO` mencegah MySQL mengubahnya menjadi ID otomatis.
  INSERT berikutnya memakai AUTO_INCREMENT dan dimulai dari 1.
- **Fitur hapus P15:** setiap baris tabel memiliki tombol `Delete` yang meminta
  konfirmasi, mengirim aksi `hapus` bersama ID, lalu menjalankan
  `DELETE FROM tbl_kontak_2611500013 WHERE id = ?` dengan prepared statement.
  Penghapusan mengikuti pola POST/Redirect/GET dan mendukung ID 0.
- Informasi rencana kegiatan juga dapat dihapus dari kartu hasil melalui tombol
  `Delete`; penghapusan membersihkan data kegiatan dari session dan menampilkan
  pesan konfirmasi.
- Tombol `Edit` dan `Delete` ditempatkan di bawah daftar informasi rencana
  kegiatan. Tombol `Edit` mengisi kembali formulir dari data session agar
  rencana dapat diperbarui.
- Kartu hasil Rencana Kegiatan Mahasiswa diletakkan kembali di dalam bagian
  Rencana Kegiatan, bukan di bawah tabel kontak.

## Database dan menjalankan aplikasi

`tbl_db_2611500013.sql` berisi database `db_pwd_2611500013` dengan contoh ID
kontak 0 dan 1 beserta NIM unik. Impor melalui phpMyAdmin untuk menyiapkan
database.

Untuk tabel kontak lama yang belum memiliki kolom NIM, buat cadangan lalu
migrasikan dengan langkah berikut. Setelah kolom ditambahkan, edit setiap
record melalui formulir untuk mengisi NIM sebenarnya yang unik dengan maksimal
15 digit. Setelah semua record terisi, jalankan perintah terakhir untuk
mewajibkan dan mengindeks NIM:

```sql
ALTER TABLE tbl_kontak_2611500013 ADD COLUMN nim VARCHAR(15) NULL AFTER id;

-- Isi NIM unik untuk setiap record melalui formulir Edit sebelum melanjutkan.
ALTER TABLE tbl_kontak_2611500013 MODIFY nim VARCHAR(15) NOT NULL;
ALTER TABLE tbl_kontak_2611500013
  ADD UNIQUE KEY uq_kontak_2611500013_nim (nim);
```

Untuk instalasi lain yang sudah memiliki data dengan ID mulai dari 1, buat
cadangan lalu jalankan migrasi berikut sekali melalui phpMyAdmin:

```sql
UPDATE tbl_kontak_2611500013 SET id = id - 1 ORDER BY id ASC;
ALTER TABLE tbl_kontak_2611500013 AUTO_INCREMENT = 2;
```

Jangan jalankan migrasi tersebut pada dump yang sudah memiliki ID 0 dan 1.
Jalankan Apache dan MySQL melalui Laragon, lalu buka folder `pertemuan-15` di
browser.

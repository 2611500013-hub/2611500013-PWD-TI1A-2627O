# Pertemuan 12 — Baseline dari Pertemuan 11

Folder ini dibuat dengan menyalin seluruh artefak dari `pertemuan-11` sebagai
baseline materi Pertemuan 12. Koneksi database, penyimpanan kiriman formulir,
dan tabel data kontak dari Pertemuan 11 dipertahankan.

## Pembaruan

- Menyalin seluruh file dan aset dari Pertemuan 11 sebagai baseline Pertemuan 12.
- Mempertahankan koneksi mysqli, operasi tambah data kontak, dan tampilan data
  kontak dari database.
- Mempertahankan nomor tampilan data kontak yang berurutan mulai dari 0.
- Menyalin artefak Pertemuan 10 sebagai baseline Pertemuan 11.
- Menghubungkan halaman utama ke database menggunakan mysqli.
- Mengambil seluruh data dari `tbl_db_2611500013` ke larik `$dataKontak`.
- Menampilkan seluruh data kontak yang tersimpan di bawah formulir, diurutkan
  berdasarkan waktu submit dan diberi nomor tampilan mulai dari 0.
- Menonaktifkan `session_start()` untuk latihan ini.

## Artefak warisan dari Pertemuan 10

- Semua file dan aset dari `pertemuan-10` disalin ke folder `pertemuan-11`,
  kemudian seluruh artefak Pertemuan 11 disalin ke folder ini.
- Fungsi `bersihkan()` dipisahkan ke `fungsi.php`, agar fungsi dapat dirawat
  terpisah dari kode halaman.
- `index.php` memuat definisi fungsi melalui
  `require_once __DIR__ . "/fungsi.php";` sebelum fungsi digunakan.
- Fungsi `bersihkan()` dipakai saat menampilkan data formulir agar masukan
  pengguna tidak diperlakukan sebagai markup HTML. Fungsi ini bukan informasi
  profil, sehingga tidak ditampilkan sebagai baris tambahan pada bagian profil.

## File utama

- `index.php` — halaman profil dan formulir; membaca data kontak dari database,
  serta memvalidasi dan menyimpan kiriman formulir. Pemanggilan `session_start()`
  dinonaktifkan untuk latihan ini.
- `fungsi.php` — definisi fungsi `bersihkan()`.
- `koneksi.php` — konfigurasi dan koneksi mysqli ke database MySQL.
- `indexGet.php` — halaman latihan formulir dengan metode GET.
- `script.js` — navigasi responsif dan validasi formulir sisi klien.
- `style.css` — gaya dan tata letak halaman.
- `img/foto-profil.jpg` — gambar profil.
- `tbl_db_2611500013.sql` — dump SQL untuk database `db_pwd_2611500013`,
  termasuk tabel `tbl_db_2611500013` dan satu baris data contoh.

## Database

Dump `tbl_db_2611500013.sql` membuat database `db_pwd_2611500013` jika belum ada,
memilihnya, lalu membuat tabel dan memuat satu baris data contoh. Collation
`utf8mb4_unicode_ci` digunakan agar dump kompatibel dengan MySQL dan MariaDB.

Untuk menjalankan di Laragon:

1. Klik **Start All** di Laragon agar Apache dan MySQL aktif.
2. Buka phpMyAdmin dari menu Laragon atau kunjungi
   `http://localhost/phpmyadmin/`.
3. Pilih tab **Import**, pilih `tbl_db_2611500013.sql`, lalu klik **Import/Go**.
   Database `db_pwd_2611500013` akan muncul di daftar database.
4. Buka situs di
   `http://localhost/PWD/2627O/TI1A/2611500013-PWD-TI1A-2627O/pertemuan-12/`.

Konfigurasi di `koneksi.php` memakai host `127.0.0.1`, pengguna `root`, kata
sandi kosong, dan database `db_pwd_2611500013` (pengaturan Laragon lokal).
Sesuaikan nilai `$host`, `$user`, `$password`, dan `$database` jika konfigurasi
MySQL Anda berbeda. Pastikan ekstensi mysqli aktif di PHP. Laporan galat mysqli
otomatis dinonaktifkan; jika koneksi gagal, aplikasi menampilkan pesan melalui
`die()`.

Formulir Kontak memvalidasi data di sisi server lalu menyimpannya ke tabel
`tbl_db_2611500013`. Pengiriman yang gagal menampilkan pesan dan mencatat detail
teknis ke log PHP.

## Cara kerja `bersihkan()`

```php
function bersihkan($data): string
{
    if (!is_scalar($data)) {
        return "";
    }

    $data = trim((string) $data);
    $data = stripslashes($data);

    return htmlspecialchars($data, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
```

Fungsi memeriksa agar nilai yang diterima berupa scalar, lalu mengubahnya menjadi
string, merapikan spasi di awal/akhir dengan `trim()`, menghapus backslash
dengan `stripslashes()`, dan melakukan escaping untuk konteks HTML dengan
`htmlspecialchars()`. `ENT_QUOTES` meng-escape tanda kutip tunggal dan ganda,
sedangkan `ENT_SUBSTITUTE` menangani byte UTF-8 yang tidak valid.

Contoh penggunaan untuk menampilkan nilai formulir:

```php
<?= bersihkan($_SESSION["data_kontak"]["nama"] ?? "") ?>
```

Misalnya nilai yang diterima adalah:

```text
<script>alert('hai');</script>
```

Setelah diproses, karakter khusus HTML di-escape sehingga browser menampilkan
tag tersebut sebagai teks dan tidak menjalankan JavaScript. Fungsi digunakan
saat menghasilkan output HTML, sedangkan data session disimpan tanpa escaping
agar tidak terjadi escaping ganda.

## Menjalankan proyek

Jalankan dengan server PHP, misalnya Apache melalui Laragon, lalu buka
`pertemuan-12/index.php` di browser.

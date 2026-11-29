# Pertemuan 10 — Baseline dari Pertemuan 09

Folder ini dibuat dengan menyalin seluruh artefak dari `pertemuan-09` sebagai
baseline materi Pertemuan 10. Artefak tersebut dipertahankan, dan file
`tbl_db_2611500013.sql` ditambahkan untuk skema serta data contoh database.

## Pembaruan

- Menyalin artefak Pertemuan 09 sebagai baseline Pertemuan 10.
- Menambahkan dump database `tbl_db_2611500013.sql`.
- Menghubungkan formulir Kontak ke MySQL menggunakan `koneksi.php` dan
  prepared statement.
- Memperbarui dokumentasi database dan cara menjalankan proyek.

## Artefak dari Pertemuan 09

- Semua file dan aset dari `pertemuan-09` disalin ke folder `pertemuan-10`.
- Fungsi `bersihkan()` dipisahkan ke `fungsi.php`, agar fungsi dapat dirawat
  terpisah dari kode halaman.
- `index.php` memuat definisi fungsi melalui
  `require_once __DIR__ . "/fungsi.php";` sebelum fungsi digunakan.
- Fungsi `bersihkan()` dipakai saat menampilkan data formulir agar masukan
  pengguna tidak diperlakukan sebagai markup HTML. Fungsi ini bukan informasi
  profil, sehingga tidak ditampilkan sebagai baris tambahan pada bagian profil.

## File utama

- `index.php` — halaman profil dan formulir; memvalidasi serta menyimpan formulir
  kontak ke database, lalu menyimpan data terakhir di session untuk ditampilkan.
  Nilai yang ditampilkan diproses dengan `bersihkan()`.
- `fungsi.php` — definisi fungsi `bersihkan()`.
- `koneksi.php` — koneksi PDO ke database MySQL.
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
   `http://localhost/PWD/2627O/TI1A/2611500013-PWD-TI1A-2627O/pertemuan-10/`.

Secara default koneksi memakai host `127.0.0.1`, pengguna `root`, dan kata sandi
kosong (konfigurasi Laragon lokal). Pastikan ekstensi PDO MySQL aktif di PHP.
Nilai koneksi dapat diubah lewat variabel lingkungan `DB_HOST`, `DB_NAME`,
`DB_USER`, dan `DB_PASSWORD`.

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
`pertemuan-10/index.php` di browser.

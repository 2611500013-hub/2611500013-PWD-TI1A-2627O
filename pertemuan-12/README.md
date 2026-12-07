# Pertemuan 12 — Baseline dari Pertemuan 11

Folder ini dibuat dengan menyalin seluruh artefak dari `pertemuan-11` sebagai
baseline materi Pertemuan 12. Koneksi database, penyimpanan kiriman formulir,
dan tabel data kontak dari Pertemuan 11 dipertahankan.

## Pembaruan

- Menyalin seluruh file dan aset dari Pertemuan 11 sebagai baseline Pertemuan 12.
- Mempertahankan koneksi mysqli, operasi tambah data kontak, dan tampilan data
  kontak dari database.
- Menampilkan primary key database sebagai ID; data kontak dimulai dari ID 0.
- Mengaktifkan session untuk pola PRG, pesan flash satu kali, dan pengisian
  kembali nilai formulir setelah validasi atau penyimpanan gagal.
- Menampilkan hasil Rencana Kegiatan Mahasiswa setelah tabel data kontak
  database, dengan redirect sukses ke kartu hasil tersebut.
- Menyalin artefak Pertemuan 10 sebagai baseline Pertemuan 11.
- Menghubungkan halaman utama ke database menggunakan mysqli.
- Mengambil seluruh data dari `tbl_kontak_2611500013` ke larik `$dataKontak`.
- Menampilkan seluruh data kontak yang tersimpan di bawah formulir, diurutkan
  berdasarkan primary key.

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
  memvalidasi dan menyimpan kiriman formulir, menampilkan hasil Rencana Kegiatan
  dekat tabel database, serta menggunakan session untuk PRG, pesan flash, dan
  old input. Data Rencana Kegiatan disimpan di session, bukan tabel kontak.
- `fungsi.php` — definisi fungsi `bersihkan()`.
- `koneksi.php` — konfigurasi dan koneksi mysqli ke database MySQL.
- `indexGet.php` — halaman latihan formulir dengan metode GET.
- `script.js` — navigasi responsif dan validasi formulir sisi klien.
- `style.css` — gaya dan tata letak halaman.
- `img/foto-profil.jpg` — gambar profil.
- `tbl_db_2611500013.sql` — dump database `db_pwd_2611500013`, termasuk tabel
  lama dan tabel kontak aktif dengan primary key yang dimulai dari 0.

## Database

File `tbl_db_2611500013.sql` berisi database `db_pwd_2611500013`. Database
tersebut memiliki tabel lama `tbl_db_2611500013`
dan tabel yang digunakan aplikasi, `tbl_kontak_2611500013`. Pada dump yang
diperbarui, tabel aktif berisi data contoh Andi dengan ID 0 dan Ricko Ferdian
(`2611500013@atmaluhur.ac.id`) dengan ID 1. AUTO_INCREMENT berikutnya dimulai
dari 2. Database Laragon yang sedang digunakan sudah dimigrasikan: data yang
sebelumnya memiliki ID 1–4 kini memiliki ID 0–3, dan AUTO_INCREMENT berikutnya
adalah 4. Untuk instalasi lain yang masih memakai ID berbasis 1, setelah membuat
cadangan jalankan migrasi ini satu kali melalui phpMyAdmin:

```sql
UPDATE tbl_kontak_2611500013 SET id = id - 1 ORDER BY id ASC;
ALTER TABLE tbl_kontak_2611500013 AUTO_INCREMENT = 2;
```

Jangan jalankan migrasi jika data sudah memakai ID 0 dan 1; mengimpor dump
yang diperbarui juga menyiapkan ID tersebut.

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
`die()`. Koneksi mengaktifkan `NO_AUTO_VALUE_ON_ZERO`, agar ID eksplisit 0
disimpan sebagai primary key, bukan dianggap permintaan ID otomatis.

Formulir Kontak menormalisasi input string dengan pemeriksaan tipe dan `trim()`,
memfilter checkbox `minat[]` agar hanya menerima `HTML` atau `CSS`, lalu
mengumpulkan pesan untuk setiap validasi yang gagal ke dalam `$errors`. Semua
nilai yang sudah dinormalisasi disimpan di `$oldInput` untuk mengisi kembali
formulir jika validasi atau penyimpanan gagal.

Jika `$errors` berisi pesan, query INSERT tidak dijalankan; daftar error dan
`$oldInput` disimpan ke session, serta pesan sukses lama dihapus. Jika validasi
lolos, aplikasi menyiapkan query, mengikat parameter, lalu memeriksa hasil
`mysqli_stmt_execute()`. Kegagalan menyiapkan, mengikat, atau menjalankan query
dicatat ke log dan ditampilkan sebagai pesan error dengan nilai formulir tetap
tersedia. Statement ditutup di blok `finally`.

Data valid yang dikirim dari Formulir Kontak disimpan ke tabel
`tbl_kontak_2611500013` menggunakan `mysqli_prepare()` dan
`mysqli_stmt_bind_param()` dengan placeholder. Parameter semester dikirim
sebagai integer (`i`), sedangkan tujuh parameter lainnya dikirim sebagai string
(`s`). Pengiriman yang gagal menampilkan pesan dan mencatat detail teknis ke log
PHP. Setiap kiriman POST dialihkan kembali ke `index.php#contact`; pesan
keberhasilan atau error hanya ditampilkan sekali. Jika validasi atau penyimpanan
gagal, nilai formulir dipulihkan dari session setelah di-escape dengan
`bersihkan()`. Pada pemuatan GET setelah redirect, pesan error dibaca sebagai
`$errors`, kemudian `form_errors`, `status_validasi`, dan `old_input` langsung
dihapus dari session agar tidak muncul kembali saat halaman di-refresh.

## Hasil Pengujian Pertemuan 12

- **Validasi PHP dan old input:** pengujian POST langsung dilakukan tanpa
  mengubah atribut `data-validation="contact"` di file. Nama `Al`, email
  `https://gmail.com`, semester `20`, dan tanpa pilihan minat menampilkan daftar
  error dari PHP. Nilai yang dikirim kembali terisi pada formulir dan jumlah
  record tidak bertambah.
- **CREATE dan READ:** submit valid Budi Santoso
  (`budi@atmaluhur.ac.id`, semester 3, minat HTML dan CSS, prodi SI) berhasil.
  Flash sukses tampil, formulir kosong setelah redirect, dan data muncul di
  tabel halaman. ID database tercatat 2; jumlah record tabel aktif bertambah
  dari 1 menjadi 2. Pengujian ini dilakukan sebelum primary key digeser menjadi
  0 dan 1; dump yang diperbarui kini memakai ID Andi 0 dan Ricko Ferdian 1.
- **PRG dan refresh:** setelah halaman hasil redirect di-refresh, flash sukses
  hilang dan jumlah record tetap 2, sehingga submit tidak terulang.
- **Penanganan gagal INSERT:** jalur prepare, bind, dan execute telah diperiksa
  di kode. Kegagalan dicatat ke log, pesan error dan old input disimpan ke
  session, serta statement ditutup di `finally`. Skenario gagal INSERT tidak
  dipicu secara runtime.
- **Database ID mulai 0:** dump SQL diperbarui agar data contoh tabel aktif
  memiliki ID 0 dan 1 serta nilai AUTO_INCREMENT berikutnya 2. Database lokal
  yang sudah terimpor sebelumnya perlu diimpor ulang atau dimigrasikan agar
  nilai primary key-nya ikut berubah. Database Laragon saat ini sudah diuji
  berisi ID 0–3 dan AUTO_INCREMENT 4; seluruh data tetap dipertahankan.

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
<?= bersihkan($_SESSION["old_input"]["nama"] ?? "") ?>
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

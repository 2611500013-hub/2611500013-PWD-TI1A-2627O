<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

require_once __DIR__ . "/fungsi.php";
require_once __DIR__ . "/koneksi.php";

function identitasKontakSudahTerdaftar(mysqli $koneksi, string $kolom, string $nilai, ?int $idKecuali = null): bool
{
	if (!in_array($kolom, ["nim", "email"], true)) {
		throw new InvalidArgumentException("Kolom identitas tidak valid.");
	}

	$sqlCekIdentitas = $idKecuali === null
		? "SELECT id FROM tbl_kontak_2611500013 WHERE {$kolom} = ? LIMIT 1"
		: "SELECT id FROM tbl_kontak_2611500013 WHERE {$kolom} = ? AND id <> ? LIMIT 1";
	$stmtCekIdentitas = mysqli_prepare($koneksi, $sqlCekIdentitas);
	if ($stmtCekIdentitas === false) {
		throw new RuntimeException("Gagal menyiapkan pemeriksaan identitas: " . mysqli_error($koneksi));
	}

	try {
		$parameterTerikat = $idKecuali === null
			? mysqli_stmt_bind_param($stmtCekIdentitas, "s", $nilai)
			: mysqli_stmt_bind_param($stmtCekIdentitas, "si", $nilai, $idKecuali);
		if (!$parameterTerikat || !mysqli_stmt_execute($stmtCekIdentitas) || !mysqli_stmt_store_result($stmtCekIdentitas)) {
			throw new RuntimeException("Gagal memeriksa identitas: " . mysqli_stmt_error($stmtCekIdentitas));
		}

		return mysqli_stmt_num_rows($stmtCekIdentitas) > 0;
	} finally {
		mysqli_stmt_close($stmtCekIdentitas);
	}
}

$sql = "SELECT * FROM tbl_kontak_2611500013 ORDER BY id ASC";
$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
	die("Gagal mengambil data kontak: " . mysqli_error($koneksi));
}

$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
	$dataKontak[] = $baris;
}
mysqli_free_result($hasil);

$pesanEdit = "";
$dataEdit = null;

if (isset($_GET["id"])) {
	$idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";
	$idValid = filter_var($idInput, FILTER_VALIDATE_INT, [
		"options" => ["min_range" => 0],
	]);

	if ($idValid === false) {
		$pesanEdit = "ID data tidak valid.";
	} else {
		$stmtEdit = mysqli_prepare($koneksi, "SELECT * FROM tbl_kontak_2611500013 WHERE id = ?");
		if ($stmtEdit === false) {
			die("Gagal menyiapkan query edit: " . mysqli_error($koneksi));
		}

		if (!mysqli_stmt_bind_param($stmtEdit, "i", $idValid)) {
			$pesanGagalEdit = mysqli_stmt_error($stmtEdit);
			mysqli_stmt_close($stmtEdit);
			die("Gagal mengikat parameter edit: " . $pesanGagalEdit);
		}

		if (!mysqli_stmt_execute($stmtEdit)) {
			$pesanGagalEdit = mysqli_stmt_error($stmtEdit);
			mysqli_stmt_close($stmtEdit);
			die("Gagal menjalankan query edit: " . $pesanGagalEdit);
		}

		$hasilEdit = mysqli_stmt_get_result($stmtEdit);
		if ($hasilEdit === false) {
			$pesanGagalEdit = mysqli_stmt_error($stmtEdit);
			mysqli_stmt_close($stmtEdit);
			die("Gagal mengambil hasil query edit: " . $pesanGagalEdit);
		}

		$dataEdit = mysqli_fetch_assoc($hasilEdit);
		if ($dataEdit === false) {
			$pesanGagalEdit = mysqli_error($koneksi);
			mysqli_free_result($hasilEdit);
			mysqli_stmt_close($stmtEdit);
			die("Gagal membaca data edit: " . $pesanGagalEdit);
		}

		mysqli_free_result($hasilEdit);
		mysqli_stmt_close($stmtEdit);
		$pesanEdit = $dataEdit === null
			? "Data dengan ID tersebut tidak ditemukan."
			: "Data berhasil ditemukan.";
	}
}

// P7: Memproses data formulir dan menyimpannya ke dalam session.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	if (($_POST["action"] ?? "") === "edit_rencana") {
		if (isset($_SESSION["data_kegiatan"]) && is_array($_SESSION["data_kegiatan"])) {
			$_SESSION["edit_kegiatan"] = $_SESSION["data_kegiatan"];
		}
		unset($_SESSION["sukses_hapus_kegiatan"]);

		header("Location: index.php#rencana-kegiatan");
		exit;
	}

	if (($_POST["action"] ?? "") === "submit_rencana") {
		$nimMahasiswa = trim((string) ($_POST["nim_mahasiswa"] ?? ""));
		$namaKegiatan = trim((string) ($_POST["nama_kegiatan"] ?? ""));
		$kategoriKegiatan = trim((string) ($_POST["kategori_kegiatan"] ?? ""));
		$dosenPembimbing = trim((string) ($_POST["dosen_pembimbing"] ?? ""));
		$targetPeserta = trim((string) ($_POST["target_peserta"] ?? ""));
		$tanggalPelaksanaan = trim((string) ($_POST["tanggal_pelaksanaan"] ?? ""));
		$lokasiKegiatan = trim((string) ($_POST["lokasi_kegiatan"] ?? ""));
		$deskripsiKegiatan = trim((string) ($_POST["deskripsi_kegiatan"] ?? ""));
		$kategoriValid = in_array($kategoriKegiatan, [
			"Akademik",
			"Non-Akademik",
			"Organisasi",
			"Pemahaman Tentang Teknik Informatika",
		], true);
		$dosenValid = in_array($dosenPembimbing, [
			"Yohanes Setiawan, M.Kom.",
			"Chandra Kirana, M.Kom.",
			"Dr. Ellya Helmud, M.Kom.",
		], true);
		$targetValid = in_array($targetPeserta, [
			"Internal Kelas TI1A",
			"Mahasiswa Fakultas TI",
			"Umum / Luar Kampus",
		], true);
		$tanggalValid = DateTime::createFromFormat("!Y-m-d", $tanggalPelaksanaan);

		if (
			!preg_match("/^\d{10}$/", $nimMahasiswa) ||
			$namaKegiatan === "" ||
			!$kategoriValid ||
			!$dosenValid ||
			!$targetValid ||
			!$tanggalValid ||
			$tanggalValid->format("Y-m-d") !== $tanggalPelaksanaan ||
			$lokasiKegiatan === "" ||
			$deskripsiKegiatan === ""
		) {
			$_SESSION["error_kegiatan"] = "Lengkapi semua data kegiatan dengan benar.";
			unset($_SESSION["sukses_kegiatan"], $_SESSION["data_kegiatan"]);
			header("Location: index.php#rencana-kegiatan");
			exit;
		}

		$_SESSION["data_kegiatan"] = [
			"nim_mahasiswa" => $nimMahasiswa,
			"nama" => $namaKegiatan,
			"kategori" => $kategoriKegiatan,
			"dosen_pembimbing" => $dosenPembimbing,
			"target_peserta" => $targetPeserta,
			"tanggal" => $tanggalPelaksanaan,
			"lokasi" => $lokasiKegiatan,
			"deskripsi" => $deskripsiKegiatan,
		];
		$_SESSION["sukses_kegiatan"] = true;
		unset($_SESSION["error_kegiatan"]);
		unset($_SESSION["edit_kegiatan"]);

		header("Location: index.php#hasilKegiatan");
		exit;
	}

	if (($_POST["action"] ?? "") === "hapus_rencana") {
		unset($_SESSION["data_kegiatan"], $_SESSION["sukses_kegiatan"]);
		$_SESSION["sukses_hapus_kegiatan"] = "Informasi rencana kegiatan berhasil dihapus.";
		unset($_SESSION["error_kegiatan"]);

		header("Location: index.php#rencana-kegiatan");
		exit;
	}

	// P15: membatasi aksi formulir kontak agar hanya tambah, update, atau hapus.
	$aksiForm = is_string($_POST["aksi"] ?? null)
		? trim($_POST["aksi"])
		: (is_string($_POST["action"] ?? null) ? trim($_POST["action"]) : "");

	if ($aksiForm === "update_contact") {
		$aksiForm = "update";
	} elseif ($aksiForm === "") {
		$aksiForm = "tambah";
	}

	if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) {
		$_SESSION["form_errors"] = ["Aksi formulir tidak valid."];
		unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
		header("Location: index.php#contact");
		exit;
	}

	// P15: Memvalidasi primary key sebelum proses DELETE.
	if ($aksiForm === "hapus") {
		$idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
		$idHapus = filter_var($idInput, FILTER_VALIDATE_INT, [
			"options" => ["min_range" => 0],
		]);

		if ($idHapus === false) {
			$_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."];
			unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
		} else {
			$sqlDelete = "DELETE FROM tbl_kontak_2611500013 WHERE id = ?";
			$stmtDelete = mysqli_prepare($koneksi, $sqlDelete);

			if ($stmtDelete === false) {
				$_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."];
				unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
			} else {
				mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);

				if (mysqli_stmt_execute($stmtDelete)) {
					if (mysqli_stmt_affected_rows($stmtDelete) === 1) {
						$_SESSION["status_validasi"] = "Data berhasil dihapus.";
						unset($_SESSION["form_errors"], $_SESSION["old_input"]);
					} else {
						$_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."];
						unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
					}
				} else {
					$_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."];
					unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
				}
				mysqli_stmt_close($stmtDelete);
			}
		}

		// P15: Pola PRG (Post-Redirect-Get).
		header("Location: index.php#contact");
		exit;
	}

	$isUpdateRequest = ($_POST["action"] ?? "") === "update_contact";
	$idUpdate = null;
	$nim = is_string($_POST["nim"] ?? null) ? trim($_POST["nim"]) : "";
	$nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
	$email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
	$semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
	$tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
	$jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
	$minatMasuk = $_POST["minat"] ?? [];
	$prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
	$pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

	if (!is_array($minatMasuk)) {
		$minatMasuk = [];
	}
	$minatValid = array_values(array_filter($minatMasuk, static function ($item): bool {
		return is_string($item) && in_array($item, ["HTML", "CSS"], true);
	}));
	$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT, [
		"options" => ["min_range" => 1, "max_range" => 14],
	]);
	$tanggalValid = DateTime::createFromFormat("!Y-m-d", $tanggal);
	$minatTersimpan = implode(", ", $minatValid);
	$oldInput = [
		"nim" => $nim,
		"nama" => $nama,
		"email" => $email,
		"semester" => $semesterForm,
		"tanggal" => $tanggal,
		"jenis_pesan" => $jenisPesan,
		"minat" => $minatValid,
		"prodi" => $prodi,
		"pesan" => $pesan,
	];

	$errors = [];
	if ($isUpdateRequest) {
		$idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
		$idValid = filter_var($idInput, FILTER_VALIDATE_INT, [
			"options" => ["min_range" => 0],
		]);
		if ($idValid === false) {
			$errors[] = "ID data yang akan diperbarui tidak valid.";
		} else {
			$idUpdate = (int) $idValid;
			$idTersedia = array_map("intval", array_column($dataKontak, "id"));
			if (!in_array($idUpdate, $idTersedia, true)) {
				$errors[] = "Data yang akan diperbarui tidak ditemukan.";
			}
		}
	}

	if ($nama === "") {
		$errors[] = "Nama lengkap wajib diisi.";
	} elseif (mb_strlen($nama, "UTF-8") < 3) {
		$errors[] = "Nama lengkap minimal 3 karakter.";
	}
	if (mb_strlen($nama, "UTF-8") > 50) {
		$errors[] = "Nama lengkap maksimal 50 karakter.";
	}
	if ($nim === "") {
		$errors[] = "NIM wajib diisi.";
	} elseif (!preg_match("/\A[0-9]+\z/", $nim)) {
		$errors[] = "NIM hanya boleh berisi angka.";
	} elseif (strlen($nim) > 15) {
		$errors[] = "NIM maksimal 15 digit.";
	}
	if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
		$errors[] = "Masukkan alamat email yang valid.";
	}
	if (strlen($email) > 255) {
		$errors[] = "Email maksimal 255 karakter.";
	}
	if ($semesterValid === false) {
		$errors[] = "Semester harus berupa angka antara 1 sampai 14.";
	}
	if (
		$tanggalValid === false ||
		$tanggalValid->format("Y-m-d") !== $tanggal
	) {
		$errors[] = "Tanggal kunjungan tidak valid.";
	}
	if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
		$errors[] = "Pilih jenis pesan yang valid.";
	}
	if ($minatValid === []) {
		$errors[] = "Pilih minimal satu topik yang diminati.";
	}
	if (mb_strlen($minatTersimpan, "UTF-8") > 50) {
		$errors[] = "Topik yang diminati terlalu panjang.";
	}
	if (!in_array($prodi, ["SI", "TI"], true)) {
		$errors[] = "Pilih program studi yang valid.";
	}
	if ($pesan === "") {
		$errors[] = "Pesan wajib diisi.";
	} elseif (mb_strlen($pesan, "UTF-8") > 300) {
		$errors[] = "Pesan maksimal 300 karakter.";
	}

	if (!$isUpdateRequest || $idUpdate !== null) {
		foreach ([
			["nim", $nim, preg_match("/\A[0-9]{1,15}\z/", $nim) === 1],
			["email", $email, filter_var($email, FILTER_VALIDATE_EMAIL) !== false && strlen($email) <= 255],
		] as [$kolom, $nilai, $nilaiValid]) {
			if (!$nilaiValid) {
				continue;
			}

			try {
				if (identitasKontakSudahTerdaftar($koneksi, $kolom, $nilai, $isUpdateRequest ? $idUpdate : null)) {
					$namaKolom = $kolom === "nim" ? "NIM" : "Email";
					$errors[] = $namaKolom . " sudah digunakan oleh data kontak lain.";
				}
			} catch (RuntimeException $exception) {
				error_log("Gagal memeriksa duplikasi " . $kolom . ": " . $exception->getMessage());
				$errors[] = "Data " . ($kolom === "nim" ? "NIM" : "email") . " tidak dapat diperiksa saat ini.";
			}
		}
	}

	if ($errors !== []) {
		$_SESSION["form_errors"] = $errors;
		$_SESSION["old_input"] = $oldInput;
		unset($_SESSION["status_validasi"]);
	} else {
		$stmt = false;
		try {
			if ($isUpdateRequest) {
				$sqlInsert = "UPDATE tbl_kontak_2611500013
					SET nim = ?, nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
					WHERE id = ?";
			} elseif ($dataKontak === []) {
				if (!mysqli_query($koneksi, "ALTER TABLE tbl_kontak_2611500013 AUTO_INCREMENT = 1")) {
					throw new RuntimeException("Gagal mengatur ID awal: " . mysqli_error($koneksi));
				}
				$sqlInsert = "INSERT INTO tbl_kontak_2611500013
					(id, nim, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
				VALUES
					(0, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
			} else {
				$sqlInsert = "INSERT INTO tbl_kontak_2611500013
					(nim, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
				VALUES
					(?, ?, ?, ?, ?, ?, ?, ?, ?)";
			}
			$stmt = mysqli_prepare($koneksi, $sqlInsert);
			if ($stmt === false) {
				throw new RuntimeException("Gagal menyiapkan query: " . mysqli_error($koneksi));
			}

			$parameterTerikat = $isUpdateRequest
				? mysqli_stmt_bind_param(
					$stmt,
					"sssisssssi",
					$nim,
					$nama,
					$email,
					$semesterValid,
					$tanggal,
					$jenisPesan,
					$minatTersimpan,
					$prodi,
					$pesan,
					$idUpdate
				)
				: mysqli_stmt_bind_param(
					$stmt,
					"sssisssss",
					$nim,
					$nama,
					$email,
					$semesterValid,
					$tanggal,
					$jenisPesan,
					$minatTersimpan,
					$prodi,
					$pesan
				);
			if (!$parameterTerikat || !mysqli_stmt_execute($stmt)) {
				throw new RuntimeException("Gagal menjalankan query: " . mysqli_stmt_error($stmt));
			}

			$_SESSION["status_validasi"] = $isUpdateRequest
				? "Data kontak berhasil diperbarui."
				: "Data berhasil disimpan ke database.";
			unset($_SESSION["form_errors"], $_SESSION["old_input"]);
		} catch (RuntimeException $exception) {
			error_log("Gagal menyimpan formulir kontak: " . $exception->getMessage());
			$_SESSION["form_errors"] = [
				$isUpdateRequest
					? "Data gagal diperbarui. Pastikan MySQL aktif dan database sudah diimpor."
					: "Data gagal disimpan. Pastikan MySQL aktif dan database sudah diimpor.",
			];
			$_SESSION["old_input"] = $oldInput;
			unset($_SESSION["status_validasi"]);
		} finally {
			if ($stmt instanceof mysqli_stmt) {
				mysqli_stmt_close($stmt);
			}
		}
	}

	// PRG: mencegah pengiriman POST berulang ketika halaman dimuat ulang.
	$redirect = $isUpdateRequest && $idUpdate !== null
		? "index.php?id=" . rawurlencode((string) $idUpdate) . "#contact"
		: "index.php#contact";
	header("Location: " . $redirect);
	exit;
}

$statusValidasi = $_SESSION["status_validasi"] ?? "";
$errors = $_SESSION["form_errors"] ?? [];
$oldInput = $_SESSION["old_input"] ?? [];
unset($_SESSION["status_validasi"], $_SESSION["form_errors"], $_SESSION["old_input"]);

if (!is_string($statusValidasi)) {
	$statusValidasi = "";
}
if (!is_array($errors)) {
	$errors = [];
}
$errors = array_values(array_filter($errors, "is_string"));
if (!is_array($oldInput)) {
	$oldInput = [];
}
$recordDitemukan = ($dataEdit !== null);
$modeEdit = $recordDitemukan;
$nilaiForm = $oldInput !== [] ? $oldInput : ($recordDitemukan ? $dataEdit : []);
$minatForm = $nilaiForm["minat"] ?? [];
if ($recordDitemukan && $oldInput === []) {
	$minatForm = array_map("trim", explode(",", $dataEdit["minat"]));
}
if (!is_array($minatForm)) {
	$minatForm = [];
}

// Mengamankan data sebelum ditampilkan kembali ke halaman HTML.
// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2611500013";
$namaMahasiswa = "Ricko Ferdian";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 0;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "https://github.com/2611500013-hub/2611500013-PWD-TI1A-2627O.git";

// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>

			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#rencana-kegiatan">Rencana Kegiatan</a></li>
				<li><a href="#contact">Kontak</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; ?>.</p>

			<img src="img/foto-profil.jpg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
				<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
				<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
				<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
				<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
				<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					// Perulangan for tanpa array; materi larik dibahas pada P9.
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++; // operator penugasan
					}
					?>
				</ol>

			</article>
		</section>

		<section id="rencana-kegiatan">
			<div class="container">
				<h2>Rencana Kegiatan Mahasiswa</h2>

				<?php if (isset($_SESSION["error_kegiatan"])): ?>
					<div class="kegiatan-alert kegiatan-alert-error" role="alert">
						<?= bersihkan($_SESSION["error_kegiatan"]) ?>
					</div>
					<?php unset($_SESSION["error_kegiatan"]); ?>
				<?php endif; ?>

				<?php if (isset($_SESSION["sukses_hapus_kegiatan"])): ?>
					<div class="kegiatan-alert kegiatan-alert-success" role="status">
						<?= bersihkan($_SESSION["sukses_hapus_kegiatan"]) ?>
					</div>
					<?php unset($_SESSION["sukses_hapus_kegiatan"]); ?>
				<?php endif; ?>

				<form id="formKegiatan" action="index.php#rencana-kegiatan" method="post">
					<input type="hidden" name="action" value="submit_rencana">
					<?php
					$kegiatanForm = is_array($_SESSION["edit_kegiatan"] ?? null)
						? $_SESSION["edit_kegiatan"]
						: [];
					?>

					<div class="form-group">
						<label for="nim_mahasiswa">NIM Pengusul</label>
						<input type="text" id="nim_mahasiswa" name="nim_mahasiswa" class="input-form" placeholder="Contoh: 2611500013" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" value="<?= bersihkan($kegiatanForm["nim_mahasiswa"] ?? "") ?>" required>
					</div>

					<div class="form-group">
						<label for="nama_kegiatan">Nama Kegiatan</label>
						<input type="text" id="nama_kegiatan" name="nama_kegiatan" class="input-form" value="<?= bersihkan($kegiatanForm["nama"] ?? "") ?>" required>
					</div>

					<div class="form-group">
						<label for="kategori_kegiatan">Kategori Kegiatan</label>
						<select id="kategori_kegiatan" name="kategori_kegiatan" class="input-form" required>
							<option value="">-- Pilih Kategori --</option>
							<option value="Akademik" <?= ($kegiatanForm["kategori"] ?? "") === "Akademik" ? "selected" : "" ?>>Akademik (Seminar/Workshop)</option>
							<option value="Non-Akademik" <?= ($kegiatanForm["kategori"] ?? "") === "Non-Akademik" ? "selected" : "" ?>>Non-Akademik (Olahraga/Seni)</option>
							<option value="Organisasi" <?= ($kegiatanForm["kategori"] ?? "") === "Organisasi" ? "selected" : "" ?>>Organisasi (Rapat/LDKM)</option>
							<option value="Pemahaman Tentang Teknik Informatika" <?= ($kegiatanForm["kategori"] ?? "") === "Pemahaman Tentang Teknik Informatika" ? "selected" : "" ?>>Pemahaman Tentang Teknik Informatika</option>
						</select>
					</div>

					<div class="form-group">
						<label for="dosen_pembimbing">Dosen Penanggung Jawab / Pembimbing</label>
						<select id="dosen_pembimbing" name="dosen_pembimbing" class="input-form" required>
							<option value="">-- Pilih Dosen --</option>
							<option value="Yohanes Setiawan, M.Kom." <?= ($kegiatanForm["dosen_pembimbing"] ?? "") === "Yohanes Setiawan, M.Kom." ? "selected" : "" ?>>Yohanes Setiawan, M.Kom.</option>
							<option value="Chandra Kirana, M.Kom." <?= ($kegiatanForm["dosen_pembimbing"] ?? "") === "Chandra Kirana, M.Kom." ? "selected" : "" ?>>Chandra Kirana, M.Kom.</option>
							<option value="Dr. Ellya Helmud, M.Kom." <?= ($kegiatanForm["dosen_pembimbing"] ?? "") === "Dr. Ellya Helmud, M.Kom." ? "selected" : "" ?>>Dr. Ellya Helmud, M.Kom.</option>
						</select>
					</div>

					<div class="form-group">
						<label for="target_peserta">Target Peserta</label>
						<select id="target_peserta" name="target_peserta" class="input-form" required>
							<option value="">-- Pilih Target --</option>
							<option value="Internal Kelas TI1A" <?= ($kegiatanForm["target_peserta"] ?? "") === "Internal Kelas TI1A" ? "selected" : "" ?>>Internal Kelas TI1A</option>
							<option value="Mahasiswa Fakultas TI" <?= ($kegiatanForm["target_peserta"] ?? "") === "Mahasiswa Fakultas TI" ? "selected" : "" ?>>Mahasiswa Fakultas TI</option>
							<option value="Umum / Luar Kampus" <?= ($kegiatanForm["target_peserta"] ?? "") === "Umum / Luar Kampus" ? "selected" : "" ?>>Umum / Luar Kampus</option>
						</select>
					</div>

					<div class="form-group">
						<label for="tanggal_pelaksanaan">Tanggal Pelaksanaan</label>
						<input type="date" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" class="input-form" value="<?= bersihkan($kegiatanForm["tanggal"] ?? "") ?>" required>
					</div>

					<div class="form-group">
						<label for="lokasi_kegiatan">Lokasi Kegiatan</label>
						<input type="text" id="lokasi_kegiatan" name="lokasi_kegiatan" class="input-form" value="<?= bersihkan($kegiatanForm["lokasi"] ?? "") ?>" required>
					</div>

					<div class="form-group">
						<label for="deskripsi_kegiatan">Deskripsi Kegiatan</label>
						<textarea id="deskripsi_kegiatan" name="deskripsi_kegiatan" class="input-form" rows="4" required><?= bersihkan($kegiatanForm["deskripsi"] ?? "") ?></textarea>
					</div>

					<button type="submit">Kirim</button>
					<button type="reset">Batal</button>
				</form>

				<?php if (isset($_SESSION["sukses_kegiatan"], $_SESSION["data_kegiatan"])): ?>
					<article id="hasilKegiatan" class="kegiatan-success-card" role="status">
						<div class="kegiatan-card-header">
							<div>
								<p class="kegiatan-card-eyebrow">Rencana tersimpan</p>
								<h3>Kegiatan Berhasil Direncanakan!</h3>
							</div>
							<span class="kegiatan-status-badge">Terjadwal</span>
						</div>
						<dl class="kegiatan-data-grid">
							<div class="kegiatan-data-item">
								<dt>Informasi Pengusul</dt>
								<dd><?= bersihkan($_SESSION["data_kegiatan"]["nim_mahasiswa"]) ?></dd>
							</div>
							<div class="kegiatan-data-item">
								<dt>Nama Kegiatan</dt>
								<dd><?= bersihkan($_SESSION["data_kegiatan"]["nama"]) ?></dd>
							</div>
							<div class="kegiatan-data-item">
								<dt>Kategori Kegiatan</dt>
								<dd><?= bersihkan($_SESSION["data_kegiatan"]["kategori"]) ?></dd>
							</div>
							<div class="kegiatan-data-item">
								<dt>Dosen Penanggung Jawab / Pembimbing</dt>
								<dd><?= bersihkan($_SESSION["data_kegiatan"]["dosen_pembimbing"]) ?></dd>
							</div>
							<div class="kegiatan-data-item">
								<dt>Target Peserta</dt>
								<dd><?= bersihkan($_SESSION["data_kegiatan"]["target_peserta"]) ?></dd>
							</div>
							<div class="kegiatan-data-item">
								<dt>Tanggal Pelaksanaan</dt>
								<dd><?= bersihkan($_SESSION["data_kegiatan"]["tanggal"]) ?></dd>
							</div>
							<div class="kegiatan-data-item">
								<dt>Lokasi Kegiatan</dt>
								<dd><?= bersihkan($_SESSION["data_kegiatan"]["lokasi"]) ?></dd>
							</div>
							<div class="kegiatan-data-item kegiatan-data-description">
								<dt>Deskripsi Kegiatan</dt>
								<dd><?= nl2br(bersihkan($_SESSION["data_kegiatan"]["deskripsi"])) ?></dd>
							</div>
						</dl>
						<div class="kegiatan-data-actions">
							<form action="index.php" method="post">
								<input type="hidden" name="action" value="edit_rencana">
								<button class="kegiatan-edit-button" type="submit">Edit</button>
							</form>
							<form action="index.php" method="post"
								onsubmit="return confirm('Apakah Anda yakin ingin menghapus rencana kegiatan ini?');">
								<input type="hidden" name="action" value="hapus_rencana">
								<button class="kegiatan-delete-button" type="submit">Delete</button>
							</form>
						</div>
					</article>
				<?php endif; ?>
			</div>

		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" rel="noopener noreferrer" href="<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.
			</p>

			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>
				<?php if ($modeEdit): ?>
					<input type="hidden" name="action" value="update_contact" />
					<input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]) ?>" />
				<?php endif; ?>
				<?php if ($errors !== []): ?>
					<ul class="form-feedback-error" role="alert">
						<?php foreach ($errors as $formError): ?>
							<li><?= bersihkan($formError) ?></li>
						<?php endforeach; ?>
					</ul>
				<?php elseif ($statusValidasi !== ""): ?>
					<p class="form-feedback form-feedback-success" role="status">
						<?= bersihkan($statusValidasi) ?>
					</p>
				<?php endif; ?>

				<div class="form-group">
					<label for="nim">NIM</label><br />

					<input
						class="input-form"
						type="text"
						id="nim"
						name="nim"
						placeholder="Silahkan masukan NIM mahasiswa"
						inputmode="numeric"
						pattern="[0-9]{1,15}"
						maxlength="15"
						value="<?= bersihkan($nilaiForm["nim"] ?? "") ?>"
						required />
				</div>

				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />

					<input
						class="input-form"
						type="text"
						id="nama"
						name="nama"
						placeholder="Masukkan nama lengkap"
						minlength="3"
						maxlength="50"
						value="<?= bersihkan($nilaiForm["nama"] ?? "") ?>"
						required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />

					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" value="<?= bersihkan($nilaiForm["email"] ?? "") ?>" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />

					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" value="<?= bersihkan($nilaiForm["semester"] ?? "") ?>" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />

					<input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= bersihkan($nilaiForm["tanggal"] ?? "") ?>" required />
				</div>

				<div class="form-group form-group-options">
					<p>Jenis Pesan</p>

					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?> required />
					<label for="pertanyaan">Pertanyaan</label>

					<input type="radio" id="saran" name="jenis_pesan" value="saran" <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?> />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group form-group-options">
					<p>Topik yang Diminati</p>

					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= in_array("HTML", $minatForm, true) ? "checked" : "" ?> />
					<label for="minat-html">HTML</label>

					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= in_array("CSS", $minatForm, true) ? "checked" : "" ?> />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />

					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
						<option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group form-group-wide">
					<label for="pesan">Pesan</label><br />

					<textarea
						class="input-form"
						id="pesan"
						name="pesan"
						maxlength="300"
						placeholder="Tulis pesan Anda"
						required><?= bersihkan($nilaiForm["pesan"] ?? "") ?></textarea>
				</div>

				<?php if ($modeEdit): ?>
					<div class="form-actions">
						<button type="submit">Simpan Perubahan</button>
						<button type="button" data-cancel-edit>Batal</button>
					</div>
				<?php else: ?>
					<button type="submit">Kirim</button>
					<button type="reset">Batal</button>
				<?php endif; ?>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>
			<?php if (isset($_GET["id"])): ?>
				<p class="form-feedback" role="status"><?= bersihkan($pesanEdit) ?></p>
			<?php endif; ?>

			<div class="submission-table-wrapper">
				<h3>Data Kontak yang Tersimpan</h3>
				<table class="submission-table">
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">NIM</th>
							<th scope="col">Nama</th>
							<th scope="col">Email</th>
							<th scope="col">Semester</th>
							<th scope="col">Tanggal</th>
							<th scope="col">Jenis Pesan</th>
							<th scope="col">Minat</th>
							<th scope="col">Prodi</th>
							<th scope="col">Pesan</th>
							<th scope="col">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($dataKontak === []): ?>
							<tr>
								<td colspan="11">Belum ada data yang disubmit.</td>
							</tr>
						<?php else: ?>
							<?php foreach ($dataKontak as $barisKontak): ?>
								<tr>
									<td><?= bersihkan($barisKontak["id"]) ?></td>
									<td><?= bersihkan($barisKontak["nim"]) ?></td>
									<td><?= bersihkan($barisKontak["nama"]) ?></td>
									<td><?= bersihkan($barisKontak["email"]) ?></td>
									<td><?= bersihkan($barisKontak["semester"]) ?></td>
									<td><?= bersihkan($barisKontak["tanggal"]) ?></td>
									<td><?= bersihkan($barisKontak["jenis_pesan"]) ?></td>
									<td><?= bersihkan($barisKontak["minat"]) ?></td>
									<td><?= bersihkan($barisKontak["prodi"]) ?></td>
									<td><?= bersihkan($barisKontak["pesan"]) ?></td>
									<td>
										<div class="aksi-data">
											<a class="btn-edit" href="index.php?id=<?= bersihkan($barisKontak["id"]); ?>#contact">Edit</a>
											<form action="index.php" method="post"
												onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
												<input type="hidden" name="aksi" value="hapus" />
												<input type="hidden" name="id" value="<?= bersihkan($barisKontak["id"]); ?>" />
												<button class="btn-delete" type="submit">Delete</button>
											</form>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>

		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>
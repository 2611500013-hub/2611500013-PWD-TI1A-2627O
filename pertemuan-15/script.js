// Navigasi responsif.
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");

if (navToggle && navMenu) {
  navToggle.addEventListener("click", () => {
    const isOpen = navMenu.classList.toggle("nav-open");
    navToggle.setAttribute("aria-expanded", String(isOpen));
    navToggle.setAttribute(
      "aria-label",
      isOpen ? "Tutup navigasi" : "Buka navigasi",
    );
  });
}

// Validasi formulir Kontak.
// Selector menggunakan atribut/class, bukan ID formulir tertentu,
// sehingga formulir lain dapat ditambahkan dengan ID yang berbeda.
const contactForms = document.querySelectorAll(
  'form[data-validation="contact"]',
);

document.querySelectorAll("[data-cancel-edit]").forEach((cancelButton) => {
  cancelButton.addEventListener("click", () => {
    window.location.assign("index.php#contact");
  });
});

contactForms.forEach((contactForm) => {
  const formFeedback = contactForm.querySelector("[data-form-feedback]");

  const ambilInput = (nama) => contactForm.elements.namedItem(nama);

  contactForm.addEventListener("submit", (event) => {
    // Mencegah pengiriman otomatis sebelum seluruh validasi selesai.
    event.preventDefault();

    const nimInput = ambilInput("nim");
    const namaInput = ambilInput("nama");
    const emailInput = ambilInput("email");
    const semesterInput = ambilInput("semester");
    const tanggalInput = ambilInput("tanggal");
    const prodiInput = ambilInput("prodi");
    const pesanInput = ambilInput("pesan");
    const jenisPesan = contactForm.querySelector(
      'input[name="jenis_pesan"]:checked',
    );
    const topikDipilih = contactForm.querySelectorAll(
      'input[name="minat[]"]:checked',
    );

    const nim = nimInput.value.trim();
    const nama = namaInput.value.trim();
    const email = emailInput.value.trim();
    const semester = Number(semesterInput.value);
    const tanggal = tanggalInput.value;
    const prodi = prodiInput.value;
    const pesan = pesanInput.value.trim();

    const tampilkanKesalahan = (pesanKesalahan) => {
      if (formFeedback) {
        formFeedback.textContent = pesanKesalahan;
        formFeedback.className = "form-feedback-error";
      }
    };

    if (formFeedback) {
      formFeedback.textContent = "";
      formFeedback.className = "form-feedback";
    }

    if (!/^[0-9]{1,15}$/.test(nim)) {
      tampilkanKesalahan("NIM wajib diisi dengan angka, maksimal 15 digit.");
      return;
    }

    if (nama.length < 3 || nama.length > 50) {
      tampilkanKesalahan("Nama lengkap harus diisi 3 sampai 50 karakter.");
      return;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      tampilkanKesalahan("Masukkan alamat email yang valid.");
      return;
    }

    if (
      semesterInput.value.trim() === "" ||
      !Number.isInteger(semester) ||
      semester < 1 ||
      semester > 14
    ) {
      tampilkanKesalahan("Semester harus diisi dengan angka 1 sampai 14.");
      return;
    }

    if (tanggal === "") {
      tampilkanKesalahan("Tanggal kunjungan harus diisi.");
      return;
    }

    if (!jenisPesan) {
      tampilkanKesalahan("Pilih jenis pesan.");
      return;
    }

    if (topikDipilih.length === 0) {
      tampilkanKesalahan("Pilih minimal satu topik yang diminati.");
      return;
    }

    if (prodi === "") {
      tampilkanKesalahan("Pilih program studi.");
      return;
    }

    if (pesan.length === 0 || pesan.length > 300) {
      tampilkanKesalahan("Pesan harus diisi dan maksimal 300 karakter.");
      return;
    }

    // Mengirim formulir setelah seluruh validasi JavaScript berhasil.
    // HTMLFormElement.submit() tidak memicu event submit kembali.
    contactForm.submit();
  });

  contactForm.addEventListener("reset", () => {
    if (formFeedback) {
      formFeedback.textContent = "";
      formFeedback.className = "form-feedback";
    }
  });

  contactForm.addEventListener("input", () => {
    if (formFeedback) {
      formFeedback.textContent = "";
      formFeedback.className = "form-feedback";
    }
  });
});

const formKegiatan = document.getElementById("formKegiatan");

if (formKegiatan) {
  formKegiatan.addEventListener("submit", (event) => {
    const nimMahasiswa = document.getElementById("nim_mahasiswa").value.trim();
    const anggaran = document.getElementById("anggaran_kegiatan").value.trim();
    const nama = document.getElementById("nama_kegiatan").value.trim();
    const kategori = document.getElementById("kategori_kegiatan").value;
    const dosenPembimbing = document.getElementById("dosen_pembimbing").value;
    const targetPeserta = document.getElementById("target_peserta").value;
    const tanggal = document.getElementById("tanggal_pelaksanaan").value;
    const lokasi = document.getElementById("lokasi_kegiatan").value.trim();
    const deskripsi = document
      .getElementById("deskripsi_kegiatan")
      .value.trim();

    if (!/^\d{10}$/.test(nimMahasiswa)) {
      alert("NIM Pengusul harus terdiri dari 10 digit angka.");
      event.preventDefault();
      return;
    }

    if (!/^\d+$/.test(anggaran)) {
      alert("Estimasi anggaran harus diisi dengan nominal Rupiah berupa angka bulat.");
      event.preventDefault();
      return;
    }

    if (!nama || !kategori || !dosenPembimbing || !targetPeserta || !tanggal || !lokasi || !deskripsi) {
      alert("Semua kolom formulir harus diisi sebelum mengirim!");
      event.preventDefault();
    }
  });
}

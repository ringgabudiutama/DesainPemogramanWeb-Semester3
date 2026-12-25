// ==========================================================================
// Konfirmasi Hapus (Jobsheet 6, bab 6) - memakai EVENT DELEGATION
// ==========================================================================
// Memakai event delegation di document karena baris tabel sekarang
// dirender dinamis via fetch (lihat buku.js/anggota.js) sehingga
// tombol .btn-hapus belum tentu ada saat DOMContentLoaded.
function initHapusConfirm() {
  document.addEventListener("click", function (e) {
    const btn = e.target.closest(".btn-hapus");
    if (!btn) return;

    const row = btn.closest("tr");
    const nama = row ? row.querySelector("td")?.textContent : "data ini";
    const yakin = confirm("Yakin ingin menghapus \"" + nama + "\"?");

    if (yakin && row) {
      row.remove();
    }
  });
}

// ==========================================================================
// Pencarian / Filter Tabel (konsep Jobsheet 5)
// ==========================================================================
// Kolom pencarian sudah ada sejak awal di HTML (tidak dibuat dinamis),
// jadi listener bisa dipasang langsung ke elemen input-nya, tidak perlu
// event delegation di sini.
function initPencarianTabel() {
  const inputCari = document.querySelector(".search-box input");
  if (!inputCari) return;

  inputCari.addEventListener("keyup", function () {
    const kataKunci = inputCari.value.toLowerCase();
    const baris = document.querySelectorAll(".table-responsive table tbody tr");

    baris.forEach(function (row) {
      const teksBaris = row.textContent.toLowerCase();
      row.style.display = teksBaris.includes(kataKunci) ? "" : "none";
    });
  });
}

// ==========================================================================
// Validasi Form sederhana (konsep Jobsheet 5) - dipakai di buku/tambah.html
// dan anggota/tambah.html
// ==========================================================================
function initValidasiForm() {
  const form = document.querySelector("main form");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    let valid = true;

    form.querySelectorAll("[required]").forEach(function (input) {
      hapusPesanError(input);
      if (!input.value.trim()) {
        valid = false;
        tampilkanError(input, "Kolom ini wajib diisi.");
      }
    });

    if (valid) {
      alert("Data berhasil disimpan (simulasi - belum tersambung ke server sungguhan).");
      form.reset();
    }
  });
}

function tampilkanError(input, pesan) {
  const span = document.createElement("span");
  span.className = "pesan-error";
  span.textContent = pesan;
  input.insertAdjacentElement("afterend", span);
  input.classList.add("input-error");
}

function hapusPesanError(input) {
  input.classList.remove("input-error");
  const next = input.nextElementSibling;
  if (next && next.classList.contains("pesan-error")) {
    next.remove();
  }
}

// ==========================================================================
// Jalankan semua fungsi umum setelah HTML selesai dimuat
// ==========================================================================
document.addEventListener("DOMContentLoaded", function () {
  initHapusConfirm();
  initPencarianTabel();
  initValidasiForm();
});

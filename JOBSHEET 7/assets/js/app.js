// ==========================================================================
// Toggle Menu Hamburger (Jobsheet 7)
// ==========================================================================
// Sejak header.php dirender PHP, navigasi mobile dibuka lewat tombol biasa
// (bukan lagi checkbox hack seperti jobsheet-05/06), jadi butuh sedikit JS
// untuk menambah/menghapus class "nav-open" pada <nav>.
function initNavToggle() {
  const btn = document.getElementById("nav-toggle-btn");
  const nav = document.querySelector("header nav");
  if (!btn || !nav) return;

  btn.addEventListener("click", function () {
    nav.classList.toggle("nav-open");
  });
}

// ==========================================================================
// Konfirmasi Hapus - memakai EVENT DELEGATION
// ==========================================================================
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
// Pencarian / Filter Tabel
// ==========================================================================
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
// Validasi Form di sisi client (Jobsheet 7)
// ==========================================================================
// Form sekarang punya action/method="post" sungguhan ke proses_tambah.php,
// jadi kalau semua isian valid, submit dibiarkan berjalan normal (TIDAK
// dibatalkan) supaya data benar-benar terkirim ke server dan divalidasi
// ulang di sana (lihat proses_tambah.php - validasi server tidak bisa
// dilewati walau JavaScript ini dimatikan).
function initValidasiForm() {
  const form = document.querySelector("main form");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    let valid = true;

    form.querySelectorAll("[required]").forEach(function (input) {
      hapusPesanError(input);
      if (!input.value.trim()) {
        valid = false;
        tampilkanError(input, "Kolom ini wajib diisi.");
      }
    });

    if (!valid) {
      e.preventDefault();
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
  initNavToggle();
  initHapusConfirm();
  initPencarianTabel();
  initValidasiForm();
});

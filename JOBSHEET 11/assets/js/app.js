// ===== SIMPUS-Mini — app.js (Jobsheet 9) =====

// Filter instan sisi klien (dari jobsheet-05): menyaring baris yang SEDANG tampil.
// Pencarian lintas-halaman tetap lewat tombol "Cari" (sisi server, ILIKE).
function initFilterTabel() {
    const input = document.getElementById("search-input");
    if (!input) return;

    input.addEventListener("input", function () {
        const keyword = input.value.toLowerCase();
        const rows = document.querySelectorAll("table tbody tr");
        rows.forEach(function (row) {
            // Latihan 3: cek seluruh isi baris (judul, pengarang, dst.), bukan cuma kolom pertama
            const teks = row.textContent.toLowerCase();
            row.style.display = teks.includes(keyword) ? "" : "none";
        });
    });
}

// Tombol Hapus kini berada di dalam <form class="form-hapus" method="post">
// yang benar-benar mengirim request DELETE ke server (buku/hapus.php,
// anggota/hapus.php). Konfirmasi dilakukan pada event "submit" agar bisa
// dibatalkan (preventDefault) sebelum request terkirim.
function initHapusConfirm() {
    document.addEventListener("submit", function (e) {
        const form = e.target;
        if (!form.classList.contains("form-hapus")) return;

        const row = form.closest("tr");
        const nama = row ? row.querySelector("td")?.textContent : "data ini";
        const yakin = confirm("Yakin ingin menghapus \"" + nama + "\"?");
        if (!yakin) {
            e.preventDefault();
        }
    });
}

// Validasi form sisi klien (dari jobsheet-05): cek field wajib tidak kosong.
function initValidasiForm() {
    const form = document.getElementById("form-tambah");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        let valid = true;
        form.querySelectorAll("[required]").forEach(function (field) {
            if (field.value.trim() === "") {
                field.classList.add("invalid");
                valid = false;
            } else {
                field.classList.remove("invalid");
            }
        });
        if (!valid) {
            e.preventDefault();
            alert("Semua field wajib diisi.");
        }
    });
}


// Latihan 1: konfirmasi sebelum Update.
// Update TIDAK destruktif seperti Delete (data lama masih terlihat di form dan
// bisa diubah lagi), jadi confirm() di setiap submit akan terasa mengganggu.
// Kompromi: konfirmasi HANYA muncul kalau memang ada perubahan, dan isinya
// menyebutkan field apa saja yang berubah. Kalau tidak ada perubahan sama
// sekali, submit dibatalkan karena tidak ada yang perlu disimpan.
function initUpdateConfirm() {
    const form = document.querySelector("form.form-edit");
    if (!form) return;

    // Simpan nilai awal setiap field saat halaman dibuka
    const fields = form.querySelectorAll("input:not([type=hidden]), select, textarea");
    const nilaiAwal = new Map();
    fields.forEach(function (f) { nilaiAwal.set(f, f.value); });

    // Didengarkan di document (bubbling) supaya berjalan SETELAH validasi form
    document.addEventListener("submit", function (e) {
        if (e.target !== form || e.defaultPrevented) return; // gagal validasi → tidak perlu konfirmasi

        const berubah = [];
        fields.forEach(function (f) {
            if (f.value !== nilaiAwal.get(f)) {
                const label = form.querySelector('label[for="' + f.id + '"]');
                berubah.push(label ? label.textContent : f.name);
            }
        });

        if (berubah.length === 0) {
            e.preventDefault();
            alert("Tidak ada data yang diubah.");
            return;
        }

        const yakin = confirm("Simpan perubahan pada: " + berubah.join(", ") + "?");
        if (!yakin) {
            e.preventDefault();
        }
    });
}

// Menu hamburger untuk layar kecil (tampilan ponsel)
function initNavToggle() {
    const tombol = document.querySelector(".nav-toggle");
    const header = document.querySelector("header");
    if (!tombol || !header) return;
    tombol.addEventListener("click", function () {
        const buka = header.classList.toggle("nav-open");
        tombol.setAttribute("aria-expanded", buka ? "true" : "false");
    });
}

document.addEventListener("DOMContentLoaded", function () {
    initNavToggle();
    initFilterTabel();
    initHapusConfirm();
    initValidasiForm();
    initUpdateConfirm();
});

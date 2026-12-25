function initNavToggle() {
    const toggleBtn = document.getElementById("nav-toggle-btn");
    const nav = document.querySelector("header nav");
    if (!toggleBtn || !nav) return;

    toggleBtn.addEventListener("click", function () {
        nav.classList.toggle("nav-open");
    });
}

// Counter jumlah baris tersisa (Latihan Poin 4)
function updateCounter(table) {
    const counterEl = document.getElementById("table-counter");
    if (!counterEl || !table) return;

    const allRows = table.querySelectorAll("tbody tr");
    let visibleCount = 0;

    allRows.forEach(function (row) {
        if (row.style.display !== "none") {
            visibleCount++;
        }
    });

    counterEl.textContent = `Menampilkan ${visibleCount} dari ${allRows.length} data`;
}

function initHapusConfirm() {
    const hapusButtons = document.querySelectorAll(".btn-hapus");
    const table = document.querySelector(".table-responsive table");

    hapusButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const row = btn.closest("tr");
            const nama = row ? row.querySelector("td")?.textContent.trim() : "data ini";
            const yakin = confirm(`Yakin ingin menghapus "${nama}"?`);

            if (yakin && row) {
                row.remove();
                if (table) updateCounter(table); // Update counter setelah hapus
            }
        });
    });
}

// Filter khusus kolom Judul/Nama (Latihan Poin 3)
function initTableFilter() {
    const input = document.getElementById("search-input");
    const table = document.querySelector(".table-responsive table");
    if (!input || !table) return;

    updateCounter(table);

    input.addEventListener("keyup", function () {
        const keyword = input.value.toLowerCase();
        const rows = table.querySelectorAll("tbody tr");

        rows.forEach(function (row) {
            // Mengambil hanya sel td pertama (kolom Judul/Nama)
            const kolomUtama = row.querySelector("td");
            const teks = kolomUtama ? kolomUtama.textContent.toLowerCase() : "";
            row.style.display = teks.includes(keyword) ? "" : "none";
        });

        updateCounter(table); // Update counter saat difilter
    });
}

function tampilkanError(input, pesan) {
    hapusError(input);
    const span = document.createElement("span");
    span.className = "error";
    span.textContent = pesan;
    input.insertAdjacentElement("afterend", span);
}

function hapusError(input) {
    const next = input.nextElementSibling;
    if (next && next.classList.contains("error")) {
        next.remove();
    }
}

function initValidasiForm() {
    const form = document.getElementById("form-tambah");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        let valid = true;

        // Refactor validasi dengan Array & forEach (Latihan Poin 5)
        const requiredFields = [
            { name: "judul", label: "Judul Buku" },
            { name: "nama", label: "Nama Anggota" },
            { name: "pengarang", label: "Pengarang" }
        ];

        requiredFields.forEach(function (field) {
            const input = form.querySelector(`[name='${field.name}']`);
            if (input && input.value.trim() === "") {
                tampilkanError(input, `${field.label} wajib diisi.`);
                valid = false;
            } else if (input) {
                hapusError(input);
            }
        });

        const tahun = form.querySelector("[name='tahun']");
        if (tahun) {
            const nilai = parseInt(tahun.value, 10);
            if (isNaN(nilai) || nilai < 1900 || nilai > 2026) {
                tampilkanError(tahun, "Tahun harus di antara 1900-2026.");
                valid = false;
            } else {
                hapusError(tahun);
            }
        }

        const stok = form.querySelector("[name='stok']");
        if (stok) {
            const nilai = parseInt(stok.value, 10);
            if (isNaN(nilai) || nilai < 0) {
                tampilkanError(stok, "Stok tidak boleh bernilai negatif.");
                valid = false;
            } else {
                hapusError(stok);
            }
        }

        // Validasi ISBN (Latihan Poin 1)
        const isbn = form.querySelector("[name='isbn']");
        if (isbn && isbn.value.trim() !== "") {
            const isbnPattern = /^[0-9-]+$/;
            if (!isbnPattern.test(isbn.value.trim())) {
                tampilkanError(isbn, "ISBN hanya boleh berisi angka dan tanda hubung (-).");
                valid = false;
            } else {
                hapusError(isbn);
            }
        }

        if (!valid) {
            e.preventDefault();
        }
    });
}

document.addEventListener("DOMContentLoaded", function () {
    initNavToggle();
    initHapusConfirm();
    initTableFilter();
    initValidasiForm();
});
// Mengambil & menampilkan Daftar Buku secara asinkron dari data/buku.json
async function muatDaftarBuku() {
  const tbody = document.querySelector(".table-responsive table tbody");
  const loading = document.getElementById("loading-indicator");
  if (!tbody) return;

  loading.style.display = "block";
  tbody.innerHTML = "";

  try {
    // simulasi delay jaringan agar loading indicator terlihat
    await new Promise((resolve) => setTimeout(resolve, 600));

    const res = await fetch("../data/buku.json");
    if (!res.ok) {
      throw new Error("Gagal mengambil data (status " + res.status + ")");
    }

    const daftarBuku = await res.json();

    daftarBuku.forEach(function (buku) {
      const tr = document.createElement("tr");
      tr.innerHTML =
        "<td>" + buku.judul + "</td>" +
        "<td>" + buku.pengarang + "</td>" +
        "<td>" + buku.tahun + "</td>" +
        "<td>" + buku.stok + "</td>" +
        "<td>" +
          "<button type=\"button\">Edit</button> " +
          "<button type=\"button\" class=\"btn-hapus\">Hapus</button>" +
        "</td>";
      tbody.appendChild(tr);
    });
  } catch (err) {
    tbody.innerHTML =
      "<tr><td colspan=\"5\">Gagal memuat data: " + err.message + "</td></tr>";
  } finally {
    loading.style.display = "none";
  }
}

document.addEventListener("DOMContentLoaded", muatDaftarBuku);

// --- Latihan 8.4 no. 23: tombol "Muat Ulang" ---
// muatDaftarBuku() sudah mengosongkan tbody di awal (lihat atas),
// jadi aman dipanggil berkali-kali lewat tombol ini.
document.addEventListener("DOMContentLoaded", function () {
  const btnMuatUlang = document.getElementById("btn-muat-ulang");
  if (!btnMuatUlang) return;
  btnMuatUlang.addEventListener("click", muatDaftarBuku);
});

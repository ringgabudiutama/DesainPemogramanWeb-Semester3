// ==========================================================================
// LATIHAN OPSIONAL 8.4 No. 24
// "Satukan buku.js dan anggota.js jadi satu fungsi generik..."
// ==========================================================================
// File ini TIDAK dimuat di halaman manapun secara default (lihat
// buku/list.html & anggota/list.html yang masih memakai buku.js/anggota.js
// aslinya) - sengaja dipisah supaya kode utama tetap persis mengikuti
// bab 4 & bab 5 dokumentasi. Kalau mau mencoba versi generik ini secara
// nyata, ganti tag <script> di buku/list.html atau anggota/list.html agar
// menunjuk ke file ini, lalu panggil salah satu fungsi contoh di bawah.
//
// namaFile   : path fetch, misal "../data/buku.json"
// kolomKunci : urutan key yang mau ditampilkan, misal ["judul","pengarang","tahun","stok"]
async function muatDaftarGenerik(namaFile, kolomKunci) {
  const tbody = document.querySelector(".table-responsive table tbody");
  const loading = document.getElementById("loading-indicator");
  if (!tbody) return;

  loading.style.display = "block";
  tbody.innerHTML = "";

  try {
    await new Promise((resolve) => setTimeout(resolve, 600));

    const res = await fetch(namaFile);
    if (!res.ok) {
      throw new Error("Gagal mengambil data (status " + res.status + ")");
    }

    const daftarData = await res.json();

    daftarData.forEach(function (item) {
      const tr = document.createElement("tr");
      const selKolom = kolomKunci
        .map(function (kunci) { return "<td>" + item[kunci] + "</td>"; })
        .join("");

      tr.innerHTML =
        selKolom +
        "<td>" +
          "<button type=\"button\">Edit</button> " +
          "<button type=\"button\" class=\"btn-hapus\">Hapus</button>" +
        "</td>";
      tbody.appendChild(tr);
    });
  } catch (err) {
    tbody.innerHTML =
      "<tr><td colspan=\"" + (kolomKunci.length + 1) + "\">Gagal memuat data: " + err.message + "</td></tr>";
  } finally {
    loading.style.display = "none";
  }
}

// Contoh pemakaian di halaman Daftar Buku:
// document.addEventListener("DOMContentLoaded", function () {
//   muatDaftarGenerik("../data/buku.json", ["judul", "pengarang", "tahun", "stok"]);
// });

// Contoh pemakaian di halaman Daftar Anggota:
// document.addEventListener("DOMContentLoaded", function () {
//   muatDaftarGenerik("../data/anggota.json", ["no_anggota", "nama", "alamat", "no_hp"]);
// });

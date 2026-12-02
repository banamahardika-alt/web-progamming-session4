const searchInput = document.getElementById("searchInput");
const mahasiswaResult = document.getElementById("mahasiswaResult");
const statusText = document.getElementById("statusSearch");

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text ?? "";
    return div.innerHTML;
}

async function loadMahasiswa(keyword = "") {
    statusText.textContent = "Mencari data...";
    mahasiswaResult.innerHTML = `<tr><td colspan="5">Memuat data...</td></tr>`;

    try {
        // Panggil API endpoint di folder ../api/ secara asynchronous
        const response = await fetch("../api/search_mahasiswa.php?q=" + encodeURIComponent(keyword));

        if (!response.ok) {
            throw new Error("HTTP Error: " + response.status);
        }

        // Ubah response JSON menjadi object JavaScript
        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || "Gagal mengambil data");
        }

        const rows = result.data;

        // Render ulang isi <tbody> tanpa reload halaman
        if (rows.length === 0) {
            mahasiswaResult.innerHTML = `<tr><td colspan="5">Data mahasiswa tidak ditemukan.</td></tr>`;
        } else {
            mahasiswaResult.innerHTML = rows.map((mhs, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(mhs.nim)}</td>
                    <td>${escapeHtml(mhs.nama)}</td>
                    <td>${escapeHtml(mhs.program_studi)}</td>
                    <td>
                        <a href="form_mahasiswa.php?id=${mhs.id}">Edit</a> |
                        <a href="../proses/proses_hapus.php?id=${mhs.id}" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            `).join("");
        }

        statusText.textContent = keyword.trim() === ""
            ? `Menampilkan seluruh data (${rows.length} mahasiswa).`
            : `Ditemukan ${rows.length} hasil untuk "${keyword}".`;

    } catch (error) {
        console.error("AJAX Error:", error);
        statusText.textContent = "Gagal memuat data dari server.";
        mahasiswaResult.innerHTML = `<tr><td colspan="5">Terjadi kesalahan koneksi ke API.</td></tr>`;
    }
}

// Jalankan pencarian otomatis setiap kali user mengetik
if (searchInput) {
    searchInput.addEventListener("input", function () {
        loadMahasiswa(searchInput.value);
    });
}

// Muat data awal saat halaman pertama kali dibuka
loadMahasiswa();
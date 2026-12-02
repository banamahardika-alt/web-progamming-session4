<?php
require_once "../config/koneksi.php";
require_once "../config/response.php";

// 1. Pastikan request menggunakan method GET
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    sendJson(405, false, "Method tidak diizinkan. Gunakan GET.");
}

// 2. Ambil kata kunci pencarian dari parameter URL (?q=...)
$keyword = trim($_GET["q"] ?? "");
$searchParam = "%" . $keyword . "%";

// 3. Query ke database dengan Prepared Statement
// SESUAIKAN nama tabel ('mahasiswa') & kolom ('nim', 'nama', 'program_studi') dengan db_setup.sql kamu
$stmt = $conn->prepare(
    "SELECT id, nim, nama, program_studi 
     FROM mahasiswa 
     WHERE nim LIKE ? OR nama LIKE ? OR program_studi LIKE ? 
     ORDER BY id DESC"
);

if (!$stmt) {
    sendJson(500, false, "Gagal menyiapkan query database.");
}

$stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
$stmt->execute();
$result = $stmt->get_result();

$dataMahasiswa = [];
while ($row = $result->fetch_assoc()) {
    $dataMahasiswa[] = $row;
}

// 4. Kirim response JSON dengan status 200 OK
sendJson(200, true, "Data mahasiswa berhasil diambil", $dataMahasiswa);
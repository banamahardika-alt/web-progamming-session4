<?php
require_once "../config/auth.php";
require_once "../config/koneksi.php";

$sql = "SELECT id, nim, nama, program_studi, email
        FROM mahasiswa
        ORDER BY id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Data Mahasiswa</h1>
    <p>Web Programming 1</p>
</header>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Home / Biodata</a>
    <a href="layout.php">Layout Lab</a>
    <a href="data_mahasiswa.php">Data Mahasiswa</a>
    <a href="form_mahasiswa.php">Tambah Mahasiswa</a>
    <a href="../crud/index.php">CRUD Mahasiswa</a>
    <a href="../crud-media/index.php">CRUD Media</a>
    <a href="../proses/logout.php">Logout</a>
</nav>

<main>
    <section>
        <h2>Daftar Mahasiswa</h2>

        <?php if (isset($_GET["status"]) && $_GET["status"] === "sukses"): ?>
            <p class="message">Data berhasil ditambahkan.</p>
        <?php endif; ?>

        <div style="margin-bottom: 12px;">
    <input 
        type="search" 
        id="searchInput" 
        placeholder="Cari NIM, nama, atau jurusan..." 
        autocomplete="off"
        style="padding: 8px; width: 300px;"
    >
</div>
<p id="statusSearch"></p>

        <table class="data-table">
            <caption>Data Mahasiswa dari MySQL</caption>
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Program Studi</th>
                    <th scope="col">Email</th>
                </tr>
            </thead>
            <tbody>
               <table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="mahasiswaResult">
        <tr>
            <td colspan="5">Memuat Data...</td>
        </tr>
    </tbody>
</table>
        </table>
    </section>
</main>

<footer>
    <p>Web Programming 1</p>
</footer>

<script src="../assets/js/ajax_mahasiswa.js"></script>

</body>
</html>

<?php
$conn->close();
?>

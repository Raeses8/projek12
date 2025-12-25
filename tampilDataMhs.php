<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Mahasiswa</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');

* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: #0e0e0e;
    color: #e5e7eb;
}

.container {
    max-width: 1400px;
    margin: 30px auto;
    background: #111111;
    border-radius: 12px;
    border: 1px solid #1f2937;
    overflow: hidden;
}

h1 {
    margin: 0;
    padding: 20px 30px;
    background: #0b0b0b;
    font-size: 22px;
    font-weight: 600;
    border-bottom: 1px solid #1f2937;
}

.table-container {
    padding: 20px 30px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
}

thead th {
    background: #0b0b0b;
    color: #9ca3af;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    padding: 14px;
    border-bottom: 1px solid #1f2937;
}

tbody td {
    padding: 14px;
    font-size: 13px;
    border-bottom: 1px solid #1f2937;
}

tbody tr:hover {
    background: #141414;
}

.no-data {
    text-align: center;
    padding: 50px;
    color: #9ca3af;
}

.actions {
    padding: 20px 30px;
    background: #0b0b0b;
    border-top: 1px solid #1f2937;
    text-align: right;
}

.btn {
    padding: 10px 18px;
    background: #1f2937;
    color: #e5e7eb;
    text-decoration: none;
    border-radius: 6px;
    font-size: 13px;
}
.btn:hover { background: #374151; }
</style>
</head>

<body>
<div class="container">
<h1>Data Mahasiswa</h1>

<div class="table-container">
<?php
include 'koneksi.php';

$sql = "SELECT * FROM table_mhs";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table>
            <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jumlah Saudara</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Jenis Kelamin</th>
                <th>No HP</th>
                <th>Umur</th>
                <th>Status</th>
                <th>Hobi</th>
                <th>Email</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nim']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['tempatLahir']}</td>
                <td>{$row['tanggalLahir']}</td>
                <td>{$row['jmlSaudara']}</td>
                <td>{$row['alamat']}</td>
                <td>{$row['kota']}</td>
                <td>{$row['jenisKelamin']}</td>
                <td>{$row['noHP']}</td>
                <td>{$row['umur']}</td>
                <td>{$row['status']}</td>
                <td>{$row['hobi']}</td>
                <td>{$row['email']}</td>
                <td>{$row['pass']}</td>
                <td>
                    <a href='koreksiDataMhs.php?kode={$row['id']}'>Koreksi</a> ------- <a href='hapusDataMhs.php?kode={$row['id']}' 
                       onclick=\"return confirm('Yakin dihapus?')\">Hapus</a>

                </td>
              </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<div class='no-data'>📭 Belum ada data mahasiswa.</div>";
}

$conn->close();
?>
</div>

<div class="actions">
    <a href="tambahDataMhs.php" class="btn">➕ Tambah Data Mahasiswa</a>
</div>

</div>
</body>
</html>
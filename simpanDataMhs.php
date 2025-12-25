<?php

function bersihkan($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function validasiNama($nama) {
    if (empty($nama)) return "Nama tidak boleh kosong.";
    if (!preg_match("/^[a-zA-Z\s]+$/", $nama)) return "Nama hanya boleh mengandung huruf dan spasi.";
    return true;
}

function validasiUmur($umur) {
    if (empty($umur)) return "Umur tidak boleh kosong.";
    if (!is_numeric($umur)) return "Umur harus berupa angka.";
    return true;
}

$nim = bersihkan($_POST['nim'] ?? '-');
$nama = bersihkan($_POST['nama'] ?? '-');
$umur = bersihkan($_POST['umur'] ?? '-');
$tempat_lahir = bersihkan($_POST['tempat_lahir'] ?? '-');
$tanggal_lahir = bersihkan($_POST['tanggal_lahir'] ?? '-');
$status = isset($_POST['status']) ? bersihkan($_POST['status']) : "-";
$jmlSaudara = bersihkan($_POST['jmlSaudara'] ?? '0');
$no_hp = bersihkan($_POST['no_hp'] ?? '-');
$alamat = bersihkan($_POST['alamat'] ?? '-');
$email = bersihkan($_POST['email'] ?? '-');
$kota = bersihkan($_POST['kota'] ?? '-');
$jk = isset($_POST['jk']) ? bersihkan($_POST['jk']) : "-";
$status = isset($_POST['status']) ? bersihkan($_POST['status']) : "-";
$password = isset($_POST["password"]) ? bersihkan($_POST["password"]) : "-";

$hobi_list = [];
if (!empty($_POST['hobi'])) {
    foreach ($_POST['hobi'] as $h) {
        $hobi_list[] = bersihkan($h);
    }
    $hobi_output = implode(", ", $hobi_list);
} else {
    $hobi_output = "Tidak ada hobi";
}

$cek_nama = validasiNama($nama);
$cek_umur = validasiUmur($umur);

$hassed_password = password_hash($password, PASSWORD_BCRYPT);

if ($cek_nama !== true) {
    die("<div style='color:red; text-align:center; padding:50px; font-family:sans-serif;'>
            <h3>Gagal: $cek_nama</h3>
            <a href='tambahData.php'>Kembali ke Form</a>
         </div>");
}

if ($cek_umur !== true) {
    die("<div style='color:red; text-align:center; padding:50px; font-family:sans-serif;'>
            <h3>Gagal: $cek_umur</h3>
            <a href='tambahData.php'>Kembali ke Form</a>
         </div>");
}

include 'koneksi.php';

$sql = "INSERT INTO table_mhs (nim, nama, tempatLahir, tanggalLahir, jmlSaudara, alamat, kota, jenisKelamin, email, noHP, umur, status, hobi, pass) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssssssss", $nim, $nama, $tempat_lahir, $tanggal_lahir, $jmlSaudara, $alamat, $kota, $jk, $email, $no_hp, $umur, $status, $hobi_output, $hassed_password);

if ($stmt->execute()) {
} else {
    die("<div style='color:red; text-align:center; padding:50px; font-family:sans-serif;'>
            <h3>Gagal menyimpan data: " . $stmt->error . "</h3>
            <a href='tambahDataMhs.php'>Kembali ke Form</a>
         </div>");
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data Mahasiswa</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');

* {
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: radial-gradient(circle at top, #151515, #0b0b0b);
    color: #e5e7eb;
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
}

/* CARD */
.container {
    width: 100%;
    max-width: 720px;
    background: linear-gradient(180deg, #141414, #0f0f0f);
    border-radius: 14px;
    padding: 32px;
    border: 1px solid rgba(255,255,255,0.06);
    box-shadow: 0 30px 60px rgba(0,0,0,0.85);
}

/* TITLE */
h2 {
    text-align: center;
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 28px;
    color: #f9fafb;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background: #0b0b0b;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.05);
}

td {
    padding: 14px 18px;
    font-size: 14px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

/* LABEL (KIRI) */
td:first-child {
    width: 35%;
    color: #9ca3af;
    font-weight: 500;
}

/* VALUE (KANAN) */
td:last-child {
    color: #e5e7eb;
}

/* ROW HOVER */
tr:hover {
    background: rgba(255,255,255,0.03);
}

/* HIGHLIGHT NAMA */
.highlight {
    color: #3b82f6;
    font-weight: 600;
}

/* BUTTON */
.btn-back {
    display: inline-block;
    margin-top: 28px;
    padding: 14px 30px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all .25s ease;
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 30px rgba(37,99,235,0.45);
}

/* RESPONSIVE */
@media (max-width: 600px) {
    body {
        padding: 20px;
    }
    .container {
        padding: 24px;
    }
    td {
        padding: 12px 14px;
        font-size: 13px;
    }
}
</style>

</head>
<body>

<div class="container">
    <h2>Data Terverifikasi</h2>
    
    <table>
        <tr><td>NIM             :</td><td><?= $nim ?></td></tr>
        <tr><td>Nama Lengkap    :</td><td class="highlight"><?= $nama ?></td></tr>
        <tr><td>Umur            :</td><td><?= $umur ?> Tahun</td></tr>
        <tr><td>Tempat Lahir    :</td><td><?= $tempat_lahir ?></td></tr>
        <tr><td>Tanggal Lahir   :</td><td><?= $tanggal_lahir ?></td></tr>
        <tr><td>Jumlah Saudara  :</td><td><?= $jmlSaudara ?></td></tr>
        <tr><td>No. Handphone   :</td><td><?= $no_hp ?></td></tr>
        <tr><td>Alamat          :</td><td><?= $alamat ?></td></tr>
        <tr><td>Kota            :</td><td><?= $kota ?></td></tr>
        <tr><td>Jenis Kelamin   :</td><td><?= $jk ?></td></tr>
        <tr><td>Status          :</td><td><?= $status ?></td></tr>
        <tr><td>Hobi            :</td><td><?= $hobi_output ?></td></tr>
        <tr><td>Email           :</td><td><?= $email ?></td></tr>
    </table>

       
    <div style="text-align: center;">
    <a href="tampilDataMhs.php" class="btn-back">Lihat Data</a>
    </div> 
    
    <div style="text-align: center;">
        <a href="tambahDataMhs.php" class="btn-back">Input Data Baru</a>
</div>

</body>
</html>
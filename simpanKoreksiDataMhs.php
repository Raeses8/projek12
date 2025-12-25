<?php
require "koneksi.php";

$id = $_POST['id'];

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$tempatLahir = $_POST['tempatLahir'];
$tanggalLahir = $_POST['tanggalLahir'];
$jumlahSaudara = $_POST['jumlahSaudara'];
$alamat = $_POST['alamat'];
$kota = $_POST['kota'];
$jenisKelamin = $_POST['jenisKelamin'];
$statusKeluarga = $_POST['statusKeluarga'];
$email = $_POST['email'];

$hobi = isset($_POST['hobi']) ? implode(',', $_POST['hobi']) : '';

$sql = "UPDATE table_mhs SET
        nim='$nim',
        nama='$nama',
        tempatLahir='$tempatLahir',
        tanggalLahir='$tanggalLahir',
        jmlSaudara='$jumlahSaudara',
        alamat='$alamat',
        kota='$kota',
        jenisKelamin='$jenisKelamin',
        status='$statusKeluarga',
        hobi='$hobi',
        email='$email'
        WHERE id='$id'";

mysqli_query($koneksi, $sql);

header("Location: tampilDataMhs.php");
<!DOCTYPE html>
<html>
<head>
<title>Sistem Informasi Akademik::Edit Data Mahasiswa</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="bootstrap-5.3.8/css/bootstrap.css">
<script src="bootstrap-5.3.8/js/bootstrap.js"></script>
<style>

body {
    background-color: #0d0d0d;
    color: #ffffff;
    font-family: 'Inter', sans-serif;
    padding-top: 50px;
}


.form-container {
    background-color: #1a1a1a;
    border-radius: 12px;
    padding: 30px;
    border: 1px solid #333;
    
  
    max-width: 550px; 
    margin: 40px auto; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}
.row .col-md-6 {
    margin-bottom: 5px;
}
@media (max-width: 576px) {
    .form-container {
        margin: 10px;
        max-width: 100%;
    }
}

h1 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 25px;
    color: #fff;
    border-left: 4px solid #5a57eb;
    padding-left: 15px;
}


label {
    color: #999;
    font-size: 0.85rem;
    margin-bottom: 5px;
    display: block;
}


input[type="text"], 
input[type="email"], 
input[type="date"], 
select {
    background-color: #262626 !important;
    border: 1px solid #333 !important;
    color: #fff !important;
    border-radius: 8px !important;
    padding: 10px 15px !important;
    width: 100%;
    margin-bottom: 20px;
}

input:focus, select:focus {
    border-color: #5a57eb !important;
    box-shadow: 0 0 0 0.25rem rgba(90, 87, 235, 0.25) !important;
    outline: none;
}


.option-group {
    background: #262626;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}


input[type="Submit"] {
    background-color: #5a57eb;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
}

input[type="Submit"]:hover {
    background-color: #4845c7;
    transform: translateY(-2px);
}


.form-check-label {
    margin-right: 15px;
    color: #fff;
    display: inline;
}


</style>
</head>
<body>
    
<?php
require "koneksi.php";
$id=$_GET['kode'];
$sql="select * from table_mhs where id='$id'";
$qry=mysqli_query($koneksi,$sql);
$row1=mysqli_fetch_assoc($qry);
?>
<div class="container">
    <div class="form-container">
<h1>Formulir Pendataan Mahasiswa </h1>
<form action="simpanKoreksiDataMhs.php" method="POST">
NIM:
<input type="text" name="nim" id="nim" value="<?php echo $row1['nim']?>">
<br>
Nama :
<input type="text" name="nama" id="nama" value="<?php echo $row1['nama']?>">
Tempat Lahir :
<input type="text" name="tempatLahir" id="tempatLahir" value="<?php echo $row1['tempatLahir']?>">
<br>
Tanggal Lahir:
<input type="date" name="tanggalLahir" id="tanggalLahir" value="<?php echo $row1['tanggalLahir']?>">
<br>
Jumlah Saudara:
<input type="text" name="jumlahSaudara" id="jumlahSaudara" value="<?php echo $row1['jmlSaudara']?>">
Alamat:
<input type="text" name="alamat" id="alamat" value="<?php echo $row1['alamat']?>">
<br>
<select name="kota">
<option value="Jakarta" <?= ($row1['kota']=='Jakarta') ? 'selected' : ''; ?>>Jakarta</option>
<option value="Bandung" <?= ($row1['kota']=='Bandung') ? 'selected' : ''; ?>>Bandung</option>
<option value="Surabaya" <?= ($row1['kota']=='Surabaya') ? 'selected' : ''; ?>>Surabaya</option>
<option value="Medan" <?= ($row1['kota']=='Medan') ? 'selected' : ''; ?>>Medan</option>
<option value="Semarang" <?= ($row1['kota']=='Semarang') ? 'selected' : ''; ?>>Semarang</option>
<option value="Yogyakarta" <?= ($row1['kota']=='Yogyakarta') ? 'selected' : ''; ?>>Yogyakarta</option>
<option value="Solo" <?= ($row1['kota']=='Solo') ? 'selected' : ''; ?>>Solo</option>
<option value="Malang" <?= ($row1['kota']=='Malang') ? 'selected' : ''; ?>>Malang</option>
<option value="Bekasi" <?= ($row1['kota']=='Bekasi') ? 'selected' : ''; ?>>Bekasi</option>
<option value="Tangerang" <?= ($row1['kota']=='Tangerang') ? 'selected' : ''; ?>>Tangerang</option>
<option value="Depok" <?= ($row1['kota']=='Depok') ? 'selected' : ''; ?>>Depok</option>
<option value="Bogor" <?= ($row1['kota']=='Bogor') ? 'selected' : ''; ?>>Bogor</option>
<option value="Cirebon" <?= ($row1['kota']=='Cirebon') ? 'selected' : ''; ?>>Cirebon</option>
<option value="Tasikmalaya" <?= ($row1['kota']=='Tasikmalaya') ? 'selected' : ''; ?>>Tasikmalaya</option>
<option value="Sukabumi" <?= ($row1['kota']=='Sukabumi') ? 'selected' : ''; ?>>Sukabumi</option>
<option value="Brebes" <?= ($row1['kota']=='Brebes') ? 'selected' : ''; ?>>Brebes</option>
<option value="Tegal" <?= ($row1['kota']=='Tegal') ? 'selected' : ''; ?>>Tegal</option>
<option value="Pekalongan" <?= ($row1['kota']=='Pekalongan') ? 'selected' : ''; ?>>Pekalongan</option>
<option value="Kudus" <?= ($row1['kota']=='Kudus') ? 'selected' : ''; ?>>Kudus</option>
<option value="Demak" <?= ($row1['kota']=='Demak') ? 'selected' : ''; ?>>Demak</option>
<option value="Salatiga" <?= ($row1['kota']=='Salatiga') ? 'selected' : ''; ?>>Salatiga</option>
<option value="Magelang" <?= ($row1['kota']=='Magelang') ? 'selected' : ''; ?>>Magelang</option>
<option value="Purwokerto" <?= ($row1['kota']=='Purwokerto') ? 'selected' : ''; ?>>Purwokerto</option>
<option value="Cilacap" <?= ($row1['kota']=='Cilacap') ? 'selected' : ''; ?>>Cilacap</option>
<option value="Palembang" <?= ($row1['kota']=='Palembang') ? 'selected' : ''; ?>>Palembang</option>
<option value="Lampung" <?= ($row1['kota']=='Lampung') ? 'selected' : ''; ?>>Lampung</option>
<option value="Pontianak" <?= ($row1['kota']=='Pontianak') ? 'selected' : ''; ?>>Pontianak</option>
<option value="Banjarmasin" <?= ($row1['kota']=='Banjarmasin') ? 'selected' : ''; ?>>Banjarmasin</option>
<option value="Samarinda" <?= ($row1['kota']=='Samarinda') ? 'selected' : ''; ?>>Samarinda</option>
<option value="Balikpapan" <?= ($row1['kota']=='Balikpapan') ? 'selected' : ''; ?>>Balikpapan</option>
<option value="Makassar" <?= ($row1['kota']=='Makassar') ? 'selected' : ''; ?>>Makassar</option>
<option value="Manado" <?= ($row1['kota']=='Manado') ? 'selected' : ''; ?>>Manado</option>
<option value="Denpasar" <?= ($row1['kota']=='Denpasar') ? 'selected' : ''; ?>>Denpasar</option>
<option value="Mataram" <?= ($row1['kota']=='Mataram') ? 'selected' : ''; ?>>Mataram</option>
<option value="Kupang" <?= ($row1['kota']=='Kupang') ? 'selected' : ''; ?>>Kupang</option>
<option value="Jayapura" <?= ($row1['kota']=='Jayapura') ? 'selected' : ''; ?>>Jayapura</option>
<br>
</select>
<br>
Jenis Kelamin
<input type="radio" name="jenisKelamin" value="Pria" <?= ($row1['jenisKelamin']=='Pria') ? 'checked' : ''; ?>>Pria
<input type="radio" name="jenisKelamin" value="Wanita" <?= ($row1['jenisKelamin']=='Wanita') ? 'checked' : ''; ?>>Wanita
<br>
Status Keluarga
<input type="radio" name="statusKeluarga" value="Belum Menikah" <?= ($row1['status']=='Belum Menikah') ? 'checked' :
''; ?>>Belum Menikah
<input type="radio" name="statusKeluarga" value="Menikah" <?= ($row1['status']=='Menikah') ? 'checked' : '';
?>>Menikah
<br>
<?php
$hobi_dr_db = $row1['hobi'];
$hobi_array = explode(',', $hobi_dr_db);
$semua_hobi = ["Membaca", "Olahraga", "Musik", "Traveling"];
foreach ($semua_hobi as $hobi) {
$is_checked = in_array($hobi, $hobi_array) ? 'checked' : '';
echo "<input type='checkbox' name='hobi[]' value='$hobi' $is_checked>";
echo "<label>$hobi</label><br>";
}
?>
<br>
Email:
<input type="email" name="email" id="email" value="<?php echo $row1['email']?>">
<br>
<input type="Submit" id="Submit" value="Submit">
<input type="hidden" name="id" value ="<?php echo $id ?>">
</form>
</div>
</div>
<script src="bootstrap-5.3.8/js/bootstrap.js"></script>
</body>
</html>
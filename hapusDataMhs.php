<?php

require "koneksi.php";

$id=$_GET["kode"];

$sqlb="delete from table_mhs where id=$id";
mysqli_query($koneksi,$sqlb);
header("location:tampilDataMhs.php");
?>
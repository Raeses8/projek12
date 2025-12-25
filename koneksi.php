<?php
$servername = "localhost"; 
$username = "root";        
$password = "";            
$dbname = "universitas";

$koneksi = mysqli_connect($servername, $username, $password, $dbname);

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error); 
}
?>

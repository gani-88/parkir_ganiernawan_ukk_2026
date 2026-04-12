<?php
$host     = 'localhost';
$username = 'root'; 
$password = '';     
$db_name  = 'aplikasi_parkir';

$conn = mysqli_connect($host, $username, $password, $db_name);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// WAJIB: Pakai /public/ di akhir agar routing jalan
define('BASE_URL', 'http://localhost/parkir/public/');
?>
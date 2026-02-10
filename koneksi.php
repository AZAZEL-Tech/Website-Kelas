<?php
$host     = "localhost";      
$username = "root";           
$password = "";               
$database = "kelas";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Opsional: Set timezone agar waktu pengumuman tepat
date_default_timezone_set('Asia/Jakarta');
?>
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "db_fotografer";
$port = "4306";

$conn = mysqli_connect($host, $username, $password, $database, $port);

// Mengecek koneksi
// if ($conn->connect_error) {
//     die("Koneksi gagal: " . $conn->connect_error);
// } else {
//     echo "Koneksi berhasil";
// }
// ?>
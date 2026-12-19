<?php
// config.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kopipiro";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

define('CUSTOMER_DISCOUNT', 0.10); // 10% for logged-in customers
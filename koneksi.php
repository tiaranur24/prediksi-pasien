<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "predictive_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal : " . mysqli_connect_error());
}

date_default_timezone_set("Asia/Jakarta");

?>
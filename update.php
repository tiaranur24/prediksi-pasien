<?php
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$jk = $_POST['jk'];
$bmi = $_POST['bmi'];
$gula = $_POST['gula'];
$kolesterol = $_POST['kolesterol'];

mysqli_query($conn, "UPDATE pasien SET 
    nama='$nama',
    umur='$umur',
    jk='$jk',
    bmi='$bmi',
    gula='$gula',
    kolesterol='$kolesterol'
    WHERE id='$id'
");

header("location: pasien.php");
?>
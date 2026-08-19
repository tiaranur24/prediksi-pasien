<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM pasien WHERE id='$id'");
$d=mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama=$_POST['nama'];
$umur=$_POST['umur'];
$jk=$_POST['jenis_kelamin'];
$bb=$_POST['berat_badan'];
$tb=$_POST['tinggi_badan'];
$td=$_POST['tekanan_darah'];
$gula=$_POST['gula_darah'];
$kolesterol=$_POST['kolesterol'];
$riwayat=$_POST['riwayat_penyakit'];
$merokok=$_POST['kebiasaan_merokok'];

$tinggiMeter=$tb/100;
$bmi=$bb/($tinggiMeter*$tinggiMeter);

mysqli_query($conn,"UPDATE pasien SET

nama='$nama',
umur='$umur',
jenis_kelamin='$jk',
berat_badan='$bb',
tinggi_badan='$tb',
tekanan_darah='$td',
gula_darah='$gula',
kolesterol='$kolesterol',
riwayat_penyakit='$riwayat',
kebiasaan_merokok='$merokok',
bmi='$bmi'

WHERE id='$id'
");

echo "<script>

alert('Data berhasil diupdate');

window.location='pasien.php';

</script>";

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Pasien</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Edit Data Pasien</h2>

<form method="POST">

<div class="row">

<div class="col-md-6">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $d['nama'];?>">

</div>

<div class="col-md-6">

<label>Umur</label>

<input
type="number"
name="umur"
class="form-control"
value="<?= $d['umur'];?>">

</div>

<div class="col-md-6 mt-3">

<label>Jenis Kelamin</label>

<select
name="jenis_kelamin"
class="form-control">

<option <?=($d['jenis_kelamin']=="Laki-laki")?"selected":"";?>>

Laki-laki

</option>

<option <?=($d['jenis_kelamin']=="Perempuan")?"selected":"";?>>

Perempuan

</option>

</select>

</div>

<div class="col-md-6 mt-3">

<label>Berat Badan</label>

<input
type="number"
step="0.1"
name="berat_badan"
class="form-control"
value="<?= $d['berat_badan'];?>">

</div>

<div class="col-md-6 mt-3">

<label>Tinggi Badan</label>

<input
type="number"
step="0.1"
name="tinggi_badan"
class="form-control"
value="<?= $d['tinggi_badan'];?>">

</div>

<div class="col-md-6 mt-3">

<label>Tekanan Darah</label>

<input
type="text"
name="tekanan_darah"
class="form-control"
value="<?= $d['tekanan_darah'];?>">

</div>

<div class="col-md-6 mt-3">

<label>Gula Darah</label>

<input
type="number"
name="gula_darah"
class="form-control"
value="<?= $d['gula_darah'];?>">

</div>

<div class="col-md-6 mt-3">

<label>Kolesterol</label>

<input
type="number"
name="kolesterol"
class="form-control"
value="<?= $d['kolesterol'];?>">

</div>

<div class="col-md-6 mt-3">

<label>Riwayat Penyakit</label>

<input
type="text"
name="riwayat_penyakit"
class="form-control"
value="<?= $d['riwayat_penyakit'];?>">

</div>

<div class="col-md-6 mt-3">

<label>Kebiasaan Merokok</label>

<select
name="kebiasaan_merokok"
class="form-control">

<option <?=($d['kebiasaan_merokok']=="Ya")?"selected":"";?>>Ya</option>

<option <?=($d['kebiasaan_merokok']=="Tidak")?"selected":"";?>>Tidak</option>

</select>

</div>

</div>

<br>

<button
name="update"
class="btn btn-success">

Update Data

</button>

<a
href="pasien.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>

</html>
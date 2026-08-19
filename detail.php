<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM pasien WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html>
<head>

<title>Detail Prediksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card">

<div class="card-header bg-primary text-white">

<h4>Detail Prediksi Pasien</h4>

</div>

<div class="card-body">

<table class="table">

<tr>

<th width="200">Nama</th>

<td><?= $row['nama']; ?></td>

</tr>

<tr>

<th>Umur</th>

<td><?= $row['umur']; ?></td>

</tr>

<tr>

<th>Gula Darah</th>

<td><?= $row['gula_darah']; ?></td>

</tr>

<tr>

<th>Kolesterol</th>

<td><?= $row['kolesterol']; ?></td>

</tr>

<tr>

<th>Hasil Prediksi</th>

<td>

<span class="badge bg-success">

<?= $row['hasil_prediksi']; ?>

</span>

</td>

</tr>

</table>

<a href="prediksi.php" class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</body>
</html>
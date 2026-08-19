<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pasien WHERE id='$id'");
$row = mysqli_fetch_array($data);
?>
<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $row['id']; ?>">

    Nama: <input type="text" name="nama" value="<?= $row['nama']; ?>"><br>
    Umur: <input type="text" name="umur" value="<?= $row['umur']; ?>"><br>
    JK: <input type="text" name="jk" value="<?= $row['jk']; ?>"><br>
    BMI: <input type="text" name="bmi" value="<?= $row['bmi']; ?>"><br>
    Gula: <input type="text" name="gula" value="<?= $row['gula']; ?>"><br>
    Kolesterol: <input type="text" name="kolesterol" value="<?= $row['kolesterol']; ?>"><br>

    <button type="submit">Update</button>
</form>
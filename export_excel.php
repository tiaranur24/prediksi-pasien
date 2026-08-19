<?php
include "koneksi.php";

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan_pasien.xls");

echo "<table border='1'>
<tr>
<th>No</th>
<th>Nama</th>
<th>Umur</th>
<th>Gula Darah</th>
<th>Kolesterol</th>
<th>Hasil</th>
</tr>";

$no = 1;
$data = mysqli_query($conn,"SELECT * FROM pasien");

while($d = mysqli_fetch_array($data)){
    echo "<tr>
    <td>".$no++."</td>
    <td>".$d['nama']."</td>
    <td>".$d['umur']."</td>
    <td>".$d['gula_darah']."</td>
    <td>".$d['kolesterol']."</td>
    <td>".$d['hasil']."</td>
    </tr>";
}

echo "</table>";
?>
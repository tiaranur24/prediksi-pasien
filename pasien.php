<?php
session_start();
include "koneksi.php";

// ========================================
// GENERATE DATA KESEHATAN ACAK
// ========================================

function generateRandomHealthData() {

    // Pilihan jenis kelamin
    $jenis_kelamin_options = [
        'Laki-laki',
        'Perempuan'
    ];

    // Pilihan riwayat penyakit
    $riwayat_options = [
        'Tidak Ada',
        'Hipertensi',
        'Diabetes',
        'Kolesterol Tinggi',
        'Asam Urat'
    ];

    // Pilihan kebiasaan merokok
    $merokok_options = [
        'Ya',
        'Tidak'
    ];

    // Menghasilkan data acak
    return [
        'jenis_kelamin' => $jenis_kelamin_options[
            array_rand($jenis_kelamin_options)
        ],

        'umur' => rand(18, 80),

        'tinggi_badan' => rand(140, 200),

        'berat_badan' => rand(40, 100),

        'tekanan_darah_sistol' => rand(100, 200),

        'tekanan_darah_diastol' => rand(60, 110),

        'gula_darah' => rand(70, 230),

        'kolesterol' => rand(100, 260),

        'riwayat_penyakit' => $riwayat_options[
            array_rand($riwayat_options)
        ],

        'kebiasaan_merokok' => $merokok_options[
            array_rand($merokok_options)
        ]
    ];
}
/* ===========================
   TAMBAH DATA PASIEN
=========================== */

if(isset($_POST['simpan'])){

    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $umur = $_POST['umur'];
    $jk = $_POST['jenis_kelamin'];
    $jk = strtolower(trim($_POST['jenis_kelamin']));

if ($jk == "laki-laki" || $jk == "laki - laki") {
    $jk = "laki - laki";
} elseif ($jk == "perempuan") {
    $jk = "perempuan";
}
    $bb = $_POST['berat_badan'];
    $tb = $_POST['tinggi_badan'];
    $td = $_POST['tekanan_darah'];
    $gula = $_POST['gula_darah'];
    $kolesterol = $_POST['kolesterol'];
    $riwayat = mysqli_real_escape_string($conn,$_POST['riwayat_penyakit']);
    $merokok = $_POST['kebiasaan_merokok'];

    $tinggiMeter = $tb/100;
    $bmi = $bb/($tinggiMeter*$tinggiMeter);

// ===========================
// HITUNG SKOR RISIKO
// ===========================

$skor = 0;

// Umur
if($umur >= 45){
    $skor += 1;
}

// BMI
if($bmi >= 25){
    $skor += 1;
}

// Gula darah
if($gula >= 200){
    $skor += 2;
}
elseif($gula >= 140){
    $skor += 1;
}

// Kolesterol
if($kolesterol >= 240){
    $skor += 1;
}

// Riwayat penyakit
if($riwayat == "Ya"){
    $skor += 1;
}

// Merokok
if($merokok == "Ya"){
    $skor += 1;
}
// Tidak memenuhi aturan
if($tidakmemenuihiaturan == "Tidak"){
$skor += 0;
}
// Kategori risiko
if($skor <= 2){
    $hasil = "Risiko Rendah";
}
elseif($skor <= 4){
    $hasil = "Risiko Sedang";
}
else{
    $hasil = "Risiko Tinggi";
}


    mysqli_query($conn,"INSERT INTO pasien
(
nama,
umur,
jenis_kelamin,
berat_badan,
tinggi_badan,
tekanan_darah,
gula_darah,
kolesterol,
riwayat_penyakit,
kebiasaan_merokok,
bmi,
hasil_prediksi
)

    VALUES
    (
'$nama',
'$umur',
'$jk',
'$bb',
'$tb',
'$td',
'$gula',
'$kolesterol',
'$riwayat',
'$merokok',
'$bmi',
'$hasil'
)");

    echo "<script>
alert('Data berhasil di input dan di proses!');
window.location='pasien.php';
</script>";
    }
/* ===========================
   UPDATE DATA PASIEN
=========================== */

if(isset($_POST['update'])){

    $id = $_POST['id'];

    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $umur = $_POST['umur'];
    $jk = $_POST['jenis_kelamin'];
    $jk = strtolower(trim($_POST['jenis_kelamin']));

if ($jk == "laki-laki" || $jk == "laki - laki") {
    $jk = "laki - laki";
} elseif ($jk == "perempuan") {
    $jk = "perempuan";
}
    $bb = $_POST['berat_badan'];
    $tb = $_POST['tinggi_badan'];
    $td = $_POST['tekanan_darah'];
    $gula = $_POST['gula_darah'];
    $kolesterol = $_POST['kolesterol'];
    $riwayat = mysqli_real_escape_string($conn,$_POST['riwayat_penyakit']);
    $merokok = $_POST['kebiasaan_merokok'];

    // Hitung BMI
    $tinggiMeter = $tb / 100;
    $bmi = $bb / ($tinggiMeter * $tinggiMeter);

    // ===========================
    // HITUNG SKOR RISIKO
    // ===========================
$hasil = "Belum Diprediksi";
// HITUNG SKOR RISIKO
$skor = 0;

// Umur
if($umur >= 45){
    $skor += 1;
}

// BMI
if($bmi >= 25){
    $skor += 1;
}

// Gula darah
if($gula >= 200){
    $skor += 2;
}
elseif($gula >= 140){
    $skor += 1;
}

// Kolesterol
if($kolesterol >= 240){
    $skor += 2;
}
elseif($kolesterol >= 200){
    $skor += 1;
}

// Riwayat penyakit
if(
    strtolower(trim($riwayat)) != "tidak ada" &&
    strtolower(trim($riwayat)) != ""
){
    $skor += 1;
}

// Merokok
if(strtolower(trim($merokok)) == "ya"){
    $skor += 1;
}
// HASIL PREDIKSI
if($skor <= 2){
    $hasil = "Risiko Rendah";
}
elseif($skor <= 4){
    $hasil = "Risiko Sedang";
}
else{
    $hasil = "Risiko Tinggi";
}

    // Update database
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
        bmi='$bmi',
        hasil_prediksi='$hasil'
    WHERE id='$id'");

    echo "<script>
        alert('Data berhasil diupdate');
        window.location='pasien.php';
    </script>";
}

/* ===========================
   HAPUS DATA
=========================== */

if(isset($_GET['hapus'])){

    mysqli_query($conn,"DELETE FROM pasien WHERE id='".$_GET['hapus']."'");

    echo "<script>
    alert('Data berhasil dihapus');
    window.location='pasien.php';
    </script>";

}

/* ===========================
   AMBIL DATA EDIT
=========================== */

$edit = false;
$dataEdit = null;

if(isset($_GET['edit'])){

    $edit = true;

    $id = $_GET['edit'];

    $ambil = mysqli_query($conn,"SELECT * FROM pasien WHERE id='$id'");

    $dataEdit = mysqli_fetch_assoc($ambil);

}

/* ===========================
   PENCARIAN
=========================== */

$cari = "";

if(isset($_GET['cari'])){

    $cari = mysqli_real_escape_string($conn,$_GET['cari']);

    $query = mysqli_query($conn,"
    SELECT *
    FROM pasien
    WHERE nama LIKE '%$cari%'
    ORDER BY id DESC
    ");

}else{

    $query = mysqli_query($conn,"
    SELECT *
    FROM pasien
    ORDER BY id DESC
    ");

}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <style>
/* LIGHT MODE (default) */
body {
    background-color: #f8f9fa;
    color: #000;
}
/* ===== SIDEBAR ===== */

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:200px;
    height:100%;
    background:linear-gradient(180deg,#56CCF2,#2F80ED);
    overflow:auto;
    z-index:1000;
}

.sidebar .logo{
    text-align:center;
    padding:20px;
    border-bottom:1px solid rgba(255,255,255,.2);
}

.sidebar .logo img{
    width:80px;
}

.sidebar .logo h6{
    color:white;
    font-weight:bold;
    margin-top:10px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 20px;
    transition:.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:#2563eb;
}

.main-content{
    margin-left:200px;
    padding:20px;
}

/* DARK MODE */
body.dark-mode {
    background-color: #121212;
    color: #ffffff;
}

.dark-mode .card {
    background-color: #1e1e1e;
    color: #ffffff;
}

.dark-mode .table {
    color: #ffffff;
}

.dark-mode .table-bordered {
    border-color: #444;
}

.dark-mode .table-primary {
    background-color: #333 !important;
    color: #fff;
}

.dark-mode .card-header {
    background-color: #333 !important;
}
/* TOMBOL BUKA TUTUP SIDEBAR */

.sidebar{
    transition:0.3s;
}

.sidebar.tutup{
    width:70px;
}

.sidebar.tutup a{
    text-align:center;
}

.sidebar.tutup a i{
    margin-right:0;
}

.sidebar.tutup a{
    font-size:0;
}

.sidebar.tutup a i{
    font-size:20px;
}


.tombol-panah{
    position:absolute;
    right:-15px;
    top:50%;
    width:30px;
    height:30px;
    border:none;
    border-radius:50%;
    background:white;
    cursor:pointer;
    z-index:2000;
    font-weight:bold;
}
</style>

<meta charset="UTF-8">

<title>Data Pasien</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

<!-- SIDEBAR -->

<div class="sidebar" id="sidebar">

<button class="tombol-panah" onclick="toggleSidebar()">
    ❮
</button>

<div class="logo">

<img src="assets/img/logo.png" width="80">

<h6>Predictive Analytics</h6>

</div>

<a href="dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="pasien.php" class="active">
<i class="bi bi-people-fill"></i>
Data Pasien
</a>

<a href="prediksi.php">
<i class="bi bi-heart-pulse-fill"></i>
Prediksi
</a>

<a href="laporan.php">
<i class="bi bi-file-earmark-text-fill"></i>
Laporan
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<!-- ISI HALAMAN -->

<div class="main-content">

<div class="container-fluid mt-3">

<div class="d-flex justify-content-between align-items-center">
    <h2>Data Pasien</h2>

    <div>
        <button onclick="toggleDarkMode()" class="btn btn-dark me-2">
            🌙 Dark Mode
        </button>
    </div>
</div>
<hr>

<div class="card shadow">

<div class="card-header bg-primary text-white">

<?php if($edit){ ?>

<h4>Edit Data Pasien</h4>

<?php }else{ ?>

<h4>Tambah Data Pasien</h4>

<?php } ?>

</div>
<?php if(!$edit){ ?>

<div class="mt-3 mb-3">
    <button type="button"
            class="btn btn-info"
            onclick="generateDataAcak()">
        🎲 Generate Data Acak
    </button>
</div>

<?php } ?>

<div class="card-body">

<form method="POST">

<?php if($edit){ ?>

<input type="hidden" name="id" value="<?= $dataEdit['id']; ?>">

<?php } ?>

<div class="row">

<div class="col-md-6 mb-3">

<label>Nama Pasien</label>

<input
type="text"
name="nama"
class="form-control"
required
value="<?= $edit ? $dataEdit['nama'] : ''; ?>">

</div>

<div class="col-md-6 mb-3">

    <label>Umur</label>

    <select name="umur" class="form-control" required>

        <option value="">-- Pilih Umur --</option>

        <?php
        for($i = 18; $i <= 100; $i++){
            $selected = ($edit && $dataEdit['umur'] == $i) ? "selected" : "";
            echo "<option value='$i' $selected>$i tahun</option>";
        }
        ?>

    </select>

</div>
<div class="col-md-6 mb-3">

<label>Jenis Kelamin</label>

<select name="jenis_kelamin" class="form-control">

    <option value="laki - laki"
    <?= ($edit && $dataEdit['jenis_kelamin']=="laki - laki") ? "selected" : ""; ?>>
        Laki-laki
    </option>

    <option value="perempuan"
    <?= ($edit && $dataEdit['jenis_kelamin']=="perempuan") ? "selected" : ""; ?>>
        Perempuan
    </option>

</select>

</option>

</select>

</div>
<div class="col-md-6 mb-3">

<label>Berat Badan (kg)</label>

<select name="berat_badan" class="form-control" required>

    <option value="">-- Pilih Berat Badan --</option>

    <option value="40">40 kg</option>
    <option value="45">45 kg</option>
    <option value="50">50 kg</option>
    <option value="55">55 kg</option>
    <option value="60">60 kg</option>
    <option value="65">65 kg</option>
    <option value="70">70 kg</option>
    <option value="75">75 kg</option>
    <option value="80">80 kg</option>
    <option value="85">85 kg</option>
    <option value="90">90 kg</option>
    <option value="95">95 kg</option>
    <option value="100">100 kg</option>
    <option value="105">105 kg</option>
    <option value="110">110 kg</option>
    <option value="115">115 kg</option>
    <option value="120">120 kg</option>
</select>
    </div>
<div class="col-md-6 mb-3">
    <label>Tinggi Badan (cm)</label>

    <select name="tinggi_badan" class="form-control" required>
        <option value="">-- Pilih Tinggi Badan --</option>
        <option value="140">140 cm</option>
        <option value="145">145 cm</option>
        <option value="150">150 cm</option>
        <option value="155">155 cm</option>
        <option value="160">160 cm</option>
        <option value="165">165 cm</option>
        <option value="170">170 cm</option>
        <option value="175">175 cm</option>
        <option value="180">180 cm</option>
        <option value="185">185 cm</option>
        <option value="190">190 cm</option>
        <option value="195">195 cm</option>
        <option value="200">200 cm</option>
    </select>
</div>
<div class="col-md-6 mb-3">

    <label>Tekanan Darah</label>

    <select name="tekanan_darah" class="form-control" required>

        <option value="">-- Pilih Tekanan Darah --</option>

        <option value="100/70">
            100/70 mmHg
        </option>

        <option value="110/70">
            110/70 mmHg
        </option>

        <option value="120/80">
            120/80 mmHg
        </option>

        <option value="130/80">
            130/80 mmHg
        </option>

        <option value="140/90">
            140/90 mmHg
        </option>

        <option value="150/90">
            150/90 mmHg
        </option>

        <option value="160/100">
            160/100 mmHg
        </option>

        <option value="170/100">
            170/100 mmHg
        </option>

    </select>

</div>
<div class="col-md-6 mb-3">

    <label>Gula Darah</label>

    <select name="gula_darah" class="form-control" required>

        <option value="">-- Pilih Gula Darah --</option>

        <option value="70">70 mg/dL</option>
        <option value="80">80 mg/dL</option>
        <option value="90">90 mg/dL</option>
        <option value="100">100 mg/dL</option>
        <option value="110">110 mg/dL</option>
        <option value="120">120 mg/dL</option>
        <option value="130">130 mg/dL</option>
        <option value="140">140 mg/dL</option>
        <option value="150">150 mg/dL</option>
        <option value="160">160 mg/dL</option>
        <option value="170">170 mg/dL</option>
        <option value="180">180 mg/dL</option>
        <option value="190">190 mg/dL</option>
        <option value="200">200 mg/dL</option>
        <option value="210">210 mg/dL</option>
        <option value="220">220 mg/dL</option>
        <option value="230">230 mg/dL</option>
        <option value="240">240 mg/dL</option>
        <option value="250">250 mg/dL</option>
        <option value="260">260 mg/dL</option>
        <option value="270">270 mg/dL</option>
        <option value="280">280 mg/dL</option>
        <option value="290">290 mg/dL</option>
        <option value="300">300 mg/dL</option>

    </select>

</div>

<div class="col-md-6 mb-3">

    <label>Kolesterol</label>

    <select name="kolesterol" class="form-control" required>

        <option value="">-- Pilih Kolesterol --</option>

        <option value="100">100 mg/dL</option>
        <option value="110">110 mg/dL</option>
        <option value="120">120 mg/dL</option>
        <option value="130">130 mg/dL</option>
        <option value="140">140 mg/dL</option>
        <option value="150">150 mg/dL</option>
        <option value="160">160 mg/dL</option>
        <option value="170">170 mg/dL</option>
        <option value="180">180 mg/dL</option>
        <option value="190">190 mg/dL</option>
        <option value="200">200 mg/dL</option>
        <option value="210">210 mg/dL</option>
        <option value="220">220 mg/dL</option>
        <option value="230">230 mg/dL</option>
        <option value="240">240 mg/dL</option>
        <option value="250">250 mg/dL</option>
        <option value="260">260 mg/dL</option>
        <option value="270">270 mg/dL</option>
        <option value="280">280 mg/dL</option>
        <option value="290">290 mg/dL</option>
        <option value="300">300 mg/dL</option>

    </select>

</div>

<div class="col-md-6 mb-3">

    <label>Riwayat Penyakit</label>

    <select name="riwayat_penyakit" class="form-control" required>

        <option value="">-- Pilih Riwayat Penyakit --</option>

        <option value="Tidak ada"
            <?= ($edit && $dataEdit['riwayat_penyakit'] == "Tidak ada") ? "selected" : ""; ?>>
            Tidak ada
        </option>

        <option value="Diabetes"
            <?= ($edit && $dataEdit['riwayat_penyakit'] == "Diabetes") ? "selected" : ""; ?>>
            Diabetes
        </option>

        <option value="Hipertensi"
            <?= ($edit && $dataEdit['riwayat_penyakit'] == "Hipertensi") ? "selected" : ""; ?>>
            Hipertensi
        </option>

        <option value="Kolesterol"
            <?= ($edit && $dataEdit['riwayat_penyakit'] == "Kolesterol") ? "selected" : ""; ?>>
            Kolesterol
        </option>

        <option value="Obesitas"
            <?= ($edit && $dataEdit['riwayat_penyakit'] == "Obesitas") ? "selected" : ""; ?>>
            Obesitas
        </option>

    </select>

</div>

<div class="col-md-6 mb-3">

    <label>Kebiasaan Merokok</label>

    <select
        name="kebiasaan_merokok"
        class="form-control"
        required>

        <option value="">
            -- Pilih Kebiasaan Merokok --
        </option>

        <option value="Ya"
            <?= ($edit && $dataEdit['kebiasaan_merokok'] == "Ya") ? "selected" : ""; ?>>
            Ya
        </option>

        <option value="Tidak"
            <?= ($edit && $dataEdit['kebiasaan_merokok'] == "Tidak") ? "selected" : ""; ?>>
            Tidak
        </option>

    </select>

</div>

</div>

<?php if($edit){ ?>

<button
type="submit"
name="update"
class="btn btn-warning">

Update Data

</button>

<a
href="pasien.php"
class="btn btn-secondary">

Batal

</a>

<?php }else{ ?>

<button
type="submit"
name="simpan"
class="btn btn-success">

Simpan Data

</button>

<?php } ?>

</form>

</div>

</div>

<br>

<div class="card shadow">

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="cari"
class="form-control"
placeholder="🔎 Cari Nama Pasien..."
value="<?= $cari; ?>">

</div>

<div class="col-md-2">

<button
class="btn btn-primary w-100">

Cari
</div>

</button>

</div>

</div>

</form>

</div>

</div>

<br>

<div class="card shadow">

    <div class="card-header bg-success text-white">
        <h5>Daftar Data Pasien</h5>
    </div>

    <div class="card-body">
<form action="import_csv.php" method="POST" enctype="multipart/form-data">

    <input 
        type="file" 
        name="file_csv" 
        accept=".csv" 
        class="form-control mb-2"
        required
    >

    <button type="submit" name="import" class="btn btn-success">
    📥 Import CSV
</button>

</form>

</form>
</div>

    <a href="prediksi.php?semua=1"
       class="btn btn-success">

        📊 Prediksi Semua Pasien

    </a>

</div>
        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>

<th>No</th>
<th>Nama</th>
<th>Umur</th>
<th>JK</th>
 <th>BB</th>
<th>TB</th>
<th>BMI</th>
<th>Tekanan Darah</th>
<th>Gula Darah</th>
<th>Kolesterol</th>
<th>Riwayat Penyakit</th>
<th>Merokok</th>
<th>Prediksi</th>
<th width="220">Aksi</th>

                    </tr>

                </thead>

                <tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama']; ?></td>

<td><?= $d['umur']; ?></td>

<td><?= $d['jenis_kelamin']; ?></td>

<td><?= $d['berat_badan']; ?> Kg</td>

<td><?= $d['tinggi_badan']; ?> Cm</td>

<td><?= number_format($d['bmi'],2); ?></td>

<td><?= $d['tekanan_darah']; ?></td>

<td><?= $d['gula_darah']; ?></td>

<td><?= $d['kolesterol']; ?></td>

<td><?= $d['riwayat_penyakit']; ?></td>

<td><?= $d['kebiasaan_merokok']; ?></td>

<td>

<?php

if($d['hasil_prediksi']=="Risiko Rendah"){

?>

<span class="badge bg-success">

Risiko Rendah

</span>

<?php

}elseif($d['hasil_prediksi']=="Risiko Sedang"){

?>

<span class="badge bg-warning text-dark">

Risiko Sedang

</span>

<?php

}elseif($d['hasil_prediksi']=="Risiko Tinggi"){

?>

<span class="badge bg-danger">

Risiko Tinggi

</span>

<?php

}else{

?>

<span class="badge bg-secondary">

Belum Diprediksi

</span>

<?php } ?>

</td>

<td>

<a
href="pasien.php?edit=<?= $d['id'];?>"
class="btn btn-warning btn-sm">

✏ Edit

</a>

<a
href="pasien.php?hapus=<?= $d['id'];?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">

🗑 Hapus

</a>

</td>

</tr>

<?php } ?>

<?php

if(mysqli_num_rows($query)==0){

?>

<tr>

<td colspan="11" class="text-center">

Tidak ada data pasien.

</td>

</tr>

<?php } ?>
<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");

    // simpan mode ke browser
    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("darkMode", "aktif");
    } else {
        localStorage.setItem("darkMode", "nonaktif");
    }
}

// otomatis aktif saat reload
window.onload = function() {
    if(localStorage.getItem("darkMode") === "aktif"){
        document.body.classList.add("dark-mode");
    }
}
</script>
<script>

// ========================================
// GENERATE DATA PASIEN ACAK
// ========================================

function generateDataAcak() {

    // Jenis Kelamin
    let jenisKelamin = ["laki - laki", "perempuan"];
    let jkAcak = jenisKelamin[
        Math.floor(Math.random() * jenisKelamin.length)
    ];

    document.querySelector('[name="jenis_kelamin"]').value = jkAcak;


    // Umur 18 - 80 tahun
    let umurAcak = Math.floor(Math.random() * (80 - 18 + 1)) + 18;

    document.querySelector('[name="umur"]').value = umurAcak;

// ========================================
// BERAT BADAN
// Mengikuti pilihan yang tersedia di form
// ========================================

let pilihanBerat = [
    "40",
    "45",
    "50",
    "55",
    "60",
    "65",
    "70",
    "75",
    "80",
    "85",
    "90",
    "95",
    "100",
    "105",
    "110",
    "115",
    "120"
];

let beratAcak = pilihanBerat[
    Math.floor(Math.random() * pilihanBerat.length)
];

document.querySelector('[name="berat_badan"]').value = beratAcak;


// ========================================
// TINGGI BADAN
// Mengikuti pilihan yang tersedia di form
// ========================================

let pilihanTinggi = [
    "140",
    "145",
    "150",
    "155",
    "160",
    "165",
    "170",
    "175",
    "180",
    "185",
    "190",
    "195",
    "200"
];

let tinggiAcak = pilihanTinggi[
    Math.floor(Math.random() * pilihanTinggi.length)
];

document.querySelector('[name="tinggi_badan"]').value = tinggiAcak;
   

    // ========================================
// TEKANAN DARAH
// ========================================

let pilihanTekananDarah = [
    "100/70",
    "110/70",
    "120/80",
    "130/80",
    "140/90",
    "150/90",
    "160/100",
    "170/100"
];

let tekananAcak = pilihanTekananDarah[
    Math.floor(Math.random() * pilihanTekananDarah.length)
];

document.querySelector('[name="tekanan_darah"]').value = tekananAcak;

    // Gula Darah 70 - 230
    let gulaAcak = Math.floor(
        Math.random() * (230 - 70 + 1)
    ) + 70;

    // Karena pilihan gula darah di form adalah kelipatan 10
    gulaAcak = Math.round(gulaAcak / 10) * 10;

    document.querySelector('[name="gula_darah"]').value = gulaAcak;


    // Kolesterol 100 - 260
    let kolesterolAcak = Math.floor(
        Math.random() * (260 - 100 + 1)
    ) + 100;

    // Menyesuaikan pilihan pada form
    kolesterolAcak = Math.round(kolesterolAcak / 10) * 10;

    document.querySelector('[name="kolesterol"]').value = kolesterolAcak;


    // Riwayat Penyakit
    let riwayat = [
        "Tidak ada",
        "Diabetes",
        "Hipertensi",
        "Kolesterol",
        "Obesitas"
    ];

    let riwayatAcak = riwayat[
        Math.floor(Math.random() * riwayat.length)
    ];

    document.querySelector('[name="riwayat_penyakit"]').value = riwayatAcak;


    // Kebiasaan Merokok
    let merokok = ["Ya", "Tidak"];

    let merokokAcak = merokok[
        Math.floor(Math.random() * merokok.length)
    ];

    document.querySelector('[name="kebiasaan_merokok"]').value = merokokAcak;


    // Pesan
    alert("Data pasien berhasil dibuat!");
}

</script>

                </body>

            </table>

        </div>

    </div>

</div>

</div>
</div>
</div>
<script>

function toggleSidebar(){

    let sidebar = document.getElementById("sidebar");
    let tombol = document.querySelector(".tombol-panah");

    sidebar.classList.toggle("tutup");

    if(sidebar.classList.contains("tutup")){
        tombol.innerHTML="❯";
    }else{
        tombol.innerHTML="❮";
    }

}

</script>
</body>

</html>
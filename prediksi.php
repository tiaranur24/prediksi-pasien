<?php
include 'koneksi.php';

$jenis = isset($_GET['jenis']) ? strtolower($_GET['jenis']) : 'diabetes';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Validasi jenis penyakit
$daftar_penyakit = ['diabetes', 'hipertensi', 'kolesterol', 'obesitas'];

if (!in_array($jenis, $daftar_penyakit)) {
    $jenis = 'diabetes';
}

// Judul dan kolom berdasarkan penyakit
switch ($jenis) {

    case 'diabetes':
        $judul_penyakit = 'Diabetes';
        $parameter = 'Gula Darah';
        $kolom_parameter = 'gula_darah';
        break;

    case 'hipertensi':
        $judul_penyakit = 'Hipertensi';
        $parameter = 'Tekanan Darah';
        $kolom_parameter = 'tekanan_darah';
        break;

    case 'kolesterol':
        $judul_penyakit = 'Kolesterol';
        $parameter = 'Kolesterol';
        $kolom_parameter = 'kolesterol';
        break;

    case 'obesitas':
        $judul_penyakit = 'Obesitas';
        $parameter = 'BMI';
        $kolom_parameter = 'bmi';
        break;
}

// ========================================
// DATA PASIEN
// SEARCH + DATA TERBARU
// ========================================

if ($search != '') {

    $search_safe = mysqli_real_escape_string($conn, $search);

    $data = mysqli_query(
        $conn,
        "SELECT * FROM pasien
         WHERE nama LIKE '%$search_safe%'
         ORDER BY id DESC"
    );

} else {

    $data = mysqli_query(
        $conn,
        "SELECT * FROM pasien
         ORDER BY id DESC"
    );
}
// ========================================
// STATISTIK
// ========================================

$total = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM pasien"
    )
);

$rendah = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM pasien
         WHERE hasil_prediksi = 'Risiko Rendah'"
    )
);

$sedang = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM pasien
         WHERE hasil_prediksi = 'Risiko Sedang'"
    )
);

$tinggi = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM pasien
         WHERE hasil_prediksi = 'Risiko Tinggi'"
    )
);
?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Sistem Prediksi Penyakit</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

body{
    background:#edf2f7;
    font-family:'Segoe UI',sans-serif;
}

/*==========================
SIDEBAR
===========================*/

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

.sidebar i{
    margin-right:10px;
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

/*==========================
CONTENT
===========================*/

.content{

margin-left:240px;

padding:22px;

}

.main-card{

background:#fff;

border-radius:18px;

padding:25px;

box-shadow:0 0 15px rgba(0,0,0,.08);

}

/*==========================
HEADER
===========================*/

.header{

text-align:center;

margin-bottom:30px;

}

.header h3{

color:#0d6efd;

font-weight:bold;

margin-bottom:5px;

}

.header p{

color:#666;

font-size:14px;

}

/*==========================
FILTER
===========================*/

.filter .btn{

border-radius:8px;

margin-right:6px;

font-size:12px;

}

/*==========================
CARD
===========================*/

.info-card{

border:none;

border-radius:10px;

color:white;

}

.info-card h6{

font-size:13px;

}

.info-card h2{

font-weight:bold;

}

/*==========================
TABLE
===========================*/

.table thead{

background:#222;

color:#fff;

}

.badge{

font-size:11px;

padding:6px 10px;

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar" id="sidebar">

<button class="tombol-panah" onclick="toggleSidebar()">
    ❮
</button>

<div class="logo">

        <img src="assets/img/logo.png" width="80">

        <h6>Predictive Analytics</h6>

    </div>

<div class="menu">

<a href="dashboard.php">
<i class="fa fa-chart-line me-2"></i>
Dashboard
</a>

<a href="pasien.php">
<i class="fa fa-users me-2"></i>
Data Pasien
</a>

<a class="active" href="prediksi.php">
<i class="fa fa-heart-pulse me-2"></i>
Prediksi
</a>

<a href="laporan.php">
<i class="fa fa-file-lines me-2"></i>
Laporan
</a>

<a href="logout.php">
<i class="fa fa-right-from-bracket me-2"></i>
Logout
</a>

</div>

</div>

<!-- CONTENT -->

<div class="content">

<div class="main-card">

<div class="header">

<h3>

<i class="fa-solid fa-heart-pulse"></i>

Sistem Prediksi Penyakit

</h3>

<p>Metode Rule Based</p>

</div>


<!-- ==========================
PILIH JENIS  PENYAKIT
=========================== -->

<div class="row mb-4">

    <div class="col-md-3">
        <a href="prediksi.php?jenis=diabetes"
        class="btn <?= ($jenis=="diabetes") ? "btn-danger text-white" : "btn-outline-danger"; ?> w-100">
            🩸<br>Diabetes
        </a>
    </div>

    <div class="col-md-3">
        <a href="prediksi.php?jenis=hipertensi"
        class="btn <?= ($jenis=="hipertensi") ? "btn-primary text-white" : "btn-outline-primary"; ?> w-100">
            ❤️<br>Hipertensi
        </a>
    </div>

    <div class="col-md-3">
        <a href="prediksi.php?jenis=kolesterol"
        class="btn <?= ($jenis=="kolesterol") ? "btn-warning text-dark" : "btn-outline-warning"; ?> w-100">
            🫀<br>Kolesterol
        </a>
    </div>

    <div class="col-md-3">
        <a href="prediksi.php?jenis=obesitas"
        class="btn <?= ($jenis=="obesitas") ? "btn-success text-white" : "btn-outline-success"; ?> w-100">
            ⚖️<br>Obesitas
        </a>
    </div>

</div>
</div>

<!-- ==========================
CARD STATISTIK
=========================== -->

<div class="row g-3 mb-4">

    <!-- Total -->

    <div class="col-lg-3">

        <div class="card bg-primary text-white border-0 shadow-sm rounded-3">

            <div class="card-body text-center">

                <small>Total Pasien</small>

                <h2 class="fw-bold mt-2">

                    <?= $total['total']; ?>

                </h2>

            </div>

        </div>

    </div>

    <!-- Risiko Rendah -->

    <div class="col-lg-3">

        <div class="card bg-success text-white border-0 shadow-sm rounded-3">

            <div class="card-body text-center">

                <small>Risiko Rendah</small>

                <h2 class="fw-bold mt-2">

                    <?= $rendah['total']; ?>

                </h2>

            </div>

        </div>

    </div>

    <!-- Risiko Sedang -->

    <div class="col-lg-3">

        <div class="card bg-warning border-0 shadow-sm rounded-3">

            <div class="card-body text-center">

                <small>Risiko Sedang</small>

                <h2 class="fw-bold mt-2">

                    <?= $sedang['total']; ?>

                </h2>

            </div>

        </div>

    </div>

    <!-- Risiko Tinggi -->

    <div class="col-lg-3">

        <div class="card bg-danger text-white border-0 shadow-sm rounded-3">

            <div class="card-body text-center">

                <small>Risiko Tinggi</small>

                <h2 class="fw-bold mt-2">

                    <?= $tinggi['total']; ?>

                </h2>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
PENCARIAN PASIEN
========================================== -->

<div class="card border-0 shadow-sm rounded-3 mb-3">

    <div class="card-body">

        <form method="GET" action="prediksi.php">

            <!-- Menjaga jenis penyakit -->
            <input type="hidden"
                   name="jenis"
                   value="<?= htmlspecialchars($jenis); ?>">

            <div class="row g-2">

                <div class="col-md-8">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="🔎 Cari nama pasien..."
                        value="<?= htmlspecialchars($search); ?>">

                </div>

                <div class="col-md-2">

                    <button
                        type="submit"
                        class="btn btn-primary w-100">

                        <i class="fa fa-search"></i>
                        Cari

                    </button>

                </div>

                <div class="col-md-2">

                    <a
                        href="prediksi.php?jenis=<?= $jenis; ?>"
                        class="btn btn-secondary w-100">

                        <i class="fa fa-refresh"></i>
                        Reset

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>
<!-- ==========================
JUDUL TABEL
=========================== -->

<h5 class="text-primary fw-bold mb-3">

    <i class="fa-solid fa-droplet"></i>

  Prediksi <?= htmlspecialchars($jenis) ?>

</h5>
<!-- ==========================================
TABEL PREDIKSI
========================================== -->

<div class="card border-0 shadow-sm rounded-3">

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle mb-0">

            <thead class="table-dark text-center">

            <tr>

                <th width="60">No</th>
<th>Nama</th>
<th width="90">Umur</th>
<th width="150"><?= $parameter; ?></th>

<!-- TAMBAHAN PARAMETER INPUT -->
<th width="300">Parameter Input</th>

<th width="90">Skor</th>
<th width="420">Aturan</th>
<th width="150">Hasil</th>
<th width="90">Aksi</th>
            </tr>

            </thead>

            <tbody>

            <?php

            $no=1;

            while($row=mysqli_fetch_assoc($data)){

            $skor = 0;
$aturan = [];

$tinggi = $row['tinggi_badan']/100;
$bmi = $row['berat_badan']/($tinggi*$tinggi);

switch($jenis){

case "diabetes":

    // ========================================
// ATURAN UMUR
// ========================================

if ($row['umur'] >= 45) {

    $skor += 1;

    $aturan[] = "Umur ≥45 (+1)";

} else {

    // Umur tidak memenuhi syarat
    $aturan[] = "Umur <45 (0)";
}

    // ========================================
// ATURAN BMI
// ========================================

if ($bmi >= 25) {

    $skor += 1;

    $aturan[] = "BMI ≥25 (+1)";

} else {

    $aturan[] = "BMI <25 (0)";
}

    // ========================================
// ATURAN GULA DARAH
// ========================================

if ($row['gula_darah'] >= 200) {

    $skor += 2;

    $aturan[] = "Gula Darah ≥200 (+2)";

} elseif ($row['gula_darah'] >= 140) {

    $skor += 1;

    $aturan[] = "Gula Darah 140-199 (+1)";

} else {

    $aturan[] = "Gula Darah <140 (0)";
}

    // ========================================
// ATURAN KOLESTEROL
// ========================================

if ($row['kolesterol'] >= 240) {

    $skor += 1;

    $aturan[] = "Kolesterol ≥240 (+1)";

} elseif ($row['kolesterol'] >= 200) {

    $skor += 0;

    $aturan[] = "Kolesterol 200-239 (+0)";

} else {

    $aturan[] = "Kolesterol <200 (0)";
}

   // ========================================
// ATURAN RIWAYAT PENYAKIT
// ========================================

if (
    isset($row['riwayat_penyakit']) &&
    strtolower(trim($row['riwayat_penyakit'])) != '' &&
    strtolower(trim($row['riwayat_penyakit'])) != 'tidak ada'
) {

    $skor += 1;

    $aturan[] = "Riwayat Penyakit: Ada (+1)";

} else {

    $aturan[] = "Riwayat Penyakit: Tidak Ada (0)";
}
   // ========================================
// ATURAN MEROKOK
// ========================================

if (
    isset($row['kebiasaan_merokok']) &&
    strtolower(trim($row['kebiasaan_merokok'])) == 'ya'
) {

    $skor += 1;

    $aturan[] = "Merokok: Ya (+1)";

} else {

    $aturan[] = "Merokok: Tidak (0)";
}
break;
case "hipertensi":

   // ========================================
// ATURAN UMUR
// ========================================

if ($row['umur'] >= 45) {

    $skor += 1;

    $aturan[] = "Umur ≥45 (+1)";

} else {

    // Umur tidak memenuhi syarat
    $aturan[] = "Umur <45 (0)";
}
    // ========================================
// ATURAN GULA DARAH
// ========================================

if ($row['gula_darah'] >= 200) {

    $skor += 2;

    $aturan[] = "Gula Darah ≥200 (+2)";

} elseif ($row['gula_darah'] >= 140) {

    $skor += 1;

    $aturan[] = "Gula Darah 140-199 (+1)";

} else {

    $aturan[] = "Gula Darah <140 (0)";
}
// ========================================
// ATURAN KOLESTEROL
// ========================================

if ($row['kolesterol'] >= 240) {

    $skor += 2;

    $aturan[] = "Kolesterol ≥240 (+2)";

} elseif ($row['kolesterol'] >= 200) {

    $skor += 1;

    $aturan[] = "Kolesterol 200-239 (+1)";

} else {

    $aturan[] = "Kolesterol <200 (0)";
}
// ========================================
// ATURAN MEROKOK
// ========================================

if (
    isset($row['kebiasaan_merokok']) &&
    strtolower(trim($row['kebiasaan_merokok'])) == 'ya'
) {

    $skor += 1;

    $aturan[] = "Merokok: Ya (+1)";

} else {

    $aturan[] = "Merokok: Tidak (0)";
}
// ========================================
// ATURAN RIWAYAT PENYAKIT
// ========================================

if (
    isset($row['riwayat_penyakit']) &&
    strtolower(trim($row['riwayat_penyakit'])) != '' &&
    strtolower(trim($row['riwayat_penyakit'])) != 'tidak ada'
) {

    $skor += 1;

    $aturan[] = "Riwayat Penyakit: Ada (+1)";

} else {

    $aturan[] = "Riwayat Penyakit: Tidak Ada (0)";
}
break;

case "kolesterol":
// ========================================
// ATURAN UMUR
// ========================================

if ($row['umur'] >= 45) {

    $skor += 1;

    $aturan[] = "Umur ≥45 (+1)";

} else {

    // Umur tidak memenuhi syarat
    $aturan[] = "Umur <45 (0)";
}
    // ========================================
// ATURAN GULA DARAH
// ========================================

if ($row['gula_darah'] >= 200) {

    $skor += 2;

    $aturan[] = "Gula Darah ≥200 (+2)";

} elseif ($row['gula_darah'] >= 140) {

    $skor += 1;

    $aturan[] = "Gula Darah 140-199 (+1)";

} else {

    $aturan[] = "Gula Darah <140 (0)";
}
// ========================================
// ATURAN KOLESTEROL
// ========================================

if ($row['kolesterol'] >= 240) {

    $skor += 2;

    $aturan[] = "Kolesterol ≥240 (+2)";

} elseif ($row['kolesterol'] >= 200) {

    $skor += 1;

    $aturan[] = "Kolesterol 200-239 (+1)";

} else {

    $aturan[] = "Kolesterol <200 (0)";
}
// ========================================
// ATURAN MEROKOK
// ========================================

if (
    isset($row['kebiasaan_merokok']) &&
    strtolower(trim($row['kebiasaan_merokok'])) == 'ya'
) {

    $skor += 1;

    $aturan[] = "Merokok: Ya (+1)";

} else {

    $aturan[] = "Merokok: Tidak (0)";
}
// ========================================
// ATURAN RIWAYAT PENYAKIT
// ========================================

if (
    isset($row['riwayat_penyakit']) &&
    strtolower(trim($row['riwayat_penyakit'])) != '' &&
    strtolower(trim($row['riwayat_penyakit'])) != 'tidak ada'
) {

    $skor += 1;

    $aturan[] = "Riwayat Penyakit: Ada (+1)";

} else {

    $aturan[] = "Riwayat Penyakit: Tidak Ada (0)";
}
break;

case "obesitas":

    // ========================================
// ATURAN UMUR
// ========================================

if ($row['umur'] >= 45) {

    $skor += 1;

    $aturan[] = "Umur ≥45 (+1)";

} else {

    // Umur tidak memenuhi syarat
    $aturan[] = "Umur <45 (0)";
}
    // ========================================
// ATURAN GULA DARAH
// ========================================

if ($row['gula_darah'] >= 200) {

    $skor += 2;

    $aturan[] = "Gula Darah ≥200 (+2)";

} elseif ($row['gula_darah'] >= 140) {

    $skor += 1;

    $aturan[] = "Gula Darah 140-199 (+1)";

} else {

    $aturan[] = "Gula Darah <140 (0)";
}
// ========================================
// ATURAN KOLESTEROL
// ========================================

if ($row['kolesterol'] >= 240) {

    $skor += 1;

    $aturan[] = "Kolesterol ≥240 (+1)";

} elseif ($row['kolesterol'] >= 200) {

    $skor += 0;

    $aturan[] = "Kolesterol 200-239 (+0)";

} else {

    $aturan[] = "Kolesterol <200 (0)";
}
// ========================================
// ATURAN MEROKOK
// ========================================

if (
    isset($row['kebiasaan_merokok']) &&
    strtolower(trim($row['kebiasaan_merokok'])) == 'ya'
) {

    $skor += 1;

    $aturan[] = "Merokok: Ya (+1)";

} else {

    $aturan[] = "Merokok: Tidak (0)";
}
// ========================================
// ATURAN RIWAYAT PENYAKIT
// ========================================

if (
    isset($row['riwayat_penyakit']) &&
    strtolower(trim($row['riwayat_penyakit'])) != '' &&
    strtolower(trim($row['riwayat_penyakit'])) != 'tidak ada'
) {

    $skor += 1;

    $aturan[] = "Riwayat Penyakit: Ada (+1)";

} else {

    $aturan[] = "Riwayat Penyakit: Tidak Ada (0)";
}
break;
}
if($skor<=2){

    $hasil="Risiko Rendah";
    $badge="success";

}elseif($skor<=4){

    $hasil="Risiko Sedang";
    $badge="warning text-dark";

}else{

    $hasil="Risiko Tinggi";
    $badge="danger";

}
if(empty($aturan)){
    $aturan[] = "Tidak ada aturan yang terpenuhi";
}
switch($jenis){

    case "diabetes":
        $field = "hasil_diabetes";
        break;

    case "hipertensi":
        $field = "hasil_hipertensi";
        break;

    case "kolesterol":
        $field = "hasil_kolesterol";
        break;

    case "obesitas":
        $field = "hasil_obesitas";
        break;
}
mysqli_query($conn,"
UPDATE pasien
SET
    $field = '$hasil',
    hasil_prediksi = '$hasil'
WHERE id='".$row['id']."'
");

            ?>

            <tr>

                <td class="text-center">

                    <?= $no++; ?>

                </td>

                <td>

                    <?= $row['nama']; ?>

                </td>

                <td class="text-center">

                    <?= $row['umur']; ?>

                </td>

               <td class="text-center">

    <?php

    if ($jenis == 'diabetes') {

        echo $row['gula_darah'] . ' mg/dL';

    }

    elseif ($jenis == 'hipertensi') {

        echo $row['tekanan_darah'] . ' mmHg';

    }

    elseif ($jenis == 'kolesterol') {

        echo $row['kolesterol'] . ' mg/dL';

    }

    elseif ($jenis == 'obesitas') {

        echo number_format($bmi, 2);

    }

    ?>

</td>

              <!-- PARAMETER INPUT -->
<td style="font-size:13px; line-height:24px; min-width:280px;">

    <div>
        <b>Umur:</b>
        <?= htmlspecialchars($row['umur'] ?? '-'); ?> Tahun
    </div>

    <div>
        <b>BMI:</b>
        <?= number_format($bmi, 2); ?>
    </div>

    <div>
        <b>Gula Darah:</b>
        <?= htmlspecialchars($row['gula_darah'] ?? '-'); ?> mg/dL
    </div>

    <div>
        <b>Tekanan Darah:</b>
        <?= htmlspecialchars($row['tekanan_darah'] ?? '-'); ?>
    </div>

    <div>
        <b>Kolesterol:</b>
        <?= htmlspecialchars($row['kolesterol'] ?? '-'); ?> mg/dL
    </div>

    <div>
        <b>Riwayat Penyakit:</b>
        <?= htmlspecialchars($row['riwayat_penyakit'] ?? '-'); ?>
    </div>

    <div>
        <b>Kebiasaan Merokok:</b>
        <?= htmlspecialchars($row['kebiasaan_merokok'] ?? '-'); ?>
    </div>

</td>

<!-- SKOR -->
<td class="text-center fw-bold">
    <?= $skor; ?>
</td>

<!-- ATURAN -->
<td style="font-size:13px; line-height:24px;">

    <?php foreach($aturan as $item): ?>

        • <?= htmlspecialchars($item); ?><br>

    <?php endforeach; ?>

</td>
                <td class="text-center">

                    <span class="badge bg-<?= $badge ?> px-3 py-2 rounded-pill">

                        <?= $hasil ?>

                    </span>

                </td>

                <td class="text-center">

<button
class="btn btn-info btn-sm"
type="button"
data-bs-toggle="collapse"
data-bs-target="#detail<?= $row['id']; ?>"
aria-expanded="false">

<i class="fa fa-eye"></i>

Detail

<i class="fa-solid fa-chevron-down ms-1 arrow"></i>

</button>

</td>

            </tr>
            <tr>

<td colspan="8" class="p-0 border-0">

<div class="collapse" id="detail<?= $row['id']; ?>">

<div class="card border-0 shadow-sm rounded-3 m-3">

<div class="card-header bg-primary text-white">

<h6 class="mb-0">
<i class="fa-solid fa-circle-info"></i>
Detail Prediksi Pasien
</h6>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6">

<p><b>Nama</b><br><?= $row['nama']; ?></p>

<p><b>Umur</b><br><?= $row['umur']; ?> Tahun</p>

<p><b>BMI</b><br><?= number_format($bmi,2); ?></p>

</div>

<div class="col-md-6">

<p><b>Skor</b><br><?= $skor; ?></p>

<p><b>Hasil Prediksi</b><br>

<span class="badge bg-<?= $badge; ?> fs-6">

<?= $hasil; ?>

</span>

</p>

</div>

</div>

<hr>

<h6>Aturan yang Terpenuhi</h6>

<ul class="mb-0">

<?php foreach($aturan as $a){ ?>

<li><?= $a; ?></li>

<?php } ?>

</ul>

</div>

</div>

</div>

</td>

</tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<br>
<!-- ==========================================
KATEGORI RISIKO & RULE BASED
========================================== -->

<div class="row mt-4">

    <!-- KATEGORI RISIKO -->
    <div class="col-lg-6">

        <div class="card border-0 shadow-sm rounded-3">

            <div class="card-header bg-white">

                <h6 class="fw-bold text-primary mb-0">
                    <i class="fa-solid fa-circle-info"></i>
                    Kategori Risiko
                </h6>

            </div>

            <div class="card-body p-0">

                <table class="table table-bordered mb-0">

                    <thead class="table-light">

                        <tr>

                            <th width="150">Total Skor</th>

                            <th>Kategori</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>0 - 2</td>

                            <td>

                                <span class="badge bg-success">

                                    Risiko Rendah

                                </span>

                            </td>

                        </tr>

                        <tr>

                            <td>3 - 4</td>

                            <td>

                                <span class="badge bg-warning text-dark">

                                    Risiko Sedang

                                </span>

                            </td>

                        </tr>

                        <tr>

                            <td>≥ 5</td>

                            <td>

                                <span class="badge bg-danger">

                                    Risiko Tinggi

                                </span>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- RULE BASED -->

    <div class="col-lg-6">

        <div class="card border-0 shadow-sm rounded-3">

            <div class="card-header bg-white">

                <h6 class="fw-bold text-primary mb-0">

                    Rule Based

                </h6>

            </div>

            <div class="card-body">

                <small class="text-muted">

                    Penilaian dilakukan menggunakan metode Rule Based
                    dengan menjumlahkan seluruh skor dari parameter
                    kesehatan pasien.

                </small>

                <table class="table table-sm table-bordered mt-3">

                    <tbody>

                        <tr>

                            <td>Umur ≥ 45 Tahun</td>

                            <td width="80" class="text-center">+1</td>

                        </tr>

                        <tr>

                            <td>BMI ≥ 25</td>

                            <td class="text-center">+1</td>

                        </tr>

                        <tr>

                            <td>Gula Darah 140 - 199</td>

                            <td class="text-center">+1</td>

                        </tr>

                        <tr>

                            <td>Gula Darah ≥ 200</td>

                            <td class="text-center">+2</td>

                        </tr>

                        <tr>

                            <td>Kolesterol ≥ 240</td>

                            <td class="text-center">+1</td>

                        </tr>

                        <tr>

                            <td>Riwayat Penyakit</td>

                            <td class="text-center">+1</td>

                        </tr>

                        <tr>

                            <td>Kebiasaan Merokok</td>

                            <td class="text-center">+1</td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- ==========================================
FOOTER
========================================== -->

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
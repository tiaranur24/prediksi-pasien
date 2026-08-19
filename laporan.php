<?php
session_start();
include "koneksi.php";

$file = __DIR__ . '/fpdf/fpdf.php';

if (!file_exists($file)) {
    die("File tidak ditemukan: " . $file);
}

require_once $file;

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}
// Penyakit yang sedang dipilih
$penyakit = $_GET['penyakit'] ?? 'diabetes';

// ==========================================
// PENGATURAN PENYAKIT
// ==========================================
$penyakit = $_GET['penyakit'] ?? 'diabetes';

$fieldHasil = [
    'diabetes'   => 'hasil_diabetes',
    'hipertensi' => 'hasil_hipertensi',
    'kolesterol' => 'hasil_kolesterol',
    'obesitas'   => 'hasil_obesitas'
];

$fieldNilai = [
    'diabetes'   => 'gula_darah',
    'hipertensi' => 'tekanan_darah',
    'kolesterol' => 'kolesterol',
    'obesitas'   => 'bmi'
];

$field = $fieldHasil[$penyakit] ?? 'hasil_diabetes';
$nilaiField = $fieldNilai[$penyakit] ?? 'gula_darah';

// ==========================================
// FILTER LAPORAN
// ==========================================
$tanggal  = $_GET['tanggal'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$pasienId = $_GET['pasien_id'] ?? '';

$whereParts = [];

// filter tanggal
if (!empty($tanggal)) {
    $whereParts[] = "DATE(tanggal_input) = '$tanggal'";
}

// filter kategori
if (!empty($kategori)) {
    $kategoriSafe = mysqli_real_escape_string($conn, $kategori);

    if ($penyakit == 'diabetes') {
        $field = 'hasil_diabetes';
    } elseif ($penyakit == 'hipertensi') {
        $field = 'hasil_hipertensi';
    } elseif ($penyakit == 'kolesterol') {
        $field = 'hasil_kolesterol';
    } elseif ($penyakit == 'obesitas') {
        $field = 'hasil_obesitas';
    } else {
        $field = 'hasil_diabetes';
    }

    $whereParts[] = "$field = '$kategoriSafe'";
}

// gabungkan array menjadi SQL
$whereSQL = '';

if (!empty($whereParts)) {
    $whereSQL = 'WHERE ' . implode(' AND ', $whereParts);
}

// query
$query = "SELECT * FROM pasien $whereSQL ORDER BY id DESC";

$data = mysqli_query($conn, $query);

// ==========================================
// EXPORT LAPORAN
// ==========================================
if (isset($_GET['export'])) {

    $format = $_GET['format'] ?? 'excel';
    $namaPenyakit = ucfirst($penyakit);

    // ======================================
// FILTER DATA EXPORT
// ======================================

$where = "WHERE 1=1";

if ($tanggal !== '') {
    $tanggal = mysqli_real_escape_string($conn, $tanggal);
    $where .= " AND DATE(tanggal_input) = '$tanggal'";
}

if ($kategori !== '') {

    // Tentukan kolom hasil berdasarkan penyakit
    if ($penyakit === 'diabetes') {
        $fieldHasilExport = 'hasil_diabetes';
    } elseif ($penyakit === 'hipertensi') {
        $fieldHasilExport = 'hasil_hipertensi';
    } elseif ($penyakit === 'kolesterol') {
        $fieldHasilExport = 'hasil_kolesterol';
    } elseif ($penyakit === 'obesitas') {
        $fieldHasilExport = 'hasil_obesitas';
    } else {
        $fieldHasilExport = 'hasil_prediksi';
    }

    $kategori = mysqli_real_escape_string($conn, $kategori);

    $where .= " AND `$fieldHasilExport` = '$kategori'";
}

if ($pasienId !== '') {
    $pasienId = intval($pasienId);
    $where .= " AND id = $pasienId";
}


$dataExport = mysqli_query(
    $conn,
    "SELECT * FROM pasien $where ORDER BY id DESC"
);
    // ======================================
    // EXPORT EXCEL
    // ======================================
    if ($format === 'excel') {

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename=Laporan_' . $penyakit . '.xls');

        echo "<table border='1'>";
        echo "<tr><th colspan='7'>LAPORAN PREDIKSI " . strtoupper($namaPenyakit) . "</th></tr>";
        echo "<tr><td colspan='7'>" . htmlspecialchars($judulPeriode) . "</td></tr>";
        echo "<tr><th>No</th><th>Nama</th><th>Umur</th><th>Nilai</th><th>Hasil Prediksi</th><th>Keterangan</th><th>Tanggal Input</th></tr>";

        $noExport = 1;
        while ($row = mysqli_fetch_assoc($dataExport)) {
            $nilai = $row[$nilaiField];
            $hasil = $row[$fieldHasil];

            if ($hasil === 'Risiko Tinggi') {
                $keterangan = 'Pasien memiliki risiko tinggi.';
            } elseif ($hasil === 'Risiko Sedang') {
                $keterangan = 'Beberapa parameter berada di atas batas normal.';
            } elseif ($hasil === 'Risiko Rendah') {
                $keterangan = 'Kondisi masih dalam batas normal.';
            } else {
                $keterangan = '-';
            }

            echo '<tr>';
            echo '<td>' . $noExport++ . '</td>';
            echo '<td>' . htmlspecialchars($row['nama']) . '</td>';
            echo '<td>' . $row['umur'] . '</td>';
            echo '<td>' . $nilai . '</td>';
            echo '<td>' . $hasil . '</td>';
            echo '<td>' . $keterangan . '</td>';
            echo '<td>' . date('d-m-Y H:i', strtotime($row['tanggal_input'])) . '</td>';
            echo '</tr>';
        }

        echo '</table>';
        exit;
    }

    // ======================================
    // EXPORT PDF
    // ======================================
    if ($format === 'pdf') {
// Judul periode untuk PDF
$judulPeriode = 'Tanggal: ' . ($tanggal !== '' ? $tanggal : 'Semua Tanggal');

if ($kategori !== '') {
    $judulPeriode .= ' | Kategori: ' . $kategori;
}

if ($pasienId !== '') {
    $namaPasienQuery = mysqli_query(
        $conn,
        "SELECT nama FROM pasien WHERE id = " . intval($pasienId)
    );

    if ($p = mysqli_fetch_assoc($namaPasienQuery)) {
        $judulPeriode .= ' | Pasien: ' . $p['nama'];
    }
}
// Tentukan kolom nilai dan hasil berdasarkan penyakit
if ($penyakit === 'diabetes') {

    $nilaiField = 'gula_darah';
    $fieldHasil = 'hasil_diabetes';

} elseif ($penyakit === 'hipertensi') {

    $nilaiField = 'tekanan_darah';
    $fieldHasil = 'hasil_hipertensi';

} elseif ($penyakit === 'kolesterol') {

    $nilaiField = 'kolesterol';
    $fieldHasil = 'hasil_kolesterol';

} elseif ($penyakit === 'obesitas') {

    $nilaiField = 'bmi';
    $fieldHasil = 'hasil_obesitas';

} else {

    $nilaiField = 'gula_darah';
    $fieldHasil = 'hasil_diabetes';
}
        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'LAPORAN PREDIKSI ' . strtoupper($namaPenyakit), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 8, $judulPeriode, 0, 1, 'C');
        $pdf->Ln(5);

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(10, 8, 'No', 1);
        $pdf->Cell(45, 8, 'Nama', 1);
        $pdf->Cell(20, 8, 'Umur', 1);
        $pdf->Cell(30, 8, 'Nilai', 1);
        $pdf->Cell(40, 8, 'Hasil Prediksi', 1);
        $pdf->Cell(75, 8, 'Keterangan', 1);
        $pdf->Cell(35, 8, 'Tanggal Input', 1);
        $pdf->Ln();

        $pdf->SetFont('Arial', '', 8);
        $noExport = 1;

        while ($row = mysqli_fetch_assoc($dataExport)) {
            $nilai = $row[$nilaiField];
            $hasil = $row[$fieldHasil];

            if ($hasil === 'Risiko Tinggi') {
                $keterangan = 'Pasien memiliki risiko tinggi.';
            } elseif ($hasil === 'Risiko Sedang') {
                $keterangan = 'Beberapa parameter berada di atas batas normal.';
            } elseif ($hasil === 'Risiko Rendah') {
                $keterangan = 'Kondisi masih dalam batas normal.';
            } else {
                $keterangan = '-';
            }

            $pdf->Cell(10, 8, $noExport++, 1);
            $pdf->Cell(45, 8, substr($row['nama'], 0, 25), 1);
            $pdf->Cell(20, 8, $row['umur'], 1);
            $pdf->Cell(30, 8, $nilai, 1);
            $pdf->Cell(40, 8, $hasil, 1);
            $pdf->Cell(75, 8, substr($keterangan, 0, 50), 1);
            $pdf->Cell(35, 8, date('d-m-Y H:i', strtotime($row['tanggal_input'])), 1);
            $pdf->Ln();
        }

        $pdf->Output('I', 'Laporan_' . $penyakit . '.pdf');
        exit;
    }
}
?>
<?php

// =======================
// STATISTIK
// =======================

$total = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS jumlah
FROM pasien
"));

switch($penyakit){

    case "diabetes":
        $fieldStat = "hasil_diabetes";
        break;

    case "hipertensi":
        $fieldStat = "hasil_hipertensi";
        break;

    case "kolesterol":
        $fieldStat = "hasil_kolesterol";
        break;

    default:
        $fieldStat = "hasil_obesitas";
}

$rendah = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS jumlah
FROM pasien
WHERE $fieldStat='Risiko Rendah'
"));

$sedang = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS jumlah
FROM pasien
WHERE $fieldStat='Risiko Sedang'
"));

$tinggi = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS jumlah
FROM pasien
WHERE $fieldStat='Risiko Tinggi'
"));

// =======================
// DATA PASIEN
// =======================
$where = "WHERE 1=1";
$data = mysqli_query($conn, "
SELECT *
FROM pasien
$where 
ORDER BY id DESC
");

$no = 1;
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Laporan Hasil Prediksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* ================= SIDEBAR ================= */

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

.main-content{
    margin-left:200px;
    padding:20px;
}

body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.stat-card{
    color:white;
    padding:20px;
    border-radius:15px;
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.bg-blue{
    background:#0d6efd;
}

.bg-green{
    background:#198754;
}

.bg-yellow{
    background:#ffc107;
    color:black;
}

.bg-red{
    background:#dc3545;
}

.table th{
    text-align:center;
    vertical-align:middle;
}

.table td{
    vertical-align:middle;
}

.badge{
    font-size:14px;
    padding:8px 12px;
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

    <a href="dashboard.php">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <a href="pasien.php">
        <i class="bi bi-people-fill"></i>
        Data Pasien
    </a>

    <a href="prediksi.php">
        <i class="bi bi-heart-pulse-fill"></i>
        Prediksi
    </a>

    <a href="laporan.php" class="active">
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

<div class="card">

<div class="card-body">

<h2 class="text-center text-primary">

<i class="bi bi-file-earmark-medical-fill"></i>

Laporan Hasil Prediksi Penyakit

</h2>

<p class="text-center text-muted">

Metode Rule Based

</p>
<!-- Tombol -->

<div class="d-flex justify-content-between mb-4">

<div>

</div>

<div>

<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalExport">
    ⬇ Export Laporan
</button>
<!-- MODAL EXPORT LAPORAN -->
<div class="modal fade" id="modalExport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    📄 Export Laporan
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <form method="GET">

                <div class="modal-body">

                    <!-- PENYAKIT -->
                    <input type="hidden"
                           name="penyakit"
                           value="<?= htmlspecialchars($penyakit); ?>">

                    <h6 class="fw-bold mb-3">
                        📊 Filter Laporan
                    </h6>

                    <!-- TANGGAL -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            📅 Tanggal
                        </label>

                        <input type="date"
                               name="tanggal"
                               class="form-control"
                               value="<?= htmlspecialchars($tanggal); ?>">
                    </div>

                    <!-- KATEGORI -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            📊 Kategori Risiko
                        </label>

                        <select name="kategori" class="form-select">

                            <option value="">
                                Semua Kategori
                            </option>

                            <option value="Risiko Rendah"
                                <?= $kategori === 'Risiko Rendah' ? 'selected' : ''; ?>>
                                🟢 Risiko Rendah
                            </option>

                            <option value="Risiko Sedang"
                                <?= $kategori === 'Risiko Sedang' ? 'selected' : ''; ?>>
                                🟡 Risiko Sedang
                            </option>

                            <option value="Risiko Tinggi"
                                <?= $kategori === 'Risiko Tinggi' ? 'selected' : ''; ?>>
                                🔴 Risiko Tinggi
                            </option>

                        </select>
                    </div>

                    <!-- PASIEN -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            👤 Pasien
                        </label>

                        <select name="pasien_id" class="form-select">

                            <option value="">
                                Semua Pasien
                            </option>

                            <?php
                            $pasienFilter = mysqli_query(
                                $conn,
                                "SELECT id, nama FROM pasien ORDER BY nama ASC"
                            );

                            while ($p = mysqli_fetch_assoc($pasienFilter)) {
                            ?>

                                <option value="<?= $p['id']; ?>"
                                    <?= (string)$pasienId === (string)$p['id'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($p['nama']); ?>
                                </option>

                            <?php } ?>

                        </select>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <!-- PDF -->
                    <button type="submit"
                            name="export"
                            value="1"
                            class="btn btn-danger"
                            onclick="this.form.format.value='pdf';">
                        📄 PDF
                    </button>

                    <!-- EXCEL -->
                    <button type="submit"
                            name="export"
                            value="1"
                            class="btn btn-success"
                            onclick="this.form.format.value='excel';">
                        📊 Excel
                    </button>

                    <input type="hidden"
                           name="format"
                           value="pdf">

                </div>

            </form>

        </div>
    </div>
</div>
</div>

</div>

<!-- PILIH JENIS PENYAKIT -->

<div class="row mb-4">

<div class="col-md-3">

<a href="?penyakit=diabetes"

class="btn <?= ($penyakit=="diabetes") ? "btn-danger" : "btn-outline-danger"; ?> w-100">

🩸<br>

Diabetes

</a>

</div>

<div class="col-md-3">

<a href="?penyakit=hipertensi"

class="btn <?= ($penyakit=="hipertensi") ? "btn-primary" : "btn-outline-primary"; ?> w-100">

❤️<br>

Hipertensi

</a>

</div>

<div class="col-md-3">

<a href="?penyakit=kolesterol"

class="btn <?= ($penyakit=="kolesterol") ? "btn-warning" : "btn-outline-warning"; ?> w-100">

🫀<br>

Kolesterol

</a>

</div>

<div class="col-md-3">

<a href="?penyakit=obesitas"

class="btn <?= ($penyakit=="obesitas") ? "btn-success" : "btn-outline-success"; ?> w-100">

⚖️<br>

Obesitas

</a>

</div>

</div>

<!-- CARD STATISTIK -->

<div class="row mb-4">

<div class="col-md-3">

<div class="stat-card bg-blue">

<h6>Total Pasien</h6>

<h2><?= $total['jumlah']; ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-green">

<h6>Risiko Rendah</h6>

<h2><?= $rendah['jumlah']; ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-yellow">

<h6>Risiko Sedang</h6>

<h2><?= $sedang['jumlah']; ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="stat-card bg-red">

<h6>Risiko Tinggi</h6>

<h2><?= $tinggi['jumlah']; ?></h2>

</div>

</div>

</div>

<!-- JUDUL LAPORAN -->

<h4 class="text-primary mb-3">

<?php

if($penyakit=="diabetes"){

echo "Laporan Prediksi Diabetes";

}elseif($penyakit=="hipertensi"){

echo "Laporan Prediksi Hipertensi";

}elseif($penyakit=="kolesterol"){

echo "Laporan Prediksi Kolesterol";

}else{

echo "Laporan Prediksi Obesitas";

}

?>

</h4>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Nama</th>

<th>Umur</th>
<?php

// Kolom sesuai penyakit
if($penyakit=="diabetes"){
    echo "<th>Gula Darah</th>";
}elseif($penyakit=="hipertensi"){
    echo "<th>Tekanan Darah</th>";
}elseif($penyakit=="kolesterol"){
    echo "<th>Kolesterol</th>";
}else{
    echo "<th>BMI</th>";
}

?>

<th>Hasil Prediksi</th>
<th>Keterangan</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['umur']; ?></td>

<?php

// Menampilkan nilai sesuai penyakit
if($penyakit=="diabetes"){

    echo "<td>".$row['gula_darah']."</td>";

}elseif($penyakit=="hipertensi"){

    echo "<td>".$row['tekanan_darah']."</td>";

}
elseif($penyakit=="kolesterol"){

    echo "<td>".$row['kolesterol']."</td>";

}
else{
    echo "<td>".number_format($row['bmi'],2)."</td>";
}
if ($penyakit == "diabetes") {
    $hasil = $row['hasil_diabetes'];
} elseif ($penyakit == "hipertensi") {
    $hasil = $row['hasil_hipertensi'];
} elseif ($penyakit == "kolesterol") {
    $hasil = $row['hasil_kolesterol'];
} else {
    $hasil = $row['hasil_obesitas'];
}
?>

<td class="text-center">

<?php

$ket = [];
$normal = [];

// Umur
if($row['umur'] >= 45){
    $ket[] = "Umur ≥45";
}else{
    $normal[] = "Umur <45";
}

// BMI
if($row['bmi'] >= 25){
    $ket[] = "BMI ≥25";
}else{
    $normal[] = "BMI Normal";
}

// Nilai sesuai penyakit
if($penyakit=="diabetes"){

    if($row['gula_darah'] >= 200){
        $ket[] = "Gula Darah ≥200";
    }elseif($row['gula_darah'] >= 140){
        $ket[] = "Gula Darah 140-199";
    }else{
        $normal[] = "Gula Darah Normal";
    }

}elseif($penyakit=="hipertensi"){

    if($row['tekanan_darah'] >= 160){
        $ket[] = "Tekanan Darah ≥160";
    }elseif($row['tekanan_darah'] >= 140){
        $ket[] = "Tekanan Darah 140-159";
    }else{
        $normal[] = "Tekanan Darah Normal";
    }

}elseif($penyakit=="kolesterol"){

    if($row['kolesterol'] >= 240){
        $ket[] = "Kolesterol ≥240";
    }else{
        $normal[] = "Kolesterol Normal";
    }

}else{

    if($row['bmi'] >= 30){
        $ket[] = "BMI ≥30";
    }elseif($row['bmi'] >= 25){
        $ket[] = "BMI 25-29.9";
    }else{
        $normal[] = "BMI Normal";
    }

}

// Riwayat Penyakit
if(trim(strtolower($row['riwayat_penyakit'])) != "tidak ada"){
    $ket[] = "Riwayat Penyakit";
}else{
    $normal[] = "Tidak Ada Riwayat Penyakit";
}

// Merokok
if($row['kebiasaan_merokok']=="Ya"){
    $ket[] = "Merokok";
}else{
    $normal[] = "Tidak Merokok";
}

// Tampilkan hasil
if($hasil=="Risiko Rendah"){

    echo "Risiko rendah karena " . implode(", ", $normal);

}elseif($hasil=="Risiko Sedang"){

    echo "Risiko sedang karena " . implode(", ", $ket);

}elseif($hasil=="Risiko Tinggi"){

    echo "Risiko tinggi karena " . implode(", ", $ket);

}else{

    echo "-";

}

?>

</td>

<td>

<?php

if($hasil=="Risiko Tinggi"){

echo "Pasien memiliki risiko tinggi karena nilai pemeriksaan berada di atas batas normal.";

}elseif($hasil=="Risiko Sedang"){

echo "Beberapa parameter kesehatan berada di atas batas normal.";

}elseif($hasil=="Risiko Rendah"){

echo "Semua parameter kesehatan masih dalam batas normal.";

}else{

echo "-";

}

?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<hr>

<div class="row mt-4">

<div class="col-md-6">

<h5>Ringkasan Laporan</h5>

<table class="table table-bordered">

<tr>
<td>Total Pasien</td>
<td><b><?= $total['jumlah']; ?></b></td>
</tr>

<tr>
<td>Risiko Rendah</td>
<td><span class="badge bg-success"><?= $rendah['jumlah']; ?></span></td>
</tr>

<tr>
<td>Risiko Sedang</td>
<td><span class="badge bg-warning text-dark"><?= $sedang['jumlah']; ?></span></td>
</tr>

<tr>
<td>Risiko Tinggi</td>
<td><span class="badge bg-danger"><?= $tinggi['jumlah']; ?></span></td>
</tr>

</table>

</div>

<div class="col-md-6 text-end">

<p class="text-muted">

Dicetak pada :
<b><?= date('d-m-Y'); ?></b>

</p>

<br><br>

<p>_________________________<br>

<b>Administrator</b>

</p>

</div>

</div>

</div>

</div>

</div>
</div>
</div>
<script>

document
    .getElementById('jenisExport')
    .addEventListener('change', function () {

        // Sembunyikan semua pilihan
        document
            .querySelectorAll('.export-option')
            .forEach(function (element) {

                element.style.display = 'none';

            });


        // HARIAN
        if (this.value === 'harian') {

            document
                .getElementById('formHarian')
                .style.display = 'block';

        }


        // BULANAN
        else if (this.value === 'bulanan') {

            document
                .getElementById('formBulanan')
                .style.display = 'block';

        }


        // TAHUNAN
        else if (this.value === 'tahunan') {

            document
                .getElementById('formTahunan')
                .style.display = 'block';

        }


        // PER PASIEN
        else if (this.value === 'pasien') {

            document
                .getElementById('formPasien')
                .style.display = 'block';

        }


        // PER KATEGORI
        else if (this.value === 'kategori') {

            document
                .getElementById('formKategori')
                .style.display = 'block';

        }

    });

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
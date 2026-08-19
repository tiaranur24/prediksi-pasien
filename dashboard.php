<?php
session_start();
include "koneksi.php";
// Total pasien
$total = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS jumlah
FROM pasien
"));
// ================= PILIH PENYAKIT =================

$penyakit = $_GET['penyakit'] ?? 'hipertensi';

switch($penyakit){
    case 'diabetes':
        $field = 'hasil_diabetes';
        break;

    case 'kolesterol':
        $field = 'hasil_kolesterol';
        break;

    case 'obesitas':
        $field = 'hasil_obesitas';
        break;

    default:
        $field = 'hasil_hipertensi';
        $penyakit='hipertensi';
}

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Total Pasien
$rendah = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM pasien
WHERE $field='Risiko Rendah'
"));

$sedang = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM pasien
WHERE $field='Risiko Sedang'
"));

$tinggi = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM pasien
WHERE $field='Risiko Tinggi'
"));

?>

<!DOCTYPE html>
<html lang="id">

<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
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
    border-bottom:1px solid rgba(255, 255, 255, .2);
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
    padding:15px;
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

/* RESPONSIVE */

@media(max-width:768px){

.sidebar{

width:100%;
height:auto;
position:relative;

}

.main-content{

margin-left:0;

}

}

body{
    background:#f4f6f9;
}

.logo{
    width:120px;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.card h1{
    font-weight:bold;
}
.dark{
    background:#1b1b1b;
    color:white;
}

.dark .card{
    background:#2d2d2d;
    color:white;
}

.dark .card-header{
    background:#111 !important;
    color:white;
}

.dark .btn-warning{
    color:black;
}

</style>

</head>

<body>

<body>

<!-- SIDEBAR -->


<div class="sidebar" id="sidebar">

<button class="tombol-panah" onclick="toggleSidebar()">
    ❮
</button>

<div class="logo">

<img src="assets/img/logo.png" width="80">

<h6>PredictiveAnalytics</h6>

</div>

<a href="dashboard.php" class="active">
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

<a href="laporan.php">
<i class="bi bi-file-earmark-text-fill"></i>
Laporan
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<div class="main-content">

<div class="container-fluid">

<!-- LOGO -->

<div class="container mt-4">

<div class="card shadow mb-4">

<div class="card-body">

<div class="row align-items-center">

<div class="col-md-2 text-center">

<img src="assets/img/logo.png" width="90">

</div>

<div class="col-md-8">

<h2 class="fw-bold text-primary">
Sistem Predictive Analytics
</h2>

<h5 class="text-secondary">
Deteksi Dini Penyakit Berbasis Web Menggunakan Metode Rule Based
</h5>

<p class="text-muted mb-0">
Selamat Datang <b>Admin👋</b>
</p>

</div>

<div class="col-md-2 text-end">

<button class="btn btn-dark mb-2" onclick="darkMode()">
<i class="bi bi-moon-stars-fill"></i>
Mode Gelap
</button>

<h5 id="tanggal"></h5>

<h3 id="jam" class="text-primary fw-bold"></h3>

</div>
</div>

</div>

</div>

<!-- STATISTIK -->

<div class="row">

<div class="col-md-3">

<div class="card bg-primary text-white shadow">

<div class="card-body text-center">

<h5>Total Pasien</h5>

<h1><?= $total['jumlah']; ?></h1>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-success text-white shadow">

<div class="card-body text-center">

<h5>Risiko Rendah</h5>

<h1><?= $rendah['jumlah']; ?></h1>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-warning shadow">

<div class="card-body text-center">

<h5>Risiko Sedang</h5>

<h1><?= $sedang['jumlah']; ?></h1>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-danger text-white shadow">

<div class="card-body text-center">

<h5>Risiko Tinggi</h5>

<h1><?= $tinggi['jumlah']; ?></h1>

</div>

</div>

</div>

</div>

<!-- GRAFIK -->

<div class="card shadow mt-4">

<div class="card-header bg-dark text-white">

<div class="d-flex justify-content-between align-items-center">

<h5>
Grafik Prediksi <?= ucfirst($penyakit); ?>
</h5>

<form method="GET">

<select
name="penyakit"
class="form-select"
style="width:220px"
onchange="this.form.submit()">

<option value="hipertensi"
<?= $penyakit=='hipertensi'?'selected':'' ?>>
Hipertensi
</option>

<option value="diabetes"
<?= $penyakit=='diabetes'?'selected':'' ?>>
Diabetes
</option>

<option value="kolesterol"
<?= $penyakit=='kolesterol'?'selected':'' ?>>
Kolesterol
</option>

<option value="obesitas"
<?= $penyakit=='obesitas'?'selected':'' ?>>
Obesitas
</option>

</select>

</form>

</div>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6">
    <h5 class="text-center">Grafik Batang</h5>
    <canvas id="grafik" height="220"></canvas>
</div>

<div class="col-md-6">
    <h5 class="text-center">Grafik Pie Chart</h5>
    <canvas id="pieChart" height="220"></canvas>
</div>
</div>

</div>
</div>

<script>

// ==================== GRAFIK BATANG ====================

const ctx = document.getElementById('grafik').getContext('2d');

const gradientHijau = ctx.createLinearGradient(0,0,0,400);
gradientHijau.addColorStop(0,"#4CAF50");
gradientHijau.addColorStop(1,"#2ECC71");

const gradientKuning = ctx.createLinearGradient(0,0,0,400);
gradientKuning.addColorStop(0,"#FFD54F");
gradientKuning.addColorStop(1,"#F39C12");

const gradientMerah = ctx.createLinearGradient(0,0,0,400);
gradientMerah.addColorStop(0,"#FF6B6B");
gradientMerah.addColorStop(1,"#E53935");

new Chart(ctx,{
    type:'bar',

    data:{
        labels:[
            'Risiko Rendah',
            'Risiko Sedang',
            'Risiko Tinggi'
        ],

        datasets:[{
            label:'Jumlah Pasien',

            data:[
                <?= $rendah['jumlah']; ?>,
                <?= $sedang['jumlah']; ?>,
                <?= $tinggi['jumlah']; ?>
            ],

            backgroundColor:[
                gradientHijau,
                gradientKuning,
                gradientMerah
            ],

            borderRadius:10,
            borderSkipped:false
        }]
    },

    plugins:[ChartDataLabels],

    options:{
        responsive:true,

        plugins:{
            legend:{
                display:true
            },

            datalabels:{
                color:"#000",
                anchor:'end',
                align:'top',
                font:{
                    weight:'bold',
                    size:18
                }
            }
        },

        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});

// ==================== PIE CHART ====================

const pie=document.getElementById("pieChart");

new Chart(pie,{

type:'pie',

data:{

labels:[
'Risiko Rendah',
'Risiko Sedang',
'Risiko Tinggi'
],

datasets:[{

data:[
<?= $rendah['jumlah']; ?>,
<?= $sedang['jumlah']; ?>,
<?= $tinggi['jumlah']; ?>
],

backgroundColor:[
"#3CB44B",
"#F4B400",
"#EA4335"
],

borderColor:"#fff",

borderWidth:2

}]

},

plugins:[ChartDataLabels],

options:{

plugins:{

legend:{
position:'right'
},

datalabels:{

color:"#fff",

formatter:(value,context)=>{

let total=context.chart.data.datasets[0].data.reduce((a,b)=>a+b);

let persen=(value/total*100).toFixed(1);

return persen+"%";

},

font:{
weight:'bold',
size:18
}

}

}

}

});

</script>

<script>

function tampilWaktu(){

    const sekarang = new Date();

    const hari = [
        "Minggu",
        "Senin",
        "Selasa",
        "Rabu",
        "Kamis",
        "Jumat",
        "Sabtu"
    ];

    const bulan = [
        "Januari",
        "Februari",
        "Maret",
        "April",
        "Mei",
        "Juni",
        "Juli",
        "Agustus",
        "September",
        "Oktober",
        "November",
        "Desember"
    ];

    let h = sekarang.getHours().toString().padStart(2,'0');
    let m = sekarang.getMinutes().toString().padStart(2,'0');
    let s = sekarang.getSeconds().toString().padStart(2,'0');

    document.getElementById("jam").innerHTML =
    h + ":" + m + ":" + s;

    document.getElementById("tanggal").innerHTML =
    hari[sekarang.getDay()] + ", " +
    sekarang.getDate() + " " +
    bulan[sekarang.getMonth()] + " " +
    sekarang.getFullYear();

}

setInterval(tampilWaktu,1000);

tampilWaktu();

</script>
<!-- EXPORT -->

<div class="text-center mt-4 mb-4">

    <a href="laporan.php" class="btn btn-danger me-2">
        <i class="bi bi-file-earmark-pdf-fill"></i>
        Export PDF
    </a>

    <a href="laporan.php?excel=1" class="btn btn-success">
        <i class="bi bi-file-earmark-excel-fill"></i>
        Export Excel
    </a>

</div>

<script>

function darkMode(){

document.body.classList.toggle("dark");

}

</script>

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
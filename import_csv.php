<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "koneksi.php";

if(isset($_POST['import'])){
echo "POST diterima <br>";
    $file = $_FILES['file_csv']['tmp_name'];

}

    if(($handle = fopen($file,"r")) !== FALSE){
        echo "File berhasil dibuka <br>";
$berhasil = 0;
$duplikat = 0;
$gagal = 0;
$total = 0;
    }
        // Lewati header
        fgetcsv($handle,1000,";");

        while(($data = fgetcsv($handle,1000,";")) !== FALSE){
 $total++;
            if(count($data) < 10){
                $gagal++;
                continue;
            }

            $nama = mysqli_real_escape_string($conn, trim($data[0]));
            $umur = (int)$data[1];

            // =========================
            // Jenis Kelamin
            // =========================

            $jk = strtolower(trim($data[2]));

if($jk == "laki-laki"){
    $jk = "Laki-laki";
}else{
    $jk = "Perempuan";
}

            $bb = (float)$data[3];
            $tb = (float)$data[4];

            $td = trim($data[5]);

            $gula = (float)$data[6];

            $kolesterol = (int)$data[7];

            // =========================
            // Riwayat Penyakit
            // =========================

            $riwayat = strtolower(trim($data[8]));

            switch($riwayat){

                case "diabetes":
                    $riwayat = "Diabetes";
                    break;

                case "hipertensi":
                    $riwayat = "Hipertensi";
                    break;

                case "kolesterol":
                    $riwayat = "Kolesterol";
                    break;

                case "obesitas":
                    $riwayat = "Obesitas";
                    break;

                default:
                    $riwayat = "Tidak ada";
            }

            // =========================
            // Merokok
            // =========================

            $merokok = strtolower(trim($data[9]));

            if($merokok=="iya" || $merokok=="ya"){
                $merokok = "Ya";
            }else{
                $merokok = "Tidak";
            }

            // =========================
            // BMI
            // =========================

            $tinggiMeter = $tb/100;

            if($tinggiMeter>0){
                $bmi = $bb/($tinggiMeter*$tinggiMeter);
            }else{
                $bmi = 0;
            }

            // =========================
            // Hitung Skor
            // =========================

            $skor = 0;

            if($umur >= 45)
                $skor++;

            if($bmi >= 25)
                $skor++;

            if($gula >= 200)
                $skor +=2;
            elseif($gula >=140)
                $skor++;

            if($kolesterol >=240)
                $skor++;

            if($riwayat != "Tidak ada")
                $skor++;

            if($merokok=="Ya")
                $skor++;

            // =========================
            // Hasil Prediksi
            // =========================

            if($skor<=2){
                $hasil="Risiko Rendah";
            }elseif($skor<=4){
                $hasil="Risiko Sedang";
            }else{
                $hasil="Risiko Tinggi";
            }
// =========================
// CEK DATA DUPLIKAT
// =========================

$cek = mysqli_query($conn,"
SELECT id
FROM pasien
WHERE
LOWER(TRIM(nama)) = LOWER(TRIM('$nama'))
AND umur = '$umur'
AND berat_badan = '$bb'
AND tinggi_badan = '$tb'
");

if(mysqli_num_rows($cek) > 0){
    $duplikat++;
    continue;
}
$jk = trim($jk);

if (strtolower($jk) == 'laki-laki' || strtolower($jk) == 'laki - laki') {
    $jk = 'laki - laki';
} elseif (strtolower($jk) == 'perempuan') {
    $jk = 'perempuan';
}

// Jika data sudah ada, lewati
            $sql = "INSERT INTO pasien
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
            )";

      if(mysqli_query($conn,$sql)){
    $berhasil++;
}else{
    $gagal++;
}
        }

       fclose($handle);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Import CSV</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Hasil Import Data Pasien</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="45%">Total Data CSV</th>
                    <td><?= $total ?> Data</td>
                </tr>

                <tr>
                    <th>Berhasil Ditambahkan</th>
                    <td class="text-success fw-bold"><?= $berhasil ?> Data</td>
                </tr>

                <tr>
                    <th>Data Duplikat</th>
                    <td class="text-warning fw-bold"><?= $duplikat ?> Data</td>
                </tr>

                <tr>
                    <th>Data Gagal</th>
                    <td class="text-danger fw-bold"><?= $gagal ?> Data</td>
                </tr>

            </table>

            <a href="pasien.php" class="btn btn-primary">
                ← Kembali ke Data Pasien
            </a>

        </div>

    </div>

</div>

</body>
</html>

<?php
exit;
<?php

function hitungPrediksi($umur, $bmi, $tekanan, $gula, $kolesterol, $riwayat, $merokok){

    $score = 0;

    if($umur >= 45) $score += 1;

    if($bmi >= 25) $score += 1;

    if($gula >= 200){
        $score += 2;
    }elseif($gula >= 140){
        $score += 1;
    }

    if($tekanan >= 160){
        $score += 2;
    }elseif($tekanan >= 140){
        $score += 1;
    }

    if($kolesterol >= 240){
        $score += 2;
    }elseif($kolesterol >= 200){
        $score += 1;
    }

    if(strtolower($riwayat) != "tidak ada"){
        $score += 1;
    }

    if($merokok == "Ya"){
        $score += 1;
    }

    if($score <= 2){
        $hasil = "Risiko Rendah";
    }elseif($score <= 4){
        $hasil = "Risiko Sedang";
    }else{
        $hasil = "Risiko Tinggi";
    }

    return [
        'score' => $score,
        'hasil' => $hasil
    ];
}
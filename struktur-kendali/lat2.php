<?php

    $nama = 'Ilham';
    $nilai = 75;
    
    // jika $nilai >= 60 = lulus
    // jika $nilai <60 = tidak lulus
    $keterangan = ($nilai >= 60) ? 'Lulus' : 'Tidak lulus';

    // if-else
    if ($nilai > 60) {
        $keterangan = "Selamat $nama Anda Lulus";
    } else {
        $keterangan = "Maaf $nama, Anda Tidak Lulus";
    }

    echo "Nama siswa: $nama";
    echo "<br>Nilai: $nilai";
    echo "<br>Keterangan: $keterangan";
    
?>
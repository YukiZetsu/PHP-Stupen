<?php
    $nama = "Ilham";
    $nilai = 90 ;

    // ifelse multikondisi
    if ($nilai >= 85 && $nilai <= 100) {
        $grade = "A";
    } else if ($nilai >= 75 && $nilai < 85) {
        $grade = "B";
    } else if ($nilai >= 60 && $nilai < 75) {
        $grade = "C";
    } else if ($nilai >= 30 && $nilai < 60) {
        $grade = "D";
    } else if ($nilai >= 0 && $nilai < 30) {
        $grade = "E";
    } else {
        $grade = "Tidak Valid";
    }

    // Switch case untuk predikat
    switch ($grade) {
        case 'A':
            $predikat = 'Memuaskan';
            break;
        case 'B':
            $predikat = 'Bagus';
            break;
        case 'C':
            $predikat = 'Cukup';
            break;
        case 'D':
            $predikat = 'Kurang';
            break; 
        case 'E':
            $predikat = 'Sangat Kurang';
            break;      
        default:
            $predikat = 'Tidak Ada';
    }

    // Menampilkan hasil
    echo "Nama siswa: $nama";
    echo "<br>Nilai: $nilai";
    echo "<br>Grade: $grade";
    echo "<br>Predikat: $predikat"; 
?>
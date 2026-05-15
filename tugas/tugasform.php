<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tugas Form Processing - Didik</title>
</head>
<body>
    <h2>Form Input Nilai Ujian</h2>
    <form method="POST" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Nilai Ujian:</label><br>
        <input type="number" name="nilai" required><br><br>

        <button type="submit" name="proses">Cek Hasil</button>
    </form>

    <hr>

    <?php
    if (isset($_POST['proses'])) {
        // Mengambil data dari form
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $nilai = $_POST['nilai'];

        // Struktur Kendali (Logic)
        if ($nilai >= 70) {
            $status = "LULUS";
            $warna = "green";
        } else {
            $status = "REMEDIAL";
            $warna = "red";
        }

        // Menampilkan Output
        echo "<h3>Hasil Kelulusan:</h3>";
        echo "Nama: $nama <br>";
        echo "Email: $email <br>";
        echo "Nilai: $nilai <br>";
        echo "Status: <b style='color:$warna'>$status</b>";
    }
    ?>
</body>
</html>
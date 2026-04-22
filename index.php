<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas Pemrograman PHP 1</title>
</head>
<body>
    <h2>Form Penilaian Ujian</h2>
    <form method="POST" action="">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Nilai Ujian:</label><br>
        <input type="number" name="nilai" required><br><br>

        <button type="submit" name="submit">Proses Nilai</button>
    </form>

    <hr>

    <?php
    if (isset($_POST['submit'])) {
        // Form Processing: Mengambil data dari input
        $nama = htmlspecialchars($_POST['nama']);
        $email = htmlspecialchars($_POST['email']);
        $nilai = $_POST['nilai'];

        // Struktur Kendali (Logic)
        if ($nilai >= 70) {
            $status = "LULUS";
            $warna = "green";
        } else {
            $status = "REMEDIAL";
            $warna = "red";
        }

        // Output ke Browser
        echo "<h3>Hasil Kelulusan:</h3>";
        echo "Nama: " . $nama . "<br>";
        echo "Email: " . $email . "<br>";
        echo "Nilai: " . $nilai . "<br>";
        echo "Status: <strong style='color: $warna;'>$status</strong>";
    }
    ?>
</body>
</html>
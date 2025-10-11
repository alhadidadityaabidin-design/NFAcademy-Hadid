<!DOCTYPE html>
<html>
<head>
    <title>Form Nilai Ujian</title>
</head>
<body>
    <h2>Form Input Nilai Ujian</h2>
    
    <form method="POST" action="">
        <p>
            Nama: <input type="text" name="nama" required>
        </p>
        <p>
            Email: <input type="email" name="email" required>
        </p>
        <p>
            Nilai Ujian: <input type="number" name="nilai" min="0" max="100" required>
        </p>
        <p>
            <input type="submit" name="submit" value="Submit">
        </p>
    </form>

    <?php
    if(isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $nilai = $_POST['nilai'];
        
        if($nilai > 70) {
            $status = "Lulus";
        } else {
            $status = "Remedial";
        }
        
        echo "<hr>";
        echo "<h3>Hasil Penilaian</h3>";
        echo "<p><b>Nama:</b> " . $nama . "</p>";
        echo "<p><b>Email:</b> " . $email . "</p>";
        echo "<p><b>Nilai Ujian:</b> " . $nilai . "</p>";
        echo "<p><b>Status:</b> " . $status . "</p>";
    }
    ?>

</body>
</html>
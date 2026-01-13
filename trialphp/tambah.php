<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Paket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Paket Perjalanan</h2>

<form method="post">
    Nama Paket:<br>
    <input type="text" name="nama_paket" required><br><br>

    Harga Paket:<br>
    <input type="number" name="harga_paket" required><br><br>

    Kuota:<br>
    <input type="number" name="kuota" required><br><br>

    Jadwal:<br>
    <input type="date" name="jadwal" required><br><br>

    <button type="submit" class="btn">Simpan</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = $_POST['nama_paket'];
    $harga  = $_POST['harga_paket'];
    $kuota  = $_POST['kuota'];
    $jadwal = $_POST['jadwal'];

    $query = "INSERT INTO perjalanan(nama_paket, harga_paket, kuota, jadwal)
              VALUES('$nama', '$harga', '$kuota', '$jadwal')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

</body>
</html>

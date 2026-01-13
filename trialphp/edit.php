<?php include "config.php"; ?>

<?php
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM perjalanan WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Paket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Paket Perjalanan</h2>

<form method="post">
    Nama Paket:<br>
    <input type="text" name="nama_paket" value="<?= $row['nama_paket'] ?>" required><br><br>

    Harga Paket:<br>
    <input type="number" name="harga_paket" value="<?= $row['harga_paket'] ?>" required><br><br>

    Kuota:<br>
    <input type="number" name="kuota" value="<?= $row['kuota'] ?>" required><br><br>

    Jadwal:<br>
    <input type="date" name="jadwal" value="<?= $row['jadwal'] ?>" required><br><br>

    <button type="submit" class="btn">Update</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = $_POST['nama_paket'];
    $harga  = $_POST['harga_paket'];
    $kuota  = $_POST['kuota'];
    $jadwal = $_POST['jadwal'];

    $query = "UPDATE perjalanan SET 
                nama_paket='$nama',
                harga_paket='$harga',
                kuota='$kuota',
                jadwal='$jadwal'
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

</body>
</html>

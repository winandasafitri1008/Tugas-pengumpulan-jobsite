<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Perjalanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Daftar Paket Perjalanan</h2>
<a href="tambah.php" class="btn">Tambah Paket</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Paket</th>
        <th>Harga Paket</th>
        <th>Kuota</th>
        <th>Jadwal</th>
        <th>Aksi</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM perjalanan");

    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nama_paket']}</td>
                <td>{$row['harga_paket']}</td>
                <td>{$row['kuota']}</td>
                <td>{$row['jadwal']}</td>
                <td>
                    <a href='edit.php?id={$row['id']}' class='btn-warning'>Edit</a>
                    <a href='hapus.php?id={$row['id']}' class='btn-danger' onclick='return confirm(\"Hapus data?\")'>Hapus</a>
                </td>
            </tr>";
    }
    ?>
</table>

<script src="script.js"></script>
</body>
</html>

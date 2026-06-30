<?php
include 'config/koneksi.php';

// Mengambil ID dari URL
$id = $_GET['id'];

// Mengambil data berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM tasks WHERE id='$id'");

// Mengubah hasil query menjadi array
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validasi.js"></script>
</head>
<body>

<div class="container">

    <h2>Edit Tugas</h2>

    <form action="update.php" method="POST" onsubmit="return validasiForm()">

        <!-- ID disembunyikan -->
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label>Judul Tugas</label><br>

        <input
            type="text"
            name="judul"
            id="judul"
            maxlength="100"
            required
            value="<?= $data['judul']; ?>">

        <br><br>

        <label>Deskripsi</label><br>

        <textarea
            name="deskripsi"
            rows="5"><?= $data['deskripsi']; ?></textarea>

        <br><br>

        <label>Status</label><br>

        <select name="status">

            <option value="Belum Selesai"
                <?= ($data['status']=="Belum Selesai") ? "selected" : ""; ?>>
                Belum Selesai
            </option>

            <option value="Selesai"
                <?= ($data['status']=="Selesai") ? "selected" : ""; ?>>
                Selesai
            </option>

        </select>

        <br><br>

        <label>Tanggal</label><br>

        <input
            type="date"
            name="tanggal"
            required
            value="<?= $data['tanggal']; ?>">

        <br><br>

        <button type="submit">Update</button>

        <a href="index.php">Kembali</a>

    </form>

</div>

</body>
</html>
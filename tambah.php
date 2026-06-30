<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Tugas</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validasi.js"></script>
</head>
<body>

<div class="container">

    <h2>Tambah Tugas</h2>

    <form action="simpan.php" method="POST" onsubmit="return validasiForm()">

        <label>Judul Tugas</label><br>
        <input
            type="text"
            name="judul"
            id="judul"
            maxlength="100"
            required>
        <br><br>

        <label>Deskripsi</label><br>
        <textarea
            name="deskripsi"
            rows="5"></textarea>
        <br><br>

        <label>Status</label><br>

        <select name="status">

            <option value="Belum Selesai">Belum Selesai</option>

            <option value="Selesai">Selesai</option>

        </select>

        <br><br>

        <label>Tanggal</label><br>

        <input
            type="date"
            name="tanggal"
            required>

        <br><br>

        <button type="submit">Simpan</button>

        <a href="index.php">Kembali</a>

    </form>

</div>

</body>
</html>
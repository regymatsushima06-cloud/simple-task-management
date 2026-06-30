<?php
include 'config/koneksi.php';

// Mengambil data dari form
$id = $_POST['id'];
$judul = trim($_POST['judul']);
$deskripsi = trim($_POST['deskripsi']);
$status = $_POST['status'];
$tanggal = $_POST['tanggal'];

// ==========================
// VALIDASI SERVER-SIDE
// ==========================

// Judul tidak boleh kosong
if (empty($judul)) {
    echo "<script>
            alert('Judul tugas tidak boleh kosong!');
            window.history.back();
          </script>";
    exit;
}

// Maksimal 100 karakter
if (strlen($judul) > 100) {
    echo "<script>
            alert('Judul maksimal 100 karakter!');
            window.history.back();
          </script>";
    exit;
}

// Tanggal tidak boleh kosong
if (empty($tanggal)) {
    echo "<script>
            alert('Tanggal harus diisi!');
            window.history.back();
          </script>";
    exit;
}

// Update data ke database
$query = "UPDATE tasks SET
            judul='$judul',
            deskripsi='$deskripsi',
            status='$status',
            tanggal='$tanggal'
          WHERE id='$id'";

$hasil = mysqli_query($koneksi, $query);

// Cek berhasil atau tidak
if ($hasil) {

    echo "<script>
            alert('Data berhasil diupdate.');
            window.location='index.php';
          </script>";

} else {

    echo "<script>
            alert('Data gagal diupdate.');
            window.history.back();
          </script>";

}
?>
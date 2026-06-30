<?php
include 'config/koneksi.php';

// Mengambil ID dari URL
$id = $_GET['id'];

// Menghapus data berdasarkan ID
$query = mysqli_query($koneksi, "DELETE FROM tasks WHERE id='$id'");

// Cek berhasil atau tidak
if ($query) {

    echo "<script>
            alert('Data berhasil dihapus.');
            window.location='index.php';
          </script>";

} else {

    echo "<script>
            alert('Data gagal dihapus.');
            window.location='index.php';
          </script>";

}
?>
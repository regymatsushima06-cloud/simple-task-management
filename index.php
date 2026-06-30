<?php
include 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simple Task Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="container">

        <h2>Simple Task Management</h2>

        <a href="tambah.php" class="btn-tambah">+ Tambah Tugas</a>

        <table>

            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>

            <?php

            $no = 1;

            $data = mysqli_query($koneksi, "SELECT * FROM tasks ORDER BY id DESC");

            while($row = mysqli_fetch_array($data))
            {

            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $row['judul']; ?></td>

                <td><?= $row['deskripsi']; ?></td>

                <td><?= $row['status']; ?></td>

                <td><?= $row['tanggal']; ?></td>

                <td>

                    <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>

                    |

                    <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data?')">

                        Hapus

                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</body>
</html>
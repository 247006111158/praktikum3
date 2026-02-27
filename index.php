<?php
require 'connection.php';
// fetch all entries; the table column is named `npm` so we'll refer to it directly when displaying
$stmt = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <!-- Bootswatch Cosmo theme for a nicer look -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootswatch/4.5.2/cosmo/bootstrap.min.css" integrity="sha384-5Q8xmv+Z3x1XwvYpUdMZmPsAr5k5sYVf7A9GFTKv3X2ou/K6IWEC7AIX+T7A5n3k" crossorigin="anonymous">
    <style>
        body { background: #0080ff; }
        .container { background: #fff; padding: 20px; border-radius: 8px; box-shadow:0 0 10px rgba(0,0,0,.1); }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Daftar Mahasiswa</h2>
    <a href="tambah.php" class="btn btn-primary mb-3">Tambah Data Baru</a>

    <table class="table table-striped table-bordered">
        <thead class="thead-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach($mahasiswa as $row): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['npm']); ?></td>
            <td><?= htmlspecialchars($row['jurusan']); ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php

require 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ambil nilai dari form, nama field sekarang nim supaya sesuai label
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    // kolom di tabel tetap `npm`, jadi kita gunakan placeholder biasa
    $sql = "INSERT INTO mahasiswa (npm, nama, jurusan) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$nim, $nama, $jurusan])) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <!-- Bootswatch Cosmo theme -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootswatch/4.5.2/cosmo/bootstrap.min.css" integrity="sha384-5Q8xmv+Z3x1XwvYpUdMZmPsAr5k5sYVf7A9GFTKv3X2ou/K6IWEC7AIX+T7A5n3k" crossorigin="anonymous">
    <style>
        body { background: #0080ff; }
        .container { background: #ffffff; padding: 20px; border-radius: 8px; box-shadow:0 0 10px rgba(0,0,0,.1); }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Tambah Mahasiswa</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="nim">NIM:</label>
            <input type="text" class="form-control" id="nim" name="nim" required>
        </div>
        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="form-group">
            <label for="jurusan">Jurusan:</label>
            <input type="text" class="form-control" id="jurusan" name="jurusan" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>



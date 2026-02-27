<?php

require 'connection.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // gunakan nama field nim supaya konsisten dengan form
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $sql = "UPDATE mahasiswa SET npm = ?, nama = ?, jurusan = ? WHERE id= ?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$nim, $nama, $jurusan, $id])) {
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
    <title>Edit Mahasiswa</title>
    <!-- Bootswatch Cosmo theme -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootswatch/4.5.2/cosmo/bootstrap.min.css" integrity="sha384-5Q8xmv+Z3x1XwvYpUdMZmPsAr5k5sYVf7A9GFTKv3X2ou/K6IWEC7AIX+T7A5n3k" crossorigin="anonymous">
    <style>
        body { background: #0080ff; }
        .container { background: #fff; padding: 20px; border-radius: 8px; box-shadow:0 0 10px rgba(0,0,0,.1); }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Edit Mahasiswa</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="nim">NIM:</label>
            <input type="text" class="form-control" id="nim" name="nim" value="<?= htmlspecialchars($data['npm']); ?>" required>
        </div>
        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
        </div>
        <div class="form-group">
            <label for="jurusan">Jurusan:</label>
            <input type="text" class="form-control" id="jurusan" name="jurusan" value="<?= htmlspecialchars($data['jurusan']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id=$id");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $kode     = $_POST['kode_buku'];
    $nama     = $_POST['nama_buku'];
    $kategori = $_POST['kategori'];
    $penerbit = $_POST['penerbit'];
    $tahun    = $_POST['tahun_terbit'];

    mysqli_query($conn, "UPDATE buku SET kode_buku='$kode', nama_buku='$nama', kategori='$kategori', penerbit='$penerbit', tahun_terbit='$tahun' WHERE id=$id");
    header("Location: master_book.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning">Edit Data Buku</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Kode Buku</label>
                                <input type="text" name="kode_buku" class="form-control" value="<?= $d['kode_buku'] ?>">
                            </div>
                            <div class="mb-3">
                                <label>Nama Buku</label>
                                <input type="text" name="nama_buku" class="form-control" value="<?= $d['nama_buku'] ?>">
                            </div>
                            <div class="mb-3">
                                <label>Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Produktif" <?= $d['kategori'] == 'Produktif' ? 'selected' : '' ?>>Produktif</option>
                                    <option value="Bahasa" <?= $d['kategori'] == 'Bahasa' ? 'selected' : '' ?>>Bahasa</option>
                                    <option value="Sains" <?= $d['kategori'] == 'Sains' ? 'selected' : '' ?>>Sains</option>
                                </select>
                            </div>
                            <div class="mb-3 text-end">
                                <a href="master_book.php" class="btn btn-secondary">Batal</a>
                                <button type="submit" name="update" class="btn btn-primary">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
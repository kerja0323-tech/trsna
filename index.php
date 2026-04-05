<?php 
include 'koneksi.php'; 



// Fitur Tambah Data
if (isset($_POST['tambah'])) {
    $kode      = $_POST['kode_buku'];
    $nama      = $_POST['nama_buku'];
    $kategori  = $_POST['kategori'];
    $penerbit  = $_POST['penerbit'];
    $tahun     = $_POST['tahun'];

    $query = "INSERT INTO buku (kode_buku, nama_buku, kategori, penerbit, tahun) 
              VALUES ('$kode', '$nama', '$kategori', '$penerbit', '$tahun')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Gagal Tambah: " . mysqli_error($conn) . "');</script>";
    }
}

// Fitur Hapus Data
if (isset($_GET['hapus'])) {
    $kode = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM buku WHERE kode_buku='$kode'");
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Book - SMK NEGERI 1 GIANYAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .card { border: none; border-radius: 15px; }
        /* Memastikan sidebar full height */
        .sidebar-col { min-height: 100vh; background-color: #212529; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 col-lg-2 p-0 sidebar-col">
            <?php include 'sidebar.php'; ?>
        </div>
    </div>
        <main class="col-md-9 col-lg-10 px-md-4 py-4">
            <h2 class="mb-4 text-primary"><i class="bi bi-book-half"></i> Master Data Buku</h2>

            <div class="card shadow-sm mb-5">
                <div class="card-header bg-primary text-white">Input Buku Baru</div>
                <div class="card-body">
                    <form method="POST" class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Kode Buku</label>
                            <input type="text" name="kode_buku" class="form-control" placeholder="B-001" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nama Buku</label>
                            <input type="text" name="nama_buku" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="Produktif">Produktif</option>
                                <option value="Bahasa">Bahasa</option>
                                <option value="Sains">Sains</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="tahun" class="form-control" value="2026">
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" name="tambah" class="btn btn-success px-4">
                                <i class="bi bi-plus-circle"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Buku</th>
                                    <th>Kategori</th>
                                    <th>Penerbit</th>
                                    <th>Tahun</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($conn, "SELECT * FROM buku ORDER BY kode_buku DESC");
                                while($d = mysqli_fetch_array($data)){
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><span class="badge bg-secondary"><?= $d['kode_buku']; ?></span></td>
                                    <td><?= $d['nama_buku']; ?></td>
                                    <td><?= $d['kategori']; ?></td>
                                    <td><?= $d['penerbit']; ?></td>
                                    <td><?= $d['tahun']; ?></td>
                                    <td class="text-center">
                                        <a href="edit_buku.php?kode=<?= $d['kode_buku']; ?>" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="index.php?hapus=<?= $d['kode_buku']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
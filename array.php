<?php
$hasil_ascending = [];
$hasil_descending = [];
$input_raw = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil input dan membersihkan spasi tambahan
    $input_raw = $_POST['deret_angka'] ?? '';
    
    if (!empty($input_raw)) {
        // Mengubah string input menjadi array (dipisahkan oleh koma atau spasi)
        // Implementasi Menggunakan Struktur Data [cite: 1, 13]
        $data_array = preg_split('/[\s,]+/', trim($input_raw));
        
        // Memastikan semua elemen adalah angka
        $data_array = array_map('floatval', $data_array);

        // Proses pengurutan Ascending (A-Z / Kecil ke Besar) 
        $hasil_ascending = $data_array;
        sort($hasil_ascending);

        // Proses pengurutan Descending (Z-A / Besar ke Kecil) 
        $hasil_descending = $data_array;
        rsort($hasil_descending);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penerapan Array - Junior Programmer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Penerapan Fungsi Array (Sorting)</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Masukkan Deret Angka (pisahkan dengan koma atau spasi):</label>
                                <input type="text" name="deret_angka" class="form-control" 
                                       placeholder="Contoh: 10, 5, 8, 20, 3" 
                                       value="<?= htmlspecialchars($input_raw) ?>" required>
                                <div class="form-text">Gunakan koma (,) atau spasi sebagai pemisah antar angka.</div>
                            </div>
                            <button type="submit" class="btn btn-success">Proses Pengurutan</button>
                            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                        </form>

                        <?php if (!empty($hasil_ascending)): ?>
                            <hr>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <strong>Ascending (Kecil ke Besar):</strong><br>
                                        <?= implode(", ", $hasil_ascending) ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-warning">
                                        <strong>Descending (Besar ke Kecil):</strong><br>
                                        <?= implode(", ", $hasil_descending) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
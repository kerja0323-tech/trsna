<?php 
session_start(); 

$username_benar = "admin";
$password_benar = "12345";
$lock_duration = 20;
// Inisialisasi session jika belum ada
$_SESSION['attempts'] = $_SESSION['attempts'] ?? 0; 
$_SESSION['lock_time'] = $_SESSION['lock_time'] ?? 0;

$remaining = 0;
$error = "";

// Cek apakah sedang dalam masa hukum/lock
if (time() < $_SESSION['lock_time']) { 
    $remaining = $_SESSION['lock_time'] - time();
}

// Proses Login
if ($_SERVER["REQUEST_METHOD"] == "POST" && $remaining == 0) {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if ($user === $username_benar && $pass === $password_benar) {
        $_SESSION['attempts'] = 0;
        // Simpan status sukses ke session
        $_SESSION['login_success'] = true; 
    } else {
        // ... (kode error tetap sama)
        $_SESSION['attempts']++;
        if ($_SESSION['attempts'] >= 3) {
            $_SESSION['lock_time'] = time() + $lock_duration;
            $_SESSION['attempts'] = 0;
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
        $error = "Username atau Password salah! Percobaan ke-" . $_SESSION['attempts'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f4f4; }
        .card { width: 380px; z-index: 1; }
        .logo { width: 70px; }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="card p-4 text-center shadow">
        <img src="logo.jpg" class="logo mx-auto mb-2" alt="Logo">
        <h5 class="mb-3">Login System</h5>

        <?php if ($remaining > 0): ?>
            <div class="alert alert-danger">
                Akun terblokir sementara.<br>
                Tunggu <span id="timer"><?= $remaining ?></span> detik lagi.
            </div>
            <script>
                let seconds = <?= $remaining ?>;
                setInterval(() => {
                    if(seconds <= 0) location.reload();
                    document.getElementById('timer').innerHTML = --seconds;
                }, 1000);
            </script>
        <?php else: ?>
            <?php if ($error): ?>
                <div class="alert alert-warning p-2" style="font-size: 0.8rem;"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button type="submit" class="btn btn-primary w-100">Login</button>
                <button type="reset" class="btn btn-secondary  w-100">Batal</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['login_success'])): ?>
    <script>
        Swal.fire({
            title: "Login Berhasil!",
            text: "Selamat datang kembali, <?= $username_benar ?>!",
            icon: "success",
            timer: 2000, // Notifikasi muncul selama 2 detik
            showConfirmButton: false
        }).then(() => {
            window.location.href = "dashboard.php"; // Pindah ke dashboard setelah notifikasi selesai
        });
    </script>
    <?php 
        unset($_SESSION['login_success']); // Hapus session agar tidak muncul lagi saat di-refresh
    endif; 
    ?>

</body>
</html>
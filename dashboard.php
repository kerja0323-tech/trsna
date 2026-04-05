<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SMK Negeri 1 Gianyar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root { --sidebar-width: 260px; }
        body { background-color: #f4f7f6; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: #1a1d20; color: #fff; z-index: 1000; }
        .sidebar .logo-box { padding: 25px; background: #141619; text-align: center; }
        .nav-link { color: #adb5bd; transition: 0.3s; padding: 12px 20px; }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,0.05); }
        .hero-bg { background: linear-gradient(45deg, #0d6efd, #003d99); color: white; padding: 80px 0; border-radius: 0 0 50px 50px; margin-bottom: 40px; }
        .main-content { margin-left: var(--sidebar-width); }
        @media (max-width: 768px) { .sidebar { margin-left: -var(--sidebar-width); } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<?php 
    include 'sidebar.php'; 
?>

<div class="container px-4" id="materi">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm p-4">
                <i class="bi bi-play-btn-fill text-primary display-4 mb-3"></i>
                <h3>Modul Video</h3>
                <p class="text-muted">Klik menu di samping untuk melihat koleksi video tutorial.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm p-4">
                <i class="bi bi-layers-half text-primary display-4 mb-3"></i>
                <h3>Konsep Array</h3>
                <p class="text-muted">Pelajari bagaimana mengelola data majemuk dengan Array secara efisien.</p>
            </div>
        </div>
    </div>
</div>
</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
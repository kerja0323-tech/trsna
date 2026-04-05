<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Video Multimedia - Junior Programmer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .video-container {
            max-width: 800px;
            margin: 20px auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="bg-light">

    <div class="container mt-5 text-center">
        <h2 class="mb-4">Halaman Video Multimedia</h2>
        
        <div class="card shadow-sm p-4">
            <div class="video-container">
                <video width="100%" height="auto" autoplay muted controls>
                    <source src="video-profil.mp4" type="video/mp4">
                    Browser Anda tidak mendukung tag video.
                </video>
            </div>
            
            <div class="mt-4">
                <p class="text-muted">Video di atas disetel untuk <strong>autoplay</strong> (dengan mode senyap/muted sesuai standar browser modern).</p>
                <a href="dashboard.php" class="btn btn-primary">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

</body>
</html>
<?php
// 1. Memulai session
session_start();

// 2. Menghapus semua data session login
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Menghancurkan session di server
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out... - TravelGo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { 
            background-color: #f7f3ed; 
            color: #2d3748; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logout-card {
            background: white;
            border: none;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            max-width: 420px;
            width: 90%;
            text-align: center;
            overflow: hidden;
        }
        .img-container {
            width: 100%;
            height: 280px;
            overflow: hidden;
            position: relative;
            background-color: #e2e8f0;
        }
        .img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .logout-content {
            padding: 30px 24px;
        }
        .btn-home {
            background: #124643;
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 12px;
            padding: 10px 20px;
            transition: all 0.2s;
        }
        .btn-home:hover {
            background: #0b2e2c;
            color: white;
        }
        .spinner-custom {
            width: 1.2rem;
            height: 1.2rem;
            border-width: 0.15em;
            color: #124643;
        }
    </style>

    <meta http-equiv="refresh" content="4;url=index.php">
</head>
<body>

<div class="logout-card">
    <div class="img-container">
        <img src="assets/img/kicauw.webp" alt="Terima Kasih">
    </div>
    
    <div class="logout-content">
        <h4 class="fw-bold text-dark mb-2">Berhasil Logout!</h4>
        <p class="text-secondary small mb-4">Terima kasih telah menggunakan TravelGo. Tetap semangat dan sampai jumpa di petualangan berikutnya! ✊🐱</p>
        
        <div class="d-flex align-items-center justify-content-center gap-2 mb-4 text-muted small">
            <div class="spinner-border spinner-custom" role="status"></div>
            <span>Mengalihkan ke halaman utama...</span>
        </div>

        <a href="index.php" class="btn btn-home w-100 btn-sm"><i class="bi bi-house-door me-2"></i> Ke Halaman Utama</a>
    </div>
</div>

</body>
</html>
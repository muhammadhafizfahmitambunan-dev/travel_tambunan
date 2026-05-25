<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo Terbatas - TravelGo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f7f3ed; color: #2d3748; font-family: 'Segoe UI', sans-serif; }
        .promo-card {
            background: white; border-radius: 20px; overflow: hidden; border: 2px dashed #efe6da;
            box-shadow: 0 4px 15px rgba(0,0,0,0.01); transition: 0.3s;
        }
        .promo-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .badge-diskon { background: #e53e3e; color: white; padding: 6px 14px; border-radius: 100px; font-weight: 700; font-size: 12px; }
        .kode-kupon { background: #f7f3ed; border: 1px dashed #1a365d; color: #1a365d; font-weight: 700; padding: 8px; border-radius: 8px; text-align: center; letter-spacing: 1px; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Kupon Promo Spesial Buat Kamu</h2>
        <p class="text-muted">Gunakan kode voucher di bawah ini saat checkout pemesanan untuk menikmati potongan harga fantastis!</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-5">
            <div class="promo-card p-4 d-flex gap-3 align-items-center">
                <div class="text-center bg-light p-3 rounded-4" style="min-width: 90px;">
                    <i class="bi bi-airplane-fill text-primary fs-1"></i>
                </div>
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge-diskon">DISKON 20%</span>
                        <small class="text-muted">S&K Berlaku</small>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Diskon Penerbangan Domestik</h6>
                    <p class="small text-muted mb-3">Maksimal potongan harga hingga Rp 250.000</p>
                    <div class="kode-kupon">FLYTRAVELGO20</div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="promo-card p-4 d-flex gap-3 align-items-center">
                <div class="text-center bg-light p-3 rounded-4" style="min-width: 90px;">
                    <i class="bi bi-building-fill text-warning fs-1"></i>
                </div>
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge-diskon">POTONGAN Rp 150K</span>
                        <small class="text-muted">Min. Transaksi 1 Juta</small>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Staycation Hotel Bintang 5</h6>
                    <p class="small text-muted mb-3">Berlaku khusus untuk pemesanan via website</p>
                    <div class="kode-kupon">STAYASIK150</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
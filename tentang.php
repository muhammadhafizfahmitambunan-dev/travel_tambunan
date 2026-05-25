<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - TravelGo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f7f3ed; color: #2d3748; font-family: 'Segoe UI', sans-serif; }
        .about-box { background: white; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); padding: 40px; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="about-box">
                <div class="text-center mb-4">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold mb-2" style="background:#e2ebf5; color:#1a365d !important;">PROFIL AGENSI</span>
                    <h2 class="fw-bold text-dark">Mengenal Lebih Dekat TravelGo</h2>
                    <p class="text-muted">Solusi utama liburan berkelas, aman, dan tak terlupakan.</p>
                </div>
                
                <p class="lh-lg text-secondary text-center mb-4">
                    TravelGo didirikan dengan misi utama untuk mempermudah masyarakat dalam merencanakan perjalanan wisatanya ke berbagai penjuru nusantara dengan efisien. Kami menyediakan layanan terintegrasi mulai dari tiket akomodasi, transportasi, hingga pemandu wisata lokal profesional berlisensi resmi.
                </p>

                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light border-start border-primary border-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-eye-fill me-2 text-primary"></i> Visi Kami</h6>
                            <p class="small text-muted lh-base">Menjadi platform digital tour & travel nomor satu di Indonesia yang mengedepankan kualitas pelayanan dan keamanan bertransaksi.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light border-start border-success border-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-rocket-takeoff-fill me-2 text-success"></i> Misi Kami</h6>
                            <p class="small text-muted lh-base">Menghadirkan pilihan paket wisata inovatif secara transparan, hemat, sekaligus membantu memajukan roda perekonomian pariwisata daerah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
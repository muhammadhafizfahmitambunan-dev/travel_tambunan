<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Wisata - TravelGo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f7f3ed; color: #2d3748; font-family: 'Segoe UI', sans-serif; }
        .hero-mini {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1200&q=80');
            background-size: cover; background-position: center; padding: 80px 0; color: white; border-radius: 0 0 30px 30px;
        }
        .card-wisata {
            border: none; border-radius: 20px; overflow: hidden; background: white;
            box-shadow: 0 4px 25px rgba(0,0,0,0.02); transition: all 0.4s ease;
        }
        .card-wisata:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.08); }
        .btn-detail-wisata { 
            border-radius: 12px; background: linear-gradient(135deg, #1a365d 0%, #2b5797 100%);
            color: white; border: none; font-weight: 700; font-size: 13px; padding: 11px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="hero-mini text-center mb-5">
    <div class="container">
        <h1 class="fw-bold display-5">Pilihan Paket Liburan</h1>
        <p class="opacity-75">Banyak pilihan promo paket menarik terlengkap dengan fasilitas bintang lima</p>
    </div>
</div>

<<div class="row g-4">
    <?php
    
    $query = "SELECT * FROM tbl_paket_wisata ORDER BY id_paket ASC LIMIT 10";
    $data = mysqli_query($koneksi, $query);
    
    if($data && mysqli_num_rows($data) > 0) {
        while($d = mysqli_fetch_array($data)){
            $nama_wisata = strtolower($d['nama_paket']);
            
            // Sistem otomatis mencocokkan kata kunci database dengan folder assets/img/ kamu
            if (strpos($nama_wisata, 'toba') !== false) {
                $gambar_link = "assets/img/Danau_Toba.webp";
            } else if (strpos($nama_wisata, 'mesjid') !== false || strpos($nama_wisata, 'agung') !== false || strpos($nama_wisata, 'kisaran') !== false) {
                $gambar_link = "assets/img/masjid_Agung_Kisaran.jpg";
            } else if (strpos($nama_wisata, 'teh') !== false || strpos($nama_wisata, 'sidamanik') !== false) {
                $gambar_link = "assets/img/teh_sidamanik.jpg";
             } else if (strpos($nama_wisata, 'air') !== false || strpos($nama_wisata, 'terjun') !== false) {
                $gambar_link = "assets/img/bagus.jpeg";
            } else if (strpos($nama_wisata, 'hillpark') !== false || strpos($nama_wisata, 'berastagi') !== false) {
                $gambar_link = "assets/img/raja_batak.jpg";
            } else if (strpos($nama_wisata, 'wisata') !== false || strpos($nama_wisata, 'tinggi_raja ') !== false) {
                $gambar_link = "assets/img/panas_tinggi_raja.jpg";
            } else if (strpos($nama_wisata, 'kebun ') !== false || strpos($nama_wisata, 'binatang ') !== false) {
                $gambar_link = "assets/img/kebun-binatang-medan.jpg";
            } else if (strpos($nama_wisata, 'istana') !== false || strpos($nama_wisata, 'maimun') !== false) {
                $gambar_link = "assets/img/Istana-Maimun.jpg";
            } else {
                // Gambar default jika tidak ada kata kunci yang cocok
                $gambar_link = "assets/img/danau_toba.jpg"; 
            }
    ?>
    <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
            <div style="height: 180px;">
                <img src="<?php echo $gambar_link; ?>" class="w-100 h-100 object-fit-cover" alt="Foto Wisata">
            </div>
            <div class="card-body p-3">
                <span class="badge bg-success-subtle text-success mb-2" style="font-size: 10px;"><?php echo $d['tagline_katagori']; ?></span>
                <h6 class="fw-bold text-dark mb-2" style="font-size: 14px;"><?php echo $d['nama_paket']; ?></h6>
                <p class="text-secondary small mb-3">Rp <?php echo number_format($d['harga_mulai'], 0, ',', '.'); ?></p>
                <a href="detail.php?id=<?php echo $d['id_paket']; ?>" class="btn btn-primary btn-sm w-100" style="background: #124643; border: none; border-radius: 8px;">Lihat Detail</a>
            </div>
        </div>
    </div>
    <?php 
        }
    } else {
        echo '<div class="col-12 text-center text-muted py-5">Belum ada data paket wisata.</div>';
    }
    ?>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
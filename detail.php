<?php 
include 'koneksi.php'; 

// Mengambil ID Paket dari URL (Dari destinasi.php)
$id_paket = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Logika bypass disamakan persis dengan proses_pesan.php
if ($id_paket == 1) {
    $nama_paket  = "Paket Tour Danau Toba";
    $harga_raw   = 150000;
    $gambar_link = "assets/img/Danau_Toba.webp";
    $kategori    = "Wisata Alam";
    $peta_lokasi = "Indonesia.+North Sumatra.+Danau Toba";    
} else if ($id_paket == 2) {
    $nama_paket  = "Paket Tour Asahan & Kisaran (Masjid Agung)";
    $harga_raw   = 750000;
    $gambar_link = "assets/img/Masjid_Agung_Kisaran.jpg";
    $kategori    = "Wisata Religi";
    $peta_lokasi = "Masjid+Agung+H.+Achmad+Bakrie+Kisaran";
} else if ($id_paket == 3) {
    $nama_paket  = "Paket Tour Pematangsiantar (Sidamanik)";
    $harga_raw   = 950000;
    $gambar_link = "assets/img/teh_sidamanik.jpg";
    $kategori    = "Wisata Alam";
    $peta_lokasi = "Kebun+Teh+Sidamanik,+Simalungun";
} else if ($id_paket == 4) {
    $nama_paket  = "Paket Tour Air Terjun Asahan";
    $harga_raw   = 1500000;
    $gambar_link = "assets/img/bagus.jpeg";
    $kategori    = "Wisata Alam";
    $peta_lokasi = "Air+Terjun+Ponot,+Asahan";
} else if ($id_paket == 5) {
    $nama_paket  = "Paket Tour Hillpark Berastagi";
    $harga_raw   = 600000;
    $gambar_link = "assets/img/raja_batak.jpg";
    $kategori    = "Paket Keluarga";
    $peta_lokasi = "Hillpark+Sibolangit,+Deli+Serdang";
} else if ($id_paket == 6) {
    $nama_paket  = "Paket Tour Wisata Tinggi Raja";
    $harga_raw   = 1200000;
    $gambar_link = "assets/img/panas_tinggi_raja.jpg";
    $kategori    = "Paket Keluarga";
    $peta_lokasi = "Kawah+Putih+Tinggi+Raja,+Simalungun";
} else if ($id_paket == 7) {
    $nama_paket  ="Paket Tour Kebun Binatang";
    $harga_raw   = 1100000;
    $gambar_link = "assets/img/Kebun-Binatang-Medan.jpg";
    $kategori    = "Wisata Alam";
    $peta_lokasi = "Kebun+Binatang+Medan,+Simalingkar+B";
} else if ($id_paket == 8) {
    $nama_paket  = "Paket Tour Istana Maimun";
    $harga_raw   = 500000;
    $gambar_link = "assets/img/Istana-Maimun.jpg";
    $kategori    = "Wisata Sejarah";
    $peta_lokasi = "Istana+Maimun,+Medan";
} else {
    $nama_paket  = "Paket Tour Pilihan Wisata";
    $harga_raw   = 1000000;
    $gambar_link = "assets/img/Danau_Toba.webp";
    $kategori    = "Wisata Alam";
    $peta_lokasi = "Sumatera+Utara";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Paket - <?php echo $nama_paket; ?></title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --bg-main: #f9f6f0;
            --teal-primary: #124643;
            --teal-light: #1e5e5a;
            --teal-dark: #0a2220;
            --orange-accent: #d97724;
            --text-dark: #1a202c;
            --text-muted: #718096;
            --card-bg: #ffffff;
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            background-color: var(--bg-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            -webkit-font-smoothing: antialiased;
        }

        .main-app-frame {
            max-width: 1440px;
            margin: 0 auto;
            background: var(--bg-main);
            padding: 24px;
        }

        .breadcrumb-wrapper {
            padding: 12px 0;
            font-size: 13px;
            font-weight: 600;
        }
        .breadcrumb-wrapper a {
            color: var(--teal-light);
            text-decoration: none;
        }
        .breadcrumb-wrapper .active {
            color: var(--text-muted);
        }

        .detail-gallery-container {
            position: relative;
            height: 450px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(18, 70, 67, 0.06);
            margin-bottom: 30px;
        }
        .detail-main-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .badge-category-floating {
            position: absolute;
            top: 24px;
            left: 24px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            color: var(--teal-primary);
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .sticky-booking-card {
            position: sticky;
            top: 40px;
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid rgba(18, 70, 67, 0.04);
            box-shadow: 0 15px 40px rgba(18, 70, 67, 0.05);
            padding: 28px;
        }

        .info-tab-nav .nav-link {
            color: var(--text-muted);
            font-weight: 600;
            border: none;
            background: transparent;
            padding: 12px 20px;
            font-size: 14px;
            border-bottom: 2px solid transparent;
            transition: var(--transition-smooth);
        }
        .info-tab-nav .nav-link.active {
            color: var(--teal-primary);
            border-bottom-color: var(--teal-primary);
            font-weight: 700;
        }

        .facility-badge-item {
            background: #f0f4f4;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--teal-primary);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-booking-primary {
            background: var(--teal-primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            font-size: 15px;
            width: 100%;
            transition: var(--transition-smooth);
            text-decoration: none;
        }
        .btn-booking-primary:hover {
            background: var(--orange-accent);
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 991.98px) {
            .detail-gallery-container { height: 300px; }
            .sticky-booking-card {
                position: fixed;
                bottom: 0; left: 0; right: 0;
                z-index: 1000;
                border-radius: 20px 20px 0 0;
                box-shadow: 0 -10px 30px rgba(0,0,0,0.08);
                padding: 16px 24px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
            }
            .sticky-booking-card .booking-price-section { margin-bottom: 0 !important; }
            .sticky-booking-card .btn-booking-primary { width: auto; padding: 12px 30px; }
            .main-content-column { margin-bottom: 120px; }
        }
    </style>
</head>
<body>

<div class="main-app-frame">

    <?php include 'navbar.php'; ?>

    <div class="breadcrumb-wrapper">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="destinasi.php">Destinasi Wisata</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
    </div>

    <div class="detail-gallery-container">
        <img src="<?php echo $gambar_link; ?>" class="detail-main-img" alt="<?php echo $nama_paket; ?>">
        <div class="badge-category-floating">
            <i class="bi bi-tag-fill me-1"></i> <?php echo $kategori; ?>
        </div>
    </div>

    <div class="row g-4 layout-content-body">
        
        <div class="col-lg-8 main-content-column">
            <div class="pe-lg-3">
                <h1 class="fw-bold mb-2" style="color: var(--teal-dark); font-size: 28px;"><?php echo $nama_paket; ?></h1>
                <p class="text-muted small mb-4">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Sumatera Utara & Sekitarnya
                </p>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <div class="facility-badge-item"><i class="bi bi-clock-history"></i> Full Day Tour</div>
                    <div class="facility-badge-item"><i class="bi bi-car-front-fill"></i> Transport AC</div>
                    <div class="facility-badge-item"><i class="bi bi-person-badge-fill"></i> Guide Lokal</div>
                    <div class="facility-badge-item"><i class="bi bi-ticket-perforated-fill"></i> Tiket Masuk</div>
                </div>

                <hr style="border-color: rgba(18, 70, 67, 0.08); margin: 30px 0;">

                <nav class="nav info-tab-nav mb-4 border-bottom">
                    <button class="nav-link active" id="tab-deskripsi" data-bs-toggle="tab" data-bs-target="#konten-deskripsi">Deskripsi Paket</button>
                    <button class="nav-link" id="tab-fasilitas" data-bs-toggle="tab" data-bs-target="#konten-fasilitas">Fasilitas & Include</button>
                    <button class="nav-link" id="tab-lokasi" data-bs-toggle="tab" data-bs-target="#konten-lokasi">Peta Lokasi</button>
                </nav>

                <div class="tab-content pt-2">
                    <div class="tab-pane fade show active" id="konten-deskripsi">
                        <h5 class="fw-bold mb-3" style="font-size: 16px; color: var(--teal-dark);">Tentang Perjalanan Wisata</h5>
                        <p class="text-secondary small lh-lg" style="text-align: justify;">
                            Nikmati petualangan eksklusif bersama TravelGo menuju destinasi pilihan terbaik di Sumatera Utara. Paket wisata ini dikemas secara profesional untuk memberikan pengalaman liburan yang berkesan, santai, dan aman bagi Anda dan keluarga tercinta. 
                        </p>
                        <p class="text-secondary small lh-lg" style="text-align: justify;">
                            Seluruh agenda perjalanan dirancang fleksibel dengan estimasi waktu yang proporsional. Anda akan ditemani oleh driver berpengalaman sekaligus guide lokal ramah yang siap menceritakan sejarah unik serta spot foto estetik tersembunyi sepanjang petualangan ini berlangsung.
                        </p>
                    </div>

                    <div class="tab-pane fade" id="konten-fasilitas">
                        <h5 class="fw-bold mb-3" style="font-size: 16px; color: var(--teal-dark);">Yang Termasuk Dalam Paket (Inclusions)</h5>
                        <div class="row g-2">
                            <div class="col-md-6 text-secondary small"><i class="bi bi-check-circle-fill text-success me-2"></i> Penjemputan di area meeting point disepakati</div>
                            <div class="col-md-6 text-secondary small"><i class="bi bi-check-circle-fill text-success me-2"></i> BBM, Tol, dan Biaya Parkir Kendaraan</div>
                            <div class="col-md-6 text-secondary small"><i class="bi bi-check-circle-fill text-success me-2"></i> Tiket retribusi masuk pintu gerbang utama wisata</div>
                            <div class="col-md-6 text-secondary small"><i class="bi bi-check-circle-fill text-success me-2"></i> Air Mineral botol dingin per orang</div>
                        </div>
                        <h5 class="fw-bold mb-3 mt-4" style="font-size: 16px; color: var(--teal-dark);">Tidak Termasuk (Exclusions)</h5>
                        <div class="row g-2">
                            <div class="col-md-6 text-secondary small"><i class="bi bi-x-circle-fill text-danger me-2"></i> Pengeluaran belanja cinderamata pribadi</div>
                            <div class="col-md-6 text-secondary small"><i class="bi bi-x-circle-fill text-danger me-2"></i> Tipping sukarela untuk crew / driver</div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="konten-lokasi">
                        <h5 class="fw-bold mb-3" style="font-size: 16px; color: var(--teal-dark);">Peta Petunjuk Arah digital</h5>
                        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm" style="border: 1px solid #e2e8f0;">
                            <iframe 
                                src="https://maps.google.com/maps?q=<?php echo $peta_lokasi; ?>&t=&z=13&ie=UTF-8&iwloc=&output=embed" 
                                allowfullscreen="" 
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sticky-booking-card">
                <div class="booking-price-section mb-4">
                    <span class="text-uppercase tracking-wider d-block mb-1" style="font-size: 10px; font-weight:700; color: var(--orange-accent); letter-spacing: 1px;">Harga Terbaik Mulai Dari</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <h2 class="fw-extrabold m-0" style="color: var(--teal-primary); font-weight:800;">Rp <?php echo number_format($harga_raw, 0, ',', '.'); ?></h2>
                        <span class="text-muted small">/ pax</span>
                    </div>
                </div>

                <div class="d-none d-lg-block mb-4 p-3 rounded-3" style="background-color: #eae3d5;">
                    <div class="d-flex gap-3 align-items-center">
                        <i class="bi bi-shield-fill-check text-success fs-3" style="color: var(--teal-primary) !important;"></i>
                        <div>
                            <span class="small fw-bold d-block text-dark" style="font-size: 12px;">Konfirmasi Instan</span>
                            <small class="text-muted" style="font-size: 11px;">Pemesanan aman & terproteksi sistem</small>
                        </div>
                    </div>
                </div>

                <a href="proses_pesan.php?id=<?php echo $id_paket; ?>" class="btn btn-booking-primary shadow-sm d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-lightning-charge-fill"></i> Pesan Sekarang
                </a>
            </div>
        </div>

    </div>

    <?php include 'footer.php'; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
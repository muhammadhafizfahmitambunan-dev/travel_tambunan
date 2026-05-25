<?php 
include 'koneksi.php';

// 1. Ambil ID dari URL destinasi.php
$id_wisata = isset($_GET['id']) ? intval($_GET['id']) : 1; 

// 2. Logika bypass data wisata berdasarkan ID (Menyelamatkan dari error database)
if ($id_wisata == 1) {
    $nama_paket  = "Paket Tour Danau Toba";
    $harga_raw   = 1500000;
    $gambar_link = "assets/img/Danau_Toba.webp";
    $kategori    = "Wisata Alam";
} else if ($id_wisata == 2) {
    $nama_paket  = "Paket Tour Asahan & Kisaran (Masjid Agung)";
    $harga_raw   = 250000;
    $gambar_link = "assets/img/Masjid_Agung_Kisaran.jpg";
    $kategori    = "Wisata Alam";
} else if ($id_wisata == 3) {
    $nama_paket  = "Paket Tour Pematangsiantar (Sidamanik)";
    $harga_raw   = 450000;
    $gambar_link = "assets/img/teh_sidamanik.jpg";
    $kategori    = "Wisata Alam";
} else if ($id_wisata == 4) {
    $nama_paket  = "Paket Tour Air Terjun Asahan";
    $harga_raw   = 200000;
    $gambar_link = "assets/img/bagus.jpeg";
    $kategori    = "Wisata Alam";
} else if ($id_wisata == 5) {
    $nama_paket  = "Paket Tour Hillpark Berastagi";
    $harga_raw   = 900000;
    $gambar_link = "assets/img/raja_batak.jpg";
    $kategori    = "Paket Keluarga";
} else if ($id_wisata == 6) {
    $nama_paket  = "Paket Tour Wisata Tinggi Raja";
    $harga_raw   = 14000;
    $gambar_link = "assets/img/panas_tinggi_raja.jpg";
    $kategori    = "Paket Keluarga";
} else if ($id_wisata == 7) {
    $nama_paket  ="Paket Tour Kebun Binatang";
    $harga_raw   = 15000;
    $gambar_link = "assets/img/kebun-binatang-medan.jpg";
    $kategori    = "Wisata Alam";
} else if ($id_wisata == 8) {
    $nama_paket  = "Paket Tour Istana Maimun";
    $harga_raw   = 50000;
    $gambar_link = "assets/img/Istana-Maimun.jpg";
    $kategori    = "Wisata Sejarah";
} else {
    $nama_paket  = "Paket Tour Pilihan Wisata";
    $harga_raw   = 1000000;
    $gambar_link = "assets/img/Danau_Toba.webp";
    $kategori    = "Wisata Alam";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - <?php echo $nama_paket; ?></title>
    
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
            --border-color: rgba(18, 70, 67, 0.08);
        }

        body {
            background-color: var(--bg-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
        }

        .main-app-frame {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .checkout-header {
            margin-bottom: 30px;
        }

        .checkout-card {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(18, 70, 67, 0.03);
            padding: 30px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--teal-dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--orange-accent);
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .form-control-custom {
            background-color: #fcfbfa;
            border: 1px solid rgba(18, 70, 67, 0.15);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: var(--teal-primary);
            box-shadow: 0 0 0 4px rgba(18, 70, 67, 0.1);
            outline: none;
        }

        .sticky-summary-card {
            position: sticky;
            top: 30px;
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid var(--border-color);
            box-shadow: 0 15px 40px rgba(18, 70, 67, 0.05);
            overflow: hidden;
        }

        .summary-hero-img {
            height: 140px;
            width: 100%;
            object-fit: cover;
        }

        .summary-body {
            padding: 25px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .total-price-box {
            background: rgba(18, 70, 67, 0.04);
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
        }

        .btn-order-submit {
            background: var(--teal-primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 15px;
            font-weight: 700;
            font-size: 15px;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .btn-order-submit:hover {
            background: var(--orange-accent);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(217, 119, 36, 0.2);
        }

        @media (max-width: 991.98px) {
            .sticky-summary-card {
                position: relative;
                top: 0;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>

<div class="main-app-frame">
    
    <div class="checkout-header d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold m-0" style="color: var(--teal-dark); font-size: 24px;">Isi Data Pemesanan</h2>
            <p class="text-muted small m-0">Sedikit lagi petualangan serumu akan segera siap!</p>
        </div>
        <a href="destinasi.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="simpan_pesanan.php" method="POST">
        <input type="hidden" name="id_paket" value="<?php echo $id_wisata; ?>">
        <input type="hidden" id="harga_satuan" value="<?php echo $harga_raw; ?>">

        <div class="row g-4">
            
            <div class="col-lg-8">
                
                <div class="checkout-card">
                    <div class="section-title">
                        <i class="bi bi-person-lines-fill"></i> Informasi Kontak Pemesan
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap Sesuai KTP</label>
                            <input type="text" name="nama_pemesan" class="form-control-custom w-100" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor WhatsApp Aktif</label>
                            <input type="tel" name="no_whatsapp" class="form-control-custom w-100" placeholder="Contoh: 081234567890" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" name="email_pemesan" class="form-control-custom w-100" placeholder="Contoh: budi@gmail.com" required>
                        </div>
                    </div>
                </div>

                <div class="checkout-card">
                    <div class="section-title">
                        <i class="bi bi-calendar-check-fill"></i> Detail Rencana Perjalanan
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Keberangkatan</label>
                            <input type="date" name="tanggal_pergi" class="form-control-custom w-100" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Peserta </label>
                            <input type="number" id="jumlah_pax" name="jumlah_pax" class="form-control-custom w-100" min="1" value="1" required oninput="hitungTotal()">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Catatan Tambahan Khusus (Opsional)</label>
                            <textarea name="catatan_khusus" class="form-control-custom w-100" rows="3" placeholder="Contoh: Request menu makanan vegetarian, jemput di stasiun Kisaran, dll."></textarea>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="sticky-summary-card">
                    <img src="<?php echo $gambar_link; ?>" class="summary-hero-img" alt="Thumbnail Wisata">
                    
                    <div class="summary-body">
                        <span class="badge bg-success-subtle text-success mb-2" style="font-size: 11px; font-weight: 600;"><?php echo $kategori; ?></span>
                        <h5 class="fw-bold mb-3" style="color: var(--teal-dark); font-size: 16px; line-height: 1.4;"><?php echo $nama_paket; ?></h5>
                        
                        <hr style="border-color: var(--border-color); margin: 15px 0;">
                        
                        <div class="price-row text-secondary">
                            <span>Harga Satuan (1 orang)</span>
                            <span class="fw-semibold text-dark">Rp <?php echo number_format($harga_raw, 0, ',', '.'); ?></span>
                        </div>
                        <div class="price-row text-secondary">
                            <span>Kuantitas Peserta</span>
                            <span id="display_pax" class="fw-semibold text-dark">1 Pax</span>
                        </div>
                        
                        <div class="total-price-box d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase tracking-wider d-block" style="font-size: 9px; font-weight: 700; color: var(--text-muted); letter-spacing: 0.5px;">Total Pembayaran</span>
                                <h4 id="display_total" class="fw-extrabold m-0" style="color: var(--teal-primary); font-weight: 800; font-size: 20px;">Rp <?php echo number_format($harga_raw, 0, ',', '.'); ?></h4>
                            </div>
                            <span class="badge bg-warning-subtle text-warning-dominant border border-warning-subtle px-2 py-1" style="font-size: 10px; color:#a15c0f;">All In</span>
                        </div>

                        <button type="submit" name="btn_bayar" class="btn-order-submit shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-shield-lock-fill"></i> Konfirmasi & Pesan
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>

<script>
function hitungTotal() {
    const hargaSatuan = parseInt(document.getElementById('harga_satuan').value);
    let jumlahPax = parseInt(document.getElementById('jumlah_pax').value);

    if (isNaN(jumlahPax) || jumlahPax < 1) {
        jumlahPax = 1;
    }

    const totalHarga = hargaSatuan * jumlahPax;

    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    });

    document.getElementById('display_pax').innerText = jumlahPax + " Pax";
    document.getElementById('display_total').innerText = formatter.format(totalHarga).replace("IDR", "Rp");
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
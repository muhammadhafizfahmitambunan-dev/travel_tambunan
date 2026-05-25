<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kontak Kami - TravelGo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f7f3ed; color: #2d3748; font-family: 'Segoe UI', sans-serif; }
        .kontak-wrapper { background: white; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); overflow: hidden; }
        .info-panel { background: linear-gradient(135deg, #1a365d 0%, #2b5797 100%); color: white; padding: 40px; }
        .form-panel { padding: 40px; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container my-5">
    <div class="kontak-wrapper">
        <div class="row g-0">
            <div class="col-lg-5 info-panel d-flex flex-column justify-content-between">
                <div>
                    <h3 class="fw-bold text-white mb-3">Informasi Kontak</h3>
                    <p class="opacity-75 small lh-lg">Hubungi tim customer support kami jika kamu memiliki keluhan, kendala transaksi, atau pertanyaan kustom paket.</p>
                    
                    <div class="d-flex flex-column gap-3 mt-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-telephone-fill fs-5"></i>
                            <span class="small">(021) 8234-5678</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-envelope-fill fs-5"></i>
                            <span class="small">support@travelgo.com</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                            <span class="small">Jl. Jenderal Sudirman No. 29, Jakarta</span>
                        </div>
                    </div>
                </div>
                <div class="mt-5 pt-3 border-top border-white-50 text-white-50 small">
                    Operasional Resmi: Senin - Minggu (24 Jam Penuh)
                </div>
            </div>

            <div class="col-lg-7 form-panel">
                <h4 class="fw-bold text-dark mb-4">Kirim Pesan Langsung</h4>
                <form action="#" method="POST" onsubmit="alert('Pesan Anda berhasil dikirim! Tim kami akan segera membalas email Anda.'); return false;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control rounded-3 p-2.5" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Alamat Email</label>
                            <input type="email" class="form-control rounded-3 p-2.5" placeholder="budi@gmail.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">Subjek Keluhan</label>
                            <input type="text" class="form-control rounded-3 p-2.5" placeholder="Pertanyaan Mengenai Pembayaran" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">Isi Pesan Anda</label>
                            <textarea class="form-control rounded-3" rows="4" placeholder="Tuliskan keluhan atau detail pesanan Anda di sini..." required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-bold text-white rounded-pill" style="background: linear-gradient(135deg, #1a365d 0%, #2b5797 100%); border:none;">
                                <i class="bi bi-send me-2"></i>Kirim Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
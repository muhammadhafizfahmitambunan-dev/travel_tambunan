<?php
include 'koneksi.php';

// Pastikan data dikirim melalui metode POST dari form proses_pesan.php
if (isset($_POST['btn_bayar'])) {
    // Ambil dan bersihkan data inputan user
    $id_paket        = intval($_POST['id_paket']);
    $nama_pemesan    = mysqli_real_escape_string($koneksi, $_POST['nama_pemesan']);
    $no_whatsapp     = mysqli_real_escape_string($koneksi, $_POST['no_whatsapp']);
    $email_pemesan   = mysqli_real_escape_string($koneksi, $_POST['email_pemesan']);
   $tanggal_pergi   = mysqli_real_escape_string($koneksi, $_POST['tanggal_pergi']);
    $jumlah_pax      = intval($_POST['jumlah_pax']);
    $catatan_khusus  = mysqli_real_escape_string($koneksi, $_POST['catatan_khusus']);

    // 1. Ambil data harga paket dari database untuk validasi nominal original di server
    $query_paket = "SELECT * FROM tbl_paket_wisata WHERE id_paket = $id_paket";
    $result_paket = mysqli_query($koneksi, $query_paket);
    
    if (!$result_paket || mysqli_num_rows($result_paket) == 0) {
        die("<script>alert('Paket wisata tidak valid!'); window.location='index.php';</script>");
    }
    
    $paket = mysqli_fetch_array($result_paket);
    $harga_satuan = $paket['harga_mulai'];
    $nama_paket   = $paket['nama_paket'];
    
    // Hitung total harga riil di server
    $total_bayar = $harga_satuan * $jumlah_pax;
    $nomor_invoice = "TGO-" . strtoupper(substr(md5(time()), 0, 6));

    /* 2. PROSES INSERT KE DATABASE 
       Catatan: Sesuaikan nama tabel & kolom di bawah ini jika struktur tabel pesananmu berbeda.
       Jika kamu belum membuat tabelnya, kode ini akan tetap menampilkan struk invoice simulasi premium.
    */
    $sukses_simpan = true;
    // Contoh Query Insert asli (bisa diaktifkan jika tabelnya sudah siap):
    /*
    $query_insert = "INSERT INTO tbl_pesanan (no_invoice, id_paket, nama_pemesan, no_whatsapp, email, tanggal_keberangkatan, jumlah_pax, total_bayar, catatan, status_bayar) 
                     VALUES ('$nomor_invoice', '$id_paket', '$nama_pemesan', '$no_whatsapp', '$email_pemesan', '$tanggal_pergi', '$jumlah_pax', '$total_bayar', '$catatan_khusus', 'Pending')";
    $sukses_simpan = mysqli_query($koneksi, $query_insert);
    */

} else {
    // Jika diakses langsung tanpa form, kembalikan ke index
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan #<?php echo $nomor_invoice; ?></title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --bg-main: #f9f6f0;
            --teal-primary: #124643;
            --teal-dark: #0a2220;
            --orange-accent: #d97724;
            --text-dark: #1a202c;
            --text-muted: #718096;
            --card-bg: #ffffff;
        }

        body {
            background-color: var(--bg-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            padding: 40px 20px;
        }

        .invoice-wrapper {
            max-width: 600://;
            max-width: 580px;
            margin: 0 auto;
        }

        /* Card Receipt Style */
        .receipt-card {
            background: var(--card-bg);
            border-radius: 24px;
            border: 1px solid rgba(18, 70, 67, 0.08);
            box-shadow: 0 15px 40px rgba(18, 70, 67, 0.04);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        /* Hiasan Guntingan Tiket/Nota Ringan di Bawah Card */
        .receipt-card::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            right: 0;
            height: 4px;
            background-image: linear-gradient(135deg, var(--teal-primary) 25%, transparent 25%), linear-gradient(225deg, var(--teal-primary) 25%, transparent 25%);
            background-size: 8px 8px;
        }

        .success-icon-box {
            width: 72px;
            height: 72px;
            background: rgba(18, 70, 67, 0.06);
            color: var(--teal-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px auto;
        }

        .invoice-id {
            font-size: 13px;
            font-weight: 700;
            color: var(--orange-accent);
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(219, 119, 36, 0.08);
            padding: 4px 14px;
            border-radius: 30px;
            display: inline-block;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 14px;
            font-size: 13.5px;
        }

        .info-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .info-value {
            color: var(--text-dark);
            font-weight: 600;
            text-align: right;
        }

        .divider-dashed {
            border-top: 1px dashed rgba(18, 70, 67, 0.15);
            margin: 20px 0;
        }

        .grand-total-box {
            background-color: #fdfaf4;
            border: 1px solid rgba(217, 119, 36, 0.15);
            border-radius: 14px;
            padding: 16px;
            margin-top: 25px;
        }

        /* Button Variant */
        .btn-whatsapp {
            background-color: #25d366;
            color: white;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            padding: 14px;
            transition: all 0.3s ease;
        }
        .btn-whatsapp:hover {
            background-color: #20ba59;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.25);
        }

        .btn-secondary-custom {
            background-color: rgba(18, 70, 67, 0.05);
            color: var(--teal-primary);
            font-weight: 600;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .btn-secondary-custom:hover {
            background-color: rgba(18, 70, 67, 0.1);
            color: var(--teal-dark);
        }

        /* Pengaturan Cetak Media */
        @media print {
            body { background: white; padding: 0; }
            .receipt-card { box-shadow: none; border: none; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="invoice-wrapper">

    <?php if ($sukses_simpan): ?>
        <div class="receipt-card text-center">
            
            <div class="success-icon-box">
                <i class="bi bi-check2-circle"></i>
            </div>
            
            <h4 class="fw-bold mb-1" style="color: var(--teal-dark);">Pemesanan Berhasil!</h4>
            <p class="text-muted small mb-3">Silakan simpan e-receipt ini sebagai bukti pemesanan tiket Anda.</p>
            
            <div class="invoice-id mb-4">Kode Booking: <?php echo $nomor_invoice; ?></div>

            <div class="text-start mt-2">
                <h6 class="fw-bold mb-3" style="color: var(--teal-primary); font-size:14px;"><i class="bi bi-info-circle-fill me-2"></i>Detail Perjalanan</h6>
                
                <div class="info-row">
                    <span class="info-label">Paket Wisata</span>
                    <span class="info-value text-wrap" style="max-width: 280px;"><?php echo $nama_paket; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Berangkat</span>
                    <span class="info-value"><?php echo date('d F Y', strtotime($tanggal_pergi)); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jumlah Peserta</span>
                    <span class="info-value"><?php echo $jumlah_pax; ?> Pax</span>
                </div>

                <div class="divider-dashed"></div>
                
                <h6 class="fw-bold mb-3" style="color: var(--teal-primary); font-size:14px;"><i class="bi bi-person-bounding-box me-2"></i>Data Pemesan</h6>
                
                <div class="info-row">
                    <span class="info-label">Nama Pelanggan</span>
                    <span class="info-value"><?php echo $nama_pemesan; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nomor WhatsApp</span>
                    <span class="info-value"><?php echo $no_whatsapp; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?php echo $email_pemesan; ?></span>
                </div>
                
                <?php if(!empty($catatan_khusus)): ?>
                <div class="info-row">
                    <span class="info-label">Catatan Tambahan</span>
                    <span class="info-value text-muted fw-normal italic" style="max-width: 250px; font-style: italic;">"<?php echo $catatan_khusus; ?>"</span>
                </div>
                <?php endif; ?>

                <div class="grand-total-box d-flex justify-content-between align-items-center">
                    <div>
                        <span style="font-size: 11px; font-weight:600; color: var(--text-muted); text-transform: uppercase;">Total Pembayaran</span>
                        <h3 class="fw-bold m-0" style="color: var(--orange-accent); font-weight:800; font-size:22px;">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></h3>
                    </div>
                    <span class="badge bg-success text-white px-3 py-2 rounded-pill" style="font-size: 11px; font-weight:600;">Status: PENDING</span>
                </div>
            </div>

            <div class="mt-4 pt-2 d-grid gap-2 no-print">
                <?php
                // Menyusun teks template otomatis kirim ke WA Admin TravelGo
                $text_wa = "Halo Admin TravelGo, saya ingin melakukan konfirmasi pembayaran tiket %0A%0A"
                         . "*Kode Booking:* " . $nomor_invoice . "%0A"
                         . "*Paket Wisata:* " . $nama_paket . "%0A"
                         . "*Nama Pemesan:* " . $nama_pemesan . "%0A"
                         . "*Jumlah Peserta:* " . $jumlah_pax . " Pax%0A"
                         . "*Total Biaya:* Rp " . number_format($total_bayar, 0, ',', '.') . "%0A%0A"
                         . "Mohon info detail rekening pembayarannya ya min. Terima kasih!";
                ?>
                <a href="https://api.whatsapp.com/send?phone=085372572238text=<?php echo $text_wa; ?>" target="_blank" class="btn btn-whatsapp d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-whatsapp"></i> Konfirmasi ke WhatsApp Admin
                </a>

                <div class="row g-2 mt-1">
                    <div class="col-6">
                        <button onclick="window.print()" class="btn btn-secondary-custom w-100">
                            <i class="bi bi-printer-fill me-1"></i> Cetak Struk
                        </button>
                    </div>
                    <div class="col-6">
                        <a href="index.php" class="btn btn-secondary-custom w-100">
                            <i class="bi bi-house-door-fill me-1"></i> Ke Beranda
                        </a>
                    </div>
                </div>
            </div>

        </div>
    <?php else: ?>
        <div class="alert alert-danger rounded-4 p-4 text-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-1 d-block mb-2"></i>
            <h5 class="fw-bold">Gagal Memproses Pemesanan</h5>
            <p class="small m-0">Terjadi gangguan koneksi pada server database kami. Silakan coba beberapa saat lagi atau hubungi tim teknis.</p>
            <a href="index.php" class="btn btn-dark btn-sm rounded-pill mt-3 px-4">Kembali Ke Beranda</a>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php 
include 'koneksi.php';

// Catatan: Ganti nilai ini sesuai dengan session login user Anda (contoh: $_SESSION['id_user'])
$id_user = 1; 

// Menangkap data kiriman dari form pencarian / halaman sebelumnya (jika ada)
$id_paket        = isset($_GET['id']) ? intval($_GET['id']) : (isset($_GET['id_paket']) ? intval($_GET['id_paket']) : 0);
$tanggal_checkin = isset($_GET['checkin']) ? $_GET['checkin'] : '';
$tanggal_checkout = isset($_GET['checkout']) ? $_GET['checkout'] : '';
$tamu_dewasa     = isset($_GET['tamu_dewasa']) ? intval($_GET['tamu_dewasa']) : 1;
$tamu_anak       = isset($_GET['tamu_anak']) ? intval($_GET['tamu_anak']) : 0;

// JIKA ID PAKET KOSONG (TUJUAN TIDAK DIISI), LANGSUNG DI DIALIKAN KE INDEX.PHP
if ($id_paket == 0) {
    echo "<script>alert('Silahkan pilih tujuan paket wisata terlebih dahulu!'); window.location.href='index.php';</script>";
    exit;
}

// Ambil detail paket berdasarkan id_paket jika id_paket ada
$query_paket = "SELECT * FROM tbl_paket_wisata WHERE id_paket = '$id_paket'";
$data_paket  = mysqli_query($koneksi, $query_paket);

// Jika id_paket tidak terdaftar di database, kembalikan juga ke index.php
if (!$data_paket || mysqli_num_rows($data_paket) == 0) {
    echo "<script>alert('Paket wisata tidak ditemukan!'); window.location.href='index.php';</script>";
    exit;
}

$paket = mysqli_fetch_assoc($data_paket);

// Logika penentuan gambar sesuai dengan paket.php Anda
$nama_wisata = strtolower($paket['nama_paket']);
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
    $gambar_link = "assets/img/danau_toba.jpg"; 
}

// Proses simpan data booking ke database jika tombol dipencet
if (isset($_POST['proses_booking'])) {
    $id_paket_post     = $_POST['id_paket'];
    $tgl_checkin_post  = $_POST['tanggal_checkin'];
    $tgl_checkout_post = $_POST['tanggal_checkout'];
    $dewasa_post       = intval($_POST['tamu_dewasa']);
    $anak_post         = intval($_POST['tamu_anak']);
    
    // Hitung total harga berdasarkan jumlah tamu (dewasa + anak) dikalikan harga paket
    $harga_paket       = $paket['harga_mulai'];
    $total_tamu        = $dewasa_post + $anak_post;
    $total_harga       = $harga_paket * $total_tamu;
    
    $status_bayar      = 'pending';
    $tanggal_booking   = date('Y-m-d H:i:s');

    // Query insert disesuaikan persis dengan susunan tbl_pemesanan di database Anda
    $query_insert = "INSERT INTO tbl_pemesanan (id_user, id_paket, tanggal_checkin, tanggal_checkout, tamu_dewasa, tamu_anak, total_harga, status_bayar, tanggal_booking) 
                     VALUES ('$id_user', '$id_paket_post', '$tgl_checkin_post', '$tgl_checkout_post', '$dewasa_post', '$anak_post', '$total_harga', '$status_bayar', '$tanggal_booking')";

    if (mysqli_query($koneksi, $query_insert)) {
        echo "<script>alert('Booking berhasil dibuat! Status: Pending.'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses booking: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan - TravelGo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f7f3ed; color: #2d3748; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 20px; background: white; box-shadow: 0 4px 25px rgba(0,0,0,0.02); }
        .btn-booking { background: #124643; border: none; color: white; font-weight: 600; border-radius: 10px; padding: 12px; }
        .btn-booking:hover { background: #0b2e2c; color: white; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-custom p-4">
                <h4 class="fw-bold mb-4 text-dark"><i class="bi bi-file-earmark-text me-2"></i>Formulir Pemesanan</h4>
                
                <form action="" method="POST">
                    <input type="hidden" name="id_paket" value="<?php echo $id_paket; ?>">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Tanggal Check-In</label>
                            <input type="date" name="tanggal_checkin" class="form-control form-control-lg" style="border-radius: 10px;" value="<?php echo $tanggal_checkin; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Tanggal Check-Out</label>
                            <input type="date" name="tanggal_checkout" class="form-control form-control-lg" style="border-radius: 10px;" value="<?php echo $tanggal_checkout; ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Tamu Dewasa</label>
                            <input type="number" id="tamu_dewasa" name="tamu_dewasa" class="form-control form-control-lg" min="1" style="border-radius: 10px;" value="<?php echo $tamu_dewasa; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Tamu Anak-Anak</label>
                            <input type="number" id="tamu_anak" name="tamu_anak" class="form-control form-control-lg" min="0" style="border-radius: 10px;" value="<?php echo $tamu_anak; ?>" required>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="p-3 bg-light rounded-3 mb-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-secondary small d-block">Estimasi Total Harga</span>
                                    <span class="fw-bold text-success fs-4" id="display_total">Rp 0</span>
                                </div>
                                <i class="bi bi-wallet2 text-secondary fs-3"></i>
                            </div>
                            <button type="submit" name="proses_booking" class="btn btn-booking w-100 fs-6">Konfirmasi & Pesan Sekarang</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-custom overflow-hidden">
                <img src="<?php echo $gambar_link; ?>" class="w-100 object-fit-cover" style="height: 220px;" alt="Detail Wisata">
                <div class="card-body p-4">
                    <span class="badge bg-success-subtle text-success mb-2"><?php echo $paket['tagline_katagori']; ?></span>
                    <h5 class="fw-bold text-dark mb-2"><?php echo $paket['nama_paket']; ?></h5>
                    <p class="text-muted small mb-3"><i class="bi bi-tags-fill me-1 text-success"></i> Harga Dasar: Rp <?php echo number_format($paket['harga_mulai'], 0, ',', '.'); ?> / Orang</p>
                    <hr class="text-secondary opacity-25">
                    <div class="small text-secondary">
                        <p class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Fasilitas Bintang Lima</p>
                        <p class="mb-0"><i class="bi bi-check-circle-fill text-success me-2"></i>Konfirmasi Instan via Sistem</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    const hargaDasar = <?php echo $paket['harga_mulai']; ?>;
    const inputDewasa = document.getElementById('tamu_dewasa');
    const inputAnak = document.getElementById('tamu_anak');
    const displayTotal = document.getElementById('display_total');

    function hitungTotal() {
        const dewasa = parseInt(inputDewasa.value) || 0;
        const anak = parseInt(inputAnak.value) || 0;
        const totalTamu = dewasa + anak;
        const totalHarga = hargaDasar * totalTamu;

        displayTotal.innerText = 'Rp ' + totalHarga.toLocaleString('id-ID');
    }

    inputDewasa.addEventListener('input', hitungTotal);
    inputAnak.addEventListener('input', hitungTotal);
    window.addEventListener('DOMContentLoaded', hitungTotal);
</script>

</body>
</html>
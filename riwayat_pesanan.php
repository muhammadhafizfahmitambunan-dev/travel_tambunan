<?php 
include 'koneksi.php';

// Menyesuaikan dengan session login user Anda (Sama dengan pemesanan.php)
$id_user = 1; 

// Query untuk mengambil riwayat pemesanan milik user beserta detail paket wisatanya
$query_riwayat = "SELECT p.*, w.nama_paket, w.harga_mulai, w.tagline_katagori 
                  FROM tbl_pemesanan p 
                  JOIN tbl_paket_wisata w ON p.id_paket = w.id_paket 
                  WHERE p.id_user = '$id_user' 
                  ORDER BY p.tanggal_booking DESC";

$result_riwayat = mysqli_query($koneksi, $query_riwayat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - TravelGo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f7f3ed; color: #2d3748; font-family: 'Segoe UI', sans-serif; }
        .card-custom { border: none; border-radius: 20px; background: white; box-shadow: 0 4px 25px rgba(0,0,0,0.02); }
        .badge-status { padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; }
        .bg-pending { background-color: #fef3c7; color: #d97706; }
        .bg-success-custom { background-color: #d1fae5; color: #059669; }
        .bg-danger-custom { background-color: #fee2e2; color: #dc2626; }
        .table-responsive { border-radius: 15px; overflow: hidden; }
        .btn-detail { background: #124643; border: none; color: white; border-radius: 8px; }
        .btn-detail:hover { background: #0b2e2c; color: white; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h3 class="fw-bold text-dark"><i class="bi bi-clock-history me-2 text-success"></i>Riwayat Pesanan Anda</h3>
            <p class="text-secondary mb-0">Pantau status reservasi dan detail perjalanan paket wisata Anda di sini.</p>
        </div>
    </div>

    <div class="card card-custom p-4">
        <?php if (mysqli_num_rows($result_riwayat) > 0): ?>
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-3">Tanggal Booking</th>
                            <th>Paket Wisata</th>
                            <th>Jadwal Perjalanan</th>
                            <th>Jumlah Tamu</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result_riwayat)): ?>
                            <tr>
                                <td class="ps-3">
                                    <span class="small text-secondary"><?php echo date('d M Y, H:i', strtotime($row['tanggal_booking'])); ?> WIB</span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success mb-1"><?php echo $row['tagline_katagori']; ?></span>
                                    <div class="fw-bold text-dark"><?php echo $row['nama_paket']; ?></div>
                                </td>
                                <td>
                                    <div class="small"><i class="bi bi-calendar2-check text-muted me-1"></i> <?php echo date('d M Y', strtotime($row['tanggal_checkin'])); ?></div>
                                    <div class="small text-muted"><i class="bi bi-arrow-right-short me-1"></i> s/d <?php echo date('d M Y', strtotime($row['tanggal_checkout'])); ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?php echo $row['tamu_dewasa']; ?> Dws <?php if($row['tamu_anak'] > 0) echo " / " . $row['tamu_anak'] . " Anak"; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></span>
                                </td>
                                <td>
                                    <?php 
                                    $status = strtolower($row['status_bayar']);
                                    if ($status == 'pending') {
                                        echo '<span class="badge-status bg-pending"><i class="bi bi-hourglass-split me-1"></i>Pending</span>';
                                    } elseif ($status == 'lunas' || $status == 'success') {
                                        echo '<span class="badge-status bg-success-custom"><i class="bi bi-check-circle-fill me-1"></i>Lunas</span>';
                                    } else {
                                        echo '<span class="badge-status bg-danger-custom"><i class="bi bi-x-circle-fill me-1"></i>Batal</span>';
                                    }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-detail btn-sm px-3" onclick="alert('Fitur detail invoice dalam pengembangan.')"><i class="bi bi-receipt me-1"></i> Detail</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-block d-md-none">
                <?php 
                // Reset pointer data kembali ke awal untuk loop versi mobile
                mysqli_data_seek($result_riwayat, 0); 
                while ($row = mysqli_fetch_assoc($result_riwayat)): 
                ?>
                    <div class="card border rounded-3 p-3 mb-3 shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="small text-muted"><?php echo date('d M Y, H:i', strtotime($row['tanggal_booking'])); ?></span>
                            <?php 
                            $status = strtolower($row['status_bayar']);
                            if ($status == 'pending') {
                                echo '<span class="badge-status bg-pending py-1 px-2"><i class="bi bi-hourglass-split me-1"></i>Pending</span>';
                            } elseif ($status == 'lunas' || $status == 'success') {
                                echo '<span class="badge-status bg-success-custom py-1 px-2"><i class="bi bi-check-circle-fill me-1"></i>Lunas</span>';
                            } else {
                                echo '<span class="badge-status bg-danger-custom py-1 px-2"><i class="bi bi-x-circle-fill me-1"></i>Batal</span>';
                            }
                            ?>
                        </div>
                        <span class="badge bg-success-subtle text-success mb-1 align-self-start" style="font-size: 0.75rem;"><?php echo $row['tagline_katagori']; ?></span>
                        <h6 class="fw-bold text-dark mb-2"><?php echo $row['nama_paket']; ?></h6>
                        
                        <div class="bg-light p-2 rounded-2 mb-3 small">
                            <div class="mb-1"><strong>Check-In:</strong> <?php echo date('d M Y', strtotime($row['tanggal_checkin'])); ?></div>
                            <div class="mb-1"><strong>Check-Out:</strong> <?php echo date('d M Y', strtotime($row['tanggal_checkout'])); ?></div>
                            <div><strong>Tamu:</strong> <?php echo $row['tamu_dewasa']; ?> Dewasa, <?php echo $row['tamu_anak']; ?> Anak</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <div>
                                <span class="text-secondary small d-block">Total Bayar:</span>
                                <span class="fw-bold text-success fs-5">Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></span>
                            </div>
                            <button class="btn btn-detail btn-sm px-3" onclick="alert('Fitur detail invoice dalam pengembangan.')"><i class="bi bi-receipt me-1"></i> Detail</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-folder-x text-secondary opacity-50" style="font-size: 4rem;"></i>
                <h5 class="fw-bold mt-3 text-dark">Belum Ada Riwayat Pemesanan</h5>
                <p class="text-muted small mx-auto" style="max-width: 360px;">Anda belum melakukan pemesanan paket wisata apapun. Silahkan cari destinasi impian Anda sekarang!</p>
                <a href="index.php" class="btn btn-success rounded-3 px-4 py-2 mt-2" style="background: #124643; border: none;">Cari Paket Wisata</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
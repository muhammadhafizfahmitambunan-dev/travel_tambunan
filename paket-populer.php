<?php
// Pastikan koneksi tersedia jika file ini di-include
include_once 'koneksi.php'; 
?>
<section id="paket-populer" class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark m-0">Paket Wisata Populer</h4>
            <a href="paket.php" class="text-decoration-none text-muted small fw-bold">Lihat semua <i class="bi bi-chevron-right"></i></a>
        </div>

        <div class="row g-4">
            <?php
            // Mengambil data dari tbl_paket_wisata
            $query = "SELECT * FROM tbl_paket_wisata ORDER BY id_paket DESC LIMIT 4";
            $data = mysqli_query($koneksi, $query);
            
            if($data && mysqli_num_rows($data) > 0) {
                while($d = mysqli_fetch_array($data)){
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="card card-wisata h-100">
                    <div style="height: 180px; position: relative;">
                        <span class="position-absolute top-0 end-0 m-3 h6 shadow-sm cursor-pointer"><i class="bi bi-heart-fill heart-icon"></i></span>
                        <img src="img/<?php echo $d['gambar_paket']; ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo $d['nama_paket']; ?>" onerror="this.src='https://images.unsplash.com/photo-1539650116574-8efeb43e2750?auto=format&fit=crop&w=500&q=80'">
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between p-3">
                        <div>
                            <h6 class="fw-bold text-dark mb-1"><?php echo $d['nama_paket']; ?></h6>
                            <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?php echo $d['tagline_katagori']; ?></p>
                        </div>
                        <div>
                            <p class="small text-muted mb-0" style="font-size: 11px;">Mulai dari</p>
                            <h5 class="fw-bold text-dark mb-3">Rp <?php echo number_format($d['harga_mulai'], 0, ',', '.'); ?></h5>
                            <a href="detail.php?id=<?php echo $d['id_paket']; ?>" class="btn btn-detail w-100">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                }
            } else {
                echo '<div class="col-12 text-center text-muted py-5">
                        <i class="bi bi-database-exclamation display-4 text-warning"></i>
                        <p class="mt-2">Sila pastikan tabel <b>tbl_paket_wisata</b> di database <b>dbtravel_29</b> sudah memiliki data sampel.</p>
                      </div>';
            }
            ?>
        </div>
    </div>
</section>
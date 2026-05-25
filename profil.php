<?php 
include 'koneksi.php'; 

// Simulasi data user log-in (Silakan sesuaikan dengan session login aslimu nanti)
// Contoh: $id_user = $_SESSION['id_user'];
$user_nama  = "User Akun";
$user_email = "userakun@gmail.com";
$user_hp    = "081234567890";
$user_level = "Member Premium";
$user_join  = "Mei 2026";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - TravelGo</title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --bg-main: #f9f6f0; /* Soft warm sand cream */
            --teal-primary: #124643; /* Deep luxurious teal */
            --teal-light: #1e5e5a;
            --teal-dark: #0a2220;
            --orange-accent: #d97724; /* Terracotta orange */
            --text-dark: #1a202c;
            --text-muted: #718096;
            --card-bg: #ffffff;
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body { 
            background-color: var(--bg-main); 
            color: var(--text-dark); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Profile Header Card */
        .profile-hero-card {
            background: linear-gradient(135deg, var(--teal-dark) 0%, var(--teal-primary) 100%);
            border-radius: 24px;
            color: #ffffff;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(18, 70, 67, 0.1);
            position: relative;
            overflow: hidden;
            margin-bottom: 35px;
        }

        .profile-hero-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
        }

        .avatar-huge-circle {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #ffffff 0%, #e2e8f0; 100%);
            color: var(--teal-primary);
            font-size: 36px;
            font-weight: 800;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border: 4px solid rgba(255, 255, 255, 0.2);
        }

        .badge-status-glass {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 6px 14px;
            border-radius: 30px;
            display: inline-block;
        }

        /* Aesthetic Editorial Sidebar & Cards */
        .premium-card {
            background: #ffffff;
            border: 1px solid rgba(18, 70, 67, 0.04);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(18, 70, 67, 0.02);
            padding: 30px;
            margin-bottom: 24px;
        }

        .card-title-premium {
            font-size: 16px;
            font-weight: 700;
            color: var(--teal-dark);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-premium i {
            color: var(--orange-accent);
            font-size: 18px;
        }

        /* Form Styled Elements */
        .form-label-premium {
            font-size: 11px;
            font-weight: 700;
            color: var(--teal-primary);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .form-control-premium {
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            transition: var(--transition-smooth);
        }

        .form-control-premium:focus {
            background-color: #ffffff;
            border-color: var(--teal-primary);
            box-shadow: 0 0 0 4px rgba(18, 70, 67, 0.06);
        }

        /* Menu List Navigation Item */
        .profile-menu-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-radius: 12px;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
            transition: var(--transition-smooth);
        }

        .profile-menu-link i.icon-left {
            font-size: 16px;
            margin-right: 12px;
            color: var(--teal-primary);
            opacity: 0.8;
        }

        .profile-menu-link:hover, .profile-menu-link.active {
            background-color: rgba(18, 70, 67, 0.05);
            color: var(--teal-primary);
        }

        .profile-menu-link.text-danger:hover {
            background-color: #fff5f5;
            color: #e53e3e !important;
        }

        /* Custom Responsive Premium Table */
        .table-premium {
            margin: 0;
        }
        .table-premium th {
            background-color: #eae3d5 !important;
            color: var(--teal-dark);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border: none;
        }
        .table-premium td {
            padding: 16px;
            font-size: 13.5px;
            font-weight: 600;
            vertical-align: middle;
            border-bottom: 1px solid #edf2f7;
        }

        .btn-save-premium {
            background-color: var(--teal-primary);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-size: 14px;
            font-weight: 700;
            transition: var(--transition-smooth);
        }

        .btn-save-premium:hover {
            background-color: var(--orange-accent);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(217, 119, 36, 0.2);
        }

        /* Mobile Layout Optimizations */
        @media (max-width: 767.98px) {
            .profile-hero-card {
                padding: 24px;
                text-align: center;
                flex-direction: column;
                gap: 20px;
            }
            .avatar-huge-circle {
                margin: 0 auto;
            }
            .premium-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container my-5 pb-5">
    
    <div class="profile-hero-card d-flex align-items-center gap-4">
        <div>
            <div class="avatar-huge-circle"><?php echo substr($user_nama, 0, 1); ?></div>
        </div>
        <div class="flex-grow-1 text-md-start text-center">
            <div class="badge-status-glass mb-2"><i class="bi bi-shield-fill-check me-1"></i> <?php echo var_export($user_level, true); ?></div>
            <h2 class="fw-bold m-0 tracking-tight" style="font-size: 28px;"><?php echo var_export($user_nama, true); ?></h2>
            <p class="opacity-75 m-0 mt-1 small"><i class="bi bi-calendar-event me-1"></i> Anggota Sejak <?php echo var_export($user_join, true); ?></p>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-4 col-md-5">
            <div class="premium-card p-3">
                <div class="p-2">
                    <span class="text-uppercase tracking-wider opacity-50 fw-bold d-block mb-3" style="font-size: 10px; color: var(--teal-dark);">Navigasi Akun</span>
                    
                    <a href="profil.php" class="profile-menu-link active">
                        <span><i class="bi bi-person-bounding-box icon-left"></i> Pengaturan Profil</span>
                        <i class="bi bi-chevron-right small opacity-50"></i>
                    </a>
                    <a href="riwayat_pesanan.php" class="profile-menu-link">
                        <span><i class="bi bi-clock-history icon-left"></i> Riwayat Transaksi</span>
                        <i class="bi bi-chevron-right small opacity-50"></i>
                    </a>
                    <a href="bantuan.php" class="profile-menu-link">
                        <span><i class="bi bi-question-circle icon-left"></i> Pusat Bantuan</span>
                        <i class="bi bi-chevron-right small opacity-50"></i>
                    </a>
                    
                    <hr class="my-3 opacity-10">
                    
                    <a href="logout.php" class="profile-menu-link text-danger">
                        <span><i class="bi bi-box-arrow-right icon-left text-danger"></i> Keluar Sistem</span>
                        <i class="bi bi-chevron-right small opacity-50"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-7">
            
            <div class="premium-card">
                <h3 class="card-title-premium"><i class="bi bi-sliders"></i> Informasi Data Diri</h3>
                
                <form action="" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-premium">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-premium shadow-none" value="<?php echo var_export($user_nama, true); ?>" placeholder="Nama Lengkap Kamu">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-premium">Nomor WhatsApp</label>
                            <input type="text" class="form-control form-control-premium shadow-none" value="<?php echo var_export($user_hp, true); ?>" placeholder="Contoh: 0812345xxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label-premium">Alamat Email</label>
                            <input type="email" class="form-control form-control-premium shadow-none" value="<?php echo var_export($user_email, true); ?>" placeholder="alamatemail@gmail.com">
                        </div>
                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-save-premium">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="premium-card p-0 overflow-hidden">
                <div class="p-4 pb-0">
                    <h3 class="card-title-premium mb-3"><i class="bi bi-ticket-perforated"></i> Pesanan Terakhir</h3>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-premium align-middle">
                        <thead>
                            <tr>
                                <th>ID Paket</th>
                                <th>Destinasi</th>
                                <th>Tanggal Perjalanan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-secondary">#TG-9021</td>
                                <td><span class="text-dark fw-bold">Kebun Teh Sidamanik</span></td>
                                <td>28 Mei 2026</td>
                                <td><span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="border-radius:6px; font-size:11px;">Sukses</span></td>
                            </tr>
                            <tr>
                                <td class="text-secondary">#TG-8812</td>
                                <td><span class="text-dark fw-bold">Masjid Agung Kisaran</span></td>
                                <td>15 Apr 2026</td>
                                <td><span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" style="border-radius:6px; font-size:11px;">Selesai</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
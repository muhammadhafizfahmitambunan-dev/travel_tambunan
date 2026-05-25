<?php
// Deteksi nama file halaman aktif untuk menandai menu mana yang sedang dibuka (State Active)
$current_page = basename($_SERVER['PHP_SELF']);
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">

<style>
    :root {
        --tg-teal-primary: #124643; /* Deep luxurious teal */
        --tg-teal-light: #1e5e5a;
        --tg-teal-dark: #0a2220;
        --tg-orange-accent: #d97724; /* Muted aesthetic terracotta orange */
        --tg-text-dark: #1a202c;
        --tg-text-muted: #718096;
    }

    /* Navbar Glassmorphism Effect */
    .custom-navbar {
        background-color: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        box-shadow: 0 4px 30px rgba(18, 70, 67, 0.03);
        padding: 16px 0;
        border-bottom: 1px solid rgba(18, 70, 67, 0.06);
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
    }

    /* Brand Logo Design */
    .brand-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }
    .logo-icon-box {
        background: linear-gradient(135deg, var(--tg-teal-primary) 0%, var(--tg-teal-light) 100%);
        color: #ffffff;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(18, 70, 67, 0.2);
    }
    .brand-text {
        font-weight: 800;
        font-size: 21px;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, var(--tg-teal-dark) 30%, var(--tg-teal-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 0;
    }

    /* Navigation Menu Links */
    .custom-navbar .navbar-nav .nav-item {
        margin: 0 4px;
    }
    .custom-navbar .navbar-nav .nav-link {
        color: var(--tg-text-muted);
        font-weight: 600;
        font-size: 14.5px;
        padding: 8px 16px !important;
        border-radius: 8px;
        position: relative;
        transition: color 0.25s ease;
    }
    .custom-navbar .navbar-nav .nav-link:hover {
        color: var(--tg-teal-primary);
    }
    
    /* Active Link Indicator Layer */
    .custom-navbar .navbar-nav .nav-link.active {
        color: var(--tg-teal-primary) !important;
        background-color: rgba(18, 70, 67, 0.05);
    }
    .custom-navbar .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        bottom: 2px;
        left: 50%;
        transform: translateX(-50%) scaleX(0);
        width: 20px;
        height: 2px;
        background-color: var(--tg-orange-accent);
        border-radius: 2px;
        transition: transform 0.25s ease;
    }
    .custom-navbar .navbar-nav .nav-link.active::after,
    .custom-navbar .navbar-nav .nav-link:hover::after {
        transform: translateX(-50%) scaleX(1);
    }

    /* Hamburger Mobile Button */
    .navbar-toggler-custom {
        border: none;
        padding: 6px;
        color: var(--tg-teal-primary);
        font-size: 22px;
        transition: transform 0.2s ease;
    }
    .navbar-toggler-custom:focus {
        box-shadow: none;
    }
    .navbar-toggler-custom:not(.collapsed) {
        transform: rotate(90deg);
        color: var(--tg-orange-accent);
    }

    /* Right Action Bar & Profile Trigger */
    .nav-right-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .profile-dropdown-toggle {
        display: flex;
        align-items: center;
        gap: 8px;
        background: rgba(18, 70, 67, 0.04);
        border: 1px solid rgba(18, 70, 67, 0.06);
        padding: 6px 14px;
        border-radius: 20px;
        text-decoration: none;
        color: var(--tg-teal-dark);
        font-weight: 600;
        font-size: 13.5px;
        transition: all 0.25s ease;
    }
    .profile-dropdown-toggle:hover {
        background: rgba(18, 70, 67, 0.08);
        color: var(--tg-teal-primary);
        border-color: rgba(18, 70, 67, 0.15);
    }
    .profile-avatar-circle {
        width: 24px;
        height: 24px;
        background-color: var(--tg-teal-primary);
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
    }

    /* Premium Dropdown Menu Box */
    .dropdown-menu-premium {
        border: 1px solid rgba(18, 70, 67, 0.08) !important;
        border-radius: 16px !important;
        box-shadow: 0 10px 30px rgba(18, 70, 67, 0.08) !important;
        padding: 8px !important;
        margin-top: 10px !important;
        background-color: #ffffff;
    }
    .dropdown-item-premium {
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--tg-text-dark);
        transition: all 0.2s ease;
    }
    .dropdown-item-premium:hover {
        background-color: rgba(18, 70, 67, 0.05);
        color: var(--tg-teal-primary);
    }
    .dropdown-item-premium.text-danger:hover {
        background-color: #fff5f5;
        color: #e53e3e !important;
    }

    /* Mobile Adaptations */
    @media (max-width: 991.98px) {
        .custom-navbar {
            padding: 12px 0;
        }
        .navbar-collapse {
            background-color: #ffffff;
            margin-top: 12px;
            padding: 15px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid rgba(18, 70, 67, 0.05);
        }
        .custom-navbar .navbar-nav .nav-link {
            padding: 10px 14px !important;
        }
        .custom-navbar .navbar-nav .nav-link::after {
            display: none; /* Matikan efek garis bawah di versi HP agar tidak menumpuk */
        }
        .nav-right-actions {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid rgba(18, 70, 67, 0.06);
            width: 100%;
        }
        .profile-dropdown-toggle {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<nav class="navbar navbar-expand-lg custom-navbar fixed-top">
    <div class="container">
        
        <a class="brand-wrapper" href="index.php">
            <div class="logo-icon-box">
                <i class="bi bi-compass-fill"></i>
            </div>
            <h1 class="brand-text">TravelGo</h1>
        </a>

        <button class="navbar-toggler navbar-toggler-custom collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTravelGoMenu" aria-controls="navbarTravelGoMenu" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-grid-fill"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarTravelGoMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'paket.php') ? 'active' : ''; ?>" href="paket.php">Paket Wisata</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'promo.php') ? 'active' : ''; ?>" href="promo.php">Promo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'tentang.php') ? 'active' : ''; ?>" href="tentang.php">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'kontak.php') ? 'active' : ''; ?>" href="kontak.php">Kontak</a>
                </li>
            </ul>

            <div class="nav-right-actions">
                <div class="dropdown w-100">
                    <a href="#" class="profile-dropdown-toggle dropdown-toggle-split" id="profileMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="d-flex align-items-center gap-2">
                            <div class="profile-avatar-circle">U</div>
                            <span>User Akun</span>
                        </div>
                        <i class="bi bi-chevron-down small opacity-75"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium w-100" aria-labelledby="profileMenuDropdown">
                        <li>
                            <a class="dropdown-item dropdown-item-premium" href="profil.php">
                                <i class="bi bi-person-fill me-2 opacity-75"></i> Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item dropdown-item-premium" href="riwayat_pesanan.php">
                                <i class="bi bi-clock-history me-2 opacity-75"></i> Riwayat Transaksi
                            </a>
                        </li>
                        <li><hr class="dropdown-divider opacity-50 my-1" style="border-color: rgba(18, 70, 67, 0.08);"></li>
                        <li>
                            <a class="dropdown-item dropdown-item-premium text-danger" href="logout.php">
                                <i class="bi bi-box-arrow-right me-2 opacity-75"></i> Keluar Sistem
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</nav>

<div style="margin-top: 76px;" class="d-block"></div>
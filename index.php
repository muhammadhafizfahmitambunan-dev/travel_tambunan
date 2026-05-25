<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelGo - Jelajah Tanpa Batas</title>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --bg-main: #f9f6f0; /* Soft warm sand cream */
            --teal-primary: #124643; /* Deep luxurious teal */
            --teal-light: #1e5e5a;
            --teal-dark: #0a2220;
            --orange-accent: #d97724; /* Muted aesthetic terracotta orange */
            --text-dark: #1a202c;
            --text-muted: #718096;
            --card-bg: #ffffff;
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        html { 
            scroll-behavior: smooth; 
        }
        
        body {
            background-color: var(--bg-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        
        /* Main App Wrapper */
        .main-app-frame {
            max-width: 1440px;
            margin: 0 auto;
            background: var(--bg-main);
            padding: 24px;
        }

        /* Hero Split Premium Layout */
        .hero-outer-container {
            margin-top: 16px;
        }
        
        .hero-carousel-wrapper {
            position: relative;
            height: 520px;
            overflow: hidden;
            width: 100%;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(18, 70, 67, 0.05);
        }
        
        .hero-slide-item {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            z-index: 1;
            transform: scale(1.03);
            transition: opacity 1.2s ease-in-out, transform 1.2s ease-in-out;
        }
        
        .hero-slide-item.active {
            opacity: 1;
            z-index: 2;
            transform: scale(1);
        }
        
        .hero-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(90deg, rgba(10,34,32,0.85) 0%, rgba(18,70,67,0.4) 50%, rgba(249,246,240,0) 100%);
            z-index: 3;
        }
        
        .hero-content-box {
            position: absolute;
            top: 0; left: 0; width: 55%; height: 100%;
            z-index: 4;
            display: flex;
            align-items: center;
            padding-left: 80px;
            padding-right: 40px;
            color: #ffffff;
        }
        
        .hero-title {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -1px;
            margin-bottom: 18px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }
        
        .hero-subtitle {
            font-size: 1.15rem;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 35px;
            max-width: 500px;
        }
        
        .btn-cari-destinasi {
            background: #ffffff;
            color: var(--teal-primary);
            font-weight: 700;
            padding: 14px 36px;
            border-radius: 12px;
            text-decoration: none;
            transition: var(--transition-smooth);
            font-size: 15px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .btn-cari-destinasi:hover {
            background: var(--orange-accent);
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Floating Minimalist Search Bar */
        .search-box { 
            margin: -45px 60px 0 60px;
            background: #ffffff; 
            border-radius: 18px; 
            box-shadow: 0 16px 45px rgba(18, 70, 67, 0.08); 
            padding: 20px 32px; 
            position: relative;
            z-index: 10;
            border: 1px solid rgba(18, 70, 67, 0.03);
        }
        
        @media (min-width: 992px) {
            .border-end-lg { border-right: 1px solid #edf2f7 !important; }
        }
        
        .btn-cari-submit {
            background: var(--teal-primary);
            border: none; 
            border-radius: 12px; 
            padding: 14px 28px; 
            font-weight: 700;
            color: white;
            font-size: 15px;
            transition: var(--transition-smooth);
        }
        
        .btn-cari-submit:hover {
            background: var(--orange-accent);
            color: white;
        }
        
        .form-label-custom {
            font-size: 11px;
            font-weight: 700;
            color: var(--teal-primary);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }
        
        .form-control-custom {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            padding: 0;
            border: none;
            background: transparent;
        }
        
        .form-control-custom::placeholder { color: #a0aec0; }
        .form-control-custom:focus {
            background: transparent;
            box-shadow: none;
        }
        
        /* Editorial Grid Package Cards */
        .card-wisata {
            border: none; 
            border-radius: 16px; 
            overflow: hidden;
            background: var(--card-bg); 
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            transition: var(--transition-smooth);
        }
        
        .card-wisata:hover { 
            transform: translateY(-6px);
            box-shadow: 0 20px 35px rgba(18, 70, 67, 0.07);
        }
        
        .card-img-wrapper {
            height: 200px; 
            overflow: hidden; 
            position: relative;
        }
        
        .card-wisata img {
            transition: var(--transition-smooth);
        }
        
        .card-wisata:hover img {
            transform: scale(1.06);
        }
        
        .btn-detail-wisata { 
            border-radius: 10px; 
            background: #f0f4f4;
            color: var(--teal-primary); 
            border: none; 
            font-size: 13px; 
            padding: 12px; 
            font-weight: 700; 
            text-decoration: none; 
            text-align: center; 
            display: block;
            transition: var(--transition-smooth);
        }
        
        .btn-detail-wisata:hover {
            background: var(--teal-primary);
            color: white;
        }

        /* Ribbon Features Clean Container */
        .fitur-bar {
            background: #eae3d5; 
            padding: 24px 0; 
            border-radius: 16px;
            margin: 60px 0 30px 0;
        }
        
        .fitur-item-icon {
            font-size: 24px; 
            color: var(--teal-primary);
        }

        /* --- CHATBOT FLOATING ICON & CONTAINER LAYOUT --- */
        
        /* Tombol Bundar Gambar Pesan (Saat Chatbox Tertutup) */
        .chatbot-launcher-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 56px;
            height: 56px;
            background: var(--teal-primary);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(18, 70, 67, 0.25);
            z-index: 1050;
            transition: var(--transition-smooth);
        }

        .chatbot-launcher-btn:hover {
            background: var(--orange-accent);
            transform: scale(1.08) rotate(5deg);
        }

        /* Jendela Box Chat Utama */
        .chatbot-popup {
            position: fixed; 
            bottom: 100px; /* Jarak agar berada tepat di atas tombol launcher */
            right: 30px; 
            width: 340px; 
            background: #ffffff;
            border-radius: 16px; 
            box-shadow: 0 12px 40px rgba(0,0,0,0.15); 
            overflow: hidden; 
            z-index: 1050;
            display: none; /* Default disembunyikan, muncul saat tombol ikon diklik */
            flex-direction: column;
            border: 1px solid rgba(0,0,0,0.03);
            animation: popUpAnimation 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes popUpAnimation {
            from { opacity: 0; transform: translateY(20px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        
        .chatbot-header { 
            background: var(--teal-primary); 
            color: white; 
            padding: 14px 18px; 
            font-size: 14px; 
        }

        .chat-messages-area {
            height: 300px;
            overflow-y: auto;
            background-color: var(--bg-main);
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .chat-messages-area::-webkit-scrollbar {
            width: 6px;
        }
        .chat-messages-area::-webkit-scrollbar-thumb {
            background: rgba(18, 70, 67, 0.2);
            border-radius: 10px;
        }

        .chat-bubble {
            max-width: 85%;
            font-size: 13px;
            line-height: 1.5;
            padding: 10px 14px;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
            word-wrap: break-word;
        }

        .chat-bot {
            background: #ffffff;
            color: var(--text-dark);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
            border: 1px solid rgba(18, 70, 67, 0.05);
        }

        .chat-user {
            background: var(--teal-primary);
            color: #ffffff;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .chat-time {
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 4px;
        }
        .chat-user + .chat-time {
            align-self: flex-end;
        }
        
        .chat-input-box {
            border-top: 1px solid #edf2f7;
            padding: 12px;
            background: #ffffff;
        }

        /* Premium Dark Charcoal & Gold Footer Layout */
        .footer-custom { 
            background-color: var(--teal-dark); 
            color: #a0aec0; 
            font-size: 13px; 
            margin-top: 80px; 
            border-radius: 24px;
            padding: 60px 40px 30px 40px; 
        }
        
        .footer-custom h6 { 
            color: #ffffff; 
            font-weight: 700; 
            margin-bottom: 22px; 
            font-size: 15px; 
            letter-spacing: 0.5px;
        }
        
        .footer-custom a { 
            color: #cbd5e0; 
            text-decoration: none; 
            transition: var(--transition-smooth);
        }
        
        .footer-custom a:hover { 
            color: #ffffff; 
            padding-left: 4px;
        }
        
        .social-icon-btn {
            width: 36px; 
            height: 36px; 
            background: rgba(255,255,255,0.05); 
            color: white;
            border-radius: 8px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            text-decoration: none; 
            font-size: 15px;
            transition: var(--transition-smooth);
        }
        
        .social-icon-btn:hover { 
            background: var(--orange-accent); 
            color: white; 
            transform: translateY(-2px);
        }
        
        .btn-selengkapnya {
            background: var(--teal-light); 
            color: white; 
            border: none; 
            padding: 8px 20px; 
            border-radius: 8px; 
            font-size: 12px; 
            font-weight: 600;
            transition: var(--transition-smooth);
        }
        
        .btn-selengkapnya:hover { 
            background: var(--orange-accent); 
        }

        /* Supaya responsif di HP, ukuran kotak obrolan sedikit menyesuaikan */
        @media(max-width: 480px) {
            .chatbot-popup {
                width: 300px;
                right: 15px;
                bottom: 90px;
            }
            .chatbot-launcher-btn {
                right: 20px;
                bottom: 20px;
            }
        }
    </style>
</head>
<body>

<div class="main-app-frame">

    <?php include 'navbar.php'; ?>

    <div class="hero-outer-container">
        <div class="hero-carousel-wrapper">
            <div class="hero-slide-item active" style="background-image: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1920&q=80');"></div>
            <div class="hero-slide-item" style="background-image: url('https://images.unsplash.com/photo-1556881286-fc6915169721?auto=format&fit=crop&w=1920&q=80');"></div>
            <div class="hero-slide-item" style="background-image: url('https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=1920&q=80');"></div>
            <div class="hero-overlay"></div>
            <div class="hero-content-box">
                <div>
                    <h1 class="hero-title">Jelajahi Pesona Sumatera Utara, Ciptakan Kenangan</h1>
                    <p class="hero-subtitle">Danau Toba viewpoint aparambilan dahlan Siantar-Simalungun area.</p>
                    <a href="#paket-populer-section" class="btn-cari-destinasi">Cari Destinasi <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

   <div class="container my-5">
    <div class="card p-4 shadow border-0" style="border-radius: 20px; background: white; margin-top: -50px; relative; z-index: 10;">
        <form action="pemesanan.php" method="GET">
            <div class="row g-3 align-items-end">
                
                <div class="col-lg-3 col-md-6">
                    <label class="form-label small fw-bold text-secondary"><i class="bi bi-geo-alt-fill text-success me-1"></i>Tujuan Wisata</label>
                    <select name="id" class="form-select form-select-lg" style="border-radius: 10px; font-size: 15px;" required>
                        <option value="" selected disabled>Mau liburan ke mana?</option>
                        <?php 
                        // Mengambil list paket yang aktif untuk dijadikan pilihan drop-down
                        $tampil_pilihan = mysqli_query($koneksi, "SELECT id_paket, nama_paket FROM tbl_paket_wisata ORDER BY nama_paket ASC");
                        while($kategori = mysqli_fetch_assoc($tampil_pilihan)) {
                            echo "<option value='".$kategori['id_paket']."'>".$kategori['nama_paket']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label small fw-bold text-secondary"><i class="bi bi-calendar-check text-success me-1"></i>Check-In</label>
                    <input type="date" name="checkin" class="form-control form-control-lg" style="border-radius: 10px; font-size: 15px;" required>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label small fw-bold text-secondary"><i class="bi bi-calendar-x text-success me-1"></i>Check-Out</label>
                    <input type="date" name="checkout" class="form-control form-control-lg" style="border-radius: 10px; font-size: 15px;" required>
                </div>

                <div class="col-lg-2 col-md-3 col-6">
                    <label class="form-label small fw-bold text-secondary"><i class="bi bi-person-fill text-success me-1"></i>Dewasa</label>
                    <input type="number" name="tamu_dewasa" class="form-control form-control-lg" value="0" min="0" style="border-radius: 10px; font-size: 15px;">
                </div>

                <div class="col-lg-2 col-md-3 col-6">
                    <label class="form-label small fw-bold text-secondary"><i class="bi bi-person-bounding-box text-success me-1"></i>Anak-Anak</label>
                    <input type="number" name="tamu_anak" class="form-control form-control-lg" value="0" min="0" style="border-radius: 10px; font-size: 15px;">
                </div>

                <div class="col-lg-1 col-md-12">
                    <button type="submit" class="btn btn-lg w-100 text-white" style="background: #124643; border-radius: 10px; padding: 11px 0;">
                        <i class="bi bi-search"></i>
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

    <section id="paket-populer-section" class="pt-5 mt-4">
        <div class="container-fluid px-0">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="text-uppercase small fw-bold tracking-wider" style="color: var(--orange-accent); letter-spacing: 1px; font-size: 11px;">Eksplorasi Lokal</span>
                    <h2 class="fw-bold m-0 mt-1" style="font-size: 24px; color: var(--teal-dark);">Paket Wisata Populer</h2>
                </div>
                <a href="paket.php" class="text-decoration-none text-dark small fw-bold" style="font-size: 13px;">Lihat semua <i class="bi bi-arrow-right ms-1"></i></a>
            </div>

            <div class="row g-4">
            <?php
            $query = "SELECT * FROM tbl_paket_wisata ORDER BY id_paket ASC LIMIT 10";
            $data = mysqli_query($koneksi, $query);
            
            if($data && mysqli_num_rows($data) > 0) {
                while($d = mysqli_fetch_array($data)){
                    $nama_wisata = strtolower($d['nama_paket']);
                    
                    if (strpos($nama_wisata, 'toba') !== false) {
                        $gambar_link = "assets/img/Danau_Toba.webp";
                    } else if (strpos($nama_wisata, 'mesjid') !== false || strpos($nama_wisata, 'agung') !== false || strpos($nama_wisata, 'kisaran') !== false) {
                        $gambar_link = "assets/img/masjid_Agung_Kisaran.jpg";
                    } else if (strpos($nama_wisata, 'teh') !== false || strpos($nama_wisata, 'sidamanik') !== false) {
                        $gambar_link = "assets/img/teh_sidamanik.jpg";
                     } else if (strpos($nama_wisata, 'air') !== false || strpos($nama_wisata, 'terjun') !== false) {
                        $gambar_link = "assets/img/bagus.jpeg";
                    } else if (strpos($nama_wisata, ' hillpark ') !== false || strpos($nama_wisata, 'berastagi ') !== false) {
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
                        <a href="paket.php?id=<?php echo $d['id_paket']; ?>" class="btn btn-primary btn-sm w-100" style="background: #124643; border: none; border-radius: 8px;">Lihat Detail</a>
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
        </div>
    </section>

    <div class="fitur-bar">
        <div class="row text-center g-4 justify-content-center">
            <div class="col-lg-3 col-sm-6">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="bi bi-patch-check fitur-item-icon"></i>
                    <div class="text-start">
                        <span class="small fw-bold d-block text-dark" style="font-size:13px;">Harga Terbaik</span>
                        <small class="text-muted" style="font-size:11px;">Garansi harga termurah</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="bi bi-credit-card-2-front fitur-item-icon"></i>
                    <div class="text-start">
                        <span class="small fw-bold d-block text-dark" style="font-size:13px;">Mudah Dipesan</span>
                        <small class="text-muted" style="font-size:11px;">Proses cepat & aman</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="bi bi-headset fitur-item-icon"></i>
                    <div class="text-start">
                        <span class="small fw-bold d-block text-dark" style="font-size:13px;">Service 24/7</span>
                        <small class="text-muted" style="font-size:11px;">Siap membantu kapan saja</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="bi bi-shield-check fitur-item-icon"></i>
                    <div class="text-start">
                        <span class="small fw-bold d-block text-dark" style="font-size:13px;">Aman & Terpercaya</span>
                        <small class="text-muted" style="font-size:11px;">Terdaftar resmi</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="chatbot-launcher-btn" id="tombol-chat" onclick="toggleChatbox()">
        <i class="bi bi-chat-left-text-fill"></i>
    </div>

    <div class="chatbot-popup" id="jendela-chatbot">
        <div class="chatbot-header d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="bi bi-chat-left-text-fill me-2"></i>Travel Assistant</span>
            <div class="d-flex gap-2">
                <i class="bi bi-x-lg" style="cursor: pointer;" onclick="toggleChatbox()"></i>
            </div>
        </div>
        <div id="chat-content-area">
            <div class="chat-messages-area" id="chat-messages">
                <div class="d-flex flex-column">
                    <div class="chat-bubble chat-bot">
                        Halo! Ada yang bisa kami bantu untuk merencanakan perjalananmu di daerah Kisaran atau Siantar hari ini?
                    </div>
                    <span class="chat-time">14:00</span>
                </div>
            </div>
            
            <div class="chat-input-box d-flex align-items-center gap-2">
                <input type="text" id="chat-input" class="form-control form-control-sm border-0 bg-light p-2" style="font-size:13px; border-radius: 8px;" placeholder="Ketik pesan..." onkeypress="handleChatEnter(event)">
                <button class="btn p-0 text-success border-0 ms-1" onclick="kirimPesan()">
                    <i class="bi bi-send-fill fs-5" style="color: var(--teal-primary);"></i>
                </button>
            </div>
        </div>
    </div>

    <footer class="footer-custom">
        <div class="container-fluid px-0">
            <div class="row text-start g-4">
                <div class="col-md-3">
                    <h6>Tentang Kami</h6>
                    <p class="small lh-lg mb-4" style="color: #cbd5e0; font-size:12px;">TravelGo adalah mitra perjalanan resmi Anda untuk mengeksplorasi keindahan alam tersembunyi di Sumatera Utara.</p>
                    <button class="btn-selengkapnya" onclick="window.location.href='tentang.php'">Selengkapnya</button>
                </div>
                <div class="col-md-2 offset-md-1">
                    <h6>Bantuan</h6>
                    <ul class="list-unstyled d-grid gap-2" style="font-size:12px;">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Cara Pemesanan</a></li>
                        <li><a href="#">Pembayaran</a></li>
                        <li><a href="#">Refund & Pembatalan</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6>Destinasi Populer</h6>
                    <ul class="list-unstyled d-grid gap-2" style="font-size:12px;">
                        <li><a href="#">Kebun Teh Sidamanik</a></li>
                        <li><a href="#">Danau Kelapa Gading</a></li>
                        <li><a href="#">Kebun Binatang Siantar</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Ikuti Kami</h6>
                    <div class="d-flex gap-2 mb-4">
                        <a href="#" class="social-icon-btn"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon-btn"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon-btn"><i class="bi bi-youtube"></i></a>
                    </div>
                    <h6>Newsletter</h6>
                    <div class="input-group" style="max-width: 280px;">
                        <input type="email" class="form-control form-control-sm border-0 bg-white" placeholder="Email kamu..." style="font-size:12px; border-radius: 8px 0 0 8px; padding: 10px;">
                        <button class="btn btn-success border-0 btn-sm px-3" type="button" style="background: var(--orange-accent); border-radius: 0 8px 8px 0;"><i class="bi bi-send"></i></button>
                    </div>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.06); margin-top: 50px;">
            <div class="text-center small mt-3" style="color: #718096; font-size:11px;">&copy; 2026 TravelGo Sumatera Utara. All rights reserved.</div>
        </div>
    </footer>

</div>

<script>
    // Slider Hero Banner
    document.addEventListener("DOMContentLoaded", function() {
        const slides = document.querySelectorAll('.hero-slide-item');
        let currentSlide = 0;
        setInterval(function() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 5000);
    });

    // Fungsi Buka-Tutup Jendela Chat dari Tombol Ikon Bundar
    function toggleChatbox() {
        const chatWindow = document.getElementById('jendela-chatbot');
        if (chatWindow.style.display === 'none' || chatWindow.style.display === '') {
            chatWindow.style.display = 'flex';
            // Otomatis scroll area chat paling bawah ketika dibuka
            const chatMessages = document.getElementById('chat-messages');
            chatMessages.scrollTop = chatMessages.scrollHeight;
        } else {
            chatWindow.style.display = 'none';
        }
    }

    // Handle klik Enter untuk input chat
    function handleChatEnter(event) {
        if (event.key === 'Enter') {
            kirimPesan();
        }
    }

    // Fungsi kirim chat interaktif
    function kirimPesan() {
        const inputField = document.getElementById('chat-input');
        const pesan = inputField.value.trim();
        
        if (pesan !== '') {
            const chatMessages = document.getElementById('chat-messages');
            
            const now = new Date();
            const jam = now.getHours().toString().padStart(2, '0');
            const menit = now.getMinutes().toString().padStart(2, '0');
            const waktu = `${jam}:${menit}`;

            const userChatHTML = `
                <div class="d-flex flex-column mt-2">
                    <div class="chat-bubble chat-user">
                        ${pesan}
                    </div>
                    <span class="chat-time">${waktu}</span>
                </div>
            `;
            
            chatMessages.insertAdjacentHTML('beforeend', userChatHTML);
            inputField.value = '';
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Simulasi balasan otomatis bot setelah 1 detik
            setTimeout(() => {
                const botReplyHTML = `
                    <div class="d-flex flex-column mt-2">
                        <div class="chat-bubble chat-bot">
                            Terima kasih atas pesanmu. Agen kami akan segera membalas.
                        </div>
                        <span class="chat-time">${waktu}</span>
                    </div>
                `;
                chatMessages.insertAdjacentHTML('beforeend', botReplyHTML);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 1000);
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
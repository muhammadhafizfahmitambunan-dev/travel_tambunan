<?php
// Pastikan koneksi tersedia jika file ini di-include
include_once 'koneksi.php'; 
?>
<div id="panggil-asisten" style="position: fixed; bottom: 20px; right: 20px; z-index: 10000; display: none;">
    <button class="btn btn-primary rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background-color: #2b5797; border:none;" onclick="bukaChat()">
        <i class="bi bi-chat-dots-fill fs-4"></i>
    </button>
</div>

<div id="kotak-chatbot" class="chatbot-container shadow-lg" style="display: block;">
    <div class="chatbot-header d-flex justify-content-between align-items-center">
        <span class="fw-bold small"><i class="bi bi-robot me-2"></i>Travel Assistant</span>
        <div class="btn-group">
            <button class="btn btn-sm text-white border-0 p-1" onclick="minimizeChat()" title="Minimize"><i class="bi bi-dash-lg"></i></button>
            <button class="btn btn-sm text-white border-0 p-1" onclick="tutupChat()" title="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>
    
    <div class="p-3">
        <p class="text-dark mb-3" style="font-size: 13.5px; font-weight: 500;">Hai! Ada yang bisa kami bantu?<br><span class="text-muted fw-normal" style="font-size: 12px;">Pilih topik atau ketik pertanyaanna di sini.</span></p>
        
        <div class="d-grid gap-1">
            <?php
            $assistant_query = mysqli_query($koneksi, "SELECT * FROM tbl_assistant");
            if($assistant_query && mysqli_num_rows($assistant_query) > 0){
                while($ast = mysqli_fetch_array($assistant_query)){
                    echo '<button class="btn btn-chat-opt" onclick="alert(\''.$ast['teks_balasan'].'\')">'.$ast['nama_tombol'].'</button>';
                }
            } else {
                echo '<button class="btn btn-chat-opt" onclick="alert(\'Menampilkan Rekomendasi Wisata Terbaik\')">Rekomendasi Destinasi</button>';
                echo '<button class="btn btn-chat-opt" onclick="alert(\'Paket kami mulai dari Rp 2.050.000\')">Paket & Harga</button>';
                echo '<button class="btn btn-chat-opt" onclick="alert(\'Bisa lewat Transfer Bank, E-Wallet & Kartu Kredit\')">Pembayaran</button>';
            }
            ?>
        </div>

        <div class="input-group mt-3 bg-light rounded-pill p-1 border">
            <input type="text" class="form-control form-control-sm bg-transparent border-0 shadow-none ps-3" placeholder="Ketik pesan...">
            <button class="btn btn-primary btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:30px; height:30px; background-color:#2b5797; border:none;"><i class="bi bi-chevron-right text-white"></i></button>
        </div>
    </div>
</div>
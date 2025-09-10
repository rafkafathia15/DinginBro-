<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang DinginBro!</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
  /* Background image tambahan */
  background-image: url('../asset/bglog.png'); /* ganti dengan path assetmu */
  background-size: cover;       /* menutupi seluruh body */
  background-position: center;  /* posisikan di tengah */
  background-repeat: no-repeat; /* jangan diulang */
  
  /* Tetap pertahankan warna dasar fallback */
  background-color: #f5f8fb;
  
  font-family: 'Arial', sans-serif;
  animation: fadeIn 1s ease-in-out;
}

/* Agar konten tetap terbaca */



    /* Animasi global */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, #8dc6eb, #b5d9f2);
      padding: 0.6rem 2rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      animation: slideDown 0.8s ease;
    }
    .nav-link {
      color: #000;
      font-weight: 500;
      margin-left: 15px;
      font-size: 14px;
      transition: color 0.3s ease;
    }
    .nav-link:hover {
      color: #004b87;
    }
    .logo { height: 40px; }

    @keyframes slideDown {
      from {opacity: 0; transform: translateY(-30px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .content {
  position: relative;
  padding: 80px 50px 120px;
  max-width: 1200px;
  margin: auto;
  text-align: center;
  border-radius: 12px;
  animation: fadeIn 1.2s ease-in-out;
}

    .content h1 {
      color: #0b4c8a;
      font-size: clamp(40px, 6vw, 72px);
      font-weight: 800;
      margin-bottom: 30px;
    }

    .content p {
      font-size: clamp(18px, 2vw, 22px);
      color: #333;
      line-height: 1.9;
      text-align: justify;
    }

    .contact-box {
      display: flex;
      align-items: center;
      gap: 20px;
      position: absolute;
      bottom: 30px;
      right: 30px;
      background: #fff;
      padding: 14px 22px;
      border-radius: 14px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      animation: fadeInUp 1.2s ease;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .wa-icon img {
      height: 36px;
      width: 36px;
      transition: transform 0.3s ease;
    }
    .wa-icon img:hover { transform: rotate(10deg) scale(1.1); }
    .wa-number {
      font-weight: bold;
      font-size: 20px;
      color: #0b4c8a;
    }

    .btn-contact {
      background: linear-gradient(45deg, #0b4c8a, #6eb8f0);
      color: white;
      padding: 10px 22px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-contact:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 6px 16px rgba(11, 76, 138, 0.4);
    }

    @media screen and (max-width: 768px) {
      .contact-box {
        position: static;
        margin-top: 30px;
        justify-content: center;
      }
      .content { padding-bottom: 60px; }
    }

    /* Footer */
    .footer {
      background-color: #fcd12a;
      color: #1a1a1a;
      padding: 15px 20px;
      margin-top: 30px;
      font-size: 13px;
    }
    .footer h5 {
      font-weight: bold;
      margin-bottom: 8px;
      font-size: 15px;
    }
    .footer-logo { height: 35px; margin-bottom: 5px; }
    .text-small { font-size: 12px; margin-top: 5px; }

    /* ================= MODAL LOGOUT ================= */
    .modal-overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }
    .modal-box {
      background: #fff;
      padding: 25px 30px;
      border-radius: 15px;
      text-align: center;
      max-width: 350px;
      width: 90%;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      animation: fadeIn 0.3s ease;
    }
    .modal-box h4 { margin-bottom: 10px; color: #0d3b78; }
    .modal-box p { margin-bottom: 20px; color: #555; font-size: 14px; }
    .modal-actions { display: flex; justify-content: center; gap: 10px; }

    .btn-logout {
      background: linear-gradient(90deg, #8dc6eb, #5478bb);
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-logout:hover { background: linear-gradient(90deg, #5478bb, #8dc6eb); }

    .btn-cancel {
      background: #ccc;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-cancel:hover { background: #999; }
  </style>
</head>
<body>
<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="../asset/logo2.png" alt="logo" class="logo" />
    </a>
    <div class="ms-auto d-flex">
      <a class="nav-link" href="{{ route('homeusr') }}">Home</a>
      <a class="nav-link" href="{{ route('aboutusr') }}">About us</a>
      <a class="nav-link" href="{{ route('serviceusr') }}">Service</a>
      <a class="nav-link" href="{{ route('getko') }}">Contact</a>
      <!-- Tombol Logout -->
      <a class="nav-link d-flex align-items-center" href="#" onclick="openLogoutModal(event)">
        <i class="bi bi-box-arrow-right me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- ================= MODAL LOGOUT ================= -->
<div id="logoutModal" class="modal-overlay">
  <div class="modal-box">
    <h4>Konfirmasi Logout</h4>
    <p>Yakin ingin keluar dari akun?</p>
    <div class="modal-actions">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Ya, Logout</button>
      </form>
      <button class="btn-cancel" onclick="closeLogoutModal()">Batal</button>
    </div>
  </div>
</div>

<!-- Content -->
<div class="content">
  <h1>DinginBro!</h1>
  <p>
    DinginBro adalah layanan profesional perawatan, perbaikan, dan instalasi AC yang berlokasi di Bogor, Jawa Barat.
    Kami melayani kebutuhan seperti cuci AC, isi freon, perbaikan ringan hingga berat, bongkar pasang, hingga pemasangan AC baru dan sistem pendingin gedung.
    Didukung oleh teknisi berpengalaman, peralatan lengkap, serta standar kerja tinggi, kami mengedepankan transparansi harga, estimasi waktu jelas, dan garansi pengerjaan.
    DinginBro dipercaya oleh ratusan pelanggan dari rumah tangga, kantor, hingga bisnis besar.
    Kami berkomitmen memberikan layanan cepat, terpercaya, dan tahan lama, karena kenyamanan dan kepuasan Anda adalah prioritas kami.
  </p>

  <div class="contact-box">
    <div class="wa-icon">
      <img src="../asset/logowa.png" alt="WhatsApp" />
      <div>
        <small>Telp/Whatsapp</small><br />
        <span class="wa-number">0852-8291-7804</span>
      </div>
    </div>
    <a href="https://wa.me/6285282917804" target="_blank" class="btn-contact">Hubungi Kami</a>
  </div>
</div>

<!-- ================= FOOTER ================= -->
<footer class="footer" style="background:#FFD700; color:#000; padding:40px 20px 20px; margin-top:auto; box-shadow:0 -3px 10px rgba(0,0,0,0.1);">
  <div class="container">
    <div class="row text-start align-items-start">
      <!-- Logo & Deskripsi -->
      <div class="col-md-4 mb-3">
        <img src="{{ asset('asset/logo2.png') }}" alt="Logo DinginBro" class="footer-logo" style="max-width:130px; margin-bottom:12px;">
        <div class="text-small" style="font-size:13px; color:#111;">
          Layanan AC terpercaya dengan teknisi ahli, cepat, efisien, dan terjangkau untuk kenyamanan rumah & bisnis Anda.
        </div>
        <div class="mt-2">
          <a href="https://wa.me/6285282917804">
            <img src="{{ asset('asset/logowa1.png') }}" width="24" alt="WhatsApp">
          </a>
          <a href="https://www.instagram.com/dinginbro_6">
            <img src="{{ asset('asset/logoig.png') }}" width="24" alt="Instagram">
          </a>
          <a href="https://x.com/DinginBro_">
            <img src="{{ asset('asset/xlogo.jpeg') }}" width="24" alt="Twitter">
          </a>
        </div>
      </div>
      <!-- Kontak -->
      <div class="col-md-4 mb-3">
        <h5 style="font-weight:600; color:#000;">Kontak</h5>
        <p style="font-size:13px; color:#111;"><i class="bi bi-geo-alt-fill me-2"></i> Grand Kahuripan, Bogor</p>
        <p style="font-size:13px; color:#111;"><i class="bi bi-telephone-fill me-2"></i> 0857-2490-1994</p>
        <p style="font-size:13px; color:#111;"><i class="bi bi-envelope-fill me-2"></i> dinginbro@gmail.com</p>
      </div>
      <!-- Layanan -->
      <div class="col-md-4 mb-3">
        <h5 style="font-weight:600; color:#000;">Layanan</h5>
        <ul class="list-unstyled" style="padding-left:0; font-size:13px; color:#111;">
          <li>• Service AC • Isi/Ganti Freon AC</li>
          <li>• Cuci AC • Isi/Ganti Freon AC</li>
          <li>• Pasang & Perawatan</li>
        </ul>
      </div>
    </div>
    <div class="row mt-3">
      <div class="col-12 text-center" style="font-size:11px; opacity:0.8;">
        © 2025 DinginBro. All rights reserved.
      </div>
    </div>
  </div>
</footer>


<script>
function openLogoutModal(e) {
  e.preventDefault();
  document.getElementById("logoutModal").style.display = "flex";
}
function closeLogoutModal() {
  document.getElementById("logoutModal").style.display = "none";
}
</script>

</body>
</html>

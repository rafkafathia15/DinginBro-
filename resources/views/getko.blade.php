<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DinginBro! - Contact & Logout</title>

  <!-- Bootstrap -->
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- AOS -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

  <style>
    body {
      background: url('../asset/bglog.png') no-repeat top center fixed;
      background-size: cover;
      font-family: 'Poppins', sans-serif;
      scroll-behavior: smooth;
      margin: 0;
      padding: 0;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, #8dc6eb, #b5d9f2);
      padding: 0.6rem 1.5rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .nav-link {
      color: #000;
      font-weight: 500;
      font-size: 14px;
      margin-left: 15px;
      transition: all 0.3s ease;
    }
    .nav-link:hover {
      color: #004b87;
      transform: translateY(-2px);
    }
    .logo {
      height: 38px;
      transition: transform 0.3s ease;
    }
    .logo:hover {
      transform: scale(1.05);
    }

    /* Contact Section */
    .contact-section {
      padding: 80px 20px;
      text-align: left;
      background-color: rgba(255, 255, 255, 0.85);
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      margin: 40px auto;
      max-width: 1000px;
    }
    .contact-section h1 {
      font-weight: bold;
      color: #144b87;
      margin-bottom: 15px;
    }
    .btn-yellow {
      background-color: #f8c82e;
      color: #144b87;
      font-weight: bold;
      padding: 12px 28px;
      border-radius: 30px;
      text-decoration: none;
      display: inline-block;
      margin-top: 20px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .btn-yellow:hover {
      background-color: #e0b500;
      color: #fff;
      transform: translateY(-2px);
    }

    /* Get in Touch */
    .get-in-touch {
      padding: 70px 20px;
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      align-items: center;
      background-color: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
      margin: 40px auto;
      max-width: 1200px;
    }
    .get-in-touch img {
      max-width: 100%;
      border-radius: 12px;
      transition: transform 0.4s ease;
    }
    .get-in-touch img:hover {
      transform: scale(1.03);
    }
    .get-in-touch h1 {
      font-weight: bold;
      color: #144b87;
      margin-bottom: 15px;
    }
    .info p {
      margin: 8px 0;
      font-size: 15px;
    }
    .info i {
      color: #144b87;
      margin-right: 8px;
    }

    /* Footer */
    .footer {
      background-color: #fcd12a;
      padding: 25px 20px;
      font-size: 14px;
      color: #1a1a1a;
      margin-top: 40px;
    }
    .footer-logo {
      transition: transform 0.3s ease;
    }
    .footer-logo:hover {
      transform: scale(1.05);
    }
    .footer a img {
      margin-right: 8px;
      transition: transform 0.3s ease;
    }
    .footer a img:hover {
      transform: scale(1.2);
    }

    /* Modal Logout */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      backdrop-filter: blur(2px);
      justify-content: center;
      align-items: center;
      z-index: 2000;
    }
    .modal-box {
      background: #fff;
      padding: 25px 30px;
      border-radius: 12px;
      text-align: center;
      max-width: 360px;
      animation: fadeIn 0.4s ease;
    }
    .modal-box h4 {
      color: #144b87;
      margin-bottom: 12px;
    }
    .modal-actions {
      margin-top: 18px;
      display: flex;
      justify-content: center;
      gap: 12px;
    }
    .btn-logout {
      background: #144b87;
      color: #fff;
      border: none;
      padding: 8px 18px;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-logout:hover { background: #0d3b78; }
    .btn-cancel {
      background: #ddd;
      border: none;
      padding: 8px 18px;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-cancel:hover { background: #bbb; }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg" data-aos="fade-down">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="../asset/logo2.png" alt="logo" class="logo" />
    </a>
    <div class="ms-auto d-flex">
      <a class="nav-link" href="{{ route('homeusr') }}">Home</a>
      <a class="nav-link" href="{{ route('aboutusr') }}">About us</a>
      <a class="nav-link" href="{{ route('serviceusr') }}">Service</a>
      <a class="nav-link" href="{{ route('getko') }}">Contact</a>
      <a class="nav-link d-flex align-items-center" href="#" onclick="openLogoutModal(event)">
        <i class="bi bi-box-arrow-right me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- MODAL LOGOUT -->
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

<!-- CONTACT US -->
<section class="contact-section" data-aos="fade-up">
  <div class="container">
    <h1>Contact Us</h1>
    <p>Kami siap membantu Anda untuk segala kebutuhan servis AC, mulai dari perawatan rutin hingga perbaikan darurat.</p>
    <a href="kontakusr" class="btn-yellow">Cek Selengkapnya</a>
  </div>
</section>

<!-- GET IN TOUCH -->
<section class="get-in-touch" id="getintouch">
  <div class="container d-flex flex-wrap">
    <div class="col-lg-6 mb-3" data-aos="fade-right">
      <img src="../asset/map.png" alt="Lokasi">
    </div>
    <div class="col-lg-6" data-aos="fade-left">
      <h1>Get in touch</h1>
      <p>Kami siap membantu Anda untuk segala kebutuhan servis AC, mulai dari pemasangan, pencucian, isi freon, hingga perbaikan menyeluruh.</p>
      <div class="info">
        <p><i class="bi bi-geo-alt-fill"></i> Perumahan Grand Kahuripan, Cileungsi, Bogor</p>
        <p><i class="bi bi-telephone-fill"></i> 0857-2490-1994</p>
        <p><i class="bi bi-envelope-fill"></i> dinginbro@gmail.com</p>
        <p><i class="bi bi-clock-fill"></i> Senin – Sabtu: 08.00 – 17.00 WIB<br>Minggu & Hari Libur: Tutup</p>
      </div>
    </div>
  </div>
</section>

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


<!-- Script -->
<script src="../css/js/bootstrap.bundle.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, once: true });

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

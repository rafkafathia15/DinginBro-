<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DinginBro!</title>

  <!-- Bootstrap & Fonts -->
  <link href="../css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f9fcff;
      font-family: 'Poppins', sans-serif;
    }

    /* ================= NAVBAR ================= */
    .navbar {
      background: linear-gradient(90deg, #8dc6eb, #b5d9f2);
      padding: 0.7rem 2rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      animation: slideDown 0.8s ease;
    }
    .nav-link {
      color: #000;
      font-weight: 500;
      margin-left: 20px;
      transition: color 0.3s ease;
    }
    .nav-link:hover { color: #004b87; }
    .logo { height: 40px; }

    /* ================= HERO SECTION ================= */
    .hero {
      display: flex;
      gap: 30px;
      align-items: stretch;
      margin-top: 40px;
    }
    .img-stack {
      display: grid;
      grid-template-columns: 2fr 1fr;
      grid-template-rows: 1fr 1fr;
      gap: 10px;
      flex: 0 0 45%;
    }
    .img-stack img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .img-stack img:hover {
      transform: scale(1.05) rotate(1deg);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .img-stack img:first-child { grid-row: 1 / span 2; }

    .yellow-box {
      background-color: #ffc107;
      padding: 10px 18px;
      font-weight: bold;
      border-radius: 6px;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 2px 2px 8px rgba(0,0,0,0.15);
      animation: pulse 2s infinite;
    }

    .main-title { font-size: 2.5rem; font-weight: 700; color: #004b87; }
    .sub-title { font-size: 1.5rem; color: #333; margin-bottom: 15px; }

    /* ================= BUTTON ================= */
    .btn-primary {
      background: #004b87;
      border: none;
      padding: 10px 24px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .btn-primary:hover {
      background: #00325c;
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 6px 14px rgba(0,0,0,0.15);
    }

    /* ================= FOOTER ================= */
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

    /* ================= FLASH MESSAGE ================= */
    .alert-custom {
      margin: 20px auto;
      max-width: 600px;
      border-radius: 8px;
      font-weight: 500;
      animation: fadeInDown 0.6s ease-out;
    }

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

    /* ================= ANIMATIONS ================= */
    @keyframes fadeInDown {
      from {opacity: 0; transform: translateY(-15px);}
      to {opacity: 1; transform: translateY(0);}
    }
    @keyframes slideDown {
      from {opacity: 0; transform: translateY(-30px);}
      to {opacity: 1; transform: translateY(0);}
    }
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    @keyframes fadeIn {
      from {opacity:0; transform:translateY(-20px);}
      to {opacity:1; transform:translateY(0);}
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 768px) {
      .hero { flex-direction: column; }
      .img-stack { grid-template-columns: 1fr; grid-template-rows: auto; }
      .img-stack img:first-child { grid-row: auto; }
      .img-stack img { height: 200px; }
    }
  </style>
</head>
<body>

  <!-- ================= NAVBAR ================= -->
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

  <!-- ================= FLASH MESSAGE ================= -->
  @if(session('success'))
    <div class="alert alert-success alert-custom" data-aos="fade-down">
      {{ session('success') }}
    </div>
  @endif

  <!-- ================= HERO ================= -->
  <div class="container">
    <div class="hero">
      <div class="img-stack" data-aos="fade-right">
        <img src="../asset/aseth.jpg" alt="Teknisi 1"/>
        <img src="../asset/home1.png" alt="Teknisi 2"/>
        <div class="yellow-box">Servis AC Resmi & Terpercaya</div>
      </div>
      <div class="text-section" data-aos="fade-left">
        <h1 class="main-title">DinginBro!</h1>
        <h2 class="sub-title">Layanan Service AC Bogor</h2>
        <p class="text-muted">Spesialis untuk semua kebutuhan AC Anda, mulai dari pemasangan, perawatan, hingga perbaikan.</p>
        <h3 class="fw-bold mt-3">Service AC Panggilan Bogor</h3>
        <p>Dengan didukung teknisi berpengalaman dan peralatan lengkap, kami siap memastikan AC Anda tetap bekerja optimal, hemat energi, dan tahan lama.</p>
        <p>Baik untuk rumah, kantor, maupun tempat usaha, kami hadir dengan layanan cepat, rapi, dan bergaransi.</p>
        <a href="{{ route('serviceusr') }}" class="btn btn-primary mt-3">Pesan Layanan</a>
      </div>
    </div>
  </div>

  <!-- ================= TESTIMONIALS ================= -->
<div class="container my-5">
  <h2 class="text-center fw-bold mb-4">Sudah Dipercaya Pelanggan</h2>
  <p class="text-center text-muted mb-5">Lihat ulasan pelanggan kami yang puas dengan layanan DinginBro!</p>
  <div class="row g-4 justify-content-center">
    @php
      $testimonials = [
        ['name'=>'Budi Santoso','text'=>'Pelayanan cepat dan teknisinya sangat profesional! AC saya dingin kembali dalam 1 hari.','rating'=>5],
        ['name'=>'Dimas Darmawan','text'=>'Harga terjangkau, hasil kerja rapi, dan AC berfungsi optimal. Sangat puas!','rating'=>4.8],
        ['name'=>'Andi Prasetyo','text'=>'Teknisi ramah dan informatif. Saya pasti pakai lagi layanan DinginBro.','rating'=>5],
      ];
    @endphp

    @foreach($testimonials as $testi)
    <div class="col-md-4">
      <div class="card p-4 shadow-sm h-100" style="border-radius: 15px; transition: transform 0.3s;">
        <h5 class="fw-bold">{{ $testi['name'] }}</h5>
        <p class="text-muted small">{{ $testi['text'] }}</p>
        <div class="text-warning">
          @for($i=1; $i<=5; $i++)
            @if($i <= floor($testi['rating']))
              <i class="bi bi-star-fill"></i>
            @elseif($i - $testi['rating'] < 1)
              <i class="bi bi-star-half"></i>
            @else
              <i class="bi bi-star"></i>
            @endif
          @endfor
          <span class="ms-2 text-dark">{{ $testi['rating'] }} / 5</span>
        </div>
      </div>
    </div>
    @endforeach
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



  <!-- ================= SCRIPTS ================= -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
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

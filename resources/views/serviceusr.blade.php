<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DinginBro - Service AC</title>

  <!-- Bootstrap CSS -->
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <!-- AOS CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body { background-color: #f8f9fb; font-family: 'Poppins', sans-serif; margin:0; padding:0; }
    h1,h3,h4,h5 { font-weight:600; }
    .nav-link, p, .text-muted, .text-small { font-weight:400 !important; }
    .navbar { background-color: #98c9eb; }
    .nav-link { color:#000; margin-left:20px; transition: color 0.3s, transform 0.3s; }
    .nav-link:hover { color:#fff; transform: scale(1.05); }
    .logo { height:40px; margin-right:10px; }
    .container-section { padding:60px 20px; text-align:center; }
    .container-section h1 { font-size:42px; color:#0b3a75; margin-bottom:40px; font-weight:700; }
    .card-custom { background:#fff; padding:25px; border-radius:20px; box-shadow:0 6px 20px rgba(0,0,0,0.12); transition: transform 0.4s ease, box-shadow 0.4s ease; }
    .card-custom:hover { transform: translateY(-10px) scale(1.03); box-shadow:0 12px 28px rgba(0,0,0,0.2); }
    .card-custom img { width:100%; height:240px; object-fit:cover; border-radius:15px; margin-bottom:20px; }
    .btn-custom { background:#0b3a75; color:#fff; border:none; border-radius:25px; padding:12px; font-weight:600; width:100%; transition: all 0.3s ease; }
    .btn-custom:hover { background:#062d5d; transform: scale(1.05); }
    .footer { background:#fcd12a; color:#1a1a1a; padding:40px 20px; font-size:13px; font-weight:400; margin-top:60px; }
    .footer h5 { font-weight:500; font-size:14px; margin-bottom:12px; }
    .footer-logo { height:40px; margin-bottom:8px; }
    .footer p, .footer li, .footer .text-small { font-size:12px; font-weight:400; margin-bottom:4px; }
    .footer .col ul { padding-left:0; list-style:none; }
    .footer .col ul li::before { content:"• "; margin-right:4px; color:black; }
    .fade-out { opacity:0; transform: scale(0.95); transition: all 0.3s ease; }
    .fade-in { opacity:1; transform: scale(1); transition: all 0.3s ease; }
    .modal-overlay { position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); display:none; justify-content:center; align-items:center; z-index:9999; }
    .modal-box { background:#fff; padding:25px 30px; border-radius:15px; text-align:center; max-width:350px; width:90%; box-shadow:0 5px 15px rgba(0,0,0,0.2); animation: fadeIn 0.3s ease; }
    .modal-box h4 { margin-bottom:10px; color:#0d3b78; }
    .modal-box p { margin-bottom:20px; color:#555; font-size:14px; }
    .modal-actions { display:flex; justify-content:center; gap:10px; }
    .btn-logout { background:linear-gradient(90deg,#8dc6eb,#5478bb); border:none; padding:10px 18px; border-radius:8px; color:#fff; font-weight:600; cursor:pointer; }
    .btn-cancel { background:#ccc; border:none; padding:10px 18px; border-radius:8px; font-weight:600; cursor:pointer; }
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

<!-- SECTION SERVICES -->
<div class="container-section">
  <h1 data-aos="zoom-in">Service Kami</h1>

  <div class="mb-4 d-flex justify-content-center align-items-center gap-2">
    <input type="text" id="searchService" class="form-control w-50 shadow-sm rounded-pill px-4 py-2" placeholder="🔍 Cari layanan...">
    <button id="refreshBtn" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm">
      <i class="bi bi-arrow-clockwise"></i>
    </button>
  </div>

  <div class="row justify-content-center g-4" id="serviceList">
    @foreach($layanans as $layanan)
    <div class="col-md-4 service-item" data-aos="fade-up">
        <div class="card-custom shadow-lg h-100">
            <img src="{{ asset('storage/'.$layanan->gambar) }}" alt="{{ $layanan->nama }}">
            <h3 class="service-title fw-bold text-primary">{{ $layanan->nama }}</h3>
            <p class="text-muted">{{ $layanan->deskripsi }}</p>
            <h4 class="text-success fw-bold">
                {{ $layanan->harga ? 'Rp '.number_format($layanan->harga,0,',','.') : 'Harga belum tersedia' }}
            </h4>
            <a href="{{ route('getko') }}" class="btn btn-custom mt-2">Pesan Sekarang</a>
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


<script src="../css/bootstrap.bundle.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration:800, once:true });

  const searchInput = document.getElementById("searchService");
  const refreshBtn = document.getElementById("refreshBtn");

  searchInput.addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    document.querySelectorAll(".service-item").forEach(service => {
      let title = service.querySelector(".service-title").textContent.toLowerCase();
      if(title.includes(filter)) { 
        service.classList.remove("fade-out"); 
        service.classList.add("fade-in"); 
        service.style.display="";
      } else { 
        service.classList.remove("fade-in"); 
        service.classList.add("fade-out"); 
        setTimeout(()=>service.style.display="none",300); 
      }
    });
  });

  refreshBtn.addEventListener("click", function() {
    searchInput.value="";
    document.querySelectorAll(".service-item").forEach(service => { 
      service.classList.remove("fade-out"); 
      service.classList.add("fade-in"); 
      service.style.display=""; 
    });
  });

  function openLogoutModal(e){ e.preventDefault(); document.getElementById("logoutModal").style.display="flex"; }
  function closeLogoutModal(){ document.getElementById("logoutModal").style.display="none"; }
</script>
</body>
</html>

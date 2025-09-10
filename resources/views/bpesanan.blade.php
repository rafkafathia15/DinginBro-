<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pesanan</title>

  <!-- Bootstrap & Fonts -->
  <link href="../css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f6faff;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .navbar { background: linear-gradient(90deg, #8dc6eb, #b5d9f2); padding: 0.7rem 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); animation: slideDown 0.8s ease; }
    .nav-link { color: #000; font-weight: 500; margin-left: 20px; transition: color 0.3s ease; }
    .nav-link:hover { color: #004b87; }
    .logo { height: 40px; }

    .detail-container { width: 90%; max-width: 1400px; margin: 40px auto; background: #e6f0fa; padding: 50px; border-radius: 20px; box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #004a7f; margin-bottom: 20px; font-weight: 700; }
    .btn-transaksi { display: block; width: 100%; text-align: center; padding: 12px 0; border: none; border-radius: 10px; background-color: #457b9d; color: #fff; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease-in-out; margin-top: 20px; }
    .btn-transaksi:hover { background-color: #1d3557; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.2); }

    /* ================= FOOTER ================= */
    footer.footer {
      background: #FFD700;
      color: #000;
      padding: 40px 20px 20px;
      margin-top: auto;
      box-shadow: 0 -3px 10px rgba(0,0,0,0.1);
    }
    footer.footer h5 {
      font-weight: 600;
      margin-bottom: 12px;
      font-size: 16px;
      color: #000;
    }
    footer.footer p, footer.footer li, footer.footer .text-small {
      font-size: 13px;
      margin: 0 0 6px 0;
      color: #111;
    }
    .footer-logo {
      max-width: 130px;
      margin-bottom: 12px;
      transition: transform 0.4s ease;
    }
    .footer-logo:hover { transform: scale(1.08); }
    footer.footer a img {
      margin-right: 10px;
      transition: transform 0.3s ease, filter 0.3s ease;
      border-radius: 50%;
    }
    footer.footer a img:hover {
      transform: scale(1.25) rotate(5deg);
      filter: brightness(1.3);
    }
    footer.footer ul { padding-left: 0; }
    footer.footer ul li {
      list-style: none;
      margin-bottom: 6px;
      transition: transform 0.3s ease;
    }
    footer.footer ul li:hover { transform: translateX(5px); color: #222; }
    .footer-copyright {
      font-size: 11px;
      margin-top: 20px;
      text-align: center;
      opacity: 0.8;
    }


    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; justify-content: center; align-items: center; z-index: 9999; }
    .modal-box { background: #fff; padding: 25px 30px; border-radius: 15px; text-align: center; max-width: 350px; width: 90%; box-shadow: 0 5px 15px rgba(0,0,0,0.2); animation: fadeIn 0.3s ease; }
    .btn-logout { background: linear-gradient(90deg, #8dc6eb, #5478bb); border: none; padding: 10px 18px; border-radius: 8px; color: #fff; font-weight: 600; cursor: pointer; transition: 0.3s; }
    .btn-logout:hover { background: linear-gradient(90deg, #5478bb, #8dc6eb); }
    .btn-cancel { background: #ccc; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; }
    .btn-cancel:hover { background: #999; }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg" data-aos="fade-down">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#"><img src="../asset/logo2.png" alt="logo" class="logo" /></a>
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

  <div class="detail-container" data-aos="fade-up" id="detailPesanan">
    <h2>Detail Pesanan</h2>

    <p><strong>No. Transaksi :</strong> {{ $pesanan->id }}</p>
    <p><strong>Nama :</strong> {{ $pesanan->nama ?? '-' }}</p>
    <p><strong>No. HP :</strong> {{ $pesanan->telepon }}</p>
    <p><strong>Alamat :</strong> {{ $pesanan->lokasi }}</p>
    <p><strong>Layanan :</strong> {{ $pesanan->layanan->nama }}</p>
    <p><strong>Jadwal :</strong> {{ $pesanan->jadwal }}</p>
    <p><strong>Pembayaran :</strong> {{ ucfirst($pesanan->pembayaran) }}</p>
    <p><strong>Catatan :</strong> {{ $pesanan->pesan ?? '-' }}</p>

    <hr>

    <p><strong>Harga Layanan :</strong> Rp {{ number_format($pesanan->layanan->harga ?? 0,0,',','.') }}</p>
<p><strong>Biaya Tambahan :</strong> Rp {{ number_format($pesanan->biaya_tambahan ?? 0,0,',','.') }}</p>
<p><strong>Total :</strong> Rp {{ number_format(($pesanan->layanan->harga ?? 0) + ($pesanan->biaya_tambahan ?? 0),0,',','.') }}</p>


    <form action="{{ route('pesanan.selesai', $pesanan->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn-transaksi">Selesaikan Transaksi</button>
    </form>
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






  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
    function openLogoutModal(e){ e.preventDefault(); document.getElementById("logoutModal").style.display = "flex"; }
    function closeLogoutModal(){ document.getElementById("logoutModal").style.display = "none"; }
  </script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pesanan</title>

  <!-- Bootstrap & Fonts -->
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet"/>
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

    /* ================= DETAIL CONTAINER ================= */
    .detail-container {
      width: 90%;
      max-width: 1400px;
      margin: 40px auto;
      background: #e6f0fa;
      padding: 50px;
      border-radius: 20px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #004a7f;
      margin-bottom: 20px;
      font-weight: 700;
    }

    .btn-transaksi {
      display: block;
      width: 100%;
      text-align: center;
      padding: 12px 0;
      border: none;
      border-radius: 10px;
      background-color: #457b9d;
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease-in-out;
    }
    .btn-transaksi:hover {
      background-color: #1d3557;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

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

  .modal-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.3);
    z-index: 9999;
  }
  .modal-box i.bi-check-circle-fill {
    font-size: 28px;
    margin-right: 8px;
  }
  </style>
</head>
<body>

  <!-- ================= NAVBAR ================= -->
  <nav class="navbar navbar-expand-lg" data-aos="fade-down">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="{{ asset('asset/logo2.png') }}" alt="logo" class="logo" />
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

  <!-- ================= MODAL PEMBAYARAN BERHASIL ================= -->
<div id="successModal" class="modal-overlay" style="display:flex; justify-content:center; align-items:center;">
  <div class="modal-box" style="max-width:400px; text-align:center; background:#FFFFFF; border:2px solid #2F679F;">
    <h4 style="color:#2F679F;"><i class="bi bi-check-circle-fill"></i> Pembayaran Berhasil!</h4>
    <p style="color:#2F679F;">Terima kasih, pembayaran Anda telah berhasil diproses.</p>
    <button style="background: linear-gradient(90deg, #699ACD, #83BEDE); color:#fff; border:none; padding:10px 20px; border-radius:8px; font-weight:600; cursor:pointer; margin-top:10px;" onclick="closeSuccessModal()">
      Tutup
    </button>
  </div>
</div>

<script>
  // Tampilkan popup otomatis saat halaman dimuat
  window.addEventListener('DOMContentLoaded', (event) => {
    const modal = document.getElementById('successModal');
    modal.style.display = 'flex';

    // Hilangkan popup otomatis setelah 5 detik
    setTimeout(() => {
      modal.style.display = 'none';
    }, 5000);
  });

  function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';
  }
</script>

<style>
  .modal-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.3);
    z-index: 9999;
  }
  .modal-box i.bi-check-circle-fill {
    font-size: 28px;
    margin-right: 8px;
  }
</style>


  <!-- ================= DETAIL PESANAN ================= -->
<div style="position: relative; max-width: 1200px; margin: 40px auto 0; padding: 0 20px;">
  <h2 style="color:#004a7f; text-align: center; margin: 0;">Detail Pesanan</h2>
  <button style="position: absolute; right: -500px; top: 50%; transform: translateY(-50%);
                 padding:5px 10px; font-size:14px; background:#457b9d; color:#fff; border-radius:8px;"
          onclick="cetakStruk()">
    Cetak Struk
  </button>
</div>

<div class="detail-container" data-aos="fade-up" id="detailPesanan">

  <p><strong>No. Transaksi :</strong> {{ $pesanan->id }}</p>
  <p><strong>Nama :</strong> {{ $pesanan->nama }}</p>
  <p><strong>No. HP :</strong> {{ $pesanan->telepon }}</p>
  <p><strong>Alamat :</strong> {{ $pesanan->lokasi }}</p>
  <p><strong>Layanan :</strong> {{ $pesanan->layanan->nama }}</p>
  <p><strong>Jadwal :</strong> {{ $pesanan->jadwal }}</p>
  <p><strong>Pembayaran :</strong> {{ ucfirst($pesanan->pembayaran) }}</p>
  <p><strong>Catatan :</strong> {{ $pesanan->pesan ?? '-' }}</p>
  <p><strong>Teknisi :</strong> {{ $pesanan->teknisi->nama ?? '-' }}</p> <!-- Tambahan -->

  <hr>

  <p><strong>Harga Layanan :</strong> Rp {{ number_format($pesanan->layanan->harga ?? 0,0,',','.') }}</p>
  <p><strong>Biaya Tambahan :</strong> Rp {{ number_format($pesanan->biaya_tambahan ?? 0,0,',','.') }}</p>
  <p><strong>Total :</strong> Rp {{ number_format(($pesanan->layanan->harga ?? 0) + ($pesanan->biaya_tambahan ?? 0),0,',','.') }}</p>

  <p class="fw-bold text-success mb-3" style="font-size:16px;">
      <i class="bi bi-check-circle-fill me-2"></i> Pembayaran Berhasil
  </p>

  <!-- Tombol Lihat Data Diri Teknisi -->
  <button class="btn-transaksi mb-2" style="background:#f4b400;" onclick="openTeknisiModal()">Lihat Data Diri Teknisi</button>

  <!-- Tombol selesai akan memunculkan konfirmasi cetak struk -->
  <button class="btn-transaksi" onclick="openSelesaiModal()">Selesai</button>
</div>

<!-- ================= MODAL DATA DIRI TEKNISI ================= -->
<div id="teknisiModal" class="modal-overlay" style="display:none;">
  <div class="modal-box" style="max-width:650px; background:#fff; text-align:left;">
    <h4 style="color:#004a7f; margin-bottom:15px;">Data Diri Teknisi AC</h4>
    <p>Hai Bapak/Ibu {{ $pesanan->nama }}! Teknisi kami sedang menuju lokasi Anda.</p>
    <hr>

    <div style="display:flex; align-items:flex-start; gap:20px;">
      {{-- FOTO TEKNISI --}}
      @if(!empty($pesanan->teknisi->foto))
        <div style="flex:0 0 150px; text-align:center;">
          <img src="{{ asset('storage/' . $pesanan->teknisi->foto) }}" 
               alt="Foto {{ $pesanan->teknisi->nama }}" 
               style="width:150px; height:150px; object-fit:cover; border-radius:12px; border:2px solid #ccc;">
        </div>
      @else
        <div style="flex:0 0 150px; text-align:center; color:#888; font-size:14px;">
          (Foto teknisi belum tersedia)
        </div>
      @endif

      {{-- INFORMASI TEKNISI --}}
      <div style="flex:1;">
        <p><strong>ID Teknisi:</strong> {{ $pesanan->teknisi->id_teknisi ?? '-' }}</p>
        <p><strong>Nama:</strong> {{ $pesanan->teknisi->nama ?? '-' }}</p>
        <p><strong>Email:</strong> {{ $pesanan->teknisi->email ?? '-' }}</p>
        <p><strong>No. HP:</strong> {{ $pesanan->teknisi->telepon ?? '-' }}</p>
        <p><strong>Bidang Pekerjaan:</strong> {{ $pesanan->teknisi->bidang ?? 'Jasa Cuci AC' }}</p>
        <p><strong>Jadwal Kedatangan:</strong> {{ $pesanan->jadwal }}</p>
      </div>
    </div>

    <div class="modal-actions" style="margin-top:20px;">
      <a target="_blank" href="https://wa.me/{{ $pesanan->teknisi->telepon }}" 
         class="btn-logout" style="background:#25D366;">Chat WhatsApp</a>
      <button class="btn-cancel" onclick="closeTeknisiModal()">Tutup</button>
    </div>
  </div>
</div>



<!-- ================= MODAL KONFIRMASI SELESAI ================= -->
<div id="selesaiModal" class="modal-overlay" style="display:none;">
  <div class="modal-box">
    <h4>Sudah Cetak Struk?</h4>
    <p>Jika belum, harap cetak struk terlebih dahulu.</p>
    <div class="modal-actions">
      <button class="btn-cancel" onclick="closeSelesaiModal()">Belum</button>
      <a href="{{ route('pesanan.rating', $pesanan->id) }}" class="btn-logout">Sudah</a>
    </div>
  </div>
</div>


<script>
  function openTeknisiModal(){ document.getElementById('teknisiModal').style.display='flex'; }
  function closeTeknisiModal(){ document.getElementById('teknisiModal').style.display='none'; }
  function openSelesaiModal(){ document.getElementById('selesaiModal').style.display='flex'; }
  function closeSelesaiModal(){ document.getElementById('selesaiModal').style.display='none'; }
</script>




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
    function openLogoutModal(e) {
      e.preventDefault();
      document.getElementById("logoutModal").style.display = "flex";
    }
    function closeLogoutModal() {
      document.getElementById("logoutModal").style.display = "none";
    }
  </script>

  <script>
  // Tampilkan popup otomatis saat halaman dimuat
  window.addEventListener('DOMContentLoaded', (event) => {
    const modal = document.getElementById('successModal');
    modal.style.display = 'flex';

    // Hilangkan popup otomatis setelah 5 detik
    setTimeout(() => {
      modal.style.display = 'none';
    }, 5000);
  });

  function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';
  }
</script>

  <script>
function cetakStruk() {
  const hargaLayanan = {{ $pesanan->layanan->harga ?? 0 }};
  const biayaTambahan = {{ $pesanan->biaya_tambahan ?? 0 }};
  const total = hargaLayanan + biayaTambahan;

  const pesanan = {
    id: "{{ $pesanan->id }}",
    nama: "{{ $pesanan->nama }}",
    telepon: "{{ $pesanan->telepon }}",
    lokasi: "{{ $pesanan->lokasi }}",
    layanan: "{{ $pesanan->layanan->nama }}",
    teknisi: "{{ $pesanan->teknisi->nama ?? '-' }}", // <--- tambah ini
    jadwal: "{{ $pesanan->jadwal }}",
    pembayaran: "{{ ucfirst($pesanan->pembayaran) }}",
    pesan: "{{ $pesanan->pesan ?? '-' }}",
    harga: hargaLayanan.toLocaleString('id-ID'),
    biaya_tambahan: biayaTambahan.toLocaleString('id-ID'),
    total: total.toLocaleString('id-ID')
  };

  const win = window.open('', '', 'height=700,width=900');
  win.document.write(`
    <html>
      <head>
        <title>Struk Pesanan</title>
        <style>
          body { font-family: 'Courier New', monospace; padding:20px; }
          h2 { text-align:center; color:#004a7f; margin-bottom:5px; }
          .line { border-top:1px dashed #000; margin:10px 0; }
          table { width:100%; border-collapse: collapse; margin-bottom:10px; }
          td { padding:4px 6px; vertical-align: top; }
          .header-col { font-weight:bold; width:30%; }
          .total { font-weight:bold; font-size:16px; text-align:right; }
        </style>
      </head>
      <body>
        <h2>AC SERVICE PROFESSIONAL</h2>
        <p style="text-align:center;">Jln. Sabar No.123, Gunung Putri<br>
        Telp: (0857) 2490-1994 | www.dinginbro.com</p>
        <div class="line"></div>
        <table>
          <tr><td class="header-col">No. Transaksi</td><td>${pesanan.id}</td></tr>
          <tr><td class="header-col">Nama</td><td>${pesanan.nama}</td></tr>
          <tr><td class="header-col">No. HP</td><td>${pesanan.telepon}</td></tr>
          <tr><td class="header-col">Alamat/Lokasi</td><td>${pesanan.lokasi}</td></tr>
        </table>
        <table>
          <tr><td class="header-col">Layanan</td><td>${pesanan.layanan}</td></tr>
          <tr><td class="header-col">Teknisi</td><td>${pesanan.teknisi}</td></tr> <!-- tampilkan teknisi -->
          <tr><td class="header-col">Jadwal</td><td>${pesanan.jadwal}</td></tr>
        </table>
        <table>
          <tr><td class="header-col">Metode Pembayaran</td><td>${pesanan.pembayaran}</td></tr>
          <tr><td class="header-col">Catatan</td><td>${pesanan.pesan}</td></tr>
          <tr><td class="header-col">Harga Layanan</td><td>Rp ${pesanan.harga}</td></tr>
          <tr><td class="header-col">Biaya Tambahan</td><td>Rp ${pesanan.biaya_tambahan}</td></tr>
        </table>
        <div class="line"></div>
        <p class="total">TOTAL: Rp ${pesanan.total}</p>
        <div class="line"></div>
        <p style="text-align:center; font-size:12px;">
          Terima kasih atas kepercayaan Anda.<br>
          ** Struk ini sah sebagai bukti transaksi **
        </p>
      </body>
    </html>
  `);
  win.document.close();
  win.print();
}
</script>



</body>
</html>

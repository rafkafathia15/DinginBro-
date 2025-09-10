<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DinginBro! - Kontak</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    /* ====== STYLING ====== */
    body { margin:0; padding:0; background:#f6faff url('../asset/bgkontak.png') no-repeat top right; background-size:contain; font-family:'Poppins',sans-serif; min-height:100vh; }
    .navbar { background-color:#98c9eb; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
    .nav-link { color:#000; font-weight:500; margin-left:20px; transition:0.3s; cursor:pointer; }
    .nav-link:hover { color:#fff; transform:translateY(-2px); }
    .logo { height:40px; margin-right:10px; }
    .kontak-section { padding:60px 5%; display:flex; flex-direction:row; justify-content:space-between; align-items:center; gap:40px; animation:fadeIn 1s ease; }
    .form-kontak { flex:1; max-width:50%; display:flex; flex-direction:column; background:#fff; padding:35px; border-radius:25px; box-shadow:0 8px 24px rgba(0,0,0,0.08); gap:18px; }
    .form-kontak h3 { font-weight:bold; color:#004a7f; margin-bottom:5px; font-size:1.6rem; }
    .form-kontak input, .form-kontak select, .form-kontak textarea { border:2px solid transparent; border-radius:16px; padding:12px 18px; background-color:#f1f7fb; font-size:14px; width:100%; transition: all 0.3s ease; }
    .form-kontak input:focus, .form-kontak select:focus, .form-kontak textarea:focus { border-color:#4da3dd; background:#fff; outline:none; box-shadow:0 0 6px rgba(77,163,221,0.4); }
    .form-kontak textarea { resize:none; }
    .form-kontak button { background:linear-gradient(90deg, #2c6d84, #1e4d5d); color:white; border:none; border-radius:18px; padding:12px 25px; font-weight:bold; cursor:pointer; transition: all 0.3s ease; }
    .form-kontak button:hover { transform:scale(1.05); background:linear-gradient(90deg, #1e4d5d, #2c6d84); }
    .gambar-kontak { flex:1; max-width:50%; text-align:center; animation:slideIn 1.2s ease; }
    .gambar-kontak img { width:100%; max-width:480px; border-radius:20px; object-fit:cover; box-shadow:0 6px 16px rgba(0,0,0,0.1); }
    .footer { background-color:#fcd12a; color:#1a1a1a; padding:30px 20px; margin-top:50px; }
    .footer h5 { font-weight:bold; margin-bottom:15px; }
    .footer-logo { height:50px; margin-bottom:10px; }
    @keyframes fadeIn { from{opacity:0;transform:translateY(20px);} to{opacity:1;transform:translateY(0);} }
    @keyframes slideIn { from{opacity:0;transform:translateX(50px);} to{opacity:1;transform:translateX(0);} }
    @media (max-width:768px){ .kontak-section{ flex-direction:column;} .form-kontak, .gambar-kontak{ max-width:100%;} }
    .modal-overlay { position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); display:none; justify-content:center; align-items:center; z-index:9999; }
    .modal-box { background:#fff; padding:25px 30px; border-radius:15px; text-align:center; max-width:350px; width:90%; box-shadow:0 5px 15px rgba(0,0,0,0.2); animation:fadeIn 0.3s ease; }
    .modal-box h4 { margin-bottom:10px; color:#0d3b78; }
    .modal-box p { margin-bottom:20px; color:#555; font-size:14px; }
    .modal-actions { display:flex; justify-content:center; gap:10px; }
    .btn-logout { background:linear-gradient(90deg,#8dc6eb,#5478bb); border:none; padding:10px 18px; border-radius:8px; color:#fff; font-weight:600; cursor:pointer; transition:0.3s; }
    .btn-logout:hover { background:linear-gradient(90deg,#5478bb,#8dc6eb); }
    .btn-cancel { background:#ccc; border:none; padding:10px 18px; border-radius:8px; cursor:pointer; font-weight:600; transition:0.3s; }
    .btn-cancel:hover { background:#999; }
    select, input[type="date"] { transition: all 0.3s ease; }
    #mapModal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center; }
    #mapModal .map-box { width:90%; height:70%; background:#fff; border-radius:15px; position:relative; }
    #map { width:100%; height:100%; border-radius:15px; }
    #mapModal button { position:absolute; top:10px; right:10px; z-index:999; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="../asset/logo2.png" alt="logo" class="logo" />
    </a>
    <div class="ms-auto d-flex align-items-center">
      <a class="nav-link" href="{{ route('homeusr') }}">Home</a>
      <a class="nav-link" href="{{ route('aboutusr') }}">About us</a>
      <a class="nav-link" href="{{ route('serviceusr') }}">Service</a>
      <a class="nav-link" href="{{ route('getko') }}">Contact</a>
      <a class="nav-link d-flex align-items-center" onclick="openLogoutModal()">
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
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button type="submit" class="btn-logout">Ya, Logout</button>
      </form>
      <button class="btn-cancel" id="closeLogoutBtn">Batal</button>
    </div>
  </div>
</div>

<!-- KONTEN -->
<section class="kontak-section">
  <div class="form-kontak">
    <h3>Send us a message</h3>
    <form method="POST" action="{{ route('pesanan.store') }}">
      @csrf
      <input type="text" name="nama" placeholder="Nama Lengkap" required />
      <input type="text" name="telepon" placeholder="Nomor Telepon" required />

      <!-- Input Lokasi & Map Picker -->
      <div style="display:flex; align-items:center; gap:10px; margin-bottom:15px;">
        <input type="text" id="lokasiStep" name="lokasi" placeholder="Pilih Lokasi di Bogor" required style="flex:1;" readonly>
        <div style="background:#007bff; padding:10px 14px; border-radius:10px; cursor:pointer;">
          <i id="openMap" class="fas fa-map-marker-alt" style="color:white; font-size:18px;"></i>
        </div>
      </div>

      <!-- Dropdown Layanan -->
      <select name="layanan_id" id="layanan" required>
        <option value="" disabled selected>Pilih Layanan</option>
        @foreach($layanans as $layanan)
          <option value="{{ $layanan->id }}">{{ $layanan->nama }}</option>
        @endforeach
      </select>

      <!-- DROPDOWN JADWAL -->
       <input type="date" id="tanggalPicker" style="margin-top:8px;" />
      <select id="jadwal" name="jadwal" required>
        <option value="" disabled selected>Pilih Jadwal</option>
      </select>
      

      <select name="pembayaran" required>
        <option value="" disabled selected>Pilih Metode Pembayaran</option>
        <option value="tunai">Tunai</option>
      </select>

      <textarea rows="3" name="pesan" placeholder="Pesan(Contoh:Patokan Rumah/Alamat spesifik)" required></textarea>
      <button type="submit">Kirim Pesanan</button>
    </form>
  </div>

  <div class="gambar-kontak">
    <img src="../asset/kontak.jpg" alt="Customer Service">
  </div>
</section>

<!-- MODAL MAP -->
<div id="mapModal">
  <div class="map-box">
    <div id="map"></div>
    <button onclick="closeMap()">Tutup</button>
  </div>
</div>

<!-- MODAL NOTIFIKASI UNIVERSAL -->
<div id="notifModal" class="modal-overlay">
  <div class="modal-box">
    <div id="notifIcon" style="font-size:40px; margin-bottom:10px;">ℹ️</div>
    <h4 id="notifTitle">Notifikasi</h4>
    <p id="notifMessage"></p>
    <div class="modal-actions">
      <button class="btn-logout" onclick="closeNotif()">OK</button>
    </div>
  </div>
</div>

<script>
  let notifTimer;
  function showNotif(title, message, type="info"){
    const modal = document.getElementById("notifModal");
    const iconEl = document.getElementById("notifIcon");
    const titleEl = document.getElementById("notifTitle");
    const msgEl = document.getElementById("notifMessage");

    titleEl.innerText = title;
    msgEl.innerText = message;

    if(type==="success"){ iconEl.innerHTML="✅"; iconEl.style.color="green"; }
    else if(type==="warning"){ iconEl.innerHTML="⚠️"; iconEl.style.color="#fcd12a"; }
    else if(type==="error"){ iconEl.innerHTML="❌"; iconEl.style.color="red"; }
    else { iconEl.innerHTML="ℹ️"; iconEl.style.color="#0d6efd"; }

    modal.style.display="flex";
    clearTimeout(notifTimer);
    notifTimer = setTimeout(()=> closeNotif(), 3000);
  }

  function closeNotif(){ document.getElementById("notifModal").style.display="none"; }
</script>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="row text-start align-items-start">
      <div class="col-md-4 mb-3">
        <img src="{{ asset('asset/logo2.png') }}" alt="Logo DinginBro" class="footer-logo">
        <div style="font-size:13px; color:#111;">Layanan AC terpercaya dengan teknisi ahli, cepat, efisien, dan terjangkau untuk kenyamanan rumah & bisnis Anda.</div>
        <div class="mt-2">
          <a href="https://wa.me/6285282917804"><img src="{{ asset('asset/logowa1.png') }}" width="24" alt="WhatsApp"></a>
          <a href="https://www.instagram.com/dinginbro_6"><img src="{{ asset('asset/logoig.png') }}" width="24" alt="Instagram"></a>
          <a href="https://x.com/DinginBro_"><img src="{{ asset('asset/xlogo.jpeg') }}" width="24" alt="Twitter"></a>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Kontak</h5>
        <p style="font-size:13px;"><i class="bi bi-geo-alt-fill me-2"></i> Grand Kahuripan, Bogor</p>
        <p style="font-size:13px;"><i class="bi bi-telephone-fill me-2"></i> 0857-2490-1994</p>
        <p style="font-size:13px;"><i class="bi bi-envelope-fill me-2"></i> dinginbro@gmail.com</p>
      </div>
      <div class="col-md-4 mb-3">
        <h5>Layanan</h5>
        <ul class="list-unstyled" style="padding-left:0; font-size:13px;">
          <li>• Service AC • Isi/Ganti Freon AC</li>
          <li>• Cuci AC • Isi/Ganti Freon AC</li>
          <li>• Pasang & Perawatan</li>
        </ul>
      </div>
    </div>
    <div class="row mt-3">
      <div class="col-12 text-center" style="font-size:11px; opacity:0.8;">© 2025 DinginBro. All rights reserved.</div>
    </div>
  </div>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  function openLogoutModal(){ document.getElementById("logoutModal").style.display="flex"; }
  function closeLogoutModal(){ document.getElementById("logoutModal").style.display="none"; }

  // ===== DROPDOWN LOKASI STATIS =====
  const lokasiStep = document.getElementById('lokasiStep');
  const openMap = document.getElementById('openMap');
  const mapModal = document.getElementById('mapModal');
  let map;   // global agar bisa diakses ulang
  let marker;

  const STATIC_LAT = -6.597;
  const STATIC_LON = 106.799;

  async function setLokasi(lat, lon){
    try{
      const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`);
      const data = await res.json();
      const addr = data.address || {};

      const provinsi = addr.state || 'Provinsi Tidak Diketahui';
      const kabupaten = addr.city || addr.county || 'Kabupaten Tidak Diketahui';
      const kecamatan = addr.suburb || addr.village || addr.town || 'Kecamatan Tidak Diketahui';
      const desa = addr.hamlet || addr.road || addr.neighbourhood || 'Desa Tidak Diketahui';

      lokasiStep.value = `${provinsi}/${kabupaten}/${kecamatan}/${desa}`;
    } catch(err){
      console.error(err);
    }
  }

  setLokasi(STATIC_LAT, STATIC_LON);

  openMap.addEventListener('click', ()=>{
    mapModal.style.display='flex';
    if(!map){
      map = L.map('map').setView([STATIC_LAT, STATIC_LON],12);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'© OSM' }).addTo(map);

      map.on('click', e=>{
        if(marker) map.removeLayer(marker);
        marker = L.marker(e.latlng).addTo(map);
        setLokasi(e.latlng.lat, e.latlng.lng);
      });
    }
  });

  function closeMap(){
    mapModal.style.display='none';
  }

  // ===== DROPDOWN JADWAL =====
  const jadwalSelect = document.getElementById('jadwal');
  const tanggalPicker = document.getElementById('tanggalPicker');
  const layananSelect = document.getElementById('layanan');

  const today = new Date().toISOString().split('T')[0];
  tanggalPicker.min = today;
  tanggalPicker.value = today;

  const jamLayanan = ["08:00-10:00","10:00-12:00","13:00-15:00","15:00-17:00"];

  function updateJadwal(){
      const tanggal = tanggalPicker.value;
      console.log("Tanggal picker:", tanggal); // debug ✅
      const day = new Date(tanggal).getDay();

      jadwalSelect.innerHTML = '<option value="" disabled selected>Pilih Jadwal</option>';

      if(day === 0 || day === 6){
          const option = document.createElement('option');
          option.disabled = true;
          option.textContent = "Toko Tutup (Sabtu & Minggu)";
          jadwalSelect.appendChild(option);
          return;
      }

      jamLayanan.forEach(jam => {
          const fullJadwal = `${tanggal} ${jam}`;
          const option = document.createElement('option');
          option.value = fullJadwal;
          option.textContent = jam;
          jadwalSelect.appendChild(option);
      });
  }

  // ✅ panggil setelah fungsi sudah ada
  updateJadwal();

  tanggalPicker.addEventListener('input', function(){
      const day = new Date(this.value).getDay();
      if(day === 0 || day === 6){
          showNotif("Info", "Kami tutup pada Sabtu & Minggu. Silakan pilih hari lain.", "warning");
          this.value = ""; 
          jadwalSelect.innerHTML = '<option value="" disabled selected>Pilih Jadwal</option>';
      } else {
          updateJadwal();
      }
  });

  jadwalSelect.addEventListener('change', async function(){
      const jadwal = this.value;
      const layananId = layananSelect.value;

      if(!layananId){
          showNotif("Silakan pilih layanan terlebih dahulu.");
          this.value = "";
          return;
      }

      try {
          const res = await fetch(`/pesanan/cek-jadwal?jadwal=${encodeURIComponent(jadwal)}&layanan_id=${layananId}`);
          const data = await res.json();

          if(data.status === 'penuh'){
              showNotif("Maaf, jam ini penuh. Coba pilih jadwal berikutnya: " + data.nextJadwal);
              this.value = ""; 
          } else if(data.status === 'tidak_ada_teknisi'){
              showNotif("Maaf, belum ada teknisi yang tersedia untuk layanan ini di jam ini.");
              this.value = "";
          } else if(data.status === 'format_salah'){
              showNotif("Format jadwal tidak valid, silakan pilih ulang.");
              this.value = "";
          }
      } catch(err) {
          console.error(err);
          showNotif("Terjadi kesalahan saat mengecek jadwal.");
          this.value = "";
      }
  });

  layananSelect.addEventListener('change', function(){
      if(jadwalSelect.value){
          jadwalSelect.dispatchEvent(new Event('change'));
      }
  });
</script>


</body>
</html>

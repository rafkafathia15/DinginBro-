<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Layanan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/feather-icons"></script>
  <style>
    body { font-family: 'Poppins', Arial, sans-serif; background-color: #f7f9fc; margin:0; }

    /* ===== Sidebar ===== */
    .sidebar { 
      background: linear-gradient(#eaf3ff, #fefefe); 
      height: 100vh; width: 220px;
      position: fixed; top:0; left:0;
      padding: 20px 0;
      display: flex; flex-direction: column; justify-content: space-between;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
      animation: slideIn 0.5s ease;
    }
    .sidebar img { max-width: 140px; margin: 0 auto 20px; transition: transform 0.3s; }
    .sidebar img:hover { transform: scale(1.05); }
    .nav-link { font-weight: 500; color: #333; padding: 12px 20px; display: block;
      border-radius: 8px; margin: 4px 10px; text-decoration: none; transition:0.3s;}
    .nav-link:hover { background:#e3efff; color:#0d3b78; }
    .logout { color:red; cursor:pointer; width:180px; }

    /* ===== Main ===== */
    main { margin-left: 240px; padding: 20px; animation: fadeIn 0.8s ease; }

    /* ===== Card ===== */
    .layanan-card { transition: transform 0.3s, box-shadow 0.3s; }
    .layanan-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

    /* ===== Modal ===== */
    .modal-overlay {
      position: fixed; top:0; left:0; width:100%; height:100%;
      background: rgba(0,0,0,0.5); display:none;
      justify-content:center; align-items:center; z-index:9999;
    }
    .modal-box {
      background: #fff; padding: 25px 30px; border-radius: 15px;
      max-width: 500px; width: 95%; box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      animation: slideDown 0.3s forwards;
    }
    @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
    @keyframes slideIn { from {transform:translateX(-220px);opacity:0;} to {transform:translateX(0);opacity:1;} }
    @keyframes slideDown { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }
  </style>
  <script>
    function filterLayanan(){
      let input=document.getElementById("searchInput").value.toLowerCase();
      document.querySelectorAll(".layanan-card").forEach(card=>{
        let nama=card.querySelector(".nama-layanan").textContent.toLowerCase();
        card.style.display=nama.includes(input)?"":"none";
      });
    }
    function openLogoutModal(e){ e.preventDefault(); document.getElementById('logoutModal').style.display='flex'; }
    function closeLogoutModal(){ document.getElementById('logoutModal').style.display='none'; }

    function openAddModal(){ document.getElementById('addLayananModal').style.display='flex'; }
    function closeAddModal(){ document.getElementById('addLayananModal').style.display='none'; }

    function openDeleteModal(actionUrl) {
      document.getElementById('deleteForm').action = actionUrl;
      document.getElementById('deleteModal').style.display = 'flex';
    }
    function closeDeleteModal() {
      document.getElementById('deleteModal').style.display = 'none';
    }
  </script>
</head>
<body class="flex min-h-screen">

  <!-- Sidebar -->
<div class="sidebar">
  <div>
    <img src="{{ asset('asset/logo2.png') }}" alt="DinginBro!">
    <nav>
      <a class="nav-link" href="{{ route('admin.homeadm') }}">Dashboard</a>
      <a class="nav-link" href="{{ route('admin.booking.index') }}">Manajemen Booking</a>
      <a class="nav-link" href="{{ route('admin.layanan.index') }}">Layanan</a>
      <a class="nav-link" href="{{ route('admin.teknisi.index') }}">Manajemen Teknisi</a>
      <a class="nav-link" href="{{ route('admin.ulasan') }}">Ulasan</a>
      <a class="nav-link" href="{{ route('admin.pengaturan') }}">Pengaturan</a>
    </nav>
  </div>
  <a class="nav-link logout" onclick="openLogoutModal(event)">Logout</a>
</div>


  <!-- Logout Modal -->
  <div id="logoutModal" class="modal-overlay">
    <div class="modal-box text-center">
      <h4 class="text-lg font-semibold text-blue-900 mb-2">Yakin ingin logout?</h4>
      <p class="text-sm text-gray-600 mb-4">Pilih "Ya" untuk keluar atau "Tidak" untuk membatalkan.</p>
      <div class="flex justify-center gap-3">
        <form method="POST" action="{{ route('logout') }}"> @csrf
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Ya</button>
        </form>
        <button type="button" class="bg-gray-300 px-4 py-2 rounded-lg" onclick="closeLogoutModal()">Tidak</button>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="modal-overlay">
    <div class="modal-box text-center">
      <h4 class="text-lg font-semibold text-blue-900 mb-2">Yakin ingin menghapus?</h4>
      <p class="text-sm text-gray-600 mb-4">Data layanan yang dihapus tidak bisa dikembalikan.</p>
      <div class="flex justify-center gap-3">
        <form id="deleteForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg">Ya</button>
        </form>
        <button type="button" class="bg-gray-300 px-4 py-2 rounded-lg" onclick="closeDeleteModal()">Tidak</button>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Layanan -->
  <div id="addLayananModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="text-xl font-bold mb-4 text-blue-900">Tambah Layanan</h2>
      <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Nama Layanan</label>
        <input type="text" name="nama" class="w-full border rounded px-3 py-2 mb-3" required>
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="w-full border rounded px-3 py-2 mb-3"></textarea>
        <label>Harga</label>
        <input type="text" name="harga" class="w-full border rounded px-3 py-2 mb-3" required>
        <label>Gambar</label>
        <input type="file" name="gambar" class="w-full mb-3">
        <label>Status</label>
        <select name="status" class="w-full border rounded px-3 py-2 mb-5">
          <option value="Aktif">Aktif</option>
          <option value="Non Aktif">Non Aktif</option>
        </select>
        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
          <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Main Content -->
  <main class="flex-1 p-8">
    <div class="flex justify-between items-center mb-6">
      <div>
        <h1 class="text-3xl font-bold text-blue-900 mb-1">Layanan</h1>
        <p class="text-gray-600">Tambah, ubah, atau hapus layanan yang tersedia untuk pelanggan.</p>
      </div>
      <!-- Tombol Tambah -->
      <button onclick="openAddModal()" 
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
        + Tambah Layanan
      </button>
    </div>

    <!-- Search -->
    <div class="mb-8">
      <input id="searchInput" onkeyup="filterLayanan()" 
        type="text" placeholder="Search Jenis Layanan" 
        class="w-full md:w-1/2 px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
    </div>

    <!-- Grid Layanan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($layanans as $layanan)
      <div class="layanan-card bg-white rounded-2xl shadow p-3 flex flex-col">
        @if($layanan->gambar)
          <img src="{{ asset('storage/'.$layanan->gambar) }}" class="h-40 w-full object-cover rounded-xl mb-3" alt="{{ $layanan->nama }}">
        @else
          <img src="{{ asset('asset/default.jpg') }}" class="h-40 w-full object-cover rounded-xl mb-3" alt="Default">
        @endif

        <div class="px-2 flex-1">
          <h3 class="nama-layanan font-semibold text-lg">{{ $layanan->nama }}</h3>
          <p class="text-sm flex items-center mt-1">
            <span class="w-3 h-3 {{ strtolower($layanan->status)=='aktif'?'bg-green-500':'bg-red-500' }} rounded-full mr-2"></span>
            <span class="{{ strtolower($layanan->status)=='aktif'?'text-green-600':'text-red-600' }}">
              {{ ucfirst($layanan->status) }}
            </span>
          </p>
        </div>

        <div class="mt-3 px-2 flex justify-between items-center">
          <a href="{{ route('admin.layanan.edit',$layanan->id) }}" 
            class="px-4 py-1 text-sm rounded-lg border border-gray-400 hover:bg-gray-100">
            Edit
          </a>

          <!-- Delete Button (open modal) -->
          <button type="button" onclick="openDeleteModal('{{ route('admin.layanan.destroy',$layanan->id) }}')" 
                  class="text-red-500 hover:text-red-700">
            <i data-feather="trash-2"></i>
          </button>

          <!-- Toggle Status -->
          <form action="{{ route('admin.layanan.toggle',$layanan->id) }}" method="POST">
            @csrf @method('PATCH')
            <label class="inline-flex relative items-center cursor-pointer">
              <input type="checkbox" class="sr-only peer"
              {{ $layanan->status==='Aktif'?'checked':'' }} onchange="this.form.submit()">
              <div class="w-11 h-6 bg-gray-200 rounded-full peer
                peer-checked:bg-green-500 peer-focus:ring-2 peer-focus:ring-green-300 transition"></div>
            </label>
          </form>
        </div>
      </div>
      @endforeach
    </div>
  </main>

  <script> feather.replace(); </script>
</body>
</html>

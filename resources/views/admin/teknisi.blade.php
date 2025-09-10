<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Teknisi</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/feather-icons"></script>
  <style>
    body { font-family: 'Poppins', Arial, sans-serif; background-color: #f7f9fc; margin:0; }
    .sidebar { background: linear-gradient(#eaf3ff, #fefefe); height: 100vh; width: 220px; position: fixed; top:0; left:0; padding: 20px 0; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 2px 0 5px rgba(0,0,0,0.1); animation: slideIn 0.5s ease; }
    .sidebar img { max-width: 140px; margin: 0 auto 20px; transition: transform 0.3s; }
    .sidebar img:hover { transform: scale(1.05); }
    .nav-link { font-weight: 500; color: #333; padding: 12px 20px; display: block; border-radius: 8px; margin: 4px 10px; text-decoration: none; transition:0.3s;}
    .nav-link:hover { background:#e3efff; color:#0d3b78; }
    .logout { color:red; cursor:pointer; width:180px; }
    main { margin-left: 240px; padding: 20px; animation: fadeIn 0.8s ease; }
    .card { transition: transform 0.3s, box-shadow 0.3s; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    .modal-overlay { position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); display:none; justify-content:center; align-items:center; z-index:9999; }
    .modal-box { background: #fff; padding: 25px 30px; border-radius: 15px; max-width: 500px; width: 95%; box-shadow: 0 5px 15px rgba(0,0,0,0.2); animation: slideDown 0.3s forwards; }
    .btn-logout { background: linear-gradient(90deg, #8dc6eb, #5478bb); border: none; padding: 10px 18px; border-radius: 8px; color: #fff; font-weight: 600; cursor: pointer; transition: 0.3s; }
.btn-logout:hover { background: linear-gradient(90deg, #5478bb, #8dc6eb); }
.btn-cancel { background: #ccc; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; }
.btn-cancel:hover { background: #999; }
    @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
    @keyframes slideIn { from {transform:translateX(-220px);opacity:0;} to {transform:translateX(0);opacity:1;} }
    @keyframes slideDown { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }
  </style>
  <script>
    function filterTeknisi(){
        let input = document.getElementById("searchInput").value.toLowerCase();
        document.querySelectorAll(".card").forEach(card=>{
            let nama = card.querySelector(".nama-teknisi").textContent.toLowerCase();
            card.style.display = nama.includes(input) ? "" : "none";
        });
    }
    function openAddModal(){ document.getElementById('addTeknisiModal').style.display='flex'; }
    function closeAddModal(){ document.getElementById('addTeknisiModal').style.display='none'; }
    function openEditModal(teknisi){
        document.getElementById('editTeknisiForm').action = "/admin/teknisi/" + teknisi.id;
        document.getElementById('editNama').value = teknisi.nama;
        document.getElementById('editEmail').value = teknisi.email;
        document.getElementById('editTelepon').value = teknisi.telepon;
        document.getElementById('editStatus').value = teknisi.status;
        let layananSelect = document.getElementById('editLayanan');
        for(let option of layananSelect.options){ option.selected = (teknisi.layanan_id == option.value); }
        let jamSelect = document.getElementById('editJam');
        for(let option of jamSelect.options){ option.selected = (teknisi.jam == option.value); }
        document.getElementById('editTeknisiModal').style.display='flex';
    }
    function closeEditModal(){ document.getElementById('editTeknisiModal').style.display='none'; }
    function openDeleteModal(actionUrl){ document.getElementById('deleteForm').action = actionUrl; document.getElementById('deleteModal').style.display = 'flex'; }
    function closeDeleteModal(){ document.getElementById('deleteModal').style.display = 'none'; }
  </script>
</head>
<body class="flex min-h-screen">

<!-- Sidebar -->
<div class="sidebar">
    <div>
        <img src="{{ asset('asset/logo2.png') }}" alt="DinginBro!">
        <nav class="nav flex-column">
            <a class="nav-link" href="{{ route('admin.homeadm') }}">Dashboard</a>
            <a class="nav-link" href="{{ route('admin.booking.index') }}">Manajemen Booking</a>
            <a class="nav-link" href="{{ route('admin.layanan.index') }}">Layanan</a>
            <a class="nav-link" href="{{ route('admin.teknisi.index') }}">Manajemen Teknisi</a>
            <a class="nav-link" href="{{ route('admin.ulasan') }}">Ulasan</a>
            <a class="nav-link" href="{{ route('admin.pengaturan') }}">Pengaturan</a>
        </nav>
    </div>
    <a href="#" class="nav-link logout" onclick="openLogoutModal(event)">Logout</a>
</div>

<!-- ✅ Main Content -->
<main class="flex-1 p-8">
  <div class="flex justify-between items-center mb-6">
    <div>
      <h1 class="text-3xl font-bold text-blue-900 mb-1">Manajemen Teknisi</h1>
      <p class="text-gray-600">Tambah, ubah, atau hapus teknisi yang tersedia.</p>
    </div>
    <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
      + Tambah Teknisi
    </button>
  </div>

  <div class="mb-8">
    <input id="searchInput" onkeyup="filterTeknisi()" type="text" placeholder="Cari Teknisi..." 
      class="w-full md:w-1/2 px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300">
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-3 gap-6 px-4 justify-items-center">
    @foreach($teknisis as $teknisi)
    <div class="card bg-white rounded-2xl shadow p-4 flex w-full max-w-xl gap-6">
      <!-- Foto -->
      <div class="w-32 h-32 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
        <img src="{{ $teknisi->foto ? asset('storage/'.$teknisi->foto) : asset('asset/default.jpg') }}" 
             class="w-full h-full object-cover" alt="{{ $teknisi->nama }}">
      </div>

      <!-- Info Teknisi -->
      <div class="flex-1 flex flex-col justify-between">
        <div class="space-y-1">
          <h3 class="nama-teknisi font-semibold text-lg">{{ $teknisi->nama }}</h3>
          <p class="text-gray-600 text-sm">{{ $teknisi->email }}</p>
          <p class="text-gray-600 text-sm">{{ $teknisi->telepon }}</p>
          <p class="text-sm flex items-center gap-2">
            <span class="w-3 h-3 {{ strtolower($teknisi->status)=='aktif'?'bg-green-500':'bg-red-500' }} rounded-full"></span>
            <span class="{{ strtolower($teknisi->status)=='aktif'?'text-green-600':'text-red-600' }}">{{ ucfirst($teknisi->status) }}</span>
          </p>
          <p class="text-gray-600 text-sm"><strong>Bidang:</strong> {{ $teknisi->layanan->nama ?? '-' }}</p>
          <p class="text-gray-600 text-sm"><strong>Jam:</strong> {{ $teknisi->jam ?? '-' }}</p>
        </div>

        <!-- Tombol -->
        <div class="flex gap-2 mt-2">
          <button type="button" onclick='openEditModal(@json($teknisi))' 
            class="px-2 py-1 text-xs rounded-lg border border-gray-400 hover:bg-gray-100">Edit</button>

          <button type="button" onclick="openDeleteModal('{{ route('admin.teknisi.destroy',$teknisi->id) }}')" 
            class="text-red-500 hover:text-red-700">
            <i data-feather="trash-2"></i>
          </button>

          <form action="{{ route('admin.teknisi.toggle',$teknisi->id) }}" method="POST">
            @csrf @method('PATCH')
            <label class="inline-flex relative items-center cursor-pointer">
              <input type="checkbox" class="sr-only peer" {{ $teknisi->status==='Aktif'?'checked':'' }} onchange="this.form.submit()">
              <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-green-500 transition"></div>
            </label>
          </form>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</main>

<!-- Modal Tambah Teknisi -->
<div id="addTeknisiModal" class="modal-overlay">
  <div class="modal-box">
    <h2 class="text-xl font-bold mb-4 text-blue-900">Tambah Teknisi</h2>
    <form action="{{ route('admin.teknisi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf

      <div>
        <label class="block font-medium">Nama</label>
        <input type="text" name="nama" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block font-medium">Email</label>
        <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block font-medium">No. Telepon</label>
        <input type="text" name="telepon" class="w-full border rounded px-3 py-2">
      </div>

      <div>
        <label class="block font-medium">Bidang Pekerjaan</label>
        <select name="layanan_id" class="w-full border rounded px-3 py-2" required>
          <option value="" disabled selected>Pilih bidang pekerjaan</option>
          @foreach($layanans as $layanan)
            <option value="{{ $layanan->id }}">{{ $layanan->nama }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block font-medium">Foto</label>
        <input type="file" name="foto" class="w-full">
      </div>

      <div>
        <label class="block font-medium">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
          <option value="Aktif">Aktif</option>
          <option value="Non Aktif">Non Aktif</option>
        </select>
      </div>

      <div>
        <label class="block font-medium">Jam Operasional</label>
        <select name="jam" class="w-full border rounded px-3 py-2" required>
          <option value="" disabled selected>Pilih jam</option>
          @foreach($jam_options as $jam)
            <option value="{{ $jam }}">{{ $jam }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex justify-end gap-3 pt-2">
        <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</button>
        <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Tambah</button>
      </div>
    </form>
  </div>
</div>

<!-- Logout Modal -->
<div id="logoutModal" class="modal-overlay">
  <div class="modal-box text-center">
    <h2 class="text-lg font-bold mb-4 text-red-600">Yakin ingin logout?</h2>
    <p class="mb-4 text-gray-600">Pilih "Ya" untuk keluar atau "Tidak" untuk membatalkan.</p>
    
    <div class="flex justify-center gap-3">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Ya</button>
      </form>
      <button type="button" class="btn-cancel" onclick="closeLogoutModal()">Tidak</button>
    </div>
  </div>
</div>


<!-- Modal Edit Teknisi -->
<div id="editTeknisiModal" class="modal-overlay">
  <div class="modal-box">
    <h2 class="text-xl font-bold mb-4 text-blue-900">Edit Teknisi</h2>
    <form id="editTeknisiForm" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label class="block font-medium">Nama</label>
        <input type="text" id="editNama" name="nama" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block font-medium">Email</label>
        <input type="email" id="editEmail" name="email" class="w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block font-medium">No. Telepon</label>
        <input type="text" id="editTelepon" name="telepon" class="w-full border rounded px-3 py-2">
      </div>

      <div>
        <label class="block font-medium">Bidang Pekerjaan</label>
        <select id="editLayanan" name="layanan_id" class="w-full border rounded px-3 py-2" required>
          <option value="" disabled>Pilih bidang pekerjaan</option>
          @foreach($layanans as $layanan)
            <option value="{{ $layanan->id }}">{{ $layanan->nama }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block font-medium">Foto</label>
        <input type="file" name="foto" class="w-full">
      </div>

      <div>
        <label class="block font-medium">Status</label>
        <select id="editStatus" name="status" class="w-full border rounded px-3 py-2">
          <option value="Aktif">Aktif</option>
          <option value="Non Aktif">Non Aktif</option>
        </select>
      </div>

      <div>
        <label class="block font-medium">Jam Operasional</label>
        <select id="editJam" name="jam" class="w-full border rounded px-3 py-2" required>
          <option value="" disabled>Pilih jam</option>
          @foreach($jam_options as $jam)
            <option value="{{ $jam }}">{{ $jam }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex justify-end gap-3 pt-2">
        <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</button>
        <button type="submit" class="px-5 py-2 bg-green-600 text-white rounded hover:bg-green-700">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Delete -->
<div id="deleteModal" class="modal-overlay">
  <div class="modal-box text-center">
    <h2 class="text-lg font-bold mb-4 text-red-600">Hapus Teknisi?</h2>
    <p class="mb-4 text-gray-600">Apakah Anda yakin ingin menghapus teknisi ini?</p>
    <form id="deleteForm" method="POST" class="flex justify-center gap-3">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</button>
      <button type="submit" class="px-5 py-2 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
    </form>
  </div>
</div>



<script> feather.replace(); </script>

<script>
   // Logout Modal
    function openLogoutModal(e) {
        e.preventDefault();
        document.getElementById('logoutModal').style.display = 'flex';
    }
    function closeLogoutModal() {
        document.getElementById('logoutModal').style.display = 'none';
    }
</script>
</body>
</html>

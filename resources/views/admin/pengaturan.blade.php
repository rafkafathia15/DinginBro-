<!DOCTYPE html>
<html lang="id" x-data="{ openModal: '' }">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaturan - DinginBro!</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <style>
    body { font-family:'Segoe UI', sans-serif; margin:0; padding:0; background:#fefefe; }
    .sidebar { background: linear-gradient(#eaf3ff, #fefefe); height: 100vh; padding: 20px 0; position: fixed; width: 220px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
    .sidebar img { max-width: 140px; display: block; margin: 0 auto 20px; }
    .nav-link { font-weight: 500; color: #333; padding: 12px 20px; display: block; text-decoration: none; border-radius: 8px; margin: 4px 10px; }
    .nav-link:hover { background-color: #e3efff; }
    .logout { position: relative; color: red; }
    .main-content { padding:40px; margin-left:260px; }
    h1 { font-size:28px; margin-bottom:8px; color:#111; }
    p.subtitle { color:#555; margin-bottom:24px; }
    .card { background:linear-gradient(to right,#f9f9f9,#f2f2f2); border-radius:12px; box-shadow:2px 2px 6px rgba(0,0,0,0.1); padding:24px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; }
    .card .section-left { flex:1; }
    .card h3 { margin-top:0; margin-bottom:16px; font-size:18px; color:#333; }
    .setting-item { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; color:#222; cursor:pointer; }
    .setting-item:last-child { margin-bottom:0; }
    .setting-item a { color:#555; text-decoration:none; }
    .setting-item i { margin-left:8px; color:#888; }
    .profile-box { display:flex; flex-direction:column; align-items:center; text-align:center; width:120px; }
    .profile-box .avatar { width:60px; height:60px; border-radius:50%; background:#ddd; display:flex; align-items:center; justify-content:center; font-size:28px; margin-bottom:10px; color:#555; overflow:hidden; }
    .profile-box .role { font-weight:bold; margin-bottom:4px; }
    .profile-box a { font-size:12px; color:#337ab7; text-decoration:none; }
    .logo-preview { width:60px; height:auto; object-fit:contain; margin-left:20px; }
    .contact-info { font-size:14px; color:#444; }
    .edit-link { font-size:12px; margin-top:6px; display:inline-block; color:#337ab7; text-decoration:none; }
    [x-cloak] { display:none !important; }
    @media (max-width:768px) { .main-content{margin-left:0; padding:20px;} .card{flex-direction:column; align-items:flex-start;} .profile-box{margin-top:20px;} }
      /* ===== Modal Logout ===== */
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
            animation: slideDown 0.3s forwards;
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
<body x-data="{ openLogoutModal:false }">

  <!-- Sidebar -->
<div class="sidebar">
    <img src="{{ asset('asset/logo2.png') }}" alt="DinginBro!">
    <nav class="nav flex-column">
        <a class="nav-link" href="{{ route('admin.homeadm') }}">Dashboard</a>
        <a class="nav-link" href="{{ route('admin.booking.index') }}">Manajemen Booking</a>
        <a class="nav-link" href="{{ route('admin.layanan.index') }}">Layanan</a>
        <a class="nav-link" href="{{ route('admin.teknisi.index') }}">Manajemen Teknisi</a>
        <a class="nav-link" href="{{ route('admin.ulasan') }}">Ulasan</a>
        <a class="nav-link" href="{{ route('admin.pengaturan') }}">Pengaturan</a>
    </nav>
    <!-- Logout tetap di bawah -->
    <div class="absolute bottom-4 w-full px-4">
         <a class="nav-link logout" onclick="openLogoutModal(event)">Logout</a>
    </div>
</div>

<!-- Logout Modal -->
<div id="logoutModal" class="modal-overlay">
    <div class="modal-box">
        <h4>Yakin ingin logout?</h4>
        <p>Pilih "Ya" untuk keluar dari akun Anda atau "Tidak" untuk membatalkan.</p>
        <div class="modal-actions">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Ya</button>
            </form>
            <button type="button" class="btn-cancel" onclick="closeLogoutModal()">Tidak</button>
        </div>
    </div>
</div>


  <!-- Main Content -->
  <div class="main-content">
      <h1>Pengaturan</h1>
      <p class="subtitle">Kelola pengaturan dan preferensi akun Anda.</p>

      @if(session('success'))
      <div class="p-4 mb-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
      @endif

      <!-- Pengaturan Akun -->
      <div class="card">
          <div class="section-left">
              <h3>Pengaturan Akun</h3>
              <div class="setting-item" @click="openModal='password'">Ganti Kata Sandi <i class="fas fa-angle-right"></i></div>
              <div class="setting-item" @click="openModal='username'">Ganti Username / Email <i class="fas fa-angle-right"></i></div>
              <div class="setting-item" @click="openModal='role'">Hak Akses <i class="fas fa-angle-right"></i></div>
          </div>
          <div class="profile-box">
              <div class="avatar">
                  @if(auth()->user()->avatar)
                      <img src="{{ asset('storage/'.auth()->user()->avatar) }}" class="w-full h-full rounded-full">
                  @else
                      <i class="fas fa-user"></i>
                  @endif
              </div>
              <div class="role">{{ auth()->user()->role }}</div>
              <a href="#" @click.prevent="openModal='profilePic'">Ganti foto profil</a>
          </div>
      </div>

      <!-- Pengaturan Sistem -->
      <div class="card">
          <div class="section-left">
              <h3>Pengaturan Sistem</h3>
              <div class="setting-item">
                  Nama Aplikasi: <strong>DinginBro!</strong>
              </div>
              <div class="setting-item">
                  Logo Aplikasi:
                  <img src="{{ auth()->user()->logo ? asset(auth()->user()->logo) : asset('asset/logo2.png') }}" 
                       alt="Logo DinginBro!" class="logo-preview"/>
              </div>
              <a href="#" class="edit-link" @click.prevent="openModal='logo'">Ganti Logo Aplikasi</a>
              <div class="setting-item contact-info mt-2">
                  Info Kontak: <br>(+62) 852-8281-7804
              </div>
          </div>
      </div>

  </div>

  <!-- MODALS (Animasi Fade + Scale) -->
  @php
    $modals = ['password'=>'Ganti Kata Sandi', 'username'=>'Ganti Username / Email', 'role'=>'Hak Akses', 'profilePic'=>'Ganti Foto Profil', 'logo'=>'Ganti Logo Aplikasi'];
  @endphp

  @foreach($modals as $key=>$title)
  <div x-show="openModal==='{{ $key }}'" x-transition.opacity x-cloak
       class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div x-show="openModal==='{{ $key }}'" x-transition.scale.origin.center
           class="bg-white rounded-lg shadow-lg p-6 w-96">
           <h2 class="text-lg font-bold mb-4">{{ $title }}</h2>
           @if($key=='password')
           <form method="POST" action="{{ route('user.updatePassword') }}">
               @csrf
               <input type="password" name="current_password" placeholder="Password Saat Ini" class="w-full mb-2 p-2 border rounded">
               <input type="password" name="new_password" placeholder="Password Baru" class="w-full mb-2 p-2 border rounded">
               <input type="password" name="new_password_confirmation" placeholder="Konfirmasi Password" class="w-full mb-4 p-2 border rounded">
               <div class="flex justify-end gap-2">
                   <button type="button" @click="openModal=''" class="px-4 py-2 border rounded">Batal</button>
                   <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
               </div>
           </form>
           @elseif($key=='username')
           <form method="POST" action="{{ route('user.updateUsernameEmail') }}">
               @csrf
               <input type="text" name="name" value="{{ auth()->user()->name }}" placeholder="Nama" class="w-full mb-2 p-2 border rounded">
               <input type="email" name="email" value="{{ auth()->user()->email }}" placeholder="Email" class="w-full mb-4 p-2 border rounded">
               <div class="flex justify-end gap-2">
                   <button type="button" @click="openModal=''" class="px-4 py-2 border rounded">Batal</button>
                   <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
               </div>
           </form>
           @elseif($key=='role')
           <form method="POST" action="{{ route('user.updateRole') }}">
               @csrf
               <select name="role" class="w-full mb-4 p-2 border rounded">
                   <option value="admin" @if(auth()->user()->role=='admin') selected @endif>Admin</option>
                   <option value="user" @if(auth()->user()->role=='user') selected @endif>User</option>
               </select>
               <div class="flex justify-end gap-2">
                   <button type="button" @click="openModal=''" class="px-4 py-2 border rounded">Batal</button>
                   <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
               </div>
           </form>
           @elseif($key=='profilePic')
           <form method="POST" action="{{ route('user.updateProfilePic') }}" enctype="multipart/form-data">
               @csrf
               <input type="file" name="avatar" class="w-full mb-4">
               <div class="flex justify-end gap-2">
                   <button type="button" @click="openModal=''" class="px-4 py-2 border rounded">Batal</button>
                   <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
               </div>
           </form>
           @elseif($key=='logo')
           <form method="POST" action="{{ route('system.updateLogo') }}" enctype="multipart/form-data">
               @csrf
               <input type="file" name="logo" class="w-full mb-4">
               <div class="flex justify-end gap-2">
                   <button type="button" @click="openModal=''" class="px-4 py-2 border rounded">Batal</button>
                   <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
               </div>
           </form>
           @endif
      </div>
  </div>
  @endforeach

  <script>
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

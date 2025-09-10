<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ulasan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', Arial, sans-serif; background-color: #f7f9fc; margin:0; }

        /* ===== Sidebar ===== */
        .sidebar { 
            background: linear-gradient(#eaf3ff, #fefefe); 
            height: 100vh; 
            padding: 20px 0; 
            position: fixed; 
            width: 220px; 
            box-shadow: 2px 0 5px rgba(0,0,0,0.1); 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between;
            animation: slideIn 0.5s ease;
        }
        .sidebar img { 
            max-width: 140px; 
            display: block; 
            margin: 0 auto 20px; 
            transition: transform 0.3s;
        }
        .sidebar img:hover { transform: scale(1.05); }
        .nav-link { 
            font-weight: 500; 
            color: #333; 
            padding: 12px 20px; 
            display: block; 
            text-decoration: none;
            border-radius: 8px;
            margin: 4px 10px;
            transition:0.3s;
        }
        .nav-link:hover { background-color:#e3efff; color:#0d3b78; cursor:pointer; }
        .logout { color:red; cursor:pointer; width:180px; }

        /* ===== Main ===== */
        main { margin-left: 240px; padding: 40px 30px; animation: fadeIn 0.8s ease; }

        /* ===== Table ===== */
        table tbody tr { transition: transform 0.2s, background 0.2s; }
        table tbody tr:hover { transform: translateY(-3px); background: #f1f8ff; }

        /* ===== Modal Logout ===== */
        .modal-overlay {
            position: fixed; top:0; left:0; width:100%; height:100%;
            background: rgba(0,0,0,0.5); display:none; justify-content:center; align-items:center;
            z-index:9999;
        }
        .modal-box {
            background:#fff; padding:25px 30px; border-radius:15px; text-align:center;
            max-width:350px; width:90%;
            box-shadow:0 5px 15px rgba(0,0,0,0.2);
            animation: slideDown 0.3s forwards;
        }
        .modal-box h4 { margin-bottom:10px; color:#0d3b78; }
        .modal-box p { margin-bottom:20px; color:#555; font-size:14px; }
        .modal-actions { display:flex; justify-content:center; gap:10px; }
        .btn-logout {
            background: linear-gradient(90deg, #8dc6eb, #5478bb); border:none; padding:10px 18px;
            border-radius:8px; color:#fff; font-weight:600; cursor:pointer; transition:0.3s;
        }
        .btn-logout:hover { background: linear-gradient(90deg, #5478bb, #8dc6eb); }
        .btn-cancel { background:#ccc; border:none; padding:10px 18px; border-radius:8px; cursor:pointer; font-weight:600; transition:0.3s; }
        .btn-cancel:hover { background:#999; }

        /* ===== Animations ===== */
        @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
        @keyframes slideIn { from{transform:translateX(-220px); opacity:0;} to{transform:translateX(0); opacity:1;} }
        @keyframes slideDown { from{opacity:0; transform:translateY(-20px);} to{opacity:1; transform:translateY(0);} }
    </style>
    <script>
        function openLogoutModal(e){
            e.preventDefault();
            document.getElementById('logoutModal').style.display='flex';
        }
        function closeLogoutModal(){
            document.getElementById('logoutModal').style.display='none';
        }
    </script>
</head>
<body class="flex bg-gray-100 min-h-screen">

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
        <a class="nav-link logout" onclick="openLogoutModal(event)">Logout</a>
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
    <main class="flex-1">
        <h1 class="text-3xl font-bold text-blue-900 mb-2">Ulasan</h1>
        <p class="text-gray-600 mb-8">
            Baca dan kelola ulasan dari pelanggan untuk meningkatkan kualitas layanan.
        </p>

        <!-- Tabel Ulasan -->
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Avatar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Komentar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
    @foreach($ulasan as $u)
<tr>
    <td class="px-6 py-4 whitespace-nowrap">{{ $u->pesanan->nama ?? '-' }}</td>
    <td class="px-6 py-4 whitespace-nowrap">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
             alt="Avatar" class="w-10 h-10 rounded-full border">
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-yellow-500">
        @for ($i = 0; $i < $u->rating; $i++) ★ @endfor
    </td>
    <td class="px-6 py-4 whitespace-normal">{{ $u->review }}</td>
    <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-sm">{{ $u->created_at->format('Y-m-d H:i') }}</td>
</tr>
@endforeach

                </tbody>
            </table>
        </div>
    </main>

</body>
</html>

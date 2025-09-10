<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Layanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fc;
        }
        .sidebar { 
            background: linear-gradient(#eaf3ff, #fefefe); 
            height: 100vh; 
            padding: 20px 0; 
            position: fixed; 
            width: 220px; 
            box-shadow: 2px 0 5px rgba(0,0,0,0.1); 
        }
        .sidebar img { 
            max-width: 140px; 
            display: block; 
            margin: 0 auto 20px; 
        }
        .nav-link { 
            font-weight: 500; 
            color: #333; 
            padding: 12px 20px; 
            display: block; 
            text-decoration: none;
            border-radius: 8px;
            margin: 4px 10px;
        }
        .nav-link:hover { 
            background-color: #e3efff;
        }
        .logout { 
            position: absolute; 
            bottom: 20px; 
            left: 20px; 
            width: 180px; 
            color: red;
        }
        main {
            margin-left: 240px;
            padding: 20px;
        }
    </style>
</head>
<body class="flex min-h-screen">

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
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link logout">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <main class="flex-1 p-8">
        <h1 class="text-3xl font-bold text-blue-900 mb-6">Edit Layanan</h1>

        <!-- Alert sukses/error -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Edit Form -->
        <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT') 

    <label>Nama Layanan</label>
    <input type="text" name="nama" value="{{ $layanan->nama }}" class="w-full border rounded px-3 py-2 mb-4">

    <label>Deskripsi</label>
    <textarea name="deskripsi" class="w-full border rounded px-3 py-2 mb-4">{{ $layanan->deskripsi }}</textarea>

    <label>Harga</label>
    <input type="text" name="harga" value="{{ $layanan->harga }}" class="w-full border rounded px-3 py-2 mb-4">

    <label>Gambar</label>
    <input type="file" name="gambar" class="w-full mb-4">
    @if($layanan->gambar)
        <img src="{{ asset('storage/'.$layanan->gambar) }}" alt="Gambar Layanan" class="mb-4 w-40 h-auto">
    @endif

    <label>Status</label>
    <select name="status" class="w-full border rounded px-3 py-2 mb-6">
    <option value="Aktif" {{ $layanan->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
    <option value="Nonaktif" {{ $layanan->status == 'Non Aktif' ? 'selected' : '' }}>Non Aktif</option>
</select>


    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
        Update Layanan
    </button>
</form>

    </main>

</body>
</html>

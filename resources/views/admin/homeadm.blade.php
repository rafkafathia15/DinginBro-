<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DinginBro! Dashboard</title>
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<style>
body { font-family: 'Poppins', Arial, sans-serif; background-color: #f7f9fc; margin: 0; }
.sidebar { background: linear-gradient(#eaf3ff, #fefefe); height: 100vh; padding: 30px 15px; position: fixed; width: 220px; box-shadow: 2px 0 10px rgba(0,0,0,0.1); display: flex; flex-direction: column; justify-content: space-between; animation: slideIn 0.5s ease; }
.sidebar img { max-width: 140px; display: block; margin: 0 auto 25px; transition: transform 0.3s; }
.sidebar img:hover { transform: scale(1.05); }
.nav-link { font-weight: 500; color: #333; padding: 12px 20px; display: block; text-decoration: none; border-radius: 8px; margin: 5px 10px; transition: 0.3s; }
.nav-link:hover { background-color: #e3efff; color: #0d3b78; }
.logout { color: #d9534f; cursor: pointer; }
.content { margin-left: 240px; padding: 25px; animation: fadeIn 0.8s ease; }
.stat-box { background: linear-gradient(to right, #f3f6fa, #d3e5ff); border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s, box-shadow 0.3s; }
.stat-box:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.table th { background-color: #d7e6fa; }
.table tbody tr:hover { background: #f1f8ff; }
.badge { padding: 6px 12px; border-radius: 12px; }
.btn-print { background-color: #28a745; color: #fff; border: none; padding: 8px 15px; border-radius: 8px; font-weight: 600; cursor: pointer; margin-bottom: 15px; }
.btn-print:hover { background-color: #218838; }
.modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; justify-content: center; align-items: center; z-index: 9999; animation: fadeIn 0.3s ease; }
.modal-box { background: #fff; padding: 25px 30px; border-radius: 15px; text-align: center; max-width: 350px; width: 90%; box-shadow: 0 5px 15px rgba(0,0,0,0.2); transform: translateY(-20px); animation: slideDown 0.3s forwards; }
.modal-box h4 { margin-bottom: 10px; color: #0d3b78; }
.modal-box p { margin-bottom: 20px; color: #555; font-size: 14px; }
.modal-actions { display:flex; justify-content:center; gap:10px; }
.btn-logout { background: linear-gradient(90deg, #8dc6eb, #5478bb); border: none; padding: 10px 18px; border-radius: 8px; color: #fff; font-weight: 600; cursor: pointer; transition: 0.3s; }
.btn-logout:hover { background: linear-gradient(90deg, #5478bb, #8dc6eb); }
.btn-cancel { background: #ccc; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; }
.btn-cancel:hover { background: #999; }
@keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
@keyframes slideDown { from { opacity:0; transform:translateY(-20px); } to { opacity:1; transform:translateY(0); } }
@keyframes slideIn { from { transform: translateX(-220px); opacity:0; } to { transform: translateX(0); opacity:1; } }
</style>
</head>
<body>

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

<!-- Content -->
<div class="content">
    <h3><b>Dashboard</b></h3>
    <p>Dapatkan gambaran umum tentang aktivitas dan kinerja sistem Anda.</p>

    <!-- Stat Boxes -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-box">
                <h5>Total booking</h5>
                <h2>{{ $totalBooking }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h5>Booking proses</h5>
                <h2>{{ $bookingProses }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h5>Booking selesai</h5>
                <h2>{{ $bookingSelesai }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <h5>Ulasan masuk</h5>
                <h2>{{ $ulasanMasuk }}</h2>
            </div>
        </div>
    </div>

    <!-- Booking Table -->
<h5 class="mt-4">Manajemen Booking</h5>
<button class="btn-print" onclick="printTable()">Print / Output</button>
<table class="table table-bordered mt-2" id="bookingTable">
    <thead>
    <tr>
        <th>Akun</th>
        <th>Nama Pelanggan</th>
        <th>Jenis Layanan</th>
        <th>Tanggal & Jam</th>
        <th>Alamat</th>
        <th>Harga (Rp)</th>
        <th>Status</th>
    </tr>
</thead>
<tbody>
@forelse($pesanans as $pesanan)
    <tr>
        <td>{{ $pesanan->user ? $pesanan->user->name : '-' }}</td>
        <td>{{ $pesanan->nama }}</td>
        <td>{{ ucfirst(optional($pesanan->layanan)->nama ?? '-') }}</td>
        <td>{{ $pesanan->created_at->format('d M Y H:i') }}</td>
        <td>{{ $pesanan->lokasi }}</td>
        <td>{{ $pesanan->layanan ? number_format($pesanan->layanan->harga,0,',','.') : '-' }}</td>
        <td>
            @if(trim(strtolower($pesanan->status)) == 'selesai')
                <span class="badge bg-success text-white">{{ $pesanan->status }}</span>
            @else
                <span class="badge bg-warning text-dark">{{ $pesanan->status }}</span>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center text-muted">Tidak ada data booking</td>
    </tr>
@endforelse
</tbody>

</table>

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

<script>
     // Logout Modal
    function openLogoutModal(e) {
        e.preventDefault();
        document.getElementById('logoutModal').style.display = 'flex';
    }
    function closeLogoutModal() {
        document.getElementById('logoutModal').style.display = 'none';
    }

function printTable() {
    let rows = document.querySelectorAll('#bookingTable tbody tr');
    let hasil = '';
    let totalHarga = 0;

    rows.forEach(row => {
        let statusCell = row.querySelector('td:nth-child(7)'); // status ada di kolom ke-7
        if (statusCell && statusCell.textContent.trim().toLowerCase() === 'selesai') {

            // Ambil harga dari kolom ke-6
            let hargaCell = row.querySelector('td:nth-child(6)');
            let harga = 0;
            if (hargaCell && hargaCell.textContent.trim() !== '-') {
                harga = parseInt(hargaCell.textContent.replace(/\./g, ''), 10);
                if (!isNaN(harga)) totalHarga += harga;
            }

            // Buat baris baru tapi hanya ambil kolom nama, layanan, tanggal, alamat, harga, status
            hasil += `<tr>
                        <td>${row.cells[1].innerHTML}</td>
                        <td>${row.cells[2].innerHTML}</td>
                        <td>${row.cells[3].innerHTML}</td>
                        <td>${row.cells[4].innerHTML}</td>
                        <td>${row.cells[5].innerHTML}</td>
                        <td>${row.cells[6].innerHTML}</td>
                      </tr>`;
        }
    });

    let printWindow = window.open('', '', 'height=700,width=900');
    printWindow.document.write('<html><head><title>DinginBro! - Data Booking Selesai</title>');
    printWindow.document.write('<link href="{{ asset("css/bootstrap.min.css") }}" rel="stylesheet">');
    printWindow.document.write('<style>table {width:100%;border-collapse:collapse;margin-top:10px;} th, td {padding:8px; text-align:left; border:1px solid #ccc;} th {background-color:#d7e6fa;}</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write('<h3 class="mb-3">Data Booking (Selesai)</h3>');

    printWindow.document.write('<table class="table table-bordered">');
    printWindow.document.write('<thead><tr><th>Nama Pelanggan</th><th>Jenis Layanan</th><th>Tanggal & Jam</th><th>Alamat</th><th>Harga (Rp)</th><th>Status</th></tr></thead><tbody>');
    printWindow.document.write(hasil || '<tr><td colspan="6" class="text-center text-muted">Tidak ada data selesai</td></tr>');
    printWindow.document.write('</tbody></table>');

    printWindow.document.write('<h5 class="mt-3">Total Harga: Rp ' + totalHarga.toLocaleString('id-ID') + '</h5>');
    printWindow.document.write('<div style="position:fixed;bottom:10px;left:10px;font-weight:bold;">DinginBro!</div>');

    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

</script>


</body>
</html>

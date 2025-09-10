<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body { background:#fdfdfd; font-family:'Poppins',sans-serif; margin:0; }
.sidebar { background:linear-gradient(#eaf3ff,#fefefe); height:100vh; padding:30px 15px; position:fixed; width:220px; box-shadow:2px 0 10px rgba(0,0,0,.1); display:flex; flex-direction:column; justify-content:space-between; }
.sidebar img { max-width:140px; margin:0 auto 25px; display:block; }
.nav-link { font-weight:500; color:#333; padding:12px 20px; display:block; border-radius:8px; margin:5px 10px; text-decoration:none; transition:.3s; }
.nav-link:hover { background:#e3efff; color:#0d3b78; }
.logout { color:#d9534f; cursor:pointer; }
.main-content { margin-left:240px; padding:25px; }
.table th { background:#d7e6fa; }
.table tbody tr:hover { background:#f1f8ff; }
.status-dropdown { min-width:100px; }

/* Custom Toast Modern */
.toast-container {
  position: fixed;
  top: 1rem;
  right: 1rem;
  z-index: 1080;
}
.custom-toast {
  border-radius: 12px;
  color: #fff;
  min-width: 250px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.25);
  font-weight: 500;
  font-size: 0.95rem;
  margin-top: 0.5rem;
}
.custom-toast.success { background: linear-gradient(90deg,#4caf50,#28a745); }
.custom-toast.error { background: linear-gradient(90deg,#dc3545,#e63946); }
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
  <a class="nav-link logout" onclick="openLogoutModal(event)">Logout</a>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Logout Modal -->
<div id="logoutModal" class="modal fade" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3 text-center">
      <h5>Yakin ingin logout?</h5>
      <p>Pilih "Ya" untuk keluar atau "Tidak" untuk batal.</p>
      <div class="d-flex justify-content-center gap-2">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-danger">Ya</button>
        </form>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
      </div>
    </div>
  </div>
</div>

<div class="main-content">
  <h3 class="fw-bold">Manajemen Booking</h3>
  <p class="text-muted">Kelola dan lacak semua pemesanan layanan Anda.</p>

  <!-- Filter -->
  <form method="GET" action="{{ route('admin.booking.index') }}" class="row g-2 mb-3">
    <div class="col-md-3"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari Nama"></div>
    <div class="col-md-2">
      <select name="status" class="form-select">
        <option value="">Status</option>
        <option value="diproses" {{ request('status')=='diproses'?'selected':'' }}>Diproses</option>
        <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
      </select>
    </div>
    <div class="col-md-2"><input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control"></div>
    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-primary w-100">Filter</button>
      <a href="{{ route('admin.booking.index') }}" class="btn btn-secondary">Refresh</a>
    </div>
  </form>

  <button id="deleteSelectedBtn" class="btn btn-danger btn-sm mb-2"><i class="bi bi-trash"></i> Hapus Terpilih</button>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th><input type="checkbox" id="checkAll"></th>
          <th>Akun</th><th>Nama</th><th>Layanan</th><th>Tanggal & Jam</th>
          <th>Alamat</th><th>Harga</th><th>Status</th><th>Aksi</th><th>Detail</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pesanans as $p)
        @php
          $pesananData = [
            "id"=>$p->id,"nama"=>$p->nama,"telepon"=>$p->telepon,"lokasi"=>$p->lokasi,
            "jadwal"=>$p->jadwal,"pembayaran"=>$p->pembayaran,"pesan"=>$p->pesan,
            "biaya_tambahan"=>$p->biaya_tambahan ?? 0,
            "layanan"=>$p->layanan?["nama"=>$p->layanan->nama,"harga"=>$p->layanan->harga]:null,
            "teknisi"=>$p->teknisi?["id_teknisi"=>$p->teknisi->id_teknisi,"nama"=>$p->teknisi->nama,"email"=>$p->teknisi->email,"telepon"=>$p->teknisi->telepon,"bidang"=>$p->teknisi->bidang,"foto"=>$p->teknisi->foto]:null,
          ];
        @endphp
        <tr>
          <td><input type="checkbox" class="selectRow" value="{{ $p->id }}"></td>
          <td>{{ $p->user?->name ?? '-' }}</td>
          <td>{{ $p->nama }}</td>
          <td>{{ $p->layanan?->nama ?? '-' }}</td>
          <td>{{ $p->created_at->format('Y-m-d') }} | {{ $p->jadwal }}</td>
          <td>{{ $p->lokasi }}</td>
          <td>{{ $p->layanan ? number_format($p->layanan->harga,0,',','.') : '-' }}</td>
          <td>
            <select class="form-select status-dropdown" data-id="{{ $p->id }}" {{ $p->status=='selesai'?'disabled':'' }}>
              <option value="diproses" {{ $p->status=='diproses'?'selected':'' }}>Diproses</option>
              <option value="selesai" {{ $p->status=='selesai'?'selected':'' }}>Selesai</option>
            </select>
          </td>
          <td>
            <form method="POST" action="{{ route('admin.booking.destroy',$p->id) }}" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
            </form>
          </td>
          <td><button class="btn btn-info btn-sm detail-btn" data-pesanan='@json($pesananData)'>Detail</button></td>
        </tr>
        @empty
        <tr><td colspan="10" class="text-center">Tidak ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $pesanans->links('pagination::bootstrap-5') }}
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <h4>Detail Pesanan</h4>
        <div id="detailModalBody"></div>
        <div class="mt-3 text-center">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button class="btn btn-primary" id="printDetailBtn">Cetak</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Teknisi -->
<div class="modal fade" id="teknisiModal" tabindex="-1">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <h5>Data Teknisi</h5>
        <div id="teknisiModalBody"></div>
        <div class="mt-3 d-flex justify-content-between">
          <a id="waTeknisiBtn" class="btn btn-success" target="_blank">Chat WhatsApp</a>
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fungsi tampilkan multi-toast
function showToast(message, type='success') {
  let container = document.getElementById('toastContainer');
  let toastId = 'toast_' + Date.now();
  let toastHTML = `
    <div id="${toastId}" class="toast custom-toast ${type}" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body"><i class="bi ${type=='success'?'bi-check-circle':'bi-x-circle'} me-2"></i> ${message}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  `;
  container.insertAdjacentHTML('beforeend', toastHTML);
  let toastEl = document.getElementById(toastId);
  let toast = new bootstrap.Toast(toastEl, { delay: 2500 });
  toast.show();
  toastEl.addEventListener('hidden.bs.toast', ()=> { toastEl.remove(); });
}

// Detail Pesanan
$(document).on('click','.detail-btn',function(){
  let data=$(this).data('pesanan'); window.currentPesanan=data;
  $('#detailModalBody').html(`
    <p><b>No:</b> ${data.id}</p>
    <p><b>Nama:</b> ${data.nama}</p>
    <p><b>HP:</b> ${data.telepon}</p>
    <p><b>Alamat:</b> ${data.lokasi}</p>
    <p><b>Layanan:</b> ${data.layanan?data.layanan.nama:'-'}</p>
    <p><b>Jadwal:</b> ${data.jadwal}</p>
    <p><b>Teknisi:</b> ${data.teknisi?data.teknisi.nama:'-'}</p>
    <p><b>Pembayaran:</b> ${data.pembayaran}</p>
    <p><b>Catatan:</b> ${data.pesan??'-'}</p>
    <hr>
    <p><b>Total:</b> Rp ${(Number(data.layanan?.harga??0)+Number(data.biaya_tambahan??0)).toLocaleString('id-ID')}</p>
    <button class="btn btn-warning" onclick="openTeknisiModal()">Lihat Data Teknisi</button>
  `);
  new bootstrap.Modal('#detailModal').show();
});

// Teknisi Modal
function openTeknisiModal(){
  let d=window.currentPesanan; if(!d||!d.teknisi){showToast('Data teknisi kosong','error');return;}
  $('#teknisiModalBody').html(`
    ${d.teknisi.foto?`<img src="/storage/${d.teknisi.foto}" class="img-fluid mb-2" style="max-height:150px;">`:''}
    <p><b>ID:</b> ${d.teknisi.id_teknisi??'-'}</p>
    <p><b>Nama:</b> ${d.teknisi.nama}</p>
    <p><b>Email:</b> ${d.teknisi.email??'-'}</p>
    <p><b>HP:</b> ${d.teknisi.telepon??'-'}</p>
    <p><b>Bidang:</b> ${d.teknisi.bidang ?? d.layanan?.nama ?? '-'}</p>
  `);
  $('#waTeknisiBtn').attr('href',`https://wa.me/${d.teknisi.telepon}`);
  new bootstrap.Modal('#teknisiModal').show();
}

// Checkbox Select All
$('#checkAll').on('change',function(){
  $('.selectRow').prop('checked',$(this).prop('checked'));
});

// Hapus Terpilih
$('#deleteSelectedBtn').click(function(){
  let ids = $('.selectRow:checked').map(function(){ return $(this).val(); }).get();
  if(ids.length === 0){ showToast('Pilih minimal 1 data','error'); return; }
  if(confirm('Yakin hapus '+ids.length+' data?')){
    $.ajax({
      url:"{{ route('admin.booking.deleteSelected') }}",
      method:"POST",
      data:{_token:"{{ csrf_token() }}", ids:ids},
      success:function(res){ showToast(ids.length+' data berhasil dihapus'); location.reload(); },
      error:function(){ showToast('Gagal hapus data','error'); }
    });
  }
});

// Update Status hanya jika diproses
$('.status-dropdown').change(function(){
    let id = $(this).data('id');
    let status = $(this).val();

    // Ambil status lama dari option terpilih sebelumnya
    let oldStatus = $(this).data('old') || 'diproses';

    if(oldStatus === 'selesai'){
        showToast('Status sudah selesai, tidak bisa diubah lagi','error');
        // reset dropdown ke selesai
        $(this).val('selesai');
        return;
    }

    $.ajax({
        url:`{{ url('admin/manajemen-booking/update-status') }}/${id}`,
        method:"POST",
        data:{_token:"{{ csrf_token() }}", status:status},
        success:function(res){ 
            showToast('Status telah diupdate!'); 
            // update data-old ke status baru
            $(`.status-dropdown[data-id='${id}']`).data('old', status);
        },
        error:function(){ showToast('Gagal update status','error'); }
    });
});


// Cetak Detail
$('#printDetailBtn').click(()=>{
  let printContents=document.getElementById('detailModalBody').innerHTML;
  let w=window.open('','','height=600,width=800');
  w.document.write('<html><head><title>Cetak Pesanan</title></head><body>');
  w.document.write(printContents);
  w.document.write('</body></html>');
  w.document.close(); w.print();
});
</script>

</body>
</html>

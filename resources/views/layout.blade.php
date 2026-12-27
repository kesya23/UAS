<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>UINSU Lost & Found</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--hijau:#0f4d35}body{background:#f1f3f4}.bg-hijau{background:var(--hijau)}
.btn-success{--bs-btn-bg:var(--hijau);--bs-btn-border-color:var(--hijau)}
.menu a,.menu button{color:#fff;text-align:left}.menu .aktif{background:#ffffff2e}
@media(min-width:992px){.samping{width:240px;min-height:100vh}}
@media print{nav,aside,.no-print{display:none!important}}
</style></head><body>
@auth
@php
$role = auth()->user()->role;
$d = fn ($r, $q = []) => route('data.index', ['r' => $r] + $q);
$menu = ['Dashboard' => route("$role.dashboard")] + match ($role) {
 'mahasiswa' => ['Lapor Barang Hilang' => route('data.create', 'kehilangan'), 'Lapor Barang Ditemukan' => route('data.create', 'temuan'), 'Daftar Barang Temuan' => $d('temuan'), 'Cari Barang' => $d('temuan', ['cari' => 1]), 'Pengajuan Klaim' => route('klaim.index'), 'Status Laporan' => $d('kehilangan'), 'Riwayat' => route('riwayat'), 'Profil' => route('profil'), 'Ganti Password' => route('password')],
 'petugas' => ['Data Kehilangan' => $d('kehilangan'), 'Data Barang Temuan' => $d('temuan'), 'Pencocokan Barang' => route('cocok'), 'Verifikasi Klaim' => route('klaim.index'), 'Serah Terima Barang' => route('serah'), 'Riwayat Pengelolaan' => route('riwayat'), 'Laporan' => route('laporan')],
 default => ['Data Mahasiswa' => $d('mahasiswa'), 'Data Petugas' => $d('petugas'), 'Kategori Barang' => $d('kategori'), 'Lokasi Kampus' => $d('lokasi'), 'Data Kehilangan' => $d('kehilangan'), 'Data Barang Temuan' => $d('temuan'), 'Data Klaim' => route('klaim.index'), 'Data Serah Terima' => route('serah'), 'Laporan' => route('laporan')],
};
$mhs = $role === 'mahasiswa';
@endphp
<div class="{{ $mhs ? '' : 'd-lg-flex' }}">
<nav class="bg-hijau navbar navbar-dark p-2 {{ $mhs ? 'navbar-expand-xxl' : 'navbar-expand-lg flex-lg-column align-items-stretch justify-content-start samping' }}">
 <span class="navbar-brand fw-bold">UINSU Lost & Found</span>
 <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#m" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
 <div class="collapse navbar-collapse flex-grow-0" id="m"><div class="menu navbar-nav {{ $mhs ? 'flex-wrap' : 'flex-column' }}">
  @foreach($menu as $label => $url)<a class="nav-link px-2 rounded {{ request()->fullUrl() === $url ? 'aktif' : '' }}" href="{{ $url }}">{{ $label }}</a>@endforeach
  <form method="post" action="{{ route('logout') }}">@csrf<button class="nav-link btn px-2">Logout</button></form>
 </div></div>
</nav>
@endauth
<main class="container-fluid p-3 p-lg-4" style="min-width:0">
 @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
 @if(session('gagal'))<div class="alert alert-danger">{{ session('gagal') }}</div>@endif
 @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
 @yield('isi')
</main>
@auth</div>@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>

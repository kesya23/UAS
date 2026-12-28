<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>UINSU Lost & Found</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--hijau:#0b5d43;--tua:#083b2c;--bs-body-font-family:Inter,system-ui,sans-serif}
body{background:#f6f8f6;font-size:.93rem}h1.h4{font-weight:700;margin-bottom:1rem}
.btn{border-radius:10px;font-weight:500}.btn-success{--bs-btn-bg:var(--hijau);--bs-btn-border-color:var(--hijau);--bs-btn-hover-bg:var(--tua)}
.nav-pills{--bs-nav-pills-link-active-bg:var(--hijau);--bs-nav-link-color:var(--hijau)}
.card,.table-responsive{border:0;border-radius:16px!important;box-shadow:0 2px 12px #083b2c0f}
.table{--bs-table-bg:#fff}.table th{color:#607069;font-weight:600}.table td,.table th{padding:.8rem}
.form-control,.form-select{border-radius:10px}
.samping{background:var(--tua)!important;--bs-offcanvas-width:250px}
.samping a,.samping .btn-keluar{color:#d5e8e0;text-decoration:none;display:flex;gap:.75rem;padding:.65rem .8rem;border-radius:10px;border:0;background:none;width:100%;white-space:nowrap}
.samping a:hover,.samping a.aktif{background:#ffffff1f;color:#fff}.samping i{font-size:1.1rem}
.hero{background:var(--tua);color:#fff;border-radius:24px}
@media(min-width:992px){.samping{width:250px;flex:none;height:100vh;position:sticky;top:0}.ciut .samping{width:76px}.ciut .teks{display:none}}
@media print{.samping,.no-print{display:none!important}}
</style></head><body>
@auth
@php
$u = auth()->user(); $d = fn ($r) => route('data.index', $r);
$menu = $u->role === 'mahasiswa' ? [
 ['grid', 'Dashboard', route('mahasiswa.dashboard'), request()->routeIs('*.dashboard')],
 ['box-seam', 'Barang Temuan', $d('temuan'), request()->is('data/temuan') && !request('milik')],
 ['plus-circle', 'Lapor Barang', route('data.create', 'kehilangan'), request()->is('data/*/tambah')],
 ['shield-check', 'Klaim Saya', route('klaim.index'), request()->is('klaim*')],
 ['clock-history', 'Riwayat Laporan', $d('kehilangan'), request()->is('data/kehilangan') || request('milik')],
 ['person', 'Profil', route('profil'), request()->is('profil', 'password')],
] : [
 ['grid', 'Dashboard', route('petugas.dashboard'), request()->routeIs('*.dashboard')],
 ['clipboard-check', 'Kelola Laporan', $d('kehilangan'), request()->is('data/kehilangan*')],
 ['box-seam', 'Barang Temuan', $d('temuan'), request()->is('data/temuan*', 'pencocokan')],
 ['shield-check', 'Klaim Barang', route('klaim.index'), request()->is('klaim*')],
 ['arrow-left-right', 'Serah Terima', route('serah'), request()->is('serah-terima*')],
 ['database', 'Data Pendukung', $d('mahasiswa'), request()->is('data/mahasiswa*', 'data/kategori*', 'data/lokasi*')],
];
@endphp
<div class="d-lg-flex">
<aside class="samping offcanvas-lg offcanvas-start" id="samping" tabindex="-1">
 <div class="d-flex flex-column h-100 w-100 p-3">
  <div class="text-white fw-bold d-flex gap-2 mb-4 px-2"><i class="bi bi-search-heart"></i><span class="teks">UINSU Lost & Found</span></div>
  @foreach($menu as [$ikon, $label, $url, $aktif])<a href="{{ $url }}" title="{{ $label }}" class="{{ $aktif ? 'aktif' : '' }}"><i class="bi bi-{{ $ikon }}"></i><span class="teks">{{ $label }}</span></a>@endforeach
  <div class="mt-auto border-top border-secondary pt-3 text-white px-2"><div class="teks fw-semibold">{{ $u->nama }}</div><div class="teks small opacity-75 mb-2">{{ $u->nim ?? 'Petugas' }}</div></div>
  <form method="post" action="{{ route('logout') }}">@csrf<button class="btn-keluar" title="Logout"><i class="bi bi-box-arrow-left"></i><span class="teks">Logout</span></button></form>
 </div>
</aside>
<div class="flex-grow-1" style="min-width:0">
 <header class="bg-white border-bottom px-3 py-2 d-flex align-items-center gap-2 no-print">
  <button class="btn btn-light d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#samping" aria-label="Buka menu"><i class="bi bi-list"></i></button>
  <button class="btn btn-light d-none d-lg-block" onclick="localStorage.ciut=document.body.classList.toggle('ciut')?1:''" aria-label="Ciutkan menu"><i class="bi bi-layout-sidebar"></i></button>
  <span class="text-secondary">{{ $u->role === 'petugas' ? 'Panel Petugas' : 'Portal Mahasiswa' }}</span>
 </header>
@endauth
<main class="container-fluid p-3 p-lg-4" style="max-width:1300px">
 @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
 @if(session('gagal'))<div class="alert alert-danger">{{ session('gagal') }}</div>@endif
 @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
 @yield('isi')
 <footer class="text-center text-secondary small mt-5">UINSU Lost & Found</footer>
</main>
@auth</div></div>@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>if(localStorage.ciut)document.body.classList.add('ciut')</script>
</body></html>
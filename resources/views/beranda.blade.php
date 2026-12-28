@extends('layout')
@section('isi')
<nav class="d-flex justify-content-between align-items-center mb-3"><b><i class="bi bi-search-heart text-success"></i> UINSU Lost & Found</b><a class="btn btn-success" href="{{ route('login') }}">Masuk</a></nav>
<section class="hero p-4 p-md-5"><h1 class="display-5 fw-bold">Barang Hilang? Mari Temukan Kembali.</h1>
<p class="col-lg-7 opacity-75">Platform informasi barang hilang dan ditemukan di lingkungan Universitas Islam Negeri Sumatera Utara. Laporkan, cari, dan temukan kembali barangmu dengan lebih mudah.</p>
<a class="btn btn-light me-2" href="{{ route('login') }}">Lapor Barang</a><a class="btn btn-outline-light" href="#temuan">Lihat Barang Temuan</a></section>
<div class="row g-3 my-2">@foreach($angka as $l => $n)<div class="col-4"><div class="card card-body text-center"><div class="fs-2 fw-bold text-success">{{ $n }}</div>{{ $l }}</div></div>@endforeach</div>
<h2 class="h5 fw-bold mt-4" id="temuan">Barang temuan terbaru</h2>
<div class="row g-3">@forelse($terbaru as $b)<div class="col-sm-6 col-lg-3">@include('kartu', ['lokasi' => $b->lokasi->nama_lokasi])</div>@empty<p>Belum ada barang temuan.</p>@endforelse</div>
<h2 class="h5 fw-bold mt-5">Cara kerja</h2>
<ol class="list-group list-group-numbered"><li class="list-group-item">Laporkan barang hilang atau ditemukan.</li><li class="list-group-item">Petugas memverifikasi laporan.</li><li class="list-group-item">Pemilik mengajukan klaim dengan bukti.</li><li class="list-group-item">Barang diserahkan oleh petugas.</li></ol>
@endsection

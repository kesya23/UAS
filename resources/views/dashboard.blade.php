@extends('layout')
@section('isi')
@php $mhs = auth()->user()->role === 'mahasiswa'; $maks = max(1, ...array_values($angka)); @endphp
<div class="hero p-4 mb-3"><h1 class="h4 mb-2">Halo, {{ auth()->user()->nama }}</h1>
@if($mhs)<a class="btn btn-light btn-sm" href="{{ route('data.create', 'kehilangan') }}">Buat laporan</a> <a class="btn btn-outline-light btn-sm" href="{{ route('riwayat') }}">Riwayat status</a>
@else<a class="btn btn-light btn-sm" href="{{ route('riwayat') }}">Aktivitas</a> <a class="btn btn-outline-light btn-sm" href="{{ route('laporan') }}">Rekap</a>@endif</div>
<div class="row g-3">@foreach($angka as $l => $n)<div class="col-6 col-xl-3"><div class="card card-body h-100"><div class="fs-2 fw-bold text-success">{{ $n }}</div>{{ $l }}</div></div>@endforeach</div>
<div class="card card-body mt-3"><h2 class="h6 fw-bold">Statistik</h2>@foreach($angka as $l => $n)<div class="small mt-2">{{ $l }}</div><div class="progress"><div class="progress-bar bg-success" style="width:{{ $n / $maks * 100 }}%"></div></div>@endforeach</div>
<h2 class="h6 fw-bold mt-4">Barang temuan terbaru</h2>
<div class="row g-3">@forelse($terbaru as $b)<div class="col-sm-6 col-xl-3">@include('kartu', ['lokasi' => $b->lokasi->nama_lokasi])</div>@empty<p>Belum ada barang temuan.</p>@endforelse</div>
@endsection

@extends('layout')
@section('isi')
<h1 class="h4">Selamat datang, {{ auth()->user()->nama }}</h1>
<div class="row g-3 mt-1">@foreach($angka as $label => $n)
<div class="col-6 col-lg-3"><div class="card card-body border-0"><div class="fs-2 fw-bold">{{ $n }}</div>{{ $label }}</div></div>
@endforeach</div>
@endsection

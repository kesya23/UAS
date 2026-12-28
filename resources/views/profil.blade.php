@extends('layout')
@section('isi')
@php $u = auth()->user(); @endphp
<h1 class="h4">Profil</h1><form method="post" class="card card-body border-0" style="max-width:560px">@csrf @method('PUT')
<p>NIM: {{ $u->nim }} <a class="ms-3" href="{{ route('password') }}">Ganti password</a></p>
@foreach(['nama' => 'Nama', 'email' => 'Email', 'fakultas' => 'Fakultas', 'program_studi' => 'Program Studi'] as $f => $l)<label>{{ $l }}</label><input name="{{ $f }}" value="{{ old($f, $u->$f) }}" class="form-control mb-3">@endforeach
<div><button class="btn btn-success">Simpan profil</button></div></form>
@endsection

@extends('layout')
@section('isi')
@if(!$row->exists && isset($c['tanggal']) && auth()->user()->role === 'mahasiswa')
<div class="nav nav-pills mb-3">@foreach(['kehilangan' => 'Barang hilang', 'temuan' => 'Barang ditemukan'] as $k => $v)<a class="nav-link {{ $r === $k ? 'active' : '' }}" href="{{ route('data.create', $k) }}">{{ $v }}</a>@endforeach</div>
@endif
<h1 class="h4">{{ $row->exists ? 'Edit' : 'Tambah' }} {{ $c['judul'] }}</h1>
<form method="post" enctype="multipart/form-data" class="card card-body border-0" style="max-width:720px" action="{{ $row->exists ? route('data.update', [$r, $row->id]) : route('data.store', $r) }}">
@csrf @if($row->exists) @method('PUT') @endif
@foreach($c['fields'] as $nama => [$label, $tipe, $aturan])
 @php $wajib = str_starts_with($aturan, 'required') || ($tipe === 'password' && !$row->exists); $nilai = old($nama, $tipe === 'password' ? '' : $row->$nama); @endphp
 <label class="form-label" for="{{ $nama }}">{{ $label }}</label>
 @if($tipe === 'textarea')<textarea class="form-control mb-3" id="{{ $nama }}" name="{{ $nama }}" @required($wajib)>{{ $nilai }}</textarea>
 @elseif(isset($opts[$tipe]))<select class="form-select mb-3" id="{{ $nama }}" name="{{ $nama }}" required><option value="">Pilih…</option>@foreach($opts[$tipe] as $k => $v)<option value="{{ $k }}" @selected($nilai == $k)>{{ $v }}</option>@endforeach</select>
 @elseif($tipe === 'file')<input class="form-control mb-3" type="file" accept="image/*" id="{{ $nama }}" name="{{ $nama }}">
 @else<input class="form-control mb-3" type="{{ $tipe }}" id="{{ $nama }}" name="{{ $nama }}" value="{{ $nilai }}" @required($wajib)>@endif
@endforeach
<div><button class="btn btn-success">Simpan</button> <a class="btn btn-light" href="{{ route('data.index', $r) }}">Batal</a></div>
</form>
@endsection

@extends('layout')
@section('isi')
@php
$role = auth()->user()->role; $item = isset($c['tanggal']);
$kolom = collect($c['fields'])->except('password');
if ($role === 'mahasiswa' && $r === 'temuan') $kolom = $kolom->except('ciri_khusus');
@endphp
<div class="d-flex justify-content-between mb-3"><h1 class="h4">{{ $c['judul'] }}</h1>
@unless($r === 'kehilangan' && $role === 'petugas')<a class="btn btn-success" href="{{ route('data.create', $r) }}">Tambah</a>@endunless</div>
<form class="row g-2 mb-3">
 <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama…"></div>
 @if($item)
  @foreach(['kategori' => 'kategori', 'lokasi' => 'lokasi'] as $o)
  <div class="col-md-2"><select name="{{ $o }}_id" class="form-select"><option value="">Semua {{ $o }}</option>@foreach($opts[$o] as $k => $v)<option value="{{ $k }}" @selected(request($o.'_id') == $k)>{{ $v }}</option>@endforeach</select></div>
  @endforeach
  <div class="col-md-2"><input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control"></div>
  @if($role === 'mahasiswa' && $r === 'temuan')<div class="col-auto form-check mt-3"><input class="form-check-input" type="checkbox" name="milik" value="1" @checked(request('milik'))> Laporan saya</div>@endif
 @endif
 <div class="col-auto"><button class="btn btn-success">Cari</button></div>
</form>
<div class="table-responsive bg-white rounded"><table class="table align-middle mb-0">
<thead><tr>@foreach($kolom as $f)<th>{{ $f[0] }}</th>@endforeach @if($item)<th>Status</th>@endif<th>Aksi</th></tr></thead>
<tbody>@forelse($rows as $row)<tr>
 @foreach($kolom as $nama => [$label, $tipe])
 <td>@if($tipe === 'file') @if($row->$nama)<a href="{{ asset('storage/'.$row->$nama) }}" target="_blank"><img src="{{ asset('storage/'.$row->$nama) }}" width="60" alt="Foto"></a>@else - @endif
  @elseif(isset($opts[$tipe])) {{ $opts[$tipe][$row->$nama] ?? '-' }} @else {{ $row->$nama }} @endif</td>
 @endforeach
 @if($item)<td><span class="badge text-bg-secondary">{{ $row->status }}</span></td>@endif
 <td style="min-width:180px">
 @if(!$item || \App\Http\Controllers\CrudController::bolehUbah($r, $row))
  <a class="btn btn-sm btn-outline-secondary" href="{{ route('data.edit', [$r, $row->id]) }}">Edit</a>
  <form class="d-inline" method="post" action="{{ route('data.destroy', [$r, $row->id]) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
 @endif
 @if($item && $role !== 'mahasiswa')
  @foreach($c['alur'][$row->status] ?? [] as $s)<form class="d-inline" method="post" action="{{ route('data.status', [$r, $row->id]) }}">@csrf @method('PATCH')<button name="status" value="{{ $s }}" class="btn btn-sm btn-success mt-1">Jadikan {{ $s }}</button></form>@endforeach
 @endif
 @if($r === 'temuan' && $role === 'mahasiswa' && $row->status === 'tersedia' && $row->user_id !== auth()->id())
  <details><summary class="btn btn-sm btn-success">Klaim</summary><form method="post" action="{{ route('klaim.store') }}">@csrf<input type="hidden" name="barang_temuan_id" value="{{ $row->id }}"><textarea name="bukti_kepemilikan" class="form-control my-1" placeholder="Bukti kepemilikan" required minlength="10"></textarea><button class="btn btn-sm btn-success">Kirim klaim</button></form></details>
 @endif
 </td></tr>
@empty<tr><td colspan="12">Belum ada data.</td></tr>@endforelse</tbody></table></div>
<div class="mt-3">{{ $rows->links() }}</div>
@endsection

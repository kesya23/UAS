@extends('layout')
@section('isi')
<h1 class="h4">Serah Terima Barang</h1>
@if(auth()->user()->role === 'petugas')
@foreach($siap as $k)
<form method="post" action="{{ route('serah.store', $k) }}" class="card card-body border-0 mb-2">@csrf
<b>{{ $k->barang->nama_barang }} untuk {{ $k->user->nama }} ({{ $k->user->nim }})</b>
<input type="date" name="tanggal_serah_terima" value="{{ date('Y-m-d') }}" class="form-control my-2" required><input name="keterangan" class="form-control mb-2" placeholder="Keterangan">
<div><button class="btn btn-success">Catat serah terima</button></div></form>
@endforeach
@endif
@include('cari')
<div class="table-responsive bg-white rounded"><table class="table mb-0"><tr><th>Tanggal</th><th>Barang</th><th>Penerima</th><th>Petugas</th><th>Keterangan</th></tr>
@forelse($rows as $s)<tr><td>{{ $s->tanggal_serah_terima }}</td><td>{{ $s->barang->nama_barang }}</td><td>{{ $s->penerima->nama }}</td><td>{{ $s->petugas->nama }}</td><td>{{ $s->keterangan }}</td></tr>
@empty<tr><td colspan="5">Belum ada serah terima.</td></tr>@endforelse</table></div>{{ $rows->links() }}
@endsection

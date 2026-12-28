@extends('layout')
@section('isi')
<h1 class="h4">Pencocokan Barang</h1>
@forelse($rows as $l)<div class="card card-body border-0 mb-3">
<b>Hilang: {{ $l->nama_barang }}, {{ $l->warna }} {{ $l->merek }} ({{ $l->user->nama }})</b><div>{{ $l->ciri_khusus }}</div><hr>
@forelse($l->kandidat as $k)<div><span class="badge text-bg-success">{{ $k['persen'] }}%</span> #{{ $k['barang']->id }} {{ $k['barang']->nama_barang }}, {{ $k['barang']->warna }} {{ $k['barang']->merek }}. {{ $k['barang']->ciri_khusus }}</div>@empty<div>Belum ada temuan di kategori ini.</div>@endforelse
<form method="post" action="{{ route('data.status', ['kehilangan', $l->id]) }}">@csrf @method('PATCH')<button name="status" value="ditemukan" class="btn btn-sm btn-success mt-2">Tandai ditemukan</button></form>
</div>@empty<p>Tidak ada laporan kehilangan terverifikasi.</p>@endforelse
{{ $rows->links() }}
@endsection

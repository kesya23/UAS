@extends('layout')
@section('isi')
<h1 class="h4">Laporan Rekapitulasi</h1>
<form class="row g-2 mb-3 no-print"><div class="col-auto"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control"></div><div class="col-auto"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control"></div><div class="col-auto"><button class="btn btn-success">Tampilkan</button> <button type="button" class="btn btn-outline-secondary" onclick="print()">Cetak</button></div></form>
<div class="row g-3">@foreach($rekap as $judul => $data)<div class="col-md-6"><table class="table bg-white"><tr><th colspan="2">{{ $judul }}</th></tr>
@forelse($data as $k => $n)<tr><td>{{ $k }}</td><td class="text-end">{{ $n }}</td></tr>@empty<tr><td>Belum ada data.</td></tr>@endforelse</table></div>@endforeach</div>
@endsection

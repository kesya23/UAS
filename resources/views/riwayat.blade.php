@extends('layout')
@section('isi')
<h1 class="h4">Riwayat</h1>@include('cari')
<div class="table-responsive bg-white rounded"><table class="table mb-0"><tr><th>Waktu</th><th>Jenis</th><th>ID</th><th>Perubahan</th><th>Oleh</th><th>Keterangan</th></tr>
@forelse($rows as $h)<tr><td>{{ $h->created_at->format('d/m/Y H:i') }}</td><td>{{ $h->jenis_barang }}</td><td>{{ $h->barang_id }}</td><td>{{ $h->status_sebelumnya ?? 'baru' }} ke {{ $h->status_baru }}</td><td>{{ $h->user->nama }}</td><td>{{ $h->keterangan }}</td></tr>
@empty<tr><td colspan="6">Belum ada riwayat.</td></tr>@endforelse</table></div>{{ $rows->links() }}
@endsection

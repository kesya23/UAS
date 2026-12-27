@extends('layout')
@section('isi')
@php $role = auth()->user()->role; @endphp
<h1 class="h4">Pengajuan Klaim</h1>
@if($role !== 'petugas')
<form method="post" action="{{ route('klaim.store') }}" class="card card-body border-0 mb-3">@csrf
 <select name="barang_temuan_id" class="form-select mb-2" required><option value="">Pilih barang temuan</option>@foreach($tersedia as $b)<option value="{{ $b->id }}">{{ $b->nama_barang }} ({{ $b->warna }})</option>@endforeach</select>
 @if($role === 'admin')<select name="user_id" class="form-select mb-2" required><option value="">Pilih mahasiswa</option>@foreach($mahasiswa as $m)<option value="{{ $m->id }}">{{ $m->nim }} - {{ $m->nama }}</option>@endforeach</select>@endif
 <textarea name="bukti_kepemilikan" class="form-control mb-2" placeholder="Bukti kepemilikan: ciri rahasia, isi, nomor seri" required minlength="10"></textarea>
 <div><button class="btn btn-success">Ajukan klaim</button></div></form>
@endif
@include('cari')
<div class="table-responsive bg-white rounded"><table class="table mb-0"><tr><th>Barang</th><th>Pemohon</th><th>Bukti</th><th>Status</th><th>Catatan</th><th>Aksi</th></tr>
@forelse($rows as $k)<tr><td>{{ $k->barang->nama_barang }}<br><small>{{ $k->barang->ciri_khusus && $role !== 'mahasiswa' ? $k->barang->ciri_khusus : '' }}</small></td><td>{{ $k->user->nama }}<br><small>{{ $k->user->nim }}</small></td><td>{{ $k->bukti_kepemilikan }}</td><td>{{ $k->status_klaim }}</td><td>{{ $k->catatan_petugas }}</td><td>
 @if($role !== 'mahasiswa' && $k->status_klaim === 'diajukan')
 <form method="post" action="{{ route('klaim.verifikasi', $k) }}">@csrf @method('PATCH')<input name="catatan_petugas" class="form-control form-control-sm mb-1" placeholder="Catatan (wajib jika ditolak)"><button name="keputusan" value="disetujui" class="btn btn-sm btn-success">Setujui</button> <button name="keputusan" value="ditolak" class="btn btn-sm btn-danger">Tolak</button></form>
 @endif
 @if($role === 'admin')
 <details><summary class="btn btn-sm btn-outline-secondary">Edit</summary><form method="post" action="{{ route('klaim.update', $k) }}">@csrf @method('PUT')<textarea name="bukti_kepemilikan" class="form-control my-1">{{ $k->bukti_kepemilikan }}</textarea><input name="catatan_petugas" value="{{ $k->catatan_petugas }}" class="form-control mb-1"><button class="btn btn-sm btn-success">Simpan</button></form></details>
 <form method="post" action="{{ route('klaim.destroy', $k) }}" onsubmit="return confirm('Hapus klaim?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
 @endif</td></tr>
@empty<tr><td colspan="6">Belum ada klaim.</td></tr>@endforelse</table></div>{{ $rows->links() }}
@endsection

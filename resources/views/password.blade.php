@extends('layout')
@section('isi')
<h1 class="h4">Ganti Password</h1><form method="post" class="card card-body border-0" style="max-width:460px">@csrf @method('PUT')
@foreach(['password_lama' => 'Password lama', 'password' => 'Password baru (min. 8)', 'password_confirmation' => 'Ulangi password baru'] as $f => $l)<label>{{ $l }}</label><input type="password" name="{{ $f }}" class="form-control mb-3" required>@endforeach
<div><button class="btn btn-success">Ganti password</button></div></form>
@endsection

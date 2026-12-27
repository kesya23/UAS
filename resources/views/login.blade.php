@extends('layout')
@section('isi')
<form method="post" class="card mx-auto mt-5 p-4 border-0 border-top border-5 border-success" style="max-width:380px">@csrf
<h1 class="h4">UINSU Lost & Found</h1><p class="text-secondary">Masuk dengan NIM atau username.</p>
<label class="form-label">NIM / Username</label><input name="username" value="{{ old('username') }}" class="form-control mb-3" required autofocus>
<label class="form-label">Password</label><input type="password" name="password" class="form-control mb-3" required>
<button class="btn btn-success">Masuk</button></form>
@endsection

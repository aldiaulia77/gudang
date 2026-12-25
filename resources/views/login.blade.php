@extends('layout') @section('body')
<div class="login">
<section class="rack"><h1>GUDANG</h1><p>Catat barang masuk, barang keluar, dan pantau stok dalam satu tempat.</p></section>
<form method="post" class="sign">@csrf<h3 class="mb-3">Masuk ke akun</h3>
<label for="e">Email</label><input id="e" name="email" type="email" value="{{ old('email') }}" class="form-control form-control-lg mb-3" required autofocus>
<label for="p">Password</label><div class="input-group mb-4"><input id="p" name="password" type="password" class="form-control form-control-lg" required><button type="button" class="btn btn-outline-secondary" aria-label="Lihat password" onclick="p.type=p.type==='password'?'text':'password'"><i class="fa fa-eye"></i></button></div>
<button class="btn btn-primary btn-lg w-100">Masuk</button></form>
</div>
@endsection

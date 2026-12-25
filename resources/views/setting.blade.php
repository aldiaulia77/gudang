@extends('layout') @section('body')
<form method="post" class="card card-body">@csrf<h4>Pengaturan (kop laporan)</h4><input name="company" value="{{ $s['company'] }}" class="form-control mb-2"><input name="address" value="{{ $s['address'] }}" class="form-control mb-2" placeholder="Alamat"><button class="btn btn-primary">Simpan</button></form>
@endsection

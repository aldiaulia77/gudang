@extends('layout') @section('body')
@php $boss = auth()->user()->role !== 'petugas'; @endphp
<h4>Pengajuan Barang Keluar</h4>
@if($boss)<a href="{{ url('trx/keluar') }}" class="btn btn-outline-primary mb-2">Riwayat Barang Keluar</a>@endif
<form method="post" class="card card-body mb-3">@csrf<input type="hidden" name="token" value="{{ $token }}">
<div class="row g-2"><div class="col-md-3"><input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control"></div>
<div class="col-md-6"><select name="product_id" class="form-select">@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} (stok {{ $p->stock }})</option>@endforeach</select></div>
<div class="col-md-3"><input type="number" name="qty" min="1" class="form-control" placeholder="Jumlah" required></div>
<div class="col-md-4"><input name="receiver" class="form-control" placeholder="Penerima" required></div><div class="col-md-4"><input name="purpose" class="form-control" placeholder="Keperluan" required></div><div class="col-md-4"><input name="note" class="form-control" placeholder="Keterangan"></div></div>
<button class="btn btn-primary mt-2">Ajukan</button></form>
<div class="table-responsive"><table class="table bg-white"><tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Penerima</th><th>Pengaju</th><th>Status</th></tr>
@foreach($rows as $s)<tr><td>{{ $s->date }}</td><td>{{ $s->product }}</td><td>{{ $s->qty }}</td><td>{{ $s->receiver }}</td><td>{{ $s->user }}</td><td>
@if($boss && $s->status === 'pending')@foreach(['setujui' => 'success', 'tolak' => 'danger'] as $a => $c)<form class="d-inline confirm" method="post" action="{{ url("pengajuan/$s->id/$a") }}">@csrf<button class="btn btn-sm btn-{{ $c }}">{{ ucfirst($a) }}</button></form> @endforeach
@else {{ $s->status === 'pending' ? 'Menunggu' : ucfirst($s->status) }} @endif</td></tr>@endforeach
</table></div>{{ $rows->links('pagination::bootstrap-5') }}
@endsection

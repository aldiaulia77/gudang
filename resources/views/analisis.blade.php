@extends('layout') @section('body')
<h4>Analisis Stok</h4>
<form class="d-flex gap-2 align-items-center mb-3"><label>Lama pengiriman supplier (hari)</label><input type="number" name="lead" value="{{ $lead }}" min="1" max="90" class="form-control" style="width:100px"><button class="btn btn-primary">Hitung</button></form>
<div class="card card-body mb-3">Reorder Point = (rata-rata keluar per hari × lama pengiriman) + stok minimum<br>Moving Average = (keluar periode 1 + periode 2 + periode 3) ÷ 3, tiap periode 30 hari<br>FIFO = barang yang masuk lebih dulu dikeluarkan lebih dulu</div>
<div class="table-responsive"><table class="table bg-white"><tr><th>Barang</th><th>Stok</th><th>Keluar/hari</th><th>Reorder Point</th><th>Saran</th><th>Perkiraan 30 hari ke depan</th><th>Urutan keluar (FIFO)</th></tr>
@foreach($rows as $x)<tr><td>{{ $x['p']->name }}</td><td>{{ $x['p']->stock }}</td><td>{{ number_format($x['harian'], 2, ',', '.') }}</td><td>{{ $x['rop'] }}</td>
<td><span class="badge {{ $x['p']->stock <= $x['rop'] ? 'text-bg-danger' : 'text-bg-success' }}">{{ $x['p']->stock <= $x['rop'] ? 'Pesan ulang' : 'Aman' }}</span></td>
<td>{{ number_format($x['ma'], 1, ',', '.') }}</td><td>@forelse($x['fifo'] as $l)<div>{{ $loop->iteration }}. {{ $l }}</div>@empty - @endforelse</td></tr>@endforeach
</table></div>
@endsection

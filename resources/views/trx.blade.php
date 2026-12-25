@extends('layout') @section('body')
<h4>Barang {{ ucfirst($type) }}</h4>
<form method="post" class="card card-body mb-3" onsubmit="this.querySelector('button').disabled=true">@csrf<input type="hidden" name="token" value="{{ $token }}">
<div class="row g-2"><div class="col-md-3"><input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control"></div>
<div class="col-md-6"><select name="product_id" class="form-select">@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->code }} - {{ $p->name }} (stok {{ $p->stock }})</option>@endforeach</select></div>
<div class="col-md-3"><input type="number" name="qty" min="1" class="form-control" placeholder="Jumlah" required></div>
@if($type === 'masuk')<div class="col-md-6"><select name="supplier_id" class="form-select">@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
@else<div class="col-md-3"><input name="receiver" class="form-control" placeholder="Penerima" required></div><div class="col-md-3"><input name="purpose" class="form-control" placeholder="Keperluan" required></div>@endif
<div class="col-md-6"><input name="note" class="form-control" placeholder="Keterangan"></div></div><button class="btn btn-primary mt-2">Simpan</button></form>
<div class="table-responsive"><table class="table bg-white"><tr><th>Nomor</th><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Petugas</th><th>Status</th></tr>
@foreach($rows as $t)<tr><td>{{ $t->number }}</td><td>{{ $t->date }}</td><td>{{ $t->details->first()?->product->name }}</td><td>{{ $t->details->first()?->qty }}</td><td>{{ $t->user->name }}</td>
<td>@if($t->cancelled_at) Batal @elseif(auth()->user()->role !== 'petugas')<a class="btn btn-sm btn-warning" href="{{ url("trx/$type/$t->id/edit") }}"><i class="fa fa-pen"></i></a> <form class="d-inline confirm" method="post" action="{{ url("trx/$type/$t->id") }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Batalkan</button></form>@else Aktif @endif</td></tr>@endforeach
</table></div>{{ $rows->links('pagination::bootstrap-5') }}
@endsection

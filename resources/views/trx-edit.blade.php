@extends('layout') @section('body')
<form method="post" action="{{ url("trx/$type/$t->id") }}" class="card card-body">@csrf @method('PUT')<h4>Edit {{ $t->number }}</h4>
<input type="date" name="date" value="{{ $t->date }}" class="form-control mb-2">
<select name="product_id" class="form-select mb-2">@foreach($products as $p)<option value="{{ $p->id }}" @selected($p->id == $d->product_id)>{{ $p->name }}</option>@endforeach</select>
<input type="number" name="qty" min="1" value="{{ $d->qty }}" class="form-control mb-2">
@if($type === 'masuk')<select name="supplier_id" class="form-select mb-2">@foreach($suppliers as $s)<option value="{{ $s->id }}" @selected($s->id == $t->supplier_id)>{{ $s->name }}</option>@endforeach</select>
@else<input name="receiver" value="{{ $t->receiver }}" class="form-control mb-2"><input name="purpose" value="{{ $t->purpose }}" class="form-control mb-2">@endif
<input name="note" value="{{ $t->note }}" class="form-control mb-2" placeholder="Keterangan"><button class="btn btn-primary">Simpan</button></form>
@endsection

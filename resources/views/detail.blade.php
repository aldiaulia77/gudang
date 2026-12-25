@extends('layout') @section('body')
<h4>{{ $p->code }} - {{ $p->name }}</h4>
@if($p->photo)<img src="{{ asset('storage/'.$p->photo) }}" style="max-width:200px">@endif
<p>Stok: {{ $p->stock }} {{ $p->unit }} (min {{ $p->min_stock }})<br>Harga beli: Rp {{ number_format($p->buy_price, 0, ',', '.') }}<br>Lokasi: {{ $p->location }}</p>
@foreach(['Masuk' => $in, 'Keluar' => $out] as $k => $list)<h6>Riwayat {{ $k }}</h6><ul>@foreach($list as $x)<li>{{ $x->created_at->format('d/m/Y H:i') }}: {{ $x->qty }} @if(($k === 'Masuk' ? \App\Models\StockIn::find($x->stock_in_id) : \App\Models\StockOut::find($x->stock_out_id))->cancelled_at) (batal) @endif</li>@endforeach</ul>@endforeach
@endsection

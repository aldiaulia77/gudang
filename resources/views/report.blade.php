@extends('layout') @section('body')
<h4>{{ $title }}</h4>
<form class="row g-2 mb-3">@if($type !== 'stok')<div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div><div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>@endif
@foreach(['category_id' => $cats, 'product_id' => $products] as $n => $opt)<div class="col-md-2"><select name="{{ $n }}" class="form-select"><option value="">{{ $n === 'category_id' ? 'Semua kategori' : 'Semua barang' }}</option>@foreach($opt as $k => $v)<option value="{{ $k }}" @selected(request($n) == $k)>{{ $v }}</option>@endforeach</select></div>@endforeach
<div class="col-md-4"><button class="btn btn-primary">Filter</button> <button class="btn btn-danger" name="format" value="pdf">PDF</button> <button class="btn btn-success" name="format" value="xlsx">Excel</button> <button class="btn btn-secondary" name="format" value="print" formtarget="_blank">Cetak</button></div></form>
<div class="table-responsive"><table class="table bg-white"><tr>@foreach($head as $h)<th>{{ $h }}</th>@endforeach</tr>@foreach($rows as $row)<tr>@foreach($row as $v)<td>{{ $v }}</td>@endforeach</tr>@endforeach</table></div>
@endsection

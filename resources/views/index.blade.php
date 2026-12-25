@extends('layout') @section('body')
@php $edit = auth()->user()->role !== 'petugas'; @endphp
<h4>{{ $title }}</h4>
<form class="d-flex gap-2 mb-2"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama">
@if($type === 'products')<select name="category_id" class="form-select"><option value="">Semua kategori</option>@foreach($fields['category_id'][1] as $k => $v)<option value="{{ $k }}" @selected(request('category_id') == $k)>{{ $v }}</option>@endforeach</select>@endif
<button class="btn btn-secondary"><i class="fa fa-search"></i></button>@if($edit)<a class="btn btn-primary" href="{{ url("master/$type/create") }}"><i class="fa fa-plus"></i></a>@endif</form>
<div class="table-responsive"><table class="table table-hover bg-white"><tr>@if($type !== 'users')<th>Kode</th>@endif @foreach($fields as $k => $x) @if($k !== 'password')<th>{{ $x[0] }}</th>@endif @endforeach @if($type === 'products')<th>Stok</th>@endif<th></th></tr>
@foreach($rows as $row)<tr>@if($type !== 'users')<td>{{ $row->code }}</td>@endif
@foreach($fields as $k => $x) @if($k !== 'password')<td>@if($k === 'photo') @if($row->photo)<img src="{{ asset('storage/'.$row->photo) }}" width="48">@endif @elseif(is_object($x[1])){{ $x[1][$row->$k] ?? '' }} @else {{ $row->$k }} @endif</td>@endif @endforeach
@if($type === 'products')<td>{{ $row->stock }}</td>@endif
<td class="text-nowrap">@if($type === 'products')<a class="btn btn-sm btn-info" href="{{ url("barang/$row->id") }}"><i class="fa fa-eye"></i></a> @endif
@if($edit)<a class="btn btn-sm btn-warning" href="{{ url("master/$type/$row->id/edit") }}"><i class="fa fa-pen"></i></a>
<form class="d-inline confirm" method="post" action="{{ url("master/$type/$row->id") }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button></form>@endif</td></tr>@endforeach
</table></div>{{ $rows->links('pagination::bootstrap-5') }}
@endsection

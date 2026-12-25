@extends('layout') @section('body')
<form method="post" enctype="multipart/form-data" class="card card-body" action="{{ url("master/$type".($row->id ? "/$row->id" : '')) }}">@csrf @if($row->id) @method('PUT') @endif
<h4>{{ $title }}</h4>
@foreach($fields as $k => $x)<label class="mt-2">{{ $x[0] }}</label>
@if(is_object($x[1]))<select name="{{ $k }}" class="form-select">@foreach($x[1] as $v => $l)<option value="{{ $v }}" @selected(old($k, $row->$k) == $v)>{{ $l }}</option>@endforeach</select>
@else<input name="{{ $k }}" type="{{ $x[1] }}" class="form-control" @if(!in_array($x[1], ['file', 'password'])) value="{{ old($k, $row->$k) }}" @endif>@endif @endforeach
<button class="btn btn-primary mt-3">Simpan</button></form>
@endsection

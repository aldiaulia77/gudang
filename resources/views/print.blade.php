<!doctype html><meta charset="utf-8"><style>body{font-family:sans-serif;font-size:12px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #555;padding:4px}</style>
<h2>{{ $set['company'] }}</h2><p>{{ $set['address'] }}</p><h3>{{ $title }}</h3>
<table><tr>@foreach($head as $h)<th>{{ $h }}</th>@endforeach</tr>@foreach($rows as $row)<tr>@foreach($row as $v)<td>{{ $v }}</td>@endforeach</tr>@endforeach</table>
@isset($auto)<script>window.print()</script>@endisset

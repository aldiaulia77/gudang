@extends('layout') @section('body')
@php
$meta = [['box','#2457c5'], ['tags','#7a4fd0'], ['cubes','#0f8a7e'], ['arrow-down','#1f8f4e'], ['arrow-up','#c77700']];
$cat = \Illuminate\Support\Facades\DB::table('categories as c')->leftJoin('products as p', 'p.category_id', '=', 'c.id')->groupBy('c.id', 'c.name')->selectRaw('c.name, COALESCE(SUM(p.stock),0) as total')->get();
$go = \Illuminate\Support\Facades\Schema::hasTable('stock_requests') ? 'pengajuan' : 'trx/keluar';
@endphp
<style>
.hero{background:linear-gradient(120deg,#0b1f44,#1d3f7c);color:#fff;border-radius:16px;border-bottom:6px solid var(--mark)}
.hero h4{color:#fff;font-size:1.8rem}
.stat i{width:46px;height:46px;border-radius:12px;display:grid;place-items:center;font-size:1.2rem;color:var(--c);background:color-mix(in srgb,var(--c) 14%,#fff)}
</style>
<div class="hero p-4 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
<div><h4 class="mb-1">Halo, {{ auth()->user()->name }}</h4><span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}. {{ $low->count() ? $low->count().' barang perlu diisi ulang.' : 'Semua stok aman.' }}</span></div>
<div class="d-flex gap-2"><a class="btn btn-warning fw-semibold" href="{{ url('trx/masuk') }}"><i class="fa fa-plus"></i> Barang masuk</a><a class="btn btn-light fw-semibold" href="{{ url($go) }}"><i class="fa fa-arrow-up"></i> Barang keluar</a></div></div>
<div class="row g-3">@foreach($cards as $k => $v)<div class="col-6 col-xl"><div class="card card-body h-100 stat d-flex flex-row align-items-center gap-3" style="--c:{{ $meta[$loop->index][1] }}"><i class="fa fa-{{ $meta[$loop->index][0] }}"></i><div><small>{{ $k }}</small><h3>{{ number_format($v, 0, ',', '.') }}</h3></div></div></div>@endforeach</div>
<div class="row g-3 my-0">
<div class="col-lg-8"><div class="card card-body h-100"><h5>Barang masuk dan keluar, 6 bulan</h5><div style="position:relative;height:300px"><canvas id="c"></canvas></div></div></div>
<div class="col-lg-4"><div class="card card-body h-100"><h5>Stok per kategori</h5><div style="position:relative;height:300px">@if($cat->sum('total') > 0)<canvas id="k"></canvas>@else<p class="text-secondary">Belum ada stok.</p>@endif</div></div></div>
<div class="col-lg-6"><div class="card card-body h-100"><h5>Stok menipis</h5>
@forelse($low as $p)<div class="py-2"><div class="d-flex justify-content-between"><span>{{ $p->name }}</span><b>{{ $p->stock }} / min {{ $p->min_stock }}</b></div><div class="progress" style="height:8px"><div class="progress-bar {{ $p->stock == 0 ? 'bg-danger' : 'bg-warning' }}" style="width:{{ $p->min_stock ? min(100, $p->stock / $p->min_stock * 100) : 0 }}%"></div></div></div>
@empty<p class="text-secondary m-0">Semua stok aman.</p>@endforelse</div></div>
<div class="col-lg-6"><div class="card card-body h-100"><h5>Aktivitas terbaru</h5>
@forelse($recent as $x)<div class="d-flex align-items-center gap-3 border-bottom py-2"><i class="fa fa-{{ $x->jenis === 'Masuk' ? 'arrow-down text-success' : 'arrow-up text-danger' }}"></i><div class="flex-grow-1">{{ $x->product->name }}<br><small>{{ $x->created_at->locale('id')->diffForHumans() }}</small></div><b>{{ $x->jenis === 'Masuk' ? '+' : '-' }}{{ $x->qty }}</b></div>
@empty<p class="text-secondary m-0">Belum ada transaksi.</p>@endforelse</div></div></div>
@endsection
@section('js')<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.js"></script><script>
const d=@json($chart), cat=@json($cat);
Chart.defaults.font.family='Barlow, sans-serif';Chart.defaults.font.size=13;
const bar=(label,i,color)=>({label,data:d.map(x=>Number(x[i])),backgroundColor:color,borderRadius:6,maxBarThickness:34});
new Chart(document.getElementById('c'),{type:'bar',data:{labels:d.map(x=>x[0]),datasets:[bar('Masuk',1,'#0b1f44'),bar('Keluar',2,'#f2a900')]},
options:{maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{align:'end',labels:{usePointStyle:true}}},scales:{x:{grid:{display:false}},y:{beginAtZero:true,ticks:{precision:0},border:{display:false}}}}});
const k=document.getElementById('k');
if(k)new Chart(k,{type:'doughnut',data:{labels:cat.map(x=>x.name),datasets:[{data:cat.map(x=>Number(x.total)),backgroundColor:['#0b1f44','#f2a900','#2457c5','#0f8a7e','#7a4fd0','#8b98ad'],borderWidth:3}]},options:{maintainAspectRatio:false,cutout:'68%',plugins:{legend:{position:'bottom',labels:{usePointStyle:true}}}}});
</script>@endsection

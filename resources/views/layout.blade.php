<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>GUDANG</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
:root{--navy:#0b1f44;--steel:#5b6b85;--floor:#eef1f5;--line:#dbe1ea;--mark:#f2a900}
body{background:var(--floor);font-family:Barlow,system-ui,sans-serif;color:#1c2638}
h3,h4,h5{font-weight:700;color:var(--navy)}
.top{background:#fff;border-bottom:1px solid var(--line);height:62px}
.brand{font-weight:700;font-size:1.35rem;color:var(--navy);border-bottom:4px solid var(--mark);line-height:1.1}
.side{background:var(--navy);width:235px;flex-shrink:0;padding:14px 10px}
.side a{display:flex;gap:10px;align-items:center;color:#c3cde0;padding:.6rem .8rem;border-radius:8px;text-decoration:none;margin-bottom:2px}
.side a i{width:20px;text-align:center}
.side a:hover{background:#ffffff14;color:#fff}
.side a.on{background:#fff;color:var(--navy);font-weight:600;box-shadow:inset 4px 0 var(--mark)}
main{min-width:0}
.card{border:1px solid var(--line);border-radius:12px}
.card small{color:var(--steel);font-weight:500}
.card h3{font-size:2rem;margin:0}
.table{border:1px solid var(--line);vertical-align:middle}
.table th{background:#f7f9fc;color:var(--steel);font-weight:600;white-space:nowrap}
.table td,.table th{padding:.75rem}
.form-control,.form-select,.btn{border-radius:8px}
.btn-primary{--bs-btn-bg:var(--navy);--bs-btn-border-color:var(--navy);--bs-btn-hover-bg:#17356e;--bs-btn-hover-border-color:#17356e;--bs-btn-active-bg:#17356e}
.list-group{border-radius:12px}
.login{min-height:100vh;display:grid;grid-template-columns:1.1fr 1fr}
.rack{background:var(--navy) repeating-linear-gradient(0deg,transparent 0 92px,#ffffff26 92px 98px);color:#fff;padding:3rem;display:flex;flex-direction:column;justify-content:center}
.rack h1{font-size:3.5rem;font-weight:700;background:var(--navy);padding:.5rem 0;border-bottom:8px solid var(--mark);align-self:flex-start}
.rack p{background:var(--navy);font-size:1.15rem;max-width:28rem}
.sign{align-self:center;justify-self:center;width:min(360px,90%)}
@media(max-width:767px){.side{width:100%}.login{grid-template-columns:1fr}.rack{padding:2rem}.rack h1{font-size:2.4rem}.sign{padding:2rem 0}}
</style></head><body>
@auth
@php
$role = auth()->user()->role;
$ok = \Illuminate\Support\Facades\Schema::hasTable('stock_requests');
$menu = [['/', 'gauge', 'Dashboard'], ['master/products', 'box', 'Barang'], ['trx/masuk', 'arrow-down', 'Barang Masuk']];
$menu[] = $ok ? ['pengajuan', 'arrow-up', 'Barang Keluar'] : ['trx/keluar', 'arrow-up', 'Barang Keluar'];
if ($role !== 'petugas') array_push($menu, ['master/categories', 'tags', 'Kategori'], ['master/suppliers', 'truck', 'Supplier'], ['laporan/stok', 'clipboard-list', 'Laporan Stok'], ['laporan/masuk', 'file-import', 'Laporan Masuk'], ['laporan/keluar', 'file-export', 'Laporan Keluar']);
if ($role !== 'petugas') $menu[] = ['analisis', 'calculator', 'Analisis Stok'];
if ($role === 'super_admin') array_push($menu, ['master/users', 'users', 'Pengguna'], ['pengaturan', 'gear', 'Pengaturan']);
$wait = $ok ? \Illuminate\Support\Facades\DB::table('stock_requests')->where('status', 'pending')->when($role === 'petugas', fn($q) => $q->where('user_id', auth()->id()))->count() : 0;
@endphp
<nav class="top d-flex align-items-center justify-content-between px-3">
<div class="d-flex align-items-center gap-3">
<button class="btn d-md-none" data-bs-toggle="collapse" data-bs-target="#s" aria-label="Menu"><i class="fa fa-bars"></i></button>
<a href="{{ url('/') }}" class="brand text-decoration-none">GUDANG</a>
<div class="d-none d-lg-flex gap-1 ms-3">
<a class="btn btn-sm btn-light" href="{{ url('/') }}"><i class="fa fa-gauge"></i> Dashboard</a>
<a class="btn btn-sm btn-light" href="{{ url('master/products') }}"><i class="fa fa-box"></i> Barang</a>
<a class="btn btn-sm btn-light" href="{{ url('trx/masuk') }}"><i class="fa fa-arrow-down"></i> Masuk</a>
</div></div>
<div class="d-flex align-items-center gap-2">
@php $menipis = \App\Models\Product::whereColumn('stock', '<=', 'min_stock')->count(); @endphp
<a href="{{ url('/') }}" class="btn btn-light position-relative" title="Stok menipis" aria-label="Stok menipis"><i class="fa fa-bell"></i>@if($menipis)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $menipis }}</span>@endif</a>
<div class="dropdown"><button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-user"></i> <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span></button>
<ul class="dropdown-menu dropdown-menu-end"><li class="dropdown-header">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}<br>{{ auth()->user()->email }}</li><li><hr class="dropdown-divider"></li>
<li><form method="post" action="{{ url('logout') }}">@csrf<button class="dropdown-item"><i class="fa fa-right-from-bracket"></i> Keluar</button></form></li></ul></div>
</div>
</nav>
<div class="d-md-flex"><aside id="s" class="side collapse d-md-block" style="min-height:calc(100vh - 62px)">
@foreach($menu as [$path, $icon, $label])<a href="{{ url($path) }}" @class(['on' => request()->is($path, $path.'/*') || ($path === 'pengajuan' && request()->is('trx/keluar*'))])><i class="fa fa-{{ $icon }}"></i>{{ $label }}@if($path === 'pengajuan' && $wait)<span class="badge text-bg-warning ms-auto">{{ $wait }}</span>@endif</a>@endforeach
</aside><main class="flex-grow-1 p-3 p-lg-4">@yield('body')</main></div>
@else @yield('body') @endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>
<script>
@if(session('ok')) Swal.fire({icon:'success',title:@json(session('ok'))}); @endif
@if($errors->any()) Swal.fire({icon:'error',title:@json($errors->first())}); @endif
document.querySelectorAll('.confirm').forEach(f=>f.addEventListener('submit',e=>{e.preventDefault();Swal.fire({title:'Yakin?',icon:'warning',showCancelButton:true,confirmButtonText:'Ya',cancelButtonText:'Batal'}).then(r=>r.isConfirmed&&f.submit())}));
</script>@yield('js')</body></html>

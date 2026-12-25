<?php
require __DIR__.'/approval.php';
use App\Http\Controllers\{AppController as A, MasterController as M, TrxController as T};
use Illuminate\Support\Facades\Route;
Route::view('login', 'login')->middleware('guest')->name('login');
Route::post('login', [A::class, 'login']);
Route::middleware('auth')->group(function () {
    Route::post('logout', [A::class, 'logout']);
    Route::get('/', [A::class, 'dashboard']);
    Route::get('master/products', [M::class, 'index'])->defaults('type', 'products');
    Route::get('trx/{type}', [T::class, 'index'])->whereIn('type', ['masuk', 'keluar']);
    Route::post('trx/{type}', [T::class, 'store'])->whereIn('type', ['masuk', 'keluar']);
    Route::delete('trx/{type}/{id}', [T::class, 'cancel'])->whereIn('type', ['masuk', 'keluar'])->middleware('role:super_admin,admin');
    foreach (['categories', 'suppliers', 'products', 'users'] as $t) {
        $role = $t === 'users' ? 'role:super_admin' : 'role:super_admin,admin';
        if ($t !== 'products') Route::get("master/$t", [M::class, 'index'])->defaults('type', $t)->middleware($role);
        Route::get("master/$t/create", [M::class, 'form'])->defaults('type', $t)->middleware($role);
        Route::get("master/$t/{id}/edit", [M::class, 'form'])->defaults('type', $t)->middleware($role);
        Route::post("master/$t", [M::class, 'save'])->defaults('type', $t)->middleware($role);
        Route::put("master/$t/{id}", [M::class, 'save'])->defaults('type', $t)->middleware($role);
        Route::delete("master/$t/{id}", [M::class, 'destroy'])->defaults('type', $t)->middleware($role);
    }
});
Route::middleware('auth')->group(function () {
    $x = \App\Http\Controllers\ExtraController::class;
    Route::get('barang/{id}', [$x, 'show'])->whereNumber('id');
    Route::middleware('role:super_admin,admin')->group(function () use ($x) {
        Route::get('trx/{type}/{id}/edit', [$x, 'edit'])->whereIn('type', ['masuk', 'keluar']);
        Route::put('trx/{type}/{id}', [$x, 'update'])->whereIn('type', ['masuk', 'keluar']);
        Route::get('laporan/{type}', [$x, 'report'])->whereIn('type', ['stok', 'masuk', 'keluar']);
    });
    Route::match(['get', 'post'], 'pengaturan', [$x, 'setting'])->middleware('role:super_admin');
});

Route::get('analisis', [\App\Http\Controllers\AnalisisController::class, 'index'])->middleware(['auth', 'role:super_admin,admin']);

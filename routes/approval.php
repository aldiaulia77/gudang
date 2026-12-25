<?php
use App\Http\Controllers\ApprovalController as P;
use Illuminate\Support\Facades\Route;
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('pengajuan', [P::class, 'index']);
    Route::post('pengajuan', [P::class, 'store']);
    Route::post('pengajuan/{id}/{action}', [P::class, 'decide'])->whereIn('action', ['setujui', 'tolak'])->middleware('role:super_admin,admin');
});

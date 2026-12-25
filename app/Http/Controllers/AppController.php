<?php
namespace App\Http\Controllers;
use App\Models\{Category, Product, StockInDetail, StockOutDetail};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AppController {
    public function login(Request $r) {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        // Hanya login gagal yang dihitung: 5 kali gagal per email dan IP, tunggu 60 detik
        $key = 'login:'.strtolower($c['email']).'|'.$r->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, 5))
            return back()->withErrors('Terlalu banyak percobaan gagal. Coba lagi dalam '.\Illuminate\Support\Facades\RateLimiter::availableIn($key).' detik.');
        if (!Auth::attempt($c)) {
            \Illuminate\Support\Facades\RateLimiter::hit($key, 60);
            return back()->withErrors('Email atau password salah.');
        }
        \Illuminate\Support\Facades\RateLimiter::clear($key);
        $r->session()->regenerate();
        return redirect('/');
    }
    public function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect('login');
    }
    public function dashboard() {
        $sum = fn($model, $rel, $from = null, $to = null) => $model::whereIn($rel.'_id', \DB::table($rel.'s')->whereNull('cancelled_at')
            ->when($from, fn($q) => $q->whereBetween('date', [$from, $to]))->select('id'))->sum('qty');
        $chart = collect(range(5, 0))->map(function ($i) use ($sum) {
            $d = now()->startOfMonth()->subMonths($i);
            $a = $d->toDateString(); $b = $d->copy()->endOfMonth()->toDateString();
            return [$d->format('M Y'), $sum(StockInDetail::class, 'stock_in', $a, $b), $sum(StockOutDetail::class, 'stock_out', $a, $b)];
        });
        return view('dashboard', [
            'cards' => ['Total Barang' => Product::count(), 'Total Kategori' => Category::count(), 'Stok Tersedia' => Product::sum('stock'),
                'Barang Masuk' => $sum(StockInDetail::class, 'stock_in'), 'Barang Keluar' => $sum(StockOutDetail::class, 'stock_out')],
            'low' => Product::whereColumn('stock', '<=', 'min_stock')->get(), 'chart' => $chart,
            'recent' => StockInDetail::with('product')->latest()->take(5)->get()->each->setAttribute('jenis', 'Masuk')
                ->concat(StockOutDetail::with('product')->latest()->take(5)->get()->each->setAttribute('jenis', 'Keluar'))->sortByDesc('created_at')->take(5),
        ]);
    }
}

<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class AnalisisController {
    // Jumlah barang keluar pada rentang hari ke-$a sampai $b yang lalu
    private function keluar(int $id, int $a, int $b): int {
        return (int) DB::table('stock_out_details as d')->join('stock_outs as s', 's.id', '=', 'd.stock_out_id')
            ->whereNull('s.cancelled_at')->where('d.product_id', $id)
            ->whereBetween('s.date', [now()->subDays($a)->toDateString(), now()->subDays($b)->toDateString()])->sum('d.qty');
    }
    // FIFO: yang masuk dulu keluar dulu, jadi sisa stok berasal dari batch TERBARU
    private function fifo(Product $p): array {
        $sisa = $p->stock; $lapis = [];
        $masuk = DB::table('stock_in_details as d')->join('stock_ins as s', 's.id', '=', 'd.stock_in_id')
            ->whereNull('s.cancelled_at')->where('d.product_id', $p->id)
            ->orderByDesc('s.date')->orderByDesc('s.id')->get(['s.number', 's.date', 'd.qty']);
        foreach ($masuk as $m) {
            if ($sisa <= 0) break;
            $ambil = min($sisa, $m->qty); $sisa -= $ambil;
            $lapis[] = "$m->date: $ambil ($m->number)";
        }
        return array_reverse($lapis);
    }
    public function index(Request $r) {
        $lead = (int) $r->input('lead', 7);
        if ($lead < 1 || $lead > 90) $lead = 7; // nilai tidak valid memakai bawaan 7 hari
        $rows = Product::orderBy('name')->get()->map(function ($p) use ($lead) {
            $harian = $this->keluar($p->id, 29, 0) / 30;
            $rop = (int) ceil($harian * $lead + $p->min_stock);          // Reorder Point
            $ma = ($this->keluar($p->id, 29, 0) + $this->keluar($p->id, 59, 30) + $this->keluar($p->id, 89, 60)) / 3; // Moving Average
            return ['p' => $p, 'harian' => $harian, 'rop' => $rop, 'ma' => $ma, 'fifo' => $this->fifo($p)];
        });
        return view('analisis', compact('rows', 'lead'));
    }
}

<?php
namespace App\Http\Controllers;
use App\Models\{Product, StockIn, StockOut, Supplier};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException as V;
class TrxController {
    public function index(string $type) {
        if ($type === 'keluar' && auth()->user()->role === 'petugas') return redirect('pengajuan');
        $model = $type === 'masuk' ? StockIn::class : StockOut::class;
        return view('trx', ['type' => $type, 'rows' => $model::with('details.product', 'user')->latest('id')->paginate(10),
            'products' => Product::orderBy('name')->get(), 'suppliers' => Supplier::orderBy('name')->get(), 'token' => (string) str()->uuid()]);
    }
    public function store(Request $r, string $type) {
        abort_if($type === 'keluar' && $r->user()->role === 'petugas', 403);
        $in = $type === 'masuk'; $model = $in ? StockIn::class : StockOut::class;
        $d = $r->validate(['token' => 'required|uuid', 'date' => 'required|date|before_or_equal:today', 'product_id' => 'required|exists:products,id', 'qty' => 'required|integer|min:1|max:1000000', 'note' => 'nullable|max:500']
            + ($in ? ['supplier_id' => 'required|exists:suppliers,id'] : ['receiver' => 'required|max:100', 'purpose' => 'required|max:200']));
        if ($model::where('token', $d['token'])->exists()) return back()->withErrors('Transaksi ini sudah tersimpan.');
        DB::transaction(function () use ($d, $r, $in, $model) {
            $p = Product::lockForUpdate()->findOrFail($d['product_id']);
            if (!$in && $p->stock < $d['qty']) throw V::withMessages(['qty' => "Stok tidak cukup. Tersedia: $p->stock"]);
            $t = $model::create(collect($d)->except('product_id', 'qty')->all() + ['user_id' => $r->user()->id]);
            $t->update(['number' => sprintf('%s-%s-%05d', $in ? 'BM' : 'BK', now()->format('Ymd'), $t->id)]);
            $t->details()->create(['product_id' => $p->id, 'qty' => $d['qty']]);
            $in ? $p->increment('stock', $d['qty']) : $p->decrement('stock', $d['qty']);
        });
        return back()->with('ok', 'Transaksi disimpan.');
    }
    public function cancel(string $type, int $id) {
        $in = $type === 'masuk'; $model = $in ? StockIn::class : StockOut::class;
        DB::transaction(function () use ($in, $model, $id) {
            $t = $model::lockForUpdate()->findOrFail($id);
            if ($t->cancelled_at) return;
            foreach ($t->details as $x) {
                $p = Product::lockForUpdate()->findOrFail($x->product_id);
                if ($in && $p->stock < $x->qty) throw V::withMessages(['qty' => 'Gagal batal: stok akan minus.']);
                $in ? $p->decrement('stock', $x->qty) : $p->increment('stock', $x->qty);
            }
            $t->update(['cancelled_at' => now()]);
        });
        return back()->with('ok', 'Transaksi diproses.');
    }
}

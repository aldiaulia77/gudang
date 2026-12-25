<?php
namespace App\Http\Controllers;
use App\Models\{Product, StockOut};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ApprovalController {
    public function index(Request $r) {
        $rows = DB::table('stock_requests as s')->join('products as p', 'p.id', '=', 's.product_id')->join('users as u', 'u.id', '=', 's.user_id')
            ->when($r->user()->role === 'petugas', fn($q) => $q->where('s.user_id', $r->user()->id))
            ->select('s.*', 'p.name as product', 'u.name as user')->orderByDesc('s.id')->paginate(10);
        return view('pengajuan', ['rows' => $rows, 'products' => Product::orderBy('name')->get(), 'token' => (string) str()->uuid()]);
    }
    public function store(Request $r) {
        $d = $r->validate(['token' => 'required|uuid', 'date' => 'required|date|before_or_equal:today', 'product_id' => 'required|exists:products,id', 'qty' => 'required|integer|min:1|max:1000000', 'receiver' => 'required|max:100', 'purpose' => 'required|max:200', 'note' => 'nullable|max:500']);
        DB::table('stock_requests')->insertOrIgnore($d + ['user_id' => $r->user()->id, 'created_at' => now(), 'updated_at' => now()]);
        return back()->with('ok', 'Pengajuan dikirim.');
    }
    public function decide(Request $r, int $id, string $action) {
        $msg = DB::transaction(function () use ($r, $id, $action) {
            $s = DB::table('stock_requests')->where('id', $id)->lockForUpdate()->first();
            if (!$s || $s->status !== 'pending') return 'Pengajuan sudah diproses.';
            if ($action === 'setujui') {
                $p = Product::lockForUpdate()->findOrFail($s->product_id);
                if ($p->stock < $s->qty) return "Stok tidak cukup. Tersedia: $p->stock";
                $t = StockOut::create(['token' => $s->token, 'date' => $s->date, 'receiver' => $s->receiver, 'purpose' => $s->purpose, 'note' => $s->note, 'user_id' => $s->user_id]);
                $t->update(['number' => sprintf('BK-%s-%05d', now()->format('Ymd'), $t->id)]);
                $t->details()->create(['product_id' => $p->id, 'qty' => $s->qty]);
                $p->decrement('stock', $s->qty);
            }
            DB::table('stock_requests')->where('id', $id)->update(['status' => $action === 'setujui' ? 'disetujui' : 'ditolak', 'decided_by' => $r->user()->id, 'updated_at' => now()]);
        });
        return $msg ? back()->withErrors($msg) : back()->with('ok', 'Pengajuan diproses.');
    }
}

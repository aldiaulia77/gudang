<?php
namespace App\Http\Controllers;
use App\Models\{Category, Product, StockIn, StockOut, StockInDetail, StockOutDetail, Supplier};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException as V;
class ExtraController {
    public function show(int $id) {
        return view('detail', ['p' => Product::findOrFail($id),
            'in' => StockInDetail::where('product_id', $id)->latest()->take(20)->get(),
            'out' => StockOutDetail::where('product_id', $id)->latest()->take(20)->get()]);
    }
    public function edit(string $type, int $id) {
        $model = $type === 'masuk' ? StockIn::class : StockOut::class;
        $t = $model::with('details')->findOrFail($id);
        abort_if($t->cancelled_at, 404);
        return view('trx-edit', ['type' => $type, 't' => $t, 'd' => $t->details->first(), 'products' => Product::orderBy('name')->get(), 'suppliers' => Supplier::orderBy('name')->get()]);
    }
    public function update(Request $r, string $type, int $id) {
        $in = $type === 'masuk'; $model = $in ? StockIn::class : StockOut::class;
        $d = $r->validate(['date' => 'required|date|before_or_equal:today', 'product_id' => 'required|exists:products,id', 'qty' => 'required|integer|min:1|max:1000000', 'note' => 'nullable|max:500']
            + ($in ? ['supplier_id' => 'required|exists:suppliers,id'] : ['receiver' => 'required|max:100', 'purpose' => 'required|max:200']));
        DB::transaction(function () use ($d, $in, $model, $id) {
            $t = $model::lockForUpdate()->findOrFail($id);
            abort_if($t->cancelled_at, 404);
            $x = $t->details()->firstOrFail();
            $sign = $in ? 1 : -1;
            $delta = [$x->product_id => -$sign * $x->qty];
            $delta[$d['product_id']] = ($delta[$d['product_id']] ?? 0) + $sign * $d['qty'];
            ksort($delta);
            foreach ($delta as $pid => $n) {
                $p = Product::lockForUpdate()->findOrFail($pid);
                if ($p->stock + $n < 0) throw V::withMessages(['qty' => "Stok $p->name akan minus."]);
                $p->update(['stock' => $p->stock + $n]);
            }
            $x->update(['product_id' => $d['product_id'], 'qty' => $d['qty']]);
            $t->update(collect($d)->except('product_id', 'qty')->all());
        });
        return redirect("trx/$type")->with('ok', 'Transaksi diperbarui.');
    }
    public function report(Request $r, string $type) {
        $r->validate(['from' => 'nullable|date', 'to' => 'nullable|date|after_or_equal:from']);
        if ($type === 'stok') {
            $head = ['Kode', 'Nama', 'Kategori', 'Stok', 'Minimum', 'Satuan'];
            $cat = Category::pluck('name', 'id');
            $rows = Product::when($r->category_id, fn($q, $v) => $q->where('category_id', $v))->when($r->product_id, fn($q, $v) => $q->where('id', $v))
                ->get()->map(fn($p) => [$p->code, $p->name, $cat[$p->category_id], $p->stock, $p->min_stock, $p->unit]);
        } else {
            $model = $type === 'masuk' ? StockIn::class : StockOut::class;
            $head = ['Nomor', 'Tanggal', 'Barang', 'Jumlah', 'Petugas'];
            $rows = $model::with('details.product', 'user')->whereNull('cancelled_at')
                ->when($r->from, fn($q, $v) => $q->where('date', '>=', $v))->when($r->to, fn($q, $v) => $q->where('date', '<=', $v))
                ->orderBy('date')->get()->flatMap(fn($t) => $t->details
                    ->filter(fn($x) => (!$r->product_id || $x->product_id == $r->product_id) && (!$r->category_id || $x->product->category_id == $r->category_id))
                    ->map(fn($x) => [$t->number, $t->date, $x->product->name, $x->qty, $t->user->name]));
        }
        $data = ['title' => 'Laporan '.ucfirst($type), 'head' => $head, 'rows' => $rows->values()->all(), 'set' => self::settings()];
        if ($r->format === 'pdf') return \Barryvdh\DomPDF\Facade\Pdf::loadView('print', $data)->download("laporan-$type.pdf");
        if ($r->format === 'xlsx') return \Maatwebsite\Excel\Facades\Excel::download(new class($head, $data['rows']) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithStrictNullComparison {
            public function __construct(private array $h, private array $r) {}
            public function array(): array {
                $safe = fn($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v;
                return [$this->h, ...array_map(fn($row) => array_map($safe, $row), $this->r)];
            }
        }, "laporan-$type.xlsx");
        if ($r->format === 'print') return view('print', $data + ['auto' => true]);
        return view('report', $data + ['type' => $type, 'products' => Product::pluck('name', 'id'), 'cats' => Category::pluck('name', 'id')]);
    }
    public static function settings(): array {
        $p = storage_path('app/settings.json');
        return is_file($p) ? json_decode(file_get_contents($p), true) : ['company' => 'GUDANG', 'address' => ''];
    }
    public function setting(Request $r) {
        if ($r->isMethod('post')) {
            file_put_contents(storage_path('app/settings.json'), json_encode($r->validate(['company' => 'required|max:100', 'address' => 'nullable|max:200'])));
            return back()->with('ok', 'Pengaturan disimpan.');
        }
        return view('setting', ['s' => self::settings()]);
    }
}

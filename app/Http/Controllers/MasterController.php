<?php
namespace App\Http\Controllers;
use App\Models\{Category, Supplier, Product, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class MasterController {
    // [model, judul, prefix kode, kolom => [label, input, aturan]]
    private function cfg(string $type, $id = null): array {
        return match ($type) {
            'categories' => [Category::class, 'Kategori', 'KTG', ['name' => ['Nama', 'text', 'required|max:100'], 'description' => ['Keterangan', 'text', 'nullable|max:500']]],
            'suppliers' => [Supplier::class, 'Supplier', 'SUP', ['name' => ['Nama', 'text', 'required|max:100'], 'address' => ['Alamat', 'text', 'nullable|max:500'], 'phone' => ['Telepon', 'text', 'nullable|max:20'], 'email' => ['Email', 'email', 'nullable|email']]],
            'products' => [Product::class, 'Barang', 'BRG', ['name' => ['Nama', 'text', 'required|max:150'], 'category_id' => ['Kategori', Category::pluck('name', 'id'), 'required|exists:categories,id'], 'unit' => ['Satuan', 'text', 'required|max:20'], 'min_stock' => ['Stok minimum', 'number', 'required|integer|min:0'], 'buy_price' => ['Harga beli', 'number', 'required|numeric|min:0'], 'location' => ['Lokasi', 'text', 'nullable|max:100'], 'photo' => ['Foto', 'file', 'nullable|image|max:2048']]],
            'users' => [User::class, 'Pengguna', null, ['name' => ['Nama', 'text', 'required|max:100'], 'email' => ['Email', 'email', ['required', 'email', Rule::unique('users')->ignore($id)]], 'role' => ['Role', collect(['super_admin' => 'Super Admin', 'admin' => 'Admin', 'petugas' => 'Petugas']), 'required|in:super_admin,admin,petugas'], 'password' => ['Password', 'password', ($id ? 'nullable' : 'required').'|min:8']]],
        };
    }
    public function index(Request $r) {
        $type = $r->route('type'); [$model, $title, , $fields] = $this->cfg($type);
        $rows = $model::when($r->q, fn($q, $s) => $q->where('name', 'like', "%$s%"))
            ->when($type === 'products' && $r->category_id, fn($q) => $q->where('category_id', $r->category_id))
            ->latest('id')->paginate(10)->withQueryString();
        return view('index', compact('type', 'title', 'fields', 'rows'));
    }
    public function form(Request $r) {
        $type = $r->route('type'); $id = $r->route('id'); [$model, $title, , $fields] = $this->cfg($type, $id);
        $row = $id ? $model::findOrFail($id) : new $model;
        return view('form', compact('type', 'title', 'fields', 'row'));
    }
    public function save(Request $r) {
        $type = $r->route('type'); $id = $r->route('id'); [$model, , $prefix, $fields] = $this->cfg($type, $id);
        $row = $id ? $model::findOrFail($id) : new $model;
        $data = $r->validate(array_map(fn($x) => $x[2], $fields));
        if ($type === 'users' && $row->id === $r->user()->id && $data['role'] !== 'super_admin') return back()->withErrors('Tidak bisa menurunkan role akun sendiri.');
        if (empty($data['password'])) unset($data['password']);
        if ($r->hasFile('photo')) $data['photo'] = $r->file('photo')->store('products', 'public'); else unset($data['photo']);
        $row->fill($data)->save();
        if ($prefix && !$row->code) $row->update(['code' => sprintf('%s-%04d', $prefix, $row->id)]);
        return redirect("master/$type")->with('ok', 'Data disimpan.');
    }
    public function destroy(Request $r) {
        $type = $r->route('type'); [$model] = $this->cfg($type);
        $row = $model::findOrFail($r->route('id'));
        if ($type === 'users' && $row->id === $r->user()->id) return back()->withErrors('Tidak bisa menghapus akun sendiri.');
        try { $row->delete(); } catch (\Illuminate\Database\QueryException) { return back()->withErrors('Data sudah dipakai, tidak bisa dihapus.'); }
        return back()->with('ok', 'Data dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Http\Requests\StockInRequest;
use App\Http\Requests\StockOutRequest;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $items = InventoryItem::withCount('transactions')
            ->orderBy('saldo_stok')
            ->paginate(10);

        return view('inventory.index', compact('items'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        InventoryItem::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', __('Item stok disimpan'));
    }

    public function edit(InventoryItem $inventoryItem)
    {
        return view('inventory.edit', ['inventoryItem' => $inventoryItem]);
    }

    public function update(Request $request, InventoryItem $inventoryItem)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        $inventoryItem->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', __('Item stok diperbarui'));
    }

    public function stockIn(StockInRequest $request)
    {
        $item = InventoryItem::findOrFail($request->inventory_item_id);

        InventoryTransaction::create([
            'inventory_item_id' => $item->id,
            'tipe' => 'masuk',
            'jumlah' => $request->jumlah,
            'harga_beli' => $request->harga_beli,
            'supplier' => $request->supplier,
            'tanggal' => $request->tanggal,
            'dicatat_oleh' => auth()->id(),
        ]);

        $item->increment('saldo_stok', $request->jumlah);

        return back()->with('success', __('Stok masuk berhasil dicatat'));
    }

    public function stockOut(StockOutRequest $request)
    {
        $item = InventoryItem::findOrFail($request->inventory_item_id);

        if ($item->saldo_stok < $request->jumlah) {
            return back()->withErrors(['jumlah' => __('Stok tidak mencukupi')]);
        }

        InventoryTransaction::create([
            'inventory_item_id' => $item->id,
            'tipe' => 'keluar',
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'dicatat_oleh' => auth()->id(),
        ]);

        $item->decrement('saldo_stok', $request->jumlah);

        return back()->with('success', __('Stok keluar berhasil dicatat'));
    }
}

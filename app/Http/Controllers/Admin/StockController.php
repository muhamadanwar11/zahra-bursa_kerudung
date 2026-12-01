<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductVariant::with(['product.category'])
            ->where('is_active', true);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('color_name', 'like', "%{$search}%")
                    ->orWhere('sku_variant', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->boolean('low_stock')) {
            $query->where('stock', '<=', 5);
        }

        $variants = $query->orderBy('stock', 'asc')->paginate(15)->withQueryString();

        $movements = StockMovement::with(['variant.product', 'user'])
            ->latest()
            ->take(15)
            ->get();

        return view('admin.stock.index', compact('variants', 'movements'));
    }

    public function adjust(Request $request, ProductVariant $variant)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:add,set'],
            'quantity' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($variant, $validated) {
            $locked = ProductVariant::whereKey($variant->id)->lockForUpdate()->firstOrFail();
            $before = $locked->stock;
            $qty = (int) $validated['quantity'];

            if ($validated['action'] === 'add') {
                $after = $before + $qty;
                $change = $qty;
                $type = 'in';
            } else {
                $after = $qty;
                $change = $after - $before;
                $type = 'adjustment';
            }

            $locked->update(['stock' => $after]);

            StockMovement::create([
                'product_variant_id' => $locked->id,
                'user_id' => Auth::id(),
                'type' => $type,
                'quantity' => $change,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference' => 'MANUAL-' . now()->format('YmdHis'),
                'notes' => $validated['notes'] ?: 'Penyesuaian stok oleh Admin',
            ]);
        });

        return back()->with('success', "Stok {$variant->product->name} ({$variant->color_name}) berhasil diperbarui.");
    }
}


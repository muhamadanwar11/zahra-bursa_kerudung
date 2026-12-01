<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private array $defaultImages = [
        'images/products/pashmina-ceruty.svg' => 'Ilustrasi Pashmina Ceruty',
        'images/products/segi-empat-voal.svg' => 'Ilustrasi Segi Empat Voal',
        'images/products/khimar-syari.svg' => 'Ilustrasi Khimar & Bergo Syar\'i',
        'images/products/gamis-syari.svg' => 'Ilustrasi Gamis & Busana Muslimah',
        'images/products/mukena-silk.svg' => 'Ilustrasi Mukena & Perlengkapan Ibadah',
        'images/products/inner-hijab.svg' => 'Ilustrasi Inner & Aksesoris Hijab',
    ];

    public function index(Request $request)
    {
        $query = Product::with(['category', 'variants'])->latest();

        if ($search = trim((string) $request->input('q'))) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%");
        }

        $products = $query->paginate(12)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $defaultImages = $this->defaultImages;

        return view('admin.products.create', compact('categories', 'defaultImages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'sku' => ['nullable', 'string', 'max:60', 'unique:products,sku'],
            'material' => ['nullable', 'string', 'max:120'],
            'size' => ['nullable', 'string', 'max:80'],
            'price' => ['required', 'integer', 'min:1000'],
            'description' => ['nullable', 'string'],
            'image_preset' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.color_name' => ['required', 'string', 'max:80'],
            'variants.*.color_hex' => ['required', 'string', 'max:16'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $slug = Str::slug($validated['name']);
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-' . Str::lower(Str::random(4));
            }

            $sku = ! empty($validated['sku']) ? $validated['sku'] : 'ZBK-' . strtoupper(Str::random(6));
            $imagePath = $this->resolveImagePath($request, $validated['image_preset'] ?? null);

            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'sku' => $sku,
                'material' => $validated['material'] ?? null,
                'size' => $validated['size'] ?? null,
                'price' => $validated['price'],
                'description' => $validated['description'] ?? null,
                'image_path' => $imagePath,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active', true),
            ]);

            foreach ($validated['variants'] as $idx => $variantData) {
                $variant = ProductVariant::create([
                    'product_id' => $product->id,
                    'color_name' => $variantData['color_name'],
                    'color_hex' => $variantData['color_hex'],
                    'sku_variant' => $sku . '-V' . ($idx + 1) . '-' . strtoupper(Str::random(3)),
                    'stock' => (int) $variantData['stock'],
                    'is_active' => true,
                ]);

                if ((int) $variantData['stock'] > 0) {
                    StockMovement::create([
                        'product_variant_id' => $variant->id,
                        'user_id' => Auth::id(),
                        'type' => 'in',
                        'quantity' => (int) $variantData['stock'],
                        'stock_before' => 0,
                        'stock_after' => (int) $variantData['stock'],
                        'reference' => 'INIT-' . $sku,
                        'notes' => 'Stok awal saat tambah produk',
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk & varian warna berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $product->load('variants');
        $categories = Category::orderBy('name')->get();
        $defaultImages = $this->defaultImages;

        return view('admin.products.edit', compact('product', 'categories', 'defaultImages'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'sku' => ['required', 'string', 'max:60', 'unique:products,sku,' . $product->id],
            'material' => ['nullable', 'string', 'max:120'],
            'size' => ['nullable', 'string', 'max:80'],
            'price' => ['required', 'integer', 'min:1000'],
            'description' => ['nullable', 'string'],
            'image_preset' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.color_name' => ['required', 'string', 'max:80'],
            'variants.*.color_hex' => ['required', 'string', 'max:16'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $product, $validated) {
            $imagePath = $product->image_path;
            if ($request->hasFile('image')) {
                $imagePath = $this->resolveImagePath($request, null);
            } elseif (! empty($validated['image_preset'])) {
                $imagePath = $validated['image_preset'];
            }

            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'sku' => $validated['sku'],
                'material' => $validated['material'] ?? null,
                'size' => $validated['size'] ?? null,
                'price' => $validated['price'],
                'description' => $validated['description'] ?? null,
                'image_path' => $imagePath,
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active'),
            ]);

            $keptIds = [];
            foreach ($validated['variants'] as $idx => $variantData) {
                $newStock = (int) $variantData['stock'];

                if (! empty($variantData['id'])) {
                    $variant = ProductVariant::where('product_id', $product->id)
                        ->find($variantData['id']);

                    if ($variant) {
                        $before = $variant->stock;
                        $variant->update([
                            'color_name' => $variantData['color_name'],
                            'color_hex' => $variantData['color_hex'],
                            'stock' => $newStock,
                            'is_active' => true,
                        ]);

                        if ($before !== $newStock) {
                            StockMovement::create([
                                'product_variant_id' => $variant->id,
                                'user_id' => Auth::id(),
                                'type' => 'adjustment',
                                'quantity' => $newStock - $before,
                                'stock_before' => $before,
                                'stock_after' => $newStock,
                                'reference' => 'EDIT-' . $product->sku,
                                'notes' => 'Penyesuaian stok melalui edit produk',
                            ]);
                        }

                        $keptIds[] = $variant->id;
                        continue;
                    }
                }

                $created = ProductVariant::create([
                    'product_id' => $product->id,
                    'color_name' => $variantData['color_name'],
                    'color_hex' => $variantData['color_hex'],
                    'sku_variant' => $product->sku . '-V' . ($idx + 1) . '-' . strtoupper(Str::random(3)),
                    'stock' => $newStock,
                    'is_active' => true,
                ]);

                if ($newStock > 0) {
                    StockMovement::create([
                        'product_variant_id' => $created->id,
                        'user_id' => Auth::id(),
                        'type' => 'in',
                        'quantity' => $newStock,
                        'stock_before' => 0,
                        'stock_after' => $newStock,
                        'reference' => 'ADD-' . $product->sku,
                        'notes' => 'Varian warna baru ditambahkan',
                    ]);
                }

                $keptIds[] = $created->id;
            }

            ProductVariant::where('product_id', $product->id)
                ->whereNotIn('id', $keptIds)
                ->update(['is_active' => false]);
        });

        return redirect()->route('admin.products.index')
            ->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function resolveImagePath(Request $request, ?string $preset): string
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');

            return 'storage/' . $path;
        }

        if ($preset && array_key_exists($preset, $this->defaultImages)) {
            return $preset;
        }

        return 'images/products/pashmina-ceruty.svg';
    }
}

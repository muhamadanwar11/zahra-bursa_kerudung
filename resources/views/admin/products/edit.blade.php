@extends('layouts.admin')

@section('title', 'Edit Produk — Admin Zahra Bursa Kerudung')
@section('header', 'Edit Produk: ' . $product->name)

@section('content')
<div class="max-w-4xl bg-white rounded-3xl border border-[#E5E5E5] p-6 sm:p-8">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Kategori</label>
                <select name="category_id" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm bg-white">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" min="1000" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#404040] mb-1">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Ukuran</label>
                <input type="text" name="size" value="{{ old('size', $product->size) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Bahan</label>
                <input type="text" name="material" value="{{ old('material', $product->material) }}" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Ilustrasi Bawaan</label>
                <select name="image_preset" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm bg-white">
                    @foreach($defaultImages as $path => $label)
                        <option value="{{ $path }}" @selected($product->image_path === $path)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Ganti Foto Produk (Opsional)</label>
            <input type="file" name="image" accept="image/*" class="text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-[#404040] mb-1">Deskripsi Produk</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex gap-6 text-sm">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded text-[#1C1917]">
                <span>Tampilkan sebagai Produk Unggulan</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="rounded text-[#1C1917]">
                <span>Aktif dijual</span>
            </label>
        </div>

        {{-- Dynamic Color Variants --}}
        <div class="pt-4 border-t border-[#E5E5E5] space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-display font-bold text-lg text-[#1C1917]">Varian Warna &amp; Stok</h2>
                <button type="button" id="add-variant-btn" class="px-3 py-1.5 rounded-lg bg-[#F4EDE4] text-[#1C1917] text-xs font-bold cursor-pointer">
                    + Tambah Warna
                </button>
            </div>

            <div id="variants-container" class="space-y-2.5">
                @foreach($product->variants->where('is_active', true)->values() as $idx => $variant)
                    <div class="variant-row grid grid-cols-12 gap-2 items-center">
                        <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $variant->id }}">
                        <div class="col-span-5">
                            <input type="text" name="variants[{{ $idx }}][color_name]" value="{{ $variant->color_name }}" required class="w-full rounded-xl border border-[#D4D4D4] px-3 py-2 text-sm">
                        </div>
                        <div class="col-span-2">
                            <input type="color" name="variants[{{ $idx }}][color_hex]" value="{{ $variant->color_hex }}" class="w-full h-9 rounded-lg border border-[#D4D4D4] p-1">
                        </div>
                        <div class="col-span-3">
                            <input type="number" name="variants[{{ $idx }}][stock]" value="{{ $variant->stock }}" min="0" required class="w-full rounded-xl border border-[#D4D4D4] px-3 py-2 text-sm">
                        </div>
                        <div class="col-span-2 text-right">
                            <button type="button" class="remove-variant text-xs text-red-600 font-semibold cursor-pointer">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-3 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white font-bold text-sm cursor-pointer">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-5 py-3 rounded-xl border border-[#D4D4D4] text-sm font-semibold text-[#5C6460]">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    let variantIdx = {{ $product->variants->where('is_active', true)->count() + 1 }};
    document.getElementById('add-variant-btn').addEventListener('click', () => {
        const container = document.getElementById('variants-container');
        const row = document.createElement('div');
        row.className = 'variant-row grid grid-cols-12 gap-2 items-center';
        row.innerHTML = `
            <div class="col-span-5">
                <input type="text" name="variants[${variantIdx}][color_name]" placeholder="Nama Warna" required class="w-full rounded-xl border border-[#D4D4D4] px-3 py-2 text-sm">
            </div>
            <div class="col-span-2">
                <input type="color" name="variants[${variantIdx}][color_hex]" value="#1C1917" class="w-full h-9 rounded-lg border border-[#D4D4D4] p-1">
            </div>
            <div class="col-span-3">
                <input type="number" name="variants[${variantIdx}][stock]" value="10" min="0" required class="w-full rounded-xl border border-[#D4D4D4] px-3 py-2 text-sm">
            </div>
            <div class="col-span-2 text-right">
                <button type="button" class="remove-variant text-xs text-red-600 font-semibold cursor-pointer">Hapus</button>
            </div>
        `;
        container.appendChild(row);
        variantIdx++;
    });

    document.getElementById('variants-container').addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-variant')) {
            const rows = document.querySelectorAll('.variant-row');
            if (rows.length > 1) {
                e.target.closest('.variant-row').remove();
            }
        }
    });
</script>
@endsection


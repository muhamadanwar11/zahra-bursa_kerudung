@extends('layouts.admin')

@section('title', 'Produk & Varian Warna — Admin Zahra Bursa Kerudung')
@section('header', 'Manajemen Produk & Varian Warna')

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk / SKU..." class="rounded-xl border border-[#D4D4D4] bg-white px-3.5 py-2 text-sm w-64">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4EDE4] text-[#1C1917] text-sm font-semibold cursor-pointer">Cari</button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold shadow-sm transition">
            + Tambah Produk Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E5E5E5] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6B7280]">
                <tr>
                    <th class="px-4 py-3 text-left">Produk</th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-right">Harga</th>
                    <th class="px-4 py-3 text-left">Varian Warna &amp; Stok</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1EAE0]">
                @foreach($products as $product)
                    <tr class="hover:bg-[#FAF8F5]/50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-11 h-12 rounded-lg object-cover bg-[#F4EDE4]">
                                <div>
                                    <p class="font-semibold text-[#1C1917]">{{ $product->name }}</p>
                                    <p class="text-xs text-[#6B7280]">SKU: {{ $product->sku }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $product->category?->name }}</td>
                        <td class="px-4 py-3 text-right font-bold">{{ $product->formatted_price }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($product->variants->where('is_active', true) as $variant)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] border border-[#E5E5E5] bg-white">
                                        <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $variant->color_hex }}"></span>
                                        {{ $variant->color_name }}: <strong>{{ $variant->stock }}</strong>
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-[#1C1917] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $products->links() }}
</div>
@endsection


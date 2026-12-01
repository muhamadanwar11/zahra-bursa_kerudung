@extends('layouts.admin')

@section('title', 'Manajemen Stok — Admin Zahra Bursa Kerudung')
@section('header', 'Manajemen Stok Real-Time')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.stock.index') }}" class="flex flex-wrap gap-2 items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk, warna, atau SKU..." class="rounded-xl border border-[#D8CEC0] bg-white px-3.5 py-2 text-sm w-64">
            <label class="flex items-center gap-2 text-xs font-semibold px-3 py-2 rounded-xl bg-white border border-[#D8CEC0] cursor-pointer">
                <input type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock'))>
                <span>Hanya Stok Menipis (&le; 5)</span>
            </label>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1B4332] text-white text-sm font-semibold cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#E6DDD0] overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-[#6B7280]">
                <tr>
                    <th class="px-4 py-3 text-left">Produk</th>
                    <th class="px-4 py-3 text-left">Varian Warna</th>
                    <th class="px-4 py-3 text-center">Stok Saat Ini</th>
                    <th class="px-4 py-3 text-left">Sesuaikan / Tambah Stok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1EAE0]">
                @foreach($variants as $variant)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[#1B4332]">{{ $variant->product->name }}</p>
                            <p class="text-xs text-[#6B7280]">{{ $variant->sku_variant }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-2">
                                <span class="w-4 h-4 rounded-full border border-black/15" style="background-color: {{ $variant->color_hex }}"></span>
                                {{ $variant->color_name }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $variant->stock === 0 ? 'bg-red-100 text-red-700' : ($variant->stock <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $variant->stock }} pcs
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.stock.adjust', $variant) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                <select name="action" class="rounded-lg border border-[#D8CEC0] px-2 py-1.5 text-xs bg-white">
                                    <option value="add">+ Tambah</option>
                                    <option value="set">= Set Total</option>
                                </select>
                                <input type="number" name="quantity" value="10" min="0" required class="w-20 rounded-lg border border-[#D8CEC0] px-2.5 py-1.5 text-xs">
                                <input type="text" name="notes" placeholder="Catatan restock" class="w-40 rounded-lg border border-[#D8CEC0] px-2.5 py-1.5 text-xs">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#1B4332] text-white text-xs font-semibold cursor-pointer">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $variants->links() }}

    {{-- Stock Movement Audit Log --}}
    <div class="bg-white rounded-2xl border border-[#E6DDD0] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#EAE2D6]">
            <h2 class="font-display font-bold text-lg text-[#1B4332]">Riwayat Pergerakan Stok Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-[#FAF7F2] uppercase text-[#6B7280]">
                    <tr>
                        <th class="px-4 py-2.5 text-left">Waktu</th>
                        <th class="px-4 py-2.5 text-left">Produk &amp; Warna</th>
                        <th class="px-4 py-2.5 text-left">Tipe</th>
                        <th class="px-4 py-2.5 text-center">Perubahan</th>
                        <th class="px-4 py-2.5 text-center">Stok Akhir</th>
                        <th class="px-4 py-2.5 text-left">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1EAE0]">
                    @foreach($movements as $move)
                        <tr>
                            <td class="px-4 py-2.5 text-[#6B7280]">{{ $move->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-2.5 font-semibold">{{ $move->variant?->product?->name }} ({{ $move->variant?->color_name }})</td>
                            <td class="px-4 py-2.5 uppercase font-bold">{{ $move->type }}</td>
                            <td class="px-4 py-2.5 text-center font-bold {{ $move->quantity >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                {{ $move->quantity >= 0 ? '+' . $move->quantity : $move->quantity }}
                            </td>
                            <td class="px-4 py-2.5 text-center font-semibold">{{ $move->stock_after }}</td>
                            <td class="px-4 py-2.5 text-[#5C6460]">{{ $move->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


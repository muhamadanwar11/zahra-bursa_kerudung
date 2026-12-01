@extends('layouts.admin')

@section('title', 'Kategori Produk — Admin Zahra Bursa Kerudung')
@section('header', 'Manajemen Kategori Produk')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white rounded-2xl border border-[#E6DDD0] p-5 h-fit">
        <h2 class="font-display font-bold text-lg text-[#1B4332] mb-4">Tambah Kategori Baru</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-[#34403A] mb-1">Nama Kategori</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-[#D8CEC0] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-[#34403A] mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-[#D8CEC0] px-3 py-2 text-sm"></textarea>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" checked class="rounded text-[#1B4332]">
                <span>Aktif ditampilkan</span>
            </label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#1B4332] text-white text-sm font-bold cursor-pointer">
                + Simpan Kategori
            </button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border border-[#E6DDD0] overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#FAF7F2] text-xs uppercase text-[#6B7280]">
                <tr>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-center">Jumlah Produk</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1EAE0]">
                @foreach($categories as $category)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[#1B4332]">{{ $category->name }}</p>
                            <p class="text-xs text-[#6B7280]">{{ Str::limit($category->description, 70) }}</p>
                        </td>
                        <td class="px-4 py-3 text-center font-semibold">{{ $category->products_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')" class="inline">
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
</div>
@endsection


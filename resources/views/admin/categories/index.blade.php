@extends('layouts.admin')

@section('title', 'Kategori Produk — Admin Zahra Bursa Kerudung')
@section('header', 'Manajemen Kategori Produk')

@section('content')
@php
    $showCreateForm = $errors->any();
@endphp

<div class="space-y-5">
    {{-- Ringkasan kategori --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Total Kategori</p>
            <p class="text-2xl font-bold text-[#1C1917] mt-1">{{ $totalCategories }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Kategori Aktif</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $activeCategories }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#E5E5E5] p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7280]">Kategori Nonaktif</p>
            <p class="text-2xl font-bold text-[#6B7280] mt-1">{{ max(0, $totalCategories - $activeCategories) }}</p>
        </div>
    </div>

    {{-- Toolbar: pencarian + tambah --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-wrap items-center gap-2">
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.04 6.04a7.5 7.5 0 0 0 10.61 10.61Z" />
                    </svg>
                </span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, slug, atau deskripsi..."
                       class="rounded-xl border border-[#D4D4D4] bg-white pl-9 pr-3.5 py-2 text-sm w-64 focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
            </div>
            <select name="status" class="rounded-xl border border-[#D4D4D4] bg-white px-3 py-2 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4EDE4] text-[#1C1917] text-sm font-semibold hover:bg-[#E7DDD2] transition cursor-pointer">Cari</button>
            @if(request('q') || request('status'))
                <a href="{{ route('admin.categories.index') }}" class="px-3 py-2 text-sm font-medium text-[#6B7280] hover:text-[#1C1917]">Reset</a>
            @endif
        </form>

        <button type="button" id="category-create-toggle"
                class="px-5 py-2.5 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold shadow-sm transition cursor-pointer inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Tambah Kategori
        </button>
    </div>

    {{-- Form tambah kategori --}}
    <div id="category-create-panel" class="{{ $showCreateForm ? '' : 'hidden' }} bg-white rounded-2xl border border-[#E5E5E5] p-5 sm:p-6">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h2 class="font-bold text-base text-[#1C1917]">Tambah Kategori Baru</h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Kategori digunakan untuk mengelompokkan produk pada katalog toko.</p>
            </div>
            <button type="button" id="category-create-close" class="w-8 h-8 rounded-lg text-neutral-400 hover:bg-neutral-100 hover:text-neutral-700 transition cursor-pointer" aria-label="Tutup form">
                <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4">
            @csrf
            <div class="sm:col-span-5">
                <label for="create_name" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Kategori</label>
                <input id="create_name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Pashmina"
                       class="w-full rounded-xl border {{ $errors->has('name') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-7">
                <label for="create_description" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Deskripsi</label>
                <textarea id="create_description" name="description" rows="2" placeholder="Deskripsi singkat kategori (opsional)"
                          class="w-full rounded-xl border {{ $errors->has('description') ? 'border-red-300 bg-red-50/30' : 'border-[#D4D4D4]' }} px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-12 flex flex-wrap items-center justify-between gap-3">
                <label class="flex items-center gap-2 text-sm text-[#404040]">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="rounded border-[#D4D4D4] text-[#1C1917] focus:ring-[#6F4E37]">
                    Aktif ditampilkan di toko
                </label>
                <div class="flex items-center gap-2">
                    <button type="button" id="category-create-cancel" class="px-4 py-2 rounded-xl border border-[#D4D4D4] bg-white text-sm font-semibold text-[#404040] hover:bg-neutral-50 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold transition cursor-pointer">Simpan Kategori</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Tabel kategori --}}
    <div class="bg-white rounded-2xl border border-[#E5E5E5] overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#F1EAE0] flex flex-wrap items-center justify-between gap-2">
            <p class="text-sm font-semibold text-[#1C1917]">Daftar Kategori</p>
            <p class="text-xs text-[#6B7280]">
                Menampilkan {{ $categories->firstItem() ?? 0 }}-{{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} kategori
                @if(request('q'))
                    &bull; hasil untuk &ldquo;{{ request('q') }}&rdquo;
                @endif
            </p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6B7280]">
                    <tr>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-center">Jumlah Produk</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1EAE0]">
                    @forelse($categories as $category)
                        <tr class="hover:bg-[#FAF8F5]/60">
                            <td class="px-4 py-3">
                                <div class="flex items-start gap-3">
                                    <span class="w-9 h-9 rounded-lg bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" /></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-[#1C1917]">{{ $category->name }}</p>
                                        <p class="text-xs text-[#6B7280] font-mono">{{ $category->slug }}</p>
                                        @if($category->description)
                                            <p class="text-xs text-[#6B7280] mt-1 line-clamp-1">{{ $category->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center justify-center min-w-8 px-2 py-0.5 rounded-full bg-[#F4EDE4] text-[#3E2723] text-xs font-bold">{{ $category->products_count }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button"
                                        class="category-edit-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-[#1C1917] bg-white border border-[#E5E5E5] hover:border-[#6F4E37] hover:text-[#6F4E37] transition cursor-pointer"
                                        data-action="{{ route('admin.categories.update', $category) }}"
                                        data-name="{{ $category->name }}"
                                        data-description="{{ $category->description }}"
                                        data-active="{{ $category->is_active ? '1' : '0' }}"
                                        data-products="{{ $category->products_count }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini? Tindakan ini tidak dapat dibatalkan.')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition cursor-pointer ml-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center">
                                <div class="w-12 h-12 rounded-full bg-[#F4EDE4] text-[#6F4E37] flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 13.5H9m6 0v2.25A2.25 2.25 0 0 1 12.75 18h-1.5A2.25 2.25 0 0 1 9 15.75V13.5m6 0V11.25A2.25 2.25 0 0 0 12.75 9h-1.5A2.25 2.25 0 0 0 9 11.25V13.5m6 0h2.25M9 13.5H6.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                </div>
                                <p class="text-sm font-semibold text-[#1C1917]">Belum ada kategori yang cocok</p>
                                <p class="text-xs text-[#6B7280] mt-1">Tambahkan kategori baru atau ubah kata kunci pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="px-4 py-3 border-t border-[#F1EAE0]">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal edit kategori --}}
<div id="category-edit-modal" class="hidden fixed inset-0 z-50 no-print" role="dialog" aria-modal="true" aria-labelledby="category-edit-title">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" id="category-edit-backdrop"></div>
    <div class="relative min-h-full flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg border border-[#E5E5E5]">
            <div class="px-5 py-4 border-b border-[#F1EAE0] flex items-start justify-between gap-3">
                <div>
                    <h2 id="category-edit-title" class="font-bold text-base text-[#1C1917]">Edit Kategori</h2>
                    <p id="category-edit-subtitle" class="text-xs text-[#6B7280] mt-0.5">Perbarui informasi kategori.</p>
                </div>
                <button type="button" id="category-edit-close" class="w-8 h-8 rounded-lg text-neutral-400 hover:bg-neutral-100 hover:text-neutral-700 transition cursor-pointer" aria-label="Tutup">
                    <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form method="POST" id="category-edit-form" class="p-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_name" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Nama Kategori</label>
                    <input id="edit_name" type="text" name="name" required class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10">
                </div>

                <div>
                    <label for="edit_description" class="block text-xs font-bold uppercase tracking-wider text-[#404040] mb-1.5">Deskripsi</label>
                    <textarea id="edit_description" name="description" rows="3" class="w-full rounded-xl border border-[#D4D4D4] px-3.5 py-2.5 text-sm focus:border-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#6F4E37]/10"></textarea>
                </div>

                <div class="rounded-xl bg-[#FAF8F5] border border-[#F1EAE0] px-3.5 py-2.5 text-xs text-[#6B7280]" id="category-edit-meta">
                    Informasi jumlah produk akan ditampilkan di sini.
                </div>

                <label class="flex items-center gap-2 text-sm text-[#404040]">
                    <input type="hidden" name="is_active" value="0">
                    <input id="edit_is_active" type="checkbox" name="is_active" value="1" class="rounded border-[#D4D4D4] text-[#1C1917] focus:ring-[#6F4E37]">
                    Aktif ditampilkan di toko
                </label>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#F1EAE0]">
                    <button type="button" id="category-edit-cancel" class="px-4 py-2 rounded-xl border border-[#D4D4D4] bg-white text-sm font-semibold text-[#404040] hover:bg-neutral-50 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#1C1917] hover:bg-[#6F4E37] text-white text-sm font-bold transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const createPanel = document.getElementById('category-create-panel');
        const createToggle = document.getElementById('category-create-toggle');
        const createClose = document.getElementById('category-create-close');
        const createCancel = document.getElementById('category-create-cancel');

        function openCreate() {
            if (!createPanel) return;
            createPanel.classList.remove('hidden');
            createPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            const nameInput = document.getElementById('create_name');
            if (nameInput) setTimeout(() => nameInput.focus(), 250);
        }

        function closeCreate() {
            if (createPanel) createPanel.classList.add('hidden');
        }

        if (createToggle) createToggle.addEventListener('click', openCreate);
        if (createClose) createClose.addEventListener('click', closeCreate);
        if (createCancel) createCancel.addEventListener('click', closeCreate);

        const modal = document.getElementById('category-edit-modal');
        const form = document.getElementById('category-edit-form');
        const nameInput = document.getElementById('edit_name');
        const descInput = document.getElementById('edit_description');
        const activeInput = document.getElementById('edit_is_active');
        const subtitle = document.getElementById('category-edit-subtitle');
        const meta = document.getElementById('category-edit-meta');

        function openModal(btn) {
            if (!modal || !form) return;
            form.action = btn.dataset.action || '';
            if (nameInput) nameInput.value = btn.dataset.name || '';
            if (descInput) descInput.value = btn.dataset.description || '';
            if (activeInput) activeInput.checked = btn.dataset.active === '1';
            if (subtitle) subtitle.textContent = 'Mengubah kategori: ' + (btn.dataset.name || '');
            if (meta) {
                const count = btn.dataset.products || '0';
                meta.textContent = count + ' produk terhubung dengan kategori ini. Relasi produk tetap dipertahankan saat kategori diperbarui.';
            }
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            if (nameInput) setTimeout(() => nameInput.focus(), 100);
        }

        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        document.querySelectorAll('.category-edit-btn').forEach((btn) => {
            btn.addEventListener('click', () => openModal(btn));
        });

        ['category-edit-close', 'category-edit-cancel', 'category-edit-backdrop'].forEach((id) => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    })();
</script>
@endsection

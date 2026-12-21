@extends('layouts.admin')

@section('title', 'Manajemen Berita & Artikel - ' . ($settings['app_name'] ?? 'VxAI'))
@section('header_title', 'Manajemen Berita & Artikel')

@section('header_action')
<a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-1.5 bg-slate-950 hover:bg-blue-600 text-white font-bold text-xs px-4 py-2.5 rounded-xl transition shadow-sm">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    <span>Tulis Artikel</span>
</a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Ringkasan Statistik Artikel -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5">
        <a href="{{ route('admin.articles') }}" class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-sm hover:border-slate-300 transition">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Semua Artikel</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['all'] ?? 0) }}</div>
        </a>
        <a href="{{ route('admin.articles', ['status' => 'published']) }}" class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-sm hover:border-emerald-300 transition">
            <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Tayang Publik</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['published'] ?? 0) }}</div>
        </a>
        <a href="{{ route('admin.articles', ['status' => 'draft']) }}" class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-sm hover:border-amber-300 transition">
            <span class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Draft</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['draft'] ?? 0) }}</div>
        </a>
        <a href="{{ route('admin.articles', ['featured' => '1']) }}" class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-sm hover:border-blue-300 transition">
            <span class="text-[11px] font-bold text-blue-600 uppercase tracking-wider">Sorotan</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['featured'] ?? 0) }}</div>
        </a>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-sm col-span-2 lg:col-span-1 flex items-center justify-between gap-2">
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Views</span>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['views'] ?? 0) }}</div>
            </div>
            <form action="{{ route('admin.articles.reset_views') }}" method="POST" data-confirm="Reset seluruh angka tayangan artikel ke 0 agar perhitungan murni real-time mulai sekarang?" data-confirm-title="Reset Views" data-confirm-ok="Ya, Reset">
                @csrf
                <button type="submit" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition" title="Reset angka views ke 0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182"/></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Filter Kategori, Status & Pencarian -->
    <div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-200/90 shadow-sm space-y-3">
        <div class="flex flex-col lg:flex-row gap-3 lg:items-center justify-between">
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
                @php
                    $activeCat = request('kategori');
                    $activeStatus = request('status');
                    $activeFeatured = request('featured');
                    $baseParams = array_filter(['q' => request('q'), 'status' => $activeStatus, 'featured' => $activeFeatured]);
                @endphp
                <a href="{{ route('admin.articles', $baseParams) }}" class="px-3 py-1.5 rounded-lg transition {{ !$activeCat ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
                @foreach(['coding' => 'Coding', 'ai' => 'Tips AI', 'teknologi' => 'Teknologi', 'komputer' => 'Komputer', 'android' => 'Android'] as $k => $lbl)
                    <a href="{{ route('admin.articles', array_merge($baseParams, ['kategori' => $k])) }}" class="px-3 py-1.5 rounded-lg transition {{ $activeCat === $k ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">{{ $lbl }}</a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.articles') }}" class="flex items-center gap-2 w-full lg:w-80">
                @if($activeCat)<input type="hidden" name="kategori" value="{{ $activeCat }}">@endif
                @if($activeStatus)<input type="hidden" name="status" value="{{ $activeStatus }}">@endif
                @if($activeFeatured)<input type="hidden" name="featured" value="{{ $activeFeatured }}">@endif
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau penulis..." class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none bg-slate-50/70">
                </div>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold">Cari</button>
            </form>
        </div>

        <!-- Bar Status & Reset Filter -->
        <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-100 text-[11px]">
            <div class="flex flex-wrap items-center gap-1.5 font-semibold">
                <span class="text-slate-400 mr-1">Status:</span>
                @php $catQ = array_filter(['kategori' => $activeCat, 'q' => request('q')]); @endphp
                <a href="{{ route('admin.articles', $catQ) }}" class="px-2.5 py-1 rounded-md {{ !$activeStatus && !$activeFeatured ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
                <a href="{{ route('admin.articles', array_merge($catQ, ['status' => 'published'])) }}" class="px-2.5 py-1 rounded-md {{ $activeStatus === 'published' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">Tayang</a>
                <a href="{{ route('admin.articles', array_merge($catQ, ['status' => 'draft'])) }}" class="px-2.5 py-1 rounded-md {{ $activeStatus === 'draft' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">Draft</a>
                <a href="{{ route('admin.articles', array_merge($catQ, ['featured' => '1'])) }}" class="px-2.5 py-1 rounded-md {{ $activeFeatured === '1' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }}">Sorotan</a>
            </div>
            @if($activeCat || $activeStatus || $activeFeatured || request('q'))
                <a href="{{ route('admin.articles') }}" class="text-rose-600 font-bold hover:underline">Reset Filter</a>
            @endif
        </div>
    </div>

    <!-- Bar Aksi Massal -->
    @if($articles->count() > 0)
        <form id="bulk-articles-form" action="{{ route('admin.articles.bulk') }}" method="POST" class="bg-slate-100/80 border border-slate-200/80 rounded-2xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
            @csrf
            <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer select-none">
                <input type="checkbox" id="select-all-articles" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span>Pilih semua (<span id="selected-articles-count">0</span> dipilih)</span>
            </label>
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="submit" name="action" value="publish" class="bulk-art-btn px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold disabled:opacity-40 transition" disabled>Tayangkan</button>
                <button type="submit" name="action" value="draft" class="bulk-art-btn px-3 py-1.5 rounded-lg bg-amber-600 text-white font-bold disabled:opacity-40 transition" disabled>Jadikan Draft</button>
                <button type="button" id="bulk-art-delete-btn" class="bulk-art-btn px-3 py-1.5 rounded-lg bg-rose-600 text-white font-bold disabled:opacity-40 transition" disabled>Hapus</button>
            </div>
        </form>
    @endif

    <!-- Tabel Daftar Artikel -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/90 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-4 pl-5 pr-2 w-8"></th>
                        <th class="py-4 px-3">Artikel &amp; Metadata</th>
                        <th class="py-4 px-3">Kategori</th>
                        <th class="py-4 px-3 text-center">Kata</th>
                        <th class="py-4 px-3">Status</th>
                        <th class="py-4 px-3 text-center">Views</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($articles as $art)
                        @php
                            $proseOnly = preg_replace('/<(pre|code|script|style)[^>]*>.*?<\/\1>/si', ' ', (string) ($art->content ?? ''));
                            $proseWords = str_word_count(strip_tags(preg_replace('/\[vx-[^\]]+\]|\[\/vx-[^\]]+\]/i', ' ', $proseOnly)));
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 pl-5 pr-2 align-middle">
                                <input type="checkbox" form="bulk-articles-form" name="ids[]" value="{{ $art->id }}" class="art-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            </td>
                            <td class="py-4 px-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $art->safe_thumbnail }}" alt="" loading="lazy" class="w-16 h-11 object-cover rounded-xl border border-slate-200 shrink-0 bg-slate-100">
                                    <div class="min-w-0 max-w-md">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            @if($art->is_featured)
                                                <span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 text-[9px] font-bold">Sorotan</span>
                                            @endif
                                            <a href="{{ route('admin.articles.edit', $art->id) }}" class="font-bold text-slate-900 hover:text-blue-600 transition line-clamp-1 text-sm">
                                                {{ $art->title }}
                                            </a>
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-0.5 flex flex-wrap items-center gap-x-2">
                                            <span>{{ $art->author_name ?? 'Vicky Koroh' }}</span>
                                            <span>•</span>
                                            <span>{{ $art->updated_at?->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold border {{ $art->category_badge_classes }}">{{ $art->category_label }}</span>
                            </td>
                            <td class="py-4 px-3 text-center whitespace-nowrap font-mono text-[11px]">
                                <span class="px-2 py-0.5 rounded-md {{ $proseWords >= 600 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}" title="{{ $proseWords >= 600 ? 'Memenuhi standar panjang artikel (>=600 kata prosa)' : 'Artikel tipis (<600 kata prosa)' }}">
                                    {{ number_format($proseWords) }}
                                </span>
                            </td>
                            <td class="py-4 px-3 whitespace-nowrap">
                                <form action="{{ route('admin.articles.toggle_status', $art->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold border transition {{ $art->status === 'published' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-200' }}" title="Klik untuk ganti status Tayang / Draft">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $art->status === 'published' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        <span>{{ $art->status === 'published' ? 'Tayang' : 'Draft' }}</span>
                                    </button>
                                </form>
                            </td>
                            <td class="py-4 px-3 text-center font-mono font-bold text-slate-700 whitespace-nowrap">
                                {{ number_format($art->views_count) }}
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <form action="{{ route('admin.articles.toggle_featured', $art->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="p-2 rounded-lg border transition {{ $art->is_featured ? 'bg-amber-50 border-amber-200 text-amber-600' : 'bg-white border-slate-200 text-slate-400 hover:text-amber-600 hover:bg-amber-50' }}" title="{{ $art->is_featured ? 'Hapus dari Sorotan' : 'Jadikan Sorotan' }}">
                                            <svg class="w-4 h-4" fill="{{ $art->is_featured ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/></svg>
                                        </button>
                                    </form>
                                    <a href="{{ route('public.news.detail', $art->slug) }}" target="_blank" rel="noopener noreferrer" class="p-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200 transition" title="Lihat Tampilan Pembaca">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.articles.edit', $art->id) }}" class="p-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 hover:border-indigo-200 transition" title="Edit Artikel">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                    </a>
                                    <form action="{{ route('admin.articles.delete', $art->id) }}" method="POST" data-confirm="Hapus permanen artikel &quot;{{ $art->title }}&quot;?" data-confirm-title="Hapus Artikel" data-confirm-ok="Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition" title="Hapus Artikel">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <div class="font-bold text-sm text-slate-600">Belum ada artikel yang sesuai filter.</div>
                                <p class="text-xs text-slate-400 mt-1">Ubah filter pencarian atau klik tombol Tulis Artikel.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $articles->links() }}</div>
        @endif
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all-articles');
    const cbs = Array.from(document.querySelectorAll('.art-checkbox'));
    const countEl = document.getElementById('selected-articles-count');
    const btns = Array.from(document.querySelectorAll('.bulk-art-btn'));
    const delBtn = document.getElementById('bulk-art-delete-btn');
    const form = document.getElementById('bulk-articles-form');

    function sync() {
        const checked = cbs.filter(c => c.checked).length;
        if (countEl) countEl.textContent = checked;
        btns.forEach(b => b.disabled = checked === 0);
        if (selectAll) selectAll.checked = cbs.length > 0 && checked === cbs.length;
    }

    selectAll?.addEventListener('change', () => {
        cbs.forEach(c => c.checked = selectAll.checked);
        sync();
    });
    cbs.forEach(c => c.addEventListener('change', sync));

    delBtn?.addEventListener('click', () => {
        const checked = cbs.filter(c => c.checked).length;
        if (!checked || !form) return;
        window.vxConfirm(`Hapus permanen ${checked} artikel terpilih?`, () => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'action';
            hidden.value = 'delete';
            form.appendChild(hidden);
            form.submit();
        }, 'Hapus Massal Artikel', 'Hapus');
    });
});
</script>
@endpush
@endsection

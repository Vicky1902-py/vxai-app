@extends('layouts.public')

@section('title', 'Pusat Unduhan Aplikasi, Source Code & E-Book - ' . ($settings['app_name'] ?? 'VxAI Coding Lab'))
@section('meta_description', 'Unduh gratis aplikasi pendidikan karya Vicky Koroh, starter source code HTML CSS JavaScript siap pakai, serta panduan PDF untuk siswa dan guru SMK.')
@section('disable_adsense', true)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Editorial Masthead -->
    <header data-reveal class="max-w-3xl space-y-3 border-b border-slate-200/80 pb-8">
        <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-600 font-semibold block">
            Pusat Sumber Daya &amp; Unduhan
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-950 tracking-[-0.035em] leading-[1.1]">
            Aplikasi, starter source code, dan panduan resmi.
        </h1>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">
            Kumpulan perangkat lunak siap pakai, templat kode HTML/CSS/JavaScript bersih, dan dokumentasi PDF yang bebas digunakan oleh siswa, guru kejuruan, maupun pengembang pemula.
        </p>
    </header>

    <!-- Banner AdSense Atas (Opsional sesuai konfigurasi Admin) -->
    @if(isset($settings['adsense_status']) && $settings['adsense_status'] === 'true' && !empty($settings['adsense_client_id']) && !empty($settings['adsense_slot_news']) && $settings['adsense_slot_news'] !== '1234567890')
        <div class="max-w-4xl mx-auto text-center my-4 overflow-hidden rounded-xl">
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="{{ $settings['adsense_client_id'] }}"
                 data-ad-slot="{{ $settings['adsense_slot_news'] }}"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
    @endif

    <!-- Filter Kategori & Pencarian -->
    @php
        $dlCategories = [
            ['key' => 'app', 'label' => 'Aplikasi Portabel', 'count' => $categoryCounts['app'] ?? 0],
            ['key' => 'source_code', 'label' => 'Source Code', 'count' => $categoryCounts['source_code'] ?? 0],
            ['key' => 'ebook', 'label' => 'Panduan & E-Book', 'count' => $categoryCounts['ebook'] ?? 0],
            ['key' => 'template', 'label' => 'Template UI', 'count' => $categoryCounts['template'] ?? 0],
        ];
    @endphp

    <div data-reveal data-delay="60" class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
            <a href="{{ route('public.downloads') }}"
               class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-2 shrink-0 {{ !$activeCategory ? 'bg-slate-950 text-white' : 'bg-white border border-slate-200/90 text-slate-700 hover:border-slate-300 hover:text-slate-950' }}">
                <span>Semua</span>
                <span class="font-mono text-[10px] px-1.5 py-0.5 rounded {{ !$activeCategory ? 'bg-white/15 text-slate-200' : 'bg-slate-100 text-slate-500' }}">{{ $categoryCounts['all'] ?? 0 }}</span>
            </a>

            @foreach($dlCategories as $cat)
                @if($cat['count'] > 0 || $activeCategory === $cat['key'])
                    <a href="{{ route('public.downloads', ['kategori' => $cat['key']]) }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-2 shrink-0 {{ $activeCategory === $cat['key'] ? 'bg-slate-950 text-white' : 'bg-white border border-slate-200/90 text-slate-700 hover:border-slate-300 hover:text-slate-950' }}">
                        <span>{{ $cat['label'] }}</span>
                        <span class="font-mono text-[10px] px-1.5 py-0.5 rounded {{ $activeCategory === $cat['key'] ? 'bg-white/15 text-slate-200' : 'bg-slate-100 text-slate-500' }}">{{ $cat['count'] }}</span>
                    </a>
                @endif
            @endforeach
        </div>

        <form method="GET" action="{{ route('public.downloads') }}" class="relative w-full lg:w-72 shrink-0">
            @if($activeCategory)
                <input type="hidden" name="kategori" value="{{ $activeCategory }}">
            @endif
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari aplikasi atau source code..."
                   class="w-full pl-10 pr-9 py-2 rounded-lg border border-slate-200/90 bg-white text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
            @if($searchQuery)
                <a href="{{ route('public.downloads', $activeCategory ? ['kategori' => $activeCategory] : []) }}"
                   aria-label="Hapus pencarian"
                   class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-slate-700 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </a>
            @endif
        </form>
    </div>

    <!-- Katalog Item Unduhan -->
    @if($resources->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($resources as $index => $res)
                <article data-reveal data-delay="{{ ($index % 3) * 60 }}"
                         class="editorial-card rounded-2xl overflow-hidden flex flex-col justify-between group hover:-translate-y-1">
                    <div>
                        <a href="{{ route('public.downloads.detail', $res->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-900 relative">
                            <img src="{{ $res->safe_thumbnail }}" alt="{{ $res->title }}" loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                            @if($res->is_featured)
                                <span class="absolute top-3 left-3 font-mono text-[10px] uppercase tracking-wider font-semibold bg-slate-950/90 text-white px-2.5 py-1 rounded-md border border-white/15">
                                    Unggulan
                                </span>
                            @endif
                        </a>

                        <div class="p-5 sm:p-6 space-y-3">
                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                <span class="font-semibold text-blue-700">{{ $res->category_label }}</span>
                                <span class="font-mono text-slate-400">{{ $res->version ?: 'v1.0' }} • {{ $res->file_size ?: 'Paket' }}</span>
                            </div>

                            <h2 class="text-base font-bold text-slate-950 tracking-tight leading-snug line-clamp-2 group-hover:text-blue-600 transition-colors">
                                <a href="{{ route('public.downloads.detail', $res->slug) }}">
                                    {{ $res->title }}
                                </a>
                            </h2>

                            <p class="text-[13px] text-slate-600 leading-relaxed line-clamp-3">
                                {{ $res->summary }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span class="font-mono text-[11px] text-slate-500 inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            <span>{{ number_format($res->downloads_count) }}x unduh</span>
                        </span>

                        <div class="flex items-center gap-2">
                            @if($res->has_playground_code)
                                <a href="{{ route('public.playground', ['resource' => $res->slug]) }}"
                                   class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-[11px] font-semibold transition-colors">
                                    Playground
                                </a>
                            @endif
                            <a href="{{ route('public.downloads.detail', $res->slug) }}"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-950 hover:bg-blue-600 text-white text-[11px] font-semibold transition-colors">
                                <span>Detail</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($resources->hasPages())
            <div class="pt-6 flex justify-center">
                {{ $resources->links() }}
            </div>
        @endif
    @else
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200/90 max-w-md mx-auto space-y-4">
            <h3 class="text-base font-bold text-slate-950">Belum ada item yang cocok</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Coba ubah kategori atau kata kunci pencarian untuk melihat aplikasi dan starter kode lainnya.
            </p>
            <a href="{{ route('public.downloads') }}" class="inline-flex items-center px-4 py-2 bg-slate-950 hover:bg-blue-600 text-white rounded-lg text-xs font-semibold transition-colors">
                Reset Filter
            </a>
        </div>
    @endif

</div>
@endsection

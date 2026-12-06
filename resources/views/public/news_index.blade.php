@extends('layouts.public')

@section('title', 'Artikel & Riset Teknologi (Coding, AI, Hardware) - ' . ($settings['app_name'] ?? 'VxAI Coding Lab'))
@section('meta_description', 'Portal artikel teknologi mendalam, panduan koding web, kecerdasan artifisial (AI), arsitektur komputer, dan literasi digital untuk pelajar dan developer.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Editorial Masthead -->
    <header data-reveal class="max-w-3xl space-y-3 border-b border-slate-200/80 pb-8">
        <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-600 font-semibold block">
            Jurnal &amp; Riset Teknologi
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-950 tracking-[-0.035em] leading-[1.1]">
            Artikel koding, kecerdasan artifisial, dan arsitektur sistem.
        </h1>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">
            Ulasan teknis mendalam, panduan pemrograman berbasis praktik, dan wawasan teknologi modern yang ditulis serta diuji langsung oleh praktisi vokasi.
        </p>
    </header>

    <!-- Banner AdSense Atas (Hanya jika slot resmi telah dikonfigurasi) -->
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

    <!-- Filter Kategori & Pencarian (Tanpa Emoji, Sembunyikan Kategori Kosong) -->
    @php
        $categoryItems = [
            ['key' => 'coding', 'label' => 'Coding & Web', 'match' => ['coding', 'web'], 'count' => $categoryCounts['coding'] ?? 0],
            ['key' => 'ai', 'label' => 'AI & Prompting', 'match' => ['ai'], 'count' => $categoryCounts['ai'] ?? 0],
            ['key' => 'teknologi', 'label' => 'Tren Teknologi', 'match' => ['teknologi'], 'count' => $categoryCounts['teknologi'] ?? 0],
            ['key' => 'komputer', 'label' => 'Komputer & Hardware', 'match' => ['komputer'], 'count' => $categoryCounts['komputer'] ?? 0],
            ['key' => 'android', 'label' => 'Android', 'match' => ['android'], 'count' => $categoryCounts['android'] ?? 0],
        ];
    @endphp

    <div data-reveal data-delay="60" class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
            <a href="{{ route('public.news') }}"
               class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-2 shrink-0 {{ !$activeCategory ? 'bg-slate-950 text-white' : 'bg-white border border-slate-200/90 text-slate-700 hover:border-slate-300 hover:text-slate-950' }}">
                <span>Semua</span>
                <span class="font-mono text-[10px] px-1.5 py-0.5 rounded {{ !$activeCategory ? 'bg-white/15 text-slate-200' : 'bg-slate-100 text-slate-500' }}">{{ $categoryCounts['all'] ?? 0 }}</span>
            </a>

            @foreach($categoryItems as $cat)
                @php
                    $isActive = $activeCategory && in_array($activeCategory, $cat['match'], true);
                @endphp
                @if($cat['count'] > 0 || $isActive)
                    <a href="{{ route('public.news', ['kategori' => $cat['key']]) }}"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-2 shrink-0 {{ $isActive ? 'bg-slate-950 text-white' : 'bg-white border border-slate-200/90 text-slate-700 hover:border-slate-300 hover:text-slate-950' }}">
                        <span>{{ $cat['label'] }}</span>
                        <span class="font-mono text-[10px] px-1.5 py-0.5 rounded {{ $isActive ? 'bg-white/15 text-slate-200' : 'bg-slate-100 text-slate-500' }}">{{ $cat['count'] }}</span>
                    </a>
                @endif
            @endforeach
        </div>

        <!-- Form Pencarian -->
        <form method="GET" action="{{ route('public.news') }}" class="relative w-full lg:w-72 shrink-0">
            @if($activeCategory)
                <input type="hidden" name="kategori" value="{{ $activeCategory }}">
            @endif
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari topik atau judul..."
                   class="w-full pl-10 pr-9 py-2 rounded-lg border border-slate-200/90 bg-white text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition">
            @if($searchQuery)
                <a href="{{ route('public.news', $activeCategory ? ['kategori' => $activeCategory] : []) }}"
                   aria-label="Hapus pencarian"
                   class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-slate-700 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </a>
            @endif
        </form>
    </div>

    <!-- ================================================================ -->
    <!-- ARTIKEL PILIHAN UTAMA (FEATURED EDITORIAL STORY)                 -->
    <!-- ================================================================ -->
    @if($featuredArticle)
        <article data-reveal data-delay="90" class="editorial-card rounded-2xl overflow-hidden group grid grid-cols-1 lg:grid-cols-12">
            <a href="{{ route('public.news.detail', $featuredArticle->slug) }}"
               class="lg:col-span-7 relative aspect-[16/10] lg:aspect-auto lg:min-h-[360px] overflow-hidden bg-slate-950 block">
                <img src="{{ $featuredArticle->safe_thumbnail }}" alt="{{ $featuredArticle->title }}"
                     class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]">
            </a>

            <div class="lg:col-span-5 p-6 sm:p-9 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5 text-xs mb-4">
                        <span class="font-mono text-[11px] uppercase tracking-wider font-semibold text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-0.5 rounded-md">
                            Pilihan Redaksi
                        </span>
                        <span class="text-slate-500 font-medium">{{ $featuredArticle->category_label }}</span>
                        <span class="text-slate-300">•</span>
                        <span class="text-slate-500 font-mono text-[11px]">{{ $featuredArticle->reading_time }}</span>
                    </div>

                    <h2 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold text-slate-950 tracking-tight leading-snug group-hover:text-blue-600 transition-colors">
                        <a href="{{ route('public.news.detail', $featuredArticle->slug) }}">
                            {{ $featuredArticle->title }}
                        </a>
                    </h2>

                    <p class="text-sm text-slate-600 mt-4 leading-relaxed line-clamp-3">
                        {{ $featuredArticle->summary ?? \Illuminate\Support\Str::limit(strip_tags($featuredArticle->content), 180) }}
                    </p>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <a href="{{ $featuredArticle->author_url }}" class="font-semibold text-xs text-slate-900 hover:text-blue-600 transition-colors block truncate">
                            {{ $featuredArticle->author_name }}
                        </a>
                        <span class="text-[11px] text-slate-400">{{ $featuredArticle->formatted_date }}</span>
                    </div>

                    <a href="{{ route('public.news.detail', $featuredArticle->slug) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-slate-950 hover:bg-blue-600 text-white text-xs font-semibold transition-colors shrink-0">
                        <span>Baca Lengkap</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>
        </article>
    @endif

    <!-- ================================================================ -->
    <!-- GRID DAFTAR ARTIKEL                                              -->
    <!-- ================================================================ -->
    @if($articles->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $index => $art)
                <article data-reveal data-delay="{{ ($index % 3) * 60 }}"
                         class="editorial-card rounded-2xl overflow-hidden flex flex-col justify-between group hover:-translate-y-1">
                    <div>
                        <a href="{{ route('public.news.detail', $art->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                            <img src="{{ $art->safe_thumbnail }}" alt="{{ $art->title }}" loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                        </a>

                        <div class="p-5 sm:p-6">
                            <div class="flex items-center justify-between gap-2 text-[11px] mb-2.5">
                                <span class="font-semibold text-blue-700">{{ $art->category_label }}</span>
                                <span class="font-mono text-slate-400">{{ $art->reading_time }}</span>
                            </div>

                            <h3 class="text-base font-bold text-slate-950 tracking-tight leading-snug line-clamp-2 group-hover:text-blue-600 transition-colors">
                                <a href="{{ route('public.news.detail', $art->slug) }}">
                                    {{ $art->title }}
                                </a>
                            </h3>

                            <p class="text-[13px] text-slate-600 mt-2.5 leading-relaxed line-clamp-3">
                                {{ $art->summary ?? \Illuminate\Support\Str::limit(strip_tags($art->content), 150) }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                        <a href="{{ $art->author_url }}" class="font-medium text-slate-700 hover:text-blue-600 transition-colors truncate">
                            {{ $art->author_name }}
                        </a>
                        <span class="shrink-0 text-slate-400">{{ $art->formatted_date }}</span>
                    </div>
                </article>
            @endforeach
        </div>

        @if($articles->hasPages())
            <div class="pt-6 flex justify-center">
                {{ $articles->links() }}
            </div>
        @endif
    @else
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200/90 max-w-md mx-auto space-y-4">
            <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-500 mx-auto flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            </div>
            <h3 class="text-base font-bold text-slate-950">Artikel belum ditemukan</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Kata kunci atau kategori yang dipilih belum memiliki artikel terkait. Coba kata kunci lain atau lihat seluruh koleksi kami.
            </p>
            <a href="{{ route('public.news') }}" class="inline-flex items-center px-4 py-2 bg-slate-950 hover:bg-blue-600 text-white rounded-lg text-xs font-semibold transition-colors">
                Reset Filter
            </a>
        </div>
    @endif

</div>
@endsection

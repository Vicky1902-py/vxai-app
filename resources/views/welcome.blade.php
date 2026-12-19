@extends('layouts.public')

@section('title', ($settings['app_name'] ?? 'VxAI Coding Lab') . ' - Platform Belajar Koding, AI & Inovasi Teknologi')
@section('meta_description', 'Platform pembelajaran interaktif koding HTML, CSS, JavaScript dan Kecerdasan Artifisial langsung dari browser untuk talenta digital masa depan.')

@push('styles')
<style>
    /* Subtle architectural grid restricted strictly to hero backdrop */
    .hero-grid-bg {
        background-image:
            linear-gradient(to right, rgba(15, 23, 42, 0.035) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(15, 23, 42, 0.035) 1px, transparent 1px);
        background-size: 48px 48px;
        mask-image: radial-gradient(ellipse 85% 75% at 50% 0%, #000 45%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 0%, #000 45%, transparent 100%);
    }

    /* Interactive Sandbox Sliding Tab Indicator */
    .sandbox-tabs {
        position: relative;
    }
    .sandbox-tab-indicator {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 2px;
        background: #3B82F6;
        border-radius: 9999px;
        transition: transform 260ms var(--ease-out-expo), width 260ms var(--ease-out-expo);
    }

    /* Clean Code Textarea in Hero Sandbox */
    .hero-code-editor {
        resize: none;
        tab-size: 2;
        caret-color: #60A5FA;
    }
    .hero-code-editor:focus {
        outline: none;
    }
</style>
@endpush

@section('content')
<main class="min-w-0">

    <!-- ================================================================ -->
    <!-- HERO SECTION: Asymmetric Editorial + Real Live Mini-Sandbox      -->
    <!-- ================================================================ -->
    <section class="relative overflow-hidden border-b border-slate-200/80 bg-white">
        <div aria-hidden="true" class="hero-grid-bg pointer-events-none absolute inset-0"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-14 sm:pt-14 sm:pb-20 lg:pt-16 lg:pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Left Column: Crisp Editorial Typography -->
                <div class="lg:col-span-5 space-y-6 min-w-0">
                    <div data-reveal class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100/90 border border-slate-200/90 text-slate-700 text-xs font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span class="font-mono text-[11px] uppercase tracking-wider text-slate-600">VxAI Lab • Edisi 2026</span>
                    </div>

                    <h1 data-reveal data-delay="60" class="text-3xl sm:text-4xl lg:text-[2.85rem] font-extrabold text-slate-950 tracking-[-0.035em] leading-[1.09]">
                        Belajar koding web &amp; AI langsung dari browser.
                    </h1>

                    <p data-reveal data-delay="120" class="text-[15px] sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        Ruang praktik HTML5, CSS3, JavaScript, dan riset teknologi untuk siswa SMK serta pembelajar mandiri. Tulis kode, lihat hasilnya seketika, tanpa instalasi rumit.
                    </p>

                    <div data-reveal data-delay="180" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                        <a href="{{ route('public.playground') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-950 hover:bg-blue-600 text-white text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 group">
                            <span>Buka Live Playground</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                        <a href="{{ route('public.learning') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 hover:border-slate-300 text-sm font-semibold transition-all duration-200">
                            <span>Jelajahi Kurikulum</span>
                        </a>
                    </div>

                    <!-- Minimalist Evidence Strip -->
                    <div data-reveal data-delay="240" class="pt-5 border-t border-slate-200/80 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4 gap-4">
                        <div>
                            <div class="font-mono text-lg font-bold text-slate-950">Gratis</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Tanpa Instalasi</div>
                        </div>
                        <div>
                            <div class="font-mono text-lg font-bold text-slate-950">10 Level</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Tantangan Praktik</div>
                        </div>
                        <div>
                            <div class="font-mono text-lg font-bold text-slate-950">{{ $totalArticles > 0 ? $totalArticles : '20+' }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Artikel Teknis</div>
                        </div>
                        <div>
                            <div class="font-mono text-lg font-bold text-slate-950">3 Bahasa</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">HTML, CSS &amp; JS</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: REAL Working Interactive Mini-Sandbox -->
                <div data-reveal data-delay="140" class="lg:col-span-7 min-w-0">
                    <div data-spotlight class="spotlight-surface rounded-2xl bg-[#0B0F19] border border-slate-800/90 shadow-2xl shadow-slate-950/15 overflow-hidden">

                        <!-- Top Workbench Header (No cliché traffic lights) -->
                        <div class="relative z-10 px-3 sm:px-4 py-2.5 border-b border-white/10 flex flex-wrap items-center justify-between gap-2 bg-white/[0.02]">
                            <!-- Sliding File Tabs -->
                            <div id="hero-sandbox-tabs" class="sandbox-tabs flex items-center gap-0.5 sm:gap-1 text-[11px] sm:text-xs font-mono">
                                <button type="button" data-tab="html" class="hero-tab-btn px-2 sm:px-2.5 py-1.5 text-white font-medium transition-colors">index.html</button>
                                <button type="button" data-tab="css" class="hero-tab-btn px-2 sm:px-2.5 py-1.5 text-slate-400 hover:text-slate-200 transition-colors">style.css</button>
                                <button type="button" data-tab="js" class="hero-tab-btn px-2 sm:px-2.5 py-1.5 text-slate-400 hover:text-slate-200 transition-colors">script.js</button>
                                <span id="hero-tab-indicator" class="sandbox-tab-indicator"></span>
                            </div>

                            <!-- Interactive Preset Switcher -->
                            <div class="flex items-center gap-1.5">
                                <span class="text-[11px] text-slate-500 hidden sm:inline">Contoh:</span>
                                <select id="hero-preset-select" aria-label="Pilih contoh kode"
                                        class="bg-white/5 hover:bg-white/10 text-slate-200 text-[11px] font-medium px-2.5 py-1 rounded-md border border-white/10 focus:outline-none focus:border-blue-500 cursor-pointer">
                                    <option value="counter" class="bg-slate-900">Tombol Skor JS</option>
                                    <option value="profile" class="bg-slate-900">Kartu Profil</option>
                                    <option value="grid" class="bg-slate-900">Grid Responsif</option>
                                </select>
                            </div>
                        </div>

                        <!-- Split Interactive Code & Live Output -->
                        <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 min-h-[320px] sm:min-h-[350px]">
                            <!-- Editable Code Pane -->
                            <div class="md:col-span-7 flex flex-col border-b md:border-b-0 md:border-r border-white/10 bg-[#0B0F19]">
                                <div class="px-4 pt-2.5 pb-1 flex items-center justify-between text-[10px] font-mono text-slate-500">
                                    <span id="hero-editor-hint">Ketik langsung untuk mengubah pratinjau</span>
                                    <button type="button" id="hero-reset-btn" class="text-slate-400 hover:text-white transition-colors">Reset</button>
                                </div>
                                <textarea id="hero-code-input" spellcheck="false" aria-label="Editor kode langsung"
                                          class="hero-code-editor w-full flex-grow bg-transparent text-slate-200 font-mono text-[12px] leading-6 px-4 py-2 min-h-[210px] md:min-h-[270px]"></textarea>
                            </div>

                            <!-- Live Isolated Preview Frame -->
                            <div class="md:col-span-5 bg-white flex flex-col">
                                <div class="px-3.5 py-2 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-mono uppercase tracking-wider text-slate-500">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Live Output
                                    </span>
                                    <span id="hero-render-ms" class="text-[10px] font-mono text-slate-400">1 ms</span>
                                </div>
                                <iframe id="hero-live-frame" title="Pratinjau langsung kode" sandbox="allow-scripts"
                                        class="w-full flex-grow min-h-[210px] md:min-h-[270px] bg-white border-0"></iframe>
                            </div>
                        </div>

                        <!-- Workbench Footer Bar -->
                        <div class="relative z-10 px-4 py-2.5 border-t border-white/10 bg-white/[0.02] flex flex-wrap items-center justify-between gap-2 text-[11px]">
                            <span class="text-slate-400 font-mono">Sandbox HTML5 / CSS3 / ES6 Aktif</span>
                            <a href="{{ route('public.playground') }}" class="inline-flex items-center gap-1 text-blue-400 hover:text-blue-300 font-medium transition-colors group">
                                <span>Buka Editor Layar Penuh</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================================================================ -->
    <!-- SECTION 01: Asymmetric Bento Grid — 4 Pilar Pembelajaran         -->
    <!-- ================================================================ -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 sm:mb-12">
            <div class="max-w-2xl">
                <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-600 font-semibold block mb-2.5">
                    01 / Fokus Pembelajaran
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-950 tracking-[-0.03em] leading-tight">
                    Empat pilar keahlian rekayasa web dan komputasi modern.
                </h2>
            </div>
            <p class="text-sm text-slate-600 max-w-md leading-relaxed">
                Memadukan praktik langsung di peramban dengan pemahaman arsitektur sistem, keamanan data, dan kecerdasan artifisial terapan.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

            <!-- Bento 1 (Wide 7 col): Rekayasa Web & Clean Code -->
            <a href="{{ route('public.learning') }}" data-reveal data-delay="40"
               class="lg:col-span-7 editorial-card rounded-2xl overflow-hidden group flex flex-col sm:flex-row min-h-[260px]">
                <div class="sm:w-5/12 relative min-h-[190px] sm:min-h-full overflow-hidden bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=900&q=80"
                         alt="Rekayasa Web dan Clean Code" loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                </div>
                <div class="sm:w-7/12 p-6 sm:p-7 flex flex-col justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1.5 font-mono text-[11px] text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2.5 py-0.5 rounded-md mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Live Code Lab
                        </span>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-950 tracking-tight group-hover:text-blue-600 transition-colors">
                            Rekayasa Web &amp; Clean Code
                        </h3>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                            Fondasi kokoh HTML5 semantik, tata letak CSS Flexbox &amp; Grid modern, hingga manipulasi JavaScript DOM melalui 10 level latihan terstruktur.
                        </p>
                    </div>
                    <div class="pt-5 mt-5 border-t border-slate-100 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">
                        <span>Buka Modul HTML, CSS &amp; JS</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </div>
                </div>
            </a>

            <!-- Bento 2 (5 col): Kecerdasan Artifisial & AI Generatif -->
            <a href="{{ route('public.playground') }}" data-reveal data-delay="100" data-spotlight
               class="lg:col-span-5 spotlight-surface rounded-2xl bg-[#0B0F19] border border-slate-800/90 overflow-hidden group flex flex-col justify-between p-6 sm:p-7 text-white transition-all duration-300 hover:border-slate-700">
                <div class="relative z-10">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <span class="inline-flex items-center gap-1.5 font-mono text-[11px] text-blue-300 bg-blue-500/10 border border-blue-400/20 px-2.5 py-0.5 rounded-md">
                            AI &amp; Prompting
                        </span>
                        <svg class="w-5 h-5 text-slate-500 group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z"/></svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold tracking-tight text-white group-hover:text-blue-300 transition-colors">
                        Kecerdasan Artifisial &amp; AI Generatif
                    </h3>
                    <p class="text-sm text-slate-400 mt-2.5 leading-relaxed">
                        Memahami cara kerja Large Language Models (LLM), rekayasa prompt yang terukur, serta pemanfaatan asisten koding secara etis dan kritis.
                    </p>
                </div>
                <div class="relative z-10 pt-5 mt-6 border-t border-white/10 inline-flex items-center gap-1.5 text-xs font-semibold text-blue-300 group-hover:text-white transition-colors">
                    <span>Coba di Playground</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </div>
            </a>

            <!-- Bento 3 (5 col): Keamanan Data Pendidikan & Privasi AI -->
            <a href="{{ route('public.news.detail', 'kedaulatan-data-pendidikan-ai-privasi-siswa-uu-pdp') }}" data-reveal data-delay="140"
               class="lg:col-span-5 editorial-card rounded-2xl p-6 sm:p-7 group flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <span class="font-mono text-[11px] text-slate-600 bg-slate-100 border border-slate-200/80 px-2.5 py-0.5 rounded-md">
                            Privasi &amp; UU PDP
                        </span>
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-slate-950 tracking-tight group-hover:text-blue-600 transition-colors">
                        Keamanan Data Pendidikan &amp; Privasi AI
                    </h3>
                    <p class="text-sm text-slate-600 mt-2.5 leading-relaxed">
                        Panduan praktis menjaga kedaulatan data sekolah, kepatuhan UU PDP, serta perlindungan privasi peserta didik di era komputasi awan.
                    </p>
                </div>
                <div class="pt-5 mt-6 border-t border-slate-100 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">
                    <span>Baca Panduan Privasi</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </div>
            </a>

            <!-- Bento 4 (Wide 7 col): Arsitektur Hardware & Komputasi Cerdas -->
            <a href="{{ route('public.news.detail', 'memahami-arsitektur-hardware-komputer-modern-cpu-gpu-tpu-npu') }}" data-reveal data-delay="180"
               class="lg:col-span-7 editorial-card rounded-2xl overflow-hidden group flex flex-col sm:flex-row min-h-[260px]">
                <div class="sm:w-5/12 relative min-h-[190px] sm:min-h-full overflow-hidden bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=80"
                         alt="Arsitektur Hardware dan Komputasi Modern" loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                </div>
                <div class="sm:w-7/12 p-6 sm:p-7 flex flex-col justify-between">
                    <div>
                        <span class="font-mono text-[11px] text-indigo-700 bg-indigo-50 border border-indigo-200/80 px-2.5 py-0.5 rounded-md inline-block mb-3">
                            CPU • GPU • TPU • NPU
                        </span>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-950 tracking-tight group-hover:text-blue-600 transition-colors">
                            Arsitektur Hardware &amp; Komputasi Cerdas
                        </h3>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                            Membedah peran prosesor modern dari CPU hingga akselerator NPU/GPU yang menopang eksekusi kode dan model kecerdasan artifisial.
                        </p>
                    </div>
                    <div class="pt-5 mt-5 border-t border-slate-100 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">
                        <span>Baca Panduan Hardware</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </div>
                </div>
            </a>

        </div>
    </section>

    <!-- ================================================================ -->
    <!-- SECTION 02: Jurnal & Artikel Teknis (Editorial Magazine Rhythm)  -->
    <!-- ================================================================ -->
    <section class="border-y border-slate-200/80 bg-white py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
                <div class="max-w-2xl">
                    <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-600 font-semibold block mb-2.5">
                        02 / Jurnal &amp; Artikel
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-950 tracking-[-0.03em] leading-tight">
                        Wawasan koding, riset AI, dan panduan praktis.
                    </h2>
                </div>
                <a href="{{ route('public.news') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 hover:text-blue-600 transition-colors group shrink-0">
                    <span>Lihat Semua Artikel ({{ $totalArticles > 0 ? $totalArticles : '20+' }})</span>
                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            <!-- Clean Category Rail (Zero Emojis) -->
            <div data-reveal data-delay="60" class="flex items-center gap-2 overflow-x-auto pb-4 mb-8 no-scrollbar text-xs">
                <a href="{{ route('public.news') }}" class="px-3.5 py-1.5 rounded-lg font-semibold bg-slate-950 text-white shrink-0 transition-colors">
                    Semua Topik
                </a>
                <a href="{{ route('public.news', ['kategori' => 'coding']) }}" class="px-3.5 py-1.5 rounded-lg font-medium bg-slate-100/90 hover:bg-slate-200/70 text-slate-700 hover:text-slate-950 shrink-0 transition-colors">
                    Coding &amp; Web
                </a>
                <a href="{{ route('public.news', ['kategori' => 'ai']) }}" class="px-3.5 py-1.5 rounded-lg font-medium bg-slate-100/90 hover:bg-slate-200/70 text-slate-700 hover:text-slate-950 shrink-0 transition-colors">
                    AI &amp; Deep Learning
                </a>
                <a href="{{ route('public.news', ['kategori' => 'komputer']) }}" class="px-3.5 py-1.5 rounded-lg font-medium bg-slate-100/90 hover:bg-slate-200/70 text-slate-700 hover:text-slate-950 shrink-0 transition-colors">
                    Komputer &amp; Hardware
                </a>
                <a href="{{ route('public.news', ['kategori' => 'teknologi']) }}" class="px-3.5 py-1.5 rounded-lg font-medium bg-slate-100/90 hover:bg-slate-200/70 text-slate-700 hover:text-slate-950 shrink-0 transition-colors">
                    Tren &amp; Keamanan
                </a>
            </div>

            @if(isset($latestArticles) && $latestArticles->count() > 0)
                @php
                    $featuredArticle = $latestArticles->first();
                    $gridArticles = $latestArticles->slice(1);
                @endphp

                <!-- Featured Editorial Story -->
                @if($featuredArticle)
                    <article data-reveal data-delay="80"
                             class="editorial-card rounded-2xl overflow-hidden mb-10 group grid grid-cols-1 lg:grid-cols-12">
                        <a href="{{ route('public.news.detail', $featuredArticle->slug) }}"
                           class="lg:col-span-7 relative aspect-[16/10] lg:aspect-auto lg:min-h-[340px] overflow-hidden bg-slate-950 block">
                            <img src="{{ $featuredArticle->safe_thumbnail }}" alt="{{ $featuredArticle->title }}"
                                 class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]">
                        </a>

                        <div class="lg:col-span-5 p-6 sm:p-8 lg:p-9 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5 text-xs mb-4">
                                    <span class="font-mono text-[11px] uppercase tracking-wider font-semibold text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-0.5 rounded-md">
                                        Pilihan Redaksi
                                    </span>
                                    <span class="text-slate-400">{{ $featuredArticle->category_label }}</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="inline-flex items-center gap-1 text-slate-500">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                        {{ $featuredArticle->reading_time }}
                                    </span>
                                </div>

                                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-950 tracking-tight leading-snug group-hover:text-blue-600 transition-colors">
                                    <a href="{{ route('public.news.detail', $featuredArticle->slug) }}">
                                        {{ $featuredArticle->title }}
                                    </a>
                                </h3>

                                <p class="text-sm text-slate-600 mt-3.5 leading-relaxed line-clamp-3">
                                    {{ $featuredArticle->summary ?? \Illuminate\Support\Str::limit(strip_tags($featuredArticle->content), 180) }}
                                </p>
                            </div>

                            <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <a href="{{ $featuredArticle->author_url }}" class="text-xs font-semibold text-slate-900 hover:text-blue-600 transition-colors block truncate">
                                        {{ $featuredArticle->author_name }}
                                    </a>
                                    <span class="text-[11px] text-slate-400">{{ $featuredArticle->formatted_date }}</span>
                                </div>
                                <a href="{{ route('public.news.detail', $featuredArticle->slug) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-950 hover:text-blue-600 transition-colors shrink-0">
                                    <span>Baca Ulasan</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endif

                <!-- Editorial 3-Column Grid -->
                @if($gridArticles->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($gridArticles as $index => $art)
                            <article data-reveal data-delay="{{ ($index % 3) * 70 }}"
                                     class="editorial-card rounded-2xl overflow-hidden flex flex-col justify-between group hover:-translate-y-1">
                                <div>
                                    <a href="{{ route('public.news.detail', $art->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                                        <img src="{{ $art->safe_thumbnail }}" alt="{{ $art->title }}" loading="lazy"
                                             class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]">
                                    </a>
                                    <div class="p-5 sm:p-6">
                                        <div class="flex items-center justify-between gap-2 text-[11px] text-slate-500 mb-2.5">
                                            <span class="font-medium text-blue-700">{{ $art->category_label }}</span>
                                            <span class="font-mono text-slate-400">{{ $art->reading_time }}</span>
                                        </div>
                                        <h3 class="text-[16px] font-bold text-slate-950 tracking-tight leading-snug line-clamp-2 group-hover:text-blue-600 transition-colors">
                                            <a href="{{ route('public.news.detail', $art->slug) }}">
                                                {{ $art->title }}
                                            </a>
                                        </h3>
                                        <p class="text-[13px] text-slate-600 mt-2.5 leading-relaxed line-clamp-2">
                                            {{ $art->summary ?? \Illuminate\Support\Str::limit(strip_tags($art->content), 140) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                    <a href="{{ $art->author_url }}" class="font-medium text-slate-600 hover:text-slate-950 transition-colors truncate">
                                        {{ $art->author_name }}
                                    </a>
                                    <span class="text-slate-400 shrink-0">{{ $art->formatted_date }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endif

        </div>
    </section>

    <!-- ================================================================ -->
    <!-- SECTION 03: Kurikulum Berjenjang (01 — 04 Progression Track)     -->
    <!-- ================================================================ -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 sm:mb-12">
            <div class="max-w-2xl">
                <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-600 font-semibold block mb-2.5">
                    03 / Kurikulum Terstruktur
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-950 tracking-[-0.03em] leading-tight">
                    Jalur belajar bertahap dari dasar hingga proyek mandiri.
                </h2>
            </div>
            <a href="{{ route('public.learning') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 hover:text-blue-600 transition-colors group shrink-0">
                <span>Lihat Silabus Lengkap</span>
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @php
                $tracks = [
                    [
                        'num' => '01',
                        'tag' => 'Struktur Web',
                        'title' => 'HTML5 Semantik',
                        'desc' => 'Kerangka dokumen standar, tag semantik (header, main, article), formulir aksesibel, dan struktur tabel data.',
                        'modul' => route('public.learning') . '#modul-html',
                        'try' => route('public.playground') . '?challenge=html_struktur',
                    ],
                    [
                        'num' => '02',
                        'tag' => 'Tata Letak',
                        'title' => 'CSS3 Modern Layout',
                        'desc' => 'Penguasaan Flexbox, CSS Grid responsif, custom properties, tipografi adaptif, dan transisi antarmuka yang halus.',
                        'modul' => route('public.learning') . '#modul-css',
                        'try' => route('public.playground') . '?challenge=css_flexbox',
                    ],
                    [
                        'num' => '03',
                        'tag' => 'Logika & DOM',
                        'title' => 'JavaScript Interaktif',
                        'desc' => 'Manipulasi DOM, event listener, validasi formulir real-time tanpa library, dan pengolahan data asinkron.',
                        'modul' => route('public.learning') . '#modul-js',
                        'try' => route('public.playground') . '?challenge=js_dom',
                    ],
                    [
                        'num' => '04',
                        'tag' => 'Proyek Nyata',
                        'title' => '10 Level Tantangan',
                        'desc' => 'Uji kompetensi berjenjang dari kartu profil, formulir pendaftaran, kalkulator interaktif, hingga aplikasi mini.',
                        'modul' => route('public.learning') . '#modul-proyek',
                        'try' => route('public.playground'),
                    ],
                ];
            @endphp

            @foreach($tracks as $idx => $track)
                <div data-reveal data-delay="{{ $idx * 70 }}"
                     class="editorial-card rounded-2xl p-6 flex flex-col justify-between hover:-translate-y-1 group">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <span class="font-mono text-xs font-bold text-slate-950 bg-slate-100 border border-slate-200/90 px-2.5 py-1 rounded-md">
                                {{ $track['num'] }}
                            </span>
                            <span class="font-mono text-[11px] text-slate-400 uppercase tracking-wider">
                                {{ $track['tag'] }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-slate-950 tracking-tight group-hover:text-blue-600 transition-colors">
                            {{ $track['title'] }}
                        </h3>
                        <p class="text-[13px] text-slate-600 mt-2.5 leading-relaxed">
                            {{ $track['desc'] }}
                        </p>
                    </div>
                    <div class="pt-5 mt-6 border-t border-slate-100 flex items-center justify-between text-xs">
                        <a href="{{ $track['modul'] }}" class="font-semibold text-slate-900 hover:text-blue-600 transition-colors">
                            Buka Modul
                        </a>
                        <a href="{{ $track['try'] }}" class="font-mono text-[11px] text-slate-500 hover:text-blue-600 transition-colors">
                            Uji Kode →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ================================================================ -->
    <!-- SECTION 04: Ekosistem Vokasi & Akun Pembelajar (Unified Dark)    -->
    <!-- ================================================================ -->
    <section class="bg-[#0B0F19] text-white py-16 sm:py-24 border-y border-slate-800/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div data-reveal class="max-w-2xl mb-12">
                <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-400 font-semibold block mb-2.5">
                    04 / Ekosistem Vokasi Terpadu
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-[-0.03em] leading-tight text-white">
                    Menghubungkan ruang praktik siswa dengan sistem perangkat ajar guru.
                </h2>
                <p class="text-sm sm:text-base text-slate-400 mt-3 leading-relaxed">
                    Dua platform saling melengkapi yang dirancang langsung dari kebutuhan nyata sekolah kejuruan di Indonesia.
                </p>
            </div>

            <!-- 2 Core Ecosystem Products -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">

                <!-- Product 1: vxai.online -->
                <div data-reveal data-delay="40" data-spotlight
                     class="spotlight-surface rounded-2xl bg-white/[0.03] border border-white/10 p-7 sm:p-8 flex flex-col justify-between">
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs text-blue-300 bg-blue-500/10 border border-blue-400/20 px-2.5 py-1 rounded-md">
                                vxai.online
                            </span>
                            <span class="text-xs text-slate-400">Platform Siswa &amp; Publik</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                            VxAI Coding Lab &amp; Sandbox
                        </h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Laboratorium koding mandiri langsung di peramban. Dirancang agar siswa SMK maupun pemula dapat berlatih HTML5, CSS3, dan JavaScript tanpa kendala spesifikasi perangkat.
                        </p>
                        <ul class="space-y-2 pt-2 text-[13px] text-slate-300">
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-emerald-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>10 level tantangan terstruktur dari struktur web hingga proyek interaktif</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-emerald-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>Sertifikat digital kelulusan 10 level dengan nomor verifikasi unik</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-emerald-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>Papan peringkat berbasis XP &amp; evaluasi langsung dari guru pengampu</span>
                            </li>
                        </ul>
                    </div>

                    <div class="relative z-10 pt-6 mt-7 border-t border-white/10 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('public.playground') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold transition-colors">
                                <span>Buka Playground</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                            <a href="{{ route('public.leaderboard') }}" class="px-3.5 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-200 text-xs font-medium transition-colors">
                                Peringkat
                            </a>
                        </div>
                        <a href="{{ route('public.certificate') }}" class="text-xs text-slate-400 hover:text-white transition-colors">
                            Format Sertifikat →
                        </a>
                    </div>
                </div>

                <!-- Product 2: guru.vxai.online -->
                <div data-reveal data-delay="100" data-spotlight
                     class="spotlight-surface rounded-2xl bg-white/[0.03] border border-white/10 p-7 sm:p-8 flex flex-col justify-between">
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs text-indigo-300 bg-indigo-500/10 border border-indigo-400/20 px-2.5 py-1 rounded-md">
                                guru.vxai.online
                            </span>
                            <span class="text-xs text-slate-400">Platform Pendidik Vokasi</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                            Sistem Perangkat Ajar SMK 2026
                        </h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Otomatisasi penyusunan perangkat ajar berbasis <em>Pure Expert System</em> dan pendekatan <em>Deep Learning 3M</em> karya Vicky Koroh untuk membantu guru SMK menyusun administrasi Kurikulum Merdeka secara cepat dan presisi.
                        </p>
                        <ul class="space-y-2 pt-2 text-[13px] text-slate-300">
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-indigo-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>Selaras regulasi BSKAP 046/2025 &amp; Permendikdasmen 13/2025</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-indigo-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>Generator soal dan kisi-kisi resmi matriks 8 kolom standar</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-indigo-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <span>Ekspor dokumen siap cetak Word (.docx) &amp; PDF lengkap kop sekolah</span>
                            </li>
                        </ul>
                    </div>

                    <div class="relative z-10 pt-6 mt-7 border-t border-white/10 flex flex-wrap items-center justify-between gap-3">
                        <a href="https://guru.vxai.online" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white text-slate-950 hover:bg-slate-200 text-xs font-semibold transition-colors">
                            <span>Kunjungi guru.vxai.online</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                        </a>
                        <a href="https://guru.vxai.online/generator" target="_blank" rel="noopener noreferrer" class="text-xs text-indigo-300 hover:text-white transition-colors">
                            Coba Generator Gratis →
                        </a>
                    </div>
                </div>

            </div>

            <!-- 4 Account & Certification Capabilities (Compact Architectural Strip) -->
            <div data-reveal data-delay="140" class="rounded-2xl border border-white/10 bg-white/[0.02] p-6 sm:p-7">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pb-6 border-b border-white/10">
                    <div class="space-y-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 0 0 4.5 4.5H18a3.75 3.75 0 0 0 1.332-7.257 3 3 0 0 0-3.758-3.848 5.25 5.25 0 0 0-10.233 2.33A4.502 4.502 0 0 0 2.25 15Z"/></svg>
                        <h4 class="text-sm font-semibold text-white">Simpan Progres Cloud</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">Lanjutkan latihan koding dari ponsel maupun komputer lab sekolah tanpa kehilangan baris kode.</p>
                    </div>
                    <div class="space-y-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
                        <h4 class="text-sm font-semibold text-white">Sertifikat Terverifikasi</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">Selesaikan 10 level tantangan dan cetak sertifikat kelulusan ber-ID unik untuk portofolio.</p>
                    </div>
                    <div class="space-y-2">
                        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0"/></svg>
                        <h4 class="text-sm font-semibold text-white">Poin XP &amp; Peringkat</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">Kumpulkan skor pengalaman setiap menuntaskan tantangan dan pantau posisi di leaderboard.</p>
                    </div>
                    <div class="space-y-2">
                        <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342"/></svg>
                        <h4 class="text-sm font-semibold text-white">Evaluasi Guru Pengampu</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">Pengiriman tugas terhubung ke panel guru kejuruan untuk penilaian dan umpan balik kode.</p>
                    </div>
                </div>

                <div class="pt-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <p class="text-xs sm:text-sm text-slate-300">
                        Sudah terdaftar sebagai siswa atau guru kejuruan? Masuk untuk menyinkronkan progres Anda.
                    </p>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white/10 hover:bg-blue-600 text-white text-xs font-semibold transition-colors shrink-0">
                        <span>Masuk ke Akun</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ================================================================ -->
    <!-- SECTION 05: Suara Komunitas SMK NTT & Clean Final CTA            -->
    <!-- ================================================================ -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div data-reveal class="max-w-2xl mb-10 sm:mb-12">
            <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-600 font-semibold block mb-2.5">
                05 / Komunitas Vokasi NTT
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-950 tracking-[-0.03em] leading-tight">
                Digunakan oleh siswa dan pendidik SMK di Nusa Tenggara Timur.
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-14">
            @php
                $voices = [
                    [
                        'initials' => 'MS',
                        'name' => 'Mario Da Silva',
                        'role' => 'XI RPL • SMKN 2 Kupang',
                        'quote' => 'Di rumah saya hanya punya smartphone, tapi lewat VxAI Coding Lab saya tetap bisa latihan HTML dan CSS langsung di browser tanpa instalasi tambahan.',
                    ],
                    [
                        'initials' => 'MW',
                        'name' => 'Maria Angelia Watu',
                        'role' => 'XII TJKT • SMKN 1 Ende',
                        'quote' => 'Tantangan 10 levelnya tersusun runtut mulai dari kartu profil, formulir kontak, hingga kalkulator interaktif. Belajar error sintaks jadi jauh lebih cepat.',
                    ],
                    [
                        'initials' => 'FB',
                        'name' => 'Fransiskus X. Bapa',
                        'role' => 'XI DKV/Web • SMKN 1 Maumere',
                        'quote' => 'Modul CSS Flexbox dan Grid sangat membantu persiapan UKK. Kami langsung menguji tata letak responsif secara real-time untuk berbagai ukuran layar.',
                    ],
                    [
                        'initials' => 'YN',
                        'name' => 'Yohanis B. Ndun, S.Pd',
                        'role' => 'Guru TIK • Pembina MGMP SMK NTT',
                        'quote' => 'Sinergi vxai.online untuk praktikum siswa dan guru.vxai.online untuk perangkat ajar Kurikulum Merdeka membuat guru lebih fokus membimbing di lab.',
                    ],
                ];
            @endphp

            @foreach($voices as $idx => $v)
                <figure data-reveal data-delay="{{ $idx * 60 }}" class="editorial-card rounded-2xl p-6 flex flex-col justify-between">
                    <div>
                        <svg class="w-5 h-5 text-slate-300 mb-3" fill="currentColor" viewBox="0 0 24 24"><path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 0 1-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 0 1-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179z"/></svg>
                        <blockquote class="text-[13px] text-slate-600 leading-relaxed">
                            "{{ $v['quote'] }}"
                        </blockquote>
                    </div>
                    <figcaption class="pt-4 mt-5 border-t border-slate-100 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-slate-900 text-white font-mono text-[11px] font-semibold flex items-center justify-center shrink-0">
                            {{ $v['initials'] }}
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-900 truncate">{{ $v['name'] }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $v['role'] }}</div>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <!-- Clean Final Call to Action -->
        <div data-reveal class="rounded-2xl bg-white border border-slate-200/90 p-7 sm:p-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="max-w-xl">
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-950 tracking-tight">
                    Siap menulis baris kode pertama Anda hari ini?
                </h3>
                <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                    Seluruh modul panduan dan editor kode interaktif terbuka gratis tanpa hambatan registrasi.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto shrink-0">
                <a href="{{ route('public.playground') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-950 hover:bg-blue-600 text-white text-sm font-semibold transition-colors">
                    <span>Mulai di Playground</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('public.learning') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-800 text-sm font-semibold transition-colors">
                    <span>Buka Kurikulum</span>
                </a>
            </div>
        </div>

        <!-- Banner AdSense di Halaman Utama (Hanya jika slot resmi telah dikonfigurasi) -->
        @if(isset($settings['adsense_status']) && $settings['adsense_status'] === 'true' && !empty($settings['adsense_client_id']) && !empty($settings['adsense_slot_main']) && $settings['adsense_slot_main'] !== '1234567890')
            <div class="max-w-5xl mx-auto mt-10 text-center overflow-hidden">
                <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="{{ $settings['adsense_client_id'] }}"
                     data-ad-slot="{{ $settings['adsense_slot_main'] }}"
                     data-ad-format="auto"
                     data-full-width-responsive="true"></ins>
                <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>
        @endif

    </section>

</main>
@endsection

@push('scripts')
<script>
    (function () {
        const PRESETS = {
            counter: {
                html: '<div class="card">\n  <span class="badge">LEVEL 01 • INTERAKTIF</span>\n  <h3>Halo Talenta Digital!</h3>\n  <p>Ubah teks ini di editor kiri atau tekan tombol di bawah.</p>\n  <button id="btn">Skor: <strong id="val">0</strong></button>\n</div>',
                css: 'body { font-family: system-ui, sans-serif; padding: 20px; background: #f8fafc; margin: 0; }\n.card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; }\n.badge { font-size: 10px; font-weight: 700; color: #2563eb; letter-spacing: .06em; }\nh3 { margin: 8px 0 6px; font-size: 16px; color: #0f172a; }\np { margin: 0 0 14px; font-size: 12.5px; color: #475569; line-height: 1.5; }\nbutton { background: #0f172a; color: #fff; border: 0; padding: 8px 14px; border-radius: 8px; font-size: 12px; cursor: pointer; }\nbutton:hover { background: #2563eb; }',
                js: 'let skor = 0;\nconst btn = document.getElementById("btn");\nconst val = document.getElementById("val");\nbtn.addEventListener("click", () => {\n  skor += 10;\n  val.textContent = skor + " XP";\n});'
            },
            profile: {
                html: '<div class="profile">\n  <div class="avatar">VK</div>\n  <div>\n    <h3>Siswa RPL SMK</h3>\n    <p>Front-End & AI Explorer</p>\n  </div>\n  <span class="status">Aktif</span>\n</div>',
                css: 'body { font-family: system-ui, sans-serif; padding: 20px; background: #f8fafc; margin: 0; }\n.profile { display: flex; align-items: center; gap: 12px; background: #fff; border: 1px solid #e2e8f0; padding: 14px; border-radius: 14px; }\n.avatar { width: 40px; height: 40px; border-radius: 10px; background: #0f172a; color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 13px; }\nh3 { margin: 0; font-size: 14px; color: #0f172a; }\np { margin: 2px 0 0; font-size: 12px; color: #64748b; }\n.status { margin-left: auto; font-size: 11px; font-weight: 600; color: #047857; background: #ecfdf5; padding: 4px 8px; border-radius: 99px; }',
                js: '// Coba ubah teks nama atau warna .avatar di tab HTML/CSS!'
            },
            grid: {
                html: '<div class="grid">\n  <div class="box">HTML5</div>\n  <div class="box">CSS Grid</div>\n  <div class="box">JS DOM</div>\n  <div class="box">AI Lab</div>\n</div>',
                css: 'body { font-family: system-ui, sans-serif; padding: 20px; background: #f8fafc; margin: 0; }\n.grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }\n.box { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; text-align: center; font-weight: 700; font-size: 12.5px; color: #0f172a; transition: transform .2s, border-color .2s; }\n.box:hover { transform: translateY(-2px); border-color: #2563eb; color: #2563eb; }',
                js: '// Ubah grid-template-columns menjadi repeat(3, 1fr) di tab style.css!'
            }
        };

        const editor = document.getElementById('hero-code-input');
        const frame = document.getElementById('hero-live-frame');
        const presetSelect = document.getElementById('hero-preset-select');
        const resetBtn = document.getElementById('hero-reset-btn');
        const renderMsEl = document.getElementById('hero-render-ms');
        const tabsContainer = document.getElementById('hero-sandbox-tabs');
        const indicator = document.getElementById('hero-tab-indicator');
        const tabButtons = document.querySelectorAll('.hero-tab-btn');

        if (!editor || !frame) return;

        let activePreset = 'counter';
        let activeTab = 'html';
        let state = Object.assign({}, PRESETS[activePreset]);

        function moveIndicator(btn) {
            if (!btn || !indicator || !tabsContainer) return;
            const cRect = tabsContainer.getBoundingClientRect();
            const bRect = btn.getBoundingClientRect();
            indicator.style.width = bRect.width + 'px';
            indicator.style.transform = 'translateX(' + (bRect.left - cRect.left) + 'px)';
        }

        function setTab(tabName) {
            activeTab = tabName;
            editor.value = state[activeTab] || '';
            tabButtons.forEach(function (btn) {
                const isActive = btn.getAttribute('data-tab') === tabName;
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('font-medium', isActive);
                btn.classList.toggle('text-slate-400', !isActive);
                if (isActive) moveIndicator(btn);
            });
        }

        function renderPreview() {
            const t0 = performance.now();
            const doc = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>' +
                (state.css || '') +
                '</style></head><body>' +
                (state.html || '') +
                '<script>try{' + (state.js || '') + '}catch(e){}<\/script></body></html>';
            frame.srcdoc = doc;
            const elapsed = Math.max(1, Math.round(performance.now() - t0));
            if (renderMsEl) renderMsEl.textContent = elapsed + ' ms';
        }

        let debounceTimer = null;
        editor.addEventListener('input', function () {
            state[activeTab] = editor.value;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(renderPreview, 140);
        });

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                setTab(btn.getAttribute('data-tab'));
            });
        });

        if (presetSelect) {
            presetSelect.addEventListener('change', function () {
                activePreset = presetSelect.value;
                state = Object.assign({}, PRESETS[activePreset]);
                setTab(activeTab);
                renderPreview();
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                state = Object.assign({}, PRESETS[activePreset]);
                setTab(activeTab);
                renderPreview();
            });
        }

        window.addEventListener('resize', function () {
            const activeBtn = document.querySelector('.hero-tab-btn[data-tab="' + activeTab + '"]');
            moveIndicator(activeBtn);
        });

        setTab('html');
        renderPreview();
    })();
</script>
@endpush

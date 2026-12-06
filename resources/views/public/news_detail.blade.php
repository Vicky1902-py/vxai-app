@extends('layouts.public')

@php
    $ogThumb = route('public.news.og-image', $article->slug);
    $rawSummary = !empty($article->summary) ? $article->summary : strip_tags($article->content);
    $cleanDesc = trim(preg_replace('/\s+/', ' ', strip_tags($rawSummary)));
    $ogDesc = \Illuminate\Support\Str::limit($cleanDesc, 180);
    $canonicalUrl = route('public.news.detail', $article->slug);
@endphp

@section('title', $article->title . ' - ' . ($settings['app_name'] ?? 'VxAI Coding Lab'))
@section('meta_description', $ogDesc)
@section('canonical_url', $canonicalUrl)

@section('og_type', 'article')
@section('og_url', $canonicalUrl)
@section('og_title', $article->title)
@section('og_description', $ogDesc)
@section('og_image', $ogThumb)
@section('og_image_type', 'image/jpeg')

@section('reading_progress')
    <div aria-hidden="true" class="h-[2px] w-full bg-slate-200/60 overflow-hidden">
        <div id="reading-progress-bar" class="h-full w-full bg-blue-600 origin-left" style="transform: scaleX(0);"></div>
    </div>
@endsection

@section('extra_meta')
    @if($article->published_at)
        <meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}">
    @endif
    <meta property="article:author" content="{{ $article->author_name ?? 'Redaksi VxAI' }}">
    <meta property="article:section" content="{{ $article->category_label }}">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "TechArticle",
      "headline": {!! json_encode($article->title, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!},
      "image": [{!! json_encode($article->safe_thumbnail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}],
      "datePublished": "{{ ($article->published_at ?? $article->created_at)->toIso8601String() }}",
      "dateModified": "{{ $article->updated_at->toIso8601String() }}",
      "author": {
        "@type": "Person",
        "name": {!! json_encode($article->author_name ?? 'Vicky Koroh', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!},
        "jobTitle": "Lead Developer & Technology Researcher",
        "url": {!! json_encode($article->author_url, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
      },
      "publisher": {
        "@type": "Organization",
        "name": {!! json_encode($settings['app_name'] ?? 'VxAI Coding Lab', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!},
        "logo": {
          "@type": "ImageObject",
          "url": {!! json_encode(!empty($settings['app_logo']) ? asset($settings['app_logo']) : asset('favicon.ico'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
        }
      },
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": {!! json_encode($canonicalUrl, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
      },
      "description": {!! json_encode($ogDesc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    }
    </script>
@endsection

@push('styles')
<style>
    /* Editorial Article Typography */
    .article-body {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        color: #1E293B;
        font-size: 1.03125rem;
        line-height: 1.85;
    }
    .article-body h2 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #09090B;
        margin-top: 2.5rem;
        margin-bottom: 1rem;
        letter-spacing: -0.028em;
        line-height: 1.3;
    }
    .article-body h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #0F172A;
        margin-top: 1.85rem;
        margin-bottom: 0.75rem;
        letter-spacing: -0.018em;
        line-height: 1.4;
    }
    .article-body p {
        margin-bottom: 1.35rem;
    }
    .article-body ul, .article-body ol {
        margin-bottom: 1.5rem;
        padding-left: 1.5rem;
    }
    .article-body ul { list-style-type: disc; }
    .article-body ol { list-style-type: decimal; }
    .article-body li { margin-bottom: 0.5rem; }
    .article-body blockquote {
        border-left: 3px solid #2563EB;
        background-color: #F8FAFC;
        padding: 1.15rem 1.4rem;
        margin: 1.75rem 0;
        border-radius: 0 0.75rem 0.75rem 0;
        color: #334155;
    }
    .article-body pre {
        position: relative;
        background-color: #0B0F19;
        color: #E2E8F0;
        padding: 1.25rem 1.35rem;
        border-radius: 0.85rem;
        border: 1px solid rgba(255, 255, 255, 0.08);
        overflow-x: auto;
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        font-size: 0.84rem;
        line-height: 1.65;
        margin: 1.65rem 0;
    }
    .article-body code:not(pre code) {
        background-color: #F1F5F9;
        color: #1D4ED8;
        padding: 0.15rem 0.4rem;
        border-radius: 0.35rem;
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        font-size: 0.86em;
        font-weight: 500;
    }
    .article-body img {
        border-radius: 0.9rem;
        margin: 1.85rem auto;
        max-width: 100%;
        height: auto;
        border: 1px solid rgba(226, 232, 240, 0.9);
    }
    .article-body table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.5rem 0;
        font-size: 0.875rem;
        display: block;
        overflow-x: auto;
    }
    .article-body th, .article-body td {
        border: 1px solid #E2E8F0;
        padding: 0.65rem 0.85rem;
        text-align: left;
    }
    .article-body th {
        background: #F8FAFC;
        font-weight: 700;
        color: #0F172A;
    }
    .article-body iframe {
        max-width: 100%;
        border-radius: 0.85rem;
    }
    .code-copy-btn {
        position: absolute;
        top: 0.65rem;
        right: 0.65rem;
        background: rgba(255, 255, 255, 0.08);
        color: #CBD5E1;
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 0.45rem;
        padding: 0.25rem 0.55rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 180ms ease, color 180ms ease;
    }
    .code-copy-btn:hover {
        background: rgba(59, 130, 246, 0.28);
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-slate-500 overflow-x-auto whitespace-nowrap no-scrollbar">
        <a href="{{ route('home') }}" class="hover:text-slate-950 transition-colors">Beranda</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('public.news') }}" class="hover:text-slate-950 transition-colors">Artikel</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('public.news', ['kategori' => $article->category]) }}" class="text-slate-700 hover:text-blue-600 transition-colors">
            {{ $article->category_label }}
        </a>
    </nav>

    <!-- Editorial Header -->
    <header class="space-y-5">
        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
            <span class="font-mono text-[11px] uppercase tracking-wider font-semibold text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-0.5 rounded-md">
                {{ $article->category_label }}
            </span>
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <span>{{ $article->reading_time }}</span>
            </span>
            <span class="text-slate-300">•</span>
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                <span>{{ number_format($article->views_count) }} pembaca</span>
            </span>
        </div>

        <h1 class="text-2xl sm:text-4xl lg:text-[2.65rem] font-extrabold text-slate-950 leading-[1.15] tracking-[-0.03em]">
            {{ $article->title }}
        </h1>

        <!-- Author & Share Bar -->
        <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-200/80 text-xs">
            <div class="flex items-center gap-3">
                <a href="{{ $article->author_url }}" class="w-9 h-9 rounded-full bg-slate-950 text-white flex items-center justify-center font-mono font-semibold text-xs hover:bg-blue-600 transition-colors" title="Profil Penulis">
                    {{ strtoupper(substr($article->author_name ?? 'V', 0, 1)) }}
                </a>
                <div>
                    <a href="{{ $article->author_url }}" class="font-semibold text-slate-950 hover:text-blue-600 transition-colors block">
                        {{ $article->author_name }}
                    </a>
                    <div class="text-[11px] text-slate-500">{{ $article->formatted_full_date }}</div>
                </div>
            </div>

            <div class="flex items-center gap-1.5">
                <span class="text-[11px] font-medium text-slate-400 mr-1 hidden sm:inline">Bagikan</span>
                <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . $canonicalUrl) }}" target="_blank" rel="noopener noreferrer"
                   class="w-8 h-8 rounded-lg bg-white hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 border border-slate-200/90 flex items-center justify-center transition-colors" title="Bagikan ke WhatsApp" aria-label="Bagikan ke WhatsApp">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($canonicalUrl) }}" target="_blank" rel="noopener noreferrer"
                   class="w-8 h-8 rounded-lg bg-white hover:bg-blue-50 text-slate-600 hover:text-blue-700 border border-slate-200/90 flex items-center justify-center transition-colors" title="Bagikan ke Facebook" aria-label="Bagikan ke Facebook">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13v-1.5c0-.28.22-.5.5-.5z"/></svg>
                </a>
                <button type="button" onclick="salinTautan()"
                        class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-600 hover:text-slate-950 border border-slate-200/90 flex items-center justify-center transition-colors" title="Salin Tautan" aria-label="Salin Tautan">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Gambar Sampul -->
    <figure class="rounded-2xl overflow-hidden border border-slate-200/90 bg-slate-100">
        <img src="{{ $article->safe_thumbnail }}" alt="{{ $article->title }}" class="w-full max-h-[460px] object-cover">
    </figure>

    <!-- Ringkasan / Lead -->
    @if($article->summary && trim(strtolower($article->summary)) !== trim(strtolower($article->title)))
        <div class="bg-white border border-slate-200/90 border-l-4 border-l-blue-600 p-5 sm:p-6 rounded-r-xl text-slate-700 font-medium text-sm sm:text-base leading-relaxed">
            {{ $article->summary }}
        </div>
    @endif

    <!-- Banner AdSense Tengah -->
    @if(isset($settings['adsense_status']) && $settings['adsense_status'] === 'true' && !empty($settings['adsense_client_id']) && !empty($settings['adsense_slot_in_article']) && $settings['adsense_slot_in_article'] !== '1234567890')
        <div class="my-6 text-center overflow-hidden rounded-xl">
            <ins class="adsbygoogle"
                 style="display:block; text-align:center;"
                 data-ad-layout="in-article"
                 data-ad-format="fluid"
                 data-ad-client="{{ $settings['adsense_client_id'] }}"
                 data-ad-slot="{{ $settings['adsense_slot_in_article'] }}"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
    @endif

    <!-- Konten Artikel Lengkap -->
    <main class="article-body bg-white p-6 sm:p-10 rounded-2xl border border-slate-200/90">
        {!! $article->formatted_content !!}
    </main>

    <!-- Kotak Penulis & Kredibilitas E-E-A-T -->
    <section data-reveal class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/90 space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ $article->author_url }}" class="w-12 h-12 rounded-xl bg-slate-950 text-white flex items-center justify-center font-mono font-bold text-base shrink-0 hover:bg-blue-600 transition-colors" title="Lihat Profil Lengkap">
                    {{ strtoupper(substr($article->author_name ?? 'V', 0, 1)) }}
                </a>
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="{{ $article->author_url }}" class="font-bold text-slate-950 text-base hover:text-blue-600 transition-colors">
                            {{ $article->author_name ?? 'Vicky Koroh' }}
                        </a>
                        <span class="font-mono text-[10px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200/80">
                            Penulis Terverifikasi
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">
                        Software Engineer, Pendidik Vokasi SMK NTT &amp; Pengembang guru.vxai.online
                    </p>
                </div>
            </div>
            <a href="{{ $article->author_url }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200/80 text-slate-900 text-xs font-semibold transition-colors shrink-0">
                <span>Profil &amp; Portofolio</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed pt-3 border-t border-slate-100">
            Setiap materi dan contoh kode pada artikel ini ditulis melalui riset langsung dan pengujian teknis agar menyajikan panduan orisinal, akurat, dan siap dipraktikkan oleh pelajar maupun praktisi.
        </p>
        <div class="flex flex-wrap items-center gap-4 pt-1 text-[11px] text-slate-500 font-medium">
            <span class="inline-flex items-center gap-1.5 text-emerald-700">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                <span>Ditinjau &amp; Teruji Teknis</span>
            </span>
            <span class="inline-flex items-center gap-1.5 text-slate-600">
                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                <span>Standar Editorial E-E-A-T</span>
            </span>
            <span class="text-slate-400">Diperbarui {{ $article->formatted_date }}</span>
        </div>
    </section>

    <!-- Banner Praktik Langsung ke Playground -->
    <section data-reveal data-spotlight class="spotlight-surface bg-[#0B0F19] rounded-2xl p-6 sm:p-8 text-white border border-slate-800/90 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div class="relative z-10 space-y-1.5">
            <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-400 font-semibold">Praktik Langsung</span>
            <h3 class="text-lg sm:text-xl font-bold tracking-tight">Uji kode dari artikel ini di Live Playground</h3>
            <p class="text-xs sm:text-sm text-slate-400 max-w-md leading-relaxed">
                Tulis HTML, CSS, dan JavaScript langsung di peramban tanpa instalasi perangkat lunak tambahan.
            </p>
        </div>
        <a href="{{ route('public.playground') }}" class="relative z-10 inline-flex items-center gap-2 bg-white hover:bg-blue-50 text-slate-950 font-semibold px-5 py-2.5 rounded-xl transition-colors shrink-0 text-xs sm:text-sm">
            <span>Buka Live Playground</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </a>
    </section>

    <!-- Banner AdSense Bawah -->
    @if(isset($settings['adsense_status']) && $settings['adsense_status'] === 'true' && !empty($settings['adsense_client_id']) && !empty($settings['adsense_slot_bottom']) && $settings['adsense_slot_bottom'] !== '1234567890')
        <div class="my-6 text-center overflow-hidden rounded-xl">
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="{{ $settings['adsense_client_id'] }}"
                 data-ad-slot="{{ $settings['adsense_slot_bottom'] }}"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
    @endif

    <!-- Artikel Terkait -->
    @if($relatedArticles->count() > 0)
        <section class="pt-6 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                <h3 class="text-base sm:text-lg font-extrabold text-slate-950 tracking-tight">
                    Artikel Terkait Lainnya
                </h3>
                <a href="{{ route('public.news', ['kategori' => $article->category]) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                    Lihat Semua →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($relatedArticles as $rel)
                    <a href="{{ route('public.news.detail', $rel->slug) }}" class="editorial-card rounded-2xl overflow-hidden hover:-translate-y-1 flex flex-col justify-between group">
                        <div>
                            <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                                <img src="{{ $rel->safe_thumbnail }}" alt="{{ $rel->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                            <div class="p-4 space-y-2">
                                <span class="text-[11px] font-semibold text-blue-700">
                                    {{ $rel->category_label }}
                                </span>
                                <h4 class="font-bold text-sm text-slate-950 group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug">
                                    {{ $rel->title }}
                                </h4>
                            </div>
                        </div>
                        <div class="px-4 py-3 text-[11px] text-slate-400 flex items-center justify-between border-t border-slate-100">
                            <span>{{ $rel->formatted_date }}</span>
                            <span class="text-slate-700 font-semibold group-hover:text-blue-600 transition-colors">Baca →</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</article>

@push('scripts')
<script>
    function salinTautan() {
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(window.location.href).then(function () {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-50 bg-slate-950 border border-white/15 text-white px-4 py-2.5 rounded-xl shadow-xl text-xs font-medium flex items-center gap-2 transition-all duration-300';
            toast.innerHTML = '<svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg><span>Tautan artikel berhasil disalin</span>';
            document.body.appendChild(toast);
            setTimeout(function () {
                toast.style.opacity = '0';
                toast.style.transform = 'translate(-50%, 8px)';
                setTimeout(function () { toast.remove(); }, 280);
            }, 2600);
        }).catch(function () {});
    }

    // Auto-inject tombol "Salin" pada setiap blok kode <pre> di dalam artikel
    (function () {
        document.querySelectorAll('.article-body pre').forEach(function (pre) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'code-copy-btn';
            btn.textContent = 'Salin';
            btn.addEventListener('click', function () {
                const codeEl = pre.querySelector('code');
                const text = (codeEl ? codeEl.innerText : pre.innerText).replace(/^Salin\s*/, '');
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(text).then(function () {
                        btn.textContent = 'Tersalin';
                        setTimeout(function () { btn.textContent = 'Salin'; }, 1800);
                    }).catch(function () {});
                }
            });
            pre.appendChild(btn);
        });
    })();
</script>
@endpush
@endsection

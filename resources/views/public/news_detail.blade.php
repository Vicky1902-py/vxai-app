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
    /* Styling Format Artikel untuk Keterbacaan Optimal & Kenyamanan Mata */
    .article-body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
        font-size: 1.0625rem;
        line-height: 1.85;
    }
    .article-body h2 {
        font-size: 1.625rem;
        font-weight: 800;
        color: #0f172a;
        margin-top: 2.25rem;
        margin-bottom: 1rem;
        letter-spacing: -0.025em;
        line-height: 1.35;
    }
    .article-body h3 {
        font-size: 1.275rem;
        font-weight: 700;
        color: #1e293b;
        margin-top: 1.75rem;
        margin-bottom: 0.75rem;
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
        border-left: 4px solid #2563eb;
        background-color: #f8fafc;
        padding: 1.25rem 1.5rem;
        margin: 1.75rem 0;
        border-radius: 0 1rem 1rem 0;
        font-style: italic;
        color: #334155;
    }
    .article-body pre {
        background-color: #0f172a;
        color: #38bdf8;
        padding: 1.25rem;
        border-radius: 1rem;
        overflow-x: auto;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.875rem;
        margin: 1.5rem 0;
    }
    .article-body code:not(pre code) {
        background-color: #f1f5f9;
        color: #2563eb;
        padding: 0.2rem 0.4rem;
        border-radius: 0.375rem;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.875em;
        font-weight: 600;
    }
    .article-body img {
        border-radius: 1.25rem;
        margin: 1.75rem auto;
        max-width: 100%;
        height: auto;
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.08);
    }
    /* Responsivitas Video YouTube & Iframe */
    .article-body iframe {
        max-width: 100%;
        border-radius: 1rem;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    <!-- Breadcrumb Navigasi -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 overflow-x-auto whitespace-nowrap">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('public.news') }}" class="hover:text-blue-600 transition">Berita & Tips</a>
        <span>/</span>
        <a href="{{ route('public.news', ['kategori' => $article->category]) }}" class="hover:text-blue-600 transition">
            {{ $article->category_label }}
        </a>
    </nav>

    <!-- Header Artikel -->
    <header class="space-y-4">
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="px-3.5 py-1 rounded-full text-xs font-bold border {{ $article->category_badge_classes }}">
                {{ $article->category_icon }} {{ $article->category_label }}
            </span>
            <span class="text-xs text-slate-400">•</span>
            <span class="text-xs font-semibold text-slate-500">⏱️ {{ $article->reading_time }}</span>
            <span class="text-xs text-slate-400">•</span>
            <span class="text-xs font-semibold text-slate-500">👁️ {{ number_format($article->views_count) }} kali dibaca</span>
        </div>

        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black text-slate-900 leading-tight tracking-tight">
            {{ $article->title }}
        </h1>

        <!-- Penulis & Tanggal -->
        <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
            <div class="flex items-center gap-3">
                <a href="{{ $article->author_url }}" class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow hover:scale-105 transition" title="Lihat Profil Penulis">
                    {{ substr($article->author_name ?? 'V', 0, 1) }}
                </a>
                <div>
                    <a href="{{ $article->author_url }}" class="font-bold text-slate-900 hover:text-blue-600 transition block">
                        {{ $article->author_name }}
                    </a>
                    <div class="text-[11px] text-slate-400">{{ $article->formatted_full_date }}</div>
                </div>
            </div>

            <!-- Tombol Bagikan Cepat -->
            <div class="flex items-center gap-2">
                <span class="text-[11px] font-bold text-slate-400 hidden sm:inline">Bagikan:</span>
                <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . $canonicalUrl) }}" target="_blank" class="w-8 h-8 rounded-full bg-emerald-100 hover:bg-emerald-200 text-emerald-700 flex items-center justify-center transition" title="Kirim ke WhatsApp">
                    💬
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($canonicalUrl) }}" target="_blank" class="w-8 h-8 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-700 flex items-center justify-center transition" title="Bagikan ke Facebook">
                    📘
                </a>
                <button type="button" onclick="salinTautan()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition" title="Salin Tautan Artikel">
                    🔗
                </button>
            </div>
        </div>
    </header>

    <!-- Gambar Sampul Resolusi Tinggi -->
    <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-md">
        <img src="{{ $article->safe_thumbnail }}" alt="{{ $article->title }}" class="w-full max-h-[460px] object-cover">
    </div>

    <!-- Ringkasan Artikel / Lead Paragraph -->
    @if($article->summary)
        <div class="bg-blue-50/70 border-l-4 border-blue-600 p-5 sm:p-6 rounded-r-2xl text-slate-700 font-medium text-sm sm:text-base leading-relaxed">
            {{ $article->summary }}
        </div>
    @endif

    <!-- Banner AdSense Tengah (Hanya jika slot resmi telah dikonfigurasi) -->
    @if(isset($settings['adsense_status']) && $settings['adsense_status'] === 'true' && !empty($settings['adsense_client_id']) && !empty($settings['adsense_slot_in_article']) && $settings['adsense_slot_in_article'] !== '1234567890')
        <div class="my-6 text-center overflow-hidden rounded-2xl">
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
    <main class="article-body bg-white p-6 sm:p-10 rounded-3xl border border-slate-200/90 shadow-sm">
        {!! $article->formatted_content !!}
    </main>

    <!-- Kotak Penulis & E-E-A-T Credibility Box (Standar Google AdSense) -->
    <div class="bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/20 p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ $article->author_url }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-black text-xl sm:text-2xl shadow-md shrink-0 hover:scale-105 transition" title="Lihat Profil Lengkap">
                    {{ substr($article->author_name ?? 'V', 0, 1) }}
                </a>
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <a href="{{ $article->author_url }}" class="font-extrabold text-slate-900 text-base sm:text-lg hover:text-blue-600 transition">
                            {{ $article->author_name ?? 'Vicky Koroh' }}
                        </a>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-700 border border-blue-200">
                            Penulis & Kontributor Terverifikasi
                        </span>
                    </div>
                    <p class="text-xs text-slate-600 font-medium">
                        Software Engineer, Pendidik Vokasi SMK NTT & Inovator Sistem Perangkat Ajar (guru.vxai.online)
                    </p>
                </div>
            </div>
            <a href="{{ $article->author_url }}" class="px-4 py-2 rounded-xl bg-white border border-blue-200 hover:border-blue-400 text-blue-700 text-xs font-bold shadow-sm transition hover:shadow flex items-center gap-1.5 shrink-0">
                <span>Lihat Profil & Portofolio</span> ➔
            </a>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed pt-3 border-t border-slate-200/80">
            Penulis aktif mengembangkan platform edukasi teknologi, sistem pakar kurikulum (guru.vxai.online), dan solusi komputasi cerdas. Setiap artikel disusun melalui riset mendalam, pengujian kode secara langsung, dan kepatuhan standar industri terkini demi menyajikan wawasan yang orisinal, bermanfaat, dan dapat dipercaya bagi seluruh pembaca.
        </p>
        <div class="flex flex-wrap items-center gap-3 pt-1 text-[11px] text-slate-500 font-semibold">
            <span class="flex items-center gap-1 text-emerald-600">
                <span>✓</span> Ditinjau & Teruji Teknis
            </span>
            <span>•</span>
            <span class="flex items-center gap-1 text-blue-600">
                <span>🛡️</span> Standar Kualitas E-E-A-T
            </span>
            <span>•</span>
            <span>Terakhir diperbarui: {{ $article->formatted_date }}</span>
        </div>
    </div>

    <!-- Banner Tombol Praktik Langsung ke Playground -->
    <div class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col sm:flex-row items-center justify-between gap-6">
        <div class="space-y-1 text-center sm:text-left">
            <span class="text-xs text-sky-200 font-extrabold uppercase tracking-wider">Praktikkan Langsung</span>
            <h3 class="text-xl sm:text-2xl font-black">Mau Coba Koding Sendiri?</h3>
            <p class="text-xs sm:text-sm text-blue-100 max-w-md">
                Buka Live Code Editor kami sekarang. Tanpa perlu instal software berat, langsung eksekusi kode di peramban browser Anda!
            </p>
        </div>
        <a href="{{ route('public.playground') }}" class="bg-white hover:bg-slate-50 text-blue-700 font-bold px-6 py-3.5 rounded-2xl shadow-lg transition active:scale-95 shrink-0 text-sm">
            ⚡ Buka Live Playground
        </a>
    </div>

    <!-- Banner AdSense Bawah (Hanya jika slot resmi telah dikonfigurasi) -->
    @if(isset($settings['adsense_status']) && $settings['adsense_status'] === 'true' && !empty($settings['adsense_client_id']) && !empty($settings['adsense_slot_bottom']) && $settings['adsense_slot_bottom'] !== '1234567890')
        <div class="my-6 text-center overflow-hidden rounded-2xl">
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="{{ $settings['adsense_client_id'] }}"
                 data-ad-slot="{{ $settings['adsense_slot_bottom'] }}"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- ARTIKEL TERKAIT -->
    <!-- ======================================================== -->
    @if($relatedArticles->count() > 0)
        <div class="pt-8 space-y-6">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <h3 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span>📚</span> <span>Artikel Terkait Lainnya</span>
                </h3>
                <a href="{{ route('public.news', ['kategori' => $article->category]) }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">
                    Lihat Semua di Kategori Ini ➔
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedArticles as $rel)
                    <a href="{{ route('public.news.detail', $rel->slug) }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition hover:-translate-y-1 flex flex-col justify-between group">
                        <div>
                            <div class="h-36 overflow-hidden bg-slate-100">
                                <img src="{{ $rel->safe_thumbnail }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </div>
                            <div class="p-4 space-y-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rel->category_badge_classes }}">
                                    {{ $rel->category_icon }} {{ $rel->category_label }}
                                </span>
                                <h4 class="font-bold text-xs sm:text-sm text-slate-900 group-hover:text-blue-600 transition line-clamp-2">
                                    {{ $rel->title }}
                                </h4>
                            </div>
                        </div>
                        <div class="px-4 pb-4 pt-1 text-[11px] text-slate-400 flex items-center justify-between border-t border-slate-50">
                            <span>{{ $rel->published_at ? $rel->published_at->format('d M Y') : $rel->created_at->format('d M Y') }}</span>
                            <span class="text-blue-600 font-semibold">Baca ➔</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>

@push('scripts')
<script>
    function salinTautan() {
        navigator.clipboard.writeText(window.location.href).then(function() {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 right-6 z-50 bg-slate-900 border border-emerald-500/80 text-emerald-300 px-5 py-3 rounded-2xl shadow-2xl text-xs font-bold flex items-center gap-2 transform transition-all duration-300';
            toast.innerHTML = '<span>✅</span> <span>Tautan artikel berhasil disalin ke papan klip!</span>';
            document.body.appendChild(toast);
            setTimeout(function() {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(10px)';
                setTimeout(function() { toast.remove(); }, 300);
            }, 3000);
        }).catch(function() {
            // Fallback jika browser membatasi clipboard otomatis
        });
    }
</script>
@endpush
@endsection

@extends('layouts.public')

@section('title', $resource->title . ' - Pusat Unduhan ' . ($settings['app_name'] ?? 'VxAI Coding Lab'))
@section('meta_description', $resource->summary ?: 'Unduh gratis ' . $resource->title . ' dari VxAI Coding Lab.')
@section('og_image', $resource->safe_thumbnail)
@section('disable_adsense', true)

@push('styles')
<style>
    .resource-doc { font-size: 0.98rem; line-height: 1.8; color: #1E293B; }
    .resource-doc h2 { font-size: 1.35rem; font-weight: 800; color: #09090B; margin-top: 1.75rem; margin-bottom: 0.75rem; letter-spacing: -0.02em; }
    .resource-doc h3 { font-size: 1.1rem; font-weight: 700; color: #0F172A; margin-top: 1.5rem; margin-bottom: 0.6rem; }
    .resource-doc p { margin-bottom: 1rem; }
    .resource-doc ul, .resource-doc ol { margin-bottom: 1.25rem; padding-left: 1.4rem; }
    .resource-doc ul { list-style-type: disc; }
    .resource-doc ol { list-style-type: decimal; }
    .resource-doc li { margin-bottom: 0.45rem; }
    .resource-doc code { background: #F1F5F9; color: #1D4ED8; padding: 0.12rem 0.35rem; border-radius: 0.3rem; font-family: 'JetBrains Mono', monospace; font-size: 0.85em; }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-slate-500 overflow-x-auto whitespace-nowrap no-scrollbar">
        <a href="{{ route('home') }}" class="hover:text-slate-950 transition-colors">Beranda</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('public.downloads') }}" class="hover:text-slate-950 transition-colors">Unduhan</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-700 truncate">{{ $resource->title }}</span>
    </nav>

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs font-medium">
            {{ session('error') }}
        </div>
    @endif

    <!-- Overview Card -->
    <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-6 bg-slate-950 aspect-[16/10] lg:aspect-auto">
            <img src="{{ $resource->safe_thumbnail }}" alt="{{ $resource->title }}" class="w-full h-full object-cover">
        </div>

        <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-mono text-[11px] uppercase tracking-wider font-semibold text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-0.5 rounded-md">
                        {{ $resource->category_label }}
                    </span>
                    <span class="font-mono text-[11px] text-slate-500">{{ $resource->version ?: 'v1.0' }}</span>
                    <span class="text-slate-300">•</span>
                    <span class="font-mono text-[11px] text-slate-500">{{ number_format($resource->downloads_count) }}x diunduh</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight leading-snug">
                    {{ $resource->title }}
                </h1>

                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $resource->summary }}
                </p>

                <!-- Specs Metadata -->
                <div class="grid grid-cols-2 gap-3 pt-2 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                        <span class="text-[10px] font-mono uppercase tracking-wider text-slate-400 block">Ukuran Berkas</span>
                        <span class="font-semibold text-slate-900 mt-0.5 block">{{ $resource->file_size ?: 'Ringan' }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                        <span class="text-[10px] font-mono uppercase tracking-wider text-slate-400 block">Pembaruan</span>
                        <span class="font-semibold text-slate-900 mt-0.5 block">{{ $resource->formatted_date }}</span>
                    </div>
                </div>

                @if(!empty($resource->extract_password))
                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <span class="text-amber-800 font-semibold block">Password Ekstrak Arsip:</span>
                            <code id="zip-pass-code" class="font-mono font-bold text-amber-950 text-sm">{{ $resource->extract_password }}</code>
                        </div>
                        <button type="button" onclick="copyZipPassword()" class="px-3 py-1.5 rounded-lg bg-amber-900 text-white text-[11px] font-semibold hover:bg-amber-800 transition-colors">
                            Salin
                        </button>
                    </div>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('public.downloads.file', $resource->slug) }}"
                   class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-950 hover:bg-blue-600 text-white text-xs sm:text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    <span>Unduh Sekarang</span>
                </a>

                @if($resource->has_playground_code)
                    <a href="{{ route('public.playground', ['resource' => $resource->slug]) }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-900 text-xs sm:text-sm font-semibold transition-colors">
                        <span>Buka di Playground</span>
                    </a>
                @elseif(!empty($resource->demo_url))
                    <a href="{{ $resource->demo_url }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-900 text-xs sm:text-sm font-semibold transition-colors">
                        <span>Baca Panduan</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Banner AdSense In-Content -->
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

    <!-- Dokumentasi / Deskripsi Teknis Lengkap -->
    @if(!empty($resource->description))
        <section class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-9 resource-doc">
            {!! $resource->description !!}
        </section>
    @endif

    <!-- Sumber Daya Lainnya -->
    @if($relatedResources->count() > 0)
        <section class="pt-4 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-950 tracking-tight">Unduhan Lainnya</h2>
                <a href="{{ route('public.downloads') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800">Lihat Semua →</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($relatedResources as $rel)
                    <a href="{{ route('public.downloads.detail', $rel->slug) }}" class="editorial-card rounded-2xl p-5 flex flex-col justify-between group hover:-translate-y-1">
                        <div>
                            <span class="font-mono text-[10px] text-blue-700 font-semibold uppercase">{{ $rel->category_label }}</span>
                            <h3 class="text-sm font-bold text-slate-950 mt-1.5 group-hover:text-blue-600 transition-colors line-clamp-2">{{ $rel->title }}</h3>
                            <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $rel->summary }}</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                            <span>{{ $rel->file_size ?: $rel->version }}</span>
                            <span class="text-slate-700 font-semibold">Unduh →</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>

@push('scripts')
<script>
    function copyZipPassword() {
        const el = document.getElementById('zip-pass-code');
        if (!el || !navigator.clipboard) return;
        navigator.clipboard.writeText(el.innerText.trim()).then(function () {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-50 bg-slate-950 text-white px-4 py-2 rounded-xl text-xs font-medium shadow-xl';
            toast.textContent = 'Password ekstrak berhasil disalin';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2200);
        });
    }
</script>
@endpush
@endsection

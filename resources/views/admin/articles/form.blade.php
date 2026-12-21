@extends('layouts.admin')

@section('title', ($article->exists ? 'Edit Artikel' : 'Tulis Artikel Baru') . ' - ' . ($settings['app_name'] ?? 'VxAI'))
@section('header_title', $article->exists ? 'Edit Artikel' : 'Tulis Artikel Baru')

@section('header_action')
<div class="flex items-center gap-2">
    <button type="button" onclick="openArticlePreviewModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 text-xs font-bold transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
        <span class="hidden sm:inline">Preview</span>
    </button>
    @if($article->exists && $article->status === 'published')
        <a href="{{ route('public.news.detail', $article->slug) }}" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold transition">
            <span>Buka Publik</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
        </a>
    @endif
</div>
@endsection

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-toolbar.ql-snow {
        border-top-left-radius: 0.9rem;
        border-top-right-radius: 0.9rem;
        border-color: #e2e8f0;
        background-color: #f8fafc;
        padding: 10px 12px;
    }
    .ql-container.ql-snow {
        border-bottom-left-radius: 0.9rem;
        border-bottom-right-radius: 0.9rem;
        border-color: #e2e8f0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14.5px;
        min-height: 430px;
        background-color: #ffffff;
    }
    .ql-editor {
        min-height: 430px;
        line-height: 1.78;
        color: #1e293b;
    }
    .ql-editor pre.ql-syntax {
        background-color: #0b0f19;
        color: #e2e8f0;
        font-family: 'JetBrains Mono', monospace;
        border-radius: 0.75rem;
        padding: 1rem;
    }
    .ql-editor h2 { font-size: 1.35rem; font-weight: 800; margin-top: 1.25rem; margin-bottom: 0.5rem; }
    .ql-editor h3 { font-size: 1.1rem; font-weight: 700; margin-top: 1rem; margin-bottom: 0.4rem; }

    /* Shared styles for Live Preview Modal (mirrors public news_detail) */
    .pv-body { font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; font-size: 0.98rem; line-height: 1.8; }
    .pv-body h2 { font-size: 1.4rem; font-weight: 800; color: #09090b; margin: 1.8rem 0 0.75rem; }
    .pv-body h3 { font-size: 1.15rem; font-weight: 700; color: #0f172a; margin: 1.4rem 0 0.6rem; }
    .pv-body p { margin-bottom: 1rem; }
    .pv-body ul { list-style: disc; padding-left: 1.4rem; margin-bottom: 1rem; }
    .pv-body ol { list-style: decimal; padding-left: 1.4rem; margin-bottom: 1rem; }
    .pv-body img { max-width: 100%; border-radius: 0.85rem; margin: 1.25rem auto; border: 1px solid #e2e8f0; }
    .pv-body pre { background: #0b0f19; color: #e2e8f0; padding: 1rem; border-radius: 0.75rem; overflow-x: auto; font-family: 'JetBrains Mono', monospace; font-size: 0.82rem; margin: 1.2rem 0; }
    .pv-body table { width: 100%; border-collapse: collapse; margin: 1.2rem 0; font-size: 0.85rem; display: block; overflow-x: auto; }
    .pv-body th, .pv-body td { border: 1px solid #e2e8f0; padding: 0.55rem 0.75rem; text-align: left; }
    .pv-body th { background: #f8fafc; font-weight: 700; }

    .vx-icon { width: 1.05rem; height: 1.05rem; flex-shrink: 0; }
    .vx-btn-row { margin: 1rem 0; }
    .vx-btn { display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; border-radius: 0.8rem; font-weight: 700; text-decoration: none; line-height: 1.2; transition: all 160ms ease; }
    .vx-btn-sm { font-size: 0.78rem; padding: 0.5rem 0.9rem; }
    .vx-btn-md { font-size: 0.875rem; padding: 0.68rem 1.2rem; }
    .vx-btn-lg { font-size: 0.95rem; padding: 0.85rem 1.45rem; }
    .vx-btn-primary { background: #2563EB; color: #FFFFFF; }
    .vx-btn-success { background: #059669; color: #FFFFFF; }
    .vx-btn-dark { background: #0F172A; color: #FFFFFF; }
    .vx-btn-amber { background: #D97706; color: #FFFFFF; }
    .vx-btn-danger { background: #E11D48; color: #FFFFFF; }
    .vx-btn-outline { background: #FFFFFF; color: #0F172A; border: 1.5px solid #CBD5E1; }

    .vx-dl-card { margin: 1.2rem 0; padding: 1.1rem 1.25rem; border-radius: 1rem; background: linear-gradient(135deg,#f8fafc,#eff6ff); border: 1px solid #bfdbfe; }
    .vx-dl-head { display: flex; flex-wrap: wrap; align-items: center; gap: 0.9rem; }
    .vx-dl-icon { width: 2.5rem; height: 2.5rem; border-radius: 0.75rem; background: #0f172a; color: #fff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .vx-dl-info { flex: 1; min-width: 160px; }
    .vx-dl-title { font-weight: 800; color: #0f172a; font-size: 0.95rem; }
    .vx-dl-meta { font-family: 'JetBrains Mono', monospace; font-size: 0.74rem; color: #475569; margin-top: 0.15rem; }
    .vx-dl-pass { margin-top: 0.75rem; padding: 0.45rem 0.75rem; border-radius: 0.65rem; background: #fffbeb; border: 1px solid #fde68a; font-size: 0.78rem; color: #92400e; display: flex; justify-content: space-between; align-items: center; }
    .vx-dl-note { margin: 0.6rem 0 0 !important; font-size: 0.76rem; color: #475569; }
    .vx-callout { margin: 1.2rem 0; padding: 0.9rem 1rem; border-radius: 0.85rem; display: flex; gap: 0.7rem; border: 1px solid; font-size: 0.88rem; }
    .vx-callout-title { font-weight: 800; font-size: 0.82rem; margin-bottom: 0.15rem; }
    .vx-callout-info { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .vx-callout-tip { background: #f5f3ff; border-color: #ddd6fe; color: #4c1d95; }
    .vx-callout-warning { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .vx-callout-success { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .vx-faq { margin: 0.75rem 0; border: 1px solid #e2e8f0; border-radius: 0.75rem; background: #f8fafc; overflow: hidden; }
    .vx-faq summary { padding: 0.75rem 1rem; font-weight: 700; cursor: pointer; font-size: 0.88rem; }
    .vx-faq-body { padding: 0 1rem 0.85rem; font-size: 0.84rem; color: #334155; }
    .vx-divider { border: 0; border-top: 1px solid #e2e8f0; margin: 1.5rem 0; }
    .vx-video-wrap { margin: 1.2rem 0; }
    .vx-video-frame { position: relative; width: 100%; padding-bottom: 56.25%; border-radius: 0.85rem; overflow: hidden; background: #0f172a; }
    .vx-video-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
    .vx-video-caption { text-align: center; font-size: 0.78rem; color: #64748b; margin-top: 0.4rem; }
</style>
@endpush

@section('content')
<div class="space-y-5">

    <!-- Header Ringkas + Auto-save Draft Banner -->
    <div class="flex flex-wrap items-center justify-between gap-3 bg-white px-5 py-4 rounded-2xl border border-slate-200/90 shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.articles') }}" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition" title="Kembali ke Daftar Artikel">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h1 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
                    {{ $article->exists ? 'Studio Edit Artikel' : 'Studio Tulis Artikel Baru' }}
                </h1>
                <p id="article-autosave-label" class="text-[11px] text-slate-500 font-mono mt-0.5">Auto-save draft lokal aktif · Gambar inline otomatis dikompres ke server</p>
            </div>
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span id="live-word-badge" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono font-bold">0 kata</span>
            <span id="live-readtime-badge" class="hidden sm:inline-block px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-mono font-bold">1 mnt</span>
        </div>
    </div>

    <!-- Banner Pemulihan Draft Lokal -->
    <div id="draft-restore-banner" class="hidden bg-amber-50 border border-amber-200 text-amber-900 px-4 py-3 rounded-2xl text-xs flex flex-wrap items-center justify-between gap-2">
        <span class="font-semibold">Ditemukan draft lokal yang belum disimpan ke server.</span>
        <div class="flex gap-2">
            <button type="button" onclick="restoreLocalDraft()" class="px-3 py-1 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold">Pulihkan Draft</button>
            <button type="button" onclick="discardLocalDraft()" class="px-3 py-1 rounded-lg bg-white border border-amber-300 text-amber-800 font-bold">Abaikan</button>
        </div>
    </div>

    <!-- Form Utama -->
    <form id="article-form" action="{{ $article->exists ? route('admin.articles.update', $article->id) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($article->exists)
            @method('PUT')
        @endif
        <input type="hidden" name="after_save" id="after_save" value="index">

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">

            <!-- KOLOM KIRI: KONTEN UTAMA -->
            <div class="xl:col-span-8 space-y-5 min-w-0">

                <!-- Judul & Slug SEO -->
                <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="title">
                            Judul Artikel <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}"
                               oninput="handleTitleChange(this.value)"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition text-base font-bold text-slate-900 placeholder-slate-400"
                               placeholder="Contoh: Panduan Praktis Membangun Website Responsif Tanpa Framework" required>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label class="text-[11px] font-bold text-slate-600 flex items-center gap-1.5" for="slug">
                                <span>URL Slug (SEO)</span>
                                @if($article->exists)
                                    <span id="slug-lock-badge" class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">Terkunci (Aman SEO)</span>
                                @endif
                            </label>
                            @if($article->exists)
                                <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600 cursor-pointer select-none">
                                    <input type="checkbox" name="unlock_slug" id="unlock_slug" value="1" onchange="toggleSlugLock(this.checked)" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                    <span>Izinkan ubah slug</span>
                                </label>
                            @endif
                        </div>
                        <div class="flex items-center rounded-xl border border-slate-200 bg-slate-50 overflow-hidden">
                            <span class="px-3 py-2 text-[11px] font-mono text-slate-400 border-r border-slate-200 shrink-0 hidden sm:inline">/berita/</span>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $article->slug) }}"
                                   {{ $article->exists ? 'readonly' : '' }}
                                   class="w-full px-3 py-2 bg-transparent font-mono text-xs text-slate-700 focus:outline-none {{ $article->exists ? 'opacity-70 cursor-not-allowed' : '' }}"
                                   placeholder="otomatis-dari-judul-artikel">
                        </div>
                    </div>
                </div>

                <!-- Ringkasan / Meta Description -->
                <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-sm space-y-2">
                    <div class="flex justify-between items-center gap-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider" for="summary">
                            Ringkasan / Meta Description
                        </label>
                        <span id="summary-counter" class="text-[11px] font-mono text-slate-400">0 / 160 kar</span>
                    </div>
                    <textarea name="summary" id="summary" rows="2" oninput="refreshSeoChecklist()"
                              class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition text-xs text-slate-700 leading-relaxed"
                              placeholder="1–2 kalimat jelas yang muncul di kartu artikel dan hasil pencarian Google (ideal 110–160 karakter)...">{{ old('summary', $article->summary) }}</textarea>
                </div>

                <!-- Studio Editor + Toolbar Komponen Modern 1-Klik -->
                <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-sm space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Konten Artikel <span class="text-rose-500">*</span></label>
                            <p class="text-[11px] text-slate-400">Sisipkan tombol download &amp; komponen modern via shortcode aman (tidak akan rusak oleh mode Visual).</p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="openArticlePreviewModal()" class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs border border-blue-200 transition">Live Preview</button>
                            <button type="button" onclick="toggleRawHtmlMode()" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition inline-flex items-center gap-1">
                                <span class="font-mono">&lt;/&gt;</span>
                                <span id="btn-toggle-raw-text">HTML Mentah</span>
                            </button>
                        </div>
                    </div>

                    <!-- Toolbar Sisip Komponen Modern 1-Klik -->
                    <div class="p-2.5 rounded-2xl bg-slate-50 border border-slate-200/90 flex flex-wrap gap-1.5 text-[11px] font-bold">
                        <button type="button" onclick="openBtnBuilderModal()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            <span>Tombol Download</span>
                        </button>
                        <button type="button" onclick="openDlCardModal()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                            <span>Kartu Unduhan</span>
                        </button>
                        <button type="button" onclick="openInlineImageModal()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 text-emerald-700 border border-slate-200 hover:border-emerald-300 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Z"/></svg>
                            <span>Upload Gambar</span>
                        </button>
                        <button type="button" onclick="openCalloutModal()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white hover:bg-indigo-50 text-indigo-700 border border-slate-200 hover:border-indigo-300 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>
                            <span>Callout</span>
                        </button>
                        <button type="button" onclick="openTableModal()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375"/></svg>
                            <span>Tabel</span>
                        </button>
                        <button type="button" onclick="openFaqModal()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white hover:bg-amber-50 text-amber-700 border border-slate-200 hover:border-amber-300 transition">
                            <span>FAQ</span>
                        </button>
                        <button type="button" onclick="openVideoEmbedModal()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 hover:border-rose-300 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                            <span>Video</span>
                        </button>
                        <button type="button" onclick="insertDivider()" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 transition" title="Sisipkan garis pemisah">
                            <span>— Garis</span>
                        </button>
                    </div>

                    <!-- Visual Quill Container -->
                    <div id="editor-container" class="rounded-2xl overflow-hidden border border-slate-200">
                        <div id="quill-editor">{!! old('content', $article->content ?? '') !!}</div>
                    </div>

                    <!-- HTML Mentah Textarea -->
                    <textarea name="content" id="content-textarea" oninput="refreshSeoChecklist(); scheduleAutosave();"
                              class="hidden w-full h-[460px] p-4 font-mono text-xs text-slate-100 bg-slate-950 border border-slate-800 rounded-2xl focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('content', $article->content) }}</textarea>
                </div>

                <!-- Sticky Action Bar Bawah -->
                <div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-200/90 shadow-sm flex flex-wrap items-center justify-between gap-3">
                    <span class="text-[11px] text-slate-500">Shortcode <code class="bg-slate-100 px-1.5 py-0.5 rounded text-blue-700">[vx-button]</code> &amp; <code class="bg-slate-100 px-1.5 py-0.5 rounded text-blue-700">[vx-download]</code> otomatis jadi komponen modern di halaman pembaca.</span>
                    <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                        <button type="button" onclick="submitArticleWithStatus('draft', 'index')" class="btn-submit-action flex-1 sm:flex-initial bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 px-4 rounded-xl text-xs border border-slate-200 transition">Simpan Draft</button>
                        <button type="button" onclick="submitArticleWithStatus(null, 'edit')" class="btn-submit-action flex-1 sm:flex-initial bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold py-2.5 px-4 rounded-xl text-xs border border-indigo-200 transition">Simpan &amp; Lanjut</button>
                        <button type="button" onclick="submitArticleWithStatus('published', 'index')" class="btn-submit-action flex-1 sm:flex-initial bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-xl text-xs shadow-md shadow-blue-500/20 transition">{{ $article->exists ? 'Simpan & Tayangkan' : 'Terbitkan' }}</button>
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: SIDEBAR METADATA, SEO & THUMBNAIL -->
            <div class="xl:col-span-4 space-y-5 min-w-0">

                <!-- Status Penerbitan -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2.5">Status Penerbitan</h3>

                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="flex items-center justify-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50 transition text-xs font-bold text-slate-700">
                            <input type="radio" name="status" value="published" {{ old('status', $article->status ?? 'published') === 'published' ? 'checked' : '' }} class="text-emerald-600">
                            <span>Tayang</span>
                        </label>
                        <label class="flex items-center justify-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 has-[:checked]:border-amber-600 has-[:checked]:bg-amber-50 transition text-xs font-bold text-slate-700">
                            <input type="radio" name="status" value="draft" {{ old('status', $article->status) === 'draft' ? 'checked' : '' }} class="text-amber-600">
                            <span>Draft</span>
                        </label>
                    </div>

                    <label class="flex items-start gap-2.5 cursor-pointer pt-2 border-t border-slate-100">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }} class="mt-0.5 w-4 h-4 rounded text-blue-600 border-slate-300">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Artikel Sorotan (Featured)</span>
                            <span class="text-[11px] text-slate-400">Diprioritaskan di slot utama beranda &amp; portal berita.</span>
                        </div>
                    </label>

                    <div class="grid grid-cols-1 gap-3 pt-2 border-t border-slate-100">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1" for="category">Kategori</label>
                            <select name="category" id="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-800 bg-white">
                                <option value="coding" {{ old('category', $article->category) === 'coding' ? 'selected' : '' }}>Coding &amp; Web Development</option>
                                <option value="ai" {{ old('category', $article->category) === 'ai' ? 'selected' : '' }}>Tips &amp; Trik AI</option>
                                <option value="teknologi" {{ old('category', $article->category) === 'teknologi' ? 'selected' : '' }}>Tren Teknologi</option>
                                <option value="komputer" {{ old('category', $article->category) === 'komputer' ? 'selected' : '' }}>Komputer, Hardware &amp; PC</option>
                                <option value="android" {{ old('category', $article->category) === 'android' ? 'selected' : '' }}>Tips Android</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1" for="author_name">Penulis</label>
                            <select name="author_name" id="author_name" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-slate-800 bg-white">
                                @foreach(($authorChoices ?? ['Vicky Koroh']) as $choice)
                                    <option value="{{ $choice }}" {{ old('author_name', $article->author_name ?? 'Vicky Koroh') === $choice ? 'selected' : '' }}>{{ $choice }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1" for="published_at">Tanggal Terbit</label>
                            <input type="datetime-local" name="published_at" id="published_at"
                                   value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
                                   class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-mono text-slate-700 bg-white">
                        </div>
                    </div>

                    <button type="button" onclick="submitArticleWithStatus('published', 'index')" class="btn-submit-action w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-md shadow-blue-500/20 text-xs">
                        {{ $article->exists ? 'Simpan & Tayangkan' : 'Terbitkan Sekarang' }}
                    </button>
                </div>

                <!-- Checklist Kualitas AdSense & SEO Live -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Checklist AdSense &amp; SEO</h3>
                        <span id="seo-score-pill" class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-slate-100 text-slate-700">0%</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div id="seo-score-bar" class="h-full bg-emerald-500 transition-all duration-300" style="width: 0%;"></div>
                    </div>
                    <ul id="seo-checklist" class="space-y-1.5 text-[11px] text-slate-600"></ul>
                </div>

                <!-- Gambar Sampul (Upload / Galeri Lokal / URL) -->
                <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm space-y-3.5">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Gambar Sampul</h3>
                        <span id="thumb-source-tag" class="text-[10px] text-slate-400 font-semibold">Tersimpan</span>
                    </div>

                    <div class="grid grid-cols-3 gap-1 p-1 bg-slate-100 rounded-xl text-[11px] font-bold">
                        <button type="button" id="tab-btn-upload" onclick="switchThumbTab('upload')" class="py-1.5 rounded-lg bg-white text-blue-600 shadow-sm transition">Upload</button>
                        <button type="button" id="tab-btn-gallery" onclick="switchThumbTab('gallery')" class="py-1.5 rounded-lg text-slate-500 hover:text-slate-800 transition">Galeri</button>
                        <button type="button" id="tab-btn-url" onclick="switchThumbTab('url')" class="py-1.5 rounded-lg text-slate-500 hover:text-slate-800 transition">URL</button>
                    </div>

                    <div id="thumb-sec-upload" class="space-y-2.5">
                        <div id="upload-zone" onclick="document.getElementById('thumbnail_file').click()"
                             ondragover="event.preventDefault(); this.classList.add('border-blue-600','bg-blue-50');"
                             ondragleave="this.classList.remove('border-blue-600','bg-blue-50');"
                             ondrop="handleDropFile(event)"
                             class="border-2 border-dashed border-slate-300 hover:border-blue-500 bg-slate-50 rounded-2xl p-4 text-center cursor-pointer transition">
                            <span class="text-xs font-bold text-slate-800 block">Klik atau Seret Gambar</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">JPG/PNG/WEBP/GIF · Maks 5 MB</span>
                            <input type="file" name="thumbnail_file" id="thumbnail_file" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" onchange="previewSelectedFile(this)">
                        </div>
                        <div id="file-info-bar" class="hidden flex items-center justify-between bg-blue-50 border border-blue-200 p-2.5 rounded-xl text-xs">
                            <div class="truncate"><span id="file-info-name" class="font-bold text-slate-900"></span> <span id="file-info-size" class="text-[10px] text-blue-600"></span></div>
                            <button type="button" onclick="clearSelectedFile()" class="text-rose-600 font-bold text-xs px-2 py-0.5 bg-white rounded-lg border border-rose-200">Batal</button>
                        </div>
                    </div>

                    <div id="thumb-sec-gallery" class="hidden max-h-56 overflow-y-auto custom-scrollbar grid grid-cols-2 gap-2">
                        @forelse(($localGallery ?? []) as $g)
                            <button type="button" onclick="setPresetThumbnail('{{ $g['url'] }}')" class="group text-left rounded-xl overflow-hidden border border-slate-200 hover:border-blue-500 transition bg-slate-50">
                                <img src="{{ $g['url'] }}" alt="{{ $g['label'] }}" loading="lazy" class="w-full h-16 object-cover group-hover:scale-105 transition">
                                <span class="block px-1.5 py-1 text-[9px] font-semibold text-slate-700 truncate">{{ $g['label'] }}</span>
                            </button>
                        @empty
                            <div class="col-span-2 text-center text-[11px] text-slate-400 py-4">Belum ada gambar lokal di <code>/images/articles</code>.</div>
                        @endforelse
                    </div>

                    <div id="thumb-sec-url" class="hidden">
                        <input type="text" name="thumbnail_url" id="thumbnail_url" value="{{ old('thumbnail_url', $article->thumbnail_url) }}"
                               oninput="updateThumbnailPreview(this.value)"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono"
                               placeholder="/images/articles/nama.jpg atau https://...">
                    </div>

                    <div class="aspect-[16/10] w-full rounded-2xl border border-slate-200 overflow-hidden bg-slate-100">
                        <img id="thumbnail-preview-img" src="{{ $article->safe_thumbnail }}" alt="Pratinjau" class="w-full h-full object-cover">
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<!-- ======================================================== -->
<!-- MODAL 1: PEMBUAT TOMBOL DOWNLOAD / CTA MODERN            -->
<!-- ======================================================== -->
<div id="modal-btn-builder" class="hidden fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="vx-modal-pop bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-black text-slate-900">Sisipkan Tombol Download / CTA Modern</h3>
            <button type="button" onclick="closeModal('modal-btn-builder')" class="text-slate-400 hover:text-slate-700 font-bold text-xl leading-none">&times;</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="sm:col-span-2">
                <label class="font-bold text-slate-700 block mb-1">Teks Tombol</label>
                <input type="text" id="btn-b-label" value="Download Source Code (ZIP)" oninput="updateBtnPreview()" class="w-full px-3 py-2 rounded-xl border border-slate-300">
            </div>
            <div class="sm:col-span-2">
                <label class="font-bold text-slate-700 block mb-1">URL Tujuan (Google Drive / PDF / Halaman)</label>
                <input type="text" id="btn-b-url" placeholder="https://drive.google.com/uc?export=download&id=..." class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-[11px]">
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Gaya Warna</label>
                <select id="btn-b-style" onchange="updateBtnPreview()" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                    <option value="primary">Biru (Primary)</option>
                    <option value="success">Hijau (Download / Gratis)</option>
                    <option value="dark">Hitam Elegan (Dark)</option>
                    <option value="amber">Amber (Sorotan)</option>
                    <option value="danger">Merah (Video / Penting)</option>
                    <option value="outline">Outline Putih</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Ikon Modern (SVG)</label>
                <select id="btn-b-icon" onchange="updateBtnPreview()" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                    <option value="download">Download</option>
                    <option value="zip">Arsip ZIP</option>
                    <option value="pdf">Dokumen PDF</option>
                    <option value="app">Aplikasi</option>
                    <option value="code">Source Code</option>
                    <option value="play">Play / Demo</option>
                    <option value="link">Tautan</option>
                    <option value="none">Tanpa Ikon</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Ukuran</label>
                <select id="btn-b-size" onchange="updateBtnPreview()" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                    <option value="sm">Kecil</option>
                    <option value="md" selected>Sedang</option>
                    <option value="lg">Besar</option>
                </select>
            </div>
            <label class="flex items-center gap-2 pt-5 cursor-pointer font-semibold text-slate-700">
                <input type="checkbox" id="btn-b-newtab" checked class="rounded border-slate-300 text-blue-600">
                <span>Buka di tab baru</span>
            </label>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase block mb-2">Pratinjau Tombol</span>
            <div id="btn-b-preview" class="flex justify-center"></div>
        </div>

        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeModal('modal-btn-builder')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
            <button type="button" onclick="insertModernButton()" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs">Sisipkan Tombol</button>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL 2: KARTU PAKET UNDUHAN (+ PICKER PUSAT UNDUHAN)    -->
<!-- ======================================================== -->
<div id="modal-dl-card" class="hidden fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="vx-modal-pop bg-white rounded-3xl p-6 max-w-lg w-full shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-black text-slate-900">Sisipkan Kartu Paket Unduhan</h3>
            <button type="button" onclick="closeModal('modal-dl-card')" class="text-slate-400 hover:text-slate-700 font-bold text-xl leading-none">&times;</button>
        </div>

        <div class="space-y-3 text-xs">
            @if(isset($downloadResources) && $downloadResources->count() > 0)
                <div class="p-3 rounded-xl bg-blue-50 border border-blue-200">
                    <label class="font-bold text-blue-800 block mb-1">Ambil Otomatis dari Pusat Unduhan (Opsional)</label>
                    <select id="dlc-picker" onchange="fillDownloadCardFromPicker(this.value)" class="w-full px-3 py-2 rounded-lg border border-blue-200 bg-white text-xs">
                        <option value="">-- Pilih paket dari /unduhan --</option>
                        @foreach($downloadResources as $dr)
                            <option value="{{ $dr->id }}">{{ $dr->title }} ({{ $dr->file_size ?: 'Paket' }})</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="font-bold text-slate-700 block mb-1">Judul Paket</label>
                    <input type="text" id="dlc-title" placeholder="Contoh: Remotion Master Pack (81 Template)" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-slate-700 block mb-1">URL Unduhan</label>
                    <input type="text" id="dlc-url" placeholder="/unduhan/slug-paket atau https://drive.google.com/..." class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono text-[11px]">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Versi</label>
                    <input type="text" id="dlc-version" placeholder="v1.0" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Ukuran File</label>
                    <input type="text" id="dlc-size" placeholder="15.2 KB (ZIP)" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Password Ekstrak (Opsional)</label>
                    <input type="text" id="dlc-pass" placeholder="Kosongkan jika tanpa password" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Teks Tombol</label>
                    <input type="text" id="dlc-btn" value="Unduh Sekarang" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-slate-700 block mb-1">Catatan Singkat (Opsional)</label>
                    <input type="text" id="dlc-note" placeholder="Contoh: Ekstrak lalu jalankan npm install" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeModal('modal-dl-card')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
            <button type="button" onclick="insertDownloadCard()" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-blue-600 text-white font-bold text-xs">Sisipkan Kartu</button>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL 3: UPLOAD GAMBAR INLINE (BEBAS BASE64)             -->
<!-- ======================================================== -->
<div id="modal-inline-img" class="hidden fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="vx-modal-pop bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-black text-slate-900">Upload Gambar ke Isi Artikel</h3>
            <button type="button" onclick="closeModal('modal-inline-img')" class="text-slate-400 hover:text-slate-700 font-bold text-xl leading-none">&times;</button>
        </div>
        <div class="space-y-3 text-xs">
            <input type="file" id="inline-img-file" accept="image/jpeg,image/png,image/webp,image/gif" class="w-full px-3 py-2 border border-slate-300 rounded-xl bg-slate-50">
            <div>
                <label class="font-bold text-slate-700 block mb-1">Teks Alternatif / Alt (Wajib untuk SEO &amp; Aksesibilitas)</label>
                <input type="text" id="inline-img-alt" placeholder="Contoh: Diagram alur kerja deployment website" class="w-full px-3 py-2 rounded-xl border border-slate-300">
            </div>
            <p class="text-[11px] text-slate-500">Gambar otomatis dikompres ke JPEG (&le; 1200px) dan disimpan ke <code>/uploads/articles/</code>.</p>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeModal('modal-inline-img')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
            <button type="button" id="btn-upload-inline-img" onclick="uploadAndInsertInlineImage()" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">Upload &amp; Sisipkan</button>
        </div>
    </div>
</div>

<!-- MODAL 4: CALLOUT BOX -->
<div id="modal-callout" class="hidden fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="vx-modal-pop bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-black text-slate-900">Sisipkan Kotak Callout</h3>
            <button type="button" onclick="closeModal('modal-callout')" class="text-slate-400 hover:text-slate-700 font-bold text-xl leading-none">&times;</button>
        </div>
        <div class="space-y-3 text-xs">
            <select id="co-type" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                <option value="info">Info (Biru)</option>
                <option value="tip">Tips Praktis (Ungu)</option>
                <option value="warning">Perhatian (Kuning/Amber)</option>
                <option value="success">Hasil / Sukses (Hijau)</option>
            </select>
            <input type="text" id="co-title" placeholder="Judul kotak (opsional)" class="w-full px-3 py-2 rounded-xl border border-slate-300">
            <textarea id="co-body" rows="3" placeholder="Tuliskan pesan penting di sini..." class="w-full px-3 py-2 rounded-xl border border-slate-300"></textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeModal('modal-callout')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
            <button type="button" onclick="insertCallout()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs">Sisipkan</button>
        </div>
    </div>
</div>

<!-- MODAL 5: TABEL -->
<div id="modal-table" class="hidden fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="vx-modal-pop bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-black text-slate-900">Sisipkan Tabel Responsif</h3>
            <button type="button" onclick="closeModal('modal-table')" class="text-slate-400 hover:text-slate-700 font-bold text-xl leading-none">&times;</button>
        </div>
        <div class="grid grid-cols-2 gap-3 text-xs">
            <div><label class="font-bold block mb-1">Jumlah Baris</label><input type="number" id="tbl-rows" value="3" min="1" max="15" class="w-full px-3 py-2 rounded-xl border border-slate-300"></div>
            <div><label class="font-bold block mb-1">Jumlah Kolom</label><input type="number" id="tbl-cols" value="3" min="1" max="6" class="w-full px-3 py-2 rounded-xl border border-slate-300"></div>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeModal('modal-table')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
            <button type="button" onclick="insertTableHtml()" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold text-xs">Sisipkan Tabel</button>
        </div>
    </div>
</div>

<!-- MODAL 6: FAQ ACCORDION -->
<div id="modal-faq" class="hidden fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="vx-modal-pop bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-black text-slate-900">Sisipkan FAQ / Accordion</h3>
            <button type="button" onclick="closeModal('modal-faq')" class="text-slate-400 hover:text-slate-700 font-bold text-xl leading-none">&times;</button>
        </div>
        <div class="space-y-3 text-xs">
            <input type="text" id="faq-q" placeholder="Pertanyaan yang sering diajukan..." class="w-full px-3 py-2 rounded-xl border border-slate-300">
            <textarea id="faq-a" rows="3" placeholder="Jawaban singkat dan jelas..." class="w-full px-3 py-2 rounded-xl border border-slate-300"></textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeModal('modal-faq')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
            <button type="button" onclick="insertFaq()" class="px-4 py-2 rounded-xl bg-amber-600 text-white font-bold text-xs">Sisipkan FAQ</button>
        </div>
    </div>
</div>

<!-- MODAL 7: VIDEO YOUTUBE RESPONSIF -->
<div id="modal-video-embed" class="hidden fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="vx-modal-pop bg-white rounded-3xl p-6 max-w-md w-full shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-black text-slate-900">Sisipkan Video YouTube Responsif</h3>
            <button type="button" onclick="closeModal('modal-video-embed')" class="text-slate-400 hover:text-slate-700 font-bold text-xl leading-none">&times;</button>
        </div>
        <div class="space-y-3 text-xs">
            <input type="text" id="input-video-url" placeholder="https://www.youtube.com/watch?v=... atau https://youtu.be/..." class="w-full px-3 py-2.5 rounded-xl border border-slate-300">
            <input type="text" id="input-video-caption" placeholder="Keterangan video (opsional)" class="w-full px-3 py-2.5 rounded-xl border border-slate-300">
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeModal('modal-video-embed')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</button>
            <button type="button" onclick="insertResponsiveVideo()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs">Sisipkan Video</button>
        </div>
    </div>
</div>

<!-- MODAL 8: LIVE PREVIEW ARTIKEL (DESKTOP / HP) -->
<div id="modal-article-preview" class="hidden fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="vx-modal-pop bg-slate-100 rounded-3xl w-full max-w-5xl max-h-[92vh] flex flex-col shadow-2xl overflow-hidden border border-slate-300">
        <div class="px-5 py-3 bg-white border-b border-slate-200 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs">
                <span class="font-black text-slate-900">Live Preview Artikel</span>
                <button type="button" onclick="setPreviewMode('desktop')" id="pv-btn-desktop" class="px-2.5 py-1 rounded-lg bg-slate-900 text-white font-bold">Desktop</button>
                <button type="button" onclick="setPreviewMode('mobile')" id="pv-btn-mobile" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-bold">HP (375px)</button>
            </div>
            <button type="button" onclick="closeModal('modal-article-preview')" class="text-slate-400 hover:text-slate-700 font-bold text-2xl leading-none">&times;</button>
        </div>
        <div class="flex-1 overflow-y-auto p-4 sm:p-6 flex justify-center custom-scrollbar">
            <div id="pv-stage" class="w-full max-w-3xl bg-white rounded-2xl border border-slate-200 p-6 sm:p-9 shadow-sm transition-all">
                <h1 id="pv-title" class="text-2xl sm:text-3xl font-black text-slate-950 leading-tight"></h1>
                <p id="pv-meta" class="text-xs text-slate-500 mt-2 mb-5"></p>
                <img id="pv-thumb" src="" alt="" class="w-full max-h-80 object-cover rounded-2xl border border-slate-200 mb-6">
                <div id="pv-body" class="pv-body"></div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
const UPLOAD_IMG_URL = '{{ route("admin.articles.upload_image") }}';
const CSRF_TOKEN = '{{ csrf_token() }}';
const DRAFT_KEY = 'vxai_article_draft_{{ $article->exists ? $article->id : "new" }}';
const DOWNLOAD_CATALOG = @json($downloadResources ?? []);
const ARTICLE_EXISTS = @json((bool) $article->exists);

let isRawMode = false;
let slugEditedManually = ARTICLE_EXISTS;
let autosaveTimer = null;
const quillContainer = document.getElementById('editor-container');
const rawTextarea = document.getElementById('content-textarea');
let quill = null;

function escAttr(s) {
    return String(s ?? '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}
function escHtml(s) {
    return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}
function openModal(id) { document.getElementById(id)?.classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id)?.classList.add('hidden'); }

const SVG_ICONS = {
    download: '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>',
    zip: '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>',
    pdf: '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>',
    app: '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25A2.25 2.25 0 0 1 5.25 3h13.5A2.25 2.25 0 0 1 21 5.25Z"/></svg>',
    code: '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"/></svg>',
    play: '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z"/></svg>',
    link: '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>',
};

// Inisialisasi Quill Editor + Custom Inline Image Upload Handler (Anti Base64)
if (typeof Quill !== 'undefined') {
    quill = new Quill('#quill-editor', {
        theme: 'snow',
        placeholder: 'Tulis artikel lengkap Anda di sini...',
        modules: {
            toolbar: {
                container: [
                    [{ header: [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    ['blockquote', 'code-block'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'image'],
                    ['clean']
                ],
                handlers: {
                    image: () => openInlineImageModal()
                }
            }
        }
    });

    quill.on('text-change', () => {
        if (!isRawMode) rawTextarea.value = quill.root.innerHTML;
        refreshSeoChecklist();
        scheduleAutosave();
    });
    rawTextarea.value = quill.root.innerHTML;
} else {
    quillContainer.classList.add('hidden');
    rawTextarea.classList.remove('hidden');
    isRawMode = true;
}

function getCurrentContent() {
    return (!isRawMode && quill) ? quill.root.innerHTML : rawTextarea.value;
}

function insertAtCursor(snippet, isPlainShortcode = true) {
    if (isRawMode || !quill) {
        const start = rawTextarea.selectionStart || rawTextarea.value.length;
        const end = rawTextarea.selectionEnd || rawTextarea.value.length;
        rawTextarea.value = rawTextarea.value.slice(0, start) + '\n' + snippet + '\n' + rawTextarea.value.slice(end);
    } else {
        const range = quill.getSelection(true);
        const index = range ? range.index : quill.getLength();
        if (isPlainShortcode) {
            quill.insertText(index, '\n' + snippet + '\n', 'user');
        } else {
            quill.clipboard.dangerouslyPasteHTML(index, snippet);
        }
    }
    rawTextarea.value = getCurrentContent();
    refreshSeoChecklist();
    scheduleAutosave();
}

function toggleRawHtmlMode() {
    const btnText = document.getElementById('btn-toggle-raw-text');
    if (!isRawMode) {
        if (quill) rawTextarea.value = quill.root.innerHTML;
        quillContainer.classList.add('hidden');
        rawTextarea.classList.remove('hidden');
        btnText.textContent = 'Mode Visual';
        isRawMode = true;
    } else {
        if (quill) quill.root.innerHTML = rawTextarea.value;
        rawTextarea.classList.add('hidden');
        quillContainer.classList.remove('hidden');
        btnText.textContent = 'HTML Mentah';
        isRawMode = false;
    }
}

// Title -> Slug helper
function handleTitleChange(val) {
    if (!slugEditedManually) {
        document.getElementById('slug').value = val.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-').replace(/-+/g, '-');
    }
    refreshSeoChecklist();
    scheduleAutosave();
}
function toggleSlugLock(unlocked) {
    const el = document.getElementById('slug');
    const badge = document.getElementById('slug-lock-badge');
    el.readOnly = !unlocked;
    el.classList.toggle('opacity-70', !unlocked);
    el.classList.toggle('cursor-not-allowed', !unlocked);
    if (badge) {
        badge.textContent = unlocked ? 'Mode Ubah Manual' : 'Terkunci (Aman SEO)';
        badge.className = unlocked
            ? 'px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold'
            : 'px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold';
    }
}
document.getElementById('slug')?.addEventListener('input', () => { slugEditedManually = true; });

// 1. Tombol Download Modern
function openBtnBuilderModal() { updateBtnPreview(); openModal('modal-btn-builder'); }
function updateBtnPreview() {
    const label = document.getElementById('btn-b-label').value.trim() || 'Download File';
    const style = document.getElementById('btn-b-style').value;
    const icon = document.getElementById('btn-b-icon').value;
    const size = document.getElementById('btn-b-size').value;
    const svg = icon !== 'none' ? (SVG_ICONS[icon] || '') : '';
    document.getElementById('btn-b-preview').innerHTML = `<span class="vx-btn vx-btn-${style} vx-btn-${size}">${svg}<span>${escHtml(label)}</span></span>`;
}
function insertModernButton() {
    const label = document.getElementById('btn-b-label').value.trim();
    const url = document.getElementById('btn-b-url').value.trim();
    if (!label || !url) { window.vxToast('Isi teks tombol dan URL tujuan terlebih dahulu.', 'error'); return; }
    const sc = `[vx-button label="${escAttr(label)}" url="${escAttr(url)}" style="${document.getElementById('btn-b-style').value}" icon="${document.getElementById('btn-b-icon').value}" size="${document.getElementById('btn-b-size').value}" newtab="${document.getElementById('btn-b-newtab').checked ? '1' : '0'}"]`;
    insertAtCursor(sc, true);
    closeModal('modal-btn-builder');
    window.vxToast('Tombol download modern ditambahkan!', 'success');
}

// 2. Kartu Paket Unduhan
function openDlCardModal() { openModal('modal-dl-card'); }
function fillDownloadCardFromPicker(id) {
    const found = DOWNLOAD_CATALOG.find(d => String(d.id) === String(id));
    if (!found) return;
    document.getElementById('dlc-title').value = found.title || '';
    document.getElementById('dlc-url').value = '/unduhan/' + (found.slug || '');
    document.getElementById('dlc-version').value = found.version || '';
    document.getElementById('dlc-size').value = found.file_size || '';
    document.getElementById('dlc-pass').value = found.extract_password || '';
}
function insertDownloadCard() {
    const title = document.getElementById('dlc-title').value.trim();
    const url = document.getElementById('dlc-url').value.trim();
    if (!title || !url) { window.vxToast('Judul paket dan URL unduhan wajib diisi.', 'error'); return; }
    const attrs = [
        `title="${escAttr(title)}"`,
        `url="${escAttr(url)}"`,
        `btn="${escAttr(document.getElementById('dlc-btn').value.trim() || 'Unduh Sekarang')}"`,
    ];
    const ver = document.getElementById('dlc-version').value.trim();
    const size = document.getElementById('dlc-size').value.trim();
    const pass = document.getElementById('dlc-pass').value.trim();
    const note = document.getElementById('dlc-note').value.trim();
    if (ver) attrs.push(`version="${escAttr(ver)}"`);
    if (size) attrs.push(`size="${escAttr(size)}"`);
    if (pass) attrs.push(`password="${escAttr(pass)}"`);
    if (note) attrs.push(`note="${escAttr(note)}"`);
    insertAtCursor(`[vx-download ${attrs.join(' ')}]`, true);
    closeModal('modal-dl-card');
    window.vxToast('Kartu paket unduhan ditambahkan!', 'success');
}

// 3. Upload Gambar Inline ke Server (Anti Base64)
function openInlineImageModal() { openModal('modal-inline-img'); }
async function uploadAndInsertInlineImage() {
    const fileInput = document.getElementById('inline-img-file');
    const alt = document.getElementById('inline-img-alt').value.trim();
    const btn = document.getElementById('btn-upload-inline-img');
    if (!fileInput.files || !fileInput.files[0]) { window.vxToast('Pilih file gambar terlebih dahulu.', 'error'); return; }
    if (fileInput.files[0].size > 5 * 1024 * 1024) { window.vxToast('Ukuran gambar maksimal 5 MB.', 'error'); return; }

    btn.disabled = true; btn.textContent = 'Mengunggah...';
    const fd = new FormData();
    fd.append('image', fileInput.files[0]);
    try {
        const res = await fetch(UPLOAD_IMG_URL, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' }, body: fd });
        const data = await res.json();
        if (!res.ok || !data.success || !data.url) throw new Error(data.message || 'Upload gagal');
        const safeAlt = escAttr(alt || 'Ilustrasi artikel');
        insertAtCursor(`<p><img src="${escAttr(data.url)}" alt="${safeAlt}"></p>`, false);
        fileInput.value = '';
        document.getElementById('inline-img-alt').value = '';
        closeModal('modal-inline-img');
        window.vxToast('Gambar berhasil diunggah ke server!', 'success');
    } catch (e) {
        window.vxToast(e.message || 'Gagal mengunggah gambar.', 'error');
    } finally {
        btn.disabled = false; btn.textContent = 'Upload & Sisipkan';
    }
}

// 4. Callout, Tabel, FAQ, Video, Divider
function openCalloutModal() { openModal('modal-callout'); }
function insertCallout() {
    const type = document.getElementById('co-type').value;
    const title = document.getElementById('co-title').value.trim();
    const body = document.getElementById('co-body').value.trim();
    if (!body) { window.vxToast('Isi pesan callout terlebih dahulu.', 'error'); return; }
    const titleAttr = title ? ` title="${escAttr(title)}"` : '';
    insertAtCursor(`[vx-callout type="${type}"${titleAttr}]${body}[/vx-callout]`, true);
    document.getElementById('co-title').value = ''; document.getElementById('co-body').value = '';
    closeModal('modal-callout');
    window.vxToast('Kotak callout ditambahkan!', 'success');
}

function openTableModal() { openModal('modal-table'); }
function insertTableHtml() {
    const rows = Math.min(15, Math.max(1, parseInt(document.getElementById('tbl-rows').value || '3', 10)));
    const cols = Math.min(6, Math.max(1, parseInt(document.getElementById('tbl-cols').value || '3', 10)));
    let html = '<table><thead><tr>' + Array.from({ length: cols }, (_, i) => `<th>Kolom ${i + 1}</th>`).join('') + '</tr></thead><tbody>';
    for (let r = 0; r < rows; r++) {
        html += '<tr>' + Array.from({ length: cols }, (_, c) => `<td>Data ${r + 1}.${c + 1}</td>`).join('') + '</tr>';
    }
    html += '</tbody></table>';
    if (!isRawMode) toggleRawHtmlMode();
    insertAtCursor(html, false);
    closeModal('modal-table');
    window.vxToast('Tabel responsif ditambahkan di mode HTML.', 'success');
}

function openFaqModal() { openModal('modal-faq'); }
function insertFaq() {
    const q = document.getElementById('faq-q').value.trim();
    const a = document.getElementById('faq-a').value.trim();
    if (!q || !a) { window.vxToast('Pertanyaan dan jawaban wajib diisi.', 'error'); return; }
    insertAtCursor(`[vx-faq q="${escAttr(q)}"]${a}[/vx-faq]`, true);
    document.getElementById('faq-q').value = ''; document.getElementById('faq-a').value = '';
    closeModal('modal-faq');
    window.vxToast('Blok FAQ ditambahkan!', 'success');
}

function openVideoEmbedModal() { openModal('modal-video-embed'); document.getElementById('input-video-url').focus(); }
function insertResponsiveVideo() {
    const url = document.getElementById('input-video-url').value.trim();
    const caption = document.getElementById('input-video-caption').value.trim();
    if (!url) { window.vxToast('Masukkan tautan video YouTube terlebih dahulu.', 'error'); return; }
    const capAttr = caption ? ` caption="${escAttr(caption)}"` : '';
    insertAtCursor(`[vx-video url="${escAttr(url)}"${capAttr}]`, true);
    document.getElementById('input-video-url').value = ''; document.getElementById('input-video-caption').value = '';
    closeModal('modal-video-embed');
    window.vxToast('Video YouTube responsif ditambahkan!', 'success');
}
function insertDivider() { insertAtCursor('[vx-divider]', true); }

// Live Preview Renderer (mirrors Article::renderModernShortcodes)
function renderPreviewShortcodes(html) {
    let out = String(html || '');
    out = out.replace(/<p[^>]*>\s*\[vx-divider\]\s*<\/p>|\[vx-divider\]/gi, '<hr class="vx-divider">');
    out = out.replace(/(?:<p[^>]*>\s*)?\[vx-callout([^\]]*)\]([\s\S]*?)\[\/vx-callout\](?:\s*<\/p>)?/gi, (_, a, body) => {
        const type = (a.match(/type="([^"]+)"/i)?.[1] || 'info').toLowerCase();
        const title = a.match(/title="([^"]+)"/i)?.[1] || type.toUpperCase();
        return `<div class="vx-callout vx-callout-${type}"><div><div class="vx-callout-title">${escHtml(title)}</div><div>${body}</div></div></div>`;
    });
    out = out.replace(/(?:<p[^>]*>\s*)?\[vx-faq([^\]]*)\]([\s\S]*?)\[\/vx-faq\](?:\s*<\/p>)?/gi, (_, a, body) => {
        const q = a.match(/q="([^"]+)"/i)?.[1] || 'Pertanyaan';
        return `<details class="vx-faq" open><summary>${escHtml(q)}</summary><div class="vx-faq-body">${body}</div></details>`;
    });
    out = out.replace(/(?:<p[^>]*>\s*)?\[vx-download([^\]]*)\](?:\s*<\/p>)?/gi, (_, a) => {
        const get = (k) => a.match(new RegExp(`${k}="([^"]+)"`, 'i'))?.[1] || '';
        const meta = [get('version'), get('size')].filter(Boolean).join(' • ');
        const pass = get('password') ? `<div class="vx-dl-pass"><span>Password: <code>${escHtml(get('password'))}</code></span></div>` : '';
        const note = get('note') ? `<p class="vx-dl-note">${escHtml(get('note'))}</p>` : '';
        return `<div class="vx-dl-card"><div class="vx-dl-head"><div class="vx-dl-icon">${SVG_ICONS.zip}</div><div class="vx-dl-info"><div class="vx-dl-title">${escHtml(get('title') || 'Paket Unduhan')}</div>${meta ? `<div class="vx-dl-meta">${escHtml(meta)}</div>` : ''}</div><span class="vx-btn vx-btn-primary vx-btn-md">${SVG_ICONS.download}<span>${escHtml(get('btn') || 'Unduh Sekarang')}</span></span></div>${pass}${note}</div>`;
    });
    out = out.replace(/(?:<p[^>]*>\s*)?\[vx-button([^\]]*)\](?:\s*<\/p>)?/gi, (_, a) => {
        const get = (k, d = '') => a.match(new RegExp(`${k}="([^"]+)"`, 'i'))?.[1] || d;
        const icon = get('icon', 'download');
        return `<div class="vx-btn-row"><span class="vx-btn vx-btn-${get('style', 'primary')} vx-btn-${get('size', 'md')}">${icon !== 'none' ? (SVG_ICONS[icon] || '') : ''}<span>${escHtml(get('label', 'Unduh'))}</span></span></div>`;
    });
    out = out.replace(/(?:<p[^>]*>\s*)?\[vx-video([^\]]*)\](?:\s*<\/p>)?/gi, (_, a) => {
        const url = a.match(/url="([^"]+)"/i)?.[1] || '';
        const cap = a.match(/caption="([^"]+)"/i)?.[1] || '';
        const ym = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/|v\/))([A-Za-z0-9_-]{11})/i);
        const embed = ym ? `https://www.youtube.com/embed/${ym[1]}` : url;
        return `<figure class="vx-video-wrap"><div class="vx-video-frame"><iframe src="${escAttr(embed)}" allowfullscreen></iframe></div>${cap ? `<figcaption class="vx-video-caption">${escHtml(cap)}</figcaption>` : ''}</figure>`;
    });
    return out;
}

function openArticlePreviewModal() {
    document.getElementById('pv-title').textContent = document.getElementById('title').value.trim() || 'Judul Artikel';
    document.getElementById('pv-meta').textContent = `Oleh ${document.getElementById('author_name').value} • Kategori: ${document.getElementById('category').value.toUpperCase()}`;
    document.getElementById('pv-thumb').src = document.getElementById('thumbnail-preview-img').src;
    document.getElementById('pv-body').innerHTML = renderPreviewShortcodes(getCurrentContent());
    openModal('modal-article-preview');
}
function setPreviewMode(mode) {
    const stage = document.getElementById('pv-stage');
    const bD = document.getElementById('pv-btn-desktop');
    const bM = document.getElementById('pv-btn-mobile');
    if (mode === 'mobile') {
        stage.style.maxWidth = '375px';
        bM.className = 'px-2.5 py-1 rounded-lg bg-slate-900 text-white font-bold';
        bD.className = 'px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-bold';
    } else {
        stage.style.maxWidth = '48rem';
        bD.className = 'px-2.5 py-1 rounded-lg bg-slate-900 text-white font-bold';
        bM.className = 'px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-bold';
    }
}

// Checklist SEO & AdSense Live
function refreshSeoChecklist() {
    const title = document.getElementById('title')?.value.trim() || '';
    const summary = document.getElementById('summary')?.value.trim() || '';
    const html = getCurrentContent();
    const noCode = html.replace(/<(pre|code|script|style)[^>]*>[\s\S]*?<\/\1>/gi, ' ').replace(/\[vx-[^\]]+\]|\[\/vx-[^\]]+\]/gi, ' ');
    const plain = noCode.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
    const words = plain ? plain.split(' ').length : 0;
    const mins = Math.max(1, Math.ceil(words / 200));

    document.getElementById('live-word-badge').textContent = `${words} kata`;
    document.getElementById('live-readtime-badge').textContent = `${mins} mnt baca`;
    const sumCounter = document.getElementById('summary-counter');
    if (sumCounter) {
        sumCounter.textContent = `${summary.length} / 160 kar`;
        sumCounter.className = summary.length >= 100 && summary.length <= 180 ? 'text-[11px] font-mono text-emerald-600 font-bold' : 'text-[11px] font-mono text-slate-400';
    }

    const checks = [
        { ok: title.length >= 25 && title.length <= 95, label: 'Judul jelas (25–95 karakter)' },
        { ok: summary.length >= 90 && summary.length <= 200, label: 'Ringkasan meta ideal (90–200 kar)' },
        { ok: words >= 600, label: `Isi mendalam >= 600 kata (${words})` },
        { ok: /<h2[\s>]/i.test(html), label: 'Punya subjudul <h2> terstruktur' },
        { ok: !/<img(?![^>]*\balt=["'][^"']+["'])[^>]*>/i.test(html), label: 'Semua gambar punya atribut alt' },
        { ok: !/data:image\//i.test(html), label: 'Bebas gambar Base64 raksasa' },
        { ok: !/sfl\.gl/i.test(html), label: 'Bebas tautan shortlink sfl.gl' },
    ];
    const done = checks.filter(c => c.ok).length;
    const pct = Math.round((done / checks.length) * 100);
    document.getElementById('seo-score-pill').textContent = `${pct}%`;
    document.getElementById('seo-score-bar').style.width = `${pct}%`;
    document.getElementById('seo-score-bar').className = `h-full transition-all duration-300 ${pct >= 85 ? 'bg-emerald-500' : (pct >= 55 ? 'bg-amber-500' : 'bg-rose-500')}`;
    document.getElementById('seo-checklist').innerHTML = checks.map(c =>
        `<li class="flex items-center gap-2 ${c.ok ? 'text-emerald-700 font-semibold' : 'text-slate-500'}"><span>${c.ok ? '✓' : '○'}</span><span>${escHtml(c.label)}</span></li>`
    ).join('');
}

// Auto-save draft lokal
function scheduleAutosave() {
    clearTimeout(autosaveTimer);
    autosaveTimer = setTimeout(() => {
        try {
            localStorage.setItem(DRAFT_KEY, JSON.stringify({
                title: document.getElementById('title').value,
                summary: document.getElementById('summary').value,
                content: getCurrentContent(),
                savedAt: Date.now()
            }));
            const t = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('article-autosave-label').textContent = `Draft lokal tersimpan (${t})`;
        } catch (e) {}
    }, 1000);
}
function checkLocalDraft() {
    try {
        const raw = localStorage.getItem(DRAFT_KEY);
        if (!raw) return;
        const d = JSON.parse(raw);
        if (d && d.content && d.content !== rawTextarea.value && d.content.length > 30) {
            document.getElementById('draft-restore-banner').classList.remove('hidden');
        }
    } catch (e) {}
}
function restoreLocalDraft() {
    try {
        const d = JSON.parse(localStorage.getItem(DRAFT_KEY) || '{}');
        if (d.title) document.getElementById('title').value = d.title;
        if (d.summary) document.getElementById('summary').value = d.summary;
        if (d.content) {
            rawTextarea.value = d.content;
            if (quill && !isRawMode) quill.root.innerHTML = d.content;
        }
        document.getElementById('draft-restore-banner').classList.add('hidden');
        refreshSeoChecklist();
        window.vxToast('Draft lokal dipulihkan.', 'success');
    } catch (e) {}
}
function discardLocalDraft() {
    try { localStorage.removeItem(DRAFT_KEY); } catch (e) {}
    document.getElementById('draft-restore-banner').classList.add('hidden');
}

// Thumbnail tabs
function switchThumbTab(tab) {
    ['upload', 'gallery', 'url'].forEach(t => {
        document.getElementById('thumb-sec-' + t).classList.toggle('hidden', t !== tab);
        document.getElementById('tab-btn-' + t).className = t === tab
            ? 'py-1.5 rounded-lg bg-white text-blue-600 shadow-sm transition'
            : 'py-1.5 rounded-lg text-slate-500 hover:text-slate-800 transition';
    });
}
function previewSelectedFile(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    if (file.size > 5 * 1024 * 1024) { window.vxToast('Ukuran gambar maksimal 5 MB.', 'error'); input.value = ''; return; }
    document.getElementById('file-info-name').textContent = file.name;
    document.getElementById('file-info-size').textContent = `(${(file.size / 1024).toFixed(1)} KB)`;
    document.getElementById('file-info-bar').classList.remove('hidden');
    document.getElementById('upload-zone').classList.add('hidden');
    const reader = new FileReader();
    reader.onload = (e) => {
        document.getElementById('thumbnail-preview-img').src = e.target.result;
        document.getElementById('thumb-source-tag').textContent = 'Unggahan Baru';
    };
    reader.readAsDataURL(file);
}
function handleDropFile(e) {
    e.preventDefault();
    document.getElementById('upload-zone').classList.remove('border-blue-600', 'bg-blue-50');
    if (e.dataTransfer.files && e.dataTransfer.files[0]) {
        const input = document.getElementById('thumbnail_file');
        input.files = e.dataTransfer.files;
        previewSelectedFile(input);
    }
}
function clearSelectedFile() {
    document.getElementById('thumbnail_file').value = '';
    document.getElementById('file-info-bar').classList.add('hidden');
    document.getElementById('upload-zone').classList.remove('hidden');
    document.getElementById('thumbnail-preview-img').src = document.getElementById('thumbnail_url').value || '{{ $article->safe_thumbnail }}';
    document.getElementById('thumb-source-tag').textContent = 'Tersimpan';
}
function updateThumbnailPreview(url) {
    if (!url) return;
    document.getElementById('thumbnail-preview-img').src = url;
    document.getElementById('thumb-source-tag').textContent = 'Dari URL/Galeri';
}
function setPresetThumbnail(url) {
    document.getElementById('thumbnail_url').value = url;
    updateThumbnailPreview(url);
    window.vxToast('Gambar sampul dipilih dari galeri lokal.', 'info');
}

// Submit handler
function submitArticleWithStatus(targetStatus, afterSave = 'index') {
    const form = document.getElementById('article-form');
    if (targetStatus) {
        const r = document.querySelector(`input[name="status"][value="${targetStatus}"]`);
        if (r) r.checked = true;
    }
    document.getElementById('after_save').value = afterSave;
    if (!isRawMode && quill) rawTextarea.value = quill.root.innerHTML;

    const title = document.getElementById('title').value.trim();
    if (!title) { window.vxToast('Judul artikel wajib diisi!', 'error'); document.getElementById('title').focus(); return false; }

    const contentVal = rawTextarea.value.trim();
    const textOnly = contentVal.replace(/<[^>]*>/g, '').trim();
    if (!textOnly && !/<img|<iframe|\[vx-/i.test(contentVal)) {
        window.vxToast('Konten artikel tidak boleh kosong!', 'error'); return false;
    }

    try { localStorage.removeItem(DRAFT_KEY); } catch (e) {}
    document.querySelectorAll('.btn-submit-action').forEach(b => { b.disabled = true; b.classList.add('opacity-70', 'cursor-wait'); });
    form.submit();
    return true;
}

document.getElementById('article-form').addEventListener('submit', (e) => {
    e.preventDefault();
    submitArticleWithStatus();
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        ['modal-btn-builder','modal-dl-card','modal-inline-img','modal-callout','modal-table','modal-faq','modal-video-embed','modal-article-preview'].forEach(closeModal);
    }
});

document.addEventListener('DOMContentLoaded', () => {
    refreshSeoChecklist();
    checkLocalDraft();
});
</script>
@endpush
@endsection

@extends('layouts.admin')

@section('title', ($resource->exists ? 'Edit Item Unduhan' : 'Tambah Item Unduhan') . ' - ' . ($settings['app_name'] ?? 'VxAI'))
@section('header_title', $resource->exists ? 'Edit Item Pusat Unduhan' : 'Tambah Item Pusat Unduhan')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.downloads') }}" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center font-bold transition">←</a>
            <div>
                <h1 class="text-lg font-black text-slate-900">{{ $resource->exists ? 'Perbarui Sumber Daya' : 'Publikasikan Aplikasi / Source Code Baru' }}</h1>
                <p class="text-xs text-slate-500">Unggah file langsung (.zip/.pdf/.html), tautkan link eksternal, atau sertakan kode Live Playground.</p>
            </div>
        </div>
        @if($resource->exists && $resource->status === 'published')
            <a href="{{ route('public.downloads.detail', $resource->slug) }}" target="_blank" class="px-4 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold border border-blue-200 hover:bg-blue-100 transition">Pratinjau ↗</a>
        @endif
    </div>

    <form action="{{ $resource->exists ? route('admin.downloads.update', $resource->id) : route('admin.downloads.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($resource->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Kolom Kiri -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Aplikasi / Source Code *</label>
                        <input type="text" name="title" value="{{ old('title', $resource->title) }}" required placeholder="Contoh: Starter Template Landing Page Sekolah SMK"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ringkasan Singkat</label>
                        <textarea name="summary" rows="2" placeholder="Deskripsi singkat 1-2 kalimat untuk kartu katalog..."
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-700 focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('summary', $resource->summary) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Dokumentasi &amp; Panduan Penggunaan (HTML)</label>
                        <textarea name="description" rows="8" placeholder="<h2>Fitur Utama</h2><ul><li>...</li></ul>"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 font-mono text-xs text-slate-800 focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('description', $resource->description) }}</textarea>
                        <p class="text-[11px] text-slate-400 mt-1">Dokumentasi yang lengkap membantu pembaca dan menjaga kepatuhan kualitas AdSense.</p>
                    </div>
                </div>

                <!-- Kode Starter Opsional untuk Live Playground -->
                <div class="bg-slate-900 text-white p-6 rounded-3xl border border-slate-800 shadow-sm space-y-4">
                    <div>
                        <h3 class="text-sm font-bold">Integrasi Live Playground (Opsional untuk Source Code)</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Jika diisi, pengunjung bisa klik <strong>"Buka di Playground"</strong> atau langsung mengunduh bundel file <code>.html</code> siap pakai meskipun tanpa upload ZIP.</p>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[11px] font-mono text-orange-400 mb-1">HTML Starter</label>
                            <textarea name="playground_html" rows="4" class="w-full p-3 rounded-xl bg-slate-950 border border-slate-800 font-mono text-xs text-slate-200 focus:outline-none focus:border-blue-500">{{ old('playground_html', $resource->playground_html) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] font-mono text-sky-400 mb-1">CSS Starter</label>
                            <textarea name="playground_css" rows="4" class="w-full p-3 rounded-xl bg-slate-950 border border-slate-800 font-mono text-xs text-slate-200 focus:outline-none focus:border-blue-500">{{ old('playground_css', $resource->playground_css) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] font-mono text-amber-400 mb-1">JavaScript Starter</label>
                            <textarea name="playground_js" rows="4" class="w-full p-3 rounded-xl bg-slate-950 border border-slate-800 font-mono text-xs text-slate-200 focus:outline-none focus:border-blue-500">{{ old('playground_js', $resource->playground_js) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kategori</label>
                        <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                            <option value="app" {{ old('category', $resource->category) === 'app' ? 'selected' : '' }}>Aplikasi Portabel</option>
                            <option value="source_code" {{ old('category', $resource->category) === 'source_code' ? 'selected' : '' }}>Source Code</option>
                            <option value="ebook" {{ old('category', $resource->category) === 'ebook' ? 'selected' : '' }}>Panduan &amp; E-Book (PDF)</option>
                            <option value="template" {{ old('category', $resource->category) === 'template' ? 'selected' : '' }}>Template UI</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Versi</label>
                            <input type="text" name="version" value="{{ old('version', $resource->version ?: 'v1.0') }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ukuran</label>
                            <input type="text" name="file_size" value="{{ old('file_size', $resource->file_size) }}" placeholder="Otomatis / 2.4 MB" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Upload File Langsung (.zip / .pdf / .html)</label>
                        @if(!empty($resource->file_path))
                            <p class="text-[11px] font-mono text-emerald-700 mb-1.5 break-all">Aktif: {{ $resource->file_path }}</p>
                        @endif
                        <input type="file" name="resource_file" accept=".zip,.pdf,.html,.htm,.txt,.rar,.7z" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-950 file:text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Atau Link Eksternal (Google Drive / GitHub)</label>
                        <input type="url" name="external_url" value="{{ old('external_url', $resource->external_url) }}" placeholder="https://drive.google.com/..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password Ekstrak ZIP (Opsional)</label>
                        <input type="text" name="extract_password" value="{{ old('extract_password', $resource->extract_password) }}" placeholder="Kosongkan jika tanpa password" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Link Panduan / Demo (Opsional)</label>
                        <input type="text" name="demo_url" value="{{ old('demo_url', $resource->demo_url) }}" placeholder="/berita/..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Gambar Sampul (Upload / URL)</label>
                        <input type="file" name="thumbnail_file" accept="image/*" class="w-full text-xs text-slate-500 mb-2">
                        <input type="text" name="thumbnail_url" value="{{ old('thumbnail_url', $resource->thumbnail_url) }}" placeholder="/images/articles/..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status Publikasi</label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                            <option value="published" {{ old('status', $resource->status ?: 'published') === 'published' ? 'selected' : '' }}>Tayang Publik</option>
                            <option value="draft" {{ old('status', $resource->status) === 'draft' ? 'selected' : '' }}>Draft (Arsip)</option>
                        </select>
                    </div>

                    <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $resource->is_featured) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                        <span>Tandai sebagai Item Unggulan</span>
                    </label>

                    <button type="submit" class="w-full bg-slate-950 hover:bg-blue-600 text-white font-bold py-3 rounded-xl text-sm transition">
                        {{ $resource->exists ? 'Simpan Perubahan' : 'Publikasikan Unduhan' }}
                    </button>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

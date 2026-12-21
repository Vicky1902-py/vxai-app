@extends('layouts.admin')

@section('title', 'Manajemen Pusat Unduhan - ' . ($settings['app_name'] ?? 'VxAI'))
@section('header_title', 'Manajemen Pusat Unduhan')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-sm">
        <div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">Pusat Unduhan Aplikasi, Source Code &amp; E-Book</h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola paket aplikasi portabel, starter source code HTML/CSS/JS, templat UI, serta panduan PDF yang tampil di <a href="{{ route('public.downloads') }}" target="_blank" class="text-blue-600 font-semibold hover:underline">/unduhan</a>.
            </p>
        </div>

        <a href="{{ route('admin.downloads.create') }}" class="bg-slate-950 hover:bg-blue-600 text-white font-bold text-xs px-5 py-3 rounded-2xl transition shadow-sm shrink-0">
            + Tambah Item Unduhan
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-200/90 shadow-sm flex flex-col md:flex-row justify-between items-stretch md:items-center gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('admin.downloads') }}" class="px-3.5 py-1.5 rounded-xl transition {{ !request('kategori') ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua</a>
            <a href="{{ route('admin.downloads', ['kategori' => 'app']) }}" class="px-3.5 py-1.5 rounded-xl transition {{ request('kategori') === 'app' ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Aplikasi</a>
            <a href="{{ route('admin.downloads', ['kategori' => 'source_code']) }}" class="px-3.5 py-1.5 rounded-xl transition {{ request('kategori') === 'source_code' ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Source Code</a>
            <a href="{{ route('admin.downloads', ['kategori' => 'ebook']) }}" class="px-3.5 py-1.5 rounded-xl transition {{ request('kategori') === 'ebook' ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Panduan &amp; PDF</a>
            <a href="{{ route('admin.downloads', ['kategori' => 'template']) }}" class="px-3.5 py-1.5 rounded-xl transition {{ request('kategori') === 'template' ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Template UI</a>
        </div>

        <form method="GET" action="{{ route('admin.downloads') }}" class="flex items-center gap-2 w-full md:w-72">
            @if(request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama item..." class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-950 text-white text-xs font-bold">Cari</button>
        </form>
    </div>

    <!-- Tabel Unduhan -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-4 px-6">Judul &amp; Ringkasan</th>
                        <th class="py-4 px-4">Kategori</th>
                        <th class="py-4 px-4">Versi / Ukuran</th>
                        <th class="py-4 px-4 text-center">Jumlah Unduhan</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($resources as $res)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $res->safe_thumbnail }}" alt="{{ $res->title }}" class="w-14 h-10 object-cover rounded-xl border border-slate-200 shrink-0">
                                    <div class="max-w-md">
                                        <div class="flex items-center gap-2">
                                            @if($res->is_featured)
                                                <span class="px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 text-[9px] font-bold">Unggulan</span>
                                            @endif
                                            <a href="{{ route('public.downloads.detail', $res->slug) }}" target="_blank" class="font-bold text-slate-900 hover:text-blue-600 line-clamp-1 text-sm">{{ $res->title }}</a>
                                        </div>
                                        <p class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">{{ $res->summary }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-[11px]">{{ $res->category_label }}</span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono text-[11px]">
                                {{ $res->version ?: '-' }} • {{ $res->file_size ?: '-' }}
                            </td>
                            <td class="py-4 px-4 text-center font-mono font-bold text-slate-900 whitespace-nowrap">
                                {{ number_format($res->downloads_count) }}x
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($res->status === 'published')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Tayang</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Draft</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.downloads.edit', $res->id) }}" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-600 text-slate-700 hover:text-white font-semibold transition">Edit</a>
                                    <form action="{{ route('admin.downloads.delete', $res->id) }}" method="POST" data-confirm="Hapus item unduhan ini?" data-confirm-title="Hapus Unduhan" data-confirm-ok="Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-semibold transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">Belum ada item unduhan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($resources->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $resources->links() }}</div>
        @endif
    </div>

</div>
@endsection

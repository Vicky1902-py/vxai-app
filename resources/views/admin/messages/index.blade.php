@extends('layouts.admin')

@section('title', 'Kotak Masuk Pesan Kontak - ' . ($settings['app_name'] ?? 'VxAI'))
@section('header_title', 'Kotak Masuk Pesan Pengunjung')

@section('content')
<div class="space-y-6">

    <!-- Filter -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm flex flex-wrap justify-between items-center gap-3">
        <div>
            <h1 class="text-lg font-black text-slate-900">Pesan &amp; Masukan dari Halaman Kontak</h1>
            <p class="text-xs text-slate-500 mt-0.5">Seluruh pesan dari formulir <a href="{{ route('contact') }}" target="_blank" class="text-blue-600 font-semibold hover:underline">/contact</a> tersimpan otomatis di sini.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('admin.messages') }}" class="px-3.5 py-1.5 rounded-xl {{ ($statusFilter ?? 'all') === 'all' ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua ({{ $counts['all'] ?? 0 }})</a>
            <a href="{{ route('admin.messages', ['status' => 'unread']) }}" class="px-3.5 py-1.5 rounded-xl {{ ($statusFilter ?? '') === 'unread' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Belum Dibaca ({{ $counts['unread'] ?? 0 }})</a>
            <a href="{{ route('admin.messages', ['status' => 'replied']) }}" class="px-3.5 py-1.5 rounded-xl {{ ($statusFilter ?? '') === 'replied' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Sudah Dibalas ({{ $counts['replied'] ?? 0 }})</a>
        </div>
    </div>

    <!-- Daftar Pesan -->
    <div class="space-y-4">
        @forelse($messages as $msg)
            <div class="bg-white rounded-3xl border {{ $msg->status === 'unread' ? 'border-blue-300 ring-1 ring-blue-100' : 'border-slate-200/90' }} p-6 shadow-sm space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-bold text-slate-900 text-sm">{{ $msg->name }}</h3>
                            <span class="font-mono text-xs text-blue-600">{{ $msg->email }}</span>
                            @if($msg->status === 'unread')
                                <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 text-[10px] font-bold">Baru</span>
                            @elseif($msg->status === 'replied')
                                <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-700 text-[10px] font-bold">Selesai / Dibalas</span>
                            @else
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold">Sudah Dibaca</span>
                            @endif
                        </div>
                        <p class="text-xs font-semibold text-slate-500 mt-1">
                            Topik: <span class="text-slate-700">{{ $msg->topic }}</span> • {{ $msg->created_at?->diffForHumans() }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <a href="mailto:{{ $msg->email }}?subject={{ urlencode('Re: [' . $msg->topic . '] VxAI Coding Lab') }}" class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white font-semibold transition">Balas Email</a>

                        <form action="{{ route('admin.messages.status', $msg->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="{{ $msg->status === 'replied' ? 'read' : 'replied' }}">
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-emerald-600 text-slate-700 hover:text-white font-semibold transition">
                                {{ $msg->status === 'replied' ? 'Tandai Dibaca' : 'Tandai Selesai' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.messages.delete', $msg->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-semibold transition">Hapus</button>
                        </form>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs sm:text-sm text-slate-700 leading-relaxed">
                    {{ $msg->message }}
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/90 text-slate-400 text-xs">
                Belum ada pesan masuk dari pengunjung.
            </div>
        @endforelse
    </div>

    @if($messages->hasPages())
        <div class="pt-4">{{ $messages->links() }}</div>
    @endif

</div>
@endsection

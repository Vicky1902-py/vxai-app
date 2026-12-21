@extends('layouts.admin')

@section('title', 'Kotak Masuk Pesan Kontak - ' . ($settings['app_name'] ?? 'VxAI'))
@section('header_title', 'Kotak Masuk Pesan Pengunjung')

@section('content')
<div class="space-y-6">

    <!-- Filter & Aksi Cepat Anti-Spam -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-sm flex flex-wrap justify-between items-center gap-3">
        <div>
            <h1 class="text-lg font-black text-slate-900">Pesan &amp; Masukan dari Halaman Kontak</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Seluruh pesan dari <a href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 font-semibold hover:underline">/contact</a> dilindungi Honeypot + Verifikasi Anti-Bot.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('admin.messages') }}" class="px-3.5 py-1.5 rounded-xl {{ ($statusFilter ?? 'all') === 'all' ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Semua ({{ $counts['all'] ?? 0 }})</a>
            <a href="{{ route('admin.messages', ['status' => 'unread']) }}" class="px-3.5 py-1.5 rounded-xl {{ ($statusFilter ?? '') === 'unread' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Belum Dibaca ({{ $counts['unread'] ?? 0 }})</a>
            <a href="{{ route('admin.messages', ['status' => 'replied']) }}" class="px-3.5 py-1.5 rounded-xl {{ ($statusFilter ?? '') === 'replied' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Sudah Dibalas ({{ $counts['replied'] ?? 0 }})</a>
            @if(($counts['spam'] ?? 0) > 0)
                <a href="{{ route('admin.messages', ['status' => 'spam']) }}" class="px-3.5 py-1.5 rounded-xl {{ ($statusFilter ?? '') === 'spam' ? 'bg-amber-600 text-white' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}">Terdeteksi Spam ({{ $counts['spam'] }})</a>
                <form action="{{ route('admin.messages.delete_spam') }}" method="POST" data-confirm="Hapus seluruh {{ $counts['spam'] }} pesan yang terdeteksi spam otomatis?" data-confirm-title="Bersihkan Spam" data-confirm-ok="Bersihkan">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition">
                        Bersihkan Spam ({{ $counts['spam'] }})
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($messages->count() > 0)
        <form id="bulk-delete-form" action="{{ route('admin.messages.bulk_delete') }}" method="POST" data-confirm="Hapus seluruh pesan yang dicentang?" class="bg-slate-50 border border-slate-200/80 rounded-2xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
            @csrf
            <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer select-none">
                <input type="checkbox" id="select-all-messages" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span>Pilih semua di halaman ini</span>
            </label>
            <button type="submit" id="bulk-delete-btn" disabled class="px-3.5 py-1.5 rounded-xl bg-rose-600 text-white font-bold disabled:opacity-40 disabled:cursor-not-allowed hover:bg-rose-700 transition">
                Hapus Terpilih (<span id="selected-count">0</span>)
            </button>
        </form>
    @endif

    <!-- Daftar Pesan -->
    <div class="space-y-4">
        @forelse($messages as $msg)
            @php
                $isSpam = !empty($msg->spam_check['is_spam']);
                $spamReason = $msg->spam_check['reason'] ?? null;
            @endphp
            <div class="bg-white rounded-3xl border {{ $isSpam ? 'border-amber-300 ring-1 ring-amber-100' : ($msg->status === 'unread' ? 'border-blue-300 ring-1 ring-blue-100' : 'border-slate-200/90') }} p-6 shadow-sm space-y-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <input type="checkbox" form="bulk-delete-form" name="ids[]" value="{{ $msg->id }}" class="msg-checkbox mt-1 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-bold text-slate-900 text-sm">{{ $msg->name }}</h3>
                                <span class="font-mono text-xs text-blue-600">{{ $msg->email }}</span>
                                @if($isSpam)
                                    <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-bold" title="{{ $spamReason }}">
                                        ⚠ Potensi Spam{{ $spamReason ? ': ' . $spamReason : '' }}
                                    </span>
                                @endif
                                @if($msg->status === 'unread')
                                    <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 text-[10px] font-bold">Baru</span>
                                @elseif($msg->status === 'replied')
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-700 text-[10px] font-bold">Selesai / Dibalas</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold">Sudah Dibaca</span>
                                @endif
                            </div>
                            <p class="text-xs font-semibold text-slate-500 mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                                <span>Topik: <span class="text-slate-700">{{ $msg->topic }}</span></span>
                                <span>•</span>
                                <span>{{ $msg->created_at?->format('d M Y, H:i') }} ({{ $msg->created_at?->diffForHumans() }})</span>
                                @if(!empty($msg->ip_address))
                                    <span>•</span>
                                    <span class="font-mono text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">IP: {{ $msg->ip_address }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        @if(!$isSpam)
                            <a href="mailto:{{ $msg->email }}?subject={{ urlencode('Re: [' . $msg->topic . '] VxAI Coding Lab') }}" class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white font-semibold transition">Balas Email</a>
                        @endif

                        <form action="{{ route('admin.messages.status', $msg->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="{{ $msg->status === 'replied' ? 'read' : 'replied' }}">
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-emerald-600 text-slate-700 hover:text-white font-semibold transition">
                                {{ $msg->status === 'replied' ? 'Tandai Dibaca' : 'Tandai Selesai' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.messages.delete', $msg->id) }}" method="POST" data-confirm="Hapus pesan ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-semibold transition">Hapus</button>
                        </form>
                    </div>
                </div>

                <div class="p-4 rounded-2xl {{ $isSpam ? 'bg-amber-50/50 border-amber-200/80' : 'bg-slate-50 border-slate-200/80' }} border text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line break-words">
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select-all-messages');
    const checkboxes = Array.from(document.querySelectorAll('.msg-checkbox'));
    const bulkBtn = document.getElementById('bulk-delete-btn');
    const countEl = document.getElementById('selected-count');

    function syncBulkState() {
        const checked = checkboxes.filter(cb => cb.checked).length;
        if (countEl) countEl.textContent = checked;
        if (bulkBtn) bulkBtn.disabled = checked === 0;
        if (selectAll) selectAll.checked = checkboxes.length > 0 && checked === checkboxes.length;
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
            syncBulkState();
        });
    }
    checkboxes.forEach(cb => cb.addEventListener('change', syncBulkState));
});
</script>
@endsection

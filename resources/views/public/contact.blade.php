@extends('layouts.public')

@section('title', 'Hubungi Kami (Contact) - ' . ($settings['app_name'] ?? 'VxAI Coding Lab'))
@section('meta_description', 'Saluran kontak resmi VxAI Coding Lab untuk pertanyaan pembelajaran koding, koreksi artikel, kolaborasi sekolah SMK, serta informasi kebijakan privasi dan kemitraan.')
@section('disable_adsense', true)

@section('content')
@php
    $waRaw = preg_replace('/[^0-9]/', '', (string) ($settings['contact_whatsapp'] ?? '082146731290'));
    $waIntl = str_starts_with($waRaw, '0') ? '62' . substr($waRaw, 1) : (str_starts_with($waRaw, '62') ? $waRaw : '62' . $waRaw);
    $waDisplay = '+' . substr($waIntl, 0, 2) . ' ' . substr($waIntl, 2, 3) . '-' . substr($waIntl, 5, 4) . '-' . substr($waIntl, 9);
@endphp
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
    <div class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200/90 space-y-8 text-slate-700 leading-relaxed text-sm">

        <header class="border-b border-slate-200/80 pb-5 space-y-2">
            <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-blue-600 font-semibold block">Layanan &amp; Kolaborasi</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">Hubungi Pengelola</h1>
            <p class="text-sm text-slate-600">
                Kami menyambut pertanyaan teknis, koreksi artikel, permintaan sumber daya pembelajaran, maupun kerja sama sekolah kejuruan melalui formulir atau saluran resmi di bawah ini.
            </p>
        </header>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium flex items-center gap-2.5">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- Info Kontak Resmi -->
            <div class="space-y-4 bg-slate-50/90 p-6 rounded-2xl border border-slate-200/80">
                <h2 class="text-sm font-bold text-slate-950 uppercase tracking-wider">Saluran Komunikasi Resmi</h2>
                <div>
                    <span class="block text-[11px] text-slate-500 font-medium">Email Redaksi &amp; Dukungan</span>
                    <a href="mailto:{{ $settings['contact_email'] ?? 'admin@vxai.online' }}" class="text-blue-600 font-semibold hover:underline text-sm font-mono">
                        {{ $settings['contact_email'] ?? 'admin@vxai.online' }}
                    </a>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-500 font-medium">WhatsApp Layanan Pendidik &amp; Siswa</span>
                    <a href="https://wa.me/{{ $waIntl }}?text={{ urlencode('Halo Admin VxAI Coding Lab, saya ingin menghubungi pengelola:') }}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 font-semibold hover:underline text-sm font-mono">
                        {{ $waDisplay }}
                    </a>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-500 font-medium">Lokasi Operasional</span>
                    <span class="text-slate-900 font-medium">Kupang, Nusa Tenggara Timur (NTT), Indonesia</span>
                </div>
                <div>
                    <span class="block text-[11px] text-slate-500 font-medium">Waktu Respon</span>
                    <span class="text-slate-600">Senin – Jumat, 08.00 – 17.00 WITA</span>
                </div>
            </div>

            <!-- Form Pesan Langsung ke Kotak Masuk Pengelola -->
            <div class="space-y-4">
                <h2 class="text-sm font-bold text-slate-950 uppercase tracking-wider">Kirim Pesan Langsung</h2>
                <form action="{{ route('public.contact.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <!-- Kolom jebakan anti-bot (disembunyikan dari pengguna asli) -->
                    <div class="hidden" aria-hidden="true">
                        <label for="vx-hp-fax">Nomor Fax Perusahaan</label>
                        <input type="text" id="vx-hp-fax" name="vx_hp_fax" value="" tabindex="-1" autocomplete="new-password">
                    </div>
                    <div>
                        <label for="contact-name" class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                        <input type="text" id="contact-name" name="name" value="{{ old('name') }}"
                               class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600" placeholder="Nama Anda" required>
                    </div>
                    <div>
                        <label for="contact-email" class="block text-xs font-semibold text-slate-600 mb-1">Alamat Email</label>
                        <input type="email" id="contact-email" name="email" value="{{ old('email') }}"
                               class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600" placeholder="nama@email.com" required>
                    </div>
                    <div>
                        <label for="contact-topic" class="block text-xs font-semibold text-slate-600 mb-1">Topik / Keperluan</label>
                        <select id="contact-topic" name="topic" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                            <option value="Pertanyaan Materi & Playground" {{ old('topic') === 'Pertanyaan Materi & Playground' ? 'selected' : '' }}>Pertanyaan Materi &amp; Playground</option>
                            <option value="Aplikasi & Unduhan Source Code" {{ old('topic') === 'Aplikasi & Unduhan Source Code' ? 'selected' : '' }}>Aplikasi &amp; Unduhan Source Code</option>
                            <option value="Koreksi Artikel / Laporan Bug" {{ old('topic') === 'Koreksi Artikel / Laporan Bug' ? 'selected' : '' }}>Koreksi Artikel / Laporan Bug</option>
                            <option value="Kerjasama Sekolah & Guru SMK" {{ old('topic') === 'Kerjasama Sekolah & Guru SMK' ? 'selected' : '' }}>Kerjasama Sekolah &amp; Guru SMK</option>
                            <option value="Privasi, Hak Cipta & Kemitraan" {{ old('topic') === 'Privasi, Hak Cipta & Kemitraan' ? 'selected' : '' }}>Privasi, Hak Cipta &amp; Kemitraan</option>
                        </select>
                    </div>
                    <div>
                        <label for="contact-msg" class="block text-xs font-semibold text-slate-600 mb-1">Pesan / Masukan</label>
                        <textarea id="contact-msg" name="message" rows="3"
                                  class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600" placeholder="Tuliskan pesan Anda secara jelas..." required>{{ old('message') }}</textarea>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/90 flex items-center justify-between gap-3">
                        <label for="contact-captcha" class="text-xs font-semibold text-slate-700">
                            Verifikasi Anti-Bot: <span class="font-mono font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">{{ $captchaQuestion ?? '3 + 4' }} = ?</span>
                        </label>
                        <input type="number" id="contact-captcha" name="captcha_answer" inputmode="numeric" min="0" max="99"
                               class="w-24 px-3 py-1.5 border border-slate-300 bg-white rounded-lg text-sm font-mono font-bold text-center focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600" placeholder="Hasil" required>
                    </div>
                    <button type="submit" class="w-full bg-slate-950 hover:bg-blue-600 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                        Kirim Pesan
                    </button>
                </form>
            </div>

        </div>

        <div class="pt-5 border-t border-slate-100 space-y-1.5">
            <h2 class="text-sm font-bold text-slate-950">Panduan Pengajuan Koreksi &amp; Hak Cipta</h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                Jika Anda menemukan kesalahan teknis pada tutorial kode, berkas unduhan bermasalah, atau memiliki pertanyaan terkait hak cipta serta kebijakan privasi data siswa, sertakan URL halaman yang dimaksud pada pesan Anda agar tim kami segera menindaklanjutinya.
            </p>
        </div>

    </div>
</div>
@endsection

@extends('layouts.public')

@section('title', 'Hubungi Kami (Contact) - ' . ($settings['app_name'] ?? 'VxAI Coding Lab'))
@section('meta_description', 'Saluran kontak resmi VxAI Coding Lab untuk pertanyaan pembelajaran koding, koreksi artikel, kolaborasi sekolah SMK, serta informasi kebijakan privasi dan kemitraan.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl p-8 md:p-12 border border-gray-200 shadow-sm space-y-6 text-gray-700 leading-relaxed text-sm">
        
        <h1 class="text-3xl font-black text-gray-900 border-b pb-4">Hubungi Pengelola</h1>

        <p class="text-base text-gray-800">
            Kami menyambut setiap pertanyaan, masukan, koreksi teknis artikel, maupun usulan kolaborasi pendidikan dari siswa, guru, institusi sekolah SMK/SMA, dan pembaca umum. Anda dapat menghubungi tim pengelola <strong>{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}</strong> melalui saluran resmi di bawah ini.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-2">
            
            <!-- Info Kontak -->
            <div class="space-y-4 bg-gray-50 p-6 rounded-2xl border border-gray-200">
                <h2 class="text-base font-bold text-gray-900">Saluran Komunikasi Resmi</h2>
                <div>
                    <span class="block text-xs text-gray-500 font-semibold">Email Redaksi & Dukungan:</span>
                    <a href="mailto:{{ $settings['contact_email'] ?? 'admin@vxai.online' }}" class="text-blue-600 font-bold hover:underline text-sm">
                        {{ $settings['contact_email'] ?? 'admin@vxai.online' }}
                    </a>
                </div>
                <div>
                    <span class="block text-xs text-gray-500 font-semibold">WhatsApp Layanan Pendidik & Siswa:</span>
                    <a href="https://wa.me/6282146731290?text={{ urlencode('Halo Admin VxAI Coding Lab, saya ingin menghubungi pengelola:') }}" target="_blank" rel="noopener noreferrer" class="text-emerald-600 font-bold hover:underline text-sm">
                        +62 821-4673-1290
                    </a>
                </div>
                <div>
                    <span class="block text-xs text-gray-500 font-semibold">Lokasi Operasional:</span>
                    <span class="text-gray-800 font-medium">Kupang, Nusa Tenggara Timur (NTT), Indonesia</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-500 font-semibold">Waktu Respon:</span>
                    <span class="text-gray-600">Senin – Jumat, 08.00 – 17.00 WITA (maksimal 1–2 hari kerja)</span>
                </div>
            </div>

            <!-- Form Pesan Sederhana (Mailto) -->
            <div class="space-y-4">
                <h2 class="text-base font-bold text-gray-900">Kirim Pesan Cepat</h2>
                <form onsubmit="kirimEmail(event)" class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                        <input type="text" id="contact-name" class="w-full px-3 py-2 border rounded-xl text-sm" placeholder="Nama Anda" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Topik / Keperluan</label>
                        <select id="contact-topic" class="w-full px-3 py-2 border rounded-xl text-sm bg-white">
                            <option value="Pertanyaan Materi & Playground">Pertanyaan Materi & Playground</option>
                            <option value="Koreksi Artikel / Laporan Bug">Koreksi Artikel / Laporan Bug</option>
                            <option value="Kerjasama Sekolah & Guru SMK">Kerjasama Sekolah & Guru SMK</option>
                            <option value="Privasi, Hak Cipta & Kemitraan">Privasi, Hak Cipta & Kemitraan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pesan / Masukan</label>
                        <textarea id="contact-msg" rows="3" class="w-full px-3 py-2 border rounded-xl text-sm" placeholder="Tuliskan pesan Anda secara jelas..." required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-sm transition shadow">
                        Kirim Pesan via Email
                    </button>
                </form>
            </div>

        </div>

        <div class="pt-4 border-t border-gray-100 space-y-2">
            <h2 class="text-base font-bold text-gray-900">Panduan Pengajuan Koreksi & Hak Cipta</h2>
            <p class="text-xs text-gray-600 leading-relaxed">
                Jika Anda menemukan kesalahan teknis pada tutorial kode, tautan rusak, atau memiliki pertanyaan terkait penggunaan konten, hak cipta (DMCA), maupun kebijakan privasi data siswa, silakan sertakan URL halaman yang dimaksud pada pesan Anda agar tim kami dapat menindaklanjutinya dengan cepat dan akurat.
            </p>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function kirimEmail(e) {
        e.preventDefault();
        const nama = document.getElementById('contact-name').value;
        const topic = document.getElementById('contact-topic').value;
        const msg = document.getElementById('contact-msg').value;
        const adminEmail = "{{ $settings['contact_email'] ?? 'admin@vxai.online' }}";
        window.location.href = `mailto:${adminEmail}?subject=${encodeURIComponent('[' + topic + '] dari ' + nama)}&body=${encodeURIComponent(msg)}`;
    }
</script>
@endpush
@endsection

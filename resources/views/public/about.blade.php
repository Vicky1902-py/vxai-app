@extends('layouts.public')

@section('title', 'Tentang Kami (About Us) - ' . ($settings['app_name'] ?? 'VxAI Coding Lab'))
@section('meta_description', 'Profil resmi VxAI Coding Lab: visi, misi pendidikan vokasi, standar editorial teknis, pengembang platform, serta komitmen akses gratis pembelajaran koding dan AI di Indonesia.')
@section('disable_adsense', true)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-3xl p-8 md:p-12 border border-gray-200 shadow-sm space-y-6 text-gray-700 leading-relaxed text-sm">
        
        <div class="border-b pb-5 space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold">
                <span>🎓</span> <span>Profil Resmi & Transparansi Platform</span>
            </span>
            <h1 class="text-3xl font-black text-gray-900">Tentang {{ $settings['app_name'] ?? 'VxAI Coding Lab' }}</h1>
        </div>

        <p class="text-base text-gray-800 font-medium leading-relaxed">
            <strong>{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}</strong> (<code>vxai.online</code>) adalah platform edukasi teknologi, portal artikel tutorial teruji, dan laboratorium praktik koding interaktif berbasis browser yang dibangun untuk mempercepat penguasaan pemrograman web dan literasi kecerdasan artifisial (AI) bagi pelajar SMK, mahasiswa, guru, serta pembelajar otodidak di seluruh Indonesia.
        </p>

        <div class="my-6 p-6 bg-blue-50 border-l-4 border-blue-600 rounded-r-2xl">
            <h2 class="text-lg font-bold text-blue-900 mb-2">Visi Kami</h2>
            <p class="text-blue-800 text-sm leading-relaxed">
                Membuka akses pembelajaran pemrograman dan kecerdasan artifisial yang autentik, terstruktur, cepat, dan bebas hambatan perangkat bagi seluruh pelajar dan pendidik Indonesia—dimulai dari ruang-ruang kelas vokasi di Nusa Tenggara Timur (NTT) hingga pembelajar mandiri di seluruh Nusantara.
            </p>
        </div>

        <h2 class="text-xl font-bold text-gray-900 pt-2">Ekosistem & Misi Utama Platform</h2>
        <ul class="space-y-3">
            <li class="flex items-start gap-3">
                <span class="text-blue-600 font-bold">✓</span>
                <span><strong>Live Code Playground 10 Level Tanpa Instalasi:</strong> Menyediakan editor HTML5, CSS3, dan JavaScript langsung di browser dengan pratinjau seketika (real-time sandbox), sehingga siswa dengan laptop spesifikasi ringan maupun ponsel tetap dapat berlatih pemrograman secara produktif.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="text-blue-600 font-bold">✓</span>
                <span><strong>Kurikulum Terarah & Evaluasi Guru:</strong> Memungkinkan guru dan instruktur memantau hasil koding siswa secara terpusat, menguji output secara langsung, memberikan nilai (0–100) serta catatan perbaikan tertulis, dan melacak progres penguasaan per level.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="text-blue-600 font-bold">✓</span>
                <span><strong>Publikasi Tutorial & Warta Teknologi Terverifikasi:</strong> Menyajikan panduan mendalam mengenai pemrograman web, logika koding, kecerdasan artifisial terapan, serta ekosistem perangkat ajar vokasi Kurikulum Merdeka (<a href="https://guru.vxai.online" target="_blank" rel="noopener noreferrer" class="text-blue-600 font-semibold hover:underline">guru.vxai.online</a>).</span>
            </li>
        </ul>

        <h2 class="text-xl font-bold text-gray-900 pt-4">Standar Editorial & Verifikasi Konten</h2>
        <p>
            Setiap artikel tutorial, dokumentasi teknis, dan modul latihan di <strong>{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}</strong> disusun dengan mengutamakan kejelasan praktik dan akurasi teknis:
        </p>
        <ul class="list-disc pl-5 space-y-2 text-gray-700">
            <li><strong>Uji Kode Langsung:</strong> Contoh skrip HTML, CSS, JavaScript, maupun Python diuji terlebih dahulu agar dapat dijalankan kembali oleh pembaca tanpa error sintaks.</li>
            <li><strong>Bahasa yang Mudah Dipahami Pelajar:</strong> Istilah teknis dijelaskan dengan analogi nyata dan langkah berurutan agar mudah diikuti oleh pemula maupun siswa tingkat menengah.</li>
            <li><strong>Pembaruan Berkala & Koreksi Terbuka:</strong> Apabila terdapat pembaruan standar web, regulasi pendidikan vokasi, atau masukan koreksi dari pembaca, tim pengelola segera meninjau dan memperbarui artikel terkait.</li>
        </ul>

        <h2 class="text-xl font-bold text-gray-900 pt-4">Pengelola & Penulis Utama</h2>
        <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="font-extrabold text-slate-900 text-base">Vicky Koroh</div>
                <p class="text-xs text-slate-600">
                    Pendidik Vokasi Rekayasa Perangkat Lunak & Full-Stack Web Developer berbasis di Kupang, Nusa Tenggara Timur (NTT). Penggagas VxAI Coding Lab dan Sistem Perangkat Ajar SMK 2026.
                </p>
            </div>
            <a href="{{ route('public.author') }}" class="shrink-0 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition shadow-sm">
                Lihat Profil Lengkap →
            </a>
        </div>

        <h2 class="text-xl font-bold text-gray-900 pt-4">Transparansi Layanan Gratis & Pendanaan</h2>
        <p>
            Seluruh modul belajar dasar, artikel edukasi, dan akses Live Coding Playground di <strong>vxai.online</strong> dapat digunakan secara gratis oleh pelajar dan masyarakat umum. Untuk menjaga keberlangsungan biaya server, domain, dan pengembangan fitur edukasi, situs ini dapat menayangkan iklan digital dari mitra periklanan tepercaya seperti Google AdSense secara proporsional tanpa mengganggu kenyamanan membaca maupun proses praktik koding.
        </p>

        <div class="pt-4 border-t border-gray-100 flex flex-wrap gap-3 text-xs font-semibold">
            <a href="{{ route('contact') }}" class="text-blue-600 hover:underline">Hubungi Pengelola →</a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">Kebijakan Privasi →</a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('terms') }}" class="text-blue-600 hover:underline">Syarat & Ketentuan →</a>
        </div>

    </div>
</div>
@endsection

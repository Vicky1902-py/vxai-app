<?php

namespace App\Services\Articles;

class CodingMasteryArticles
{
    /**
     * Dua artikel tutorial koding mendalam berstandar E-E-A-T Google AdSense & Search:
     * 1. JavaScript DOM Manipulation & Validasi Formulir Real-Time Aksesibel
     * 2. Git, GitHub, dan Deploy Website Statis Gratis ke GitHub Pages (Workflow Modern)
     */
    public static function getArticles(): array
    {
        return [
            // =========================================================================
            // ARTIKEL 1: JAVASCRIPT DOM & VALIDASI FORMULIR REAL-TIME
            // =========================================================================
            [
                'title' => 'Panduan Lengkap JavaScript DOM & Validasi Formulir Real-Time: Studi Kasus Form Pendaftaran Siswa Interaktif',
                'slug' => 'panduan-lengkap-javascript-dom-validasi-formulir-realtime-interaktif',
                'category' => 'coding',
                'summary' => 'Tutorial praktik JavaScript murni (Vanilla JS) memanipulasi DOM secara aman dan membangun validasi formulir pendaftaran siswa real-time: lengkap dengan arsitektur ARIA aksesibel (aria-invalid & aria-describedby), penggunaan textContent anti-XSS, pengecekan NISN 10 digit & kekuatan kata sandi, tabel debugging 5 error DOM pemula, serta tantangan uji coba langsung di VxAI Playground.',
                'content' => <<<'HTML'
<p>Salah satu kesalahan pengalaman pengguna (<em>User Experience</em>) yang paling sering saya temukan ketika memeriksa tugas formulir web siswa adalah penggunaan pop-up <code>alert("Email salah!")</code> yang tiba-tiba membekukan layar, atau membiarkan pengguna mengisi sepuluh kolom isian lalu baru dimarahi dengan halaman error setelah tombol daftar ditekan.</p>

<p>Formulir web yang profesional seharusnya bertindak seperti mentor yang membimbing pengguna secara langsung di tempat—memberi tanda hijau saat format isian sudah benar, menampilkan petunjuk koreksi tepat di bawah kolom yang keliru tanpa me-refresh halaman, serta mengarahkan kursor otomatis ke kolom bermasalah pertama saat tombol kirim diklik. Kemampuan ini bertumpu sepenuhnya pada penguasaan <strong>Document Object Model (DOM)</strong> di JavaScript.</p>

<p>Dalam panduan praktik ini, kita akan merancang dan membangun <strong>Formulir Pendaftaran Kelas Koding Siswa</strong> yang sepenuhnya interaktif, aman dari celah XSS, dan ramah aksesibilitas (WCAG) murni menggunakan <strong>HTML5, CSS3, dan Vanilla JavaScript</strong> tanpa library tambahan. Kode akhir dapat langsung Anda uji di <a href="https://vxai.online/playground" target="_blank" rel="noopener noreferrer"><strong>VxAI Live Code Playground</strong></a>.</p>

<div style="background:#f8fafc;border:1px solid #cbd5e1;border-left:4px solid #2563eb;border-radius:16px;padding:20px 24px;margin:24px 0;">
    <h3 style="margin-top:0;color:#0f172a;">Lingkungan Praktik &amp; Target Kompetensi</h3>
    <ul style="margin-bottom:0;">
        <li><strong>Alat Uji:</strong> Browser modern apa saja (Chrome, Firefox, Edge) atau langsung ketik di <a href="https://vxai.online/playground">Live Playground VxAI</a>.</li>
        <li><strong>Prasyarat:</strong> Memahami struktur form HTML dasar dan selektor CSS (lihat juga <a href="https://vxai.online/berita/proyek-nyata-pemula-memadukan-html-css-logika-koding">Proyek Kartu Interaktif Pemula</a> bila belum terbiasa).</li>
        <li><strong>Konsep yang Dikuasai:</strong> Pohon DOM, event <code>blur</code> vs <code>input</code> vs <code>submit</code>, manajemen state lewat atribut <code>aria-invalid</code>, Regex praktis, serta alasan keamanan mengapa <code>textContent</code> wajib dipilih daripada <code>innerHTML</code>.</li>
    </ul>
</div>

<h2>1. Memahami Pohon DOM dan Siklus Validasi Real-Time</h2>
<p>Ketika browser selesai mengunduh kode HTML Anda, mesin peramban mengubah seluruh tag tersebut menjadi struktur pohon objek di memori yang disebut <strong>DOM (Document Object Model)</strong>. JavaScript tidak mengedit file teks <code>.html</code> di server; sebaliknya, JavaScript berbicara kepada pohon objek di memori tersebut untuk membaca isi input pengguna, menambah atau menghapus kelas CSS, dan menuliskan pesan kesalahan secara instan.</p>

<figure style="margin:28px 0;">
    <img src="/images/articles/diagram-dom-validasi-realtime.jpg" alt="Diagram struktur pohon DOM dari document ke form input serta alur 3 langkah validasi real-time JavaScript tanpa reload halaman" style="width:100%;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,0.08);">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 1:</strong> Hubungan node elemen pada pohon DOM dan siklus validasi 3 tahap saat pengguna berinteraksi dengan formulir.
    </figcaption>
</figure>

<h3>Kapan Waktu Terbaik Memicu Validasi?</h3>
<p>Kesalahan klasik pemula adalah langsung menampilkan pesan merah "Wajib diisi!" begitu halaman baru saja dibuka, atau terus-menerus memunculkan pesan "Email tidak valid" ketika pengguna baru mengetik dua huruf pertama (<code>ra...</code>). Pola paling nyaman secara UX adalah <strong>Reward Early, Punish Late</strong>:</p>
<ul>
    <li><strong>Tahap 1 (Saat Kolom Belum Disentuh):</strong> Biarkan tampilan bersih tanpa warna merah.</li>
    <li><strong>Tahap 2 (Event <code>blur</code> — Keluar dari Kolom):</strong> Begitu pengguna meninggalkan kolom, barulah kita jalankan validasi pertama kali dan menandai kolom tersebut sebagai "sudah disentuh" (<code>dataset.touched = "true"</code>).</li>
    <li><strong>Tahap 3 (Event <code>input</code> — Mengetik Ulang):</strong> Untuk kolom yang sudah ditandai <code>touched</code> (atau sudah pernah menekan Submit), validasi berjalan seketika pada setiap ketukan tombol agar error langsung hilang menjadi hijau begitu ketikan pengguna benar.</li>
</ul>

<h2>2. Langkah 1 — Struktur HTML5 Semantik dengan Atribut ARIA</h2>
<p>Pada tag <code>&lt;form&gt;</code>, kita memasang atribut <code>novalidate</code> agar balon error bawaan browser (yang tampilannya tidak seragam antar-perangkat) digantikan sepenuhnya oleh pesan DOM buatan kita sendiri. Setiap input terhubung eksplisit ke elemen petunjuk dan wadah error-nya melalui <code>aria-describedby</code>.</p>

<pre><code>&lt;main class="form-wrapper"&gt;
    &lt;section class="form-card"&gt;
        &lt;div class="form-header"&gt;
            &lt;span class="badge"&gt;Lab Koding SMK • Batch 2026&lt;/span&gt;
            &lt;h1&gt;Pendaftaran Kelas Web Interaktif&lt;/h1&gt;
            &lt;p&gt;Lengkapi data di bawah. Sistem memverifikasi format secara otomatis.&lt;/p&gt;
        &lt;/div&gt;

        &lt;!-- Kotak Status Global untuk Screen Reader &amp; Ringkasan Hasil --&gt;
        &lt;div id="form-status" class="status-banner" role="status" aria-live="polite" hidden&gt;&lt;/div&gt;

        &lt;form id="registrationForm" novalidate&gt;
            &lt;!-- Nama Lengkap --&gt;
            &lt;div class="field-group"&gt;
                &lt;label for="fullName"&gt;Nama Lengkap Siswa &lt;span class="req" aria-hidden="true"&gt;*&lt;/span&gt;&lt;/label&gt;
                &lt;input type="text" id="fullName" name="fullName" placeholder="Contoh: Raka Pratama"
                       aria-describedby="fullName-hint fullName-error" aria-invalid="false" required&gt;
                &lt;small id="fullName-hint" class="hint"&gt;Minimal 3 huruf, tanpa angka atau simbol aneh.&lt;/small&gt;
                &lt;div id="fullName-error" class="error-msg"&gt;&lt;/div&gt;
            &lt;/div&gt;

            &lt;!-- NISN (10 Digit Angka) --&gt;
            &lt;div class="field-group"&gt;
                &lt;label for="nisn"&gt;Nomor Induk Siswa Nasional (NISN) &lt;span class="req" aria-hidden="true"&gt;*&lt;/span&gt;&lt;/label&gt;
                &lt;input type="text" id="nisn" name="nisn" inputmode="numeric" maxlength="10"
                       placeholder="Masukkan 10 digit angka"
                       aria-describedby="nisn-hint nisn-error" aria-invalid="false" required&gt;
                &lt;small id="nisn-hint" class="hint"&gt;Harus terdiri dari tepat 10 digit angka (contoh: 0084512901).&lt;/small&gt;
                &lt;div id="nisn-error" class="error-msg"&gt;&lt;/div&gt;
            &lt;/div&gt;

            &lt;!-- Email Aktif --&gt;
            &lt;div class="field-group"&gt;
                &lt;label for="email"&gt;Alamat Email Aktif &lt;span class="req" aria-hidden="true"&gt;*&lt;/span&gt;&lt;/label&gt;
                &lt;input type="email" id="email" name="email" placeholder="nama@sekolah.sch.id"
                       aria-describedby="email-error" aria-invalid="false" required&gt;
                &lt;div id="email-error" class="error-msg"&gt;&lt;/div&gt;
            &lt;/div&gt;

            &lt;!-- Kata Sandi &amp; Indikator Kekuatan --&gt;
            &lt;div class="field-group"&gt;
                &lt;label for="password"&gt;Kata Sandi Akun &lt;span class="req" aria-hidden="true"&gt;*&lt;/span&gt;&lt;/label&gt;
                &lt;input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                       aria-describedby="password-strength-label password-error" aria-invalid="false" required&gt;
                &lt;div class="strength-bar-wrap" aria-hidden="true"&gt;
                    &lt;div id="strength-bar" class="strength-bar"&gt;&lt;/div&gt;
                &lt;/div&gt;
                &lt;small id="password-strength-label" class="hint"&gt;Gunakan minimal 8 karakter dengan kombinasi huruf besar dan angka.&lt;/small&gt;
                &lt;div id="password-error" class="error-msg"&gt;&lt;/div&gt;
            &lt;/div&gt;

            &lt;!-- Konfirmasi Kata Sandi --&gt;
            &lt;div class="field-group"&gt;
                &lt;label for="confirmPassword"&gt;Ulangi Kata Sandi &lt;span class="req" aria-hidden="true"&gt;*&lt;/span&gt;&lt;/label&gt;
                &lt;input type="password" id="confirmPassword" name="confirmPassword" placeholder="Ketik ulang kata sandi"
                       aria-describedby="confirmPassword-error" aria-invalid="false" required&gt;
                &lt;div id="confirmPassword-error" class="error-msg"&gt;&lt;/div&gt;
            &lt;/div&gt;

            &lt;button type="submit" id="submitBtn" class="submit-btn"&gt;Daftar Sekarang&lt;/button&gt;
        &lt;/form&gt;
    &lt;/section&gt;
&lt;/main&gt;</code></pre>

<h2>3. Langkah 2 — Styling Visual State Valid &amp; Error yang Jelas (CSS3)</h2>
<p>Aturan penting aksesibilitas: <strong>jangan pernah membedakan status valid atau error hanya dari warna garis tepi saja</strong>. Pembaca buta warna atau layar di bawah terik matahari membutuhkan dukungan teks keterangan, ketebalan garis, serta ikon status yang jelas.</p>

<pre><code>* {
    box-sizing: border-box;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
}

body {
    margin: 0;
    background: #f1f5f9;
    color: #0f172a;
    padding: 1.5rem 1rem;
    line-height: 1.6;
}

.form-wrapper {
    max-width: 560px;
    margin: 0 auto;
}

.form-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1.25rem;
    padding: 1.75rem;
    box-shadow: 0 12px 30px -10px rgba(15, 23, 42, 0.1);
}

.badge {
    display: inline-block;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
}

.form-header h1 {
    margin: 0.75rem 0 0.35rem;
    font-size: 1.5rem;
}

.form-header p {
    margin: 0 0 1.25rem;
    font-size: 0.9rem;
    color: #475569;
}

.status-banner {
    padding: 0.85rem 1rem;
    border-radius: 0.75rem;
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 1.25rem;
}

.status-banner.is-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.status-banner.is-success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.field-group {
    margin-bottom: 1.15rem;
}

.field-group label {
    display: block;
    font-size: 0.875rem;
    font-weight: 700;
    margin-bottom: 0.35rem;
}

.req {
    color: #dc2626;
}

.field-group input {
    width: 100%;
    padding: 0.7rem 0.9rem;
    border: 2px solid #cbd5e1;
    border-radius: 0.75rem;
    font-size: 0.95rem;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.field-group input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
}

/* State Error Berbasis ARIA (Single Source of Truth) */
.field-group input[aria-invalid="true"] {
    border-color: #dc2626;
    background-color: #fffafa;
}

.field-group input.is-valid {
    border-color: #059669;
    background-color: #f0fdf4;
}

.hint {
    display: block;
    font-size: 0.78rem;
    color: #64748b;
    margin-top: 0.3rem;
}

.error-msg {
    font-size: 0.8rem;
    font-weight: 600;
    color: #dc2626;
    margin-top: 0.3rem;
    min-height: 1.1em;
}

.strength-bar-wrap {
    height: 6px;
    background: #e2e8f0;
    border-radius: 999px;
    margin-top: 0.45rem;
    overflow: hidden;
}

.strength-bar {
    height: 100%;
    width: 0%;
    border-radius: 999px;
    transition: width 0.25s ease, background-color 0.25s ease;
}

.submit-btn {
    width: 100%;
    padding: 0.85rem 1rem;
    background: #2563eb;
    color: #ffffff;
    border: none;
    border-radius: 0.85rem;
    font-size: 1rem;
    font-weight: 800;
    cursor: pointer;
    margin-top: 0.5rem;
}

.submit-btn:hover {
    background: #1d4ed8;
}</code></pre>

<h2>4. Langkah 3 — Logika Vanilla JavaScript Anti-XSS &amp; Manajemen Fokus</h2>
<p>Sekarang perhatikan bagian paling penting pada skrip JavaScript berikut:</p>
<ul>
    <li><strong>Selalu gunakan <code>textContent</code>, bukan <code>innerHTML</code>:</strong> Ketika menampilkan pesan error (apalagi jika pesan mengutip ulang input pengguna seperti <em>"Email ... tidak valid"</em>), memakai <code>innerHTML</code> membuka celah serangan <strong>DOM-based Cross-Site Scripting (XSS)</strong>. Properti <code>textContent</code> memperlakukan seluruh karakter sebagai teks murni yang aman sekaligus lebih cepat dirender browser.</li>
    <li><strong>Single Source of Truth dengan Atribut ARIA:</strong> Saat error muncul, fungsi pembantu langsung menyinkronkan <code>errorElement.textContent</code> dan <code>input.setAttribute('aria-invalid', 'true')</code> sekaligus.</li>
    <li><strong>Pemindahan Fokus Otomatis saat Submit Gagal:</strong> Jika siswa menekan <em>Daftar Sekarang</em> dalam keadaan ada kolom yang kosong atau salah format, JavaScript memanggil <code>firstInvalid.focus()</code> agar pengguna tidak bingung mencari di mana letak kesalahannya.</li>
</ul>

<pre><code>document.addEventListener('DOMContentLoaded', () =&gt; {
    const form = document.getElementById('registrationForm');
    const statusBanner = document.getElementById('form-status');
    const strengthBar = document.getElementById('strength-bar');
    const strengthLabel = document.getElementById('password-strength-label');
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirmPassword');

    // Peta aturan validasi modular: mudah ditambah atau diubah
    const validators = {
        fullName(value) {
            const trimmed = value.trim();
            if (trimmed.length &lt; 3) {
                return 'Nama lengkap minimal harus 3 karakter.';
            }
            if (!/^[a-zA-Z\s'.-]+$/.test(trimmed)) {
                return 'Nama hanya boleh berisi huruf, spasi, titik, atau tanda petik.';
            }
            return '';
        },
        nisn(value) {
            const trimmed = value.trim();
            if (!/^\d{10}$/.test(trimmed)) {
                return 'NISN wajib berupa tepat 10 digit angka tanpa spasi atau huruf.';
            }
            return '';
        },
        email(value) {
            const trimmed = value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(trimmed)) {
                return 'Masukkan format email yang sah, contoh: raka@smk.sch.id.';
            }
            return '';
        },
        password(value) {
            if (value.length &lt; 8) {
                return 'Kata sandi minimal 8 karakter agar akun aman.';
            }
            if (!/[A-Z]/.test(value) || !/\d/.test(value)) {
                return 'Sertakan minimal 1 huruf kapital dan 1 angka.';
            }
            return '';
        },
        confirmPassword(value) {
            if (value === '') {
                return 'Konfirmasi kata sandi tidak boleh kosong.';
            }
            if (value !== passwordInput.value) {
                return 'Konfirmasi kata sandi tidak cocok dengan kata sandi di atas.';
            }
            return '';
        }
    };

    function updatePasswordMeter(val) {
        let score = 0;
        if (val.length &gt;= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/\d/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const widths = ['0%', '25%', '50%', '75%', '100%'];
        const colors = ['#cbd5e1', '#ef4444', '#f59e0b', '#3b82f6', '#10b981'];
        const labels = [
            'Gunakan minimal 8 karakter dengan kombinasi huruf besar dan angka.',
            'Kekuatan sandi: Lemah (tambahkan huruf kapital &amp; angka)',
            'Kekuatan sandi: Sedang (hampir aman)',
            'Kekuatan sandi: Kuat (memenuhi syarat)',
            'Kekuatan sandi: Sangat Kuat'
        ];

        strengthBar.style.width = widths[score];
        strengthBar.style.backgroundColor = colors[score];
        strengthLabel.textContent = labels[score];
    }

    function validateField(input) {
        const rule = validators[input.name];
        if (!rule) return true;

        const errorBox = document.getElementById(`${input.id}-error`);
        const errorMessage = rule(input.value);

        if (errorMessage) {
            errorBox.textContent = errorMessage;
            input.setAttribute('aria-invalid', 'true');
            input.classList.remove('is-valid');
            return false;
        }

        errorBox.textContent = '';
        input.setAttribute('aria-invalid', 'false');
        input.classList.add('is-valid');
        return true;
    }

    const trackedInputs = form.querySelectorAll('input');

    trackedInputs.forEach((input) =&gt; {
        // Validasi pertama muncul setelah user keluar dari kolom (blur)
        input.addEventListener('blur', () =&gt; {
            input.dataset.touched = 'true';
            validateField(input);
        });

        // Setelah pernah disentuh, perbarui status real-time saat mengetik
        input.addEventListener('input', () =&gt; {
            if (input.id === 'password') {
                updatePasswordMeter(input.value);
                // Jika konfirmasi sandi sudah diisi, periksa ulang kecocokannya
                if (confirmInput.dataset.touched === 'true' || confirmInput.value !== '') {
                    validateField(confirmInput);
                }
            }
            if (input.dataset.touched === 'true') {
                validateField(input);
            }
        });
    });

    form.addEventListener('submit', (event) =&gt; {
        event.preventDefault();

        let errorCount = 0;
        let firstInvalid = null;

        trackedInputs.forEach((input) =&gt; {
            input.dataset.touched = 'true';
            const ok = validateField(input);
            if (!ok) {
                errorCount++;
                if (!firstInvalid) firstInvalid = input;
            }
        });

        statusBanner.hidden = false;

        if (firstInvalid) {
            statusBanner.className = 'status-banner is-error';
            statusBanner.textContent = `Mohon perbaiki ${errorCount} kolom yang ditandai sebelum mengirim pendaftaran.`;
            firstInvalid.focus();
            return;
        }

        // Di aplikasi nyata, data dikirim ke server via fetch() POST
        statusBanner.className = 'status-banner is-success';
        statusBanner.textContent = 'Pendaftaran valid! Semua data siswa siap diproses ke server.';
        form.reset();
        updatePasswordMeter('');
        trackedInputs.forEach((input) =&gt; {
            delete input.dataset.touched;
            input.classList.remove('is-valid');
            input.setAttribute('aria-invalid', 'false');
        });
    });
});</code></pre>

<h2>5. Lima Bug Nyata di Kelas Praktikum &amp; Cara Memperbaikinya</h2>
<p>Berikut lima kesalahan paling sering muncul ketika pelajar menguji kode manipulasi DOM dan validasi formulir:</p>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;border:1px solid #cbd5e1;border-radius:12px;overflow:hidden;">
        <thead>
            <tr style="background:#eff6ff;color:#1e3a8a;text-align:left;">
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Error / Gejala</th>
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Akar Masalah</th>
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Perbaikan Benar</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>Cannot read properties of null (reading 'addEventListener')</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Tag <code>&lt;script&gt;</code> dimuat di <code>&lt;head&gt;</code> sebelum elemen HTML selesai dibuat, atau salah eja ID elemen.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Bungkus kode di dalam <code>DOMContentLoaded</code> atau taruh <code>&lt;script defer&gt;</code> / di bawah <code>&lt;/body&gt;</code>.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Halaman tiba-tiba me-refresh saat klik tombol</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Lupa memanggil <code>event.preventDefault()</code> pada listener <code>submit</code>.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Tambahkan <code>event.preventDefault()</code> di baris pertama fungsi handler <code>submit</code>.</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Error konfirmasi password tetap merah walau sudah disamakan</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Pengguna mengubah ulang kolom <em>Kata Sandi</em> utama, tapi fungsi cek ulang kolom <em>Ulangi Sandi</em> tidak dipanggil.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Saat <code>input</code> di password utama berubah, picu juga <code>validateField(confirmInput)</code> bila sudah pernah diisi.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Skrip XSS tereksekusi dari pesan error</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Memasukkan input pengguna ke DOM menggunakan <code>element.innerHTML</code>.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Gunakan selalu <code>element.textContent</code> untuk teks dinamis dari pengguna.</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;"><strong>Data korup lolos masuk ke database</strong></td>
                <td style="padding:12px 14px;">Mengandalkan validasi JavaScript saja tanpa validasi di sisi backend server.</td>
                <td style="padding:12px 14px;">Ingat prinsip keamanan: <strong>Validasi JavaScript adalah untuk kenyamanan UX, sedangkan validasi backend (PHP/Laravel/Node) adalah benteng keamanan wajib.</strong></td>
            </tr>
        </tbody>
    </table>
</div>

<div style="background:linear-gradient(135deg,#0f172a,#1d4ed8);color:#ffffff;padding:24px 28px;border-radius:20px;margin:28px 0;box-shadow:0 12px 30px rgba(29,78,216,0.2);">
    <h3 style="margin-top:0;color:#ffffff;">⚡ Uji Langsung di VxAI Live Playground!</h3>
    <p style="color:#dbeafe;margin-bottom:16px;">
        Salin kode HTML (Langkah 1), CSS (Langkah 2), dan JavaScript (Langkah 3) di atas ke panel editor Live Playground kami. Tantangan tambahan: tambahkan satu kolom <strong>Nomor WhatsApp Indonesia</strong> yang hanya valid jika dimulai dengan <code>08</code> dan panjangnya 10–13 digit!
    </p>
    <a href="https://vxai.online/playground" style="display:inline-block;background:#ffffff;color:#1e40af;font-weight:800;padding:11px 20px;border-radius:12px;text-decoration:none;">
        Coba Sekarang di Live Playground →
    </a>
</div>

<h2>6. Pertanyaan yang Sering Diajukan (FAQ)</h2>

<h3>Mengapa harus menambahkan atribut <code>novalidate</code> pada tag <code>&lt;form&gt;</code>?</h3>
<p>Jika <code>novalidate</code> tidak ditambahkan, browser menampilkan gelembung pesan error bawaan sistem operasi yang menimpa desain kita dan tidak konsisten antara Chrome desktop, Safari iOS, dan Firefox. Namun tetap pertahankan atribut <code>required</code> dan <code>type="email"</code> di HTML sebagai dokumentasi semantik dan cadangan bila skrip gagal dimuat.</p>

<h3>Apakah validasi NISN boleh menggunakan <code>&lt;input type="number"&gt;</code>?</h3>
<p><strong>Tidak disarankan.</strong> NISN di Indonesia sering diawali angka nol (misalnya <code>0084512901</code>). Jika memakai <code>type="number"</code>, angka nol di depan berisiko terhapus otomatis saat diproses sebagai bilangan serta memunculkan tombol panah naik-turun yang mengganggu. Gunakan <code>type="text"</code> dipadu <code>inputmode="numeric"</code> agar keyboard angka tetap muncul di ponsel sambil menjaga angka nol di depan tetap utuh.</p>

<h3>Bagaimana cara memastikan validasi tetap aman saat form dikirim ke server?</h3>
<p>Penyerang dapat mematikan JavaScript atau mengirim permintaan HTTP langsung memakai Postman maupun <code>curl</code>. Oleh karena itu, seluruh aturan di browser (wajib isi, regex email, panjang sandi, tipe angka) <strong>wajib divalidasi ulang di backend</strong> menggunakan validator server seperti <code>$request-&gt;validate(...)</code> di Laravel.</p>

<h3>Kapan sebaiknya menggunakan <code>getElementById</code> vs <code>querySelector</code>?</h3>
<p>Gunakan <code>document.getElementById('namaId')</code> ketika Anda menargetkan satu elemen unik berdasarkan ID karena paling cepat dan eksplisit. Gunakan <code>querySelector</code> atau <code>querySelectorAll</code> ketika membutuhkan pencocokan selektor CSS kompleks seperti <code>form.querySelector('[aria-invalid="true"]')</code>.</p>
HTML,
                'thumbnail_url' => '/images/articles/js-dom-validasi-form-cover.jpg',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => '2026-12-03 10:00:00',
                'created_at' => '2026-12-03 10:00:00',
                'updated_at' => '2026-12-03 10:00:00',
            ],

            // =========================================================================
            // ARTIKEL 2: GIT, GITHUB, DAN DEPLOY WEBSITE GRATIS KE GITHUB PAGES
            // =========================================================================
            [
                'title' => 'Panduan Praktis Git, GitHub, dan Cara Deploy Website Gratis ke GitHub Pages dari Nol untuk Pemula & Siswa SMK',
                'slug' => 'panduan-praktis-git-github-deploy-website-gratis-github-pages',
                'category' => 'coding',
                'summary' => 'Panduan langkah demi langkah memahami version control Git, menyimpan proyek koding ke GitHub tanpa folder duplikat (final_fix_revisi2), file .gitignore wajib, tabel solusi 5 error Git paling sering ditemui pemula, hingga cara menayangkan website HTML/CSS/JS secara online gratis menggunakan GitHub Pages dan GitHub Actions.',
                'content' => <<<'HTML'
<p>Coba periksa isi folder tugas di laptop Anda atau komputer laboratorium sekolah: pernahkah Anda menyimpan salinan folder bernama <code>tugas_web</code>, lalu <code>tugas_web_fix</code>, kemudian <code>tugas_web_fix_banget_baru</code>, dan berakhir dengan panik ketika bagian kode yang kemarin masih berjalan normal tiba-tiba error setelah diubah?</p>

<p>Lebih parah lagi ketika flashdisk tertinggal atau sistem operasi rusak: seluruh kerja keras berhari-hari hilang seketika, padahal besok adalah jadwal penilaian guru atau Uji Kompetensi Keahlian (UKK). Di dunia rekayasa perangkat lunak profesional, masalah klasik itu sudah puluhan tahun diselesaikan dengan dua alat wajib: <strong>Git</strong> dan <strong>GitHub</strong>.</p>

<p>Artikel ini membimbing Anda dari nol—mulai dari memahami alur kerja internal Git dengan diagram visual, menjalankan perintah terminal yang paling sering dipakai sehari-hari, mengatasi pesan error terminal yang sering membuat pemula menyerah, hingga menayangkan website portofolio HTML/CSS/JS Anda ke internet secara <strong>100% gratis</strong> memakai <strong>GitHub Pages</strong>.</p>

<div style="background:#f8fafc;border:1px solid #cbd5e1;border-left:4px solid #059669;border-radius:16px;padding:20px 24px;margin:24px 0;">
    <h3 style="margin-top:0;color:#0f172a;">Persiapan Sebelum Memulai</h3>
    <ul style="margin-bottom:0;">
        <li><strong>Akun GitHub:</strong> Buat akun gratis di <a href="https://github.com" target="_blank" rel="noopener noreferrer">github.com</a> menggunakan email aktif sekolah atau pribadi.</li>
        <li><strong>Perangkat Lunak:</strong> Pasang <strong>Git</strong> di Windows/Linux/macOS (di Windows gunakan <em>Git Bash</em> atau Terminal di VS Code). Cek keberhasilan instalasi lewat perintah <code>git --version</code>.</li>
        <li><strong>Proyek Uji Coba:</strong> Anda bisa menggunakan file portofolio statis (<code>index.html</code>, <code>style.css</code>, <code>script.js</code>) dari tutorial <a href="https://vxai.online/berita/panduan-membuat-website-portofolio-responsif-dark-mode-html-css-grid-javascript">Website Portofolio Responsif &amp; Dark Mode</a> atau karya koding dari <a href="https://vxai.online/playground">VxAI Playground</a>.</li>
    </ul>
</div>

<h2>1. Mengapa Git Berbeda dari Sekadar Menyalin Folder ke Google Drive?</h2>
<p>Banyak pelajar mengira fungsi GitHub sama seperti Google Drive tempat mengunggah file. Padahal cara kerjanya jauh lebih cerdas:</p>
<ul>
    <li><strong>Git adalah Mesin Pencatat Riwayat (<em>Version Control</em>) di Laptop Anda:</strong> Setiap perubahan sekecil satu baris kode direkam lengkap dengan siapa yang mengubah, kapan waktunya, dan alasan perubahannya (<em>commit message</em>). Anda bisa melompat mundur ke kondisi kode kemarin kapan saja dengan satu perintah.</li>
    <li><strong>GitHub adalah Server Cloud Berbasis Git:</strong> Berfungsi sebagai brankas daring, sarana kolaborasi tim agar kode beberapa siswa bisa digabungkan tanpa saling menimpa, sekaligus etalase portofolio yang dilihat oleh guru maupun HRD perusahaan teknologi.</li>
</ul>

<figure style="margin:28px 0;">
    <img src="/images/articles/diagram-alur-kerja-git-github.jpg" alt="Diagram 4 tahap alur kerja Git dan GitHub: Working Directory menuju git add Staging Area lalu git commit ke Local Repository dan git push ke GitHub Remote" style="width:100%;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,0.08);">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 1:</strong> Empat zona perpindahan kode dalam ekosistem Git: dari folder kerja lokal hingga tayang live di GitHub Pages.
    </figcaption>
</figure>

<h2>2. Langkah 1 — Konfigurasi Identitas &amp; File Pengaman <code>.gitignore</code></h2>
<p>Setelah menginstal Git untuk pertama kali di komputer, daftarkan nama dan email agar setiap rekaman perubahan (commit) mencantumkan identitas Anda secara sah:</p>

<pre><code>git config --global user.name "Raka Pratama"
git config --global user.email "raka@emailkamu.com"

# Pastikan nama cabang utama bawaan adalah main
git config --global init.defaultBranch main</code></pre>

<p>Selanjutnya, sebelum mulai menyimpan kode proyek di sebuah folder, biasakan membuat file bernama <code>.gitignore</code> di dalam folder proyek. File ini memerintahkan Git untuk <strong>tidak pernah mengirim berkas sensitif atau sampah sistem</strong> ke internet:</p>

<pre><code># Abaikan file rahasia &amp; kredensial database/API
.env
.env.local

# Abaikan folder dependensi berukuran ratusan MB
node_modules/
vendor/

# Abaikan file cache bawaan OS &amp; editor
.DS_Store
Thumbs.db
.vscode/</code></pre>

<div style="background:#fffbeb;border:1px solid #fde68a;border-left:4px solid #d97706;border-radius:12px;padding:16px 20px;margin:20px 0;">
    <strong style="color:#92400e;">⚠️ Peringatan Keamanan Penting:</strong>
    <p style="margin:6px 0 0;color:#78350f;">Jangan pernah mengunggah file <code>.env</code> yang berisi password database atau API Key ke repositori GitHub publik. Bot pemindai otomatis dapat mencuri kredensial yang terekspos di repositori publik hanya dalam hitungan menit!</p>
</div>

<h2>3. Langkah 2 — Inisialisasi, Staging, Commit, dan Push ke GitHub</h2>
<p>Buka terminal di dalam folder proyek website Anda (di VS Code tekan <code>Ctrl + `</code>), lalu ikuti urutan perintah berikut secara berurutan:</p>

<h3>A. Aktifkan Git &amp; Periksa Status</h3>
<pre><code># 1. Mengubah folder biasa menjadi repositori Git lokal
git init

# 2. Memeriksa file apa saja yang baru dibuat atau diubah
git status</code></pre>

<p>Contoh keluaran terminal normal setelah menjalankan perintah di atas:</p>
<pre><code>Initialized empty Git repository in D:/proyek-portofolio/.git/
On branch main

Untracked files:
  (use "git add &lt;file&gt;..." to include what works in what will be committed)
        index.html
        script.js
        style.css</code></pre>

<h3>B. Masukkan ke Antrean Staging &amp; Simpan Riwayat (Commit)</h3>
<pre><code># 3. Memindahkan seluruh file siap simpan ke Staging Area
git add .

# 4. Mengunci rekaman riwayat (snapshot) dengan pesan yang jelas
git commit -m "feat: buat halaman portofolio responsif dan dark mode"</code></pre>

<p><strong>Tips penamaan pesan commit standar industri:</strong> hindari menulis pesan ambigu seperti <code>"update"</code> atau <code>"asdfg"</code>. Gunakan awalan singkat yang jelas:</p>
<ul>
    <li><code>feat: ...</code> untuk penambahan fitur baru (contoh: <code>feat: tambah filter proyek JS</code>).</li>
    <li><code>fix: ...</code> untuk perbaikan bug (contoh: <code>fix: perbaiki tampilan tombol di layar mobile</code>).</li>
    <li><code>docs: ...</code> untuk pembaruan dokumentasi atau <code>README.md</code>.</li>
</ul>

<h3>C. Hubungkan ke Repositori GitHub &amp; Kirim Kode (Push)</h3>
<p>Masuk ke halaman GitHub Anda, klik tombol <strong>+ → New repository</strong>, beri nama misalnya <code>portofolio-web</code>, biarkan publik (wajib publik untuk GitHub Pages paket gratis), jangan centang README dulu, lalu klik <strong>Create repository</strong>. Salin URL repositori Anda dan jalankan di terminal:</p>

<pre><code># 5. Menambatkan folder lokal ke server GitHub (cukup 1x di awal proyek)
git remote add origin https://github.com/USERNAME-ANDA/portofolio-web.git

# 6. Mengirim seluruh riwayat commit dari laptop ke GitHub
git branch -M main
git push -u origin main</code></pre>

<p>Mulai pengiriman kedua dan seterusnya setelah Anda mengedit kode, Anda cukup mengulang <strong>3 perintah inti</strong> saja:</p>
<pre><code>git add .
git commit -m "fix: rapikan ukuran font hero di smartphone"
git push</code></pre>

<h2>4. Langkah 3 — Menayangkan Website Gratis ke GitHub Pages</h2>
<p>Website HTML, CSS, dan JavaScript statis dapat langsung berubah menjadi alamat website asli yang bisa dibuka dari HP teman maupun guru Anda tanpa menyewa server hosting. Ada dua cara modern di tahun 2026:</p>

<h3>Metode 1: Publikasi Cepat Langsung dari Branch <code>main</code></h3>
<ol>
    <li>Buka halaman repositori Anda di GitHub, klik tab <strong>Settings</strong>.</li>
    <li>Pada bilah menu samping kiri, klik menu <strong>Pages</strong>.</li>
    <li>Pada bagian <strong>Build and deployment → Source</strong>, pastikan terpilih <strong>Deploy from a branch</strong>.</li>
    <li>Di bagian <strong>Branch</strong>, pilih cabang <code>main</code> dan folder <code>/(root)</code>, lalu klik <strong>Save</strong>.</li>
    <li>Tunggu 1–2 menit lalu muat ulang halaman. GitHub akan menampilkan tautan live seperti <code>https://username-anda.github.io/portofolio-web/</code>.</li>
</ol>

<h3>Metode 2: Otomatisasi Modern dengan GitHub Actions (Disarankan untuk Tim &amp; Framework)</h3>
<p>Jika Anda ingin proses rilis lebih terkontrol—atau ke depannya memakai alat build modern seperti Vite—Anda dapat mempublikasikan situs memakai alur kerja resmi <code>actions/deploy-pages</code>. Pada menu <strong>Settings → Pages → Source</strong>, pilih <strong>GitHub Actions</strong>, lalu buat file <code>.github/workflows/deploy.yml</code> di proyek Anda:</p>

<pre><code>name: Deploy Website Statis ke GitHub Pages

on:
  push:
    branches: ["main"]
  workflow_dispatch:

permissions:
  contents: read
  pages: write
  id-token: write

concurrency:
  group: "pages"
  cancel-in-progress: false

jobs:
  deploy:
    environment:
      name: github-pages
      url: ${{ steps.deployment.outputs.page_url }}
    runs-on: ubuntu-latest
    steps:
      - name: Ambil kode dari repositori
        uses: actions/checkout@v4

      - name: Siapkan GitHub Pages
        uses: actions/configure-pages@v5

      - name: Unggah paket berkas statis
        uses: actions/upload-pages-artifact@v3
        with:
          path: '.'

      - name: Publikasikan ke live URL
        id: deployment
        uses: actions/deploy-pages@v4</code></pre>

<p>Setelah file tersebut di-commit dan di-push ke GitHub, buka tab <strong>Actions</strong> untuk melihat proses deploy berjalan otomatis hingga muncul tanda centang hijau.</p>

<h2>5. Mengatasi 5 Error Git Paling Sering Dialami Pemula</h2>
<p>Jangan panik ketika terminal menampilkan teks merah. Berikut tabel solusi praktis untuk lima kasus error Git yang paling sering terjadi saat praktik di lab sekolah:</p>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;border:1px solid #cbd5e1;border-radius:12px;overflow:hidden;">
        <thead>
            <tr style="background:#ecfdf5;color:#065f46;text-align:left;">
                <th style="padding:12px 14px;border-bottom:2px solid #a7f3d0;">Pesan Error / Kasus</th>
                <th style="padding:12px 14px;border-bottom:2px solid #a7f3d0;">Penyebabnya</th>
                <th style="padding:12px 14px;border-bottom:2px solid #a7f3d0;">Perintah Solusi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>! [rejected] main -&gt; main (fetch first / non-fast-forward)</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Ada file di GitHub (misal <code>README.md</code>) yang belum ada di komputer lokal Anda.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Tarik dulu perubahan dari server memakai <code>git pull origin main --rebase</code>, lalu ulangi <code>git push</code>.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>CONFLICT (content): Merge conflict</code> &amp; muncul tanda <code>&lt;&lt;&lt;&lt;&lt;&lt;&lt; HEAD</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Dua orang mengubah baris kode yang persis sama pada file yang sama.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Buka file di editor, pilih kode yang benar, hapus penanda <code>&lt;&lt;&lt;&lt;&lt;&lt;&lt;</code> / <code>=======</code> / <code>&gt;&gt;&gt;&gt;&gt;&gt;&gt;</code>, lalu jalankan <code>git add .</code> dan <code>git commit</code>.</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>fatal: not a git repository</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Terminal berada di folder yang salah, atau belum pernah menjalankan <code>git init</code>.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Masuk ke folder proyek dengan <code>cd nama-folder</code>, lalu cek dengan <code>git status</code>.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>Authentication failed</code> saat <code>git push</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">GitHub tidak lagi menerima password akun biasa di terminal; wajib pakai Personal Access Token (PAT) atau SSH.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Pasang Git Credential Manager (bawaan Git for Windows) agar login terbuka aman melalui jendela browser.</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;"><strong>GitHub Pages menampilkan 404 Not Found</strong></td>
                <td style="padding:12px 14px;">Nama halaman utama bukan <code>index.html</code> (huruf kecil semua), misalnya <code>Home.html</code> atau berada di subfolder.</td>
                <td style="padding:12px 14px;">Ubah nama file utama tepat menjadi <code>index.html</code> di root folder repositori, lalu commit &amp; push ulang.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>6. Pertanyaan yang Sering Diajukan (FAQ)</h2>

<h3>Apakah GitHub Pages bisa dipakai untuk website PHP dan MySQL seperti Laravel?</h3>
<p><strong>Tidak.</strong> GitHub Pages khusus menghosting situs statis sisi klien (HTML, CSS, gambar, JavaScript, serta hasil build React/Vue/Astro). Aplikasi berbasis backend PHP, Laravel, atau basis data MySQL tetap membutuhkan web hosting PHP/VPS atau cPanel.</p>

<h3>Apakah akun gratis GitHub mengizinkan repositori privat (Private Repository)?</h3>
<p>Ya, repositori privat tanpa batas jumlah kini 100% gratis di GitHub untuk tugas sekolah maupun proyek pribadi. Namun perlu dicatat: pada paket akun gratis, fitur publikasi website <strong>GitHub Pages</strong> hanya tersedia untuk repositori berstatus <strong>Public</strong>.</p>

<h3>Bagaimana jika saya tidak sengaja salah ketik pesan commit barusan?</h3>
<p>Selama commit tersebut belum Anda kirim ke GitHub (belum menjalankan <code>git push</code>), cukup perbaiki pesannya dengan menjalankan perintah: <code>git commit --amend -m "pesan baru yang benar"</code>.</p>

<h3>Apa langkah selanjutnya setelah website berhasil online di GitHub Pages?</h3>
<p>Bagikan tautan website live Anda kepada guru pembimbing, tambahkan tautan proyek tersebut ke halaman portofolio Anda, dan terus asah kemampuan JavaScript serta tata letak modern melalui tantangan praktik langsung di <a href="https://vxai.online/playground">VxAI Live Playground</a> atau <a href="https://vxai.online/belajar">Pusat Kurikulum Coding VxAI</a>.</p>
HTML,
                'thumbnail_url' => '/images/articles/git-github-deploy-cover.jpg',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => false,
                'published_at' => '2026-12-02 15:30:00',
                'created_at' => '2026-12-02 15:30:00',
                'updated_at' => '2026-12-02 15:30:00',
            ],
        ];
    }
}

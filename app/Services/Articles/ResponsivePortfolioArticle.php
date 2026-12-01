<?php

namespace App\Services\Articles;

class ResponsivePortfolioArticle
{
    /**
     * Artikel unggulan E-E-A-T & AdSense-friendly:
     * Panduan teknis mendalam membuat website portofolio responsif & Dark Mode anti-FOUC
     * menggunakan HTML5 semantik, CSS Grid modern, clamp(), dan JavaScript localStorage.
     */
    public static function getArticles(): array
    {
        return [
            [
                'title' => 'Panduan Lengkap Membuat Website Portofolio Responsif & Dark Mode Modern dengan HTML5, CSS Grid, clamp(), dan JavaScript (Tanpa Framework)',
                'slug' => 'panduan-membuat-website-portofolio-responsif-dark-mode-html-css-grid-javascript',
                'category' => 'coding',
                'summary' => 'Tutorial praktik langsung membangun website portofolio responsif modern tanpa framework: menggunakan HTML5 semantik, CSS Grid auto-fit bebas media query berlebih, tipografi cair clamp(), arsitektur Dark Mode anti-kedip (anti-FOUC) dengan localStorage & prefers-color-scheme, fitur filter proyek JavaScript, tabel debugging bug nyata di lapangan, serta uji coba langsung di VxAI Live Playground.',
                'content' => <<<'HTML'
<p>Saat membimbing siswa SMK jurusan Rekayasa Perangkat Lunak (RPL) dan pemula pemrograman web membuat proyek pertama mereka, ada dua masalah klasik yang hampir selalu muncul di layar uji coba: <strong>tata letak halaman pecah dan memunculkan geser horizontal (<em>horizontal overflow</em>) ketika dibuka di smartphone</strong>, serta <strong>layar berkedip putih menyilaukan (<em>Flash of Unstyled Content / FOUC</em>)</strong> sesaat sebelum tema gelap (<em>Dark Mode</em>) aktif setelah halaman dimuat ulang.</p>

<p>Banyak tutorial lama menyelesaikan masalah responsivitas dengan menumpuk belasan aturan <code>@media (max-width: ...)</code> untuk setiap ukuran layar ponsel, tablet, dan monitor. Pendekatan tersebut tidak hanya membuat file CSS cepat membengkak dan sulit dirawat, tetapi juga rapuh saat dibuka di perangkat dengan rasio layar baru. Di era pengembangan web modern tahun 2026, browser telah mendukung tata letak intrinsik (<em>intrinsic web design</em>) yang jauh lebih ringkas, akurat, dan ramah performa.</p>

<p>Dalam panduan praktik ini, kita akan membangun sebuah <strong>halaman portofolio developer yang sepenuhnya responsif, memiliki filter kategori proyek interaktif, dan mendukung Dark Mode anti-FOUC</strong> murni menggunakan <strong>HTML5, CSS3, dan Vanilla JavaScript</strong>—tanpa bergantung pada Bootstrap, Tailwind, maupun library pihak ketiga. Seluruh kode telah diuji langsung di peramban Chrome, Firefox, dan Edge, serta dapat langsung Anda salin dan jalankan di <a href="https://vxai.online/playground" target="_blank" rel="noopener noreferrer"><strong>VxAI Live Code Playground</strong></a>.</p>

<div style="background:#f8fafc;border:1px solid #cbd5e1;border-left:4px solid #2563eb;border-radius:16px;padding:20px 24px;margin:24px 0;">
    <h3 style="margin-top:0;color:#0f172a;">Prasyarat &amp; Lingkungan Uji Coba</h3>
    <ul style="margin-bottom:0;">
        <li><strong>Pemahaman Dasar:</strong> Mengenal tag HTML dasar dan selektor CSS (jika baru mulai dari nol, baca dulu <a href="https://vxai.online/berita/belajar-html-dari-nol-panduan-pemula">Panduan Belajar HTML dari Nol</a>).</li>
        <li><strong>Perangkat &amp; Editor:</strong> Tidak memerlukan instalasi Node.js atau server lokal. Cukup gunakan peramban modern (Chrome 115+, Firefox 115+, Edge, atau Safari 16+) atau langsung praktikkan di <a href="https://vxai.online/playground">Live Playground VxAI</a>.</li>
        <li><strong>Target Kompetensi:</strong> Menguasai tata letak 1D Flexbox vs 2D CSS Grid, fungsi tipografi cair <code>clamp()</code>, CSS Custom Properties (<em>Design Tokens</em>), penyimpanan preferensi <code>localStorage</code>, dan aksesibilitas dasar WCAG AA.</li>
    </ul>
</div>

<h2>1. Mengapa Pendekatan Tata Letak Modern Jauh Lebih Andal?</h2>
<p>Sebelum menulis kode, mari pahami keputusan arsitektur di balik proyek ini agar Anda tidak sekadar menyalin sintaks, melainkan benar-benar mengerti <em>mengapa</em> teknik ini dipakai di industri:</p>

<ul>
    <li><strong>CSS Grid Intrinsik (<code>auto-fit</code> + <code>minmax()</code>):</strong> Alih-alih menebak lebar layar pengguna satu per satu, kita memberi tahu mesin layout browser lebar minimal tiap kartu (misalnya <code>280px</code>). Browser secara otomatis menghitung berapa kolom yang muat—3 kolom di desktop, 2 kolom di tablet, dan 1 kolom penuh di ponsel—hanya dengan <strong>satu baris CSS</strong>.</li>
    <li><strong>Tipografi Cair dengan <code>clamp()</code>:</strong> Ukuran judul dan teks tidak lagi meloncat kaku antar-breakpoint. Fungsi <code>clamp(MIN, IDEAL, MAX)</code> membuat ukuran huruf membesar dan mengecil secara halus mengikuti lebar layar.</li>
    <li><strong>Dark Mode Berbasis Design Tokens (<code>:root</code> &amp; <code>[data-theme]</code>):</strong> Warna latar, permukaan kartu, teks, dan aksen disimpan sebagai variabel CSS. Saat pengguna mengklik tombol tema, JavaScript hanya mengubah satu atribut <code>data-theme</code> pada elemen <code>&lt;html&gt;</code>, sehingga seluruh komponen berubah seketika tanpa merombak puluhan kelas CSS.</li>
    <li><strong>Kombinasi <code>prefers-color-scheme</code> + <code>localStorage</code>:</strong> Pada kunjungan pertama, situs menghormati pengaturan sistem operasi (Android/Windows/macOS) pengguna. Begitu pengguna menekan tombol ganti tema secara manual, pilihan tersebut disimpan di <code>localStorage</code> agar tetap konsisten saat halaman dibuka kembali.</li>
</ul>

<figure style="margin:28px 0;">
    <img src="/images/articles/diagram-css-grid-responsif-auto-fit.jpg" alt="Diagram perbandingan adaptasi CSS Grid repeat(auto-fit, minmax(min(280px, 100%), 1fr)) dari 3 kolom Desktop ke 2 kolom Tablet dan 1 kolom Mobile" style="width:100%;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,0.08);">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 1:</strong> Pola tata letak intrinsik CSS Grid yang secara otomatis menyesuaikan jumlah kolom di Desktop, Tablet, dan Mobile tanpa media query berlapis.
    </figcaption>
</figure>

<h2>2. Langkah 1 — Menyusun Struktur HTML5 Semantik &amp; Aksesibel</h2>
<p>Langkah pertama adalah membangun kerangka dokumen menggunakan tag semantik HTML5 (<code>&lt;header&gt;</code>, <code>&lt;nav&gt;</code>, <code>&lt;main&gt;</code>, <code>&lt;section&gt;</code>, <code>&lt;article&gt;</code>, dan <code>&lt;footer&gt;</code>). Penggunaan struktur semantik sangat membantu mesin pencari Google memahami hierarki konten sekaligus memudahkan pengguna pembaca layar (<em>screen reader</em>) menavigasi situs.</p>

<p>Perhatikan pula kehadiran atribut aksesibilitas seperti <code>aria-label</code>, <code>aria-pressed</code> pada tombol ganti tema dan tombol filter, serta atribut <code>data-category</code> pada setiap kartu proyek untuk keperluan penyaringan interaktif menggunakan JavaScript.</p>

<pre><code>&lt;!DOCTYPE html&gt;
&lt;html lang="id" data-theme="light"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;
    &lt;title&gt;Portofolio Developer - Karya Siswa RPL&lt;/title&gt;

    &lt;!-- Skrip Anti-FOUC: Dijalankan SEBELUM CSS dirender agar layar tidak berkedip putih --&gt;
    &lt;script&gt;
        (function () {
            try {
                var saved = localStorage.getItem('vxai_portfolio_theme');
                var prefersDark = window.matchMedia &amp;&amp; window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = saved ? saved : (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (err) {
                // Fallback aman jika browser memblokir akses localStorage di mode sandbox/privasi ketat
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    &lt;/script&gt;
    &lt;link rel="stylesheet" href="style.css"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;header class="site-header"&gt;
        &lt;div class="container nav-bar"&gt;
            &lt;a href="#beranda" class="brand"&gt;
                &lt;span class="brand-badge"&gt;DEV&lt;/span&gt;
                &lt;span&gt;Raka Pratama&lt;/span&gt;
            &lt;/a&gt;

            &lt;nav class="nav-links" aria-label="Navigasi Utama"&gt;
                &lt;a href="#proyek"&gt;Proyek&lt;/a&gt;
                &lt;a href="#keahlian"&gt;Keahlian&lt;/a&gt;
                &lt;a href="#kontak"&gt;Kontak&lt;/a&gt;
                &lt;button id="theme-toggle" class="theme-btn" type="button" aria-label="Ubah mode gelap atau terang" aria-pressed="false"&gt;
                    &lt;span id="theme-icon"&gt;🌙&lt;/span&gt;
                    &lt;span id="theme-text"&gt;Mode Gelap&lt;/span&gt;
                &lt;/button&gt;
            &lt;/nav&gt;
        &lt;/div&gt;
    &lt;/header&gt;

    &lt;main id="beranda" class="container"&gt;
        &lt;!-- Bagian Hero --&gt;
        &lt;section class="hero"&gt;
            &lt;span class="pill"&gt;Siswa SMK RPL • Front-End &amp; Web Developer&lt;/span&gt;
            &lt;h1&gt;Membangun Antarmuka Web yang Cepat, Responsif, dan Mudah Diakses.&lt;/h1&gt;
            &lt;p class="hero-desc"&gt;
                Saya merancang aplikasi web ringan menggunakan standar HTML5 semantik, CSS modern, dan JavaScript murni dengan fokus pada pengalaman pengguna di perangkat mobile maupun desktop.
            &lt;/p&gt;
            &lt;div class="hero-actions"&gt;
                &lt;a href="#proyek" class="btn btn-primary"&gt;Lihat Daftar Proyek&lt;/a&gt;
                &lt;a href="#kontak" class="btn btn-outline"&gt;Hubungi Saya&lt;/a&gt;
            &lt;/div&gt;
        &lt;/section&gt;

        &lt;!-- Bagian Galeri Proyek dengan Filter Interaktif --&gt;
        &lt;section id="proyek" class="section"&gt;
            &lt;div class="section-head"&gt;
                &lt;div&gt;
                    &lt;h2&gt;Proyek Pilihan&lt;/h2&gt;
                    &lt;p class="muted"&gt;Kumpulan karya nyata hasil praktikum pemrograman web.&lt;/p&gt;
                &lt;/div&gt;
                &lt;div class="filter-group" role="group" aria-label="Filter kategori proyek"&gt;
                    &lt;button class="filter-btn active" type="button" data-filter="all" aria-pressed="true"&gt;Semua&lt;/button&gt;
                    &lt;button class="filter-btn" type="button" data-filter="web" aria-pressed="false"&gt;Web UI&lt;/button&gt;
                    &lt;button class="filter-btn" type="button" data-filter="js" aria-pressed="false"&gt;JavaScript&lt;/button&gt;
                    &lt;button class="filter-btn" type="button" data-filter="sekolah" aria-pressed="false"&gt;Sistem Sekolah&lt;/button&gt;
                &lt;/div&gt;
            &lt;/div&gt;

            &lt;div class="project-grid" id="project-grid"&gt;
                &lt;article class="card" data-category="sekolah"&gt;
                    &lt;span class="tag"&gt;Sistem Sekolah&lt;/span&gt;
                    &lt;h3&gt;Portal Absensi QR Kelas SMK&lt;/h3&gt;
                    &lt;p&gt;Aplikasi rekap kehadiran siswa berbasis web dengan antarmuka cepat dan ekspor laporan bulanan.&lt;/p&gt;
                    &lt;div class="card-footer"&gt;
                        &lt;span class="stack"&gt;HTML5 • CSS Grid • JS&lt;/span&gt;
                        &lt;a href="#kontak" class="card-link"&gt;Detail →&lt;/a&gt;
                    &lt;/div&gt;
                &lt;/article&gt;

                &lt;article class="card" data-category="js"&gt;
                    &lt;span class="tag"&gt;JavaScript&lt;/span&gt;
                    &lt;h3&gt;Kalkulator Subnet IPv4 Interaktif&lt;/h3&gt;
                    &lt;p&gt;Alat bantu praktikum jaringan komputer untuk menghitung Network ID, Broadcast, dan rentang host secara instan.&lt;/p&gt;
                    &lt;div class="card-footer"&gt;
                        &lt;span class="stack"&gt;Vanilla JS • DOM API&lt;/span&gt;
                        &lt;a href="#kontak" class="card-link"&gt;Detail →&lt;/a&gt;
                    &lt;/div&gt;
                &lt;/article&gt;

                &lt;article class="card" data-category="web"&gt;
                    &lt;span class="tag"&gt;Web UI&lt;/span&gt;
                    &lt;h3&gt;Landing Page Katalog UMKM Lokal&lt;/h3&gt;
                    &lt;p&gt;Desain katalog produk tenun dan kuliner lokal yang ringan dibuka pada koneksi internet seluler.&lt;/p&gt;
                    &lt;div class="card-footer"&gt;
                        &lt;span class="stack"&gt;Flexbox • clamp() • SEO&lt;/span&gt;
                        &lt;a href="#kontak" class="card-link"&gt;Detail →&lt;/a&gt;
                    &lt;/div&gt;
                &lt;/article&gt;
            &lt;/div&gt;
        &lt;/section&gt;

        &lt;!-- Bagian Keahlian --&gt;
        &lt;section id="keahlian" class="section"&gt;
            &lt;h2&gt;Kompetensi Utama&lt;/h2&gt;
            &lt;div class="skill-list"&gt;
                &lt;span class="skill-chip"&gt;HTML5 Semantik&lt;/span&gt;
                &lt;span class="skill-chip"&gt;CSS Grid &amp; Flexbox&lt;/span&gt;
                &lt;span class="skill-chip"&gt;Responsive Fluid Design&lt;/span&gt;
                &lt;span class="skill-chip"&gt;JavaScript ES6+&lt;/span&gt;
                &lt;span class="skill-chip"&gt;Git &amp; GitHub&lt;/span&gt;
                &lt;span class="skill-chip"&gt;Aksesibilitas Web (WCAG)&lt;/span&gt;
            &lt;/div&gt;
        &lt;/section&gt;
    &lt;/main&gt;

    &lt;footer id="kontak" class="site-footer"&gt;
        &lt;div class="container footer-inner"&gt;
            &lt;p&gt;&amp;copy; 2026 Raka Pratama • Dibangun dengan standar web modern.&lt;/p&gt;
            &lt;a href="mailto:halo@contohdomain.id"&gt;halo@contohdomain.id&lt;/a&gt;
        &lt;/div&gt;
    &lt;/footer&gt;

    &lt;script src="script.js"&gt;&lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>

<h2>3. Langkah 2 — Membangun Styling Responsif, Tipografi Cair <code>clamp()</code> &amp; Token Dark Mode</h2>
<p>Sekarang kita masuk ke bagian inti desain (<code>style.css</code>). Perhatikan tiga teknik penting di dalam kode CSS berikut:</p>
<ol>
    <li><strong>Pengaman <code>min(280px, 100%)</code> di dalam <code>minmax()</code>:</strong> Banyak tutorial hanya menulis <code>minmax(280px, 1fr)</code>. Jika layar ponsel sangat kecil atau memiliki padding besar sehingga ruang tersisa hanya <code>260px</code>, kartu akan meluber ke kanan! Dengan membungkusnya menjadi <code>minmax(min(280px, 100%), 1fr)</code>, lebar minimal kartu tidak akan pernah melebihi <code>100%</code> lebar wadah induknya.</li>
    <li><strong>Warna Dark Mode Nyaman di Mata (<em>Slate Dark</em>):</strong> Hindari menggunakan latar belakang hitam pekat mutlak (<code>#000000</code>) dipadu teks putih mutlak (<code>#ffffff</code>) karena menimbulkan efek silau (<em>halation</em>) saat dibaca lama. Kombinasi <code>#0f172a</code> (slate gelap), <code>#1e293b</code> (permukaan kartu), dan <code>#f1f5f9</code> (teks) menjaga rasio kontras tetap tinggi (melampaui standar WCAG AA 4.5:1) sekaligus lembut di mata.</li>
    <li><strong>Menghormati <code>prefers-reduced-motion</code>:</strong> Pengguna yang sensitif terhadap animasi tetap mendapatkan transisi yang nyaman karena animasi dinonaktifkan otomatis jika sistem mereka meminta pengurangan gerak.</li>
</ol>

<pre><code>/* 1. Reset Aman agar Padding Tidak Memicu Overflow Horizontal */
*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

/* 2. Design Tokens Mode Terang (Default) */
:root {
    --bg: #f8fafc;
    --surface: #ffffff;
    --surface-soft: #f1f5f9;
    --text: #0f172a;
    --muted: #475569;
    --border: #e2e8f0;
    --accent: #2563eb;
    --accent-hover: #1d4ed8;
    --accent-soft: #eff6ff;
    --shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.12);

    /* Tipografi Cair (Fluid Typography) tanpa loncatan breakpoint */
    --text-base: clamp(0.95rem, 0.9rem + 0.25vw, 1.05rem);
    --text-h1: clamp(1.85rem, 1.25rem + 2.6vw, 3.25rem);
    --text-h2: clamp(1.35rem, 1.1rem + 1.1vw, 1.95rem);
}

/* 3. Design Tokens Mode Gelap (Aktif saat data-theme="dark") */
[data-theme="dark"] {
    --bg: #0f172a;
    --surface: #1e293b;
    --surface-soft: #273549;
    --text: #f1f5f9;
    --muted: #94a3b8;
    --border: #334155;
    --accent: #38bdf8;
    --accent-hover: #0ea5e9;
    --accent-soft: rgba(56, 189, 248, 0.14);
    --shadow: 0 14px 36px -12px rgba(0, 0, 0, 0.45);
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    background-color: var(--bg);
    color: var(--text);
    font-size: var(--text-base);
    line-height: 1.7;
    transition: background-color 0.25s ease, color 0.25s ease;
}

.container {
    width: min(1080px, 100% - 2rem);
    margin-inline: auto;
}

/* 4. Navbar Berbasis Flexbox (1D Layout) */
.site-header {
    position: sticky;
    top: 0;
    z-index: 20;
    background-color: var(--surface);
    border-bottom: 1px solid var(--border);
}

.nav-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding-block: 0.9rem;
}

.brand {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    font-weight: 800;
    color: var(--text);
    text-decoration: none;
}

.brand-badge {
    background: var(--accent);
    color: #ffffff;
    font-size: 0.72rem;
    padding: 0.25rem 0.55rem;
    border-radius: 0.5rem;
    letter-spacing: 0.05em;
}

.nav-links {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 1rem;
}

.nav-links a {
    color: var(--muted);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.92rem;
}

.nav-links a:hover {
    color: var(--accent);
}

.theme-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    background: var(--surface-soft);
    color: var(--text);
    border: 1px solid var(--border);
    padding: 0.45rem 0.85rem;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.82rem;
    cursor: pointer;
    transition: transform 0.15s ease, border-color 0.2s ease;
}

.theme-btn:hover {
    border-color: var(--accent);
    transform: translateY(-1px);
}

/* 5. Bagian Hero */
.hero {
    padding-block: clamp(2.5rem, 6vw, 4.75rem);
    max-width: 760px;
}

.pill {
    display: inline-block;
    background: var(--accent-soft);
    color: var(--accent);
    font-weight: 700;
    font-size: 0.78rem;
    padding: 0.35rem 0.85rem;
    border-radius: 999px;
    margin-bottom: 1rem;
}

.hero h1 {
    font-size: var(--text-h1);
    line-height: 1.18;
    letter-spacing: -0.025em;
    margin-bottom: 1rem;
}

.hero-desc {
    color: var(--muted);
    margin-bottom: 1.75rem;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.85rem;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.75rem 1.35rem;
    border-radius: 0.85rem;
    font-weight: 700;
    font-size: 0.92rem;
    text-decoration: none;
    transition: background-color 0.2s ease, transform 0.15s ease;
}

.btn-primary {
    background: var(--accent);
    color: #ffffff;
}

.btn-primary:hover {
    background: var(--accent-hover);
    transform: translateY(-2px);
}

.btn-outline {
    border: 1px solid var(--border);
    color: var(--text);
    background: var(--surface);
}

.btn-outline:hover {
    border-color: var(--accent);
    color: var(--accent);
}

/* 6. Bagian Proyek &amp; Grid Responsif Intrinsik (2D Layout) */
.section {
    padding-block: 2.25rem;
}

.section-head {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.section h2 {
    font-size: var(--text-h2);
    letter-spacing: -0.02em;
}

.muted {
    color: var(--muted);
    font-size: 0.92rem;
}

.filter-group {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.filter-btn {
    background: var(--surface);
    color: var(--muted);
    border: 1px solid var(--border);
    padding: 0.45rem 0.9rem;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.filter-btn.active,
.filter-btn:hover {
    background: var(--accent);
    color: #ffffff;
    border-color: var(--accent);
}

.project-grid {
    display: grid;
    /* Baris ajaib responsif: otomatis 3 kolom -&gt; 2 kolom -&gt; 1 kolom tanpa overflow */
    grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
    gap: 1.25rem;
}

.card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 1.2rem;
    padding: 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    box-shadow: var(--shadow);
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.card:hover {
    transform: translateY(-4px);
    border-color: var(--accent);
}

.card.is-hidden {
    display: none;
}

.tag {
    align-self: flex-start;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    background: var(--accent-soft);
    color: var(--accent);
}

.card h3 {
    font-size: 1.12rem;
    line-height: 1.35;
}

.card p {
    color: var(--muted);
    font-size: 0.9rem;
    flex-grow: 1;
}

.card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 0.85rem;
    border-top: 1px solid var(--border);
    font-size: 0.82rem;
}

.stack {
    color: var(--muted);
    font-weight: 600;
}

.card-link {
    color: var(--accent);
    font-weight: 700;
    text-decoration: none;
}

/* 7. Daftar Keahlian &amp; Footer */
.skill-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
    margin-top: 1rem;
}

.skill-chip {
    background: var(--surface);
    border: 1px solid var(--border);
    padding: 0.5rem 0.95rem;
    border-radius: 0.75rem;
    font-size: 0.86rem;
    font-weight: 600;
}

.site-footer {
    margin-top: 3rem;
    border-top: 1px solid var(--border);
    padding-block: 1.75rem;
    color: var(--muted);
    font-size: 0.85rem;
}

.footer-inner {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 0.75rem;
}

.footer-inner a {
    color: var(--accent);
    text-decoration: none;
    font-weight: 600;
}

/* 8. Aksesibilitas: Hormati preferensi pengurangan animasi pengguna */
@media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    *, *::before, *::after { transition-duration: 0.01ms !important; }
}</code></pre>

<h2>4. Langkah 3 — Arsitektur JavaScript Dark Mode Anti-FOUC &amp; Filter Proyek Interaktif</h2>
<p>Mengapa banyak implementasi Dark Mode di internet menghasilkan kedipan putih saat halaman di-refresh? Jawabannya terletak pada <strong>urutan eksekusi browser</strong>. Jika Anda baru memeriksa <code>localStorage</code> di file <code>script.js</code> yang diletakkan di bagian bawah <code>&lt;body&gt;</code>, browser sudah terlanjur menggambar halaman berwarna putih terlebih dahulu selama 50–150 milidetik sebelum JavaScript mengubahnya menjadi gelap.</p>

<figure style="margin:28px 0;">
    <img src="/images/articles/diagram-dark-mode-anti-fouc.jpg" alt="Diagram alur perbandingan Dark Mode tanpa Anti-FOUC yang berkedip putih versus dengan skrip Anti-FOUC di tag head yang langsung merender mode gelap mulus" style="width:100%;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,0.08);">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 2:</strong> Perbedaan alur rendering browser antara Dark Mode biasa (memicu kedip putih/FOUC) dan arsitektur Anti-FOUC menggunakan inline script di <code>&lt;head&gt;</code>.
    </figcaption>
</figure>

<p>Pada Langkah 1 tadi, kita sudah meletakkan skrip kecil pemblokir render di dalam <code>&lt;head&gt;</code> untuk memasang atribut <code>data-theme</code> sejak milidetik pertama. Selanjutnya, file <code>script.js</code> berikut menangani tombol ganti tema, sinkronisasi otomatis jika pengguna mengubah tema Windows/Android secara langsung, dan logika filter kartu proyek:</p>

<pre><code>document.addEventListener('DOMContentLoaded', () =&gt; {
    const STORAGE_KEY = 'vxai_portfolio_theme';
    const root = document.documentElement;
    const toggleBtn = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const themeText = document.getElementById('theme-text');

    // Helper aman membaca/menulis localStorage (mencegah error di iframe sandbox)
    const storage = {
        get(key) {
            try { return localStorage.getItem(key); } catch { return null; }
        },
        set(key, value) {
            try { localStorage.setItem(key, value); } catch { /* abaikan di mode privasi */ }
        }
    };

    function syncThemeButton(theme) {
        const isDark = theme === 'dark';
        if (themeIcon) themeIcon.textContent = isDark ? '☀️' : '🌙';
        if (themeText) themeText.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
        if (toggleBtn) toggleBtn.setAttribute('aria-pressed', String(isDark));
    }

    function applyTheme(theme, persist = false) {
        root.setAttribute('data-theme', theme);
        syncThemeButton(theme);
        if (persist) {
            storage.set(STORAGE_KEY, theme);
        }
    }

    // Inisialisasi label tombol sesuai tema yang sudah dipasang skrip Anti-FOUC di &lt;head&gt;
    const initialTheme = root.getAttribute('data-theme') || 'light';
    syncThemeButton(initialTheme);

    // Event klik tombol ganti tema
    if (toggleBtn) {
        toggleBtn.addEventListener('click', () =&gt; {
            const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            applyTheme(next, true);
        });
    }

    // Sinkron otomatis jika pengguna mengubah tema OS dan belum memilih manual
    if (window.matchMedia) {
        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        mediaQuery.addEventListener('change', (e) =&gt; {
            if (!storage.get(STORAGE_KEY)) {
                applyTheme(e.matches ? 'dark' : 'light', false);
            }
        });
    }

    // Fitur Interaktif: Filter Kategori Proyek
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('#project-grid .card');

    filterButtons.forEach((btn) =&gt; {
        btn.addEventListener('click', () =&gt; {
            const targetCategory = btn.getAttribute('data-filter');

            filterButtons.forEach((b) =&gt; {
                const isActive = b === btn;
                b.classList.toggle('active', isActive);
                b.setAttribute('aria-pressed', String(isActive));
            });

            projectCards.forEach((card) =&gt; {
                const cardCategory = card.getAttribute('data-category');
                const shouldShow = targetCategory === 'all' || cardCategory === targetCategory;
                card.classList.toggle('is-hidden', !shouldShow);
            });
        });
    });
});</code></pre>

<h2>5. Kesalahan Umum di Lapangan &amp; Cara Debugging-nya</h2>
<p>Berdasarkan pengalaman meninjau ratusan kiriman kode siswa di laboratorium praktik, berikut empat kesalahan teknis yang paling sering terjadi saat membangun tata letak responsif dan Dark Mode beserta cara mengatasinya secara cepat:</p>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;border:1px solid #cbd5e1;border-radius:12px;overflow:hidden;">
        <thead>
            <tr style="background:#eff6ff;color:#1e3a8a;text-align:left;">
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Gejala Bug</th>
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Penyebab Teknis</th>
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Solusi Teruji</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Halaman bergeser ke kanan di HP</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Memakai <code>minmax(300px, 1fr)</code> tanpa pengaman <code>min()</code> atau lupa <code>box-sizing: border-box</code>.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Gunakan <code>minmax(min(280px, 100%), 1fr)</code> dan pasang reset <code>box-sizing: border-box</code> di baris paling atas CSS.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Layar berkedip putih saat refresh</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Pengecekan <code>localStorage</code> diletakkan di akhir <code>&lt;body&gt;</code> atau di dalam <code>DOMContentLoaded</code>.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Pindahkan skrip pembaca tema ke dalam tag <code>&lt;head&gt;</code> tepat sebelum tag <code>&lt;link rel="stylesheet"&gt;</code>.</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Error <code>SecurityError</code> di Playground / Iframe</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Iframe terisolasi (<em>sandboxed iframe</em> tanpa <code>allow-same-origin</code>) memblokir akses <code>window.localStorage</code>.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Selalu bungkus pemanggilan <code>localStorage.getItem()</code> dan <code>setItem()</code> dengan blok <code>try { ... } catch {}</code>.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;"><strong>Tombol filter tidak merespons klik</strong></td>
                <td style="padding:12px 14px;">Nilai <code>data-filter</code> di tombol tidak cocok huruf besar/kecilnya dengan <code>data-category</code> pada kartu.</td>
                <td style="padding:12px 14px;">Seragamkan seluruh nilai atribut memakai huruf kecil (contoh: <code>web</code>, <code>js</code>, <code>sekolah</code>) dan cek lewat Chrome DevTools → Console.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>6. Checklist Verifikasi Kualitas Sebelum Publikasi</h2>
<p>Sebelum mengunggah website portofolio Anda ke GitHub Pages atau hosting sekolah, lakukan 4 langkah pengujian cepat menggunakan <strong>Chrome DevTools (tekan F12)</strong> berikut ini:</p>
<ol>
    <li><strong>Uji Perangkat Mobile (Toggle Device Toolbar — <code>Ctrl + Shift + M</code>):</strong> Geser lebar viewport perlahan dari <code>1280px</code> turun hingga <code>320px</code> (lebar layar iPhone SE). Pastikan tidak ada scrollbar horizontal di bagian bawah layar dan teks tetap nyaman dibaca tanpa perlu <em>zoom</em>.</li>
    <li><strong>Uji Navigasi Keyboard:</strong> Tekan tombol <code>Tab</code> berulang kali dari atas ke bawah. Pastikan fokus tombol navigasi, tombol <em>Mode Gelap</em>, dan tombol filter proyek terlihat jelas dan dapat diaktifkan memakai tombol <code>Enter</code> atau <code>Spasi</code>.</li>
    <li><strong>Uji Persistensi Dark Mode:</strong> Klik tombol <em>Mode Gelap</em>, lalu tekan <code>F5</code> (muat ulang). Layar harus langsung tampil dalam mode gelap tanpa kedipan putih sedikit pun.</li>
    <li><strong>Uji Audit Lighthouse:</strong> Buka tab <strong>Lighthouse</strong> di DevTools lalu jalankan audit kategori <em>Performance</em>, <em>Accessibility</em>, dan <em>SEO</em>. Karena kita tidak memuat framework CSS/JS berukuran ratusan kilobyte, halaman ini mampu menembus skor <strong>95–100</strong> di ketiga kategori tersebut.</li>
</ol>

<div style="background:linear-gradient(135deg,#1e3a8a,#2563eb);color:#ffffff;padding:24px 28px;border-radius:20px;margin:28px 0;box-shadow:0 12px 30px rgba(37,99,235,0.22);">
    <h3 style="margin-top:0;color:#ffffff;">⚡ Tantangan Praktik Langsung di VxAI Live Playground</h3>
    <p style="color:#dbeafe;margin-bottom:16px;">
        Ingin langsung melihat hasil kode di atas tanpa membuat file di komputer? Salin bagian isi <code>&lt;body&gt;</code> ke panel <strong>HTML</strong>, salin kode Langkah 2 ke panel <strong>CSS</strong>, dan salin kode Langkah 3 ke panel <strong>JS</strong> di Live Playground kami. Coba tambahkan 1 kartu proyek baru milik Anda sendiri dengan kategori <code>data-category="web"</code>, lalu uji tombol filternya!
    </p>
    <a href="https://vxai.online/playground" style="display:inline-block;background:#ffffff;color:#1d4ed8;font-weight:800;padding:11px 20px;border-radius:12px;text-decoration:none;">
        Buka VxAI Live Playground Sekarang →
    </a>
</div>

<h2>7. Pertanyaan yang Sering Diajukan (FAQ)</h2>

<h3>Apakah CSS Grid menggantikan Flexbox sepenuhnya?</h3>
<p>Tidak. Keduanya saling melengkapi. Gunakan <strong>Flexbox</strong> untuk tata letak satu dimensi (sebaris horizontal atau satu kolom vertikal seperti navbar, baris tombol aksi, dan kumpulan chip keahlian), sedangkan gunakan <strong>CSS Grid</strong> untuk tata letak dua dimensi yang menuntut keselarasan baris dan kolom sekaligus seperti galeri kartu proyek.</p>

<h3>Apakah fungsi CSS <code>clamp()</code> aman digunakan di browser lama?</h3>
<p>Ya. Fungsi <code>clamp()</code> telah didukung secara penuh di lebih dari 96% peramban aktif global (Chrome sejak versi 79, Firefox sejak 75, Safari sejak 13.1, dan Edge sejak 79). Untuk perangkat ekstrem yang sangat tua, browser cukup mengabaikan properti tersebut dan memakai ukuran huruf bawaan <code>16px</code>.</p>

<h3>Mengapa warna tombol Dark Mode sebaiknya memakai <code>aria-pressed</code>?</h3>
<p>Atribut <code>aria-pressed="true/false"</code> memberitahu teknologi bantu tunanetra (<em>screen reader</em>) apakah tombol sakelar mode gelap sedang dalam kondisi aktif atau nonaktif, sehingga halaman Anda memenuhi standar aksesibilitas web modern.</p>

<h3>Bisakah kode ini di-hosting secara gratis untuk tugas akhir SMK?</h3>
<p>Sangat bisa. Karena seluruh proyek ini merupakan situs statis murni (hanya <code>index.html</code>, <code>style.css</code>, dan <code>script.js</code> tanpa backend database), Anda dapat langsung mengunggahnya secara gratis ke <strong>GitHub Pages</strong>, <strong>Cloudflare Pages</strong>, atau <strong>Netlify</strong> dalam hitungan menit.</p>

<h3>Langkah belajar apa yang disarankan setelah menyelesaikan proyek portofolio ini?</h3>
<p>Setelah memahami CSS Grid, Flexbox, dan manipulasi DOM dasar di proyek ini, langkah berikutnya yang sangat direkomendasikan adalah mempelajari <a href="https://vxai.online/berita/belajar-html5-semantik-standar-industri-seo">standar HTML5 Semantik untuk SEO</a> serta menyelesaikan seluruh 10 tingkatan latihan praktik di <a href="https://vxai.online/belajar">Pusat Pembelajaran Coding VxAI</a> agar keterampilan logika JavaScript Anda semakin matang.</p>
HTML,
                'thumbnail_url' => '/images/articles/portfolio-responsif-dark-mode-cover.jpg',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => '2026-12-01 09:00:00',
                'created_at' => '2026-12-01 09:00:00',
                'updated_at' => '2026-12-01 09:00:00',
            ],
        ];
    }
}

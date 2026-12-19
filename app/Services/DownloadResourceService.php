<?php

namespace App\Services;

use App\Models\DownloadResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DownloadResourceService
{
    public const VERSION = '2026_12_19_adsense_direct_drive_v4';

    public static function ensureSchema(): void
    {
        try {
            if (!Schema::hasTable('download_resources')) {
                Schema::create('download_resources', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->string('title');
                    $table->string('slug')->unique()->index();
                    $table->string('category', 40)->default('source_code')->index();
                    $table->string('version', 40)->nullable();
                    $table->string('file_size', 40)->nullable();
                    $table->string('file_path')->nullable();
                    $table->string('external_url', 1000)->nullable();
                    $table->string('demo_url', 1000)->nullable();
                    $table->string('thumbnail_url', 1000)->nullable();
                    $table->string('extract_password', 100)->nullable();
                    $table->text('summary')->nullable();
                    $table->longText('description')->nullable();
                    $table->longText('playground_html')->nullable();
                    $table->longText('playground_css')->nullable();
                    $table->longText('playground_js')->nullable();
                    $table->unsignedInteger('downloads_count')->default(0);
                    $table->boolean('is_featured')->default(false)->index();
                    $table->string('status', 20)->default('published')->index();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('contact_messages')) {
                Schema::create('contact_messages', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('email');
                    $table->string('topic')->default('Pertanyaan Umum');
                    $table->text('message');
                    $table->string('ip_address', 45)->nullable();
                    $table->string('status', 20)->default('unread')->index();
                    $table->text('admin_notes')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Tangkap agar tidak mengganggu request publik
        }
    }

    public static function syncDefaultResources(bool $force = false): void
    {
        try {
            self::ensureSchema();
            if (!Schema::hasTable('download_resources')) {
                return;
            }

            if (!$force && Schema::hasTable('global_settings')) {
                $synced = DB::table('global_settings')->where('setting_key', 'downloads_seed_version')->value('setting_value');
                if ($synced === self::VERSION && DownloadResource::count() > 0) {
                    return;
                }
            }

            foreach (self::getDefaultResources() as $item) {
                $existing = DownloadResource::where('slug', $item['slug'])->first();
                if (!$existing) {
                    DownloadResource::create($item);
                } elseif (
                    (empty($existing->external_url) && empty($existing->file_path) && $existing->status === 'draft')
                    || str_contains((string) $existing->external_url, 'sfl.gl')
                    || ($force && str_starts_with($item['slug'], 'remotion-'))
                ) {
                    // Hanya update & ubah updated_at jika data benar-benar berubah (jaga lastmod sitemap jujur)
                    $changed = false;
                    foreach ($item as $field => $val) {
                        if ($existing->{$field} != $val) {
                            $changed = true;
                            break;
                        }
                    }
                    if ($changed) {
                        $existing->update($item);
                    }
                }
            }

            if (Schema::hasTable('global_settings')) {
                DB::table('global_settings')->updateOrInsert(
                    ['setting_key' => 'downloads_seed_version'],
                    ['setting_value' => self::VERSION, 'updated_at' => now()]
                );
            }
        } catch (\Throwable $e) {
            // Abaikan error seeder ringan
        }
    }

    public static function getDefaultResources(): array
    {
        return [
            [
                'title' => 'Aplikasi Ujian CBT Offline Portabel (Edisi Share 1-Klik)',
                'slug' => 'aplikasi-ujian-cbt-offline-portabel-vicky-koroh',
                'category' => 'app',
                'version' => 'v2026.1',
                'file_size' => '71.7 MB',
                'file_path' => null,
                'external_url' => 'https://drive.google.com/uc?export=download&id=1T2__2er8SYW_FedGOmM_aJSZcdTXEzFq',
                'demo_url' => '/berita/panduan-lengkap-aplikasi-ujian-cbt-offline-portabel-vicky-koroh',
                'thumbnail_url' => '/images/articles/cbt-offline-portabel-vicky-koroh-cover.jpg',
                'extract_password' => 'vickykoroh',
                'summary' => 'Bundel aplikasi ujian komputer sekolah 100% offline dengan PHP 8.2.33 portabel, SQLite, KaTeX lokal, dan skrip 1-klik MULAI_CBT.bat tanpa instalasi XAMPP.',
                'description' => <<<'HTML'
<h2>Spesifikasi Paket CBT Offline Portabel</h2>
<p>Paket distribusi resmi karya <strong>Vicky Koroh</strong> yang dirancang agar laboratorium sekolah maupun guru dapat menjalankan ujian CBT berbasis browser secara lokal via LAN atau Wi-Fi tanpa koneksi internet.</p>
<ul>
  <li><strong>Runtime Terpadu:</strong> PHP 8.2.33 Portabel + SQLite siap pakai, tanpa perlu instal XAMPP atau Composer.</li>
  <li><strong>Matematika &amp; Grafik Lokal:</strong> Mendukung rumus LaTeX (KaTeX) dan grafik (Chart.js) 100% offline.</li>
  <li><strong>Skrip Peluncuran &amp; Penjaga:</strong> Klik ganda <code>MULAI_CBT.bat</code> untuk menyalakan server otomatis beserta <code>MONITOR_PENJAGA_CBT.bat</code> sebagai <em>watchdog</em>.</li>
  <li><strong>Data Dummy Aman:</strong> Bebas dari data siswa/guru asli, disertai akun demo Admin, Proktor, Guru, dan 12 siswa simulasi.</li>
</ul>
<h3>Cara Menjalankan</h3>
<ol>
  <li>Unduh arsip <code>CBT_SHARE_OFFLINE.zip</code> dan ekstrak menggunakan password <code>vickykoroh</code>.</li>
  <li>Masuk ke folder hasil ekstrak, lalu klik ganda <code>MULAI_CBT.bat</code>.</li>
  <li>Akses <code>http://localhost:8000/</code> di PC server atau gunakan IP LAN yang tampil di terminal untuk perangkat siswa.</li>
</ol>
HTML,
                'is_featured' => true,
                'status' => 'published',
            ],
            [
                'title' => 'Buku Panduan Resmi Operator & Proktor CBT Offline (PDF)',
                'slug' => 'panduan-resmi-cbt-offline-vicky-koroh-pdf',
                'category' => 'ebook',
                'version' => 'Edisi 2026',
                'file_size' => '303 KB',
                'file_path' => '/downloads/PANDUAN_CBT_OFFLINE_VICKY_KOROH.pdf',
                'external_url' => null,
                'demo_url' => '/berita/panduan-lengkap-aplikasi-ujian-cbt-offline-portabel-vicky-koroh',
                'thumbnail_url' => '/images/articles/diagram-arsitektur-cbt-offline-share.jpg',
                'extract_password' => null,
                'summary' => 'Dokumen panduan ringkas 3 halaman berformat PDF untuk persiapan proktor, pengaturan sesi ujian, akun demo, hingga troubleshooting ruang lab.',
                'description' => <<<'HTML'
<h2>Isi Panduan Resmi CBT Offline</h2>
<p>Buku saku operasional yang dapat dicetak maupun dibaca di smartphone sebelum pelaksanaan ujian sekolah menggunakan Aplikasi CBT Offline Portabel.</p>
<ul>
  <li>Langkah instalasi cepat di Windows tanpa XAMPP.</li>
  <li>Daftar username dan password akun demo (Admin, Proktor, Guru, dan Siswa).</li>
  <li>Panduan koneksi Wi-Fi / LAN lokal dan penggunaan <code>MONITOR_PENJAGA_CBT.bat</code>.</li>
  <li>Tips optimalisasi kapasitas server untuk ruang ujian besar.</li>
</ul>
HTML,
                'is_featured' => false,
                'status' => 'published',
            ],
            [
                'title' => 'Starter Source Code: Portofolio Web Dark Mode + CSS Grid Responsif',
                'slug' => 'starter-source-code-portofolio-dark-mode-css-grid',
                'category' => 'source_code',
                'version' => 'v1.0',
                'file_size' => '8 KB (HTML Siap Pakai)',
                'file_path' => null,
                'external_url' => null,
                'demo_url' => '/berita/panduan-lengkap-membuat-website-portofolio-responsif-dark-mode-2026',
                'thumbnail_url' => '/images/articles/portfolio-responsif-dark-mode-cover.jpg',
                'extract_password' => null,
                'summary' => 'Template kode HTML5, CSS Grid adaptif tanpa media query berlebih, dan toggle Light/Dark Mode anti-kedip siap pakai atau langsung diedit di Live Playground.',
                'description' => <<<'HTML'
<h2>Fitur Template Portofolio Modern</h2>
<p>Cocok untuk proyek portofolio siswa SMK jurusan RPL/TKJ maupun mahasiswa informatika yang ingin mengunggah situs pribadi ke GitHub Pages.</p>
<ul>
  <li>Tata letak <code>CSS Grid auto-fit + minmax()</code> responsif otomatis di desktop dan HP.</li>
  <li>Peralihan tema Terang / Gelap tersimpan otomatis di <code>localStorage</code>.</li>
  <li>Dapat langsung diuji di <strong>Live Playground VxAI</strong> atau diunduh menjadi satu file <code>.html</code> mandiri.</li>
</ul>
HTML,
                'playground_html' => <<<'HTML'
<header class="topbar">
  <strong>Vicky.dev</strong>
  <button id="theme-toggle" type="button">Ganti Tema</button>
</header>
<main class="container">
  <section class="hero">
    <span class="tag">Portofolio RPL &amp; Web</span>
    <h1>Halo, Saya Talenta Digital Indonesia.</h1>
    <p>Membangun antarmuka web cepat, aksesibel, dan responsif dengan HTML5, CSS Grid, serta JavaScript murni.</p>
  </section>
  <section class="projects">
    <article class="card"><h3>Kalkulator Biaya Awan</h3><p>Simulasi perhitungan estimasi biaya server dengan Vanilla JS.</p></article>
    <article class="card"><h3>Katalog Produk Vokasi</h3><p>Tata letak CSS Grid adaptif tanpa library tambahan.</p></article>
    <article class="card"><h3>Sistem Form Validasi</h3><p>Validasi input real-time ramah aksesibilitas ARIA.</p></article>
  </section>
</main>
HTML,
                'playground_css' => <<<'CSS'
:root { --bg: #0b0f19; --card: #131a2a; --text: #f8fafc; --muted: #94a3b8; --border: rgba(255,255,255,.1); --accent: #3b82f6; }
body.light { --bg: #fafafa; --card: #ffffff; --text: #0f172a; --muted: #475569; --border: #e2e8f0; --accent: #2563eb; }
* { box-sizing: border-box; }
body { margin: 0; font-family: system-ui, sans-serif; background: var(--bg); color: var(--text); transition: background .25s, color .25s; }
.topbar { max-width: 960px; margin: 0 auto; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); }
.topbar button { background: var(--card); color: var(--text); border: 1px solid var(--border); padding: 8px 14px; border-radius: 8px; cursor: pointer; font-weight: 600; }
.container { max-width: 960px; margin: 0 auto; padding: 40px 20px; }
.tag { font-size: 12px; color: var(--accent); font-weight: 700; text-transform: uppercase; letter-spacing: .08em; }
.hero h1 { font-size: clamp(1.75rem, 4vw, 2.75rem); margin: 10px 0 12px; line-height: 1.15; }
.hero p { color: var(--muted); max-width: 560px; line-height: 1.65; }
.projects { margin-top: 32px; display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; }
.card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 20px; }
.card h3 { margin: 0 0 8px; font-size: 1rem; }
.card p { margin: 0; font-size: .875rem; color: var(--muted); line-height: 1.55; }
CSS,
                'playground_js' => <<<'JS'
const btn = document.getElementById('theme-toggle');
if (localStorage.getItem('vx_theme') === 'light') document.body.classList.add('light');
btn.addEventListener('click', () => {
  document.body.classList.toggle('light');
  localStorage.setItem('vx_theme', document.body.classList.contains('light') ? 'light' : 'dark');
});
JS,
                'is_featured' => false,
                'status' => 'published',
            ],
            [
                'title' => 'Starter Source Code: Validasi Formulir Real-Time & Proteksi XSS',
                'slug' => 'starter-source-code-validasi-formulir-realtime-js',
                'category' => 'source_code',
                'version' => 'v1.0',
                'file_size' => '6 KB (HTML Siap Pakai)',
                'file_path' => null,
                'external_url' => null,
                'demo_url' => '/berita/panduan-lengkap-javascript-dom-validasi-formulir-realtime-tanpa-library',
                'thumbnail_url' => '/images/articles/js-dom-validasi-form-cover.jpg',
                'extract_password' => null,
                'summary' => 'Komponen formulir pendaftaran siswa dengan validasi JavaScript murni real-time (NISN 10 digit, email, WhatsApp) beserta status ARIA aksesibel.',
                'description' => <<<'HTML'
<h2>Komponen Validasi Form Siap Pakai</h2>
<p>Diambil dari studi kasus artikel JavaScript DOM VxAI, kode ini tidak membutuhkan jQuery maupun library validasi eksternal.</p>
<ul>
  <li>Validasi langsung saat pengguna mengetik (<code>input</code>) maupun berpindah kolom (<code>blur</code>).</li>
  <li>Aman dari injeksi skrip karena merender pesan memakai <code>textContent</code>.</li>
  <li>Lengkap dengan atribut aksesibilitas <code>aria-invalid</code> dan <code>role="alert"</code>.</li>
</ul>
HTML,
                'playground_html' => <<<'HTML'
<form id="form-siswa" class="card" novalidate>
  <h2>Formulir Pendaftaran Lab Koding</h2>
  <div class="field">
    <label for="nisn">NISN (10 Digit)</label>
    <input id="nisn" type="text" inputmode="numeric" placeholder="Contoh: 0081234567">
    <small id="err-nisn" role="alert"></small>
  </div>
  <div class="field">
    <label for="wa">Nomor WhatsApp</label>
    <input id="wa" type="tel" placeholder="Contoh: 082146731290">
    <small id="err-wa" role="alert"></small>
  </div>
  <button type="submit">Daftar Sekarang</button>
  <p id="status" class="ok"></p>
</form>
HTML,
                'playground_css' => <<<'CSS'
body { font-family: system-ui, sans-serif; background: #f8fafc; margin: 0; padding: 32px 16px; color: #0f172a; }
.card { max-width: 420px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; }
h2 { margin: 0 0 18px; font-size: 1.15rem; }
.field { margin-bottom: 14px; }
label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; color: #334155; }
input { width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
input[aria-invalid="true"] { border-color: #e11d48; }
small { display: block; color: #e11d48; font-size: 12px; min-height: 16px; margin-top: 4px; }
button { width: 100%; padding: 11px; border: 0; border-radius: 8px; background: #0f172a; color: #fff; font-weight: 600; cursor: pointer; }
button:hover { background: #2563eb; }
.ok { margin: 12px 0 0; font-size: 13px; color: #047857; font-weight: 600; }
CSS,
                'playground_js' => <<<'JS'
const form = document.getElementById('form-siswa');
const nisn = document.getElementById('nisn');
const wa = document.getElementById('wa');
const errNisn = document.getElementById('err-nisn');
const errWa = document.getElementById('err-wa');
const statusEl = document.getElementById('status');

function validateNisn() {
  const ok = /^\d{10}$/.test(nisn.value.trim());
  nisn.setAttribute('aria-invalid', String(!ok));
  errNisn.textContent = ok ? '' : 'NISN wajib tepat 10 angka.';
  return ok;
}
function validateWa() {
  const ok = /^08\d{8,11}$/.test(wa.value.trim());
  wa.setAttribute('aria-invalid', String(!ok));
  errWa.textContent = ok ? '' : 'Nomor WA harus diawali 08 (10-13 digit).';
  return ok;
}
nisn.addEventListener('input', validateNisn);
wa.addEventListener('input', validateWa);
form.addEventListener('submit', (e) => {
  e.preventDefault();
  if (validateNisn() & validateWa()) {
    statusEl.textContent = 'Data valid! Pendaftaran siap dikirim.';
  } else {
    statusEl.textContent = '';
  }
});
JS,
                'is_featured' => false,
                'status' => 'published',
            ],
            [
                'title' => 'Remotion Pack 01: 12 Template Intro Logo, Judul Sinematik & Broadcast',
                'slug' => 'remotion-pack-01-intro-branding-cinema',
                'category' => 'template',
                'version' => 'v1.0',
                'file_size' => '15.2 KB (ZIP)',
                'file_path' => null,
                'external_url' => 'https://drive.google.com/uc?export=download&id=1ORRvxtQfuBNYEQqRNNjwQwkkD1lhdspn',
                'demo_url' => '/berita/apa-itu-video-remotion-dan-tutorial-lengkapnya',
                'thumbnail_url' => '/images/articles/remotion-video-tutorial-cover.jpg',
                'extract_password' => null,
                'summary' => 'Proyek starter Remotion siap jalan berisi 12 komponen intro logo, lower-third siaran TV, countdown 3-2-1, dan judul sinematik berbasis React + TypeScript.',
                'description' => <<<'HTML'
<h2>Isi Bundel Remotion Pack 01 (12 Komponen)</h2>
<ul>
  <li><code>CinematicTitleIntro</code>, <code>TitleSplit</code>, <code>ChapterTitle</code>, <code>LetterboxReveal</code></li>
  <li><code>LowerThird</code>, <code>CountdownIntro</code>, <code>EndCard</code>, <code>SubscribeReminder</code></li>
  <li><code>LogoStrokeDraw</code>, <code>LogoBlurReveal</code>, <code>LogoGlitchReveal</code>, <code>LogoBounceDrop</code></li>
</ul>
<h3>Cara Menjalankan</h3>
<ol>
  <li>Ekstrak <code>remotion-pack-01-intro-branding-cinema.zip</code> lalu jalankan <code>npm install</code>.</li>
  <li>Buka preview di browser dengan <code>npx remotion studio</code>.</li>
  <li>Render MP4: <code>npx remotion render CinematicTitleIntro out/intro.mp4</code>.</li>
</ol>
HTML,
                'is_featured' => false,
                'status' => 'published',
            ],
            [
                'title' => 'Remotion Pack 02: 10 Template Grafik Data & Statistik Animasi',
                'slug' => 'remotion-pack-02-charts-data-motion',
                'category' => 'template',
                'version' => 'v1.0',
                'file_size' => '18.5 KB (ZIP)',
                'file_path' => null,
                'external_url' => 'https://drive.google.com/uc?export=download&id=1fMNTUn_7Fk1GWQh3Ev9vUT3_2XT6UsxB',
                'demo_url' => '/berita/apa-itu-video-remotion-dan-tutorial-lengkapnya',
                'thumbnail_url' => '/images/articles/diagram-cara-kerja-remotion.jpg',
                'extract_password' => null,
                'summary' => 'Paket komponen video visualisasi data SVG di Remotion: Bar Chart, Line Chart, Area Chart, Pie/Donut Chart, Odometer Counter, dan Progress Steps.',
                'description' => <<<'HTML'
<h2>Isi Bundel Remotion Pack 02 (10 Komponen)</h2>
<ul>
  <li><code>ChartAnimation</code>, <code>LineChart</code>, <code>AreaChart</code>, <code>PieChart</code>, <code>DonutChart</code></li>
  <li><code>ProgressBars</code>, <code>ProgressSteps</code>, <code>StatCounter</code>, <code>ComparisonChart</code>, <code>CircularProgress</code></li>
</ul>
<h3>Cara Menjalankan</h3>
<ol>
  <li>Ekstrak <code>remotion-pack-02-charts-data-motion.zip</code> lalu jalankan <code>npm install</code>.</li>
  <li>Buka <code>npx remotion studio</code> atau render langsung: <code>npx remotion render ChartAnimation out/grafik.mp4</code>.</li>
</ol>
HTML,
                'is_featured' => false,
                'status' => 'published',
            ],
            [
                'title' => 'Remotion Pack 03: 12 Template Tipografi Kinetik, Audio Wave & Shorts 9:16',
                'slug' => 'remotion-pack-03-kinetic-text-shorts-ui',
                'category' => 'template',
                'version' => 'v1.0',
                'file_size' => '14.3 KB (ZIP)',
                'file_path' => null,
                'external_url' => 'https://drive.google.com/uc?export=download&id=1k2DlseUdkc23Pxxe2IcMlYRPTggOFG5A',
                'demo_url' => '/berita/apa-itu-video-remotion-dan-tutorial-lengkapnya',
                'thumbnail_url' => '/images/articles/remotion-video-tutorial-cover.jpg',
                'extract_password' => null,
                'summary' => '12 komponen animasi teks mesin tik, stabilo highlight, notifikasi pop, equalizer musik, serta efek latar Bokeh/Grid/Matrix dalam resolusi 16:9 dan 9:16 Shorts.',
                'description' => <<<'HTML'
<h2>Isi Bundel Remotion Pack 03 (12 Komponen + Preset Shorts 9:16)</h2>
<ul>
  <li><code>TypewriterSubtitle</code>, <code>AnimatedText</code>, <code>BounceText</code>, <code>GlitchText</code>, <code>TextHighlight</code>, <code>PoppingText</code></li>
  <li><code>AnimatedList</code>, <code>NotificationPop</code>, <code>SoundWave</code>, <code>BokehCircles</code>, <code>GridPulse</code>, <code>MatrixRain</code></li>
</ul>
<p>Setiap komponen di <code>src/Root.tsx</code> tersedia dalam preset widescreen <code>1920x1080</code> dan vertikal <code>1080x1920</code> (akhiran <code>Shorts</code>).</p>
HTML,
                'is_featured' => false,
                'status' => 'published',
            ],
            [
                'title' => 'Remotion Master Pack: 81 Komponen Animasi & Transisi Lengkap (All-in-One)',
                'slug' => 'remotion-master-pack-81-templates',
                'category' => 'template',
                'version' => 'v1.0',
                'file_size' => '89.6 KB (ZIP)',
                'file_path' => null,
                'external_url' => 'https://drive.google.com/uc?export=download&id=1-GJm6d51_zxwphgdR2OsxcapsvicbqqL',
                'demo_url' => '/berita/apa-itu-video-remotion-dan-tutorial-lengkapnya',
                'thumbnail_url' => '/images/articles/remotion-video-tutorial-cover.jpg',
                'extract_password' => null,
                'summary' => 'Koleksi penuh 81 komponen Remotion dari 9 kategori (Charts, Teks, UI, Backgrounds, Cinematic Effects, Transitions, Logo Reveals, Broadcast, Media Layouts) siap jalan.',
                'description' => <<<'HTML'
<h2>Koleksi Lengkap 81 Komponen (9 Kategori)</h2>
<p>Berisi seluruh 81 komponen animasi murni React + Remotion yang telah didaftarkan otomatis di <code>src/Root.tsx</code> serta bebas error Next.js (termasuk versi Remotion-native untuk <code>KenBurns</code>, <code>ParallaxPan</code>, dan <code>ZoomPulse</code>).</p>
<ul>
  <li>Charts &amp; Data (9) + Text Kinetik (9) + UI Widgets (9)</li>
  <li>Motion Backgrounds (9) + Cinematic Camera (9) + Transitions (9)</li>
  <li>Logo Reveals (9) + Intro/Broadcast Overlays (9) + Image &amp; Media Layouts (9)</li>
</ul>
HTML,
                'is_featured' => true,
                'status' => 'published',
            ],
        ];
    }
}

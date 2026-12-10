<?php

namespace App\Services\Articles;

class RemotionTutorialArticle
{
    /**
     * Artikel komprehensif dan realistis: Apa Itu Video Remotion & Tutorial Lengkapnya (dari Nol hingga Render MP4).
     */
    public static function getArticles(): array
    {
        return [
            [
                'title' => 'Apa Itu Video Remotion? Mengenal Konsep Video Berbasis Kode React & Tutorial Lengkapnya dari Nol',
                'slug' => 'apa-itu-video-remotion-dan-tutorial-lengkapnya',
                'category' => 'coding',
                'summary' => 'Penjelasan menyeluruh tentang Remotion—framework pembuat video MP4 memakai React dan TypeScript—kapan cocok digunakan dibanding editor timeline seperti CapCut atau Premiere, cara kerja frame deterministik, serta tutorial lengkap membuat video pertama hingga render CLI.',
                'content' => <<<'HTML'
<p>Kalau Anda pernah diminta membuat 50 video laporan nilai siswa, klip pembuka YouTube dengan nama tamu berbeda-beda, atau video statistik harian yang datanya selalu berubah, pasti Anda tahu betapa melelahkannya membuka editor video seperti CapCut atau Adobe Premiere satu per satu. Mengganti teks nama, menggeser layer animasi yang tergeser sedikit, lalu menunggu ekspor puluhan kali adalah pekerjaan berulang yang sangat menyita waktu.</p>

<p>Dari masalah nyata seperti itulah <strong>Remotion</strong> lahir. Remotion adalah framework sumber terbuka (<em>open-source</em>) untuk membuat video secara programatik menggunakan <strong>React, TypeScript, HTML, dan CSS</strong>. Alih-alih menyeret klip di timeline dengan mouse, Anda menulis komponen React yang tampilannya dihitung berdasarkan nomor <em>frame</em> video—lalu Remotion merendernya menjadi file <code>.mp4</code>, <code>.webm</code>, atau <code>.gif</code> yang mulus.</p>

<p>Dalam panduan ini, saya akan membahas apa itu Remotion secara jernih (termasuk kapan Anda <em>tidak</em> perlu memakainya), bagaimana cara kerjanya di balik layar, serta tutorial langkah demi langkah dari proyek kosong sampai menghasilkan video MP4 pertama Anda.</p>

<div style="background:#f8fafc;border:1px solid #cbd5e1;border-left:4px solid #2563eb;border-radius:14px;padding:18px 22px;margin:24px 0;">
    <h3 style="margin-top:0;color:#0f172a;">Prasyarat Sebelum Memulai</h3>
    <ul style="margin-bottom:0;">
        <li><strong>Node.js (versi 18 atau terbaru)</strong> dan <code>npm</code> terinstal di komputer Anda.</li>
        <li><strong>Pemahaman dasar React &amp; CSS:</strong> Cukup mengerti cara membuat komponen JSX dan mengatur <code>style</code>. Jika masih baru di web dasar, Anda bisa berlatih HTML/CSS terlebih dahulu di <a href="https://vxai.online/belajar">Kurikulum Koding VxAI</a> atau mencoba langsung di <a href="https://vxai.online/playground">Live Playground</a>.</li>
        <li><strong>Code Editor:</strong> VS Code beserta terminal terpadu.</li>
    </ul>
</div>

<h2>1. Apa Itu Remotion Video dan Mengapa Berbeda dari Editor Biasa?</h2>
<p>Secara sederhana, <strong>Remotion memperlakukan setiap detik video layaknya halaman web yang dipotret berulang kali</strong>. Bayangkan video berdurasi 5 detik dengan kecepatan 30 <em>frames per second</em> (fps). Totalnya ada <code>5 &times; 30 = 150</code> gambar diam yang diputar berurutan dengan cepat.</p>

<p>Pada editor konvensional, Anda menggerakkan elemen memakai <em>keyframe</em> visual di layar. Di Remotion, Anda membuat fungsi komponen React yang menerima angka <code>frame</code> (dari <code>0</code> sampai <code>149</code>) melalui hook <code>useCurrentFrame()</code>. Pada frame ke-<code>0</code>, judul mungkin masih transparan (<code>opacity: 0</code>); pada frame ke-<code>20</code>, transparansinya sudah penuh (<code>opacity: 1</code>) dan ukurannya membesar perlahan.</p>

<figure style="margin:28px 0;">
    <img src="/images/articles/diagram-cara-kerja-remotion.jpg" alt="Diagram arsitektur 4 tahap bagaimana Remotion mengubah komponen React menjadi file video MP4 melalui bundling, headless Chromium, dan FFmpeg" style="width:100%;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,0.08);">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 1:</strong> Alur pipeline rendering Remotion dari kode komponen React hingga encoding MP4 via FFmpeg.
    </figcaption>
</figure>

<h3>Mengapa Browser + FFmpeg, Bukan Rekam Layar Biasa?</h3>
<p>Sebagian pemula mengira Remotion bekerja seperti perekam layar (OBS) yang merekam animasi HTML secara <em>real-time</em>. Anggapan itu keliru. Jika PC Anda sedang lambat dan animasi CSS patah-patah saat direkam langsung, hasilnya ikut patah.</p>

<p>Remotion bekerja secara <strong>deterministik frame-per-frame</strong>: Chromium headless membuka proyek Anda khusus di <code>frame=0</code>, menunggu font dan gambar termuat tuntas, memotretnya, lalu lanjut ke <code>frame=1</code>, <code>frame=2</code>, dan seterusnya secara paralel. Setelah semua frame terkumpul, FFmpeg menggabungkan gambar dan trek audio menjadi MP4 yang konstan tepat 30 atau 60 fps tanpa pernah <em>dropped frame</em>.</p>

<h2>2. Kapan Sebaiknya Memakai Remotion (dan Kapan Jangan Memakainya)?</h2>
<p>Sebagai alat kerja, Remotion bukan pengganti semua aplikasi editing video. Mengetahui batasannya sejak awal akan menghemat banyak waktu Anda:</p>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;border:1px solid #cbd5e1;">
        <thead>
            <tr style="background:#f1f5f9;color:#0f172a;text-align:left;">
                <th style="padding:12px 14px;border-bottom:2px solid #cbd5e1;">Skenario Kebutuhan</th>
                <th style="padding:12px 14px;border-bottom:2px solid #cbd5e1;">Remotion (React)</th>
                <th style="padding:12px 14px;border-bottom:2px solid #cbd5e1;">CapCut / Premiere / DaVinci</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Video Otomatis dari Database / API</strong> (rapor siswa, ringkasan tahunan ala Spotify Wrapped, katalog produk)</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;color:#047857;font-weight:600;">Sangat Cocok — 1 template menghasilkan ratusan variasi via JSON</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;color:#64748b;">Tidak efisien — harus edit dan ekspor manual satu per satu</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Grafik Data, Kode Program &amp; Tipografi Kinetik</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;color:#047857;font-weight:600;">Sangat Cocok — bisa pakai SVG, Chart, HTML, dan Google Fonts persis seperti web</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;color:#64748b;">Memakan waktu lama membuat animasi angka atau syntax highlighting</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;"><strong>Vlog Kamera, Color Grading Sinematik, Cut Kreatif</strong></td>
                <td style="padding:12px 14px;color:#b91c1c;font-weight:600;">Kurang Tepat — memotong klip berdasarkan intonasi jauh lebih lambat lewat kode</td>
                <td style="padding:12px 14px;color:#047857;font-weight:600;">Sangat Cocok — timeline visual, waveform audio, dan color wheels jauh lebih cepat</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>3. Tutorial Lengkap: Membuat Video Pertama dengan Remotion</h2>
<p>Mari langsung praktik membuat proyek Remotion sungguhan di komputer lokal. Dalam contoh ini, kita akan membangun video kartu pengumuman profil berdurasi 5 detik (150 frame pada 30 fps) lengkap dengan animasi pegas (<em>spring</em>) dan skema pergantian adegan.</p>

<h3>Langkah 1 — Membuat Proyek Baru Lewat CLI</h3>
<p>Buka terminal Anda di folder kerja kosong, lalu jalankan perintah resmi pembuat proyek Remotion:</p>

<pre><code>npx create-video@latest --blank video-pertamaku
cd video-pertamaku</code></pre>

<p>Perintah di atas akan mengunduh template minimal beserta paket <code>remotion</code>, <code>@remotion/cli</code>, React, dan TypeScript. Ketika ditanya apakah ingin menyertakan Tailwind CSS atau konfigurasi tambahan, Anda bisa memilih opsi minimal terlebih dahulu agar mudah memahami strukturnya.</p>

<p>Setelah instalasi selesai, perhatikan tiga berkas terpenting di dalam folder <code>src/</code>:</p>
<ul>
    <li><code>src/index.ts</code>: Titik masuk yang memanggil <code>registerRoot(RemotionRoot)</code>.</li>
    <li><code>src/Root.tsx</code>: Tempat mendaftarkan daftar video (disebut <code>&lt;Composition&gt;</code>) beserta ukuran resolusi, fps, dan durasinya.</li>
    <li><code>src/Composition.tsx</code>: Komponen React berisi desain dan animasi video itu sendiri.</li>
</ul>

<h3>Langkah 2 — Membuka Remotion Studio (Preview Interaktif di Browser)</h3>
<p>Sebelum menulis kode rumit, jalankan antarmuka studio lokal dengan perintah:</p>

<pre><code>npx remotion studio</code></pre>

<p>Browser akan terbuka otomatis menuju <code>http://localhost:3000</code>. Tampilan <strong>Remotion Studio</strong> mirip seperti gabungan VS Code dan editor timeline: Anda dapat menggeser <em>playhead</em> per frame, memutar ulang video, mengubah nilai <em>props</em> langsung di panel kanan, serta memeriksa performa render tiap komponen.</p>

<h3>Langkah 3 — Menulis Komponen Animasi dengan <code>useCurrentFrame()</code> &amp; <code>spring()</code></h3>
<p>Aturan emas di Remotion adalah: <strong>jangan pernah menggunakan CSS <code>transition</code> atau <code>@keyframes</code> CSS untuk animasi render video</strong>, karena CSS berjalan mengikuti jam browser yang bisa melompat ketika Chromium mengambil tangkapan layar satu per satu. Semua gerakan wajib diturunkan dari nilai <code>useCurrentFrame()</code>.</p>

<p>Buka berkas <code>src/Composition.tsx</code> dan ganti isinya dengan komponen kartu judul berikut ini:</p>

<pre><code>import React from 'react';
import {
  AbsoluteFill,
  Easing,
  interpolate,
  spring,
  useCurrentFrame,
  useVideoConfig,
} from 'remotion';

export interface IntroProps {
  judul: string;
  subjudul: string;
  penulis: string;
}

export const KartuPengumuman: React.FC&lt;IntroProps&gt; = ({
  judul,
  subjudul,
  penulis,
}) =&gt; {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();

  // Hitung animasi masuk bergaya pegas lembut (0 -&gt; 1)
  const scaleKartu = spring({
    frame,
    fps,
    config: { damping: 200 },
  });

  // Interpolasi opacity teks agar muncul perlahan antara detik 0.3 hingga 1.0
  const opacityTeks = interpolate(frame, [0.3 * fps, 1.0 * fps], [0, 1], {
    extrapolateLeft: 'clamp',
    extrapolateRight: 'clamp',
    easing: Easing.bezier(0.22, 1, 0.36, 1),
  });

  return (
    &lt;AbsoluteFill
      style={{
        backgroundColor: '#0b0f19',
        justifyContent: 'center',
        alignItems: 'center',
        fontFamily: 'system-ui, -apple-system, sans-serif',
        color: '#f8fafc',
      }}
    &gt;
      &lt;div
        style={{
          width: 920,
          padding: '56px 64px',
          borderRadius: 28,
          backgroundColor: '#111827',
          border: '2px solid rgba(59, 130, 246, 0.35)',
          transform: `scale(${scaleKartu})`,
          boxShadow: '0 24px 60px rgba(0,0,0,0.45)',
        }}
      &gt;
        &lt;div
          style={{
            fontSize: 18,
            fontWeight: 700,
            letterSpacing: '0.12em',
            textTransform: 'uppercase',
            color: '#60a5fa',
            marginBottom: 18,
            opacity: opacityTeks,
          }}
        &gt;
          {subjudul}
        &lt;/div&gt;

        &lt;h1
          style={{
            fontSize: 54,
            fontWeight: 800,
            lineHeight: 1.15,
            margin: '0 0 24px 0',
            opacity: opacityTeks,
          }}
        &gt;
          {judul}
        &lt;/h1&gt;

        &lt;div
          style={{
            fontSize: 22,
            color: '#94a3b8',
            opacity: opacityTeks,
          }}
        &gt;
          Disusun oleh: &lt;strong style={{ color: '#ffffff' }}&gt;{penulis}&lt;/strong&gt;
        &lt;/div&gt;
      &lt;/div&gt;
    &lt;/AbsoluteFill&gt;
  );
};</code></pre>

<p>Perhatikan cara kita menulis <code>0.3 * fps</code> dan <code>1.0 * fps</code> menggunakan nilai <code>fps</code> dari <code>useVideoConfig()</code>. Dengan rumus ini, jika suatu hari Anda mengubah proyek dari 30 fps menjadi 60 fps, durasi animasi tetap 0,7 detik—tidak tiba-tiba menjadi dua kali lebih cepat.</p>

<h3>Langkah 4 — Mengatur Adegan Berurutan dengan <code>&lt;Sequence&gt;</code> &amp; Mendaftarkan Komposisi</h3>
<p>Dalam video nyata, Anda tentu tidak menampilkan semua elemen sekaligus sejak detik nol. Komponen <code>&lt;Sequence&gt;</code> berfungsi mengatur kapan sebuah adegan muncul di timeline dan mengatur ulang hitungan <code>useCurrentFrame()</code> di dalamnya ke <code>0</code> saat adegan itu dimulai.</p>

<p>Contohnya, misalkan kita ingin menambahkan adegan penutup ("Call to Action") mulai detik ke-3 hingga akhir detik ke-5. Kita dapat membungkusnya di komponen gabungan, lalu mendaftarkannya di <code>src/Root.tsx</code>:</p>

<pre><code>import React from 'react';
import { Composition, Sequence, AbsoluteFill, useVideoConfig } from 'remotion';
import { KartuPengumuman, IntroProps } from './Composition';

const AdeganPenutup: React.FC = () =&gt; (
  &lt;AbsoluteFill
    style={{
      backgroundColor: 'rgba(11, 15, 25, 0.92)',
      justifyContent: 'center',
      alignItems: 'center',
      color: '#f8fafc',
      fontFamily: 'system-ui, sans-serif',
    }}
  &gt;
    &lt;h2 style={{ fontSize: 48, fontWeight: 800 }}&gt;Belajar Koding di vxai.online&lt;/h2&gt;
    &lt;p style={{ fontSize: 24, color: '#93c5fd', marginTop: 12 }}&gt;
      Praktik langsung HTML, CSS &amp; JavaScript tanpa instalasi
    &lt;/p&gt;
  &lt;/AbsoluteFill&gt;
);

export const VideoUtama: React.FC&lt;IntroProps&gt; = (props) =&gt; {
  const { fps } = useVideoConfig();

  return (
    &lt;AbsoluteFill&gt;
      {/* Adegan 1 tampil selama 3 detik pertama */}
      &lt;Sequence from={0} durationInFrames={3 * fps}&gt;
        &lt;KartuPengumuman {...props} /&gt;
      &lt;/Sequence&gt;

      {/* Adegan 2 tampil pada detik ke-3 selama 2 detik terakhir */}
      &lt;Sequence from={3 * fps} durationInFrames={2 * fps}&gt;
        &lt;AdeganPenutup /&gt;
      &lt;/Sequence&gt;
    &lt;/AbsoluteFill&gt;
  );
};

export const RemotionRoot: React.FC = () =&gt; {
  return (
    &lt;&gt;
      &lt;Composition
        id="KartuPromo"
        component={VideoUtama}
        durationInFrames={150}
        fps={30}
        width={1920}
        height={1080}
        defaultProps={{
          subjudul: 'Tutorial Web & Motion',
          judul: 'Menguasai Video Programatik dengan React',
          penulis: 'Vicky Koroh',
        }}
      /&gt;
    &lt;/&gt;
  );
};</code></pre>

<p>Jika ingin menambahkan musik latar atau file gambar lokal, taruh file tersebut di folder <code>public/</code> (misalnya <code>public/bgm.mp3</code>), instal paket <code>@remotion/media</code> bila belum ada, lalu panggil memakai helper <code>staticFile()</code>:</p>

<pre><code>import { Audio } from '@remotion/media';
import { staticFile } from 'remotion';

// Di dalam komponen VideoUtama:
&lt;Audio src={staticFile('bgm.mp3')} volume={0.35} /&gt;</code></pre>

<h3>Langkah 5 — Render Menjadi File MP4 &amp; Otomatisasi Data Dinamis (<code>--props</code>)</h3>
<p>Setelah tampilan di Remotion Studio terasa pas, tutup atau biarkan Studio berjalan lalu buka terminal untuk merender video final beresolusi 1080p:</p>

<pre><code>npx remotion render KartuPromo out/video-pertama.mp4</code></pre>

<p>Nah, di sinilah kekuatan sejati Remotion terasa: Anda tidak perlu menyentuh kode sama sekali untuk menghasilkan versi video lain dengan judul dan nama penulis berbeda. Cukup kirim parameter JSON melalui flag <code>--props</code>:</p>

<pre><code>npx remotion render KartuPromo out/video-kelas-rpl.mp4 --props='{"subjudul":"Rekap Mingguan","judul":"10 Tantangan HTML & CSS Selesai","penulis":"Siswa XI RPL"}'</code></pre>

<p>Dengan menggabungkan perintah CLI tersebut ke dalam skrip Node.js atau pipeline server, Anda bisa membaca ratusan baris data dari file CSV atau API database lalu mencetak ratusan video MP4 unik dalam satu kali jalan.</p>

<h2>4. Tiga Kesalahan Pemula yang Paling Sering Terjadi</h2>
<p>Ketika membimbing pembelajar React yang baru menyentuh Remotion, ada tiga kendala berulang yang hampir selalu ditemui di jam pertama:</p>

<ol>
    <li>
        <strong>Memakai <code>transition: all 0.5s</code> atau kelas animasi Tailwind (<code>animate-bounce</code>):</strong>
        <p>Di preview Studio mungkin sekilas terlihat bergerak saat Anda mengklik sesuatu, tetapi saat di-render menjadi MP4 hasilnya akan membeku atau melompat. Selalu pindahkan semua animasi ke <code>interpolate()</code> atau <code>spring()</code>.</p>
    </li>
    <li>
        <strong>Lupa menambahkan <code>extrapolateRight: 'clamp'</code> pada <code>interpolate()</code>:</strong>
        <p>Tanpa pembatas <em>clamp</em>, jika input frame melewati rentang akhir (misal animasi selesai di frame 30, tapi video terus jalan ke frame 120), nilai <code>opacity</code> bisa terus naik menjadi <code>4.0</code> atau koordinat CSS meluncur keluar layar.</p>
    </li>
    <li>
        <strong>Menulis path gambar relatif biasa seperti <code>"/gambar.png"</code> tanpa <code>staticFile()</code>:</strong>
        <p>Saat dibundel ke server render atau subpath tertentu, path mentah sering gagal termuat. Pastikan aset di folder <code>public/</code> selalu dibungkus dengan <code>staticFile('nama-file.png')</code>.</p>
    </li>
</ol>

<h2>5. Katalog Paket Template Remotion Siap Pakai (Gratis di Pusat Unduhan)</h2>
<p>Memulai proyek Remotion dari lembar benar-benar kosong kadang terasa lambat ketika Anda butuh cepat menghasilkan intro logo, grafik data, atau tipografi kinetik. Untuk mempercepat proses belajar dan produksi, kami telah mengemas pustaka <strong>81 komponen animasi Remotion (React + TypeScript)</strong> ke dalam <strong>4 paket proyek siap jalan</strong> lengkap dengan <code>package.json</code>, pendaftaran <code>&lt;Composition&gt;</code> di <code>src/Root.tsx</code>, serta panduan penggunaan.</p>

<p>Seluruh komponen dalam bundel ini ditulis berbasis hook frame murni (<code>useCurrentFrame()</code>, <code>spring()</code>, dan <code>interpolate()</code>) sehingga aman dirender ke MP4 1080p maupun format vertikal Shorts/Reels <code>1080&times;1920</code> tanpa masalah animasi macet. Anda dapat menelusuri paket unduhannya melalui <a href="https://vxai.online/unduhan">Pusat Unduhan Resmi VxAI</a>.</p>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.88rem;border:1px solid #cbd5e1;">
        <thead>
            <tr style="background:#f1f5f9;color:#0f172a;text-align:left;">
                <th style="padding:12px 14px;border-bottom:2px solid #cbd5e1;">Nama Paket Unduhan</th>
                <th style="padding:12px 14px;border-bottom:2px solid #cbd5e1;">Jumlah</th>
                <th style="padding:12px 14px;border-bottom:2px solid #cbd5e1;">Daftar Komponen di Dalamnya</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong><a href="https://vxai.online/unduhan/remotion-pack-01-intro-branding-cinema">Pack 01: Intro Logo &amp; Cinema Broadcast</a></strong><br><code style="font-size:0.8em;">remotion-pack-01-intro-branding-cinema.zip</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;white-space:nowrap;">12 Template<br><a href="https://vxai.online/unduhan/remotion-pack-01-intro-branding-cinema" style="font-size:0.82em;font-weight:700;">Unduh &rarr;</a></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>CinematicTitleIntro</code>, <code>TitleSplit</code>, <code>ChapterTitle</code>, <code>LowerThird</code>, <code>CountdownIntro</code>, <code>EndCard</code>, <code>SubscribeReminder</code>, <code>LogoStrokeDraw</code>, <code>LogoBlurReveal</code>, <code>LogoGlitchReveal</code>, <code>LogoBounceDrop</code>, <code>LetterboxReveal</code></td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong><a href="https://vxai.online/unduhan/remotion-pack-02-charts-data-motion">Pack 02: Animasi Grafik &amp; Statistik Data</a></strong><br><code style="font-size:0.8em;">remotion-pack-02-charts-data-motion.zip</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;white-space:nowrap;">10 Template<br><a href="https://vxai.online/unduhan/remotion-pack-02-charts-data-motion" style="font-size:0.82em;font-weight:700;">Unduh &rarr;</a></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>ChartAnimation</code>, <code>LineChart</code>, <code>AreaChart</code>, <code>PieChart</code>, <code>DonutChart</code>, <code>ProgressBars</code>, <code>ProgressSteps</code>, <code>StatCounter</code>, <code>ComparisonChart</code>, <code>CircularProgress</code></td>
            </tr>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong><a href="https://vxai.online/unduhan/remotion-pack-03-kinetic-text-shorts-ui">Pack 03: Teks Kinetik, Audio &amp; Latar Shorts</a></strong><br><code style="font-size:0.8em;">remotion-pack-03-kinetic-text-shorts-ui.zip</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;white-space:nowrap;">12 Template<br><a href="https://vxai.online/unduhan/remotion-pack-03-kinetic-text-shorts-ui" style="font-size:0.82em;font-weight:700;">Unduh &rarr;</a></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>TypewriterSubtitle</code>, <code>AnimatedText</code>, <code>BounceText</code>, <code>GlitchText</code>, <code>TextHighlight</code>, <code>PoppingText</code>, <code>AnimatedList</code>, <code>NotificationPop</code>, <code>SoundWave</code>, <code>BokehCircles</code>, <code>GridPulse</code>, <code>MatrixRain</code></td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;"><strong><a href="https://vxai.online/unduhan/remotion-master-pack-81-templates">Master Pack Lengkap (9 Kategori)</a></strong><br><code style="font-size:0.8em;">remotion-master-pack-81-templates.zip</code></td>
                <td style="padding:12px 14px;white-space:nowrap;">81 Template<br><a href="https://vxai.online/unduhan/remotion-master-pack-81-templates" style="font-size:0.82em;font-weight:700;">Unduh &rarr;</a></td>
                <td style="padding:12px 14px;">Seluruh 9 kategori lengkap: Charts &amp; Data (9), Text Kinetik (9), UI Widgets (9), Motion Backgrounds (9), Cinematic Camera Effects (9), Transitions (9), Logo Reveals (9), Broadcast Intro/Outro (9), dan Image/Media Layouts (9).</td>
            </tr>
        </tbody>
    </table>
</div>

<h3>Cara Pakai Template Setelah Diunduh</h3>
<ol>
    <li>Ekstrak salah satu arsip ZIP di atas lalu masuk ke foldernya lewat terminal.</li>
    <li>Jalankan <code>npm install</code> untuk mengunduh dependensi Remotion dan React.</li>
    <li>Buka <code>npx remotion studio</code> — semua template sudah muncul sebagai daftar komposisi di sidebar kiri dan siap diedit atau langsung dirender lewat <code>npx remotion render NamaKomponen out/video.mp4</code>.</li>
</ol>

<div style="background:#0b0f19;color:#f8fafc;border-radius:16px;padding:22px 26px;margin:24px 0;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
    <div style="max-width:520px;">
        <div style="font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:#60a5fa;margin-bottom:6px;">Pusat Unduhan VxAI</div>
        <div style="font-size:1.1rem;font-weight:800;margin-bottom:4px;">Unduh Starter Template Remotion &amp; Source Code Lainnya</div>
        <div style="font-size:0.88rem;color:#94a3b8;">Akses seluruh bundel template video React dan kode pemula secara gratis.</div>
    </div>
    <a href="https://vxai.online/unduhan" style="display:inline-block;background:#2563eb;color:#ffffff;font-weight:700;font-size:0.9rem;padding:11px 20px;border-radius:10px;text-decoration:none;">Buka Halaman Unduhan &rarr;</a>
</div>

<h2>6. Catatan Penting Soal Lisensi Remotion &amp; Penutup</h2>
<p>Sebelum membawa proyek ke kantor atau klien, pahami aturan lisensi resminya agar aman secara hukum. Remotion bersifat <em>source-available</em> dengan model lisensi ganda: <strong>gratis penuh</strong> untuk penggunaan pribadi, riset, edukasi, organisasi non-profit, serta perusahaan/tim kecil yang beranggotakan maksimal 3 orang. Jika dipakai secara komersial di perusahaan dengan ukuran tim lebih besar (4 orang ke atas), Remotion mewajibkan lisensi komersial berbayar per kursi pembuat/server.</p>

<blockquote>"Pola pikir terbesar saat belajar Remotion bukan menghafal seluruh API-nya, melainkan membiasakan diri berpikir bahwa posisi visual di detik ke-N hanyalah fungsi matematika sederhana dari <code>useCurrentFrame()</code>."</blockquote>

<p>Bagi Anda yang sudah nyaman dengan React atau sedang belajar JavaScript modern, Remotion adalah keterampilan langka yang menjembatani dunia <em>front-end web</em> dengan produksi konten video otomatis. Mulai saja dari satu kartu judul berdurasi 5 detik hari ini, lalu kembangkan pelan-pelan menjadi generator video berbasis data Anda sendiri.</p>
HTML,
                'thumbnail_url' => '/images/articles/remotion-video-tutorial-cover.jpg',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => '2026-12-10 13:15:00',
                'created_at' => '2026-12-10 13:15:00',
                'updated_at' => '2026-12-10 13:15:00',
            ],
        ];
    }
}

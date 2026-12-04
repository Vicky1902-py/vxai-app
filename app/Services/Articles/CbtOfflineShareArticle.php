<?php

namespace App\Services\Articles;

class CbtOfflineShareArticle
{
    /**
     * Artikel panduan lengkap Aplikasi Ujian CBT Offline Portabel (Edisi Share) - Created by Vicky Koroh:
     * Mencakup arsitektur portabel 1-klik (.bat), data dummy & akun demo, panduan Admin/Proktor/Guru,
     * cetak dokumen standar A4, troubleshooting ruang lab, dan sistem perlindungan paten Anti-Tamper.
     */
    public static function getArticles(): array
    {
        return [
            [
                'title' => 'Panduan Lengkap Aplikasi Ujian CBT Offline Portabel: Cara Pakai 1-Klik, Jaringan LAN Sekolah & Sistem Paten Created by Vicky Koroh',
                'slug' => 'panduan-lengkap-aplikasi-ujian-cbt-offline-portabel-vicky-koroh',
                'category' => 'coding',
                'summary' => 'Dokumentasi lengkap dan panduan resmi Aplikasi Ujian CBT Offline Portabel (Edisi Share) karya Vicky Koroh: arsitektur tanpa XAMPP (PHP 8.2 + SQLite + KaTeX lokal), cara menjalankan 1-klik lewat MULAI_CBT.bat & watchdog MONITOR_PENJAGA_CBT.bat, akun demo data dummy, impor soal Word/Excel bergambar, pengaturan sesi & kunci login tunggal, cetak A4 resmi, troubleshooting lab, serta proteksi hak cipta Anti-Tamper Patent Guard.',
                'content' => <<<'HTML'
<p>Menyelenggarakan ujian berbasis komputer atau <em>Computer Based Test</em> (CBT) di lingkungan sekolah, khususnya di laboratorium komputer maupun wilayah dengan keterbatasan koneksi internet, sering kali tersandung masalah teknis klasik: pengelola ujian harus menginstal XAMPP, mencocokkan versi PHP dan ekstensi GD/Zip/SQLite secara manual, mengimpor file SQL di phpMyAdmin, hingga kehilangan tampilan rumus matematika atau grafik karena library CDN gagal dimuat saat server terputus dari internet.</p>

<p>Untuk menjawab tantangan lapangan tersebut secara tuntas, kini tersedia paket distribusi <strong>Aplikasi Ujian CBT Offline Portabel (Edisi Share) — Created by Vicky Koroh</strong>. Paket ini dikemas menjadi satu bundel portabel siap pakai yang dapat dibagikan kepada rekan guru, proktor, maupun sekolah lain: cukup ekstrak berkas ZIP, klik ganda file <code>.bat</code>, dan sistem CBT berstandar ANBK/TKA langsung menyala dalam hitungan detik tanpa instalasi XAMPP, tanpa Composer, dan <strong>100% offline</strong>.</p>

<div style="background:#f8fafc;border:1px solid #cbd5e1;border-left:4px solid #0ea5e9;border-radius:16px;padding:20px 24px;margin:24px 0;">
    <h3 style="margin-top:0;color:#0f172a;">Ringkasan Spesifikasi Paket Distribusi Offline</h3>
    <ul style="margin-bottom:0;">
        <li><strong>Nama Paket &amp; Sekolah Default:</strong> Aplikasi CBT Offline Portabel — Default awal <em>SMK NEGERI 1 Vicky Koroh</em> (Kepala Sekolah: <em>Vicky Koroh</em>, lengkap dengan emblem logo <code>VK</code> &amp; TTD default yang bebas disesuaikan sekolah pengguna).</li>
        <li><strong>Runtime Terpadu:</strong> Menggunakan <strong>PHP 8.2 Portabel</strong> + basis data <strong>SQLite</strong> yang sudah siap pakai, serta aset <strong>KaTeX</strong> (rumus matematika) dan <strong>Chart.js</strong> yang dibundel 100% secara lokal.</li>
        <li><strong>Peluncuran Instan:</strong> Cukup klik ganda <code>MULAI_CBT.bat</code> (dan opsional <code>MONITOR_PENJAGA_CBT.bat</code> untuk penjagaan server otomatis).</li>
        <li><strong>Keamanan Data &amp; Hak Cipta:</strong> Bebas dari data siswa/guru asli (murni data dummy simulasi) serta dilengkapi pelindung integritas berkas <strong>Anti-Tamper Patent Guard</strong> yang menjaga kredit hak cipta <code>Created by Vicky Koroh</code>.</li>
    </ul>
</div>

<div id="download-cbt-offline" style="background:linear-gradient(135deg,#0f2b48 0%,#1e3a8a 100%);color:#f8fafc;border-radius:18px;padding:24px 26px;margin:28px 0;border-left:6px solid #f59e0b;box-shadow:0 14px 32px rgba(15,23,42,0.16);">
    <div style="font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#fbbf24;margin-bottom:6px;">Pusat Unduhan Resmi &bull; Created by Vicky Koroh</div>
    <h3 style="margin:0 0 10px 0;color:#ffffff;font-size:1.28rem;">Unduh Paket CBT Offline Portabel &amp; Buku Panduan PDF</h3>
    <p style="margin:0 0 16px 0;color:#e2e8f0;font-size:0.95rem;line-height:1.6;">
        Unduh seluruh bundel aplikasi siap pakai (sudah termasuk PHP 8.2.33, SQLite, KaTeX &amp; Chart.js lokal, serta peluncur <code>.bat</code>). Untuk keamanan distribusi arsip terkompresi, berkas ZIP dilindungi password resmi.
    </p>
    <div style="background:rgba(15,23,42,0.55);border:1px solid rgba(148,163,184,0.35);border-radius:12px;padding:12px 16px;margin-bottom:18px;font-size:0.92rem;color:#f8fafc;">
        <div><strong>Nama File:</strong> <code>CBT_SHARE_OFFLINE.zip</code> &bull; <strong>Ukuran:</strong> 71,7 MB &bull; <strong>Format:</strong> ZIP Terenkripsi</div>
        <div style="margin-top:6px;"><strong>Password Ekstrak ZIP:</strong> <code style="background:#fef3c7;color:#92400e;font-weight:800;padding:3px 10px;border-radius:6px;font-size:1rem;">vickykoroh</code></div>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
        <a href="https://drive.google.com/uc?export=download&id=1T2__2er8SYW_FedGOmM_aJSZcdTXEzFq" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:8px;background:#10b981;color:#ffffff;font-weight:800;font-size:0.95rem;padding:12px 20px;border-radius:12px;text-decoration:none;box-shadow:0 6px 16px rgba(16,185,129,0.35);">
            &#11015;&#65039; Download CBT_SHARE_OFFLINE.zip (71,7 MB)
        </a>
        <a href="/downloads/PANDUAN_CBT_OFFLINE_VICKY_KOROH.pdf" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:8px;background:#0ea5e9;color:#ffffff;font-weight:700;font-size:0.92rem;padding:12px 18px;border-radius:12px;text-decoration:none;">
            &#128196; Download Panduan PDF Resmi (303 KB)
        </a>
        <a href="https://drive.google.com/file/d/1T2__2er8SYW_FedGOmM_aJSZcdTXEzFq/view?usp=sharing" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.12);color:#f8fafc;border:1px solid rgba(255,255,255,0.3);font-weight:600;font-size:0.88rem;padding:11px 16px;border-radius:12px;text-decoration:none;">
            Lihat Halaman Google Drive &rarr;
        </a>
    </div>
    <p style="margin:12px 0 0 0;font-size:0.8rem;color:#cbd5e1;">
        Catatan: Karena ukuran file di atas 25 MB, Google Drive akan menampilkan halaman konfirmasi keamanan terlebih dahulu — klik tombol <strong>Download anyway / Tetap download</strong> untuk memulai pengunduhan.
    </p>
</div>

<h2>1. Struktur Isi Paket &amp; Arsitektur Kerja 100% Offline</h2>
<p>Ketika Anda mengunduh berkas distribusi <code>CBT_SHARE_OFFLINE.zip</code> dan mengekstraknya menggunakan password <code>vickykoroh</code> (misalnya ke <code>D:\CBT_SHARE_OFFLINE\</code>), seluruh sistem sudah tertata rapi agar siapa pun dapat langsung menjalankannya tanpa pengetahuan konfigurasi server yang rumit.</p>

<figure style="margin:28px 0;">
    <img src="/images/articles/diagram-arsitektur-cbt-offline-share.jpg" alt="Diagram arsitektur penggunaan Aplikasi CBT Offline Portabel dari ekstrak ZIP, klik MULAI_CBT.bat, impor soal KaTeX lokal, ujian via Wi-Fi LAN, hingga cetak dokumen A4" style="width:100%;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,0.08);">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 1:</strong> Alur kerja lengkap paket CBT Offline Portabel mulai dari peluncuran 1-klik hingga rekapitulasi nilai dan pencetakan dokumen ujian.
    </figcaption>
</figure>

<p>Berikut susunan file dan folder utama di dalam paket distribusi:</p>
<ul>
    <li><strong><code>MULAI_CBT.bat</code>:</strong> Skrip peluncur utama Windows. Otomatis memastikan berkas <code>.env</code> dan database SQLite siap, membuka akses firewall Windows port <code>8000</code>, membaca IP jaringan lokal komputer server, menjalankan web server portabel PHP 8.2, lalu membuka browser ke <code>http://localhost:8000/</code>.</li>
    <li><strong><code>MONITOR_PENJAGA_CBT.bat</code>:</strong> Skrip pemantau (<em>watchdog</em>) terpisah yang menjalankan perintah <code>php artisan cbt:monitor --check-http --heal</code> setiap 15 detik. Jika server web sempat tertutup atau port <code>8000</code> berhenti merespons, penjaga ini otomatis menyalakan ulang server dan memantau kesehatan file SQLite serta log error.</li>
    <li><strong><code>PANDUAN_CBT_OFFLINE_VICKY_KOROH.pdf</code>:</strong> Buku panduan resmi 3 halaman berhak cipta <em>Created by Vicky Koroh</em> untuk dibaca cepat oleh operator dan proktor sebelum hari-H ujian.</li>
    <li><strong><code>BACA_DULU_AKSES_DEMO.txt</code>:</strong> Lembar contekan ringkas berisi akun login demo dan token ujian contoh.</li>
    <li><strong>Folder <code>php\</code> dan <code>app\</code>:</strong> Berisi runtime PHP 8.2.33 portabel (dengan <code>extension_dir = "ext"</code> agar berjalan di folder mana pun tanpa hardcode path Windows pengguna asal) beserta inti aplikasi Laravel CBT dan database <code>database\database.sqlite</code> yang sudah terisi paket soal simulasi.</li>
</ul>

<blockquote>"Tujuan utama edisi portabel ini adalah membuat siapa pun—termasuk guru atau proktor di sekolah yang belum terbiasa mengelola server web—bisa langsung membuka laboratorium CBT yang andal hanya dengan mengekstrak satu folder dan melakukan satu klik ganda." — Vicky Koroh</blockquote>

<h2>2. Cara Menjalankan Server &amp; Menghubungkan Perangkat Siswa di Lab (LAN / Wi-Fi)</h2>

<h3>Langkah 1 — Ekstrak &amp; Jalankan Server Utama</h3>
<ol>
    <li>Ekstrak seluruh isi file <code>CBT_SHARE_OFFLINE.zip</code> menggunakan password <strong><code>vickykoroh</code></strong> ke lokasi yang mudah diingat pada komputer server, contohnya <code>D:\CBT_SHARE_OFFLINE\</code>. Pastikan folder <code>php\</code> dan <code>app\</code> berada di satu direktori yang sama.</li>
    <li>Klik ganda berkas <strong><code>MULAI_CBT.bat</code></strong>.</li>
    <li>Dalam 2 detik, jendela terminal berwarna biru-hitam akan menampilkan alamat akses lokal (<code>http://localhost:8000/</code>), alamat IP LAN server, serta daftar akun demo, lalu membuka halaman login aplikasi di browser secara otomatis.</li>
    <li><strong>Penting:</strong> Biarkan jendela <code>MULAI_CBT.bat</code> tetap terbuka selama sesi ujian berlangsung. Jika ingin mematikan server setelah ujian selesai, klik jendela tersebut lalu tekan <code>Ctrl + C</code>.</li>
    <li><em>(Opsional tapi dianjurkan saat ujian resmi)</em> Jalankan <strong><code>MONITOR_PENJAGA_CBT.bat</code></strong> di jendela kedua agar kesehatan database SQLite dan ketersediaan port <code>8000</code> terus terpantau otomatis.</li>
</ol>

<h3>Langkah 2 — Akses dari Komputer Klien atau Smartphone Siswa (Tanpa Kuota Internet)</h3>
<ol>
    <li>Pastikan PC Server dan seluruh komputer lab atau smartphone siswa terhubung ke <strong>jaringan lokal (switch LAN atau router Wi-Fi) yang sama</strong>.</li>
    <li>Perhatikan baris <strong>Akses Browser untuk Komputer/HP Siswa</strong> pada jendela hitam <code>MULAI_CBT.bat</code>, misalnya tertera <code>http://192.168.1.10:8000/</code>.</li>
    <li>Minta peserta didik mengetikkan alamat IP tersebut pada browser Chrome atau Edge di perangkat masing-masing.</li>
</ol>

<div style="background:#fffbeb;border:1px solid #fde68a;border-left:4px solid #d97706;border-radius:16px;padding:18px 22px;margin:22px 0;">
    <h3 style="margin-top:0;color:#92400e;">Catatan Kapasitas untuk Ruang Ujian Besar (&ge; 40 Peserta Serentak)</h3>
    <p style="margin-bottom:0;">Server bawaan PHP melalui <code>MULAI_CBT.bat</code> sangat praktis dan responsif untuk uji coba, demo, atau ruang ujian berkapasitas <strong>10 hingga 35 siswa</strong> pada satu server. Untuk pelaksanaan ujian massal serentak dengan <strong>40 peserta atau lebih</strong> pada satu PC Windows, arahkan konfigurasi <code>DocumentRoot</code> Apache (seperti XAMPP atau Laragon) ke folder <code>app\public\</code> agar antrean koneksi HTTP diproses paralel secara penuh.</p>
</div>

<h2>3. Daftar Akun Login Demo &amp; Hak Akses Sistem (Tanpa Super Admin)</h2>
<p>Paket distribusi ini telah disterilkan sepenuhnya dari data asli siswa, NIP guru, maupun dokumen sekolah mana pun. Sebagai gantinya, sistem dilengkapi <strong>data dummy simulasi</strong> dan menyederhanakan label hak akses tertinggi menjadi cukup <strong>Admin</strong> saja (tanpa istilah <em>Super Admin</em> dan rute reset sistem berisiko <code>/system-migrate</code> telah dinonaktifkan).</p>

<figure style="margin:28px 0;">
    <img src="/images/articles/diagram-peran-paten-cbt-offline.jpg" alt="Matriks pembagian peran Admin, Proktor, Guru, dan 12 Siswa Dummy beserta mekanisme Anti-Tamper VerifyPatentLicenseGuard HTTP 403" style="width:100%;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 10px 25px rgba(15,23,42,0.08);">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 2:</strong> Pembagian hak akses empat kelompok pengguna beserta lapisan pengaman integritas tata letak dan hak cipta pembuat.
    </figcaption>
</figure>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;border:1px solid #cbd5e1;border-radius:12px;overflow:hidden;">
        <thead>
            <tr style="background:#eff6ff;color:#1e3a8a;text-align:left;">
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Peran (Role)</th>
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Username</th>
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Password</th>
                <th style="padding:12px 14px;border-bottom:2px solid #bfdbfe;">Fungsi &amp; Cakupan Hak Akses</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Admin</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>admin</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>admin</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Akses kendali penuh: ubah profil &amp; logo sekolah, TTD kepala sekolah, kelola user/guru/kelas/mapel/siswa, jadwal, cetak dokumen, dan backup/restore SQL maupun JSON.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Proktor</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>proktor</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>proktor</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Kelola jadwal &amp; token aktif, pantau status pengerjaan peserta real-time, buka kunci login siswa (reset perangkat), tambah waktu, paksa selesai, isi berita acara &amp; daftar hadir.</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Guru</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>guru</code> / <code>guru2</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><code>guru123</code></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Membuat atau mengimpor Bank Soal (Word/Excel/manual), pratinjau tampilan soal, mengoreksi soal isian/uraian, dan mengunduh rekap nilai serta analisis butir soal.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;"><strong>Siswa Demo (12 Akun)</strong></td>
                <td style="padding:12px 14px;"><code>0000000001</code> s.d <code>0000000012</code></td>
                <td style="padding:12px 14px;"><code>123456</code></td>
                <td style="padding:12px 14px;">Portal ujian siswa lintas 3 kelas dummy (<code>X RPL 1</code>, <code>XI TKJ 1</code>, <code>XII TITL 1</code>). Tersedia dua token uji coba aktif: <code>SMK01</code> (25 soal standar) dan <code>VXSIM</code> (10 soal bergambar &amp; rumus matematika KaTeX).</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>4. Panduan Lengkap Pengoperasian Sekolah (6 Langkah Siap Ujian)</h2>
<p>Setelah memastikan uji coba demo berjalan lancar, sekolah atau rekan guru yang menerima paket ini dapat langsung menyesuaikannya dengan data sekolah masing-masing melalui alur enam langkah berikut:</p>

<h3>Langkah 1 — Sesuaikan Identitas Sekolah, Logo &amp; TTD Kepala Sekolah</h3>
<p>Login menggunakan akun <strong><code>admin</code></strong>, lalu buka menu <strong>Data Sekolah &amp; TTD Kepsek</strong>. Secara default sistem menampilkan nama sekolah <em>SMK NEGERI 1 Vicky Koroh</em>, Kepala Sekolah <em>Vicky Koroh</em>, serta logo emblem default <code>VK</code>. Anda bebas mengganti Nama Sekolah, NPSN, alamat lengkap, Provinsi/Kabupaten/Kecamatan, nama &amp; NIP Kepala Sekolah, serta mengunggah gambar Logo Instansi/Pemprov, Logo Sekolah, dan berkas PNG Tanda Tangan Kepala Sekolah. Seluruh KOP surat pada Kartu Peserta, Daftar Hadir, dan Berita Acara ukuran A4 akan otomatis berubah mengikuti identitas sekolah Anda.</p>

<h3>Langkah 2 — Kelola Data Kelas, Guru &amp; Impor Siswa + Foto Massal</h3>
<p>Masuk ke menu <strong>Data Kelas</strong>, <strong>Guru &amp; Pengguna Sistem</strong>, dan <strong>Data Siswa</strong>. Untuk efisiensi ratusan peserta, unduh templat Excel <code>.xlsx</code> yang sudah disediakan langsung dari dalam aplikasi, isikan data peserta, lalu unggah kembali sekaligus. Bila ingin mencetak Kartu Peserta lengkap dengan pasfoto resmi, kompres semua foto siswa ke dalam satu file <code>.zip</code> dengan nama tiap foto sesuai NISN (contoh: <code>0000000001.jpg</code>) lalu unggah melalui fitur <strong>Upload Foto Massal ZIP</strong>.</p>

<h3>Langkah 3 — Susun Bank Soal dengan Rumus KaTeX &amp; Gambar Offline</h3>
<p>Buka menu <strong>Bank Soal</strong> dan pilih jenis paket soal (Preset Standar 25 Soal, Preset 40 Soal, atau Kustom). Anda dapat memilih salah satu dari tiga cara penginputan:</p>
<ul>
    <li><strong>Editor Manual di Browser:</strong> Mendukung penyisipan gambar langsung maupun pratinjau instan.</li>
    <li><strong>Impor Excel (<code>.xlsx</code>):</strong> Termasuk gambar/diagram yang disematkan sebagai objek gambar Excel (<em>drawing</em>) akan otomatis diekstrak ke penyimpanan lokal.</li>
    <li><strong>Impor Microsoft Word (<code>.docx</code>):</strong> Sangat memudahkan guru Matematika, Fisika, Kimia, maupun Teknik Kejuruan karena gambar diagram dan rumus yang ditulis menggunakan sintaks KaTeX seperti <code>$\frac{a}{b}$</code> atau <code>$x^2 + y^2 = r^2$</code> akan dirender <strong>100% secara offline</strong> di layar siswa tanpa membutuhkan server internet sama sekali.</li>
</ul>
<p>Selalu gunakan tombol <strong>Pratinjau Soal</strong> sebelum ujian dimulai untuk memastikan seluruh rumus dan gambar tampil presisi, serta cek bahwa kunci jawaban dan rubrik uraian sudah akurat.</p>

<h3>Langkah 4 — Atur Sesi Lab, Jadwal &amp; Kunci Login Tunggal</h3>
<p>Buka menu <strong>Pengaturan Sesi &amp; Lab</strong> (tersedia tombol pembagian otomatis 50:50 antar laboratorium), lalu atur jadwal aktif pada menu <strong>Jadwal &amp; Token Ujian</strong>. Atur rentang tanggal dan jam pelaksanaan serta durasi pengerjaan.</p>
<p>Demi mencegah praktik perjokian atau pembukaan dua perangkat sekaligus, biarkan opsi <strong>Izinkan Login Ganda</strong> dalam keadaan <strong>mati (tidak dicentang)</strong>. Dengan mode kunci sesi tunggal ini, satu akun siswa hanya dapat aktif pada satu browser/perangkat. Jika ponsel siswa mati atau browser tertutup tidak sengaja saat ujian berlangsung, Proktor dapat me-reset kunci perangkat peserta tersebut dari menu <strong>Monitor Peserta</strong> dalam sekali klik tanpa menghilangkan jawaban yang sudah tersimpan.</p>

<h3>Langkah 5 — Koreksi Uraian, Nilai Sementara &amp; Ekspor Laporan Resmi</h3>
<p>Soal bertipe <strong>Pilihan Ganda (PG)</strong> dan <strong>Benar/Salah (BS)</strong> langsung dikoreksi dan dihitung nilainya seketika saat peserta menekan tombol selesai (atau saat waktu server habis otomatis). Apabila di dalam paket soal terdapat butir bertipe <strong>Isian Singkat atau Uraian</strong>, sistem menandai skor awal dengan label <strong>Nilai Sementara</strong> agar siswa dan wali kelas tidak salah membaca nilai akhir. Setelah guru menginput skor butir uraian pada menu <strong>Rekap Nilai &rarr; Koreksi Jawaban</strong>, sistem otomatis mengkalkulasi ulang nilai akhir yang sah.</p>
<p>Admin dan Guru kemudian dapat mengunduh <strong>Laporan Nilai Multi-Sheet (.xlsx)</strong>, <strong>Analisis Butir Soal &amp; Tingkat Kesukaran</strong>, serta mencetak <strong>Berita Acara</strong> dan <strong>Daftar Hadir format A4</strong> secara presisi langsung ke printer atau PDF.</p>

<h3>Langkah 6 — Pencadangan Rutin Database SQL &amp; JSON Bank Soal</h3>
<p>Sebelum menutup rangkaian ujian atau sebelum menguji perubahan besar, kunjungi menu <strong>Backup &amp; Restore DB</strong>. Unduh cadangan utuh database (<code>.sql</code>) maupun arsip portabel paket soal per mata pelajaran berformat <code>.json</code> agar kumpulan soal berharga sekolah Anda dapat dipulihkan kembali atau dipindahkan antar-server kapan saja dengan aman.</p>

<h2>5. Arsitektur Perlindungan Hak Cipta (Anti-Tamper Patent Guard)</h2>
<p>Salah satu kekhususan utama paket <em>CBT Share</em> ini adalah keseimbangan antara kebebasan kustomisasi bagi sekolah pengguna dengan perlindungan hak paten bagi pembuat aplikasi. Sekolah dapat mengubah nama lembaga, NPSN, kop dokumen, logo, TTD kepala sekolah, data peserta, dan bank soal secara bebas dari panel Admin. Namun, kredit hak cipta pembuat <strong>&ldquo;Created by Vicky Koroh&rdquo;</strong> dikunci secara permanen di lima halaman antarmuka inti (Login, Admin Layout, Portal Siswa, Konfirmasi Ujian, dan Layar Ujian).</p>

<p>Pada lapisan middleware Laravel, sistem mengeksekusi kelas <code>App\Http\Middleware\VerifyPatentLicenseGuard</code> yang memeriksa integritas berkas melalui manifest kriptografi SHA-256 pada <code>App\Support\PatentGuard</code> sebelum setiap permintaan halaman diproses. Apabila ada pihak yang menyunting berkas template Blade secara manual untuk menghapus atau memalsukan nama pencipta, aplikasi segera menghentikan akses dengan respons <strong>HTTP 403 Forbidden</strong> disertai layar pemberitahuan pelanggaran hak cipta hingga berkas asli dikembalikan.</p>

<h2>6. Troubleshooting Kendala Umum di Lapangan</h2>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;border:1px solid #cbd5e1;border-radius:12px;overflow:hidden;">
        <thead>
            <tr style="background:#fef2f2;color:#991b1b;text-align:left;">
                <th style="padding:12px 14px;border-bottom:2px solid #fecaca;">Gejala / Masalah</th>
                <th style="padding:12px 14px;border-bottom:2px solid #fecaca;">Penyebab Utama</th>
                <th style="padding:12px 14px;border-bottom:2px solid #fecaca;">Solusi Praktis</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Siswa di HP/komputer lain gagal membuka IP server port <code>8000</code></strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Windows Firewall memblokir koneksi masuk pada port <code>8000</code>, atau perangkat berbeda subnet Wi-Fi.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Klik kanan <code>MULAI_CBT.bat</code> &rarr; pilih <strong>Run as administrator</strong> satu kali agar aturan firewall otomatis ditambahkan, dan pastikan profil jaringan Windows diset ke <em>Private Network</em>.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Pesan error "Akun sedang digunakan di perangkat lain" saat login siswa</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Proteksi login tunggal aktif; siswa sebelumnya menutup paksa browser atau berpindah HP.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Masuk ke akun <strong>Proktor</strong> atau <strong>Admin</strong> &rarr; buka <strong>Monitor &amp; Reset Peserta</strong> &rarr; klik tombol <strong>Reset Login</strong> pada nama siswa terkait.</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Ekstensi PHP (SQLite/GD/Zip) error saat folder dipindah ke flashdisk/PC baru</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Menjalankan <code>php.exe</code> langsung tanpa parameter <code>-c php\php.ini</code> dan path <code>extension_dir</code> relatif.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Selalu jalankan aplikasi lewat <code>MULAI_CBT.bat</code> karena skrip tersebut sudah menyuntikkan path <code>php.ini</code> dan folder <code>php\ext</code> secara dinamis.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;"><strong>Rumus matematika KaTeX masih terlihat kode mentah saat pratinjau soal</strong></td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Penulisan pembatas dolar tidak berpasangan atau memakai spasi tepat setelah tanda <code>$</code> pembuka.</td>
                <td style="padding:12px 14px;border-bottom:1px solid #e2e8f0;">Pastikan rumus ditulis rapat dengan pemisah <code>$...$</code> (contoh: <code>$\sqrt{16} + \frac{1}{2}$</code>) dan cek di menu <strong>Pratinjau Soal</strong> sebelum jadwal diaktifkan.</td>
            </tr>
            <tr>
                <td style="padding:12px 14px;"><strong>Muncul layar merah HTTP 403 "Pelanggaran Hak Cipta"</strong></td>
                <td style="padding:12px 14px;">Berkas tata letak inti yang memuat footer <em>Created by Vicky Koroh</em> diubah tanpa izin atau rusak saat pengeditan.</td>
                <td style="padding:12px 14px;">Kembalikan file view asli dari paket distribusi ZIP agar hash integritas kembali cocok dengan <code>PatentGuard</code>.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>7. Pertanyaan yang Sering Diajukan (FAQ)</h2>

<h3>Apa password untuk mengekstrak berkas CBT_SHARE_OFFLINE.zip?</h3>
<p>Masukkan password resmi berikut saat mengekstrak arsip <code>CBT_SHARE_OFFLINE.zip</code>: <code>vickykoroh</code> (huruf kecil semua tanpa spasi). Anda dapat mengekstraknya memakai fitur ekstrak bawaan Windows 11, WinRAR, maupun 7-Zip, lalu ikuti langkah di <a href="#download-cbt-offline">kotak unduhan di atas</a> atau unduh <a href="/downloads/PANDUAN_CBT_OFFLINE_VICKY_KOROH.pdf" target="_blank" rel="noopener noreferrer">Panduan PDF Lengkap</a>.</p>

<h3>Apakah komputer penerima paket CBT Share ini harus menginstal XAMPP, Laravel, atau Composer dulu?</h3>
<p><strong>Tidak sama sekali.</strong> Di dalam paket sudah disertakan mesin runtime <code>PHP 8.2.33</code> lengkap bersama dependensi folder <code>vendor/</code> dan database SQLite siap jalan. Pengguna cukup memiliki sistem operasi Windows 10 atau Windows 11, mengekstrak arsip ZIP, lalu mengklik ganda <code>MULAI_CBT.bat</code>.</p>

<h3>Apakah semua fitur rumus matematika, diagram, dan grafik nilai tetap jalan bila Wi-Fi lab diputus total dari internet?</h3>
<p><strong>Ya, tetap berfungsi 100%.</strong> Seluruh stylesheet, font KaTeX, serta pustaka grafik Chart.js telah disimpan secara lokal di dalam direktori publik aplikasi sehingga tidak pernah memanggil CDN eksternal selama ujian maupun saat membuka dashboard analisis butir soal.</p>

<h3>Jika sekolah lain mengganti nama sekolah, logo, dan nama Kepala Sekolah lewat menu Admin, apakah itu melanggar hak cipta?</h3>
<p><strong>Tidak.</strong> Fitur ubah nama sekolah, NPSN, kop surat, logo lembaga, dan tanda tangan kepala sekolah di menu <em>Data Sekolah &amp; TTD Kepsek</em> memang disediakan resmi untuk disesuaikan oleh sekolah penerima. Yang dilindungi dan dikunci oleh sistem paten adalah penghapusan atau pemalsuan kredit pembuat aplikasi (<em>Created by Vicky Koroh</em>) pada kode sumber dan footer antarmuka.</p>

<h3>Dari mana siswa dan pengajar bisa belajar pengembangan web &amp; teknologi AI di balik aplikasi CBT seperti ini?</h3>
<p>Aplikasi CBT portabel ini dibangun menggunakan ekosistem web modern berbasis PHP Laravel, SQLite, HTML5, CSS3, dan JavaScript. Bagi siswa SMK maupun guru yang ingin memperdalam cara kerja pengembangan web modern, manipulasi DOM interaktif, hingga pengamanan aplikasi web, Anda dapat mempraktikkannya langsung di <a href="https://vxai.online/playground">VxAI Live Code Playground</a> dan menelusuri modul pembelajaran di <a href="https://vxai.online/belajar">Pusat Kurikulum Coding VxAI</a>.</p>

<div style="background:#f8fafc;border:1px solid #cbd5e1;border-left:4px solid #10b981;border-radius:16px;padding:18px 22px;margin-top:24px;">
    <h4 style="margin:0 0 8px 0;color:#0f172a;">Siap Menguji Coba di Sekolah Anda?</h4>
    <p style="margin:0 0 12px 0;color:#334155;">Unduh paket lengkap <strong>CBT_SHARE_OFFLINE.zip (71,7 MB)</strong> dengan password ekstrak <code>vickykoroh</code> dan pelajari panduannya secara offline:</p>
    <div style="display:flex;flex-wrap:wrap;gap:10px;">
        <a href="https://drive.google.com/uc?export=download&id=1T2__2er8SYW_FedGOmM_aJSZcdTXEzFq" target="_blank" rel="noopener noreferrer" style="display:inline-block;background:#0f2b48;color:#ffffff;font-weight:700;padding:10px 18px;border-radius:10px;text-decoration:none;">&#11015;&#65039; Download CBT_SHARE_OFFLINE.zip</a>
        <a href="/downloads/PANDUAN_CBT_OFFLINE_VICKY_KOROH.pdf" target="_blank" rel="noopener noreferrer" style="display:inline-block;background:#0284c7;color:#ffffff;font-weight:700;padding:10px 18px;border-radius:10px;text-decoration:none;">&#128196; Unduh Panduan PDF</a>
    </div>
</div>
HTML,
                'thumbnail_url' => '/images/articles/cbt-offline-portabel-vicky-koroh-cover.jpg',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => false,
                'published_at' => '2026-12-04 14:30:00',
                'created_at' => '2026-12-04 14:30:00',
                'updated_at' => '2026-12-04 14:30:00',
            ],
        ];
    }
}

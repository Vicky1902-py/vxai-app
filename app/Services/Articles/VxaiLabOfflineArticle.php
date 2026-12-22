<?php

namespace App\Services\Articles;

class VxaiLabOfflineArticle
{
    /**
     * Artikel peluncuran & panduan lengkap VxAI Coding & AI Lab Offline:
     * Arsitektur 100% offline 1-klik (.bat), 12 modul Koding & KKA + Auto-Grader,
     * Pusat Lab Interaktif (Python 3, Blok Visual, SQL, Three.js 3D, Bias AI),
     * 4 Video Explainer 3D Remotion, alat guru/admin, keamanan RSA-2048,
     * panduan instalasi LAN lab, serta perbandingan Mode Demo vs PRO.
     */
    public static function getArticles(): array
    {
        return [
            [
                'title' => 'Mengenal VxAI Coding & AI Lab Offline: Laboratorium Praktik Koding & KKA 1-Klik Tanpa Internet (SD–SMK)',
                'slug' => 'vxai-coding-ai-lab-offline-laboratorium-praktik-kka-tanpa-internet',
                'category' => 'ai',
                'summary' => 'Ulasan lengkap dan panduan resmi VxAI Coding & AI Lab Offline karya Vicky Koroh: laboratorium praktik Koding & Kecerdasan Artifisial (KKA) 100% offline lewat 1 klik file .bat tanpa XAMPP atau internet, dilengkapi 12 modul HTML/CSS/JS/Flowchart/Etika AI + Auto-Grader, Lab Python 3, Koding Blok Visual, SQL Mini, Studio 3D WebGL, Simulasi Bias AI, 4 video 3D Remotion, Live Monitoring, Mode Ujian, Kartu QR, serta lisensi RSA-2048.',
                'content' => <<<'HTML'
<p>Penerapan pembelajaran <strong>Koding dan Kecerdasan Artifisial (KKA)</strong> di Indonesia—mulai dari jenjang SD (Kelas 5–6), SMP, SMA, hingga SMK—membuka peluang besar sekaligus menghadirkan tantangan teknis nyata di ruang laboratorium komputer sekolah. Banyak guru menghadapi kendala klasik: koneksi internet yang tidak stabil, komputer laboratorium dengan spesifikasi terbatas, proses instalasi aplikasi yang rumit (harus memasang XAMPP, MySQL, Python, atau Node.js di setiap PC siswa), hingga kekhawatiran soal keamanan data siswa dan gangguan iklan pada platform belajar gratis berbasis web.</p>

<p>Untuk menjawab tantangan tersebut secara tuntas, hadir <strong>VxAI Coding &amp; AI Lab Offline</strong>—aplikasi laboratorium praktik mandiri yang dikembangkan oleh <strong>Vicky Koroh</strong> sebagai hasil ekstraksi dan peningkatan menyeluruh dari sistem <em>Live Playground</em> di <code>vxai.online</code>. Aplikasi ini berjalan <strong>100% offline, bebas iklan, dan cukup diluncurkan lewat 1 klik file <code>.bat</code></strong> pada satu komputer server, sehingga seluruh komputer siswa maupun smartphone di jaringan Wi-Fi/LAN lab dapat langsung praktik bersama tanpa kuota internet.</p>

<figure style="margin:28px 0;">
    <img src="/images/articles/vxai-lab-offline-playground-cover.png" alt="Tampilan asli Live Code Playground VxAI Coding & AI Lab Offline dengan editor CodeMirror Dracula dan Live Preview sandbox aman" style="width:100%;border-radius:16px;border:1px solid #cbd5e1;box-shadow:0 12px 28px rgba(15,23,42,0.14);">
    <figcaption style="text-align:center;font-size:0.86rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 1:</strong> Tampilan asli antarmuka Live Code Playground di VxAI Coding &amp; AI Lab Offline—bebas iklan, berjalan lokal tanpa internet, dan dilengkapi pratinjau sandbox aman.
    </figcaption>
</figure>

<div style="background:#f8fafc;border:1px solid #cbd5e1;border-left:5px solid #0284c7;border-radius:16px;padding:20px 24px;margin:24px 0;">
    <h3 style="margin-top:0;color:#0f172a;">Ringkasan Spesifikasi Teknis VxAI Coding &amp; AI Lab Offline</h3>
    <ul style="margin-bottom:0;">
        <li><strong>Cakupan Jenjang:</strong> SD (Kelas 5–6), SMP, SMA, dan SMK (adaptif dari koding blok visual hingga web, Python, SQL, dan AI).</li>
        <li><strong>Runtime Portabel Terpadu:</strong> Menggunakan <strong>PHP 8.2.33 Portabel</strong> + basis data <strong>SQLite lokal</strong>, tanpa XAMPP, tanpa MySQL, tanpa Node.js, dan tanpa Composer.</li>
        <li><strong>Aset 100% Lokal (Zero CDN):</strong> Tailwind CSS, CodeMirror 5 (tema Dracula), Brython (Python 3), Three.js (WebGL 3D), QRCode.js, serta 4 video animasi 3D Remotion (<code>.mp4</code>) tersimpan seluruhnya di dalam paket aplikasi.</li>
        <li><strong>Peluncuran Instan:</strong> Cukup klik ganda <code>MULAI_VXAI_LAB.bat</code> (berjalan di <strong>port 8010</strong>, tidak bentrok dengan Aplikasi CBT Offline di port 8000).</li>
        <li><strong>Ukuran Paket Ringkas:</strong> File distribusi <code>VXAI_LAB_OFFLINE.zip</code> berukuran <strong>73,46 MB</strong> lengkap dengan Buku Panduan Resmi PDF.</li>
        <li><strong>Keamanan &amp; Lisensi:</strong> Bebas iklan, data siswa 100% lokal di server sekolah, serta sistem lisensi <strong>PRO Offline RSA-2048</strong> yang dapat dikunci per Machine ID komputer server.</li>
    </ul>
</div>

<div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 65%,#312e81 100%);color:#f8fafc;border-radius:18px;padding:24px 26px;margin:28px 0;border-left:6px solid #38bdf8;box-shadow:0 14px 32px rgba(15,23,42,0.18);">
    <div style="font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#7dd3fc;margin-bottom:6px;">Dokumentasi &amp; Mode Demo Resmi &bull; Created by Vicky Koroh</div>
    <h3 style="margin:0 0 10px 0;color:#ffffff;font-size:1.25rem;">Pelajari Panduan Resmi &amp; Coba Mode Demo di Lab Sekolah Anda</h3>
    <p style="margin:0 0 16px 0;color:#e2e8f0;font-size:0.95rem;line-height:1.6;">
        Unduh buku panduan resmi instalasi dan penggunaan (PDF) terlebih dahulu, atau hubungi kami melalui halaman kontak resmi untuk mendapatkan tautan uji coba <strong>Mode Demo</strong> maupun informasi aktivasi <strong>Lisensi PRO</strong> edisi Guru dan Sekolah.
    </p>
    <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
        <a href="/downloads/PANDUAN_VXAI_LAB_OFFLINE.pdf" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:8px;background:#0ea5e9;color:#ffffff;font-weight:800;font-size:0.92rem;padding:12px 20px;border-radius:12px;text-decoration:none;box-shadow:0 6px 16px rgba(14,165,233,0.35);">
            &#128196; Download Panduan Resmi PDF (150 KB)
        </a>
        <a href="/playground" style="display:inline-flex;align-items:center;gap:8px;background:#10b981;color:#ffffff;font-weight:800;font-size:0.92rem;padding:12px 20px;border-radius:12px;text-decoration:none;">
            &#9889; Coba Live Playground Web
        </a>
        <a href="/contact" style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.12);color:#f8fafc;border:1px solid rgba(255,255,255,0.3);font-weight:700;font-size:0.9rem;padding:11px 18px;border-radius:12px;text-decoration:none;">
            Hubungi Pengembang &rarr;
        </a>
    </div>
</div>

<h2>1. Mengapa Sekolah Membutuhkan Laboratorium Koding &amp; AI Offline?</h2>
<p>Ketika sekolah mulai mengadopsi mata pelajaran Informatika dan Koding &amp; Kecerdasan Artifisial (KKA), ada empat masalah lapangan yang hampir selalu muncul:</p>
<ol>
    <li><strong>Ketergantungan pada Koneksi Internet:</strong> Platform koding berbasis cloud sering gagal dimuat atau terasa lambat ketika 30 hingga 40 komputer siswa mengaksesnya bersamaan.</li>
    <li><strong>Beban Instalasi di Setiap PC:</strong> Menginstal lingkungan kerja seperti Python, editor kode, dan database lokal pada puluhan PC laboratorium memakan waktu berjam-jam dan rentan rusak ketika siswa mengubah pengaturan sistem.</li>
    <li><strong>Risiko Privasi &amp; Gangguan Iklan:</strong> Saat siswa menggunakan layanan publik gratis, data pribadi seperti nama lengkap atau NISN rawan masuk ke layanan eksternal, sementara layar belajar dipenuhi iklan yang mengganggu konsentrasi.</li>
    <li><strong>Sulitnya Penilaian Praktik Secara Cepat:</strong> Guru harus memeriksa ratusan file HTML/JS siswa satu per satu secara manual tanpa bantuan pengecekan otomatis dan rekap nilai terpadu.</li>
</ol>
<p><strong>VxAI Coding &amp; AI Lab Offline</strong> menyatukan seluruh kebutuhan belajar, simulasi visual, evaluasi otomatis, serta manajemen kelas ke dalam satu server lokal ringan yang sepenuhnya berada di bawah kendali sekolah.</p>

<h2>2. Fitur Live Code Playground &amp; 12 Modul Praktik KKA</h2>
<p>Inti dari aplikasi ini adalah <strong>Live Code Playground</strong> offline berbasis <em>CodeMirror 5 (tema Dracula)</em> yang dilengkapi penomoran baris, auto-close tag HTML dan tanda kurung, penyimpanan draf otomatis lokal (<code>localStorage</code>), tombol unduh proyek menjadi file <code>.html</code>, serta <strong>Live Preview real-time</strong> di dalam <em>iframe sandbox</em> dengan kebijakan keamanan ketat (<code>Content-Security-Policy: connect-src 'none'</code>).</p>

<p>Tersedia <strong>12 modul latihan terstruktur</strong> yang langsung siap dipakai dari pemula hingga konsep KKA modern:</p>
<ol>
    <li><strong>Struktur Web &amp; Format Teks (HTML5):</strong> Mempelajari heading, paragraf, penekanan teks, dan tautan dasar.</li>
    <li><strong>Formulir Pendaftaran Siswa (HTML5):</strong> Membangun form interaktif lengkap dengan validasi atribut <code>required</code>.</li>
    <li><strong>Tabel Data Nilai Siswa (HTML5):</strong> Menyusun tabel terstruktur dengan <code>thead</code>, <code>tbody</code>, dan badge status kelulusan.</li>
    <li><strong>Tata Letak Flexbox Modern (CSS3):</strong> Mengatur perataan kartu responsif dengan <code>flex-wrap</code> dan <code>gap</code>.</li>
    <li><strong>CSS Grid Portofolio Responsif (CSS3):</strong> Membuat grid galeri proyek modern adaptif berbagai ukuran layar.</li>
    <li><strong>Glassmorphism &amp; Animasi Hover (CSS3):</strong> Menguasai efek transisi, transformasi visual, dan <code>backdrop-filter</code>.</li>
    <li><strong>Counter &amp; Pengalih Tema Dark/Light (JavaScript):</strong> Mengelola state sederhana dan manipulasi <code>classList</code> DOM.</li>
    <li><strong>Aplikasi To-Do List Lengkap (JavaScript):</strong> Membuat, menambah, dan menghapus elemen daftar tugas secara dinamis.</li>
    <li><strong>Kalkulator Cepat &amp; Generator Motivasi (JavaScript):</strong> Latihan konversi angka, fungsi, dan <code>Math.random()</code>.</li>
    <li><strong>Simulator Asisten Chatbot AI (JavaScript):</strong> Memahami logika pencocokan kata kunci dalam antarmuka percakapan responsif.</li>
    <li><strong>Berpikir Komputasional &amp; Flowchart Kelulusan (KKA):</strong> Visualisasi alur keputusan <code>IF / ELSE IF / ELSE</code> interaktif yang langsung menyalakan cabang diagram sesuai skor yang diuji siswa.</li>
    <li><strong>Lab Prompt Engineering &amp; Audit Etika AI (KKA):</strong> Melatih siswa menyusun prompt berstruktur (<em>Role, Context, Task, Format</em>) sekaligus mendeteksi otomatis jika ada kebocoran data sensitif seperti NISN, NIK, password, atau alamat rumah.</li>
</ol>

<h3>Auto-Grader Otomatis Offline (0–100) — Tanpa Biaya API AI</h3>
<p>Setiap modul dilengkapi aturan <strong>Auto-Grader offline</strong> yang langsung memeriksa kelengkapan struktur HTML, properti CSS, dan logika JavaScript siswa dalam hitungan milidetik. Siswa langsung memperoleh <strong>skor otomatis 0–100 dan daftar ceklis kriteria</strong> (mana yang sudah tercapai dan mana yang perlu dilengkapi) tanpa memanggil API eksternal dan tanpa biaya token sama sekali. Saat tugas dikirim, siswa yang login otomatis mendapat <strong>+25 XP</strong> untuk meningkatkan Level dan posisinya pada Leaderboard kelas.</p>

<h2>3. Pusat Lab Interaktif Lengkap (<code>/lab</code>) — Dari SD hingga SMK</h2>
<p>Selain Playground HTML/CSS/JS, VxAI Coding &amp; AI Lab Offline memperluas jangkauan kurikulumnya melalui <strong>Pusat Lab Interaktif</strong> yang semuanya berjalan 100% lokal di browser:</p>

<ul>
    <li><strong>Lab Python 3 Offline (<code>/lab/python</code>):</strong> Ditenagai engine <strong>Brython lokal</strong> sehingga siswa dapat menulis dan menjalankan kode Python 3 langsung dari browser tanpa perlu menginstal Python di komputer masing-masing. Sudah dilengkapi <strong>5 preset latihan KKA</strong> (Halo Dunia, Cek Nilai KKM, Perulangan <code>for</code>, List &amp; Rata-rata, serta Filter Privasi Prompt AI).</li>
    <li><strong>Koding Blok Visual (<code>/lab/blok</code>):</strong> Dirancang ramah untuk <strong>SD Kelas 5–6 dan SMP</strong>. Siswa menyusun blok algoritma visual (<em>Maju, Belok Kiri, Belok Kanan, Loop 2x/3x</em>) untuk memandu robot melewati rintangan di papan grid menuju bintang target.</li>
    <li><strong>Lab Basis Data SQL Mini (<code>/lab/sql</code>):</strong> Sangat cocok untuk SMK RPL/PPLG dan Informatika SMA. Menggunakan <em>sandbox</em> SQLite in-memory yang <strong>terisolasi ketat (read-only)</strong>—hanya mengizinkan perintah baca seperti <code>SELECT</code>, <code>WITH</code>, <code>JOIN</code>, <code>GROUP BY</code>, dan <code>PRAGMA table_info</code>, sementara perintah perusak seperti <code>DROP</code>, <code>DELETE</code>, atau <code>UPDATE</code> otomatis diblokir sistem. Dilengkapi tabel contoh sekolah (<code>kelas</code>, <code>siswa</code>, <code>nilai</code>) dan 6 tantangan query bertahap.</li>
    <li><strong>Studio 3D Interaktif WebGL (<code>/lab/3d</code>):</strong> Dibangun dengan <strong>Three.js lokal</strong> yang memungkinkan siswa memutar kamera 3D secara bebas menggunakan mouse atau sentuhan:
        <ul>
            <li><em>CSS Box Model 3D:</em> Geser slider <code>padding</code>, <code>border</code>, dan <code>margin</code> untuk melihat langsung perubahan lapisan kotak 3D beserta potongan kode CSS-nya.</li>
            <li><em>Topologi Jaringan 3D:</em> Amati animasi paket data <code>ICMP PING</code>, <code>DNS</code>, dan <code>HTTP GET</code> mengalir dari PC Siswa &rarr; Switch &rarr; Router &rarr; Server Lab.</li>
        </ul>
    </li>
    <li><strong>Simulasi Algoritma &amp; Bias Data AI (<code>/lab/simulasi</code>):</strong>
        <ul>
            <li><em>Visualisasi Sorting:</em> Animasi langkah demi langkah algoritma <strong>Bubble Sort</strong> dan <strong>Selection Sort</strong> dengan penghitung langkah.</li>
            <li><em>Simulator AI Bias Trainer (k-NN):</em> Siswa mengklik kanvas untuk menambahkan titik data latih Kelas A dan Kelas B, mengamati batas keputusan AI secara real-time, serta mencoba preset <em>Data Bias</em> untuk memahami mengapa dataset yang tidak seimbang menghasilkan keputusan AI yang tidak adil.</li>
        </ul>
    </li>
    <li><strong>4 Video Animasi Explainer 3D Remotion (<code>.mp4</code> Offline):</strong> Tiga video explainer ringkas beresolusi 1280×720 terpasang langsung di halaman Panduan dan tombol <em>Video 3D</em> pada Playground (<em>Cara Kerja HTML/CSS/JS</em>, <em>Logika Flowchart IF/ELSE</em>, dan <em>Rumus Prompt &amp; Etika Data AI</em>), ditambah satu video tur demo 3D di halaman beranda.</li>
</ul>

<h2>4. Evaluasi Otomatis &amp; Perangkat Mengajar Siap Cetak</h2>
<ul>
    <li><strong>Bank Kuis Teori KKA (<code>/kuis</code> &amp; <code>/guru/kuis</code>):</strong> Tersedia paket kuis pilihan ganda bawaan (dasar Web serta Literasi Prompt, Algoritma &amp; Etika AI) lengkap dengan pembahasan otomatis, skor langsung, serta bonus <strong>+15 XP</strong> untuk nilai &ge; 70. Guru juga dapat menambahkan paket kuis dan soal baru dengan mudah.</li>
    <li><strong>LKPD &amp; Modul Praktik KKA Siap Cetak (<code>/lkpd</code>):</strong> Lembar Kerja Peserta Didik terstruktur lengkap dengan tujuan belajar, langkah kerja di Playground/Python/Simulasi AI, dan rubrik penilaian singkat yang siap dicetak ke PDF.</li>
    <li><strong>Sertifikat Kelulusan Dinamis (<code>/sertifikat</code>):</strong> Menampilkan nama siswa, progres modul, rata-rata nilai, nama sekolah, logo sekolah, nama Kepala Sekolah &amp; guru pengampu, serta <strong>QR Code dan ID verifikasi unik</strong> yang dihitung otomatis dari jumlah modul aktif.</li>
</ul>

<h2>5. Alat Operasional Lengkap untuk Guru &amp; Admin Sekolah</h2>
<p>VxAI Coding &amp; AI Lab Offline dirancang bukan hanya untuk siswa, melainkan juga mempermudah pekerjaan rutin guru pengampu dan admin laboratorium:</p>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;border:1px solid #cbd5e1;">
        <thead>
            <tr style="background:#0f172a;color:#ffffff;text-align:left;">
                <th style="padding:11px 14px;">Fitur Manajemen</th>
                <th style="padding:11px 14px;">Manfaat Utama di Ruang Lab</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Multi-Kelas &amp; Kode Gabung</strong></td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Setiap rombel memiliki kode unik (mis. <code>VX-LAB1</code>) dengan isolasi data ketat sehingga guru hanya melihat kelas, siswa, kartu login, ujian, dan submisi miliknya sendiri.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Import Siswa Massal (CSV)</strong></td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Tambah puluhan hingga ratusan akun siswa sekaligus langsung ke kelas tujuan dalam hitungan detik. Login fleksibel menggunakan Email atau NISN.</td>
            </tr>
            <tr>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Live Monitoring Ruang Lab</strong></td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Pantau siswa yang sedang online atau mengerjakan ujian, modul aktif, skor Auto-Grader sementara, serta IP perangkat dengan pembaruan otomatis tiap 5 detik.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Mode Ujian Praktik Terjadwal</strong></td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Buat sesi ujian dengan kode akses khusus, timer hitung mundur, kunci copy/paste/klik kanan, serta penghitung peringatan pindah tab (<code>visibilitychange</code>) yang langsung masuk ke Live Monitor guru.</td>
            </tr>
            <tr>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Cetak Kartu Login Siswa (QR)</strong></td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Hasilkan kartu akun siap gunting lengkap dengan QR Code alamat server LAN lab, nama, kelas, dan identitas login siswa.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Export Nilai ke Excel (.xlsx)</strong></td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Unduh rekap nilai per kelas (skor Auto-Grader, nilai guru, nilai akhir, dan catatan umpan balik) rapi siap disalin ke e-Rapor.</td>
            </tr>
            <tr>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>White-Label Logo Sekolah</strong></td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Unggah logo sekolah dan atur nama sekolah, subjudul sertifikat, Kepala Sekolah, serta guru pengampu langsung dari menu Pengaturan Admin.</td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:10px 14px;"><strong>Backup &amp; Restore DB 1-Klik</strong></td>
                <td style="padding:10px 14px;">Unduh cadangan database SQLite kapan saja atau pulihkan data lama secara aman dengan backup otomatis sebelum proses restore.</td>
            </tr>
        </tbody>
    </table>
</div>

<h2>6. Cara Menjalankan di Lab Sekolah (Cukup 3 Langkah)</h2>
<ol>
    <li><strong>Ekstrak Paket ZIP:</strong> Ekstrak berkas <code>VXAI_LAB_OFFLINE.zip</code> ke drive lokal di komputer server (disarankan <code>D:\VXAI_LAB_OFFLINE\</code>).</li>
    <li><strong>Klik Ganda <code>MULAI_VXAI_LAB.bat</code>:</strong> Pada penggunaan pertama, sistem otomatis menyiapkan file konfigurasi <code>.env</code>, kunci aplikasi unik (<code>APP_KEY</code>), database SQLite berisi data demo, membuka aturan firewall Windows port <strong>8010</strong>, mendeteksi IP LAN server, dan membuka browser secara otomatis setelah server siap.</li>
    <li><strong>Hubungkan Komputer Siswa / HP:</strong> Pastikan seluruh perangkat berada pada jaringan Wi-Fi atau switch LAN yang sama, lalu buka alamat IP yang tertera di jendela server (contoh: <code>http://192.168.1.10:8010/</code>). Gunakan <code>MONITOR_VXAI_LAB.bat</code> jika menginginkan pemantau otomatis (watchdog auto-restart) selama praktik berlangsung, serta <code>STOP_VXAI_LAB.bat</code> untuk mematikan server.</li>
</ol>

<div style="background:#fffbeb;border:1px solid #fde68a;border-left:4px solid #d97706;border-radius:16px;padding:18px 22px;margin:22px 0;">
    <h3 style="margin-top:0;color:#92400e;">Tips Keamanan &amp; Kapasitas Laboratorium Besar</h3>
    <ul style="margin-bottom:0;">
        <li><strong>Ganti Password Default:</strong> Dashboard Admin secara otomatis menampilkan peringatan jika akun <code>admin@vxai.local</code> masih menggunakan password demo bawaan (<code>admin123</code>). Segera ganti password Admin dan Guru sebelum dipakai bersama siswa.</li>
        <li><strong>Kapasitas Lab &ge; 30 PC Serentak:</strong> Peluncur <code>.bat</code> bawaan sangat ringan dan praktis untuk 1–20 siswa bersamaan. Untuk ruang ujian atau kelas besar 30–40 komputer serentak, arahkan web server Apache (Laragon/XAMPP) ke folder <code>app\public\</code> agar pemuatan aset statis lokal (termasuk cache <code>public/.htaccess</code>) berjalan paralel penuh.</li>
    </ul>
</div>

<h2>7. Mode Demo vs Lisensi PRO Offline (Kriptografi RSA-2048)</h2>
<p>Aplikasi ini tersedia dalam dua mode penggunaan dengan perlindungan tanda tangan kriptografi asimetris <strong>RSA-2048</strong>: aplikasi di sisi sekolah hanya menyimpan <em>public key</em> untuk memverifikasi keaslian token secara offline, sehingga tidak memerlukan koneksi internet maupun server lisensi eksternal.</p>

<div style="overflow-x:auto;margin:20px 0;">
    <table style="width:100%;border-collapse:collapse;font-size:0.9rem;border:1px solid #cbd5e1;">
        <thead>
            <tr style="background:#eff6ff;color:#1e3a8a;text-align:left;">
                <th style="padding:11px 14px;border-bottom:2px solid #bfdbfe;">Aspek</th>
                <th style="padding:11px 14px;border-bottom:2px solid #bfdbfe;">Mode Demo (Uji Coba)</th>
                <th style="padding:11px 14px;border-bottom:2px solid #bfdbfe;">Lisensi PRO (Guru / Sekolah)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Jumlah Kelas &amp; Siswa</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Maks. 1 kelas / 15 siswa</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Tanpa batas</strong></td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Modul Live Playground</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">5 modul pertama (#1–#5)</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Semua 12 modul + tambah modul kustom</strong></td>
            </tr>
            <tr>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Export Rekap Nilai</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Format <code>.csv</code></td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Excel <code>.xlsx</code> rapi siap e-Rapor</strong></td>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Sertifikat &amp; Kartu Login QR</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;">Watermark "MODE DEMO"</td>
                <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;"><strong>Bersih + Logo &amp; Nama Sekolah sendiri</strong></td>
            </tr>
            <tr>
                <td style="padding:10px 14px;">Penguncian Perangkat</td>
                <td style="padding:10px 14px;">—</td>
                <td style="padding:10px 14px;">Mendukung penguncian <strong>Machine ID</strong> server (<code>VXID-...</code>)</td>
            </tr>
        </tbody>
    </table>
</div>

<blockquote>"Teknologi pembelajaran yang baik bukan yang paling mahal atau bergantung pada internet kencang, melainkan yang benar-benar bisa langsung dinyalakan guru di ruang lab hari ini dan melindungi data siswanya." — Vicky Koroh</blockquote>

<h2>8. Cara Mendapatkan Mode Demo &amp; Informasi Aktivasi</h2>
<p>Jika sekolah, yayasan, atau rekan guru ingin mencoba <strong>VxAI Coding &amp; AI Lab Offline</strong> secara langsung di laboratorium komputer:</p>
<ul>
    <li>Unduh <a href="/downloads/PANDUAN_VXAI_LAB_OFFLINE.pdf" target="_blank" rel="noopener noreferrer"><strong>Panduan Resmi PDF (150 KB)</strong></a> untuk mempelajari spesifikasi dan kebutuhan perangkat secara lengkap.</li>
    <li>Coba versi web interaktifnya di halaman <a href="/playground"><strong>Live Playground vxai.online</strong></a>.</li>
    <li>Kunjungi halaman <a href="/contact"><strong>Kontak Resmi VxAI</strong></a> untuk meminta paket <strong>Mode Demo</strong> atau informasi aktivasi Lisensi PRO bagi guru maupun satuan pendidikan Anda.</li>
</ul>
HTML,
                'thumbnail_url' => '/images/articles/vxai-lab-offline-playground-cover.png',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => '2026-12-22 15:00:00',
                'created_at' => '2026-12-22 15:00:00',
                'updated_at' => '2026-12-22 15:00:00',
            ],
        ];
    }
}

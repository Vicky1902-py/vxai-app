<?php

namespace App\Services\Articles;

class ViralTechArticles
{
    /**
     * Dua artikel teknis berpotensi tinggi untuk dibagikan (shareable & evergreen),
     * ditulis dengan gaya praktis manusia, bebas klise AI, dan sepenuhnya aman AdSense.
     */
    public static function getArticles(): array
    {
        return [
            [
                'title' => 'Vibe Coding vs Engineering Sungguhan: 7 Kesalahan Fatal Saat Membuat Aplikasi dengan AI & Cara Memperbaikinya',
                'slug' => 'vibe-coding-vs-engineering-kesalahan-fatal-aplikasi-ai',
                'category' => 'ai',
                'summary' => 'Membuat aplikasi web dengan AI memang cepat, tetapi tanpa audit dasar bisa memicu kebocoran API key, celah SQL injection, dan form rawan spam. Pelajari 7 kesalahan paling sering terjadi lengkap dengan contoh perbaikan kodenya.',
                'content' => <<<'HTML'
<p>Belakangan ini istilah <strong>vibe coding</strong> ramai dibahas di komunitas developer: seseorang cukup menuliskan prompt panjang ke asisten AI, menyalin hasilnya, melihat tampilannya jalan di layar laptop, lalu langsung menganggap aplikasinya selesai dan siap dipakai orang banyak. Untuk prototipe cepat atau eksperimen akhir pekan, pendekatan ini memang menyenangkan.</p>

<p>Masalahnya mulai muncul ketika aplikasi hasil "ikut feeling bersama AI" itu benar-benar diunggah ke hosting publik dan dipakai pengguna nyata. Dalam beberapa hari, formulir kontak tiba-tiba dipenuhi spam bot luar negeri, halaman berantakan saat dibuka di ponsel layar kecil, atau lebih parah lagi, kunci API berbayar habis disedot orang lain karena bocor di kode browser.</p>

<figure>
    <img src="/images/articles/diagram-vibe-coding-checklist.jpg" alt="Perbandingan alur kerja Vibe Coding tanpa audit dengan alur Engineering berbantuan AI yang melalui tahap spesifikasi, review kode, pengujian keamanan, dan deploy">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:-12px;margin-bottom:24px;">AI mempercepat penulisan baris kode, tetapi tahap review, keamanan, dan pengujian tetap menjadi tanggung jawab pengembang.</figcaption>
</figure>

<h2>Mengapa Vibe Coding Terasa Berhasil di Awal, Lalu Runtuh di Produksi?</h2>
<p>Asisten AI sangat mahir menghasilkan kode yang <em>terlihat meyakinkan</em> dan langsung berjalan pada skenario paling mulus (<em>happy path</em>). Namun AI tidak tahu konteks server Anda, tidak otomatis memahami siapa saja yang boleh mengakses sebuah URL, dan sering memilih cara terpendek agar contoh kodenya cepat jalan.</p>

<p>Perbedaan utamanya sederhana: pada <em>vibe coding</em>, ukuran selesai adalah <strong>"di laptop saya kelihatannya jalan"</strong>. Pada engineering yang sehat, ukuran selesai adalah <strong>"aman ketika diberi input aneh, tetap rapi di HP, dan mudah diperbaiki bulan depan"</strong>.</p>

<h2>7 Kesalahan Fatal yang Paling Sering Muncul</h2>

<h3>1. Menaruh API Key Rahasia di File JavaScript Browser</h3>
<p>Ini kesalahan nomor satu pada aplikasi web buatan cepat dengan AI. Ketika Anda meminta AI membuat fitur chatbot atau penerjemah, AI sering menuliskan pemanggilan <code>fetch()</code> langsung dari JavaScript frontend lengkap dengan kunci API di dalam kode. Begitu situs online, siapa pun cukup menekan <code>F12</code> lalu membuka tab <em>Network</em> atau <em>View Source</em> untuk menyalin kunci tersebut.</p>

<pre><code>// ❌ Berbahaya: API key langsung terbaca di browser pengunjung
fetch("https://api.layanan-ai.com/v1/chat", {
  method: "POST",
  headers: { "Authorization": "Bearer sk-RAHASIA-MILIK-ANDA" },
  body: JSON.stringify({ prompt: userInput })
});

// ✅ Aman: Panggil endpoint backend Anda sendiri (PHP / Laravel / Node.js)
// Kunci API disimpan di file .env server, bukan di JavaScript publik
fetch("/api/chat", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ prompt: userInput })
});</code></pre>

<h3>2. Menggabungkan Input Pengguna Langsung ke Query SQL</h3>
<p>Pada skrip PHP polos atau proyek tugas kuliah, penggabungan string langsung ke perintah SQL masih sering muncul. Satu tanda kutip tunggal atau potongan perintah berbahaya dari input URL maupun form sudah cukup untuk mengacaukan isi tabel database.</p>

<pre><code>// ❌ Rawan SQL Injection
$email = $_POST['email'];
$query = "SELECT * FROM users WHERE email = '$email'";

// ✅ Aman: Selalu gunakan prepared statement / parameter binding
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
$stmt->execute([trim($_POST['email'] ?? '')]);
$user = $stmt->fetch();</code></pre>

<h3>3. Mengandalkan Penyembunyian Tombol Tanpa Cek Hak Akses di Server</h3>
<p>AI kadang menyembunyikan tombol <em>Hapus</em> atau menu <em>Admin</em> hanya memakai kondisi tampilan di frontend (<code>if (user.role === 'admin')</code>). Padahal penyerang tidak perlu mengklik tombol di layar — mereka bisa langsung menembak alamat URL API-nya lewat <code>curl</code> atau Postman.</p>

<p>Pastikan setiap rute sensitif (hapus data, ubah nilai, kelola user, lihat inbox) selalu memeriksa sesi login dan peran pengguna di sisi server (misalnya middleware <code>auth</code> dan <code>role:admin</code> di Laravel).</p>

<h3>4. Tidak Memasang Anti-Spam pada Formulir Publik</h3>
<p>Formulir kontak atau komentar yang hanya punya tombol <em>Kirim</em> tanpa perlindungan hampir pasti akan ditemukan bot spam dalam hitungan hari atau minggu. Hasilnya, kotak masuk admin penuh pesan acak berbahasa asing dan promosi tautan berbahaya.</p>

<p>Minimal pasang tiga lapisan ringan sebelum menyimpan data form publik:</p>
<ul>
    <li><strong>Rate limiting</strong> (misalnya maksimal 3 kiriman per 5 menit per alamat IP).</li>
    <li><strong>Honeypot field</strong>: kolom input tersembunyi yang dibiarkan kosong oleh manusia, tetapi biasanya otomatis diisi oleh bot.</li>
    <li><strong>Tantangan sederhana</strong> berbasis session (hitungan angka kecil) atau pemeriksaan tautan berlebihan.</li>
</ul>

<h3>5. Menelan Error Diam-Diam dengan <code>catch</code> Kosong</h3>
<p>Supaya kode tidak menampilkan layar error saat didemokan, AI cukup sering menambahkan blok <code>try { ... } catch (e) {}</code> kosong. Saat ada masalah nyata — misalnya koneksi database gagal, folder upload tidak punya izin tulis, atau API mengembalikan status 403 — aplikasi tampak "baik-baik saja" padahal data pengunjung sebenarnya hilang.</p>

<p>Catat pesan teknisnya ke file log server (bukan ditampilkan mentah ke publik agar tidak membocorkan struktur folder), lalu tampilkan pesan yang jelas dan sopan kepada pengguna.</p>

<h3>6. Tampilan Rapi di Monitor Lebar, Tapi Pecah di Layar HP</h3>
<p>Mayoritas pengunjung website Indonesia mengakses dari ponsel Android. Kode CSS cepat dari AI sering memakai lebar tetap (seperti <code>width: 900px</code>) atau tabel panjang tanpa pembungkus <code>overflow-x: auto</code>, sehingga halaman muncul scroll ke samping yang menyebalkan.</p>

<p>Biasakan menguji halaman di ukuran layar <code>375px</code> lewat <em>Device Toolbar</em> browser sebelum merilis fitur apa pun. Gunakan <code>max-width</code>, <code>grid-template-columns: repeat(auto-fit, minmax(...))</code>, dan ukuran huruf yang tetap nyaman dibaca tanpa perlu mencubit layar.</p>

<h3>7. Memasang Library atau File yang Sebenarnya Tidak Diperlukan</h3>
<p>Karena AI dilatih dari jutaan kode berbeda, terkadang ia mengusulkan paket tambahan besar padahal fitur serupa sudah tersedia bawaan browser atau framework. Lebih berbahaya lagi, terkadang AI menyebut nama paket yang sudah usang atau bahkan tidak resmi (risiko <em>slopsquatting</em> jika nama paket fiktif itu diambil pihak tidak bertanggung jawab).</p>

<p>Sebelum menjalankan <code>npm install</code> atau <code>composer require</code>, selalu cek halaman resmi paketnya: kapan terakhir diperbarui, berapa banyak unduhan aktifnya, dan apakah benar-benar dibutuhkan.</p>

<h2>Perbandingan Singkat: Vibe Coding vs Engineering + AI</h2>
<table>
    <thead>
        <tr>
            <th>Aspek</th>
            <th>Vibe Coding (Tanpa Audit)</th>
            <th>Engineering Berbantuan AI</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Cara mulai</td>
            <td>Langsung minta AI membuat seluruh aplikasi dalam satu prompt</td>
            <td>Tulis daftar fitur, struktur data, dan batasan keamanan lebih dulu</td>
        </tr>
        <tr>
            <td>Keamanan kredensial</td>
            <td>Kunci API atau password rawan ikut tertulis di kode publik</td>
            <td>Semua rahasia di <code>.env</code> server dan tidak ikut di-commit ke Git</td>
        </tr>
        <tr>
            <td>Pengujian</td>
            <td>Hanya dicoba satu kali di laptop pengembang</td>
            <td>Diuji dengan input kosong, input panjang, layar HP, dan cek akses tanpa login</td>
        </tr>
        <tr>
            <td>Perawatan jangka panjang</td>
            <td>Cepat membingungkan saat muncul bug baru</td>
            <td>Fungsi kecil terpisah, ada log error jelas, dan riwayat Git rapi</td>
        </tr>
    </tbody>
</table>

<h2>Checklist 8 Poin Sebelum Meng-online-kan Proyek Buatan AI</h2>
<ol>
    <li>Pastikan tidak ada password, token, atau API key yang tertulis langsung di kode frontend maupun repositori Git publik.</li>
    <li>Cek semua query database memakai prepared statement / ORM bawaan framework.</li>
    <li>Buka URL halaman admin di jendela <em>Incognito</em> (tanpa login) dan pastikan otomatis ditolak atau diarahkan ke halaman login.</li>
    <li>Uji kirim formulir publik dengan teks kosong, teks sangat panjang, dan tag HTML seperti <code>&lt;script&gt;</code> untuk memastikan input di-validasi dan di-escape.</li>
    <li>Buka situs lewat ponsel atau mode responsif <code>375px</code> — pastikan tidak ada tombol terpotong atau teks keluar kotak.</li>
    <li>Periksa tab <em>Console</em> dan <em>Network</em> di DevTools: jangan sampai ada error merah atau file gambar/CSS yang mengembalikan status <code>404</code>.</li>
    <li>Pastikan pesan error ke pengguna tidak membocorkan nama tabel database, path server, atau stack trace mentah.</li>
    <li>Simpan cadangan file dan database sebelum melakukan pembaruan besar ke server hosting.</li>
</ol>

<h2>Penutup</h2>
<p>Menggunakan AI untuk menulis kode bukan hal yang buruk — justru sangat membantu pelajar dan tim kecil bergerak jauh lebih cepat. Yang membuat proyek gagal bukanlah penggunaan AI-nya, melainkan kebiasaan melewatkan tahap verifikasi dasar. Luangkan waktu 15 sampai 20 menit untuk mengaudit hasil AI memakai daftar periksa di atas sebelum menayangkannya ke publik.</p>

<p>Jika Anda ingin melatih dasar HTML, CSS, dan JavaScript sambil membiasakan diri membaca kode sendiri baris demi baris, silakan coba latihan bertahap di <a href="/playground">Live Playground VxAI</a> atau pelajari alur penyimpanan versi kode di <a href="/berita/panduan-praktis-git-github-deploy-website-gratis-github-pages">panduan Git &amp; GitHub Pages</a>.</p>
HTML,
                'thumbnail_url' => '/images/articles/vibe-coding-vs-engineering-cover.jpg',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => '2026-12-19 08:30:00',
                'created_at' => '2026-12-19 08:30:00',
                'updated_at' => '2026-12-19 08:30:00',
            ],
            [
                'title' => 'Kenapa Website Buatan Sendiri Terasa Lambat di HP? Panduan Optimasi Performa & Core Web Vitals dari Skor 50 ke 95+',
                'slug' => 'panduan-optimasi-kecepatan-website-core-web-vitals-hp',
                'category' => 'coding',
                'summary' => 'Website yang cepat di laptop belum tentu ringan di HP Android dengan jaringan 4G. Pelajari cara mengukur LCP, INP, dan CLS serta teknik praktis mengoptimalkan gambar, font, CSS, dan JavaScript agar loading terasa instan.',
                'content' => <<<'HTML'
<p>Pengalaman ini hampir pasti pernah dialami setiap pembuat web: situs buatan sendiri terasa sangat ngebut ketika dibuka di laptop kerja dengan Wi-Fi kantor, tetapi begitu tautannya dibagikan ke grup WhatsApp dan dibuka dari ponsel Android kelas menengah, layarnya putih beberapa detik, gambarnya muncul setengah-setengah, dan tombol navigasi terasa lambat merespons.</p>

<p>Perbedaan ini terjadi karena laptop developer umumnya memiliki prosesor kuat, RAM lega, dan file sudah tersimpan di cache lokal. Sementara pengunjung nyata di ponsel harus mengunduh ulang seluruh gambar, font, dan skrip melewati jaringan seluler dengan daya prosesor yang jauh lebih terbatas.</p>

<figure>
    <img src="/images/articles/diagram-core-web-vitals-lcp-inp-cls.jpg" alt="Diagram tiga metrik utama Core Web Vitals Google yaitu LCP maksimal 2,5 detik, INP maksimal 200 milidetik, dan CLS maksimal 0,1">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:-12px;margin-bottom:24px;">Tiga metrik utama Core Web Vitals yang menjadi tolok ukur pengalaman pengunjung nyata di browser modern.</figcaption>
</figure>

<h2>Mengenal 3 Metrik Utama Core Web Vitals</h2>
<p>Sebelum mulai mengutak-atik kode, pahami dulu angka apa yang sebenarnya diukur oleh Google PageSpeed Insights dan Chrome Lighthouse:</p>
<ul>
    <li><strong>LCP (Largest Contentful Paint) — target &le; 2,5 detik:</strong> Seberapa cepat elemen terbesar di layar awal (biasanya gambar sampul atau blok judul hero) tampil penuh.</li>
    <li><strong>INP (Interaction to Next Paint) — target &le; 200 ms:</strong> Seberapa sigap halaman bereaksi setelah pengguna mengetuk menu, tombol, atau mengisi formulir.</li>
    <li><strong>CLS (Cumulative Layout Shift) — target &le; 0,1:</strong> Seberapa stabil tampilan halaman — apakah teks dan tombol tiba-tiba melompat ke bawah gara-gara gambar atau iklan baru selesai dimuat.</li>
</ul>

<h2>7 Penyebab Utama Website Lambat di HP &amp; Cara Memperbaikinya</h2>

<h3>1. Gambar Sampul Berukuran Raksasa</h3>
<p>Penyebab nomor satu skor LCP merah adalah memasang foto langsung dari kamera ponsel atau tangkapan layar PNG mentah berukuran 2–5 MB, padahal lebar tampilannya di layar HP hanya sekitar 400 piksel. Pada jaringan 4G yang tidak stabil, satu gambar 4 MB saja sudah bisa menahan tampilan halaman lebih dari 3 detik.</p>

<ul>
    <li>Ubah ukuran lebar maksimal gambar artikel ke <strong>1.200 px</strong> (tidak perlu 4.000 px).</li>
    <li>Gunakan format <strong>WebP</strong> atau <strong>JPEG terkompresi</strong> kualitas 75–82% sehingga ukurannya turun menjadi sekitar 60–150 KB.</li>
    <li>Jangan pernah menyimpan gambar Base64 raksasa langsung di dalam isi artikel database karena membengkakkan ukuran dokumen HTML dan tidak bisa di-cache terpisah oleh browser.</li>
</ul>

<h3>2. Salah Memakai <code>loading="lazy"</code> pada Gambar Paling Atas</h3>
<p>Banyak tutorial menyarankan menaruh <code>loading="lazy"</code> di <em>semua</em> tag gambar. Untuk gambar di bagian bawah halaman, itu bagus. Tetapi jika diterapkan pada gambar utama yang langsung terlihat saat halaman dibuka (<em>above the fold</em>), browser justru menunda pemuatannya sehingga skor LCP memburuk.</p>

<pre><code>&lt;!-- ✅ Gambar utama paling atas (Hero / Cover artikel): muat segera --&gt;
&lt;img src="/images/articles/cover.webp"
     alt="Ilustrasi optimasi performa web"
     width="1200" height="675"
     fetchpriority="high" decoding="async"&gt;

&lt;!-- ✅ Gambar di bawah lipatan layar: tunda sampai mendekati area baca --&gt;
&lt;img src="/images/articles/diagram-2.webp"
     alt="Diagram arsitektur halaman"
     width="1200" height="675"
     loading="lazy" decoding="async"&gt;</code></pre>

<h3>3. Gambar dan Kartu Tidak Punya Ukuran Ruang Tetap (Memicu CLS)</h3>
<p>Pernah ingin menekan sebuah tautan di HP, lalu tepat sepersekian detik sebelumnya gambar di atasnya muncul dan menggeser tombol sehingga Anda malah mengklik bagian lain? Itu akibat browser belum mengetahui rasio ruang gambar sebelum file selesai diunduh.</p>

<p>Solusinya cukup menambahkan atribut <code>width</code> dan <code>height</code> atau properti CSS <code>aspect-ratio</code> pada pembungkus kartu gambar:</p>

<pre><code>.article-thumb-wrap {
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background-color: #f1f5f9;
}

.article-thumb-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}</code></pre>

<h3>4. Script JavaScript Memblokir Render Awal</h3>
<p>Ketika tag <code>&lt;script src="..."&gt;&lt;/script&gt;</code> diletakkan di dalam <code>&lt;head&gt;</code> tanpa atribut tambahan, browser berhenti merender tampilan halaman sampai file JavaScript itu selesai diunduh dan dijalankan. Untuk halaman blog atau landing page, gunakan <code>defer</code> atau pindahkan skrip non-kritis ke sebelum penutup <code>&lt;/body&gt;</code>.</p>

<pre><code>&lt;!-- ❌ Memblokir tampilan awal --&gt;
&lt;script src="/js/app.js"&gt;&lt;/script&gt;

&lt;!-- ✅ Diunduh paralel, dijalankan setelah HTML selesai dibaca --&gt;
&lt;script src="/js/app.js" defer&gt;&lt;/script&gt;</code></pre>

<h3>5. Memuat Terlalu Banyak Ketebalan Font Web</h3>
<p>Memanggil 8–10 variasi bobot font eksternal dari Google Fonts sekaligus membuat pengunjung HP mengunduh ratusan kilobyte file font sebelum teks tampil rapi. Cukup pilih 1–2 keluarga huruf (misalnya <em>Plus Jakarta Sans</em> untuk teks dan <em>JetBrains Mono</em> untuk kode) dengan bobot yang benar-benar dipakai saja (<code>400</code>, <code>600</code>, <code>700</code>), lalu tambahkan <code>display=swap</code> agar teks langsung muncul memakai font sistem sementara.</p>

<h3>6. Belum Mengaktifkan Cache Browser &amp; Kompresi Server</h3>
<p>Di server Apache atau LiteSpeed (umum pada cPanel shared hosting), Anda dapat menambahkan aturan kompresi dan masa simpan cache untuk file statis di <code>public/.htaccess</code> agar pengunjung yang membuka halaman kedua dan seterusnya tidak perlu mengunduh ulang logo, CSS, maupun gambar yang sama.</p>

<pre><code>&lt;IfModule mod_expires.c&gt;
    ExpiresActive On
    ExpiresByType image/jpeg "access plus 6 months"
    ExpiresByType image/webp "access plus 6 months"
    ExpiresByType image/png "access plus 6 months"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
&lt;/IfModule&gt;</code></pre>

<h3>7. Memakai CDN Berat untuk Kebutuhan Produksi</h3>
<p>Saat masa belajar atau prototipe, memakai Tailwind Play CDN sangat praktis karena tidak butuh proses build. Namun pada situs produksi yang mengincar skor performa 95+, skrip compiler CSS di browser memakan waktu komputasi CPU di HP kelas menengah. Saat proyek mulai serius, kompilasi CSS menjadi satu file statis kecil (misalnya via <code>npm run build</code> dengan Vite) agar browser tinggal membaca file ringan berukuran belasan kilobyte.</p>

<h2>Urutan Pengujian Performa yang Benar</h2>
<p>Agar tidak menebak-nebak bagian mana yang lambat, ikuti alur pengujian singkat berikut setiap selesai memperbarui desain:</p>
<ol>
    <li><strong>Buka jendela Incognito</strong> agar ekstensi browser pribadi tidak memengaruhi hasil pengukuran.</li>
    <li><strong>Jalankan Google PageSpeed Insights</strong> atau tab <em>Lighthouse</em> di Chrome DevTools dengan mode <strong>Mobile</strong> (bukan Desktop).</li>
    <li><strong>Catat tiga angka awal</strong>: skor Performance, nilai LCP, INP, dan CLS — lalu cek daftar <em>Opportunities</em> untuk melihat file terbesar mana yang paling memperlambat loading.</li>
    <li><strong>Perbaiki satu penyebab terbesar lebih dulu</strong> (biasanya gambar sampul atau script pemblokir), lalu uji ulang untuk memastikan angkanya benar-benar membaik.</li>
</ol>

<h2>Ringkasan Prioritas Optimasi</h2>
<table>
    <thead>
        <tr>
            <th>Tindakan Optimasi</th>
            <th>Metrik Terdampak</th>
            <th>Tingkat Usaha</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Kompres gambar sampul ke WebP/JPG &lt; 150 KB</td>
            <td>LCP turun drastis</td>
            <td>Rendah (dampak terbesar)</td>
        </tr>
        <tr>
            <td>Tambahkan <code>width</code>, <code>height</code>, dan <code>aspect-ratio</code></td>
            <td>CLS mendekati 0</td>
            <td>Rendah</td>
        </tr>
        <tr>
            <td>Pindahkan script non-kritis ke <code>defer</code></td>
            <td>LCP &amp; INP membaik</td>
            <td>Rendah</td>
        </tr>
        <tr>
            <td>Atur cache file statis di <code>.htaccess</code></td>
            <td>Kunjungan halaman kedua jauh lebih cepat</td>
            <td>Rendah</td>
        </tr>
        <tr>
            <td>Build CSS statis (kurangi script compiler di browser)</td>
            <td>INP &amp; waktu eksekusi CPU HP</td>
            <td>Menengah</td>
        </tr>
    </tbody>
</table>

<h2>Penutup</h2>
<p>Kecepatan halaman bukan sekadar soal mengejar angka hijau di alat penguji, melainkan menghargai kuota internet dan waktu pengunjung di ponsel. Mulailah dari hal paling berdampak — ukuran gambar, dimensi tata letak yang stabil, dan penundaan script yang tidak mendesak — sebelum memikirkan optimasi server yang rumit.</p>

<p>Untuk memahami cara mengatur tata letak yang stabil tanpa tumpukan media query berat, lanjutkan membaca <a href="/berita/panduan-membuat-website-portofolio-responsif-dark-mode-html-css-grid-javascript">panduan portofolio responsif CSS Grid</a> dan <a href="/berita/belajar-html5-semantik-standar-industri-seo">panduan HTML5 semantik ramah SEO</a>.</p>
HTML,
                'thumbnail_url' => '/images/articles/optimasi-performa-web-hp-cover.jpg',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => '2026-12-19 11:00:00',
                'created_at' => '2026-12-19 11:00:00',
                'updated_at' => '2026-12-19 11:00:00',
            ],
        ];
    }
}

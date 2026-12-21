<?php

namespace App\Services\Articles;

class VxErraporShareArticle
{
    /**
     * Artikel peluncuran & panduan lengkap Vx Errapor v1.0 (Edisi Share):
     * Latar belakang, arsitektur clean-room tanpa XAMPP, standar penilaian PPA 2025,
     * telemetri server real-time, fitur multi-jenjang, lisensi Free vs PRO (Ed25519),
     * dan panduan penggunaan langkah demi langkah.
     */
    public static function getArticles(): array
    {
        return [
            [
                'title' => 'Mengenal Vx Errapor v1.0: Aplikasi Rapor Digital Multi-Jenjang (SD–SMK) Tanpa XAMPP, Leger PPA 2025 & Telemetri Server Real-Time',
                'slug' => 'vx-errapor-aplikasi-rapor-digital-multi-jenjang-tanpa-xampp-ppa-2025',
                'category' => 'coding',
                'summary' => 'Peluncuran dan panduan lengkap Vx Errapor v1.0 karya Vicky Koroh: aplikasi penilaian dan rapor digital clean-room untuk SD, SMP, SMA, SMK, SLB, dan PKBM yang berjalan lokal tanpa XAMPP, dilengkapi Leger Nilai Guru standar PPA 2025, Command Center telemetri server live, Superadmin Override beraudit, QR verifikasi, kop surat bebas atur, serta paket Free dan PRO offline Ed25519.',
                'content' => <<<'HTML'
<p>Setiap akhir semester, operator sekolah dan para guru hampir selalu berhadapan dengan pola masalah yang sama: server rapor yang sulit dipasang karena bergantung pada banyak layanan terpisah, pembagian peran yang terlalu kaku sehingga admin tidak dapat membantu mengoreksi nilai saat guru berhalangan, minimnya pemantauan progres pengisian nilai secara langsung, hingga proses pengolahan nilai harian (formatif, sumatif lingkup materi, dan sumatif akhir semester) yang masih dikerjakan manual di file Excel terpisah.</p>

<p>Berangkat dari kebutuhan nyata di lapangan tersebut, lahirlah <strong>Vx Errapor v1.0</strong> — sebuah aplikasi penilaian dan rapor digital modern yang dirancang ulang secara <em>clean-room</em> dari nol oleh <strong>Vicky Koroh</strong>. Aplikasi ini tidak membongkar atau memodifikasi aplikasi rapor pemerintah, melainkan hadir sebagai alternatif mandiri yang cepat, ringan, aman, tampil profesional dengan nuansa <strong>Merah Putih–Obsidian</strong>, dan siap dipakai di <strong>semua jenjang pendidikan</strong>: <strong>SD/MI, SMP/MTs, SMA/MA, SMK/MAK, SLB, hingga PKBM</strong>.</p>

<div style="background:#faf6f5;border:1px solid #dfd3d1;border-left:5px solid #9b0a1f;border-radius:14px;padding:20px 24px;margin:24px 0;">
    <h3 style="margin-top:0;color:#15070a;">Ringkasan Cepat Vx Errapor v1.0 (Edisi Share)</h3>
    <ul style="margin-bottom:0;">
        <li><strong>Cakupan Jenjang:</strong> Multi-jenjang otomatis (<strong>SD, SMP, SMA, SMK, SLB, PKBM</strong>). Modul kejuruan seperti <em>PKL &amp; Mitra DUDI</em> serta <em>UKK &amp; Skill Passport</em> tampil otomatis khusus jenjang SMK.</li>
        <li><strong>Arsitektur Ringan Tanpa XAMPP:</strong> Dibangun dengan <strong>Node.js v24 + SQLite WAL bawaan</strong> dan frontend React/TypeScript terkompilasi — cukup ekstrak dan klik ganda <code>JALANKAN_VX_ERRAPOR.bat</code>.</li>
        <li><strong>Standar Penilaian Terbaru:</strong> Mengadopsi <strong>Panduan Pembelajaran dan Asesmen (PPA) 2025</strong> Kemendikdasmen melalui modul <em>Leger Nilai Guru → Link Langsung e-Rapor</em>.</li>
        <li><strong>Monitoring Kelas Enterprise:</strong> Dilengkapi <strong>Executive Command Center</strong> dengan telemetri server &amp; jaringan real-time (update tiap 2 detik) serta deteksi anomali nilai otomatis.</li>
        <li><strong>Keamanan &amp; Lisensi:</strong> Berbasis <strong>RBAC granular + Audit Log permanen</strong> dan sistem lisensi offline <strong>Ed25519</strong> (tersedia <em>Community Free</em>, <em>Trial PRO 14 Hari</em>, <em>PRO Tahunan</em>, dan <em>PRO Lifetime v1.x</em>).</li>
    </ul>
</div>

<figure style="margin:28px 0;">
    <img src="/images/articles/diagram-arsitektur-vx-errapor-ppa2025.jpg" alt="Diagram alur kerja Vx Errapor Multi-Jenjang: ekstrak dan klik BAT tanpa XAMPP, input Leger Guru PPA 2025, sinkronisasi 1-klik ke e-Rapor dan QR verifikasi, serta pemantauan server real-time" style="width:100%;border-radius:14px;border:1px solid #e5e0de;box-shadow:0 10px 26px rgba(21,7,10,0.08);">
    <figcaption style="text-align:center;font-size:0.85rem;color:#64748b;margin-top:10px;">
        <strong>Gambar 1:</strong> Alur kerja end-to-end Vx Errapor dari peluncuran 1-klik hingga pencetakan rapor ber-QR dan pemantauan server real-time.
    </figcaption>
</figure>

<h2>1. Latar Belakang Pengembangan: Mengapa Vx Errapor Dibangun?</h2>
<p>Pengelolaan nilai rapor di sekolah modern tidak lagi cukup sekadar menyimpan angka akhir. Setidaknya ada lima kendala operasional yang paling sering dikeluhkan oleh operator sekolah, wakil kurikulum, wali kelas, dan guru mata pelajaran:</p>
<ol>
    <li><strong>Instalasi dan Perawatan Server yang Merepotkan:</strong> Banyak aplikasi web sekolah menuntut instalasi XAMPP, konfigurasi PHP/ekstensi manual, atau layanan database eksternal yang rentan bentrok port saat dijalankan bersamaan dengan Dapodik.</li>
    <li><strong>Alur Peran yang Terlalu Kaku:</strong> Ketika ada guru yang mutasi, sakit, atau keliru memasukkan nilai menjelang rapat kenaikan kelas, admin sekolah tidak memiliki jalur resmi yang aman untuk membantu memperbaiki nilai tanpa meminjam password akun guru tersebut.</li>
    <li><strong>Terputusnya Pengolahan Nilai Harian dari Rapor:</strong> Guru masih mengolah kuis, tugas formatif, Sumatif Lingkup Materi (SLM), dan Sumatif Akhir Semester (SAS) di spreadsheet terpisah, lalu menyalin ulang angka akhirnya secara manual satu per satu.</li>
    <li><strong>Minimnya Visibilitas Kesehatan Server &amp; Beban Akses:</strong> Saat puluhan guru atau siswa mengakses server rapor secara bersamaan melalui LAN/Wi-Fi sekolah, operator kesulitan melihat apakah CPU, memori RAM, jaringan, atau konektivitas Dapodik sedang terganggu.</li>
    <li><strong>Ketergantungan pada Satu Jenjang:</strong> Banyak aplikasi rapor hanya dirancang kaku untuk satu jenjang tertentu, padahal yayasan atau pengembang pendidikan membutuhkan satu platform adaptif untuk SD, SMP, SMA, maupun SMK.</li>
</ol>

<p><strong>Vx Errapor v1.0</strong> hadir untuk menyatukan seluruh kebutuhan itu dalam satu paket portabel berukuran hanya sekitar <strong>15 MB</strong> (siap jalan offline, tanpa XAMPP, tanpa data pribadi sekolah mana pun di paket distribusi).</p>

<h2>2. Fitur Lengkap &amp; Keunggulan Utama Vx Errapor v1.0</h2>

<h3>A. Standar Penilaian Terbaru: Leger Nilai Guru (PPA 2025) → Sinkron 1-Klik ke e-Rapor</h3>
<p>Salah satu keunggulan paling menonjol dari Vx Errapor adalah modul <strong>Leger Guru (PPA 2025)</strong> yang mengadopsi langsung prinsip <em>Panduan Pembelajaran dan Asesmen (PPA)</em> Kemendikdasmen terbaru:</p>
<ul>
    <li><strong>Pemisahan Tegas Formatif &amp; Sumatif:</strong> Nilai <strong>Formatif</strong> (kolom abu-abu) didokumentasikan khusus untuk umpan balik dan konteks deskripsi — <strong>tidak pernah dicampurkan</strong> ke dalam angka nilai akhir rapor.</li>
    <li><strong>Sumatif Lingkup Materi (SLM) Tertaut TP:</strong> Guru dapat menambah/menghapus kolom SLM (merah) secara bebas dan menautkan setiap kolom ke Tujuan Pembelajaran (TP) dari <em>Bank TP</em> bersama.</li>
    <li><strong>Sumatif Akhir Semester (SAS) Opsional:</strong> Kolom SAS (emas) dapat diaktifkan atau dinonaktifkan sesuai kebijakan KOSP masing-masing sekolah.</li>
    <li><strong>4 Skema Formula Resmi PPA 2025:</strong>
        <ul>
            <li><em>Proporsional KOSP</em> (misalnya preset <strong>70% SLM : 30% SAS</strong> atau <strong>60% : 40%</strong>, bobot bebas diatur).</li>
            <li><em>Setara (50% SLM + 50% SAS)</em>.</li>
            <li><em>Rata-rata SLM Saja</em> (tanpa SAS).</li>
            <li><em>Progresif Akhir</em> (bobot meningkat pada materi/TP terakhir untuk pelajaran berjenjang).</li>
        </ul>
    </li>
    <li><strong>Perakit Deskripsi Otomatis:</strong> Sistem otomatis memilih TP/SLM nilai tertinggi sebagai <em>Capaian Optimal</em> dan TP/SLM terendah (atau di bawah KKTP) sebagai <em>Perlu Peningkatan</em>.</li>
    <li><strong>Input Super Cepat:</strong> Mendukung <strong>copy–paste kolom langsung dari Excel / Google Sheets</strong> (<code>Ctrl+V</code>), navigasi <code>Enter</code>/panah atas-bawah, perhitungan Nilai Akhir secara <em>live</em>, <strong>export Excel PPA 2025</strong>, dan tombol <strong>Sinkronkan ke e-Rapor</strong> sekali klik langsung masuk ke Rapor, Leger, SKL, dan Portal Siswa.</li>
</ul>

<h3>B. Executive Command Center &amp; Telemetri Server Real-Time (LIVE 2s)</h3>
<p>Berbeda dari aplikasi rapor konvensional yang hanya menampilkan kotak ringkasan statis, dashboard utama Vx Errapor berfungsi layaknya <em>Command Center</em> kelas enterprise dengan pembaruan langsung setiap 2 detik melalui <em>Server-Sent Events (SSE)</em>:</p>
<ul>
    <li><strong>Pantau Beban Server Nyata:</strong> Persentase CPU per-core, penggunaan RAM, konsumsi Node Heap MB, serta uptime server dan versi runtime.</li>
    <li><strong>Grafik Jaringan &amp; Latensi API:</strong> Throughput trafik HTTP masuk/keluar (<code>RX/TX KB/s</code>), <em>req/s</em>, latensi rata-rata (<code>ms</code>), dan tingkat error.</li>
    <li><strong>Live User Presence:</strong> Grafik cincin (<em>donut ring</em>) jumlah pengguna online real-time yang terpecah menurut peran — <strong>Siswa, Guru/Wali Kelas, Admin, dan Superadmin</strong> — lengkap dengan daftar sesi aktif &amp; alamat IP.</li>
    <li><strong>Service Health Probes:</strong> Pengujian koneksi TCP langsung ke <strong>WebService Dapodik (<code>:5774</code>)</strong>, <strong>PostgreSQL e-Rapor asli (<code>:54975</code>)</strong>, layanan web lokal, dan kecepatan query SQLite WAL internal.</li>
    <li><strong>Penyimpanan &amp; Console Request Live:</strong> Pantau sisa kapasitas disk, ukuran file SQLite &amp; WAL, status snapshot backup, distribusi nilai sekolah (<code>&lt;60</code>, <code>60–74</code>, <code>75–84</code>, <code>85–100</code>), serta arus request HTTP langsung.</li>
</ul>

<h3>C. Mode Superadmin Override, Granular Lock &amp; Audit Log Permanen</h3>
<p>Vx Errapor mengatasi kekakuan izin akses tanpa mengorbankan integritas data:</p>
<ul>
    <li><strong>Superadmin Safe Override:</strong> Saat guru sakit, mutasi, atau terkendala deadline, Superadmin dapat membantu menginput atau mengoreksi nilai rapor, ekskul, PKL, kokurikuler, absensi, catatan wali kelas, hingga kenaikan kelas <em>atas nama guru terkait</em> — <strong>tanpa meminta password guru</strong>.</li>
    <li><strong>Alasan Wajib &amp; Jejak Audit Immutable:</strong> Setiap aksi override maupun bypass kunci mewajibkan pengisian alasan singkat dan otomatis mencatat siapa pelaku, atas nama siapa, nilai sebelum &amp; sesudah, waktu, serta IP ke tabel <code>audit_logs</code> permanen (<em>append-only</em>).</li>
    <li><strong>Kunci Input Granular:</strong> Buka/tutup input nilai dapat diatur global, per rombel, per mata pelajaran, atau dengan perpanjangan waktu khusus (<em>grace window</em>) bagi guru tertentu.</li>
    <li><strong>Manajemen Sesi &amp; Force Logout:</strong> Admin dapat melihat seluruh akun yang sedang online, mereset password, atau memutus sesi perangkat yang nyangkut kapan saja.</li>
</ul>

<h3>D. Multi-Jenjang Adaptif &amp; Pengaturan Kop Surat Bebas</h3>
<ul>
    <li><strong>Switcher Multi-Jenjang:</strong> Cukup pilih <code>SD</code>, <code>SMP</code>, <code>SMA</code>, <code>SMK</code>, <code>SLB</code>, atau <code>PKBM</code> di menu <em>Pengaturan &amp; Profil</em>. Tersedia juga tombol <strong>Muat Preset Mapel</strong> 1-klik sesuai jenjang.</li>
    <li><strong>Dua Mode Kop Surat + Live Preview:</strong> Mode <em>Otomatis (Teks + 2 Logo)</em> dengan seluruh baris kop, alamat, NPSN, label <code>NIP/NIY/NUPTK</code>, jabatan &amp; nama kepala sekolah yang bebas diubah, atau Mode <em>Gambar Kop Banner Kustom Penuh</em>.</li>
    <li><strong>5 Upload Aset Resmi:</strong> Logo Pemda/Yayasan, Logo Sekolah, Tut Wuri Handayani, Scan TTD Kepala Sekolah (PNG transparan), dan Banner Kop Kustom.</li>
</ul>

<h3>E. Paket Dokumen Lengkap, QR Verification Publik &amp; Portal Siswa</h3>
<ul>
    <li><strong>Rapor Satuan, Cetak Batch 1 Rombel &amp; SKL/Transkrip:</strong> Mendukung pilihan casing nama SKL (<code>Asli</code>, <code>KAPITAL</code>, <code>Proper Case</code>) dan tanda tangan/stempel kepala sekolah otomatis.</li>
    <li><strong>Leger Excel Tunggal &amp; Multi-Semester (<code>Smt1–Smt6</code>):</strong> File <code>.xlsx</code> terformat rapi dengan penandaan otomatis nilai di bawah batas aman.</li>
    <li><strong>QR Verification Publik (<code>/verify/:code</code>):</strong> Setiap rapor &amp; SKL memiliki QR Code unik yang dapat dipindai orang tua, kampus, atau industri untuk membuktikan keaslian dokumen.</li>
    <li><strong>Portal Siswa &amp; Portal Pantau Publik (<code>/pantau</code>):</strong> Siswa login dengan NISN untuk melihat grafik perkembangan pribadi &amp; mengunduh rapor yang sudah dipublish, sedangkan pimpinan dapat memantau progres pengisian nilai sekolah cukup menggunakan PIN.</li>
</ul>

<h3>F. Deteksi Anomali, Pengingat WhatsApp, Integrasi Dapodik &amp; Auto-Backup</h3>
<ul>
    <li><strong>Deteksi Anomali Penilaian Otomatis:</strong> Menandai nilai ekstrem sangat rendah, nilai seragam satu kelas, dan input siswa yang belum lengkap sebelum rapor dicetak — dilengkapi tombol <strong>Ingatkan via WhatsApp</strong> ke guru pengampu.</li>
    <li><strong>Integrasi Dapodik &amp; Migrasi PostgreSQL Read-Only:</strong> Konfigurasi WebService Dapodik lokal (<code>:5774</code>) dengan <em>Tes Koneksi</em>, <em>Preview Diff</em>, dan <em>Preflight Check</em> sebelum push nilai; serta panel inspeksi <em>read-only</em> PostgreSQL (<code>:54975</code>) menggunakan kredensial yang diisi sendiri oleh admin.</li>
    <li><strong>Auto-Backup Harian SHA-256 &amp; Bot Telegram:</strong> Snapshot SQLite otomatis harian dengan retensi file, fitur <em>Upload &amp; Restore</em> file <code>.db</code> langsung dari browser, serta notifikasi Telegram saat beban CPU/RAM tinggi atau layanan lokal mati.</li>
    <li><strong>Navigasi Cepat <code>Ctrl + K</code> &amp; Code-Splitting:</strong> Command Palette untuk lompat instan ke siswa, guru, rombel, mapel, atau menu mana pun dengan waktu muat halaman yang sangat ringan.</li>
</ul>

<h2>3. Perbandingan Paket: Community Free vs PRO (Offline Ed25519)</h2>
<p>Agar setiap sekolah dapat mencoba seluruh pengalaman dasar secara gratis sebelum memutuskan aktivasi jangka panjang, Vx Errapor Edisi Share menggunakan model lisensi <strong>freemium transparan dengan tanda tangan digital Ed25519</strong> yang bekerja <strong>100% offline</strong> (tanpa wajib koneksi internet terus-menerus).</p>

<table>
    <thead>
        <tr>
            <th>Fitur / Kapasitas</th>
            <th>Community Free</th>
            <th>PRO Tahunan</th>
            <th>PRO Lifetime (v1.x)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Harga</strong></td>
            <td><strong>Rp 0</strong> (selamanya)</td>
            <td><strong>Rp 399.000 – 499.000</strong> / tahun per NPSN</td>
            <td><strong>Rp 1.499.000</strong> sekali bayar<br><em>(promo awal: Rp 999.000)</em></td>
        </tr>
        <tr>
            <td><strong>Batas Siswa &amp; Rombel</strong></td>
            <td>Maks. 100 siswa &amp; 4 rombel</td>
            <td><strong>Unlimited</strong></td>
            <td><strong>Unlimited</strong></td>
        </tr>
        <tr>
            <td><strong>Input Nilai, TP, Absensi &amp; Ekskul</strong></td>
            <td>Tersedia penuh</td>
            <td>Tersedia penuh</td>
            <td>Tersedia penuh</td>
        </tr>
        <tr>
            <td><strong>Rapor Satuan &amp; Backup Manual</strong></td>
            <td>Tersedia</td>
            <td>Tersedia</td>
            <td>Tersedia</td>
        </tr>
        <tr>
            <td><strong>Leger Guru PPA 2025 (Sinkron &amp; Export Excel)</strong></td>
            <td>Preview terbatas</td>
            <td>Aktif penuh</td>
            <td>Aktif penuh</td>
        </tr>
        <tr>
            <td><strong>Cetak Batch 1 Rombel, Leger Multi-Smt &amp; SKL</strong></td>
            <td>Terkunci (PRO)</td>
            <td>Aktif penuh</td>
            <td>Aktif penuh</td>
        </tr>
        <tr>
            <td><strong>Kop Gambar Kustom, QR Verifikasi &amp; Portal Siswa</strong></td>
            <td>Terkunci (PRO)</td>
            <td>Aktif penuh</td>
            <td>Aktif penuh</td>
        </tr>
        <tr>
            <td><strong>Command Center Live, Override &amp; Audit Penuh</strong></td>
            <td>Dasar</td>
            <td>Aktif penuh</td>
            <td>Aktif penuh</td>
        </tr>
        <tr>
            <td><strong>Dapodik WS, Migrasi PG &amp; Upload Restore .db</strong></td>
            <td>Terkunci (PRO)</td>
            <td>Aktif penuh</td>
            <td>Aktif penuh</td>
        </tr>
    </tbody>
</table>

<blockquote><strong>Prinsip Soft Lock yang Aman bagi Sekolah:</strong> Jika masa aktif lisensi tahunan berakhir, data siswa dan nilai sekolah <strong>tidak pernah dihapus atau dikunci mati</strong>. Seluruh data tetap dapat dibaca dan diekspor; hanya kuota tambahan dan fitur PRO yang menunggu perpanjangan.</blockquote>

<h2>4. Panduan Penggunaan Lengkap (Langkah demi Langkah)</h2>

<h3>Langkah 1 — Persiapan &amp; Instalasi (Tanpa XAMPP)</h3>
<ol>
    <li>Pastikan komputer server sekolah (Windows 10/11 atau Windows Server) sudah terpasang <strong>Node.js versi 22+ atau 24+</strong>.</li>
    <li>Ekstrak file <strong><code>VxErrapor_SHARE_v1.0.zip</code></strong> (ukuran ±15 MB) ke folder yang mudah diakses, misalnya <code>D:\VxErrapor_SHARE\</code>.</li>
    <li>Klik ganda berkas <strong><code>JALANKAN_VX_ERRAPOR.bat</code></strong>.</li>
    <li>Dalam beberapa detik, server lokal aktif di <code>http://localhost:3156</code> dan browser terbuka otomatis. Alamat IP LAN (misalnya <code>http://192.168.x.x:3156</code>) juga ditampilkan di jendela terminal agar guru dan siswa dapat mengakses melalui Wi-Fi/LAN sekolah yang sama.</li>
    <li>Untuk mematikan server dengan aman, tutup jendela terminal atau jalankan <code>STOP_VX_ERRAPOR.bat</code>.</li>
</ol>

<h3>Langkah 2 — Login Awal &amp; Pengamanan Akun</h3>
<ul>
    <li><strong>Superadmin:</strong> username <code>superadmin</code> &bull; password awal <code>VxSuper#2026</code></li>
    <li><strong>Administrator:</strong> username <code>admin</code> &bull; password awal <code>VxAdmin#2026</code></li>
    <li><strong>Guru Contoh:</strong> username <code>guru1</code> &bull; password awal <code>VxGuru#2026</code></li>
    <li><strong>PIN Portal Pantau Publik (<code>/pantau</code>):</strong> <code>123456</code></li>
</ul>
<p><em>Penting:</em> Segera ganti password default dan PIN Pantau melalui menu <strong>Pengaturan &amp; Profil</strong> sebelum digunakan secara resmi oleh warga sekolah.</p>

<h3>Langkah 3 — Mengatur Jenjang, Identitas Sekolah &amp; Kop Surat</h3>
<ol>
    <li>Buka menu <strong>Pengaturan &amp; Profil</strong>.</li>
    <li>Pilih <strong>Jenjang Pendidikan</strong> (<code>SD</code>, <code>SMP</code>, <code>SMA</code>, <code>SMK</code>, <code>SLB</code>, atau <code>PKBM</code>). Jika ingin mengisi daftar mata pelajaran bawaan jenjang tersebut dengan cepat, klik tombol <strong>Muat Preset Mapel</strong>.</li>
    <li>Isi nama sekolah, NPSN, alamat, kepala sekolah, NIP/NIY, tempat &amp; tanggal cetak rapor, lalu unggah logo Pemda/Yayasan, logo sekolah, scan TTD kepala sekolah, atau gambar kop banner kustom.</li>
    <li>Periksa tampilan langsung pada kotak <strong>Pratinjau Live Kop Surat Resmi</strong>, lalu klik <strong>Simpan Semua Pengaturan Sekolah</strong>.</li>
</ol>

<h3>Langkah 4 — Mengolah Nilai di Leger Guru (PPA 2025) &amp; Sinkron ke e-Rapor</h3>
<ol>
    <li>Buka menu <strong>Penilaian → Leger Guru (PPA 2025)</strong>.</li>
    <li>Pilih rombel dan mata pelajaran yang diampu.</li>
    <li>Klik <strong>Rumus PPA 2025</strong> untuk menyesuaikan skema bobot sekolah (misalnya preset <code>70:30</code> atau <code>60:40</code>), lalu klik <strong>+ Kolom Asesmen</strong> jika ingin menambah kolom Formatif, SLM tertaut TP, atau SAS.</li>
    <li>Masukkan nilai satu per satu atau <strong>copy kolom nilai dari Excel lalu tekan <code>Ctrl+V</code></strong> langsung di sel pertama.</li>
    <li>Klik <strong>Simpan Leger</strong> untuk menyimpan draf, lalu klik <strong>Sinkronkan ke e-Rapor</strong> agar seluruh Nilai Akhir beserta deskripsi capaian kompetensi langsung masuk ke rapor, leger kelas, SKL, monitoring real-time, dan Portal Siswa.</li>
</ol>

<h3>Langkah 5 — Mencetak Dokumen &amp; Aktivasi Lisensi PRO</h3>
<ol>
    <li>Buka menu <strong>Rapor, Leger &amp; SKL</strong> untuk mencetak rapor satuan, <em>Cetak Batch 1 Rombel</em>, <em>SKL &amp; Transkrip</em>, maupun mengunduh <em>Leger Excel</em> dan <em>Leger Multi-Semester</em>.</li>
    <li>Klik <strong>Publish Siswa</strong> jika rapor sudah final agar dapat diunduh langsung dari Portal Siswa menggunakan NISN masing-masing.</li>
    <li>Untuk membuka seluruh fitur PRO (atau mencoba <strong>Trial PRO 14 Hari Gratis</strong>), buka menu <strong>Lisensi &amp; Upgrade PRO</strong>, salin <strong>NPSN &amp; Kode Mesin</strong>, pesan kode lisensi melalui WhatsApp resmi, lalu tempel kode lisensi berawalan <code>VX1.</code> dan klik <strong>Aktifkan Lisensi Sekarang</strong>.</li>
</ol>

<div id="download-vx-errapor" style="background:linear-gradient(135deg,#15070a 0%,#740516 58%,#9b0a1f 100%);color:#ffffff;border-radius:16px;padding:24px 26px;margin:28px 0;border-left:6px solid #b8934a;box-shadow:0 14px 32px rgba(21,7,10,0.22);">
    <div style="font-size:11px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;color:#e3c992;margin-bottom:6px;">Dapatkan Paket Resmi &bull; Created by Vicky Koroh</div>
    <h3 style="margin:0 0 10px 0;color:#ffffff;font-size:1.28rem;">Unduh Paket VxErrapor_SHARE_v1.0.zip (15 MB) &amp; Aktivasi Lisensi</h3>
    <p style="margin:0 0 16px 0;color:#f5ecee;font-size:0.94rem;line-height:1.6;">
        Ingin mencoba <strong>Vx Errapor v1.0 Edisi Share</strong> (bersih tanpa data sekolah lain, siap jalan lokal tanpa XAMPP) atau mengaktifkan lisensi <strong>PRO Tahunan / Lifetime</strong> untuk NPSN sekolah Anda? Hubungi pengembang resmi melalui WhatsApp di bawah ini untuk mendapatkan tautan paket ZIP terbaru, panduan instalasi, dan penerbitan kode lisensi Ed25519 resmi.
    </p>
    <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
        <!-- GANTI href di bawah dengan link Google Drive / download langsung VxErrapor_SHARE_v1.0.zip Anda -->
        <a href="https://LINK_DOWNLOAD_VX_ERRAPOR_DI_SINI" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:10px;background:linear-gradient(135deg,#e3c992 0%,#b8934a 100%);color:#15070a;font-weight:900;font-size:0.96rem;padding:13px 22px;border-radius:10px;text-decoration:none;letter-spacing:0.2px;box-shadow:0 8px 20px rgba(184,147,74,0.42);border:1px solid #f5e2b5;">
            &#11015;&#65039; Download VxErrapor_SHARE_v1.0.zip (15 MB)
        </a>
        <a href="https://wa.me/6282146731290?text=Halo%20Pak%20Vicky%20Koroh%2C%20saya%20tertarik%20mencoba%20%2F%20memesan%20lisensi%20PRO%20Vx%20Errapor%20v1.0%20Multi-Jenjang." target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:8px;background:#10b981;color:#ffffff;font-weight:800;font-size:0.94rem;padding:13px 20px;border-radius:10px;text-decoration:none;box-shadow:0 6px 16px rgba(16,185,129,0.35);">
            Aktivasi Lisensi PRO via WhatsApp (082146731290)
        </a>
        <a href="https://guru.vxai.online/" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.12);color:#ffffff;border:1px solid rgba(227,201,146,0.55);font-weight:700;font-size:0.9rem;padding:12px 18px;border-radius:10px;text-decoration:none;">
            Kunjungi guru.vxai.online &rarr;
        </a>
    </div>
    <p style="margin:12px 0 0 0;font-size:0.8rem;color:#ead9dc;">
        Catatan: Jika link download sedang diperbarui, Anda dapat langsung meminta tautan arsip ZIP terbaru melalui tombol WhatsApp resmi di samping.
    </p>
</div>

<h2>5. Tanya Jawab (FAQ)</h2>

<h3>Apakah Vx Errapor aman dijalankan berdampingan dengan e-Rapor asli dan Dapodik?</h3>
<p><strong>Ya, sangat aman.</strong> Vx Errapor berjalan pada port tersendiri (<code>3156</code>) dengan database SQLite internal terpisah (<code>data\vx_errapor.db</code>). Aplikasi e-Rapor asli (<code>:3154</code>), PostgreSQL (<code>:54975</code>), dan Dapodik (<code>:5774</code>) tidak disentuh maupun diubah.</p>

<h3>Apakah sekolah saya bisa memakai nama, kop surat, logo, dan tanda tangan sendiri?</h3>
<p><strong>Bisa sepenuhnya.</strong> Semua identitas sekolah, baris kop surat, alamat, logo kiri/kanan, logo Tut Wuri, dan tanda tangan kepala sekolah dapat diatur bebas di menu <em>Pengaturan &amp; Profil</em>. Pada paket <strong>PRO</strong>, Anda juga dapat mengunggah banner kop gambar kustom penuh, dan saat lisensi aktif, nama sekolah serta NPSN akan terikat resmi pada dokumen cetak dan kode verifikasi QR.</p>

<h3>Bagaimana jika masa berlaku lisensi PRO Tahunan habis?</h3>
<p>Vx Errapor menerapkan <strong>Soft Lock</strong>: seluruh data siswa, guru, leger, dan nilai yang sudah tersimpan tetap aman dan bisa dibuka atau diekspor. Anda cukup memperpanjang lisensi melalui WhatsApp resmi untuk kembali membuka fitur PRO.</p>

<h3>Ekosistem Aplikasi Pendidikan Lainnya di VxAI</h3>
<p>Jika sekolah Anda juga membutuhkan solusi ujian berbasis komputer tanpa XAMPP, pelajari juga <a href="/berita/panduan-lengkap-aplikasi-ujian-cbt-offline-portabel-vicky-koroh"><strong>Aplikasi Ujian CBT Offline Portabel</strong></a>, atau gunakan <a href="https://guru.vxai.online/" target="_blank" rel="noopener noreferrer"><strong>Sistem Perangkat Ajar SMK 2026</strong></a> untuk membantu penyusunan administrasi Kurikulum Merdeka berbasis Deep Learning.</p>
HTML,
                'thumbnail_url' => '/images/articles/vx-errapor-multi-jenjang-cover.jpg',
                'author_id' => 1,
                'author_name' => 'Vicky Koroh',
                'views_count' => 0,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => '2026-12-21 19:00:00',
                'created_at' => '2026-12-21 19:00:00',
                'updated_at' => '2026-12-21 19:00:00',
            ],
        ];
    }
}

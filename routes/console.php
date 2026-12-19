<?php

use App\Services\ArticleContentService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('vxai:adsense-optimize', function () {
    $this->info('Memulai optimasi kesiapan Google AdSense untuk vxai.online...');

    if (Schema::hasTable('global_settings')) {
        $settingsToUpsert = [
            'adsense_status' => 'true',
            'adsense_client_id' => 'ca-pub-3916810451792947',
            'ads_txt_content' => 'google.com, pub-3916810451792947, DIRECT, f08c47fec0942fa0',
            'robots_txt_content' => "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\nDisallow: /guru\nDisallow: /siswa\nDisallow: /migrate-db\nDisallow: /modelc\nDisallow: /public/modelc\nDisallow: /4d\nDisallow: /public/4d\nDisallow: /sertifikat\n\nUser-agent: Mediapartners-Google\nAllow: /\nDisallow: /modelc\nDisallow: /public/modelc\nDisallow: /4d\nDisallow: /public/4d\n\nSitemap: https://vxai.online/sitemap.xml",
        ];

        foreach ($settingsToUpsert as $key => $val) {
            DB::table('global_settings')->updateOrInsert(
                ['setting_key' => $key],
                [
                    'setting_value' => $val,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        // Perbaiki app_favicon jika mengarah ke file tidak ada (seperti default_favicon.ico -> 404)
        $currentFavicon = DB::table('global_settings')
            ->where('setting_key', 'app_favicon')
            ->value('setting_value');
        $cleanFav = ltrim((string) $currentFavicon, '/');
        if ($cleanFav === '' || !file_exists(public_path($cleanFav))) {
            DB::table('global_settings')->updateOrInsert(
                ['setting_key' => 'app_favicon'],
                [
                    'setting_value' => 'favicon.ico',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
            $this->info('✓ Favicon default diperbaiki menjadi favicon.ico (bebas 404).');
        }

        // Bersihkan slot AdSense dummy ('1234567890') agar tidak pernah memicu pelanggaran slot kosong
        DB::table('global_settings')
            ->whereIn('setting_key', [
                'adsense_slot_main',
                'adsense_slot_footer',
                'adsense_slot_news',
                'adsense_slot_in_article',
                'adsense_slot_bottom',
            ])
            ->where('setting_value', '1234567890')
            ->update([
                'setting_value' => '',
                'updated_at' => now(),
            ]);

        $this->info('✓ Pengaturan AdSense, ads.txt, dan robots.txt telah disinkronkan di database.');
    }

    // Sinkronisasi ulang artikel berkualitas & pindahkan artikel tipis/berisiko ke status draft
    ArticleContentService::syncDefaultArticles(true);

    if (Schema::hasTable('articles')) {
        $extractedCount = 0;
        $uploadDir = public_path('uploads/articles');
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        // Ekstrak gambar Base64 inline berukuran raksasa dari artikel DB ke file .jpg terkompresi
        $base64Articles = DB::table('articles')
            ->where('content', 'like', '%data:image/%')
            ->get(['id', 'slug', 'content']);

        foreach ($base64Articles as $art) {
            $changed = false;
            $updatedContent = preg_replace_callback(
                '/data:image\/(png|jpeg|jpg|webp|gif);base64,([A-Za-z0-9+\/=\s]+)/i',
                function ($matches) use ($art, $uploadDir, &$changed, &$extractedCount) {
                    $ext = strtolower($matches[1]);
                    $raw = base64_decode(preg_replace('/\s+/', '', $matches[2]), true);
                    if ($raw === false || strlen($raw) < 100) {
                        return $matches[0];
                    }

                    $baseName = 'extracted_' . substr(md5($art->slug . '_' . $matches[2]), 0, 16);
                    if (extension_loaded('gd')) {
                        $src = @imagecreatefromstring($raw);
                        if ($src) {
                            $w = imagesx($src);
                            $h = imagesy($src);
                            $maxW = 1200;
                            if ($w > $maxW) {
                                $newW = $maxW;
                                $newH = (int) round($h * ($maxW / $w));
                                $dst = imagecreatetruecolor($newW, $newH);
                                $white = imagecolorallocate($dst, 255, 255, 255);
                                imagefill($dst, 0, 0, $white);
                                imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
                                $destPath = $uploadDir . '/' . $baseName . '.jpg';
                                imagejpeg($dst, $destPath, 82);
                                imagedestroy($dst);
                            } else {
                                $dst = imagecreatetruecolor($w, $h);
                                $white = imagecolorallocate($dst, 255, 255, 255);
                                imagefill($dst, 0, 0, $white);
                                imagecopy($dst, $src, 0, 0, 0, 0, $w, $h);
                                $destPath = $uploadDir . '/' . $baseName . '.jpg';
                                imagejpeg($dst, $destPath, 82);
                                imagedestroy($dst);
                            }
                            imagedestroy($src);
                            $changed = true;
                            $extractedCount++;
                            return '/uploads/articles/' . $baseName . '.jpg';
                        }
                    }

                    $safeExt = $ext === 'jpeg' ? 'jpg' : $ext;
                    $destPath = $uploadDir . '/' . $baseName . '.' . $safeExt;
                    if (@file_put_contents($destPath, $raw) !== false) {
                        $changed = true;
                        $extractedCount++;
                        return '/uploads/articles/' . $baseName . '.' . $safeExt;
                    }

                    return $matches[0];
                },
                $art->content
            );

            if ($changed && is_string($updatedContent)) {
                DB::table('articles')->where('id', $art->id)->update([
                    'content' => $updatedContent,
                    'updated_at' => now(),
                ]);
            }
        }

        if ($extractedCount > 0) {
            $this->info("✓ Berhasil mengekstrak {$extractedCount} gambar Base64 raksasa menjadi file .jpg ringan.");
        }

        // Perbaiki struktur heading H2 semantik pada artikel manual yang masih memakai <p><strong>...</strong></p>
        $quantum = DB::table('articles')
            ->where('slug', 'cara-kerja-komputer-kuantum-yang-perlu-anda-ketahui-5-mitos-dan-fakta')
            ->first(['id', 'content']);
        if ($quantum && !str_contains($quantum->content, '<h2')) {
            $qContent = preg_replace(
                '/<p[^>]*>\s*<strong>(\d+\.\s*[^<]{5,180})<\/strong>\s*<\/p>/i',
                '<h2>$1</h2>',
                $quantum->content
            );
            if ($qContent !== $quantum->content) {
                DB::table('articles')->where('id', $quantum->id)->update([
                    'content' => $qContent,
                    'updated_at' => now(),
                ]);
                $this->info('✓ Struktur heading <h2> pada artikel Komputer Kuantum dirapikan.');
            }
        }

        $python = DB::table('articles')
            ->where('slug', '5-fakta-fitur-unik-python-yang-mengubah-cara-kita-mengode-panduan-untuk-pemula')
            ->first(['id', 'content']);
        if ($python && !str_contains($python->content, '<h2')) {
            $pyHeadings = [
                'Bukan Sekadar Bahasa Pemula: Python Menggerakkan Raksasa Teknologi Dunia',
                'Fitur Unik Python: Indeks Negatif dan Perkalian String yang Mengejutkan',
                'Tanpa Kurung Kurawal: Indentasi Sebagai Penentu Blok Kode',
                'Jebakan Type Conversion: Mengapa Fungsi input() Selalu Menghasilkan String',
                'Imutabilitas: Mengapa String dan Tuple Didesain Tidak Bisa Diubah',
                'Kesimpulan: Langkah Pertama Anda di Dunia Python',
            ];
            $pContent = $python->content;
            foreach ($pyHeadings as $hd) {
                $quoted = preg_quote($hd, '/');
                $pContent = preg_replace(
                    '/<p[^>]*>\s*(?:<strong>)?' . $quoted . '(?:<\/strong>)?\s*<\/p>/i',
                    '<h2>' . $hd . '</h2>',
                    $pContent
                );
            }
            $pContent = preg_replace(
                '/<p[^>]*>\s*(\d+\.\s*[^<]{4,140}(?:<em>[^<]+<\/em>[^<]*)?)<\/p>/i',
                '<h3>$1</h3>',
                $pContent
            );
            if ($pContent !== $python->content) {
                DB::table('articles')->where('id', $python->id)->update([
                    'content' => $pContent,
                    'updated_at' => now(),
                ]);
                $this->info('✓ Struktur heading <h2> & <h3> pada artikel Fitur Unik Python dirapikan.');
            }
        }

        // Pastikan artikel manual berisiko kebijakan (bypass langganan / Frida / root / sfl.gl) diamankan ke draft
        $riskyCount = DB::table('articles')
            ->where('status', 'published')
            ->where(function ($q) {
                $q->where('slug', 'tips-langganan-google-ai-pro-18-bulan-seharga-0')
                    ->orWhere('content', 'like', '%开通Pro试用叠加.bat%')
                    ->orWhere('content', 'like', '%sfl.gl/VxAIPro%')
                    ->orWhere('content', 'like', '%sfl.gl/mumuvx%');
            })
            ->update([
                'status' => 'draft',
                'is_featured' => false,
                'updated_at' => now(),
            ]);
        if ($riskyCount > 0) {
            $this->info("✓ Berhasil memindahkan {$riskyCount} artikel berisiko kebijakan ke status draft.");
        }

        // Bersihkan sisa tautan shortlink sfl.gl pada artikel CBT yang dipublikasikan
        $cbtSflArticles = DB::table('articles')
            ->where('content', 'like', '%sfl.gl/%')
            ->get(['id', 'content']);
        $cleanedSfl = 0;
        foreach ($cbtSflArticles as $artRow) {
            $newBody = str_replace(
                ['https://sfl.gl/newcbtvx', 'https://sfl.gl/panduan'],
                [
                    'https://drive.google.com/uc?export=download&id=1T2__2er8SYW_FedGOmM_aJSZcdTXEzFq',
                    '/downloads/PANDUAN_CBT_OFFLINE_VICKY_KOROH.pdf',
                ],
                (string) $artRow->content
            );
            if ($newBody !== $artRow->content) {
                DB::table('articles')->where('id', $artRow->id)->update([
                    'content' => $newBody,
                    'updated_at' => now(),
                ]);
                $cleanedSfl++;
            }
        }
        if ($cleanedSfl > 0) {
            $this->info("✓ Berhasil mengganti tautan shortlink sfl.gl menjadi link langsung Google Drive/PDF pada {$cleanedSfl} artikel.");
        }

        $published = DB::table('articles')->where('status', 'published')->count();
        $draft = DB::table('articles')->where('status', 'draft')->count();
        $this->info("✓ Kurasi artikel selesai: {$published} artikel unggulan tayang publik, {$draft} artikel tipis/berisiko diamankan di draft.");
    }

    \App\Services\DownloadResourceService::syncDefaultResources(true);
    if (Schema::hasTable('download_resources')) {
        $dlPub = DB::table('download_resources')->where('status', 'published')->count();
        $this->info("✓ Pusat Unduhan disinkronkan: {$dlPub} paket aplikasi, source code, dan template tayang publik.");
    }

    // Bersihkan pesan spam bot lama di contact_messages secara otomatis
    if (Schema::hasTable('contact_messages')) {
        $purgedSpam = 0;
        $allMsgs = DB::table('contact_messages')->get(['id', 'name', 'email', 'message']);
        foreach ($allMsgs as $m) {
            $check = \App\Services\ContactSpamGuard::inspect((string) $m->name, (string) $m->email, (string) $m->message);
            if ($check['is_spam']) {
                DB::table('contact_messages')->where('id', $m->id)->delete();
                $purgedSpam++;
            }
        }
        if ($purgedSpam > 0) {
            $this->info("✓ Berhasil membersihkan {$purgedSpam} pesan spam bot dari kotak masuk admin.");
        }
    }

    // Normalisasi timestamp masa depan (selisih zona waktu MySQL NOW() vs Laravel UTC) pada visitor_traffic
    if (Schema::hasTable('visitor_traffic')) {
        $futureCount = DB::table('visitor_traffic')->where('visited_at', '>', now()->addMinutes(2))->count();
        if ($futureCount > 0) {
            $diffRow = DB::selectOne('SELECT TIMESTAMPDIFF(SECOND, UTC_TIMESTAMP(), NOW()) as diff_sec');
            $diffSec = (int) ($diffRow->diff_sec ?? 0);
            if ($diffSec > 300 && config('app.timezone') === 'UTC') {
                DB::statement(
                    'UPDATE visitor_traffic SET visited_at = DATE_SUB(visited_at, INTERVAL ? SECOND) WHERE visited_at > ?',
                    [$diffSec, now()->addMinutes(2)->format('Y-m-d H:i:s')]
                );
            } else {
                DB::table('visitor_traffic')->where('visited_at', '>', now())->update(['visited_at' => now()]);
            }
            $this->info("✓ Berhasil menormalisasi {$futureCount} log trafik yang sebelumnya berselisih zona waktu.");
        }
    }

    $this->info('Selesai! Situs siap untuk pemindaian ulang Google Search Console & AdSense.');
})->purpose('Aktifkan verifikasi AdSense, bersihkan slot dummy, favicon, Base64 gambar, robots.txt, dan kurasi artikel berkualitas');

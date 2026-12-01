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
        $published = DB::table('articles')->where('status', 'published')->count();
        $draft = DB::table('articles')->where('status', 'draft')->count();
        $this->info("✓ Kurasi artikel selesai: {$published} artikel unggulan tayang publik, {$draft} artikel tipis/berisiko diamankan di draft.");
    }

    $this->info('Selesai! Situs siap untuk pemindaian ulang Google Search Console & AdSense.');
})->purpose('Aktifkan verifikasi AdSense, bersihkan slot dummy, perbarui robots.txt, dan kurasi artikel berkualitas');

<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\DownloadResource;
use App\Services\ArticleContentService;
use App\Services\ContactSpamGuard;
use App\Services\DownloadResourceService;
use App\Services\PlaygroundChallengeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    private function getSettings()
    {
        if (!Schema::hasTable('global_settings')) {
            return [];
        }
        return DB::table('global_settings')->pluck('setting_value', 'setting_key')->toArray();
    }

    // Halaman Beranda Publik
    public function index()
    {
        ArticleContentService::syncDefaultArticles();
        $settings = $this->getSettings();
        $totalSubmissions = Schema::hasTable('coding_submissions') ? DB::table('coding_submissions')->count() : 0;
        $totalStudents = Schema::hasTable('users') ? DB::table('users')->where('role_id', 3)->count() : 0;
        $totalArticles = Schema::hasTable('articles') ? DB::table('articles')->where('status', 'published')->count() : 0;
        
        $latestArticles = collect();
        $featuredArticle = null;
        if (Schema::hasTable('articles')) {
            $candidates = Article::published()
                ->orderBy('is_featured', 'desc')
                ->orderBy('published_at', 'desc')
                ->limit(16)
                ->get();

            // Prioritaskan artikel mendalam (>= 450 kata) untuk slot sorotan utama agar tidak didominasi pos singkat
            $featuredArticle = $candidates->first(function ($art) {
                return str_word_count(strip_tags((string) ($art->content ?? ''))) >= 450;
            }) ?? $candidates->first();

            if ($featuredArticle) {
                $latestArticles = collect([$featuredArticle])
                    ->merge($candidates->reject(fn ($art) => $art->id === $featuredArticle->id)->take(6))
                    ->values();
            }
        }

        return view('welcome', compact('settings', 'totalSubmissions', 'totalStudents', 'totalArticles', 'latestArticles'));
    }

    // Halaman Profil Penulis & Inovator (Profil Autentik per Penulis)
    public function authorProfile($slug = null)
    {
        ArticleContentService::syncDefaultArticles();
        $settings = $this->getSettings();
        $email = $settings['contact_email'] ?? 'admin@vxai.online';
        $normalizedSlug = $slug ? \Illuminate\Support\Str::slug($slug) : 'vicky-koroh';

        $authorRegistry = [
            'vicky-koroh' => [
                'slug' => 'vicky-koroh',
                'name' => 'Vicky Koroh',
                'initials' => 'VK',
                'badge' => 'Founder & Pendidik Vokasi',
                'title' => 'Pendidik Vokasi Rekayasa Perangkat Lunak & Pengembang Web',
                'role' => 'Founder & Lead Developer VxAI Lab & guru.vxai.online',
                'institution' => 'Jaringan Pendidikan Vokasi SMK, Kupang (NTT)',
                'bio' => 'Pendidik kejuruan dan pengembang full-stack web berbasis di Kupang, Nusa Tenggara Timur (NTT). Fokus utama meliputi pembelajaran pemrograman web untuk siswa SMK, pengembangan aplikasi ujian CBT offline portabel, serta Sistem Perangkat Ajar SMK 2026 (guru.vxai.online) berbasis regulasi Kurikulum Merdeka BSKAP No. 046/H/KR/2025 dan Permendikdasmen No. 13/2025.',
                'skills' => ['HTML5 / CSS3 / JS', 'Laravel & PHP 8.2+', 'Kurikulum Merdeka SMK', 'Sistem Ujian CBT Offline', 'Tailwind CSS', 'Git & GitHub Pages'],
                'show_founder_projects' => true,
                'social' => [
                    'github' => 'https://github.com/Vicky1902-py',
                    'website' => 'https://guru.vxai.online',
                    'email' => $email,
                ],
            ],
            'izak-robinson-koroh' => [
                'slug' => 'izak-robinson-koroh',
                'name' => 'Izak Robinson Koroh',
                'initials' => 'IR',
                'badge' => 'Kontributor Teknis',
                'title' => 'Penulis & Kontributor Artikel Teknologi',
                'role' => 'Kontributor VxAI Coding Lab',
                'institution' => 'VxAI Coding Lab, Kupang (NTT)',
                'bio' => 'Kontributor yang menulis panduan praktis pemrograman Python, arsitektur dan optimasi perangkat keras komputer, serta pengenalan sains komputasi modern bagi pelajar dan pembaca umum.',
                'skills' => ['Python Dasar', 'Perangkat Keras PC', 'Linux & Produktivitas Dev', 'Komputasi Modern'],
                'show_founder_projects' => false,
                'social' => [
                    'github' => null,
                    'website' => null,
                    'email' => $email,
                ],
            ],
            'tim-pengajar-vxai' => [
                'slug' => 'tim-pengajar-vxai',
                'name' => 'Tim Pengajar VxAI',
                'initials' => 'TP',
                'badge' => 'Tim Kurikulum',
                'title' => 'Penyusun Modul Dasar Koding & Latihan Praktik',
                'role' => 'Tim Pengajar VxAI Coding Lab',
                'institution' => 'VxAI Coding Lab',
                'bio' => 'Tim pengajar dan penyusun materi pengantar pemrograman web yang merancang panduan bertahap HTML, CSS, logika algoritma, dan latihan interaktif untuk pemula serta siswa SMK.',
                'skills' => ['HTML5 & CSS3', 'Logika Pemrograman', 'Modul Praktik SMK', 'Evaluasi Kode'],
                'show_founder_projects' => false,
                'social' => [
                    'github' => null,
                    'website' => null,
                    'email' => $email,
                ],
            ],
            'tim-riset-ai-vxai' => [
                'slug' => 'tim-riset-ai-vxai',
                'name' => 'Tim Riset AI VxAI',
                'initials' => 'AI',
                'badge' => 'Redaksi AI',
                'title' => 'Penyusun Materi Literasi & Rekayasa AI',
                'role' => 'Tim Riset AI VxAI Coding Lab',
                'institution' => 'VxAI Coding Lab',
                'bio' => 'Tim redaksi yang membahas dasar-dasar kecerdasan buatan (AI), teknik prompt engineering praktis untuk belajar koding, serta pemanfaatan AI secara etis di dunia pendidikan.',
                'skills' => ['Dasar AI & ML', 'Prompt Engineering', 'Etika AI Pendidikan'],
                'show_founder_projects' => false,
                'social' => [
                    'github' => null,
                    'website' => null,
                    'email' => $email,
                ],
            ],
            'tim-riset-rekayasa-web' => [
                'slug' => 'tim-riset-rekayasa-web',
                'name' => 'Tim Riset Rekayasa Web',
                'initials' => 'RW',
                'badge' => 'Redaksi Web',
                'title' => 'Penyusun Panduan Standar Web & SEO Teknis',
                'role' => 'Tim Riset Rekayasa Web VxAI',
                'institution' => 'VxAI Coding Lab',
                'bio' => 'Tim redaksi yang mengulas standar HTML5 semantik, aksesibilitas web, performa halaman, dan praktik rekayasa frontend modern untuk pelajar dan pengembang pemula.',
                'skills' => ['HTML5 Semantik', 'Aksesibilitas Web', 'SEO Teknis', 'Frontend Modern'],
                'show_founder_projects' => false,
                'social' => [
                    'github' => null,
                    'website' => null,
                    'email' => $email,
                ],
            ],
        ];

        if (!isset($authorRegistry[$normalizedSlug])) {
            abort(404);
        }

        $author = $authorRegistry[$normalizedSlug];

        $articles = collect();
        if (Schema::hasTable('articles')) {
            $articles = Article::published()
                ->orderBy('published_at', 'desc')
                ->get()
                ->filter(function ($art) use ($normalizedSlug) {
                    return \Illuminate\Support\Str::slug($art->author_name ?? 'vicky-koroh') === $normalizedSlug;
                })
                ->values();
        }

        return view('public.author_profile', compact('settings', 'author', 'articles'));
    }

    // Halaman Sertifikat Kelulusan 10 Level & Verifikasi Publik
    public function certificate(Request $request)
    {
        $settings = $this->getSettings();
        $user = Auth::user();
        $searchQuery = trim((string) $request->query('nama', ''));

        $studentName = $searchQuery ?: ($user ? $user->name : 'Siswa Pembelajar VxAI');
        $completedCount = 0;
        $totalChallenges = 10;
        $isQualified = false;
        $verifiedUser = null;

        if (Schema::hasTable('coding_submissions')) {
            if ($user && empty($searchQuery)) {
                // Siswa sedang login melihat sertifikat miliknya sendiri
                $verifiedUser = $user;
                $studentName = $user->name;
                $completedCount = DB::table('coding_submissions')
                    ->where('user_id', $user->id)
                    ->whereNotNull('challenge_id')
                    ->where('challenge_id', '!=', 'eksplorasi_bebas')
                    ->distinct('challenge_id')
                    ->count('challenge_id');
                $isQualified = ($completedCount >= $totalChallenges);
            } elseif (!empty($studentName) && $studentName !== 'Siswa Pembelajar VxAI') {
                // Pencarian verifikasi publik berdasarkan nama / email
                $matchedUser = DB::table('users')
                    ->where('name', 'LIKE', $studentName)
                    ->orWhere('email', $studentName)
                    ->first();

                if ($matchedUser) {
                    $verifiedUser = $matchedUser;
                    $studentName = $matchedUser->name;
                    $completedCount = DB::table('coding_submissions')
                        ->where('user_id', $matchedUser->id)
                        ->whereNotNull('challenge_id')
                        ->where('challenge_id', '!=', 'eksplorasi_bebas')
                        ->distinct('challenge_id')
                        ->count('challenge_id');
                    $isQualified = ($completedCount >= $totalChallenges);
                }
            }
        }

        $certId = 'VXAI-CERT-' . strtoupper(substr(md5($studentName . '2026'), 0, 8));
        $issueDate = now()->translatedFormat('d F Y') ?? now()->format('d M Y');

        return view('public.certificate', compact(
            'settings', 'user', 'studentName', 'certId', 'issueDate',
            'isQualified', 'completedCount', 'totalChallenges', 'verifiedUser'
        ));
    }

    // Halaman Playground Publik
    public function playground(Request $request)
    {
        $settings = $this->getSettings();
        $user = Auth::user();
        $challenges = PlaygroundChallengeService::getActiveChallenges();

        $starterResource = null;
        if ($request->filled('resource')) {
            DownloadResourceService::syncDefaultResources();
            if (Schema::hasTable('download_resources')) {
                $resItem = DownloadResource::published()->where('slug', $request->query('resource'))->first();
                if ($resItem && $resItem->has_playground_code) {
                    $starterResource = [
                        'title' => $resItem->title,
                        'html' => (string) ($resItem->playground_html ?? ''),
                        'css' => (string) ($resItem->playground_css ?? ''),
                        'js' => (string) ($resItem->playground_js ?? ''),
                    ];
                }
            }
        }

        // Pastikan kolom challenge_id & challenge_title ada pada tabel coding_submissions
        try {
            if (Schema::hasTable('coding_submissions')) {
                if (!Schema::hasColumn('coding_submissions', 'challenge_id')) {
                    Schema::table('coding_submissions', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->string('challenge_id', 50)->nullable()->index()->after('user_id');
                    });
                }
                if (!Schema::hasColumn('coding_submissions', 'challenge_title')) {
                    Schema::table('coding_submissions', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->string('challenge_title', 255)->nullable()->after('guest_name');
                    });
                }
            }
        } catch (\Throwable $migErr) {}

        $userSubmissions = collect();
        $completedChallengeMap = [];
        $nextIncompleteChallengeId = !empty($challenges) ? $challenges[0]['id'] : 'html_struktur';

        if ($user && Schema::hasTable('coding_submissions')) {
            $userSubmissions = DB::table('coding_submissions')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            // Peta tantangan yang telah diselesaikan/dikirim oleh siswa
            foreach ($userSubmissions as $sub) {
                $chId = $sub->challenge_id ?? null;
                // Jika challenge_id kosong di data terdahulu, cocokkan lewat challenge_title
                if (empty($chId) && !empty($sub->challenge_title)) {
                    foreach ($challenges as $ch) {
                        if (trim($ch['title']) === trim($sub->challenge_title) || str_contains($sub->challenge_title, $ch['title'])) {
                            $chId = $ch['id'];
                            break;
                        }
                    }
                }

                if ($chId && !isset($completedChallengeMap[$chId])) {
                    $completedChallengeMap[$chId] = [
                        'submission_id' => $sub->id,
                        'challenge_id' => $chId,
                        'challenge_title' => $sub->challenge_title ?? '',
                        'score' => (int) ($sub->score ?? 0),
                        'feedback' => $sub->feedback ?? null,
                        'created_at' => $sub->created_at,
                    ];
                }
            }

            // Temukan level pertama dari 10 tantangan yang BELUM dikerjakan oleh siswa
            $foundIncomplete = false;
            foreach ($challenges as $ch) {
                if (!isset($completedChallengeMap[$ch['id']])) {
                    $nextIncompleteChallengeId = $ch['id'];
                    $foundIncomplete = true;
                    break;
                }
            }

            // Jika semua 10 tantangan sudah selesai dikerjakan, arahkan ke level 10
            if (!$foundIncomplete && !empty($challenges)) {
                $lastChallenge = end($challenges);
                $nextIncompleteChallengeId = $lastChallenge['id'];
            }
        }

        return view('public.playground', compact(
            'settings',
            'user',
            'challenges',
            'userSubmissions',
            'completedChallengeMap',
            'nextIncompleteChallengeId',
            'starterResource'
        ));
    }

    // Endpoint API untuk Siswa melihat riwayat nilai & catatan tugas
    public function myGradesApi()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'submissions' => []], 401);
        }

        $submissions = DB::table('coding_submissions')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(30)
            ->get();

        return response()->json([
            'success' => true,
            'submissions' => $submissions,
            'user' => [
                'name' => $user->name,
                'level' => $user->level,
                'xp' => $user->xp,
            ]
        ]);
    }

    // Halaman Tutorial & Kamus Koding
    public function tutorials()
    {
        $settings = $this->getSettings();
        return view('public.tutorials', compact('settings'));
    }

    // Halaman Legal Wajib AdSense
    public function privacyPolicy()
    {
        $settings = $this->getSettings();
        return view('public.privacy', compact('settings'));
    }

    public function terms()
    {
        $settings = $this->getSettings();
        return view('public.terms', compact('settings'));
    }

    public function about()
    {
        $settings = $this->getSettings();
        return view('public.about', compact('settings'));
    }

    public function contact(Request $request)
    {
        $settings = $this->getSettings();
        $captchaQuestion = ContactSpamGuard::generateChallenge($request);
        return view('public.contact', compact('settings', 'captchaQuestion'));
    }

    public function storeContact(Request $request)
    {
        DownloadResourceService::ensureSchema();

        // Layer 1: Honeypot tersembunyi (manusia tidak pernah mengisi kolom ini; bot otomatis pasti mengisinya)
        if ($request->filled('vx_hp_fax')) {
            return redirect()->route('contact')->with('success', 'Pesan Anda telah diterima. Terima kasih telah menghubungi kami.');
        }

        // Layer 2: Cek kecepatan pengiriman (bot mengirim kurang dari 3 detik sejak form dibuka)
        if (ContactSpamGuard::isSubmittedTooFast($request, 3)) {
            return redirect()->route('contact')
                ->withInput($request->except(['captcha_answer', 'vx_hp_fax']))
                ->withErrors(['message' => 'Pengiriman terlalu cepat atau sesi formulir telah kedaluwarsa. Silakan tunggu sejenak lalu kirim ulang.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email|max:180',
            'topic' => 'required|string|max:120',
            'message' => 'required|string|min:10|max:3000',
            'captcha_answer' => 'required|integer',
        ], [
            'message.min' => 'Pesan minimal 10 karakter agar pengelola dapat memahaminya dengan jelas.',
            'captcha_answer.required' => 'Mohon isi jawaban verifikasi keamanan sederhana terlebih dahulu.',
            'captcha_answer.integer' => 'Jawaban verifikasi keamanan harus berupa angka.',
        ]);

        // Layer 3: Verifikasi hitungan matematika anti-bot
        if (!ContactSpamGuard::verifyChallenge($request)) {
            return redirect()->route('contact')
                ->withInput($request->except(['captcha_answer', 'vx_hp_fax']))
                ->withErrors(['captcha_answer' => 'Jawaban verifikasi keamanan belum tepat. Silakan hitung ulang soal terbaru.']);
        }

        $cleanName = trim(strip_tags($validated['name']));
        $cleanEmail = trim($validated['email']);
        $cleanTopic = trim(strip_tags($validated['topic']));
        $cleanMessage = trim(strip_tags($validated['message']));

        // Layer 4: Deteksi otomatis pesan spam / promosi bot massal
        $spamCheck = ContactSpamGuard::inspect($cleanName, $cleanEmail, $cleanMessage);
        if ($spamCheck['is_spam']) {
            return redirect()->route('contact')
                ->withInput($request->except(['captcha_answer', 'vx_hp_fax']))
                ->withErrors(['message' => 'Pesan tidak dapat dikirim karena terdeteksi sebagai promosi otomatis/spam. Jika Anda pengunjung asli, kurangi tautan eksternal atau hubungi kami via WhatsApp resmi.']);
        }

        if (Schema::hasTable('contact_messages')) {
            ContactMessage::create([
                'name' => $cleanName,
                'email' => $cleanEmail,
                'topic' => $cleanTopic,
                'message' => $cleanMessage,
                'ip_address' => $request->ip(),
                'status' => 'unread',
            ]);
        }

        return redirect()->route('contact')->with('success', 'Pesan Anda berhasil dikirim dan tersimpan di kotak masuk pengelola. Terima kasih telah menghubungi kami!');
    }

    // Endpoint ads.txt dinamis (Google AdSense)
    public function adsTxt()
    {
        $settings = $this->getSettings();
        $content = !empty($settings['ads_txt_content'])
            ? $settings['ads_txt_content']
            : "google.com, pub-3916810451792947, DIRECT, f08c47fec0942fa0";
        
        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    // Endpoint sitemap.xml publik untuk Google Search Console & Mesin Pencari
    public function sitemap()
    {
        $articles = collect();
        if (Schema::hasTable('articles')) {
            $articles = Article::published()->orderBy('updated_at', 'desc')->get();
        }

        $downloads = collect();
        if (Schema::hasTable('download_resources')) {
            $downloads = DownloadResource::published()->orderBy('updated_at', 'desc')->get();
        }

        $latestArticleDate = $articles->max(fn ($a) => $a->updated_at ?? $a->published_at);
        $latestDownloadDate = $downloads->max(fn ($d) => $d->updated_at ?? $d->created_at);
        $homeLastMod = ($latestArticleDate ? \Carbon\Carbon::parse($latestArticleDate)->toAtomString() : '2026-12-19T00:00:00+00:00');
        $downloadsLastMod = ($latestDownloadDate ? \Carbon\Carbon::parse($latestDownloadDate)->toAtomString() : '2026-12-10T00:00:00+00:00');
        $staticLastMod = '2026-12-19T00:00:00+00:00';
        $xml = view('public.sitemap', compact('articles', 'downloads', 'homeLastMod', 'downloadsLastMod', 'staticLastMod'))->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    // Endpoint robots.txt dinamis (Dengan izin eksplisit untuk crawler AdSense & Googlebot)
    public function robotsTxt()
    {
        $settings = $this->getSettings();
        $defaultRobots = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\nDisallow: /guru\nDisallow: /siswa\nDisallow: /migrate-db\nDisallow: /modelc\nDisallow: /public/modelc\nDisallow: /4d\nDisallow: /public/4d\nDisallow: /sertifikat\n\nUser-agent: Mediapartners-Google\nAllow: /\nDisallow: /modelc\nDisallow: /public/modelc\nDisallow: /4d\nDisallow: /public/4d\n\nSitemap: " . url('/sitemap.xml');

        $content = !empty($settings['robots_txt_content']) ? $settings['robots_txt_content'] : $defaultRobots;

        // Pastikan direktori non-editorial (modelc, 4d, sertifikat) selalu terblokir dari indeksasi
        foreach (['/modelc', '/public/modelc', '/4d', '/public/4d', '/sertifikat'] as $blockedPath) {
            if (!str_contains($content, "Disallow: {$blockedPath}")) {
                $content = preg_replace(
                    '/(User-agent:\s*\*\s*\R)/i',
                    "$1Disallow: {$blockedPath}\n",
                    $content,
                    1
                );
            }
        }

        if (!str_contains($content, 'Sitemap:')) {
            $content = rtrim($content) . "\n\nSitemap: " . url('/sitemap.xml');
        }

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    // Verifikasi kepemilikan Google Search Console via file HTML (google{code}.html)
    public function googleVerificationHtml($code)
    {
        return response("google-site-verification: google{$code}.html", 200)
            ->header('Content-Type', 'text/html; charset=utf-8');
    }

    // Submit Kode dari Playground (Mendukung Siswa Login & Pengunjung Tamu)
    // Sanitasi karakter 4-byte (Emoji seperti 🌍) agar aman disimpan di database berbagai charset (latin1 / utf8)
    private function sanitizeCodeForDatabase($text)
    {
        if (empty($text) || !is_string($text)) {
            return '';
        }
        // Konversi karakter 4-byte UTF-8 ke entitas HTML numerik (contoh: 🌍 menjadi &#127757;)
        // Di browser / iframe, entitas ini tetap dirender sempurna sebagai emoji asli tanpa memicu SQLSTATE 1366
        return preg_replace_callback('/[\x{10000}-\x{10FFFF}]/u', function ($match) {
            return '&#' . mb_ord($match[0], 'UTF-8') . ';';
        }, $text);
    }

    public function submitCode(Request $request)
    {
        try {
            $request->validate([
                'html_code' => 'nullable|string|max:100000',
                'css_code' => 'nullable|string|max:100000',
                'js_code' => 'nullable|string|max:100000',
                'guest_name' => 'nullable|string|max:100',
                'challenge_id' => 'nullable|string|max:50',
                'challenge_title' => 'nullable|string|max:255',
                'overwrite' => 'nullable|boolean',
            ]);

            // Coba perbarui charset tabel coding_submissions ke utf8mb4 jika belum & pastikan kolom challenge_id & challenge_title ada
            try {
                DB::statement("ALTER TABLE `coding_submissions` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                DB::statement("ALTER TABLE `coding_submissions` MODIFY `user_id` BIGINT(20) UNSIGNED NULL");
                if (Schema::hasTable('coding_submissions')) {
                    if (!Schema::hasColumn('coding_submissions', 'challenge_id')) {
                        Schema::table('coding_submissions', function (\Illuminate\Database\Schema\Blueprint $table) {
                            $table->string('challenge_id', 50)->nullable()->index()->after('user_id');
                        });
                    }
                    if (!Schema::hasColumn('coding_submissions', 'challenge_title')) {
                        Schema::table('coding_submissions', function (\Illuminate\Database\Schema\Blueprint $table) {
                            $table->string('challenge_title', 255)->nullable()->after('guest_name');
                        });
                    }
                }
            } catch (\Throwable $alterErr) {}

            $user = Auth::user();
            $clientIp = $request->ip() ?: '127.0.0.1';
            $challengeId = trim((string) $request->input('challenge_id', ''));
            $challengeTitle = trim((string) $request->input('challenge_title', ''));
            $isOverwrite = $request->boolean('overwrite');

            // Normalisasi Eksplorasi Bebas & Validasi ID Tantangan Resmi
            $allChallenges = PlaygroundChallengeService::getActiveChallenges();
            $validChallengeIds = array_column($allChallenges, 'id');

            $isFreeExploration = (empty($challengeId) && (empty($challengeTitle) || $challengeTitle === 'Eksplorasi Bebas'))
                || $challengeId === 'eksplorasi_bebas';

            if ($isFreeExploration) {
                $challengeId = 'eksplorasi_bebas';
                $challengeTitle = 'Eksplorasi Bebas';
            } elseif (empty($challengeId) && !empty($challengeTitle)) {
                foreach ($allChallenges as $c) {
                    if (trim($c['title']) === $challengeTitle) {
                        $challengeId = $c['id'];
                        break;
                    }
                }
            }

            // Bersihkan emoji dari string kode agar aman 100% dari error SQLSTATE 1366 Incorrect string value
            $htmlCode = $this->sanitizeCodeForDatabase($request->input('html_code', ''));
            $cssCode = $this->sanitizeCodeForDatabase($request->input('css_code', ''));
            $jsCode = $this->sanitizeCodeForDatabase($request->input('js_code', ''));

            $xpEarned = 0;
            $newLevel = null;
            $newXp = null;

            if ($user) {
                // ========================================================
                // 1. KONDISI SISWA / PENGGUNA TERDAFTAR (LOGIN)
                // ========================================================
                $studentName = $user->name;
                $userId = $user->id;

                // DETEKSI PENDOBELAN TUGAS OLEH SISWA:
                // Cek apakah siswa ini sudah pernah mengirim tugas untuk challenge ini sebelumnya
                $existingQuery = DB::table('coding_submissions')->where('user_id', $userId);
                $existingQuery->where(function($q) use ($challengeId, $challengeTitle) {
                    $q->where('challenge_id', $challengeId);
                    if (!empty($challengeTitle)) {
                        $q->orWhere('challenge_title', $challengeTitle);
                    }
                });
                $existingSubmission = $existingQuery->first();

                // JIKA SUDAH PERNAH DIKERJAKAN & SISWA BELUM MEMILIH OVERWRITE:
                if ($existingSubmission && !$isOverwrite) {
                    return response()->json([
                        'success' => false,
                        'is_duplicate' => true,
                        'challenge_id' => $challengeId ?: $existingSubmission->challenge_id,
                        'challenge_title' => $challengeTitle ?: $existingSubmission->challenge_title,
                        'existing_score' => (int) ($existingSubmission->score ?? 0),
                        'existing_feedback' => $existingSubmission->feedback ?? null,
                        'existing_id' => $existingSubmission->id,
                        'message' => "Level \"{$challengeTitle}\" sudah pernah Anda kerjakan sebelumnya! Silakan pilih apakah ingin beralih ke level berikutnya atau menimpa hasil lama.",
                    ], 409);
                }

                if ($existingSubmission && $isOverwrite) {
                    // SKENARIO A: SISWA MEMILIH MENGULANG LEVEL & MENIMPA HASIL LAMA
                    // Reset score ke 0 dan feedback ke null agar guru menilai ulang
                    // TIDAK ADA PENAMBAHAN XP GANDA agar tidak terjadi exploit/farming XP
                    DB::table('coding_submissions')->where('id', $existingSubmission->id)->update([
                        'challenge_id' => !empty($challengeId) ? $challengeId : $existingSubmission->challenge_id,
                        'challenge_title' => !empty($challengeTitle) ? $challengeTitle : $existingSubmission->challenge_title,
                        'html_code' => $htmlCode,
                        'css_code' => $cssCode,
                        'js_code' => $jsCode,
                        'score' => 0,
                        'feedback' => null,
                        'updated_at' => now(),
                    ]);

                    $currentXp = (int) ($user->xp ?? 0);
                    $newXp = $currentXp;
                    $newLevel = (int) floor($newXp / 100) + 1;
                    $xpEarned = 0; // 0 XP untuk overwrite demi integritas poin

                    $responseMessage = "Hasil koding lama untuk \"{$challengeTitle}\" berhasil diganti! Nilai telah di-reset ke 0 untuk dinilai ulang oleh guru.";

                } else {
                    // SKENARIO B: PERTAMA KALI MENYELESAIKAN LEVEL INI
                    // Poin XP hanya diberikan untuk tantangan resmi yang sah atau eksplorasi pertama
                    $isValidChallenge = in_array($challengeId, $validChallengeIds, true) || $challengeId === 'eksplorasi_bebas';
                    $xpEarned = $isValidChallenge ? 25 : 0;

                    $currentXp = (int) ($user->xp ?? 0);
                    $newXp = $currentXp + $xpEarned;
                    $newLevel = (int) floor($newXp / 100) + 1;

                    if ($xpEarned > 0) {
                        try {
                            DB::table('users')->where('id', $userId)->update([
                                'xp' => $newXp,
                                'level' => $newLevel,
                                'updated_at' => now(),
                            ]);
                        } catch (\Throwable $xpErr) {
                            \Illuminate\Support\Facades\Log::warning('Gagal update XP siswa: ' . $xpErr->getMessage());
                        }
                    }

                    $insertData = [
                        'user_id' => $userId,
                        'challenge_id' => !empty($challengeId) ? $challengeId : null,
                        'guest_name' => $studentName,
                        'challenge_title' => !empty($challengeTitle) ? $challengeTitle : null,
                        'html_code' => $htmlCode,
                        'css_code' => $cssCode,
                        'js_code' => $jsCode,
                        'score' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    if (Schema::hasTable('coding_submissions')) {
                        try {
                            DB::table('coding_submissions')->insert($insertData);
                        } catch (\Throwable $insertErr) {
                            if (is_null($insertData['user_id'])) {
                                $fallbackId = DB::table('users')->value('id') ?? 1;
                                $insertData['user_id'] = $fallbackId;
                            }
                            DB::table('coding_submissions')->insert($insertData);
                        }
                    }

                    $responseMessage = "Luar biasa, {$user->name}! Kode Anda berhasil dikirim ke guru. (+{$xpEarned} XP diperoleh! Total: {$newXp} XP | Level: {$newLevel})";
                }

            } else {
                // ========================================================
                // 2. KONDISI PENGUNJUNG PUBLIK / TAMU (TANPA LOGIN)
                // ========================================================
                $inputGuest = trim((string) $request->input('guest_name', ''));
                $guestDisplayName = !empty($inputGuest) 
                    ? "{$inputGuest} [Tamu - IP: {$clientIp}]" 
                    : "Tamu [IP: {$clientIp}]";

                $insertData = [
                    'user_id' => null,
                    'challenge_id' => !empty($challengeId) ? $challengeId : null,
                    'guest_name' => $guestDisplayName,
                    'challenge_title' => !empty($challengeTitle) ? $challengeTitle : null,
                    'html_code' => $htmlCode,
                    'css_code' => $cssCode,
                    'js_code' => $jsCode,
                    'score' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Schema::hasTable('coding_submissions')) {
                    try {
                        DB::table('coding_submissions')->insert($insertData);
                    } catch (\Throwable $insertErr) {
                        if (is_null($insertData['user_id'])) {
                            $fallbackId = DB::table('users')->value('id') ?? 1;
                            $insertData['user_id'] = $fallbackId;
                        }
                        DB::table('coding_submissions')->insert($insertData);
                    }
                }

                $responseMessage = "Hasil koding Anda berhasil dikirim ke panel guru sebagai {$guestDisplayName}!";
            }

            return response()->json([
                'success' => true,
                'message' => $responseMessage,
                'is_logged_in' => (bool) $user,
                'is_overwrite' => $isOverwrite,
                'xp_earned' => $xpEarned,
                'total_xp' => $newXp,
                'level' => $newLevel,
                'challenge_id' => $challengeId,
                'challenge_title' => $challengeTitle,
            ]);

        } catch (\Throwable $fatalError) {
            \Illuminate\Support\Facades\Log::error('submitCode fatal error: ' . $fatalError->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses kode: ' . $fatalError->getMessage(),
            ], 500);
        }
    }

    // ========================================================
    // PORTAL BERITA & TIPS TEKNOLOGI PUBLIK
    // ========================================================

    // Halaman Index Berita & Artikel
    public function newsIndex(Request $request)
    {
        ArticleContentService::syncDefaultArticles();
        $settings = $this->getSettings();
        
        $query = Article::published();

        // Filter Kategori
        $activeCategory = $request->query('kategori');
        if ($activeCategory && in_array($activeCategory, ['coding', 'web', 'ai', 'teknologi', 'komputer', 'android'])) {
            if ($activeCategory === 'coding' || $activeCategory === 'web') {
                $query->whereIn('category', ['coding', 'web']);
            } else {
                $query->where('category', $activeCategory);
            }
        }

        // Pencarian Kata Kunci
        $searchQuery = $request->query('q');
        if ($searchQuery) {
            $query->where(function($q) use ($searchQuery) {
                $q->where('title', 'like', "%{$searchQuery}%")
                  ->orWhere('summary', 'like', "%{$searchQuery}%")
                  ->orWhere('content', 'like', "%{$searchQuery}%");
            });
        }

        // Artikel Sorotan / Featured Hero (Hanya tampil di halaman 1 tanpa filter pencarian)
        // Prioritaskan artikel mendalam (>= 450 kata) agar sorotan utama selalu bernilai editorial tinggi
        $featuredArticle = null;
        if (!$searchQuery && (!$activeCategory || $activeCategory === 'all') && $request->query('page', 1) == 1) {
            $featuredCandidates = Article::published()
                ->orderBy('is_featured', 'desc')
                ->orderBy('published_at', 'desc')
                ->limit(12)
                ->get();

            $featuredArticle = $featuredCandidates->first(function ($art) {
                return str_word_count(strip_tags((string) ($art->content ?? ''))) >= 450;
            }) ?? $featuredCandidates->first();

            if ($featuredArticle) {
                $query->where('id', '!=', $featuredArticle->id);
            }
        }

        $articles = $query->orderBy('published_at', 'desc')->paginate(9)->withQueryString();

        // Hitung Jumlah per Kategori untuk Pills
        $categoryCounts = [
            'all' => Article::published()->count(),
            'coding' => Article::published()->whereIn('category', ['coding', 'web'])->count(),
            'ai' => Article::published()->where('category', 'ai')->count(),
            'teknologi' => Article::published()->where('category', 'teknologi')->count(),
            'komputer' => Article::published()->where('category', 'komputer')->count(),
            'android' => Article::published()->where('category', 'android')->count(),
        ];

        return view('public.news_index', compact('settings', 'articles', 'featuredArticle', 'activeCategory', 'searchQuery', 'categoryCounts'));
    }

    // Halaman Detail Baca Artikel
    public function newsDetail($slug)
    {
        ArticleContentService::syncDefaultArticles();
        $settings = $this->getSettings();

        // Cari artikel (Super Admin bisa melihat draft jika sedang login)
        $article = Article::where('slug', $slug)->firstOrFail();
        if ($article->status !== 'published') {
            if (!Auth::check() || Auth::user()->role_id !== 1) {
                abort(404);
            }
        }

        // Tambah tayangan (views count) secara real time per sesi pengunjung (murni tanpa rekayasa data dummy)
        $sessionKey = 'viewed_article_' . $article->id;
        if (!session()->has($sessionKey)) {
            $article->increment('views_count');
            session()->put($sessionKey, now()->timestamp);
        }

        // Artikel Terkait di kategori yang sama
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->limit(3)
            ->get();

        if ($relatedArticles->count() < 3) {
            $extraArticles = Article::published()
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $relatedArticles->pluck('id'))
                ->limit(3 - $relatedArticles->count())
                ->get();
            $relatedArticles = $relatedArticles->merge($extraArticles);
        }

        return view('public.news_detail', compact('settings', 'article', 'relatedArticles'));
    }

    // Endpoint Pembuat Gambar Open Graph (WhatsApp, Facebook, Twitter) Berukuran Ideal & Kompresi Ringan (<250KB)
    public function articleOgImage($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        $imageUrl = $article->safe_thumbnail;

        // Direktori cache gambar Open Graph
        $cacheDir = public_path('uploads/articles/cache');
        if (!file_exists($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        $cacheFilename = 'og_' . md5($article->id . '_' . ($article->updated_at?->timestamp ?? 0) . '_' . $article->thumbnail_url) . '.jpg';
        $cachePath = $cacheDir . '/' . $cacheFilename;

        // Jika cache sudah ada dan ukurannya valid (< 280KB)
        if (file_exists($cachePath) && filesize($cachePath) > 0 && filesize($cachePath) < 280 * 1024) {
            return response()->file($cachePath, [
                'Content-Type' => 'image/jpeg',
                'Content-Length' => filesize($cachePath),
                'Cache-Control' => 'public, max-age=604800, immutable',
            ]);
        }

        // Ambil data gambar sumber
        $imageContent = null;
        if (str_starts_with($imageUrl, 'http://') || str_starts_with($imageUrl, 'https://')) {
            $parsedUrl = parse_url($imageUrl);
            // Jika merujuk ke domain sendiri, ambil langsung dari path lokal untuk kecepatan instan
            if (isset($parsedUrl['path'])) {
                $localRel = ltrim($parsedUrl['path'], '/');
                if (file_exists(public_path($localRel))) {
                    $imageContent = @file_get_contents(public_path($localRel));
                }
            }
            if (!$imageContent) {
                $ctx = stream_context_create(['http' => ['timeout' => 4]]);
                $imageContent = @file_get_contents($imageUrl, false, $ctx);
            }
        } else {
            $localPath = public_path(ltrim($imageUrl, '/'));
            if (file_exists($localPath)) {
                $imageContent = @file_get_contents($localPath);
            }
        }

        // Proses dengan GD jika tersedia
        if ($imageContent && extension_loaded('gd')) {
            $srcImg = @imagecreatefromstring($imageContent);
            if ($srcImg) {
                $origW = imagesx($srcImg);
                $origH = imagesy($srcImg);

                // Standar rasio Open Graph WhatsApp & Facebook: 1200 x 630
                $targetW = 1200;
                $targetH = 630;

                $srcRatio = $origW / $origH;
                $targetRatio = $targetW / $targetH;

                if ($srcRatio > $targetRatio) {
                    $cropW = (int) round($origH * $targetRatio);
                    $cropH = $origH;
                    $srcX = (int) round(($origW - $cropW) / 2);
                    $srcY = 0;
                } else {
                    $cropW = $origW;
                    $cropH = (int) round($origW / $targetRatio);
                    $srcX = 0;
                    $srcY = (int) round(($origH - $cropH) / 2);
                }

                $dstImg = imagecreatetruecolor($targetW, $targetH);
                imagecopyresampled($dstImg, $srcImg, 0, 0, $srcX, $srcY, $targetW, $targetH, $cropW, $cropH);

                // Simpan kualitas 75 untuk menjamin ukuran selalu di kisaran 120KB - 200KB (aman di bawah limit 300KB WhatsApp)
                imagejpeg($dstImg, $cachePath, 75);
                imagedestroy($srcImg);
                imagedestroy($dstImg);

                if (file_exists($cachePath)) {
                    return response()->file($cachePath, [
                        'Content-Type' => 'image/jpeg',
                        'Content-Length' => filesize($cachePath),
                        'Cache-Control' => 'public, max-age=604800, immutable',
                    ]);
                }
            }
        }

        // Fallback jika pemrosesan gagal: alihkan ke gambar thumbnail asli
        return redirect($imageUrl);
    }

    // Halaman Papan Peringkat (Leaderboard) Siswa Berbasis XP & Level (Gamifikasi)
    public function leaderboard()
    {
        $settings = $this->getSettings();
        
        $topStudents = collect();
        if (Schema::hasTable('users')) {
            $topStudents = DB::table('users')
                ->where('role_id', 3) // Khusus Siswa
                ->orderBy('xp', 'desc')
                ->orderBy('level', 'desc')
                ->orderBy('id', 'asc')
                ->limit(50)
                ->get(['id', 'name', 'xp', 'level', 'created_at']);
        }

        $totalSubmissions = Schema::hasTable('coding_submissions') ? DB::table('coding_submissions')->count() : 0;
        $totalStudents = Schema::hasTable('users') ? DB::table('users')->where('role_id', 3)->count() : 0;

        return view('public.leaderboard', compact('settings', 'topStudents', 'totalSubmissions', 'totalStudents'));
    }

    // ========================================================
    // PUSAT UNDUHAN APLIKASI, SOURCE CODE & E-BOOK
    // ========================================================

    public function downloadsIndex(Request $request)
    {
        DownloadResourceService::syncDefaultResources();
        $settings = $this->getSettings();

        $activeCategory = $request->query('kategori');
        $searchQuery = trim((string) $request->query('q', ''));

        $query = DownloadResource::published();
        if ($activeCategory && in_array($activeCategory, ['app', 'source_code', 'ebook', 'template'], true)) {
            $query->where('category', $activeCategory);
        }
        if ($searchQuery !== '') {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('title', 'like', "%{$searchQuery}%")
                  ->orWhere('summary', 'like', "%{$searchQuery}%")
                  ->orWhere('description', 'like', "%{$searchQuery}%");
            });
        }

        $resources = $query->orderByDesc('is_featured')->orderByDesc('updated_at')->paginate(9)->withQueryString();

        $categoryCounts = [
            'all' => DownloadResource::published()->count(),
            'app' => DownloadResource::published()->where('category', 'app')->count(),
            'source_code' => DownloadResource::published()->where('category', 'source_code')->count(),
            'ebook' => DownloadResource::published()->where('category', 'ebook')->count(),
            'template' => DownloadResource::published()->where('category', 'template')->count(),
        ];

        return view('public.downloads_index', compact('settings', 'resources', 'activeCategory', 'searchQuery', 'categoryCounts'));
    }

    public function downloadDetail($slug)
    {
        DownloadResourceService::syncDefaultResources();
        $settings = $this->getSettings();

        $resource = DownloadResource::where('slug', $slug)->firstOrFail();
        if ($resource->status !== 'published' && (!Auth::check() || Auth::user()->role_id !== 1)) {
            abort(404);
        }

        $relatedResources = DownloadResource::published()
            ->where('id', '!=', $resource->id)
            ->orderByDesc('downloads_count')
            ->limit(3)
            ->get();

        return view('public.downloads_detail', compact('settings', 'resource', 'relatedResources'));
    }

    public function downloadFile($slug)
    {
        DownloadResourceService::syncDefaultResources();
        $resource = DownloadResource::where('slug', $slug)->firstOrFail();
        if ($resource->status !== 'published' && (!Auth::check() || Auth::user()->role_id !== 1)) {
            abort(404);
        }

        $resource->increment('downloads_count');

        // 1. Jika ada file lokal di public/downloads/...
        if (!empty($resource->file_path)) {
            $rel = ltrim(str_replace(['..', '\\'], ['', '/'], $resource->file_path), '/');
            $fullPath = public_path($rel);
            if (file_exists($fullPath) && is_file($fullPath)) {
                return response()->download($fullPath, basename($fullPath));
            }
        }

        // 2. Jika ada kode starter HTML/CSS/JS, hasilkan bundel HTML siap pakai
        if ($resource->has_playground_code && empty($resource->external_url)) {
            $safeTitle = e($resource->title);
            $htmlBundle = "<!DOCTYPE html>\n<html lang=\"id\">\n<head>\n  <meta charset=\"UTF-8\">\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n  <title>{$safeTitle} - VxAI Coding Lab</title>\n  <style>\n"
                . ($resource->playground_css ?? '')
                . "\n  </style>\n</head>\n<body>\n"
                . ($resource->playground_html ?? '')
                . "\n  <script>\n"
                . ($resource->playground_js ?? '')
                . "\n  </script>\n</body>\n</html>\n";

            $downloadName = \Illuminate\Support\Str::slug($resource->title) . '.html';
            return response($htmlBundle, 200, [
                'Content-Type' => 'text/html; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $downloadName . '"',
            ]);
        }

        // 3. Jika ada tautan eksternal terverifikasi (Google Drive / GitHub Release)
        if (!empty($resource->external_url) && (str_starts_with($resource->external_url, 'https://') || str_starts_with($resource->external_url, 'http://'))) {
            return redirect()->away($resource->external_url);
        }

        return redirect()->route('public.downloads.detail', $resource->slug)->with('error', 'Berkas unduhan belum tersedia untuk item ini.');
    }
}

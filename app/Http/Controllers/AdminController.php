<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\DownloadResource;
use App\Models\PlaygroundChallenge;
use App\Services\ContactSpamGuard;
use App\Services\DownloadResourceService;
use App\Services\PlaygroundChallengeService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function getSettings()
    {
        if (!Schema::hasTable('global_settings')) {
            return [];
        }
        return DB::table('global_settings')->pluck('setting_value', 'setting_key')->toArray();
    }

    // Jalankan migrasi dan penambahan kolom secara otomatis jika ada yang kurang
    private function ensureTablesExist()
    {
        try {
            // 1. Kolom role_id, xp, level di tabel users
            if (Schema::hasTable('users')) {
                Schema::table('users', function (Blueprint $table) {
                    if (!Schema::hasColumn('users', 'role_id')) {
                        $table->unsignedBigInteger('role_id')->default(3)->after('password');
                    }
                    if (!Schema::hasColumn('users', 'xp')) {
                        $table->unsignedInteger('xp')->default(0)->after('role_id');
                    }
                    if (!Schema::hasColumn('users', 'level')) {
                        $table->unsignedInteger('level')->default(1)->after('xp');
                    }
                });
            }

            // 2. Tabel roles
            if (!Schema::hasTable('roles')) {
                Schema::create('roles', function (Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('display_name')->nullable();
                    $table->timestamps();
                });
                DB::table('roles')->insertOrIgnore([
                    ['id' => 1, 'name' => 'Super Admin', 'display_name' => 'Administrator', 'created_at' => now(), 'updated_at' => now()],
                    ['id' => 2, 'name' => 'Guru', 'display_name' => 'Tenaga Pendidik', 'created_at' => now(), 'updated_at' => now()],
                    ['id' => 3, 'name' => 'Siswa', 'display_name' => 'Pelajar / Peserta', 'created_at' => now(), 'updated_at' => now()],
                ]);
            }

            // 3. Tabel global_settings
            if (!Schema::hasTable('global_settings')) {
                Schema::create('global_settings', function (Blueprint $table) {
                    $table->id();
                    $table->string('setting_key')->unique();
                    $table->text('setting_value')->nullable();
                    $table->timestamps();
                });
                DB::table('global_settings')->insertOrIgnore([
                    ['setting_key' => 'app_name', 'setting_value' => 'VxAI Coding Lab', 'created_at' => now(), 'updated_at' => now()],
                    ['setting_key' => 'maintenance_mode', 'setting_value' => 'false', 'created_at' => now(), 'updated_at' => now()],
                    ['setting_key' => 'contact_email', 'setting_value' => 'admin@vxai.online', 'created_at' => now(), 'updated_at' => now()],
                    ['setting_key' => 'robots_txt_content', 'setting_value' => "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\nDisallow: /guru\nDisallow: /siswa\nDisallow: /migrate-db\n\nUser-agent: Mediapartners-Google\nAllow: /\n\nSitemap: https://vxai.online/sitemap.xml", 'created_at' => now(), 'updated_at' => now()],
                ]);
            }

            // 4. Tabel coding_submissions dan kolomnya
            if (!Schema::hasTable('coding_submissions')) {
                Schema::create('coding_submissions', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('challenge_id', 50)->nullable()->index();
                    $table->string('challenge_title', 255)->nullable();
                    $table->string('guest_name')->nullable();
                    $table->longText('html_code')->nullable();
                    $table->longText('css_code')->nullable();
                    $table->longText('js_code')->nullable();
                    $table->integer('score')->nullable()->default(0);
                    $table->text('feedback')->nullable();
                    $table->timestamps();
                });
            } else {
                Schema::table('coding_submissions', function (Blueprint $table) {
                    if (!Schema::hasColumn('coding_submissions', 'challenge_id')) {
                        $table->string('challenge_id', 50)->nullable()->index()->after('user_id');
                    }
                    if (!Schema::hasColumn('coding_submissions', 'challenge_title')) {
                        $table->string('challenge_title', 255)->nullable()->after('guest_name');
                    }
                    if (!Schema::hasColumn('coding_submissions', 'guest_name')) {
                        $table->string('guest_name')->nullable()->after('user_id');
                    }
                    if (!Schema::hasColumn('coding_submissions', 'score')) {
                        $table->integer('score')->nullable()->default(0)->after('js_code');
                    }
                    if (!Schema::hasColumn('coding_submissions', 'feedback')) {
                        $table->text('feedback')->nullable()->after('score');
                    }
                });
            }

            // 5. Tabel visitor_traffic
            if (!Schema::hasTable('visitor_traffic')) {
                Schema::create('visitor_traffic', function (Blueprint $table) {
                    $table->id();
                    $table->string('ip_address', 45)->nullable()->index();
                    $table->string('page_url')->index();
                    $table->string('referer')->nullable();
                    $table->string('device', 20)->default('Desktop');
                    $table->string('browser', 50)->nullable();
                    $table->text('user_agent')->nullable();
                    $table->timestamp('visited_at')->useCurrent()->index();
                });
            }

            // 6. Tabel articles (Portal Berita & Tips Koding, AI, Komputer, Android)
            if (!Schema::hasTable('articles')) {
                Schema::create('articles', function (Blueprint $table) {
                    $table->id();
                    $table->string('title');
                    $table->string('slug')->unique()->index();
                    $table->string('category', 50)->default('coding')->index();
                    $table->text('summary')->nullable();
                    $table->longText('content');
                    $table->string('thumbnail_url')->nullable();
                    $table->unsignedBigInteger('author_id')->nullable()->index();
                    $table->string('author_name')->default('Admin Editorial');
                    $table->unsignedInteger('views_count')->default(0);
                    $table->string('status', 20)->default('published')->index();
                    $table->boolean('is_featured')->default(false)->index();
                    $table->timestamp('published_at')->nullable()->index();
                    $table->timestamps();
                });
            }

            if (Schema::hasTable('articles')) {
                \App\Services\ArticleContentService::syncDefaultArticles();
            }

            // 7. Tabel playground_challenges (Modul Tantangan Koding Berjenjang)
            if (!Schema::hasTable('playground_challenges')) {
                Schema::create('playground_challenges', function (Blueprint $table) {
                    $table->id();
                    $table->string('slug')->unique()->index();
                    $table->string('title');
                    $table->string('level', 30)->default('pemula')->index();
                    $table->string('level_badge')->default('🟢 Pemula (HTML5)');
                    $table->string('category', 50)->default('html')->index();
                    $table->text('desc')->nullable();
                    $table->longText('instructions')->nullable();
                    $table->longText('html_code')->nullable();
                    $table->longText('css_code')->nullable();
                    $table->longText('js_code')->nullable();
                    $table->integer('order_num')->default(1)->index();
                    $table->boolean('is_active')->default(true)->index();
                    $table->timestamps();
                });
            }

            if (Schema::hasTable('playground_challenges')) {
                PlaygroundChallengeService::syncDefaultChallenges();
            }

            // 8. Tabel download_resources & contact_messages
            DownloadResourceService::syncDefaultResources();
        } catch (\Throwable $e) {
            // Tangkap dan abaikan agar request web tidak pernah error fatal
        }
    }

    // Dashboard Utama dengan Metrik Trafik & Submisi Real-Time
    public function dashboard()
    {
        $this->ensureTablesExist();
        $settings = $this->getSettings();
        
        $totalSiswa = Schema::hasTable('users') ? DB::table('users')->where('role_id', 3)->count() : 0;
        $totalGuru = Schema::hasTable('users') ? DB::table('users')->where('role_id', 2)->count() : 0;
        $totalSubmissions = Schema::hasTable('coding_submissions') ? DB::table('coding_submissions')->count() : 0;
        $totalArticles = Schema::hasTable('articles') ? DB::table('articles')->count() : 0;
        $totalChallenges = Schema::hasTable('playground_challenges') ? DB::table('playground_challenges')->count() : 0;
        $totalDownloadItems = Schema::hasTable('download_resources') ? DB::table('download_resources')->count() : 0;
        $totalDownloads = Schema::hasTable('download_resources') ? (int) DB::table('download_resources')->sum('downloads_count') : 0;
        $unreadMessages = Schema::hasTable('contact_messages') ? DB::table('contact_messages')->where('status', 'unread')->count() : 0;

        // 1. Metrik Trafik Pengunjung Real-Time
        $todayVisits = 0;
        $weeklyVisits = 0;
        $totalVisits = 0;
        $onlineVisitors = 0;
        $recentTraffic = collect();
        $topPages = collect();
        $deviceDesktop = 0;
        $deviceMobile = 0;
        $deviceTablet = 0;

        if (Schema::hasTable('visitor_traffic')) {
            $onlineVisitors = DB::table('visitor_traffic')
                ->where('visited_at', '>=', now()->subMinutes(5))
                ->distinct('ip_address')
                ->count('ip_address');

            $todayVisits = DB::table('visitor_traffic')
                ->whereDate('visited_at', now()->toDateString())
                ->count();

            $weeklyVisits = DB::table('visitor_traffic')
                ->where('visited_at', '>=', now()->subDays(7))
                ->count();

            $totalVisits = DB::table('visitor_traffic')->count();

            $recentTraffic = DB::table('visitor_traffic')
                ->orderBy('visited_at', 'desc')
                ->limit(10)
                ->get();

            $topPages = DB::table('visitor_traffic')
                ->select('page_url', DB::raw('count(*) as total'))
                ->groupBy('page_url')
                ->orderByDesc('total')
                ->limit(5)
                ->get();

            $deviceDesktop = DB::table('visitor_traffic')->where('device', 'Desktop')->count();
            $deviceMobile = DB::table('visitor_traffic')->where('device', 'Mobile')->count();
            $deviceTablet = DB::table('visitor_traffic')->where('device', 'Tablet')->count();
        }

        // Tren Kunjungan Harian 7 Hari Terakhir
        $dailyTraffic7Days = [];
        $rawDailyCounts = [];
        if (Schema::hasTable('visitor_traffic')) {
            $rawRows = DB::table('visitor_traffic')
                ->select(DB::raw('DATE(visited_at) as visit_date'), DB::raw('COUNT(*) as total'))
                ->where('visited_at', '>=', now()->subDays(6)->startOfDay())
                ->groupBy(DB::raw('DATE(visited_at)'))
                ->get();
            foreach ($rawRows as $r) {
                $rawDailyCounts[$r->visit_date] = (int) $r->total;
            }
        }
        for ($i = 6; $i >= 0; $i--) {
            $dt = now()->subDays($i);
            $key = $dt->toDateString();
            $dailyTraffic7Days[] = [
                'date' => $dt->format('d/m'),
                'label' => $dt->format('D'),
                'total' => $rawDailyCounts[$key] ?? 0,
            ];
        }

        // 2. Metrik Berita & Tayangan Pembaca Riil (Tanpa Data Dummy)
        $totalArticleViews = 0;
        $topArticles = collect();
        if (Schema::hasTable('articles')) {
            $totalArticleViews = DB::table('articles')->sum('views_count');
            $topArticles = Article::published()
                ->orderByDesc('views_count')
                ->limit(5)
                ->get(['id', 'title', 'slug', 'category', 'views_count', 'thumbnail_url']);
        }

        // 3. Status Perangkat Keras / Server & Resource aaPanel Style
        $diskPath = base_path();
        $diskTotal = @disk_total_space($diskPath) ?: 1;
        $diskFree = @disk_free_space($diskPath) ?: 0;
        $diskUsed = max(0, $diskTotal - $diskFree);
        $diskPercent = min(100, (int) round(($diskUsed / $diskTotal) * 100));
        $diskTotalGb = round($diskTotal / 1024 / 1024 / 1024, 1);
        $diskUsedGb = round($diskUsed / 1024 / 1024 / 1024, 1);
        $diskFreeGb = round($diskFree / 1024 / 1024 / 1024, 1);

        $ramUsedMb = (int) round(memory_get_usage(true) / 1024 / 1024);
        $ramTotalMb = 2048;
        $ramPercent = 18;
        if (@file_exists('/proc/meminfo')) {
            $memData = @file_get_contents('/proc/meminfo');
            if ($memData) {
                preg_match('/MemTotal:\s+(\d+)\s+kB/', $memData, $matchesTotal);
                preg_match('/MemAvailable:\s+(\d+)\s+kB/', $memData, $matchesAvail);
                if (!empty($matchesTotal[1]) && !empty($matchesAvail[1])) {
                    $memTotalKb = (int)$matchesTotal[1];
                    $memAvailKb = (int)$matchesAvail[1];
                    $memUsedKb = $memTotalKb - $memAvailKb;
                    $ramTotalMb = (int) round($memTotalKb / 1024);
                    $ramUsedMb = (int) round($memUsedKb / 1024);
                    $ramPercent = min(100, (int) round(($memUsedKb / $memTotalKb) * 100));
                }
            }
        } else {
            $ramPercent = min(100, max(12, (int) round(($ramUsedMb / 512) * 100)));
        }

        $cpuCores = 1;
        if (@is_readable('/proc/cpuinfo')) {
            $cpuInfo = @file_get_contents('/proc/cpuinfo');
            if ($cpuInfo) {
                $matchedCores = preg_match_all('/^processor\s*:/m', $cpuInfo);
                if ($matchedCores > 0) {
                    $cpuCores = $matchedCores;
                }
            }
        }

        $cpuPercent = 14;
        $loadAvgStr = '0.15, 0.10, 0.05';
        if (function_exists('sys_getloadavg')) {
            $load = @sys_getloadavg();
            if (is_array($load) && isset($load[0])) {
                $cpuPercent = min(100, max(3, (int) round(($load[0] / max(1, $cpuCores)) * 100)));
                $loadAvgStr = number_format($load[0], 2) . ', ' . number_format($load[1] ?? 0.1, 2) . ', ' . number_format($load[2] ?? 0.05, 2) . ($cpuCores > 1 ? " ({$cpuCores}c)" : '');
            }
        }

        $serverOs = php_uname('s') . ' ' . php_uname('r');
        $serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? (PHP_SAPI === 'cli' ? 'CLI / Embedded' : 'Nginx / Apache');
        $phpVersion = PHP_VERSION;
        $dbDriver = config('database.default', 'mysql');

        // Submisi Koding Terbaru (Dengan proteksi kolom guest_name)
        $recentSubmissions = collect();
        if (Schema::hasTable('coding_submissions')) {
            $hasGuestName = Schema::hasColumn('coding_submissions', 'guest_name');
            $nameSelect = $hasGuestName 
                ? 'COALESCE(users.name, coding_submissions.guest_name, "Tamu") as student_name'
                : 'COALESCE(users.name, "Siswa") as student_name';

            $recentSubmissions = DB::table('coding_submissions')
                ->leftJoin('users', 'coding_submissions.user_id', '=', 'users.id')
                ->select('coding_submissions.*', DB::raw($nameSelect))
                ->orderBy('coding_submissions.created_at', 'desc')
                ->limit(5)
                ->get();
        }

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalGuru', 'totalSubmissions', 'totalArticles', 'totalChallenges', 'settings',
            'totalDownloadItems', 'totalDownloads', 'unreadMessages', 'dailyTraffic7Days',
            'todayVisits', 'weeklyVisits', 'totalVisits', 'onlineVisitors', 'recentTraffic',
            'topPages', 'deviceDesktop', 'deviceMobile', 'deviceTablet',
            'totalArticleViews', 'topArticles',
            'diskPercent', 'diskTotalGb', 'diskUsedGb', 'diskFreeGb',
            'ramPercent', 'ramUsedMb', 'ramTotalMb',
            'cpuPercent', 'loadAvgStr',
            'serverOs', 'serverSoftware', 'phpVersion', 'dbDriver',
            'recentSubmissions'
        ));
    }

    // Endpoint khusus untuk memicu migrasi & seed database via klik/URL jika diperlukan
    public function runMigration()
    {
        $this->ensureTablesExist();
        \App\Services\ArticleContentService::syncDefaultArticles(true);
        PlaygroundChallengeService::syncDefaultChallenges(true);

        if (Auth::check() && Auth::user()->role_id === 1) {
            return redirect()->route('admin.dashboard')->with('success', 'Seluruh tabel, struktur database, artikel tutorial, dan modul playground berhasil diperbarui!');
        }

        return response('<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Update Berhasil</title><style>body{font-family:sans-serif;padding:60px 20px;text-align:center;background:#f8fafc;color:#0f172a}h1{color:#16a34a;margin-bottom:12px}p{color:#475569;margin-bottom:24px}a{color:#2563eb;font-weight:bold;text-decoration:none;margin:0 12px;padding:8px 16px;background:#e0e7ff;border-radius:8px}</style></head><body><h1>✅ Sukses! Database, Artikel, & 10 Modul Tantangan Playground Berhasil Disinkronisasi!</h1><p>Seluruh sistem terbaru kini telah aktif dan tersimpan rapi di database.</p><p><a href="/">Kembali ke Beranda</a><a href="/playground">Buka Live Playground</a><a href="/admin">Masuk ke Admin</a></p></body></html>', 200, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    // API Real-Time AJAX untuk Live Monitoring aaPanel Dashboard
    public function liveStatsApi()
    {
        $this->ensureTablesExist();

        $onlineVisitors = 0;
        $todayVisits = 0;
        $totalVisits = 0;
        $recentTraffic = [];

        if (Schema::hasTable('visitor_traffic')) {
            $onlineVisitors = DB::table('visitor_traffic')
                ->where('visited_at', '>=', now()->subMinutes(5))
                ->distinct('ip_address')
                ->count('ip_address');

            $todayVisits = DB::table('visitor_traffic')
                ->whereDate('visited_at', now()->toDateString())
                ->count();

            $totalVisits = DB::table('visitor_traffic')->count();

            $recent = DB::table('visitor_traffic')
                ->orderBy('visited_at', 'desc')
                ->limit(10)
                ->get();

            foreach ($recent as $t) {
                $recentTraffic[] = [
                    'ip' => $t->ip_address,
                    'page' => '/' . ltrim($t->page_url, '/'),
                    'device' => $t->device,
                    'browser' => $t->browser,
                    'time_ago' => \Carbon\Carbon::parse($t->visited_at)->diffForHumans(),
                ];
            }
        }

        $totalArticleViews = Schema::hasTable('articles') ? DB::table('articles')->sum('views_count') : 0;
        $totalSubmissions = Schema::hasTable('coding_submissions') ? DB::table('coding_submissions')->count() : 0;
        $unreadMessages = Schema::hasTable('contact_messages') ? DB::table('contact_messages')->where('status', 'unread')->count() : 0;
        $totalDownloads = Schema::hasTable('download_resources') ? (int) DB::table('download_resources')->sum('downloads_count') : 0;

        return response()->json([
            'online_visitors' => $onlineVisitors,
            'today_visits' => $todayVisits,
            'total_visits' => $totalVisits,
            'total_article_views' => $totalArticleViews,
            'total_submissions' => $totalSubmissions,
            'unread_messages' => $unreadMessages,
            'total_downloads' => $totalDownloads,
            'recent_traffic' => $recentTraffic,
            'timestamp' => now()->format('H:i:s'),
        ]);
    }

    // Bersihkan Cache Konfigurasi, Rute, dan View Laravel
    public function clearCache()
    {
        try {
            Artisan::call('optimize:clear');
            return redirect()->back()->with('success', 'Cache aplikasi, view, konfigurasi, dan rute berhasil dibersihkan!');
        } catch (\Throwable $e) {
            return redirect()->back()->withErrors(['error' => 'Gagal membersihkan cache: ' . $e->getMessage()]);
        }
    }

    // Reset Views Artikel ke 0 agar murni menghitung pembaca asli secara real-time
    public function resetArticleViews()
    {
        if (Schema::hasTable('articles')) {
            DB::table('articles')->update(['views_count' => 0]);
        }
        return redirect()->back()->with('success', 'Semua counter views artikel berhasil di-reset ke 0! Mulai sekarang seluruh tayangan adalah 100% murni pengunjung real-time.');
    }

    // Manajemen Pengguna (Daftar User + Filter Role)
    public function users(Request $request)
    {
        $this->ensureTablesExist();
        
        $users = collect();
        $roleFilter = $request->query('role');
        $roleCounts = ['all' => 0, '1' => 0, '2' => 0, '3' => 0];

        if (Schema::hasTable('users')) {
            $roleCounts['all'] = DB::table('users')->count();
            $roleCounts['1'] = DB::table('users')->where('role_id', 1)->count();
            $roleCounts['2'] = DB::table('users')->where('role_id', 2)->count();
            $roleCounts['3'] = DB::table('users')->where('role_id', 3)->count();

            $query = DB::table('users');
            if (Schema::hasTable('roles')) {
                $query->leftJoin('roles', 'users.role_id', '=', 'roles.id')
                      ->select('users.*', 'roles.name as role_name');
            } else {
                $query->select('users.*', DB::raw('"User" as role_name'));
            }
            if (in_array((string) $roleFilter, ['1', '2', '3'], true)) {
                $query->where('users.role_id', (int) $roleFilter);
            }
            $users = $query->orderBy('users.created_at', 'desc')->get();
        }
            
        $settings = $this->getSettings();
        
        return view('admin.users', compact('users', 'settings', 'roleFilter', 'roleCounts'));
    }
    
    // Formulir Tambah Pengguna Baru
    public function createUser()
    {
        $this->ensureTablesExist();
        $roles = Schema::hasTable('roles') ? DB::table('roles')->get() : collect();
        $settings = $this->getSettings();
        
        return view('admin.users_create', compact('roles', 'settings'));
    }

    // Simpan Pengguna Baru
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role_id' => 'required|integer'
        ], [
            'email.unique' => 'Email atau NISN/NIP ini sudah terdaftar di sistem.',
            'password.min' => 'Password minimal harus 6 karakter.'
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'xp' => 0,
            'level' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.users')->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    // Formulir Edit Pengguna
    public function editUser($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) {
            return redirect()->route('admin.users')->withErrors(['error' => 'Pengguna tidak ditemukan.']);
        }

        $roles = Schema::hasTable('roles') ? DB::table('roles')->get() : collect();
        $settings = $this->getSettings();

        return view('admin.users_edit', compact('user', 'roles', 'settings'));
    }

    // Update Data Pengguna
    public function updateUser(Request $request, $id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) {
            return redirect()->route('admin.users')->withErrors(['error' => 'Pengguna tidak ditemukan.']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email,' . $id,
            'role_id' => 'required|integer',
            'password' => 'nullable|string|min:6',
        ]);

        if (Auth::id() == $id && (int) $request->role_id !== 1) {
            return redirect()->back()->withErrors(['error' => 'Anda tidak dapat mengubah peran akun Anda sendiri menjadi non-admin agar tidak terkunci keluar dari sistem!']);
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        DB::table('users')->where('id', $id)->update($updateData);

        return redirect()->route('admin.users')->with('success', "Data pengguna {$request->name} berhasil diperbarui!");
    }

    // Hapus Pengguna
    public function deleteUser($id)
    {
        if (Auth::id() == $id) {
            return redirect()->route('admin.users')->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif!']);
        }

        $user = DB::table('users')->where('id', $id)->first();
        if ($user) {
            DB::table('users')->where('id', $id)->delete();
            return redirect()->route('admin.users')->with('success', "Pengguna {$user->name} berhasil dihapus dari sistem.");
        }

        return redirect()->route('admin.users')->withErrors(['error' => 'Pengguna tidak ditemukan.']);
    }

    // Pengaturan Global & Konfigurasi Google AdSense
    public function settings()
    {
        $this->ensureTablesExist();
        $settings = $this->getSettings();
        return view('admin.settings', compact('settings'));
    }
    
    public function updateSettings(Request $request)
    {
        $this->ensureTablesExist();

        $request->validate([
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'app_favicon' => 'nullable|mimes:jpeg,png,jpg,gif,svg,ico,webp|max:1024',
        ]);

        $textSettings = $request->except(['_token', 'app_logo', 'app_favicon']);
        foreach ($textSettings as $key => $value) {
            DB::table('global_settings')->updateOrInsert(
                ['setting_key' => $key],
                [
                    'setting_value' => $value,
                    'updated_at' => now()
                ]
            );
        }

        if ($request->hasFile('app_logo')) {
            $logo = $request->file('app_logo');
            $allowedLogoExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $detectedExt = strtolower($logo->extension() ?: $logo->getClientOriginalExtension());
            $logoExt = in_array($detectedExt, $allowedLogoExts, true) ? $detectedExt : 'png';
            $logoName = 'logo_' . time() . '.' . $logoExt;
            $logo->move(public_path('images'), $logoName);
            
            DB::table('global_settings')->updateOrInsert(
                ['setting_key' => 'app_logo'],
                ['setting_value' => 'images/' . $logoName, 'updated_at' => now()]
            );
        }

        if ($request->hasFile('app_favicon')) {
            $favicon = $request->file('app_favicon');
            $allowedFaviconExts = ['ico', 'png', 'jpg', 'jpeg', 'webp', 'gif'];
            $detectedExt = strtolower($favicon->extension() ?: $favicon->getClientOriginalExtension());
            $faviconExt = in_array($detectedExt, $allowedFaviconExts, true) ? $detectedExt : 'ico';
            $faviconName = 'favicon_' . time() . '.' . $faviconExt;
            $favicon->move(public_path('images'), $faviconName);
            
            DB::table('global_settings')->updateOrInsert(
                ['setting_key' => 'app_favicon'],
                ['setting_value' => 'images/' . $faviconName, 'updated_at' => now()]
            );
        }

        return redirect()->back()->with('success', 'Pengaturan Aplikasi & Google AdSense berhasil diperbarui!');
    }
    
    // Import Pengguna Masal dari CSV
    public function importUsers(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|mimes:csv,txt|max:4096',
        ]);

        $file = $request->file('file_csv');
        $handle = fopen($file->getPathname(), "r");
        
        $header = true;
        $count = 0;
        $delimiter = ",";

        $firstLine = fgets($handle);
        if ($firstLine !== false) {
            if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
                $delimiter = ";";
            }
            rewind($handle);
        }

        while (($row = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
            if ($header) { $header = false; continue; }
            
            if (count($row) >= 2 && !empty(trim($row[0])) && !empty(trim($row[1]))) {
                $name = trim($row[0]);
                $email = trim($row[1]);
                $password = isset($row[2]) && trim($row[2]) !== '' ? trim($row[2]) : '12345678';

                DB::table('users')->updateOrInsert(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'password' => Hash::make($password),
                        'role_id' => 3,
                        'xp' => 0,
                        'level' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                );
                $count++;
            }
        }
        fclose($handle);

        return redirect()->back()->with('success', "{$count} Data Siswa berhasil diimpor!");
    }

    // Monitoring Hasil Koding Siswa & Pengunjung (Dengan Filter & Pagination)
    public function submissions(Request $request)
    {
        $this->ensureTablesExist();

        $statusFilter = $request->query('status', 'all');
        $searchQuery = trim((string) $request->query('q', ''));
        $stats = ['all' => 0, 'ungraded' => 0, 'graded' => 0, 'siswa' => 0, 'tamu' => 0];
        $submissions = collect();

        if (Schema::hasTable('coding_submissions')) {
            $stats['all'] = DB::table('coding_submissions')->count();
            $stats['graded'] = DB::table('coding_submissions')->where(function ($q) {
                $q->where('score', '>', 0)->orWhereNotNull('feedback');
            })->count();
            $stats['ungraded'] = max(0, $stats['all'] - $stats['graded']);
            $stats['siswa'] = DB::table('coding_submissions')->whereNotNull('user_id')->where(function ($q) {
                $q->whereNull('guest_name')->orWhere('guest_name', 'not like', '%[Tamu%');
            })->count();
            $stats['tamu'] = max(0, $stats['all'] - $stats['siswa']);

            $query = DB::table('coding_submissions')
                ->leftJoin('users', 'coding_submissions.user_id', '=', 'users.id')
                ->select(
                    'coding_submissions.*',
                    DB::raw('CASE 
                        WHEN coding_submissions.guest_name LIKE "%[Tamu%" THEN coding_submissions.guest_name
                        WHEN users.name IS NOT NULL THEN users.name
                        WHEN coding_submissions.guest_name IS NOT NULL AND coding_submissions.guest_name != "" THEN coding_submissions.guest_name
                        ELSE "Pengunjung Tamu"
                    END as student_name'),
                    DB::raw('CASE
                        WHEN coding_submissions.guest_name LIKE "%[Tamu%" THEN "Pengunjung Publik (Tamu)"
                        WHEN users.email IS NOT NULL THEN users.email
                        ELSE "Pengunjung Publik (Tamu)"
                    END as student_email'),
                    'users.xp as student_xp',
                    'users.level as student_level'
                );

            if ($statusFilter === 'ungraded') {
                $query->where(function ($q) {
                    $q->where('coding_submissions.score', '<=', 0)->orWhereNull('coding_submissions.score');
                })->whereNull('coding_submissions.feedback');
            } elseif ($statusFilter === 'graded') {
                $query->where(function ($q) {
                    $q->where('coding_submissions.score', '>', 0)->orWhereNotNull('coding_submissions.feedback');
                });
            } elseif ($statusFilter === 'siswa') {
                $query->whereNotNull('coding_submissions.user_id')->where(function ($q) {
                    $q->whereNull('coding_submissions.guest_name')->orWhere('coding_submissions.guest_name', 'not like', '%[Tamu%');
                });
            } elseif ($statusFilter === 'tamu') {
                $query->where(function ($q) {
                    $q->whereNull('coding_submissions.user_id')->orWhere('coding_submissions.guest_name', 'like', '%[Tamu%');
                });
            }

            if ($searchQuery !== '') {
                $query->where(function ($q) use ($searchQuery) {
                    $q->where('users.name', 'like', "%{$searchQuery}%")
                      ->orWhere('coding_submissions.guest_name', 'like', "%{$searchQuery}%")
                      ->orWhere('coding_submissions.challenge_title', 'like', "%{$searchQuery}%");
                });
            }

            $submissions = $query->orderBy('coding_submissions.created_at', 'desc')->paginate(20)->withQueryString();
        }
            
        $settings = $this->getSettings();
        return view('admin.submissions', compact('submissions', 'settings', 'statusFilter', 'searchQuery', 'stats'));
    }

    // Ekspor Rekap Nilai Submisi ke CSV
    public function exportSubmissions()
    {
        $this->ensureTablesExist();
        $rows = collect();
        if (Schema::hasTable('coding_submissions')) {
            $rows = DB::table('coding_submissions')
                ->leftJoin('users', 'coding_submissions.user_id', '=', 'users.id')
                ->select(
                    'coding_submissions.id',
                    DB::raw('COALESCE(users.name, coding_submissions.guest_name, "Tamu") as student_name'),
                    DB::raw('COALESCE(users.email, "Tamu") as student_email'),
                    'coding_submissions.challenge_title',
                    'coding_submissions.score',
                    'coding_submissions.feedback',
                    'coding_submissions.created_at'
                )
                ->orderBy('coding_submissions.created_at', 'desc')
                ->get();
        }

        $filename = 'rekap-submisi-vxai-' . now()->format('Ymd-His') . '.csv';
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Nama Pengirim', 'Email / Identitas', 'Tantangan', 'Nilai', 'Catatan Guru', 'Waktu Kirim']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id,
                    $r->student_name,
                    $r->student_email,
                    $r->challenge_title ?? 'Latihan Koding',
                    $r->score ?? 0,
                    $r->feedback ?? '',
                    $r->created_at,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Beri Nilai dan Catatan untuk Hasil Koding
    public function gradeSubmission(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string|max:1000',
        ]);

        if (Schema::hasTable('coding_submissions')) {
            DB::table('coding_submissions')->where('id', $id)->update([
                'score' => $request->score,
                'feedback' => $request->feedback,
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Nilai dan umpan balik berhasil disimpan!');
    }

    // Hapus Satu Hasil Koding & Sesuaikan XP serta Level Siswa
    public function deleteSubmission($id)
    {
        if (!Schema::hasTable('coding_submissions')) {
            return redirect()->back()->with('error', 'Tabel coding_submissions tidak ditemukan.');
        }

        $submission = DB::table('coding_submissions')->where('id', $id)->first();
        if (!$submission) {
            return redirect()->back()->with('error', 'Data submisi tidak ditemukan atau sudah dihapus.');
        }

        $studentName = $submission->guest_name ?? 'Pengguna';
        $challengeTitle = $submission->challenge_title ?? 'Latihan Koding';
        $xpAdjusted = false;
        $newLevel = 1;
        $newXp = 0;

        // 1. Hapus entri dari tabel coding_submissions
        DB::table('coding_submissions')->where('id', $id)->delete();

        // 2. Jika submisi ini milik akun siswa yang terdaftar, sinkronkan ulang XP & Level siswa
        if (!empty($submission->user_id) && Schema::hasTable('users')) {
            $user = DB::table('users')->where('id', $submission->user_id)->first();
            if ($user) {
                $studentName = $user->name;

                // Hitung jumlah submisi koding siswa yang masih tersisa
                $remainingSubmissions = DB::table('coding_submissions')
                    ->where('user_id', $user->id)
                    ->count();

                // Hitung ulang XP (25 XP per submission unik)
                $newXp = $remainingSubmissions * 25;
                $newLevel = max(1, (int) floor($newXp / 100) + 1);

                DB::table('users')->where('id', $user->id)->update([
                    'xp' => $newXp,
                    'level' => $newLevel,
                    'updated_at' => now(),
                ]);

                $xpAdjusted = true;
            }
        }

        $message = "Hasil koding \"{$challengeTitle}\" milik {$studentName} berhasil dihapus.";
        if ($xpAdjusted) {
            $message .= " XP siswa kini disesuaikan menjadi {$newXp} XP (Level {$newLevel}), dan status level pada akun siswa otomatis terhapus / ter-reset.";
        }

        return redirect()->back()->with('success', $message);
    }

    // Reset / Hapus Seluruh Hasil Koding & Kembalikan Level Siswa
    public function deleteAllSubmissions()
    {
        if (!Schema::hasTable('coding_submissions')) {
            return redirect()->back()->with('error', 'Tabel coding_submissions tidak ditemukan.');
        }

        // Ambil seluruh user_id siswa yang memiliki submisi
        $userIds = DB::table('coding_submissions')
            ->whereNotNull('user_id')
            ->distinct()
            ->pluck('user_id')
            ->toArray();

        // Bersihkan seluruh data dari tabel coding_submissions
        DB::table('coding_submissions')->truncate();

        // Reset level dan XP seluruh siswa yang terimbas ke kondisi awal (0 XP, Level 1)
        if (!empty($userIds) && Schema::hasTable('users')) {
            DB::table('users')->whereIn('id', $userIds)->update([
                'xp' => 0,
                'level' => 1,
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Seluruh hasil koding berhasil dibersihkan! Status level dan XP pada akun seluruh siswa telah di-reset ke kondisi awal.');
    }

    // ========================================================
    // MANAJEMEN ARTIKEL & BERITA (CRUD LENGKAP ADMIN)
    // ========================================================

    private function getArticleAuthorChoices(): array
    {
        return [
            'Vicky Koroh',
            'Izak Robinson Koroh',
            'Tim Pengajar VxAI',
            'Tim Riset AI VxAI',
            'Tim Riset Rekayasa Web',
        ];
    }

    private function getLocalArticleGallery(): array
    {
        $dir = public_path('images/articles');
        if (!is_dir($dir)) {
            return [];
        }
        $files = @scandir($dir) ?: [];
        $items = [];
        foreach ($files as $file) {
            if (!preg_match('/\.(jpe?g|png|webp|gif)$/i', $file)) {
                continue;
            }
            $label = ucwords(str_replace(['-', '_', '.jpg', '.jpeg', '.png', '.webp', '.gif'], [' ', ' ', '', '', '', '', ''], $file));
            $items[] = [
                'url' => '/images/articles/' . $file,
                'label' => Str::limit($label, 28),
            ];
        }
        sort($items);
        return $items;
    }

    // Daftar Artikel
    public function articles(Request $request)
    {
        $this->ensureTablesExist();
        $query = Article::query();

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }
        if ($request->filled('status') && in_array($request->status, ['published', 'draft'], true)) {
            $query->where('status', $request->status);
        }
        if ($request->query('featured') === '1') {
            $query->where('is_featured', true);
        }
        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', '%' . $term . '%')
                  ->orWhere('summary', 'like', '%' . $term . '%')
                  ->orWhere('author_name', 'like', '%' . $term . '%');
            });
        }

        $stats = [
            'all' => Article::count(),
            'published' => Article::where('status', 'published')->count(),
            'draft' => Article::where('status', 'draft')->count(),
            'featured' => Article::where('is_featured', true)->count(),
            'views' => (int) Article::sum('views_count'),
        ];

        $articles = $query->orderByDesc('updated_at')->paginate(15)->withQueryString();
        $settings = $this->getSettings();

        return view('admin.articles.index', compact('articles', 'stats', 'settings'));
    }

    // Form Buat Artikel Baru
    public function createArticle()
    {
        $this->ensureTablesExist();
        $settings = $this->getSettings();
        $article = new Article();
        $authorChoices = $this->getArticleAuthorChoices();
        $localGallery = $this->getLocalArticleGallery();
        $downloadResources = Schema::hasTable('download_resources')
            ? DownloadResource::orderByDesc('is_featured')->orderBy('title')->get(['id', 'title', 'slug', 'version', 'file_size', 'extract_password', 'category', 'external_url'])
            : collect();

        return view('admin.articles.form', compact('article', 'settings', 'authorChoices', 'localGallery', 'downloadResources'));
    }

    // Simpan Artikel Baru
    public function storeArticle(Request $request)
    {
        $this->ensureTablesExist();

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'required|string|in:coding,ai,teknologi,komputer,android',
            'author_name' => 'nullable|string|max:120',
            'published_at' => 'nullable|date',
            'summary' => 'nullable|string|max:1000',
            'content' => 'required|string',
            'thumbnail_url' => 'nullable|string|max:1000',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'status' => 'required|in:published,draft',
            'is_featured' => 'nullable|boolean',
        ]);

        $thumbnailUrl = $request->thumbnail_url;
        if ($request->hasFile('thumbnail_file')) {
            $thumbnailUrl = $this->processUploadedThumbnail($request->file('thumbnail_file'));
        }

        if (empty($thumbnailUrl)) {
            $thumbnailUrl = match ($request->category) {
                'coding' => '/images/articles/portfolio-responsif-dark-mode-cover.jpg',
                'ai' => '/images/articles/vibe-coding-vs-engineering-cover.jpg',
                'teknologi' => '/images/articles/git-github-deploy-cover.jpg',
                'komputer' => '/images/articles/optimasi-performa-web-hp-cover.jpg',
                'android' => '/images/articles/js-dom-validasi-form-cover.jpg',
                default => '/images/articles/portfolio-responsif-dark-mode-cover.jpg',
            };
        }

        $baseSlug = $request->filled('slug') ? Str::slug($request->slug) : Str::slug($request->title);
        $slug = $baseSlug !== '' ? $baseSlug : ('artikel-' . time());
        $originalSlug = $slug;
        $counter = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $summary = trim((string) $request->summary);
        if ($summary === '' && !empty($request->content)) {
            $plain = trim(preg_replace('/\[vx-[^\]]+\]|\[\/vx-[^\]]+\]/i', '', strip_tags($request->content)));
            $summary = Str::limit(preg_replace('/\s+/', ' ', $plain), 160);
        }

        $user = Auth::user();
        $authorName = trim((string) $request->input('author_name', ''));
        if ($authorName === '') {
            $authorName = 'Vicky Koroh';
        }
        $publishedAt = $request->filled('published_at')
            ? \Carbon\Carbon::parse($request->published_at)
            : ($request->status === 'published' ? now() : null);

        try {
            $created = Article::create([
                'title' => trim($request->title),
                'slug' => $slug,
                'category' => $request->category,
                'summary' => $summary,
                'content' => $request->content,
                'thumbnail_url' => $thumbnailUrl,
                'author_id' => $user?->id,
                'author_name' => $authorName,
                'views_count' => 0,
                'status' => $request->status,
                'is_featured' => $request->boolean('is_featured'),
                'published_at' => $publishedAt,
            ]);

            if ($request->input('after_save') === 'edit') {
                return redirect()->route('admin.articles.edit', $created->id)->with('success', 'Artikel berhasil disimpan! Anda dapat melanjutkan penyuntingan.');
            }
            return redirect()->route('admin.articles')->with('success', $request->status === 'published' ? 'Artikel berhasil diterbitkan!' : 'Artikel berhasil disimpan sebagai draft.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan artikel: ' . $e->getMessage());
        }
    }

    // Form Edit Artikel
    public function editArticle($id)
    {
        $this->ensureTablesExist();
        $article = Article::findOrFail($id);
        $settings = $this->getSettings();
        $authorChoices = $this->getArticleAuthorChoices();
        $localGallery = $this->getLocalArticleGallery();
        $downloadResources = Schema::hasTable('download_resources')
            ? DownloadResource::orderByDesc('is_featured')->orderBy('title')->get(['id', 'title', 'slug', 'version', 'file_size', 'extract_password', 'category', 'external_url'])
            : collect();

        return view('admin.articles.form', compact('article', 'settings', 'authorChoices', 'localGallery', 'downloadResources'));
    }

    // Perbarui Artikel (Slug lama dipertahankan demi SEO kecuali diubah manual)
    public function updateArticle(Request $request, $id)
    {
        $this->ensureTablesExist();
        $article = Article::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category' => 'required|string|in:coding,ai,teknologi,komputer,android',
            'author_name' => 'nullable|string|max:120',
            'published_at' => 'nullable|date',
            'summary' => 'nullable|string|max:1000',
            'content' => 'required|string',
            'thumbnail_url' => 'nullable|string|max:1000',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'status' => 'required|in:published,draft',
            'is_featured' => 'nullable|boolean',
        ]);

        // Hanya ubah slug jika admin mengaktifkan perubahan slug manual
        if ($request->boolean('unlock_slug') && $request->filled('slug')) {
            $newSlug = Str::slug($request->slug);
            if ($newSlug !== '' && $newSlug !== $article->slug) {
                $originalSlug = $newSlug;
                $counter = 1;
                while (Article::where('slug', $newSlug)->where('id', '!=', $article->id)->exists()) {
                    $newSlug = $originalSlug . '-' . $counter++;
                }
                $article->slug = $newSlug;
            }
        }

        if ($request->hasFile('thumbnail_file')) {
            $article->thumbnail_url = $this->processUploadedThumbnail($request->file('thumbnail_file'));
        } elseif ($request->filled('thumbnail_url')) {
            $article->thumbnail_url = $request->thumbnail_url;
        }

        $summary = trim((string) $request->summary);
        if ($summary === '' && !empty($request->content)) {
            $plain = trim(preg_replace('/\[vx-[^\]]+\]|\[\/vx-[^\]]+\]/i', '', strip_tags($request->content)));
            $summary = Str::limit(preg_replace('/\s+/', ' ', $plain), 160);
        }

        try {
            $article->title = trim($request->title);
            $article->category = $request->category;
            $article->summary = $summary;
            $article->content = $request->content;
            if ($request->filled('author_name')) {
                $article->author_name = trim($request->author_name);
            }
            $article->status = $request->status;
            $article->is_featured = $request->boolean('is_featured');
            if ($request->filled('published_at')) {
                $article->published_at = \Carbon\Carbon::parse($request->published_at);
            } elseif ($request->status === 'published' && !$article->published_at) {
                $article->published_at = now();
            }
            $article->save();

            if ($request->input('after_save') === 'edit') {
                return redirect()->route('admin.articles.edit', $article->id)->with('success', 'Perubahan artikel berhasil disimpan!');
            }
            return redirect()->route('admin.articles')->with('success', 'Artikel berhasil diperbarui!');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui artikel: ' . $e->getMessage());
        }
    }

    // Upload Gambar Inline untuk Isi Artikel (Anti Base64)
    public function uploadArticleImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        try {
            $url = $this->processUploadedThumbnail($request->file('image'));
            return response()->json([
                'success' => true,
                'url' => $url,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah gambar: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Toggle Cepat Status Tayang <-> Draft
    public function toggleArticleStatus($id)
    {
        $this->ensureTablesExist();
        $article = Article::findOrFail($id);
        $article->status = $article->status === 'published' ? 'draft' : 'published';
        if ($article->status === 'published' && !$article->published_at) {
            $article->published_at = now();
        }
        if ($article->status === 'draft') {
            $article->is_featured = false;
        }
        $article->save();

        return redirect()->back()->with('success', $article->status === 'published'
            ? "Artikel \"{$article->title}\" sekarang tayang publik."
            : "Artikel \"{$article->title}\" dipindahkan ke draft.");
    }

    // Toggle Cepat Artikel Sorotan (Featured)
    public function toggleArticleFeatured($id)
    {
        $this->ensureTablesExist();
        $article = Article::findOrFail($id);
        $article->is_featured = !$article->is_featured;
        $article->save();

        return redirect()->back()->with('success', $article->is_featured
            ? "Artikel \"{$article->title}\" ditandai sebagai sorotan."
            : "Status sorotan dihapus dari \"{$article->title}\".");
    }

    // Aksi Massal pada Daftar Artikel
    public function bulkArticleAction(Request $request)
    {
        $this->ensureTablesExist();
        $ids = array_filter(array_map('intval', (array) $request->input('ids', [])));
        $action = (string) $request->input('action', '');

        if (empty($ids)) {
            return redirect()->back()->withErrors(['error' => 'Pilih minimal satu artikel terlebih dahulu.']);
        }

        if ($action === 'publish') {
            Article::whereIn('id', $ids)->update(['status' => 'published', 'updated_at' => now()]);
            return redirect()->back()->with('success', count($ids) . ' artikel berhasil ditayangkan.');
        } elseif ($action === 'draft') {
            Article::whereIn('id', $ids)->update(['status' => 'draft', 'is_featured' => false, 'updated_at' => now()]);
            return redirect()->back()->with('success', count($ids) . ' artikel berhasil dipindahkan ke draft.');
        } elseif ($action === 'delete') {
            Article::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', count($ids) . ' artikel berhasil dihapus.');
        }

        return redirect()->back()->withErrors(['error' => 'Aksi massal tidak valid.']);
    }

    // Hapus Artikel
    public function deleteArticle($id)
    {
        $this->ensureTablesExist();
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->route('admin.articles')->with('success', 'Artikel berhasil dihapus!');
    }

    // Seeder Konten Awal Berkualitas Tinggi untuk Persetujuan AdSense & SEO
    private function seedInitialArticles()
    {
        \App\Services\ArticleContentService::syncDefaultArticles(true);
    }

    // ========================================================
    // MANAJEMEN MODUL PLAYGROUND & TANTANGAN KODING (CRUD)
    // ========================================================

    // Daftar Modul Tantangan Koding
    public function playgroundChallenges(Request $request)
    {
        $this->ensureTablesExist();

        $query = PlaygroundChallenge::query();

        // Filter Level
        if ($request->filled('level') && $request->level !== 'all') {
            $query->where('level', $request->level);
        }

        // Filter Kategori
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Pencarian Judul
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $challenges = $query->orderBy('order_num', 'asc')->orderBy('id', 'asc')->paginate(15);
        $settings = $this->getSettings();
        
        $counts = [
            'total' => PlaygroundChallenge::count(),
            'pemula' => PlaygroundChallenge::where('level', 'pemula')->count(),
            'menengah' => PlaygroundChallenge::where('level', 'menengah')->count(),
            'mahir' => PlaygroundChallenge::where('level', 'mahir')->count(),
            'active' => PlaygroundChallenge::where('is_active', true)->count(),
        ];

        return view('admin.playground.index', compact('challenges', 'settings', 'counts'));
    }

    // Formulir Tambah Modul Tantangan Koding
    public function createPlaygroundChallenge()
    {
        $this->ensureTablesExist();
        $settings = $this->getSettings();
        $templates = PlaygroundChallengeService::getStarterTemplates();
        $challenge = null;
        $nextOrder = (PlaygroundChallenge::max('order_num') ?? 0) + 1;

        return view('admin.playground.form', compact('settings', 'templates', 'challenge', 'nextOrder'));
    }

    // Simpan Modul Tantangan Koding Baru
    public function storePlaygroundChallenge(Request $request)
    {
        $this->ensureTablesExist();

        $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|in:pemula,menengah,mahir',
            'category' => 'required|string|max:50',
            'level_badge' => 'nullable|string|max:100',
            'desc' => 'nullable|string|max:1000',
            'instructions' => 'nullable|string',
            'html_code' => 'nullable|string',
            'css_code' => 'nullable|string',
            'js_code' => 'nullable|string',
            'order_num' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        // Buat slug unik
        $baseSlug = Str::slug($request->title, '_');
        $slug = $baseSlug ?: 'latihan_' . time();
        $counter = 1;
        while (PlaygroundChallenge::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '_' . $counter++;
        }

        // Tentukan level_badge otomatis jika kosong
        $levelBadge = $request->level_badge;
        if (empty($levelBadge)) {
            $levelBadge = match ($request->level) {
                'pemula' => '🟢 Pemula (' . strtoupper($request->category) . ')',
                'menengah' => '🔵 Menengah (' . strtoupper($request->category) . ')',
                'mahir' => '🟣 Mahir (' . strtoupper($request->category) . ')',
                default => '⚪ ' . ucfirst($request->level),
            };
        }

        // Parsing instruksi baris per baris menjadi array
        $instructions = [];
        if ($request->filled('instructions')) {
            $lines = explode("\n", str_replace("\r", "", $request->instructions));
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    $instructions[] = $trimmed;
                }
            }
        }

        $challenge = new PlaygroundChallenge();
        $challenge->slug = $slug;
        $challenge->title = $request->title;
        $challenge->level = $request->level;
        $challenge->level_badge = $levelBadge;
        $challenge->category = $request->category;
        $challenge->desc = $request->desc;
        $challenge->instructions = $instructions;
        $challenge->html_code = $request->html_code ?? '';
        $challenge->css_code = $request->css_code ?? '';
        $challenge->js_code = $request->js_code ?? '';
        $challenge->order_num = $request->order_num ?? ((PlaygroundChallenge::max('order_num') ?? 0) + 1);
        $challenge->is_active = $request->boolean('is_active', true);
        $challenge->save();

        return redirect()->route('admin.playground')->with('success', "Modul latihan '{$challenge->title}' berhasil ditambahkan ke Playground!");
    }

    // Formulir Edit Modul Tantangan Koding
    public function editPlaygroundChallenge($id)
    {
        $this->ensureTablesExist();
        $challenge = PlaygroundChallenge::findOrFail($id);
        $settings = $this->getSettings();
        $templates = PlaygroundChallengeService::getStarterTemplates();
        $nextOrder = $challenge->order_num;

        return view('admin.playground.form', compact('settings', 'templates', 'challenge', 'nextOrder'));
    }

    // Update Modul Tantangan Koding
    public function updatePlaygroundChallenge(Request $request, $id)
    {
        $this->ensureTablesExist();
        $challenge = PlaygroundChallenge::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|in:pemula,menengah,mahir',
            'category' => 'required|string|max:50',
            'level_badge' => 'nullable|string|max:100',
            'desc' => 'nullable|string|max:1000',
            'instructions' => 'nullable|string',
            'html_code' => 'nullable|string',
            'css_code' => 'nullable|string',
            'js_code' => 'nullable|string',
            'order_num' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        // Tentukan level_badge jika kosong
        $levelBadge = $request->level_badge;
        if (empty($levelBadge)) {
            $levelBadge = match ($request->level) {
                'pemula' => '🟢 Pemula (' . strtoupper($request->category) . ')',
                'menengah' => '🔵 Menengah (' . strtoupper($request->category) . ')',
                'mahir' => '🟣 Mahir (' . strtoupper($request->category) . ')',
                default => '⚪ ' . ucfirst($request->level),
            };
        }

        // Parsing instruksi baris per baris menjadi array
        $instructions = [];
        if ($request->filled('instructions')) {
            $lines = explode("\n", str_replace("\r", "", $request->instructions));
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    $instructions[] = $trimmed;
                }
            }
        }

        $challenge->title = $request->title;
        $challenge->level = $request->level;
        $challenge->level_badge = $levelBadge;
        $challenge->category = $request->category;
        $challenge->desc = $request->desc;
        $challenge->instructions = $instructions;
        $challenge->html_code = $request->html_code ?? '';
        $challenge->css_code = $request->css_code ?? '';
        $challenge->js_code = $request->js_code ?? '';
        $challenge->order_num = $request->order_num ?? $challenge->order_num;
        $challenge->is_active = $request->boolean('is_active');
        $challenge->save();

        return redirect()->route('admin.playground')->with('success', "Modul latihan '{$challenge->title}' berhasil diperbarui!");
    }

    // Hapus Modul Tantangan
    public function deletePlaygroundChallenge($id)
    {
        $this->ensureTablesExist();
        $challenge = PlaygroundChallenge::findOrFail($id);
        $title = $challenge->title;
        $challenge->delete();

        return redirect()->route('admin.playground')->with('success', "Modul latihan '{$title}' berhasil dihapus!");
    }

    // Toggle Status Aktif / Nonaktif
    public function togglePlaygroundChallenge($id)
    {
        $this->ensureTablesExist();
        $challenge = PlaygroundChallenge::findOrFail($id);
        $challenge->is_active = !$challenge->is_active;
        $challenge->save();

        $status = $challenge->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Modul latihan '{$challenge->title}' berhasil {$status}!");
    }

    // Reset ke 10 Tantangan Bawaan Default
    public function resetDefaultPlaygroundChallenges()
    {
        $this->ensureTablesExist();
        PlaygroundChallengeService::syncDefaultChallenges(true);

        return redirect()->route('admin.playground')->with('success', 'Berhasil mereset seluruh modul latihan ke 10 tantangan bawaan lengkap!');
    }

    // Helper penyimpanan dan optimasi gambar sampul artikel ke standard JPEG (<250KB)
    private function processUploadedThumbnail($file): string
    {
        $uploadDir = public_path('uploads/articles');
        if (!file_exists($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        $filename = 'thumb_' . time() . '_' . Str::random(8) . '.jpg';
        $destPath = $uploadDir . '/' . $filename;
        $saved = false;

        if (extension_loaded('gd')) {
            $raw = @file_get_contents($file->getPathname());
            if ($raw) {
                $src = @imagecreatefromstring($raw);
                if ($src) {
                    $w = imagesx($src);
                    $h = imagesy($src);
                    $maxW = 1200;
                    if ($w > $maxW) {
                        $newW = $maxW;
                        $newH = (int) round($h * ($maxW / $w));
                        $dst = imagecreatetruecolor($newW, $newH);
                        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
                        imagejpeg($dst, $destPath, 80);
                        imagedestroy($dst);
                    } else {
                        imagejpeg($src, $destPath, 80);
                    }
                    imagedestroy($src);
                    $saved = true;
                }
            }
        }

        if (!$saved) {
            $allowedImgExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $detectedExt = strtolower($file->extension() ?: $file->getClientOriginalExtension());
            $fallbackExt = in_array($detectedExt, $allowedImgExts, true) ? $detectedExt : 'jpg';
            $filename = 'thumb_' . time() . '_' . Str::random(8) . '.' . $fallbackExt;
            $file->move($uploadDir, $filename);
        }

        return '/uploads/articles/' . $filename;
    }

    // ========================================================
    // MANAJEMEN PUSAT UNDUHAN (APLIKASI, SOURCE CODE, E-BOOK)
    // ========================================================

    public function downloads(Request $request)
    {
        $this->ensureTablesExist();
        $query = DownloadResource::query();
        if ($request->filled('kategori') && $request->kategori !== 'all') {
            $query->where('category', $request->kategori);
        }
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        $resources = $query->orderByDesc('is_featured')->orderByDesc('created_at')->paginate(15)->withQueryString();
        $settings = $this->getSettings();

        return view('admin.downloads.index', compact('resources', 'settings'));
    }

    public function createDownload()
    {
        $this->ensureTablesExist();
        $resource = new DownloadResource();
        $settings = $this->getSettings();

        return view('admin.downloads.form', compact('resource', 'settings'));
    }

    public function storeDownload(Request $request)
    {
        $this->ensureTablesExist();
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:app,source_code,ebook,template',
            'version' => 'nullable|string|max:40',
            'file_size' => 'nullable|string|max:40',
            'resource_file' => 'nullable|file|mimes:zip,pdf,html,htm,txt,rar,7z|max:51200',
            'external_url' => 'nullable|string|max:1000',
            'demo_url' => 'nullable|string|max:1000',
            'thumbnail_url' => 'nullable|string|max:1000',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'extract_password' => 'nullable|string|max:100',
            'summary' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'playground_html' => 'nullable|string',
            'playground_css' => 'nullable|string',
            'playground_js' => 'nullable|string',
            'status' => 'required|in:published,draft',
        ]);

        $slug = Str::slug($request->title) ?: ('resource-' . time());
        $origSlug = $slug;
        $i = 1;
        while (DownloadResource::where('slug', $slug)->exists()) {
            $slug = $origSlug . '-' . $i++;
        }

        $filePath = null;
        $fileSize = trim((string) $request->file_size);
        if ($request->hasFile('resource_file')) {
            $uploaded = $request->file('resource_file');
            $bytes = $uploaded->getSize();
            if ($fileSize === '' && $bytes > 0) {
                $fileSize = $bytes >= 1048576
                    ? number_format($bytes / 1048576, 1) . ' MB'
                    : max(1, (int) round($bytes / 1024)) . ' KB';
            }
            $dlDir = public_path('downloads');
            if (!file_exists($dlDir)) {
                @mkdir($dlDir, 0755, true);
            }
            $ext = strtolower($uploaded->getClientOriginalExtension() ?: 'zip');
            $filename = $slug . '-' . time() . '.' . $ext;
            $uploaded->move($dlDir, $filename);
            $filePath = '/downloads/' . $filename;
        }

        $thumbUrl = $request->thumbnail_url;
        if ($request->hasFile('thumbnail_file')) {
            $thumbUrl = $this->processUploadedThumbnail($request->file('thumbnail_file'));
        }

        DownloadResource::create([
            'title' => $request->title,
            'slug' => $slug,
            'category' => $request->category,
            'version' => $request->version ?: 'v1.0',
            'file_size' => $fileSize ?: null,
            'file_path' => $filePath,
            'external_url' => $request->external_url ?: null,
            'demo_url' => $request->demo_url ?: null,
            'thumbnail_url' => $thumbUrl ?: null,
            'extract_password' => $request->extract_password ?: null,
            'summary' => $request->summary ?: Str::limit(strip_tags((string) $request->description), 160),
            'description' => $request->description,
            'playground_html' => $request->playground_html,
            'playground_css' => $request->playground_css,
            'playground_js' => $request->playground_js,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $request->status,
        ]);

        return redirect()->route('admin.downloads')->with('success', 'Item Pusat Unduhan berhasil ditambahkan!');
    }

    public function editDownload($id)
    {
        $this->ensureTablesExist();
        $resource = DownloadResource::findOrFail($id);
        $settings = $this->getSettings();

        return view('admin.downloads.form', compact('resource', 'settings'));
    }

    public function updateDownload(Request $request, $id)
    {
        $this->ensureTablesExist();
        $resource = DownloadResource::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:app,source_code,ebook,template',
            'version' => 'nullable|string|max:40',
            'file_size' => 'nullable|string|max:40',
            'resource_file' => 'nullable|file|mimes:zip,pdf,html,htm,txt,rar,7z|max:51200',
            'external_url' => 'nullable|string|max:1000',
            'demo_url' => 'nullable|string|max:1000',
            'thumbnail_url' => 'nullable|string|max:1000',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'extract_password' => 'nullable|string|max:100',
            'summary' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'playground_html' => 'nullable|string',
            'playground_css' => 'nullable|string',
            'playground_js' => 'nullable|string',
            'status' => 'required|in:published,draft',
        ]);

        $fileSize = trim((string) $request->file_size);
        if ($request->hasFile('resource_file')) {
            $uploaded = $request->file('resource_file');
            $bytes = $uploaded->getSize();
            if ($fileSize === '' && $bytes > 0) {
                $fileSize = $bytes >= 1048576
                    ? number_format($bytes / 1048576, 1) . ' MB'
                    : max(1, (int) round($bytes / 1024)) . ' KB';
            }
            $dlDir = public_path('downloads');
            if (!file_exists($dlDir)) {
                @mkdir($dlDir, 0755, true);
            }
            $ext = strtolower($uploaded->getClientOriginalExtension() ?: 'zip');
            $filename = $resource->slug . '-' . time() . '.' . $ext;
            $uploaded->move($dlDir, $filename);
            $resource->file_path = '/downloads/' . $filename;
        }

        if ($request->hasFile('thumbnail_file')) {
            $resource->thumbnail_url = $this->processUploadedThumbnail($request->file('thumbnail_file'));
        } elseif ($request->filled('thumbnail_url')) {
            $resource->thumbnail_url = $request->thumbnail_url;
        }

        $resource->title = $request->title;
        $resource->category = $request->category;
        $resource->version = $request->version ?: 'v1.0';
        $resource->file_size = $fileSize ?: $resource->file_size;
        $resource->external_url = $request->external_url ?: null;
        $resource->demo_url = $request->demo_url ?: null;
        $resource->extract_password = $request->extract_password ?: null;
        $resource->summary = $request->summary ?: Str::limit(strip_tags((string) $request->description), 160);
        $resource->description = $request->description;
        $resource->playground_html = $request->playground_html;
        $resource->playground_css = $request->playground_css;
        $resource->playground_js = $request->playground_js;
        $resource->is_featured = $request->boolean('is_featured');
        $resource->status = $request->status;
        $resource->save();

        return redirect()->route('admin.downloads')->with('success', 'Item Pusat Unduhan berhasil diperbarui!');
    }

    public function deleteDownload($id)
    {
        $this->ensureTablesExist();
        $resource = DownloadResource::findOrFail($id);
        $resource->delete();

        return redirect()->route('admin.downloads')->with('success', 'Item unduhan berhasil dihapus!');
    }

    // ========================================================
    // KOTAK MASUK PESAN KONTAK PENGUNJUNG
    // ========================================================

    public function messages(Request $request)
    {
        $this->ensureTablesExist();
        $statusFilter = $request->query('status', 'all');

        $allLight = ContactMessage::select(['id', 'name', 'email', 'message', 'status'])->get();
        $spamIds = [];
        foreach ($allLight as $item) {
            $check = ContactSpamGuard::inspect((string) $item->name, (string) $item->email, (string) $item->message);
            if ($check['is_spam']) {
                $spamIds[] = $item->id;
            }
        }

        $query = ContactMessage::query();
        if (in_array($statusFilter, ['unread', 'read', 'replied'], true)) {
            $query->where('status', $statusFilter);
        } elseif ($statusFilter === 'spam') {
            if (!empty($spamIds)) {
                $query->whereIn('id', $spamIds);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $messages = $query->orderByRaw("CASE WHEN status = 'unread' THEN 0 ELSE 1 END")->orderByDesc('created_at')->paginate(15)->withQueryString();
        $messages->getCollection()->transform(function ($msg) {
            $msg->spam_check = ContactSpamGuard::inspect((string) $msg->name, (string) $msg->email, (string) $msg->message);
            return $msg;
        });

        $counts = [
            'all' => $allLight->count(),
            'unread' => $allLight->where('status', 'unread')->count(),
            'replied' => $allLight->where('status', 'replied')->count(),
            'spam' => count($spamIds),
        ];
        $settings = $this->getSettings();

        return view('admin.messages.index', compact('messages', 'counts', 'statusFilter', 'settings'));
    }

    public function deleteAllSpamMessages()
    {
        $this->ensureTablesExist();
        $deleted = 0;
        foreach (ContactMessage::all(['id', 'name', 'email', 'message']) as $item) {
            $check = ContactSpamGuard::inspect((string) $item->name, (string) $item->email, (string) $item->message);
            if ($check['is_spam']) {
                ContactMessage::where('id', $item->id)->delete();
                $deleted++;
            }
        }

        return redirect()->route('admin.messages')->with('success', "Berhasil membersihkan {$deleted} pesan spam otomatis dari kotak masuk.");
    }

    public function bulkDeleteMessages(Request $request)
    {
        $this->ensureTablesExist();
        $ids = array_filter(array_map('intval', (array) $request->input('ids', [])));
        if (empty($ids)) {
            return redirect()->back()->withErrors(['error' => 'Pilih minimal satu pesan untuk dihapus.']);
        }

        $deleted = ContactMessage::whereIn('id', $ids)->delete();
        return redirect()->back()->with('success', "Berhasil menghapus {$deleted} pesan terpilih.");
    }

    public function updateMessageStatus(Request $request, $id)
    {
        $this->ensureTablesExist();
        $msg = ContactMessage::findOrFail($id);
        $request->validate(['status' => 'required|in:unread,read,replied']);
        $msg->status = $request->status;
        if ($request->filled('admin_notes')) {
            $msg->admin_notes = $request->admin_notes;
        }
        $msg->save();

        return redirect()->back()->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function deleteMessage($id)
    {
        $this->ensureTablesExist();
        $msg = ContactMessage::findOrFail($id);
        $msg->delete();

        return redirect()->back()->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
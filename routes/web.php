<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. RUTE AKSES PUBLIK & GOOGLE ADSENSE
|--------------------------------------------------------------------------
| Semua rute ini dapat diakses secara publik oleh siapa saja tanpa login,
| mendukung crawler Google untuk persetujuan Google AdSense & SEO organik.
*/

// Beranda Utama
Route::get('/', [PublicController::class, 'index'])->name('home');

// Live Coding Playground Publik
Route::get('/playground', [PublicController::class, 'playground'])->name('public.playground');
Route::post('/playground/submit', [PublicController::class, 'submitCode'])->middleware('throttle:10,1')->name('public.playground.submit');
Route::get('/playground/my-grades', [PublicController::class, 'myGradesApi'])->name('public.playground.grades');

// Papan Peringkat Siswa Berbasis XP & Level (Gamifikasi)
Route::get('/leaderboard', [PublicController::class, 'leaderboard'])->name('public.leaderboard');

// Panduan & Pembelajaran Koding Interaktif
Route::get('/belajar', [PublicController::class, 'tutorials'])->name('public.learning');
Route::redirect('/panduan', '/belajar', 301)->name('public.tutorials');

// Halaman Profil Penulis & Inovator (E-E-A-T AdSense)
Route::get('/penulis/{slug?}', [PublicController::class, 'authorProfile'])->name('public.author');

// Halaman Sertifikat Kelulusan 10 Level & Verifikasi Publik
Route::get('/sertifikat', [PublicController::class, 'certificate'])->name('public.certificate');

// Portal Berita & Tips Koding, AI, Komputer, Android
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('public.news');
Route::get('/berita/og-image/{slug}.jpg', [PublicController::class, 'articleOgImage'])->name('public.news.og-image');
Route::get('/berita/{slug}', [PublicController::class, 'newsDetail'])->name('public.news.detail');

// Pusat Unduhan Aplikasi, Source Code & E-Book
Route::get('/unduhan', [PublicController::class, 'downloadsIndex'])->name('public.downloads');
Route::get('/unduhan/{slug}', [PublicController::class, 'downloadDetail'])->name('public.downloads.detail');
Route::get('/unduhan/{slug}/download', [PublicController::class, 'downloadFile'])->name('public.downloads.file');

// Layanan Publik: Portal Pengusulan Model C Guru ASN (Google AdSense Enabled)
Route::get('/public/modelc', function() {
    $filePath = public_path('modelc/index.php');
    if (file_exists($filePath)) {
        ob_start();
        include $filePath;
        return response(ob_get_clean());
    }
    abort(404);
})->name('public.modelc');
Route::get('/modelc', function() {
    return redirect('/public/modelc', 301);
})->name('modelc');

// Halaman Legalitas Wajib Google AdSense
Route::get('/privacy-policy', [PublicController::class, 'privacyPolicy'])->name('privacy');
Route::get('/terms', [PublicController::class, 'terms'])->name('terms');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'storeContact'])->middleware('throttle:3,5')->name('public.contact.store');

// Endpoint Resmi ads.txt (Dinamis dari Pengaturan Admin - Google AdSense)
Route::get('/ads.txt', [PublicController::class, 'adsTxt'])->name('ads.txt');

// Endpoint SEO & Google Search Console
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robotsTxt'])->name('robots.txt');
Route::get('/google{code}.html', [PublicController::class, 'googleVerificationHtml'])->where('code', '[a-zA-Z0-9_-]+')->name('google.verify.html');

/*
|--------------------------------------------------------------------------
| 2. AUTENTIKASI (LOGIN & LOGOUT)
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| 3. RUTE SUPER ADMIN (DIKUNCI KETAT: ROLE 1)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Manajemen User Lengkap (CRUD)
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::post('/users/import', [AdminController::class, 'importUsers'])->name('admin.users.import');

    // Monitoring Hasil Koding Siswa & Tamu
    Route::get('/submissions', [AdminController::class, 'submissions'])->name('admin.submissions');
    Route::get('/submissions/export', [AdminController::class, 'exportSubmissions'])->name('admin.submissions.export');
    Route::post('/submissions/{id}/grade', [AdminController::class, 'gradeSubmission'])->name('admin.submissions.grade');
    Route::delete('/submissions/{id}', [AdminController::class, 'deleteSubmission'])->name('admin.submissions.delete');
    Route::post('/submissions/delete-all', [AdminController::class, 'deleteAllSubmissions'])->name('admin.submissions.delete_all');

    // Manajemen Pusat Unduhan (Aplikasi, Source Code, E-Book)
    Route::get('/downloads', [AdminController::class, 'downloads'])->name('admin.downloads');
    Route::get('/downloads/create', [AdminController::class, 'createDownload'])->name('admin.downloads.create');
    Route::post('/downloads', [AdminController::class, 'storeDownload'])->name('admin.downloads.store');
    Route::get('/downloads/{id}/edit', [AdminController::class, 'editDownload'])->name('admin.downloads.edit');
    Route::put('/downloads/{id}', [AdminController::class, 'updateDownload'])->name('admin.downloads.update');
    Route::delete('/downloads/{id}', [AdminController::class, 'deleteDownload'])->name('admin.downloads.delete');

    // Kotak Masuk Pesan Kontak Pengunjung
    Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages');
    Route::post('/messages/delete-spam', [AdminController::class, 'deleteAllSpamMessages'])->name('admin.messages.delete_spam');
    Route::post('/messages/bulk-delete', [AdminController::class, 'bulkDeleteMessages'])->name('admin.messages.bulk_delete');
    Route::post('/messages/{id}/status', [AdminController::class, 'updateMessageStatus'])->name('admin.messages.status');
    Route::delete('/messages/{id}', [AdminController::class, 'deleteMessage'])->name('admin.messages.delete');

    // Manajemen Berita & Artikel Teknologi (CRUD + Upload Gambar + Aksi Cepat)
    Route::get('/articles', [AdminController::class, 'articles'])->name('admin.articles');
    Route::get('/articles/create', [AdminController::class, 'createArticle'])->name('admin.articles.create');
    Route::post('/articles', [AdminController::class, 'storeArticle'])->name('admin.articles.store');
    Route::post('/articles/upload-image', [AdminController::class, 'uploadArticleImage'])->name('admin.articles.upload_image');
    Route::post('/articles/bulk-action', [AdminController::class, 'bulkArticleAction'])->name('admin.articles.bulk');
    Route::post('/articles/reset-views', [AdminController::class, 'resetArticleViews'])->name('admin.articles.reset_views');
    Route::get('/articles/{id}/edit', [AdminController::class, 'editArticle'])->name('admin.articles.edit');
    Route::put('/articles/{id}', [AdminController::class, 'updateArticle'])->name('admin.articles.update');
    Route::post('/articles/{id}/toggle-status', [AdminController::class, 'toggleArticleStatus'])->name('admin.articles.toggle_status');
    Route::post('/articles/{id}/toggle-featured', [AdminController::class, 'toggleArticleFeatured'])->name('admin.articles.toggle_featured');
    Route::delete('/articles/{id}', [AdminController::class, 'deleteArticle'])->name('admin.articles.delete');

    // Real-Time Live Traffic & Stats API (aaPanel Style Dashboard Live Stream)
    Route::get('/api/live-stats', [AdminController::class, 'liveStatsApi'])->name('admin.api.live_stats');

    // Manajemen Modul Playground & Tantangan Koding (CRUD)
    Route::get('/playground', [AdminController::class, 'playgroundChallenges'])->name('admin.playground');
    Route::get('/playground/create', [AdminController::class, 'createPlaygroundChallenge'])->name('admin.playground.create');
    Route::post('/playground', [AdminController::class, 'storePlaygroundChallenge'])->name('admin.playground.store');
    Route::get('/playground/{id}/edit', [AdminController::class, 'editPlaygroundChallenge'])->name('admin.playground.edit');
    Route::put('/playground/{id}', [AdminController::class, 'updatePlaygroundChallenge'])->name('admin.playground.update');
    Route::delete('/playground/{id}', [AdminController::class, 'deletePlaygroundChallenge'])->name('admin.playground.delete');
    Route::post('/playground/{id}/toggle', [AdminController::class, 'togglePlaygroundChallenge'])->name('admin.playground.toggle');
    Route::post('/playground/reset-defaults', [AdminController::class, 'resetDefaultPlaygroundChallenges'])->name('admin.playground.reset');
    
    // Global Settings & Google AdSense Configuration
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');

    // Jalankan Migrasi Database & Bersihkan Cache Khusus Super Admin
    Route::get('/migrate-db', [AdminController::class, 'runMigration'])->name('admin.migrate.db');
    Route::post('/clear-cache', [AdminController::class, 'clearCache'])->name('admin.clear_cache');
});

/*
|--------------------------------------------------------------------------
| 4. RUTE GURU (DIKUNCI KETAT: ROLE 2)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:guru'])->prefix('guru')->group(function () {
    Route::get('/', [TeacherController::class, 'dashboard'])->name('guru.dashboard');
    Route::post('/submissions/{id}/grade', [TeacherController::class, 'grade'])->name('guru.submissions.grade');
    Route::delete('/submissions/{id}', [TeacherController::class, 'deleteSubmission'])->name('guru.submissions.delete');
});

/*
|--------------------------------------------------------------------------
| 5. RUTE SISWA (DIKUNCI: ROLE 3)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->group(function () {
    Route::get('/', [StudentController::class, 'dashboard'])->name('siswa.dashboard');
    Route::get('/playground', function () {
        return redirect()->route('public.playground');
    })->name('siswa.playground');
    Route::post('/playground/submit', [PublicController::class, 'submitCode'])->middleware('throttle:10,1')->name('siswa.playground.submit');
});
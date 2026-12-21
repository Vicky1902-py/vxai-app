<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'summary',
        'content',
        'thumbnail_url',
        'author_id',
        'author_name',
        'views_count',
        'status',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'views_count' => 'integer',
    ];

    // Relasi ke User pembuat
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Scope Artikel yang Tayang Publik
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Scope Artikel Utama (Featured)
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Label Kategori Ramah Pengguna
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'web', 'coding' => 'Coding & Web',
            'ai' => 'Tips & Trik AI',
            'teknologi' => 'Tren Teknologi',
            'komputer' => 'Komputer & PC',
            'android' => 'Tips Android',
            default => 'Teknologi Terkini',
        };
    }

    // Ikon Kategori
    public function getCategoryIconAttribute(): string
    {
        return match ($this->category) {
            'web', 'coding' => '💻',
            'ai' => '🤖',
            'teknologi' => '🌐',
            'komputer' => '🖥️',
            'android' => '📱',
            default => '📰',
        };
    }

    // Badge Warna Kategori Tailwind
    public function getCategoryBadgeClassesAttribute(): string
    {
        return match ($this->category) {
            'web', 'coding' => 'bg-blue-100 text-blue-700 border-blue-200',
            'ai' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
            'teknologi' => 'bg-sky-100 text-sky-700 border-sky-200',
            'komputer' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'android' => 'bg-teal-100 text-teal-700 border-teal-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    // Perkiraan Waktu Baca (Kata per Menit)
    public function getReadingTimeAttribute(): string
    {
        $words = str_word_count(strip_tags($this->content ?? ''));
        $minutes = max(1, ceil($words / 200));
        return $minutes . ' menit baca';
    }

    // Gambar Sampul Fallback
    public function getSafeThumbnailAttribute(): string
    {
        if (!empty($this->thumbnail_url)) {
            if (str_starts_with($this->thumbnail_url, 'http://') || str_starts_with($this->thumbnail_url, 'https://') || str_starts_with($this->thumbnail_url, '//')) {
                return $this->thumbnail_url;
            }
            return asset(ltrim($this->thumbnail_url, '/'));
        }

        return match ($this->category) {
            'web', 'coding' => asset('images/articles/portfolio-responsif-dark-mode-cover.jpg'),
            'ai' => asset('images/articles/rag-asisten-belajar-cover.jpg'),
            'teknologi' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1000&q=80',
            'komputer' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=1000&q=80',
            'android' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?auto=format&fit=crop&w=1000&q=80',
            default => asset('images/articles/portfolio-responsif-dark-mode-cover.jpg'),
        };
    }

    // Format Tanggal Indonesia Singkat: 05 Okt 2026
    public function getFormattedDateAttribute(): string
    {
        $dt = $this->published_at ?? $this->created_at ?? now();
        $bulanIndo = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        return $dt->format('d') . ' ' . ($bulanIndo[(int)$dt->format('m')] ?? $dt->format('M')) . ' ' . $dt->format('Y');
    }

    // Format Tanggal Indonesia Lengkap: Senin, 05 Oktober 2026
    public function getFormattedFullDateAttribute(): string
    {
        $dt = $this->published_at ?? $this->created_at ?? now();
        $hariIndo = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $bulanLengkap = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $hari = $hariIndo[$dt->format('l')] ?? $dt->format('l');
        $bulan = $bulanLengkap[(int)$dt->format('m')] ?? $dt->format('F');

        return "{$hari}, " . $dt->format('d') . " {$bulan} " . $dt->format('Y');
    }

    // URL Profil Penulis E-E-A-T
    public function getAuthorUrlAttribute(): string
    {
        return route('public.author', ['slug' => \Illuminate\Support\Str::slug($this->author_name ?? 'vicky-koroh')]);
    }

    // Pembersih otomatis sintaks Markdown mentah & LaTeX inline yang belum ter-render di HTML artikel
    public function getFormattedContentAttribute(): string
    {
        $html = (string) ($this->content ?? '');
        if ($html === '') {
            return '';
        }

        // Lindungi blok <pre>, <code>, <script>, <style>, dan semua tag HTML agar atribut/kode tidak berubah
        $parts = preg_split(
            '/(<pre\b[^>]*>[\s\S]*?<\/pre>|<code\b[^>]*>[\s\S]*?<\/code>|<script\b[^>]*>[\s\S]*?<\/script>|<style\b[^>]*>[\s\S]*?<\/style>|<[^>]+>)/i',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        if ($parts === false) {
            return $html;
        }

        foreach ($parts as $idx => $segment) {
            // Indeks genap adalah teks di luar tag HTML dan di luar blok kode
            if ($idx % 2 === 0 && $segment !== '') {
                $segment = preg_replace('/\*\*([^\*\r\n]+?)\*\*/', '<strong>$1</strong>', $segment);
                $segment = preg_replace('/(?<!\*)\*([^\*\r\n]+?)\*(?!\*)/', '<em>$1</em>', $segment);
                $segment = preg_replace('/`([^`\r\n]+?)`/', '<code>$1</code>', $segment);

                // Ubah ekspresi LaTeX inline ($...$) menjadi simbol/HTML bersih tanpa mengganggu teks harga ($50 ... $100)
                $segment = preg_replace_callback('/(?<!\\\\)\$([^\s$](?:[^$\r\n]{0,58}?[^\s$])?)\$/', function ($m) {
                    $inner = trim($m[1]);
                    if ($inner === '' || preg_match('/^\d+(?:[.,]\d+)?\s+[a-z]/i', $inner)) {
                        return $m[0];
                    }
                    if (preg_match('/^\d+(?:[.,]\d+)?$/', $inner) && !in_array($inner, ['0', '1'], true)) {
                        return $m[0];
                    }

                    $expr = $inner;
                    $expr = preg_replace('/\\\\text\{([^}]+)\}/', '$1', $expr);
                    $expr = preg_replace('/\\\\frac\{([^}]+)\}\{([^}]+)\}/', '($1/$2)', $expr);
                    $expr = preg_replace('/\\\\sqrt\{([^}]+)\}/', '&radic;$1', $expr);
                    $expr = str_replace(
                        ['\\rightarrow', '\\to', '\\approx', '\\theta', '\\pi', '\\langle', '\\rangle', '^\circ', '\\%'],
                        ['&rarr;', '&rarr;', '&approx;', '&theta;', '&pi;', '&#10216;', '&#10217;', '&deg;', '%'],
                        $expr
                    );
                    $expr = preg_replace('/\^2\b/', '&sup2;', $expr);

                    return '<span class="font-mono text-[0.95em] px-1 rounded bg-slate-100 text-slate-800">' . $expr . '</span>';
                }, $segment);

                $parts[$idx] = $segment;
            }
        }

        // Render shortcode komponen modern (tombol download, kartu unduhan, callout, FAQ, video, divider)
        // Aman dari sanitasi Quill v1.3.6 karena disimpan sebagai teks shortcode biasa di database
        $html = $this->renderModernShortcodes($html);

        return $html;
    }

    /**
     * Render shortcode komponen modern VxAI menjadi HTML terstandar & aman dari XSS.
     */
    private function renderModernShortcodes(string $html): string
    {
        if (!str_contains($html, '[vx-')) {
            return $html;
        }

        // 1. Pembatas garis modern
        $html = preg_replace('/<p[^>]*>\s*\[vx-divider\]\s*<\/p>|\[vx-divider\]/i', '<hr class="vx-divider">', $html);

        // 2. Callout box [vx-callout type="info|tip|warning|success" title="..."]isi[/vx-callout]
        $html = preg_replace_callback(
            '/(?:<p[^>]*>\s*)?\[vx-callout([^\]]*)\]([\s\S]*?)\[\/vx-callout\](?:\s*<\/p>)?/i',
            function ($m) {
                $attrs = $this->parseShortcodeAttrs($m[1]);
                $type = in_array(strtolower($attrs['type'] ?? 'info'), ['info', 'tip', 'warning', 'success'], true)
                    ? strtolower($attrs['type'])
                    : 'info';
                $defaultTitles = [
                    'info' => 'Informasi',
                    'tip' => 'Tips Praktis',
                    'warning' => 'Perhatian',
                    'success' => 'Hasil / Kesimpulan',
                ];
                $title = e($attrs['title'] ?? $defaultTitles[$type]);
                $body = trim($m[2]);
                $icon = $this->getShortcodeSvg($type);

                return '<div class="vx-callout vx-callout-' . $type . '">'
                    . '<div class="vx-callout-icon">' . $icon . '</div>'
                    . '<div class="vx-callout-content">'
                    . '<div class="vx-callout-title">' . $title . '</div>'
                    . '<div class="vx-callout-body">' . $body . '</div>'
                    . '</div></div>';
            },
            $html
        );

        // 3. FAQ accordion [vx-faq q="..."]jawaban[/vx-faq]
        $html = preg_replace_callback(
            '/(?:<p[^>]*>\s*)?\[vx-faq([^\]]*)\]([\s\S]*?)\[\/vx-faq\](?:\s*<\/p>)?/i',
            function ($m) {
                $attrs = $this->parseShortcodeAttrs($m[1]);
                $q = e($attrs['q'] ?? 'Pertanyaan');
                $body = trim($m[2]);
                return '<details class="vx-faq"><summary>' . $q . '</summary><div class="vx-faq-body">' . $body . '</div></details>';
            },
            $html
        );

        // 4. Kartu paket unduhan modern [vx-download title="..." url="..." size="..." version="..." password="..." note="..." btn="..." icon="zip|pdf|app|code"]
        $html = preg_replace_callback(
            '/(?:<p[^>]*>\s*)?\[vx-download([^\]]*)\](?:\s*<\/p>)?/i',
            function ($m) {
                $attrs = $this->parseShortcodeAttrs($m[1]);
                $url = $this->sanitizeShortcodeUrl($attrs['url'] ?? '');
                if ($url === '') {
                    return '';
                }
                $title = e($attrs['title'] ?? 'Paket Unduhan');
                $btnLabel = e($attrs['btn'] ?? 'Unduh Sekarang');
                $size = trim($attrs['size'] ?? '');
                $version = trim($attrs['version'] ?? '');
                $password = trim($attrs['password'] ?? '');
                $note = trim($attrs['note'] ?? '');
                $iconKey = strtolower($attrs['icon'] ?? 'zip');
                if (!in_array($iconKey, ['zip', 'pdf', 'app', 'code', 'download'], true)) {
                    $iconKey = 'zip';
                }

                $metaParts = [];
                if ($version !== '') $metaParts[] = e($version);
                if ($size !== '') $metaParts[] = e($size);
                $metaHtml = !empty($metaParts) ? '<div class="vx-dl-meta">' . implode(' &bull; ', $metaParts) . '</div>' : '';

                $passHtml = '';
                if ($password !== '') {
                    $escPass = e($password);
                    $passHtml = '<div class="vx-dl-pass">'
                        . '<span>Password Ekstrak: <code>' . $escPass . '</code></span>'
                        . '<button type="button" class="vx-dl-copy" data-copy="' . $escPass . '">Salin</button>'
                        . '</div>';
                }

                $noteHtml = $note !== '' ? '<p class="vx-dl-note">' . e($note) . '</p>' : '';

                return '<div class="vx-dl-card">'
                    . '<div class="vx-dl-head">'
                    . '<div class="vx-dl-icon">' . $this->getShortcodeSvg($iconKey) . '</div>'
                    . '<div class="vx-dl-info">'
                    . '<div class="vx-dl-title">' . $title . '</div>'
                    . $metaHtml
                    . '</div>'
                    . '<a href="' . e($url) . '" target="_blank" rel="noopener noreferrer" class="vx-btn vx-btn-primary vx-btn-md">'
                    . $this->getShortcodeSvg('download')
                    . '<span>' . $btnLabel . '</span>'
                    . '</a>'
                    . '</div>'
                    . $passHtml
                    . $noteHtml
                    . '</div>';
            },
            $html
        );

        // 5. Tombol modern berikon [vx-button label="..." url="..." style="..." icon="..." size="..." newtab="1|0"]
        $html = preg_replace_callback(
            '/(?:<p[^>]*>\s*)?\[vx-button([^\]]*)\](?:\s*<\/p>)?/i',
            function ($m) {
                $attrs = $this->parseShortcodeAttrs($m[1]);
                $url = $this->sanitizeShortcodeUrl($attrs['url'] ?? '');
                if ($url === '') {
                    return '';
                }
                $label = e($attrs['label'] ?? 'Unduh File');
                $style = strtolower($attrs['style'] ?? 'primary');
                if (!in_array($style, ['primary', 'success', 'dark', 'amber', 'danger', 'outline'], true)) {
                    $style = 'primary';
                }
                $size = strtolower($attrs['size'] ?? 'md');
                if (!in_array($size, ['sm', 'md', 'lg'], true)) {
                    $size = 'md';
                }
                $icon = strtolower($attrs['icon'] ?? 'download');
                $newTab = ($attrs['newtab'] ?? '1') !== '0';
                $targetAttr = $newTab ? ' target="_blank" rel="noopener noreferrer"' : '';

                $svg = $icon !== 'none' ? $this->getShortcodeSvg($icon) : '';
                return '<div class="vx-btn-row"><a href="' . e($url) . '"' . $targetAttr . ' class="vx-btn vx-btn-' . $style . ' vx-btn-' . $size . '">' . $svg . '<span>' . $label . '</span></a></div>';
            },
            $html
        );

        // 6. Video YouTube responsif [vx-video url="..." caption="..."]
        $html = preg_replace_callback(
            '/(?:<p[^>]*>\s*)?\[vx-video([^\]]*)\](?:\s*<\/p>)?/i',
            function ($m) {
                $attrs = $this->parseShortcodeAttrs($m[1]);
                $rawUrl = trim($attrs['url'] ?? '');
                if ($rawUrl === '') {
                    return '';
                }
                $embedUrl = '';
                if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/|v\/))([A-Za-z0-9_-]{11})/i', $rawUrl, $ym)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $ym[1];
                } elseif (preg_match('#^https?://(?:www\.)?vimeo\.com/(\d+)(?:[/?\#]|$)#i', $rawUrl, $vm)) {
                    $embedUrl = 'https://player.vimeo.com/video/' . $vm[1];
                } else {
                    $safe = $this->sanitizeShortcodeUrl($rawUrl);
                    if (str_starts_with($safe, 'https://www.youtube.com/embed/') || str_starts_with($safe, 'https://player.vimeo.com/')) {
                        $embedUrl = $safe;
                    }
                }
                if ($embedUrl === '') {
                    return '';
                }
                $caption = trim($attrs['caption'] ?? '');
                $capHtml = $caption !== '' ? '<figcaption class="vx-video-caption">' . e($caption) . '</figcaption>' : '';
                return '<figure class="vx-video-wrap"><div class="vx-video-frame"><iframe src="' . e($embedUrl) . '" title="' . e($caption !== '' ? $caption : 'Video Pembelajaran') . '" loading="lazy" allowfullscreen></iframe></div>' . $capHtml . '</figure>';
            },
            $html
        );

        return $html;
    }

    private function parseShortcodeAttrs(string $attrString): array
    {
        $attrs = [];
        $decoded = html_entity_decode($attrString, ENT_QUOTES, 'UTF-8');
        if (preg_match_all('/([a-zA-Z0-9_-]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'\]]+))/', $decoded, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $key = strtolower($match[1]);
                $val = $match[2] !== '' ? $match[2] : ($match[3] !== '' ? $match[3] : ($match[4] ?? ''));
                $attrs[$key] = trim($val);
            }
        }
        return $attrs;
    }

    private function sanitizeShortcodeUrl(string $url): string
    {
        $url = trim(html_entity_decode($url, ENT_QUOTES, 'UTF-8'));
        if ($url === '') {
            return '';
        }
        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return $url;
        }
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        return '';
    }

    private function getShortcodeSvg(string $name): string
    {
        return match ($name) {
            'download' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>',
            'pdf' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>',
            'zip' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>',
            'app' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25A2.25 2.25 0 0 1 5.25 3h13.5A2.25 2.25 0 0 1 21 5.25Z"/></svg>',
            'code' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"/></svg>',
            'play' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z"/></svg>',
            'tip' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/></svg>',
            'warning' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>',
            'success' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>',
            'info' => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/></svg>',
            default => '<svg class="vx-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>',
        };
    }
}

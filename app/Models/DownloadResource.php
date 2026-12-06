<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DownloadResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'version',
        'file_size',
        'file_path',
        'external_url',
        'demo_url',
        'thumbnail_url',
        'extract_password',
        'summary',
        'description',
        'playground_html',
        'playground_css',
        'playground_js',
        'downloads_count',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'downloads_count' => 'integer',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'app' => 'Aplikasi Portabel',
            'source_code' => 'Source Code',
            'ebook' => 'Panduan & E-Book',
            'template' => 'Template UI',
            default => 'Sumber Daya',
        };
    }

    public function getSafeThumbnailAttribute(): string
    {
        if (!empty($this->thumbnail_url)) {
            if (str_starts_with($this->thumbnail_url, 'http://') || str_starts_with($this->thumbnail_url, 'https://')) {
                return $this->thumbnail_url;
            }
            return asset(ltrim($this->thumbnail_url, '/'));
        }

        return match ($this->category) {
            'app' => asset('images/articles/cbt-offline-portabel-vicky-koroh-cover.jpg'),
            'ebook' => asset('images/articles/git-github-deploy-cover.jpg'),
            default => asset('images/articles/portfolio-responsif-dark-mode-cover.jpg'),
        };
    }

    public function getHasPlaygroundCodeAttribute(): bool
    {
        return !empty(trim((string) $this->playground_html))
            || !empty(trim((string) $this->playground_css))
            || !empty(trim((string) $this->playground_js));
    }

    public function getFormattedDateAttribute(): string
    {
        $dt = $this->updated_at ?? $this->created_at ?? now();
        $bulan = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        return $dt->format('d') . ' ' . ($bulan[(int) $dt->format('m')] ?? $dt->format('M')) . ' ' . $dt->format('Y');
    }
}

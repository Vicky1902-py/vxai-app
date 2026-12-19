{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Halaman Utama & Fitur Unggulan -->
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('public.playground') }}</loc>
        <lastmod>2026-12-08T00:00:00+00:00</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('public.learning') }}</loc>
        <lastmod>2026-12-08T00:00:00+00:00</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('public.author') }}</loc>
        <lastmod>{{ $staticLastMod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('public.news') }}</loc>
        <lastmod>{{ $homeLastMod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('public.downloads') }}</loc>
        <lastmod>{{ $downloadsLastMod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>

    <!-- Halaman Legalitas & Informasi Resmi -->
    <url>
        <loc>{{ route('about') }}</loc>
        <lastmod>2026-12-08T00:00:00+00:00</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.5</priority>
    </url>
    <url>
        <loc>{{ route('contact') }}</loc>
        <lastmod>2026-12-17T00:00:00+00:00</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.5</priority>
    </url>
    <url>
        <loc>{{ route('privacy') }}</loc>
        <lastmod>{{ $staticLastMod }}</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.5</priority>
    </url>
    <url>
        <loc>{{ route('terms') }}</loc>
        <lastmod>{{ $staticLastMod }}</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.5</priority>
    </url>

    <!-- Seluruh Artikel Edukasi & Berita Koding/AI Publik -->
    @foreach($articles as $art)
    <url>
        <loc>{{ route('public.news.detail', $art->slug) }}</loc>
        <lastmod>{{ ($art->updated_at ?? $art->published_at ?? $art->created_at)?->toAtomString() ?? $homeLastMod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    <!-- Pusat Unduhan Aplikasi & Source Code -->
    @if(isset($downloads))
        @foreach($downloads as $dl)
        <url>
            <loc>{{ route('public.downloads.detail', $dl->slug) }}</loc>
            <lastmod>{{ ($dl->updated_at ?? $dl->created_at)?->toAtomString() ?? $downloadsLastMod }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.6</priority>
        </url>
        @endforeach
    @endif
</urlset>

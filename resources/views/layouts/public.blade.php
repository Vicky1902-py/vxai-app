<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($settings['app_name'] ?? 'VxAI Coding Lab') . ' - Platform Belajar Koding & AI')</title>
    <meta name="description" content="@yield('meta_description', 'Platform belajar koding, HTML, CSS, JavaScript gratis dan interaktif untuk talenta digital masa depan.')">

    <!-- Favicon & Canonical URL Safe Resolution -->
    @php
        $faviconRel = !empty($settings['app_favicon']) ? ltrim($settings['app_favicon'], '/') : '';
        $faviconHref = ($faviconRel !== '' && file_exists(public_path($faviconRel))) ? asset($faviconRel) : asset('favicon.ico');
        $canonicalFallback = preg_replace('#^https?://(?:www\.)?vxai\.online#i', 'https://vxai.online', url()->current());
    @endphp
    <link rel="icon" href="{{ $faviconHref }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                    colors: {
                        ink: '#09090B',
                        canvas: '#FAFAFA',
                        carbon: '#0B0F19',
                    }
                }
            }
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- URL Kanonikal SEO -->
    <link rel="canonical" href="@yield('canonical_url', $canonicalFallback)">

    <!-- Open Graph Protocol (WhatsApp, Facebook, LinkedIn, Telegram) -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical_url', $canonicalFallback)">
    <meta property="og:title" content="@yield('og_title', ($settings['app_name'] ?? 'VxAI Coding Lab') . ' - Platform Belajar Koding & AI')">
    <meta property="og:description" content="@yield('meta_description', 'Platform belajar koding, HTML, CSS, JavaScript gratis dan interaktif untuk talenta digital masa depan.')">
    @php
        $defaultOgImage = !empty($settings['app_logo']) ? asset($settings['app_logo']) : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=80';
    @endphp
    <meta property="og:image" content="@yield('og_image', $defaultOgImage)">
    <meta property="og:image:secure_url" content="@yield('og_image', $defaultOgImage)">
    <meta property="og:image:type" content="@yield('og_image_type', 'image/jpeg')">
    <meta property="og:image:width" content="@yield('og_image_width', '1200')">
    <meta property="og:image:height" content="@yield('og_image_height', '630')">
    <meta property="og:image:alt" content="@yield('og_title', $settings['app_name'] ?? 'VxAI')">
    <link rel="image_src" href="@yield('og_image', $defaultOgImage)">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:url" content="@yield('canonical_url', $canonicalFallback)">
    <meta name="twitter:title" content="@yield('og_title', ($settings['app_name'] ?? 'VxAI Coding Lab') . ' - Platform Belajar Koding & AI')">
    <meta name="twitter:description" content="@yield('meta_description', 'Platform belajar koding, HTML, CSS, JavaScript gratis dan interaktif untuk talenta digital masa depan.')">
    <meta name="twitter:image" content="@yield('og_image', $defaultOgImage)">

    @yield('extra_meta')

    <!-- Google Search Console & Webmaster Verification -->
    @if(!empty($settings['google_site_verification']))
        @if(\Illuminate\Support\Str::startsWith(trim($settings['google_site_verification']), '<meta'))
            {!! $settings['google_site_verification'] !!}
        @else
            <meta name="google-site-verification" content="{{ trim($settings['google_site_verification']) }}">
        @endif
    @endif

    @if(!empty($settings['custom_meta_tags']))
        {!! $settings['custom_meta_tags'] !!}
    @endif

    <!-- Google AdSense Verification & Script (Otomatis Aktif untuk Halaman Editorial) -->
    @php
        $adsenseClient = !empty($settings['adsense_client_id']) ? trim($settings['adsense_client_id']) : 'ca-pub-3916810451792947';
        $adsenseActive = (!isset($settings['adsense_status']) || $settings['adsense_status'] !== 'false') && !empty($adsenseClient);
    @endphp
    @if($adsenseActive)
        <meta name="google-adsense-account" content="{{ $adsenseClient }}">
        @if(!View::hasSection('disable_adsense'))
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $adsenseClient }}"
                 crossorigin="anonymous"></script>
        @endif
    @endif

    <!-- JSON-LD Structured Data Schema.org (Google SEO & E-E-A-T) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "EducationalOrganization",
          "@id": "{{ url('/') }}#organization",
          "name": "{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}",
          "url": "{{ url('/') }}",
          "logo": "{{ !empty($settings['app_logo']) ? asset($settings['app_logo']) : url('/favicon.ico') }}",
          "description": "Platform pembelajaran interaktif pemrograman web, riset AI, dan kurikulum vokasi SMK.",
          "founder": {
            "@type": "Person",
            "name": "Vicky Koroh",
            "jobTitle": "Pendidik Vokasi & Lead Developer",
            "worksFor": {
              "@type": "EducationalOrganization",
              "name": "Pendidikan Vokasi & Jaringan SMK Nusa Tenggara Timur (NTT)"
            },
            "url": "{{ route('public.author') }}"
          },
          "contactPoint": {
            "@type": "ContactPoint",
            "email": "{{ $settings['contact_email'] ?? 'admin@vxai.online' }}",
            "contactType": "Customer Support"
          }
        },
        {
          "@type": "WebSite",
          "@id": "{{ url('/') }}#website",
          "url": "{{ url('/') }}",
          "name": "{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}",
          "publisher": {
            "@id": "{{ url('/') }}#organization"
          }
        }
      ]
    }
    </script>

    <style>
        :root {
            --ease-out-expo: cubic-bezier(0.22, 1, 0.36, 1);
        }

        html, body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            overflow-x: clip;
            background-color: #FAFAFA;
            color: #0F172A;
        }

        code, pre, .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
        }

        /* Adaptive Sticky Navigation */
        .site-nav {
            background: rgba(250, 250, 250, 0.82);
            backdrop-filter: saturate(180%) blur(14px);
            -webkit-backdrop-filter: saturate(180%) blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.72);
            transition: background-color 240ms var(--ease-out-expo), box-shadow 240ms var(--ease-out-expo), border-color 240ms var(--ease-out-expo);
        }

        .site-nav.nav-scrolled {
            background: rgba(255, 255, 255, 0.94);
            border-bottom-color: rgba(203, 213, 225, 0.85);
            box-shadow: 0 4px 20px -12px rgba(15, 23, 42, 0.14);
        }

        /* Editorial Surface Utility */
        .editorial-card {
            background: #FFFFFF;
            border: 1px solid rgba(226, 232, 240, 0.95);
            transition: transform 280ms var(--ease-out-expo), border-color 240ms ease, box-shadow 280ms var(--ease-out-expo);
        }
        .editorial-card:hover {
            border-color: rgba(148, 163, 184, 0.65);
            box-shadow: 0 14px 32px -18px rgba(15, 23, 42, 0.16);
        }

        /* Subtle Pointer Spotlight for Precision Dark Surfaces */
        .spotlight-surface {
            position: relative;
            isolation: isolate;
        }
        .spotlight-surface::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            transition: opacity 320ms ease;
            background: radial-gradient(420px circle at var(--mx, 50%) var(--my, 50%), rgba(59, 130, 246, 0.14), transparent 65%);
            z-index: 0;
        }
        .spotlight-surface:hover::before {
            opacity: 1;
        }

        /* Progressive Staggered Scroll Reveal (CLS = 0, GPU composited) */
        .motion-ready [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 18px, 0);
            transition: opacity 620ms var(--ease-out-expo), transform 620ms var(--ease-out-expo);
            transition-delay: var(--reveal-delay, 0ms);
            will-change: opacity, transform;
        }
        .motion-ready [data-reveal].is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            will-change: auto;
        }

        /* Hide scrollbars cleanly for horizontal pill rails */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Respect User Reduced Motion Preference */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
            .motion-ready [data-reveal] {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAFAFA] text-slate-900 font-sans antialiased min-h-screen flex flex-col selection:bg-blue-600 selection:text-white">

    <!-- Header / Navbar Publik Minimalis & Editorial -->
    <header id="site-navbar" class="site-nav fixed top-0 inset-x-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-3">

                <!-- Brand Identity (Proporsional & Bersih) -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group min-w-0 shrink-0">
                    @if(!empty($settings['app_logo']) && file_exists(public_path(ltrim($settings['app_logo'], '/'))))
                        <div class="w-8 h-8 rounded-lg overflow-hidden ring-1 ring-slate-900/10 bg-slate-950 shrink-0">
                            <img src="{{ asset($settings['app_logo']) }}" alt="{{ $settings['app_name'] ?? 'VxAI' }}" class="w-full h-full object-cover object-top">
                        </div>
                    @else
                        <div class="w-8 h-8 rounded-lg bg-slate-950 text-white flex items-center justify-center font-mono font-semibold text-xs tracking-tight ring-1 ring-slate-900/10 group-hover:bg-blue-600 transition-colors shrink-0">
                            Vx
                        </div>
                    @endif
                    <div class="min-w-0">
                        <span class="font-bold text-[15px] tracking-tight text-slate-950 group-hover:text-blue-600 transition-colors block leading-none truncate">
                            {{ $settings['app_name'] ?? 'VxAI Coding Lab' }}
                        </span>
                        <span class="text-[11px] text-slate-500 font-medium block mt-0.5 leading-none truncate">
                            Coding &amp; AI Lab
                        </span>
                    </div>
                </a>

                <!-- Navigasi Utama (Ramping: 5 Tautan Inti, Tanpa Emoji) -->
                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1 text-[13.5px] font-medium text-slate-600">
                    <a href="{{ route('home') }}"
                       class="px-3.5 py-2 rounded-lg transition-colors {{ request()->is('/') ? 'text-slate-950 bg-slate-900/[0.05] font-semibold' : 'hover:text-slate-950 hover:bg-slate-900/[0.03]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('public.learning') }}"
                       class="px-3.5 py-2 rounded-lg transition-colors {{ request()->is('belajar*') || request()->is('panduan*') ? 'text-slate-950 bg-slate-900/[0.05] font-semibold' : 'hover:text-slate-950 hover:bg-slate-900/[0.03]' }}">
                        Kurikulum
                    </a>
                    <a href="{{ route('public.playground') }}"
                       class="px-3.5 py-2 rounded-lg transition-colors inline-flex items-center gap-1.5 {{ request()->is('playground*') ? 'text-blue-700 bg-blue-50 font-semibold' : 'hover:text-slate-950 hover:bg-slate-900/[0.03]' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Playground</span>
                    </a>
                    <a href="{{ route('public.downloads') }}"
                       class="px-3.5 py-2 rounded-lg transition-colors {{ request()->is('unduhan*') ? 'text-slate-950 bg-slate-900/[0.05] font-semibold' : 'hover:text-slate-950 hover:bg-slate-900/[0.03]' }}">
                        Unduhan
                    </a>
                    <a href="{{ route('public.news') }}"
                       class="px-3.5 py-2 rounded-lg transition-colors {{ request()->is('berita*') ? 'text-slate-950 bg-slate-900/[0.05] font-semibold' : 'hover:text-slate-950 hover:bg-slate-900/[0.03]' }}">
                        Artikel
                    </a>
                    <a href="{{ route('public.leaderboard') }}"
                       class="px-3.5 py-2 rounded-lg transition-colors {{ request()->is('leaderboard*') ? 'text-slate-950 bg-slate-900/[0.05] font-semibold' : 'hover:text-slate-950 hover:bg-slate-900/[0.03]' }}">
                        Peringkat
                    </a>
                </nav>

                <!-- Aksi Kanan + Mobile Drawer Trigger -->
                <div class="flex items-center gap-2 shrink-0">
                    @auth
                        @if(Auth::user()->role_id == 1)
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 bg-slate-950 hover:bg-blue-600 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition-colors">
                                <span>Panel Admin</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                        @elseif(Auth::user()->role_id == 2)
                            <a href="{{ route('guru.dashboard') }}" class="inline-flex items-center gap-1.5 bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition-colors">
                                <span>Dashboard Guru</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                        @else
                            <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center gap-1.5 bg-slate-950 hover:bg-blue-600 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition-colors">
                                <span>Ruang Belajar</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 bg-slate-950 hover:bg-blue-600 text-white text-xs font-semibold px-3.5 sm:px-4 py-2 rounded-lg transition-all duration-200 active:scale-[0.98] group">
                            <span>Masuk</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                    @endauth

                    <!-- Tombol Menu Mobile -->
                    <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-nav-drawer" aria-label="Buka Menu Navigasi"
                            class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-slate-700 hover:bg-slate-100 border border-slate-200/90 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-600/30">
                        <svg id="icon-menu-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5M3.75 12h16.5M3.75 16.5h16.5"/></svg>
                        <svg id="icon-menu-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Optional Reading Progress Bar (Artikel) -->
        @yield('reading_progress')

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-nav-drawer" class="hidden lg:hidden border-t border-slate-200/90 bg-white/95 backdrop-blur-xl px-4 pt-3 pb-5 shadow-lg">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->is('/') ? 'bg-slate-900/5 text-slate-950 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span>Beranda</span>
                </a>
                <a href="{{ route('public.learning') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->is('belajar*') || request()->is('panduan*') ? 'bg-slate-900/5 text-slate-950 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span>Kurikulum Koding</span>
                    <span class="text-[11px] font-mono text-slate-400">4 Track</span>
                </a>
                <a href="{{ route('public.playground') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->is('playground*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span class="inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Live Playground</span>
                    <span class="text-[11px] font-mono text-blue-600">10 Level</span>
                </a>
                <a href="{{ route('public.downloads') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->is('unduhan*') ? 'bg-slate-900/5 text-slate-950 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span>Pusat Unduhan</span>
                    <span class="text-[11px] font-mono text-slate-400">Gratis</span>
                </a>
                <a href="{{ route('public.news') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->is('berita*') ? 'bg-slate-900/5 text-slate-950 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span>Artikel &amp; Riset</span>
                </a>
                <a href="{{ route('public.leaderboard') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->is('leaderboard*') ? 'bg-slate-900/5 text-slate-950 font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span>Papan Peringkat</span>
                </a>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-500 px-3">
                <a href="{{ route('about') }}" class="hover:text-slate-900 transition-colors">Tentang Kami</a>
                <a href="{{ route('contact') }}" class="hover:text-slate-900 transition-colors">Kontak</a>
                <a href="{{ route('public.author') }}" class="hover:text-slate-900 transition-colors">Profil Penulis</a>
                <a href="{{ route('privacy') }}" class="hover:text-slate-900 transition-colors">Privasi</a>
            </div>
        </div>
    </header>

    <!-- Konten Halaman -->
    <div class="flex-grow pt-16 min-w-0">
        @yield('content')
    </div>

    <!-- Banner AdSense di Footer (Hanya jika slot resmi telah dikonfigurasi) -->
    @if(isset($settings['adsense_status']) && $settings['adsense_status'] === 'true' && !empty($settings['adsense_client_id']) && !empty($settings['adsense_slot_footer']) && $settings['adsense_slot_footer'] !== '1234567890')
        <div class="max-w-5xl mx-auto px-4 my-6 text-center w-full overflow-hidden">
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="{{ $settings['adsense_client_id'] }}"
                 data-ad-slot="{{ $settings['adsense_slot_footer'] }}"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
    @endif

    <!-- Footer Publik (Architectural Minimalist + Kepatuhan AdSense Lengkap) -->
    <footer class="bg-[#0B0F19] text-slate-400 text-[13px] pt-14 pb-10 mt-16 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">

                <!-- Kolom 1: Identitas -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-2.5 text-white font-bold text-sm">
                        <span class="w-7 h-7 rounded-md bg-white text-slate-950 flex items-center justify-center font-mono font-bold text-xs">Vx</span>
                        <span class="tracking-tight">{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}</span>
                    </div>
                    <p class="text-slate-400 leading-relaxed text-[13px] max-w-sm">
                        Laboratorium pembelajaran pemrograman web dan kecerdasan artifisial berbasis peramban untuk pelajar SMK dan talenta digital Indonesia.
                    </p>
                    <p class="font-mono text-[11px] text-slate-500 tracking-wide">
                        KUPANG, NUSA TENGGARA TIMUR • TERBUKA UNTUK PUBLIK
                    </p>
                </div>

                <!-- Kolom 2: Eksplorasi -->
                <div class="lg:col-span-3">
                    <h4 class="text-white font-semibold text-xs uppercase tracking-[0.12em] mb-4">Pembelajaran</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('public.playground') }}" class="hover:text-white transition-colors">Live Code Playground</a></li>
                        <li><a href="{{ route('public.learning') }}" class="hover:text-white transition-colors">Kurikulum &amp; Modul</a></li>
                        <li><a href="{{ route('public.downloads') }}" class="hover:text-white transition-colors">Pusat Unduhan</a></li>
                        <li><a href="{{ route('public.leaderboard') }}" class="hover:text-white transition-colors">Papan Peringkat</a></li>
                        <li><a href="{{ route('public.certificate') }}" class="hover:text-white transition-colors">Sertifikat 10 Level</a></li>
                        <li><a href="{{ route('public.news') }}" class="hover:text-white transition-colors">Artikel &amp; Riset Teknologi</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kepatuhan & Editorial -->
                <div class="lg:col-span-3">
                    <h4 class="text-white font-semibold text-xs uppercase tracking-[0.12em] mb-4">Editorial &amp; Legal</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('public.author') }}" class="hover:text-white transition-colors">Profil Penulis (E-E-A-T)</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Tentang Platform</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Hubungi Pengelola</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('terms') }}" class="hover:text-white transition-colors">Syarat &amp; Ketentuan</a></li>
                        <li><a href="{{ route('ads.txt') }}" target="_blank" class="hover:text-white transition-colors font-mono text-xs">ads.txt</a></li>
                    </ul>
                </div>

                <!-- Kolom 4: Kontak -->
                @php
                    $waRaw = preg_replace('/[^0-9]/', '', (string) ($settings['contact_whatsapp'] ?? '082146731290'));
                    $waIntl = str_starts_with($waRaw, '0') ? '62' . substr($waRaw, 1) : (str_starts_with($waRaw, '62') ? $waRaw : '62' . $waRaw);
                @endphp
                <div class="lg:col-span-2 space-y-3">
                    <h4 class="text-white font-semibold text-xs uppercase tracking-[0.12em] mb-4">Kontak</h4>
                    <a href="mailto:{{ $settings['contact_email'] ?? 'admin@vxai.online' }}" class="text-slate-200 hover:text-blue-400 transition-colors break-all block font-mono text-xs">
                        {{ $settings['contact_email'] ?? 'admin@vxai.online' }}
                    </a>
                    <a href="https://wa.me/{{ $waIntl }}?text={{ urlencode('Halo Admin VxAI, saya ingin bertanya tentang pembelajaran koding:') }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-200 hover:text-white text-xs font-medium transition-colors">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                        <span>WhatsApp</span>
                    </a>
                </div>

            </div>

            <div class="pt-7 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $settings['app_name'] ?? 'VxAI Coding Lab' }}. Dikembangkan oleh Vicky Koroh.</p>
                <p>Ekosistem Pendidikan Vokasi &amp; Literasi Koding Indonesia.</p>
            </div>
        </div>
    </footer>

    <!-- Tombol Bantuan WhatsApp Minimalis -->
    <a href="https://wa.me/{{ $waIntl }}?text={{ urlencode('Halo Admin VxAI, saya ingin bertanya seputar pembelajaran koding:') }}"
       target="_blank" rel="noopener noreferrer"
       aria-label="Hubungi Kami via WhatsApp"
       title="Bantuan via WhatsApp"
       class="fixed bottom-5 right-5 z-40 h-11 px-3.5 rounded-full bg-slate-950/95 hover:bg-emerald-600 text-white border border-white/15 shadow-lg shadow-slate-950/20 backdrop-blur-md inline-flex items-center gap-2 transition-all duration-300 hover:-translate-y-0.5 active:scale-95 group">
        <svg class="w-4 h-4 fill-current text-emerald-400 group-hover:text-white transition-colors shrink-0" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
        <span class="hidden sm:inline text-xs font-medium tracking-tight">Bantuan</span>
    </a>

    <!-- Shared Lightweight Motion & Interaction Engine (<2 KB, Zero Dependencies) -->
    <script>
        (function () {
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // 1. Mobile Navigation Drawer Toggle
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const drawer = document.getElementById('mobile-nav-drawer');
            const iconOpen = document.getElementById('icon-menu-open');
            const iconClose = document.getElementById('icon-menu-close');
            if (toggleBtn && drawer) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = drawer.classList.toggle('hidden');
                    toggleBtn.setAttribute('aria-expanded', String(!isHidden));
                    if (iconOpen && iconClose) {
                        iconOpen.classList.toggle('hidden', !isHidden);
                        iconClose.classList.toggle('hidden', isHidden);
                    }
                });
            }

            // 2. Adaptive Navbar Scroll State + Optional Reading Progress Bar
            const navbar = document.getElementById('site-navbar');
            const progressBar = document.getElementById('reading-progress-bar');
            let ticking = false;
            function onScroll() {
                if (ticking) return;
                ticking = true;
                window.requestAnimationFrame(function () {
                    const y = window.scrollY || window.pageYOffset || 0;
                    if (navbar) {
                        navbar.classList.toggle('nav-scrolled', y > 18);
                    }
                    if (progressBar) {
                        const docH = document.documentElement.scrollHeight - window.innerHeight;
                        const pct = docH > 0 ? Math.min(1, Math.max(0, y / docH)) : 0;
                        progressBar.style.transform = 'scaleX(' + pct.toFixed(4) + ')';
                    }
                    ticking = false;
                });
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            // 3. Staggered Scroll Reveal Choreography
            const revealEls = document.querySelectorAll('[data-reveal]');
            if (!prefersReduced && revealEls.length > 0 && 'IntersectionObserver' in window) {
                document.documentElement.classList.add('motion-ready');
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            const delay = entry.target.getAttribute('data-delay');
                            if (delay) {
                                entry.target.style.setProperty('--reveal-delay', delay + 'ms');
                            }
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -32px 0px' });

                revealEls.forEach(function (el) {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight * 0.92) {
                        el.classList.add('is-visible');
                    } else {
                        observer.observe(el);
                    }
                });
            }

            // 4. Subtle Cursor Spotlight on Dark Precision Cards
            if (!prefersReduced) {
                document.querySelectorAll('[data-spotlight]').forEach(function (card) {
                    card.addEventListener('pointermove', function (e) {
                        const rect = card.getBoundingClientRect();
                        card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                        card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
                    });
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>

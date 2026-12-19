<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Code Playground - {{ $settings['app_name'] ?? 'VxAI Coding Lab' }}</title>
    <meta name="description" content="Editor HTML5, CSS3, dan JavaScript interaktif dengan Live Console, Uji Responsif HP/Tablet, Pemeriksa Tugas Otomatis, dan Tutor Cerdas. Gratis untuk pelajar dan publik.">

    @php
        $faviconRel = !empty($settings['app_favicon']) ? ltrim($settings['app_favicon'], '/') : '';
        $faviconHref = ($faviconRel !== '' && file_exists(public_path($faviconRel))) ? asset($faviconRel) : asset('favicon.ico');
        $canonicalPlayground = preg_replace('#^https?://(?:www\.)?vxai\.online#i', 'https://vxai.online', url()->current());
        $adsenseClient = !empty($settings['adsense_client_id']) ? trim($settings['adsense_client_id']) : 'ca-pub-3916810451792947';
    @endphp
    <link rel="icon" href="{{ $faviconHref }}">
    <link rel="canonical" href="{{ $canonicalPlayground }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- CodeMirror 5 Core + Theme -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/dracula.min.css">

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

    <!-- Verifikasi AdSense tanpa script iklan di layar editor alat interaktif -->
    @if(!empty($adsenseClient))
        <meta name="google-adsense-account" content="{{ $adsenseClient }}">
    @endif

    <style>
        :root {
            --cm-font-size: 13px;
        }
        html, body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background: #020617;
        }
        code, pre, .font-mono, .CodeMirror {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace !important;
        }
        .CodeMirror {
            height: 100%;
            position: absolute;
            inset: 0;
            font-size: var(--cm-font-size);
            line-height: 1.6;
            background: #0B1120 !important;
        }
        .CodeMirror-gutters {
            background: #080E1A !important;
            border-right: 1px solid rgba(51, 65, 85, 0.55) !important;
        }
        .CodeMirror-activeline-background {
            background: rgba(56, 189, 248, 0.06) !important;
        }
        .CodeMirror-matchingbracket {
            outline: 1px solid rgba(56, 189, 248, 0.65);
            color: #F8FAFC !important;
            background: rgba(56, 189, 248, 0.14);
        }
        .CodeMirror-matchingtag {
            background: rgba(251, 146, 60, 0.18);
        }
        .custom-scrollbar::-webkit-scrollbar { width: 7px; height: 7px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.4); }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.65); border-radius: 9999px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.85); }
        .preview-stage-wrap {
            background-image: radial-gradient(rgba(148, 163, 184, 0.28) 1px, transparent 1px);
            background-size: 16px 16px;
        }
        .preview-device-frame {
            transition: width 260ms cubic-bezier(0.22, 1, 0.36, 1), border-radius 220ms ease, box-shadow 220ms ease;
        }
        @media (max-width: 767px) {
            .mobile-hidden { display: none !important; }
            .mobile-flex { display: flex !important; }
        }
        .modal-enter { animation: modalFadeIn 220ms cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.96) translateY(-8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .inline-chip {
            background: rgba(30, 41, 59, 0.95);
            color: #7DD3FC;
            border: 1px solid rgba(56, 189, 248, 0.25);
            padding: 0.06rem 0.35rem;
            border-radius: 0.3rem;
            font-size: 0.88em;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased h-screen flex flex-col overflow-hidden">

    <!-- ======================================================== -->
    <!-- HEADER NAVIGASI IDE MODERN                               -->
    <!-- ======================================================== -->
    <header class="h-14 shrink-0 bg-slate-900/95 backdrop-blur border-b border-slate-800/90 flex items-center justify-between px-3 md:px-4 gap-2 z-20">
        <div class="flex items-center gap-2 min-w-0">
            <a href="{{ route('home') }}" class="text-slate-300 hover:text-white transition inline-flex items-center gap-1.5 text-xs font-semibold bg-slate-800/90 hover:bg-slate-700 px-2.5 py-1.5 rounded-lg border border-slate-700/80 shrink-0" title="Kembali ke Beranda">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                <span class="hidden sm:inline">Beranda</span>
            </a>

            <div class="flex items-center gap-2 min-w-0 ml-1">
                <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white text-xs font-black shrink-0 shadow-sm">
                    &lt;/&gt;
                </span>
                <div class="min-w-0">
                    <h1 class="text-xs md:text-sm font-extrabold text-white tracking-tight leading-none truncate">
                        VxAI Playground
                    </h1>
                    <div id="autosave-status" class="hidden sm:block text-[10px] text-slate-400 font-mono leading-tight mt-0.5 truncate">
                        Siap menulis kode
                    </div>
                </div>
            </div>

            @auth
                <span class="hidden 2xl:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-950/70 text-blue-300 text-[11px] font-semibold border border-blue-800/70 ml-2 shrink-0">
                    <span>{{ Auth::user()->name }}</span>
                    <span class="text-blue-500">•</span>
                    <span class="font-mono">Lvl {{ Auth::user()->level }} · {{ Auth::user()->xp }} XP</span>
                </span>
            @endauth
        </div>

        <div class="flex items-center gap-1.5 md:gap-2 shrink-0">
            <!-- Tombol Pilih Modul Tantangan + Progress -->
            <button type="button" onclick="openChallengeModal()" class="bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 px-2.5 md:px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 transition active:scale-95">
                <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/></svg>
                <span class="hidden sm:inline">Latihan</span>
                <span id="header-progress-pill" class="px-1.5 py-0.5 rounded bg-blue-600/30 text-blue-200 border border-blue-500/30 text-[10px] font-mono">0/{{ count($challenges ?? []) }}</span>
            </button>

            <!-- Tombol Tutor Cerdas -->
            <button type="button" onclick="openAiTutorModal()" class="bg-gradient-to-r from-indigo-600 to-sky-600 hover:from-indigo-500 hover:to-sky-500 text-white px-2.5 md:px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm flex items-center gap-1.5 transition active:scale-95">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z"/></svg>
                <span>Tutor</span>
                <span id="header-tutor-badge" class="hidden sm:inline-block px-1.5 py-0.5 rounded bg-white/20 text-[10px] font-mono">Audit</span>
            </button>

            <!-- Kamus Kode Interaktif -->
            <button type="button" onclick="openHintModal()" class="bg-slate-800 hover:bg-slate-700 text-amber-300 border border-slate-700 px-2.5 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1 transition active:scale-95" title="Kamus Sintaksis & Snippet Siap Pakai">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                <span class="hidden lg:inline">Kamus</span>
            </button>

            @auth
                <button type="button" onclick="openMyGradesModal()" class="bg-slate-800 hover:bg-slate-700 text-sky-300 border border-slate-700 px-2.5 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1 transition active:scale-95" title="Lihat Nilai & Catatan Guru">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                    <span class="hidden xl:inline">Nilai</span>
                </button>
            @endauth

            <!-- Pengaturan Ukuran Font Editor -->
            <div class="hidden xl:flex items-center bg-slate-800 border border-slate-700 rounded-lg overflow-hidden text-[11px] font-mono">
                <button type="button" onclick="changeEditorFontSize(-1)" class="px-2 py-1.5 text-slate-300 hover:bg-slate-700 hover:text-white transition" title="Perkecil font editor">A-</button>
                <button type="button" onclick="toggleLineWrap()" id="btn-wrap-toggle" class="px-2 py-1.5 text-slate-400 hover:bg-slate-700 hover:text-white border-x border-slate-700 transition" title="Aktifkan/matikan pembungkus baris (Word Wrap)">Wrap</button>
                <button type="button" onclick="changeEditorFontSize(1)" class="px-2 py-1.5 text-slate-300 hover:bg-slate-700 hover:text-white transition" title="Perbesar font editor">A+</button>
            </div>

            <!-- Unduh HTML -->
            <button type="button" onclick="downloadProjectHtml()" class="hidden sm:inline-flex bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 px-2.5 py-1.5 rounded-lg text-xs font-bold items-center gap-1 transition active:scale-95" title="Unduh proyek sebagai file .html">
                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                <span class="hidden 2xl:inline">Unduh</span>
            </button>

            <!-- Kirim / Simpan -->
            <button id="btn-submit" type="button" onclick="kirimKode()" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm active:scale-95 transition inline-flex items-center gap-1.5" title="Simpan & kirim kode (Ctrl+S)">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/></svg>
                <span>Kirim</span>
            </button>

            @guest
                <a href="{{ route('login') }}" class="text-xs text-sky-400 hover:text-sky-300 hidden md:inline font-semibold px-1.5">Masuk</a>
            @endguest
        </div>
    </header>

    <!-- ======================================================== -->
    <!-- BAR TANTANGAN AKTIF + SKOR KRITERIA LIVE                 -->
    <!-- ======================================================== -->
    <div id="challenge-banner" class="hidden shrink-0 bg-slate-900/90 border-b border-slate-800 px-3 md:px-4 py-2 flex items-center justify-between gap-2 text-xs z-10">
        <div class="flex items-center gap-2 min-w-0">
            <span id="challenge-banner-badge" class="px-2 py-0.5 rounded-md text-[10px] font-bold shrink-0"></span>
            <div class="min-w-0 truncate">
                <span id="challenge-banner-title" class="font-bold text-white text-xs"></span>
                <span class="text-slate-400 hidden lg:inline ml-2 text-[11px]" id="challenge-banner-desc"></span>
            </div>
        </div>

        <div class="flex items-center gap-1.5 shrink-0">
            <button type="button" onclick="openDockTab('checks')" id="banner-rubric-pill" class="px-2.5 py-1 rounded-md text-[11px] font-mono font-bold bg-slate-800 text-amber-300 border border-slate-700 hover:border-slate-500 transition" title="Lihat ceklis kriteria tugas secara langsung">
                0/0 Kriteria
            </button>
            <button type="button" onclick="openChallengeInstructions()" class="bg-slate-800 hover:bg-slate-700 text-sky-300 px-2.5 py-1 rounded-md text-[11px] font-semibold transition border border-slate-700">
                Instruksi
            </button>
            <button type="button" onclick="resetCurrentChallenge()" class="bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded-md text-[11px] font-semibold transition border border-slate-700" title="Reset ke kode awal & hapus draft lokal">
                Reset
            </button>
            <button type="button" onclick="closeChallengeBanner()" class="text-slate-500 hover:text-slate-300 font-bold px-1 text-base leading-none" title="Sembunyikan banner">&times;</button>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- AREA KERJA UTAMA (EDITOR + PREVIEW + SMART DOCK)         -->
    <!-- ======================================================== -->
    <main class="flex-1 flex flex-col md:grid md:grid-cols-2 md:gap-2.5 md:p-2.5 relative overflow-hidden min-h-0">

        <!-- Mobile Tab Navigation -->
        <div class="md:hidden flex shrink-0 bg-slate-900 border-b border-slate-800 z-10 text-xs font-bold">
            <button type="button" onclick="switchTab('html', this)" class="tab-btn flex-1 py-2.5 text-orange-400 border-b-2 border-orange-400 bg-slate-800/50 transition">HTML</button>
            <button type="button" onclick="switchTab('css', this)" class="tab-btn flex-1 py-2.5 text-slate-400 border-b-2 border-transparent transition">CSS</button>
            <button type="button" onclick="switchTab('js', this)" class="tab-btn flex-1 py-2.5 text-slate-400 border-b-2 border-transparent transition">JS</button>
            <button type="button" onclick="switchTab('preview', this)" class="tab-btn flex-1 py-2.5 text-slate-400 border-b-2 border-transparent flex items-center justify-center gap-1 transition">
                <span>Hasil</span>
                <span id="mobile-error-dot" class="hidden w-2 h-2 rounded-full bg-rose-500"></span>
                <span id="mobile-ok-dot" class="w-2 h-2 rounded-full bg-emerald-500"></span>
            </button>
        </div>

        <!-- Panel Kiri: Editor HTML / CSS / JS -->
        <div class="flex-1 flex flex-col md:gap-2.5 h-full relative z-0 min-h-0">
            <!-- HTML Editor Pane -->
            <div id="pane-html" class="pane mobile-flex md:flex flex-col flex-1 bg-slate-900 md:rounded-xl overflow-hidden border-0 md:border border-slate-800 relative min-h-0">
                <div class="flex justify-between items-center px-3 py-1.5 bg-slate-950/95 text-[11px] border-b border-slate-800/90 shrink-0">
                    <span class="flex items-center gap-1.5 font-bold text-orange-400">
                        <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                        <span>HTML5</span>
                        <span class="text-[10px] text-slate-500 font-mono font-normal hidden sm:inline">index.html</span>
                    </span>
                    <div class="flex items-center gap-1">
                        <button type="button" onclick="formatEditor('html')" class="px-2 py-0.5 rounded text-[10px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Rapikan indentasi HTML (Shift+Alt+F)">Rapikan</button>
                        <button type="button" onclick="copyEditorCode('html')" class="px-2 py-0.5 rounded text-[10px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Salin kode HTML">Salin</button>
                    </div>
                </div>
                <div class="flex-1 relative min-h-0"><textarea id="html-code"></textarea></div>
            </div>

            <!-- CSS & JS Editor Split -->
            <div id="wrapper-css-js" class="pane mobile-hidden md:flex flex-1 md:grid md:grid-cols-2 md:gap-2.5 relative min-h-0">
                <div id="pane-css" class="pane mobile-hidden md:flex flex-col flex-1 bg-slate-900 md:rounded-xl overflow-hidden border-0 md:border border-slate-800 relative h-full min-h-0">
                    <div class="flex justify-between items-center px-3 py-1.5 bg-slate-950/95 text-[11px] border-b border-slate-800/90 shrink-0">
                        <span class="flex items-center gap-1.5 font-bold text-sky-400">
                            <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                            <span>CSS3</span>
                            <span class="text-[10px] text-slate-500 font-mono font-normal hidden lg:inline">style.css</span>
                        </span>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="formatEditor('css')" class="px-1.5 py-0.5 rounded text-[10px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Rapikan CSS">Rapikan</button>
                            <button type="button" onclick="copyEditorCode('css')" class="px-1.5 py-0.5 rounded text-[10px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">Salin</button>
                        </div>
                    </div>
                    <div class="flex-1 relative min-h-0"><textarea id="css-code"></textarea></div>
                </div>

                <div id="pane-js" class="pane mobile-hidden md:flex flex-col flex-1 bg-slate-900 md:rounded-xl overflow-hidden border-0 md:border border-slate-800 relative h-full min-h-0">
                    <div class="flex justify-between items-center px-3 py-1.5 bg-slate-950/95 text-[11px] border-b border-slate-800/90 shrink-0">
                        <span class="flex items-center gap-1.5 font-bold text-yellow-400">
                            <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                            <span>JS</span>
                            <span class="text-[10px] text-slate-500 font-mono font-normal hidden lg:inline">script.js</span>
                        </span>
                        <div class="flex items-center gap-1">
                            <button type="button" onclick="formatEditor('js')" class="px-1.5 py-0.5 rounded text-[10px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Rapikan JS">Rapikan</button>
                            <button type="button" onclick="copyEditorCode('js')" class="px-1.5 py-0.5 rounded text-[10px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">Salin</button>
                        </div>
                    </div>
                    <div class="flex-1 relative min-h-0"><textarea id="js-code"></textarea></div>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Live Preview + Smart Console / Cek Tugas / Tutor Dock -->
        <div id="pane-preview" class="pane mobile-hidden md:flex flex-col gap-2.5 h-full w-full min-h-0">

            <!-- Card Live Preview -->
            <div class="flex-1 flex flex-col bg-slate-900 md:rounded-xl overflow-hidden border-0 md:border border-slate-800 min-h-0 shadow-2xl">
                <!-- Preview Toolbar: Viewport Switcher + Run Controls -->
                <div class="px-3 py-1.5 bg-slate-950/95 border-b border-slate-800 flex items-center justify-between gap-2 shrink-0 text-[11px]">
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="updatePreview(true)" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-600/20 hover:bg-emerald-600/35 text-emerald-300 border border-emerald-500/30 font-bold transition" title="Jalankan ulang pratinjau (Ctrl+Enter)">
                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            <span>Run</span>
                        </button>
                        <label class="hidden sm:inline-flex items-center gap-1 text-[10px] text-slate-400 cursor-pointer select-none ml-1">
                            <input type="checkbox" id="toggle-autorun" checked class="rounded border-slate-600 bg-slate-800 text-blue-500 focus:ring-0 w-3 h-3">
                            <span>Auto</span>
                        </label>
                    </div>

                    <!-- Responsive Viewport Switcher -->
                    <div class="hidden sm:flex items-center bg-slate-900 border border-slate-800 rounded-md p-0.5 font-mono text-[10px]">
                        <button type="button" data-vp="desktop" onclick="setViewport('desktop', this)" class="vp-btn px-2 py-0.5 rounded bg-slate-700 text-white font-semibold transition" title="Layar penuh desktop">Desktop</button>
                        <button type="button" data-vp="tablet" onclick="setViewport('tablet', this)" class="vp-btn px-2 py-0.5 rounded text-slate-400 hover:text-white transition" title="Simulasi tablet 768px">768px</button>
                        <button type="button" data-vp="mobile" onclick="setViewport('mobile', this)" class="vp-btn px-2 py-0.5 rounded text-slate-400 hover:text-white transition" title="Simulasi ponsel 375px">375px</button>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <span id="preview-render-ms" class="text-[10px] font-mono text-slate-500 hidden lg:inline">ready</span>
                        <button type="button" onclick="openPreviewNewTab()" class="px-2 py-1 rounded-md text-slate-400 hover:text-white hover:bg-slate-800 transition text-[10px] font-semibold" title="Buka hasil di tab baru">
                            ↗ Tab Baru
                        </button>
                    </div>
                </div>

                <!-- Preview Stage -->
                <div class="preview-stage-wrap flex-1 bg-slate-800/40 flex items-stretch justify-center overflow-auto min-h-0">
                    <div id="preview-frame-shell" class="preview-device-frame w-full h-full bg-white flex flex-col">
                        <iframe id="preview-frame" title="Pratinjau langsung kode" class="w-full h-full bg-white border-0" sandbox="allow-scripts allow-modals allow-forms"></iframe>
                    </div>
                </div>
            </div>

            <!-- Smart Bottom Dock: Console / Cek Tugas / Tutor Cerdas -->
            <div id="smart-dock" class="shrink-0 bg-slate-900 md:rounded-xl border border-slate-800 overflow-hidden flex flex-col transition-all" style="height: 196px;">
                <div class="flex items-center justify-between px-2.5 bg-slate-950/95 border-b border-slate-800 text-[11px] shrink-0">
                    <div class="flex items-center gap-0.5">
                        <button type="button" id="dock-tab-console" onclick="switchDockTab('console')" class="dock-tab-btn px-3 py-2 font-bold text-sky-400 border-b-2 border-sky-400 transition inline-flex items-center gap-1.5">
                            <span>Console</span>
                            <span id="console-count-badge" class="hidden px-1.5 py-0.2 rounded-full bg-rose-600/90 text-white text-[10px] font-mono leading-tight">0</span>
                        </button>
                        <button type="button" id="dock-tab-checks" onclick="switchDockTab('checks')" class="dock-tab-btn px-3 py-2 font-bold text-slate-400 hover:text-slate-200 border-b-2 border-transparent transition inline-flex items-center gap-1.5">
                            <span>Cek Tugas</span>
                            <span id="dock-checks-badge" class="px-1.5 py-0.2 rounded-full bg-slate-800 text-slate-300 text-[10px] font-mono leading-tight">0/0</span>
                        </button>
                        <button type="button" id="dock-tab-tutor" onclick="switchDockTab('tutor')" class="dock-tab-btn px-3 py-2 font-bold text-slate-400 hover:text-slate-200 border-b-2 border-transparent transition inline-flex items-center gap-1.5">
                            <span>Audit Live</span>
                            <span id="dock-audit-badge" class="px-1.5 py-0.2 rounded-full bg-emerald-950 text-emerald-300 text-[10px] font-mono leading-tight">100</span>
                        </button>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" onclick="clearConsole()" id="btn-clear-console" class="px-2 py-1 rounded text-[10px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">Bersihkan</button>
                        <button type="button" onclick="toggleDockCollapse()" id="btn-toggle-dock" class="px-2 py-1 rounded text-[10px] font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Ciutkan / lebarkan panel bawah">▾</button>
                    </div>
                </div>

                <div id="dock-body" class="flex-1 overflow-y-auto p-2.5 text-[11px] font-mono custom-scrollbar bg-[#080E1A]">
                    <!-- Panel 1: Console Output -->
                    <div id="dock-panel-console" class="space-y-1.5">
                        <div class="text-slate-500 text-[11px]">Console siap. Gunakan <code class="text-sky-300">console.log(...)</code> di tab JS untuk melihat output &amp; error runtime di sini.</div>
                    </div>

                    <!-- Panel 2: Cek Tugas Live -->
                    <div id="dock-panel-checks" class="hidden space-y-2 font-sans"></div>

                    <!-- Panel 3: Audit Live / Smart Coaching -->
                    <div id="dock-panel-tutor" class="hidden space-y-1.5 font-sans"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- ======================================================== -->
    <!-- MODAL KATALOG TINGKATAN & MODUL LATIHAN                  -->
    <!-- ======================================================== -->
    <div id="modal-challenges" class="fixed inset-0 bg-slate-950/85 z-[100] hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col border border-slate-800 modal-enter overflow-hidden">
            <div class="p-5 border-b border-slate-800 bg-slate-950/90 flex justify-between items-start gap-4 shrink-0">
                <div class="space-y-1.5 flex-1">
                    <span class="px-2.5 py-0.5 rounded-full bg-blue-950 text-blue-300 text-[10px] font-bold uppercase tracking-wider border border-blue-800/80">
                        Kurikulum Koding Berjenjang
                    </span>
                    <h2 class="text-lg sm:text-xl font-black text-white">Pilih Modul &amp; Level Latihan</h2>
                    <div class="flex items-center gap-3 pt-1">
                        <div class="flex-1 max-w-xs h-2 bg-slate-800 rounded-full overflow-hidden">
                            <div id="modal-progress-bar" class="h-full bg-gradient-to-r from-blue-500 to-emerald-400 transition-all duration-300" style="width: 0%;"></div>
                        </div>
                        <span id="modal-progress-label" class="text-[11px] font-mono text-slate-300">0 / {{ count($challenges ?? []) }} selesai</span>
                    </div>
                </div>
                <button type="button" onclick="closeChallengeModal()" class="text-slate-400 hover:text-white text-2xl font-bold leading-none p-1 transition">&times;</button>
            </div>

            <div class="px-5 py-3 bg-slate-900 border-b border-slate-800 flex items-center gap-2 overflow-x-auto shrink-0">
                <button type="button" onclick="filterChallengeTab('all', this)" class="challenge-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-bold bg-blue-600 text-white transition shrink-0">
                    Semua ({{ count($challenges ?? []) }})
                </button>
                <button type="button" onclick="filterChallengeTab('pemula', this)" class="challenge-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-bold bg-slate-800 text-slate-300 hover:text-white transition shrink-0">
                    Pemula (HTML5)
                </button>
                <button type="button" onclick="filterChallengeTab('menengah', this)" class="challenge-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-bold bg-slate-800 text-slate-300 hover:text-white transition shrink-0">
                    Menengah (CSS3)
                </button>
                <button type="button" onclick="filterChallengeTab('mahir', this)" class="challenge-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-bold bg-slate-800 text-slate-300 hover:text-white transition shrink-0">
                    Mahir (JavaScript)
                </button>
            </div>

            <div class="p-5 overflow-y-auto space-y-3 flex-1 custom-scrollbar" id="challenge-list-container"></div>

            <div class="p-4 border-t border-slate-800 bg-slate-950/90 flex flex-wrap justify-between items-center gap-2 shrink-0 text-xs">
                <div class="flex items-center gap-3">
                    <a href="{{ route('public.tutorials') }}" target="_blank" class="font-bold text-blue-400 hover:underline">Buka Panduan Teori ↗</a>
                    <a href="{{ route('public.certificate') }}" target="_blank" class="font-bold text-emerald-400 hover:underline">Cek Sertifikat ↗</a>
                </div>
                <button type="button" onclick="closeChallengeModal()" class="bg-slate-800 hover:bg-slate-700 px-4 py-1.5 rounded-lg font-bold text-slate-200 transition">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL TUTOR CERDAS (ANALISIS STATIS + RUNTIME + HINTS)   -->
    <!-- ======================================================== -->
    <div id="modal-ai-tutor" class="fixed inset-0 bg-slate-950/80 z-[120] hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-2xl max-h-[88vh] flex flex-col border border-slate-700/80 modal-enter overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-800 bg-slate-950 flex justify-between items-center gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-sky-500 flex items-center justify-center text-white font-bold shadow-lg shadow-indigo-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z"/></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-black text-sm sm:text-base text-white">Tutor Cerdas VxAI</h3>
                            <span id="tutor-quality-pill" class="px-2 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-950 text-emerald-300 border border-emerald-700">Skor Kualitas: 100</span>
                        </div>
                        <p class="text-[11px] text-slate-400">Pemeriksa sintaks, error runtime, aksesibilitas, keamanan dasar &amp; petunjuk bertahap</p>
                    </div>
                </div>
                <button type="button" onclick="closeAiTutorModal()" class="text-slate-400 hover:text-white text-2xl font-bold leading-none p-1">&times;</button>
            </div>

            <div class="flex border-b border-slate-800 bg-slate-950/60 px-4 text-xs font-bold">
                <button type="button" onclick="switchAiTab('inspect')" id="tab-ai-inspect" class="py-2.5 px-3.5 text-sky-400 border-b-2 border-sky-400 transition">Audit Kode</button>
                <button type="button" onclick="switchAiTab('hint')" id="tab-ai-hint" class="py-2.5 px-3.5 text-slate-400 border-b-2 border-transparent hover:text-slate-200 transition">Petunjuk Bertahap</button>
                <button type="button" onclick="switchAiTab('best-practice')" id="tab-ai-best-practice" class="py-2.5 px-3.5 text-slate-400 border-b-2 border-transparent hover:text-slate-200 transition">Pintasan &amp; Tips</button>
            </div>

            <div class="p-5 overflow-y-auto space-y-4 text-xs custom-scrollbar flex-1">
                <div id="ai-content-inspect" class="space-y-3">
                    <div class="flex items-center justify-between bg-slate-950 p-3 rounded-xl border border-slate-800">
                        <span class="text-slate-300 font-semibold">Hasil analisis langsung dari editor &amp; console:</span>
                        <button type="button" onclick="runAiInspection()" class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-3 py-1 rounded-lg transition text-[11px]">Pindai Ulang</button>
                    </div>
                    <div id="ai-inspection-results" class="space-y-2.5"></div>
                </div>

                <div id="ai-content-hint" class="space-y-3 hidden">
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-3">
                        <h4 class="font-bold text-amber-300 text-sm" id="ai-hint-challenge-title">Tantangan Aktif</h4>
                        <p class="text-slate-300 leading-relaxed" id="ai-hint-challenge-body">Pilih latihan terlebih dahulu untuk membuka petunjuk langkah demi langkah.</p>
                        <div id="ai-hint-progressive-container" class="space-y-2 pt-2 border-t border-slate-800"></div>
                    </div>
                </div>

                <div id="ai-content-best-practice" class="space-y-3 hidden">
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-2.5">
                        <h4 class="font-bold text-sky-300 text-xs uppercase tracking-wider">Pintasan Keyboard Editor</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">
                            <div class="flex justify-between items-center bg-slate-900 px-3 py-2 rounded-lg border border-slate-800"><span>Jalankan Preview</span><kbd class="font-mono text-sky-300">Ctrl + Enter</kbd></div>
                            <div class="flex justify-between items-center bg-slate-900 px-3 py-2 rounded-lg border border-slate-800"><span>Kirim / Simpan</span><kbd class="font-mono text-emerald-300">Ctrl + S</kbd></div>
                            <div class="flex justify-between items-center bg-slate-900 px-3 py-2 rounded-lg border border-slate-800"><span>Rapikan Kode</span><kbd class="font-mono text-amber-300">Shift + Alt + F</kbd></div>
                            <div class="flex justify-between items-center bg-slate-900 px-3 py-2 rounded-lg border border-slate-800"><span>Tutup Modal</span><kbd class="font-mono text-slate-300">Esc</kbd></div>
                        </div>
                    </div>
                    <div class="bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-2">
                        <h4 class="font-bold text-emerald-300 text-xs uppercase tracking-wider">Standar Clean Code yang Diaudit Otomatis</h4>
                        <ul class="space-y-1.5 text-slate-300 leading-relaxed list-disc list-inside">
                            <li>Struktur HTML5 semantik (<code>&lt;header&gt;</code>, <code>&lt;main&gt;</code>, <code>&lt;footer&gt;</code>) dan atribut <code>alt</code> pada gambar.</li>
                            <li>Keseimbangan kurung kurawal CSS &amp; tanda kurung JavaScript, serta penggunaan <code>const</code>/<code>let</code>.</li>
                            <li>Peringatan keamanan dasar bila memakai <code>innerHTML</code> dengan input pengguna atau fungsi <code>eval()</code>.</li>
                            <li>Deteksi error runtime JavaScript secara langsung dengan penjelasan bahasa Indonesia.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t border-slate-800 bg-slate-950 flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="text-slate-400 text-[11px]">Draft kode Anda otomatis tersimpan di browser perangkat ini.</span>
                <button type="button" onclick="closeAiTutorModal()" class="bg-slate-800 hover:bg-slate-700 px-4 py-1.5 rounded-lg font-bold text-white transition">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL INSTRUKSI DETAIL TANTANGAN                         -->
    <!-- ======================================================== -->
    <div id="modal-instructions" class="fixed inset-0 bg-slate-950/80 z-[110] hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-xl max-h-[85vh] flex flex-col border border-slate-800 modal-enter overflow-hidden">
            <div class="p-5 border-b border-slate-800 bg-slate-950 flex justify-between items-center">
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-white" id="instruction-modal-title">Instruksi Tantangan</h3>
                    <span id="instruction-modal-badge" class="text-[11px] font-bold text-sky-400"></span>
                </div>
                <button type="button" onclick="closeChallengeInstructions()" class="text-slate-400 hover:text-white text-2xl font-bold leading-none">&times;</button>
            </div>
            <div class="p-5 overflow-y-auto space-y-4 text-xs custom-scrollbar">
                <div>
                    <h4 class="font-bold text-sky-400 uppercase tracking-wider mb-1 text-[10px]">Tujuan Pembelajaran</h4>
                    <p class="text-slate-300 leading-relaxed" id="instruction-modal-desc"></p>
                </div>
                <div>
                    <h4 class="font-bold text-emerald-400 uppercase tracking-wider mb-2 text-[10px]">Langkah yang Harus Dikerjakan</h4>
                    <ol class="space-y-2 list-decimal list-inside text-slate-200 leading-relaxed bg-slate-950 p-4 rounded-xl border border-slate-800" id="instruction-modal-steps"></ol>
                </div>
                <div class="p-3 bg-blue-950/40 border border-blue-900/70 rounded-xl text-blue-200 text-[11px]">
                    Cek tab <strong>Cek Tugas</strong> dan <strong>Console</strong> di bawah layar pratinjau untuk melihat progres setiap kriteria secara langsung sebelum menekan tombol <strong>Kirim</strong>.
                </div>
            </div>
            <div class="p-4 border-t border-slate-800 bg-slate-950 flex justify-end gap-2">
                <button type="button" onclick="closeChallengeInstructions(); openDockTab('checks');" class="bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-lg text-xs font-bold text-slate-200 transition">Lihat Cek Tugas</button>
                <button type="button" onclick="closeChallengeInstructions()" class="bg-blue-600 hover:bg-blue-500 px-4 py-2 rounded-lg text-xs font-bold text-white transition">Mulai Kerjakan</button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL KAMUS SINTAKSIS INTERAKTIF (+ SISIPKAN 1-KLIK)     -->
    <!-- ======================================================== -->
    <div id="hint-modal" class="fixed inset-0 bg-slate-950/80 z-[100] hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-slate-900 text-slate-200 rounded-2xl shadow-2xl w-full max-w-3xl max-h-[85vh] flex flex-col border border-slate-800 modal-enter overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-800 flex justify-between items-center bg-slate-950 gap-3">
                <div>
                    <h2 class="text-base font-extrabold text-amber-300">Kamus Kode &amp; Snippet Cepat</h2>
                    <p class="text-[11px] text-slate-400">Cari sintaks HTML, CSS, atau JS lalu klik <strong>Sisipkan</strong> untuk memasukkannya langsung ke editor</p>
                </div>
                <button type="button" onclick="closeHintModal()" class="text-slate-400 hover:text-white text-2xl font-bold leading-none">&times;</button>
            </div>

            <div class="px-5 py-3 bg-slate-900 border-b border-slate-800 flex flex-wrap gap-2 items-center">
                <input type="text" id="cheatsheet-search" oninput="renderCheatsheet()" placeholder="Cari tag, properti, atau fungsi (misal: flex, grid, form, fetch)..."
                       class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-blue-500">
                <div class="flex gap-1 text-[11px] font-bold">
                    <button type="button" onclick="setCheatsheetLang('all', this)" class="cs-lang-btn px-2.5 py-1.5 rounded-lg bg-blue-600 text-white">Semua</button>
                    <button type="button" onclick="setCheatsheetLang('html', this)" class="cs-lang-btn px-2.5 py-1.5 rounded-lg bg-slate-800 text-slate-300">HTML</button>
                    <button type="button" onclick="setCheatsheetLang('css', this)" class="cs-lang-btn px-2.5 py-1.5 rounded-lg bg-slate-800 text-slate-300">CSS</button>
                    <button type="button" onclick="setCheatsheetLang('js', this)" class="cs-lang-btn px-2.5 py-1.5 rounded-lg bg-slate-800 text-slate-300">JS</button>
                </div>
            </div>

            <div id="cheatsheet-list" class="p-5 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 gap-3 flex-1 text-xs custom-scrollbar"></div>

            <div class="p-4 border-t border-slate-800 bg-slate-950 text-right">
                <button type="button" onclick="closeHintModal()" class="bg-slate-800 hover:bg-slate-700 px-4 py-1.5 rounded-lg text-xs font-bold text-white transition">Tutup Kamus</button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL SUKSES SUBMISI, NEXT LEVEL, OVERWRITE & NILAI      -->
    <!-- ======================================================== -->
    <div id="modal-submission-success" class="fixed inset-0 bg-slate-950/85 z-[130] hidden flex items-center justify-center p-4 backdrop-blur-md">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-lg flex flex-col border border-emerald-500/40 modal-enter overflow-hidden">
            <div class="p-6 text-center border-b border-slate-800 bg-gradient-to-b from-emerald-950/40 to-slate-900">
                <div class="w-14 h-14 rounded-2xl bg-emerald-600 text-white text-2xl flex items-center justify-center mx-auto mb-3 shadow-lg shadow-emerald-600/30">✓</div>
                <h3 class="text-lg font-black text-white">Tugas Koding Berhasil Disimpan!</h3>
                <p class="text-xs text-slate-300 mt-1 max-w-sm mx-auto" id="success-modal-message">Hasil kodingan Anda telah masuk ke sistem.</p>
                <div id="success-xp-badge-container" class="mt-4 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-950/80 text-emerald-300 text-xs font-bold border border-emerald-700"></div>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <div class="p-3.5 bg-slate-950 rounded-xl border border-slate-800 flex items-center justify-between gap-2">
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Tantangan Diselesaikan</span>
                        <span class="font-bold text-white" id="success-current-challenge-title">-</span>
                    </div>
                    <span class="text-emerald-400 font-bold shrink-0">✓ Tersimpan</span>
                </div>
                <div id="success-next-level-card" class="p-4 bg-blue-950/40 rounded-xl border border-blue-800/80 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="px-2 py-0.5 rounded bg-blue-600 text-white font-bold text-[10px] uppercase" id="success-next-level-badge">Level Berikutnya</span>
                        <span class="text-blue-300 text-[11px] font-semibold">Siap Dikerjakan</span>
                    </div>
                    <h4 class="font-bold text-white text-sm" id="success-next-level-title">-</h4>
                    <p class="text-slate-300 text-[11px] leading-relaxed" id="success-next-level-desc">-</p>
                </div>
                <div id="success-all-completed-card" class="hidden p-5 bg-amber-950/40 rounded-xl border border-amber-600/70 text-center space-y-2.5">
                    <h4 class="font-black text-amber-300 text-base">Seluruh 10 Level Selesai!</h4>
                    <p class="text-slate-300 text-xs">Anda telah menuntaskan seluruh latihan. Cek halaman sertifikat untuk melihat status kelulusan Anda.</p>
                    <a href="{{ route('public.certificate') }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs transition">Lihat Sertifikat ↗</a>
                </div>
            </div>
            <div class="p-4 border-t border-slate-800 bg-slate-950 flex flex-col sm:flex-row justify-end gap-2">
                <button type="button" onclick="closeSubmissionSuccessModal()" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs transition">Tetap di Level Ini</button>
                <button type="button" id="btn-next-level-action" onclick="onLanjutNextLevelClicked()" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs transition">
                    <span id="btn-next-level-text">Lanjut ke Level Berikutnya</span>
                </button>
            </div>
        </div>
    </div>

    <div id="modal-confirm-next-level" class="fixed inset-0 bg-slate-950/85 z-[140] hidden flex items-center justify-center p-4 backdrop-blur-md">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-md border border-blue-500/50 modal-enter overflow-hidden">
            <div class="p-5 border-b border-slate-800 bg-slate-950 flex justify-between items-center">
                <div>
                    <h3 class="font-black text-sm text-white">Mulai Latihan Berikutnya</h3>
                    <span class="text-[10px] text-blue-400 font-bold" id="confirm-next-badge">Level Berikutnya</span>
                </div>
                <button type="button" onclick="closeConfirmNextLevelModal()" class="text-slate-400 hover:text-white text-2xl font-bold leading-none">&times;</button>
            </div>
            <div class="p-5 space-y-3 text-xs text-center">
                <h4 class="text-base font-black text-white" id="confirm-next-title">-</h4>
                <p class="text-slate-400" id="confirm-next-desc">-</p>
                <div class="p-3 bg-blue-950/40 border border-blue-900/60 rounded-xl text-blue-200 leading-relaxed">
                    Pilih langsung menulis kode atau buka instruksi terlebih dahulu.
                </div>
            </div>
            <div class="p-4 border-t border-slate-800 bg-slate-950 flex gap-2">
                <button type="button" onclick="actionConfirmNextDirect()" class="flex-1 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs transition">Lanjut Koding</button>
                <button type="button" onclick="actionConfirmNextWithGuide()" class="flex-1 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs transition">Baca Panduan</button>
            </div>
        </div>
    </div>

    <div id="modal-confirm-overwrite-level" class="fixed inset-0 bg-slate-950/85 z-[145] hidden flex items-center justify-center p-4 backdrop-blur-md">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-lg border border-amber-500/60 modal-enter overflow-hidden">
            <div class="p-5 border-b border-slate-800 bg-slate-950 flex justify-between items-center">
                <div>
                    <h3 class="font-black text-sm text-white">Level Ini Sudah Pernah Dikerjakan</h3>
                    <span class="text-[11px] text-amber-400 font-semibold" id="overwrite-modal-badge">Konfirmasi Pembaruan Tugas</span>
                </div>
                <button type="button" onclick="closeConfirmOverwriteModal()" class="text-slate-400 hover:text-white text-2xl font-bold leading-none">&times;</button>
            </div>
            <div class="p-5 space-y-3 text-xs">
                <p class="text-slate-300">Halo <strong class="text-white">{{ Auth::check() ? Auth::user()->name : 'Siswa' }}</strong>, Anda sudah pernah mengirim tugas:</p>
                <h4 class="text-sm font-black text-amber-300" id="overwrite-modal-title">-</h4>
                <div class="p-3.5 bg-slate-950 rounded-xl border border-slate-800 space-y-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase block">Nilai Saat Ini</span>
                            <span class="text-sm font-black text-white" id="overwrite-modal-score">-</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 font-bold uppercase block">Status</span>
                            <span class="text-xs font-bold text-emerald-400" id="overwrite-modal-status">Tersimpan</span>
                        </div>
                    </div>
                    <div id="overwrite-modal-feedback-box" class="hidden p-2.5 bg-blue-950/40 border border-blue-900/60 rounded-lg text-blue-200">
                        <span class="text-[10px] font-bold text-blue-300 uppercase block">Catatan Guru</span>
                        <p class="text-slate-200 text-[11px] mt-0.5" id="overwrite-modal-feedback-text">-</p>
                    </div>
                </div>
                <div class="p-3.5 bg-amber-950/40 border border-amber-700/60 rounded-xl text-amber-200 text-[11px] leading-relaxed">
                    Jika Anda memilih <strong>Ganti Hasil Lama</strong>, kode lama akan ditimpa dan nilai di-reset ke 0 untuk dinilai ulang oleh guru (XP tidak diduplikasi).
                </div>
            </div>
            <div class="p-4 border-t border-slate-800 bg-slate-950 flex flex-col sm:flex-row gap-2">
                <button type="button" onclick="actionConfirmOverwrite()" class="flex-1 py-2 px-3 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs transition">Ganti Hasil Lama &amp; Reset Nilai</button>
                <button type="button" onclick="actionSwitchToNextIncomplete()" class="flex-1 py-2 px-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs transition">Beralih ke Level Belum Selesai</button>
            </div>
        </div>
    </div>

    <div id="modal-my-grades" class="fixed inset-0 bg-slate-950/85 z-[125] hidden flex items-center justify-center p-4 backdrop-blur-md">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-2xl max-h-[88vh] flex flex-col border border-slate-700 modal-enter overflow-hidden">
            <div class="p-5 border-b border-slate-800 bg-slate-950 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="font-black text-sm sm:text-base text-white">Nilai &amp; Evaluasi Guru Anda</h3>
                    <p class="text-[11px] text-slate-400">Riwayat pengiriman kode, skor, dan umpan balik guru</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="refreshMyGrades()" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-blue-300 text-xs font-bold transition">Muat Ulang</button>
                    <button type="button" onclick="closeMyGradesModal()" class="text-slate-400 hover:text-white text-2xl font-bold leading-none">&times;</button>
                </div>
            </div>
            <div class="p-5 overflow-y-auto space-y-3 flex-1 custom-scrollbar" id="my-grades-list-container"></div>
            <div class="p-4 border-t border-slate-800 bg-slate-950 flex justify-between items-center text-xs">
                <a href="{{ route('siswa.dashboard') }}" class="text-blue-400 hover:underline font-bold">Buka Dashboard Siswa ↗</a>
                <button type="button" onclick="closeMyGradesModal()" class="px-4 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold transition">Tutup</button>
            </div>
        </div>
    </div>

    <div id="modal-custom-alert" class="fixed inset-0 bg-slate-950/85 z-[150] hidden flex items-center justify-center p-4 backdrop-blur-md">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-sm border border-slate-700 modal-enter p-6 text-center">
            <div id="custom-alert-icon" class="w-12 h-12 rounded-xl mx-auto flex items-center justify-center text-xl mb-3"></div>
            <h3 class="font-black text-base text-white" id="custom-alert-title">-</h3>
            <p class="text-xs text-slate-300 mt-1.5 leading-relaxed" id="custom-alert-message">-</p>
            <button type="button" onclick="closeCustomAlert()" class="mt-5 w-full py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs transition">OK, Mengerti</button>
        </div>
    </div>

    <div id="modal-custom-confirm" class="fixed inset-0 bg-slate-950/85 z-[150] hidden flex items-center justify-center p-4 backdrop-blur-md">
        <div class="bg-slate-900 text-slate-100 rounded-2xl shadow-2xl w-full max-w-sm border border-slate-700 modal-enter p-6 text-center">
            <h3 class="font-black text-base text-white" id="custom-confirm-title">Konfirmasi</h3>
            <p class="text-xs text-slate-300 mt-1.5 leading-relaxed" id="custom-confirm-message">-</p>
            <div class="mt-5 flex gap-2">
                <button type="button" onclick="resolveCustomConfirm(false)" class="flex-1 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs transition">Batal</button>
                <button type="button" onclick="resolveCustomConfirm(true)" class="flex-1 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs transition">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <div id="toast-container" class="fixed bottom-5 right-5 z-[160] flex flex-col gap-2 pointer-events-none"></div>

    <!-- CodeMirror 5 Core + Smart Addons -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/closebrackets.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/matchbrackets.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/fold/xml-fold.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/closetag.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/matchtags.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/selection/active-line.min.js"></script>

    <script>
        // ========================================================
        // DATA SERVER & STATE
        // ========================================================
        const codingChallenges = @json($challenges ?? []);
        let completedChallengeMap = @json($completedChallengeMap ?? []);
        let nextIncompleteChallengeId = @json($nextIncompleteChallengeId ?? 'html_struktur');
        let studentSubmissions = @json($userSubmissions ?? []);
        const starterResourceData = @json($starterResource ?? null);
        const isLoggedIn = @json((bool) $user);

        let activeChallenge = null;
        let duplicateDetectedData = null;
        let pendingNextChallenge = null;
        let customConfirmCallback = null;
        let consoleEntries = [];
        let runtimeErrors = [];
        let activeDockTab = 'console';
        let dockCollapsed = false;
        let editorFontSize = 13;
        let lineWrapEnabled = false;
        let cheatsheetLang = 'all';
        let isApplyingProgrammaticChange = false;
        let activePreviewChannel = 'vxai_' + Math.random().toString(36).slice(2, 10);
        let revealedHintLevel = 1;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatInlineTicks(text) {
            return escapeHtml(text).replace(/`([^`]+)`/g, '<code class="inline-chip font-mono">$1</code>');
        }

        // ========================================================
        // INISIALISASI CODEMIRROR 5 DENGAN FITUR IDE MODERN
        // ========================================================
        const sharedKeyMap = {
            'Ctrl-Enter': () => updatePreview(true),
            'Cmd-Enter': () => updatePreview(true),
            'Ctrl-S': () => { kirimKode(); },
            'Cmd-S': () => { kirimKode(); },
            'Shift-Alt-F': (cm) => formatEditor(cm === htmlEditor ? 'html' : (cm === cssEditor ? 'css' : 'js')),
        };

        const editorBase = {
            theme: 'dracula',
            lineNumbers: true,
            tabSize: 2,
            indentUnit: 2,
            autoCloseBrackets: true,
            matchBrackets: true,
            styleActiveLine: true,
            lineWrapping: false,
            extraKeys: sharedKeyMap,
        };

        const htmlEditor = CodeMirror.fromTextArea(document.getElementById('html-code'), {
            ...editorBase,
            mode: 'htmlmixed',
            autoCloseTags: true,
            matchTags: { bothTags: true },
        });
        const cssEditor = CodeMirror.fromTextArea(document.getElementById('css-code'), {
            ...editorBase,
            mode: 'css',
        });
        const jsEditor = CodeMirror.fromTextArea(document.getElementById('js-code'), {
            ...editorBase,
            mode: 'javascript',
        });

        function changeEditorFontSize(delta) {
            editorFontSize = Math.min(18, Math.max(11, editorFontSize + delta));
            document.documentElement.style.setProperty('--cm-font-size', editorFontSize + 'px');
            htmlEditor.refresh(); cssEditor.refresh(); jsEditor.refresh();
        }

        function toggleLineWrap() {
            lineWrapEnabled = !lineWrapEnabled;
            [htmlEditor, cssEditor, jsEditor].forEach(ed => ed.setOption('lineWrapping', lineWrapEnabled));
            const btn = document.getElementById('btn-wrap-toggle');
            if (btn) {
                btn.classList.toggle('bg-blue-600/30', lineWrapEnabled);
                btn.classList.toggle('text-sky-300', lineWrapEnabled);
            }
        }

        function getEditorByLang(lang) {
            if (lang === 'css') return cssEditor;
            if (lang === 'js') return jsEditor;
            return htmlEditor;
        }

        function copyEditorCode(lang) {
            const code = getEditorByLang(lang).getValue();
            if (!navigator.clipboard) {
                showToast('Browser tidak mendukung salin otomatis.', 'error');
                return;
            }
            navigator.clipboard.writeText(code)
                .then(() => showToast(`Kode ${lang.toUpperCase()} disalin ke clipboard!`, 'success'))
                .catch(() => showToast('Gagal menyalin kode.', 'error'));
        }

        function formatEditor(lang) {
            const cm = getEditorByLang(lang);
            const raw = cm.getValue();
            let formatted = raw;
            if (lang === 'html') formatted = simpleFormatHtml(raw);
            else formatted = simpleFormatBraces(raw);
            if (formatted !== raw) {
                const cursor = cm.getCursor();
                cm.setValue(formatted);
                cm.setCursor(cursor);
            }
            showToast(`Kode ${lang.toUpperCase()} dirapikan.`, 'info');
        }

        function simpleFormatBraces(src) {
            const lines = src.replace(/\r\n/g, '\n').split('\n');
            let indent = 0;
            return lines.map(line => {
                const trimmed = line.trim();
                if (!trimmed) return '';
                if (/^[}\])]/.test(trimmed)) indent = Math.max(0, indent - 1);
                const out = '  '.repeat(indent) + trimmed;
                const opens = (trimmed.match(/\{/g) || []).length;
                const closes = (trimmed.match(/\}/g) || []).length;
                const leadingClose = /^[}\]]/.test(trimmed) ? 1 : 0;
                indent = Math.max(0, indent + opens - closes + leadingClose);
                return out;
            }).join('\n');
        }

        function simpleFormatHtml(src) {
            const voidTags = /^(area|base|br|col|embed|hr|img|input|link|meta|param|source|track|wbr)$/i;
            const tokens = src.replace(/>\s+</g, '>\n<').replace(/\r\n/g, '\n').split('\n');
            let indent = 0;
            return tokens.map(line => {
                const t = line.trim();
                if (!t) return '';
                if (/^<\//.test(t)) indent = Math.max(0, indent - 1);
                const out = '  '.repeat(indent) + t;
                const openMatch = t.match(/^<([a-zA-Z0-9-]+)(\s|>)/);
                const isSelfClosing = /\/>$/.test(t) || /^<!/.test(t) || (openMatch && voidTags.test(openMatch[1]));
                const closesSameLine = openMatch && new RegExp(`</${openMatch[1]}>\\s*$`, 'i').test(t);
                if (openMatch && !isSelfClosing && !closesSameLine) indent++;
                return out;
            }).join('\n');
        }

        // ========================================================
        // AUTO-SAVE DRAFT LOKAL (localStorage)
        // ========================================================
        function draftKeyFor(challengeId) {
            return 'vxai_pg_draft_' + (challengeId || 'free');
        }

        function saveDraftLocally() {
            if (isApplyingProgrammaticChange || starterResourceData) return;
            try {
                const key = draftKeyFor(activeChallenge ? activeChallenge.id : 'free');
                localStorage.setItem(key, JSON.stringify({
                    html: htmlEditor.getValue(),
                    css: cssEditor.getValue(),
                    js: jsEditor.getValue(),
                    savedAt: Date.now(),
                }));
                const status = document.getElementById('autosave-status');
                if (status) {
                    const nowTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    status.textContent = `Draft lokal tersimpan (${nowTime})`;
                }
            } catch (e) {}
        }

        function readDraftLocally(challengeId) {
            try {
                const raw = localStorage.getItem(draftKeyFor(challengeId));
                return raw ? JSON.parse(raw) : null;
            } catch (e) {
                return null;
            }
        }

        function clearDraftLocally(challengeId) {
            try { localStorage.removeItem(draftKeyFor(challengeId)); } catch (e) {}
        }

        // ========================================================
        // SANDBOX LIVE PREVIEW + CONSOLE INTERCEPTOR
        // ========================================================
        function buildPreviewDocument(htmlRaw, cssRaw, jsRaw, channelId) {
            const safeJs = jsRaw.replace(/<\/script>/gi, '<\\/script>');
            const safeCss = cssRaw.replace(/<\/style>/gi, '<\\/style>');
            const consoleBridge = `<script>
(function(){
  const CH = ${JSON.stringify(channelId)};
  function fmt(val){
    if (val === undefined) return 'undefined';
    if (val === null) return 'null';
    if (typeof val === 'string') return val;
    if (val instanceof Error) return val.name + ': ' + val.message;
    try { return JSON.stringify(val, null, 2); } catch(e) { return String(val); }
  }
  function send(level, args, meta){
    try {
      window.parent.postMessage({ source: 'vxai-playground', channel: CH, level: level, message: Array.from(args).map(fmt).join(' '), meta: meta || null }, '*');
    } catch(e) {}
  }
  ['log','info','warn','error'].forEach(function(fn){
    const orig = console[fn];
    console[fn] = function(){
      send(fn, arguments);
      if (typeof orig === 'function') orig.apply(console, arguments);
    };
  });
  window.addEventListener('error', function(ev){
    const lineInfo = ev.lineno ? (' (baris ' + ev.lineno + ')') : '';
    send('error', [(ev.message || 'Kesalahan runtime') + lineInfo], { type: 'runtime' });
  });
  window.addEventListener('unhandledrejection', function(ev){
    const reason = ev.reason ? (ev.reason.message || String(ev.reason)) : 'Promise ditolak';
    send('error', ['Unhandled Promise: ' + reason], { type: 'runtime' });
  });
})();
<\/script>`;

            const hasFullDoc = /<!DOCTYPE\s+html|<html[\s>]/i.test(htmlRaw);
            if (hasFullDoc) {
                let doc = htmlRaw;
                if (/<head[^>]*>/i.test(doc)) {
                    doc = doc.replace(/<head[^>]*>/i, (m) => `${m}\n${consoleBridge}\n<style>${safeCss}</style>`);
                } else {
                    doc = consoleBridge + `<style>${safeCss}</style>` + doc;
                }
                if (/<\/body>/i.test(doc)) {
                    doc = doc.replace(/<\/body>/i, `<script>${safeJs}<\/script>\n</body>`);
                } else {
                    doc += `\n<script>${safeJs}<\/script>`;
                }
                return doc;
            }

            return `<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">${consoleBridge}<style>${safeCss}</style></head><body>${htmlRaw}<script>${safeJs}<\/script></body></html>`;
        }

        function updatePreview(manual = false) {
            const t0 = performance.now();
            activePreviewChannel = 'vxai_' + Math.random().toString(36).slice(2, 10);
            consoleEntries = [];
            runtimeErrors = [];
            renderConsole();

            const doc = buildPreviewDocument(htmlEditor.getValue(), cssEditor.getValue(), jsEditor.getValue(), activePreviewChannel);
            document.getElementById('preview-frame').srcdoc = doc;

            const ms = Math.max(1, Math.round(performance.now() - t0));
            const msEl = document.getElementById('preview-render-ms');
            if (msEl) msEl.textContent = `${ms} ms`;

            refreshLiveChecksAndAudit();
            if (manual) showToast('Pratinjau diperbarui!', 'info');
        }

        window.addEventListener('message', (ev) => {
            const d = ev.data;
            if (!d || d.source !== 'vxai-playground' || d.channel !== activePreviewChannel) return;
            const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            consoleEntries.push({ level: d.level || 'log', message: String(d.message ?? ''), time, meta: d.meta || null });
            if (d.level === 'error') {
                runtimeErrors.push(String(d.message ?? ''));
            }
            if (consoleEntries.length > 80) consoleEntries.shift();
            renderConsole();
            if (d.level === 'error') refreshLiveChecksAndAudit();
        });

        function renderConsole() {
            const panel = document.getElementById('dock-panel-console');
            const badge = document.getElementById('console-count-badge');
            const mobileErrDot = document.getElementById('mobile-error-dot');
            const mobileOkDot = document.getElementById('mobile-ok-dot');
            const errCount = consoleEntries.filter(e => e.level === 'error').length;

            if (badge) {
                badge.textContent = errCount;
                badge.classList.toggle('hidden', errCount === 0);
            }
            if (mobileErrDot && mobileOkDot) {
                mobileErrDot.classList.toggle('hidden', errCount === 0);
                mobileOkDot.classList.toggle('hidden', errCount > 0);
            }

            if (!panel) return;
            if (consoleEntries.length === 0) {
                panel.innerHTML = '<div class="text-slate-500 text-[11px]">Tidak ada log atau error runtime. Gunakan <code class="text-sky-300">console.log(...)</code> untuk debug JavaScript.</div>';
                return;
            }

            panel.innerHTML = consoleEntries.map(e => {
                let cls = 'text-slate-200 border-slate-800/80 bg-slate-900/60';
                let tag = 'LOG';
                if (e.level === 'error') { cls = 'text-rose-300 border-rose-800/70 bg-rose-950/35'; tag = 'ERR'; }
                else if (e.level === 'warn') { cls = 'text-amber-300 border-amber-800/70 bg-amber-950/30'; tag = 'WARN'; }
                else if (e.level === 'info') { cls = 'text-sky-300 border-sky-800/70 bg-sky-950/30'; tag = 'INFO'; }
                const hint = e.level === 'error' ? explainJsError(e.message) : '';
                return `<div class="px-2.5 py-1.5 rounded-lg border ${cls} break-words">
                    <div class="flex items-start gap-2">
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-black/30 shrink-0">${tag}</span>
                        <span class="whitespace-pre-wrap flex-1">${escapeHtml(e.message)}</span>
                        <span class="text-[9px] text-slate-500 shrink-0">${escapeHtml(e.time)}</span>
                    </div>
                    ${hint ? `<div class="mt-1 pt-1 border-t border-rose-800/40 text-[10px] font-sans text-rose-200">Petunjuk: ${escapeHtml(hint)}</div>` : ''}
                </div>`;
            }).join('');
            panel.scrollTop = panel.scrollHeight;
        }

        function explainJsError(msg) {
            const m = String(msg || '');
            if (/is not defined/i.test(m)) return 'Variabel atau fungsi belum dideklarasikan, atau ada salah ketik huruf besar/kecil pada namanya.';
            if (/Cannot read properties of null/i.test(m)) return 'Elemen HTML tidak ditemukan (biasanya id di getElementById tidak cocok dengan atribut id di HTML).';
            if (/Cannot read properties of undefined/i.test(m)) return 'Anda mencoba membaca properti dari variabel/array yang masih kosong atau undefined.';
            if (/Unexpected token|Unexpected end/i.test(m)) return 'Ada tanda kurung (), {}, tanda kutip, atau koma yang kurang atau kelebihan.';
            if (/is not a function/i.test(m)) return 'Yang Anda panggil bukan fungsi — cek kembali nama metode atau tipe datanya.';
            return 'Periksa kembali baris yang disebut pada pesan error, terutama penulisan nama variabel dan tanda kurung.';
        }

        function clearConsole() {
            consoleEntries = [];
            runtimeErrors = [];
            renderConsole();
            refreshLiveChecksAndAudit();
        }

        function setViewport(mode, btn) {
            const shell = document.getElementById('preview-frame-shell');
            if (!shell) return;
            document.querySelectorAll('.vp-btn').forEach(b => {
                b.classList.remove('bg-slate-700', 'text-white', 'font-semibold');
                b.classList.add('text-slate-400');
            });
            if (btn) {
                btn.classList.add('bg-slate-700', 'text-white', 'font-semibold');
                btn.classList.remove('text-slate-400');
            }
            if (mode === 'mobile') {
                shell.style.width = '375px';
                shell.className = 'preview-device-frame h-full bg-white flex flex-col border-x-2 border-slate-700 shadow-2xl mx-auto';
            } else if (mode === 'tablet') {
                shell.style.width = '768px';
                shell.className = 'preview-device-frame h-full bg-white flex flex-col border-x-2 border-slate-700 shadow-2xl mx-auto';
            } else {
                shell.style.width = '100%';
                shell.className = 'preview-device-frame w-full h-full bg-white flex flex-col';
            }
        }

        function openPreviewNewTab() {
            const html = buildPreviewDocument(htmlEditor.getValue(), cssEditor.getValue(), jsEditor.getValue(), 'ext');
            const blob = new Blob([html], { type: 'text/html;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            window.open(url, '_blank', 'noopener,noreferrer');
            setTimeout(() => URL.revokeObjectURL(url), 10000);
        }

        // ========================================================
        // DOCK TAB CONTROLS
        // ========================================================
        function switchDockTab(tab) {
            activeDockTab = tab;
            ['console', 'checks', 'tutor'].forEach(t => {
                const btn = document.getElementById('dock-tab-' + t);
                const panel = document.getElementById('dock-panel-' + t);
                const active = (t === tab);
                btn.classList.toggle('text-sky-400', active);
                btn.classList.toggle('border-sky-400', active);
                btn.classList.toggle('text-slate-400', !active);
                btn.classList.toggle('border-transparent', !active);
                panel.classList.toggle('hidden', !active);
            });
            const clearBtn = document.getElementById('btn-clear-console');
            if (clearBtn) clearBtn.classList.toggle('hidden', tab !== 'console');
            if (dockCollapsed) toggleDockCollapse();
        }

        function openDockTab(tab) {
            if (window.innerWidth < 768) {
                const previewBtn = Array.from(document.querySelectorAll('.tab-btn'))[3];
                if (previewBtn) switchTab('preview', previewBtn);
            }
            switchDockTab(tab);
        }

        function toggleDockCollapse() {
            dockCollapsed = !dockCollapsed;
            const dock = document.getElementById('smart-dock');
            const body = document.getElementById('dock-body');
            const btn = document.getElementById('btn-toggle-dock');
            if (dockCollapsed) {
                dock.style.height = '38px';
                body.classList.add('hidden');
                btn.textContent = '▴';
            } else {
                dock.style.height = '196px';
                body.classList.remove('hidden');
                btn.textContent = '▾';
            }
        }

        // ========================================================
        // PEMERIKSA KRITERIA LIVE UNTUK SEMUA 10 SLUG DATABASE
        // ========================================================
        function evaluateChallengeCriteria(chId, html, css, js) {
            const h = String(html || '');
            const c = String(css || '');
            const j = String(js || '');
            let jsValid = true;
            if (j.trim() !== '') { try { new Function(j); } catch (e) { jsValid = false; } }

            const rules = {
                html_struktur: [
                    { label: 'Ada judul utama <h1>', ok: /<h1[\s>]/i.test(h) && /<\/h1>/i.test(h) },
                    { label: 'Ada paragraf <p>', ok: /<p[\s>]/i.test(h) },
                    { label: 'Memakai <strong> dan <em>', ok: /<strong[\s>]/i.test(h) && /<em[\s>]/i.test(h) },
                    { label: 'Ada tautan <a href="...">', ok: /<a[^>]*href\s*=\s*["'][^"']+["']/i.test(h) },
                ],
                html_formulir: [
                    { label: 'Ada elemen <form>', ok: /<form[\s>]/i.test(h) },
                    { label: 'Ada input teks & email', ok: /type\s*=\s*["']text["']/i.test(h) && /type\s*=\s*["']email["']/i.test(h) },
                    { label: 'Validasi atribut required terpasang', ok: /\brequired\b/i.test(h) },
                    { label: 'Ada tombol submit & logika JS', ok: /<button[^>]*type\s*=\s*["']submit["']/i.test(h) && /addEventListener/i.test(j) },
                ],
                html_tabel: [
                    { label: 'Ada struktur <table>, <thead>/<tr>', ok: /<table[\s>]/i.test(h) && /<tr[\s>]/i.test(h) },
                    { label: 'Header tabel memakai <th>', ok: /<th[\s>]/i.test(h) },
                    { label: 'Minimal 3 baris data <td>', ok: (h.match(/<td[\s>]/gi) || []).length >= 3 },
                    { label: 'Styling CSS rapi (border/padding)', ok: /border|padding/i.test(c) },
                ],
                css_flexbox: [
                    { label: 'Mengaktifkan display: flex', ok: /display\s*:\s*flex/i.test(c) },
                    { label: 'Mengatur perataan (justify-content / align-items)', ok: /justify-content|align-items/i.test(c) },
                    { label: 'Memberi jarak antar item (gap)', ok: /\bgap\s*:/i.test(c) },
                    { label: 'Ada elemen container & item HTML', ok: /<(nav|div|section|ul)[\s>]/i.test(h) },
                ],
                css_grid: [
                    { label: 'Mengaktifkan display: grid', ok: /display\s*:\s*grid/i.test(c) },
                    { label: 'Mengatur kolom (grid-template-columns)', ok: /grid-template-columns/i.test(c) },
                    { label: 'Memberi jarak grid (gap)', ok: /\bgap\s*:/i.test(c) },
                    { label: 'Minimal 3 kartu / elemen grid', ok: (h.match(/<(article|div|section)[^>]*class=/gi) || []).length >= 3 },
                ],
                css_animation: [
                    { label: 'Ada efek blur / glassmorphism (backdrop-filter)', ok: /backdrop-filter|rgba\(/i.test(c) },
                    { label: 'Ada transisi halus (transition)', ok: /transition\s*:/i.test(c) },
                    { label: 'Ada efek interaksi :hover', ok: /:hover/i.test(c) },
                    { label: 'Transformasi / animasi (@keyframes atau transform)', ok: /transform\s*:|@keyframes/i.test(c) },
                ],
                js_counter_theme: [
                    { label: 'Sintaks JavaScript valid', ok: jsValid },
                    { label: 'Menangani klik tombol (addEventListener)', ok: /addEventListener/i.test(j) },
                    { label: 'Memperbarui nilai angka (counter)', ok: /(\+\+|--|\+=\s*1|-=\s*1|textContent|innerText)/i.test(j) },
                    { label: 'Pengalih tema (classList.toggle / data-theme)', ok: /classList\.(toggle|add|remove)|data-theme/i.test(j) },
                ],
                js_todolist: [
                    { label: 'Sintaks JavaScript valid', ok: jsValid },
                    { label: 'Menambah elemen DOM (createElement / appendChild)', ok: /createElement|appendChild|insertAdjacentHTML/i.test(j) },
                    { label: 'Menangani form / tombol tambah', ok: /addEventListener/i.test(j) },
                    { label: 'Ada fitur hapus / tandai selesai', ok: /remove\(|classList\.toggle|filter\(/i.test(j) },
                ],
                js_kalkulator: [
                    { label: 'Sintaks JavaScript valid', ok: jsValid },
                    { label: 'Konversi angka (Number / parseFloat / parseInt)', ok: /Number\(|parseFloat|parseInt/i.test(j) },
                    { label: 'Operasi matematika / Math.random()', ok: /Math\.random|[+\-*/]/i.test(j) },
                    { label: 'Menampilkan hasil ke halaman', ok: /textContent|innerText|innerHTML/i.test(j) },
                ],
                js_ai_bot: [
                    { label: 'Sintaks JavaScript valid', ok: jsValid },
                    { label: 'Membaca input pengguna (.value)', ok: /\.value/i.test(j) },
                    { label: 'Percabangan respons (if / switch / includes)', ok: /\bif\s*\(|switch\s*\(|\.includes\(/i.test(j) },
                    { label: 'Menampilkan balasan ke area chat', ok: /createElement|appendChild|innerHTML|textContent/i.test(j) },
                ],
            };

            return rules[chId] || [];
        }

        // ========================================================
        // MESIN AUDIT CERDAS (SATU SUMBER UNTUK DOCK & MODAL)
        // ========================================================
        function analyzeCode() {
            const html = htmlEditor.getValue();
            const css = cssEditor.getValue();
            const js = jsEditor.getValue();
            const findings = [];
            let score = 100;

            if (!html.trim()) {
                findings.push({ type: 'warning', title: 'Editor HTML Masih Kosong', detail: 'Mulai dengan menuliskan struktur dasar seperti <h1>Judul</h1> dan <p>Paragraf</p>.' });
                score -= 25;
            } else {
                if (/<img(?![^>]*\balt=)[^>]*>/i.test(html)) {
                    findings.push({ type: 'tip', title: 'Aksesibilitas Gambar (alt)', detail: 'Tambahkan atribut alt="deskripsi" pada tag <img> agar ramah screen reader & SEO.' });
                    score -= 6;
                }
                if (/<input(?![^>]*\b(aria-label|id)=)[^>]*>/i.test(html)) {
                    findings.push({ type: 'tip', title: 'Label Input Form', detail: 'Beri id dan pasangan <label for="..."> pada input agar form lebih mudah diakses.' });
                    score -= 5;
                }
                if (/<(header|nav|main|footer|section|article|figure)/i.test(html)) {
                    findings.push({ type: 'success', title: 'HTML5 Semantik Bagus', detail: 'Sudah memakai elemen bermakna untuk struktur halaman yang bersih.' });
                } else if (html.length > 160) {
                    findings.push({ type: 'tip', title: 'Pertimbangkan Tag Semantik', detail: 'Gunakan <main>, <section>, atau <article> dibanding menumpuk <div>.' });
                    score -= 4;
                }
            }

            if (css.trim()) {
                const ob = (css.match(/\{/g) || []).length;
                const cb = (css.match(/\}/g) || []).length;
                if (ob !== cb) {
                    findings.push({ type: 'error', title: 'Kurung Kurawal CSS Tidak Seimbang', detail: `Ada ${ob} tanda '{' dan ${cb} tanda '}'. Periksa blok CSS yang belum ditutup.` });
                    score -= 20;
                } else {
                    findings.push({ type: 'success', title: 'Kurung Kurawal CSS Valid', detail: 'Semua blok selektor CSS tertutup dengan benar.' });
                }
                if (/display\s*:\s*(flex|grid)/i.test(css)) {
                    findings.push({ type: 'success', title: 'Layout CSS Modern Aktif', detail: 'Bagus! Sudah memakai Flexbox atau CSS Grid untuk tata letak responsif.' });
                }
                if (/!important/i.test(css)) {
                    findings.push({ type: 'tip', title: 'Kurangi !important', detail: 'Hindari penggunaan !important berlebihan agar stylesheet mudah dirawat.' });
                    score -= 4;
                }
            }

            if (js.trim()) {
                try {
                    new Function(js);
                    findings.push({ type: 'success', title: 'Sintaks JavaScript Valid', detail: 'Tidak ditemukan kesalahan sintaks saat parsing kode JS.' });
                } catch (err) {
                    findings.push({ type: 'error', title: 'Error Sintaks JavaScript', detail: `${err.message} — ${explainJsError(err.message)}` });
                    score -= 30;
                }
                if (/\bvar\s+[a-zA-Z_$]/.test(js)) {
                    findings.push({ type: 'tip', title: 'Gunakan const / let (ES6)', detail: 'Ganti "var" dengan "const" (tetap) atau "let" (berubah) agar cakupan variabel lebih aman.' });
                    score -= 5;
                }
                if (/\beval\s*\(/.test(js)) {
                    findings.push({ type: 'warning', title: 'Peringatan Keamanan: eval()', detail: 'Hindari eval() karena berisiko mengeksekusi kode berbahaya dari input pengguna.' });
                    score -= 15;
                }
                if (/\.innerHTML\s*=/.test(js)) {
                    findings.push({ type: 'tip', title: 'Tips Keamanan DOM (innerHTML)', detail: 'Jika menampilkan teks dari input pengguna, pertimbangkan textContent agar aman dari XSS.' });
                }
                if (/addEventListener/.test(js)) {
                    findings.push({ type: 'success', title: 'Event Listener Modern', detail: 'Sudah memisahkan logika interaksi dengan addEventListener.' });
                }
            }

            if (runtimeErrors.length > 0) {
                findings.unshift({
                    type: 'error',
                    title: `${runtimeErrors.length} Error Runtime Terdeteksi`,
                    detail: `${runtimeErrors[0]} — ${explainJsError(runtimeErrors[0])}`
                });
                score -= Math.min(35, runtimeErrors.length * 18);
            }

            const criteria = activeChallenge ? evaluateChallengeCriteria(activeChallenge.id, html, css, js) : [];
            const passedCount = criteria.filter(c => c.ok).length;

            if (activeChallenge && criteria.length > 0 && passedCount === criteria.length && runtimeErrors.length === 0) {
                findings.unshift({
                    type: 'congrats',
                    title: `Semua Kriteria "${activeChallenge.title}" Terpenuhi!`,
                    detail: `Lolos ${passedCount}/${criteria.length} cek otomatis tanpa error runtime. Klik tombol Kirim untuk menyimpan hasil & XP.`
                });
            }

            score = Math.max(0, Math.min(100, score));
            return { findings, score, criteria, passedCount };
        }

        function refreshLiveChecksAndAudit() {
            const { findings, score, criteria, passedCount } = analyzeCode();

            // Update header & banner badges
            const checkBadge = document.getElementById('dock-checks-badge');
            const bannerPill = document.getElementById('banner-rubric-pill');
            const auditBadge = document.getElementById('dock-audit-badge');
            const tutorPill = document.getElementById('tutor-quality-pill');

            if (checkBadge) {
                checkBadge.textContent = criteria.length ? `${passedCount}/${criteria.length}` : 'Bebas';
                checkBadge.className = 'px-1.5 py-0.2 rounded-full text-[10px] font-mono leading-tight ' +
                    (criteria.length && passedCount === criteria.length ? 'bg-emerald-900/90 text-emerald-300' : 'bg-slate-800 text-slate-300');
            }
            if (bannerPill) {
                bannerPill.textContent = criteria.length ? `${passedCount}/${criteria.length} Kriteria` : 'Mode Bebas';
                bannerPill.className = 'px-2.5 py-1 rounded-md text-[11px] font-mono font-bold border transition ' +
                    (criteria.length && passedCount === criteria.length
                        ? 'bg-emerald-950 text-emerald-300 border-emerald-700'
                        : 'bg-slate-800 text-amber-300 border-slate-700 hover:border-slate-500');
            }
            if (auditBadge) {
                auditBadge.textContent = score;
                auditBadge.className = 'px-1.5 py-0.2 rounded-full text-[10px] font-mono leading-tight ' +
                    (score >= 85 ? 'bg-emerald-950 text-emerald-300' : (score >= 60 ? 'bg-amber-950 text-amber-300' : 'bg-rose-950 text-rose-300'));
            }
            if (tutorPill) {
                tutorPill.textContent = `Skor Kualitas: ${score}/100`;
            }

            // Render Cek Tugas dock panel
            const checksPanel = document.getElementById('dock-panel-checks');
            if (checksPanel) {
                if (!activeChallenge || criteria.length === 0) {
                    checksPanel.innerHTML = '<div class="text-slate-400 p-2">Pilih salah satu latihan dari menu <strong>Latihan</strong> di atas untuk mengaktifkan pemeriksa kriteria otomatis.</div>';
                } else {
                    const pct = Math.round((passedCount / criteria.length) * 100);
                    checksPanel.innerHTML = `
                        <div class="flex items-center gap-2 mb-2">
                            <div class="flex-1 h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full transition-all duration-300 ${pct === 100 ? 'bg-emerald-400' : 'bg-blue-500'}" style="width:${pct}%"></div>
                            </div>
                            <span class="text-[10px] font-mono ${pct === 100 ? 'text-emerald-300' : 'text-slate-300'} font-bold">${pct}%</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                            ${criteria.map(c => `
                                <div class="px-2.5 py-1.5 rounded-lg border flex items-center gap-2 ${c.ok ? 'bg-emerald-950/35 border-emerald-800/70 text-emerald-200' : 'bg-slate-900 border-slate-800 text-slate-300'}">
                                    <span class="font-bold shrink-0">${c.ok ? '✓' : '○'}</span>
                                    <span class="leading-tight">${escapeHtml(c.label)}</span>
                                </div>
                            `).join('')}
                        </div>
                    `;
                }
            }

            // Render Audit Live dock panel
            const tutorPanel = document.getElementById('dock-panel-tutor');
            if (tutorPanel) {
                tutorPanel.innerHTML = findings.slice(0, 6).map(f => renderFindingCardHtml(f, true)).join('');
            }
        }

        function renderFindingCardHtml(f, compact = false) {
            let borderClass = 'border-slate-800 bg-slate-900/70';
            let tag = 'INFO';
            let titleColor = 'text-white';
            if (f.type === 'congrats') { borderClass = 'border-emerald-600 bg-emerald-950/40'; tag = 'SIAP'; titleColor = 'text-emerald-300'; }
            else if (f.type === 'success') { borderClass = 'border-emerald-900/80 bg-slate-900/70'; tag = 'OK'; titleColor = 'text-emerald-400'; }
            else if (f.type === 'error') { borderClass = 'border-rose-800/90 bg-rose-950/30'; tag = 'ERR'; titleColor = 'text-rose-300'; }
            else if (f.type === 'warning') { borderClass = 'border-amber-800/80 bg-amber-950/25'; tag = 'CEK'; titleColor = 'text-amber-300'; }
            else if (f.type === 'tip') { borderClass = 'border-sky-900/80 bg-slate-900/70'; tag = 'TIP'; titleColor = 'text-sky-300'; }

            return `<div class="${compact ? 'p-2.5' : 'p-3.5'} rounded-xl border ${borderClass} flex items-start gap-2.5">
                <span class="px-1.5 py-0.5 rounded text-[9px] font-mono font-bold bg-black/30 ${titleColor} shrink-0 mt-0.5">${tag}</span>
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-xs ${titleColor}">${escapeHtml(f.title)}</h4>
                    <p class="text-slate-300 text-[11px] leading-relaxed mt-0.5">${escapeHtml(f.detail)}</p>
                </div>
            </div>`;
        }

        function runAiInspection() {
            const { findings } = analyzeCode();
            const container = document.getElementById('ai-inspection-results');
            if (container) {
                container.innerHTML = findings.map(f => renderFindingCardHtml(f, false)).join('');
            }
        }

        // ========================================================
        // MODAL TUTOR, PETUNJUK BERTAHAP & KAMUS INTERAKTIF
        // ========================================================
        function openAiTutorModal() {
            document.getElementById('modal-ai-tutor').classList.remove('hidden');
            runAiInspection();
            setupAiChallengeHints();
        }
        function closeAiTutorModal() { document.getElementById('modal-ai-tutor').classList.add('hidden'); }

        function switchAiTab(tabName) {
            ['inspect', 'hint', 'best-practice'].forEach(t => {
                const btn = document.getElementById('tab-ai-' + t);
                const content = document.getElementById('ai-content-' + t);
                const active = (t === tabName);
                btn.classList.toggle('text-sky-400', active);
                btn.classList.toggle('border-sky-400', active);
                btn.classList.toggle('text-slate-400', !active);
                btn.classList.toggle('border-transparent', !active);
                content.classList.toggle('hidden', !active);
            });
        }

        function setupAiChallengeHints() {
            const titleEl = document.getElementById('ai-hint-challenge-title');
            const bodyEl = document.getElementById('ai-hint-challenge-body');
            const box = document.getElementById('ai-hint-progressive-container');
            box.innerHTML = '';

            if (!activeChallenge) {
                titleEl.textContent = 'Belum Ada Tantangan Aktif';
                bodyEl.textContent = 'Buka menu "Latihan" untuk memilih level HTML, CSS, atau JavaScript agar mendapatkan petunjuk bertahap.';
                return;
            }

            titleEl.textContent = `${activeChallenge.title} (${activeChallenge.levelBadge})`;
            bodyEl.textContent = activeChallenge.desc;

            const steps = Array.isArray(activeChallenge.instructions) ? activeChallenge.instructions : [];
            const visibleCount = Math.min(steps.length, revealedHintLevel);
            for (let i = 0; i < visibleCount; i++) {
                const d = document.createElement('div');
                d.className = 'bg-slate-900 p-3 rounded-xl border border-slate-800 text-xs';
                d.innerHTML = `<span class="font-bold text-amber-300 block mb-1">Petunjuk ${i + 1}</span><span class="text-slate-200 leading-relaxed">${formatInlineTicks(steps[i])}</span>`;
                box.appendChild(d);
            }

            if (visibleCount < steps.length) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'mt-1 px-3 py-1.5 rounded-lg bg-amber-600/20 hover:bg-amber-600/35 text-amber-300 border border-amber-500/40 font-bold text-[11px] transition';
                btn.textContent = `Buka Petunjuk ${visibleCount + 1} dari ${steps.length}`;
                btn.onclick = () => { revealedHintLevel++; setupAiChallengeHints(); };
                box.appendChild(btn);
            }
        }

        const cheatsheetItems = [
            { lang: 'html', title: 'Judul & Paragraf', desc: 'Struktur teks utama halaman', code: '<header>\n  <h1>Judul Utama</h1>\n  <p>Tulis paragraf pembuka di sini.</p>\n</header>' },
            { lang: 'html', title: 'Gambar Aksesibel', desc: 'Tag img dengan alt deskriptif', code: '<img src="https://placehold.co/600x320" alt="Deskripsi gambar" width="600" height="320">' },
            { lang: 'html', title: 'Form Input + Label', desc: 'Kolom input dengan validasi required', code: '<label for="nama">Nama Lengkap</label>\n<input id="nama" type="text" placeholder="Ketik nama..." required>' },
            { lang: 'html', title: 'Tabel Data', desc: 'Struktur tabel rapi dengan header', code: '<table>\n  <thead><tr><th>Nama</th><th>Nilai</th></tr></thead>\n  <tbody><tr><td>Budi</td><td>90</td></tr></tbody>\n</table>' },
            { lang: 'css', title: 'Flexbox Center', desc: 'Tengahkan elemen secara horizontal & vertikal', code: '.center {\n  display: flex;\n  justify-content: center;\n  align-items: center;\n  gap: 1rem;\n}' },
            { lang: 'css', title: 'CSS Grid Responsif', desc: 'Kolom otomatis tanpa banyak media query', code: '.grid {\n  display: grid;\n  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));\n  gap: 1rem;\n}' },
            { lang: 'css', title: 'Efek Hover Halus', desc: 'Animasi naik sedikit saat diarahkan kursor', code: '.card {\n  border-radius: 12px;\n  transition: transform 0.25s ease, box-shadow 0.25s ease;\n}\n.card:hover {\n  transform: translateY(-4px);\n}' },
            { lang: 'js', title: 'Event Listener Klik', desc: 'Menjalankan aksi saat tombol ditekan', code: 'const btn = document.getElementById("tombol");\nif (btn) {\n  btn.addEventListener("click", () => {\n    console.log("Tombol diklik!");\n  });\n}' },
            { lang: 'js', title: 'Validasi Input Form', desc: 'Cegah reload & cek nilai kosong', code: 'const form = document.querySelector("form");\nif (form) {\n  form.addEventListener("submit", (e) => {\n    e.preventDefault();\n    console.log("Form terkirim aman!");\n  });\n}' },
            { lang: 'js', title: 'Manipulasi Teks Aman', desc: 'Ubah isi elemen tanpa risiko XSS', code: 'const output = document.getElementById("output");\nif (output) {\n  output.textContent = "Halo dari JavaScript!";\n}' },
        ];

        function openHintModal() {
            renderCheatsheet();
            document.getElementById('hint-modal').classList.remove('hidden');
        }
        function closeHintModal() { document.getElementById('hint-modal').classList.add('hidden'); }

        function setCheatsheetLang(lang, btn) {
            cheatsheetLang = lang;
            document.querySelectorAll('.cs-lang-btn').forEach(b => {
                b.className = 'cs-lang-btn px-2.5 py-1.5 rounded-lg bg-slate-800 text-slate-300';
            });
            btn.className = 'cs-lang-btn px-2.5 py-1.5 rounded-lg bg-blue-600 text-white';
            renderCheatsheet();
        }

        function renderCheatsheet() {
            const q = (document.getElementById('cheatsheet-search')?.value || '').trim().toLowerCase();
            const list = document.getElementById('cheatsheet-list');
            if (!list) return;
            const items = cheatsheetItems.filter(it => {
                const langOk = cheatsheetLang === 'all' || it.lang === cheatsheetLang;
                const qOk = !q || it.title.toLowerCase().includes(q) || it.desc.toLowerCase().includes(q) || it.code.toLowerCase().includes(q);
                return langOk && qOk;
            });
            if (items.length === 0) {
                list.innerHTML = '<div class="col-span-full text-center text-slate-500 py-8">Tidak ditemukan snippet yang cocok.</div>';
                return;
            }
            list.innerHTML = items.map((it, idx) => {
                const origIdx = cheatsheetItems.indexOf(it);
                const langColor = it.lang === 'html' ? 'text-orange-400 bg-orange-950/60 border-orange-800/70' : (it.lang === 'css' ? 'text-sky-400 bg-sky-950/60 border-sky-800/70' : 'text-yellow-300 bg-yellow-950/60 border-yellow-800/70');
                return `<div class="bg-slate-950 p-3.5 rounded-xl border border-slate-800 flex flex-col justify-between gap-2.5">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-white text-xs">${escapeHtml(it.title)}</span>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-mono uppercase border ${langColor}">${it.lang}</span>
                        </div>
                        <p class="text-[11px] text-slate-400">${escapeHtml(it.desc)}</p>
                        <pre class="bg-slate-900 border border-slate-800 rounded-lg p-2 text-[10.5px] text-slate-200 overflow-x-auto"><code>${escapeHtml(it.code)}</code></pre>
                    </div>
                    <button type="button" onclick="insertSnippet(${origIdx})" class="w-full py-1.5 rounded-lg bg-slate-800 hover:bg-blue-600 text-slate-200 hover:text-white font-bold text-[11px] transition">
                        Sisipkan ke Editor ${it.lang.toUpperCase()}
                    </button>
                </div>`;
            }).join('');
        }

        function insertSnippet(idx) {
            const it = cheatsheetItems[idx];
            if (!it) return;
            const cm = getEditorByLang(it.lang);
            const current = cm.getValue();
            cm.setValue(current ? (current.trimEnd() + '\n\n' + it.code) : it.code);
            updatePreview(false);
            closeHintModal();
            showToast(`Snippet "${it.title}" disisipkan ke tab ${it.lang.toUpperCase()}!`, 'success');
        }

        // ========================================================
        // KATALOG TANTANGAN, PROGRESS & MUAT LATIHAN
        // ========================================================
        function syncProgressIndicators() {
            const total = codingChallenges.length || 10;
            const done = Object.keys(completedChallengeMap || {}).filter(id => codingChallenges.some(c => c.id === id)).length;
            const pill = document.getElementById('header-progress-pill');
            const bar = document.getElementById('modal-progress-bar');
            const lbl = document.getElementById('modal-progress-label');
            if (pill) pill.textContent = `${done}/${total}`;
            if (bar) bar.style.width = `${Math.round((done / total) * 100)}%`;
            if (lbl) lbl.textContent = `${done} / ${total} selesai`;
        }

        function openChallengeModal() {
            syncProgressIndicators();
            renderChallengeCards('all');
            document.getElementById('modal-challenges').classList.remove('hidden');
        }
        function closeChallengeModal() { document.getElementById('modal-challenges').classList.add('hidden'); }

        function openChallengeInstructions() {
            if (!activeChallenge) return;
            document.getElementById('instruction-modal-title').textContent = activeChallenge.title;
            document.getElementById('instruction-modal-badge').textContent = activeChallenge.levelBadge;
            document.getElementById('instruction-modal-desc').textContent = activeChallenge.desc;

            const stepsContainer = document.getElementById('instruction-modal-steps');
            stepsContainer.innerHTML = '';
            (activeChallenge.instructions || []).forEach(step => {
                const li = document.createElement('li');
                li.innerHTML = formatInlineTicks(step);
                stepsContainer.appendChild(li);
            });
            document.getElementById('modal-instructions').classList.remove('hidden');
        }
        function closeChallengeInstructions() { document.getElementById('modal-instructions').classList.add('hidden'); }
        function closeChallengeBanner() { document.getElementById('challenge-banner').classList.add('hidden'); }

        function filterChallengeTab(filter, btn) {
            document.querySelectorAll('.challenge-tab-btn').forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white');
                b.classList.add('bg-slate-800', 'text-slate-300');
            });
            btn.classList.add('bg-blue-600', 'text-white');
            btn.classList.remove('bg-slate-800', 'text-slate-300');
            renderChallengeCards(filter);
        }

        function renderChallengeCards(filter) {
            const container = document.getElementById('challenge-list-container');
            container.innerHTML = '';
            const filtered = filter === 'all' ? codingChallenges : codingChallenges.filter(c => c.level === filter);

            filtered.forEach(ch => {
                const isCompleted = completedChallengeMap && completedChallengeMap[ch.id];
                const isNextTarget = (ch.id === nextIncompleteChallengeId && !isCompleted);
                const hasDraft = !!readDraftLocally(ch.id);

                let borderClass = 'border-slate-800 hover:border-slate-600 bg-slate-950';
                if (isCompleted) borderClass = 'border-emerald-800/80 bg-slate-950';
                else if (isNextTarget) borderClass = 'border-blue-500/80 bg-blue-950/20';

                let badgeColor = 'bg-emerald-950 text-emerald-300 border-emerald-800';
                if (ch.level === 'menengah') badgeColor = 'bg-blue-950 text-blue-300 border-blue-800';
                if (ch.level === 'mahir') badgeColor = 'bg-purple-950 text-purple-300 border-purple-800';

                let statusPill = '';
                if (isCompleted) {
                    const scoreText = isCompleted.score > 0 ? `Nilai: ${isCompleted.score}/100` : 'Terkirim';
                    statusPill = `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-950 text-emerald-300 border border-emerald-700">✓ ${escapeHtml(scoreText)}</span>`;
                } else if (isNextTarget) {
                    statusPill = '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-950 text-sky-300 border border-sky-700">Target Berikutnya</span>';
                }
                const draftPill = hasDraft ? '<span class="px-2 py-0.5 rounded-full text-[10px] font-mono bg-amber-950/70 text-amber-300 border border-amber-800/70">Draft Lokal</span>' : '';

                const card = document.createElement('div');
                card.className = `${borderClass} p-4 rounded-xl border transition flex flex-col md:flex-row justify-between items-start md:items-center gap-3`;
                card.innerHTML = `
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5 mb-1">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border ${badgeColor}">${escapeHtml(ch.levelBadge)}</span>
                            ${statusPill}
                            ${draftPill}
                        </div>
                        <h3 class="font-bold text-sm text-white">${escapeHtml(ch.title)}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed mt-0.5">${escapeHtml(ch.desc)}</p>
                    </div>
                    <button type="button" onclick="loadChallenge('${escapeHtml(ch.id)}')" class="px-4 py-2 rounded-lg text-xs font-bold shrink-0 transition ${isNextTarget ? 'bg-blue-600 hover:bg-blue-500 text-white' : 'bg-slate-800 hover:bg-blue-600 text-slate-200 hover:text-white border border-slate-700'}">
                        ${isCompleted ? 'Buka Ulang' : 'Muat Latihan'}
                    </button>
                `;
                container.appendChild(card);
            });
        }

        function loadChallenge(id, ignoreDraft = false) {
            const ch = codingChallenges.find(c => c.id === id);
            if (!ch) return;

            activeChallenge = ch;
            revealedHintLevel = 1;
            const draft = !ignoreDraft ? readDraftLocally(id) : null;

            isApplyingProgrammaticChange = true;
            htmlEditor.setValue(draft && draft.html !== undefined ? draft.html : (ch.html || ''));
            cssEditor.setValue(draft && draft.css !== undefined ? draft.css : (ch.css || ''));
            jsEditor.setValue(draft && draft.js !== undefined ? draft.js : (ch.js || ''));
            isApplyingProgrammaticChange = false;

            const status = document.getElementById('autosave-status');
            if (status) status.textContent = draft ? 'Draft lokal dipulihkan' : 'Siap menulis kode';

            const banner = document.getElementById('challenge-banner');
            const badge = document.getElementById('challenge-banner-badge');
            badge.textContent = ch.levelBadge;
            if (ch.level === 'pemula') badge.className = 'px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-950 text-emerald-300 border border-emerald-800 shrink-0';
            else if (ch.level === 'menengah') badge.className = 'px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-950 text-blue-300 border border-blue-800 shrink-0';
            else badge.className = 'px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-950 text-purple-300 border border-purple-800 shrink-0';

            document.getElementById('challenge-banner-title').textContent = ch.title;
            document.getElementById('challenge-banner-desc').textContent = ch.desc;
            banner.classList.remove('hidden');

            updatePreview(false);
            syncProgressIndicators();
            closeChallengeModal();
            if (draft) showToast(`Draft lokal "${ch.title}" dipulihkan.`, 'info');
        }

        function resetCurrentChallenge() {
            if (!activeChallenge) return;
            showCustomConfirm(
                'Reset Kode Tantangan?',
                `Kembalikan "${activeChallenge.title}" ke kode awal dan hapus draft lokal tersimpan?`,
                (confirmed) => {
                    if (confirmed) {
                        clearDraftLocally(activeChallenge.id);
                        loadChallenge(activeChallenge.id, true);
                        showToast('Kode dikembalikan ke kondisi awal.', 'info');
                    }
                }
            );
        }

        // ========================================================
        // DEBOUNCE PREVIEW + AUTOSAVE
        // ========================================================
        let previewTimer;
        function handleEditorChange() {
            if (isApplyingProgrammaticChange) return;
            clearTimeout(previewTimer);
            previewTimer = setTimeout(() => {
                saveDraftLocally();
                if (document.getElementById('toggle-autorun')?.checked) {
                    updatePreview(false);
                } else {
                    refreshLiveChecksAndAudit();
                }
            }, 350);
        }
        htmlEditor.on('change', handleEditorChange);
        cssEditor.on('change', handleEditorChange);
        jsEditor.on('change', handleEditorChange);

        function switchTab(tabName, btn) {
            if (window.innerWidth >= 768) return;
            document.querySelectorAll('.pane').forEach(el => {
                el.classList.remove('mobile-flex');
                el.classList.add('mobile-hidden');
            });

            if (tabName === 'html') {
                document.getElementById('pane-html').classList.replace('mobile-hidden', 'mobile-flex');
            } else if (tabName === 'css' || tabName === 'js') {
                document.getElementById('wrapper-css-js').classList.replace('mobile-hidden', 'mobile-flex');
                document.getElementById('pane-' + tabName).classList.replace('mobile-hidden', 'mobile-flex');
            } else if (tabName === 'preview') {
                document.getElementById('pane-preview').classList.replace('mobile-hidden', 'mobile-flex');
            }

            setTimeout(() => {
                if (tabName === 'html') htmlEditor.refresh();
                if (tabName === 'css') cssEditor.refresh();
                if (tabName === 'js') jsEditor.refresh();
            }, 40);

            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('text-orange-400', 'border-orange-400', 'bg-slate-800/50');
                b.classList.add('text-slate-400', 'border-transparent');
            });
            btn.classList.remove('text-slate-400', 'border-transparent');
            btn.classList.add('text-orange-400', 'border-orange-400', 'bg-slate-800/50');
        }

        // ========================================================
        // PENGIRIMAN KODE, DUPLIKAT 409 & RIWAYAT NILAI
        // ========================================================
        function kirimKode(overwrite = false) {
            const btn = document.getElementById('btn-submit');
            const origHtml = btn.innerHTML;
            btn.textContent = 'Menyimpan...';
            btn.disabled = true;

            const challengeId = activeChallenge ? activeChallenge.id : '';
            const challengeTitle = activeChallenge ? activeChallenge.title : 'Eksplorasi Bebas';

            fetch('{{ route("public.playground.submit") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    html_code: htmlEditor.getValue(),
                    css_code: cssEditor.getValue(),
                    js_code: jsEditor.getValue(),
                    challenge_id: challengeId,
                    challenge_title: challengeTitle,
                    overwrite: overwrite === true
                })
            })
            .then(async res => {
                let data = null;
                try { data = await res.json(); } catch (e) {}
                if (res.status === 409 || (data && data.is_duplicate)) {
                    btn.innerHTML = origHtml; btn.disabled = false;
                    openConfirmOverwriteModal(data);
                    return null;
                }
                if (!res.ok) throw new Error((data && data.message) ? data.message : ('Server merespons status: ' + res.status));
                return data;
            })
            .then(data => {
                if (!data) return;
                btn.innerHTML = origHtml; btn.disabled = false;

                if (challengeId) {
                    completedChallengeMap[challengeId] = { challenge_id: challengeId, challenge_title: challengeTitle, score: 0, feedback: null, created_at: 'Baru saja' };
                    clearDraftLocally(challengeId);
                }
                updateNextIncompleteChallenge();
                syncProgressIndicators();

                const currentIdx = activeChallenge ? codingChallenges.findIndex(c => c.id === activeChallenge.id) : 0;
                const nextChallenge = (currentIdx >= 0 && currentIdx < codingChallenges.length - 1) ? codingChallenges[currentIdx + 1] : null;

                if (data.is_logged_in) {
                    if (overwrite) {
                        const idx = studentSubmissions.findIndex(s => (s.challenge_id && s.challenge_id === challengeId) || (s.challenge_title && s.challenge_title === challengeTitle));
                        if (idx !== -1) {
                            Object.assign(studentSubmissions[idx], { score: 0, feedback: null, html_code: htmlEditor.getValue(), css_code: cssEditor.getValue(), js_code: jsEditor.getValue(), created_at: 'Diperbarui baru saja' });
                        }
                    } else {
                        studentSubmissions.unshift({ challenge_id: challengeId, challenge_title: challengeTitle, score: 0, feedback: '', created_at: 'Baru saja', html_code: htmlEditor.getValue(), css_code: cssEditor.getValue(), js_code: jsEditor.getValue() });
                    }
                }
                openSubmissionSuccessModal(data, activeChallenge, nextChallenge, currentIdx, overwrite);
            })
            .catch(err => {
                btn.innerHTML = origHtml; btn.disabled = false;
                showCustomAlert('Pemberitahuan Sistem', err.message, 'error');
            });
        }

        function openSubmissionSuccessModal(data, currentCh, nextCh, currentIdx, isOverwrite = false) {
            pendingNextChallenge = nextCh;
            document.getElementById('success-modal-message').textContent = data.message || 'Kode berhasil disimpan!';
            document.getElementById('success-current-challenge-title').textContent = currentCh ? currentCh.title : 'Eksplorasi Bebas';

            const xpEl = document.getElementById('success-xp-badge-container');
            if (isOverwrite) {
                xpEl.className = 'mt-4 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-950/80 text-amber-300 text-xs font-bold border border-amber-700';
                xpEl.textContent = 'Hasil diperbarui (nilai di-reset ke 0 untuk dinilai ulang guru)';
            } else if (data.is_logged_in) {
                xpEl.className = 'mt-4 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-950/80 text-emerald-300 text-xs font-bold border border-emerald-700';
                xpEl.textContent = `+${data.xp_earned || 25} XP diperoleh · Total ${data.total_xp || 0} XP (Level ${data.level || 1})`;
            } else {
                xpEl.className = 'mt-4 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-800 text-slate-300 text-xs font-bold border border-slate-700';
                xpEl.textContent = 'Tersimpan dalam mode publik (Tamu)';
            }

            const nextCard = document.getElementById('success-next-level-card');
            const doneCard = document.getElementById('success-all-completed-card');
            const btnNext = document.getElementById('btn-next-level-action');
            if (nextCh) {
                nextCard.classList.remove('hidden'); doneCard.classList.add('hidden'); btnNext.classList.remove('hidden');
                document.getElementById('success-next-level-badge').textContent = `Level ${currentIdx + 2} · ${nextCh.levelBadge}`;
                document.getElementById('success-next-level-title').textContent = nextCh.title;
                document.getElementById('success-next-level-desc').textContent = nextCh.desc;
                document.getElementById('btn-next-level-text').textContent = `Lanjut ke Level ${currentIdx + 2}`;
            } else {
                nextCard.classList.add('hidden'); btnNext.classList.add('hidden'); doneCard.classList.remove('hidden');
            }
            document.getElementById('modal-submission-success').classList.remove('hidden');
        }

        function closeSubmissionSuccessModal() { document.getElementById('modal-submission-success').classList.add('hidden'); }
        function onLanjutNextLevelClicked() { if (!pendingNextChallenge) return; closeSubmissionSuccessModal(); openConfirmNextLevelModal(pendingNextChallenge); }
        function openConfirmNextLevelModal(nextCh) {
            document.getElementById('confirm-next-badge').textContent = nextCh.levelBadge;
            document.getElementById('confirm-next-title').textContent = nextCh.title;
            document.getElementById('confirm-next-desc').textContent = nextCh.desc;
            document.getElementById('modal-confirm-next-level').classList.remove('hidden');
        }
        function closeConfirmNextLevelModal() { document.getElementById('modal-confirm-next-level').classList.add('hidden'); }
        function actionConfirmNextDirect() { if (!pendingNextChallenge) return; const t = pendingNextChallenge; closeConfirmNextLevelModal(); loadChallenge(t.id); }
        function actionConfirmNextWithGuide() { if (!pendingNextChallenge) return; const t = pendingNextChallenge; closeConfirmNextLevelModal(); loadChallenge(t.id); openChallengeInstructions(); }

        function openConfirmOverwriteModal(d) {
            duplicateDetectedData = d;
            document.getElementById('overwrite-modal-title').textContent = d.challenge_title || (activeChallenge ? activeChallenge.title : 'Tantangan Koding');
            const scoreEl = document.getElementById('overwrite-modal-score');
            const statusEl = document.getElementById('overwrite-modal-status');
            if (d.existing_score > 0) { scoreEl.textContent = `${d.existing_score} / 100`; statusEl.textContent = 'Sudah Dinilai Guru'; }
            else { scoreEl.textContent = '0 / 100 (Belum Dinilai)'; statusEl.textContent = 'Menunggu Evaluasi'; }
            const fbBox = document.getElementById('overwrite-modal-feedback-box');
            if (d.existing_feedback) { fbBox.classList.remove('hidden'); document.getElementById('overwrite-modal-feedback-text').textContent = `"${d.existing_feedback}"`; }
            else fbBox.classList.add('hidden');
            document.getElementById('modal-confirm-overwrite-level').classList.remove('hidden');
        }
        function closeConfirmOverwriteModal() { document.getElementById('modal-confirm-overwrite-level').classList.add('hidden'); duplicateDetectedData = null; }
        function actionConfirmOverwrite() { closeConfirmOverwriteModal(); kirimKode(true); }
        function actionSwitchToNextIncomplete() {
            closeConfirmOverwriteModal();
            updateNextIncompleteChallenge();
            if (nextIncompleteChallengeId && codingChallenges.some(c => c.id === nextIncompleteChallengeId)) {
                loadChallenge(nextIncompleteChallengeId);
            }
        }
        function updateNextIncompleteChallenge() {
            const next = codingChallenges.find(c => !completedChallengeMap[c.id]);
            nextIncompleteChallengeId = next ? next.id : (codingChallenges.length ? codingChallenges[codingChallenges.length - 1].id : 'html_struktur');
        }

        function openMyGradesModal() { renderMyGrades(); document.getElementById('modal-my-grades').classList.remove('hidden'); }
        function closeMyGradesModal() { document.getElementById('modal-my-grades').classList.add('hidden'); }
        function refreshMyGrades() {
            fetch('{{ route("public.playground.grades") }}')
                .then(r => r.json())
                .then(data => {
                    if (data && data.submissions) {
                        studentSubmissions = data.submissions;
                        renderMyGrades();
                        showToast('Riwayat nilai diperbarui!', 'success');
                    }
                })
                .catch(() => showToast('Gagal menyinkronkan nilai.', 'error'));
        }
        function renderMyGrades() {
            const container = document.getElementById('my-grades-list-container');
            if (!studentSubmissions || studentSubmissions.length === 0) {
                container.innerHTML = '<div class="py-10 text-center text-slate-400 text-xs">Belum ada tugas terkirim. Gunakan tombol <strong>Kirim</strong> untuk menyimpan latihan.</div>';
                return;
            }
            container.innerHTML = studentSubmissions.map((sub, idx) => {
                const badge = sub.score > 0
                    ? `<span class="px-2.5 py-1 rounded-lg text-xs font-bold border ${sub.score >= 85 ? 'bg-emerald-950/80 text-emerald-300 border-emerald-700' : (sub.score >= 75 ? 'bg-blue-950/80 text-blue-300 border-blue-700' : 'bg-amber-950/80 text-amber-300 border-amber-700')}">Skor: ${sub.score}/100</span>`
                    : '<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-950/60 text-amber-300 border border-amber-800">Menunggu Nilai</span>';
                const fb = sub.feedback
                    ? `<div class="p-2.5 bg-blue-950/40 border border-blue-900/60 rounded-lg text-xs text-blue-100"><span class="text-[10px] font-bold text-blue-300 uppercase block">Catatan Guru</span>"${escapeHtml(sub.feedback)}"</div>`
                    : '<div class="text-[11px] text-slate-500 italic">Belum ada catatan guru.</div>';
                return `<div class="bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-bold text-white text-xs block truncate">${escapeHtml(sub.challenge_title || ('Tugas #' + (idx + 1)))}</span>
                            <span class="text-[10px] text-slate-500 font-mono">${escapeHtml(sub.created_at || '')}</span>
                        </div>
                        ${badge}
                    </div>
                    ${fb}
                    <div class="flex justify-end"><button type="button" onclick="loadHistorySubmissionToPlayground(${idx})" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-blue-600 text-slate-200 hover:text-white text-[11px] font-bold border border-slate-700 transition">Muat Kode ke Editor</button></div>
                </div>`;
            }).join('');
        }
        function loadHistorySubmissionToPlayground(idx) {
            const sub = studentSubmissions[idx];
            if (!sub) return;
            isApplyingProgrammaticChange = true;
            htmlEditor.setValue(sub.html_code || '');
            cssEditor.setValue(sub.css_code || '');
            jsEditor.setValue(sub.js_code || '');
            isApplyingProgrammaticChange = false;
            updatePreview(false);
            closeMyGradesModal();
            showToast(`Kode "${sub.challenge_title || 'Tugas'}" dimuat ke editor!`, 'success');
        }

        // ========================================================
        // CUSTOM ALERT, CONFIRM, TOAST & EKSPOR HTML
        // ========================================================
        function showCustomAlert(title, message, type = 'info') {
            const iconEl = document.getElementById('custom-alert-icon');
            if (type === 'error') { iconEl.className = 'w-12 h-12 rounded-xl mx-auto flex items-center justify-center text-xl mb-3 bg-rose-950/60 text-rose-400 border border-rose-800'; iconEl.textContent = '!'; }
            else if (type === 'success') { iconEl.className = 'w-12 h-12 rounded-xl mx-auto flex items-center justify-center text-xl mb-3 bg-emerald-950/60 text-emerald-400 border border-emerald-800'; iconEl.textContent = '✓'; }
            else { iconEl.className = 'w-12 h-12 rounded-xl mx-auto flex items-center justify-center text-xl mb-3 bg-blue-950/60 text-blue-400 border border-blue-800'; iconEl.textContent = 'i'; }
            document.getElementById('custom-alert-title').textContent = title;
            document.getElementById('custom-alert-message').textContent = message;
            document.getElementById('modal-custom-alert').classList.remove('hidden');
        }
        function closeCustomAlert() { document.getElementById('modal-custom-alert').classList.add('hidden'); }
        function showCustomConfirm(title, message, cb) {
            document.getElementById('custom-confirm-title').textContent = title;
            document.getElementById('custom-confirm-message').textContent = message;
            customConfirmCallback = cb;
            document.getElementById('modal-custom-confirm').classList.remove('hidden');
        }
        function resolveCustomConfirm(res) {
            document.getElementById('modal-custom-confirm').classList.add('hidden');
            if (typeof customConfirmCallback === 'function') { customConfirmCallback(res); customConfirmCallback = null; }
        }
        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const toast = document.createElement('div');
            const color = type === 'success' ? 'border-emerald-700/80 text-emerald-200' : (type === 'error' ? 'border-rose-700/80 text-rose-200' : 'border-slate-700 text-slate-100');
            toast.className = `pointer-events-auto bg-slate-900/95 border ${color} px-3.5 py-2 rounded-xl shadow-2xl text-xs font-semibold transition-all duration-200 translate-y-2 opacity-0`;
            toast.textContent = message;
            container.appendChild(toast);
            requestAnimationFrame(() => toast.classList.remove('translate-y-2', 'opacity-0'));
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 220);
            }, 3000);
        }

        function downloadProjectHtml() {
            const title = activeChallenge ? activeChallenge.title : 'Proyek VxAI Coding Lab';
            const bundle = buildPreviewDocument(htmlEditor.getValue(), cssEditor.getValue(), jsEditor.getValue(), 'download');
            const cleanBundle = bundle.replace(/<script>\s*\(function\(\)\{\s*const CH = "download"[\s\S]*?\}\)\(\);\s*<\/script>\s*/i, '');
            const blob = new Blob([cleanBundle], { type: 'text/html;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = (activeChallenge ? activeChallenge.id : 'proyek-vxai').replace(/[^a-z0-9_-]/gi, '-').toLowerCase() + '.html';
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            showToast('File HTML berhasil diunduh!', 'success');
        }

        // Keyboard shortcut global (Esc menutup modal, Ctrl+S kirim)
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                ['modal-challenges', 'modal-ai-tutor', 'modal-instructions', 'hint-modal', 'modal-submission-success', 'modal-confirm-next-level', 'modal-confirm-overwrite-level', 'modal-my-grades', 'modal-custom-alert', 'modal-custom-confirm']
                    .forEach(id => document.getElementById(id)?.classList.add('hidden'));
            } else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
                e.preventDefault();
                kirimKode();
            } else if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                e.preventDefault();
                updatePreview(true);
            }
        });

        // ========================================================
        // BOOTSTRAP SAAT HALAMAN DIBUKA
        // ========================================================
        window.addEventListener('DOMContentLoaded', () => {
            syncProgressIndicators();
            if (starterResourceData) {
                isApplyingProgrammaticChange = true;
                htmlEditor.setValue(starterResourceData.html || '');
                cssEditor.setValue(starterResourceData.css || '');
                jsEditor.setValue(starterResourceData.js || '');
                isApplyingProgrammaticChange = false;
                updatePreview(false);
                showToast(`Starter "${starterResourceData.title}" dimuat!`, 'success');
                return;
            }
            const params = new URLSearchParams(window.location.search);
            if (params.get('load') === 'custom') {
                const h = sessionStorage.getItem('vxai_load_html');
                const c = sessionStorage.getItem('vxai_load_css');
                const j = sessionStorage.getItem('vxai_load_js');
                if (h !== null || c !== null || j !== null) {
                    isApplyingProgrammaticChange = true;
                    htmlEditor.setValue(h || '');
                    cssEditor.setValue(c || '');
                    jsEditor.setValue(j || '');
                    isApplyingProgrammaticChange = false;
                    sessionStorage.removeItem('vxai_load_html');
                    sessionStorage.removeItem('vxai_load_css');
                    sessionStorage.removeItem('vxai_load_js');
                    updatePreview(false);
                    showToast('Kode tugas berhasil dimuat ke editor!', 'success');
                    return;
                }
            }

            const challengeParam = params.get('challenge');
            if (challengeParam && codingChallenges.some(c => c.id === challengeParam)) {
                loadChallenge(challengeParam);
            } else if (isLoggedIn && nextIncompleteChallengeId && codingChallenges.some(c => c.id === nextIncompleteChallengeId)) {
                loadChallenge(nextIncompleteChallengeId);
                const doneCount = Object.keys(completedChallengeMap || {}).length;
                if (doneCount >= codingChallenges.length && codingChallenges.length > 0) {
                    showToast('Selamat! Seluruh 10 level tantangan sudah diselesaikan.', 'success');
                }
            } else if (codingChallenges.length > 0) {
                loadChallenge(codingChallenges[0].id);
            } else {
                updatePreview(false);
            }
        });
    </script>
</body>
</html>

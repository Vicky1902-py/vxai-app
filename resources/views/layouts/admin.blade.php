<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - ' . ($settings['app_name'] ?? 'VxAI'))</title>
    
    <!-- Favicon -->
    @php
        $faviconRel = !empty($settings['app_favicon']) ? ltrim($settings['app_favicon'], '/') : '';
        $faviconHref = ($faviconRel !== '' && file_exists(public_path($faviconRel))) ? asset($faviconRel) : asset('favicon.ico');
    @endphp
    <link rel="icon" href="{{ $faviconHref }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script>
        (function() {
            try {
                if (localStorage.getItem('vxai_admin_sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        code, pre, .font-mono { font-family: 'JetBrains Mono', monospace; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* Sidebar Auxiliary Pane Transition & Styles */
        #sidebar-admin {
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-toggle-arrow {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Collapsed State (Mini Icon-only) */
        html.sidebar-collapsed #sidebar-admin {
            width: 5rem !important; /* 80px */
        }
        html.sidebar-collapsed .sidebar-text,
        html.sidebar-collapsed .sidebar-header-section {
            display: none !important;
        }
        html.sidebar-collapsed .sidebar-divider-collapsed {
            display: block !important;
        }
        html.sidebar-collapsed .sidebar-header-box {
            justify-content: center !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        html.sidebar-collapsed .sidebar-logo-link {
            justify-content: center !important;
            margin: 0 auto !important;
        }
        html.sidebar-collapsed .sidebar-nav {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        html.sidebar-collapsed .sidebar-link {
            justify-content: center !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            width: 3.25rem !important;
            height: 3.25rem !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }
        html.sidebar-collapsed .sidebar-link span.text-base {
            font-size: 1.25rem !important;
        }
        html.sidebar-collapsed .sidebar-profile-footer {
            padding: 0.75rem 0.5rem !important;
        }
        html.sidebar-collapsed .sidebar-profile-container {
            justify-content: center !important;
            margin-bottom: 0.75rem !important;
            padding: 0 !important;
        }
        html.sidebar-collapsed .sidebar-logout-btn {
            width: 3.25rem !important;
            height: 3.25rem !important;
            padding: 0 !important;
            margin: 0 auto !important;
            border-radius: 0.75rem !important;
        }
        html.sidebar-collapsed .sidebar-toggle-arrow {
            transform: rotate(180deg) !important;
        }
        #sidebar-floating-tooltip {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4), 0 8px 10px -6px rgba(0, 0, 0, 0.3);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex">
    
    <!-- Sidebar Admin -->
    <aside id="sidebar-admin" class="relative w-64 bg-slate-900 text-white flex flex-col shrink-0 border-r border-slate-800 select-none z-20">
        
        <!-- Toggle Edge Button (Auxiliary Pane Toggle) -->
        <button type="button" id="btn-toggle-sidebar-edge" class="absolute -right-3.5 top-6 w-7 h-7 bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white rounded-full border-2 border-slate-900 shadow-md flex items-center justify-center z-30 transition-all duration-200 group" title="Kecilkan / Besarkan Menu Sidebar (Ctrl+B)">
            <svg class="w-3.5 h-3.5 sidebar-toggle-arrow text-slate-300 group-hover:text-white group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <!-- Logo & Header -->
        <div class="h-20 flex items-center px-6 border-b border-slate-800/80 justify-between sidebar-header-box">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 sidebar-logo-link overflow-hidden" title="{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}">
                <div class="w-10 h-10 shrink-0 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center font-extrabold text-white text-lg shadow-lg shadow-blue-500/30">
                    Vx
                </div>
                <div class="sidebar-text">
                    <span class="font-extrabold text-sm tracking-tight text-white block leading-tight whitespace-nowrap">{{ $settings['app_name'] ?? 'VxAI Coding Lab' }}</span>
                    <span class="text-[10px] text-blue-400 font-bold uppercase tracking-wider block">Control Panel</span>
                </div>
            </a>
        </div>
        
        <!-- Navigasi Menu -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto custom-scrollbar text-xs font-semibold sidebar-nav">
            
            <div class="px-3 pb-2 text-[10px] font-bold text-slate-400 uppercase tracking-wider sidebar-header-section">Menu Utama</div>
            <div class="hidden sidebar-divider-collapsed border-t border-slate-800/80 my-2"></div>

            @php
                $navUnreadCount = \Illuminate\Support\Facades\Schema::hasTable('contact_messages')
                    ? \Illuminate\Support\Facades\DB::table('contact_messages')->where('status', 'unread')->count()
                    : 0;
            @endphp

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" aria-label="Dashboard & Trafik" data-tooltip="Dashboard & Trafik" class="{{ request()->is('admin') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition duration-150 sidebar-link">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                <span class="sidebar-text truncate">Dashboard &amp; Trafik</span>
            </a>

            <!-- Submisi Koding -->
            <a href="{{ route('admin.submissions') }}" aria-label="Hasil Koding Siswa" data-tooltip="Hasil Koding Siswa" class="{{ request()->is('admin/submissions*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition duration-150 sidebar-link">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"/></svg>
                <span class="sidebar-text truncate">Hasil Koding Siswa</span>
            </a>

            <!-- Kelola Berita & Artikel -->
            <a href="{{ route('admin.articles') }}" aria-label="Berita & Artikel" data-tooltip="Berita & Artikel" class="{{ request()->is('admin/articles*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition duration-150 sidebar-link">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z"/></svg>
                <span class="sidebar-text truncate">Berita &amp; Artikel</span>
            </a>

            <!-- Pusat Unduhan -->
            <a href="{{ route('admin.downloads') }}" aria-label="Pusat Unduhan" data-tooltip="Pusat Unduhan (Aplikasi & Source Code)" class="{{ request()->is('admin/downloads*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition duration-150 sidebar-link">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                <span class="sidebar-text truncate">Pusat Unduhan</span>
            </a>

            <!-- Kelola Modul Playground -->
            <a href="{{ route('admin.playground') }}" aria-label="Modul Playground" data-tooltip="Modul Playground" class="{{ request()->is('admin/playground*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition duration-150 sidebar-link">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.25 6.087c0-.355.186-.676.401-.959.221-.29.349-.634.349-1.003 0-1.036-1.007-1.875-2.25-1.875s-2.25.84-2.25 1.875c0 .369.128.713.349 1.003.215.283.401.604.401.959v0a.64.64 0 0 1-.657.643 48.39 48.39 0 0 1-4.163-.3c.186 1.613.293 3.25.315 4.907a.656.656 0 0 1-.658.663v0c-.355 0-.676-.186-.959-.401a1.647 1.647 0 0 0-1.003-.349c-1.036 0-1.875 1.007-1.875 2.25s.84 2.25 1.875 2.25c.369 0 .713-.128 1.003-.349.283-.215.604-.401.959-.401v0c.31 0 .555.26.532.57a48.039 48.039 0 0 1-.642 5.056c1.518.19 3.058.309 4.616.354a.64.64 0 0 0 .657-.643v0c0-.355-.186-.676-.401-.959a1.647 1.647 0 0 1-.349-1.003c0-1.035 1.008-1.875 2.25-1.875 1.243 0 2.25.84 2.25 1.875 0 .369-.128.713-.349 1.003-.215.283-.4.604-.4.959v0c0 .333.277.599.61.58a48.1 48.1 0 0 0 5.427-.63 48.05 48.05 0 0 0 .582-4.717.532.532 0 0 0-.533-.57v0c-.355 0-.676.186-.959.401-.29.221-.634.349-1.003.349-1.035 0-1.875-1.007-1.875-2.25s.84-2.25 1.875-2.25c.37 0 .713.128 1.003.349.283.215.604.401.96.401v0a.656.656 0 0 0 .658-.663 48.422 48.422 0 0 0-.37-5.36c-1.886.342-3.81.574-5.766.689a.578.578 0 0 1-.61-.58v0Z"/></svg>
                <span class="sidebar-text truncate">Modul Playground</span>
            </a>

            <!-- Kotak Masuk Pesan -->
            <a href="{{ route('admin.messages') }}" aria-label="Pesan Masuk" data-tooltip="Pesan Masuk ({{ $navUnreadCount }} Baru)" class="{{ request()->is('admin/messages*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }} flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition duration-150 sidebar-link">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                    <span class="sidebar-text truncate">Pesan Masuk</span>
                </span>
                @if($navUnreadCount > 0)
                    <span class="sidebar-text px-1.5 py-0.5 rounded-md bg-rose-500 text-white font-mono text-[10px]">{{ $navUnreadCount }}</span>
                @endif
            </a>

            <!-- Manajemen User -->
            <a href="{{ route('admin.users') }}" aria-label="Manajemen Pengguna" data-tooltip="Manajemen Pengguna" class="{{ request()->is('admin/users*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition duration-150 sidebar-link">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                <span class="sidebar-text truncate">Manajemen Pengguna</span>
            </a>

            <!-- Pengaturan & AdSense -->
            <a href="{{ route('admin.settings') }}" aria-label="Pengaturan & AdSense" data-tooltip="Pengaturan & AdSense" class="{{ request()->is('admin/settings*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }} flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition duration-150 sidebar-link">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                <span class="sidebar-text truncate">Pengaturan &amp; AdSense</span>
            </a>

            <div class="pt-6 px-3 pb-2 text-[10px] font-bold text-slate-400 uppercase tracking-wider sidebar-header-section">Akses Langsung</div>
            <div class="hidden sidebar-divider-collapsed border-t border-slate-800/80 my-3"></div>

            <a href="{{ route('home') }}" target="_blank" aria-label="Website Publik" data-tooltip="Website Publik (Tab Baru)" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 hover:bg-slate-800/60 hover:text-blue-400 transition sidebar-link">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3"/></svg>
                    <span class="sidebar-text truncate">Website Publik</span>
                </span>
                <span class="text-xs sidebar-text">↗</span>
            </a>

            <a href="{{ route('public.downloads') }}" target="_blank" aria-label="Pusat Unduhan Publik" data-tooltip="Pusat Unduhan Publik" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 hover:bg-slate-800/60 hover:text-emerald-400 transition sidebar-link">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                    <span class="sidebar-text truncate">Halaman Unduhan</span>
                </span>
                <span class="text-xs sidebar-text">↗</span>
            </a>

        </nav>

        <!-- Profile Bar Bawah -->
        <div class="p-4 border-t border-slate-800/80 bg-slate-950/40 sidebar-profile-footer">
            <div class="flex items-center gap-3 mb-3 px-1 sidebar-profile-container">
                <div class="w-9 h-9 shrink-0 rounded-xl bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center font-black text-xs text-white shadow" title="{{ Auth::user()->name ?? 'Administrator' }}">
                    A
                </div>
                <div class="truncate flex-1 sidebar-text">
                    <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div class="text-[10px] text-emerald-400 font-semibold flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Super Admin</span>
                    </div>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" aria-label="Keluar Sistem" data-tooltip="Keluar Sistem" class="w-full bg-slate-800 hover:bg-rose-600/90 text-slate-300 hover:text-white text-xs font-semibold py-2.5 rounded-xl transition duration-150 flex items-center justify-center gap-2 sidebar-logout-btn">
                    <span class="text-base shrink-0">🚪</span> <span class="sidebar-text">Keluar Sistem</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Topbar -->
        <header class="h-20 bg-white border-b border-slate-200/80 flex items-center justify-between px-6 sm:px-8 shrink-0 z-10">
            <div class="flex items-center gap-4">
                <!-- Toggle Sidebar Auxiliary Button in Topbar -->
                <button type="button" id="btn-toggle-sidebar-topbar" class="p-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200 transition shadow-sm flex items-center justify-center group" title="Kecilkan / Besarkan Menu Sidebar (Ctrl+B)">
                    <svg class="w-5 h-5 text-slate-600 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                </button>
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">@yield('header_title', 'Dashboard')</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Sistem Manajemen & Pemantau Platform VxAI</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                @yield('header_action')
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 overflow-y-auto custom-scrollbar p-8">
            <div class="max-w-7xl mx-auto space-y-6">
                
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl text-xs font-semibold flex items-start gap-3 shadow-sm">
                        <span class="text-base text-emerald-500">✓</span>
                        <div class="flex-1 leading-relaxed">{{ session('success') }}</div>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl text-xs font-semibold flex items-start gap-3 shadow-sm">
                        <span class="text-base text-rose-500">⚠️</span>
                        <div class="flex-1 leading-relaxed">{{ $errors->first() }}</div>
                    </div>
                @endif

                @yield('content')

            </div>
        </main>

    </div>

    <!-- Sidebar Auxiliary Pane Toggle & Floating Tooltip Script -->
    <script>
        (function() {
            const toggleSidebar = () => {
                const isCurrentlyCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
                if (isCurrentlyCollapsed) {
                    document.documentElement.classList.remove('sidebar-collapsed');
                    localStorage.setItem('vxai_admin_sidebar_collapsed', 'false');
                } else {
                    document.documentElement.classList.add('sidebar-collapsed');
                    localStorage.setItem('vxai_admin_sidebar_collapsed', 'true');
                }
            };

            // Bind Toggle Buttons
            const edgeBtn = document.getElementById('btn-toggle-sidebar-edge');
            const topbarBtn = document.getElementById('btn-toggle-sidebar-topbar');

            if (edgeBtn) edgeBtn.addEventListener('click', toggleSidebar);
            if (topbarBtn) topbarBtn.addEventListener('click', toggleSidebar);

            // Shortcut Ctrl+B / Cmd+B to toggle sidebar
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && (e.key === 'b' || e.key === 'B')) {
                    const activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
                    if (activeTag !== 'input' && activeTag !== 'textarea') {
                        e.preventDefault();
                        toggleSidebar();
                    }
                }
            });

            // Floating Tooltip for Icon-only Mode
            const tooltipEl = document.createElement('div');
            tooltipEl.id = 'sidebar-floating-tooltip';
            tooltipEl.className = 'fixed pointer-events-none px-3 py-1.5 bg-slate-900 text-white text-xs font-bold rounded-lg shadow-2xl border border-slate-700/80 z-50 transition-opacity duration-150 opacity-0 whitespace-nowrap hidden';
            document.body.appendChild(tooltipEl);

            const items = document.querySelectorAll('.sidebar-link, .sidebar-logout-btn');
            items.forEach(item => {
                item.addEventListener('mouseenter', () => {
                    if (!document.documentElement.classList.contains('sidebar-collapsed')) return;
                    const text = item.getAttribute('data-tooltip');
                    if (!text) return;

                    tooltipEl.textContent = text;
                    tooltipEl.classList.remove('hidden');

                    const rect = item.getBoundingClientRect();
                    tooltipEl.style.top = `${rect.top + (rect.height / 2) - (tooltipEl.offsetHeight / 2)}px`;
                    tooltipEl.style.left = `${rect.right + 12}px`;
                    
                    requestAnimationFrame(() => {
                        tooltipEl.classList.remove('opacity-0');
                    });
                });

                item.addEventListener('mouseleave', () => {
                    tooltipEl.classList.add('opacity-0');
                    setTimeout(() => {
                        if (tooltipEl.classList.contains('opacity-0')) {
                            tooltipEl.classList.add('hidden');
                        }
                    }, 150);
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
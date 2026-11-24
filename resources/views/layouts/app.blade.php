@hasSection('header')
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="font-sans">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'LinggaAir'))</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = { 
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Poppins', 'ui-sans-serif', 'sans-serif'],
                        },
                        colors: {
                            idds: {
                                blue: {
                                    DEFAULT: '#00629B',
                                    hover: '#004F7D',
                                    active: '#003B5C',
                                    tint: '#EBF5FB',
                                    stroke: '#BAE3F5',
                                }
                            }
                        }
                    }
                }
            };
        </script>
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        *, html, body, input, button, select, textarea {
            font-family: 'Poppins', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        }

        body {
            background-color: #F8FAFC;
            color: #101828;
        }
        :focus-visible {
            outline: 2px solid #00629B;
            outline-offset: 2px;
        }
        a[href], button, select, summary, label[for], input[type="checkbox"], input[type="radio"] {
            cursor: pointer;
        }
        button:disabled, input:disabled, select:disabled {
            cursor: not-allowed;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#101828] antialiased min-h-screen flex flex-col font-sans">
    @yield('header')

    <main class="flex-1 flex flex-col">
        @if (session('success'))
            <div class="max-w-5xl w-full mx-auto px-4 sm:px-6 pt-4">
                <div role="status" class="p-3.5 rounded-lg bg-[#ECFDF3] border border-[#A6F4C5] text-[#027A48] text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-5xl w-full mx-auto px-4 sm:px-6 pt-4">
                <div role="alert" class="p-3.5 rounded-lg bg-[#FEF3F2] border border-[#FECDCA] text-[#B42318] text-sm">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @yield('footer')
    @stack('scripts')
</body>
</html>
@else
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'LinggaAir - Sistem Penyaluran Bantuan Air Bersih')</title>

    <!-- Google Fonts Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Tailwind CSS with Poppins & Brand Palette -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'ui-sans-serif', 'sans-serif'],
                    },
                    colors: {
                        idds: {
                            blue: {
                                DEFAULT: '#00629B',
                                hover: '#004F7D',
                                active: '#003B5C',
                                tint: '#EBF5FB',
                                stroke: '#BAE3F5',
                            }
                        },
                        brand: {
                            50: '#EBF5FB',
                            100: '#BAE3F5',
                            200: '#BAE3F5',
                            600: '#004F7D',
                            700: '#00629B',
                            800: '#003B5C',
                            900: '#101828',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            color-scheme: light;
            font-size: 15px;
            font-family: 'Poppins', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #101828;
            background: #F8FAFC;
        }
        * { box-sizing: border-box; }
        body { 
            margin: 0; 
            overflow-x: hidden; 
            font-family: 'Poppins', sans-serif; 
            background: #F8FAFC; 
            color: #101828; 
        }

        /* Typography & Headers */
        .eyebrow { color: #00629B; font-size: .76rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        h1 { margin: 6px 0 6px; font-size: clamp(1.6rem, 3.5vw, 2.2rem); letter-spacing: -.035em; line-height: 1.2; color: #101828; font-weight: 800; }
        .intro { max-width: 800px; margin: 0; color: #475467; font-size: .95rem; line-height: 1.6; }

        /* Isolasi z-index Leaflet Map agar tidak menembus/timpang tindih dengan modal dialog */
        .leaflet-container {
            z-index: 1 !important;
            isolation: isolate;
        }
        .leaflet-pane {
            z-index: 2 !important;
        }
        .leaflet-tile-pane {
            z-index: 2 !important;
        }
        .leaflet-overlay-pane {
            z-index: 3 !important;
        }
        .leaflet-marker-pane {
            z-index: 4 !important;
        }
        .leaflet-tooltip-pane, .leaflet-popup-pane {
            z-index: 5 !important;
        }
        .leaflet-top, .leaflet-bottom {
            z-index: 6 !important;
        }

        /* Cards & Form Elements */
        .card { 
            border: 1px solid #E4E7EC; 
            border-radius: 16px; 
            background: #fff; 
            box-shadow: 0 1px 3px rgba(16, 24, 40, 0.05); 
        }
        .section-title { 
            margin: 20px 0 12px; 
            padding-top: 17px; 
            border-top: 1px solid #EAECF0; 
            color: #101828; 
            font-size: .92rem; 
            font-weight: 800; 
        }
        .section-copy { 
            margin: 4px 0 16px; 
            color: #475467; 
            font-size: .84rem; 
            line-height: 1.5; 
        }
        label { 
            display: block; 
            margin-bottom: 7px; 
            color: #344054; 
            font-size: .86rem; 
            font-weight: 700; 
        }
        .input-wrap { position: relative; }
        .unit { 
            position: absolute; 
            top: 50%; 
            right: 14px; 
            color: #667085; 
            font-size: .84rem; 
            font-weight: 600; 
            transform: translateY(-50%); 
            pointer-events: none; 
        }
        .hint { margin: 5px 0 0; color: #667085; font-size: .72rem; line-height: 1.4; }
        .error { margin: 6px 0 0; color: #B42318; font-size: .78rem; }
        
        select, input[type="text"], input[type="number"], textarea {
            width: 100%;
            min-height: 44px;
            padding: 9px 12px;
            border: 1px solid #D0D5DD;
            border-radius: 12px;
            background: #fff;
            color: #101828;
            font: inherit;
            font-size: .88rem;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        select:focus, input:focus, textarea:focus {
            outline: none;
            border-color: #00629B;
            box-shadow: 0 0 0 3px rgba(0, 98, 155, 0.15);
        }
        input:disabled, input[readonly] {
            border-color: #EAECF0;
            background: #F8FAFC;
            color: #667085;
            cursor: not-allowed;
            opacity: 1;
        }

        /* Buttons (Harmonious with IDDS Lingga Air) */
        .submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 20px;
            border: none;
            border-radius: 12px;
            background: #00629B;
            color: #fff;
            font: inherit;
            font-size: .88rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
            transition: background .15s ease-in-out, transform .05s ease-in-out;
        }
        .submit:hover {
            background: #004F7D;
        }
        .submit:active {
            transform: scale(0.99);
        }

        .reset, .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 18px;
            border: 1px solid #D0D5DD;
            border-radius: 12px;
            background: #fff;
            color: #344054;
            font: inherit;
            font-size: .88rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
            transition: background .15s ease-in-out, color .15s ease-in-out;
        }
        .reset:hover, .btn-secondary:hover {
            background: #F8FAFC;
            color: #00629B;
        }

        .btn-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 18px;
            border-radius: 12px;
            font: inherit;
            font-size: .88rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #FECDCA;
            background: #FEF3F2;
            color: #B42318;
            transition: background .15s ease-in-out;
        }
        .btn-danger:hover {
            background: #FEE4E2;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 30px;
            padding: 4px 12px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-icon { font-size: .9rem; line-height: 1; }
        .status-aman { border-color: #A6F4C5; background: #ECFDF3; color: #027A48; }
        .status-waspada { border-color: #FEDF89; background: #FFFAEB; color: #B54708; }
        .status-kritis { border-color: #FECDCA; background: #FEF3F2; color: #B42318; }
        .status-diajukan { border-color: #FEDF89; background: #FFFAEB; color: #B54708; }
        .status-selesai { border-color: #A6F4C5; background: #ECFDF3; color: #027A48; }
        .status-draf { border-color: #D0D5DD; background: #F8FAFC; color: #475467; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-[#101828] min-h-screen antialiased flex flex-col font-sans">

    @php
        $currentUser = Auth::user();
        $topDesa = isset($desa) ? $desa : ($currentUser?->desa ?? \App\Models\Desa::where('nama_desa', 'like', '%Serang%')->first() ?? \App\Models\Desa::first());
        $namaDesaDisplay = $topDesa ? (str_starts_with($topDesa->nama_desa, 'Desa ') ? $topDesa->nama_desa : 'Desa ' . $topDesa->nama_desa) : ($currentUser?->username ?? 'Desa Serang');
        $kecamatanDisplay = $topDesa ? 'Kec. ' . $topDesa->kecamatan : 'Kab. Purbalingga';
        $avatarInitials = strtoupper(substr($topDesa->nama_desa ?? ($currentUser->username ?? 'DS'), 0, 2));
    @endphp

    <!-- ========================================================= -->
    <!-- 1. TOP BAR NAVIGASI (PUTIH BERSIH PERSIS WELCOME BLADE)   -->
    <!-- ========================================================= -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#EAECF0] shadow-xs px-4 sm:px-6 h-16 sm:h-20 flex items-center justify-between">
        <!-- Sisi Kiri: Logo Lingga Air (Persis Welcome Blade) -->
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}" class="flex items-center group py-1">
                <img 
                    src="{{ asset('images/logo-lingga.png') }}" 
                    alt="Lingga Air" 
                    class="h-11 sm:h-14 w-auto object-contain transition-transform group-hover:scale-105" 
                    onerror="this.onerror=null; this.src='https://placehold.co/180x60/00629B/FFFFFF?text=Lingga+Air';"
                >
            </a>
            <span class="topbar-label hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#EBF5FB] text-[#00629B] border border-[#BAE3F5]">Portal pelayanan desa</span>
        </div>

        <!-- Sisi Tengah: Search Bar Melengkung dengan Shortcut Badge -->
        <div class="hidden md:flex items-center flex-1 max-w-md mx-8">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </div>
                <input 
                    type="text" 
                    placeholder="Cari pengajuan, desa, atau bantuan..." 
                    class="w-full pl-9 pr-10 py-2 bg-[#F8FAFC] text-slate-800 placeholder-slate-400 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00629B] border border-[#D0D5DD] transition shadow-xs"
                >
                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                    <kbd class="px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 bg-white border border-slate-300 rounded-md">/</kbd>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Lonceng Notifikasi & Profil Dropdown -->
        <div class="flex items-center gap-4">
            <!-- Icon Lonceng Notifikasi -->
            <button type="button" class="relative p-2 text-[#475467] hover:text-[#101828] transition rounded-xl hover:bg-slate-100 cursor-pointer">
                <i class="fa-regular fa-bell text-base"></i>
                <span class="absolute top-1.5 right-1.5 w-4 h-4 bg-rose-500 text-white rounded-full text-[9px] font-bold flex items-center justify-center border-2 border-white">
                    3
                </span>
            </button>

            <!-- Profil User Dropdown -->
            <div class="relative" id="user-dropdown-container">
                <button 
                    type="button" 
                    onclick="toggleUserDropdown()" 
                    class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-slate-100 transition cursor-pointer text-left"
                >
                    <div class="w-9 h-9 rounded-full bg-[#00629B] text-white flex items-center justify-center font-extrabold text-xs shrink-0 shadow-xs">
                        {{ $avatarInitials }}
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <span class="block text-xs font-bold text-[#101828] max-w-[130px] truncate">{{ $namaDesaDisplay }}</span>
                        <span class="block text-[10px] text-[#667085] truncate">{{ $currentUser?->username ?? 'Perwakilan Desa' }}</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-[10px] text-[#667085]"></i>
                </button>

                <!-- Menu Dropdown Pop-up: Khusus Keluar / Logout -->
                <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 text-xs z-50 text-slate-700 animate-in fade-in zoom-in-95 duration-150">
                    <div class="px-4 py-2 border-b border-slate-100">
                        <p class="font-bold text-slate-900 truncate">{{ $namaDesaDisplay }}</p>
                        <p class="text-[10px] text-slate-500 truncate">{{ $currentUser?->username ?? $kecamatanDisplay }}</p>
                    </div>
                    @if(Auth::check())
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-rose-600 hover:bg-rose-50 transition text-left cursor-pointer font-bold">
                                <i class="fa-solid fa-arrow-right-from-bracket w-4 text-rose-500"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-[#00629B] hover:bg-[#EBF5FB] transition text-left font-bold">
                            <i class="fa-solid fa-arrow-right-to-bracket w-4"></i>
                            <span>Masuk</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- ========================================================= -->
    <!-- 2. CONTAINER UTAMA: SIDEBAR KIRI + KONTEN DASHBOARD       -->
    <!-- ========================================================= -->
    <div class="flex-1 flex flex-col md:flex-row min-h-[calc(100vh-64px)]">

        <!-- ==================== SIDEBAR KIRI (PERSIS GAMBAR ACUAN) ==================== -->
        <aside class="w-full md:w-64 bg-white border-r border-[#EAECF0] p-4 flex flex-col justify-between shrink-0">
            <div class="space-y-4">
                <!-- Card Identitas Unit (Persis Kotak 'Desa Sukamaju' di Gambar) -->
                <div class="p-3.5 bg-[#F8FAFC] border border-[#EAECF0] rounded-2xl flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#EBF5FB] text-[#00629B] flex items-center justify-center font-bold text-base shrink-0 border border-[#BAE3F5]">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div class="overflow-hidden">
                        <h4 class="text-xs font-bold text-[#101828] truncate">{{ $namaDesaDisplay }}</h4>
                        <p class="text-[10px] text-[#667085] truncate">{{ $kecamatanDisplay }}</p>
                    </div>
                </div>

                <!-- Menu Navigasi Vertikal (Pill Aktif Biru Solid #00629B Persis Gambar Acuan) -->
                <nav aria-label="Navigasi desa" class="space-y-6 pt-1">
                    <!-- Group: Menu Layanan Desa -->
                    <div>
                        <span class="px-3 text-[10px] font-bold uppercase tracking-wider text-[#667085] block mb-2">
                            Menu Layanan Desa
                        </span>
                        <ul class="space-y-1 text-xs font-semibold">
                            <!-- 1. Dashboard Desa -->
                            <li>
                                <a href="{{ route('desa.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('desa.dashboard') ? 'bg-[#00629B] text-white font-bold shadow-xs' : 'text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB]' }} transition">
                                    <i class="fa-solid fa-table-cells-large w-4 text-center {{ request()->routeIs('desa.dashboard') ? 'text-white' : 'text-[#00629B]' }}"></i>
                                    <span>Dashboard Desa</span>
                                </a>
                            </li>

                            <!-- 2. Cek Kelayakan Mandiri (F-02) -->
                            <li>
                                <a href="{{ route('cek-kelayakan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('cek-kelayakan.*') ? 'bg-[#00629B] text-white font-bold shadow-xs' : 'text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB]' }} transition">
                                    <i class="fa-solid fa-circle-check w-4 text-center {{ request()->routeIs('cek-kelayakan.*') ? 'text-white' : 'text-[#00629B]' }}"></i>
                                    <span>Cek Kelayakan</span>
                                </a>
                            </li>

                            <!-- 3. Pengajuan Bantuan (F-03 Form Baru) -->
                            <li>
                                <a href="{{ route('pengajuan.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ (request()->routeIs('pengajuan.create') || request()->routeIs('pengajuan.edit')) ? 'bg-[#00629B] text-white font-bold shadow-xs' : 'text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB]' }} transition">
                                    <i class="fa-solid fa-file-circle-plus w-4 text-center {{ (request()->routeIs('pengajuan.create') || request()->routeIs('pengajuan.edit')) ? 'text-white' : 'text-[#00629B]' }}"></i>
                                    <span>Pengajuan Bantuan</span>
                                </a>
                            </li>

                            <!-- 4. Status Pengajuan (F-03 Status & Draf) -->
                            <li>
                                <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ (request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.show')) ? 'bg-[#00629B] text-white font-bold shadow-xs' : 'text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB]' }} transition">
                                    <i class="fa-solid fa-file-lines w-4 text-center {{ (request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.show')) ? 'text-white' : 'text-[#00629B]' }}"></i>
                                    <span>Status Pengajuan</span>
                                </a>
                            </li>

                            <!-- 5. Feedback & Kendala -->
                            <li>
                                <a href="{{ url('/desa/dashboard#feedback') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB] transition">
                                    <i class="fa-regular fa-comment-dots w-4 text-center text-[#00629B]"></i>
                                    <span>Feedback</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>

            <!-- Footer Sidebar: Bantuan Teknis BPBD -->
            <div class="pt-4 border-t border-[#EAECF0] text-[11px] text-[#667085] space-y-1">
                <p class="sidebar-label text-[10px] font-bold uppercase tracking-wider text-[#667085] block mb-1">Bantuan &amp; Panduan</p>
                <div class="flex items-center gap-2 text-[#00629B] font-semibold">
                    <i class="fa-solid fa-headset"></i>
                    <span>Pusdalops BPBD</span>
                </div>
                <p class="text-[10px] text-[#667085]">Darurat Air: (0281) 891234</p>
            </div>
                <p class="text-[10px] text-[#667085]">Darurat Air: (0281) 891234</p>
            </div>
        </aside>

        <!-- ==================== MAIN CONTENT WRAPPER ==================== -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-900 flex items-start gap-3 shadow-xs">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
                        <div class="text-sm font-semibold">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('info'))
                    <div class="p-4 rounded-xl border border-sky-200 bg-sky-50 text-sky-900 flex items-start gap-3 shadow-xs">
                        <i class="fa-solid fa-circle-info text-sky-600 text-lg mt-0.5"></i>
                        <div class="text-sm font-medium">
                            {{ session('info') }}
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-900 shadow-xs">
                        <div class="flex items-center gap-2 text-rose-800 font-bold text-sm mb-1">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Mohon periksa kembali isian formulir:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-1 text-rose-700 ml-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="py-3 border-t border-[#EAECF0] text-center text-[10.5px] text-[#667085] bg-white mt-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-1">
                    <p>Pemerintah Kabupaten Purbalingga &middot; Layanan Pengajuan Bantuan Air Bersih Darurat</p>
                    <p>&copy; {{ date('Y') }} Lingga Air &middot; Proyek Perangkat Lunak Kelompok 4</p>
                </div>
            </footer>
        </div>
    </div>

    <!-- MODAL POP-UP KELAYAKAN STATUS AMAN -->
    @if(session('modal_kelayakan_aman'))
        @php
            $modalAman = session('modal_kelayakan_aman');
        @endphp
        <div id="modalKelayakanAman" class="fixed inset-0 z-[99999] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden animate-in fade-in duration-200 relative z-[100000]">
                <div class="p-6 text-center text-white" style="background: #00629B;">
                    <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center mx-auto mb-3 text-2xl">
                        💧
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-white/20 text-white mb-1">
                        Status Cek Kelayakan: AMAN
                    </span>
                    <h3 class="text-xl font-extrabold">Pengajuan Tidak Dapat Diproses</h3>
                    <p class="text-xs text-sky-100 mt-1">Desa {{ $modalAman['desa'] ?? (Auth::user()?->desa?->nama_desa ?? '') }}</p>
                </div>

                <div class="p-6 space-y-4">
                    <div class="border border-emerald-200 bg-emerald-50 rounded-xl p-4 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wider block">Skor Prioritas SPK (AHP-SAW)</span>
                            <span class="text-2xl font-extrabold text-emerald-700">{{ number_format($modalAman['skor'] ?? 48.1, 1) }}</span>
                            <span class="text-xs font-semibold text-emerald-600">/ 100 (Kategori Aman)</span>
                        </div>
                        <span class="status-badge status-aman">
                            Kondisi Terkendali
                        </span>
                    </div>

                    <div class="text-xs text-slate-600 space-y-2 leading-relaxed">
                        <p class="font-medium text-slate-800">
                            {{ $modalAman['pesan'] ?? 'Berdasarkan hasil Cek Kelayakan Mandiri (F-02), kondisi ketersediaan air di desa Anda dinyatakan dalam kondisi AMAN.' }}
                        </p>
                        <div class="border border-slate-200 rounded-xl p-3 bg-slate-50 text-[11px] text-slate-600">
                            <span class="font-bold text-slate-800 block mb-0.5">Ketentuan SOP Bantuan Air BPBD:</span>
                            Armada tangki distribusi air bersih hanya diprioritaskan bagi desa yang berada pada status <strong class="text-rose-700">KRITIS</strong> atau <strong class="text-amber-700">WASPADA</strong>. Desa dengan status <strong>AMAN</strong> tidak dapat mengakses formulir pengajuan bantuan.
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="button" onclick="document.getElementById('modalKelayakanAman').classList.add('hidden')" class="submit w-full text-center">
                            Mengerti & Kembali
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Script JavaScript untuk Dropdown Profil User -->
    <script>
        function toggleUserDropdown() {
            const menu = document.getElementById('user-dropdown-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        document.addEventListener('click', function(e) {
            const container = document.getElementById('user-dropdown-container');
            const menu = document.getElementById('user-dropdown-menu');
            if (container && menu && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
@endif

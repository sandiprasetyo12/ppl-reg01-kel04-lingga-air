@php
    $currentUser = auth()->user();
    $desaData = $currentUser?->desa;
    $desaNama = $desaData?->nama_desa ? 'Desa ' . $desaData->nama_desa : ($currentUser?->username ?? 'Perwakilan Desa');
    $initials = Illuminate\Support\Str::upper(Illuminate\Support\Str::substr($desaNama, 0, 2));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda Desa - LinggaAir')</title>

    @include('layouts.partials.head-assets')

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <style>
        /* Typography & Utility Styles for Portal Desa (IDDS Clean 14px / 42px) */
        h1 { margin: 2px 0 4px; font-size: 1.375rem; font-weight: 700; line-height: 1.3; color: #101828; letter-spacing: -0.02em; }
        .eyebrow { color: #00629B; font-size: .6875rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        .intro { max-width: 800px; margin: 2px 0 0; color: #667085; font-size: .8125rem; line-height: 1.5; }
        .card { border: 1px solid #D0D5DD; border-radius: 12px; background: #fff; box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04); }
        .section-title { margin: 16px 0 10px; padding-top: 14px; border-top: 1px solid #EAECF0; color: #101828; font-size: .875rem; font-weight: 700; }
        .section-copy { margin: 4px 0 14px; color: #667085; font-size: .8125rem; line-height: 1.5; }
        label { display: block; margin-bottom: 5px; color: #344054; font-size: .8125rem; font-weight: 600; }
        .input-wrap { position: relative; }
        .unit { position: absolute; top: 50%; right: 12px; color: #667085; font-size: .75rem; font-weight: 600; transform: translateY(-50%); pointer-events: none; }
        .hint { margin: 4px 0 0; color: #667085; font-size: .75rem; line-height: 1.45; }
        .error { margin: 4px 0 0; color: #B42318; font-size: .75rem; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }

        select, input[type="text"], input[type="number"], input[type="date"], input[type="file"] {
            width: 100%;
            height: 42px;
            padding: 9px 14px;
            border: 1px solid #D0D5DD;
            border-radius: 8px;
            background: #fff;
            color: #101828;
            font-size: .875rem;
            line-height: 1.5;
            transition: border-color .15s ease, box-shadow .15s ease;
            box-sizing: border-box;
        }
        textarea {
            width: 100%;
            min-height: 90px;
            padding: 12px 14px;
            border: 1px solid #D0D5DD;
            border-radius: 8px;
            background: #fff;
            color: #101828;
            font-size: .875rem;
            line-height: 1.6;
            transition: border-color .15s ease, box-shadow .15s ease;
            box-sizing: border-box;
            resize: vertical;
        }
        select:focus, input:focus, textarea:focus {
            outline: none;
            border-color: #00629B;
            box-shadow: 0 0 0 3px rgba(0, 98, 155, 0.15);
        }
        textarea::placeholder, input::placeholder {
            color: #98A2B3;
            font-size: .875rem;
            line-height: 1.6;
        }
        input:disabled, input[readonly], select:disabled, textarea:disabled {
            border-color: #EAECF0;
            background: #F8FAFC;
            color: #667085;
            cursor: not-allowed;
        }

        .submit, .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 8px;
            font: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #00629B;
            background: #00629B;
            color: #fff;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
            transition: background .15s ease-in-out, border-color .15s ease-in-out;
        }
        .submit:hover, .btn-primary:hover {
            background: #004F7D;
            border-color: #004F7D;
            color: #fff;
        }
        .reset, .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 8px;
            font: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #D0D5DD;
            background: #fff;
            color: #344054;
            transition: background .15s ease-in-out, color .15s ease-in-out;
        }
        .reset:hover, .btn-secondary:hover {
            background: #F2F4F7;
            color: #101828;
        }
        .btn-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 8px;
            font: inherit;
            font-size: 0.875rem;
            font-weight: 600;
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
        .status-badge { display: inline-flex; align-items: center; gap: 6px; min-height: 26px; padding: 2px 10px; border: 1px solid transparent; border-radius: 6px; font-size: .75rem; font-weight: 600; }
        .status-aman { border-color: #A6F4C5; background: #ECFDF3; color: #027A48; }
        .status-waspada { border-color: #FEDF89; background: #FFFAEB; color: #B54708; }
        .status-kritis { border-color: #FECDCA; background: #FEF3F2; color: #B42318; }
        .status-draf { border-color: #D0D5DD; background: #F8FAFC; color: #475467; }

        /* Leaflet Container Isolation */
        .leaflet-container { z-index: 1 !important; isolation: isolate; }
        .leaflet-pane { z-index: 2 !important; }
        .leaflet-tile-pane { z-index: 2 !important; }
        .leaflet-overlay-pane { z-index: 3 !important; }
        .leaflet-marker-pane { z-index: 4 !important; }
        .leaflet-tooltip-pane, .leaflet-popup-pane { z-index: 5 !important; }
        .leaflet-top, .leaflet-bottom { z-index: 6 !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-[#101828] min-h-screen flex flex-col antialiased font-sans">

    {{-- TOP NAVBAR (NAVIGASI ATAS TANPA SIDEBAR) --}}
    <header class="sticky top-0 z-40 bg-white border-b border-[#EAECF0] shadow-xs">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
            
            <!-- Kiri: Brand Logo -->
            <div class="flex items-center shrink-0 min-w-[160px] lg:min-w-[200px]">
                <a href="{{ route('desa.dashboard') }}" class="inline-flex items-center shrink-0" aria-label="Lingga Air Beranda">
                    <img src="{{ asset('images/logo-lingga-oneline.png') }}" alt="Lingga Air" class="h-8 sm:h-9 w-auto object-contain">
                </a>
            </div>

            <!-- Navigasi utama 5 tautan datar 1-klik sesuai urutan alur layanan desa -->
            <nav class="hidden md:flex items-center justify-center gap-1 mx-auto" aria-label="Menu navigasi utama">
                <a href="{{ route('desa.dashboard') }}" class="whitespace-nowrap min-h-[40px] px-3 py-2 rounded-lg text-sm transition inline-flex items-center gap-2 {{ request()->routeIs('desa.dashboard') ? 'bg-[#EBF5FB] text-[#00629B] font-semibold border border-[#BAE3F5]' : 'text-[#475467] font-medium hover:text-[#101828] hover:bg-[#F2F4F7]' }}" @if(request()->routeIs('desa.dashboard')) aria-current="page" @endif>
                    <i class="fa-solid fa-house text-xs" aria-hidden="true"></i><span>Beranda</span>
                </a>

                <a href="{{ route('cek-kelayakan.index') }}" class="whitespace-nowrap min-h-[40px] px-3 py-2 rounded-lg text-sm transition inline-flex items-center gap-2 {{ request()->routeIs('cek-kelayakan.*') ? 'bg-[#EBF5FB] text-[#00629B] font-semibold border border-[#BAE3F5]' : 'text-[#475467] font-medium hover:text-[#101828] hover:bg-[#F2F4F7]' }}" @if(request()->routeIs('cek-kelayakan.*')) aria-current="page" @endif>
                    <i class="fa-solid fa-circle-check text-xs" aria-hidden="true"></i><span>Cek Kelayakan</span>
                </a>

                <a href="{{ route('pengajuan.index') }}" class="whitespace-nowrap min-h-[40px] px-3 py-2 rounded-lg text-sm transition inline-flex items-center gap-2 {{ request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.create') || request()->routeIs('pengajuan.edit') || request()->routeIs('pengajuan.show') ? 'bg-[#EBF5FB] text-[#00629B] font-semibold border border-[#BAE3F5]' : 'text-[#475467] font-medium hover:text-[#101828] hover:bg-[#F2F4F7]' }}" @if(request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.create') || request()->routeIs('pengajuan.edit') || request()->routeIs('pengajuan.show')) aria-current="page" @endif>
                    <i class="fa-solid fa-file-lines text-xs" aria-hidden="true"></i><span>Pengajuan</span>
                </a>

                <a href="{{ route('pengajuan.lacak') }}" class="whitespace-nowrap min-h-[40px] px-3 py-2 rounded-lg text-sm transition inline-flex items-center gap-2 {{ request()->routeIs('pengajuan.lacak') ? 'bg-[#EBF5FB] text-[#00629B] font-semibold border border-[#BAE3F5]' : 'text-[#475467] font-medium hover:text-[#101828] hover:bg-[#F2F4F7]' }}" @if(request()->routeIs('pengajuan.lacak')) aria-current="page" @endif>
                    <i class="fa-solid fa-location-dot text-xs" aria-hidden="true"></i><span>Lacak Status</span>
                </a>

                <a href="{{ route('desa.feedback.index') }}" class="whitespace-nowrap min-h-[40px] px-3 py-2 rounded-lg text-sm transition inline-flex items-center gap-2 {{ request()->routeIs('desa.feedback.*') ? 'bg-[#EBF5FB] text-[#00629B] font-semibold border border-[#BAE3F5]' : 'text-[#475467] font-medium hover:text-[#101828] hover:bg-[#F2F4F7]' }}" @if(request()->routeIs('desa.feedback.*')) aria-current="page" @endif>
                    <i class="fa-regular fa-comment-dots text-xs" aria-hidden="true"></i><span>Feedback</span>
                </a>
            </nav>
            <!-- Kanan: Notifikasi, Profil & Logout -->
            <div class="flex items-center justify-end shrink-0 min-w-[160px] lg:min-w-[200px] gap-2 sm:gap-3">
                @include('components.notification-menu')
                <div class="relative">
                    <button 
                        type="button" 
                        class="min-h-[44px] flex items-center gap-2.5 p-1 rounded-xl hover:bg-[#F8FAFC] transition text-left" 
                        data-desa-profile-toggle 
                        aria-expanded="false" 
                        aria-haspopup="true"
                    >
                        <span class="w-9 h-9 rounded-full bg-[#EBF5FB] text-[#00629B] font-bold text-xs flex items-center justify-center shrink-0 border border-[#BAE3F5]">
                            {{ $initials }}
                        </span>
                        <div class="hidden sm:block leading-tight text-left pr-1">
                            <strong class="block text-xs font-bold text-[#101828] max-w-[130px] truncate">{{ $desaNama }}</strong>
                            <small class="text-xs text-[#667085]">Perwakilan Desa</small>
                        </div>
                        <svg class="w-3 h-3 text-[#667085] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div class="absolute top-[calc(100%+8px)] right-0 z-50 w-52 p-2 bg-white border border-[#EAECF0] rounded-2xl shadow-xl hidden" data-desa-profile-menu>
                        <div class="px-3 py-2 border-b border-[#EAECF0] sm:hidden">
                            <p class="text-xs font-bold text-[#101828] truncate">{{ $desaNama }}</p>
                            <p class="text-xs text-[#667085]">Perwakilan Desa</p>
                        </div>
                        <a 
                            href="{{ route('desa.profile.edit') }}" 
                            class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-[#344054] hover:bg-[#F2F4F7] hover:text-[#00629B] rounded-xl transition"
                        >
                            <svg class="w-4 h-4 text-[#667085] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                            <span>Profil Desa</span>
                        </a>
                        <hr class="my-1.5 border-[#EAECF0]">
                        @if ($currentUser)
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button 
                                    type="submit" 
                                    class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-[#B42318] hover:bg-[#FEF3F2] rounded-xl transition text-left cursor-pointer"
                                >
                                    <svg class="w-4 h-4 text-[#B42318] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 pb-24 md:pb-8 space-y-6">
        <x-flash-alert :hide-success="request()->routeIs('pengajuan.success')" :show-validation="false" />

        @yield('content')
    </main>

    @include('desa.components.mobile-nav')

    {{-- Script Dropdown Profil --}}
    <script>
        const desaNavDropdowns = Array.from(document.querySelectorAll('[data-desa-nav-dropdown]'));

        desaNavDropdowns.forEach((dropdown) => {
            dropdown.addEventListener('toggle', () => {
                if (dropdown.open) {
                    desaNavDropdowns.forEach((otherDropdown) => {
                        if (otherDropdown !== dropdown) otherDropdown.open = false;
                    });
                }
            });
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('[data-desa-nav-dropdown]')) {
                desaNavDropdowns.forEach((dropdown) => dropdown.open = false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                desaNavDropdowns.forEach((dropdown) => dropdown.open = false);
                ['modalKelayakanAman', 'modalHapus', 'modalKirim'].forEach((id) => {
                    const modal = document.getElementById(id);
                    if (modal && !modal.classList.contains('hidden')) {
                        modal.classList.add('hidden');
                    }
                });
            }
        });

        document.addEventListener('click', (event) => {
            const toggle = event.target.closest('[data-desa-profile-toggle]');
            const menu = document.querySelector('[data-desa-profile-menu]');
            if (!menu) return;

            if (toggle) {
                const isOpen = !menu.classList.contains('hidden');
                if (isOpen) {
                    menu.classList.add('hidden');
                    toggle.setAttribute('aria-expanded', 'false');
                } else {
                    menu.classList.remove('hidden');
                    toggle.setAttribute('aria-expanded', 'true');
                }
                return;
            }

            if (!event.target.closest('[data-desa-profile-menu]')) {
                menu.classList.add('hidden');
                const btn = document.querySelector('[data-desa-profile-toggle]');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            }
        });
    </script>

    <!-- MODAL POP-UP KELAYAKAN STATUS AMAN -->
    @if(session('modal_kelayakan_aman'))
        @php
            $modalAman = session('modal_kelayakan_aman');
        @endphp
        <div id="modalKelayakanAman" role="dialog" aria-modal="true" aria-label="Status cek kelayakan aman" class="fixed inset-0 z-[100] bg-[#101828]/55 backdrop-blur-[2px] flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-xl max-w-lg w-full shadow-xl border border-[#E4E7EC] overflow-hidden relative">
                <div class="p-6 text-center text-white bg-[#00629B]">
                    <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center mx-auto mb-3 text-2xl">
                        💧
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-white/20 text-white mb-1">
                        Status Cek Kelayakan: AMAN
                    </span>
                    <h3 class="text-xl font-extrabold">Pengajuan Tidak Dapat Diproses</h3>
                    <p class="text-xs text-[#EBF5FB] mt-1">Desa {{ $modalAman['desa'] ?? (Auth::user()?->desa?->nama_desa ?? '') }}</p>
                </div>

                <div class="p-6 space-y-4">
                    <div class="border border-emerald-200 bg-emerald-50 rounded-xl p-4 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider block">Skor Prioritas SPK (AHP-SAW)</span>
                            <span class="text-2xl font-extrabold text-emerald-700">{{ number_format($modalAman['skor'] ?? 48.1, 1) }}</span>
                            <span class="text-xs font-semibold text-emerald-600">/ 100 (Kategori Aman)</span>
                        </div>
                        <span class="status-badge status-aman">
                            Kondisi Terkendali
                        </span>
                    </div>

                    <div class="text-xs text-slate-600 space-y-2 leading-relaxed">
                        <p class="font-medium text-slate-800">
                            {{ $modalAman['pesan'] ?? 'Berdasarkan hasil Cek Kelayakan Mandiri, kondisi ketersediaan air di desa Anda dinyatakan dalam kondisi AMAN.' }}
                        </p>
                        <div class="border border-slate-200 rounded-xl p-3 bg-slate-50 text-xs text-slate-600">
                            <span class="font-bold text-slate-800 block mb-0.5">Ketentuan SOP Bantuan Air BPBD:</span>
                            Armada tangki distribusi air bersih hanya diprioritaskan bagi desa yang berada pada status <strong class="text-rose-700">KRITIS</strong> atau <strong class="text-amber-700">WASPADA</strong>. Desa dengan status <strong>AMAN</strong> tidak dapat mengakses formulir pengajuan bantuan.
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="button" onclick="document.getElementById('modalKelayakanAman').classList.add('hidden')" class="w-full min-h-[42px] px-4 rounded-lg bg-[#00629B] hover:bg-[#004F7D] text-white text-sm font-semibold inline-flex items-center justify-center transition">
                            Mengerti & Kembali
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @stack('scripts')
</body>
</html>

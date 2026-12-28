@php
    $sidebarUser = auth()->user();

    $resolvedRole = $role ?? (
        $sidebarUser?->isBpbd() ? 'admin' : (
            $sidebarUser?->isDesa() ? 'desa' : (
                $sidebarUser?->isPenyalur() ? 'penyalur' : 'guest'
            )
        )
    );

    if (in_array($resolvedRole, ['bpbd', 'admin'], true)) {
        $resolvedRole = 'admin';
    } elseif (in_array($resolvedRole, ['desa', 'pemohon'], true)) {
        $resolvedRole = 'desa';
    }

    // Perwakilan Desa memakai Topbar Desktop + Bottom Bar Mobile (layouts/desa.blade.php)
    if ($resolvedRole === 'desa') {
        return;
    }

    $pendingVerifikasiCount = 0;
    if ($resolvedRole === 'admin') {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('permohonans')) {
                $pendingVerifikasiCount = \App\Models\Permohonan::where('status', 'Menunggu Verifikasi')->count();
            }
        } catch (\Throwable $e) {
            $pendingVerifikasiCount = 0;
        }
    }

    $sidebarConfig = match ($resolvedRole) {
        'admin' => [
            'aria' => 'Sidebar Admin BPBD',
            'brandRoute' => Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard'),
            'roleTitle' => 'BPBD Purbalingga',
            'groups' => [
                [
                    'label' => 'Utama',
                    'menus' => [
                        ['Dashboard', 'fa-table-cells-large', 'admin.dashboard', request()->routeIs('admin.dashboard'), null],
                    ],
                ],
                [
                    'label' => 'Operasional',
                    'menus' => [
                        ['Verifikasi Pengajuan', 'fa-circle-check', 'verifikasi.index', request()->routeIs('verifikasi.*'), $pendingVerifikasiCount > 0 ? $pendingVerifikasiCount : null],
                        ['Penugasan Penyalur', 'fa-user-group', 'penugasan.index', request()->routeIs('penugasan.*'), null],
                        ['Peta Distribusi', 'fa-map', 'admin.pemetaan.index', request()->routeIs('admin.pemetaan.*'), null],
                        ['Laporan Penyaluran', 'fa-chart-column', 'laporan.index', request()->routeIs('laporan.*'), null],
                    ],
                ],
                [
                    'label' => 'Data & Komunikasi',
                    'menus' => [
                        ['Master Data Desa', 'fa-database', 'admin.desa.index', request()->routeIs('admin.desa.*'), null],
                        ['Pengumuman', 'fa-bullhorn', 'admin.pengumuman.index', request()->routeIs('admin.pengumuman.*'), null],
                        ['Feedback', 'fa-comment-dots', 'admin.feedback.index', request()->routeIs('admin.feedback.*'), null],
                    ],
                ],
            ],
        ],
        'penyalur' => [
            'aria' => 'Sidebar Mitra Penyalur',
            'brandRoute' => Route::has('penyalur.dashboard') ? route('penyalur.dashboard') : url('/penyalur/dashboard'),
            'roleTitle' => 'Mitra Penyalur',
            'groups' => [
                [
                    'label' => 'Armada Mitra',
                    'menus' => [
                        ['Dashboard Penyalur', 'fa-table-cells-large', 'penyalur.dashboard', request()->routeIs('penyalur.dashboard'), null],
                        ['Tugas Penyaluran', 'fa-truck-droplet', 'penyalur.penugasan.index', request()->routeIs('penyalur.penugasan.*'), null],
                        ['Laporan Penyaluran', 'fa-chart-column', 'penyalur.laporan.index', request()->routeIs('penyalur.laporan.*'), null],
                    ],
                ],
            ],
        ],
        default => [
            'aria' => 'Menu Lingga Air',
            'brandRoute' => url('/'),
            'roleTitle' => 'LinggaAir',
            'groups' => [
                [
                    'label' => 'Menu',
                    'menus' => [
                        ['Beranda', 'fa-house', 'home', request()->routeIs('home'), null],
                        ['Masuk', 'fa-arrow-right-to-bracket', 'login', request()->routeIs('login'), null],
                    ],
                ],
            ],
        ],
    };

    $renderHeader = $showHeader ?? true;
    $headerRole = $sidebarUser?->isBpbd()
        ? 'Admin BPBD'
        : ($sidebarUser?->isPenyalur() ? 'Mitra Penyalur' : 'Pengguna');
    $headerName = $sidebarUser?->username ?? 'Pengguna';
    $headerInitial = Illuminate\Support\Str::upper(Illuminate\Support\Str::substr($headerName, 0, 2));
@endphp

{{-- ==================== TOPBAR HEADER ==================== --}}
@if ($renderHeader)
    <header class="role-header">
        <div class="role-header-breadcrumb" aria-label="Lokasi halaman">
            <span class="hidden sm:inline">{{ $sidebarConfig['roleTitle'] }}</span>
            <span class="hidden sm:inline text-[#D0D5DD]" aria-hidden="true">/</span>
            <strong>@yield('page-title', 'Dashboard')</strong>
        </div>

        <div class="role-header-actions">
            @include('components.notification-menu')

            <div class="role-header-account">
                <button type="button" class="role-header-account-toggle" data-role-header-toggle aria-expanded="false" aria-haspopup="true">
                    <span class="role-header-avatar" aria-hidden="true">{{ $headerInitial }}</span>
                    <span class="role-header-account-copy">
                        <strong>{{ $headerName }}</strong>
                        <small>{{ $headerRole }}</small>
                    </span>
                    <i class="fa-solid fa-chevron-down role-header-chevron" aria-hidden="true"></i>
                </button>
                <div class="role-header-dropdown" data-role-header-menu hidden>
                    @if ($sidebarUser)
                        <a href="{{ route('account.profile') }}" class="role-header-dropdown-item">
                            <i class="fa-regular fa-user" aria-hidden="true"></i>Profil saya
                        </a>
                        <a href="{{ route('account.settings') }}" class="role-header-dropdown-item">
                            <i class="fa-solid fa-gear" aria-hidden="true"></i>Pengaturan akun
                        </a>
                    @else
                        <span class="role-header-dropdown-item" aria-disabled="true">
                            <i class="fa-regular fa-user" aria-hidden="true"></i>Profil saya
                        </span>
                        <span class="role-header-dropdown-item" aria-disabled="true">
                            <i class="fa-solid fa-gear" aria-hidden="true"></i>Pengaturan akun
                        </span>
                    @endif
                    <hr class="role-header-dropdown-divider">
                    @if ($sidebarUser)
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="role-header-dropdown-item role-header-logout">
                                <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </header>
@endif

{{-- ==================== SIDEBAR ==================== --}}
<aside class="role-sidebar {{ $resolvedRole === 'penyalur' ? 'is-penyalur-role' : '' }}" aria-label="{{ $sidebarConfig['aria'] }}">
    <div class="role-sidebar-brand-row">
        <a href="{{ $sidebarConfig['brandRoute'] }}" class="role-sidebar-brand" aria-label="Lingga Air">
            <img src="{{ asset('images/logo-lingga-oneline.png') }}" alt="Lingga Air" class="role-sidebar-brand-full">
            <img src="{{ asset('images/logo-lingga-icon.png') }}" alt="" aria-hidden="true" class="role-sidebar-brand-icon">
        </a>
        <button type="button" class="role-sidebar-toggle" data-role-sidebar-toggle aria-label="Ciutkan sidebar" aria-expanded="true" title="Ciutkan sidebar">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="18" height="18" x="3" y="3" rx="3" />
                <path d="M9 3v18" />
                <path d="m16 15-3-3 3-3" />
            </svg>
        </button>
    </div>

    <nav aria-label="{{ $sidebarConfig['aria'] }}">
        @foreach ($sidebarConfig['groups'] as $groupIndex => $group)
            @if ($groupIndex > 0)
                <div class="role-sidebar-divider" aria-hidden="true"></div>
            @endif
            <p class="role-sidebar-section">{{ $group['label'] }}</p>
            <div class="role-sidebar-nav">
                @foreach ($group['menus'] as [$label, $icon, $routeName, $active, $badge])
                    @if ($routeName && Route::has($routeName))
                        <a href="{{ route($routeName) }}" @if ($active) aria-current="page" @endif class="role-sidebar-link {{ $active ? 'active' : '' }}">
                            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                            <span class="role-sidebar-link-label">{{ $label }}</span>
                            @if ($badge !== null)
                                <span class="role-sidebar-badge" aria-label="{{ $badge }} menunggu verifikasi">{{ $badge }}</span>
                            @endif
                        </a>
                    @else
                        <span class="role-sidebar-link disabled" aria-disabled="true" title="Menu belum tersedia">
                            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                            <span class="role-sidebar-link-label">{{ $label }}</span>
                        </span>
                    @endif
                @endforeach
            </div>
        @endforeach
    </nav>
</aside>

{{-- ==================== SCRIPTS ==================== --}}
<script>
    if (!window.__sidebarToggleRegistered) {
        window.__sidebarToggleRegistered = true;
        document.addEventListener('click', (event) => {
            const toggle = event.target.closest('[data-role-sidebar-toggle]');
            if (!toggle) return;

            const shell = toggle.closest('.role-sidebar-shell');
            if (!shell) return;

            const collapsed = shell.classList.toggle('is-sidebar-collapsed');
            toggle.setAttribute('aria-expanded', String(!collapsed));
            const label = collapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar';
            toggle.setAttribute('aria-label', label);
            toggle.setAttribute('title', label);
            toggle.innerHTML = collapsed
                ? `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="3" /><path d="M9 3v18" /><path d="m14 9 3 3-3 3" /></svg>`
                : `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="3" /><path d="M9 3v18" /><path d="m16 15-3-3 3-3" /></svg>`;
        });
    }

    if (!window.__headerToggleRegistered) {
        window.__headerToggleRegistered = true;
        document.addEventListener('click', (event) => {
            const toggle = event.target.closest('[data-role-header-toggle]');
            const openMenu = document.querySelector('[data-role-header-menu]:not([hidden])');

            if (toggle) {
                const menu = toggle.parentElement.querySelector('[data-role-header-menu]');
                const shouldOpen = menu.hidden;
                if (openMenu && openMenu !== menu) {
                    openMenu.hidden = true;
                    openMenu.parentElement.querySelector('[data-role-header-toggle]')?.setAttribute('aria-expanded', 'false');
                }
                menu.hidden = !shouldOpen;
                toggle.setAttribute('aria-expanded', String(shouldOpen));
                return;
            }

            if (openMenu && !event.target.closest('[data-role-header-menu]')) {
                openMenu.hidden = true;
                openMenu.parentElement.querySelector('[data-role-header-toggle]')?.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                const openMenu = document.querySelector('[data-role-header-menu]:not([hidden])');
                if (openMenu) {
                    openMenu.hidden = true;
                    openMenu.parentElement.querySelector('[data-role-header-toggle]')?.setAttribute('aria-expanded', 'false');
                }
            }
        });
    }
</script>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mitra Penyalur - Lingga Air | Penyaluran Air Bersih</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        idds: {
                            blue: {
                                DEFAULT: '#00629B',
                                hover: '#004F7D',
                                active: '#003B5C',
                                tint: '#EBF5FB',
                                stroke: '#BAE3F5',
                            },
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#101828] min-h-screen antialiased flex flex-col font-sans">

    @php
        $user = auth()->user();
        $penyalur = $user?->penyalur;
        $namaLembaga = $penyalur->nama_penyalur ?? ($user->penyalur->nama_lembaga ?? 'PMI Cabang Purbalingga');
        $kapasitas = $penyalur->kapasitas_tangki_liter ?? 5000;
        $kontak = $penyalur->no_telepon ?? ($penyalur->kontak ?? '087766665555');

        // Data statistik operasional
        $totalAir = 40000;
        $totalRitase = 8;
        $tugasHariIni = 2;
        $desaTerlayani = 4;

        if (\Illuminate\Support\Facades\Schema::hasTable('penyalurans')) {
            $mitraId = $penyalur->id ?? null;
            $q = \App\Models\Penyaluran::query();
            if ($mitraId) {
                $q->where('penyalur_id', $mitraId);
            }
            if ($q->count() > 0) {
                $totalAir = $q->where('status_penyaluran', 'Selesai')->sum('volume_terkirim_liter') ?: 40000;
                $totalRitase = $q->where('status_penyaluran', 'Selesai')->count() ?: 8;
                $tugasHariIni = $q->whereIn('status_penyaluran', ['Dijadwalkan', 'Proses'])->count() ?: 2;
                $desaTerlayani = $q->where('status_penyaluran', 'Selesai')->distinct('nama_desa')->count('nama_desa') ?: 4;
            }
        }
    @endphp

    <!-- ========================================================= -->
    <!-- 1. TOP BAR NAVIGASI (PUTIH BERSIH PERSIS WELCOME BLADE)   -->
    <!-- ========================================================= -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#EAECF0] shadow-xs px-4 sm:px-6 h-16 sm:h-20 flex items-center justify-between">
        <!-- Sisi Kiri: Logo Lingga Air (Persis Welcome Blade) -->
        <div class="flex items-center">
            <a href="{{ url('/') }}" class="flex items-center group py-1">
                <img 
                    src="{{ asset('images/logo-lingga.png') }}" 
                    alt="Lingga Air" 
                    class="h-11 sm:h-14 w-auto object-contain transition-transform group-hover:scale-105" 
                    onerror="this.onerror=null; this.src='https://placehold.co/180x60/00629B/FFFFFF?text=Lingga+Air';"
                >
            </a>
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
                    2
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
                        {{ strtoupper(substr($user->username ?? 'PMI', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <span class="block text-xs font-bold text-[#101828] max-w-[130px] truncate">{{ $namaLembaga }}</span>
                        <span class="block text-[10px] text-[#667085]">Mitra Penyalur</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-[10px] text-[#667085]"></i>
                </button>

                <!-- Menu Dropdown Pop-up: Khusus Keluar / Logout -->
                <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 text-xs z-50 text-slate-700 animate-in fade-in zoom-in-95 duration-150">
                    <div class="px-4 py-2 border-b border-slate-100">
                        <p class="font-bold text-slate-900 truncate">{{ $namaLembaga }}</p>
                        <p class="text-[10px] text-slate-500">Mitra Penyalur</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-rose-600 hover:bg-rose-50 transition text-left cursor-pointer font-bold">
                            <i class="fa-solid fa-arrow-right-from-bracket w-4 text-rose-500"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- ========================================================= -->
    <!-- 2. CONTAINER UTAMA: SIDEBAR KIRI + KONTEN DASHBOARD       -->
    <!-- ========================================================= -->
    <div class="flex-1 flex flex-col md:flex-row min-h-[calc(100vh-64px)]">

        <!-- ==================== SIDEBAR KIRI (WARNA PERSIS GAMBAR ACUAN) ==================== -->
        <aside class="w-full md:w-64 bg-white border-r border-[#EAECF0] p-4 flex flex-col justify-between shrink-0">
            <div class="space-y-4">
                <!-- Card Identitas Unit (Persis dengan Kotak Unit di Gambar) -->
                <div class="p-3.5 bg-[#F8FAFC] border border-[#EAECF0] rounded-2xl flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#EBF5FB] text-[#00629B] flex items-center justify-center font-bold text-base shrink-0 border border-[#BAE3F5]">
                        <i class="fa-solid fa-truck-droplet"></i>
                    </div>
                    <div class="overflow-hidden">
                        <h4 class="text-xs font-bold text-[#101828] truncate">{{ $namaLembaga }}</h4>
                        <p class="text-[10px] text-[#667085] truncate">Mitra Penyalur Air Bersih</p>
                    </div>
                </div>

                <!-- Menu Navigasi Vertikal (Pill Aktif Biru Solid #00629B Persis di Gambar) -->
                <nav class="space-y-6 pt-1">
                    <!-- Group 1: Menu Utama Mitra -->
                    <div>
                        <span class="px-3 text-[10px] font-bold uppercase tracking-wider text-[#667085] block mb-2">
                            Menu Utama Mitra
                        </span>
                        <ul class="space-y-1 text-xs font-semibold">
                            <li>
                                <!-- 1. Dashboard Penyalur (Active - Solid Blue #00629B Persis Gambar) -->
                                <a href="{{ url('/penyalur/dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#00629B] text-white font-bold shadow-xs transition">
                                    <i class="fa-solid fa-chart-pie w-4 text-center text-white"></i>
                                    <span>Dashboard Penyalur</span>
                                </a>
                            </li>
                            <li>
                                <!-- 2. Tugas Distribusi -->
                                <a href="#tugas-distribusi" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB] transition">
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid fa-truck-droplet w-4 text-center text-[#00629B]"></i>
                                        <span>Tugas Distribusi</span>
                                    </div>
                                    <span class="bg-[#EBF5FB] text-[#00629B] border border-[#BAE3F5] text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        {{ $tugasHariIni ?? 2 }}
                                    </span>
                                </a>
                            </li>
                            <li>
                                <!-- 3. Laporan Penyaluran -->
                                <a href="{{ url('/penyalur/laporan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB] transition">
                                    <i class="fa-solid fa-file-invoice w-4 text-center text-[#00629B]"></i>
                                    <span>Laporan Penyaluran</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Group 2: Armada & Bantuan -->
                    <div>
                        <span class="px-3 text-[10px] font-bold uppercase tracking-wider text-[#667085] block mb-2">
                            Armada & Bantuan
                        </span>
                        <ul class="space-y-1 text-xs font-semibold">
                            <li>
                                <a href="#profil-armada" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB] transition">
                                    <i class="fa-solid fa-id-card w-4 text-center text-[#00629B]"></i>
                                    <span>Profil Armada</span>
                                </a>
                            </li>
                            <li>
                                <a href="#tugas-distribusi" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[#344054] hover:text-[#00629B] hover:bg-[#EBF5FB] transition">
                                    <i class="fa-regular fa-comment-dots w-4 text-center text-[#00629B]"></i>
                                    <span>Feedback & Kendala</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>

            <!-- Footer Sidebar: Status Kesiapan Armada -->
            <div class="pt-4 border-t border-[#EAECF0] text-[11px] text-[#667085]">
                <div class="flex items-center gap-2 text-emerald-600 font-semibold mb-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Armada Siap Beroperasi</span>
                </div>
                <span>Kapasitas Tangki: <strong>{{ number_format($kapasitas, 0, ',', '.') }} L</strong></span>
            </div>
        </aside>

        <!-- ==================== KONTEN UTAMA DASHBOARD ==================== -->
        <main class="flex-1 p-6 space-y-6 overflow-y-auto min-w-0">

            <!-- 1. KARTU METRIK OPERASIONAL -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Metrik 1: Total Air Disalurkan -->
                <div class="bg-white p-5 rounded-2xl border border-[#EAECF0] shadow-xs flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wide">Total Air Disalurkan</span>
                        <h3 class="text-2xl font-extrabold text-[#101828] mt-1">{{ number_format($totalAir, 0, ',', '.') }} <span class="text-sm font-semibold text-[#667085]">Liter</span></h3>
                        <span class="inline-flex items-center gap-1 text-[11px] text-emerald-600 font-semibold mt-1">
                            <i class="fa-solid fa-circle-check text-[10px]"></i> Status Terkirim Valid
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-[#EBF5FB] text-[#00629B] flex items-center justify-center text-xl">
                        <i class="fa-solid fa-faucet-drip"></i>
                    </div>
                </div>

                <!-- Metrik 2: Total Ritase Tangki -->
                <div class="bg-white p-5 rounded-2xl border border-[#EAECF0] shadow-xs flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wide">Ritase Selesai</span>
                        <h3 class="text-2xl font-extrabold text-[#101828] mt-1">{{ $totalRitase }} <span class="text-sm font-semibold text-[#667085]">Tangki</span></h3>
                        <span class="text-[11px] text-[#667085] mt-1 block">Kapasitas @ {{ number_format($kapasitas, 0, ',', '.') }} L</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-truck"></i>
                    </div>
                </div>

                <!-- Metrik 3: Tugas Aktif Hari Ini -->
                <div class="bg-white p-5 rounded-2xl border border-[#EAECF0] shadow-xs flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wide">Tugas Hari Ini</span>
                        <h3 class="text-2xl font-extrabold text-[#101828] mt-1">{{ $tugasHariIni }} <span class="text-sm font-semibold text-[#667085]">Jadwal</span></h3>
                        <span class="inline-flex items-center gap-1 text-[11px] text-amber-600 font-semibold mt-1">
                            <i class="fa-solid fa-clock text-[10px]"></i> Siap Diberangkatkan
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                </div>

                <!-- Metrik 4: Desa Terlayani -->
                <div class="bg-white p-5 rounded-2xl border border-[#EAECF0] shadow-xs flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-[#667085] uppercase tracking-wide">Desa Terlayani</span>
                        <h3 class="text-2xl font-extrabold text-[#101828] mt-1">{{ $desaTerlayani }} <span class="text-sm font-semibold text-[#667085]">Desa</span></h3>
                        <span class="text-[11px] text-[#667085] mt-1 block">Wilayah Purbalingga</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                </div>
            </div>

            <!-- 2. CARD PROFIL & DATA ARMADA -->
            <div id="profil-armada" class="bg-white p-5 rounded-2xl border border-[#EAECF0] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-4 border-b border-[#EAECF0] gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#EBF5FB] text-[#00629B] flex items-center justify-center text-lg">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-[#101828]">Profil Identitas & Spesifikasi Armada</h2>
                            <p class="text-xs text-[#667085]">Data resmi mitra penyalur air yang terdaftar pada sistem BPBD Purbalingga</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200 self-start sm:self-auto">
                        <i class="fa-solid fa-circle-check"></i> Akun Terverifikasi
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
                    <div class="p-3 bg-[#F8FAFC] rounded-xl border border-[#EAECF0]">
                        <span class="text-[#667085] block font-semibold mb-0.5">Lembaga Penyalur:</span>
                        <span class="text-sm font-bold text-[#101828]">{{ $namaLembaga }}</span>
                    </div>
                    <div class="p-3 bg-[#F8FAFC] rounded-xl border border-[#EAECF0]">
                        <span class="text-[#667085] block font-semibold mb-0.5">Kapasitas Tangki:</span>
                        <span class="text-sm font-bold text-[#00629B]">{{ number_format($kapasitas, 0, ',', '.') }} Liter / Tangki</span>
                    </div>
                    <div class="p-3 bg-[#F8FAFC] rounded-xl border border-[#EAECF0]">
                        <span class="text-[#667085] block font-semibold mb-0.5">Armada & Supir Standby:</span>
                        <span class="text-sm font-bold text-[#101828]">R 9502 C (Supir: Surono)</span>
                    </div>
                    <div class="p-3 bg-[#F8FAFC] rounded-xl border border-[#EAECF0]">
                        <span class="text-[#667085] block font-semibold mb-0.5">Kontak Operasional:</span>
                        <span class="text-sm font-bold text-[#101828]">{{ $kontak }}</span>
                    </div>
                </div>
            </div>

            <!-- 3. TABEL PENUGASAN PENYALURAN -->
            <div id="tugas-distribusi" class="bg-white rounded-2xl border border-[#EAECF0] shadow-xs overflow-hidden">
                <div class="p-5 border-b border-[#EAECF0] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-[#101828]">Daftar Tugas Penyaluran Air</h2>
                        <p class="text-xs text-[#667085]">Disposisi resmi dari BPBD Kabupaten Purbalingga untuk segera didistribusikan</p>
                    </div>
                    <span class="text-xs text-[#667085]">Menampilkan tugas aktif armada</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-[#F8FAFC] text-[#475467] font-bold border-b border-[#EAECF0]">
                            <tr>
                                <th class="p-3.5">KODE & WAKTU TUGAS</th>
                                <th class="p-3.5">DESA TUJUAN</th>
                                <th class="p-3.5">TITIK DROP AIR</th>
                                <th class="p-3.5">VOLUME</th>
                                <th class="p-3.5">KONTAK PENERIMA</th>
                                <th class="p-3.5">STATUS</th>
                                <th class="p-3.5 text-center">AKSI DISTRIBUSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAECF0] text-[#344054]">
                            <!-- Baris 1: Sedang Menuju Lokasi -->
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-3.5">
                                    <span class="font-bold text-[#00629B]">DIST-202611-007</span>
                                    <span class="block text-[11px] text-[#667085]">Hari Ini &middot; 08:30 WIB</span>
                                </td>
                                <td class="p-3.5 font-bold text-[#101828]">
                                    Desa Selakambang
                                    <span class="block text-[11px] text-[#667085] font-normal">Kec. Kaligondang</span>
                                </td>
                                <td class="p-3.5">
                                    <i class="fa-solid fa-location-dot text-rose-500 mr-1"></i> Tandon Air Bersama RW 03
                                </td>
                                <td class="p-3.5 font-bold text-[#101828]">5.000 L</td>
                                <td class="p-3.5">
                                    <span class="font-semibold block">Rahmat Hidayat (Kadus)</span>
                                    <span class="text-[#00629B] font-semibold"><i class="fa-brands fa-whatsapp text-emerald-600"></i> 085712345678</span>
                                </td>
                                <td class="p-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span> Menuju Lokasi
                                    </span>
                                </td>
                                <td class="p-3.5 text-center">
                                    <button type="button" onclick="openModalBukti('DIST-202611-007', 'Desa Selakambang', '5.000 Liter')" class="px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-[11px] shadow-xs transition cursor-pointer inline-flex items-center gap-1.5 whitespace-nowrap">
                                        <i class="fa-solid fa-camera"></i> Unggah Bukti Penyaluran
                                    </button>
                                </td>
                            </tr>

                            <!-- Baris 2: Dijadwalkan -->
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-3.5">
                                    <span class="font-bold text-[#00629B]">DIST-202611-008</span>
                                    <span class="block text-[11px] text-[#667085]">Hari Ini &middot; 13:00 WIB</span>
                                </td>
                                <td class="p-3.5 font-bold text-[#101828]">
                                    Desa Serang
                                    <span class="block text-[11px] text-[#667085] font-normal">Kec. Karangreja</span>
                                </td>
                                <td class="p-3.5">
                                    <i class="fa-solid fa-location-dot text-rose-500 mr-1"></i> Bak Sentral RT 04 RW 02
                                </td>
                                <td class="p-3.5 font-bold text-[#101828]">5.000 L</td>
                                <td class="p-3.5">
                                    <span class="font-semibold block">Bambang Sugeng (Kades)</span>
                                    <span class="text-[#00629B] font-semibold"><i class="fa-brands fa-whatsapp text-emerald-600"></i> 081234567891</span>
                                </td>
                                <td class="p-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Dijadwalkan
                                    </span>
                                </td>
                                <td class="p-3.5 text-center">
                                    <button type="button" onclick="alert('Armada berhasil dicatat berangkat menuju Desa Serang!')" class="px-3.5 py-1.5 rounded-xl bg-[#00629B] hover:bg-[#004F7D] text-white font-bold text-[11px] shadow-xs transition cursor-pointer inline-flex items-center gap-1.5 whitespace-nowrap">
                                        <i class="fa-solid fa-truck-fast"></i> Berangkat
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 4. BANNER CTA KE LAPORAN PENYALURAN -->
            <div class="bg-gradient-to-r from-[#00629B] to-[#004F7D] p-6 rounded-2xl text-white shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="space-y-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white uppercase tracking-wider">
                        Laporan & Pertanggungjawaban
                    </span>
                    <h3 class="text-base font-bold">Rekapitulasi Penyaluran & Ekspor Dokumen Resmi</h3>
                    <p class="text-xs text-white/80 max-w-xl">
                        Unduh laporan resmi bukti penyaluran air armada Anda dalam format Excel (.xls) atau PDF Resmi bertanda tangan untuk keperluan arsip administrasi.
                    </p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ url('/penyalur/laporan') }}" class="px-5 py-2.5 bg-white text-[#00629B] hover:bg-slate-100 rounded-xl text-xs font-bold shadow-xs transition flex items-center gap-2">
                        <i class="fa-solid fa-file-excel text-emerald-600"></i> Buka Rekap Laporan Penyaluran
                    </a>
                </div>
            </div>

        </main>
    </div>

    <!-- ========================================================= -->
    <!-- 3. MODAL INTERAKTIF: UNGGAH BUKTI PENYALURAN              -->
    <!-- ========================================================= -->
    <div id="modal-bukti" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl border border-[#EAECF0] shadow-2xl w-full max-w-lg overflow-hidden transform transition-all animate-in fade-in zoom-in duration-200">
            <!-- Header Modal -->
            <div class="p-5 border-b border-[#EAECF0] flex items-center justify-between bg-[#F8FAFC]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[#101828]">Unggah Bukti Penyaluran Air</h3>
                        <p class="text-xs text-[#667085]" id="modal-tiket-info">Tiket: DIST-202611-007 &middot; Desa Selakambang</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalBukti()" class="text-[#667085] hover:text-[#101828] text-lg cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Form Isi Modal -->
            <form onsubmit="handleSimpanBukti(event)" class="p-5 space-y-4 text-xs">
                <!-- Info Penyaluran Ringkas -->
                <div class="p-3 bg-[#EBF5FB] rounded-xl border border-[#BAE3F5] text-[#00629B] flex items-center justify-between">
                    <div>
                        <span class="block text-[11px] font-semibold text-[#00629B]/80">Volume Air Dituangkan:</span>
                        <span class="text-sm font-bold" id="modal-volume-info">5.000 Liter (1 Tangki)</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-white text-[#00629B] border border-[#BAE3F5]">
                        <i class="fa-solid fa-faucet-drip mr-1"></i> Tiba di Lokasi
                    </span>
                </div>

                <!-- Input File Foto Bukti Lapangan -->
                <div>
                    <label class="block font-bold text-[#344054] mb-1.5">
                        Foto Bukti Penuangan Air / Serah Terima <span class="text-rose-500">* (Wajib)</span>
                    </label>
                    <div class="border-2 border-dashed border-[#D0D5DD] hover:border-[#00629B] rounded-xl p-4 text-center bg-[#F8FAFC] cursor-pointer transition" onclick="document.getElementById('input-foto-bukti').click()">
                        <input type="file" id="input-foto-bukti" accept="image/*" class="hidden" onchange="previewFoto(event)">
                        <div id="box-preview-placeholder">
                            <i class="fa-solid fa-cloud-arrow-up text-2xl text-[#667085] mb-1 block"></i>
                            <span class="font-bold text-[#00629B]">Pilih foto dari kamera / galeri</span>
                            <span class="block text-[11px] text-[#667085] mt-0.5">Format JPG atau PNG (Maks 5MB)</span>
                        </div>
                        <div id="box-preview-success" class="hidden text-emerald-600 font-bold flex items-center justify-center gap-2">
                            <i class="fa-solid fa-circle-check text-lg"></i>
                            <span id="preview-filename">foto_penyaluran_tandon.jpg</span>
                        </div>
                    </div>
                    <p class="text-[11px] text-[#667085] mt-1">Pastikan foto memperlihatkan penuangan air ke tandon atau warga penerima.</p>
                </div>

                <!-- Catatan Lapangan / Kendala -->
                <div>
                    <label class="block font-bold text-[#344054] mb-1">
                        Catatan Serah Terima / Kondisi Penyaluran
                    </label>
                    <textarea 
                        id="catatan-lapangan"
                        rows="3" 
                        placeholder="Contoh: Air 5.000 liter telah dituangkan penuh ke tandon sentral RW 03, diterima langsung oleh Kadus Rahmat Hidayat. Kondisi jalan lancar." 
                        class="w-full p-2.5 bg-white border border-[#D0D5DD] rounded-xl text-xs text-[#101828] focus:border-[#00629B] focus:ring-2 focus:ring-[#00629B]/20 outline-none"
                    ></textarea>
                </div>

                <!-- Tombol Aksi Modal -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#EAECF0]">
                    <button type="button" onclick="closeModalBukti()" class="px-4 py-2 border border-[#D0D5DD] text-[#344054] hover:bg-[#F2F4F7] rounded-xl text-xs font-semibold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                        <i class="fa-solid fa-check"></i> Simpan & Selesaikan Penyaluran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script JavaScript untuk Dropdown Profil & Modal -->
    <script>
        function toggleUserDropdown() {
            const menu = document.getElementById('user-dropdown-menu');
            if (menu) {
                menu.classList.toggle('hidden');
            }
        }

        function closeUserDropdown() {
            const menu = document.getElementById('user-dropdown-menu');
            if (menu) {
                menu.classList.add('hidden');
            }
        }

        // Tutup dropdown jika klik di luar
        document.addEventListener('click', function(e) {
            const container = document.getElementById('user-dropdown-container');
            const menu = document.getElementById('user-dropdown-menu');
            if (container && menu && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        function openModalBukti(nomorTiket, namaDesa, volume) {
            document.getElementById('modal-tiket-info').textContent = 'Tiket: ' + nomorTiket + ' \u2022 ' + namaDesa;
            document.getElementById('modal-volume-info').textContent = volume + ' (1 Tangki)';
            document.getElementById('modal-bukti').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModalBukti() {
            document.getElementById('modal-bukti').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function previewFoto(event) {
            const file = event.target.files[0];
            if (file) {
                document.getElementById('box-preview-placeholder').classList.add('hidden');
                document.getElementById('box-preview-success').classList.remove('hidden');
                document.getElementById('preview-filename').textContent = file.name;
            }
        }

        function handleSimpanBukti(event) {
            event.preventDefault();
            alert('Bukti penyaluran air berhasil diunggah! Status tugas penyaluran telah diperbarui menjadi SELESAI.');
            closeModalBukti();
        }

        // Tutup modal jika tombol Escape ditekan
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModalBukti();
                closeUserDropdown();
            }
        });
    </script>
</body>
</html>

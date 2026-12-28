<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LinggaAir - BPBD Kabupaten Purbalingga')</title>

    @include('layouts.partials.head-assets')

    <style>
        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0px 1000px #ffffff inset;
            -webkit-text-fill-color: #101828;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] text-[#101828] antialiased">
    <header class="w-full border-b border-[#EAECF0] bg-white py-3.5 px-6 sm:px-10 flex items-center justify-between shrink-0">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 min-h-[40px] text-sm font-semibold text-[#475467] hover:text-[#00629B] transition px-2.5 rounded-lg hover:bg-[#F2F4F7]">
            <svg class="w-4 h-4 text-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
        <a href="{{ url('/') }}" aria-label="LinggaAir">
            <img src="{{ asset('images/logo-lingga-oneline.png') }}" alt="LinggaAir" class="h-7 w-auto object-contain">
        </a>
    </header>

    <main class="flex-1 flex flex-col justify-center items-center px-4 py-10">
        <div class="w-full max-w-[440px] mx-auto">
            <div class="bg-white rounded-xl border border-[#E4E7EC] shadow-xs p-6 sm:p-8 space-y-6">
                @yield('content')
            </div>
        </div>
    </main>

    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const iconSvg = document.getElementById(iconId);
            if (!input || !iconSvg) return;

            if (input.type === 'password') {
                input.type = 'text';
                iconSvg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            } else {
                input.type = 'password';
                iconSvg.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                    <line x1="2" y1="2" x2="22" y2="22" stroke-linecap="round" stroke-linejoin="round"/>
                `;
            }
        }
    </script>
    @stack('scripts')
</body>
</html>

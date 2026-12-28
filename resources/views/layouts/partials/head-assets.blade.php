{{-- Single Source of Truth: Google Fonts Poppins, Font Awesome 6, dan Vite / Tailwind IDDS --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'ui-sans-serif', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'sans-serif'],
                    },
                    colors: {
                        idds: {
                            blue: {
                                DEFAULT: '#00629B',
                                hover: '#004F7D',
                                active: '#003B5C',
                                tint: '#EBF5FB',
                                stroke: '#BAE3F5',
                            },
                        },
                        brand: {
                            50: '#EBF5FB',
                            100: '#BAE3F5',
                            200: '#BAE3F5',
                            600: '#004F7D',
                            700: '#00629B',
                            800: '#003B5C',
                            900: '#101828',
                        },
                    },
                },
            },
        };
    </script>
@endif

<style>
    :root {
        --font-sans: 'Poppins', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        --idds-blue: #00629B;
        --idds-blue-hover: #004F7D;
        --idds-blue-active: #003B5C;
        --idds-blue-tint: #EBF5FB;
        --idds-blue-stroke: #BAE3F5;
        --idds-canvas: #F8FAFC;
        --idds-surface: #FFFFFF;
        --idds-text: #101828;
        --idds-text-body: #344054;
        --idds-text-secondary: #475467;
        --idds-text-muted: #667085;
        --idds-border-shell: #EAECF0;
        --idds-border-card: #E4E7EC;
        --idds-border-input: #D0D5DD;
    }

    html, body {
        font-family: var(--font-sans);
        background-color: var(--idds-canvas);
        color: var(--idds-text);
    }

    button, a[href], select, summary, label[for], input[type="checkbox"], input[type="radio"] {
        cursor: pointer;
    }

    button:disabled, input:disabled, select:disabled, textarea:disabled {
        cursor: not-allowed;
    }

    select:not([multiple]),
    select[class]:not([multiple]) {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23667085' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1rem 1rem;
        padding-right: 2.25rem;
        text-overflow: ellipsis;
    }

    :focus-visible {
        outline: 2px solid var(--idds-blue);
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>

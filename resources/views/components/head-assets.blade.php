<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

<style>
    .material-symbols-rounded {
        font-family: 'Material Symbols Rounded';
        font-weight: normal;
        font-style: normal;
        font-size: 24px;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        display: inline-block;
        white-space: nowrap;
        word-wrap: normal;
        direction: ltr;
        -webkit-font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
        font-feature-settings: 'liga';
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
</style>

@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            deep: '#0A192F',
                            DEFAULT: '#0A192F',
                            secondary: '#0F2A56',
                            card: '#112240',
                            border: '#1E3A8A',
                        },
                        brand: {
                            blue: '#1769AA',
                            electric: '#3B82F6',
                            cyan: '#38BDF8',
                        },
                        slate: {
                            light: '#F1F5F9',
                            dark: '#111827',
                            muted: '#64748B',
                        },
                    },
                },
            },
        };
    </script>
    <style>
        body {
            background-color: #F1F5F9;
            color: #111827;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .mt-transition {
            transition: all 180ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        .mt-card-hover {
            transition: transform 200ms ease, box-shadow 200ms ease, border-color 200ms ease;
        }
        .mt-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px -8px rgba(10, 25, 47, 0.08), 0 4px 12px -2px rgba(23, 105, 170, 0.06);
            border-color: #3B82F6;
        }
        @media (prefers-reduced-motion: reduce) {
            .mt-transition,
            .mt-card-hover {
                transition: none !important;
                transform: none !important;
            }
        }
    </style>
@endif

<script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    });
</script>

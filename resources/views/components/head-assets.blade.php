<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,800&display=swap" rel="stylesheet">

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
                            dark: '#0A1020',
                            DEFAULT: '#0A1020',
                            secondary: '#111C32',
                            card: '#17243A',
                            border: '#1E2D4A',
                        },
                        brand: {
                            blue: '#1769AA',
                            electric: '#3B82F6',
                            cyan: '#38BDF8',
                        },
                        surface: {
                            dark: '#0A1020',
                            card: '#17243A',
                            light: '#F1F5F9',
                        },
                    },
                },
            },
        };
    </script>
    <style>
        body {
            background-color: #0A1020;
            color: #F8FAFC;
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
            transform: translateY(-3px);
            box-shadow: 0 12px 30px -10px rgba(10, 16, 32, 0.5), 0 0 20px -5px rgba(59, 130, 246, 0.15);
            border-color: #3B82F6;
        }
        .esports-glow {
            box-shadow: 0 0 25px -5px rgba(56, 189, 248, 0.25);
        }
        .esports-border-glow:hover {
            border-color: #38BDF8;
            box-shadow: 0 0 15px -3px rgba(56, 189, 248, 0.3);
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

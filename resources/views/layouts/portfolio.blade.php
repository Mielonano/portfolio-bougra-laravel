<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mohammed Bougra — E-commerce & Affiliate Developer based in Essaouira, Maroc">
    <title>@yield('title', 'Mohammed Bougra') | Portfolio</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:  { DEFAULT: '#6d28d9', light: '#7c3aed', dark: '#5b21b6' },
                        accent:   '#f59e0b',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Alpine.js for mobile menu --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-text {
            background: linear-gradient(135deg, #6d28d9, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        }
        .skill-bar { transition: width 1.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px; left: 0;
            width: 0; height: 2px;
            background: #f59e0b;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after,
        .nav-link.active::after { width: 100%; }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-950 text-gray-100 antialiased">

{{-- ════════════════ NAVIGATION ════════════════ --}}
<nav class="fixed top-0 left-0 right-0 z-50 bg-gray-950/90 backdrop-blur-sm border-b border-gray-800"
     x-data="{ open: false }">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo / Name --}}
            <a href="{{ route('home') }}" class="text-xl font-bold">
                <span class="gradient-text">MB</span>
                <span class="text-gray-300 ml-2 hidden sm:inline">Mohammed Bougra</span>
            </a>

            {{-- Desktop nav --}}
            <div class="hidden md:flex items-center gap-6">
                @foreach([
                    ['route' => 'home',           'label' => 'Home'],
                    ['route' => 'about',          'label' => 'About'],
                    ['route' => 'projects',       'label' => 'Projects'],
                    ['route' => 'skills',         'label' => 'Skills'],
                    ['route' => 'certifications', 'label' => 'Certifications'],
                    ['route' => 'contact',        'label' => 'Contact'],
                ] as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-link text-sm font-medium text-gray-300 hover:text-white transition-colors
                          {{ request()->routeIs($item['route']) ? 'active text-white' : '' }}">
                    {{ $item['label'] }}
                </a>
                @endforeach

                @auth
                <a href="{{ route('dashboard') }}"
                   class="ml-4 px-4 py-1.5 bg-violet-700 hover:bg-violet-600 text-white text-sm rounded-full
                          font-medium transition-colors">
                    Dashboard
                </a>
                @else
                <a href="{{ route('login') }}"
                   class="ml-4 px-4 py-1.5 border border-gray-600 hover:border-violet-500 text-gray-300
                          hover:text-white text-sm rounded-full font-medium transition-colors">
                    Admin
                </a>
                @endauth
            </div>

            {{-- Mobile menu button --}}
            <button @click="open = !open" class="md:hidden text-gray-300 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div x-show="open" x-transition class="md:hidden py-4 border-t border-gray-800">
            @foreach([
                ['route' => 'home',           'label' => 'Home'],
                ['route' => 'about',          'label' => 'About'],
                ['route' => 'projects',       'label' => 'Projects'],
                ['route' => 'skills',         'label' => 'Skills'],
                ['route' => 'certifications', 'label' => 'Certifications'],
                ['route' => 'contact',        'label' => 'Contact'],
            ] as $item)
            <a href="{{ route($item['route']) }}"
               class="block py-2 text-gray-300 hover:text-white font-medium">
                {{ $item['label'] }}
            </a>
            @endforeach

            @auth
            <a href="{{ route('dashboard') }}" class="block mt-2 py-2 text-violet-400 font-medium">
                Dashboard
            </a>
            @endauth
        </div>
    </div>
</nav>

{{-- ════════════════ MAIN CONTENT ════════════════ --}}
<main class="pt-16">
    @yield('content')
</main>

{{-- ════════════════ FOOTER ════════════════ --}}
<footer class="bg-gray-900 border-t border-gray-800 py-10 mt-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <p class="text-2xl font-bold mb-1">
            <span class="gradient-text">Mohammed Bougra</span>
        </p>
        <p class="text-gray-400 text-sm mb-4">E-commerce & Affiliate Developer · Essaouira, Maroc</p>

        <div class="flex justify-center gap-6 mb-6">
            <a href="mailto:webessaouira6@gmail.com" class="text-gray-400 hover:text-amber-400 transition-colors text-sm">
                webessaouira6@gmail.com
            </a>
            <span class="text-gray-600">·</span>
            <a href="tel:0625720356" class="text-gray-400 hover:text-amber-400 transition-colors text-sm">
                0625720356
            </a>
        </div>

        {{-- Nav links in footer --}}
        <div class="flex justify-center gap-5 text-xs text-gray-500 mb-6">
            <a href="{{ route('about') }}" class="hover:text-gray-300">About</a>
            <a href="{{ route('projects') }}" class="hover:text-gray-300">Projects</a>
            <a href="{{ route('skills') }}" class="hover:text-gray-300">Skills</a>
            <a href="{{ route('certifications') }}" class="hover:text-gray-300">Certifications</a>
            <a href="{{ route('contact') }}" class="hover:text-gray-300">Contact</a>
        </div>

        <p class="text-gray-600 text-xs">
            &copy; {{ date('Y') }} Mohammed Bougra. Built with Laravel 11 + Tailwind CSS.
        </p>
    </div>
</footer>

@stack('scripts')
</body>
</html>

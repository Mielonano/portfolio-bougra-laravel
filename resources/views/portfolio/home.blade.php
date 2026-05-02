@extends('layouts.portfolio')

@section('title', 'Home')

@section('content')

{{-- ════════════════ HERO SECTION ════════════════ --}}
<section class="hero-gradient min-h-screen flex items-center relative overflow-hidden">

    {{-- Background dots --}}
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-10 w-72 h-72 bg-violet-500 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-amber-500 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-24 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Text side --}}
            <div>
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 bg-violet-900/50 border border-violet-700/50
                            text-violet-300 text-sm font-medium px-4 py-1.5 rounded-full mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Available for freelance work
                </div>

                <h1 class="text-5xl sm:text-6xl font-extrabold leading-tight mb-4">
                    <span class="text-white">Hi, I'm</span><br>
                    <span class="gradient-text">Mohammed Bougra</span>
                </h1>

                <h2 class="text-xl sm:text-2xl text-gray-300 font-light mb-6">
                    E-commerce & Affiliate Developer
                </h2>

                <p class="text-gray-400 text-lg leading-relaxed mb-8 max-w-lg">
                    Motivated developer specializing in <strong class="text-amber-400">e-commerce platforms</strong>
                    and <strong class="text-amber-400">affiliate marketing</strong>.
                    I build high-converting online stores and landing pages that drive real results.
                </p>

                {{-- Location & contact --}}
                <div class="flex flex-wrap gap-4 mb-10 text-sm text-gray-400">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-violet-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                        Essaouira, Maroc
                    </span>
                    <a href="mailto:webessaouira6@gmail.com"
                       class="flex items-center gap-1.5 hover:text-amber-400 transition-colors">
                        <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        webessaouira6@gmail.com
                    </a>
                </div>

                {{-- CTAs --}}
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('projects') }}"
                       class="px-7 py-3 bg-violet-700 hover:bg-violet-600 text-white font-semibold rounded-xl
                              shadow-lg shadow-violet-900/50 transition-all hover:shadow-violet-800/60
                              hover:-translate-y-0.5 transform">
                        View Projects
                    </a>
                    <a href="{{ route('contact') }}"
                       class="px-7 py-3 border border-gray-600 hover:border-amber-500 text-gray-300
                              hover:text-white font-semibold rounded-xl transition-all hover:-translate-y-0.5 transform">
                        Contact Me
                    </a>
                </div>
            </div>

            {{-- Visual side --}}
            <div class="flex justify-center lg:justify-end">
                <div class="relative">
                    {{-- Avatar placeholder --}}
                    <div class="w-72 h-72 rounded-2xl bg-gradient-to-br from-violet-800 to-violet-950
                                border border-violet-700/50 shadow-2xl shadow-violet-900/50
                                flex items-center justify-center">
                        <span class="text-8xl font-black gradient-text">MB</span>
                    </div>
                    {{-- Floating badges --}}
                    <div class="absolute -top-4 -right-4 bg-amber-500 text-gray-900 text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                        WordPress Expert
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-violet-700 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                        WooCommerce
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-gray-500 animate-bounce">
        <span class="text-xs">Scroll</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </div>
</section>

{{-- ════════════════ QUICK STATS ════════════════ --}}
<section class="bg-gray-900 border-y border-gray-800 py-12">
    <div class="max-w-6xl mx-auto px-4 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        @foreach([
            ['number' => '4+',  'label' => 'E-commerce Projects'],
            ['number' => '14',  'label' => 'Skills & Tools'],
            ['number' => '6',   'label' => 'Certifications'],
            ['number' => '2+',  'label' => 'Years Experience'],
        ] as $stat)
        <div>
            <p class="text-4xl font-black gradient-text mb-1">{{ $stat['number'] }}</p>
            <p class="text-gray-400 text-sm">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- ════════════════ SKILLS PREVIEW ════════════════ --}}
@if($topSkills->count())
<section class="py-20 bg-gray-950">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-3">Top Skills</h2>
            <p class="text-gray-400">Technologies & tools I work with daily</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($topSkills as $skill)
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-4">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-medium text-gray-200">{{ ucwords($skill->name) }}</span>
                    <span class="text-xs text-gray-400 bg-gray-800 px-2 py-0.5 rounded-full">
                        {{ $skill->level_label }}
                    </span>
                </div>
                <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full rounded-full {{ $skill->level_color }} skill-bar"
                         style="width: {{ $skill->level_percent }}%"></div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('skills') }}"
               class="inline-flex items-center gap-2 text-violet-400 hover:text-violet-300 font-medium transition-colors">
                View All Skills
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ════════════════ SERVICES / WHAT I DO ════════════════ --}}
<section class="py-20 bg-gray-900">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-3">What I Do</h2>
            <p class="text-gray-400">Services I offer to help your business grow online</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                [
                    'icon' => '🛒',
                    'title' => 'E-commerce Development',
                    'desc' => 'Build complete online stores with WordPress WooCommerce — product management, payments, shipping, and more.'
                ],
                [
                    'icon' => '📈',
                    'title' => 'Affiliate Marketing',
                    'desc' => 'Create high-converting affiliate landing pages and marketing funnels that drive commissions.'
                ],
                [
                    'icon' => '🎯',
                    'title' => 'Digital Advertising',
                    'desc' => 'Manage Facebook Ads and Google Ads campaigns to maximize ROI and reach your target audience.'
                ],
            ] as $service)
            <div class="bg-gray-950 border border-gray-800 rounded-2xl p-6 hover:border-violet-700/50 transition-colors">
                <div class="text-4xl mb-4">{{ $service['icon'] }}</div>
                <h3 class="text-lg font-semibold text-white mb-2">{{ $service['title'] }}</h3>
                <p class="text-gray-400 text-sm leading-relaxed">{{ $service['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════ CTA ════════════════ --}}
<section class="py-20 bg-gradient-to-r from-violet-900 to-violet-800">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to start a project?</h2>
        <p class="text-violet-200 mb-8">Let's build something great together. I'm available for freelance projects.</p>
        <a href="{{ route('contact') }}"
           class="inline-block px-8 py-4 bg-amber-500 hover:bg-amber-400 text-gray-900 font-bold rounded-xl
                  shadow-lg shadow-amber-900/30 transition-all hover:-translate-y-0.5 transform">
            Get In Touch
        </a>
    </div>
</section>

@endsection

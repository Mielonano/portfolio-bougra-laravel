@extends('layouts.portfolio')

@section('title', 'About Me')

@section('content')

{{-- Page header --}}
<div class="bg-gray-900 border-b border-gray-800 py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white mb-3">About Me</h1>
        <p class="text-gray-400 max-w-xl mx-auto">
            Learn about my background, education, and professional experience.
        </p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

        {{-- ── Left column: Profile card ──────────────────────── --}}
        <div class="lg:col-span-1">
            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 sticky top-24">
                {{-- Avatar --}}
                <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-violet-800 to-violet-950
                            flex items-center justify-center mb-4 mx-auto">
                    <span class="text-3xl font-black text-white">MB</span>
                </div>

                <h2 class="text-xl font-bold text-white text-center mb-1">Mohammed Bougra</h2>
                <p class="text-violet-400 text-sm text-center mb-4">E-commerce & Affiliate Developer</p>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-3 text-gray-300">
                        <svg class="w-4 h-4 text-violet-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                        Essaouira, Maroc
                    </div>
                    <a href="mailto:webessaouira6@gmail.com"
                       class="flex items-center gap-3 text-gray-300 hover:text-amber-400 transition-colors">
                        <svg class="w-4 h-4 text-violet-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        webessaouira6@gmail.com
                    </a>
                    <a href="tel:0625720356"
                       class="flex items-center gap-3 text-gray-300 hover:text-amber-400 transition-colors">
                        <svg class="w-4 h-4 text-violet-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        0625720356
                    </a>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-700">
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-3">Languages</p>
                    @foreach([
                        ['lang' => 'Arabic',  'level' => 'Native',       'pct' => 100],
                        ['lang' => 'French',  'level' => 'Good',         'pct' => 70],
                        ['lang' => 'English', 'level' => 'Intermediate', 'pct' => 55],
                    ] as $lang)
                    <div class="mb-3">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-300 font-medium">{{ $lang['lang'] }}</span>
                            <span class="text-gray-500 text-xs">{{ $lang['level'] }}</span>
                        </div>
                        <div class="h-1.5 bg-gray-800 rounded-full">
                            <div class="h-full bg-violet-600 rounded-full" style="width:{{ $lang['pct'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── Right column: Content ──────────────────────────── --}}
        <div class="lg:col-span-2 space-y-10">

            {{-- Profile summary --}}
            <div>
                <h2 class="text-2xl font-bold text-white mb-4">Profile Summary</h2>
                <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6">
                    <p class="text-gray-300 leading-relaxed text-lg">
                        I am a motivated <strong class="text-amber-400">e-commerce affiliate developer</strong>
                        with a strong interest in web technologies and digital marketing.
                        Based in <strong class="text-violet-400">Essaouira, Maroc</strong>, I specialize in
                        building online stores, affiliate marketing systems, and running targeted ad campaigns
                        that help businesses grow in the digital space.
                    </p>
                </div>
            </div>

            {{-- Education --}}
            <div>
                <h2 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                    </svg>
                    Education
                </h2>

                <div class="space-y-4">
                    @foreach([
                        [
                            'degree'  => 'Baccalauréat',
                            'school'  => 'Essaouira, Maroc',
                            'desc'    => 'General secondary education degree.',
                            'badge'   => 'Completed',
                            'color'   => 'bg-emerald-900/50 text-emerald-400 border-emerald-800',
                        ],
                        [
                            'degree'  => 'Diplôme de Technicien en Maintenance Hôtelière',
                            'school'  => 'Institut Spécialisé, Maroc',
                            'desc'    => 'Technical diploma in hotel maintenance and hospitality systems, developing hands-on technical skills.',
                            'badge'   => 'Diploma',
                            'color'   => 'bg-violet-900/50 text-violet-400 border-violet-800',
                        ],
                    ] as $edu)
                    <div class="bg-gray-900 border border-gray-800 rounded-xl p-5 flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-violet-900/50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-start gap-2 mb-1">
                                <h3 class="font-semibold text-white">{{ $edu['degree'] }}</h3>
                                <span class="text-xs px-2 py-0.5 rounded-full border {{ $edu['color'] }}">{{ $edu['badge'] }}</span>
                            </div>
                            <p class="text-violet-400 text-sm mb-2">{{ $edu['school'] }}</p>
                            <p class="text-gray-400 text-sm">{{ $edu['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Experience --}}
            <div>
                <h2 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Experience
                </h2>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-900/30 flex items-center justify-center flex-shrink-0">
                            <span class="text-xl">💼</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3 mb-1">
                                <h3 class="font-semibold text-white text-lg">Freelance E-commerce & Affiliate Developer</h3>
                                <span class="text-xs bg-amber-900/40 text-amber-400 border border-amber-800 px-2 py-0.5 rounded-full">
                                    Freelance · Remote
                                </span>
                            </div>
                            <p class="text-amber-400 text-sm mb-4">Self-employed · 2021 – Present</p>

                            <ul class="space-y-2">
                                @foreach([
                                    'Managing and optimizing WordPress WooCommerce e-commerce platforms',
                                    'Building affiliate marketing funnels and high-converting landing pages',
                                    'Running Facebook Ads and Google Ads campaigns for online stores',
                                    'Sales optimization through A/B testing and analytics-driven decisions',
                                    'Product research and selection for digital and physical goods',
                                    'SEO optimization for improved organic search rankings',
                                ] as $item)
                                <li class="flex items-start gap-2 text-gray-300 text-sm">
                                    <svg class="w-4 h-4 text-amber-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $item }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

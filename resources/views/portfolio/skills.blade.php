@extends('layouts.portfolio')

@section('title', 'Skills')

@section('content')

<div class="bg-gray-900 border-b border-gray-800 py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white mb-3">Skills & Expertise</h1>
        <p class="text-gray-400 max-w-xl mx-auto">
            Technologies, tools, and platforms I use to build effective digital solutions.
        </p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-16">

    @if($skills->isEmpty())
    <div class="text-center py-20 text-gray-500">
        <div class="text-5xl mb-4">🛠️</div>
        <p>No skills added yet.</p>
    </div>
    @else

    {{-- Legend --}}
    <div class="flex flex-wrap justify-center gap-4 mb-12">
        @foreach([
            ['level' => 1, 'label' => 'Beginner',     'color' => 'bg-slate-400'],
            ['level' => 2, 'label' => 'Elementary',   'color' => 'bg-blue-400'],
            ['level' => 3, 'label' => 'Intermediate', 'color' => 'bg-yellow-400'],
            ['level' => 4, 'label' => 'Advanced',     'color' => 'bg-emerald-500'],
            ['level' => 5, 'label' => 'Expert',       'color' => 'bg-violet-600'],
        ] as $lvl)
        <div class="flex items-center gap-2 text-sm text-gray-400">
            <div class="w-3 h-3 rounded-full {{ $lvl['color'] }}"></div>
            {{ $lvl['label'] }}
        </div>
        @endforeach
    </div>

    {{-- Skills grid with progress bars --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        @foreach($skills as $skill)
        <div class="bg-gray-900 border border-gray-800 rounded-xl p-5 hover:border-gray-700 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-white text-lg">{{ ucwords($skill->name) }}</h3>
                <div class="flex items-center gap-2">
                    {{-- Star rating --}}
                    <div class="flex gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-3.5 h-3.5 {{ $i <= $skill->level ? 'text-amber-400' : 'text-gray-700' }}"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                 {{ $skill->level >= 4 ? 'bg-emerald-900/50 text-emerald-400' :
                                   ($skill->level == 3 ? 'bg-yellow-900/50 text-yellow-400' :
                                    'bg-gray-800 text-gray-400') }}">
                        {{ $skill->level_label }}
                    </span>
                </div>
            </div>

            {{-- Progress bar --}}
            <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                <div class="h-full rounded-full {{ $skill->level_color }} skill-bar"
                     style="width: 0%"
                     data-width="{{ $skill->level_percent }}">
                </div>
            </div>

            <div class="mt-1 text-right text-xs text-gray-600">{{ $skill->level_percent }}%</div>
        </div>
        @endforeach
    </div>

    {{-- Group by category display --}}
    <div class="mt-16">
        <h2 class="text-2xl font-bold text-white mb-8 text-center">Skill Categories</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach([
                ['icon' => '🌐', 'label' => 'Web Dev',     'items' => ['WordPress', 'WooCommerce', 'HTML/CSS', 'Elementor']],
                ['icon' => '📢', 'label' => 'Marketing',   'items' => ['Digital Marketing', 'Affiliate Marketing', 'SEO', 'Facebook Ads']],
                ['icon' => '📊', 'label' => 'Analytics',   'items' => ['Google Analytics', 'Google Ads', 'A/B Testing']],
                ['icon' => '🎨', 'label' => 'Tools',       'items' => ['Canva', 'Shopify', 'PHP Basics']],
            ] as $cat)
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-4 text-center">
                <div class="text-3xl mb-2">{{ $cat['icon'] }}</div>
                <p class="font-semibold text-gray-200 text-sm mb-3">{{ $cat['label'] }}</p>
                <div class="flex flex-col gap-1">
                    @foreach($cat['items'] as $item)
                    <span class="text-xs text-gray-400">{{ $item }}</span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @endif
</div>

@endsection

@push('scripts')
<script>
    // Animate progress bars on page load
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            document.querySelectorAll('.skill-bar').forEach(function (bar) {
                bar.style.transition = 'width 1.2s cubic-bezier(0.4, 0, 0.2, 1)';
                bar.style.width = bar.dataset.width + '%';
            });
        }, 200);
    });
</script>
@endpush

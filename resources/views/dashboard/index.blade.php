@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-title', 'Overview')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
    $statCards = [
        ['label' => 'Total Skills',       'value' => $stats['total_skills'],         'icon' => '📊', 'color' => 'bg-violet-50 border-violet-200'],
        ['label' => 'Expert Level Skills','value' => $stats['expert_skills'],         'icon' => '⭐', 'color' => 'bg-amber-50 border-amber-200'],
        ['label' => 'Certifications',     'value' => $stats['total_certifications'],  'icon' => '🎓', 'color' => 'bg-emerald-50 border-emerald-200'],
        ['label' => 'Avg. Skill Level',   'value' => $stats['avg_skill_level'] . '/5','icon' => '📈', 'color' => 'bg-blue-50 border-blue-200'],
    ];
    @endphp

    @foreach($statCards as $card)
    <div class="bg-white border {{ $card['color'] }} rounded-2xl p-5">
        <div class="text-2xl mb-2">{{ $card['icon'] }}</div>
        <p class="text-3xl font-bold text-gray-800 mb-0.5">{{ $card['value'] }}</p>
        <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Recent Skills --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Recent Skills</h2>
            <a href="{{ route('dashboard.skills.index') }}"
               class="text-sm text-violet-600 hover:text-violet-500 font-medium">
                View All →
            </a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentSkills as $skill)
            <div class="flex items-center gap-3 px-6 py-3">
                <div class="flex-1">
                    <p class="font-medium text-gray-700 text-sm">{{ ucwords($skill->name) }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-24 h-2 bg-gray-100 rounded-full">
                        <div class="h-full {{ $skill->level_color }} rounded-full"
                             style="width:{{ $skill->level_percent }}%"></div>
                    </div>
                    <span class="text-xs text-gray-400 w-20">{{ $skill->level_label }}</span>
                </div>
                <div class="flex gap-1">
                    <a href="{{ route('dashboard.skills.edit', $skill) }}"
                       class="text-gray-400 hover:text-violet-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-400 text-sm">
                No skills yet.
                <a href="{{ route('dashboard.skills.create') }}" class="text-violet-600 ml-1">Add one →</a>
            </div>
            @endforelse
        </div>
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100">
            <a href="{{ route('dashboard.skills.create') }}"
               class="text-sm text-violet-600 hover:text-violet-500 font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add New Skill
            </a>
        </div>
    </div>

    {{-- Recent Certifications --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Recent Certifications</h2>
            <a href="{{ route('dashboard.certifications.index') }}"
               class="text-sm text-violet-600 hover:text-violet-500 font-medium">
                View All →
            </a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentCertifications as $cert)
            <div class="px-6 py-3 flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-violet-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-700 text-sm truncate">{{ $cert->title }}</p>
                    <p class="text-xs text-gray-400">{{ $cert->organization }} · {{ $cert->year }}</p>
                </div>
                <a href="{{ route('dashboard.certifications.edit', $cert) }}"
                   class="text-gray-400 hover:text-violet-600 transition-colors flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-400 text-sm">
                No certifications yet.
                <a href="{{ route('dashboard.certifications.create') }}" class="text-violet-600 ml-1">Add one →</a>
            </div>
            @endforelse
        </div>
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100">
            <a href="{{ route('dashboard.certifications.create') }}"
               class="text-sm text-violet-600 hover:text-violet-500 font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add New Certification
            </a>
        </div>
    </div>

</div>

{{-- Quick links --}}
<div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3">
    @foreach([
        ['href' => route('skills'),           'label' => 'View Skills Page',   'icon' => '📊'],
        ['href' => route('certifications'),   'label' => 'View Certs Page',    'icon' => '🎓'],
        ['href' => route('home'),             'label' => 'View Portfolio',      'icon' => '🌐'],
        ['href' => route('dashboard.skills.create'), 'label' => 'Add Skill',   'icon' => '➕'],
    ] as $link)
    <a href="{{ $link['href'] }}"
       class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-violet-300
              hover:bg-violet-50 transition-all text-sm font-medium text-gray-600 hover:text-violet-700">
        <span class="text-2xl block mb-1">{{ $link['icon'] }}</span>
        {{ $link['label'] }}
    </a>
    @endforeach
</div>

@endsection

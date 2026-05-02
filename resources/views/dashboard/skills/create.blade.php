@extends('layouts.dashboard')

@section('title', 'Add Skill')
@section('page-title', 'Add New Skill')

@section('content')

<div class="max-w-lg">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('dashboard.skills.index') }}"
           class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Add New Skill</h2>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <form method="POST" action="{{ route('skills.store') }}">
            @csrf

            {{-- Skill name --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Skill Name <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       class="w-full border {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }}
                              rounded-xl px-4 py-2.5 text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent"
                       placeholder="e.g. WordPress, React.js, Digital Marketing"
                       autofocus>
                @error('name')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ $message }}
                </p>
                @enderror
                <p class="text-xs text-gray-400 mt-1">Names are case-insensitive — "WordPress" = "wordpress"</p>
            </div>

            {{-- Level selector --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Proficiency Level <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-5 gap-2" id="levelSelector">
                    @foreach([
                        1 => ['label' => 'Beginner',     'color' => 'border-slate-300 hover:border-slate-400',    'active' => 'bg-slate-500 border-slate-500 text-white'],
                        2 => ['label' => 'Elementary',   'color' => 'border-blue-300 hover:border-blue-400',      'active' => 'bg-blue-500 border-blue-500 text-white'],
                        3 => ['label' => 'Intermediate', 'color' => 'border-yellow-300 hover:border-yellow-400',  'active' => 'bg-yellow-500 border-yellow-500 text-white'],
                        4 => ['label' => 'Advanced',     'color' => 'border-emerald-300 hover:border-emerald-400','active' => 'bg-emerald-600 border-emerald-600 text-white'],
                        5 => ['label' => 'Expert',       'color' => 'border-violet-300 hover:border-violet-400',  'active' => 'bg-violet-700 border-violet-700 text-white'],
                    ] as $val => $lvl)
                    <label class="cursor-pointer text-center">
                        <input type="radio" name="level" value="{{ $val }}"
                               {{ old('level', 3) == $val ? 'checked' : '' }}
                               class="sr-only level-radio">
                        <div class="border-2 rounded-xl py-3 px-2 text-sm font-medium transition-all
                                    {{ old('level', 3) == $val ? $lvl['active'] : 'border-gray-200 text-gray-500 ' . $lvl['color'] }}
                                    level-box" data-val="{{ $val }}" data-active="{{ $lvl['active'] }}" data-inactive="{{ $lvl['color'] }}">
                            <div class="text-lg font-black mb-0.5">{{ $val }}</div>
                            <div class="text-xs leading-tight">{{ $lvl['label'] }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('level')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 bg-violet-700 hover:bg-violet-600 text-white
                               font-semibold text-sm rounded-xl transition-colors">
                    Add Skill
                </button>
                <a href="{{ route('dashboard.skills.index') }}"
                   class="px-4 py-2.5 border border-gray-300 text-gray-600 text-sm
                          font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Interactive level selector
    document.querySelectorAll('.level-radio').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.level-box').forEach(function(box) {
                const inactive = box.dataset.inactive.split(' ');
                box.classList.remove('text-white');
                inactive.forEach(cls => { if(cls) box.classList.add(cls); });
                // Remove active classes
                ['bg-slate-500','border-slate-500','bg-blue-500','border-blue-500',
                 'bg-yellow-500','border-yellow-500','bg-emerald-600','border-emerald-600',
                 'bg-violet-700','border-violet-700','text-white'].forEach(c => box.classList.remove(c));
                box.classList.add('border-gray-200', 'text-gray-500');
            });
            const selected = this.closest('label').querySelector('.level-box');
            const activeClasses = selected.dataset.active.split(' ');
            selected.classList.remove('border-gray-200', 'text-gray-500');
            activeClasses.forEach(cls => { if(cls) selected.classList.add(cls); });
        });
    });
</script>
@endpush

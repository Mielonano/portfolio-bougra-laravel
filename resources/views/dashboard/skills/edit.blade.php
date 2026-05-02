@extends('layouts.dashboard')

@section('title', 'Edit Skill')
@section('page-title', 'Edit Skill')

@section('content')

<div class="max-w-lg">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('dashboard.skills.index') }}"
           class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800">
            Edit: <span class="text-violet-700">{{ ucwords($skill->name) }}</span>
        </h2>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <form method="POST" action="{{ route('skills.update', $skill) }}">
            @csrf @method('PUT')

            {{-- Skill name --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Skill Name <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $skill->name) }}"
                       class="w-full border {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }}
                              rounded-xl px-4 py-2.5 text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-violet-500">
                @error('name')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Level --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Proficiency Level <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-5 gap-2">
                    @foreach([
                        1 => ['label' => 'Beginner',     'active' => 'bg-slate-500 border-slate-500 text-white'],
                        2 => ['label' => 'Elementary',   'active' => 'bg-blue-500 border-blue-500 text-white'],
                        3 => ['label' => 'Intermediate', 'active' => 'bg-yellow-500 border-yellow-500 text-white'],
                        4 => ['label' => 'Advanced',     'active' => 'bg-emerald-600 border-emerald-600 text-white'],
                        5 => ['label' => 'Expert',       'active' => 'bg-violet-700 border-violet-700 text-white'],
                    ] as $val => $lvl)
                    @php $currentLevel = old('level', $skill->level); @endphp
                    <label class="cursor-pointer text-center">
                        <input type="radio" name="level" value="{{ $val }}"
                               {{ $currentLevel == $val ? 'checked' : '' }}
                               class="sr-only">
                        <div class="border-2 rounded-xl py-3 px-2 text-sm font-medium transition-all
                                    {{ $currentLevel == $val ? $lvl['active'] : 'border-gray-200 text-gray-500 hover:border-gray-400' }}">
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

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 bg-violet-700 hover:bg-violet-600 text-white
                               font-semibold text-sm rounded-xl transition-colors">
                    Save Changes
                </button>
                <a href="{{ route('dashboard.skills.index') }}"
                   class="px-4 py-2.5 border border-gray-300 text-gray-600 text-sm
                          font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    {{-- Danger zone --}}
    <div class="mt-5 bg-red-50 border border-red-200 rounded-2xl p-5">
        <h3 class="text-sm font-semibold text-red-700 mb-2">Danger Zone</h3>
        <p class="text-xs text-red-600 mb-3">Permanently remove this skill from your portfolio.</p>
        <form method="POST" action="{{ route('skills.destroy', $skill) }}"
              onsubmit="return confirm('Permanently delete skill: {{ ucwords($skill->name) }}?')">
            @csrf @method('DELETE')
            <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-medium rounded-xl transition-colors">
                Delete This Skill
            </button>
        </form>
    </div>
</div>

@endsection

@extends('layouts.dashboard')

@section('title', 'Manage Skills')
@section('page-title', 'Skills Management')

@section('content')

{{-- Header --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">All Skills</h2>
        <p class="text-sm text-gray-500 mt-0.5">{{ $skills->total() }} skill(s) total</p>
    </div>
    <a href="{{ route('dashboard.skills.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-violet-700 hover:bg-violet-600
              text-white text-sm font-medium rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Skill
    </a>
</div>

{{-- Search & Filter --}}
<div class="bg-white border border-gray-200 rounded-2xl p-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-grow min-w-48">
            <label class="block text-xs font-medium text-gray-500 mb-1">Search by name</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm
                          focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent"
                   placeholder="e.g. WordPress">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Filter by level</label>
            <select name="level"
                    class="border border-gray-300 rounded-xl px-3 py-2 text-sm
                           focus:outline-none focus:ring-2 focus:ring-violet-500">
                <option value="">All Levels</option>
                @foreach([1 => 'Beginner', 2 => 'Elementary', 3 => 'Intermediate', 4 => 'Advanced', 5 => 'Expert'] as $val => $lbl)
                <option value="{{ $val }}" {{ request('level') == $val ? 'selected' : '' }}>
                    {{ $lbl }}
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit"
                class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white text-sm font-medium rounded-xl transition-colors">
            Search
        </button>
        @if(request()->hasAny(['search', 'level']))
        <a href="{{ route('dashboard.skills.index') }}"
           class="px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50">
            Reset
        </a>
        @endif
    </form>
</div>

{{-- Skills Table --}}
@if($skills->isEmpty())
<div class="bg-white border border-gray-200 rounded-2xl p-12 text-center">
    <div class="text-5xl mb-3">🛠️</div>
    <h3 class="text-lg font-semibold text-gray-700 mb-1">No skills found</h3>
    <p class="text-gray-400 text-sm mb-4">
        @if(request()->hasAny(['search', 'level']))
            Try adjusting your search filters.
        @else
            Add your first skill to get started.
        @endif
    </p>
    <a href="{{ route('dashboard.skills.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-violet-700 text-white text-sm font-medium rounded-xl">
        Add Your First Skill
    </a>
</div>
@else
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Skill</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600">Level</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 hidden md:table-cell">Progress</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 hidden sm:table-cell">Added</th>
                <th class="text-right px-5 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($skills as $skill)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3.5 font-medium text-gray-800">
                    {{ ucwords($skill->name) }}
                </td>
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-1.5">
                        {{-- Stars --}}
                        <div class="flex gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                            <svg class="w-3 h-3 {{ $i <= $skill->level ? 'text-amber-400' : 'text-gray-200' }}"
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            @endfor
                        </div>
                        <span class="text-xs text-gray-500">{{ $skill->level_label }}</span>
                    </div>
                </td>
                <td class="px-5 py-3.5 hidden md:table-cell">
                    <div class="flex items-center gap-2">
                        <div class="w-28 h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $skill->level_color }} rounded-full"
                                 style="width:{{ $skill->level_percent }}%"></div>
                        </div>
                        <span class="text-xs text-gray-400">{{ $skill->level_percent }}%</span>
                    </div>
                </td>
                <td class="px-5 py-3.5 text-gray-400 hidden sm:table-cell">
                    {{ $skill->created_at->format('M d, Y') }}
                </td>
                <td class="px-5 py-3.5">
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('dashboard.skills.edit', $skill) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium
                                  border border-gray-200 hover:border-violet-400 hover:text-violet-600
                                  rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </a>
                        <form method="POST" action="{{ route('skills.destroy', $skill) }}"
                              onsubmit="return confirm('Delete skill: {{ ucwords($skill->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium
                                           border border-gray-200 hover:border-red-400 hover:text-red-600
                                           rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($skills->hasPages())
<div class="mt-4 flex justify-center">
    {{ $skills->links() }}
</div>
@endif

@endif

@endsection

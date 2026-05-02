@extends('layouts.dashboard')

@section('title', 'Manage Certifications')
@section('page-title', 'Certifications Management')

@section('content')

{{-- Header --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">All Certifications</h2>
        <p class="text-sm text-gray-500 mt-0.5">{{ $certifications->total() }} certification(s) total</p>
    </div>
    <a href="{{ route('dashboard.certifications.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-violet-700 hover:bg-violet-600
              text-white text-sm font-medium rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Certification
    </a>
</div>

{{-- Search --}}
<div class="bg-white border border-gray-200 rounded-2xl p-4 mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-grow min-w-48">
            <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm
                          focus:outline-none focus:ring-2 focus:ring-violet-500"
                   placeholder="Search by title or organization...">
        </div>
        <button type="submit"
                class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white text-sm font-medium rounded-xl transition-colors">
            Search
        </button>
        @if(request('search'))
        <a href="{{ route('dashboard.certifications.index') }}"
           class="px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50">
            Reset
        </a>
        @endif
    </form>
</div>

{{-- Certifications grid --}}
@if($certifications->isEmpty())
<div class="bg-white border border-gray-200 rounded-2xl p-12 text-center">
    <div class="text-5xl mb-3">🎓</div>
    <h3 class="text-lg font-semibold text-gray-700 mb-1">No certifications found</h3>
    <p class="text-gray-400 text-sm mb-4">
        @if(request('search'))
            No results match your search.
        @else
            Add your professional certifications to showcase your expertise.
        @endif
    </p>
    <a href="{{ route('dashboard.certifications.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-violet-700 text-white text-sm font-medium rounded-xl">
        Add First Certification
    </a>
</div>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($certifications as $cert)
    <div class="bg-white border border-gray-200 rounded-2xl p-5 hover:shadow-sm transition-shadow">

        {{-- Year badge --}}
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-violet-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded-lg">{{ $cert->year }}</span>
        </div>

        <h3 class="font-semibold text-gray-800 text-sm leading-snug mb-1">{{ $cert->title }}</h3>
        <p class="text-xs text-violet-600 font-medium mb-3">{{ $cert->organization }}</p>

        @if($cert->hasUrl())
        <a href="{{ $cert->credential_url }}" target="_blank"
           class="text-xs text-amber-600 hover:text-amber-500 flex items-center gap-1 mb-3 truncate">
            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            View Credential
        </a>
        @else
        <p class="text-xs text-gray-300 mb-3">No URL</p>
        @endif

        {{-- Actions --}}
        <div class="flex gap-2 pt-3 border-t border-gray-100">
            <a href="{{ route('dashboard.certifications.edit', $cert) }}"
               class="flex-1 text-center py-1.5 border border-gray-200 hover:border-violet-400
                      hover:text-violet-600 text-xs font-medium rounded-lg transition-colors">
                Edit
            </a>
            <form method="POST" action="{{ route('certifications.destroy', $cert) }}"
                  onsubmit="return confirm('Delete: {{ addslashes($cert->title) }}?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="px-3 py-1.5 border border-gray-200 hover:border-red-400 hover:text-red-600
                               text-xs font-medium rounded-lg transition-colors">
                    Delete
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>

@if($certifications->hasPages())
<div class="mt-5 flex justify-center">
    {{ $certifications->links() }}
</div>
@endif

@endif

@endsection

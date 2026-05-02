@extends('layouts.portfolio')

@section('title', 'Certifications')

@section('content')

<div class="bg-gray-900 border-b border-gray-800 py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white mb-3">Certifications</h1>
        <p class="text-gray-400 max-w-xl mx-auto">
            Professional certifications and courses I've completed in web development and digital marketing.
        </p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-16">

    @if($certifications->isEmpty())
    <div class="text-center py-20 text-gray-500">
        <div class="text-5xl mb-4">🎓</div>
        <p>No certifications added yet.</p>
    </div>
    @else

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($certifications as $cert)
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5 flex flex-col
                    hover:border-violet-700/50 transition-all hover:-translate-y-1 transform">

            {{-- Top: year + org --}}
            <div class="flex items-start justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-violet-900/50 flex items-center justify-content-center flex-shrink-0 flex items-center justify-center">
                    <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <span class="text-2xl font-black text-gray-700">{{ $cert->year }}</span>
            </div>

            {{-- Title --}}
            <h3 class="font-bold text-white text-base leading-snug mb-2 flex-grow">
                {{ $cert->title }}
            </h3>

            {{-- Organization --}}
            <div class="flex items-center gap-1.5 text-sm text-violet-400 mb-4">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                {{ $cert->organization }}
            </div>

            {{-- Credential link --}}
            @if($cert->hasUrl())
            <a href="{{ $cert->credential_url }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-2 text-sm font-medium text-amber-400
                      hover:text-amber-300 transition-colors mt-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                Verify Credential
            </a>
            @else
            <span class="text-xs text-gray-600 mt-auto">No credential URL</span>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Summary stat --}}
    <div class="mt-12 text-center">
        <div class="inline-flex items-center gap-3 bg-gray-900 border border-gray-800 rounded-2xl px-6 py-4">
            <span class="text-3xl font-black gradient-text">{{ $certifications->count() }}</span>
            <span class="text-gray-400">Professional Certifications</span>
        </div>
    </div>

    @endif

</div>

@endsection

@extends('layouts.dashboard')

@section('title', 'Add Certification')
@section('page-title', 'Add Certification')

@section('content')

<div class="max-w-lg">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('dashboard.certifications.index') }}"
           class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Add New Certification</h2>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <form method="POST" action="{{ route('certifications.store') }}">
            @csrf

            {{-- Title --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Certification Title <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       class="w-full border {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}
                              rounded-xl px-4 py-2.5 text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-violet-500"
                       placeholder="e.g. Google Analytics Certification"
                       autofocus>
                @error('title')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Organization --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Issuing Organization <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="organization"
                       value="{{ old('organization') }}"
                       class="w-full border {{ $errors->has('organization') ? 'border-red-400' : 'border-gray-300' }}
                              rounded-xl px-4 py-2.5 text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-violet-500"
                       placeholder="e.g. Google, Meta, Udemy, Coursera">
                @error('organization')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            {{-- Year --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Year Obtained <span class="text-red-500">*</span>
                </label>
                <input type="number"
                       name="year"
                       value="{{ old('year', date('Y')) }}"
                       min="1990"
                       max="{{ date('Y') }}"
                       class="w-full border {{ $errors->has('year') ? 'border-red-400' : 'border-gray-300' }}
                              rounded-xl px-4 py-2.5 text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-violet-500">
                @error('year')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-400 mt-1">Valid range: 1990 – {{ date('Y') }}</p>
            </div>

            {{-- Credential URL --}}
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Credential URL
                    <span class="font-normal text-gray-400 ml-1">(optional)</span>
                </label>
                <input type="url"
                       name="credential_url"
                       value="{{ old('credential_url') }}"
                       class="w-full border {{ $errors->has('credential_url') ? 'border-red-400' : 'border-gray-300' }}
                              rounded-xl px-4 py-2.5 text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-violet-500"
                       placeholder="https://example.com/certificate/123">
                @error('credential_url')
                <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-400 mt-1">
                    Link to verify this certificate online. Must start with https://
                </p>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 bg-violet-700 hover:bg-violet-600 text-white
                               font-semibold text-sm rounded-xl transition-colors">
                    Add Certification
                </button>
                <a href="{{ route('dashboard.certifications.index') }}"
                   class="px-4 py-2.5 border border-gray-300 text-gray-600 text-sm
                          font-medium rounded-xl hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

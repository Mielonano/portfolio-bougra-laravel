@extends('layouts.portfolio')

@section('title', 'Contact')

@section('content')

<div class="bg-gray-900 border-b border-gray-800 py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white mb-3">Get In Touch</h1>
        <p class="text-gray-400 max-w-xl mx-auto">
            Have a project idea or want to work together? I'd love to hear from you!
        </p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">

        {{-- ── Contact info ────────────────────────────────────── --}}
        <div class="lg:col-span-2 space-y-5">
            <h2 class="text-xl font-bold text-white mb-6">Contact Information</h2>

            <a href="mailto:webessaouira6@gmail.com"
               class="flex items-start gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4
                      hover:border-violet-700/50 transition-colors group">
                <div class="w-10 h-10 rounded-xl bg-violet-900/50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-0.5">Email</p>
                    <p class="text-gray-200 group-hover:text-amber-400 transition-colors font-medium">
                        webessaouira6@gmail.com
                    </p>
                </div>
            </a>

            <a href="tel:0625720356"
               class="flex items-start gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4
                      hover:border-violet-700/50 transition-colors group">
                <div class="w-10 h-10 rounded-xl bg-amber-900/30 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-0.5">Phone</p>
                    <p class="text-gray-200 group-hover:text-amber-400 transition-colors font-medium">
                        0625720356
                    </p>
                </div>
            </a>

            <div class="flex items-start gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-0.5">Location</p>
                    <p class="text-gray-200 font-medium">Essaouira, Maroc</p>
                    <p class="text-gray-500 text-sm">Available for remote work worldwide</p>
                </div>
            </div>

            {{-- Availability --}}
            <div class="bg-emerald-900/20 border border-emerald-800/50 rounded-xl p-4 flex items-center gap-3">
                <span class="w-3 h-3 bg-green-400 rounded-full animate-pulse flex-shrink-0"></span>
                <div>
                    <p class="text-emerald-300 font-medium text-sm">Available for Work</p>
                    <p class="text-gray-400 text-xs">Open to freelance & contract projects</p>
                </div>
            </div>
        </div>

        {{-- ── Contact form ─────────────────────────────────────── --}}
        <div class="lg:col-span-3">
            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 sm:p-8">
                <h2 class="text-xl font-bold text-white mb-6">Send a Message</h2>

                <form action="mailto:webessaouira6@gmail.com" method="GET">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1.5">Your Name</label>
                            <input type="text"
                                   class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-2.5
                                          text-gray-100 placeholder-gray-600 focus:outline-none
                                          focus:ring-2 focus:ring-violet-600 focus:border-transparent"
                                   placeholder="John Doe">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1.5">Email Address</label>
                            <input type="email"
                                   class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-2.5
                                          text-gray-100 placeholder-gray-600 focus:outline-none
                                          focus:ring-2 focus:ring-violet-600 focus:border-transparent"
                                   placeholder="you@example.com">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-400 mb-1.5">Subject</label>
                        <input type="text"
                               class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-2.5
                                      text-gray-100 placeholder-gray-600 focus:outline-none
                                      focus:ring-2 focus:ring-violet-600"
                               placeholder="Project inquiry">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-400 mb-1.5">Message</label>
                        <textarea rows="5"
                                  class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-2.5
                                         text-gray-100 placeholder-gray-600 focus:outline-none
                                         focus:ring-2 focus:ring-violet-600 resize-none"
                                  placeholder="Tell me about your project..."></textarea>
                    </div>

                    <a href="mailto:webessaouira6@gmail.com"
                       class="block w-full text-center py-3 bg-violet-700 hover:bg-violet-600 text-white
                              font-semibold rounded-xl transition-all hover:-translate-y-0.5 transform">
                        Send Message via Email
                    </a>
                    <p class="text-xs text-gray-600 text-center mt-3">
                        This will open your email client pre-addressed to me.
                    </p>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection

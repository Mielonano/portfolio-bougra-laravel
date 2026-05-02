@extends('layouts.portfolio')

@section('title', 'Projects')

@section('content')

<div class="bg-gray-900 border-b border-gray-800 py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl font-bold text-white mb-3">Projects</h1>
        <p class="text-gray-400 max-w-xl mx-auto">
            A selection of e-commerce and digital marketing projects I've built and managed.
        </p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-16">

    {{-- Project cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @php
        $projects = [
            [
                'emoji'       => '🛒',
                'title'       => 'WordPress WooCommerce Online Store',
                'type'        => 'E-commerce',
                'color'       => 'from-violet-900 to-violet-950',
                'border'      => 'border-violet-700/40',
                'badge_color' => 'bg-violet-900/50 text-violet-400 border-violet-700',
                'desc'        => 'Full-featured e-commerce website built on WordPress with WooCommerce. Includes product catalog, shopping cart, secure payment integration (Stripe / PayPal), order management, and responsive mobile design.',
                'tags'        => ['WordPress', 'WooCommerce', 'PHP', 'HTML/CSS', 'Elementor'],
                'features'    => [
                    'Product catalog with categories and filters',
                    'Secure payment gateway integration',
                    'Inventory management system',
                    'Customer account portal',
                    'Mobile-optimized responsive design',
                ],
            ],
            [
                'emoji'       => '🎯',
                'title'       => 'Affiliate Marketing Landing Page',
                'type'        => 'Affiliate Marketing',
                'color'       => 'from-amber-900 to-amber-950',
                'border'      => 'border-amber-700/40',
                'badge_color' => 'bg-amber-900/50 text-amber-400 border-amber-700',
                'desc'        => 'High-converting landing page designed specifically for affiliate product promotion. Optimized for lead capture, A/B tested CTA elements, and integrated with email marketing tools.',
                'tags'        => ['HTML/CSS', 'WordPress', 'SEO', 'Google Analytics'],
                'features'    => [
                    'Conversion-optimized layout and copy',
                    'A/B tested call-to-action elements',
                    'Email list integration',
                    'Analytics tracking setup',
                    'Fast page load speed optimization',
                ],
            ],
            [
                'emoji'       => '📦',
                'title'       => 'Digital & Physical Products Store',
                'type'        => 'E-commerce',
                'color'       => 'from-emerald-900 to-emerald-950',
                'border'      => 'border-emerald-700/40',
                'badge_color' => 'bg-emerald-900/50 text-emerald-400 border-emerald-700',
                'desc'        => 'Multi-product online store handling both digital downloads (eBooks, courses) and physical goods. Includes automated delivery for digital products and shipping management for physical items.',
                'tags'        => ['WooCommerce', 'WordPress', 'Elementor', 'Digital Products'],
                'features'    => [
                    'Digital download delivery automation',
                    'Physical shipping with tracking',
                    'Coupon and discount system',
                    'Product review system',
                    'Upsell and cross-sell integration',
                ],
            ],
            [
                'emoji'       => '📢',
                'title'       => 'Facebook & Google Ads Campaigns',
                'type'        => 'Digital Advertising',
                'color'       => 'from-blue-900 to-blue-950',
                'border'      => 'border-blue-700/40',
                'badge_color' => 'bg-blue-900/50 text-blue-400 border-blue-700',
                'desc'        => 'Planned and managed paid advertising campaigns on Facebook and Google Ads platforms for e-commerce clients, focusing on ROI optimization and audience targeting.',
                'tags'        => ['Facebook Ads', 'Google Ads', 'Analytics', 'SEO'],
                'features'    => [
                    'Audience research and targeting setup',
                    'Ad creative design and copywriting',
                    'Budget optimization and bid strategies',
                    'Conversion tracking with Pixel / GA',
                    'Weekly performance reporting',
                ],
            ],
        ];
        @endphp

        @foreach($projects as $project)
        <div class="bg-gray-900 border {{ $project['border'] }} rounded-2xl overflow-hidden
                    hover:border-opacity-80 transition-all hover:-translate-y-1 transform group">
            {{-- Card header --}}
            <div class="bg-gradient-to-r {{ $project['color'] }} p-6">
                <div class="flex items-start justify-between">
                    <div class="text-4xl mb-3">{{ $project['emoji'] }}</div>
                    <span class="text-xs px-2.5 py-1 rounded-full border {{ $project['badge_color'] }} font-medium">
                        {{ $project['type'] }}
                    </span>
                </div>
                <h3 class="text-xl font-bold text-white group-hover:text-amber-300 transition-colors">
                    {{ $project['title'] }}
                </h3>
            </div>

            {{-- Card body --}}
            <div class="p-6">
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    {{ $project['desc'] }}
                </p>

                {{-- Features list --}}
                <ul class="space-y-1.5 mb-5">
                    @foreach($project['features'] as $feature)
                    <li class="flex items-center gap-2 text-sm text-gray-300">
                        <svg class="w-3.5 h-3.5 text-violet-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>

                {{-- Tech tags --}}
                <div class="flex flex-wrap gap-2">
                    @foreach($project['tags'] as $tag)
                    <span class="text-xs bg-gray-800 text-gray-300 border border-gray-700 px-2.5 py-1 rounded-full">
                        {{ $tag }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach

    </div>

    {{-- CTA --}}
    <div class="text-center mt-16 bg-gray-900 border border-gray-800 rounded-2xl p-10">
        <h3 class="text-2xl font-bold text-white mb-3">Have a project in mind?</h3>
        <p class="text-gray-400 mb-6">I'm available for new freelance opportunities. Let's discuss your idea!</p>
        <a href="{{ route('contact') }}"
           class="inline-block px-8 py-3 bg-violet-700 hover:bg-violet-600 text-white font-semibold rounded-xl
                  transition-all hover:-translate-y-0.5 transform">
            Start a Conversation
        </a>
    </div>

</div>
@endsection

@extends('layouts.home')

@section('title', 'Office of Institutional Effectiveness')

@section('content')
    <!-- Hero Section -->
    <div class="flex flex-col items-center justify-center pt-10 md:pt-14 px-4 relative z-10 w-full" style="min-height: 78vh;">
        
        <!-- Welcome Glass Card -->
        <div class="w-full max-w-3xl relative overflow-hidden mb-10" style="background: linear-gradient(135deg, rgba(70, 8, 16, 0.5) 0%, rgba(112, 18, 29, 0.5) 50%, rgba(80, 10, 20, 0.5) 100%); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.18); border-radius: 1.25rem; box-shadow: 0 20px 60px rgba(0,0,0,0.45), 0 0 0 1px rgba(197,160,89,0.15) inset;">

            <!-- Gold top accent line -->
            <div class="absolute top-0 left-0 right-0" style="height: 3px; background: linear-gradient(90deg, transparent 0%, #c5a059 20%, #f0d080 50%, #c5a059 80%, transparent 100%);"></div>

            <!-- Subtle inner glow -->
            <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(ellipse 80% 60% at 30% 0%, rgba(197,160,89,0.1) 0%, transparent 70%);"></div>

            <!-- Main content -->
            <div class="relative z-10 flex flex-col items-center text-center px-10 pb-8" style="padding-top: 1.75rem;">

                <!-- Badge -->
                <div class="inline-flex items-center gap-2 mb-6 px-6 py-2 rounded-full text-xs font-bold uppercase tracking-[0.18em]" style="background: rgba(197,160,89,0.18); color: #f0d080; border: 1px solid rgba(197,160,89,0.4); letter-spacing: 0.18em; white-space: nowrap; margin-top: 0.75rem;">
                    <span style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#f0d080; opacity:0.8; flex-shrink:0;"></span>
                    HAU — Office of Institutional Effectiveness
                    <span style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#f0d080; opacity:0.8; flex-shrink:0;"></span>
                </div>

                <!-- Title -->
                <h1 class="font-bold text-white text-3xl md:text-4xl mb-4" style="font-family: 'Playfair Display', serif; line-height: 1.2; letter-spacing: -0.01em; text-shadow: 0 2px 12px rgba(0,0,0,0.5); white-space: nowrap;">
                    Office of Institutional Effectiveness
                </h1>

                <!-- Gold divider -->
                <div class="mb-5" style="width: 64px; height: 3px; background: linear-gradient(90deg, transparent, #d4af37, transparent); border-radius: 99px;"></div>

                <!-- Subtitle -->
                <p class="text-sm md:text-base leading-relaxed mb-8 max-w-lg" style="color: rgba(240, 208, 128, 0.9); font-weight: 500;">
                    Access the central hub for institutional data, planning and review, and quality assurance.
                </p>

                <!-- Divider rule -->
                <div class="w-full mb-6" style="height: 1px; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);"></div>

                <!-- Stats row -->
                <div class="flex items-center justify-center gap-3">
                    <i class="fas fa-eye text-lg" style="color: rgba(240,208,128,0.7);"></i>
                    <span class="text-3xl font-bold text-white" style="font-family: 'Playfair Display', serif; text-shadow: 0 2px 8px rgba(0,0,0,0.4);">{{ $count }}</span>
                    <span class="text-xs font-bold uppercase tracking-widest" style="color: rgba(255,255,255,0.55); padding-top: 2px;">
                        @if ($period === "daily")
                            Visitor{{ $count !== 1 ? 's' : '' }} Today
                        @else
                            {{ ucfirst($period) }} Visitors
                        @endif
                    </span>
                </div>

            </div>

            <!-- Gold bottom accent line -->
            <div class="absolute bottom-0 left-0 right-0" style="height: 2px; background: linear-gradient(90deg, transparent 0%, rgba(197,160,89,0.5) 50%, transparent 100%);"></div>

        </div>
        <!-- Scroll Hint -->
        <div id="scroll-hint" class="flex flex-col items-center gap-1.5 pointer-events-none" style="position: fixed; bottom: 1.75rem; left: 50%; transform: translateX(-50%); z-index: 9999; transition: opacity 0.5s ease; background: rgba(112, 18, 29, 0.88); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 0.6rem 1.25rem; border-radius: 9999px; box-shadow: 0 8px 32px rgba(112, 18, 29, 0.25);">
            <span class="text-xs font-bold uppercase tracking-[0.2em]" style="color: #ffffff; letter-spacing: 0.2em;">Scroll to explore</span>
            <div class="flex flex-col items-center gap-0.5" style="animation: scrollBounce 1.6s ease-in-out infinite;">
                <i class="fas fa-chevron-down text-base" style="color: #ffffff;"></i>
                <i class="fas fa-chevron-down text-xs opacity-50" style="color: #ffffff;"></i>
            </div>
        </div>
    </div>

    <style>
        @keyframes scrollBounce {
            0%, 100% { transform: translateY(0); opacity: 1; }
            50%       { transform: translateY(6px); opacity: 0.6; }
        }
    </style>

    <script>
        (function () {
            const hint = document.getElementById('scroll-hint');
            if (!hint) return;
            let hidden = false;
            window.addEventListener('scroll', function () {
                if (!hidden && window.scrollY > 40) {
                    hint.style.opacity = '0';
                    hidden = true;
                } else if (hidden && window.scrollY <= 40) {
                    hint.style.opacity = '1';
                    hidden = false;
                }
            }, { passive: true });
        })();
    </script>
    
    <!-- Quick Access Section -->
    <div class="w-full relative z-10" style="background: linear-gradient(180deg, rgba(255,255,255,0.95) 0%, #ffffff 10%);">
        <div class="max-w-6xl mx-auto px-6 sm:px-8 lg:px-10" style="padding-top: 4.2rem; padding-bottom: 4.8rem;">

            <!-- Section Label -->
            <div class="flex items-center gap-4" style="margin-bottom: 2rem;">
                <div class="h-px flex-1" style="background: linear-gradient(90deg, transparent, #e8dfc7);"></div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] px-4 py-1.5 rounded-full" style="background: rgba(197,160,89,0.1); color: #8a6a1e; border: 1px solid rgba(197,160,89,0.3);">Quick Access</span>
                <div class="h-px flex-1" style="background: linear-gradient(90deg, #e8dfc7, transparent);"></div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                @php
                $quickCards = [
                    ['icon' => 'fas fa-folder-open', 'title' => 'SharePoint Resources', 'route' => route('sharepoint.public'), 'desc' => 'Browse department and office SharePoint sites'],
                    ['icon' => 'fas fa-sitemap', 'title' => 'Organizational Chart', 'route' => route('orgchart'), 'desc' => 'View the current OIE organizational structure'],
                    ['icon' => 'fas fa-book-open', 'title' => 'Information Hub', 'route' => route('information-hub.public'), 'desc' => 'Access institutional knowledge and resources'],
                    ['icon' => 'far fa-window-maximize', 'title' => 'Full Dashboard', 'route' => route('login'), 'desc' => 'Login to access the full management system'],
                ];
                @endphp

                @foreach($quickCards as $card)
                <a href="{{ $card['route'] }}" class="quick-card group flex flex-col rounded-2xl overflow-hidden border border-[#ede8d8] bg-white shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1" style="border-radius: 1rem;">
                    <!-- Card Icon Area -->
                    <div class="p-6 pb-4">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4" style="background: linear-gradient(135deg, rgba(197,160,89,0.15) 0%, rgba(212,175,55,0.1) 100%); border: 1px solid rgba(197,160,89,0.25); border-radius: 0.75rem;">
                            <i class="{{ $card['icon'] }} text-xl" style="color: #c5a059;"></i>
                        </div>
                        <h4 class="text-base font-bold text-gray-800 mb-1 leading-snug">{{ $card['title'] }}</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">{{ $card['desc'] }}</p>
                    </div>
                    <!-- Card Footer -->
                    <div class="mt-auto px-6 py-3 flex items-center justify-between text-xs font-semibold" style="background: linear-gradient(90deg, rgba(197,160,89,0.08), rgba(212,175,55,0.12)); border-top: 1px solid rgba(197,160,89,0.2); color: #8a6a1e;">
                        <span>Open</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>
                @endforeach

            </div>
        </div>
    </div>
@endsection

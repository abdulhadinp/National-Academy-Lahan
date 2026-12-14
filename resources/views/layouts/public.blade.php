@extends('layouts.app')

@section('shell')
@php
    $info = config('school.info');
    $navItems = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'about', 'label' => 'About'],
        ['route' => 'academics', 'label' => 'Academics'],
        ['route' => 'wall-of-fame', 'label' => 'Wall of Fame'],
        ['route' => 'facilities', 'label' => 'Facilities'],
        ['route' => 'notices', 'label' => 'Notices'],
        ['route' => 'calendar', 'label' => 'Calendar'],
        ['route' => 'contact', 'label' => 'Contact'],
    ];
@endphp

<div class="flex min-h-screen flex-col bg-[#FAFAF8] text-[#0F172A]">
    {{-- Header / Navbar --}}
    <header class="no-print sticky top-0 z-40 w-full">
        {{-- Desktop Institutional Utility Bar --}}
        <div class="hidden bg-[#0F294A] text-slate-200 lg:block">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-2 text-xs">
                <div class="flex items-center gap-5 shrink-0">
                    <a href="tel:{{ $info['phone_primary'] }}" class="flex items-center gap-1.5 text-slate-200 transition-colors hover:text-white whitespace-nowrap">
                        <svg class="h-3.5 w-3.5 text-[#F59E0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span class="tabular-nums">{{ $info['phone_primary'] }}</span>
                    </a>
                    <span class="text-white/25" aria-hidden="true">|</span>
                    <span class="flex items-center gap-1.5 text-slate-300 whitespace-nowrap">
                        <svg class="h-3.5 w-3.5 text-[#F59E0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $info['short_location'] }}
                    </span>
                </div>

                @if(!empty($navbarTickerNotice))
                    <a href="{{ route('notices') }}" class="group flex min-w-0 items-center gap-2 text-left text-xs text-amber-200/95 transition-colors hover:text-white">
                        <svg class="h-3.5 w-3.5 shrink-0 text-[#F59E0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                        <span class="truncate max-w-xl">{{ $navbarTickerNotice->title }}</span>
                        <svg class="h-3 w-3 shrink-0 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                @endif
            </div>
        </div>

        {{-- Main Glassmorphic Navigation Bar --}}
        <div class="border-b border-slate-200/80 bg-white/92 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-4 py-3.5 sm:gap-6 sm:px-6">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2 text-left font-serif text-base font-bold tracking-tight text-[#0F294A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#D97706] rounded sm:gap-3 sm:text-xl sm:whitespace-nowrap sm:shrink-0">
                    <img src="{{ asset('images/school-logo.png') }}" alt="" class="h-10 w-10 shrink-0 rounded-full object-cover sm:h-12 sm:w-12" />
                    <span class="truncate">{{ $info['name'] }}</span>
                </a>

                <nav class="hidden items-center gap-5 lg:flex" aria-label="Main Navigation">
                    @foreach($navItems as $item)
                        @php $isActive = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}" class="relative py-1 text-sm font-medium transition-colors whitespace-nowrap shrink-0 {{ $isActive ? 'text-[#0F294A]' : 'text-[#475569] hover:text-[#0F294A]' }}">
                            {{ $item['label'] }}
                            @if($isActive)
                                <span class="absolute inset-x-0 -bottom-0.5 h-0.5 bg-[#D97706]"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('apply') }}" class="rounded-lg bg-[#D97706] px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#B45309] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0F294A] focus-visible:ring-offset-2 sm:px-4 sm:py-2.5 sm:text-sm whitespace-nowrap shrink-0">
                        Apply Online
                    </a>
                    <button type="button" onclick="document.getElementById('mobile-nav-drawer').classList.toggle('hidden')" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-[#0F294A] hover:bg-slate-50 lg:hidden" aria-label="Toggle navigation menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Drawer --}}
            <div id="mobile-nav-drawer" class="hidden border-t border-slate-200 bg-white px-4 pb-5 pt-3 lg:hidden">
                <div class="mb-3 flex flex-wrap items-center gap-x-4 gap-y-1 border-b border-slate-100 pb-3 text-xs text-[#475569]">
                    <span class="flex items-center gap-1.5 tabular-nums">{{ $info['phone_primary'] }}</span>
                    <span class="flex items-center gap-1.5">{{ $info['short_location'] }}</span>
                </div>
                <nav class="flex flex-col gap-1">
                    @foreach($navItems as $item)
                        @php $isActive = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}" class="rounded-lg px-3 py-2.5 text-left text-sm font-medium transition-colors {{ $isActive ? 'bg-[#0F294A]/5 text-[#0F294A] font-semibold' : 'text-[#475569] hover:bg-slate-50 hover:text-[#0F294A]' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="no-print border-t border-slate-200 bg-[#0F294A] text-slate-300">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:py-16">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/school-logo.png') }}" alt="" class="h-14 w-14 shrink-0 rounded-full object-cover" />
                        <h2 class="font-serif text-2xl font-semibold text-white">{{ $info['name'] }}</h2>
                    </div>
                    <p class="mt-2 text-xs tracking-wide text-amber-300/90">
                        Established {{ $info['established_bs'] }} ({{ $info['established_ad'] }}) · NEB Affiliated
                    </p>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-300">
                        Dedicated to disciplined scholarship, character building, and national academic excellence from Nursery through Class 12 (+2 Science, Management &amp; Humanities) in Siraha, Nepal.
                    </p>
                    <div class="mt-6 flex items-center gap-4 text-xs font-medium text-slate-300">
                        <a href="{{ route('contact') }}" class="transition-colors hover:text-white">Facebook</a>
                        <span class="text-white/25">·</span>
                        <a href="{{ route('notices') }}" class="transition-colors hover:text-white">Notice Board</a>
                        <span class="text-white/25">·</span>
                        <a href="{{ route('wall-of-fame') }}" class="transition-colors hover:text-white">Alumni Network</a>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="font-sans text-xs font-semibold tracking-wider text-amber-300 uppercase">Academics</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('academics', ['tab' => 'pre-primary']) }}" class="text-slate-300 transition-colors hover:text-white">Pre-Primary (N–UKG)</a></li>
                        <li><a href="{{ route('academics', ['tab' => 'school-level']) }}" class="text-slate-300 transition-colors hover:text-white">Basic Level (1–8)</a></li>
                        <li><a href="{{ route('academics', ['tab' => 'school-level']) }}" class="text-slate-300 transition-colors hover:text-white">Secondary (SEE)</a></li>
                        <li><a href="{{ route('academics', ['tab' => 'plus2-science']) }}" class="text-slate-300 transition-colors hover:text-white">+2 Science &amp; Mgmt</a></li>
                        <li><a href="{{ route('wall-of-fame') }}" class="text-slate-300 transition-colors hover:text-white">Wall of Fame</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="font-sans text-xs font-semibold tracking-wider text-amber-300 uppercase">Campus</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('about') }}" class="text-slate-300 transition-colors hover:text-white">About Our School</a></li>
                        <li><a href="{{ route('facilities') }}" class="text-slate-300 transition-colors hover:text-white">Campus Facilities</a></li>
                        <li><a href="{{ route('notices') }}" class="text-slate-300 transition-colors hover:text-white">Notices &amp; Gallery</a></li>
                        <li><a href="{{ route('calendar') }}" class="text-slate-300 transition-colors hover:text-white">Academic Calendar</a></li>
                        <li><a href="{{ route('apply') }}" class="text-slate-300 transition-colors hover:text-white">Apply Online</a></li>
                        <li><a href="{{ route('contact') }}" class="text-slate-300 transition-colors hover:text-white">Contact Office</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4">
                    <h3 class="font-sans text-xs font-semibold tracking-wider text-amber-300 uppercase">Campus Location</h3>
                    <div class="mt-4 space-y-2.5 text-sm text-slate-300">
                        <p class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#F59E0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $info['address'] }}</span>
                        </p>
                        <p class="flex items-center gap-2.5 tabular-nums">
                            <svg class="h-4 w-4 shrink-0 text-[#F59E0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <span>Cdm: {{ $info['cdm'] }} · Mobile: {{ $info['mobile_primary'] }}, {{ $info['mobile_secondary'] }}</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-[#F59E0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <a href="mailto:{{ $info['email'] }}" class="transition-colors hover:text-white">{{ $info['email'] }}</a>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-[#F59E0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            <a href="{{ $info['website'] }}" target="_blank" rel="noreferrer" class="transition-colors hover:text-white">nationalacademylahan.com.np</a>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-[#F59E0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>{{ $info['office_hours'] }}</span>
                        </p>
                    </div>

                    <a href="{{ route('contact') }}" class="group mt-5 block w-full overflow-hidden rounded-lg border border-white/15 bg-[#133259] p-4 text-left transition-colors hover:border-amber-400/50">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold text-white">National Academy · Lahan-5, Siraha</p>
                                <p class="mt-0.5 text-[11px] text-slate-300 tabular-nums">{{ $info['short_location'] }}</p>
                            </div>
                            <svg class="h-4 w-4 text-[#F59E0B] transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7M7 7h10v10"/></svg>
                        </div>
                        <div class="mt-3 grid grid-cols-3 gap-1.5 opacity-80">
                            <div class="h-1.5 rounded-full bg-amber-400/60"></div>
                            <div class="h-1.5 rounded-full bg-white/25"></div>
                            <div class="h-1.5 rounded-full bg-white/15"></div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-6 text-xs text-slate-400 sm:flex-row sm:items-center">
                <p>© {{ date('Y') }} {{ $info['name'] }}. All rights reserved.</p>
                <p>Siraha District · Madhesh Province, Nepal</p>
            </div>
        </div>
    </footer>
</div>
@endsection

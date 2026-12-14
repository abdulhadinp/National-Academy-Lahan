@extends('layouts.public')

@section('title', 'Campus Facilities | National Academy, Lahan')

@section('content')
@php $assets = config('school.assets'); @endphp
<div class="bg-[#FAFAF8]">
    {{-- Redesigned Navy Hero with Infrastructure Metrics --}}
    <section class="relative overflow-hidden bg-[#0F294A] py-14 text-white lg:py-20">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(217,119,6,0.16),_transparent_55%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-3xl">
                <p class="text-xs font-semibold tracking-widest text-amber-300 uppercase">Campus Infrastructure &amp; Student Support</p>
                <h1 class="mt-3 font-serif text-4xl font-semibold leading-tight text-white sm:text-5xl">
                    Purpose-built spaces for practical science, digital learning, and student safety
                </h1>
                <p class="mt-4 text-base leading-relaxed text-slate-200">
                    Every wing at our Lahan-5 campus is designed to support focused study: separate NEB +2 laboratories, a 14,500-volume reference library, sports grounds, and GPS-tracked school buses serving Siraha.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div class="rounded-xl border border-white/10 bg-white/5 p-4 sm:p-5">
                    <p class="font-serif text-2xl font-bold text-amber-300 tabular-nums sm:text-3xl">3 Wings</p>
                    <p class="mt-1 text-xs font-medium text-slate-200">Physics, Chemistry &amp; Biology Labs</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/5 p-4 sm:p-5">
                    <p class="font-serif text-2xl font-bold text-white tabular-nums sm:text-3xl">14,500+</p>
                    <p class="mt-1 text-xs font-medium text-slate-200">Library Volumes &amp; Guides</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/5 p-4 sm:p-5">
                    <p class="font-serif text-2xl font-bold text-white tabular-nums sm:text-3xl">45 Seats</p>
                    <p class="mt-1 text-xs font-medium text-slate-200">Networked Computer Center</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/5 p-4 sm:p-5">
                    <p class="font-serif text-2xl font-bold text-amber-300 tabular-nums sm:text-3xl">5 Routes</p>
                    <p class="mt-1 text-xs font-medium text-slate-200">GPS School Bus Network</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Alternating Featured Academic Wings --}}
    <section class="mx-auto max-w-7xl space-y-10 px-4 py-14 sm:px-6 lg:py-20">
        {{-- Wing 1: Science Labs --}}
        <article class="grid overflow-hidden rounded-2xl border border-slate-200 bg-white lg:grid-cols-12">
            <div class="lg:col-span-6">
                <x-media-frame :src="asset($assets['science_lab'])" alt="Physics, Chemistry and Biology Laboratories" class="h-full min-h-[260px] w-full" />
            </div>
            <div class="flex flex-col justify-center p-7 sm:p-10 lg:col-span-6">
                <span class="inline-flex w-fit rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-[#B45309]">NEB +2 Practical Wings</span>
                <h2 class="mt-3 font-serif text-2xl font-semibold text-[#0F294A] sm:text-3xl">Physics, Chemistry &amp; Biology Laboratories</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#475569] sm:text-base">
                    Senior students practice in three independent, sunlit laboratories rather than sharing a single cramped room. Weekly guided practicals build real experimental confidence for NEB board exams and medical/engineering entrance tests.
                </p>
                <ul class="mt-5 grid gap-2.5 text-sm text-[#0F172A] sm:grid-cols-2">
                    <li class="flex items-center gap-2"><span class="text-[#D97706] font-bold">✓</span> Binocular optical microscopes</li>
                    <li class="flex items-center gap-2"><span class="text-[#D97706] font-bold">✓</span> Quantitative titration stations</li>
                    <li class="flex items-center gap-2"><span class="text-[#D97706] font-bold">✓</span> Precision optics &amp; circuit benches</li>
                    <li class="flex items-center gap-2"><span class="text-[#D97706] font-bold">✓</span> Dedicated lab assistants &amp; safety</li>
                </ul>
            </div>
        </article>

        {{-- Wing 2: Library & Computer Lab --}}
        <article class="grid overflow-hidden rounded-2xl border border-slate-200 bg-white lg:grid-cols-12">
            <div class="order-2 flex flex-col justify-center p-7 sm:p-10 lg:order-1 lg:col-span-6">
                <span class="inline-flex w-fit rounded-full bg-[#0F294A]/5 px-3 py-1 text-xs font-semibold text-[#0F294A]">Knowledge &amp; Computing Hub</span>
                <h2 class="mt-3 font-serif text-2xl font-semibold text-[#0F294A] sm:text-3xl">Central Library &amp; Digital Computer Lab</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#475569] sm:text-base">
                    Our double-height quiet reading room houses over 14,500 textbooks, CEE &amp; IOE past-paper archives, and national periodicals, paired with a 45-workstation computing center for programming in C, Python, and web fundamentals.
                </p>
                <ul class="mt-5 grid gap-2.5 text-sm text-[#0F172A] sm:grid-cols-2">
                    <li class="flex items-center gap-2"><span class="text-[#D97706] font-bold">✓</span> Open 7:00 AM to 4:30 PM</li>
                    <li class="flex items-center gap-2"><span class="text-[#D97706] font-bold">✓</span> 45 networked workstations</li>
                    <li class="flex items-center gap-2"><span class="text-[#D97706] font-bold">✓</span> CEE / IOE / CA reference bank</li>
                    <li class="flex items-center gap-2"><span class="text-[#D97706] font-bold">✓</span> High-speed fiber intranet</li>
                </ul>
            </div>
            <div class="order-1 lg:order-2 lg:col-span-6">
                <x-media-frame :src="asset($assets['library_lab'])" alt="Central Library and Digital Computer Center" class="h-full min-h-[260px] w-full" />
            </div>
        </article>

        {{-- 6-Card Campus Environment & Safety Grid --}}
        <div class="pt-4">
            <div class="mb-6">
                <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Campus Environment</p>
                <h2 class="mt-1 font-serif text-3xl font-semibold text-[#0F294A]">Holistic Facilities for Everyday Learning</h2>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-white p-6 transition-colors hover:border-[#0F294A]/35">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0F294A]/5 text-[#0F294A]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-[#0F294A]">Sports Complex &amp; Grounds</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Regulation basketball and volleyball courts, cricket practice nets, badminton court, indoor table tennis hall, and Inter-House Sports Week.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 transition-colors hover:border-[#0F294A]/35">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0F294A]/5 text-[#0F294A]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-[#0F294A]">Interactive Smart Classrooms</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Cross-ventilated, sunlit classrooms equipped with interactive projectors, ergonomic wooden desks, ceiling fans, and solar power backup.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 transition-colors hover:border-[#0F294A]/35">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0F294A]/5 text-[#0F294A]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-[#0F294A]">100% CCTV &amp; Campus Security</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Gated campus entry with visitor verification, continuous CCTV monitoring across corridors and courtyards, and disciplined supervision.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 transition-colors hover:border-[#0F294A]/35">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0F294A]/5 text-[#0F294A]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-[#0F294A]">Infirmary &amp; Purified Water</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Dedicated first-aid infirmary staffed by a trained health attendant, plus multi-stage UV-purified chilled drinking water stations on every floor.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 transition-colors hover:border-[#0F294A]/35">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0F294A]/5 text-[#0F294A]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-[#0F294A]">Seminar Hall &amp; Co-Curriculars</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Audio-equipped seminar hall for debate competitions, science exhibitions, Olympiad workshops, and career counseling sessions.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-6 transition-colors hover:border-[#0F294A]/35">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0F294A]/5 text-[#0F294A]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-semibold text-[#0F294A]">Hygienic Student Cafeteria</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569]">Clean, supervised vegetarian cafeteria serving freshly prepared snacks and warm meals at student-friendly prices.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- School Bus Fleet Section --}}
    <section class="border-t border-slate-200 bg-[#F1F5F9]/75 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Safe Student Transportation</p>
                    <h2 class="mt-2 font-serif text-3xl font-semibold text-[#0F294A]">School Bus Fleet across Lahan &amp; Siraha</h2>
                    <p class="mt-2 max-w-2xl text-sm text-[#475569]">
                        Every bus is equipped with GPS tracking, speed governors, first-aid kits, and a dedicated care attendant for Pre-Primary and Basic routes.
                    </p>
                </div>
                <a href="{{ route('apply') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#0F294A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173A66] whitespace-nowrap shrink-0">
                    Request Bus in Admission Form
                </a>
            </div>

            <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-[#FAFAF8] text-xs font-semibold text-slate-500">
                                <th class="px-6 py-4">Route</th>
                                <th class="px-6 py-4">Corridor &amp; Major Stops</th>
                                <th class="px-6 py-4">Municipality Coverage</th>
                                <th class="px-6 py-4">Morning / Day Shift</th>
                                <th class="px-6 py-4 text-right">Stops</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($busRoutes as $route)
                                <tr class="hover:bg-[#FAFAF8]">
                                    <td class="px-6 py-4 font-mono text-xs font-semibold text-[#D97706] whitespace-nowrap">{{ $route->code }}</td>
                                    <td class="px-6 py-4 font-medium text-[#0F172A]">{{ $route->corridor }}</td>
                                    <td class="px-6 py-4 text-[#475569]">{{ $route->coverage }}</td>
                                    <td class="px-6 py-4 font-mono text-xs text-[#0F294A] tabular-nums whitespace-nowrap">{{ $route->pickup_time }}</td>
                                    <td class="px-6 py-4 text-right font-mono text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $route->stops }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

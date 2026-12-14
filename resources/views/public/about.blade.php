@extends('layouts.public')

@section('title', 'About Us | National Academy, Lahan')

@section('content')
@php
    $info = config('school.info');
    $assets = config('school.assets');
@endphp

<div class="bg-[#FAFAF8]">
    {{-- Redesigned Trust-Focused School & Academic Identity Hero --}}
    <section class="relative overflow-hidden bg-[#0F294A] py-14 text-white lg:py-20">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(217,119,6,0.18),_transparent_55%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full border border-amber-400/30 bg-white/5 px-3.5 py-1 text-xs font-semibold tracking-wider text-amber-300 uppercase">
                        <span>NEB Affiliated</span>
                        <span aria-hidden="true">·</span>
                        <span>Nursery to Class 12</span>
                        <span aria-hidden="true">·</span>
                        <span>Est. {{ $info['established_bs'] }}</span>
                    </div>

                    <h1 class="mt-5 font-serif text-4xl font-semibold leading-[1.12] text-white sm:text-5xl">
                        A trusted academic home for disciplined study and purposeful growth
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-200">
                        At National Academy, Lahan, every stage of schooling is structured around clarity of concepts, dedicated faculty mentorship, and practical laboratory learning. From foundational literacy and activity-based early learning to NEB +2 Science, Management, and Humanities, we prepare students for board distinction and competitive national careers.
                    </p>

                    <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="font-serif text-2xl font-bold text-amber-300 tabular-nums">18+ Yrs</p>
                            <p class="mt-1 text-xs text-slate-300">Academic Heritage</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="font-serif text-2xl font-bold text-white tabular-nums">68+</p>
                            <p class="mt-1 text-xs text-slate-300">Dedicated Faculty</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="font-serif text-2xl font-bold text-white tabular-nums">4 Stages</p>
                            <p class="mt-1 text-xs text-slate-300">Nursery to +2 Streams</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="font-serif text-2xl font-bold text-amber-300 tabular-nums">100%</p>
                            <p class="mt-1 text-xs text-slate-300">Merit Scholarships</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('academics') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#D97706] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                            Explore Courses &amp; Streams
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('apply') }}" class="rounded-lg border border-white/25 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-white/10">
                            Admissions 2082/83
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-3 backdrop-blur-sm">
                        <div class="overflow-hidden rounded-xl">
                            <x-media-frame :src="asset($assets['science_lab'])" alt="Students in National Academy Science Laboratory" class="aspect-[4/3] w-full" />
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-2.5 px-1 pb-1 text-xs">
                            <div class="rounded-lg bg-[#091A30]/70 px-3.5 py-2.5">
                                <p class="font-semibold text-amber-300">School Wing</p>
                                <p class="mt-0.5 text-slate-200">Nursery to Grade 10 (SEE)</p>
                            </div>
                            <div class="rounded-lg bg-[#091A30]/70 px-3.5 py-2.5">
                                <p class="font-semibold text-amber-300">Senior +2 Wing</p>
                                <p class="mt-0.5 text-slate-200">Science, Mgmt &amp; Humanities</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
        <div class="grid gap-6 md:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-7">
                <p class="text-xs font-semibold tracking-wider text-[#D97706] uppercase">01</p>
                <h2 class="mt-3 font-serif text-2xl font-semibold text-[#0F294A]">Our Mission</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#475569]">
                    To deliver affordable, nationally competitive K-12 education in Lahan by pairing conceptual classroom teaching, hands-on science laboratories, and ethical character mentorship.
                </p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-7">
                <p class="text-xs font-semibold tracking-wider text-[#D97706] uppercase">02</p>
                <h2 class="mt-3 font-serif text-2xl font-semibold text-[#0F294A]">Our Vision</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#475569]">
                    To be Madhesh Province’s most trusted academic institution, nurturing compassionate doctors, engineers, chartered accountants, civil servants, and civic leaders rooted in community values.
                </p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-7">
                <p class="text-xs font-semibold tracking-wider text-[#D97706] uppercase">03</p>
                <h2 class="mt-3 font-serif text-2xl font-semibold text-[#0F294A]">Guiding Ethos</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#475569]">
                    Small class cohorts, transparent parent–teacher partnerships, zero-tolerance discipline paired with warmth, and merit-based scholarships so financial barriers never hold back talent.
                </p>
            </div>
        </div>
    </section>

    <section class="border-y border-slate-200 bg-[#F1F5F9]/75 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Institutional Milestones</p>
            <h2 class="mt-2 font-serif text-3xl font-semibold text-[#0F294A]">Our journey from a primary wing to Siraha’s flagship +2 campus</h2>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach($milestones as $item)
                    <div class="rounded-xl border border-slate-200 bg-white p-6">
                        <p class="font-mono text-sm font-semibold text-[#D97706] tabular-nums">{{ $item['year'] }}</p>
                        <h3 class="mt-3 font-serif text-lg font-semibold text-[#0F294A]">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#475569]">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Academic Leadership</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-[#0F294A]">Experienced educators guiding every wing</h2>
            </div>
            <div class="text-sm text-[#475569]">68 Full-Time Faculty &amp; Lab Instructors</div>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach($leadership as $leader)
                <div class="rounded-xl border border-slate-200 bg-white p-6">
                    <p class="text-xs font-semibold text-[#D97706]">{{ $leader['role'] }}</p>
                    <h3 class="mt-1.5 font-serif text-xl font-semibold text-[#0F294A]">{{ $leader['name'] }}</h3>
                    @if(!empty($leader['credentials']))
                        <p class="mt-1 text-xs font-medium text-slate-500">{{ $leader['credentials'] }}</p>
                    @endif
                    <p class="mt-3 border-t border-slate-100 pt-3 text-sm text-[#475569]">{{ $leader['focus'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 flex flex-wrap items-center justify-between gap-6 rounded-xl bg-[#0F294A] px-8 py-8 text-white">
            <div>
                <h3 class="font-serif text-2xl font-semibold">Experience the campus in person</h3>
                <p class="mt-1 text-sm text-slate-300">Guided parent visits are welcome Sunday through Friday at our Lahan-5 campus.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('apply') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#D97706] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#B45309]">
                    Apply for Admission
                </a>
                <a href="{{ route('contact') }}" class="rounded-lg border border-white/25 px-5 py-2.5 text-sm font-medium text-white hover:bg-white/10">
                    Schedule Campus Visit
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

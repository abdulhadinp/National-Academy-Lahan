@extends('layouts.public')

@section('title', 'National Academy, Lahan | Nursery to Class 12, Siraha, Nepal')

@section('content')
@php
    $info = config('school.info');
    $assets = config('school.assets');
    $stats = config('school.hero_stats');
    $displayTicker = $tickerNotices->isNotEmpty()
        ? $tickerNotices->map(fn ($n) => ['id' => $n->id, 'title' => $n->title])->all()
        : [['id' => 'fallback', 'title' => 'Admissions Open for Nursery to Class 11 (Science & Management): Scholarship Entrance Exam Soon']];
@endphp

<div class="bg-[#FAFAF8]">
    {{-- 1. FULL-WIDTH LANDSCAPE HERO --}}
    <section class="relative overflow-hidden bg-[#091A30] text-white">
        {{-- Landscape Background Image --}}
        <img
            src="{{ asset($assets['campus_hero']) }}"
            alt="National Academy, Lahan main academic block and sunlit courtyard"
            class="absolute inset-0 h-full w-full object-cover object-center"
        />
        {{-- Controlled Semi-Transparent Gradient Overlay for Crisp Text Legibility --}}
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#091A30]/92 via-[#0F294A]/78 to-[#0F294A]/45"></div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#091A30]/80 via-transparent to-[#091A30]/25"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-4 pb-12 pt-14 sm:px-6 lg:pb-16 lg:pt-20">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-amber-400/35 bg-[#091A30]/55 px-3.5 py-1 text-xs font-semibold tracking-widest text-amber-300 uppercase backdrop-blur-xs">
                    Lahan, Siraha, Nepal · Est. {{ $info['established_bs'] }}
                </p>
                <h1 class="mt-5 font-serif font-semibold leading-[1.08] tracking-tight text-white drop-shadow-xs" style="font-size: clamp(2.35rem, 4.3vw, 3.75rem);">
                    Shaping Tomorrow’s Leaders in Lahan, Siraha
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-100 sm:text-lg">
                    From joyful Pre-Primary foundations in Nursery to nationally ranked +2 Science, Management, and Humanities scholars, National Academy pairs disciplined mentorship with modern laboratories and enduring Nepali values.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a href="{{ route('apply') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#D97706] px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-amber-900/20 transition-colors hover:bg-[#B45309] whitespace-nowrap shrink-0">
                        Apply for Admission 2082/83
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('wall-of-fame') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-xs transition-colors hover:bg-white/20 whitespace-nowrap shrink-0">
                        Explore Wall of Fame
                    </a>
                </div>

                <div class="mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-200">
                    <span>NEB Affiliated (+2)</span>
                    <span aria-hidden="true">·</span>
                    <span>CDC Nepal Curriculum</span>
                    <span aria-hidden="true">·</span>
                    <span>GPS School Bus Fleet across Siraha</span>
                </div>
            </div>

            {{-- 4-Stat Proof Bar --}}
            <div class="mt-12 grid grid-cols-2 divide-y divide-slate-200 overflow-hidden rounded-xl border border-white/20 bg-white/95 shadow-lg backdrop-blur-md sm:grid-cols-4 sm:divide-x sm:divide-y-0">
                @foreach($stats as $stat)
                    <div class="px-5 py-5 sm:px-6">
                        <p class="font-serif text-2xl font-bold text-[#0F294A] tabular-nums sm:text-3xl">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-sm font-semibold text-[#0F172A]">{{ $stat['label'] }}</p>
                        <p class="mt-0.5 text-xs text-[#475569]">{{ $stat['detail'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 2. LIVE ANNOUNCEMENT TICKER --}}
    <section aria-label="Latest School Announcements" class="overflow-x-clip border-b border-slate-200 bg-[#0F294A] text-white">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3 sm:px-6">
            <div class="flex items-center gap-2 text-xs font-semibold tracking-wider text-[#F59E0B] uppercase whitespace-nowrap shrink-0">
                <span>Notice</span>
            </div>
            <div class="h-4 w-px bg-white/20 shrink-0" aria-hidden="true"></div>
            <div class="relative min-w-0 flex-1 overflow-hidden">
                <div class="animate-notice-marquee flex w-max items-center gap-12">
                    @foreach(array_merge($displayTicker, $displayTicker) as $item)
                        <a href="{{ route('notices') }}" class="text-sm text-slate-100 transition-colors hover:text-amber-300 whitespace-nowrap">
                            {{ $item['title'] }}
                        </a>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('notices') }}" class="hidden items-center gap-1 text-xs font-semibold text-amber-300 transition-colors hover:text-white sm:inline-flex whitespace-nowrap shrink-0">
                All Notices
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
            </a>
        </div>
    </section>

    {{-- 3. CHAIRMAN'S MESSAGE --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:py-24">
        <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <x-media-frame
                        :src="asset($assets['chairman'])"
                        :alt="$info['chairman_name'] . ', Chairman of National Academy'"
                        class="aspect-[5/4] w-full"
                        :fallbackTitle="$info['chairman_name']"
                        fallbackSubtitle="Chairman, National Academy, Lahan"
                    />
                    <div class="border-t border-slate-200 bg-white px-5 py-4">
                        <p class="font-serif text-lg font-semibold text-[#0F294A]">{{ $info['chairman_name'] }}</p>
                        <p class="mt-0.5 text-xs font-medium text-[#475569]">Chairman · National Academy, Lahan</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">From the Chairman’s Desk</p>
                <h2 class="mt-3 font-serif text-3xl font-semibold leading-tight text-[#0F294A] sm:text-4xl">
                    Education for all. Empowerment for life.
                </h2>

                <div class="mt-6 max-w-2xl space-y-4 text-base leading-[1.75] text-[#475569]">
                    <p>
                        Our vision is to make quality education accessible and inclusive for families in Lahan. We want every student to discover their strengths in a modern, values-led learning environment that encourages curiosity, confidence and responsibility.
                    </p>
                    <p>
                        By bringing together strong academic foundations, appropriate technology and practical learning, we aim to prepare young people to adapt, innovate and contribute positively to their communities.
                    </p>
                    <p>
                        <span class="font-semibold text-[#0F294A]">“Smart Learning, Bright Futures: Where Innovation Meets Affordability.”</span>
                        Thank you to our parents and community for joining us in this commitment.
                    </p>
                </div>

                <div class="mt-8 flex flex-wrap items-end justify-between gap-6 border-t border-slate-200 pt-6">
                    <div>
                        <p class="font-serif text-lg font-semibold text-[#0F294A]">{{ $info['chairman_name'] }}</p>
                        <p class="mt-0.5 text-xs text-[#475569]">Chairman · National Academy, Lahan</p>
                    </div>

                    <a href="{{ route('about') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0F294A] transition-colors hover:text-[#D97706]">
                        Read Our School Heritage
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. ACADEMIC LEVELS GRID + INTERACTIVE CURRICULUM DRAWER --}}
    <section class="border-y border-slate-200/80 bg-[#F1F5F9]/75 py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Academic Pathways · Nursery to Class 12</p>
                    <h2 class="mt-2 font-serif text-3xl font-semibold text-[#0F294A] sm:text-4xl">Four structured stages of lifelong scholarship</h2>
                </div>
                <a href="{{ route('academics') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0F294A] transition-colors hover:text-[#D97706] whitespace-nowrap shrink-0">
                    Compare Full Curriculum &amp; Scholarships
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($levels as $level)
                    <article class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-[#0F294A]/35">
                        <div>
                            <div class="flex items-baseline justify-between border-b border-slate-100 pb-3">
                                <span class="font-mono text-xs font-semibold text-[#D97706] tabular-nums">{{ $level['index_label'] }}</span>
                                <span class="text-xs font-medium text-[#475569]">{{ $level['grades'] }}</span>
                            </div>
                            <h3 class="mt-4 font-serif text-xl font-semibold text-[#0F294A]">{{ $level['title'] }}</h3>
                            <p class="mt-1 text-xs text-slate-500">{{ $level['age_range'] }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-[#475569]">{{ $level['short_desc'] }}</p>
                        </div>

                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <button type="button" onclick="openCurriculumDrawer('{{ $level['id'] }}')" class="inline-flex w-full items-center justify-between text-sm font-semibold text-[#0F294A] transition-colors hover:text-[#D97706]">
                                <span>View Curriculum</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. PRIDE OF OUR SCHOOL --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:py-24">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Pride of Our School · Alumni Distinctions</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-[#0F294A] sm:text-4xl">Top achievers making Siraha proud across Nepal</h2>
            </div>
            <a href="{{ route('wall-of-fame') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0F294A] transition-colors hover:text-[#D97706] whitespace-nowrap shrink-0">
                View All {{ $totalAchievers }} Achievers
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($featuredAchievers->isEmpty())
            <div class="mt-10 rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="mt-3 font-serif text-lg font-medium text-[#0F294A]">No achievers currently featured on the homepage</p>
                <p class="mt-1 text-sm text-[#475569]">Featured student scholars will appear here.</p>
            </div>
        @else
            <div class="mt-10 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                @foreach($featuredAchievers as $achiever)
                    <article class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition-all duration-200 hover:-translate-y-0.5 hover:border-[#D97706]/50">
                        <div class="relative aspect-[4/3] w-full overflow-hidden">
                            <x-media-frame
                                :src="$achiever->photo_url"
                                :alt="$achiever->name"
                                variant="portrait"
                                class="h-full w-full"
                                imgClass="object-top transition-transform duration-500 group-hover:scale-[1.04]"
                                :fallbackTitle="$achiever->name"
                                :fallbackSubtitle="$achiever->score_or_rank . ' · Batch ' . $achiever->batch_year"
                            />
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-center gap-2 text-xs font-medium text-[#475569]">
                                <span class="font-semibold text-[#D97706]">{{ $achiever->score_or_rank }}</span>
                                <span aria-hidden="true">·</span>
                                <span>Batch {{ $achiever->batch_year }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ $achiever->category }}</span>
                            </div>

                            <h3 class="mt-2.5 font-serif text-xl font-semibold text-[#0F294A]">{{ $achiever->name }}</h3>
                            <p class="mt-1 text-sm font-semibold text-[#0F172A]">{{ $achiever->achievement_title }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $achiever->institution }}</p>

                            <blockquote class="mt-4 flex-1 border-t border-slate-100 pt-4 text-sm italic leading-relaxed text-[#475569]">
                                &ldquo;{{ $achiever->quote }}&rdquo;
                            </blockquote>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 6. ADMISSION CALLOUT BANNER --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:py-20">
        <div class="overflow-hidden rounded-2xl bg-[#0F294A] px-6 py-12 text-white sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-10">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold tracking-widest text-[#F59E0B] uppercase">Academic Session 2082/83 · Admissions Open</p>
                <h2 class="mt-2 font-serif text-3xl font-semibold text-white sm:text-4xl">Begin your child’s journey at National Academy, Lahan</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                    Submit your online admission form in under three minutes for Nursery through Class 12. Merit scholarship seats are awarded based on SEE GPA and entrance exam performance.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-3.5 lg:mt-0 lg:shrink-0">
                <a href="{{ route('apply') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#D97706] px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-[#B45309] whitespace-nowrap">
                    Start Online Application
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="tel:{{ $info['phone_primary'] }}" class="inline-flex items-center gap-2 rounded-lg border border-white/25 px-5 py-3.5 text-sm font-medium text-white transition-colors hover:bg-white/10 whitespace-nowrap tabular-nums">
                    {{ $info['phone_primary'] }}
                </a>
            </div>
        </div>
    </section>
</div>

{{-- INTERACTIVE CURRICULUM SLIDE-OVER DRAWER --}}
<div id="curriculum-drawer" class="fixed inset-0 z-50 hidden justify-end bg-[#0F294A]/45 backdrop-blur-xs" role="dialog" aria-modal="true" onclick="closeCurriculumDrawer()">
    <div class="flex h-full w-full max-w-xl flex-col bg-white shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-start justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <p id="cd-meta" class="text-xs font-medium text-[#D97706]"></p>
                <h2 id="cd-title" class="mt-1 font-serif text-2xl font-semibold text-[#0F294A]"></h2>
            </div>
            <button type="button" onclick="closeCurriculumDrawer()" aria-label="Close curriculum details" class="rounded-lg p-2 text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-6">
            <p id="cd-philosophy" class="text-sm leading-relaxed text-[#475569]"></p>

            <div class="mt-6 grid grid-cols-2 gap-4 border-y border-slate-200 py-4">
                <div>
                    <p class="text-xs font-medium text-slate-500">Weekly Lab &amp; Practicals</p>
                    <p id="cd-lab" class="mt-1 text-sm font-semibold text-[#0F172A]"></p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Class Cohort</p>
                    <p id="cd-size" class="mt-1 text-sm font-semibold text-[#0F172A]"></p>
                </div>
            </div>

            <div class="mt-6">
                <h3 class="font-sans text-xs font-semibold tracking-wider text-[#0F294A] uppercase">Core Subjects &amp; Curriculum</h3>
                <ul id="cd-subjects" class="mt-3 space-y-2.5"></ul>
            </div>

            <div class="mt-6 rounded-lg border border-slate-200 bg-[#FAFAF8] p-4">
                <p class="text-xs font-semibold text-[#0F294A]">Evaluation &amp; Assessment Model</p>
                <p id="cd-assessment" class="mt-1 text-sm text-[#475569]"></p>
                <div class="mt-4 border-t border-slate-200 pt-3">
                    <p class="text-xs font-semibold text-[#0F294A]">Signature Co-Curricular Programs</p>
                    <p id="cd-cocurricular" class="mt-1 text-sm text-[#475569]"></p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 bg-[#FAFAF8] px-6 py-4">
            <a href="{{ route('academics') }}" class="text-sm font-medium text-[#0F294A] underline-offset-4 hover:underline">Full Subject Syllabus</a>
            <a id="cd-apply-link" href="{{ route('apply') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#D97706] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                <span id="cd-apply-text">Apply Now</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ACADEMIC_LEVELS = @json($levels);
const APPLY_BASE_URL = @json(route('apply'));

function openCurriculumDrawer(levelId) {
    const level = ACADEMIC_LEVELS.find(l => l.id === levelId);
    if (!level) return;

    document.getElementById('cd-meta').textContent = `Level ${level.index_label} · ${level.grades} · ${level.age_range}`;
    document.getElementById('cd-title').textContent = level.title;
    document.getElementById('cd-philosophy').textContent = level.philosophy;
    document.getElementById('cd-lab').textContent = level.weekly_lab_hours;
    document.getElementById('cd-size').textContent = level.class_size;
    document.getElementById('cd-assessment').textContent = level.assessment_model;
    document.getElementById('cd-cocurricular').textContent = level.co_curricular.join(' · ');

    const ul = document.getElementById('cd-subjects');
    ul.innerHTML = '';
    level.core_subjects.forEach(s => {
        const li = document.createElement('li');
        li.className = 'flex items-start gap-2.5 text-sm text-[#0F172A]';
        li.innerHTML = `<span class="mt-0.5 text-[#D97706] font-bold">✓</span><span>${s}</span>`;
        ul.appendChild(li);
    });

    document.getElementById('cd-apply-text').textContent = `Apply for ${level.grades}`;
    document.getElementById('cd-apply-link').href = `${APPLY_BASE_URL}?grade=${encodeURIComponent(level.default_apply_grade)}`;

    const drawer = document.getElementById('curriculum-drawer');
    drawer.classList.remove('hidden');
    drawer.classList.add('flex');
}

function closeCurriculumDrawer() {
    const drawer = document.getElementById('curriculum-drawer');
    drawer.classList.add('hidden');
    drawer.classList.remove('flex');
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeCurriculumDrawer();
});
</script>
@endpush

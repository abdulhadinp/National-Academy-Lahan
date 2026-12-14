@extends('layouts.public')

@section('title', 'Wall of Fame | National Academy, Lahan')

@section('content')
<div class="bg-[#FAFAF8]">
    <section class="border-b border-slate-200 bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Pride of National Academy, Lahan</p>
                    <h1 class="mt-2 font-serif text-4xl font-semibold text-[#0F294A] sm:text-5xl">Wall of Fame</h1>
                    <p class="mt-3 max-w-2xl text-base leading-relaxed text-[#475569]">
                        Celebrating our graduates who earned full MBBS medical scholarships, IOE Pulchowk engineering ranks, and Siraha district board distinctions.
                    </p>
                </div>
                <div class="flex items-center gap-6 border-t border-slate-200 pt-4 text-sm lg:border-t-0 lg:pt-0">
                    <div>
                        <p class="font-serif text-2xl font-bold text-[#0F294A] tabular-nums">{{ $totalCount }}</p>
                        <p class="text-xs text-slate-500">Honored Scholars</p>
                    </div>
                    <div class="h-8 w-px bg-slate-200" aria-hidden="true"></div>
                    <div>
                        <p class="font-serif text-2xl font-bold text-[#D97706] tabular-nums">{{ $featuredCount }}</p>
                        <p class="text-xs text-slate-500">Homepage Spotlights</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div class="flex flex-wrap items-center gap-1.5 rounded-xl border border-slate-200 bg-[#F1F5F9] p-1">
                    @foreach($categories as $cat)
                        @php $active = $selectedCategory === $cat; @endphp
                        <a href="{{ route('wall-of-fame', array_filter(['category' => $cat !== 'All' ? $cat : null, 'q' => $searchQuery ?: null])) }}" class="rounded-lg px-3.5 py-2 text-xs font-semibold transition-colors sm:text-sm whitespace-nowrap shrink-0 {{ $active ? 'bg-white text-[#0F294A] shadow-sm' : 'text-[#475569] hover:text-[#0F294A]' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('wall-of-fame') }}" class="relative w-full md:w-72">
                    @if($selectedCategory !== 'All')
                        <input type="hidden" name="category" value="{{ $selectedCategory }}" />
                    @endif
                    <input type="search" name="q" value="{{ $searchQuery }}" placeholder="Search scholar, rank, batch..." class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-4 pr-16 text-sm text-[#0F172A] placeholder:text-slate-400 focus:border-[#0F294A] focus:outline-none" />
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 rounded bg-[#0F294A] px-2.5 py-1 text-xs font-semibold text-white hover:bg-[#173A66]">Go</button>
                </form>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:py-16">
        @if($achievers->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white py-16 text-center">
                <h2 class="mt-3 font-serif text-xl font-semibold text-[#0F294A]">No matching scholars found</h2>
                <p class="mt-1 text-sm text-[#475569]">Try selecting another category or clearing your search filter.</p>
                <a href="{{ route('wall-of-fame') }}" class="mt-4 inline-block rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-[#0F294A] hover:bg-slate-50">
                    Reset Filters
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($achievers as $item)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition-all duration-200 hover:border-[#D97706]/60 hover:shadow-md sm:flex-row sm:items-stretch">
                        {{-- Left Photo --}}
                        <div class="relative h-56 w-full shrink-0 overflow-hidden bg-slate-100 sm:h-auto sm:w-44 md:w-52">
                            <x-media-frame
                                :src="$item->photo_url"
                                :alt="$item->name"
                                variant="portrait"
                                class="h-full w-full"
                                imgClass="object-top transition-transform duration-500 group-hover:scale-[1.04]"
                                :fallbackTitle="$item->name"
                                :fallbackSubtitle="$item->score_or_rank"
                            />
                        </div>

                        {{-- Right Details --}}
                        <div class="flex flex-1 flex-col justify-between p-5 sm:px-7 sm:py-5">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="rounded-full bg-[#D97706]/10 px-2.5 py-0.5 font-mono font-semibold text-[#B45309]">{{ $item->score_or_rank }}</span>
                                        <span class="rounded-full bg-[#0F294A]/5 px-2.5 py-0.5 font-medium text-[#0F294A]">{{ $item->category }}</span>
                                        <span class="font-mono text-slate-500">Batch {{ $item->batch_year }}</span>
                                    </div>
                                    @if($item->featured_on_home)
                                        <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#B45309]">
                                            ★ Homepage Spotlight
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-2.5 flex flex-col gap-0.5 md:flex-row md:items-baseline md:justify-between">
                                    <h2 class="font-serif text-xl font-semibold text-[#0F294A] sm:text-2xl">{{ $item->name }}</h2>
                                    <p class="text-xs font-medium text-slate-500">{{ $item->institution }}</p>
                                </div>

                                <p class="mt-1 text-sm font-semibold text-[#0F172A]">{{ $item->achievement_title }}</p>
                            </div>

                            <blockquote class="mt-3 border-t border-slate-100 pt-3 text-xs italic leading-relaxed text-[#475569] sm:text-sm">
                                &ldquo;{{ $item->quote }}&rdquo;
                            </blockquote>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="mt-14 flex flex-col items-start justify-between gap-4 rounded-xl border border-slate-200 bg-white p-7 sm:flex-row sm:items-center">
            <div>
                <h3 class="font-serif text-2xl font-semibold text-[#0F294A]">Aspiring for MBBS, IOE Engineering, or CA?</h3>
                <p class="mt-1 text-sm text-[#475569]">Join our +2 Science &amp; Management cohorts with structured weekend entrance mentoring right in Lahan.</p>
            </div>
            <a href="{{ route('apply') }}" class="rounded-lg bg-[#D97706] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309] whitespace-nowrap shrink-0">
                Apply for 2082/83
            </a>
        </div>
    </section>
</div>
@endsection

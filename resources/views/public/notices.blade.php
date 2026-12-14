@extends('layouts.public')

@section('title', 'Notices & Photo Gallery | National Academy, Lahan')

@section('content')
@php
    $info = config('school.info');
    $calendarPages = config('school.academic_calendar_2083');
    $seeResults = config('school.see_results_2082');
    $allModalNotices = $notices->merge($latestNotices)->unique('id')->values();
    $noticesJson = $allModalNotices->map(fn ($n) => [
        'id' => $n->id,
        'code' => strtoupper($n->code),
        'title' => $n->title,
        'category' => $n->category,
        'published_date_bs' => $n->published_date_bs,
        'published_date_ad' => $n->published_date_ad,
        'body' => $n->body,
        'attachment_label' => $n->attachment_label,
        'download_url' => route('notices.download', $n->id),
    ])->values();
    $photosJson = $photos->map(fn ($p) => [
        'id' => $p->id,
        'title' => $p->title,
        'category' => $p->category,
        'caption' => $p->caption,
        'date_label' => $p->date_label,
        'image_url' => asset($p->image_path),
    ])->values();
@endphp

<div class="bg-[#FAFAF8]">
    {{-- SPLIT HERO WITH LATEST NOTICES HIGHLIGHTED --}}
    <section class="relative overflow-hidden bg-[#0F294A] py-12 text-white lg:py-16">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(217,119,6,0.18),_transparent_55%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid items-start gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-5">
                    <p class="text-xs font-semibold tracking-widest text-amber-300 uppercase">Official Announcements &amp; Results</p>
                    <h1 class="mt-3 font-serif text-4xl font-semibold leading-tight text-white sm:text-5xl">
                        Notices, Board Results &amp; Gallery
                    </h1>
                    <p class="mt-4 text-sm leading-relaxed text-slate-200 sm:text-base">
                        Stay updated with admission circulars, scholarship exam dates, SEE and Class 12 (+2) passed student highlights, and glimpses from our Lahan campus.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-2.5 text-xs font-semibold">
                        <a href="#notice-board" class="rounded-lg bg-[#D97706] px-4 py-2.5 text-white transition-colors hover:bg-[#B45309]">All Notices</a>
                        <a href="#board-results" class="rounded-lg border border-white/25 bg-white/5 px-4 py-2.5 text-white transition-colors hover:bg-white/10">SEE &amp; +2 Results</a>
                        <a href="{{ route('calendar') }}" class="rounded-lg border border-white/25 bg-white/5 px-4 py-2.5 text-white transition-colors hover:bg-white/10">Academic Calendar</a>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-sm sm:p-5">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider text-amber-300 uppercase">
                                <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                                Latest Highlighted Notices
                            </span>
                            <a href="#notice-board" class="text-xs font-medium text-slate-200 hover:text-white">View All &darr;</a>
                        </div>

                        <div class="space-y-3">
                            @foreach($latestNotices as $latest)
                                <article class="rounded-xl border border-white/10 bg-[#091A30]/80 p-4 transition-colors hover:border-amber-400/50">
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-300">
                                        <span class="rounded bg-amber-500/20 px-2 py-0.5 font-semibold text-amber-300">{{ $latest->category }}</span>
                                        <span class="font-mono tabular-nums">{{ $latest->published_date_bs }}</span>
                                    </div>
                                    <h2 class="mt-2 font-serif text-lg font-semibold leading-snug text-white">{{ $latest->title }}</h2>
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-300">{{ $latest->summary }}</p>
                                    <div class="mt-3 flex flex-wrap items-center gap-2">
                                        <button type="button" onclick="openNoticeModal({{ $latest->id }})" class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-[#0F294A] transition-colors hover:bg-amber-50">
                                            Read Notice
                                        </button>
                                        <a href="{{ route('notices.download', $latest->id) }}" class="rounded-md border border-white/20 px-3 py-1.5 text-xs font-medium text-white transition-colors hover:bg-white/10">
                                            Download
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SCHOOL NOTICES BOARD --}}
    <section id="notice-board" class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <h2 class="font-serif text-3xl font-semibold text-[#0F294A]">School Notice Board</h2>
                <p class="mt-1 text-sm text-[#475569]">Published directly from the National Academy Office of Administration.</p>
            </div>

            <div class="flex flex-wrap items-center gap-1 rounded-xl border border-slate-200 bg-[#F1F5F9] p-1">
                @foreach($noticeCategories as $cat)
                    @php $active = $noticeFilter === $cat; @endphp
                    <a href="{{ route('notices', array_filter(['notice_category' => $cat !== 'All' ? $cat : null, 'gallery_category' => $galleryFilter !== 'All' ? $galleryFilter : null])) }}" class="rounded-lg px-3.5 py-2 text-xs font-semibold transition-colors whitespace-nowrap shrink-0 {{ $active ? 'bg-white text-[#0F294A] shadow-sm' : 'text-[#475569] hover:text-[#0F294A]' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-8 space-y-4">
            @if($notices->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center">
                    <p class="mt-3 font-serif text-lg font-medium text-[#0F294A]">No notices under &ldquo;{{ $noticeFilter }}&rdquo;</p>
                    <a href="{{ route('notices') }}" class="mt-3 inline-block text-xs font-semibold text-[#D97706] hover:underline">Show all notices</a>
                </div>
            @else
                @foreach($notices as $notice)
                    <article class="flex flex-col justify-between gap-5 rounded-xl border border-slate-200 bg-white p-6 transition-colors hover:border-[#0F294A]/35 md:flex-row md:items-center">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-[#475569]">
                                <span class="font-semibold text-[#D97706]">{{ $notice->category }}</span>
                                <span aria-hidden="true">·</span>
                                <span class="inline-flex items-center gap-1 font-mono tabular-nums">
                                    {{ $notice->published_date_bs }} ({{ $notice->published_date_ad }})
                                </span>
                                @if($notice->pinned_to_ticker)
                                    <span aria-hidden="true">·</span>
                                    <span class="inline-flex items-center gap-1 font-semibold text-[#0F294A]">Pinned Announcement</span>
                                @endif
                            </div>

                            <h3 class="mt-2 font-serif text-xl font-semibold text-[#0F294A]">{{ $notice->title }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">{{ $notice->summary }}</p>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-2.5">
                            <button type="button" onclick="openNoticeModal({{ $notice->id }})" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-[#FAFAF8] px-4 py-2.5 text-xs font-semibold text-[#0F294A] transition-colors hover:border-[#0F294A] hover:bg-white whitespace-nowrap">
                                Preview PDF
                            </button>
                            <a href="{{ route('notices.download', $notice->id) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-[#0F294A] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-[#173A66] whitespace-nowrap">
                                Download
                            </a>
                        </div>
                    </article>
                @endforeach
            @endif
        </div>
    </section>

    {{-- SEE & CLASS 12 PASSED STUDENTS SHOWCASE --}}
    <section id="board-results" class="border-y border-slate-200 bg-white py-14 lg:py-16" aria-labelledby="board-results-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Board Examination Achievers</p>
                    <h2 id="board-results-heading" class="mt-1 font-serif text-3xl font-semibold text-[#0F294A]">SEE &amp; Class 12 (+2) Passed Scholars</h2>
                    <p class="mt-2 max-w-2xl text-sm text-[#475569]">
                        Celebrating our SEE and NEB Class 12 graduates who earned top GPAs and distinction honors.
                    </p>
                </div>
                <div class="inline-flex rounded-xl border border-slate-200 bg-[#F1F5F9] p-1" role="tablist" aria-label="Board Results Tabs">
                    <button type="button" id="tab-btn-see" onclick="switchResultTab('see')" class="rounded-lg bg-[#0F294A] px-4 py-2 text-xs font-semibold text-white transition-colors sm:text-sm">
                        SEE Passed Students
                    </button>
                    <button type="button" id="tab-btn-plustwo" onclick="switchResultTab('plustwo')" class="rounded-lg px-4 py-2 text-xs font-semibold text-[#475569] transition-colors hover:text-[#0F294A] sm:text-sm">
                        Class 12 (+2) Passed
                    </button>
                </div>
            </div>

            {{-- SEE Passed Students Grid --}}
            <div id="panel-see" class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($seeStudents as $student)
                    <div class="flex items-center gap-4 rounded-xl border border-slate-200 bg-[#FAFAF8] p-4 transition-colors hover:border-[#D97706]/50">
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-white">
                            <x-media-frame
                                :src="$student->photo_url"
                                :alt="$student->name"
                                variant="portrait"
                                class="h-full w-full"
                                imgClass="object-top"
                                :fallbackTitle="$student->name"
                                :fallbackSubtitle="$student->gpa"
                            />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-[#D97706]/10 px-2.5 py-0.5 font-mono text-xs font-bold text-[#B45309]">{{ $student->gpa }}</span>
                                <span class="font-mono text-[11px] text-slate-500">{{ $student->batch }}</span>
                            </div>
                            <h3 class="mt-2 truncate font-serif text-lg font-semibold text-[#0F294A]">{{ $student->name }}</h3>
                            <p class="mt-0.5 text-xs font-medium text-[#475569]">{{ $student->badge }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Class 12 (+2) Passed Students Grid --}}
            <div id="panel-plustwo" class="mt-8 hidden grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($plusTwoStudents as $student)
                    <div class="flex items-center gap-4 rounded-xl border border-slate-200 bg-[#FAFAF8] p-4 transition-colors hover:border-[#D97706]/50">
                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-white">
                            <x-media-frame
                                :src="$student->photo_url"
                                :alt="$student->name"
                                variant="portrait"
                                class="h-full w-full"
                                imgClass="object-top"
                                :fallbackTitle="$student->name"
                                :fallbackSubtitle="$student->gpa"
                            />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-[#0F294A] px-2.5 py-0.5 font-mono text-xs font-bold text-amber-300">{{ $student->gpa }}</span>
                                <span class="font-mono text-[11px] text-slate-500">{{ $student->batch }}</span>
                            </div>
                            <h3 class="mt-2 truncate font-serif text-lg font-semibold text-[#0F294A]">{{ $student->name }}</h3>
                            <p class="mt-0.5 text-xs font-medium text-[#475569]">{{ $student->stream }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Official Published SEE Result Sheets --}}
            <div class="mt-12 grid gap-8 rounded-2xl border border-slate-200 bg-[#FAFAF8] p-6 sm:p-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-4">
                    <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Official Result Circular</p>
                    <h3 class="mt-1 font-serif text-2xl font-semibold text-[#0F294A]">SEE Results 2082</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569]">
                        Congratulations to {{ $seeResults['topper_name'] }}, the school topper with a GPA of {{ $seeResults['topper_gpa'] }}. Click either sheet to inspect in full resolution.
                    </p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:col-span-8">
                    @foreach($seeResults['pages'] as $page)
                        <a href="{{ asset($page['image']) }}" target="_blank" rel="noreferrer" aria-label="Open {{ $page['title'] }} in a new tab" class="group overflow-hidden rounded-xl border border-slate-200 bg-white transition-colors hover:border-[#0F294A]/40">
                            <div class="aspect-[4/3] bg-slate-100 p-2">
                                <img src="{{ asset($page['image']) }}" alt="{{ $page['alt'] }}" loading="lazy" decoding="async" class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-[1.02]" />
                            </div>
                            <p class="px-4 py-3 font-serif text-sm font-semibold text-[#0F294A]">{{ $page['title'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- CAMPUS PHOTO GALLERY WITH LIGHTBOX --}}
    <section class="border-t border-slate-200 bg-[#F1F5F9]/75 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Visual Archive</p>
                    <h2 class="mt-1 font-serif text-3xl font-semibold text-[#0F294A]">Campus Photo Gallery</h2>
                </div>

                <div class="flex flex-wrap items-center gap-1 rounded-xl border border-slate-200 bg-white p-1">
                    @foreach($galleryCategories as $cat)
                        @php $active = $galleryFilter === $cat; @endphp
                        <a href="{{ route('notices', array_filter(['notice_category' => $noticeFilter !== 'All' ? $noticeFilter : null, 'gallery_category' => $cat !== 'All' ? $cat : null])) }}" class="rounded-lg px-3.5 py-2 text-xs font-semibold transition-colors whitespace-nowrap shrink-0 {{ $active ? 'bg-[#0F294A] text-white' : 'text-[#475569] hover:text-[#0F294A]' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($photos as $idx => $photo)
                    <button type="button" onclick="openLightbox({{ $idx }})" class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white text-left transition-all hover:border-[#0F294A]/40">
                        <div class="relative aspect-[4/3] w-full overflow-hidden">
                            <x-media-frame :src="asset($photo->image_path)" :alt="$photo->title" class="h-full w-full" imgClass="transition-transform duration-500 group-hover:scale-105" />
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-medium text-slate-500">
                                <span class="font-semibold text-[#D97706]">{{ $photo->category }}</span>
                                <span class="mx-1.5" aria-hidden="true">·</span>
                                <span>{{ $photo->date_label }}</span>
                            </p>
                            <h3 class="mt-1.5 font-serif text-lg font-semibold text-[#0F294A]">{{ $photo->title }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-[#475569]">{{ $photo->caption }}</p>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
</div>

{{-- OFFICIAL NOTICE PDF PREVIEW MODAL --}}
<div id="notice-preview-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0F294A]/55 p-4 backdrop-blur-xs" role="dialog" aria-modal="true" onclick="closeNoticeModal()">
    <div class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-xl bg-white shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between border-b border-slate-200 bg-[#FAFAF8] px-6 py-4">
            <div class="flex items-center gap-2 text-xs font-semibold text-[#0F294A]">
                <span id="np-filename" class="font-mono"></span>
            </div>
            <button type="button" onclick="closeNoticeModal()" aria-label="Close notice preview" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-200/60 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 sm:p-10">
            <div class="border-b-2 border-[#0F294A] pb-5 text-center">
                <p class="text-[11px] font-semibold tracking-widest text-[#D97706] uppercase">NEB Affiliated · Est. {{ $info['established_bs'] }}</p>
                <h2 class="mt-1 font-serif text-2xl font-bold text-[#0F294A]">{{ $info['name'] }}</h2>
                <p class="mt-1 text-xs text-[#475569]">{{ $info['address'] }} · Tel: {{ $info['phone_primary'] }}</p>
            </div>

            <div class="mt-6 flex items-center justify-between text-xs text-slate-500">
                <span id="np-ref"></span>
                <span id="np-date" class="font-mono tabular-nums"></span>
            </div>

            <h3 id="np-title" class="mt-5 font-serif text-2xl font-semibold text-[#0F172A]"></h3>
            <p id="np-body" class="mt-4 whitespace-pre-line text-sm leading-[1.8] text-[#334155]"></p>

            <div class="mt-10 border-t border-slate-200 pt-5 text-right text-xs">
                <p class="font-semibold text-[#0F294A]">{{ $info['principal_name'] }}</p>
                <p class="text-slate-500">Principal · {{ $info['name'] }}</p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-slate-200 bg-[#FAFAF8] px-6 py-4">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#0F294A] hover:bg-slate-50">
                Print Notice
            </button>
            <a id="np-download" href="#" class="inline-flex items-center gap-1.5 rounded-lg bg-[#D97706] px-4 py-2 text-xs font-semibold text-white hover:bg-[#B45309]">
                Download Circular
            </a>
        </div>
    </div>
</div>

{{-- GALLERY FULLSCREEN LIGHTBOX --}}
<div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#091A30]/92 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" onclick="closeLightbox()">
    <button type="button" onclick="closeLightbox()" aria-label="Close lightbox" class="absolute right-5 top-5 rounded-full bg-white/10 p-2.5 text-white hover:bg-white/20">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
    <button type="button" onclick="event.stopPropagation(); stepLightbox(-1)" aria-label="Previous photo" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white hover:bg-white/20">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
    </button>
    <button type="button" onclick="event.stopPropagation(); stepLightbox(1)" aria-label="Next photo" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white hover:bg-white/20">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
    </button>

    <div class="w-full max-w-4xl overflow-hidden rounded-xl bg-white shadow-2xl" onclick="event.stopPropagation()">
        <div class="aspect-[16/10] w-full bg-slate-900">
            <img id="lb-img" src="" alt="" class="h-full w-full object-contain" />
        </div>
        <div class="flex flex-col justify-between gap-2 p-5 sm:flex-row sm:items-center">
            <div>
                <p id="lb-meta" class="text-xs font-semibold text-[#D97706]"></p>
                <h3 id="lb-title" class="mt-0.5 font-serif text-xl font-semibold text-[#0F294A]"></h3>
                <p id="lb-caption" class="mt-1 text-sm text-[#475569]"></p>
            </div>
            <span id="lb-counter" class="font-mono text-xs text-slate-400 tabular-nums shrink-0"></span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const NOTICES_DATA = @json($noticesJson);
const PHOTOS_DATA = @json($photosJson);
let currentLightboxIdx = null;

function switchResultTab(tab) {
    const seePanel = document.getElementById('panel-see');
    const plusTwoPanel = document.getElementById('panel-plustwo');
    const seeBtn = document.getElementById('tab-btn-see');
    const plusTwoBtn = document.getElementById('tab-btn-plustwo');
    if (tab === 'see') {
        seePanel.classList.remove('hidden');
        plusTwoPanel.classList.add('hidden');
        seeBtn.className = 'rounded-lg bg-[#0F294A] px-4 py-2 text-xs font-semibold text-white transition-colors sm:text-sm';
        plusTwoBtn.className = 'rounded-lg px-4 py-2 text-xs font-semibold text-[#475569] transition-colors hover:text-[#0F294A] sm:text-sm';
    } else {
        seePanel.classList.add('hidden');
        plusTwoPanel.classList.remove('hidden');
        plusTwoBtn.className = 'rounded-lg bg-[#0F294A] px-4 py-2 text-xs font-semibold text-white transition-colors sm:text-sm';
        seeBtn.className = 'rounded-lg px-4 py-2 text-xs font-semibold text-[#475569] transition-colors hover:text-[#0F294A] sm:text-sm';
    }
}

function openNoticeModal(noticeId) {
    const n = NOTICES_DATA.find(item => item.id === noticeId);
    if (!n) return;
    document.getElementById('np-filename').textContent = n.attachment_label;
    document.getElementById('np-ref').textContent = `Ref: NA/CIR/${n.code}`;
    document.getElementById('np-date').textContent = `Date: ${n.published_date_bs} (${n.published_date_ad})`;
    document.getElementById('np-title').textContent = n.title;
    document.getElementById('np-body').textContent = n.body;
    document.getElementById('np-download').href = n.download_url;

    const modal = document.getElementById('notice-preview-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeNoticeModal() {
    const modal = document.getElementById('notice-preview-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function renderLightbox() {
    if (currentLightboxIdx === null || !PHOTOS_DATA[currentLightboxIdx]) return;
    const p = PHOTOS_DATA[currentLightboxIdx];
    document.getElementById('lb-img').src = p.image_url;
    document.getElementById('lb-img').alt = p.title;
    document.getElementById('lb-meta').textContent = `${p.category} · ${p.date_label}`;
    document.getElementById('lb-title').textContent = p.title;
    document.getElementById('lb-caption').textContent = p.caption;
    document.getElementById('lb-counter').textContent = `${currentLightboxIdx + 1} / ${PHOTOS_DATA.length}`;
}

function openLightbox(idx) {
    if (!PHOTOS_DATA.length) return;
    currentLightboxIdx = idx;
    renderLightbox();
    const lb = document.getElementById('gallery-lightbox');
    lb.classList.remove('hidden');
    lb.classList.add('flex');
}

function closeLightbox() {
    currentLightboxIdx = null;
    const lb = document.getElementById('gallery-lightbox');
    lb.classList.add('hidden');
    lb.classList.remove('flex');
}

function stepLightbox(delta) {
    if (currentLightboxIdx === null || !PHOTOS_DATA.length) return;
    currentLightboxIdx = (currentLightboxIdx + delta + PHOTOS_DATA.length) % PHOTOS_DATA.length;
    renderLightbox();
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeNoticeModal();
        closeLightbox();
    }
    if (currentLightboxIdx !== null) {
        if (e.key === 'ArrowRight') stepLightbox(1);
        if (e.key === 'ArrowLeft') stepLightbox(-1);
    }
});
</script>
@endpush

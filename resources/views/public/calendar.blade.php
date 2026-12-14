@extends('layouts.public')

@section('title', 'Academic Calendar (B.S.) | National Academy, Lahan')

@section('content')
<div class="bg-[#FAFAF8]">
    {{-- Hero Header --}}
    <section class="relative overflow-hidden bg-[#0F294A] py-12 text-white lg:py-16">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(217,119,6,0.18),_transparent_55%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-amber-300 uppercase">Bikram Sambat (B.S.) School Calendar</p>
                    <h1 class="mt-2 font-serif text-4xl font-semibold text-white sm:text-5xl">Academic Calendar</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-200 sm:text-base">
                        Browse our official Nepali Bikram Sambat (B.S.) school calendar by year and month for examinations, admission dates, public holidays, and campus events.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 font-medium text-slate-200">
                        <span class="h-2 w-2 rounded-full bg-rose-400"></span> Holiday / Sat
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 font-medium text-slate-200">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span> Exam
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 font-medium text-slate-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Admission
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 font-medium text-slate-200">
                        <span class="h-2 w-2 rounded-full bg-sky-400"></span> Event / Academic
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive BS Calendar + Side Event Panel --}}
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:py-14">
        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Left: Interactive BS Month Grid --}}
            <div class="lg:col-span-8">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                    {{-- Controls Bar --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-[#FAFAF8] px-5 py-4">
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="changeMonth(-1)" aria-label="Previous BS month" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-[#0F294A] transition-colors hover:bg-slate-50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
                            </button>
                            <div class="min-w-[180px] text-center">
                                <h2 id="cal-heading" class="font-serif text-xl font-semibold text-[#0F294A] sm:text-2xl"></h2>
                                <p id="cal-ad-span" class="font-mono text-[11px] text-slate-500"></p>
                            </div>
                            <button type="button" onclick="changeMonth(1)" aria-label="Next BS month" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-[#0F294A] transition-colors hover:bg-slate-50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <select id="cal-month-select" onchange="onSelectChange()" aria-label="Select BS month" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-[#0F294A] focus:border-[#0F294A] focus:outline-none sm:text-sm"></select>
                            <select id="cal-year-select" onchange="onSelectChange()" aria-label="Select BS year" class="rounded-lg border border-slate-200 bg-white px-3 py-2 font-mono text-xs font-semibold text-[#0F294A] focus:border-[#0F294A] focus:outline-none sm:text-sm"></select>
                            <button type="button" onclick="jumpToToday()" class="rounded-lg bg-[#0F294A] px-3.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#173A66]">
                                Today
                            </button>
                        </div>
                    </div>

                    {{-- Weekday Headers --}}
                    <div class="grid grid-cols-7 border-b border-slate-200 bg-slate-50 text-center text-[11px] font-semibold tracking-wider text-slate-500 uppercase sm:text-xs">
                        <div class="py-3">Sun (Ait)</div>
                        <div class="py-3">Mon (Som)</div>
                        <div class="py-3">Tue (Man)</div>
                        <div class="py-3">Wed (Bud)</div>
                        <div class="py-3">Thu (Bih)</div>
                        <div class="py-3">Fri (Shu)</div>
                        <div class="py-3 text-rose-600">Sat (Sha)</div>
                    </div>

                    {{-- Calendar Days Grid --}}
                    <div id="cal-grid" class="grid grid-cols-7 divide-x divide-y divide-slate-100"></div>
                </div>
            </div>

            {{-- Right: Month Events & Selected Date Inspector --}}
            <div class="space-y-6 lg:col-span-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                        <div>
                            <p class="text-[11px] font-semibold tracking-wider text-[#D97706] uppercase">Monthly Schedule (B.S.)</p>
                            <h3 id="side-month-title" class="mt-0.5 font-serif text-xl font-semibold text-[#0F294A]"></h3>
                        </div>
                        <span id="side-event-count" class="rounded-full bg-[#0F294A]/5 px-2.5 py-1 font-mono text-xs font-semibold text-[#0F294A]"></span>
                    </div>

                    {{-- Type Filter Pills --}}
                    <div class="mt-4 flex flex-wrap gap-1.5">
                        @foreach(['All', 'Exam', 'Holiday', 'Admission', 'Event', 'Academic'] as $filterType)
                            <button type="button" data-cal-filter="{{ $filterType }}" onclick="setEventFilter('{{ $filterType }}')" class="cal-filter-btn rounded-full px-2.5 py-1 text-[11px] font-semibold transition-colors {{ $filterType === 'All' ? 'bg-[#0F294A] text-white' : 'bg-slate-100 text-[#475569] hover:text-[#0F294A]' }}">
                                {{ $filterType }}
                            </button>
                        @endforeach
                    </div>

                    <div id="side-events-list" class="mt-5 space-y-3"></div>
                </div>

                {{-- Quick School Hours & Admissions Note --}}
                <div class="rounded-2xl bg-[#0F294A] p-6 text-white">
                    <p class="text-xs font-semibold tracking-wider text-amber-300 uppercase">Campus Timing</p>
                    <h3 class="mt-1.5 font-serif text-xl font-semibold">Sunday to Friday</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-300">
                        Morning &amp; Day shifts operate Sunday through Friday with Saturday as the weekly holiday. For exact exam seat plans or bus schedules, contact our Lahan office.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2.5">
                        <a href="{{ route('notices') }}" class="rounded-lg bg-[#D97706] px-4 py-2 text-xs font-semibold text-white hover:bg-[#B45309]">View Notices</a>
                        <a href="{{ route('contact') }}" class="rounded-lg border border-white/25 px-4 py-2 text-xs font-medium text-white hover:bg-white/10">Contact Office</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
const CALENDAR_EVENTS = @json($events);

const BS_MONTHS = [
    'Baisakh', 'Jestha', 'Ashadh', 'Shrawan', 'Bhadra', 'Ashwin',
    'Kartik', 'Mangsir', 'Poush', 'Magh', 'Falgun', 'Chaitra'
];
const AD_MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

// Accurate Bikram Sambat month day counts & Baisakh 1 AD anchor (UTC)
const BS_YEARS = {
    2081: { startAd: '2024-04-13', days: [31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31] },
    2082: { startAd: '2025-04-14', days: [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30] },
    2083: { startAd: '2026-04-14', days: [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30] },
    2084: { startAd: '2027-04-14', days: [31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31] },
    2085: { startAd: '2028-04-13', days: [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30] },
};

const TYPE_STYLES = {
    Holiday: { badge: 'bg-rose-50 text-rose-700 border-rose-200', dot: 'bg-rose-500' },
    Exam: { badge: 'bg-amber-50 text-[#B45309] border-amber-200', dot: 'bg-amber-500' },
    Admission: { badge: 'bg-emerald-50 text-emerald-700 border-emerald-200', dot: 'bg-emerald-500' },
    Event: { badge: 'bg-sky-50 text-sky-700 border-sky-200', dot: 'bg-sky-500' },
    Academic: { badge: 'bg-indigo-50 text-indigo-700 border-indigo-200', dot: 'bg-indigo-500' },
};

function parseUtcDate(str) {
    const [y, m, d] = str.split('-').map(Number);
    return new Date(Date.UTC(y, m - 1, d));
}

function addDaysUtc(date, days) {
    const res = new Date(date.getTime());
    res.setUTCDate(res.getUTCDate() + days);
    return res;
}

function bsMonthStartAd(bsYear, bsMonthIdx) {
    const info = BS_YEARS[bsYear];
    let offset = 0;
    for (let i = 0; i < bsMonthIdx; i++) offset += info.days[i];
    return addDaysUtc(parseUtcDate(info.startAd), offset);
}

function adToBs(adDate) {
    const targetUtc = new Date(Date.UTC(adDate.getFullYear(), adDate.getMonth(), adDate.getDate()));
    const years = Object.keys(BS_YEARS).map(Number).sort((a, b) => a - b);
    for (let i = years.length - 1; i >= 0; i--) {
        const y = years[i];
        const start = parseUtcDate(BS_YEARS[y].startAd);
        if (targetUtc >= start) {
            let diff = Math.round((targetUtc - start) / 86400000);
            for (let m = 0; m < 12; m++) {
                const dim = BS_YEARS[y].days[m];
                if (diff < dim) {
                    return { year: y, month: m, day: diff + 1 };
                }
                diff -= dim;
            }
        }
    }
    return { year: 2083, month: 8, day: 1 };
}

const todayBs = adToBs(new Date());
let currentBsYear = todayBs.year;
let currentBsMonth = todayBs.month;
let activeFilter = 'All';
let selectedDateStr = null;

function pad(n) {
    return String(n).padStart(2, '0');
}

function formatBsKey(y, m, d) {
    return `${y}-${pad(m + 1)}-${pad(d)}`;
}

function initSelectors() {
    const monthSelect = document.getElementById('cal-month-select');
    const yearSelect = document.getElementById('cal-year-select');

    BS_MONTHS.forEach((name, idx) => {
        const opt = document.createElement('option');
        opt.value = idx;
        opt.textContent = name;
        monthSelect.appendChild(opt);
    });

    Object.keys(BS_YEARS).forEach(y => {
        const opt = document.createElement('option');
        opt.value = y;
        opt.textContent = `${y} B.S.`;
        yearSelect.appendChild(opt);
    });
}

function renderCalendar() {
    const yearInfo = BS_YEARS[currentBsYear];
    const daysInMonth = yearInfo.days[currentBsMonth];
    const monthStartAd = bsMonthStartAd(currentBsYear, currentBsMonth);
    const monthEndAd = addDaysUtc(monthStartAd, daysInMonth - 1);
    const firstDayOfWeek = monthStartAd.getUTCDay();

    document.getElementById('cal-heading').textContent = `${BS_MONTHS[currentBsMonth]} ${currentBsYear} B.S.`;
    document.getElementById('cal-ad-span').textContent = `${AD_MONTHS_SHORT[monthStartAd.getUTCMonth()]} ${monthStartAd.getUTCDate()} / ${AD_MONTHS_SHORT[monthEndAd.getUTCMonth()]} ${monthEndAd.getUTCDate()}, ${monthEndAd.getUTCFullYear()} A.D.`;
    document.getElementById('side-month-title').textContent = `${BS_MONTHS[currentBsMonth]} ${currentBsYear}`;
    document.getElementById('cal-month-select').value = currentBsMonth;
    document.getElementById('cal-year-select').value = currentBsYear;

    const grid = document.getElementById('cal-grid');
    grid.innerHTML = '';
    const todayKey = formatBsKey(todayBs.year, todayBs.month, todayBs.day);

    for (let i = 0; i < firstDayOfWeek; i++) {
        const emptyCell = document.createElement('div');
        emptyCell.className = 'min-h-[78px] bg-slate-50/60 p-2 sm:min-h-[96px]';
        grid.appendChild(emptyCell);
    }

    for (let day = 1; day <= daysInMonth; day++) {
        const dateKey = formatBsKey(currentBsYear, currentBsMonth, day);
        const adForDay = addDaysUtc(monthStartAd, day - 1);
        const dayOfWeek = adForDay.getUTCDay();
        const isSaturday = dayOfWeek === 6;
        const isToday = dateKey === todayKey;
        const isSelected = dateKey === selectedDateStr;
        const dayEvents = CALENDAR_EVENTS.filter(ev => ev.bs_date === dateKey);

        const cell = document.createElement('button');
        cell.type = 'button';
        cell.onclick = () => {
            selectedDateStr = selectedDateStr === dateKey ? null : dateKey;
            renderCalendar();
        };

        let cellBg = 'bg-white hover:bg-slate-50';
        if (isSelected) cellBg = 'bg-amber-50/70 ring-2 ring-inset ring-[#D97706]';
        else if (isToday) cellBg = 'bg-[#0F294A]/[0.04]';

        cell.className = `flex min-h-[78px] flex-col items-start justify-between p-1.5 text-left transition-colors sm:min-h-[96px] sm:p-2.5 ${cellBg}`;

        const numClass = isToday
            ? 'inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#0F294A] font-mono text-xs font-bold text-white'
            : `font-mono text-xs font-semibold ${isSaturday ? 'text-rose-600' : 'text-[#0F172A]'}`;

        let eventsHtml = '';
        if (dayEvents.length > 0) {
            eventsHtml = '<div class="mt-1 flex w-full flex-col gap-1">';
            dayEvents.slice(0, 2).forEach(ev => {
                const st = TYPE_STYLES[ev.type] || TYPE_STYLES.Academic;
                eventsHtml += `<span class="hidden truncate rounded border px-1.5 py-0.5 text-[10px] font-medium sm:block ${st.badge}">${ev.title}</span>`;
                eventsHtml += `<span class="inline-block h-1.5 w-1.5 rounded-full sm:hidden ${st.dot}"></span>`;
            });
            eventsHtml += '</div>';
        }

        const adSmall = `<span class="font-mono text-[9px] text-slate-400">${adForDay.getUTCDate()} ${AD_MONTHS_SHORT[adForDay.getUTCMonth()]}</span>`;
        cell.innerHTML = `<div class="flex w-full items-center justify-between"><span class="${numClass}">${day}</span>${adSmall}</div>${eventsHtml}`;
        grid.appendChild(cell);
    }

    renderSideEvents();
}

function renderSideEvents() {
    const prefix = `${currentBsYear}-${pad(currentBsMonth + 1)}-`;
    let list = CALENDAR_EVENTS.filter(ev => ev.bs_date.startsWith(prefix));
    if (selectedDateStr) {
        list = list.filter(ev => ev.bs_date === selectedDateStr);
    }
    if (activeFilter !== 'All') {
        list = list.filter(ev => ev.type === activeFilter);
    }

    const container = document.getElementById('side-events-list');
    document.getElementById('side-event-count').textContent = `${list.length} ${list.length === 1 ? 'Event' : 'Events'}`;

    if (list.length === 0) {
        container.innerHTML = `
            <div class="rounded-xl border border-dashed border-slate-200 bg-[#FAFAF8] p-6 text-center">
                <p class="text-sm font-medium text-[#0F294A]">No scheduled events${selectedDateStr ? ' on ' + selectedDateStr + ' B.S.' : ' this month'}</p>
                <p class="mt-1 text-xs text-slate-500">${selectedDateStr ? 'Click the selected date again to view all month events.' : 'Regular classes run Sunday through Friday.'}</p>
            </div>
        `;
        return;
    }

    container.innerHTML = list.map(ev => {
        const st = TYPE_STYLES[ev.type] || TYPE_STYLES.Academic;
        const d = ev.bs_date.split('-')[2];
        return `
            <div class="rounded-xl border border-slate-200 bg-[#FAFAF8] p-3.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold ${st.badge}">${ev.type}</span>
                    <span class="font-mono text-[11px] text-slate-500">${BS_MONTHS[currentBsMonth]} ${d}, ${currentBsYear}</span>
                </div>
                <p class="mt-2 text-sm font-semibold text-[#0F294A]">${ev.title}</p>
            </div>
        `;
    }).join('');
}

function changeMonth(delta) {
    selectedDateStr = null;
    currentBsMonth += delta;
    if (currentBsMonth < 0) {
        if (BS_YEARS[currentBsYear - 1]) {
            currentBsMonth = 11;
            currentBsYear--;
        } else {
            currentBsMonth = 0;
        }
    } else if (currentBsMonth > 11) {
        if (BS_YEARS[currentBsYear + 1]) {
            currentBsMonth = 0;
            currentBsYear++;
        } else {
            currentBsMonth = 11;
        }
    }
    renderCalendar();
}

function onSelectChange() {
    selectedDateStr = null;
    currentBsMonth = parseInt(document.getElementById('cal-month-select').value, 10);
    currentBsYear = parseInt(document.getElementById('cal-year-select').value, 10);
    renderCalendar();
}

function jumpToToday() {
    selectedDateStr = null;
    currentBsYear = todayBs.year;
    currentBsMonth = todayBs.month;
    renderCalendar();
}

function setEventFilter(type) {
    activeFilter = type;
    document.querySelectorAll('.cal-filter-btn').forEach(btn => {
        const isActive = btn.dataset.calFilter === type;
        btn.className = `cal-filter-btn rounded-full px-2.5 py-1 text-[11px] font-semibold transition-colors ${
            isActive ? 'bg-[#0F294A] text-white' : 'bg-slate-100 text-[#475569] hover:text-[#0F294A]'
        }`;
    });
    renderSideEvents();
}

initSelectors();
renderCalendar();
</script>
@endpush

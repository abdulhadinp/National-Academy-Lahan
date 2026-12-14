@extends('layouts.public')

@section('title', 'Academics (Nursery to +2) | National Academy, Lahan')

@section('content')
<div class="bg-[#FAFAF8]">
    <section class="border-b border-slate-200 bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Curriculum &amp; Academic Streams</p>
            <h1 class="mt-2 font-serif text-4xl font-semibold text-[#0F294A] sm:text-5xl">Academics from Nursery to +2</h1>
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-[#475569]">
                Explore our CDC Nepal school curriculum and NEB-affiliated Senior Secondary (+2) streams, complete with weekly laboratory schedules, subject combinations, and merit scholarship criteria.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-1.5 rounded-xl border border-slate-200 bg-[#F1F5F9] p-1.5" role="tablist" aria-label="Academic Programs">
                @foreach($tabs as $tab)
                    @php $active = $tab['id'] === $currentTab['id']; @endphp
                    <a href="{{ route('academics', ['tab' => $tab['id']]) }}" role="tab" aria-selected="{{ $active ? 'true' : 'false' }}" class="rounded-lg px-4 py-2.5 text-xs font-semibold transition-all sm:text-sm whitespace-nowrap shrink-0 {{ $active ? 'bg-[#0F294A] text-white shadow-sm' : 'text-[#475569] hover:bg-white/70 hover:text-[#0F294A]' }}">
                        {{ $tab['tab_label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:py-16">
        {{-- Study Rhythm Highlights --}}
        <div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-[11px] font-semibold tracking-wider text-[#D97706] uppercase">Instruction</p>
                <p class="mt-1 font-serif text-lg font-semibold text-[#0F294A]">Concept-First Teaching</p>
                <p class="mt-0.5 text-xs text-[#475569]">Small cohorts with daily Q&amp;A and guided note review.</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-[11px] font-semibold tracking-wider text-[#D97706] uppercase">Practicals</p>
                <p class="mt-1 font-serif text-lg font-semibold text-[#0F294A]">Dedicated Lab Hours</p>
                <p class="mt-0.5 text-xs text-[#475569]">Separate Physics, Chemistry, Biology &amp; IT sessions.</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-[11px] font-semibold tracking-wider text-[#D97706] uppercase">Assessment</p>
                <p class="mt-1 font-serif text-lg font-semibold text-[#0F294A]">Weekly &amp; Term Drills</p>
                <p class="mt-0.5 text-xs text-[#475569]">Continuous evaluation with parent progress reviews.</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-[11px] font-semibold tracking-wider text-[#D97706] uppercase">Mentorship</p>
                <p class="mt-1 font-serif text-lg font-semibold text-[#0F294A]">Entrance Readiness</p>
                <p class="mt-0.5 text-xs text-[#475569]">CEE Medical, IOE Engineering &amp; CA foundation clinics.</p>
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
                    <p class="text-xs font-semibold text-[#D97706]">{{ $currentTab['grades'] }}</p>
                    <h2 class="mt-1.5 font-serif text-3xl font-semibold text-[#0F294A]">{{ $currentTab['heading'] }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-[#475569] sm:text-base">{{ $currentTab['overview'] }}</p>

                    <div class="mt-6 grid gap-4 border-y border-slate-200 py-5 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-medium text-slate-500">Weekly Lab &amp; Practical Allocation</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#0F172A]">{{ $currentTab['lab_schedule'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Faculty-to-Student Ratio</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#0F172A] tabular-nums">{{ $currentTab['faculty_ratio'] }}</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="font-sans text-xs font-semibold tracking-wider text-[#0F294A] uppercase">Core &amp; Elective Subject Structure</h3>
                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full border-collapse text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-200 text-xs font-semibold text-slate-500">
                                        <th class="py-3 pr-4">Subject</th>
                                        <th class="py-3 px-4">Code</th>
                                        <th class="py-3 px-4">Category</th>
                                        <th class="py-3 pl-4 text-right">Weekly Hours</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($currentTab['subjects'] as $subj)
                                        <tr class="hover:bg-[#FAFAF8]">
                                            <td class="py-3.5 pr-4 font-medium text-[#0F172A]">{{ $subj['name'] }}</td>
                                            <td class="py-3.5 px-4 font-mono text-xs text-slate-500 tabular-nums">{{ $subj['code'] }}</td>
                                            <td class="py-3.5 px-4 text-xs font-medium text-[#475569]">{{ $subj['type'] }}</td>
                                            <td class="py-3.5 pl-4 text-right font-mono text-xs font-medium text-[#0F294A] tabular-nums">{{ $subj['credit_hours'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6 lg:col-span-4">
                <div class="rounded-xl border border-slate-200 bg-white p-6">
                    <div class="text-xs font-semibold tracking-wider text-[#D97706] uppercase">Merit Scholarship Criteria</div>
                    <h3 class="mt-2 font-serif text-xl font-semibold text-[#0F294A]">Financial Aid &amp; Tuition Waivers</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#475569]">
                        Awarded annually based on SEE board GPA, entrance exam rank, and terminal exam performance.
                    </p>

                    <div class="mt-5 divide-y divide-slate-100">
                        @foreach($currentTab['scholarships'] as $sch)
                            <div class="py-3.5 first:pt-0 last:pb-0">
                                <div class="flex items-baseline justify-between gap-2">
                                    <p class="text-sm font-semibold text-[#0F172A]">{{ $sch['tier'] }}</p>
                                    <span class="font-mono text-xs font-semibold text-[#D97706] whitespace-nowrap">{{ $sch['waiver'] }}</span>
                                </div>
                                <p class="mt-1 text-xs text-[#475569]">{{ $sch['criteria'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-xl bg-[#0F294A] p-6 text-white">
                    <p class="text-xs font-semibold text-[#F59E0B] uppercase">Admissions 2082/83</p>
                    <h3 class="mt-2 font-serif text-2xl font-semibold">Ready to join {{ $currentTab['tab_label'] }}?</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        Complete the online admission form to register for the upcoming scholarship and placement assessment in Lahan.
                    </p>
                    <a href="{{ route('apply', array_filter(['grade' => $currentTab['apply_grade'], 'stream' => $currentTab['apply_stream']])) }}" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#D97706] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                        Apply for {{ $currentTab['tab_label'] }}
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- CLASS-BY-CLASS SUBJECTS DIRECTORY (NURSERY TO CLASS 12) --}}
    <section class="border-t border-slate-200 bg-white py-14 lg:py-16" aria-labelledby="class-subjects-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Complete Subject Directory</p>
                    <h2 id="class-subjects-heading" class="mt-1 font-serif text-3xl font-semibold text-[#0F294A]">Subjects Provided by Class (Nursery to Class 12)</h2>
                    <p class="mt-2 max-w-2xl text-sm text-[#475569]">
                        Select any class below to inspect the exact subjects taught at National Academy, Lahan.
                    </p>
                </div>
            </div>

            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="flex flex-wrap gap-2">
                        @foreach($classSubjects as $idx => $cls)
                            <button
                                type="button"
                                onclick="selectClassSubjects('{{ $cls['id'] }}')"
                                data-class-btn="{{ $cls['id'] }}"
                                class="class-subj-btn rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors sm:text-sm {{ $idx === 0 ? 'border-[#0F294A] bg-[#0F294A] text-white' : 'border-slate-200 bg-[#FAFAF8] text-[#475569] hover:border-[#0F294A]/40 hover:text-[#0F294A]' }}"
                            >
                                {{ $cls['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-2xl border border-slate-200 bg-[#FAFAF8] p-6 sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">
                            <div>
                                <p id="cs-wing" class="text-xs font-semibold tracking-wider text-[#D97706] uppercase">{{ $classSubjects[0]['wing'] }}</p>
                                <h3 id="cs-title" class="mt-1 font-serif text-2xl font-semibold text-[#0F294A]">{{ $classSubjects[0]['label'] }} Subjects</h3>
                            </div>
                            <span id="cs-count" class="rounded-full bg-[#0F294A]/5 px-3 py-1 font-mono text-xs font-semibold text-[#0F294A]">{{ count($classSubjects[0]['subjects']) }} Subjects</span>
                        </div>

                        <ul id="cs-list" class="mt-5 grid gap-3 sm:grid-cols-2">
                            @foreach($classSubjects[0]['subjects'] as $subj)
                                <li class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-[#0F172A]">
                                    <span class="font-bold text-[#D97706]">✓</span>
                                    <span>{{ $subj }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
const CLASS_SUBJECTS_DATA = @json($classSubjects);

function selectClassSubjects(classId) {
    const item = CLASS_SUBJECTS_DATA.find(c => c.id === classId);
    if (!item) return;

    document.getElementById('cs-wing').textContent = item.wing;
    document.getElementById('cs-title').textContent = `${item.label} Subjects`;
    document.getElementById('cs-count').textContent = `${item.subjects.length} Subjects`;

    const list = document.getElementById('cs-list');
    list.innerHTML = item.subjects.map(subj => `
        <li class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-[#0F172A]">
            <span class="font-bold text-[#D97706]">✓</span>
            <span>${subj}</span>
        </li>
    `).join('');

    document.querySelectorAll('.class-subj-btn').forEach(btn => {
        const active = btn.dataset.classBtn === classId;
        btn.className = `class-subj-btn rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors sm:text-sm ${
            active
                ? 'border-[#0F294A] bg-[#0F294A] text-white'
                : 'border-slate-200 bg-[#FAFAF8] text-[#475569] hover:border-[#0F294A]/40 hover:text-[#0F294A]'
        }`;
    });
}
</script>
@endpush

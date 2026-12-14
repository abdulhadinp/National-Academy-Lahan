@extends('layouts.public')

@section('title', 'Online Admission 2082/83 | National Academy, Lahan')

@section('content')
@php
    $selectedGrade = old('applying_grade', $prefillGrade);
    $selectedStream = old('stream', $prefillStream);
    $selectedGender = old('gender', 'Male');
    $busRequiredOld = old('bus_required', false);
@endphp

<div class="bg-[#FAFAF8] pb-20">
    <section class="border-b border-slate-200 bg-white py-10 lg:py-12">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Academic Session 2082/83 · Online Admission Portal</p>
            <h1 class="mt-2 font-serif text-3xl font-semibold text-[#0F294A] sm:text-4xl">Apply Online: Nursery to Class 12</h1>
            <p class="mt-2 text-sm text-[#475569]">
                Complete the three guided steps below to receive an instant Application Reference ID for entrance assessment and scholarship consideration.
            </p>

            {{-- 3-Step Progress Bar --}}
            <div class="mt-8">
                <div class="grid grid-cols-3 gap-3 sm:gap-5">
                    @foreach([['num' => 1, 'title' => 'Student Details', 'sub' => 'Identity & date of birth'], ['num' => 2, 'title' => 'Academic Selection', 'sub' => 'Grade, stream & history'], ['num' => 3, 'title' => 'Guardian & Contact', 'sub' => 'Address & transport']] as $s)
                        <button type="button" id="step-pill-{{ $s['num'] }}" onclick="jumpStep({{ $s['num'] }})" class="flex items-start gap-3 rounded-xl border p-3.5 text-left transition-colors border-slate-200 bg-[#FAFAF8]">
                            <span id="step-badge-{{ $s['num'] }}" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full font-mono text-xs font-semibold bg-slate-200 text-slate-600">
                                0{{ $s['num'] }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-[#0F294A] sm:text-sm">{{ $s['title'] }}</p>
                                <p class="hidden truncate text-[11px] text-slate-500 sm:block">{{ $s['sub'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>
                <div class="mt-4 h-1.5 w-full overflow-hidden rounded-full bg-slate-200">
                    <div id="wizard-progress-bar" class="h-full rounded-full bg-[#D97706] transition-all duration-300" style="width: 33.33%;"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 pt-8 sm:px-6">
        <form id="admission-form" method="POST" action="{{ route('apply.submit') }}" class="rounded-xl border border-slate-200 bg-white p-6 sm:p-9" novalidate>
            @csrf

            <div id="wizard-error" class="{{ $errors->any() ? '' : 'hidden' }} mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                {{ $errors->first() }}
            </div>

            {{-- STEP 1: STUDENT DETAILS --}}
            <div id="wizard-step-1" class="space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="font-serif text-2xl font-semibold text-[#0F294A]">01. Student Details</h2>
                    <p class="mt-1 text-xs text-[#475569]">Enter official details as recorded on the student’s Birth Certificate or SEE Admit Card.</p>
                </div>

                <div class="space-y-5">
                    <div>
                        <label for="student-name" class="block text-xs font-semibold text-[#0F172A]">Student Full Name *</label>
                        <input id="student-name" name="student_name" type="text" required value="{{ old('student_name') }}" placeholder="e.g., Aarohi Kumari Chaudhary" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                    </div>

                    @php
                        $bsDefault = old('dob_bs', '2066-06-15');
                        $bsParts = explode('-', $bsDefault);
                        $bsY = $bsParts[0] ?? '2066';
                        $bsM = $bsParts[1] ?? '06';
                        $bsD = $bsParts[2] ?? '15';

                        $adDefault = old('dob_ad', '2009-10-01');
                        $adParts = explode('-', $adDefault);
                        $adY = $adParts[0] ?? '2009';
                        $adM = $adParts[1] ?? '10';
                        $adD = $adParts[2] ?? '01';

                        $bsMonthLabels = [
                            '01' => '01 · Baisakh', '02' => '02 · Jestha', '03' => '03 · Ashadh',
                            '04' => '04 · Shrawan', '05' => '05 · Bhadra', '06' => '06 · Ashwin',
                            '07' => '07 · Kartik', '08' => '08 · Mangsir', '09' => '09 · Poush',
                            '10' => '10 · Magh', '11' => '11 · Falgun', '12' => '12 · Chaitra',
                        ];
                        $adMonthLabels = [
                            '01' => '01 · Jan', '02' => '02 · Feb', '03' => '03 · Mar',
                            '04' => '04 · Apr', '05' => '05 · May', '06' => '06 · Jun',
                            '07' => '07 · Jul', '08' => '08 · Aug', '09' => '09 · Sep',
                            '10' => '10 · Oct', '11' => '11 · Nov', '12' => '12 · Dec',
                        ];
                    @endphp

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-[#0F172A]">Date of Birth (B.S.) *</label>
                            <input id="dob-bs" name="dob_bs" type="hidden" value="{{ $bsDefault }}" />
                            <div class="mt-1.5 grid grid-cols-3 gap-2">
                                <select id="dob-bs-year" onchange="syncDob('bs')" aria-label="BS Birth Year" class="rounded-lg border border-slate-200 bg-[#FAFAF8] px-2.5 py-2.5 font-mono text-xs font-medium text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none sm:text-sm">
                                    @for($y = 2083; $y >= 2055; $y--)
                                        <option value="{{ $y }}" {{ (string)$bsY === (string)$y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                                <select id="dob-bs-month" onchange="syncDob('bs')" aria-label="BS Birth Month" class="rounded-lg border border-slate-200 bg-[#FAFAF8] px-2.5 py-2.5 text-xs font-medium text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none sm:text-sm">
                                    @foreach($bsMonthLabels as $num => $label)
                                        <option value="{{ $num }}" {{ $bsM === $num ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <select id="dob-bs-day" onchange="syncDob('bs')" aria-label="BS Birth Day" class="rounded-lg border border-slate-200 bg-[#FAFAF8] px-2.5 py-2.5 font-mono text-xs font-medium text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none sm:text-sm">
                                    @for($d = 1; $d <= 32; $d++)
                                        @php $dd = str_pad((string)$d, 2, '0', STR_PAD_LEFT); @endphp
                                        <option value="{{ $dd }}" {{ $bsD === $dd ? 'selected' : '' }}>{{ $dd }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#0F172A]">Date of Birth (A.D.)</label>
                            <input id="dob-ad" name="dob_ad" type="hidden" value="{{ $adDefault }}" />
                            <div class="mt-1.5 grid grid-cols-3 gap-2">
                                <select id="dob-ad-year" onchange="syncDob('ad')" aria-label="AD Birth Year" class="rounded-lg border border-slate-200 bg-[#FAFAF8] px-2.5 py-2.5 font-mono text-xs font-medium text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none sm:text-sm">
                                    @for($y = 2026; $y >= 1998; $y--)
                                        <option value="{{ $y }}" {{ (string)$adY === (string)$y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                                <select id="dob-ad-month" onchange="syncDob('ad')" aria-label="AD Birth Month" class="rounded-lg border border-slate-200 bg-[#FAFAF8] px-2.5 py-2.5 text-xs font-medium text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none sm:text-sm">
                                    @foreach($adMonthLabels as $num => $label)
                                        <option value="{{ $num }}" {{ $adM === $num ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <select id="dob-ad-day" onchange="syncDob('ad')" aria-label="AD Birth Day" class="rounded-lg border border-slate-200 bg-[#FAFAF8] px-2.5 py-2.5 font-mono text-xs font-medium text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none sm:text-sm">
                                    @for($d = 1; $d <= 31; $d++)
                                        @php $dd = str_pad((string)$d, 2, '0', STR_PAD_LEFT); @endphp
                                        <option value="{{ $dd }}" {{ $adD === $dd ? 'selected' : '' }}>{{ $dd }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-[#0F172A]">Gender *</span>
                        <input type="hidden" id="gender-input" name="gender" value="{{ $selectedGender }}" />
                        <div class="mt-2 grid grid-cols-3 gap-3">
                            @foreach(['Male', 'Female', 'Other'] as $g)
                                <button type="button" onclick="selectGender('{{ $g }}')" id="gender-btn-{{ $g }}" class="gender-btn rounded-lg border px-4 py-2.5 text-sm font-medium transition-colors {{ $selectedGender === $g ? 'border-[#0F294A] bg-[#0F294A] text-white' : 'border-slate-200 bg-[#FAFAF8] text-[#475569] hover:border-slate-300' }}">
                                    {{ $g }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- STEP 2: ACADEMIC SELECTION --}}
            <div id="wizard-step-2" class="hidden space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="font-serif text-2xl font-semibold text-[#0F294A]">02. Academic Selection</h2>
                    <p class="mt-1 text-xs text-[#475569]">Choose the grade and stream for session 2082/83 along with prior academic records.</p>
                </div>

                <div>
                    <label for="applying-grade" class="block text-xs font-semibold text-[#0F172A]">Applying Grade (Nursery to Class 12) *</label>
                    <select id="applying-grade" name="applying_grade" onchange="handleGradeChange()" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm font-medium text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none">
                        @foreach($grades as $grade)
                            <option value="{{ $grade }}" {{ $selectedGrade === $grade ? 'selected' : '' }}>{{ $grade }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="stream-section">
                    <span class="block text-xs font-semibold text-[#0F172A]">Select Senior Secondary (+2) Stream *</span>
                    <input type="hidden" id="stream-input" name="stream" value="{{ $selectedStream ?: 'Science' }}" />
                    <div class="mt-2 grid gap-3 sm:grid-cols-3">
                        @foreach([
                            ['id' => 'Science', 'desc' => 'Physics, Chemistry, Bio / Math + CEE/IOE Prep'],
                            ['id' => 'Management', 'desc' => 'Accountancy, Economics, Finance & Computer'],
                            ['id' => 'Humanities', 'desc' => 'Sociology, Journalism, Law & Major English'],
                        ] as $st)
                            <button type="button" id="stream-btn-{{ $st['id'] }}" onclick="selectStream('{{ $st['id'] }}')" class="stream-btn rounded-xl border p-4 text-left transition-all border-slate-200 bg-[#FAFAF8] hover:border-slate-300">
                                <p class="font-serif text-base font-semibold text-[#0F294A]">+2 {{ $st['id'] }}</p>
                                <p class="mt-1 text-xs leading-snug text-[#475569]">{{ $st['desc'] }}</p>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="prev-school" class="block text-xs font-semibold text-[#0F172A]">
                            Previous School Name <span id="prev-school-req">*</span>
                        </label>
                        <input id="prev-school" name="previous_school" type="text" value="{{ old('previous_school') }}" placeholder="e.g., Shree Pashupati Secondary School, Lahan" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                    </div>
                    <div>
                        <label for="last-score" class="block text-xs font-semibold text-[#0F172A]">
                            Last GPA / Percentage <span id="last-score-req">*</span>
                        </label>
                        <input id="last-score" name="last_score" type="text" value="{{ old('last_score') }}" placeholder="e.g., 3.80 GPA (SEE)" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                    </div>
                </div>
            </div>

            {{-- STEP 3: GUARDIAN & CONTACT INFO --}}
            <div id="wizard-step-3" class="hidden space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="font-serif text-2xl font-semibold text-[#0F294A]">03. Guardian &amp; Contact Information</h2>
                    <p class="mt-1 text-xs text-[#475569]">Provide primary parent contact details and optional Siraha school bus transport preferences.</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="guardian-name" class="block text-xs font-semibold text-[#0F172A]">Parent / Guardian Full Name *</label>
                        <input id="guardian-name" name="guardian_name" type="text" required value="{{ old('guardian_name') }}" placeholder="e.g., Devendra Prasad Mahato" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                    </div>
                    <div>
                        <label for="guardian-rel" class="block text-xs font-semibold text-[#0F172A]">Relationship</label>
                        <select id="guardian-rel" name="guardian_relation" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none">
                            @foreach(['Father', 'Mother', 'Local Guardian'] as $rel)
                                <option value="{{ $rel }}" {{ old('guardian_relation', 'Father') === $rel ? 'selected' : '' }}>{{ $rel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="guardian-mobile" class="block text-xs font-semibold text-[#0F172A]">Mobile Number (Nepal) *</label>
                        <input id="guardian-mobile" name="mobile" type="tel" required value="{{ old('mobile') }}" placeholder="98428XXXXX" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 font-mono text-sm text-[#0F172A] tabular-nums focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                    </div>
                    <div>
                        <label for="address-ward" class="block text-xs font-semibold text-[#0F172A]">Municipality, Ward &amp; Address (Siraha) *</label>
                        <input id="address-ward" name="address_ward" type="text" required value="{{ old('address_ward') }}" placeholder="e.g., Lahan Municipality, Ward 7, Siraha" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-[#FAFAF8] p-5">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-[#0F294A]">School Bus Transport Required?</p>
                            <p class="text-xs text-[#475569]">GPS-monitored buses serve Lahan, Dhangadhimai, Golbazar, Mirchaiya &amp; Rupani.</p>
                        </div>
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input id="bus-required-checkbox" type="checkbox" name="bus_required" value="1" {{ $busRequiredOld ? 'checked' : '' }} onchange="toggleBusRouteSelect()" class="h-5 w-5 accent-[#D97706]" />
                            <span class="text-xs font-semibold text-[#0F294A]">Yes</span>
                        </label>
                    </div>

                    <div id="bus-route-box" class="{{ $busRequiredOld ? '' : 'hidden' }} mt-4 border-t border-slate-200 pt-4">
                        <label for="bus-route" class="block text-xs font-semibold text-[#0F172A]">Preferred Bus Route Corridor</label>
                        <select id="bus-route" name="bus_route" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:outline-none">
                            @foreach($busRoutes as $r)
                                @php $label = "{$r->code}: {$r->corridor}"; @endphp
                                <option value="{{ $label }}" {{ old('bus_route') === $label ? 'selected' : '' }}>{{ $label }} ({{ $r->coverage }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Wizard Footer --}}
            <div class="mt-8 flex items-center justify-between border-t border-slate-200 pt-6">
                <div>
                    <button type="button" id="btn-prev" onclick="prevStep()" class="hidden inline-flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-[#0F294A] hover:bg-slate-50">
                        ← Previous Step
                    </button>
                    <span id="step-counter-label" class="text-xs text-slate-500">Step 1 of 3</span>
                </div>

                <div>
                    <button type="button" id="btn-next" onclick="nextStep()" class="inline-flex items-center gap-2 rounded-lg bg-[#0F294A] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#173A66]">
                        Continue →
                    </button>
                    <button type="submit" id="btn-submit" class="hidden inline-flex items-center gap-2 rounded-lg bg-[#D97706] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                        Submit Admission Application
                    </button>
                </div>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
let currentStep = 1;

function showError(msg) {
    const box = document.getElementById('wizard-error');
    if (msg) {
        box.textContent = msg;
        box.classList.remove('hidden');
    } else {
        box.classList.add('hidden');
    }
}

function renderWizard() {
    [1, 2, 3].forEach(n => {
        document.getElementById(`wizard-step-${n}`).classList.toggle('hidden', n !== currentStep);

        const pill = document.getElementById(`step-pill-${n}`);
        const badge = document.getElementById(`step-badge-${n}`);
        pill.className = 'flex items-start gap-3 rounded-xl border p-3.5 text-left transition-colors';
        badge.className = 'flex h-7 w-7 shrink-0 items-center justify-center rounded-full font-mono text-xs font-semibold';

        if (n < currentStep) {
            pill.classList.add('border-emerald-200', 'bg-emerald-50/50');
            badge.classList.add('bg-emerald-600', 'text-white');
            badge.textContent = '✓';
        } else if (n === currentStep) {
            pill.classList.add('border-[#0F294A]', 'bg-[#0F294A]/5');
            badge.classList.add('bg-[#0F294A]', 'text-white');
            badge.textContent = `0${n}`;
        } else {
            pill.classList.add('border-slate-200', 'bg-[#FAFAF8]', 'opacity-65');
            badge.classList.add('bg-slate-200', 'text-slate-600');
            badge.textContent = `0${n}`;
        }
    });

    document.getElementById('wizard-progress-bar').style.width = `${(currentStep / 3) * 100}%`;
    document.getElementById('btn-prev').classList.toggle('hidden', currentStep === 1);
    document.getElementById('step-counter-label').classList.toggle('hidden', currentStep > 1);
    document.getElementById('btn-next').classList.toggle('hidden', currentStep === 3);
    document.getElementById('btn-submit').classList.toggle('hidden', currentStep !== 3);
}

function validateStep(step) {
    if (step === 1) {
        const name = document.getElementById('student-name').value.trim();
        const bs = document.getElementById('dob-bs').value.trim();
        const ad = document.getElementById('dob-ad').value.trim();
        if (!name) return showError('Please enter the student’s full name.'), false;
        if (!bs && !ad) return showError('Please provide the student’s date of birth (BS or AD).'), false;
    }
    if (step === 2) {
        const grade = document.getElementById('applying-grade').value;
        const isPlusTwo = grade.includes('Class 11') || grade.includes('Class 12');
        const isNursery = grade === 'Nursery';
        const stream = document.getElementById('stream-input').value;
        const prev = document.getElementById('prev-school').value.trim();
        const score = document.getElementById('last-score').value.trim();
        if (isPlusTwo && !stream) return showError('Please choose a +2 Stream (Science, Management, or Humanities).'), false;
        if (!isNursery && !prev) return showError('Please enter the student’s previous school name.'), false;
        if (!isNursery && !score) return showError('Please enter the student’s last exam GPA or percentage.'), false;
    }
    showError('');
    return true;
}

function nextStep() {
    if (validateStep(currentStep) && currentStep < 3) {
        currentStep++;
        renderWizard();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function prevStep() {
    if (currentStep > 1) {
        showError('');
        currentStep--;
        renderWizard();
    }
}

function jumpStep(target) {
    if (target < currentStep) {
        showError('');
        currentStep = target;
        renderWizard();
    }
}

function selectGender(g) {
    document.getElementById('gender-input').value = g;
    document.querySelectorAll('.gender-btn').forEach(btn => {
        const active = btn.id === `gender-btn-${g}`;
        btn.className = `gender-btn rounded-lg border px-4 py-2.5 text-sm font-medium transition-colors ${active ? 'border-[#0F294A] bg-[#0F294A] text-white' : 'border-slate-200 bg-[#FAFAF8] text-[#475569] hover:border-slate-300'}`;
    });
}

function selectStream(st) {
    document.getElementById('stream-input').value = st;
    document.querySelectorAll('.stream-btn').forEach(btn => {
        const active = btn.id === `stream-btn-${st}`;
        btn.className = `stream-btn rounded-xl border p-4 text-left transition-all ${active ? 'border-[#D97706] bg-amber-50/60 ring-1 ring-[#D97706]' : 'border-slate-200 bg-[#FAFAF8] hover:border-slate-300'}`;
    });
}

function handleGradeChange() {
    const grade = document.getElementById('applying-grade').value;
    const isPlusTwo = grade.includes('Class 11') || grade.includes('Class 12');
    const isNursery = grade === 'Nursery';
    document.getElementById('stream-section').classList.toggle('hidden', !isPlusTwo);
    if (!isPlusTwo) {
        document.getElementById('stream-input').value = '';
    } else if (!document.getElementById('stream-input').value) {
        selectStream('Science');
    }
    document.getElementById('prev-school-req').textContent = isNursery ? '(Optional)' : '*';
    document.getElementById('last-score-req').textContent = isNursery ? '(Optional)' : '*';
}

function syncDob(type) {
    const y = document.getElementById(`dob-${type}-year`).value;
    const m = document.getElementById(`dob-${type}-month`).value;
    const dSelect = document.getElementById(`dob-${type}-day`);

    if (type === 'ad') {
        const maxDays = new Date(parseInt(y, 10), parseInt(m, 10), 0).getDate();
        const currentDay = parseInt(dSelect.value, 10);
        Array.from(dSelect.options).forEach(opt => {
            opt.disabled = parseInt(opt.value, 10) > maxDays;
        });
        if (currentDay > maxDays) {
            dSelect.value = String(maxDays).padStart(2, '0');
        }
    }

    document.getElementById(`dob-${type}`).value = `${y}-${m}-${dSelect.value}`;
}

function toggleBusRouteSelect() {
    const checked = document.getElementById('bus-required-checkbox').checked;
    document.getElementById('bus-route-box').classList.toggle('hidden', !checked);
}

// Initialize
handleGradeChange();
selectStream(document.getElementById('stream-input').value || 'Science');
renderWizard();
</script>
@endpush

@extends('layouts.public')

@section('title', 'Application Confirmation · ' . $application->reference_id)

@section('content')
@php $info = config('school.info'); @endphp
<div class="bg-[#FAFAF8] py-12 lg:py-16">
    <div class="mx-auto max-w-3xl px-4 sm:px-6">
        <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-sm font-semibold text-emerald-700">
                <span>Application Submitted Successfully</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg bg-[#0F294A] px-4 py-2 text-xs font-semibold text-white hover:bg-[#173A66]">
                    Print Confirmation Slip
                </button>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b-2 border-[#0F294A] bg-[#0F294A] px-6 py-6 text-white sm:px-8">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-[11px] font-semibold tracking-widest text-amber-300 uppercase">Online Admission Confirmation · Session 2082/83</p>
                        <h1 class="mt-1 font-serif text-2xl font-semibold">{{ $info['name'] }}</h1>
                        <p class="mt-0.5 text-xs text-slate-300">{{ $info['address'] }} · {{ $info['phone_primary'] }}</p>
                    </div>
                    <div class="rounded-lg border border-amber-400/40 bg-white/10 px-4 py-2.5 text-left sm:text-right">
                        <p class="text-[11px] text-amber-200 uppercase">Reference ID</p>
                        <p class="font-mono text-lg font-bold tracking-wide text-white tabular-nums">{{ $application->reference_id }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                <div class="border-b border-slate-200 pb-6">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Applicant Name</p>
                        <h2 class="mt-0.5 font-serif text-2xl font-semibold text-[#0F294A]">{{ $application->student_name }}</h2>
                        <p class="mt-1 text-sm font-medium text-[#0F172A]">
                            Applying for: {{ $application->applying_grade }}{{ $application->stream ? ' · ' . $application->stream . ' Stream' : '' }}
                        </p>
                        <p class="mt-1 font-mono text-xs text-slate-500 tabular-nums">
                            Submitted: {{ $application->submitted_at_label }} · Status: {{ $application->status }}
                        </p>
                    </div>
                </div>

                <dl class="mt-6 grid gap-x-8 gap-y-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-slate-500">Date of Birth (BS / AD)</dt>
                        <dd class="mt-0.5 font-mono text-xs font-medium text-[#0F172A] tabular-nums">{{ $application->dob_bs }} BS / {{ $application->dob_ad }} AD</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Gender</dt>
                        <dd class="mt-0.5 font-medium text-[#0F172A]">{{ $application->gender }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Previous School</dt>
                        <dd class="mt-0.5 font-medium text-[#0F172A]">{{ $application->previous_school }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Last Exam Score / GPA</dt>
                        <dd class="mt-0.5 font-mono text-xs font-semibold text-[#0F294A] tabular-nums">{{ $application->last_score }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Parent / Guardian</dt>
                        <dd class="mt-0.5 font-medium text-[#0F172A]">{{ $application->guardian_name }} ({{ $application->guardian_relation }})</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Contact Mobile</dt>
                        <dd class="mt-0.5 font-mono text-xs font-medium text-[#0F172A] tabular-nums">{{ $application->mobile }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Residential Address (Siraha)</dt>
                        <dd class="mt-0.5 font-medium text-[#0F172A]">{{ $application->address_ward }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">School Bus Transport</dt>
                        <dd class="mt-0.5 font-medium text-[#0F172A]">{{ $application->bus_required ? "Required ({$application->bus_route})" : 'Not Required' }}</dd>
                    </div>
                </dl>

                <div class="mt-7 rounded-lg border border-slate-200 bg-[#FAFAF8] p-4 text-xs leading-relaxed text-[#475569]">
                    <p class="font-semibold text-[#0F294A]">Next Steps for Parents</p>
                    <p class="mt-1">
                        Please bring a printed copy or screenshot of Reference ID
                        <span class="font-mono font-semibold text-[#0F172A]">{{ $application->reference_id }}</span>
                        along with two passport photos and the previous academic marksheet / SEE Grade Sheet to our Lahan-5 Admissions Desk for entrance exam verification.
                    </p>
                </div>
            </div>
        </div>

        <div class="no-print mt-6 text-center">
            <a href="{{ route('apply') }}" class="text-sm font-semibold text-[#0F294A] underline-offset-4 hover:underline">
                Submit Another Student Application
            </a>
        </div>
    </div>
</div>
@endsection

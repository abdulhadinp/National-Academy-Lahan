@extends('layouts.public')

@section('title', 'Contact Us | National Academy, Lahan')

@section('content')
@php $info = config('school.info'); @endphp
<div class="bg-[#FAFAF8]">
    <section class="border-b border-slate-200 bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <p class="text-xs font-semibold tracking-widest text-[#D97706] uppercase">Lahan, Siraha Campus Office</p>
            <h1 class="mt-2 font-serif text-4xl font-semibold text-[#0F294A] sm:text-5xl">Contact Us</h1>
            <p class="mt-3 max-w-2xl text-base leading-relaxed text-[#475569]">
                Speak with our Admissions Desk, schedule a guided campus tour, or inquire about school bus routes and +2 scholarship assessments.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-xl border border-slate-200 bg-white p-7">
                    <h2 class="font-serif text-2xl font-semibold text-[#0F294A]">Administrative Office</h2>
                    <p class="mt-1 text-xs text-slate-500">Walk-in counseling available Sunday through Friday</p>

                    <dl class="mt-6 space-y-5 text-sm">
                        <div>
                            <dt class="font-semibold text-[#0F172A]">Campus Address</dt>
                            <dd class="mt-0.5 text-[#475569]">{{ $info['address'] }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-[#0F172A]">Cdm &amp; Mobile Numbers</dt>
                            <dd class="mt-0.5 space-y-1 text-[#475569] tabular-nums">
                                <p>Cdm:- {{ $info['cdm'] }}</p>
                                <p>Mobile:- <a href="tel:{{ $info['mobile_primary'] }}" class="hover:text-[#0F294A] hover:underline">{{ $info['mobile_primary'] }}</a>, <a href="tel:{{ $info['mobile_secondary'] }}" class="hover:text-[#0F294A] hover:underline">{{ $info['mobile_secondary'] }}</a></p>
                            </dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-[#0F172A]">Official Email</dt>
                            <dd class="mt-0.5"><a href="mailto:{{ $info['email'] }}" class="text-[#475569] hover:text-[#0F294A] hover:underline">{{ $info['email'] }}</a></dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-[#0F172A]">Website</dt>
                            <dd class="mt-0.5"><a href="{{ $info['website'] }}" target="_blank" rel="noreferrer" class="text-[#475569] hover:text-[#0F294A] hover:underline">nationalacademylahan.com.np</a></dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-[#0F172A]">Office Hours</dt>
                            <dd class="mt-0.5 text-[#475569]">{{ $info['office_hours'] }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200 bg-[#0F294A] text-white">
                    <div class="h-60 w-full bg-slate-200">
                        <iframe
                            title="National Academy, Lahan Location Map"
                            src="https://maps.google.com/maps?q={{ $info['map_lat'] }},{{ $info['map_lng'] }}&z=16&output=embed"
                            class="h-full w-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-4 text-xs">
                        <div>
                            <p class="font-semibold text-white">{{ $info['address'] }}</p>
                            <p class="mt-0.5 font-mono text-[11px] text-slate-300">{{ $info['map_dms'] }}</p>
                        </div>
                        <a href="https://www.google.com/maps?q={{ $info['map_lat'] }},{{ $info['map_lng'] }}" target="_blank" rel="noreferrer" class="rounded-lg bg-[#D97706] px-3 py-1.5 font-semibold text-white hover:bg-[#B45309] whitespace-nowrap">
                            Open in Maps
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-xl border border-slate-200 bg-white p-7 sm:p-9">
                    <h2 class="font-serif text-2xl font-semibold text-[#0F294A]">Send an Inquiry</h2>
                    <p class="mt-1.5 text-sm text-[#475569]">Our admissions coordinator will call or email you within one working day.</p>

                    @if(session('inquiry_ref'))
                        <div class="mt-8 rounded-xl border border-emerald-200 bg-emerald-50/70 p-7 text-center">
                            <h3 class="mt-3 font-serif text-2xl font-semibold text-[#0F294A]">Inquiry Received</h3>
                            <p class="mt-2 text-sm text-[#475569]">
                                Thank you for contacting National Academy, Lahan. Your reference ID is
                                <span class="font-mono font-semibold text-[#0F294A]">{{ session('inquiry_ref') }}</span>.
                                Our office team will respond shortly.
                            </p>
                            <a href="{{ route('contact') }}" class="mt-5 inline-block rounded-lg bg-[#0F294A] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#173A66]">
                                Send Another Message
                            </a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('contact.submit') }}" class="mt-6 space-y-5">
                            @csrf

                            @if($errors->any())
                                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-name" class="block text-xs font-semibold text-[#0F172A]">Full Name *</label>
                                    <input id="contact-name" name="name" type="text" required value="{{ old('name') }}" placeholder="e.g., Suresh Prasad Yadav" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                                </div>
                                <div>
                                    <label for="contact-phone" class="block text-xs font-semibold text-[#0F172A]">Mobile / Phone Number *</label>
                                    <input id="contact-phone" name="phone" type="tel" required value="{{ old('phone') }}" placeholder="e.g., 98428XXXXX" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-email" class="block text-xs font-semibold text-[#0F172A]">Email Address (Optional)</label>
                                    <input id="contact-email" name="email" type="email" value="{{ old('email') }}" placeholder="parent@example.com" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none" />
                                </div>
                                <div>
                                    <label for="contact-subject" class="block text-xs font-semibold text-[#0F172A]">Topic</label>
                                    <select id="contact-subject" name="subject" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none">
                                        @foreach(['Admissions & Scholarship Inquiry', '+2 Science / Management Counseling', 'School Bus Route Coverage', 'Campus Tour Request', 'General Administration'] as $opt)
                                            <option value="{{ $opt }}" {{ old('subject') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="contact-message" class="block text-xs font-semibold text-[#0F172A]">Your Message *</label>
                                <textarea id="contact-message" name="message" rows="5" required placeholder="Share your child's target grade, ward location, or any questions for our admissions team..." class="mt-1.5 w-full rounded-lg border border-slate-200 bg-[#FAFAF8] px-3.5 py-2.5 text-sm text-[#0F172A] focus:border-[#0F294A] focus:bg-white focus:outline-none">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#D97706] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#B45309]">
                                Submit Inquiry
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

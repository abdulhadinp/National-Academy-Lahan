@props([
    'src' => null,
    'alt' => '',
    'class' => '',
    'imgClass' => '',
    'fallbackTitle' => '',
    'fallbackSubtitle' => '',
    'variant' => 'campus',
])

@php
    $parts = array_values(array_filter(explode(' ', trim($fallbackTitle ?: $alt))));
    $initials = strtoupper(substr($parts[0] ?? 'N', 0, 1) . substr($parts[1] ?? '', 0, 1));
@endphp

@if(!$src)
    @if($variant === 'portrait')
        <div class="relative flex flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-[#0F294A] via-[#173A66] to-[#0B1E38] text-white {{ $class }}">
            <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(circle at 25% 20%, #D97706 0%, transparent 55%), radial-gradient(circle at 80% 85%, #94A3B8 0%, transparent 50%);"></div>
            <div class="relative z-10 flex flex-col items-center px-5 text-center">
                <div class="mb-3 flex h-20 w-20 items-center justify-center rounded-full border border-[#D97706]/45 bg-white/10 font-serif text-2xl font-semibold tracking-wide text-white">
                    {{ $initials ?: 'NA' }}
                </div>
                @if($fallbackTitle)
                    <p class="font-serif text-base font-medium text-white/95">{{ $fallbackTitle }}</p>
                @endif
                @if($fallbackSubtitle)
                    <p class="mt-1 text-xs tracking-wide text-amber-300/90">{{ $fallbackSubtitle }}</p>
                @endif
            </div>
        </div>
    @else
        <div class="relative flex flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-[#0F294A] to-[#1E3A5F] p-6 text-center text-white {{ $class }}">
            <p class="font-serif text-lg font-medium">{{ $fallbackTitle ?: $alt }}</p>
            @if($fallbackSubtitle)
                <p class="mt-1 text-xs text-slate-300">{{ $fallbackSubtitle }}</p>
            @endif
        </div>
    @endif
@else
    <div class="relative overflow-hidden bg-slate-100 {{ $class }}">
        <img src="{{ $src }}" alt="{{ $alt }}" class="h-full w-full object-cover {{ $imgClass }}" />
    </div>
@endif

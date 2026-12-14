<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'National Academy, Lahan | Nursery to Class 12, Siraha, Nepal')</title>
    <meta name="description" content="@yield('meta_description', 'National Academy, Lahan: Shaping tomorrow\'s leaders from Nursery to Class +2 (Science, Management & Humanities) in Siraha, Nepal.')" />
    <meta property="og:title" content="@yield('title', 'National Academy, Lahan | Nursery to Class 12')" />
    <meta property="og:description" content="Prestigious K-12 education in Lahan, Siraha, Nepal. Admissions open for 2082/83 from Nursery to Class 12." />
    <meta property="og:type" content="website" />
    <link rel="icon" type="image/png" href="{{ asset('images/school-logo.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAF8] text-[#0F172A] antialiased selection:bg-[#D97706]/20 selection:text-[#0F294A]">
    @yield('shell')

    @if(session('toast_success') || session('toast_info'))
        <div id="flash-toast" class="no-print fixed bottom-20 right-5 z-50 flex max-w-sm items-center gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-[#0F172A] shadow-lg">
            @if(session('toast_info'))
                <svg class="h-4 w-4 shrink-0 text-[#0F294A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <span class="flex-1 text-xs font-medium leading-snug">{{ session('toast_info') }}</span>
            @else
                <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span class="flex-1 text-xs font-medium leading-snug">{{ session('toast_success') }}</span>
            @endif
            <button type="button" onclick="this.parentElement.remove()" aria-label="Dismiss notification" class="text-slate-400 hover:text-slate-600">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @stack('scripts')
</body>
</html>

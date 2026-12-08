@php
    use App\Support\Website;

    // The public website's frame: SEO head, header and footer. Navigation
    // links come from the published pages, so new pages can be linked from
    // the menu without code changes.
    ['primaryBtn' => $primaryBtn, 'ghostBtn' => $ghostBtn] = Website::UI;
    $phone = $pharmacies[0]['phone'];
    $navPage = fn (string $type) => collect(Website::published())->firstWhere('type', $type);
    $nav = array_filter([
        ($p = $navPage('services')) ? [Website::url($p), 'Services'] : null,
        ($p = Website::findBySlug('service/travel-vaccines')) ? [Website::url($p), 'Travel Clinic'] : null,
        ($p = $navPage('about')) ? [Website::url($p), 'About'] : null,
        ($p = $navPage('contact')) ? [Website::url($p), 'Contact'] : null,
    ]);
    $preview ??= false;
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('patient.site.seo-head', ['page' => $page, 'preview' => $preview])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    @include('partials.tailwind-cdn')
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }
        .tab-btn[aria-selected="true"] { background: linear-gradient(to top, #002B56, #0070D5); color: #fff; }
        .slide { transition: opacity .6s ease; }
        /* Rich text from the page builder (Markdown). */
        .rich-text { color: #475569; line-height: 1.75; }
        .rich-text p { margin: 0 0 1rem; }
        .rich-text h1, .rich-text h2, .rich-text h3, .rich-text h4 { color: #023362; font-weight: 600; margin: 1.5rem 0 .75rem; }
        .rich-text h2 { font-size: 1.5rem; } .rich-text h3 { font-size: 1.25rem; }
        .rich-text a { color: #0070D5; text-decoration: underline; }
        .rich-text ul { list-style: disc; padding-left: 1.25rem; margin: 0 0 1rem; }
        .rich-text ol { list-style: decimal; padding-left: 1.25rem; margin: 0 0 1rem; }
        .rich-text strong { color: #023362; }
    </style>
</head>
<body class="bg-white text-[#023362]">
    @unless ($preview)
        @include('partials.preview-bar', ['current' => 'patient'])
    @endunless
    @if ($preview)
        <div class="sticky top-0 z-50 bg-amber-400 px-5 py-2 text-center text-sm font-semibold text-amber-950">
            Preview{{ $page['status'] === 'draft' ? ' of a draft' : '' }}: not visible to the public until it is published.
        </div>
    @endif

    {{-- Contact strip --}}
    <div class="border-b border-slate-100 bg-[#F6F8FB] text-xs text-slate-600">
        <div class="mx-auto flex max-w-[1240px] items-center justify-between px-5 py-2">
            <div class="flex items-center gap-5">
                <a href="tel:{{ str_replace(' ', '', $phone) }}" class="flex items-center gap-1.5 hover:text-[#0070D5]"><i data-lucide="phone" class="h-3.5 w-3.5"></i>{{ $phone }}</a>
                <a href="mailto:{{ Website::EMAIL }}" class="hidden items-center gap-1.5 hover:text-[#0070D5] sm:flex"><i data-lucide="mail" class="h-3.5 w-3.5"></i>{{ Website::EMAIL }}</a>
            </div>
            <p class="flex items-center gap-1.5"><i data-lucide="clock-3" class="h-3.5 w-3.5"></i>Open Mon - Fri 9:00 am - 6:30 pm, Sat 9:00 am - 1:00 pm</p>
        </div>
    </div>

    {{-- Header --}}
    <header class="sticky {{ $preview ? 'top-9' : 'top-0' }} z-40 border-b border-slate-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-[1240px] items-center justify-between gap-6 px-5 py-3">
            <a href="{{ route('website') }}" class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-t from-[#002B56] to-[#0070D5] text-lg font-bold text-white">C</span>
                <span class="leading-tight">
                    <span class="block text-xl font-semibold text-[#0070D5]">Champion</span>
                    <span class="block text-[10px] uppercase tracking-[0.25em] text-slate-500">Pharmacy</span>
                </span>
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium lg:flex">
                @foreach ($nav as [$href, $label])
                    <a href="{{ $href }}" class="hover:text-[#0070D5]">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-3">
                <a href="{{ route('website') }}#branches" class="{{ $ghostBtn }} hidden !py-2.5 sm:inline-flex">Store Finder</a>
                <a href="{{ Website::bookUrl() }}" class="{{ $primaryBtn }} !py-2.5">Book Appointment</a>
            </div>
        </div>
    </header>

    <main id="top">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#001B36] text-white/75">
        <div class="mx-auto grid max-w-[1240px] gap-10 px-5 py-14 md:grid-cols-4">
            <div class="md:col-span-2">
                <p class="text-xl font-semibold text-white">Champion Pharmacy</p>
                <p class="mt-3 max-w-[360px] text-sm">Your healthcare partner for NHS and private services across London.</p>
            </div>
            <div class="text-sm">
                <p class="font-semibold text-white">Explore</p>
                <ul class="mt-3 space-y-2">
                    @foreach (Website::published() as $link)
                        @continue($link['type'] === 'home')
                        <li><a href="{{ Website::url($link) }}" class="hover:text-white">{{ $link['title'] }}</a></li>
                    @endforeach
                    <li><a href="{{ Website::bookUrl() }}" class="hover:text-white">Book Appointment</a></li>
                </ul>
            </div>
            <div class="text-sm">
                <p class="font-semibold text-white">Contact</p>
                <ul class="mt-3 space-y-2">
                    <li>{{ $phone }}</li>
                    <li>{{ Website::EMAIL }}</li>
                    <li>{{ $pharmacies[0]['address'] }}</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-[1240px] flex-wrap items-center justify-between gap-4 px-5 py-5 text-xs">
                <p>&copy; {{ now()->year }} Champion Pharmacy. All rights reserved.</p>
                <p class="flex items-center gap-2">Powered by <img src="{{ asset('assets/web/images/appntap-logo-big-coloured.svg') }}" alt="APP&amp;TAP" class="h-7 rounded bg-white px-1.5 py-0.5"></p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) { lucide.createIcons(); }
    </script>
    @stack('scripts')
</body>
</html>

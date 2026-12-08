@php
    // The website's home page (the preview's Patient tab): the template's own
    // sections around the hero, whose heading and intro come from the Home page
    // in Manage Website > Website Pages, and any blocks added to it there.
    // Every "Book" leads to the booking page; a service's own button
    // pre-selects that service there.
    use App\Support\Website;

    ['primaryBtn' => $primaryBtn, 'ghostBtn' => $ghostBtn, 'eyebrow' => $eyebrow] = Website::UI;
    $book = fn (?string $service = null) => Website::bookUrl($service ? ($serviceIds[$service] ?? null) : null);
    // A service card links to its page on the website when one is published.
    $servicePageFor = fn (string $title) => collect(Website::servicePages())->first(fn ($p) => str_contains(strtolower($p['title']), strtolower($title)) || str_contains(strtolower($title), strtolower($p['title'])));

    $slides = [
        ['title' => 'Travel Clinic', 'text' => 'Vaccinations, antimalarials and tailored advice so you are ready for safe, healthy travel.', 'service' => 'Japanese Encephalitis Vaccination', 'from' => '#0070D5', 'to' => '#002B56', 'icon' => 'plane'],
        ['title' => 'Weight Management', 'text' => 'A private, pharmacist-led programme pairing expert support with safe medication options.', 'service' => 'Weight Loss & Management', 'from' => '#0EA5A4', 'to' => '#0B4A6F', 'icon' => 'scale'],
        ['title' => 'HPV Vaccination', 'text' => 'Protection against the HPV types linked to most cervical and genital cancers, for ages 12 and up.', 'service' => 'HPV Vaccination Service', 'from' => '#6366F1', 'to' => '#1E1B4B', 'icon' => 'shield-check'],
    ];

    $trust = [['badge-check', 'GPhC Registered Pharmacy'], ['lock', 'Secure Online Prescriptions'], ['clock-3', 'Same-Day Service Available'], ['truck', 'Community Medicine Delivery'], ['users', 'Expert Clinical Team']];

    $hub = [
        'Prescriptions' => ['intro' => 'New medicines, repeats and home delivery, all handled for you.', 'cards' => [
            ['file-text', 'Private Prescriptions', 'Quick dispensing of private prescriptions, with access to a wide range of suppliers.', null],
            ['repeat', 'Repeat Dispensing', 'Your regular long-term medicines, prepared on schedule.', null],
            ['refresh-ccw', 'Repeat Prescriptions', 'We order and track your repeats so you never run short.', null],
            ['truck', 'Home Delivery', 'Medicines delivered to your door from your local branch.', null],
            ['home', 'Care Home Medication', 'Supply and management of medication for care homes.', null],
        ]],
        'Pharmacy First' => ['intro' => 'Treatment for common conditions without waiting for a GP appointment.', 'cards' => [
            ['bug', 'Insect Bite', 'Assessment and treatment of infected insect bites.', 'Insect Bite'],
            ['droplets', 'Urinary Tract Infection', 'Fast advice and, where suitable, antibiotics for uncomplicated UTIs.', 'Urinary Tract Infection'],
            ['mic-off', 'Sore Throat', 'Relief and treatment for sore throats, including antibiotics when needed.', 'Sore throat'],
            ['ear', 'Acute Otitis Media', 'Middle ear infection care for children and adults.', 'Acute otitis Media'],
            ['wind', 'Sinusitis', 'Treatment for sinus infections and the pain and pressure they bring.', 'Sinusitis'],
            ['sparkles', 'Impetigo', 'Expert treatment for this common skin infection.', 'Impetigo'],
            ['activity', 'Shingles', 'Prompt assessment and antiviral treatment for adults.', 'Shingles'],
        ]],
        'NHS Services' => ['intro' => 'Accessible care in the community, commissioned by the NHS.', 'cards' => [
            ['heart-pulse', 'Blood Pressure Checks', 'Quick, accurate checks with clear advice on next steps.', 'Minor Ailment Service'],
            ['pill', 'Contraception Service', 'Start or continue your oral contraceptive pill with a pharmacist.', 'Minor Ailment Service'],
            ['syringe', 'Flu Vaccination', 'Seasonal flu jabs for eligible adults, often same day.', 'Chickenpox Vaccination'],
            ['stethoscope', 'Minor Ailment Service', 'Advice and treatment for everyday health concerns.', 'Minor Ailment Service'],
        ]],
        'Private Healthcare' => ['intro' => 'Private clinics led by our independent prescribers.', 'cards' => [
            ['shield-check', 'HPV Vaccination', 'A course of HPV vaccine for eligible patients aged 12 and over.', 'HPV Vaccination Service'],
            ['scale', 'Weight Management', 'Medically supported weight loss with regular check-ins.', 'Weight Loss & Management'],
            ['baby', 'Chickenpox Vaccination', 'Two-dose chickenpox protection for children and adults.', 'Chickenpox Vaccination'],
            ['scissors', 'Skin Tag Removal', 'Quick, safe removal of skin tags in a private room.', 'Skin Tag Removal Service'],
        ]],
    ];

    $travel = ['Typhoid & Hepatitis A / B', 'Rabies', 'Japanese Encephalitis', 'Cholera (Oral)', 'Malaria Prevention (Antimalarials)', 'Diphtheria, Tetanus & Polio'];
    $regions = ['Africa', 'South East Asia', 'South America', 'Middle East', 'Caribbean', 'Far East'];
    $hours = [['Mon - Fri', '9:00 am - 6:30 pm'], ['Saturday', '9:00 am - 1:00 pm'], ['Sunday', 'Closed']];
@endphp

@extends('patient.site.layout')

@section('content')
        {{-- Hero --}}
        <section class="relative overflow-hidden">
            <div class="pointer-events-none absolute -right-40 -top-40 h-[520px] w-[520px] rounded-full bg-[#E6F1FB]"></div>
            <div class="relative mx-auto grid max-w-[1240px] items-center gap-12 px-5 py-16 lg:grid-cols-2 lg:py-24">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-md border border-[#B1CDE7] bg-white px-2 py-1 text-xs text-slate-600">
                        <span class="rounded bg-[#005EB8] px-1.5 py-0.5 text-[10px] font-bold italic text-white">NHS</span> Providing NHS services
                    </span>
                    @php
                        $h1 = e($page['heading'] ?: $page['title']);
                        if ($page['highlight'] !== '' && str_contains($page['heading'], $page['highlight'])) {
                            $h1 = str_replace(e($page['highlight']), '<span class="text-[#0070D5]">'.e($page['highlight']).'</span>', $h1);
                        }
                    @endphp
                    <h1 class="font-display mt-6 text-5xl leading-[1.05] sm:text-6xl">{!! $h1 !!}</h1>
                    <p class="mt-6 max-w-[480px] text-[15px] leading-relaxed text-slate-600">{{ $page['summary'] }}</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ $book() }}" class="{{ $primaryBtn }}">Book Appointment <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                        <a href="#services" class="{{ $ghostBtn }}">Order Prescription</a>
                    </div>
                    <dl class="mt-10 grid max-w-[480px] grid-cols-3 gap-6 border-t border-slate-200 pt-6">
                        @foreach ([[count($pharmacies), 'Pharmacy Branches'], ['2009', 'Established'], ['40k+', 'Prescriptions filled / month']] as [$value, $label])
                            <div>
                                <dt class="font-display text-3xl text-[#0070D5]">{{ $value }}</dt>
                                <dd class="mt-1 text-xs text-slate-500">{{ $label }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                {{-- Feature slider --}}
                <div class="relative">
                    <div class="relative h-[420px] overflow-hidden rounded-3xl shadow-2xl" id="heroSlider">
                        @foreach ($slides as $slide)
                            <article class="slide absolute inset-0 flex flex-col justify-end p-8 text-white {{ $loop->first ? 'opacity-100' : 'pointer-events-none opacity-0' }}" style="background: radial-gradient(circle at 75% 25%, rgba(255,255,255,.22), transparent 45%), linear-gradient(140deg, {{ $slide['from'] }}, {{ $slide['to'] }});" data-slide>
                                <i data-lucide="{{ $slide['icon'] }}" class="absolute right-10 top-10 h-32 w-32 text-white/20"></i>
                                <h2 class="font-display text-3xl">{{ $slide['title'] }}</h2>
                                <p class="mt-3 max-w-[380px] text-sm leading-relaxed text-white/85">{{ $slide['text'] }}</p>
                                <a href="{{ $book($slide['service']) }}" class="mt-6 inline-flex w-fit items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-[#023362]">Book now <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                            </article>
                        @endforeach
                        <div class="absolute bottom-6 right-8 flex gap-1.5">
                            @foreach ($slides as $slide)
                                <button type="button" data-dot="{{ $loop->index }}" class="h-1.5 rounded-full bg-white/50 transition-all {{ $loop->first ? 'w-6 !bg-white' : 'w-1.5' }}" aria-label="Show {{ $slide['title'] }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Trust strip --}}
        <div class="bg-gradient-to-r from-[#0070D5] to-[#0059ac] text-white">
            <div class="mx-auto flex max-w-[1240px] flex-wrap items-center justify-center gap-x-10 gap-y-3 px-5 py-3 text-xs font-medium">
                @foreach ($trust as [$icon, $label])
                    <span class="flex items-center gap-2"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i>{{ $label }}</span>
                @endforeach
            </div>
        </div>

        {{-- Services hub --}}
        <section id="services" class="relative overflow-hidden bg-gradient-to-br from-[#002B56] to-[#0B4A6F] py-20 text-white">
            <div class="pointer-events-none absolute -right-32 top-10 h-96 w-96 rounded-full bg-white/5"></div>
            <div class="relative mx-auto max-w-[1240px] px-5">
                <div class="text-center">
                    <span class="{{ $eyebrow }}">Services hub</span>
                    <h2 class="font-display mt-4 text-4xl">Care Beyond Prescriptions</h2>
                    <p class="mx-auto mt-4 max-w-[620px] text-sm text-white/75">As an NHS community pharmacy we offer national and locally commissioned services alongside our private clinics.</p>
                </div>
                <div class="mx-auto mt-8 flex w-fit flex-wrap justify-center gap-1 rounded-full bg-white p-1" role="tablist">
                    @foreach ($hub as $tab => $content)
                        <button type="button" class="tab-btn rounded-full px-5 py-2 text-xs font-semibold text-slate-600" role="tab" data-tab="{{ $tab }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $tab }}</button>
                    @endforeach
                </div>
                @foreach ($hub as $tab => $content)
                    <div data-panel="{{ $tab }}" class="{{ $loop->first ? '' : 'hidden' }}">
                        <p class="mt-8 text-center text-sm text-white/75">{{ $content['intro'] }}</p>
                        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($content['cards'] as [$icon, $title, $text, $service])
                                <article class="flex flex-col rounded-2xl bg-white p-6 text-[#023362] shadow-lg">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#E6F1FB] text-[#0070D5]"><i data-lucide="{{ $icon }}" class="h-5 w-5"></i></span>
                                    <h3 class="mt-4 font-semibold">{{ $title }}</h3>
                                    <p class="mt-2 flex-1 text-sm text-slate-500">{{ $text }}</p>
                                    <div class="mt-4 flex flex-wrap gap-4">
                                        @if ($sp = $servicePageFor($title))
                                            <a href="{{ Website::url($sp) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-[#023362] hover:text-[#0070D5]">Learn more</a>
                                        @endif
                                        @if ($service)
                                            <a href="{{ $book($service) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-[#0070D5]">Book now <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Why choose us --}}
        <section id="about" class="py-20">
            <div class="mx-auto grid max-w-[1240px] items-center gap-14 px-5 lg:grid-cols-2">
                <div class="relative">
                    <div class="flex h-[340px] flex-col items-center justify-center rounded-3xl bg-gradient-to-br from-[#002B56] to-[#0B4A6F] text-center text-white">
                        <p class="font-display text-7xl text-[#4FB3FF]">{{ count($pharmacies) }}</p>
                        <p class="mt-2 text-sm text-white/80">Branches across London<br>serving local communities</p>
                    </div>
                    <div class="absolute -bottom-6 right-6 rounded-2xl bg-white px-5 py-4 shadow-xl">
                        <p class="flex items-center gap-1 text-2xl font-semibold text-[#0070D5]"><i data-lucide="star" class="h-5 w-5 fill-current"></i>4.9</p>
                        <p class="text-xs text-slate-500">Patient satisfaction</p>
                    </div>
                </div>
                <div>
                    <span class="{{ $eyebrow }}">Why choose us</span>
                    <h2 class="font-display mt-4 text-4xl leading-tight">Convenience Delivered<br>Through Innovation</h2>
                    <p class="mt-4 text-sm text-slate-600">Good healthcare should be easy to reach. Our pharmacies combine clinical expertise with genuine care for the community.</p>
                    <div class="mt-8 space-y-6">
                        @foreach ([['file-check', 'NHS & Private Prescriptions', 'We dispense NHS and private prescriptions, sourcing what you need quickly.'], ['truck', 'Community Delivery Service', 'Medicines delivered to your home from most of our branches.'], ['calendar-check', 'Book Online in Minutes', 'Choose a service, a branch and a time that suits you, online.']] as [$icon, $title, $text])
                            <div class="flex gap-4">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E6F1FB] text-[#0070D5]"><i data-lucide="{{ $icon }}" class="h-5 w-5"></i></span>
                                <div>
                                    <h3 class="font-semibold">{{ $title }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ $text }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Travel clinic --}}
        <section id="travel" class="relative overflow-hidden bg-gradient-to-br from-[#002B56] to-[#0B4A6F] py-20 text-white">
            <div class="mx-auto grid max-w-[1240px] items-center gap-14 px-5 lg:grid-cols-2">
                <div>
                    <span class="{{ $eyebrow }}">Travel clinic</span>
                    <h2 class="font-display mt-4 text-4xl leading-tight">Fully Prepared for Healthy<br>Travels Abroad</h2>
                    <p class="mt-4 text-sm text-white/75">Our pharmacists review your itinerary and health history to recommend exactly the vaccinations and antimalarials you need.</p>
                    <ul class="mt-6 space-y-2.5">
                        @foreach ($travel as $item)
                            <li class="flex items-center gap-3 rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm"><span class="h-1.5 w-1.5 rounded-full bg-[#4FB3FF]"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ $book('Japanese Encephalitis Vaccination') }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-[#023362]">Book Travel Consultation <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-8 text-center">
                    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full border border-white/20"><i data-lucide="globe" class="h-10 w-10 text-[#4FB3FF]"></i></span>
                    <h3 class="mt-5 text-lg font-semibold">Destination Health Advice</h3>
                    <p class="mt-2 text-sm text-white/70">Guidance for every corner of the world, from tropical destinations to high-altitude adventures.</p>
                    <div class="mt-6 grid grid-cols-2 gap-2.5">
                        @foreach ($regions as $region)
                            <span class="rounded-md bg-white/10 px-3 py-2 text-xs">{{ $region }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Branches --}}
        <section id="branches" class="bg-[#F6F8FB] py-20">
            <div class="mx-auto max-w-[1240px] px-5">
                <div class="text-center">
                    <span class="{{ $eyebrow }}">Store finder</span>
                    <h2 class="font-display mt-4 text-4xl">Find Your Nearest Branch</h2>
                </div>
                <div class="mt-10 grid gap-6 md:grid-cols-2">
                    @foreach ($pharmacies as $pharmacy)
                        <article class="rounded-2xl bg-white p-7 shadow-sm">
                            <h3 class="text-lg font-semibold">{{ $pharmacy['name'] }}</h3>
                            <p class="mt-2 flex items-start gap-2 text-sm text-slate-600"><i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-[#0070D5]"></i>{{ $pharmacy['address'] }}</p>
                            <p class="mt-1 flex items-center gap-2 text-sm text-slate-600"><i data-lucide="phone" class="h-4 w-4 text-[#0070D5]"></i>{{ $pharmacy['phone'] }}</p>
                            <dl class="mt-4 grid grid-cols-2 gap-y-1 border-t border-slate-100 pt-4 text-sm">
                                @foreach ($hours as [$days, $time])
                                    <dt class="text-slate-500">{{ $days }}</dt><dd class="text-right font-medium">{{ $time }}</dd>
                                @endforeach
                            </dl>
                            <a href="{{ $book() }}" class="{{ $primaryBtn }} mt-6 !py-2.5">Book at this branch</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        @if ($page['blocks'])
            <section class="py-16">
                <div class="mx-auto max-w-[900px] px-5">
                    @include('patient.site.blocks', ['blocks' => $page['blocks']])
                </div>
            </section>
        @endif

        {{-- Call to action --}}
        <section class="py-16">
            <div class="mx-auto flex max-w-[1240px] flex-col items-center justify-between gap-6 rounded-3xl bg-gradient-to-r from-[#0070D5] to-[#002B56] px-8 py-12 text-white md:flex-row md:px-14">
                <div>
                    <h2 class="font-display text-3xl">Book an appointment online</h2>
                    <p class="mt-2 text-sm text-white/80">Pick a service, a branch and a time in a few clicks. No account needed.</p>
                </div>
                <a href="{{ $book() }}" class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-[#023362]">Book Appointment <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
            </div>
        </section>
@endsection

@push('scripts')
    <script>
        // Hero slider: auto-advances, dots jump to a slide.
        (function () {
            const slides = [...document.querySelectorAll('[data-slide]')];
            const dots = [...document.querySelectorAll('[data-dot]')];
            let current = 0;
            const show = (index) => {
                current = (index + slides.length) % slides.length;
                slides.forEach((s, i) => { s.classList.toggle('opacity-0', i !== current); s.classList.toggle('pointer-events-none', i !== current); });
                dots.forEach((d, i) => { d.classList.toggle('w-6', i === current); d.classList.toggle('!bg-white', i === current); d.classList.toggle('w-1.5', i !== current); });
            };
            dots.forEach((d, i) => d.addEventListener('click', () => show(i)));
            setInterval(() => show(current + 1), 5000);
        })();

        // Services hub tabs (also opened from the header's Private Clinic link).
        (function () {
            const select = (name) => {
                document.querySelectorAll('[data-tab]').forEach((b) => b.setAttribute('aria-selected', b.dataset.tab === name ? 'true' : 'false'));
                document.querySelectorAll('[data-panel]').forEach((p) => p.classList.toggle('hidden', p.dataset.panel !== name));
            };
            document.querySelectorAll('[data-tab]').forEach((b) => b.addEventListener('click', () => select(b.dataset.tab)));
            document.querySelectorAll('[data-open-tab]').forEach((a) => a.addEventListener('click', () => select(a.dataset.openTab)));
        })();
    </script>
@endpush

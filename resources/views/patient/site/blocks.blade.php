@php
    use App\Support\PatientBooking;
    use App\Support\Website;

    // Renders page-builder blocks on the public site.
    ['primaryBtn' => $primaryBtn] = Website::UI;
    $hours = [['Mon - Fri', '9:00 am - 6:30 pm'], ['Saturday', '9:00 am - 1:00 pm'], ['Sunday', 'Closed']];
    $headingClass = [2 => 'font-display text-3xl', 3 => 'text-xl font-semibold', 4 => 'text-lg font-semibold'];
    $bookingServiceId ??= null;
@endphp
<div class="space-y-8">
    @foreach ($blocks as $block)
        @switch($block['type'])
            @case('heading')
                @php $level = min(max((int) $block['level'], 1), 4); @endphp
                <h{{ $level }} class="{{ $headingClass[$level] ?? 'font-display text-4xl' }} text-[#023362]">{{ $block['text'] }}</h{{ $level }}>
                @break

            @case('text')
                <div class="rich-text">{!! Website::markdown($block['body']) !!}</div>
                @break

            @case('image')
                @if ($block['src'])
                    <figure>
                        <img src="{{ $block['src'] }}" alt="{{ $block['alt'] }}" class="w-full rounded-2xl object-cover" loading="lazy">
                        @if ($block['caption'])
                            <figcaption class="mt-2 text-center text-sm text-slate-500">{{ $block['caption'] }}</figcaption>
                        @endif
                    </figure>
                @endif
                @break

            @case('list')
                <div>
                    @if ($block['title'])
                        <p class="mb-3 font-semibold">{{ $block['title'] }}</p>
                    @endif
                    <ul class="grid gap-3 sm:grid-cols-2">
                        @foreach ($block['items'] as $item)
                            <li class="flex items-start gap-3 rounded-xl bg-[#F6F8FB] px-4 py-3 text-sm text-slate-700"><i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-[#0070D5]"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                @break

            @case('faq')
                <div>
                    @if ($block['heading'] ?? '')
                        <h2 class="font-display mb-4 text-3xl">{{ $block['heading'] }}</h2>
                    @endif
                    <div class="divide-y divide-slate-200 rounded-2xl border border-slate-200">
                        @foreach ($block['items'] as $faq)
                            <details class="group px-5 py-4">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-medium">{{ $faq['question'] }}<i data-lucide="chevron-down" class="h-4 w-4 shrink-0 transition group-open:rotate-180"></i></summary>
                                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $faq['answer'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>
                @break

            @case('cta')
                <div class="flex flex-col items-start justify-between gap-6 rounded-3xl bg-gradient-to-r from-[#0070D5] to-[#002B56] px-8 py-10 text-white md:flex-row md:items-center">
                    <div>
                        <h2 class="font-display text-3xl">{{ $block['heading'] }}</h2>
                        @if ($block['text'])
                            <p class="mt-2 text-sm text-white/80">{{ $block['text'] }}</p>
                        @endif
                    </div>
                    <a href="{{ $block['link'] ?: Website::bookUrl($bookingServiceId) }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-[#023362]">{{ $block['button'] ?: 'Book Appointment' }} <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                </div>
                @break

            @case('services')
                <div>
                    @if ($block['heading'] ?? '')
                        <h2 class="font-display mb-6 text-3xl">{{ $block['heading'] }}</h2>
                    @endif
                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach (Website::servicePages() as $service)
                            <a href="{{ Website::url($service) }}" class="group rounded-2xl border border-slate-200 p-6 transition hover:border-[#0070D5] hover:shadow-lg">
                                <h3 class="font-semibold group-hover:text-[#0070D5]">{{ $service['title'] }}</h3>
                                <p class="mt-2 text-sm text-slate-500">{{ $service['summary'] }}</p>
                                <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-[#0070D5]">Learn more <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
                            </a>
                        @endforeach
                    </div>
                </div>
                @break

            @case('branches')
                <div>
                    @if ($block['heading'] ?? '')
                        <h2 class="font-display mb-6 text-3xl">{{ $block['heading'] }}</h2>
                    @endif
                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach (PatientBooking::pharmacies() as $pharmacy)
                            <article class="rounded-2xl bg-[#F6F8FB] p-7">
                                <h3 class="text-lg font-semibold">{{ $pharmacy['name'] }}</h3>
                                <p class="mt-2 flex items-start gap-2 text-sm text-slate-600"><i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-[#0070D5]"></i>{{ $pharmacy['address'] }}</p>
                                <p class="mt-1 flex items-center gap-2 text-sm text-slate-600"><i data-lucide="phone" class="h-4 w-4 text-[#0070D5]"></i>{{ $pharmacy['phone'] }}</p>
                                <dl class="mt-4 grid grid-cols-2 gap-y-1 border-t border-slate-200 pt-4 text-sm">
                                    @foreach ($hours as [$days, $time])
                                        <dt class="text-slate-500">{{ $days }}</dt><dd class="text-right font-medium">{{ $time }}</dd>
                                    @endforeach
                                </dl>
                                <a href="{{ Website::bookUrl() }}" class="{{ $primaryBtn }} mt-6 !py-2.5">Book at this branch</a>
                            </article>
                        @endforeach
                    </div>
                </div>
                @break
        @endswitch
    @endforeach
</div>

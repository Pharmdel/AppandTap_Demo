@php
    use App\Support\Website;

    // Any page built in Manage Website > Website Pages other than the home page:
    // a header with breadcrumbs, the H1 and summary, then the page's blocks.
    ['primaryBtn' => $primaryBtn, 'eyebrow' => $eyebrow] = Website::UI;
    $servicesPage = Website::findBySlug('services');
    $eyebrowText = Website::TYPES[$page['type']] === 'Service page' ? 'Our services' : Website::TYPES[$page['type']];
@endphp

@extends('patient.site.layout')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-[#F2F8FE] to-white">
        <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-[#E6F1FB]"></div>
        <div class="relative mx-auto grid max-w-[1240px] items-center gap-10 px-5 py-14 {{ $page['hero_image'] ? 'lg:grid-cols-2' : '' }}">
            <div>
                <nav aria-label="Breadcrumb" class="mb-5 text-xs text-slate-500">
                    <a href="{{ route('website') }}" class="hover:text-[#0070D5]">Home</a>
                    @if ($page['type'] === 'service' && $servicesPage)
                        <span class="mx-1.5">/</span><a href="{{ Website::url($servicesPage) }}" class="hover:text-[#0070D5]">{{ $servicesPage['title'] }}</a>
                    @endif
                    <span class="mx-1.5">/</span><span class="text-[#023362]">{{ $page['title'] }}</span>
                </nav>
                <span class="{{ $eyebrow }}">{{ $eyebrowText }}</span>
                <h1 class="font-display mt-4 text-4xl leading-tight sm:text-5xl">{{ $page['heading'] ?: $page['title'] }}</h1>
                @if ($page['summary'])
                    <p class="mt-5 max-w-[640px] text-[15px] leading-relaxed text-slate-600">{{ $page['summary'] }}</p>
                @endif
                @if ($page['type'] === 'service')
                    <a href="{{ Website::bookUrl($page['service_id']) }}" class="{{ $primaryBtn }} mt-8">Book Appointment <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                @endif
            </div>
            @if ($page['hero_image'])
                <img src="{{ $page['hero_image'] }}" alt="{{ $page['hero_image_alt'] }}" class="max-h-[360px] w-full rounded-3xl object-cover shadow-xl">
            @endif
        </div>
    </section>

    <section class="py-14">
        <div class="mx-auto max-w-[900px] px-5">
            @include('patient.site.blocks', ['blocks' => $page['blocks'], 'bookingServiceId' => $page['service_id']])
        </div>
    </section>
@endsection

@extends('layouts.pharmacy')

@php
    use App\Support\Website;

    // Manage Website > SEO Management: the website's SEO at a glance. Every
    // page is listed, including ones created later in Website Pages.
    $th = 'px-4 py-3 text-xs font-medium text-grayish-blue';
    $td = 'px-4 py-3 text-sm text-twilight-blue align-middle';
    $bar = ['good' => 'bg-[#1E7B3C]', 'warn' => 'bg-[#E59A1B]', 'poor' => 'bg-[#C0392B]'];
    $cards = [
        ['Total pages', $summary['total'], 'files', 'text-[#0070D5] bg-[#E6F1FB]', 'all'],
        ['SEO metadata configured', $summary['with_meta'], 'check-circle-2', 'text-[#1E7B3C] bg-[#E7F6EC]', 'all'],
        ['Missing SEO information', $summary['missing'], 'alert-circle', 'text-[#B25E09] bg-[#FFF4E5]', 'missing'],
        ['Pages with SEO issues', $summary['issues'], 'x-circle', 'text-[#C0392B] bg-[#FDECEC]', 'issues'],
        ['Average SEO score', $summary['average'].'/100', 'gauge', 'text-[#6B3FC0] bg-[#F1ECFB]', 'all'],
    ];
@endphp

@section('content')
<link rel="stylesheet" href="{{ asset('css/manage-website.css') }}?v={{ @filemtime(public_path('css/manage-website.css')) ?: 1 }}">
<div id="mw">
<div class="space-y-5">
    <div class="rounded-2xl bg-white p-5">
        <h2 class="text-lg font-bold text-twilight-blue">SEO Management</h2>
        <p class="text-sm text-slate-500">Check and improve how each page of your website is set up for search engines.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($cards as [$label, $value, $icon, $tone, $link])
            <a href="{{ route('pharmacy-portal.website.seo', $link === 'all' ? [] : ['filter' => $link]) }}" class="flex items-center gap-4 rounded-2xl bg-white p-4 transition hover:shadow-md">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $tone }}"><i data-lucide="{{ $icon }}" class="h-5 w-5"></i></span>
                <span>
                    <span class="block text-2xl font-bold text-twilight-blue">{{ $value }}</span>
                    <span class="block text-xs text-slate-500">{{ $label }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-4">
            <div class="flex gap-1 rounded-full bg-slate-100 p-1 text-xs font-semibold">
                @foreach (['all' => 'All pages', 'missing' => 'Missing SEO', 'issues' => 'With issues'] as $key => $label)
                    <a href="{{ route('pharmacy-portal.website.seo', $key === 'all' ? [] : ['filter' => $key]) }}"
                       class="rounded-full px-4 py-1.5 {{ $filter === $key ? 'bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white' : 'text-slate-600' }}">{{ $label }}</a>
                @endforeach
            </div>
            <a href="{{ route('pharmacy-portal.website.pages') }}" class="text-sm font-medium text-[#0070D5]">Manage pages &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-slate-100">
                    <tr>
                        <th class="{{ $th }}">Page</th>
                        <th class="{{ $th }}">Focus keyword</th>
                        <th class="{{ $th }} w-56">SEO score</th>
                        <th class="{{ $th }}">Metadata</th>
                        <th class="{{ $th }}">Checks</th>
                        <th class="{{ $th }} text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $p)
                        @php $r = $p['report']; @endphp
                        <tr class="border-b border-slate-50 last:border-0">
                            <td class="{{ $td }}">
                                <span class="block font-semibold">{{ $p['title'] }}</span>
                                <span class="block text-xs text-slate-500">{{ Website::path($p) }} · {{ ucfirst($p['status']) }}</span>
                            </td>
                            <td class="{{ $td }}">{{ $p['seo']['focus_keyword'] ?: '—' }}</td>
                            <td class="{{ $td }}">
                                <div class="flex items-center gap-3">
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full {{ $bar[$r['status']] }}" style="width: {{ $r['score'] }}%"></div></div>
                                    <span class="w-24 text-xs font-semibold">{{ $r['score'] }} · {{ $r['label'] }}</span>
                                </div>
                            </td>
                            <td class="{{ $td }}">
                                @if ($p['has_meta'])
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#1E7B3C]"><i data-lucide="check" class="h-3.5 w-3.5"></i> Configured</span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#B25E09]"><i data-lucide="alert-triangle" class="h-3.5 w-3.5"></i> Missing</span>
                                @endif
                            </td>
                            <td class="{{ $td }} text-xs">
                                <span class="font-semibold text-[#C0392B]">{{ $r['counts']['fail'] }} to fix</span> ·
                                <span class="font-semibold text-[#B25E09]">{{ $r['counts']['warn'] }} to improve</span>
                            </td>
                            <td class="{{ $td }} text-right">
                                <a href="{{ route('pharmacy-portal.website.seo-edit', $p['id']) }}" class="inline-flex items-center gap-1.5 rounded-md bg-gradient-to-t from-[#002B56] to-[#0070D5] px-3 py-1.5 text-xs font-medium text-white">Manage SEO</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">No pages match this filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-xs text-slate-500">The SEO score measures how well each page follows common on-page practice (titles, descriptions, headings, keyword use, content, links, images and technical settings), using fixed rules shown on each page. It is not a Google ranking score and doesn't guarantee better search rankings.</p>
</div>
</div>
@endsection

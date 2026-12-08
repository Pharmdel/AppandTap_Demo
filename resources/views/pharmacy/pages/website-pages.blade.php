@extends('layouts.pharmacy')

@php
    use App\Support\Website;

    // Manage Website > Website Pages: every page of the group's website, its
    // status and SEO score, with the page builder one click away.
    $primary = 'inline-flex items-center gap-2 rounded-md bg-gradient-to-t from-[#002B56] to-[#0070D5] px-4 py-2 text-sm font-medium text-white shadow-sm';
    $th = 'px-4 py-3 text-xs font-medium text-grayish-blue';
    $td = 'px-4 py-3 text-sm text-twilight-blue align-middle';
    $action = 'inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 text-slate-500 hover:border-[#0070D5] hover:text-[#0070D5]';
@endphp

@section('content')
<link rel="stylesheet" href="{{ asset('css/manage-website.css') }}?v={{ @filemtime(public_path('css/manage-website.css')) ?: 1 }}">
<div id="mw">
<div class="space-y-5">
    @if (session('status'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-5">
        <div>
            <h2 class="text-lg font-bold text-twilight-blue">Website Pages</h2>
            <p class="text-sm text-slate-500">Build and publish the pages of your public website. Changes appear on <a href="{{ route('website') }}" target="_blank" rel="noopener" class="font-medium text-[#0070D5] underline">your website</a> as soon as a page is published.</p>
        </div>
        <div class="relative" data-create-menu>
            <button type="button" class="{{ $primary }}" onclick="this.nextElementSibling.classList.toggle('hidden')"><i data-lucide="plus" class="h-4 w-4"></i> Create Page</button>
            <div class="absolute right-0 z-20 mt-2 hidden w-72 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                @foreach ([['service', 'Service page', 'Sections for what it is, who it is for, FAQs and booking.', 'stethoscope'], ['custom', 'Information page', 'A heading and text to start from.', 'file-text'], ['blank', 'Blank page', 'Start with no blocks.', 'square']] as [$template, $label, $text, $icon])
                    <a href="{{ route('pharmacy-portal.website.create', ['template' => $template]) }}" class="flex gap-3 border-b border-slate-100 px-4 py-3 last:border-0 hover:bg-[#F2F8FE]">
                        <i data-lucide="{{ $icon }}" class="mt-0.5 h-4 w-4 shrink-0 text-[#0070D5]"></i>
                        <span><span class="block text-sm font-semibold text-twilight-blue">{{ $label }}</span><span class="block text-xs text-slate-500">{{ $text }}</span></span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white">
        <table class="w-full text-left">
            <thead class="border-b border-slate-100">
                <tr>
                    <th class="{{ $th }}">Page</th>
                    <th class="{{ $th }}">URL</th>
                    <th class="{{ $th }}">Type</th>
                    <th class="{{ $th }}">Status</th>
                    <th class="{{ $th }}">SEO score</th>
                    <th class="{{ $th }}">Updated</th>
                    <th class="{{ $th }} text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pages as $p)
                    <tr class="border-b border-slate-50 last:border-0 hover:bg-slate-50/60">
                        <td class="{{ $td }} font-semibold">
                            <a href="{{ route('pharmacy-portal.website.edit', $p['id']) }}" class="hover:text-[#0070D5]">{{ $p['title'] }}</a>
                            @if ($p['type'] === 'home')
                                <span class="ml-1 rounded bg-[#E6F1FB] px-1.5 py-0.5 text-[10px] font-semibold uppercase text-[#0070D5]">Home</span>
                            @endif
                        </td>
                        <td class="{{ $td }} text-xs text-slate-500">{{ Website::path($p) }}</td>
                        <td class="{{ $td }}">{{ Website::TYPES[$p['type']] }}</td>
                        <td class="{{ $td }}">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $p['status'] === 'published' ? 'bg-[#E7F6EC] text-[#1E7B3C]' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($p['status']) }}</span>
                        </td>
                        <td class="{{ $td }}">@include('pharmacy.partials.website.score-badge', ['report' => $p['report']])</td>
                        <td class="{{ $td }} text-xs text-slate-500">{{ $p['updated_at'] }}</td>
                        <td class="{{ $td }}">
                            <div class="flex justify-end gap-1.5">
                                <a href="{{ route('pharmacy-portal.website.edit', $p['id']) }}" class="{{ $action }}" title="Edit page"><i data-lucide="pencil" class="h-4 w-4"></i></a>
                                <a href="{{ route('pharmacy-portal.website.seo-edit', $p['id']) }}" class="{{ $action }}" title="SEO"><i data-lucide="search" class="h-4 w-4"></i></a>
                                <a href="{{ route('pharmacy-portal.website.preview', $p['id']) }}" target="_blank" rel="noopener" class="{{ $action }}" title="Preview"><i data-lucide="eye" class="h-4 w-4"></i></a>
                                @if ($p['status'] === 'published')
                                    <a href="{{ Website::url($p) }}" target="_blank" rel="noopener" class="{{ $action }}" title="View live"><i data-lucide="external-link" class="h-4 w-4"></i></a>
                                @endif
                                @unless ($p['type'] === 'home')
                                    <form method="POST" action="{{ route('pharmacy-portal.website.destroy', $p['id']) }}" onsubmit="return confirm('Delete &quot;{{ addslashes($p['title']) }}&quot;? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="{{ $action }} hover:!border-red-400 hover:!text-red-500" title="Delete"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('click', (e) => {
        const menu = document.querySelector('[data-create-menu]');
        if (menu && !menu.contains(e.target)) { menu.querySelector('div').classList.add('hidden'); }
    });
</script>
@endpush

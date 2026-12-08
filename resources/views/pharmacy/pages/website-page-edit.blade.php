@extends('layouts.pharmacy')

@php
    use App\Support\Website;

    // Manage Website > Website Pages > Create / Edit: the page builder.
    $p = $sitePage;
    $isNew = $p['id'] === null;
    $isHome = $p['type'] === 'home';
    $input = 'w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#0070D5] focus:outline-none focus:ring-2 focus:ring-blue-100';
    $label = 'mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500';
    $card = 'rounded-2xl bg-white p-5';
    $primary = 'inline-flex w-full items-center justify-center gap-2 rounded-md bg-gradient-to-t from-[#002B56] to-[#0070D5] px-4 py-2.5 text-sm font-medium text-white shadow-sm';
    $outline = 'inline-flex w-full items-center justify-center gap-2 rounded-md border border-[#0070D5] bg-white px-4 py-2.5 text-sm font-medium text-[#0070D5]';
    $err = fn (string $field) => $errors->first($field);
@endphp

@section('content')
<link rel="stylesheet" href="{{ asset('css/manage-website.css') }}?v={{ @filemtime(public_path('css/manage-website.css')) ?: 1 }}">
<div id="mw">
<form method="POST" id="pageForm" action="{{ $isNew ? route('pharmacy-portal.website.store') : route('pharmacy-portal.website.update', $p['id']) }}" novalidate>
    @csrf
    @unless ($isNew)
        @method('PUT')
        <input type="hidden" name="id" value="{{ $p['id'] }}">
    @endunless

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('pharmacy-portal.website.pages') }}" class="inline-flex items-center gap-1 text-sm font-medium text-[#0070D5]"><i data-lucide="arrow-left" class="h-4 w-4"></i> All pages</a>
        @if (session('status'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-sm text-green-700">{{ session('status') }}</div>
        @endif
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Please fix the following:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-5 xl:grid-cols-[1fr_320px]">
        <div class="space-y-5">
            <section class="{{ $card }} space-y-4">
                <h2 class="text-base font-bold text-twilight-blue">Page content</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="block">
                        <span class="{{ $label }}">Page title *</span>
                        <input type="text" name="title" id="pageTitle" value="{{ old('title', $p['title']) }}" maxlength="120" class="{{ $input }}" placeholder="e.g. Flu Vaccination Service" required>
                        @if ($err('title'))<span class="mt-1 block text-xs text-red-600">{{ $err('title') }}</span>@endif
                    </label>
                    <label class="block">
                        <span class="{{ $label }}">URL *</span>
                        <span class="flex">
                            <span class="inline-flex items-center rounded-l-md border border-r-0 border-slate-200 bg-slate-50 px-3 text-xs text-slate-500">/website/</span>
                            <input type="text" name="slug" id="pageSlug" value="{{ old('slug', $p['slug']) }}" maxlength="120" class="{{ $input }} rounded-l-none" placeholder="{{ $isHome ? 'Home page (site root)' : 'service/flu-vaccination' }}" @disabled($isHome) data-auto="{{ $isNew ? '1' : '0' }}">
                        </span>
                        @if ($err('slug'))<span class="mt-1 block text-xs text-red-600">{{ $err('slug') }}</span>@endif
                    </label>
                </div>
                <label class="block">
                    <span class="{{ $label }}">Main heading (H1)</span>
                    <input type="text" name="heading" value="{{ old('heading', $p['heading']) }}" maxlength="160" class="{{ $input }}" placeholder="Defaults to the page title">
                </label>
                @if ($isHome)
                    <label class="block">
                        <span class="{{ $label }}">Highlighted word in the heading</span>
                        <input type="text" name="highlight" value="{{ old('highlight', $p['highlight']) }}" maxlength="60" class="{{ $input }}" placeholder="e.g. Healthcare">
                    </label>
                @endif
                <label class="block">
                    <span class="{{ $label }}">{{ $p['type'] === 'service' ? 'Service description' : 'Introduction' }}</span>
                    <textarea name="summary" rows="3" maxlength="500" class="{{ $input }}" placeholder="Shown under the heading{{ $p['type'] === 'service' ? ' and on service cards' : '' }}.">{{ old('summary', $p['summary']) }}</textarea>
                </label>
                @unless ($isHome)
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <span class="{{ $label }}">Hero image (optional)</span>
                            <div data-image-field><input type="hidden" name="hero_image" value="{{ old('hero_image', $p['hero_image']) }}"></div>
                            @if ($err('hero_image'))<span class="mt-1 block text-xs text-red-600">{{ $err('hero_image') }}</span>@endif
                        </div>
                        <label class="block">
                            <span class="{{ $label }}">Hero image alt text</span>
                            <input type="text" name="hero_image_alt" value="{{ old('hero_image_alt', $p['hero_image_alt']) }}" maxlength="160" class="{{ $input }}" placeholder="Describe the image">
                        </label>
                    </div>
                @endunless
            </section>

            <section class="{{ $card }}">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-twilight-blue">Page builder</h2>
                        <p class="text-xs text-slate-500">{{ $isHome ? 'The home page keeps its designed sections; blocks added here appear above the final call to action.' : 'Build the page from blocks. Use the arrows to reorder them.' }}</p>
                    </div>
                </div>
                @include('pharmacy.partials.website.block-editor', ['blocks' => $p['blocks']])
                @if ($err('blocks'))<span class="mt-2 block text-sm text-red-600">{{ $err('blocks') }}</span>@endif
            </section>
        </div>

        <aside class="space-y-5">
            <section class="{{ $card }} space-y-3 xl:sticky xl:top-24">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-twilight-blue">Publish</h2>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $p['status'] === 'published' ? 'bg-[#E7F6EC] text-[#1E7B3C]' : 'bg-slate-100 text-slate-600' }}">{{ $isNew ? 'New' : ucfirst($p['status']) }}</span>
                </div>
                @if ($p['updated_at'])
                    <p class="text-xs text-slate-500">Last saved {{ $p['updated_at'] }}</p>
                @endif
                <button type="submit" name="action" value="publish" class="{{ $primary }}"><i data-lucide="upload-cloud" class="h-4 w-4"></i> {{ $p['status'] === 'published' ? 'Update' : 'Publish' }}</button>
                @unless ($isHome)
                    <button type="submit" name="action" value="draft" class="{{ $outline }}"><i data-lucide="save" class="h-4 w-4"></i> {{ $p['status'] === 'published' ? 'Unpublish (save as draft)' : 'Save draft' }}</button>
                @endunless
                <button type="button" id="previewButton" class="{{ $outline }}"><i data-lucide="eye" class="h-4 w-4"></i> Preview</button>
                @if (! $isNew && $p['status'] === 'published')
                    <a href="{{ Website::url($p) }}" target="_blank" rel="noopener" class="block text-center text-xs font-medium text-[#0070D5] underline">View live page</a>
                @endif
            </section>

            <section class="{{ $card }} space-y-4">
                <h2 class="text-base font-bold text-twilight-blue">Page settings</h2>
                <label class="block">
                    <span class="{{ $label }}">Page type</span>
                    <select name="type" id="pageType" class="{{ $input }} bg-white" @disabled($isHome)>
                        @foreach (Website::TYPES as $type => $typeLabel)
                            @continue($type === 'home' && ! $isHome)
                            <option value="{{ $type }}" @selected(old('type', $p['type']) === $type)>{{ $typeLabel }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block {{ old('type', $p['type']) === 'service' ? '' : 'hidden' }}" id="serviceLink">
                    <span class="{{ $label }}">Booking service</span>
                    <select name="service_id" class="{{ $input }} bg-white">
                        <option value="">General booking page</option>
                        @foreach ($bookingServices as $service)
                            <option value="{{ $service['id'] }}" @selected((int) old('service_id', $p['service_id']) === $service['id'])>{{ $service['name'] }}</option>
                        @endforeach
                    </select>
                    <span class="mt-1 block text-xs text-slate-400">The page's Book Appointment button pre-selects this service.</span>
                </label>
            </section>

            @if ($report)
                <section class="{{ $card }} space-y-3">
                    <h2 class="text-base font-bold text-twilight-blue">SEO</h2>
                    @include('pharmacy.partials.website.score-badge', ['report' => $report])
                    <p class="text-xs text-slate-500">{{ $report['counts']['fail'] }} issue{{ $report['counts']['fail'] === 1 ? '' : 's' }} to fix, {{ $report['counts']['warn'] }} to improve (as last saved).</p>
                    <a href="{{ route('pharmacy-portal.website.seo-edit', $p['id']) }}" class="{{ $outline }}"><i data-lucide="search" class="h-4 w-4"></i> Manage SEO</a>
                </section>
            @endif
        </aside>
    </div>
</form>

@unless ($isNew || $isHome)
    <form method="POST" action="{{ route('pharmacy-portal.website.destroy', $p['id']) }}" class="mt-5 text-right" onsubmit="return confirm('Delete this page? This cannot be undone.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center gap-1 text-sm font-medium text-red-600 hover:underline"><i data-lucide="trash-2" class="h-4 w-4"></i> Delete page</button>
    </form>
@endunless
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/website-builder.js') }}?v={{ @filemtime(public_path('js/website-builder.js')) ?: 1 }}"></script>
<script>
(function () {
    const form = document.getElementById('pageForm');
    initImageFields(form);
    initBlockEditor(form.querySelector('[data-block-editor]'));

    // New pages: the URL follows the title until it's edited by hand.
    const title = document.getElementById('pageTitle');
    const slug = document.getElementById('pageSlug');
    const prefix = () => document.getElementById('pageType').value === 'service' ? 'service/' : '';
    const slugify = (text) => text.toLowerCase().normalize('NFKD').replace(/[^a-z0-9\s-]/g, '').trim().replace(/[\s-]+/g, '-');
    title.addEventListener('input', () => { if (slug.dataset.auto === '1') { slug.value = prefix() + slugify(title.value); } });
    slug.addEventListener('input', () => { slug.dataset.auto = '0'; });

    document.getElementById('pageType')?.addEventListener('change', (e) => {
        document.getElementById('serviceLink').classList.toggle('hidden', e.target.value !== 'service');
        if (slug.dataset.auto === '1') { slug.value = prefix() + slugify(title.value); }
    });

    // Preview the unsaved page in a new tab (the form, posted to the preview route).
    document.getElementById('previewButton').addEventListener('click', () => {
        const method = form.querySelector('input[name="_method"]');
        const action = form.action;
        if (method) { method.disabled = true; }
        form.action = @json(route('pharmacy-portal.website.preview-draft'));
        form.target = '_blank';
        form.submit();
        form.action = action;
        form.target = '';
        if (method) { method.disabled = false; }
    });
})();
</script>
@endpush

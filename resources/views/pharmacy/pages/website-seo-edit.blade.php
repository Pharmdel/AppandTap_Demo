@extends('layouts.pharmacy')

@php
    use App\Support\SeoChecker;
    use App\Support\Website;

    // Manage Website > SEO Management > a page: its SEO settings, its content
    // (headings, description, FAQs) and a live SEO strength check.
    $p = $sitePage;
    $seo = $p['seo'];
    $isHome = $p['type'] === 'home';
    $input = 'w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#0070D5] focus:outline-none focus:ring-2 focus:ring-blue-100';
    $label = 'mb-1 flex items-center justify-between text-xs font-semibold uppercase tracking-wide text-slate-500';
    $card = 'rounded-2xl bg-white p-5';
    $primary = 'inline-flex items-center justify-center gap-2 rounded-md bg-gradient-to-t from-[#002B56] to-[#0070D5] px-4 py-2.5 text-sm font-medium text-white shadow-sm';
    $outline = 'inline-flex items-center justify-center gap-2 rounded-md border border-[#0070D5] bg-white px-4 py-2.5 text-sm font-medium text-[#0070D5]';
    $err = fn (string $field) => $errors->first($field);
    $tab = $errors->hasAny(['blocks', 'heading', 'summary', 'hero_image']) ? 'content' : 'settings';
@endphp

@section('content')
<link rel="stylesheet" href="{{ asset('css/manage-website.css') }}?v={{ @filemtime(public_path('css/manage-website.css')) ?: 1 }}">
<div id="mw">
<form method="POST" id="seoForm" action="{{ route('pharmacy-portal.website.update', $p['id']) }}" novalidate>
    @csrf
    @method('PUT')
    <input type="hidden" name="from" value="seo">

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('pharmacy-portal.website.seo') }}" class="inline-flex items-center gap-1 text-sm font-medium text-[#0070D5]"><i data-lucide="arrow-left" class="h-4 w-4"></i> SEO overview</a>
            <h2 class="mt-1 text-lg font-bold text-twilight-blue">{{ $p['title'] }} <span class="text-sm font-normal text-slate-500">{{ Website::path($p) }} · {{ ucfirst($p['status']) }}</span></h2>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pharmacy-portal.website.preview', $p['id']) }}" target="_blank" rel="noopener" class="{{ $outline }}"><i data-lucide="eye" class="h-4 w-4"></i> Preview</a>
            <button type="submit" name="action" value="save" class="{{ $outline }}"><i data-lucide="save" class="h-4 w-4"></i> Save</button>
            @if ($p['status'] !== 'published')
                <button type="submit" name="action" value="publish" class="{{ $primary }}"><i data-lucide="upload-cloud" class="h-4 w-4"></i> Save &amp; publish</button>
            @endif
        </div>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Please fix the following:</p>
            <ul class="mt-1 list-disc pl-5">@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="grid gap-5 xl:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            {{-- Search result preview --}}
            <section class="{{ $card }}">
                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Search result preview</p>
                <div class="max-w-[600px] font-[arial,sans-serif]">
                    <p class="truncate text-sm text-[#202124]">Champion Pharmacy <span class="text-[#4d5156]" id="snippetUrl"></span></p>
                    <p class="mt-1 truncate text-xl text-[#1a0dab]" id="snippetTitle"></p>
                    <p class="mt-1 line-clamp-2 text-sm text-[#4d5156]" id="snippetDescription"></p>
                </div>
            </section>

            <div class="flex gap-1 rounded-full bg-white p-1 text-sm font-semibold w-fit" role="tablist">
                <button type="button" data-seo-tab="settings" class="rounded-full px-5 py-2">SEO Settings</button>
                <button type="button" data-seo-tab="content" class="rounded-full px-5 py-2">Content Writing</button>
            </div>

            {{-- SEO settings --}}
            <div data-seo-panel="settings" class="space-y-5">
                <section class="{{ $card }} space-y-4">
                    <h3 class="text-base font-bold text-twilight-blue">Meta tags</h3>
                    <label class="block">
                        <span class="{{ $label }}">SEO title (meta title) <span data-count="seo[meta_title]" data-min="{{ SeoChecker::TITLE_MIN }}" data-max="{{ SeoChecker::TITLE_MAX }}" class="normal-case"></span></span>
                        <input type="text" name="seo[meta_title]" value="{{ old('seo.meta_title', $seo['meta_title']) }}" maxlength="120" class="{{ $input }}" placeholder="{{ $p['title'] }} | Champion Pharmacy">
                    </label>
                    <label class="block">
                        <span class="{{ $label }}">Meta description <span data-count="seo[meta_description]" data-min="{{ SeoChecker::DESCRIPTION_MIN }}" data-max="{{ SeoChecker::DESCRIPTION_MAX }}" class="normal-case"></span></span>
                        <textarea name="seo[meta_description]" rows="3" maxlength="320" class="{{ $input }}" placeholder="A one or two sentence summary that makes people want to click.">{{ old('seo.meta_description', $seo['meta_description']) }}</textarea>
                    </label>
                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block">
                            <span class="{{ $label }}">Focus keyword</span>
                            <input type="text" name="seo[focus_keyword]" value="{{ old('seo.focus_keyword', $seo['focus_keyword']) }}" maxlength="80" class="{{ $input }}" placeholder="e.g. flu jab">
                        </label>
                        <label class="block">
                            <span class="{{ $label }}">Page title</span>
                            <input type="text" name="title" value="{{ old('title', $p['title']) }}" maxlength="120" class="{{ $input }}">
                        </label>
                    </div>
                    <label class="block">
                        <span class="{{ $label }}">URL slug</span>
                        <span class="flex">
                            <span class="inline-flex items-center rounded-l-md border border-r-0 border-slate-200 bg-slate-50 px-3 text-xs text-slate-500">/website/</span>
                            <input type="text" name="slug" value="{{ old('slug', $p['slug']) }}" maxlength="120" class="{{ $input }} rounded-l-none" placeholder="Home page (site root)" @disabled($isHome)>
                        </span>
                        @if ($err('slug'))<span class="mt-1 block text-xs text-red-600">{{ $err('slug') }}</span>@endif
                        @unless ($isHome)<span class="mt-1 block text-xs text-amber-600">Changing the URL of a published page breaks existing links to it.</span>@endunless
                    </label>
                    <label class="block">
                        <span class="{{ $label }}">Canonical URL</span>
                        <input type="url" name="seo[canonical]" value="{{ old('seo.canonical', $seo['canonical']) }}" maxlength="255" class="{{ $input }}" placeholder="{{ Website::url($p) }}">
                        <span class="mt-1 block text-xs text-slate-400">Leave empty to use this page's own URL (recommended).</span>
                    </label>
                </section>

                <section class="{{ $card }} space-y-4">
                    <h3 class="text-base font-bold text-twilight-blue">Social sharing (Open Graph)</h3>
                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="block">
                            <span class="{{ $label }}">Open Graph title</span>
                            <input type="text" name="seo[og_title]" value="{{ old('seo.og_title', $seo['og_title']) }}" maxlength="120" class="{{ $input }}" placeholder="Defaults to the SEO title">
                        </label>
                        <label class="block">
                            <span class="{{ $label }}">Open Graph description</span>
                            <input type="text" name="seo[og_description]" value="{{ old('seo.og_description', $seo['og_description']) }}" maxlength="320" class="{{ $input }}" placeholder="Defaults to the meta description">
                        </label>
                    </div>
                    <div>
                        <span class="{{ $label }}">Open Graph image</span>
                        <div data-image-field><input type="hidden" name="seo[og_image]" value="{{ old('seo.og_image', $seo['og_image']) }}"></div>
                        @if ($err('seo.og_image'))<span class="mt-1 block text-xs text-red-600">{{ $err('seo.og_image') }}</span>@endif
                    </div>
                </section>

                <section class="{{ $card }} space-y-4">
                    <h3 class="text-base font-bold text-twilight-blue">Indexing</h3>
                    @foreach (['index' => ['Allow search engines to index this page', 'Turn off to keep the page out of search results (noindex).'], 'follow' => ['Allow search engines to follow links on this page', 'Turn off to add nofollow.']] as $key => [$text, $hint])
                        <label class="flex items-start gap-3">
                            <input type="hidden" name="seo[{{ $key }}]" value="0">
                            <input type="checkbox" name="seo[{{ $key }}]" value="1" @checked(old('seo.'.$key, $seo[$key])) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#0070D5]">
                            <span><span class="block text-sm font-medium text-twilight-blue">{{ $text }}</span><span class="block text-xs text-slate-500">{{ $hint }}</span></span>
                        </label>
                    @endforeach
                </section>

                <section class="{{ $card }} space-y-4">
                    <h3 class="text-base font-bold text-twilight-blue">Structured data (schema markup)</h3>
                    <div class="flex flex-wrap gap-5 text-sm">
                        <label class="flex items-center gap-2"><input type="radio" name="seo[schema]" value="auto" @checked(old('seo.schema', $seo['schema']) === 'auto') class="text-[#0070D5]"> Automatic</label>
                        <label class="flex items-center gap-2"><input type="radio" name="seo[schema]" value="custom" @checked(old('seo.schema', $seo['schema']) === 'custom') class="text-[#0070D5]"> Custom JSON-LD</label>
                    </div>
                    <div data-schema="auto">
                        <p class="mb-2 text-xs text-slate-500">Generated from the page type and content: the pharmacy, the service, FAQs and breadcrumbs.</p>
                        <pre id="schemaPreview" class="max-h-64 overflow-auto rounded-md bg-slate-900 p-3 text-[11px] leading-relaxed text-slate-100">{{ $schemaPreview ? json_encode($schemaPreview, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : 'No structured data for this page type.' }}</pre>
                    </div>
                    <div data-schema="custom">
                        <textarea name="seo[schema_json]" rows="8" maxlength="20000" class="{{ $input }} font-mono text-xs" placeholder='{"@@context": "https://schema.org", "@@type": "MedicalWebPage", ...}'>{{ old('seo.schema_json', $seo['schema_json']) }}</textarea>
                        @if ($err('seo.schema_json'))<span class="mt-1 block text-xs text-red-600">{{ $err('seo.schema_json') }}</span>@endif
                    </div>
                </section>
            </div>

            {{-- Content writing --}}
            <div data-seo-panel="content" class="space-y-5">
                <section class="{{ $card }} space-y-4">
                    <h3 class="text-base font-bold text-twilight-blue">Headings and description</h3>
                    <label class="block">
                        <span class="{{ $label }}">Main heading (H1)</span>
                        <input type="text" name="heading" value="{{ old('heading', $p['heading']) }}" maxlength="160" class="{{ $input }}" placeholder="{{ $p['title'] }}">
                    </label>
                    @if ($isHome)
                        <label class="block">
                            <span class="{{ $label }}">Highlighted word in the heading</span>
                            <input type="text" name="highlight" value="{{ old('highlight', $p['highlight']) }}" maxlength="60" class="{{ $input }}">
                        </label>
                    @endif
                    <label class="block">
                        <span class="{{ $label }}">{{ $p['type'] === 'service' ? 'Service description' : 'Page description' }}</span>
                        <textarea name="summary" rows="3" maxlength="500" class="{{ $input }}">{{ old('summary', $p['summary']) }}</textarea>
                    </label>
                    @unless ($isHome)
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <span class="{{ $label }}">Hero image</span>
                                <div data-image-field><input type="hidden" name="hero_image" value="{{ old('hero_image', $p['hero_image']) }}"></div>
                            </div>
                            <label class="block">
                                <span class="{{ $label }}">Hero image alt text</span>
                                <input type="text" name="hero_image_alt" value="{{ old('hero_image_alt', $p['hero_image_alt']) }}" maxlength="160" class="{{ $input }}">
                            </label>
                        </div>
                    @endunless
                </section>
                <section class="{{ $card }}">
                    <h3 class="mb-1 text-base font-bold text-twilight-blue">Page content</h3>
                    <p class="mb-4 text-xs text-slate-500">Write and improve the H2/H3 headings, body text, image alt text and FAQs. AI writing isn't available in this project, so content is written here by hand.</p>
                    @include('pharmacy.partials.website.block-editor', ['blocks' => $p['blocks']])
                    @if ($err('blocks'))<span class="mt-2 block text-sm text-red-600">{{ $err('blocks') }}</span>@endif
                </section>
            </div>
        </div>

        {{-- SEO strength checker --}}
        <aside>
            <section class="{{ $card }} xl:sticky xl:top-24">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-twilight-blue">SEO strength</h3>
                    <span id="checkerState" class="text-xs text-slate-400">Up to date</span>
                </div>
                <div class="mt-4 flex items-center gap-4">
                    <svg viewBox="0 0 36 36" class="h-24 w-24 -rotate-90">
                        <circle cx="18" cy="18" r="15.9" fill="none" stroke="#E2E8F0" stroke-width="3"></circle>
                        <circle id="scoreRing" cx="18" cy="18" r="15.9" fill="none" stroke-width="3" stroke-linecap="round" stroke-dasharray="0 100"></circle>
                    </svg>
                    <div>
                        <p class="text-3xl font-bold text-twilight-blue"><span id="scoreValue"></span><span class="text-base font-medium text-slate-400">/100</span></p>
                        <p id="scoreLabel" class="text-sm font-semibold"></p>
                        <p id="scoreCounts" class="text-xs text-slate-500"></p>
                    </div>
                </div>
                <div id="checklist" class="mt-5 max-h-[60vh] space-y-4 overflow-y-auto pr-1"></div>
                <p class="mt-4 border-t border-slate-100 pt-3 text-[11px] leading-relaxed text-slate-400">The score follows fixed, explainable on-page rules (shown above). It is not a Google ranking score and doesn't guarantee better rankings.</p>
            </section>
        </aside>
    </div>
</form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/website-builder.js') }}?v={{ @filemtime(public_path('js/website-builder.js')) ?: 1 }}"></script>
<script>
(function () {
    const form = document.getElementById('seoForm');
    const analyseUrl = @json(route('pharmacy-portal.website.seo-analyse', $p['id']));
    const pageUrl = @json(Website::url($p));
    const fallbackTitle = @json($p['title'].' | Champion Pharmacy');
    const colours = { good: '#1E7B3C', warn: '#E59A1B', poor: '#C0392B' };
    const statusIcon = { pass: ['check-circle-2', 'text-[#1E7B3C]'], warn: ['alert-triangle', 'text-[#E59A1B]'], fail: ['x-circle', 'text-[#C0392B]'] };
    const $ = (id) => document.getElementById(id);
    const value = (name) => form.elements[name]?.value?.trim() || '';

    initImageFields(form);
    initBlockEditor(form.querySelector('[data-block-editor]'));

    // Tabs
    const showTab = (tab) => {
        document.querySelectorAll('[data-seo-panel]').forEach((p) => p.classList.toggle('hidden', p.dataset.seoPanel !== tab));
        document.querySelectorAll('[data-seo-tab]').forEach((b) => {
            const active = b.dataset.seoTab === tab;
            b.classList.toggle('bg-gradient-to-t', active); b.classList.toggle('from-[#002B56]', active); b.classList.toggle('to-[#0070D5]', active);
            b.classList.toggle('text-white', active); b.classList.toggle('text-slate-600', !active);
        });
    };
    document.querySelectorAll('[data-seo-tab]').forEach((b) => b.addEventListener('click', () => showTab(b.dataset.seoTab)));
    showTab(@json($tab));

    // Schema mode
    const syncSchema = () => {
        const mode = form.querySelector('input[name="seo[schema]"]:checked')?.value || 'auto';
        document.querySelectorAll('[data-schema]').forEach((el) => el.classList.toggle('hidden', el.dataset.schema !== mode));
    };
    form.querySelectorAll('input[name="seo[schema]"]').forEach((r) => r.addEventListener('change', syncSchema));
    syncSchema();

    // Character counters and the search result preview
    function refreshSnippet() {
        document.querySelectorAll('[data-count]').forEach((counter) => {
            const length = value(counter.dataset.count).length;
            const ok = length >= Number(counter.dataset.min) && length <= Number(counter.dataset.max);
            counter.textContent = `${length} / ${counter.dataset.min}–${counter.dataset.max} characters`;
            counter.className = 'normal-case ' + (length === 0 ? 'text-slate-400' : ok ? 'text-[#1E7B3C]' : 'text-[#B25E09]');
        });
        const slug = form.elements.slug?.disabled ? '' : value('slug');
        $('snippetUrl').textContent = '› website' + (slug ? ' › ' + slug.split('/').join(' › ') : '');
        $('snippetTitle').textContent = value('seo[meta_title]') || fallbackTitle;
        $('snippetDescription').textContent = value('seo[meta_description]') || value('summary') || 'No description: search engines will pick text from the page.';
    }

    // The checker's report
    function renderReport(report) {
        $('scoreValue').textContent = report.score;
        $('scoreLabel').textContent = report.label;
        $('scoreLabel').style.color = colours[report.status];
        $('scoreCounts').textContent = `${report.counts.pass} passed · ${report.counts.warn} to improve · ${report.counts.fail} to fix`;
        $('scoreRing').setAttribute('stroke', colours[report.status]);
        $('scoreRing').setAttribute('stroke-dasharray', `${report.score} 100`);
        const groups = {};
        report.checks.forEach((c) => { (groups[c.group] ||= []).push(c); });
        const order = { fail: 0, warn: 1, pass: 2 };
        $('checklist').replaceChildren(...Object.entries(groups).map(([group, checks]) => {
            const box = document.createElement('div');
            const title = document.createElement('p');
            title.className = 'mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500';
            title.textContent = group;
            box.appendChild(title);
            checks.sort((a, b) => order[a.status] - order[b.status]).forEach((c) => {
                const row = document.createElement('div');
                row.className = 'mb-2 flex gap-2 text-sm';
                const i = document.createElement('i');
                i.setAttribute('data-lucide', statusIcon[c.status][0]);
                i.className = 'mt-0.5 h-4 w-4 shrink-0 ' + statusIcon[c.status][1];
                const text = document.createElement('div');
                const strong = document.createElement('p');
                strong.className = 'font-medium text-twilight-blue';
                strong.textContent = c.label;
                const msg = document.createElement('p');
                msg.className = 'text-xs text-slate-500';
                msg.textContent = c.message;
                text.append(strong, msg);
                row.append(i, text);
                box.appendChild(row);
            });
            return box;
        }));
        if (window.lucide) { lucide.createIcons(); }
    }

    // Re-check the unsaved form as it changes.
    let timer = null;
    let latest = 0;
    async function analyse() {
        const id = ++latest;
        $('checkerState').textContent = 'Checking…';
        const data = new FormData(form);
        data.delete('_method');
        try {
            const response = await fetch(analyseUrl, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, body: data });
            const json = await response.json();
            if (id !== latest) { return; }
            if (!response.ok) { $('checkerState').textContent = Object.values(json.errors || {})[0]?.[0] || 'Fix the form errors to re-check.'; return; }
            renderReport(json.report);
            $('schemaPreview').textContent = json.schema ? JSON.stringify(json.schema, null, 2) : 'No structured data for this page type.';
            $('checkerState').textContent = 'Up to date (unsaved changes)';
        } catch (e) {
            $('checkerState').textContent = 'Could not re-check.';
        }
    }
    form.addEventListener('input', () => { refreshSnippet(); clearTimeout(timer); timer = setTimeout(analyse, 600); });
    form.addEventListener('change', () => { clearTimeout(timer); timer = setTimeout(analyse, 300); });

    refreshSnippet();
    renderReport(@json($report));
})();
</script>
@endpush

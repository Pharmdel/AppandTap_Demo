<?php

namespace App\Http\Controllers;

use App\Support\PatientBooking;
use App\Support\Portal;
use App\Support\SeoChecker;
use App\Support\Website;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Group Owner > Manage Website: the page builder (Website Pages) and SEO
 * Management for the group's public website. Only a Group Owner gets in;
 * pharmacy logins are sent back to their dashboard.
 */
class WebsiteManagerController extends PharmacyPortalController
{
    private const MAX_IMAGE_DATA = 1_400_000;

    private function denied(): ?RedirectResponse
    {
        return Portal::isGroupOwner() ? null : redirect()->route('pharmacy-portal.dashboard');
    }

    private function guard(): void
    {
        abort_unless(Portal::isGroupOwner(), 403);
    }

    private function findOrFail(int $id): array
    {
        $page = Website::find($id);
        abort_if($page === null, 404);

        return $page;
    }

    /* ------------------------------------------------------------------ */
    /*  Website Pages */
    /* ------------------------------------------------------------------ */

    public function pages(): View|RedirectResponse
    {
        if ($redirect = $this->denied()) {
            return $redirect;
        }

        $pages = array_map(fn (array $p) => $p + ['report' => SeoChecker::analyse($p)], Website::all());

        return $this->page('website-pages', 'website-pages', 'Website Pages', ['pages' => $pages]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->denied()) {
            return $redirect;
        }

        $template = in_array($request->query('template'), ['blank', 'service', 'custom'], true) ? $request->query('template') : 'custom';

        return $this->editor(Website::blank($template));
    }

    public function edit(int $id): View|RedirectResponse
    {
        if ($redirect = $this->denied()) {
            return $redirect;
        }

        return $this->editor($this->findOrFail($id));
    }

    private function editor(array $page): View
    {
        return $this->page('website-page-edit', 'website-pages', $page['id'] ? 'Edit Page' : 'Create Page', [
            'sitePage' => $page,
            'report' => $page['id'] ? SeoChecker::analyse($page) : null,
            'bookingServices' => PatientBooking::services(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guard();

        $page = Website::save($this->pageFromRequest($request, Website::blank()));

        return redirect()->route('pharmacy-portal.website.edit', $page['id'])->with('status', $this->savedMessage($page));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->guard();

        $page = Website::save($this->pageFromRequest($request, $this->findOrFail($id)));
        $back = $request->input('from') === 'seo' ? 'pharmacy-portal.website.seo-edit' : 'pharmacy-portal.website.edit';

        return redirect()->route($back, $page['id'])->with('status', $this->savedMessage($page));
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->guard();
        $page = $this->findOrFail($id);

        if (! Website::delete($id)) {
            return back()->with('error', 'The home page can\'t be deleted.');
        }

        return redirect()->route('pharmacy-portal.website.pages')->with('status', "\"{$page['title']}\" was deleted.");
    }

    /** A saved page, as the public will see it once published. */
    public function preview(int $id): View|RedirectResponse
    {
        if ($redirect = $this->denied()) {
            return $redirect;
        }

        return $this->publicView($this->findOrFail($id));
    }

    /** The editor's current, unsaved state (the Preview button posts the form here). */
    public function previewDraft(Request $request): View
    {
        $this->guard();

        $base = $request->filled('id') ? $this->findOrFail($request->integer('id')) : Website::blank();

        return $this->publicView($this->pageFromRequest($request, $base, checkSlug: false));
    }

    private function publicView(array $page): View
    {
        $view = $page['type'] === 'home' ? 'patient.website' : 'patient.site.page';

        return view($view, PatientBookingController::siteData($page, preview: true));
    }

    /* ------------------------------------------------------------------ */
    /*  SEO Management */
    /* ------------------------------------------------------------------ */

    public function seo(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->denied()) {
            return $redirect;
        }

        $pages = array_map(fn (array $p) => $p + ['report' => SeoChecker::analyse($p), 'has_meta' => SeoChecker::hasMetadata($p)], Website::all());
        $filter = in_array($request->query('filter'), ['missing', 'issues'], true) ? $request->query('filter') : 'all';

        $summary = [
            'total' => count($pages),
            'with_meta' => count(array_filter($pages, fn ($p) => $p['has_meta'])),
            'missing' => count(array_filter($pages, fn ($p) => ! $p['has_meta'])),
            'issues' => count(array_filter($pages, fn ($p) => SeoChecker::hasIssues($p['report']))),
            'average' => (int) round(collect($pages)->avg(fn ($p) => $p['report']['score'])),
        ];

        $shown = array_values(array_filter($pages, fn ($p) => match ($filter) {
            'missing' => ! $p['has_meta'],
            'issues' => SeoChecker::hasIssues($p['report']),
            default => true,
        }));

        return $this->page('website-seo', 'website-seo', 'SEO Management', compact('summary', 'filter') + ['pages' => $shown]);
    }

    public function seoEdit(int $id): View|RedirectResponse
    {
        if ($redirect = $this->denied()) {
            return $redirect;
        }

        $page = $this->findOrFail($id);

        return $this->page('website-seo-edit', 'website-seo', 'SEO Management', [
            'sitePage' => $page,
            'report' => SeoChecker::analyse($page),
            'schemaPreview' => $page['seo']['schema'] === 'auto' ? Website::schema($page) : null,
            'bookingServices' => PatientBooking::services(),
        ]);
    }

    /** The SEO checker on the form's current, unsaved state. */
    public function seoAnalyse(Request $request, int $id): JsonResponse
    {
        $this->guard();

        $page = $this->pageFromRequest($request, $this->findOrFail($id), checkSlug: false);

        return response()->json(['report' => SeoChecker::analyse($page), 'schema' => $page['seo']['schema'] === 'auto' ? Website::schema($page) : null]);
    }

    /* ------------------------------------------------------------------ */
    /*  Building a page from the form */
    /* ------------------------------------------------------------------ */

    private function savedMessage(array $page): string
    {
        return $page['status'] === 'published'
            ? "\"{$page['title']}\" is published at ".Website::path($page).'.'
            : "\"{$page['title']}\" was saved as a draft.";
    }

    /**
     * Validates the builder / SEO form and merges it into $base. The builder
     * posts content (and no SEO fields); the SEO page posts both. Fields that
     * aren't posted keep their saved values.
     */
    private function pageFromRequest(Request $request, array $base, bool $checkSlug = true): array
    {
        $isHome = $base['type'] === 'home';

        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'slug' => [$isHome ? 'nullable' : 'required', 'string', 'max:120'],
            'type' => ['nullable', 'in:'.implode(',', array_keys(Website::TYPES))],
            'heading' => ['nullable', 'string', 'max:160'],
            'highlight' => ['nullable', 'string', 'max:60'],
            'summary' => ['nullable', 'string', 'max:500'],
            'hero_image' => ['nullable', 'string', 'max:'.self::MAX_IMAGE_DATA],
            'hero_image_alt' => ['nullable', 'string', 'max:160'],
            'service_id' => ['nullable', 'integer', 'in:'.collect(PatientBooking::services())->pluck('id')->implode(',')],
            'blocks_json' => ['nullable', 'json'],
            'action' => ['nullable', 'in:draft,publish,save'],
            'seo' => ['nullable', 'array'],
            'seo.meta_title' => ['nullable', 'string', 'max:120'],
            'seo.meta_description' => ['nullable', 'string', 'max:320'],
            'seo.focus_keyword' => ['nullable', 'string', 'max:80'],
            'seo.canonical' => ['nullable', 'url', 'max:255'],
            'seo.og_title' => ['nullable', 'string', 'max:120'],
            'seo.og_description' => ['nullable', 'string', 'max:320'],
            'seo.og_image' => ['nullable', 'string', 'max:'.self::MAX_IMAGE_DATA],
            'seo.index' => ['nullable', 'boolean'],
            'seo.follow' => ['nullable', 'boolean'],
            'seo.schema' => ['nullable', 'in:auto,custom'],
            'seo.schema_json' => ['nullable', 'string', 'max:20000'],
        ], [
            'slug.required' => 'Please enter the page URL.',
        ], [
            'seo.meta_title' => 'SEO title', 'seo.meta_description' => 'meta description', 'seo.focus_keyword' => 'focus keyword',
            'seo.canonical' => 'canonical URL', 'seo.og_image' => 'Open Graph image', 'seo.schema_json' => 'structured data',
        ]);

        $page = $base;
        $page['title'] = trim($data['title']);
        $page['slug'] = $isHome ? '' : trim(Str::lower($data['slug'] ?? ''), '/');
        // The home page keeps its type, and no other page can become the home page.
        $page['type'] = $isHome ? 'home' : (($data['type'] ?? $base['type']) === 'home' ? 'custom' : ($data['type'] ?? $base['type']));

        foreach (['heading', 'highlight', 'summary', 'hero_image', 'hero_image_alt'] as $field) {
            if ($request->has($field)) {
                $page[$field] = trim((string) ($data[$field] ?? ''));
            }
        }
        if ($request->has('service_id')) {
            $page['service_id'] = $data['service_id'] ?? null;
        }

        $errors = [];

        if (! $isHome && ! preg_match(Website::SLUG_PATTERN, $page['slug'])) {
            $errors['slug'] = 'Use lower-case letters, numbers and hyphens, with "/" between parts (e.g. service/flu-vaccination).';
        } elseif ($checkSlug && ! $isHome && Website::slugTaken($page['slug'], $base['id'])) {
            $errors['slug'] = 'Another page already uses this URL.';
        }

        foreach (['hero_image' => $page['hero_image'], 'seo.og_image' => $data['seo']['og_image'] ?? ''] as $field => $src) {
            if (! $this->validImage($src)) {
                $errors[$field] = 'Use an uploaded image, a site path (/…) or an https:// image URL.';
            }
        }

        if ($request->has('blocks_json')) {
            [$blocks, $blockErrors] = $this->blocksFrom(json_decode($data['blocks_json'] ?? '[]', true) ?: []);
            $page['blocks'] = $blocks;
            $errors += $blockErrors;
        }

        if (isset($data['seo'])) {
            $seo = $data['seo'] + Website::emptySeo();
            $page['seo'] = [
                'meta_title' => trim((string) $seo['meta_title']), 'meta_description' => trim((string) $seo['meta_description']),
                'focus_keyword' => trim((string) $seo['focus_keyword']), 'canonical' => trim((string) $seo['canonical']),
                'og_title' => trim((string) $seo['og_title']), 'og_description' => trim((string) $seo['og_description']), 'og_image' => trim((string) $seo['og_image']),
                'index' => (bool) ($data['seo']['index'] ?? false), 'follow' => (bool) ($data['seo']['follow'] ?? false),
                'schema' => $seo['schema'] ?: 'auto', 'schema_json' => trim((string) $seo['schema_json']),
            ];
            if ($page['seo']['schema'] === 'custom' && ! is_array(json_decode($page['seo']['schema_json'], true))) {
                $errors['seo.schema_json'] = 'The structured data must be valid JSON (a JSON-LD object).';
            }
        }

        $page['status'] = match ($data['action'] ?? 'save') {
            'publish' => 'published',
            'draft' => $isHome ? 'published' : 'draft',
            default => $base['status'],
        };

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $page;
    }

    private function validImage(?string $src): bool
    {
        $src = trim((string) $src);

        return $src === ''
            || (str_starts_with($src, '/') && ! str_starts_with($src, '//'))
            || (bool) preg_match('#^https://[^\s"<>]+$#i', $src)
            || (bool) preg_match('#^data:image/(png|jpe?g|gif|webp);base64,[A-Za-z0-9+/=]+$#', $src);
    }

    /**
     * Normalises the builder's blocks, keeping only known fields.
     *
     * @return array{0: array<int, array>, 1: array<string, string>}
     */
    private function blocksFrom(array $raw): array
    {
        $blocks = [];
        $errors = [];
        $str = fn ($v, int $max) => Str::limit(trim((string) $v), $max, '');

        foreach (array_slice($raw, 0, 60) as $i => $b) {
            $type = is_array($b) ? ($b['type'] ?? null) : null;
            $n = $i + 1;

            $block = match ($type) {
                'heading' => ['type' => 'heading', 'level' => in_array((int) ($b['level'] ?? 2), [2, 3, 4], true) ? (int) $b['level'] : 2, 'text' => $str($b['text'] ?? '', 200)],
                'text' => ['type' => 'text', 'body' => $str($b['body'] ?? '', 10000)],
                'image' => ['type' => 'image', 'src' => trim((string) ($b['src'] ?? '')), 'alt' => $str($b['alt'] ?? '', 160), 'caption' => $str($b['caption'] ?? '', 300)],
                'list' => ['type' => 'list', 'title' => $str($b['title'] ?? '', 200), 'items' => array_values(array_filter(array_map(fn ($x) => $str($x, 200), array_slice(Arr::wrap($b['items'] ?? []), 0, 30))))],
                'faq' => ['type' => 'faq', 'heading' => $str($b['heading'] ?? '', 200), 'items' => array_values(array_filter(array_map(fn ($x) => ['question' => $str($x['question'] ?? '', 300), 'answer' => $str($x['answer'] ?? '', 2000)], array_filter(array_slice(Arr::wrap($b['items'] ?? []), 0, 30), 'is_array')), fn ($x) => $x['question'] !== ''))],
                'cta' => ['type' => 'cta', 'heading' => $str($b['heading'] ?? '', 200), 'text' => $str($b['text'] ?? '', 500), 'button' => $str($b['button'] ?? '', 60), 'link' => trim((string) ($b['link'] ?? ''))],
                'services' => ['type' => 'services', 'heading' => $str($b['heading'] ?? '', 200)],
                'branches' => ['type' => 'branches', 'heading' => $str($b['heading'] ?? '', 200)],
                default => null,
            };

            if ($block === null) {
                $errors['blocks'] = "Block {$n} has an unknown type.";

                continue;
            }

            $message = match ($block['type']) {
                'heading' => $block['text'] === '' ? 'needs heading text' : null,
                'text' => $block['body'] === '' ? 'is empty' : null,
                'image' => $block['src'] === '' ? 'needs an image' : (! $this->validImage($block['src']) ? 'has an image that isn\'t an upload, site path or https:// URL' : null),
                'list' => $block['items'] === [] ? 'needs at least one item' : null,
                'faq' => $block['items'] === [] ? 'needs at least one question' : null,
                'cta' => $block['heading'] === '' ? 'needs a heading' : ($block['link'] !== '' && ! preg_match('#^(/(?!/)|https?://)#', $block['link']) ? 'link must start with / or https://' : null),
                default => null,
            };

            if ($message !== null) {
                $errors['blocks'] ??= Website::BLOCK_TYPES[$block['type']]." block {$n} {$message}.";
            }

            $blocks[] = $block;
        }

        return [$blocks, $errors];
    }
}

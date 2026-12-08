<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Scores a website page against a fixed set of on-page SEO rules. Every rule
 * has a weight; a pass earns its full weight, "needs work" half, and a fail
 * nothing. The score is the share of points earned, out of 100.
 *
 * It measures how well the page follows common on-page practice. It is not
 * a search engine ranking score and can't promise better rankings.
 */
class SeoChecker
{
    public const TITLE_MIN = 30;

    public const TITLE_MAX = 60;

    public const DESCRIPTION_MIN = 120;

    public const DESCRIPTION_MAX = 160;

    public const MIN_WORDS = 300;

    /**
     * @return array{score: int, status: string, label: string, checks: array<int, array{id: string, group: string, label: string, status: string, message: string, weight: int}>, counts: array{pass: int, warn: int, fail: int}, words: int}
     */
    public static function analyse(array $page): array
    {
        $seo = $page['seo'];
        $keyword = Str::lower(trim($seo['focus_keyword']));
        $title = trim($seo['meta_title']);
        $description = trim($seo['meta_description']);
        $text = Website::plainText($page);
        $words = str_word_count(strip_tags($text));
        $headings = Website::headings($page);
        $h1s = array_values(array_filter($headings, fn ($h) => $h['level'] === 1));
        $images = Website::images($page);
        $links = Website::internalLinks($page);
        $contains = fn (string $haystack) => $keyword !== '' && Str::contains(Str::lower($haystack), $keyword);

        $checks = [];
        $add = function (string $id, string $group, string $label, int $weight, string $status, string $message) use (&$checks) {
            $checks[] = compact('id', 'group', 'label', 'weight', 'status', 'message');
        };

        // Meta title and description
        $titleLength = mb_strlen($title);
        $add('meta_title', 'Meta tags', 'SEO title is set', 10, $title !== '' ? 'pass' : 'fail',
            $title !== '' ? 'The page has its own SEO title.' : 'Add an SEO title. Without one, search engines fall back to the page name.');
        $add('meta_title_length', 'Meta tags', 'SEO title length', 5,
            $title === '' ? 'fail' : ($titleLength >= self::TITLE_MIN && $titleLength <= self::TITLE_MAX ? 'pass' : 'warn'),
            $title === '' ? 'No SEO title to measure.' : "{$titleLength} characters. Aim for ".self::TITLE_MIN.'–'.self::TITLE_MAX.' so it is not cut off in results.');

        $descriptionLength = mb_strlen($description);
        $add('meta_description', 'Meta tags', 'Meta description is set', 10, $description !== '' ? 'pass' : 'fail',
            $description !== '' ? 'The page has a meta description.' : 'Add a meta description that sums up the page and invites the click.');
        $add('meta_description_length', 'Meta tags', 'Meta description length', 5,
            $description === '' ? 'fail' : ($descriptionLength >= self::DESCRIPTION_MIN && $descriptionLength <= self::DESCRIPTION_MAX ? 'pass' : 'warn'),
            $description === '' ? 'No meta description to measure.' : "{$descriptionLength} characters. Aim for ".self::DESCRIPTION_MIN.'–'.self::DESCRIPTION_MAX.'.');

        // Focus keyword
        $add('keyword', 'Focus keyword', 'Focus keyword is set', 5, $keyword !== '' ? 'pass' : 'fail',
            $keyword !== '' ? "Focus keyword: \"{$seo['focus_keyword']}\"." : 'Choose the main phrase people would search for to find this page.');

        if ($keyword !== '') {
            $add('keyword_title', 'Focus keyword', 'Keyword in SEO title', 5, $contains($title) ? 'pass' : 'fail',
                $contains($title) ? 'The SEO title contains the focus keyword.' : 'Use the focus keyword in the SEO title, ideally near the start.');
            $add('keyword_h1', 'Focus keyword', 'Keyword in the H1 heading', 5, collect($h1s)->contains(fn ($h) => $contains($h['text'])) ? 'pass' : 'fail',
                collect($h1s)->contains(fn ($h) => $contains($h['text'])) ? 'The main heading contains the focus keyword.' : 'Include the focus keyword in the page heading (H1).');

            $slugWords = Str::of($keyword)->slug()->explode('-')->filter();
            $inSlug = $page['slug'] === '' || $slugWords->every(fn ($w) => Str::contains($page['slug'], $w));
            $add('keyword_slug', 'Focus keyword', 'Keyword in the URL', 5, $inSlug ? 'pass' : 'warn',
                $page['slug'] === '' ? 'The home page lives at the site root, which is fine.' : ($inSlug ? 'The URL contains the focus keyword.' : 'Consider a URL that contains the focus keyword, e.g. "'.Str::slug($keyword).'".'));

            $intro = $page['summary'].' '.(collect($page['blocks'])->firstWhere('type', 'text')['body'] ?? '');
            $add('keyword_intro', 'Focus keyword', 'Keyword in the introduction', 5, $contains($intro) ? 'pass' : 'warn',
                $contains($intro) ? 'The keyword appears early in the content.' : 'Mention the focus keyword in the summary or first paragraph.');

            $occurrences = substr_count(Str::lower($text), $keyword);
            $density = $words > 0 ? $occurrences * str_word_count($keyword) / $words * 100 : 0;
            $add('keyword_density', 'Focus keyword', 'Keyword usage in content', 5,
                $occurrences === 0 ? 'fail' : ($density >= 0.5 && $density <= 3 ? 'pass' : 'warn'),
                $occurrences === 0 ? 'The focus keyword does not appear in the content.' : sprintf('Used %d time%s (%.1f%% of words). Aim for 0.5–3%%: often enough to be clear, without repeating it unnaturally.', $occurrences, $occurrences === 1 ? '' : 's', $density));
        }

        // Headings and content
        $add('single_h1', 'Content', 'One H1 heading', 8, count($h1s) === 1 && trim($h1s[0]['text']) !== '' ? 'pass' : 'fail',
            count($h1s) === 1 ? 'The page has exactly one main heading.' : (count($h1s) === 0 ? 'Add a main heading (H1).' : 'The page has '.count($h1s).' H1 headings. Keep one H1 and use H2/H3 for sections.'));

        $levels = array_column($headings, 'level');
        $skipped = false;
        for ($i = 1; $i < count($levels); $i++) {
            if ($levels[$i] > $levels[$i - 1] + 1) {
                $skipped = true;
            }
        }
        $hasH2 = in_array(2, $levels, true);
        $add('heading_structure', 'Content', 'Heading structure', 5, $hasH2 && ! $skipped ? 'pass' : 'warn',
            ! $hasH2 ? 'Break the content into sections with H2 headings.' : ($skipped ? 'A heading level is skipped (e.g. H1 straight to H3). Use H2 before H3.' : 'Headings follow a clear H1 → H2 → H3 order.'));

        $add('content_length', 'Content', 'Content length', 8,
            $words >= self::MIN_WORDS ? 'pass' : ($words >= 150 ? 'warn' : 'fail'),
            "{$words} words. Pages with at least ".self::MIN_WORDS.' words of useful content give search engines more to understand.');

        $add('internal_links', 'Content', 'Internal links', 5, count($links) > 0 ? 'pass' : 'warn',
            count($links) > 0 ? count($links).' link'.(count($links) === 1 ? '' : 's').' to other pages on the site.' : 'Link to at least one related page on the website (e.g. Services or Contact).');

        $missingAlt = array_filter($images, fn ($img) => trim($img['alt']) === '');
        $add('image_alt', 'Content', 'Image alt text', 5, $missingAlt === [] ? 'pass' : 'fail',
            $images === [] ? 'No images on the page.' : ($missingAlt === [] ? 'Every image has alt text.' : count($missingAlt).' image'.(count($missingAlt) === 1 ? ' is' : 's are').' missing alt text: '.implode(', ', array_column($missingAlt, 'where')).'.'));

        // Technical
        $slugOk = $page['slug'] === '' || (preg_match(Website::SLUG_PATTERN, $page['slug']) && strlen($page['slug']) <= 75 && substr_count($page['slug'], '/') <= 2);
        $add('url_structure', 'Technical', 'URL structure', 5, $slugOk ? 'pass' : 'warn',
            $slugOk ? 'Short, lower-case URL with hyphens: '.Website::path($page) : 'Keep the URL short (under 75 characters), lower-case and hyphenated, with no more than three parts.');

        $canonical = trim($seo['canonical']);
        $canonicalValid = $canonical === '' || filter_var($canonical, FILTER_VALIDATE_URL);
        $canonicalSelf = $canonical === '' || rtrim($canonical, '/') === rtrim(Website::url($page), '/');
        $add('canonical', 'Technical', 'Canonical URL', 4, ! $canonicalValid ? 'fail' : ($canonicalSelf ? 'pass' : 'warn'),
            ! $canonicalValid ? 'The canonical URL is not a valid absolute URL.' : ($canonical === '' ? 'Uses the page\'s own URL as canonical (recommended).' : ($canonicalSelf ? 'Canonical points to this page.' : 'Canonical points to another URL, so search engines will treat this page as a duplicate of it.')));

        $add('indexing', 'Technical', 'Indexing', 5,
            $page['status'] !== 'published' ? 'warn' : ($seo['index'] ? 'pass' : 'fail'),
            $page['status'] !== 'published' ? 'The page is a draft, so it is not live yet.' : ($seo['index'] ? 'Search engines are allowed to index this page.' : 'The page is set to "noindex" and will not appear in search results.'));

        $ogMissing = array_keys(array_filter(['title' => $seo['og_title'], 'description' => $seo['og_description'], 'image' => $seo['og_image']], fn ($v) => trim((string) $v) === ''));
        $add('open_graph', 'Technical', 'Social sharing (Open Graph)', 4, $ogMissing === [] ? 'pass' : 'warn',
            $ogMissing === [] ? 'Title, description and image are set for social shares.' : 'Missing Open Graph '.implode(', ', $ogMissing).'. The SEO title and description are used instead.');

        $schemaOk = $seo['schema'] !== 'custom' || is_array(json_decode($seo['schema_json'], true));
        $add('schema', 'Technical', 'Structured data', 3, $schemaOk ? 'pass' : 'fail',
            $seo['schema'] === 'custom' ? ($schemaOk ? 'Custom structured data is valid JSON.' : 'The custom structured data is not valid JSON.') : 'Structured data is generated automatically for this page type.');

        $total = array_sum(array_column($checks, 'weight'));
        $earned = array_sum(array_map(fn ($c) => $c['status'] === 'pass' ? $c['weight'] : ($c['status'] === 'warn' ? $c['weight'] / 2 : 0), $checks));
        $score = (int) round($earned / $total * 100);

        return [
            'score' => $score,
            'status' => $score >= 80 ? 'good' : ($score >= 50 ? 'warn' : 'poor'),
            'label' => $score >= 80 ? 'Good' : ($score >= 50 ? 'Needs improvement' : 'Poor'),
            'checks' => $checks,
            'counts' => [
                'pass' => count(array_filter($checks, fn ($c) => $c['status'] === 'pass')),
                'warn' => count(array_filter($checks, fn ($c) => $c['status'] === 'warn')),
                'fail' => count(array_filter($checks, fn ($c) => $c['status'] === 'fail')),
            ],
            'words' => $words,
        ];
    }

    /** SEO title, meta description and focus keyword are all filled in. */
    public static function hasMetadata(array $page): bool
    {
        return trim($page['seo']['meta_title']) !== '' && trim($page['seo']['meta_description']) !== '' && trim($page['seo']['focus_keyword']) !== '';
    }

    /** At least one rule fails outright. */
    public static function hasIssues(array $report): bool
    {
        return $report['counts']['fail'] > 0;
    }
}

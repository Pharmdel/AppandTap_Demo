@php
    use App\Support\Website;

    // The page's SEO metadata, rendered into the public HTML. Empty fields fall
    // back sensibly (page title, summary, own URL); previews are never indexed.
    $seo = $page['seo'];
    $url = Website::url($page);
    $metaTitle = $seo['meta_title'] ?: $page['title'].' | Champion Pharmacy';
    $metaDescription = $seo['meta_description'] ?: $page['summary'];
    $canonical = $seo['canonical'] ?: $url;
    $robots = $preview ? 'noindex, nofollow' : ($seo['index'] ? 'index' : 'noindex').', '.($seo['follow'] ? 'follow' : 'nofollow');
    $absolute = fn (?string $src) => $src ? (str_starts_with($src, 'data:') ? null : url($src)) : null;
    $ogImage = $absolute($seo['og_image'] ?: $page['hero_image']);
    $schema = Website::schema($page);
@endphp
<title>{{ $metaTitle }}</title>
@if ($metaDescription)
    <meta name="description" content="{{ $metaDescription }}">
@endif
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Champion Pharmacy">
<meta property="og:title" content="{{ $seo['og_title'] ?: $metaTitle }}">
@if ($seo['og_description'] ?: $metaDescription)
    <meta property="og:description" content="{{ $seo['og_description'] ?: $metaDescription }}">
@endif
<meta property="og:url" content="{{ $url }}">
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endif
<meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $seo['og_title'] ?: $metaTitle }}">
@if ($schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endif

<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · PharmdelIntel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pharmintel.css') }}?v={{ @filemtime(public_path('css/pharmintel.css')) ?: 1 }}">
</head>
<body>
<div class="pi-shell">
    <nav class="pi-nav" aria-label="Main">
        <div class="pi-brand">
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" aria-hidden="true"><rect x="1" y="1" width="28" height="28" rx="8" stroke="#6CB2FF" stroke-width="2"/><path d="M15 8v14M8 15h14" stroke="#6CB2FF" stroke-width="2.5" stroke-linecap="round"/></svg>
            <span>PharmdelIntel</span>
        </div>

        @foreach (\App\Support\PharmIntel::nav() as $section => $links)
            <div class="pi-nav-heading">{{ strtoupper($section) }}</div>
            @foreach ($links as $link)
                @if ($link['route'])
                    @php $isActive = ($link['key'] ?? null) === $active; @endphp
                    <a @class(['pi-nav-link', 'is-active' => $isActive])
                       href="{{ route($link['route']) }}{{ isset($link['anchor']) ? '#'.$link['anchor'] : '' }}"@if ($isActive) aria-current="page"@endif>{{ $link['label'] }}</a>
                @else
                    {{-- Page not built yet. --}}
                    <span class="pi-nav-link is-disabled" title="Coming soon">{{ $link['label'] }}</span>
                @endif
            @endforeach
        @endforeach

        <div class="pi-nav-footer">Signed in as Superintendent Pharmacist<br>Role: Approver</div>
    </nav>

    <main class="pi-main">
        @yield('content')
    </main>
</div>

<script src="{{ asset('js/pharmintel.js') }}?v={{ @filemtime(public_path('js/pharmintel.js')) ?: 1 }}" defer></script>
</body>
</html>

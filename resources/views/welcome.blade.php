<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>AppAndTap</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

        {{-- Stamped with the file's own mtime so a change is picked up
             immediately instead of a stale copy being served from cache. --}}
        <link rel="stylesheet" href="{{ asset('css/shell.css') }}?v={{ @filemtime(public_path('css/shell.css')) ?: 1 }}">
    </head>
    <body>
        @include('partials.preview-bar')

        <section class="mode-panel is-active" data-panel="web">
            <iframe class="web-frame" src="{{ route('pharmacy-portal.dashboard') }}" title="AppAndTap portal"></iframe>
        </section>

        <section class="mode-panel" data-panel="app">
            <div class="app-stage">
                {{-- The screen cutout in the frame PNG is transparent, so the
                     app sits behind the image and the bezel and Dynamic Island
                     fall over it. The app is driven by tapping inside the phone. --}}
                <div class="phone">
                    <div class="phone-screen">
                        <iframe class="app-frame" title="AppAndTap mobile app" src="{{ route('app.home') }}"></iframe>
                    </div>
                    <img class="phone-shell" src="{{ asset('images/iphone-15-pro.png') }}" alt="iPhone 15 Pro">
                </div>
            </div>
        </section>

        {{-- PharmIntel, the website-growth dashboard. Loaded only when the
             tab is first opened (data-src), so the preview stays quick. --}}
        <section class="mode-panel" data-panel="website">
            <iframe class="web-frame website-frame" data-src="{{ route('pharmintel.seo-health') }}" title="PharmdelIntel website dashboard"></iframe>
        </section>

        <script src="{{ asset('js/shell.js') }}?v={{ @filemtime(public_path('js/shell.js')) ?: 1 }}" defer></script>
    </body>
</html>

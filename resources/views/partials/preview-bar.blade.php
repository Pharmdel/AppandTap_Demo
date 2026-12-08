@php
    // The preview bar. On the preview shell ($current = null) Web, App and
    // Website are tabs that switch its panels (shell.js); on the patient's
    // website and booking pages ($current = 'patient') they are links back
    // to the shell with that panel open. Patient always opens the website.
    $current ??= null;
    $tabs = ['web' => 'Web', 'app' => 'App', 'patient' => 'Patient', 'website' => 'Website'];
@endphp
<link rel="stylesheet" href="{{ asset('css/preview-bar.css') }}?v={{ @filemtime(public_path('css/preview-bar.css')) ?: 1 }}">
<div class="preview-bar">
    <div class="mode-switch" role="tablist" aria-label="View mode" data-index="{{ $current ? array_search($current, array_keys($tabs)) : 0 }}">
        <span class="mode-switch-indicator" aria-hidden="true"></span>
        @foreach ($tabs as $mode => $label)
            @if ($mode === 'patient')
                <a @class(['mode-btn', 'is-active' => $current === 'patient']) href="{{ route('website') }}"{!! $current === 'patient' ? ' aria-current="page"' : '' !!}>Patient</a>
            @elseif ($current === null)
                <button type="button" @class(['mode-btn', 'is-active' => $mode === 'web']) data-mode="{{ $mode }}" role="tab" aria-selected="{{ $mode === 'web' ? 'true' : 'false' }}">{{ $label }}</button>
            @else
                <a class="mode-btn" href="{{ route('preview', ['mode' => $mode]) }}">{{ $label }}</a>
            @endif
        @endforeach
    </div>
    <a class="preview-link" href="https://website2.appandtap.com/#/pharmacies">Pharmdel Login</a>
</div>

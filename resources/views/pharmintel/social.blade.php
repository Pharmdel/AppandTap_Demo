@extends('pharmintel.layout', ['title' => 'Social studio'])

@php
    $postStyle = ['scheduled' => 'pi-post-scheduled', 'awaiting' => 'pi-post-awaiting', 'draft' => 'pi-post-draft'];
@endphp

@section('content')
    <header class="pi-header">
        <div>
            <h1 class="pi-title">Social studio</h1>
            <div class="pi-muted pi-mt-6">Brief it in plain English → AI creates image, animation or video in your brand → compliance check → schedule.</div>
        </div>
        <div class="pi-row-wrap">
            <button type="button" class="btn btn2">Seasonal plan (Oct–Dec)</button>
            <button type="button" class="btn">New post</button>
        </div>
    </header>

    <div class="pi-split">
        <section class="card pi-stack-14 pi-split-half" aria-labelledby="bk">
            <div class="pi-section-row">
                <h2 id="bk" class="pi-h3">Brand kit</h2>
                <button type="button" class="btn btn2 btn-xs">Edit</button>
            </div>
            <div class="pi-row pi-gap-12">
                <div class="pi-logo-slot">[LOGO]</div>
                <div class="pi-row pi-gap-6">
                    <div class="pi-swatch" style="background: #0B6E4E" aria-label="Pharmacy primary colour"></div>
                    <div class="pi-swatch" style="background: #12261E" aria-label="Pharmacy dark colour"></div>
                    <div class="pi-swatch" style="background: #5FD3A5" aria-label="Pharmacy accent colour"></div>
                    <div class="pi-swatch pi-swatch-light" style="background: #F4F5F2" aria-label="Pharmacy light colour"></div>
                </div>
            </div>
            <div class="pi-brand-rule"><span class="lbl">Tone:</span> warm, local, plain English, reading age 9–11</div>
            <div class="pi-brand-rule"><span class="lbl">Never say:</span> “cure”, “guaranteed”, “miracle”, any prescription-medicine brand name</div>
            <div class="pi-brand-rule"><span class="lbl">Always add:</span> “Eligibility criteria apply” on NHS services · branch link</div>
            <div class="pi-brand-rule"><span class="lbl">Images:</span> no real patients without written consent; AI images labelled</div>
        </section>

        <section class="card pi-stack-10 pi-split-half" aria-labelledby="pl">
            <h2 id="pl" class="pi-h3">Connected platforms</h2>
            @foreach ($platforms as $platform)
                <div class="pi-platform">
                    <div class="pi-platform-icon">{{ $platform['initials'] }}</div>
                    <div class="pi-platform-text">
                        <div class="pi-check-rule">{{ $platform['name'] }}</div>
                        <div class="pi-check-detail">{{ $platform['handle'] }}</div>
                    </div>
                    @if ($platform['connected'])
                        <span class="chip chip-green">Connected</span>
                    @else
                        <button type="button" class="btn btn2 btn-xs">Connect</button>
                    @endif
                </div>
            @endforeach
        </section>
    </div>

    <section class="card pi-composer" aria-labelledby="cmp">
        <div class="pi-stack-14 pi-composer-form">
            <h2 id="cmp" class="pi-h2">Create a post</h2>
            <label class="lbl pi-field-col" for="brief">Your instruction
                <textarea id="brief" rows="4" class="pi-textarea">Remind people flu jabs are available at our Shropshire branches. Friendly, mention walk-ins and online booking. Post Tuesday morning.</textarea>
            </label>
            <div class="lbl">Format</div>
            <div class="pi-formats" role="group" aria-label="Format" data-pi-choice data-pi-target="[data-pi-format-badge]">
                @foreach ($formats as $i => $format)
                    <button type="button" @class(['pi-format', 'is-active' => $i === 0]) aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" data-pi-option data-pi-value="{{ $format['name'] }}">
                        <span class="pi-format-name">{{ $format['name'] }}</span>
                        <span class="pi-format-desc">{{ $format['description'] }}</span>
                    </button>
                @endforeach
            </div>
            <div class="pi-meta-grid">
                <label class="lbl pi-field-col">Branches
                    <select class="pi-select pi-select-sm">
                        <option>Shropshire (12)</option>
                        <option>All 18 branches</option>
                        <option>One branch…</option>
                    </select>
                </label>
                <label class="lbl pi-field-col">Schedule
                    <select class="pi-select pi-select-sm">
                        <option>Tue 13 Oct · 08:30 (best time)</option>
                        <option>Post now</option>
                        <option>Repeat weekly until 30 Nov</option>
                    </select>
                </label>
            </div>
            <div class="pi-row-wrap">
                <button type="button" class="btn">Generate 3 versions</button>
                <button type="button" class="btn btn2">Use a template</button>
            </div>
        </div>

        <div class="pi-stack-12 pi-composer-preview">
            <div class="lbl">Preview · Instagram · version 1 of 3</div>
            <div class="pi-post-card">
                <div class="pi-post-art">
                    <div class="pi-post-art-top">
                        <span class="chip pi-post-badge" data-pi-format-badge>{{ $formats[0]['name'] }}</span>
                        <span class="pi-post-logo">[LOGO]</span>
                    </div>
                    <div class="pi-post-ring" aria-hidden="true"></div>
                    <div>
                        <div class="pi-post-headline">Flu jabs are here.</div>
                        <div class="pi-post-sub">Walk in or book online at your local Champion Pharmacy.</div>
                        <div class="pi-post-small">NHS eligibility criteria apply · Private vaccine also available</div>
                    </div>
                </div>
                <div class="pi-post-caption">Flu season is here. Eligible adults can get a free NHS flu vaccine at our Shropshire branches, and a private vaccine is available if you’re not eligible. Walk in or book online — link in bio. #FluJab #Shropshire</div>
            </div>
            <div class="pi-row-wrap pi-gap-6">
                <span class="chip chip-green">No POM named</span>
                <span class="chip chip-green">Eligibility line present</span>
                <span class="chip chip-green">AI image labelled</span>
                <span class="chip chip-amber">Check: Ludlow hours changed this week</span>
            </div>
        </div>
    </section>

    <section class="card pi-stack-14" aria-labelledby="cal">
        <div class="pi-section-row">
            <h2 id="cal" class="pi-h2">Week of 12 October</h2>
            <div class="pi-row-wrap pi-gap-6">
                <span class="chip chip-green">Scheduled</span>
                <span class="chip chip-amber">Awaiting approval</span>
                <span class="chip chip-indigo">Draft</span>
            </div>
        </div>
        <div class="pi-scroll">
            <div class="pi-calendar">
                @foreach ($week as $day)
                    <div class="pi-day">
                        <div class="pi-day-name">{{ $day['day'] }}</div>
                        @foreach ($day['posts'] as $post)
                            <div class="pi-post {{ $postStyle[$post['status']] }}">
                                <div class="pi-post-meta">{{ $post['time'] }} · {{ $post['platform'] }}</div>
                                <div class="pi-post-title">{{ $post['title'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

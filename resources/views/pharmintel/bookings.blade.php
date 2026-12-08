@extends('pharmintel.layout', ['title' => 'Bookings & demand'])

@php
    $slotChip = ['low' => 'chip-amber', 'free' => 'chip-blue', 'full' => 'chip-red', 'walk' => 'chip-grey'];
    $adChip = ['Live' => 'chip-green', 'Blocked' => 'chip-red'];
@endphp

@section('content')
    <header class="pi-header">
        <div class="pi-stack-8">
            <div class="pi-row-wrap">
                <span class="chip chip-green">Booking diary connected</span>
                <span class="chip chip-amber">Demo data</span>
            </div>
            <h1 class="pi-title">Bookings &amp; demand</h1>
            <div class="pi-muted">Your diary decides what gets promoted: free slots are pushed, full services are paused.</div>
        </div>
        <div class="pi-row-wrap">
            <button type="button" class="btn btn2">Next 7 days</button>
            <button type="button" class="btn">Promote free slots now</button>
        </div>
    </header>

    <section class="pi-kpis" aria-label="This week">
        @foreach ($kpis as $kpi)
            <div class="card pi-stack-6">
                <div class="lbl pi-kpi-label">{{ $kpi['label'] }}</div>
                <div class="mono pi-kpi-value">{{ $kpi['value'] }}</div>
                <div class="pi-kpi-note">{{ $kpi['note'] }}</div>
            </div>
        @endforeach
    </section>

    <div class="pi-split pi-split-top">
        <section class="card pi-flush pi-split-wide" aria-labelledby="slots">
            <div class="pi-section-head">
                <div>
                    <h2 id="slots" class="pi-h2">Free slots → automatic promotion</h2>
                    <div class="pi-sub">Read from each branch diary every hour. Actions follow your rules on the right.</div>
                </div>
            </div>
            <div class="pi-scroll">
                <table class="pi-table pi-slots">
                    <thead>
                        <tr><th>Branch</th><th>Service</th><th>Free (7d)</th><th>Status</th><th>What PharmdelIntel does</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($slots as $slot)
                            <tr>
                                <td class="pi-strong">{{ $slot['branch'] }}</td>
                                <td>{{ $slot['service'] }}</td>
                                <td class="mono pi-strong">{{ $slot['free'] }}</td>
                                <td><span class="chip {{ $slotChip[$slot['status']] }}">{{ $slot['label'] }}</span></td>
                                <td class="pi-issue">{{ $slot['action'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card pi-stack-12 pi-split-narrow" aria-labelledby="rules">
            <h2 id="rules" class="pi-h3">Promotion rules</h2>
            @foreach ($rules as $rule)
                <label class="pi-ack pi-rule">
                    <input type="checkbox" @checked($rule['on'])>
                    <span>{{ $rule['text'] }}</span>
                </label>
            @endforeach
        </section>
    </div>

    <div class="pi-split pi-split-top">
        <section class="card pi-stack-14 pi-split-wide" aria-labelledby="fun">
            <h2 id="fun" class="pi-h2">Booking funnel · all services, last 30 days</h2>
            @foreach ($funnel as $step)
                <div class="pi-funnel-row">
                    <div class="pi-semibold">{{ $step['step'] }}</div>
                    <div class="pi-funnel-track"><div @class(['pi-funnel-bar', 'is-drop' => $step['drop']]) style="width: {{ $step['width'] }}%"></div></div>
                    <div class="mono pi-strong pi-funnel-count">{{ number_format($step['count']) }}</div>
                </div>
            @endforeach
            <div class="pi-alert"><strong>Biggest drop:</strong> 31% leave at the health questionnaire. It has 12 required questions and is hard to use on a phone. Suggested fix: ask 4 screening questions online and the rest in the consultation.</div>
            <div class="pi-abtest">
                <div>
                    <div class="lbl">A/B test · running 9 days</div>
                    <div class="pi-strong pi-mt-4">“Book a free NHS consultation” vs “Book now”</div>
                </div>
                <div class="pi-row-wrap pi-gap-16">
                    <div>
                        <div class="lbl">Variant B</div>
                        <div class="mono pi-abtest-value" style="color: #0F6B45">+14%</div>
                    </div>
                    <div>
                        <div class="lbl">Confidence</div>
                        <div class="mono pi-abtest-value">92%</div>
                    </div>
                    <button type="button" class="btn btn2">Make B the winner</button>
                </div>
            </div>
        </section>

        <section class="card pi-stack-12 pi-split-narrow" aria-labelledby="rev">
            <h2 id="rev" class="pi-h3">Where bookings come from</h2>
            <div class="pi-scroll">
                <table class="pi-table pi-channels">
                    <thead>
                        <tr><th>Channel</th><th>Bookings</th><th>Revenue</th><th>Return</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($channels as $channel)
                            <tr>
                                <td class="pi-semibold">{{ $channel['name'] }}</td>
                                <td class="mono">{{ $channel['bookings'] }}</td>
                                <td class="mono">{{ $channel['revenue'] }}</td>
                                <td class="mono pi-strong">{{ $channel['return'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pi-note">Revenue counts private services. NHS services are counted by volume, since payment comes from NHS fees.</div>
        </section>
    </div>

    <section class="card pi-stack-12" aria-labelledby="ads">
        <div class="pi-section-row">
            <h2 id="ads" class="pi-h2">Ads manager</h2>
            <button type="button" class="btn">New campaign</button>
        </div>
        <div class="pi-note">Google and Meta campaigns run through the same compliance checks as your website. Anything promoting a prescription-only medicine is blocked before it reaches the ad platform.</div>
        <div class="pi-findings">
            @foreach ($ads as $ad)
                <div class="pi-finding">
                    <div class="pi-section-row">
                        <span class="pi-finding-area">{{ $ad['platform'] }}</span>
                        <span class="chip {{ $adChip[$ad['status']] }}">{{ $ad['status'] }}</span>
                    </div>
                    <div class="pi-finding-title">{{ $ad['name'] }}</div>
                    <div class="pi-finding-fix">{{ $ad['detail'] }}</div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

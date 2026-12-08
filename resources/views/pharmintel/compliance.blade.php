@extends('pharmintel.layout', ['title' => 'Compliance centre'])

@php
    $alertChip = ['ready' => 'chip-blue', 'review' => 'chip-amber', 'unused' => 'chip-grey'];
    $riskChip = ['ok' => 'chip-green', 'medium' => 'chip-amber', 'high' => 'chip-red'];
@endphp

@section('content')
    <header class="pi-header">
        <div class="pi-stack-8">
            <div class="pi-row-wrap">
                <span class="chip chip-amber">Demo data · alerts below are examples</span>
            </div>
            <h1 class="pi-title">Compliance centre</h1>
            <div class="pi-muted">Rules by nation: England, Wales, Scotland and Northern Ireland follow the GPhC; Republic of Ireland follows the PSI and HPRA.</div>
        </div>
        <div class="pi-row-wrap">
            <button type="button" class="btn btn2">Rule sets</button>
            <a href="#pack" class="btn">Inspection pack</a>
        </div>
    </header>

    <section class="card pi-stack-12" aria-labelledby="watch">
        <div class="pi-section-row">
            <h2 id="watch" class="pi-h2">Regulation watch</h2>
            <div class="lbl pi-kpi-label">Checks NHS England, NHS Wales, NHS Scotland, HSCNI, GPhC, MHRA, ASA, ICO, PSI and HPRA daily</div>
        </div>
        @foreach ($alerts as $alert)
            <div class="pi-alert-row">
                <span class="chip pi-source-chip">{{ $alert['source'] }}</span>
                <div class="pi-alert-text">
                    <div class="pi-finding-title">{{ $alert['title'] }}</div>
                    <div class="pi-finding-area">{{ $alert['impact'] }}</div>
                </div>
                <span class="chip {{ $alertChip[$alert['status']] }}">{{ $alert['label'] }}</span>
            </div>
        @endforeach
    </section>

    <div class="pi-split pi-split-top">
        <section class="card pi-stack-12 pi-split-wide" aria-labelledby="ck">
            <h2 id="ck" class="pi-h2">Cookies &amp; tracking</h2>
            <div class="pi-note">Visits every page as a new visitor who hasn’t clicked the cookie banner, and records what fires.</div>
            <div class="pi-scroll">
                <table class="pi-table pi-trackers">
                    <thead>
                        <tr><th>Tracker</th><th>Before consent?</th><th>Where</th><th>Risk</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($trackers as $tracker)
                            <tr>
                                <td class="pi-strong">{{ $tracker['name'] }}</td>
                                <td><span class="chip {{ $riskChip[$tracker['risk']] }}">{{ $tracker['before'] }}</span></td>
                                <td class="pi-note">{{ $tracker['where'] }}</td>
                                <td class="pi-note">{{ $tracker['note'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pi-row-wrap">
                <button type="button" class="btn">Block until consent</button>
                <button type="button" class="btn btn2">Exclude sensitive pages</button>
            </div>
        </section>

        <section class="card pi-stack-12 pi-split-narrow" aria-labelledby="a11y">
            <div class="pi-pillar-head">
                <h2 id="a11y" class="pi-h3">Accessibility · WCAG 2.2 AA</h2>
                <span class="mono pi-kpi-value" style="color: #A35A06">71</span>
            </div>
            @foreach ($a11y as $item)
                <div class="pi-count-row">
                    <span class="mono pi-strong">{{ $item['count'] }}</span>
                    <span>{{ $item['issue'] }}</span>
                </div>
            @endforeach
            <button type="button" class="btn btn2">Fix 41 automatically</button>
        </section>
    </div>

    <div class="pi-split pi-split-top">
        <section class="card pi-stack-12 pi-split-half" aria-labelledby="ai">
            <h2 id="ai" class="pi-h3">Rules for AI images &amp; video</h2>
            @foreach ($aiRules as $rule)
                <label class="pi-ack pi-rule">
                    <input type="checkbox" checked>
                    <span>{{ $rule }}</span>
                </label>
            @endforeach
            <div class="lbl pi-kpi-label pi-mt-4">Consent register</div>
            <div class="pi-section-row pi-note">
                <span>[PHARMACIST NAME] · video likeness</span>
                <span class="chip chip-green">Signed 3 Sep 2026</span>
            </div>
            <div class="pi-section-row pi-note">
                <span>[PHARMACIST NAME] · photo on profile</span>
                <span class="chip chip-amber">Awaiting signature</span>
            </div>
        </section>

        <section id="pack" class="card pi-signoff pi-stack-12 pi-split-half" aria-labelledby="pk">
            <h2 id="pk" class="pi-h3">GPhC inspection evidence pack</h2>
            <div class="pi-note">One PDF showing how your online content is governed, ready for an inspector or the superintendent.</div>
            @foreach ($pack as $row)
                <div class="pi-section-row pi-pack-row">
                    <span>{{ $row['label'] }}</span>
                    <span class="mono pi-strong">{{ $row['value'] }}</span>
                </div>
            @endforeach
            <div class="pi-meta-grid">
                <label class="pi-field">From
                    <select class="pi-select pi-select-sm">
                        <option>Last 12 months</option>
                        <option>Since last inspection</option>
                    </select>
                </label>
                <label class="pi-field">Branches
                    <select class="pi-select pi-select-sm">
                        <option>All 18</option>
                        <option>One branch…</option>
                    </select>
                </label>
            </div>
            <button type="button" class="btn">Export evidence pack (PDF)</button>
        </section>
    </div>
@endsection

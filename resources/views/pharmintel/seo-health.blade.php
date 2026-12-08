@extends('pharmintel.layout', ['title' => 'SEO health'])

@php
    use App\Support\PharmIntel;

    $typeChip = ['NHS' => 'chip-green', 'Private' => 'chip-indigo'];
    $complianceChip = ['Blocker' => 'chip-red', 'Review' => 'chip-amber', 'Pass' => 'chip-green'];
    $findingChip = ['Blocker' => 'chip-red', 'SEO' => 'chip-indigo', 'Bookings' => 'chip-amber'];
@endphp

@section('content')
    <header class="pi-header">
        <div class="pi-stack-8">
            <div class="pi-row-wrap">
                <label for="site" class="pi-label">Website</label>
                <select id="site" class="pi-select">
                    @foreach ($sites as $site)
                        <option>{{ $site }}</option>
                    @endforeach
                </select>
                <span class="chip chip-amber">Scores are demo data · findings tagged LIVE are from today’s crawl</span>
            </div>
            <h1 class="pi-title">SEO health</h1>
            <div class="pi-muted">Last full crawl: today 06:00 · next: tomorrow 06:00 · 64 pages · 29 service pages · 18 branch pages</div>
        </div>
        <div class="pi-row-wrap">
            <button class="btn btn2" type="button">Export report</button>
            <button class="btn" type="button">Run audit now</button>
        </div>
    </header>

    <section class="pi-scores" aria-label="Scores">
        <div class="card pi-overall">
            <div class="pi-ring" style="--pct: 62%">
                <div class="pi-ring-inner">
                    <div class="mono pi-ring-value">62</div>
                    <div class="pi-ring-of">/ 100</div>
                </div>
            </div>
            <div class="pi-stack-6">
                <div class="pi-overall-label">Overall site score</div>
                <div class="pi-overall-delta">+4 since last week</div>
                <div class="pi-overall-note">3 compliance blockers must clear before any auto-push.</div>
            </div>
        </div>

        @foreach ($pillars as $pillar)
            @php $colour = PharmIntel::scoreColour($pillar['score']); @endphp
            <div class="card pi-stack-10">
                <div class="pi-pillar-head">
                    <div class="pi-pillar-name">{{ $pillar['name'] }}</div>
                    <div class="mono pi-pillar-score" style="color: {{ $colour }}">{{ $pillar['score'] }}</div>
                </div>
                <div class="pi-bar"><div style="width: {{ $pillar['score'] }}%; background: {{ $colour }}"></div></div>
                <div class="pi-note">{{ $pillar['note'] }}</div>
            </div>
        @endforeach
    </section>

    <section class="card pi-flush" aria-labelledby="svc">
        <div class="pi-section-head">
            <div>
                <h2 id="svc" class="pi-h2">Service pages — rated for search &amp; bookings</h2>
                <div class="pi-sub">Each page is scored on SEO, content quality, booking conversion and compliance. Click a fix to open the AI rewrite.</div>
            </div>
            <div class="pi-row-wrap">
                <span class="chip chip-green">NHS · 11</span>
                <span class="chip chip-indigo">Private · 15</span>
                <span class="chip chip-red">Blockers · 3</span>
            </div>
        </div>
        <div class="pi-scroll">
            <table class="pi-table pi-services">
                <thead>
                    <tr>
                        <th>Service</th><th>Type</th><th>Score</th><th>SEO</th><th>Bookings</th><th>Compliance</th><th>Top issue</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td class="pi-strong">{{ $service['name'] }}</td>
                            <td><span class="chip {{ $typeChip[$service['type']] }}">{{ $service['type'] }}</span></td>
                            <td class="mono pi-score" style="color: {{ PharmIntel::scoreColour($service['score']) }}">{{ $service['score'] }}</td>
                            <td class="mono">{{ $service['seo'] }}</td>
                            <td class="mono">{{ $service['bookings'] }}</td>
                            <td><span class="chip {{ $complianceChip[$service['compliance']] }}">{{ $service['compliance'] }}</span></td>
                            <td class="pi-issue">
                                {{ $service['issue'] }}
                                @if ($service['live'])
                                    <span class="chip chip-blue">LIVE</span>
                                @endif
                            </td>
                            <td><a href="{{ route('pharmintel.service') }}" class="btn btn2 btn-sm">AI fix</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="pi-split">
        <section id="competitors" class="card pi-stack-14 pi-split-wide" aria-labelledby="comp">
            <div class="pi-section-row">
                <h2 id="comp" class="pi-h2">Local competition</h2>
                <span class="chip chip-grey">Shrewsbury · Telford · Ludlow · Tipton</span>
            </div>
            <div class="pi-sub">Google position for booking-intent searches near each branch. Weekly tracking, alerts on any change of 3+ places.</div>
            <div class="pi-scroll">
                <table class="pi-table pi-rankings">
                    <thead>
                        <tr><th>Search term</th><th>You</th><th>[Competitor A]</th><th>[Competitor B]</th><th>Change</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($rankings as $row)
                            @php
                                $change = $row['change'];
                                [$changeText, $changeColour] = match (true) {
                                    $change === null => ['—', '#526075'],
                                    $change > 0 => ['▲ '.$change, '#0F6B45'],
                                    default => ['▼ '.abs($change), '#B42318'],
                                };
                            @endphp
                            <tr>
                                <td class="pi-semibold">{{ $row['term'] }}</td>
                                <td class="mono pi-strong">{{ $row['you'] }}</td>
                                <td class="mono">{{ $row['a'] }}</td>
                                <td class="mono">{{ $row['b'] }}</td>
                                <td class="mono pi-strong" style="color: {{ $changeColour }}">{{ $changeText }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pi-callout"><strong>What changed:</strong> [Competitor A] added an FAQ block and online booking to its travel clinic page last week. Suggested response is queued under Travel Health.</div>
        </section>

        <section id="automation" class="card pi-stack-16 pi-split-narrow" aria-labelledby="auto">
            <h2 id="auto" class="pi-h2">Automation &amp; publishing</h2>
            <fieldset class="pi-modes" data-pi-choice>
                <legend>How changes go live</legend>
                @foreach ($modes as $i => $mode)
                    <button type="button" @class(['pi-mode', 'is-active' => $i === 1]) aria-pressed="{{ $i === 1 ? 'true' : 'false' }}" data-pi-option>
                        <div class="pi-mode-title">{{ $mode['title'] }}</div>
                        <div class="pi-mode-desc">{{ $mode['description'] }}</div>
                    </button>
                @endforeach
            </fieldset>
            <div class="pi-cadence">
                <div><div class="pi-cadence-when">Daily</div><div class="pi-cadence-what">Crawl, broken links, rankings</div></div>
                <div><div class="pi-cadence-when">Weekly</div><div class="pi-cadence-what">Content refresh batch, competitor scan</div></div>
                <div><div class="pi-cadence-when">Monthly</div><div class="pi-cadence-what">Full report, seasonal service plan</div></div>
            </div>
            <div class="pi-note">Every push is versioned with one-click rollback. Clinical wording always needs pharmacist sign-off, whatever the mode.</div>
        </section>
    </div>

    <section id="compliance" class="card pi-stack-12" aria-labelledby="qw">
        <div class="pi-section-row">
            <h2 id="qw" class="pi-h2">Site-wide findings</h2>
            <span class="chip chip-blue">LIVE · championpharmacy.co.uk homepage, 8 Oct 2026</span>
        </div>
        <div class="pi-findings">
            @foreach ($findings as $finding)
                <div class="pi-finding">
                    <div class="pi-row">
                        <span class="chip {{ $findingChip[$finding['tag']] }}">{{ $finding['tag'] }}</span>
                        <span class="pi-finding-area">{{ $finding['area'] }}</span>
                    </div>
                    <div class="pi-finding-title">{{ $finding['title'] }}</div>
                    <div class="pi-finding-fix">{{ $finding['fix'] }}</div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

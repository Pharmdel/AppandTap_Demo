@extends('pharmintel.layout', ['title' => 'Group & benchmarks'])

@section('content')
    <header class="pi-header">
        <div class="pi-stack-8">
            <div class="pi-row-wrap">
                <span class="chip chip-amber">Demo data</span>
            </div>
            <h1 class="pi-title">Group &amp; benchmarks</h1>
            <div class="pi-muted">Set up in minutes, compare your branches, and see how you stack up against similar pharmacies.</div>
        </div>
        <div class="pi-row-wrap">
            <label for="workspace" class="pi-label">Workspace</label>
            <select id="workspace" class="pi-select">
                <option>Champion Pharmacy Group · 18 branches</option>
                <option>Champion Pharmacy Wales</option>
                <option>All clients (agency view)</option>
            </select>
        </div>
    </header>

    <section class="card pi-stack-14" aria-labelledby="ob">
        <h2 id="ob" class="pi-h2">New pharmacy setup</h2>
        <div class="pi-steps">
            @foreach ($steps as $i => $step)
                <div @class(['pi-step', 'is-now' => $step['state'] === 'now'])>
                    <div class="pi-step-head">
                        <span @class(['mono', 'pi-step-dot', 'is-done' => $step['state'] === 'done', 'is-now' => $step['state'] === 'now'])>{{ $step['state'] === 'done' ? '✓' : $i + 1 }}</span>
                        <span class="pi-strong">{{ $step['title'] }}</span>
                    </div>
                    <div class="pi-note">{{ $step['body'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="card pi-flush" aria-labelledby="lg">
        <div class="pi-section-head">
            <h2 id="lg" class="pi-h2">Branch league table</h2>
            <div class="pi-sorts" role="group" aria-label="Sort by" data-pi-choice data-pi-sort-target="#league">
                <button type="button" class="pi-sort is-active" aria-pressed="true" data-pi-option data-pi-sort="overall">Overall</button>
                <button type="button" class="pi-sort" aria-pressed="false" data-pi-option data-pi-sort="bookings">Bookings</button>
                <button type="button" class="pi-sort" aria-pressed="false" data-pi-option data-pi-sort="rating">Rating</button>
            </div>
        </div>
        <div class="pi-scroll">
            <table class="pi-table pi-league">
                <thead>
                    <tr><th>#</th><th>Branch</th><th>SEO</th><th>Bookings / wk</th><th>Rating</th><th>Reply time</th><th>Overall</th></tr>
                </thead>
                <tbody id="league">
                    @foreach ($branches as $i => $branch)
                        <tr data-overall="{{ $branch['overall'] }}" data-bookings="{{ $branch['bookings'] }}" data-rating="{{ $branch['rating'] }}">
                            <td class="mono pi-muted" data-pi-rank>{{ $i + 1 }}</td>
                            <td class="pi-strong">{{ $branch['name'] }}</td>
                            <td class="mono">{{ $branch['seo'] }}</td>
                            <td class="mono">{{ $branch['bookings'] }}</td>
                            <td class="mono">{{ number_format($branch['rating'], 1) }}</td>
                            <td>{{ $branch['reply'] }}</td>
                            <td class="mono pi-strong" style="color: {{ \App\Support\PharmIntel::scoreColour($branch['overall']) }}">{{ $branch['overall'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="pi-split pi-split-top">
        <section class="card pi-stack-16 pi-split-wide" aria-labelledby="bm">
            <div>
                <h2 id="bm" class="pi-h2">You vs similar pharmacies</h2>
                <div class="pi-sub">Anonymous comparison with groups of 10–25 branches on the App&amp;Tap network. No other pharmacy’s name or data is shown.</div>
            </div>
            <div class="pi-row-wrap pi-gap-16 pi-note">
                <span class="pi-legend"><span class="pi-legend-swatch"></span>You</span>
                <span class="pi-legend"><span class="pi-legend-mark"></span>Median</span>
                <span class="pi-legend"><span class="pi-legend-mark is-top"></span>Top 25%</span>
            </div>
            @foreach ($benchmarks as $benchmark)
                <div class="pi-stack-6">
                    <div class="pi-section-row">
                        <span class="pi-semibold">{{ $benchmark['name'] }}</span>
                        <span class="mono pi-strong">{{ $benchmark['you'] }}</span>
                    </div>
                    <div class="pi-bench">
                        <div class="pi-bench-bar" style="width: {{ $benchmark['bar'] }}%"></div>
                        <div class="pi-bench-mark" style="left: {{ $benchmark['median'] }}%"></div>
                        <div class="pi-bench-mark is-top" style="left: {{ $benchmark['top'] }}%"></div>
                    </div>
                    <div class="pi-kpi-note">{{ $benchmark['note'] }}</div>
                </div>
            @endforeach
        </section>

        <section class="card pi-stack-12 pi-split-narrow" aria-labelledby="ag">
            <h2 id="ag" class="pi-h2">Agency &amp; white-label</h2>
            <div class="pi-note">Marketing agencies manage several pharmacy clients from one login, under their own brand.</div>
            @foreach ($clients as $client)
                <div class="pi-section-row pi-pack-row">
                    <div>
                        <div class="pi-strong">{{ $client['name'] }}</div>
                        <div class="pi-kpi-note">{{ $client['meta'] }}</div>
                    </div>
                    <span class="mono pi-strong">{{ $client['score'] }}</span>
                </div>
            @endforeach
            <div class="pi-meta-grid">
                <div class="pi-callout"><div class="lbl">Report logo</div><div class="pi-mt-4">[AGENCY LOGO]</div></div>
                <div class="pi-callout"><div class="lbl">Report domain</div><div class="pi-mt-4">[REPORTS.AGENCY.CO.UK]</div></div>
            </div>
            <div class="lbl pi-mt-4">Plans</div>
            <div class="pi-plans">
                @foreach ($plans as $plan)
                    <div @class(['pi-plan', 'is-featured' => $plan['featured']])>
                        <div class="pi-strong">{{ $plan['name'] }}</div>
                        <div class="pi-kpi-note">{{ $plan['scope'] }}</div>
                        <div class="mono pi-note pi-mt-4">{{ $plan['price'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection

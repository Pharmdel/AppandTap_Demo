@extends('pharmintel.layout', ['title' => 'Campaigns & chat'])

@php
    $campaignChip = ['scheduled' => 'chip-blue', 'auto' => 'chip-green', 'fix' => 'chip-amber', 'blocked' => 'chip-red'];
    $pageChip = ['live' => 'chip-green', 'draft' => 'chip-blue', 'thin' => 'chip-red'];
@endphp

@section('content')
    <header class="pi-header">
        <div class="pi-stack-8">
            <div class="pi-row-wrap">
                <span class="chip chip-amber">Demo data</span>
            </div>
            <h1 class="pi-title">Campaigns, chat &amp; local pages</h1>
            <div class="pi-muted">Reach existing patients with consent, answer questions 24/7, and rank in every town you serve.</div>
        </div>
        <button type="button" class="btn">New campaign</button>
    </header>

    <section class="card pi-stack-16" aria-labelledby="em">
        <div class="pi-section-row">
            <h2 id="em" class="pi-h2">Email &amp; SMS</h2>
            <div class="pi-row-wrap">
                <span class="chip chip-blue">8,412 email contacts with marketing consent</span>
                <span class="chip chip-blue">5,903 SMS contacts with marketing consent</span>
            </div>
        </div>
        <div class="pi-split pi-split-top">
            <div class="pi-scroll pi-split-wide">
                <table class="pi-table pi-campaigns">
                    <thead>
                        <tr><th>Campaign</th><th>Channel</th><th>Audience</th><th>Status</th><th>Consent &amp; compliance</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($campaigns as $campaign)
                            <tr>
                                <td class="pi-strong">{{ $campaign['name'] }}</td>
                                <td>{{ $campaign['channel'] }}</td>
                                <td class="mono">{{ $campaign['audience'] }}</td>
                                <td><span class="chip {{ $campaignChip[$campaign['status']] }}">{{ $campaign['label'] }}</span></td>
                                <td class="pi-issue pi-note">{{ $campaign['note'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pi-stack-10 pi-split-narrow">
                <div class="lbl pi-kpi-label">SMS preview · 155 of 160 characters</div>
                <div class="pi-sms">Champion Pharmacy: flu jabs now available at Lunts Ludlow. Walk in or book at [SHORT LINK]. Eligibility applies for the free NHS jab. Reply STOP to opt out</div>
                <div class="pi-row-wrap pi-gap-6">
                    <span class="chip chip-green">Opt-out included</span>
                    <span class="chip chip-green">Sender identified</span>
                    <span class="chip chip-green">Sent 08:00–20:00 only</span>
                </div>
            </div>
        </div>
    </section>

    <section class="card pi-split" aria-labelledby="chat">
        <div class="pi-stack-14 pi-split-half">
            <h2 id="chat" class="pi-h2">Website chat assistant</h2>
            <fieldset class="pi-modes" data-pi-choice>
                <legend>How the assistant answers</legend>
                @foreach ($chatModes as $i => $mode)
                    <button type="button" @class(['pi-mode', 'is-active' => $i === 0]) aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" data-pi-option>
                        <div class="pi-mode-title">{{ $mode['title'] }}</div>
                        <div class="pi-mode-desc">{{ $mode['description'] }}</div>
                    </button>
                @endforeach
            </fieldset>
            <div class="pi-stack-8 pi-brand-rule">
                <div><strong>Learns from:</strong> approved service pages, NHS eligibility tables, opening hours, prices</div>
                <div><strong>Hands over when:</strong> symptoms sound serious (points to 999 / NHS 111), a clinical question needs a pharmacist (books a call-back), or someone is unhappy</div>
                <div><strong>Never:</strong> diagnoses, recommends a prescription-only medicine, or asks for health details in chat</div>
            </div>
            <div class="pi-cadence">
                <div><div class="pi-cadence-when">Chats this week</div><div class="mono pi-abtest-value">1,204</div></div>
                <div><div class="pi-cadence-when">Led to a booking</div><div class="mono pi-abtest-value">88</div></div>
                <div><div class="pi-cadence-when">To a pharmacist</div><div class="mono pi-abtest-value">41</div></div>
            </div>
        </div>
        <div class="pi-chat pi-split-half">
            <div class="lbl pi-kpi-label">Preview</div>
            <div class="pi-chat-user">Can my 4 year old be seen for an ear infection?</div>
            <div class="pi-chat-bot">Yes — under NHS Pharmacy First our pharmacists can assess ear infections in children aged 1 to 17, free of charge. The pharmacist will check it’s the right service for your child. Would you like to book?</div>
            <div class="pi-row-wrap">
                <span class="btn btn-sm pi-static-btn">Book at Ludlow</span>
                <span class="btn btn2 btn-sm pi-static-btn">Another branch</span>
            </div>
            <div class="pi-note">If your child is very unwell, call NHS 111 or 999 in an emergency.</div>
        </div>
    </section>

    <section class="card pi-stack-14" aria-labelledby="lp">
        <div class="pi-section-row">
            <div>
                <h2 id="lp" class="pi-h2">Local landing pages</h2>
                <div class="pi-sub">18 branches × 26 services = 468 possible pages. PharmdelIntel recommends only those with real local search demand.</div>
            </div>
            <div class="pi-row-wrap pi-gap-16">
                <div><div class="lbl pi-kpi-label">Recommended</div><div class="mono pi-abtest-value">42</div></div>
                <div><div class="lbl pi-kpi-label">Live</div><div class="mono pi-abtest-value">12</div></div>
                <div><div class="lbl pi-kpi-label">Too thin</div><div class="mono pi-abtest-value" style="color: #B42318">6</div></div>
            </div>
        </div>
        <div class="pi-warn">Each page needs at least 40% content unique to that branch — hours, parking, team, local FAQs — so Google doesn’t treat them as duplicates.</div>
        <div class="pi-findings">
            @foreach ($localPages as $page)
                <div class="pi-local-page">
                    <div>
                        <div class="pi-finding-title">{{ $page['title'] }}</div>
                        <div class="pi-finding-area">{{ $page['meta'] }}</div>
                    </div>
                    <span class="chip {{ $pageChip[$page['status']] }}">{{ $page['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>
@endsection

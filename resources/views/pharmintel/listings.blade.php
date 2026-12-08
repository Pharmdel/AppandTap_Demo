@extends('pharmintel.layout', ['title' => 'Listings & reviews'])

@php
    $cell = [
        'ok' => ['chip-green', 'Match'],
        'bad' => ['chip-red', 'Differs'],
        'none' => ['chip-grey', 'Not claimed'],
    ];
@endphp

@section('content')
    <header class="pi-header">
        <div class="pi-stack-8">
            <div class="pi-row-wrap">
                <span class="chip chip-amber">Demo data</span>
            </div>
            <h1 class="pi-title">Listings, reviews &amp; profiles</h1>
            <div class="pi-muted">One source of truth for hours and services, everywhere patients look.</div>
        </div>
        <button type="button" class="btn">Fix all mismatches</button>
    </header>

    <section class="card pi-flush" aria-labelledby="ls">
        <div class="pi-section-head">
            <div>
                <h2 id="ls" class="pi-h2">Listings in sync</h2>
                <div class="pi-sub">Hours, phone, services and address compared with your website every night.</div>
            </div>
            <div class="pi-row-wrap">
                <span class="chip chip-green">78 match</span>
                <span class="chip chip-red">7 differ</span>
                <span class="chip chip-grey">5 not claimed</span>
            </div>
        </div>
        <div class="pi-scroll">
            <table class="pi-table pi-listings">
                <thead>
                    <tr><th>Branch</th><th>NHS website</th><th>Google</th><th>Apple Maps</th><th>Bing</th><th>What’s wrong</th></tr>
                </thead>
                <tbody>
                    @foreach ($listings as $row)
                        <tr>
                            <td class="pi-strong">{{ $row['branch'] }}</td>
                            @foreach (['nhs', 'google', 'apple', 'bing'] as $site)
                                <td><span class="chip {{ $cell[$row[$site]][0] }}">{{ $cell[$row[$site]][1] }}</span></td>
                            @endforeach
                            <td class="pi-note">{{ $row['issue'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="card pi-split" aria-labelledby="rv">
        <div class="pi-stack-12 pi-split-narrow">
            <h2 id="rv" class="pi-h2">Reviews</h2>
            <div class="pi-row-wrap pi-baseline">
                <span class="mono pi-big-number">4.6</span>
                <span class="pi-muted">from 1,240 reviews across 18 branches</span>
            </div>
            <div class="pi-note">Review requests are sent after appointments to patients who agreed to be contacted. <strong>18%</strong> left a review this month.</div>
            <div class="pi-info">Replies never confirm someone is a patient or mention their health, even if the reviewer did.</div>
        </div>
        <div class="pi-stack-12 pi-split-wide">
            @foreach ($reviews as $review)
                <div class="pi-finding pi-review">
                    <div class="pi-section-row">
                        <span class="pi-strong">{{ $review['stars'] }} · {{ $review['branch'] }}</span>
                        <span class="lbl">{{ $review['when'] }}</span>
                    </div>
                    <div class="pi-review-text">{{ $review['text'] }}</div>
                    <div class="pi-callout pi-stack-6">
                        <div class="lbl">AI reply draft</div>
                        <div class="pi-review-text">{{ $review['reply'] }}</div>
                        <div class="pi-row-wrap">
                            <span class="chip chip-green">{{ $review['flag'] }}</span>
                            <button type="button" class="btn btn-sm">Approve &amp; post</button>
                            <button type="button" class="btn btn2 btn-sm">Edit</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="pi-split pi-split-top">
        <section class="card pi-stack-12 pi-split-wide" aria-labelledby="pp">
            <h2 id="pp" class="pi-h2">Pharmacist profiles</h2>
            <div class="pi-note">Shows real, registered people behind your advice. Google and patients both look for this.</div>
            <div class="pi-profiles">
                @foreach ($people as $person)
                    <div class="pi-finding">
                        <div class="pi-avatar">Photo</div>
                        <div class="pi-finding-title">{{ $person['name'] }}</div>
                        <div class="pi-note">{{ $person['role'] }}</div>
                        <span class="chip {{ $person['signed'] ? 'chip-green' : 'chip-red' }} pi-self-start">{{ $person['consent'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card pi-stack-12 pi-split-narrow" aria-labelledby="lang">
            <h2 id="lang" class="pi-h2">Languages</h2>
            @foreach ($languages as $language)
                <div class="pi-stack-6 pi-lang">
                    <div class="pi-section-row">
                        <span class="pi-strong">{{ $language['name'] }}</span>
                        <span class="mono pi-note">{{ $language['done'] }} / {{ $language['total'] }} pages</span>
                    </div>
                    <div class="pi-bar"><div style="width: {{ $language['width'] }}%; background: var(--pi-blue)"></div></div>
                    <div class="pi-kpi-note">{{ $language['note'] }}</div>
                </div>
            @endforeach
            <div class="pi-note">Clinical wording is machine-translated, then checked by a fluent reviewer before it goes live.</div>
        </section>
    </div>
@endsection

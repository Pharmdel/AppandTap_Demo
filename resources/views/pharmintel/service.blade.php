@extends('pharmintel.layout', ['title' => 'Service AI fix and sign-off'])

@php
    $checkChip = ['Fixed' => 'chip-blue', 'Pass' => 'chip-green', 'Human' => 'chip-amber'];
@endphp

@section('content')
    <header class="pi-header">
        <div class="pi-stack-8">
            <a href="{{ route('pharmintel.seo-health') }}" class="pi-back">← Service pages</a>
            <div class="pi-row-wrap">
                <span class="chip chip-green">NHS · Pharmacy First</span>
                <span class="chip chip-red">Compliance blocker</span>
                <span class="chip chip-blue">LIVE finding</span>
            </div>
            <h1 class="pi-title pi-title-sm">Pharmacy First – Impetigo</h1>
            <div class="pi-muted">/service/pharmacy-first-impetigo · used on 18 branch pages</div>
        </div>
        <div class="pi-row pi-score-change">
            <div class="card pi-score-box">
                <div class="pi-score-box-label">Now</div>
                <div class="mono pi-score-box-value" style="color: #B42318">41</div>
            </div>
            <svg width="28" height="16" viewBox="0 0 28 16" fill="none" aria-hidden="true"><path d="M2 8h22M18 2l6 6-6 6" stroke="#526075" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <div class="card pi-score-box pi-score-box-target">
                <div class="pi-score-box-label">After fix (est.)</div>
                <div class="mono pi-score-box-value" style="color: #0F6B45">82</div>
            </div>
        </div>
    </header>

    <div class="pi-split pi-split-top">
        <section class="card pi-stack-16 pi-split-wide" aria-labelledby="draft" data-pi-scope>
            <div class="pi-section-row">
                <h2 id="draft" class="pi-h2">AI proposal</h2>
                <div class="pi-toggle" role="group" aria-label="View" data-pi-choice>
                    <button type="button" class="pi-toggle-btn is-active" aria-pressed="true" data-pi-option data-pi-show="proposed">Proposed changes</button>
                    <button type="button" class="pi-toggle-btn" aria-pressed="false" data-pi-option data-pi-show="current">Current page</button>
                </div>
            </div>

            <div class="pi-meta-grid">
                <div class="pi-meta">
                    <div class="pi-meta-label">Title tag (58 chars)</div>
                    <div class="pi-meta-value pi-semibold">Impetigo Treatment – Free NHS Pharmacy First | Champion Pharmacy</div>
                </div>
                <div class="pi-meta">
                    <div class="pi-meta-label">Meta description (148 chars)</div>
                    <div class="pi-meta-value">Impetigo? Get assessed by a pharmacist at one of our 18 branches — free on the NHS for ages 1+. No GP appointment needed. Book or walk in today.</div>
                </div>
            </div>

            {{-- Proposed rewrite, shown as a diff against the live page. --}}
            <article class="pi-article" data-pi-panel="proposed">
                <h3><span class="del">Pharmacy First - Impetigo</span> <span class="ins">Impetigo treatment — free on the NHS at your local pharmacy</span></h3>
                <p>
                    <span class="del">If you’re 18 or older and experiencing a skin infection,</span>
                    <span class="ins">If you or your child has impetigo, you may not need a GP appointment. Through NHS Pharmacy First, our pharmacists can assess impetigo in people aged 1 year and over and, where clinically appropriate, supply treatment.</span>
                    <span class="del">our Pharmacy First service offers free expert advice and treatment from our trained pharmacists.</span>
                </p>
                <p class="ins">Some exclusions apply — your pharmacist will check the service is right for you, and will refer you to your GP if not.</p>
                <h4 class="ins">What happens at your appointment</h4>
                <ul class="ins">
                    <li>A private chat in our consultation room</li>
                    <li>The pharmacist asks about your symptoms and looks at the affected skin</li>
                    <li>You leave with advice, treatment if appropriate, or a referral</li>
                </ul>
                <h4 class="ins">When to get urgent help instead</h4>
                <p class="ins">If the infection is spreading quickly, you feel very unwell or have a high temperature, contact your GP or call NHS 111.</p>
                <div class="pi-row-wrap">
                    <span class="btn pi-static-btn">Book an impetigo consultation</span>
                    <span class="pi-note">or walk in — find your nearest branch</span>
                </div>
                <div class="pi-article-foot">Clinically reviewed by [PHARMACIST NAME], GPhC [NUMBER] · Next review due [DATE]</div>
            </article>

            {{-- The page as it is live today. --}}
            <article class="pi-article" data-pi-panel="current" hidden>
                <h3>Pharmacy First - Impetigo</h3>
                <p>If you’re 18 or older and experiencing a skin infection, our Pharmacy First service offers free expert advice and treatment from our trained pharmacists.</p>
                <div class="pi-row-wrap">
                    <span class="btn btn2 pi-static-btn">Book Appointment</span>
                </div>
            </article>

            <div class="pi-extras">
                <div class="pi-callout"><strong>Schema added:</strong> MedicalWebPage, Service, FAQPage (4 questions), Pharmacy for each branch</div>
                <div class="pi-callout"><strong>Internal links:</strong> Pharmacy First hub, branch finder, sore throat &amp; insect bite pages</div>
                <div class="pi-callout"><strong>Booking:</strong> CTA above the fold; pre-selects this service in your booking app</div>
            </div>
        </section>

        <aside class="pi-stack-16 pi-split-narrow">
            <section class="card pi-stack-12" aria-labelledby="cc">
                <h2 id="cc" class="pi-h3">Compliance checks</h2>
                @foreach ($checks as $check)
                    <div class="pi-check">
                        <span class="chip {{ $checkChip[$check['state']] }}">{{ $check['state'] }}</span>
                        <div>
                            <div class="pi-check-rule">{{ $check['rule'] }}</div>
                            <div class="pi-check-detail">{{ $check['detail'] }}</div>
                        </div>
                    </div>
                @endforeach
            </section>

            <section id="signoff" class="card pi-stack-14 pi-signoff" aria-labelledby="so" data-pi-signoff>
                <h2 id="so" class="pi-h3">Pharmacist sign-off</h2>
                <label class="pi-ack">
                    <input type="checkbox" data-pi-ack>
                    <span>I have checked the clinical content is accurate and matches the current NHS service specification.</span>
                </label>
                <div class="pi-meta-grid">
                    <label class="pi-field">Publish
                        <select class="pi-select pi-select-sm">
                            <option>Next weekly push (Mon 06:00)</option>
                            <option>Now</option>
                            <option>Pick a date</option>
                        </select>
                    </label>
                    <label class="pi-field">Apply to
                        <select class="pi-select pi-select-sm">
                            <option>All 18 branches</option>
                            <option>Selected branches</option>
                        </select>
                    </label>
                </div>
                <div class="pi-row-wrap">
                    <button type="button" class="btn" disabled data-pi-approve data-pi-label-on="Approve &amp; schedule" data-pi-label-off="Tick the check to approve">Tick the check to approve</button>
                    <button type="button" class="btn btn2">Request changes</button>
                </div>
                <div class="pi-audit">Audit trail: drafted by AI 06:12 · auto-checks passed 06:13 · awaiting [APPROVER]. Every version is kept for 7 years and can be rolled back.</div>
            </section>
        </aside>
    </div>
@endsection

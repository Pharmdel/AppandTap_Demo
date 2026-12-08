@extends('pharmintel.layout', ['title' => 'Blog studio'])

@section('content')
    <header class="pi-header">
        <div>
            <h1 class="pi-title">Blog studio</h1>
            <div class="pi-muted pi-mt-6">Articles that answer what local people search for — and lead to a booking.</div>
        </div>
        <div class="pi-row-wrap">
            <label for="cadence" class="pi-label">Cadence</label>
            <select id="cadence" class="pi-select">
                <option>2 posts a week</option>
                <option>Weekly</option>
                <option>Monthly</option>
            </select>
            <button type="button" class="btn">New article</button>
        </div>
    </header>

    <section class="pi-pipeline" aria-label="Pipeline">
        @foreach ($pipeline as $stage)
            <div class="card pi-stack-6 pi-stage">
                <div class="lbl pi-kpi-label">{{ $stage['name'] }}</div>
                <div class="mono pi-stage-count">{{ $stage['count'] }}</div>
                <div class="pi-kpi-note">{{ $stage['next'] }}</div>
            </div>
        @endforeach
    </section>

    <div class="pi-split pi-split-top">
        <section class="card pi-stack-12 pi-split-narrow" aria-labelledby="ideas">
            <h2 id="ideas" class="pi-h3">Topic opportunities</h2>
            <div class="pi-note">Ranked by local search interest, season and which service it can book. Refreshed weekly.</div>
            @foreach ($ideas as $idea)
                <div class="pi-idea">
                    <div class="pi-idea-text">
                        <div class="pi-finding-title">{{ $idea['title'] }}</div>
                        <div class="pi-row-wrap pi-gap-6 pi-mt-6">
                            <span class="chip chip-green">Books: {{ $idea['service'] }}</span>
                            <span class="chip chip-grey">{{ $idea['when'] }}</span>
                        </div>
                    </div>
                    <div class="pi-idea-score">
                        <div class="mono pi-strong">{{ $idea['score'] }}</div>
                        <div class="pi-idea-score-label">opportunity</div>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="card pi-stack-14 pi-split-wide" aria-labelledby="draft">
            <div class="pi-section-row">
                <h2 id="draft" class="pi-h3">Draft · AI-written, awaiting clinical review</h2>
                <span class="chip chip-amber">Clinical review</span>
            </div>

            <article class="pi-article">
                <div class="pi-blog-hero">
                    <span class="chip pi-blog-hero-chip">Header image · AI-generated, labelled</span>
                </div>
                <h3>Travelling this winter? Which vaccines to think about — and when</h3>
                <div class="pi-note">By [PHARMACIST NAME], MPharm · GPhC [NUMBER] · 6 min read</div>
                <p>Some destinations need vaccines or antimalarials started weeks before you fly. Our travel clinic pharmacists can check your itinerary and recommend what’s right for you…</p>
                <div class="pi-callout"><strong>Outline:</strong> Why timing matters · What a travel consultation covers · Destination examples · Which vaccines are free on the NHS vs private · FAQs · Book a travel consultation</div>
            </article>

            <div class="pi-meta-grid">
                <div class="pi-finding">
                    <div class="pi-section-row">
                        <span class="pi-strong">SEO</span>
                        <span class="mono pi-strong" style="color: #0F6B45">86</span>
                    </div>
                    @foreach ($seoChecks as $check)
                        <div class="pi-tick"><span @class(['pi-dot', 'is-todo' => ! $check['done']])></span>{{ $check['text'] }}</div>
                    @endforeach
                </div>
                <div class="pi-finding">
                    <div class="pi-section-row">
                        <span class="pi-strong">Compliance</span>
                        <span class="mono pi-strong" style="color: #A35A06">{{ collect($complianceChecks)->where('done', false)->count() }} to do</span>
                    </div>
                    @foreach ($complianceChecks as $check)
                        <div class="pi-tick"><span @class(['pi-dot', 'is-todo' => ! $check['done']])></span>{{ $check['text'] }}</div>
                    @endforeach
                </div>
            </div>

            <div class="pi-row-wrap">
                <a href="{{ route('pharmintel.service') }}#signoff" class="btn">Send for sign-off</a>
                <button type="button" class="btn btn2">Regenerate section</button>
                <label class="pi-ack pi-ack-sm">
                    <input type="checkbox" checked>
                    <span>On publish, create 3 social posts + newsletter snippet</span>
                </label>
            </div>
        </section>
    </div>
@endsection

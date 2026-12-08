<?php

namespace Tests\Feature;

use App\Support\PharmIntel;
use Tests\TestCase;

class PharmIntelTest extends TestCase
{
    public function test_preview_bar_has_a_website_tab_after_patient(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $patient = strpos($html, '>Patient</a>');
        $website = strpos($html, 'data-mode="website"');

        $this->assertNotFalse($patient);
        $this->assertNotFalse($website);
        $this->assertGreaterThan($patient, $website);
    }

    public function test_website_tab_loads_the_dashboard_lazily(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-panel="website"', false)
            ->assertSee('data-src="'.route('pharmintel.seo-health').'"', false);
    }

    public function test_seo_health_page_renders(): void
    {
        $this->get('/pharmintel')
            ->assertOk()
            ->assertSee('SEO health')
            ->assertSee('Overall site score')
            ->assertSee('Pharmacy First – Impetigo')
            ->assertSee('Local competition')
            ->assertSee('Automation &amp; publishing', false)
            ->assertSee('Site-wide findings');
    }

    public function test_website_picker_shows_champion_pharmacy(): void
    {
        $this->get('/pharmintel')
            ->assertOk()
            ->assertSee('championpharmacy.co.uk · 18 branches · England')
            ->assertDontSee('msnpharmacy')
            ->assertSee('championpharmacywales.co.uk · Wales &amp; West Midlands', false)
            ->assertDontSee('MSN Pharmacy')
            ->assertDontSee('mwphillips');
    }

    public function test_seo_health_is_the_active_nav_item(): void
    {
        $this->get('/pharmintel')
            ->assertOk()
            ->assertSee('aria-current="page">SEO Health</a>', false);
    }

    public function test_every_nav_item_is_a_link(): void
    {
        $this->get('/pharmintel')
            ->assertOk()
            ->assertDontSee('title="Coming soon"', false);
    }

    public function test_ai_fix_buttons_open_the_service_page(): void
    {
        $this->get('/pharmintel')
            ->assertOk()
            ->assertSee('href="'.route('pharmintel.service').'" class="btn btn2 btn-sm">AI fix</a>', false);
    }

    public function test_service_page_renders_the_proposal_and_sign_off(): void
    {
        $this->get('/pharmintel/service')
            ->assertOk()
            ->assertSee('Pharmacy First – Impetigo')
            ->assertSee('AI proposal')
            ->assertSee('Compliance checks')
            ->assertSee('NHS service accuracy')
            ->assertSee('id="signoff"', false)
            ->assertSee('aria-current="page">Services &amp; AI fixes</a>', false);
    }

    public function test_approve_button_starts_disabled_until_the_check_is_ticked(): void
    {
        $this->get('/pharmintel/service')
            ->assertOk()
            ->assertSee('<button type="button" class="btn" disabled data-pi-approve', false);
    }

    public function test_social_studio_renders(): void
    {
        $this->get('/pharmintel/social')
            ->assertOk()
            ->assertSee('Social studio')
            ->assertSee('Brand kit')
            ->assertSee('Connected platforms')
            ->assertSee('Create a post')
            ->assertSee('Week of 12 October')
            ->assertSee('Flu jabs are here.')
            ->assertSee('aria-current="page">Social studio</a>', false);
    }

    public function test_sidebar_shows_the_pharmdelintel_name_and_no_approvals_link(): void
    {
        $this->get('/pharmintel/social')
            ->assertOk()
            ->assertSee('<span>PharmdelIntel</span>', false)
            ->assertSee('Social studio · PharmdelIntel</title>', false)
            ->assertDontSee('Approvals (4)')
            ->assertDontSee('PharmIntel');
    }

    public function test_bookings_page_renders(): void
    {
        $this->get('/pharmintel/bookings')
            ->assertOk()
            ->assertSee('Bookings &amp; demand', false)
            ->assertSee('Free slots → automatic promotion')
            ->assertSee('Promotion rules')
            ->assertSee('Lunts Pharmacy (Ludlow)')
            ->assertSee('Biggest drop:')
            ->assertSee('Where bookings come from')
            ->assertSee('Ads manager')
            ->assertSee('aria-current="page">Bookings &amp; demand</a>', false);
    }

    public function test_funnel_widths_are_relative_to_the_first_step(): void
    {
        $funnel = PharmIntel::bookingFunnel();

        $this->assertSame(100, $funnel[0]['width']);
        $this->assertSame(7, $funnel[4]['width']);
        $this->assertTrue($funnel[3]['drop']);
    }

    public function test_blog_studio_renders(): void
    {
        $this->get('/pharmintel/blog')
            ->assertOk()
            ->assertSee('Blog studio')
            ->assertSee('Topic opportunities')
            ->assertSee('Sore throat or strep? When a pharmacist can help')
            ->assertSee('Draft · AI-written, awaiting clinical review')
            ->assertSee('1 to do')
            ->assertSee('href="'.route('pharmintel.service').'#signoff" class="btn">Send for sign-off</a>', false)
            ->assertSee('aria-current="page">Blog studio</a>', false);
    }

    public function test_campaigns_page_renders(): void
    {
        $this->get('/pharmintel/campaigns')
            ->assertOk()
            ->assertSee('Campaigns, chat &amp; local pages', false)
            ->assertSee('Email &amp; SMS', false)
            ->assertSee('Lapsed weight-loss patients')
            ->assertSee('Website chat assistant')
            ->assertSee('Approved answers only (recommended)')
            ->assertSee('Local landing pages')
            ->assertSee('aria-current="page">Campaigns &amp; chat</a>', false);
    }

    public function test_compliance_centre_renders(): void
    {
        $this->get('/pharmintel/compliance')
            ->assertOk()
            ->assertSee('Compliance centre')
            ->assertSee('Regulation watch')
            ->assertSee('Cookies &amp; tracking', false)
            ->assertSee('Meta Pixel')
            ->assertSee('Accessibility · WCAG 2.2 AA')
            ->assertSee('GPhC inspection evidence pack')
            ->assertSee('href="#pack" class="btn">Inspection pack</a>', false)
            ->assertSee('aria-current="page">Compliance centre</a>', false);
    }

    public function test_listings_page_renders(): void
    {
        $this->get('/pharmintel/listings')
            ->assertOk()
            ->assertSee('Listings, reviews &amp; profiles', false)
            ->assertSee('Listings in sync')
            ->assertSee('Google says Saturday close 13:00; website says 17:00')
            ->assertSee('AI reply draft')
            ->assertSee('Pharmacist profiles')
            ->assertSee('Welsh (Cymraeg)')
            ->assertSee('aria-current="page">Listings &amp; reviews</a>', false);
    }

    public function test_group_page_renders(): void
    {
        $this->get('/pharmintel/group')
            ->assertOk()
            ->assertSee('Group &amp; benchmarks', false)
            ->assertSee('New pharmacy setup')
            ->assertSee('Branch league table')
            ->assertSee('data-pi-sort-target="#league"', false)
            ->assertSee('You vs similar pharmacies')
            ->assertSee('Agency &amp; white-label', false)
            ->assertSee('aria-current="page">Group &amp; benchmarks</a>', false);
    }

    public function test_language_progress_is_a_percentage_of_pages(): void
    {
        $this->assertSame([30, 33, 17], array_column(PharmIntel::languages(), 'width'));
    }

    public function test_score_colours_follow_the_thresholds(): void
    {
        $this->assertSame('#0F6B45', PharmIntel::scoreColour(75));
        $this->assertSame('#A35A06', PharmIntel::scoreColour(74));
        $this->assertSame('#A35A06', PharmIntel::scoreColour(55));
        $this->assertSame('#B42318', PharmIntel::scoreColour(54));
    }
}

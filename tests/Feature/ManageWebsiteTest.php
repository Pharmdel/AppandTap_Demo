<?php

namespace Tests\Feature;

use App\Support\Portal;
use App\Support\SeoChecker;
use App\Support\Website;
use Tests\TestCase;

class ManageWebsiteTest extends TestCase
{
    private function asGroupOwner(): static
    {
        return $this->withSession(['portal' => Portal::GROUP_OWNER]);
    }

    private function newPage(array $overrides = []): array
    {
        return array_replace([
            'title' => 'Ear Wax Removal',
            'slug' => 'service/ear-wax-removal',
            'type' => 'service',
            'heading' => 'Ear Wax Removal',
            'summary' => 'Safe, gentle ear wax removal by a trained pharmacist.',
            'service_id' => 12,
            'blocks_json' => json_encode([
                ['type' => 'heading', 'level' => 2, 'text' => 'How ear wax removal works'],
                ['type' => 'text', 'body' => 'We use **microsuction** to remove wax. <script>alert(1)</script> See [our services](/website/services).'],
                ['type' => 'faq', 'heading' => 'FAQs', 'items' => [['question' => 'Does it hurt?', 'answer' => 'No, it is painless.']]],
            ]),
            'action' => 'publish',
        ], $overrides);
    }

    public function test_group_owner_sidebar_has_manage_website_with_two_submenus(): void
    {
        $this->asGroupOwner()->get('/pharmacy/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Manage Website', 'Website Pages', 'SEO Management'])
            ->assertSee(route('pharmacy-portal.website.pages'), false)
            ->assertSee(route('pharmacy-portal.website.seo'), false);

        $this->withSession(['portal' => Portal::PHARMACY, 'pharmacy_id' => 1])->get('/pharmacy/dashboard')
            ->assertDontSee('Manage Website');
    }

    public function test_only_a_group_owner_can_manage_the_website(): void
    {
        $pharmacy = ['portal' => Portal::PHARMACY, 'pharmacy_id' => 1];

        $this->withSession($pharmacy)->get('/pharmacy/website/pages')->assertRedirect(route('pharmacy-portal.dashboard'));
        $this->withSession($pharmacy)->get('/pharmacy/website/seo')->assertRedirect(route('pharmacy-portal.dashboard'));
        $this->withSession($pharmacy)->post('/pharmacy/website/pages', $this->newPage())->assertForbidden();
        $this->withSession($pharmacy)->delete('/pharmacy/website/pages/2')->assertForbidden();
    }

    public function test_pages_list_shows_every_page_with_status_and_seo_score(): void
    {
        $this->asGroupOwner()->get('/pharmacy/website/pages')
            ->assertOk()
            ->assertSee('Create Page')
            ->assertSee('Home')
            ->assertSee('Blood Pressure Checks')
            ->assertSee('/website/service/blood-pressure-checks')
            ->assertSee('Winter Health Tips')
            ->assertSee('Draft')
            ->assertSee('/100');
    }

    public function test_creating_and_publishing_a_page_puts_it_on_the_website(): void
    {
        $this->asGroupOwner()->post('/pharmacy/website/pages', $this->newPage())
            ->assertRedirect()
            ->assertSessionHas('status', '"Ear Wax Removal" is published at /website/service/ear-wax-removal.');

        $this->get('/website/service/ear-wax-removal')
            ->assertOk()
            ->assertSee('<h1', false)
            ->assertSee('Ear Wax Removal')
            ->assertSee('<strong>microsuction</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('href="/website/services"', false)
            ->assertSee(route('patient-booking.show', ['service' => 12]), false);

        // New pages are picked up by SEO Management and the services grid.
        $this->get('/pharmacy/website/seo')->assertSee('Ear Wax Removal');
        $this->get('/website/services')->assertSee('Ear Wax Removal');
    }

    public function test_drafts_are_hidden_from_the_public_but_can_be_previewed(): void
    {
        $this->get('/website/winter-health-tips')->assertNotFound();

        $this->asGroupOwner()->get('/pharmacy/website/pages/9/preview')
            ->assertOk()
            ->assertSee('Winter Health Tips')
            ->assertSee('Preview of a draft')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        // The editor's Preview shows unsaved changes without saving them.
        $this->asGroupOwner()->post('/pharmacy/website/pages/preview', $this->newPage(['id' => 9, 'title' => 'Unsaved title', 'slug' => 'winter-health-tips']))
            ->assertOk()
            ->assertSee('Unsaved title');
        $this->assertSame('Winter Health Tips', Website::find(9)['title']);
    }

    public function test_page_urls_must_be_valid_and_unique(): void
    {
        $this->asGroupOwner()->post('/pharmacy/website/pages', $this->newPage(['slug' => 'Bad URL!']))
            ->assertSessionHasErrors('slug');

        $this->asGroupOwner()->post('/pharmacy/website/pages', $this->newPage(['slug' => 'service/blood-pressure-checks']))
            ->assertSessionHasErrors(['slug' => 'Another page already uses this URL.']);

        $this->asGroupOwner()->post('/pharmacy/website/pages', $this->newPage(['blocks_json' => json_encode([['type' => 'image', 'src' => 'javascript:alert(1)', 'alt' => 'x']])]))
            ->assertSessionHasErrors('blocks');
    }

    public function test_editing_unpublishing_and_deleting_pages(): void
    {
        $this->asGroupOwner()->put('/pharmacy/website/pages/6', $this->newPage(['title' => 'Flu Jabs', 'slug' => 'service/flu-vaccination', 'action' => 'draft']))
            ->assertRedirect(route('pharmacy-portal.website.edit', 6));
        $this->assertSame('draft', Website::find(6)['status']);
        $this->get('/website/service/flu-vaccination')->assertNotFound();

        $this->asGroupOwner()->delete('/pharmacy/website/pages/6')->assertRedirect(route('pharmacy-portal.website.pages'));
        $this->assertNull(Website::find(6));

        // The home page stays.
        $this->asGroupOwner()->delete('/pharmacy/website/pages/1')->assertSessionHas('error');
        $this->assertNotNull(Website::find(1));
    }

    public function test_home_page_content_is_editable_and_keeps_its_sections(): void
    {
        $this->asGroupOwner()->put('/pharmacy/website/pages/1', [
            'title' => 'Home', 'heading' => 'Care You Can Trust.', 'highlight' => 'Trust', 'summary' => 'Local pharmacy care.',
            'blocks_json' => '[]', 'action' => 'publish',
        ])->assertRedirect();

        $this->get('/website')
            ->assertOk()
            ->assertSee('Care You Can <span class="text-[#0070D5]">Trust</span>.', false)
            ->assertSee('Local pharmacy care.')
            ->assertSee('Care Beyond Prescriptions')
            ->assertSee('Find Your Nearest Branch');
    }

    public function test_seo_overview_counts_pages_metadata_and_issues(): void
    {
        $pages = Website::seed();
        $withMeta = count(array_filter($pages, [SeoChecker::class, 'hasMetadata']));
        $issues = count(array_filter($pages, fn ($p) => SeoChecker::hasIssues(SeoChecker::analyse($p))));

        $this->asGroupOwner()->get('/pharmacy/website/seo')
            ->assertOk()
            ->assertSeeInOrder(['Total pages', 'SEO metadata configured', 'Missing SEO information', 'Pages with SEO issues', 'Average SEO score'])
            ->assertSee('not a Google ranking score');

        $this->assertSame(9, count($pages));
        $this->assertSame(7, $withMeta);
        $this->assertGreaterThan(0, $issues);

        $this->get('/pharmacy/website/seo?filter=missing')->assertSee('Winter Health Tips')->assertDontSee('Blood Pressure Checks');
    }

    public function test_seo_settings_are_rendered_into_the_public_html(): void
    {
        $this->asGroupOwner()->put('/pharmacy/website/pages/6', [
            'from' => 'seo', 'title' => 'Flu Vaccination Service', 'slug' => 'service/flu-vaccination',
            'seo' => [
                'meta_title' => 'Flu Jab | NHS & Private Flu Vaccination in London',
                'meta_description' => 'Book your flu jab at Champion Pharmacy.',
                'focus_keyword' => 'flu jab', 'canonical' => 'https://example.com/flu',
                'og_title' => 'Get your flu jab', 'og_description' => 'Stay well this winter.', 'og_image' => '/assets/web/images/appntap-logo.svg',
                'index' => '0', 'follow' => '1', 'schema' => 'auto', 'schema_json' => '',
            ],
            'action' => 'save',
        ])->assertRedirect(route('pharmacy-portal.website.seo-edit', 6));

        $this->get('/website/service/flu-vaccination')
            ->assertOk()
            ->assertSee('<title>Flu Jab | NHS &amp; Private Flu Vaccination in London</title>', false)
            ->assertSee('<meta name="description" content="Book your flu jab at Champion Pharmacy.">', false)
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('<link rel="canonical" href="https://example.com/flu">', false)
            ->assertSee('<meta property="og:title" content="Get your flu jab">', false)
            ->assertSee('<meta property="og:image" content="'.url('/assets/web/images/appntap-logo.svg').'">', false)
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_custom_schema_must_be_valid_json(): void
    {
        $this->asGroupOwner()->put('/pharmacy/website/pages/5', [
            'from' => 'seo', 'title' => 'Blood Pressure Checks', 'slug' => 'service/blood-pressure-checks',
            'seo' => ['schema' => 'custom', 'schema_json' => '{not json'],
        ])->assertSessionHasErrors('seo.schema_json');
    }

    public function test_seo_page_and_live_checker(): void
    {
        $this->asGroupOwner()->get('/pharmacy/website/seo/5')
            ->assertOk()
            ->assertSee('Search result preview')
            ->assertSeeInOrder(['SEO Settings', 'Content Writing'])
            ->assertSee('SEO strength')
            ->assertSee('Open Graph image')
            ->assertSee('Structured data (schema markup)');

        $response = $this->asGroupOwner()->postJson('/pharmacy/website/seo/5/analyse', [
            'title' => 'Blood Pressure Checks', 'slug' => 'service/blood-pressure-checks',
            'seo' => ['meta_title' => '', 'meta_description' => '', 'focus_keyword' => '', 'index' => '1', 'follow' => '1', 'schema' => 'auto'],
        ])->assertOk();

        $checks = collect($response->json('report.checks'))->keyBy('id');
        $this->assertSame('fail', $checks['meta_title']['status']);
        $this->assertSame('fail', $checks['meta_description']['status']);
        $this->assertSame('fail', $checks['keyword']['status']);
        $this->assertLessThan(SeoChecker::analyse(Website::find(5))['score'], $response->json('report.score'));
    }

    public function test_checker_rules_are_explainable(): void
    {
        $page = Website::find(5);
        $report = SeoChecker::analyse($page);
        $this->assertGreaterThanOrEqual(80, $report['score']);
        $this->assertSame('Good', $report['label']);
        $this->assertGreaterThanOrEqual(SeoChecker::MIN_WORDS, $report['words']);

        // Missing alt text on Travel Vaccines' image is a failed check.
        $travel = collect(SeoChecker::analyse(Website::find(7))['checks'])->keyBy('id');
        $this->assertSame('fail', $travel['image_alt']['status']);

        // A published page set to noindex fails the indexing rule; two H1s fail the H1 rule.
        $page['seo']['index'] = false;
        $page['blocks'][] = ['type' => 'text', 'body' => '# Another H1'];
        $checks = collect(SeoChecker::analyse($page)['checks'])->keyBy('id');
        $this->assertSame('fail', $checks['indexing']['status']);
        $this->assertSame('fail', $checks['single_h1']['status']);
    }
}

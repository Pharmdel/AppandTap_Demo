<?php

namespace App\Support;

/**
 * Demo data for PharmIntel, the website-growth dashboard the preview's
 * Website tab shows. Scores are illustrative; the findings tagged LIVE come
 * from a real crawl of msnpharmacy.co.uk on 8 Oct 2026.
 */
class PharmIntel
{
    /**
     * Sidebar sections. A link with a null route is a page not built yet and
     * renders as plain text, so the nav never leads to a 404.
     *
     * @return array<string, array<int, array{label: string, route: ?string, anchor?: string, key?: string}>>
     */
    public static function nav(): array
    {
        return [
            'Website' => [
                ['label' => 'SEO Health', 'route' => 'pharmintel.seo-health', 'key' => 'seo-health'],
                ['label' => 'Services & AI fixes', 'route' => 'pharmintel.service', 'key' => 'service'],
                ['label' => 'Competitors', 'route' => 'pharmintel.seo-health', 'anchor' => 'competitors'],
                ['label' => 'Automation', 'route' => 'pharmintel.seo-health', 'anchor' => 'automation'],
            ],
            'Growth' => [
                ['label' => 'Bookings & demand', 'route' => 'pharmintel.bookings', 'key' => 'bookings'],
                ['label' => 'Campaigns & chat', 'route' => 'pharmintel.campaigns', 'key' => 'campaigns'],
                ['label' => 'Listings & reviews', 'route' => 'pharmintel.listings', 'key' => 'listings'],
            ],
            'Content' => [
                ['label' => 'Social studio', 'route' => 'pharmintel.social', 'key' => 'social'],
                ['label' => 'Blog studio', 'route' => 'pharmintel.blog', 'key' => 'blog'],
            ],
            'Governance' => [
                ['label' => 'Compliance centre', 'route' => 'pharmintel.compliance', 'key' => 'compliance'],
            ],
            'Group' => [
                ['label' => 'Group & benchmarks', 'route' => 'pharmintel.group', 'key' => 'group'],
            ],
        ];
    }

    public static function sites(): array
    {
        return [
            'championpharmacy.co.uk · 18 branches · England',
            'championpharmacywales.co.uk · Wales & West Midlands',
        ];
    }

    /**
     * Green from 75, amber from 55, red below.
     */
    public static function scoreColour(int $score): string
    {
        return match (true) {
            $score >= 75 => '#0F6B45',
            $score >= 55 => '#A35A06',
            default => '#B42318',
        };
    }

    /**
     * @return array<int, array{name: string, score: int, note: string}>
     */
    public static function pillars(): array
    {
        return [
            ['name' => 'Technical', 'score' => 78, 'note' => 'Mobile speed OK. 2 dead links in header and footer.'],
            ['name' => 'On-page SEO', 'score' => 54, 'note' => 'Generic title tag; meta description is only the brand name.'],
            ['name' => 'Local SEO', 'score' => 61, 'note' => '18 branches — check each has its own Google Business Profile and Pharmacy schema.'],
            ['name' => 'Content quality', 'score' => 58, 'note' => 'Pharmacy First pages lack eligibility, what-to-expect and FAQs.'],
            ['name' => 'Booking conversion', 'score' => 49, 'note' => 'Flu and COVID buttons send visitors to nhs.uk instead of your own booking.'],
            ['name' => 'Compliance', 'score' => 44, 'note' => '3 blockers: eligibility error, health data consent, POM promotion risk.'],
        ];
    }

    /**
     * @return array<int, array{name: string, type: string, score: int, seo: int, bookings: int, compliance: string, issue: string, live: bool}>
     */
    public static function services(): array
    {
        $rows = [
            ['Pharmacy First – Impetigo', 'NHS', 41, 52, 48, 'Blocker', 'Page says 18 or over; the NHS Pharmacy First impetigo pathway covers age 1 and over.', true],
            ['Private Flu Vaccine', 'Private', 55, 63, 38, 'Pass', 'Homepage flu banner books via nhs.uk, so these bookings never reach your diary.', true],
            ['Weight Loss & Management', 'Private', 47, 66, 58, 'Blocker', 'Health questionnaire on homepage collects special-category data with no consent notice at the point of collection.', true],
            ['Erectile Dysfunction', 'Private', 52, 61, 50, 'Review', 'Keep copy consultation-led; never name or promote prescription-only medicines.', false],
            ['Pharmacy First – UTI', 'NHS', 57, 60, 55, 'Review', 'Add who is eligible, what happens in the consultation and when to see a GP instead.', false],
            ['Blood Pressure Checks', 'NHS', 64, 58, 70, 'Pass', 'Add eligibility, a short FAQ and Service schema.', false],
            ['Travel Health Vaccination', 'Private', 59, 54, 62, 'Pass', 'Thin page; competitor added destination FAQs and booking.', false],
            ['Phlebotomy Service', 'Private', 71, 72, 74, 'Pass', 'Add price-from and turnaround time to lift click-through.', false],
        ];

        return array_map(fn ($r) => array_combine(
            ['name', 'type', 'score', 'seo', 'bookings', 'compliance', 'issue', 'live'], $r
        ), $rows);
    }

    /**
     * Google positions for booking-intent searches; change is week on week.
     *
     * @return array<int, array{term: string, you: string, a: string, b: string, change: int|null}>
     */
    public static function rankings(): array
    {
        $rows = [
            ['flu jab Shrewsbury', '7', '2', '4', -2],
            ['UTI treatment pharmacy Telford', '5', '3', '9', 3],
            ['travel vaccinations Ludlow', '9', '1', '6', -4],
            ['blood pressure check Tipton', '3', '6', '—', 1],
            ['blood test pharmacy Shrewsbury', '4', '5', '8', null],
        ];

        return array_map(fn ($r) => array_combine(['term', 'you', 'a', 'b', 'change'], $r), $rows);
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    public static function publishModes(): array
    {
        return [
            ['title' => 'Suggest only', 'description' => 'AI drafts changes; your team copies them in by hand.'],
            ['title' => 'Approve, then push', 'description' => 'Pharmacist approves each change; it publishes on schedule.'],
            ['title' => 'Auto-push low risk', 'description' => 'Technical and SEO-only fixes go live; clinical wording still waits for sign-off.'],
        ];
    }

    /**
     * @return array<int, array{tag: string, area: string, title: string, fix: string}>
     */
    public static function findings(): array
    {
        $rows = [
            ['SEO', 'Head tags', 'Title is “Welcome to Champion Pharmacy Group”', 'Lead with services and place, e.g. “NHS & Private Pharmacy Services in Shropshire & the Black Country | Champion Pharmacy”.'],
            ['SEO', 'Head tags', 'Meta description is just the brand name', 'Write a 150-character summary naming Pharmacy First, vaccinations and 18 branches.'],
            ['Bookings', 'Homepage banner', 'Flu and COVID “Book Now” leave the site', 'Point to your own booking flow; keep the nhs.uk route as a secondary link.'],
            ['Blocker', 'GDPR', 'Health questionnaire with no consent notice', 'Add a privacy notice and explicit consent at the form, or move the form behind booking.'],
            ['SEO', 'Footer & social', 'Two social icons link to “#”; footer Services link is dead', 'Link real profiles or remove; make Services a real page link.'],
            ['Blocker', 'GPhC', 'Registration details not found on the homepage', 'Show pharmacy owner, GPhC premises number and superintendent pharmacist sitewide.'],
        ];

        return array_map(fn ($r) => array_combine(['tag', 'area', 'title', 'fix'], $r), $rows);
    }

    /**
     * Automated and human checks on the AI rewrite of a service page.
     * State is Fixed (the rewrite corrected it), Pass, or Human (needs sign-off).
     *
     * @return array<int, array{state: string, rule: string, detail: string}>
     */
    public static function complianceChecks(): array
    {
        $rows = [
            ['Fixed', 'NHS service accuracy', 'Age corrected to 1+ against the NHS England Pharmacy First impetigo pathway.'],
            ['Pass', 'No POM promotion', 'No prescription-only medicine named or advertised (Human Medicines Regs / MHRA Blue Guide).'],
            ['Pass', 'ASA / CAP health claims', 'No guarantees of cure; “where clinically appropriate” wording present.'],
            ['Fixed', 'GPhC transparency', 'Reviewer name and registration block added; sitewide owner & premises number required.'],
            ['Pass', 'GDPR', 'Page collects no personal data; booking handled by consented flow.'],
            ['Pass', 'Safety-netting', 'Red-flag symptoms point to GP / NHS 111.'],
            ['Human', 'Clinical sign-off', 'A registered pharmacist must approve before publishing.'],
        ];

        return array_map(fn ($r) => array_combine(['state', 'rule', 'detail'], $r), $rows);
    }

    /**
     * Social accounts; a disconnected one shows a Connect button.
     *
     * @return array<int, array{initials: string, name: string, handle: string, connected: bool}>
     */
    public static function socialPlatforms(): array
    {
        $rows = [
            ['FB', 'Facebook', 'facebook.com/ChampionPharmacy', true],
            ['IG', 'Instagram', '@championpharmacy', true],
            ['X', 'X', '@championpharmacy', true],
            ['G', 'Google Business Profile', '18 branch listings', false],
            ['in', 'LinkedIn', 'For recruitment & B2B', false],
            ['TT', 'TikTok', 'Short health explainers', false],
        ];

        return array_map(fn ($r) => array_combine(['initials', 'name', 'handle', 'connected'], $r), $rows);
    }

    /**
     * @return array<int, array{name: string, description: string}>
     */
    public static function postFormats(): array
    {
        return [
            ['name' => 'Image', 'description' => 'Single post'],
            ['name' => 'Carousel', 'description' => '3–8 slides'],
            ['name' => 'Animation', 'description' => '6s loop'],
            ['name' => 'Video', 'description' => 'Reel / Short'],
        ];
    }

    /**
     * The content calendar for the week; status is scheduled, awaiting or draft.
     *
     * @return array<int, array{day: string, posts: array<int, array{time: string, platform: string, title: string, status: string}>}>
     */
    public static function socialWeek(): array
    {
        $post = fn ($time, $platform, $title, $status) => compact('time', 'platform', 'title', 'status');

        return [
            ['day' => 'Mon 12', 'posts' => [$post('09:00', 'FB', 'Pharmacy First: 7 conditions, no GP needed', 'scheduled')]],
            ['day' => 'Tue 13', 'posts' => [
                $post('08:30', 'IG', 'Flu jabs are here (this post)', 'awaiting'),
                $post('12:00', 'G', 'Flu clinic hours update', 'scheduled'),
            ]],
            ['day' => 'Wed 14', 'posts' => [$post('18:00', 'IG', 'Reel: what happens at a BP check', 'draft')]],
            ['day' => 'Thu 15', 'posts' => [$post('09:00', 'FB', 'Travel clinic: plan 6–8 weeks ahead', 'scheduled')]],
            ['day' => 'Fri 16', 'posts' => [$post('12:30', 'X', 'Weekend opening times', 'scheduled')]],
            ['day' => 'Sat 17', 'posts' => [$post('10:00', 'IG', 'Meet the team – Ludlow', 'awaiting')]],
            ['day' => 'Sun 18', 'posts' => []],
        ];
    }

    /**
     * Headline numbers on the bookings page.
     *
     * @return array<int, array{label: string, value: string, note: string}>
     */
    public static function bookingKpis(): array
    {
        $rows = [
            ['Bookings this week', '412', '+9% on last week'],
            ['Booked online', '61%', 'Phone and walk-in make up the rest'],
            ['Private revenue tracked', '£18,240', 'Last 30 days'],
            ['Empty slots, next 7 days', '186', 'Across 18 branches'],
        ];

        return array_map(fn ($r) => array_combine(['label', 'value', 'note'], $r), $rows);
    }

    /**
     * Free diary slots per branch and service, and what PharmIntel does about
     * them. Status is low, free, full or walk.
     *
     * @return array<int, array{branch: string, service: string, free: string, status: string, label: string, action: string}>
     */
    public static function freeSlots(): array
    {
        $rows = [
            ['Lunts Pharmacy (Ludlow)', 'Private flu vaccine', '14', 'low', 'Low uptake', 'Boosting: Google post + Facebook post on Thursday'],
            ['Priorslee Pharmacy', 'Travel health', '9', 'free', 'Slots free', 'Instagram post queued; travel blog linked'],
            ['Anstice Pharmacy', 'Blood pressure check', '22', 'free', 'Slots free', 'SMS to consented contacts drafted — needs approval'],
            ['Great Bridge Pharmacy', 'Phlebotomy', '0', 'full', 'Fully booked', 'Ads paused; waiting list switched on'],
            ['Radbrook Green Pharmacy', 'Pharmacy First', '—', 'walk', 'Walk-in', 'No promotion needed'],
        ];

        return array_map(fn ($r) => array_combine(['branch', 'service', 'free', 'status', 'label', 'action'], $r), $rows);
    }

    /**
     * @return array<int, array{text: string, on: bool}>
     */
    public static function promotionRules(): array
    {
        $rows = [
            ['Promote a service when 5 or more slots are free in the next 72 hours', true],
            ['Pause ads when a service is 90% booked', true],
            ['Never promote a service the branch does not offer', true],
            ['Stop promotion when the branch has no second pharmacist on the rota', true],
            ['Allow a 10% discount offer on private services with low uptake', false],
        ];

        return array_map(fn ($r) => array_combine(['text', 'on'], $r), $rows);
    }

    /**
     * Booking funnel for the last 30 days; the biggest drop is flagged.
     *
     * @return array<int, array{step: string, count: int, width: int, drop: bool}>
     */
    public static function bookingFunnel(): array
    {
        $steps = [
            ['Viewed a service page', 10240],
            ['Clicked Book', 2310],
            ['Chose branch & time', 1420],
            ['Finished questionnaire', 980],
            ['Booking confirmed', 690],
        ];
        $max = $steps[0][1];

        return array_map(fn ($s, $i) => [
            'step' => $s[0],
            'count' => $s[1],
            'width' => max(4, (int) round($s[1] / $max * 100)),
            'drop' => $i === 3,
        ], $steps, array_keys($steps));
    }

    /**
     * @return array<int, array{name: string, bookings: string, revenue: string, return: string}>
     */
    public static function bookingChannels(): array
    {
        $rows = [
            ['Organic search', '180', '£7,900', '—'],
            ['Google Business Profile', '96', '£3,100', '—'],
            ['Social', '54', '£2,210', '—'],
            ['Email & SMS', '41', '£2,480', '31×'],
            ['Paid ads', '38', '£2,550', '4.0×'],
        ];

        return array_map(fn ($r) => array_combine(['name', 'bookings', 'revenue', 'return'], $r), $rows);
    }

    /**
     * Ad campaigns; status is Live or Blocked.
     *
     * @return array<int, array{platform: string, name: string, status: string, detail: string}>
     */
    public static function adCampaigns(): array
    {
        $rows = [
            ['Google Search', 'Travel clinic – Shropshire', 'Live', '£15 a day · 38 bookings this month · cost per booking £16.80'],
            ['Meta', 'Private flu vaccine – Ludlow & Craven Arms', 'Live', 'Boosted automatically while Ludlow has free slots'],
            ['Google Search', '“Weight loss injection Telford”', 'Blocked', 'Promotes a prescription-only medicine. Compliant alternative ready: “Weight management consultation with a pharmacist”.'],
        ];

        return array_map(fn ($r) => array_combine(['platform', 'name', 'status', 'detail'], $r), $rows);
    }

    /**
     * @return array<int, array{name: string, count: int, next: string}>
     */
    public static function blogPipeline(): array
    {
        $rows = [
            ['Ideas', 14, '6 high-opportunity'],
            ['Drafting', 3, 'AI drafts ready in minutes'],
            ['Clinical review', 2, 'Oldest waiting 2 days'],
            ['Scheduled', 4, 'Next: Tue 13 Oct 07:00'],
            ['Published', 26, 'Refresh due on 5 older posts'],
        ];

        return array_map(fn ($r) => array_combine(['name', 'count', 'next'], $r), $rows);
    }

    /**
     * Article ideas ranked by local search interest, season and the service
     * each one can book.
     *
     * @return array<int, array{title: string, service: string, when: string, score: int}>
     */
    public static function blogIdeas(): array
    {
        $rows = [
            ['Sore throat or strep? When a pharmacist can help', 'Pharmacy First', 'Now – Feb', 92],
            ['Travelling this winter? Which vaccines to think about', 'Travel Health', 'Now', 88],
            ['Who can get a free flu vaccine this year?', 'Flu (NHS & private)', 'Now – Dec', 85],
            ['Know your numbers: why a blood pressure check matters', 'Blood Pressure Checks', 'Evergreen', 74],
            ['Booking a blood test without the GP wait', 'Phlebotomy', 'Evergreen', 70],
            ['Shingles: spotting it early and getting help fast', 'Pharmacy First', 'Evergreen', 66],
        ];

        return array_map(fn ($r) => array_combine(['title', 'service', 'when', 'score'], $r), $rows);
    }

    /**
     * SEO checks on the draft article.
     *
     * @return array<int, array{text: string, done: bool}>
     */
    public static function blogSeoChecks(): array
    {
        $rows = [
            ['Target: “travel vaccinations Shropshire”', true],
            ['1,320 words · reading age 10', true],
            ['FAQ + Article schema', true],
            ['3 links to booking & branch pages', true],
            ['Beats top 3 local results on coverage', true],
        ];

        return array_map(fn ($r) => array_combine(['text', 'done'], $r), $rows);
    }

    /**
     * Compliance checks on the draft article.
     *
     * @return array<int, array{text: string, done: bool}>
     */
    public static function blogComplianceChecks(): array
    {
        $rows = [
            ['Facts cited to NHS & TravelHealthPro', true],
            ['No prescription-only medicine named or promoted', true],
            ['No personal data collected on page', true],
            ['Review date set: 12 months', true],
            ['Pharmacist author sign-off', false],
        ];

        return array_map(fn ($r) => array_combine(['text', 'done'], $r), $rows);
    }

    /**
     * Email and SMS campaigns; status is scheduled, auto, fix or blocked.
     *
     * @return array<int, array{name: string, channel: string, audience: string, status: string, label: string, note: string}>
     */
    public static function campaigns(): array
    {
        $rows = [
            ['Flu season reminder', 'SMS', '3,120', 'scheduled', 'Scheduled Tue', 'Marketing consent checked for every contact'],
            ['Travel vaccine: 2nd dose due', 'Email', '46', 'auto', 'Automated', 'Care reminder sent as part of treatment, not marketing'],
            ['Winter wellness newsletter', 'Email', '7,980', 'fix', 'Needs fix', 'Unsubscribe link missing from footer'],
            ['Lapsed weight-loss patients', 'Email', '212', 'blocked', 'Blocked', 'Targets people by health condition and relates to a prescription-only medicine. Needs explicit consent and a data protection impact assessment.'],
        ];

        return array_map(fn ($r) => array_combine(['name', 'channel', 'audience', 'status', 'label', 'note'], $r), $rows);
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    public static function chatModes(): array
    {
        return [
            ['title' => 'Approved answers only (recommended)', 'description' => 'Replies only with wording a pharmacist has signed off.'],
            ['title' => 'AI answers with approved sources', 'description' => 'Writes new replies from approved pages; every new answer is logged for review.'],
        ];
    }

    /**
     * Branch × service landing pages; status is live, draft or thin.
     *
     * @return array<int, array{title: string, meta: string, status: string, label: string}>
     */
    public static function localPages(): array
    {
        $rows = [
            ['Flu jab in Ludlow', 'Lunts Pharmacy (Ludlow) · 62% unique', 'live', 'Live'],
            ['Travel vaccinations in Shrewsbury', '4 branches · 55% unique', 'draft', 'Draft'],
            ['Blood test in Tipton', 'Great Bridge Pharmacy · 48% unique', 'draft', 'Draft'],
            ['UTI treatment in Telford', 'Anstice & Priorslee · 51% unique', 'live', 'Live'],
            ['Blood pressure check in Church Stretton', 'Champion Pharmacy · 22% unique', 'thin', 'Too thin'],
            ['Ear infection help in Bishops Castle', 'Bishops Castle · 31% unique', 'thin', 'Too thin'],
        ];

        return array_map(fn ($r) => array_combine(['title', 'meta', 'status', 'label'], $r), $rows);
    }

    /**
     * Regulator changes picked up by the daily watch; status is ready, review or unused.
     *
     * @return array<int, array{source: string, title: string, impact: string, status: string, label: string}>
     */
    public static function regulationAlerts(): array
    {
        $rows = [
            ['NHS England', 'Example: Pharmacy First service specification updated', 'Affects 7 service pages, 3 scheduled posts, 1 blog', 'ready', 'Fixes drafted'],
            ['MHRA', 'Example: new guidance on advertising weight-management medicines', 'Affects 2 pages and 1 ad campaign', 'review', 'Needs review'],
            ['NHS Wales', 'Example: Common Ailments Service condition list changed', 'Affects championpharmacywales.co.uk branch pages', 'review', 'Needs review'],
            ['PSI · Ireland', 'Rule set ready for Republic of Ireland pharmacies', 'No Irish branches connected yet', 'unused', 'Not in use'],
        ];

        return array_map(fn ($r) => array_combine(['source', 'title', 'impact', 'status', 'label'], $r), $rows);
    }

    /**
     * What fires for a visitor who hasn't answered the cookie banner; risk is ok, medium or high.
     *
     * @return array<int, array{name: string, before: string, where: string, risk: string, note: string}>
     */
    public static function trackers(): array
    {
        $rows = [
            ['Google Analytics 4', 'No', 'All pages', 'ok', 'OK — waits for consent'],
            ['Meta Pixel', 'Yes', 'Includes erectile dysfunction and weight loss pages', 'high', 'High: shares interest in health conditions with Meta'],
            ['Google Ads tag', 'Yes', 'All pages', 'medium', 'Medium: advertising cookie set without consent'],
            ['Session recording', 'No', 'Booking pages', 'medium', 'Check: questionnaire answers must be masked'],
        ];

        return array_map(fn ($r) => array_combine(['name', 'before', 'where', 'risk', 'note'], $r), $rows);
    }

    /**
     * @return array<int, array{count: int, issue: string}>
     */
    public static function accessibilityIssues(): array
    {
        $rows = [
            [34, 'images without alt text'],
            [12, 'form fields without labels in booking'],
            [9, 'links that just say “Book Now” or “See More”'],
            [6, 'text colours below contrast minimum'],
            [3, 'pages that can’t be used with a keyboard alone'],
        ];

        return array_map(fn ($r) => array_combine(['count', 'issue'], $r), $rows);
    }

    /**
     * @return array<int, string>
     */
    public static function aiMediaRules(): array
    {
        return [
            'Label every AI-generated image and video',
            'No AI likeness of real staff without signed consent',
            'No real patient images without written consent',
            'Say “AI-generated” in video captions and voice-overs',
        ];
    }

    /**
     * @return array<int, array{label: string, value: string}>
     */
    public static function evidencePack(): array
    {
        $rows = [
            ['Content changes logged', '214'],
            ['Pharmacist approvals, with GPhC numbers', '198'],
            ['Automatic compliance checks run', '1,640'],
            ['Consent records (images, video, marketing)', '14,327'],
            ['Policy versions', '6'],
        ];

        return array_map(fn ($r) => array_combine(['label', 'value'], $r), $rows);
    }

    /**
     * Branch listings compared with the website; each cell is ok, bad or none.
     *
     * @return array<int, array{branch: string, nhs: string, google: string, apple: string, bing: string, issue: string}>
     */
    public static function listings(): array
    {
        $rows = [
            ['Lunts Pharmacy (Ludlow)', 'ok', 'bad', 'ok', 'ok', 'Google says Saturday close 13:00; website says 17:00'],
            ['Anstice Pharmacy', 'ok', 'ok', 'none', 'ok', 'Apple Maps listing not claimed'],
            ['Great Bridge Pharmacy', 'bad', 'ok', 'ok', 'bad', 'NHS website missing phlebotomy service'],
            ['Priorslee Pharmacy', 'ok', 'ok', 'ok', 'ok', '—'],
            ['Bishops Castle', 'ok', 'bad', 'none', 'ok', 'Old phone number on Google'],
        ];

        return array_map(fn ($r) => array_combine(['branch', 'nhs', 'google', 'apple', 'bing', 'issue'], $r), $rows);
    }

    /**
     * @return array<int, array{stars: string, branch: string, when: string, text: string, reply: string, flag: string}>
     */
    public static function reviews(): array
    {
        $rows = [
            ['★★★★★', 'Anstice Pharmacy', '2 days ago', 'Got seen for my UTI on a Saturday without waiting for the GP. Really kind pharmacist.', 'Thank you so much for taking the time to leave a review. We’re glad our team could help, and we look forward to seeing you again.', 'Removed health detail from reply'],
            ['★★☆☆☆', 'Great Bridge Pharmacy', '4 days ago', 'Waited 40 minutes to collect a prescription.', 'We’re sorry your visit took longer than it should have. We’d like to understand what happened — please contact the branch manager on [PHONE] so we can put it right.', 'Moves the conversation offline'],
        ];

        return array_map(fn ($r) => array_combine(['stars', 'branch', 'when', 'text', 'reply', 'flag'], $r), $rows);
    }

    /**
     * @return array<int, array{name: string, role: string, consent: string, signed: bool}>
     */
    public static function pharmacists(): array
    {
        $rows = [
            ['[PHARMACIST NAME]', 'Superintendent Pharmacist · GPhC [NUMBER]', 'Photo consent signed', true],
            ['[PHARMACIST NAME]', 'Independent prescriber, Ludlow · GPhC [NUMBER]', 'Photo consent signed', true],
            ['[PHARMACIST NAME]', 'Travel clinic lead, Shrewsbury · GPhC [NUMBER]', 'Awaiting consent', false],
        ];

        return array_map(fn ($r) => array_combine(['name', 'role', 'consent', 'signed'], $r), $rows);
    }

    /**
     * @return array<int, array{name: string, done: int, total: int, width: int, note: string}>
     */
    public static function languages(): array
    {
        $rows = [
            ['Welsh (Cymraeg)', 6, 20, 'For Wales branches; 14 pages waiting for a fluent reviewer'],
            ['Polish', 4, 12, 'Suggested from booking-form language choices'],
            ['Punjabi', 2, 12, 'Suggested from booking-form language choices'],
        ];

        return array_map(fn ($r) => [
            'name' => $r[0], 'done' => $r[1], 'total' => $r[2],
            'width' => (int) round($r[1] / $r[2] * 100), 'note' => $r[3],
        ], $rows);
    }

    /**
     * Onboarding steps; state is done, now or next.
     *
     * @return array<int, array{title: string, body: string, state: string}>
     */
    public static function onboardingSteps(): array
    {
        $rows = [
            ['Find your pharmacy', 'Type a name or GPhC premises number. We look up every premises under the same owner on the GPhC register.', 'done'],
            ['Import automatically', '18 premises found · 17 NHS website profiles matched · 26 services detected from your site.', 'done'],
            ['Connect your tools', 'Booking diary, Google Business Profile, Facebook, Instagram, email/SMS.', 'now'],
            ['Choose approvers', 'Pick the pharmacists who sign off clinical wording, and who gets weekly reports.', 'next'],
        ];

        return array_map(fn ($r) => array_combine(['title', 'body', 'state'], $r), $rows);
    }

    /**
     * Branch league table, ordered by overall score.
     *
     * @return array<int, array{name: string, seo: int, bookings: int, rating: float, reply: string, overall: int}>
     */
    public static function branchLeague(): array
    {
        $rows = [
            ['Priorslee Pharmacy', 81, 46, 4.8, '6 hrs', 84],
            ['Lunts Pharmacy (Ludlow)', 77, 39, 4.7, '9 hrs', 79],
            ['Anstice Pharmacy', 72, 41, 4.6, '1 day', 74],
            ['Radbrook Green Pharmacy', 68, 28, 4.7, '2 days', 68],
            ['Great Bridge Pharmacy', 63, 35, 4.2, '3 days', 61],
            ['Bishops Castle', 49, 12, 4.5, '5 days', 47],
        ];

        return array_map(fn ($r) => array_combine(['name', 'seo', 'bookings', 'rating', 'reply', 'overall'], $r), $rows);
    }

    /**
     * Positions are percentages along the bar.
     *
     * @return array<int, array{name: string, you: string, bar: int, median: int, top: int, note: string}>
     */
    public static function benchmarks(): array
    {
        $rows = [
            ['Bookings made online', '61%', 61, 48, 72, 'Above median; top groups put booking buttons on every service page'],
            ['Average review rating', '4.6', 92, 88, 96, 'Median 4.4 · top 25% 4.8'],
            ['Service pages with full eligibility info', '35%', 35, 52, 80, 'Below median — the quickest win on this list'],
            ['Mobile page speed score', '78', 78, 64, 86, 'Above median'],
        ];

        return array_map(fn ($r) => array_combine(['name', 'you', 'bar', 'median', 'top', 'note'], $r), $rows);
    }

    /**
     * @return array<int, array{name: string, meta: string, score: string}>
     */
    public static function agencyClients(): array
    {
        $rows = [
            ['Champion Pharmacy Group', '18 branches · England', '62'],
            ['Champion Pharmacy Wales', 'Wales & West Midlands', '58'],
            ['[INDEPENDENT PHARMACY]', '1 branch · onboarding', '—'],
        ];

        return array_map(fn ($r) => array_combine(['name', 'meta', 'score'], $r), $rows);
    }

    /**
     * @return array<int, array{name: string, scope: string, price: string, featured: bool}>
     */
    public static function plans(): array
    {
        $rows = [
            ['Starter', '1 branch · SEO + social', '[£ / month]', false],
            ['Growth', 'Up to 5 · bookings, ads', '[£ / month]', true],
            ['Group', '6+ · compliance pack', '[£ / branch]', false],
        ];

        return array_map(fn ($r) => array_combine(['name', 'scope', 'price', 'featured'], $r), $rows);
    }
}

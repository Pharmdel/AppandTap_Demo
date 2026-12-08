<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * The group's public website pages, managed from the Group Owner's
 * "Manage Website" menu (Website Pages and SEO Management) and rendered on
 * /website. Like the rest of the demo there is no database: the seeded pages
 * below are the starting point and every change is kept in the session, so
 * the visitor sees their edits on the public site straight away.
 *
 * A page is built from blocks (headings, rich text, images, lists, FAQs,
 * calls to action and automatic sections), so each page type can have its
 * own layout without code changes.
 */
class Website
{
    public const TYPES = [
        'home' => 'Home',
        'about' => 'About Us',
        'services' => 'Services',
        'contact' => 'Contact Us',
        'service' => 'Service page',
        'custom' => 'Information page',
    ];

    public const BLOCK_TYPES = [
        'heading' => 'Heading',
        'text' => 'Text',
        'image' => 'Image',
        'list' => 'Bullet list',
        'faq' => 'FAQs',
        'cta' => 'Call to action',
        'services' => 'Services grid',
        'branches' => 'Branch finder',
    ];

    /** Shared styles of the public site's buttons and labels. */
    public const UI = [
        'primaryBtn' => 'inline-flex items-center gap-2 rounded-full bg-gradient-to-t from-[#002B56] to-[#0070D5] px-6 py-3 text-sm font-semibold text-white shadow-[0_10px_24px_-10px_rgba(0,112,213,.9)] transition hover:-translate-y-0.5',
        'ghostBtn' => 'inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-[#023362] transition hover:border-[#0070D5] hover:text-[#0070D5]',
        'eyebrow' => 'inline-block rounded-full bg-[#E6F1FB] px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#0070D5]',
    ];

    public const EMAIL = 'hello@championpharmacy.example';

    /** The booking page, with a service pre-selected when given. */
    public static function bookUrl(?int $serviceId = null): string
    {
        return route('patient-booking.show', array_filter(['service' => $serviceId]));
    }

    /** lower-case words joined by hyphens, optionally in path segments (service/flu-vaccination). */
    public const SLUG_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*(?:\/[a-z0-9]+(?:-[a-z0-9]+)*)*$/';

    public static function all(): array
    {
        return session('website_pages', self::seed());
    }

    /** @param  array<int, array>  $pages */
    private static function persist(array $pages): void
    {
        session(['website_pages' => array_values($pages)]);
    }

    public static function find(int $id): ?array
    {
        return collect(self::all())->firstWhere('id', $id);
    }

    public static function findBySlug(string $slug, bool $publishedOnly = true): ?array
    {
        return collect(self::all())->first(fn (array $p) => $p['slug'] === trim($slug, '/') && (! $publishedOnly || $p['status'] === 'published'));
    }

    public static function home(): array
    {
        return collect(self::all())->firstWhere('type', 'home');
    }

    public static function published(): array
    {
        return array_values(array_filter(self::all(), fn (array $p) => $p['status'] === 'published'));
    }

    public static function servicePages(bool $publishedOnly = true): array
    {
        return array_values(array_filter(self::all(), fn (array $p) => $p['type'] === 'service' && (! $publishedOnly || $p['status'] === 'published')));
    }

    public static function slugTaken(string $slug, ?int $exceptId = null): bool
    {
        return collect(self::all())->contains(fn (array $p) => $p['slug'] === $slug && $p['id'] !== $exceptId);
    }

    /**
     * Create or update a page. New pages get the next id; every save stamps
     * updated_at.
     */
    public static function save(array $page): array
    {
        $pages = self::all();
        $page['updated_at'] = now('Europe/London')->format('d/m/Y H:i');

        if (empty($page['id'])) {
            $page['id'] = (collect($pages)->max('id') ?? 0) + 1;
            $pages[] = $page;
        } else {
            $pages = array_map(fn (array $p) => $p['id'] === $page['id'] ? $page : $p, $pages);
        }

        self::persist($pages);

        return $page;
    }

    /** The home page is the site root and can't be deleted. */
    public static function delete(int $id): bool
    {
        $page = self::find($id);

        if ($page === null || $page['type'] === 'home') {
            return false;
        }

        self::persist(array_filter(self::all(), fn (array $p) => $p['id'] !== $id));

        return true;
    }

    public static function url(array $page): string
    {
        return $page['slug'] === '' ? route('website') : route('website.page', $page['slug']);
    }

    public static function path(array $page): string
    {
        return '/website'.($page['slug'] === '' ? '' : '/'.$page['slug']);
    }

    /** Rich text is CommonMark; raw HTML and unsafe links are stripped. */
    public static function markdown(?string $text): string
    {
        return Str::markdown((string) $text, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }

    /** A blank page of the given type, with a starter layout. */
    public static function blank(string $template = 'custom'): array
    {
        $blocks = match ($template) {
            'service' => [
                ['type' => 'heading', 'level' => 2, 'text' => 'What is this service?'],
                ['type' => 'text', 'body' => 'Describe the service, who it helps and what happens during the appointment.'],
                ['type' => 'heading', 'level' => 2, 'text' => 'Who can use it?'],
                ['type' => 'list', 'title' => '', 'items' => ['Adults aged 18 and over', 'Available at all our branches']],
                ['type' => 'faq', 'items' => [['question' => 'Do I need an appointment?', 'answer' => 'Booking online guarantees your slot.']]],
                ['type' => 'cta', 'heading' => 'Ready to book?', 'text' => 'Choose a branch and a time that suits you.', 'button' => 'Book Appointment', 'link' => ''],
            ],
            'custom' => [
                ['type' => 'heading', 'level' => 2, 'text' => 'Section heading'],
                ['type' => 'text', 'body' => 'Write your content here.'],
            ],
            default => [],
        };

        return [
            'id' => null, 'title' => '', 'slug' => '', 'type' => $template === 'service' ? 'service' : 'custom', 'status' => 'draft',
            'heading' => '', 'highlight' => '', 'summary' => '', 'hero_image' => '', 'hero_image_alt' => '', 'service_id' => null,
            'blocks' => $blocks, 'seo' => self::emptySeo(), 'updated_at' => null,
        ];
    }

    public static function emptySeo(): array
    {
        return [
            'meta_title' => '', 'meta_description' => '', 'focus_keyword' => '', 'canonical' => '',
            'og_title' => '', 'og_description' => '', 'og_image' => '',
            'index' => true, 'follow' => true, 'schema' => 'auto', 'schema_json' => '',
        ];
    }

    /* ------------------------------------------------------------------ */
    /*  What a page contains, for rendering and for the SEO checker */
    /* ------------------------------------------------------------------ */

    /**
     * Headings in page order: the page H1, heading blocks, and any Markdown
     * headings inside text blocks.
     *
     * @return array<int, array{level: int, text: string}>
     */
    public static function headings(array $page): array
    {
        $headings = [['level' => 1, 'text' => $page['heading'] ?: $page['title']]];

        foreach ($page['blocks'] as $block) {
            if ($block['type'] === 'heading') {
                $headings[] = ['level' => (int) $block['level'], 'text' => $block['text']];
            } elseif ($block['type'] === 'text') {
                preg_match_all('/^(#{1,6})\s+(.+)$/m', $block['body'], $m, PREG_SET_ORDER);
                foreach ($m as [, $hashes, $text]) {
                    $headings[] = ['level' => strlen($hashes), 'text' => trim($text)];
                }
            } elseif (in_array($block['type'], ['cta', 'faq', 'services', 'branches'], true) && ! empty($block['heading'] ?? null)) {
                $headings[] = ['level' => 2, 'text' => $block['heading']];
            }
        }

        if ($page['type'] === 'home') {
            foreach (self::homeTemplateHeadings() as $text) {
                $headings[] = ['level' => 2, 'text' => $text];
            }
        }

        return $headings;
    }

    /** All the readable text on the page. */
    public static function plainText(array $page): string
    {
        $parts = [$page['heading'] ?: $page['title'], $page['summary']];

        foreach ($page['blocks'] as $block) {
            $parts[] = match ($block['type']) {
                'heading' => $block['text'],
                'text' => strip_tags(self::markdown($block['body'])),
                'image' => $block['caption'] ?? '',
                'list' => ($block['title'] ?? '').' '.implode(' ', $block['items'] ?? []),
                'faq' => collect($block['items'] ?? [])->map(fn ($i) => $i['question'].' '.$i['answer'])->implode(' '),
                'cta' => ($block['heading'] ?? '').' '.($block['text'] ?? ''),
                'services' => collect(self::servicePages())->map(fn ($p) => $p['title'].' '.$p['summary'])->implode(' '),
                default => '',
            };
        }

        if ($page['type'] === 'home') {
            $parts[] = self::homeTemplateText();
        }

        return trim(preg_replace('/\s+/', ' ', implode(' ', array_filter($parts))));
    }

    /**
     * Links on the page that stay on the website (Markdown links, calls to
     * action, automatic sections and, on the home page, its fixed sections).
     *
     * @return array<int, string>
     */
    public static function internalLinks(array $page): array
    {
        $links = [];

        foreach ($page['blocks'] as $block) {
            if ($block['type'] === 'text') {
                preg_match_all('/\]\(([^)\s]+)\)/', $block['body'], $m);
                $links = array_merge($links, $m[1]);
            } elseif ($block['type'] === 'cta') {
                $links[] = $block['link'] ?: '/patient';
            } elseif ($block['type'] === 'services') {
                $links = array_merge($links, array_map([self::class, 'path'], self::servicePages()));
            }
        }

        if ($page['type'] === 'home') {
            $links = array_merge($links, array_map([self::class, 'path'], self::published()), ['/patient']);
        }

        return array_values(array_unique(array_filter($links, fn (string $l) => str_starts_with($l, '/') || str_starts_with($l, url('/')))));
    }

    /** @return array<int, array{src: string, alt: string, where: string}> */
    public static function images(array $page): array
    {
        $images = [];

        if ($page['hero_image']) {
            $images[] = ['src' => $page['hero_image'], 'alt' => $page['hero_image_alt'], 'where' => 'Hero image'];
        }

        foreach ($page['blocks'] as $i => $block) {
            if ($block['type'] === 'image' && $block['src']) {
                $images[] = ['src' => $block['src'], 'alt' => $block['alt'] ?? '', 'where' => 'Image block '.($i + 1)];
            }
        }

        return $images;
    }

    /**
     * JSON-LD for the page: the pharmacy on the home and contact pages, the
     * service on service pages, FAQs and breadcrumbs wherever they appear.
     * A custom schema replaces it when set.
     */
    public static function schema(array $page): ?array
    {
        if ($page['seo']['schema'] === 'custom') {
            $custom = json_decode($page['seo']['schema_json'], true);

            return is_array($custom) ? $custom : null;
        }

        $pharmacy = [
            '@type' => 'Pharmacy',
            '@id' => route('website').'#pharmacy',
            'name' => 'Champion Pharmacy',
            'url' => route('website'),
            'telephone' => PatientBooking::pharmacies()[0]['phone'],
            'department' => array_map(fn (array $b) => ['@type' => 'Pharmacy', 'name' => $b['name'], 'address' => $b['address'], 'telephone' => $b['phone']], PatientBooking::pharmacies()),
        ];

        $graph = [];

        if (in_array($page['type'], ['home', 'contact'], true)) {
            $graph[] = $pharmacy;
        }

        if ($page['type'] === 'service') {
            $graph[] = ['@type' => 'Service', 'name' => $page['title'], 'description' => $page['seo']['meta_description'] ?: $page['summary'], 'url' => self::url($page), 'provider' => ['@id' => $pharmacy['@id']]];
        }

        $faqs = collect($page['blocks'])->where('type', 'faq')->flatMap(fn ($b) => $b['items'] ?? []);
        if ($faqs->isNotEmpty()) {
            $graph[] = ['@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']]])->values()->all()];
        }

        if ($page['type'] !== 'home') {
            $crumbs = [['Home', route('website')]];
            if ($page['type'] === 'service' && ($services = self::findBySlug('services'))) {
                $crumbs[] = [$services['title'], self::url($services)];
            }
            $crumbs[] = [$page['title'], self::url($page)];
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs))];
        }

        return $graph ? ['@context' => 'https://schema.org', '@graph' => $graph] : null;
    }

    /** Headings the home template always renders around its editable hero. */
    public static function homeTemplateHeadings(): array
    {
        return ['Care Beyond Prescriptions', 'Convenience Delivered Through Innovation', 'Fully Prepared for Healthy Travels Abroad', 'Find Your Nearest Branch', 'Book an appointment online'];
    }

    /** The copy of the home template's fixed sections (counted by the SEO checker). */
    public static function homeTemplateText(): string
    {
        return 'Care Beyond Prescriptions. As an NHS community pharmacy we offer national and locally commissioned services alongside our private clinics. '
            .'Private prescriptions, repeat dispensing, repeat prescriptions, home delivery and care home medication. Pharmacy First treatment for insect bites, urinary tract infections, sore throat, acute otitis media, sinusitis, impetigo and shingles. '
            .'Blood pressure checks, contraception service, flu vaccination and the minor ailment service. Private clinics for HPV vaccination, weight management, chickenpox vaccination and skin tag removal. '
            .'Convenience Delivered Through Innovation. Good healthcare should be easy to reach. Our pharmacies combine clinical expertise with genuine care for the community. NHS and private prescriptions, community delivery service and online booking in minutes. '
            .'Fully Prepared for Healthy Travels Abroad. Our pharmacists review your itinerary and health history to recommend exactly the vaccinations and antimalarials you need: typhoid and hepatitis A and B, rabies, Japanese encephalitis, cholera, malaria prevention, diphtheria, tetanus and polio. '
            .'Find Your Nearest Branch with opening hours and phone numbers. Book an appointment online: pick a service, a branch and a time in a few clicks.';
    }

    /* ------------------------------------------------------------------ */
    /*  Seeded pages */
    /* ------------------------------------------------------------------ */

    private static function page(int $id, string $title, string $slug, string $type, array $fields, array $blocks, array $seo): array
    {
        return array_replace(self::blank(), [
            'id' => $id, 'title' => $title, 'slug' => $slug, 'type' => $type, 'status' => 'published',
            'heading' => $title, 'blocks' => $blocks, 'seo' => array_replace(self::emptySeo(), $seo), 'updated_at' => '01/10/2026 09:00',
        ], $fields);
    }

    public static function seed(): array
    {
        $book = ['type' => 'cta', 'heading' => 'Book an appointment online', 'text' => 'Choose a service, a branch and a time that suits you.', 'button' => 'Book Appointment', 'link' => ''];

        return [
            self::page(1, 'Home', '', 'home', [
                'heading' => 'Your Healthcare Partner.', 'highlight' => 'Healthcare',
                'summary' => 'Champion Pharmacy offers NHS and private services for every stage of life, from repeat prescriptions to travel vaccines, delivered by a team that knows your community.',
            ], [], [
                'meta_title' => 'Champion Pharmacy | NHS & Private Pharmacy Services in London',
                'meta_description' => 'Champion Pharmacy offers NHS and private pharmacy services across London: prescriptions, Pharmacy First, vaccinations and travel clinics. Book online today.',
                'focus_keyword' => 'pharmacy services',
                'og_title' => 'Champion Pharmacy | Your Healthcare Partner',
                'og_description' => 'NHS and private pharmacy services across London. Book online in minutes.',
                'og_image' => '/assets/web/images/appntap-logo-big-coloured.svg',
            ]),

            self::page(2, 'About Us', 'about-us', 'about', [
                'heading' => 'About Champion Pharmacy',
                'summary' => 'A family of community pharmacies in London, combining NHS care with private clinics since 2009.',
            ], [
                ['type' => 'heading', 'level' => 2, 'text' => 'Our story'],
                ['type' => 'text', 'body' => "Champion Pharmacy opened its first branch in Kensington in 2009. Today our pharmacists look after thousands of patients every month, from repeat prescriptions to [travel vaccines](/website/service/travel-vaccines).\n\nWe believe good healthcare should be **close to home**, quick to access and delivered by people who know you."],
                ['type' => 'heading', 'level' => 2, 'text' => 'What we stand for'],
                ['type' => 'list', 'title' => '', 'items' => ['Clinical expertise from GPhC-registered pharmacists', 'Same-day appointments wherever we can', 'Free local medicine delivery', 'Private consultation rooms in every branch']],
                $book,
            ], [
                'meta_title' => 'About Us | Champion Pharmacy',
                'meta_description' => 'Learn about Champion Pharmacy, a London community pharmacy group offering NHS and private healthcare services since 2009, with expert pharmacists in every branch.',
                'focus_keyword' => 'community pharmacy',
            ]),

            self::page(3, 'Services', 'services', 'services', [
                'heading' => 'Our Pharmacy Services',
                'summary' => 'NHS services, Pharmacy First treatment and private clinics, all available to book online.',
            ], [
                ['type' => 'text', 'body' => 'From everyday prescriptions to specialist clinics, our pharmacists can help without a GP appointment. Choose a service below to find out more.'],
                ['type' => 'services', 'heading' => 'Services you can book'],
                $book,
            ], [
                'meta_title' => 'Pharmacy Services | Champion Pharmacy',
                'meta_description' => 'Browse NHS and private pharmacy services at Champion Pharmacy, including blood pressure checks, flu jabs and travel vaccines.',
                'focus_keyword' => 'pharmacy services',
            ]),

            self::page(4, 'Contact Us', 'contact-us', 'contact', [
                'heading' => 'Contact Us',
                'summary' => 'Call, email or visit one of our branches. Our teams are happy to help.',
            ], [
                ['type' => 'branches', 'heading' => 'Our branches'],
                ['type' => 'faq', 'heading' => 'Common questions', 'items' => [
                    ['question' => 'Do I need an appointment?', 'answer' => 'For most services you can walk in, but booking online guarantees your slot.'],
                    ['question' => 'Can you deliver my medicines?', 'answer' => 'Yes, most branches offer free local delivery of prescription medicines.'],
                ]],
            ], [
                'meta_title' => 'Contact Champion Pharmacy',
                'meta_description' => 'Contact Champion Pharmacy branches.',
                'focus_keyword' => 'contact pharmacy',
            ]),

            self::page(5, 'Blood Pressure Checks', 'service/blood-pressure-checks', 'service', [
                'heading' => 'Blood Pressure Checks',
                'summary' => 'Quick, accurate blood pressure checks in a private consultation room, with clear advice on what your reading means.',
                'service_id' => 12,
            ], [
                ['type' => 'heading', 'level' => 2, 'text' => 'Why have your blood pressure checked?'],
                ['type' => 'text', 'body' => "High blood pressure rarely causes symptoms, yet it is a major risk factor for heart disease and stroke. Regular **blood pressure checks** help spot problems early so they can be managed before they cause harm.\n\nOur pharmacy blood pressure checks are fast, free for eligible adults and need no GP referral. You can book online or simply walk in."],
                ['type' => 'heading', 'level' => 2, 'text' => 'Who is the service for?'],
                ['type' => 'list', 'title' => '', 'items' => ['Adults aged 40 and over who have not had a recent check', 'Anyone advised by a healthcare professional to monitor their blood pressure', 'People with a family history of heart disease or stroke']],
                ['type' => 'heading', 'level' => 2, 'text' => 'What happens during the check?'],
                ['type' => 'text', 'body' => "A pharmacist takes your reading with clinically approved equipment in a private room. We explain your results straight away and give practical advice on lifestyle changes. If your reading is high, we can offer **24-hour ambulatory monitoring** or refer you to your GP.\n\nSee all our [pharmacy services](/website/services) or [contact your nearest branch](/website/contact-us)."],
                ['type' => 'heading', 'level' => 3, 'text' => 'How long does it take?'],
                ['type' => 'text', 'body' => 'Most blood pressure checks take around 10 to 15 minutes, including time to talk through your results.'],
                ['type' => 'heading', 'level' => 3, 'text' => 'Understanding your reading'],
                ['type' => 'text', 'body' => "Your reading has two numbers. The first (systolic) is the pressure when your heart beats; the second (diastolic) is the pressure between beats. A reading below 140/90 mmHg is usually considered healthy when measured in a pharmacy, although your pharmacist will explain what is right for you.\n\nIf your reading is raised, don't worry: a single high result does not always mean you have high blood pressure. We may suggest repeat blood pressure checks over a few weeks, or a home monitoring plan, before involving your GP. Simple changes such as cutting down on salt, staying active and keeping to a healthy weight can make a real difference."],
                ['type' => 'faq', 'heading' => 'Blood pressure check FAQs', 'items' => [
                    ['question' => 'Is the blood pressure check free?', 'answer' => 'The NHS blood pressure check service is free for eligible adults aged 40 and over.'],
                    ['question' => 'Do I need to prepare?', 'answer' => 'Avoid caffeine, smoking and exercise for 30 minutes before your check if you can.'],
                ]],
                $book,
            ], [
                'meta_title' => 'Blood Pressure Checks | Free NHS Pharmacy Service',
                'meta_description' => 'Book free NHS blood pressure checks at Champion Pharmacy. Quick, accurate readings in a private room with clear advice from a pharmacist. No GP referral needed.',
                'focus_keyword' => 'blood pressure checks',
                'og_title' => 'Free Blood Pressure Checks at Champion Pharmacy',
                'og_description' => 'Fast, accurate blood pressure checks with pharmacist advice.',
                'og_image' => '/assets/web/images/appntap-logo-big-coloured.svg',
            ]),

            self::page(6, 'Flu Vaccination Service', 'service/flu-vaccination', 'service', [
                'heading' => 'Flu Vaccination Service',
                'summary' => 'Seasonal flu jabs for eligible adults, often available the same day.',
                'service_id' => 3,
            ], [
                ['type' => 'text', 'body' => 'Protect yourself this winter with a flu vaccination from our pharmacists. The vaccine is free on the NHS for eligible groups and available privately for everyone else.'],
                ['type' => 'heading', 'level' => 3, 'text' => 'Who is eligible?'],
                ['type' => 'list', 'title' => '', 'items' => ['Adults aged 65 and over', 'Pregnant women', 'People with certain long-term health conditions']],
                $book,
            ], [
                'meta_title' => 'Flu Vaccination',
                'focus_keyword' => 'flu jab',
            ]),

            self::page(7, 'Travel Vaccines', 'service/travel-vaccines', 'service', [
                'heading' => 'Travel Vaccines & Travel Clinic',
                'summary' => 'Vaccinations, antimalarials and tailored advice so you are ready for safe, healthy travel.',
                'service_id' => 11,
            ], [
                ['type' => 'heading', 'level' => 2, 'text' => 'Travel vaccines we offer'],
                ['type' => 'list', 'title' => '', 'items' => ['Typhoid and Hepatitis A / B', 'Rabies', 'Japanese Encephalitis', 'Cholera (oral)', 'Malaria prevention', 'Diphtheria, Tetanus and Polio']],
                ['type' => 'image', 'src' => '/assets/app/images/appointment_image.png', 'alt' => '', 'caption' => 'Book your travel consultation at least 6 weeks before you leave.'],
                ['type' => 'text', 'body' => 'Our pharmacists review your itinerary and medical history to recommend exactly the travel vaccines you need, and give advice on staying healthy abroad.'],
                $book,
            ], [
                'meta_title' => 'Travel Vaccines & Travel Clinic | Champion Pharmacy London',
                'meta_description' => 'Get travel vaccines and antimalarials from Champion Pharmacy. Our travel clinic gives tailored advice for every destination. Book your travel consultation online.',
                'focus_keyword' => 'travel vaccines',
                'index' => true,
            ]),

            self::page(8, 'HPV Vaccination', 'service/hpv-vaccination', 'service', [
                'heading' => 'HPV Vaccination',
                'summary' => 'Protection against the HPV types linked to most cervical and genital cancers, for ages 12 and up.',
                'service_id' => 8,
            ], [
                ['type' => 'heading', 'level' => 2, 'text' => 'About the HPV vaccine'],
                ['type' => 'text', 'body' => 'The HPV vaccine helps protect against human papillomavirus, which can cause certain cancers and genital warts. Our private HPV vaccination service is open to anyone aged 12 and over.'],
                ['type' => 'faq', 'heading' => 'HPV vaccination FAQs', 'items' => [
                    ['question' => 'How many doses do I need?', 'answer' => 'Most people need two or three doses depending on their age when they start.'],
                ]],
                $book,
            ], [
                'meta_title' => 'HPV Vaccination | Private HPV Vaccine | Champion Pharmacy',
                'meta_description' => 'Private HPV vaccination at Champion Pharmacy for ages 12 and over. Protect against the HPV types linked to cervical cancer. Book your HPV vaccine online.',
                'focus_keyword' => 'HPV vaccination',
            ]),

            self::page(9, 'Winter Health Tips', 'winter-health-tips', 'custom', [
                'heading' => 'Winter Health Tips',
                'summary' => 'Simple ways to stay well through the colder months.',
                'status' => 'draft',
            ], [
                ['type' => 'heading', 'level' => 2, 'text' => 'Stay warm and well'],
                ['type' => 'text', 'body' => 'Keep your home heated to at least 18°C and stock up on cold and flu remedies.'],
            ], []),
        ];
    }
}

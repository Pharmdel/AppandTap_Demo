<?php

namespace App\Support;

/**
 * Services menu: the Add / Edit service pages (pharmacy-service/create and
 * pharmacy-service/{pharmacy}/edit/{service} upstream). Services added or
 * edited in the demo are kept in the session, on top of the demo list.
 */
class ServiceSetup
{
    public const CATEGORIES = ['Travel', 'Weight Management', "Women's Health", "Men's Health", 'Sexual Health', 'Pharmacy First', 'Other'];

    public const CONSULTATION_TYPES = ['NHS', 'Private', 'Other'];

    public const PRACTITIONER_TYPES = ['Pharmacist', 'Technician', 'Prescribing Pharmacist', 'Other'];

    public const FORMS = ['Travel Vaccines Questionnaire', 'Weight Loss & Management', 'Brain hemorrhage vaccination', 'Test form with Rearrange Questions'];

    public const DAYS = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];

    /** The pharmacy's opening hours, which bound the weekly schedule; Sunday is closed. */
    public const OPENING = ['MON' => ['09:00', '18:00'], 'TUE' => ['09:00', '18:00'], 'WED' => ['09:00', '18:00'], 'THU' => ['09:00', '18:00'], 'FRI' => ['09:00', '18:00'], 'SAT' => ['09:00', '13:00']];

    /** Pharmacy First conditions offered when that service is added. */
    public const PHARMACY_FIRST = ['Acute otitis Media', 'Urinary Tract Infection', 'Sinusitis', 'Sore throat', 'Shingles', 'Impetigo', 'Insect Bite'];

    /**
     * The master services a pharmacy can add, with the description that comes with each.
     *
     * @return array<string, array{name: string, category: string, description: string}>
     */
    public static function catalogue(): array
    {
        $rows = [
            ['pharmacy-first', 'Pharmacy First', 'Pharmacy First', 'Get advice and treatment for seven common conditions from your pharmacist, without needing a GP appointment.'],
            ['blood-pressure', 'Blood Pressure Checks', 'Other', 'A quick, free blood pressure check for adults aged 40 and over, with advice on what your reading means.'],
            ['chickenpox', 'Chickenpox Vaccination', 'Travel', 'Two-dose chickenpox vaccine for children and adults who have not had chickenpox.'],
            ['cholesterol', 'Cholesterol Testing Service', 'Other', 'A finger-prick cholesterol test with results in minutes and advice on keeping your heart healthy.'],
            ['contraceptive-pill', 'Contraceptive Pill Repeat Supply', "Women's Health", 'Ongoing supply of your oral contraceptive pill from your pharmacist, with a regular health review.'],
            ['covid', 'COVID-19 Vaccination Service', 'Other', 'Seasonal COVID-19 booster vaccination for eligible adults.'],
            ['ear-wax', 'Ear Wax Removal', 'Other', 'Safe ear wax removal by microsuction, carried out by a trained clinician.'],
            ['emergency-contraception', 'Emergency Contraception', "Women's Health", 'Confidential consultation and supply of emergency contraception.'],
            ['erectile-dysfunction', 'Erectile Dysfunction', "Men's Health", 'Discreet consultation and treatment for erectile dysfunction.'],
            ['flu', 'Flu Vaccination Service', 'Other', 'Annual flu vaccination to protect you through the winter months.'],
            ['hepatitis-b', 'Hepatitis B Vaccination', 'Travel', 'Hepatitis B vaccination course for travel or work.'],
            ['hpv', 'HPV Vaccination Service', 'Sexual Health', 'HPV vaccination to help protect against certain cancers and genital warts.'],
            ['malaria', 'Malaria Prevention Treatment', 'Travel', 'Antimalarial tablets and advice tailored to where you are travelling.'],
            ['period-delay', 'Period Delay Tablets', "Women's Health", 'Tablets to delay your period for holidays or special occasions.'],
            ['quit-smoking', 'Quit Smoking Support', 'Other', 'One-to-one support and nicotine replacement to help you stop smoking.'],
            ['travel', 'Travel Health Vaccination', 'Travel', 'Travel vaccinations and advice for your destination, from one consultation.'],
            ['b12', 'Vitamin B12 Injections', 'Other', 'Vitamin B12 injections for people with low B12 levels.'],
            ['weight-loss', 'Weight Loss & Management', 'Weight Management', 'Clinically supported weight management, including eligibility checks for weight loss medication.'],
            ['yellow-fever', 'Yellow Fever Vaccination', 'Travel', 'Yellow fever vaccination, including the international certificate.'],
        ];

        return collect($rows)->mapWithKeys(fn ($r) => [$r[0] => ['name' => $r[1], 'category' => $r[2], 'description' => $r[3]]])->all();
    }

    /**
     * The service list: the demo services with any session edits, then the ones added.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function services(): array
    {
        $edits = session('service_edits', []);

        $services = array_map(fn (array $s) => array_replace(self::defaults($s), $edits[$s['id']] ?? []), DemoData::staffPharmacyServices());

        return array_merge($services, array_values(session('service_added', [])));
    }

    public static function find(int $id): ?array
    {
        return collect(self::services())->firstWhere('id', $id);
    }

    /**
     * Every setting the Edit page shows, filled in for a demo service.
     */
    public static function defaults(array $s): array
    {
        $title = strtolower($s['title']);
        $category = match (true) {
            str_contains($title, 'pharmacy first') => 'Pharmacy First',
            str_contains($title, 'weight') => 'Weight Management',
            str_contains($title, 'travel') => 'Travel',
            str_contains($title, 'chlamydia') => 'Sexual Health',
            str_contains($title, 'uti') => "Women's Health",
            default => 'Other',
        };

        return $s + [
            'category' => $category,
            'consultation_type' => $s['amount'] > 0 ? 'Private' : 'NHS',
            'practitioner_type' => $s['is_ip_clinic'] ? 'Prescribing Pharmacist' : 'Pharmacist',
            'deliverable' => false,
            'duration' => str_contains($title, 'weight') || str_contains($title, 'travel') ? 30 : 15,
            'slots' => 1,
            'start_date' => '',
            'end_date' => '',
            'form' => match ($category) {
                'Weight Management' => 'Weight Loss & Management',
                'Travel' => 'Travel Vaccines Questionnaire',
                default => '',
            },
            'form_mandatory' => $category === 'Weight Management' || $category === 'Travel',
            'follow_up_form' => '',
            'allow_reminder' => false,
            'reminder_days' => '',
            'pharmacies' => [1],
            'time_slots' => null,
            'date_slots' => '{}',
        ];
    }

    /**
     * Slot start times inside the pharmacy's opening hours for a day, `$step` minutes apart.
     *
     * @return array<int, string>
     */
    public static function slotTimes(string $day, int $step): array
    {
        if (! isset(self::OPENING[$day])) {
            return [];
        }

        [$open, $close] = array_map(fn ($t) => (int) substr($t, 0, 2) * 60 + (int) substr($t, 3, 2), self::OPENING[$day]);

        $times = [];
        for ($m = $open; $m + $step <= $close; $m += $step) {
            $times[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
        }

        return $times;
    }

    /**
     * The weekly grid: every time row across the week, and which day/time cells are open and ticked.
     * By default a service is bookable whenever the pharmacy is open, except Saturday after 12:00.
     *
     * @return array{times: array<int, string>, cells: array<string, array<string, array{open: bool, checked: bool}>>}
     */
    public static function weeklyGrid(array $service): array
    {
        $step = (int) $service['duration'];
        $saved = $service['time_slots'];
        $times = collect(self::DAYS)->flatMap(fn ($d) => self::slotTimes($d, $step))->unique()->sort()->values()->all();

        $cells = [];
        foreach ($times as $time) {
            foreach (self::DAYS as $day) {
                $open = in_array($time, self::slotTimes($day, $step), true);
                $checked = $saved !== null ? isset($saved[$day][$time]) : ($day !== 'SAT' || $time < '12:00');
                $cells[$time][$day] = ['open' => $open, 'checked' => $open && $checked];
            }
        }

        return ['times' => $times, 'cells' => $cells];
    }
}

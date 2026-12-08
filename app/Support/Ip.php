<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * The IP (Independent Prescriber) pharmacy, as on the live IP pharmacy login.
 *
 * Its patients book IP services in the app. On the dashboard a request
 * starts as "Requested" (View, then Start Consultation); the prescriber's
 * GPhC number and PIN (validate-start-ip-service) assign them and make it
 * "Under Review" (Continue, validate-continue-ip-service). On
 * ip-service-consultation they then prescribe from the pharmacy's medicine
 * list and send it to one of the group's pharmacies ("Awaiting Dispense"),
 * park it under a reason (Categorise) or decline it ("Cancelled").
 *
 * Everything the prescriber does in the demo is kept in the session.
 */
class Ip
{
    /** The IP pharmacy in DemoData::staffPharmacies(). */
    public const PHARMACY_ID = 4;

    /** The PIN each demo prescriber set up. */
    public const DEMO_PIN = '123456';

    public const REQUESTED = 'Requested';

    public const UNDER_REVIEW = 'Under Review';

    public const AWAITING_DISPENSE = 'Awaiting Dispense';

    public const DISPENSED = 'Dispensed';

    public const CANCELLED = 'Cancelled';

    /** The IP pharmacy's prescribers (pgd_clinicians upstream). */
    public static function prescribers(): array
    {
        return [
            ['id' => 1, 'name' => 'Dr. Hannah Okoro', 'gphc_number' => '0005', 'email' => 'h.okoro@champion.example'],
            ['id' => 2, 'name' => 'Imran Siddiqui', 'gphc_number' => '2084172', 'email' => 'i.siddiqui@champion.example'],
        ];
    }

    public static function prescriber(?int $id): ?array
    {
        return $id === null ? null : collect(self::prescribers())->firstWhere('id', $id);
    }

    public static function prescriberByGphc(string $gphcNumber): ?array
    {
        return collect(self::prescribers())->firstWhere('gphc_number', trim($gphcNumber));
    }

    /** The group's pharmacies a prescription can be sent to for dispensing. */
    public static function dispensingPharmacies(): array
    {
        return array_values(array_filter(DemoData::staffPharmacies(), fn (array $p) => $p['active'] && ! ($p['is_ip'] ?? false)));
    }

    /**
     * Parked reasons for Categorise: config('global.parked_option_defaults')
     * plus the pharmacy's own, as on Categorise Options.
     */
    public static function parkedReasons(): array
    {
        return [
            ['name' => 'Uncontactable Patient', 'color' => '#DC2626'],
            ['name' => 'Call back later', 'color' => '#D97706'],
            ['name' => 'Awaiting GP response', 'color' => '#2563EB'],
            ['name' => 'Medicine on order', 'color' => '#7C3AED'],
        ];
    }

    /**
     * The IP pharmacy's medicine list (admin.i-p-medicine), as set up on the
     * live IP pharmacy. Edits saved on the Medicine page replace it.
     */
    public static function catalogue(): array
    {
        return [
            ['id' => 1, 'name' => 'Hepatitis A injection (VAQTA)', 'dose' => 'Inject ONE dose on day 0, then ONE dose given as a booster after 6-18 months. (VAQTA ADULT is for OVER 18 only) 1 dose gives 1 year protection. 2nd dose protects for 25 years. (Intramuscular administration)'],
            ['id' => 2, 'name' => 'Engerix B Adult (over 16) / Engerix B Paed (under 16)', 'dose' => 'Inject one dose on day zero (0), one dose on day 30, and one dose on day 180. If using rapid schedule (over 18 only) then the first dose is day 0, second is day 7, and third is day 21 with a booster after 12 months. (Intramuscular administration)'],
            ['id' => 3, 'name' => 'Bexsero Vaccine', 'dose' => 'Inject one dose on day 0 and the second dose on day 28, Can use Trumenba if Bexsero is unavailable. Second dose would then be after 6 months. - Trumenba is licensed from over 10 years of age (Intramuscular administration)'],
            ['id' => 4, 'name' => 'Nimenrix Vaccine', 'dose' => 'Inject one dose. (Intramuscular administration)'],
            ['id' => 5, 'name' => 'TYPHIM vi', 'dose' => 'Inject one dose. (Intramuscular administration) Gives protection for 3 years'],
            ['id' => 6, 'name' => 'Revaxis Injection', 'dose' => 'Inject one dose. (Intramuscular administration) Gives protection for 10 years'],
            ['id' => 7, 'name' => 'Rabipur', 'dose' => 'Inject one dose on day zero (0), one dose on day 7, and one dose on day 28 (or 21 if insufficient time before travel). Rapid schedule: (for ages 18+ only) First dose is day 0, second is day 3, and third is day 7 with a booster after 12 months. (Intramuscular injection)'],
            ['id' => 8, 'name' => 'Ixiaro vaccine', 'dose' => 'Adults (18 to ≤ 65 years of age) The primary vaccination series consists of two separate doses of 0.5 ml each, according to the following conventional schedule: First dose at Day 0. Second dose: 28 days after first dose. Rapid schedule Persons aged 18 to ≤ 65 years can be vaccinated in a rapid schedule as follows: First dose at Day 0. Second dose: 7 days after first dose. Booster dose should be 12-24 months after primary immunisation. (Intramuscular injection)'],
            ['id' => 9, 'name' => 'MMR Vax PRO / Priorix', 'dose' => 'Individuals 12 months or older should receive one dose at an elected date. A second dose may be administered at least 4 weeks after the first dose in accordance with official recommendation. The second dose is intended for individuals who did not respond to the first dose for any reason.(Intramuscular injection)'],
            ['id' => 10, 'name' => 'IXCHIQ (Live Vaccine)/Vimkunya (NON LIVE)', 'dose' => 'For Ixchiq- Inject ONE dose only. For intramuscular injection only, after reconstitution. DO NOT INJECT IN ANYONE UNDER 18 years or over the age of 60 years. 28 day gap required between other live vaccines. Contraindicated in individuals with hypertension, cardiovascular disease, diabetes mellitus, and/or chronic kidney disease. For Vimkunya - This is licensed from the age of 12 years and over. (Intramuscular injection)'],
            ['id' => 11, 'name' => 'Dukoral Sachets', 'dose' => 'Take one dose immediately, then take the second dose after at least 7 days but definitely within 42 days of the first. Children 2 to below 6 years of age should receive 3 doses. Doses are to be administered at intervals of at least one week. If more than 6 weeks have elapsed between doses, the primary immunisation course should be re-started.'],
            ['id' => 12, 'name' => 'Ticovac Vaccine', 'dose' => 'Inject 1st dose on day 0, 2nd dose is 1 to 3 months after the 1st vaccination and the 3rd dose is 5 to 12 months after the 2nd vaccination. Adult ticovac for over 15 years of age. Junior ticovac for under 15 years of age. (Intramuscular injection)'],
            ['id' => 13, 'name' => 'Boostrix vaccine', 'dose' => 'Inject ONE dose as directed. (If patient is pregnant, vaccine should be given between weeks 16 and 32 gestation but can be given up until labour if necessary) Intramuscular injection.'],
            ['id' => 14, 'name' => 'QDENGA (Live Vaccine)', 'dose' => 'Individuals from 4 years of age Qdenga should be administered as a 0.5 mL dose at a two-dose (0 and 3 months) schedule. Qdenga should be administered by subcutaneous injection preferably in the upper arm in the region of deltoid. Qdenga must not be injected intravascularly, intradermally or intramuscularly. A very important point for this vaccine is that it can only be administered SUB-CUTANEOUSLY.'],
            ['id' => 15, 'name' => 'Malarone 250/100mg Tablets', 'dose' => 'Take ONE tablet daily, 1 to 2 days before entering endemic area. Continue while in area and 1 week after returning. Visit your doctor if ill within 1 year of return and especially within 3 months.'],
            ['id' => 16, 'name' => 'Utovlan 5mg tablets', 'dose' => 'Take ONE tablet three times a day. Start 3 days before expected onset. (Menstruation occurs two to three days after stopping)'],
            ['id' => 17, 'name' => 'Ceyesto 3mg', 'dose' => 'The standard dose is one 3 mg tablet daily at local time to go to bed starting on arrival at destination for a maximum of 4 days. The dose that adequately alleviates symptoms should be taken for the shortest period. Due to the potential for incorrectly timed intake of melatonin to have no effect, or to cause an adverse effect, on re-synchronisation following jet-lag, melatonin should not be taken before 20:00 hr or after 04:00 hr at destination.'],
            ['id' => 18, 'name' => 'Mounjaro / Wegovy', 'dose' => 'Inject ONE dose, once weekly.'],
            ['id' => 19, 'name' => 'Varivax Vaccine', 'dose' => 'For children between 9 and 12 months of age, a second dose should be given after a minimum interval of 3 months. For individuals from 12 months to 12 years of age, at least one month must elapse between the first and second dose. Over 13\'s require a second dose 4-8 weeks after initial dose. The preferred injection sites are anterolateral area of the thigh in younger children and deltoid area in older children, adolescents and adults. IM or SC.'],
            ['id' => 20, 'name' => 'Gardasil 9', 'dose' => 'The number of doses you need depends on your age and how well your immune system works: • people under 25 usually have 1 dose • people aged 25 to 45 usually have 2 doses (given between 6 months and 2 years apart)• people with a weakened immune system have 3 doses (given over a 12-month period) Intramuscular injection.'],
            ['id' => 21, 'name' => 'Prevnar 20 Vaccine', 'dose' => 'Adults ≥18 years of age, and the elderly, One single dose. Intramuscular injection.'],
            ['id' => 22, 'name' => 'Abrysvo Vaccine', 'dose' => 'One dose only. For over 18 years of age. Intramuscular injection.'],
            ['id' => 23, 'name' => 'Shingrix Vaccine', 'dose' => 'One dose followed by a second dose 2 months later. Intramuscular injection.'],
            ['id' => 24, 'name' => 'Vaniqa', 'dose' => 'One dose followed by a second dose 2 months later. Intramuscular injection.'],
            ['id' => 25, 'name' => 'Sildenafil tablets', 'dose' => 'Take ONE (1) tablet ONE (1) hour before intercourse. Do not take more than one dose in 24 hours.'],
            ['id' => 26, 'name' => 'Priligy', 'dose' => 'Take ONE when needed approximately 1 to 3 hours prior to sexual activity. Priligy is not intended for continuous daily use. Priligy should be taken only when sexual activity is anticipated. Priligy must not be taken more frequently than once every 24 hours.'],
            ['id' => 27, 'name' => 'Fexofenadine 120mg', 'dose' => 'Take one daily when needed.'],
            ['id' => 28, 'name' => 'Comirnaty LP.8.1 30 micrograms/dose dispersion for injection in pre-filled syringe', 'dose' => 'One single dose. Intramuscukar injection.'],
        ];
    }

    public static function medicines(): array
    {
        return session('ip_medicines', self::catalogue());
    }

    /**
     * @param  array<int, array{name: string, quantity?: ?string, dose: string}>  $medicines
     */
    public static function saveMedicines(array $medicines): void
    {
        $id = 0;

        session(['ip_medicines' => array_map(fn (array $m) => [
            'id' => ++$id,
            'name' => trim($m['name']),
            'quantity' => trim($m['quantity'] ?? '') ?: null,
            'dose' => trim($m['dose']),
        ], array_values($medicines))]);
    }

    /** The IP pharmacy's nth patient (its roster in DemoData). */
    private static function patient(int $index): array
    {
        return collect(DemoData::staffPatients())->where('pharmacy_id', self::PHARMACY_ID)->sortBy('id')->values()[$index];
    }

    /** A questionnaire answer with the options the service form offers. */
    private static function qa(string $question, string $answer, array $options = []): array
    {
        return ['question' => $question, 'answer' => $answer, 'options' => $options];
    }

    /**
     * The requests patients booked with the IP pharmacy. 'medicines' are the
     * medicine-list rows (and quantities) the service's answers map to; the
     * prescription popup opens with them.
     */
    public static function seededRequests(): array
    {
        $yesNo = ['Yes', 'No'];

        return [
            [
                'id' => 101, 'patient_index' => 0, 'service' => 'Travel Vaccination - Hepatitis A', 'request_date' => '06/10/2026', 'appointment_date' => '12/10/2026 10:30',
                'status' => self::REQUESTED, 'payment_status' => 'Paid', 'appointment_status' => 'Approved', 'service_amount' => 45.0,
                'medicines' => [['id' => 1, 'quantity' => 1]],
                'questionnaire' => [
                    self::qa('Do you have any allergies, if yes please provide full details', 'No'),
                    self::qa('Which countries are you travelling to?', 'Thailand, Vietnam'),
                    self::qa('Have you had a Hepatitis A vaccine before?', 'No', $yesNo),
                    self::qa('Are you currently unwell or have a fever?', 'No', $yesNo),
                    self::qa('Please select your dosage', 'First dose', ['First dose', 'Booster dose']),
                ],
            ],
            [
                'id' => 102, 'patient_index' => 1, 'service' => 'Weight Loss & Management', 'request_date' => '07/10/2026', 'appointment_date' => '13/10/2026 11:15',
                'status' => self::UNDER_REVIEW, 'clinician_id' => 1, 'payment_status' => 'Paid', 'appointment_status' => 'Approved', 'service_amount' => 60.0,
                'parked' => ['reason' => 'Awaiting GP response', 'remark' => 'Asked GP to confirm no history of pancreatitis.'],
                'medicines' => [['id' => 18, 'quantity' => 4]],
                'questionnaire' => [
                    self::qa('Do you have any allergies, if yes please provide full details', 'No'),
                    self::qa('What is your current weight (kg)?', '96'),
                    self::qa('What is your height (cm)?', '168'),
                    self::qa('Have you ever had pancreatitis?', 'No', $yesNo),
                    self::qa('Please select your dosage', '2.5mg', ['2.5mg', '5mg', '7.5mg']),
                ],
            ],
            [
                'id' => 103, 'patient_index' => 2, 'service' => 'Period Delay', 'request_date' => '07/10/2026', 'appointment_date' => '14/10/2026 09:45',
                'status' => self::REQUESTED, 'payment_status' => 'Pending', 'appointment_status' => 'Approved', 'service_amount' => 25.0,
                'medicines' => [['id' => 16, 'quantity' => 30]],
                'questionnaire' => [
                    self::qa('Do you have any allergies, if yes please provide full details', 'No'),
                    self::qa('When is your next period due?', '20/10/2026'),
                    self::qa('Have you or a close relative ever had a blood clot?', 'No', $yesNo),
                    self::qa('Do you get migraines with aura?', 'No', $yesNo),
                ],
            ],
            [
                'id' => 104, 'patient_index' => 0, 'service' => 'Malaria Prevention', 'request_date' => '01/10/2026', 'appointment_date' => '03/10/2026 10:00',
                'status' => self::AWAITING_DISPENSE, 'clinician_id' => 1, 'pharmacy_id' => 2, 'issue_date' => '03/10/2026 10:24', 'payment_status' => 'Paid', 'appointment_status' => 'Approved', 'service_amount' => 30.0,
                'medicines' => [['id' => 15, 'quantity' => 24]],
                'questionnaire' => [
                    self::qa('Do you have any allergies, if yes please provide full details', 'No'),
                    self::qa('Which countries are you travelling to?', 'Kenya'),
                    self::qa('Do you have any kidney problems?', 'No', $yesNo),
                ],
                'notes' => ['clinical_decision' => 'Suitable for Malarone prophylaxis for the full trip.', 'notes' => 'Bite-avoidance advice given.', 'vitals' => ['Blood Pressure' => '128/82']],
                'prescription' => [
                    ['medicine_name' => 'Malarone 250/100mg Tablets', 'quantity' => 24, 'price' => 36.0, 'dosage' => 'Take ONE tablet daily, 1 to 2 days before entering endemic area. Continue while in area and 1 week after returning.', 'note' => 'Take with food or a milky drink.'],
                ],
            ],
            [
                'id' => 105, 'patient_index' => 3, 'service' => 'Hay Fever', 'request_date' => '24/09/2026', 'appointment_date' => '26/09/2026 12:30',
                'status' => self::DISPENSED, 'clinician_id' => 2, 'pharmacy_id' => 1, 'issue_date' => '26/09/2026 12:41', 'payment_status' => 'Paid', 'appointment_status' => 'Approved', 'service_amount' => 15.0,
                'medicines' => [['id' => 27, 'quantity' => 30]],
                'questionnaire' => [
                    self::qa('Do you have any allergies, if yes please provide full details', 'No'),
                    self::qa('Which antihistamines have you tried?', 'Loratadine'),
                ],
                'notes' => ['clinical_decision' => 'Step up to fexofenadine 120mg.', 'notes' => '', 'vitals' => []],
                'prescription' => [
                    ['medicine_name' => 'Fexofenadine 120mg', 'quantity' => 30, 'price' => 8.5, 'dosage' => 'Take one daily when needed.', 'note' => ''],
                ],
            ],
            [
                'id' => 106, 'patient_index' => 0, 'service' => 'Typhoid Vaccination', 'request_date' => '22/09/2026', 'appointment_date' => '24/09/2026 15:00',
                'status' => self::CANCELLED, 'clinician_id' => 2, 'issue_date' => '24/09/2026 15:12', 'payment_status' => 'Refunded', 'appointment_status' => 'Approved', 'service_amount' => 35.0,
                'cancel_reason' => 'Patient had a typhoid vaccine 18 months ago; still covered for this trip.',
                'medicines' => [['id' => 5, 'quantity' => 1]],
                'questionnaire' => [
                    self::qa('Do you have any allergies, if yes please provide full details', 'No'),
                    self::qa('Have you had a typhoid vaccine before?', 'Yes', $yesNo),
                ],
            ],
        ];
    }

    /** All requests with the demo's session changes applied. */
    public static function requests(): array
    {
        $saved = session('ip_consultations', []);

        return collect(self::seededRequests())
            ->map(fn (array $r) => self::expand(array_replace($r, $saved[$r['id']] ?? [])))
            ->all();
    }

    public static function find(int $id): ?array
    {
        return collect(self::requests())->firstWhere('id', $id);
    }

    /** The dashboard's IP Consultation table: still with the IP pharmacy. */
    public static function outstanding(): array
    {
        return array_values(array_filter(self::requests(), fn (array $r) => in_array($r['status'], [self::REQUESTED, self::UNDER_REVIEW], true)));
    }

    /** Completed IP Consultation: sent to a pharmacy, or cancelled. */
    public static function completed(): array
    {
        return array_values(array_filter(self::requests(), fn (array $r) => ! in_array($r['status'], [self::REQUESTED, self::UNDER_REVIEW], true)));
    }

    /** The patient's IP consultations, newest request first. */
    public static function forPatient(int $patientId): array
    {
        return collect(self::requests())->where('patient.id', $patientId)
            ->sortByDesc(fn (array $r) => Carbon::createFromFormat('d/m/Y', $r['request_date'])->timestamp)
            ->values()->all();
    }

    private static function save(int $id, array $changes): array
    {
        $saved = session('ip_consultations', []);
        $saved[$id] = array_replace($saved[$id] ?? [], $changes);
        session(['ip_consultations' => $saved]);

        return self::find($id);
    }

    /** Start Consultation: the prescriber takes the request on. */
    public static function start(int $id, int $prescriberId): array
    {
        return self::save($id, ['status' => self::UNDER_REVIEW, 'clinician_id' => $prescriberId]);
    }

    /** Edit Form: the prescriber corrects the patient's answers. */
    public static function saveAnswers(int $id, array $answers): array
    {
        $questionnaire = self::find($id)['questionnaire'];
        foreach ($questionnaire as $i => $qa) {
            $questionnaire[$i]['answer'] = $answers[$i] ?? $qa['answer'];
        }

        return self::save($id, ['questionnaire' => $questionnaire]);
    }

    public static function saveNotes(int $id, array $notes): array
    {
        return self::save($id, ['notes' => $notes]);
    }

    public static function categorise(int $id, string $reason, string $remark, bool $notify): array
    {
        return self::save($id, ['parked' => ['reason' => $reason, 'remark' => $remark, 'notify' => $notify]]);
    }

    /** Generate Prescription, then Send to pharmacy. */
    public static function prescribe(int $id, int $prescriberId, int $pharmacyId, array $prescription, array $notes): array
    {
        return self::save($id, [
            'status' => self::AWAITING_DISPENSE, 'clinician_id' => $prescriberId, 'pharmacy_id' => $pharmacyId,
            'prescription' => array_values($prescription), 'notes' => $notes, 'parked' => null,
            'issue_date' => now('Europe/London')->format('d/m/Y H:i'),
        ]);
    }

    /** Decline: Cancel Consultation with a reason. */
    public static function cancel(int $id, int $prescriberId, string $reason, array $notes): array
    {
        return self::save($id, [
            'status' => self::CANCELLED, 'clinician_id' => $prescriberId, 'cancel_reason' => $reason, 'notes' => $notes, 'parked' => null,
            'issue_date' => now('Europe/London')->format('d/m/Y H:i'),
        ]);
    }

    /** The patient, prescriber, dispensing pharmacy and suggested medicines behind a request. */
    private static function expand(array $r): array
    {
        $patient = self::patient($r['patient_index']);
        $medicines = collect(self::medicines());

        return array_replace($r, [
            'patient' => $patient,
            'patient_name' => $patient['first_name'].' '.$patient['last_name'],
            'gender' => Pgd::gender($patient),
            'age' => self::age($patient),
            'number' => Carbon::createFromFormat('d/m/Y', $r['request_date'])->format('dmy').str_pad((string) $r['id'], 4, '0', STR_PAD_LEFT),
            'clinician' => self::prescriber($r['clinician_id'] ?? null),
            'pharmacy' => isset($r['pharmacy_id']) ? Portal::findPharmacy($r['pharmacy_id']) : null,
            'prescription' => $r['prescription'] ?? [],
            'prescription_total' => collect($r['prescription'] ?? [])->sum('price'),
            'notes' => ($r['notes'] ?? []) + ['tags' => [], 'clinical_decision' => '', 'notes' => '', 'vitals' => []],
            'parked' => $r['parked'] ?? null,
            'suggested' => collect($r['medicines'])->map(function (array $m) use ($medicines) {
                $medicine = $medicines->firstWhere('id', $m['id']);

                return $medicine ? ['medicine_name' => $medicine['name'], 'quantity' => $m['quantity'], 'dosage' => $medicine['dose']] : null;
            })->filter()->values()->all(),
        ]);
    }

    /** Dashboard cards of the IP pharmacy login. */
    public static function stats(): array
    {
        $requests = collect(self::requests());

        return [
            'consultations' => $requests->count(),
            'uncontactable' => $requests->where('parked.reason', 'Uncontactable Patient')->count(),
            'outstanding' => count(self::outstanding()),
        ];
    }

    public static function age(array $patient): int
    {
        return Carbon::createFromFormat('d/m/Y', $patient['dob'])->age;
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * The PGD side of the portal, for a group with allow_pgd switched on:
 * PgdClinician / EpgdProduct / GroupownerEpgd / PgdConsultation upstream.
 *
 * Upstream the screening questions come one at a time from the ePGD
 * screening API (App\Traits\PgdApi::nextPgdquestion); here each product
 * carries its script. The Weight Loss (Wegovy) wording is the API's, as
 * shown in the PGD portal walkthrough.
 *
 * Consultations started in the demo are kept in the session so they show up
 * on the patient's Consultation tab, as the saved PgdConsultation does.
 */
class Pgd
{
    /** The PIN each demo clinician set up through the pin-setup link. */
    public const DEMO_PIN = '123456';

    /**
     * epgd_products, with the group's groupowner_epgds row folded in
     * (null when the group has not been assigned the product).
     */
    public static function products(): array
    {
        return [
            ['id' => 1, 'product_code' => 'WEGOVY01', 'product_name' => 'Weight Loss', 'medicine' => 'Wegovy', 'assigned' => ['plan_type' => 'Annual', 'status' => 1, 'expiry_date' => '31/03/2027']],
            ['id' => 2, 'product_code' => 'MOUNJARO01', 'product_name' => 'Weight Loss', 'medicine' => 'Mounjaro', 'assigned' => ['plan_type' => 'Annual', 'status' => 1, 'expiry_date' => '31/03/2027']],
            ['id' => 3, 'product_code' => 'HEPA01', 'product_name' => 'Travel Vaccination', 'medicine' => 'Hepatitis A', 'assigned' => ['plan_type' => 'Monthly', 'status' => 1, 'expiry_date' => '30/11/2026']],
            ['id' => 4, 'product_code' => 'SILD01', 'product_name' => 'Erectile Dysfunction', 'medicine' => 'Sildenafil', 'assigned' => ['plan_type' => 'Monthly', 'status' => 0, 'expiry_date' => '31/08/2026']],
            ['id' => 5, 'product_code' => 'FIN01', 'product_name' => 'Hair Loss', 'medicine' => 'Finasteride', 'assigned' => null],
            ['id' => 6, 'product_code' => 'NOR01', 'product_name' => 'Period Delay', 'medicine' => 'Norethisterone', 'assigned' => null],
            ['id' => 7, 'product_code' => 'MAL01', 'product_name' => 'Malaria Prevention', 'medicine' => 'Atovaquone/Proguanil', 'assigned' => null],
        ];
    }

    public static function product(int $id): ?array
    {
        return collect(self::products())->firstWhere('id', $id);
    }

    /** "Weight Loss (Wegovy)", as fetchClinicianPgd and the tables label it. */
    public static function label(array $product): string
    {
        return $product['product_name'].' ('.$product['medicine'].')';
    }

    /** pgd_clinicians for the group: their PGDs (pgds.pgd) and pharmacies. */
    public static function clinicians(): array
    {
        return [
            [
                'id' => 1, 'name' => 'Dr. Femi Adeyemi', 'email' => 'f.adeyemi@wellcare.example', 'gphc_number' => '2087341', 'dob' => '12/06/1981',
                'insurance_name' => 'PDA Professional Indemnity', 'insurance_expiry_date' => '31/12/2026', 'agreement_certificate' => true,
                'pgds' => [1, 2, 3], 'certificates' => [1, 2, 3], 'pharmacies' => [1, 2], 'status' => 1,
            ],
            [
                'id' => 2, 'name' => 'Rebecca Lawson', 'email' => 'r.lawson@wellcare.example', 'gphc_number' => '2079915', 'dob' => '03/02/1987',
                'insurance_name' => 'Numark Indemnity', 'insurance_expiry_date' => '30/04/2027', 'agreement_certificate' => true,
                'pgds' => [1, 2], 'certificates' => [1], 'pharmacies' => [1], 'status' => 1,
            ],
            [
                'id' => 3, 'name' => 'Marcus Delaney', 'email' => 'm.delaney@wellcare.example', 'gphc_number' => '2091187', 'dob' => '19/09/1990',
                'insurance_name' => 'PDA Professional Indemnity', 'insurance_expiry_date' => '28/02/2027', 'agreement_certificate' => false,
                'pgds' => [3], 'certificates' => [], 'pharmacies' => [2], 'status' => 1,
            ],
            [
                'id' => 4, 'name' => 'Sofia Marin', 'email' => 's.marin@wellcare.example', 'gphc_number' => '2064452', 'dob' => '27/11/1984',
                'insurance_name' => '', 'insurance_expiry_date' => '', 'agreement_certificate' => false,
                'pgds' => [], 'certificates' => [], 'pharmacies' => [1], 'status' => 0,
            ],
        ];
    }

    public static function clinician(int $id): ?array
    {
        return collect(self::clinicians())->firstWhere('id', $id);
    }

    /** $patient->pharmacy->pgdClinicians, keyed "id => Name (GPhC)". */
    public static function pharmacyClinicians(int $pharmacyId): array
    {
        return collect(self::clinicians())
            ->filter(fn (array $c) => $c['status'] === 1 && in_array($pharmacyId, $c['pharmacies'], true))
            ->mapWithKeys(fn (array $c) => [$c['id'] => $c['name'].' ('.$c['gphc_number'].')'])
            ->all();
    }

    /** fetchClinicianPgd: each clinician's PGDs for the condition select. */
    public static function clinicianConditions(): array
    {
        return collect(self::clinicians())->mapWithKeys(fn (array $c) => [
            $c['id'] => collect($c['pgds'])->map(fn (int $id) => ['id' => $id, 'product_name' => self::label(self::product($id))])->all(),
        ])->all();
    }

    /* ------------------------------------------------------------------ */
    /*  Patient helpers */
    /* ------------------------------------------------------------------ */

    private const FEMALE_NAMES = ['Emily', 'Sarah', 'Olivia', 'Priya', 'Aisha', 'Chloe', 'Hannah', 'Megan', 'Alice', 'Amelia', 'Charlotte', 'Deborah', 'Eleanor', 'Fatima', 'Freya', 'Harriet', 'Jasmine', 'Kate', 'Lucy', 'Nadia', 'Rachel', 'Rosie', 'Victoria'];

    public static function gender(array $patient): string
    {
        return $patient['gender'] ?? (in_array($patient['first_name'], self::FEMALE_NAMES, true) ? 'Female' : 'Male');
    }

    public static function age(array $patient): int
    {
        return Carbon::createFromFormat('d/m/Y', $patient['dob'])->age;
    }

    /** first_name last_name, as the screening questions and letters address the patient. */
    public static function apiName(array $patient): string
    {
        return $patient['first_name'].' '.$patient['last_name'];
    }

    /** gp_ods_code: practices near each pharmacy. */
    public static function gpCode(array $patient): string
    {
        return ($patient['pharmacy_id'] === 1 ? 'E87' : 'G85').sprintf('%03d', ($patient['id'] * 37) % 1000);
    }

    /** PatientAdditionalInfo, as the Notes tags start out. */
    public static function patientTags(int $patientId): array
    {
        $clinical = DemoData::staffPatientClinical()[$patientId] ?? [];

        return [
            'allergies' => $clinical['allergies'] ?? [],
            'medicines' => $clinical['medicines'] ?? [],
            'history' => $clinical['history'] ?? [],
            'familyhistory' => $clinical['family'] ?? [],
            'socialhistory' => $clinical['lifestyle'] ?? [],
            'examination' => $clinical['examination'] ?? [],
        ];
    }

    /* ------------------------------------------------------------------ */
    /*  Screening scripts (getproduct + nextquestion) */
    /* ------------------------------------------------------------------ */

    /**
     * getproduct: LongDescription and PatientLeaflet.
     */
    public static function productInfo(int $productId): array
    {
        return match ($productId) {
            1 => [
                'long_description' => "Wegovy® (semaglutide injection) is indicated as an adjunct to a reduced-calorie diet and increased physical activity for weight management, including weight loss and weight maintenance, in adult applicants with an initial Body Mass Index (BMI) of = 30 kg/m2 (obese) or\n=27 kg/m2 to <30 kg/m2 (overweight) in the presence of at least one weight-related comorbidity.\nSemaglutide is a GLP-1 analogue with 94% sequence homology to human GLP-1.\nSemaglutide acts as a GLP-1 receptor agonist that selectively binds to and activates the GLP-1 receptor, the target for native GLP-1.\nGLP-1 is a physiological regulator of appetite and calorie intake, and the GLP-1 receptor is present in several areas of the brain involved in appetite regulation.\nWegovy is self-injected once weekly",
                'leaflet' => 'https://www.medicines.org.uk/emc/search?q=Wegovy',
            ],
            2 => [
                'long_description' => "Mounjaro® (tirzepatide injection) is indicated as an adjunct to a reduced-calorie diet and increased physical activity for weight management, including weight loss and weight maintenance, in adult applicants with an initial Body Mass Index (BMI) of = 30 kg/m2 (obese) or\n=27 kg/m2 to <30 kg/m2 (overweight) in the presence of at least one weight-related comorbidity.\nTirzepatide is a long-acting dual GIP and GLP-1 receptor agonist.\nIt selectively binds to and activates both the GIP and GLP-1 receptors, the targets for the native incretin hormones.\nBy acting on both receptors tirzepatide reduces appetite and food intake, and slows gastric emptying.\nMounjaro is self-injected once weekly using a single-dose pre-filled pen",
                'leaflet' => 'https://www.medicines.org.uk/emc/search?q=Mounjaro',
            ],
            default => [
                'long_description' => "Hepatitis A vaccine (inactivated, adsorbed) is indicated for active immunisation against infection caused by the hepatitis A virus in adults and adolescents travelling to, or living in, areas where hepatitis A is endemic.\nHepatitis A is spread through contaminated food and water and through close contact with an infected person.\nA single dose provides protection from around 2 weeks after vaccination; a booster dose 6 to 12 months later provides long-term protection of at least 25 years.\nThe vaccine is given as a 1ml intramuscular injection into the deltoid region of the upper arm",
                'leaflet' => 'https://www.medicines.org.uk/emc/search?q=Hepatitis%20A%20vaccine',
            ],
        };
    }

    /**
     * The questions nextquestion hands back, in order. type 1 = Yes/No,
     * 2 = select (expectedOptions), 3 = whole number (min/max). 'fail' is
     * the answer that ends screening with result 2 (not passed) or 3
     * (failed, pharmacist must review). :bmi is worked out from the height
     * and weight answers as the API does.
     */
    public static function questions(int $productId, array $patient): array
    {
        $name = self::apiName($patient);
        $age = self::age($patient);
        $identity = ['question' => "Please confirm that you are {$name} and that you are {$age} years old.", 'type' => 1, 'fail' => ['No', 2]];
        $previous = collect(self::seededConsultations())->contains(fn (array $c) => $c['patient_id'] === $patient['id'] && $c['pgd_id'] === $productId && $c['status'] === 'Passed');

        $weightLoss = function (string $medicine, array $doses) use ($identity, $previous, $name) {
            return [
                $identity,
                $previous
                    ? ['question' => "You have previously been screened for {$medicine}. Are you taking this currently?", 'type' => 1]
                    : ['question' => "Have you taken {$medicine} or any other weight loss injection in the last 6 months?", 'type' => 1],
                ['question' => "Has it been less than 2 weeks since you last injected yourself with {$medicine}?", 'type' => 1],
                ['question' => "Which dose of {$medicine} are you applying for? If you are applying for a higher dose than {$doses[0]} and have obtained prior doses elsewhere you will need to provide proof of previous prescription to your pharmacist.", 'type' => 2, 'options' => $doses, 'key' => 'dose'],
                ['question' => 'Please enter your height in centimeters eg 167 or 183.', 'type' => 3, 'min' => 100, 'max' => 250, 'key' => 'height'],
                ['question' => 'Please enter your weight in kilograms today as advised by your pharmacist eg 90 or 101.', 'type' => 3, 'min' => 30, 'max' => 300, 'key' => 'weight'],
                ['question' => 'please confirm your BMI is :bmi based on our calculations.', 'type' => 1, 'fail' => ['No', 2]],
                ['question' => "Have you had any significant side effects while taking {$medicine}?", 'type' => 1, 'fail' => ['Yes', 3]],
                ['question' => "Has there been any change to your health or circumstances since we last screened you for {$medicine}?", 'type' => 1, 'fail' => ['Yes', 2]],
                ['question' => "I {$name} confirm that the above answers are true and complete to the best of my knowledge. I accept that any false, incomplete or misleading answers may be harmful to my health and could result in serious complications. I confirm the {$medicine} (".($medicine === 'Wegovy' ? 'Semaglutide' : 'Tirzepatide').') pre-filled pen(s), and if required a sharps box for disposal of used needles and will only be used as prescribed and only for my own use. In the event of significant side effects I will stop the medication and seek medical help.', 'type' => 1, 'fail' => ['No', 2]],
            ];
        };

        return match ($productId) {
            1 => $weightLoss('Wegovy', ['0.25mg', '0.5mg', '1.0mg', '1.7mg', '2.4mg', '7.2mg']),
            2 => $weightLoss('Mounjaro', ['2.5mg', '5mg', '7.5mg', '10mg', '12.5mg', '15mg']),
            default => array_values(array_filter([
                $identity,
                ['question' => 'Which region are you travelling to?', 'type' => 2, 'options' => ['Africa', 'Asia', 'Central or South America', 'Eastern Europe', 'Middle East', 'Other']],
                ['question' => 'Have you had a Hepatitis A vaccine before?', 'type' => 1],
                ['question' => 'Do you currently have a fever or feel unwell?', 'type' => 1, 'fail' => ['Yes', 2]],
                ['question' => 'Have you ever had a severe allergic reaction (anaphylaxis) to a vaccine or to any of its ingredients, including neomycin?', 'type' => 1, 'fail' => ['Yes', 3]],
                self::gender($patient) === 'Female' ? ['question' => 'Are you pregnant or breastfeeding?', 'type' => 1, 'fail' => ['Yes', 3]] : null,
                ['question' => "I {$name} confirm that the above answers are true and complete to the best of my knowledge. I accept that any false, incomplete or misleading answers may be harmful to my health and could result in serious complications.", 'type' => 1, 'fail' => ['No', 2]],
            ])),
        };
    }

    /**
     * PatientAdvice for each result. :dose is the dose answer.
     */
    public static function advice(int $productId, array $patient, int $result, string $date): string
    {
        $name = self::apiName($patient);
        $product = self::product($productId);
        $medicine = $product['medicine'];

        if ($result === 2) {
            return "We are sorry but based on your answers we are unable to supply {$medicine} at this time.\nThis is to make sure that any treatment you receive is safe and appropriate for you. Please speak to your pharmacist or GP, who will be able to advise you on other options.\nYou can screen again if your circumstances change.";
        }

        if ($result === 3) {
            return "Based on your answers you are not able to continue with this screening.\nYour pharmacist will need to review your answers before you can screen for {$medicine} again. If you are experiencing significant side effects or feel unwell, stop the medication and seek medical help.";
        }

        $intro = "**Supply of {$medicine}\nMedical Report for {$name} DOB {$patient['dob']}, prepared on {$date}**\nThis report is specifically prepared for you based on your medical history, and any previous use of this product. You are strongly advised to read these notes carefully, and print a copy for future reference if required. We also strongly recommend you print off the GP letter provided and hand it in, or send it, to your GP, in line with good medical practice.\n<strong>Authorisation</strong>\nWe are pleased to inform you that this application has been successful. Your pharmacist will now review your application.\n<strong>Instructions</strong>\n";

        return $intro.match ($productId) {
            1 => "You will be supplied with :dose Wegovy pen(s) which contains four doses.\n<strong>Administration</strong>\nWegovy should be administered once a week by subcutaneous injection only into the abdomen, thigh or upper arm. The injection site should be rotated with each dose.",
            2 => "You will be supplied with :dose Mounjaro pen(s) which contains four doses.\n<strong>Administration</strong>\nMounjaro should be administered once a week, on the same day each week, by subcutaneous injection into the abdomen, thigh or upper arm. The injection site should be rotated with each dose.",
            default => "You will be administered one 1ml dose of Hepatitis A vaccine by your pharmacist.\n<strong>Administration</strong>\nThe vaccine is given by intramuscular injection into the deltoid region of the upper arm. A booster dose 6 to 12 months after this one will give you long-term protection.",
        };
    }

    /** gp_letter, with :dose filled in from the answers. */
    public static function gpLetter(int $productId, array $patient, array $clinician, array $pharmacy, string $date): string
    {
        $name = self::apiName($patient);
        $supply = match ($productId) {
            1 => 'the supply of Wegovy for clinical obesity (defined as an initial Body Mass Index (BMI) of greater than, or equal to 30.0 kg/m2 or a BMI =27 kg/m2 to <30kg/m2 with at least one weight-related comorbidity)',
            2 => 'the supply of Mounjaro for clinical obesity (defined as an initial Body Mass Index (BMI) of greater than, or equal to 30.0 kg/m2 or a BMI =27 kg/m2 to <30kg/m2 with at least one weight-related comorbidity)',
            default => 'the administration of Hepatitis A vaccine for travel',
        };
        [$street, $town] = array_pad(array_map('trim', explode(',', $pharmacy['address'], 2)), 2, '');

        return "<b>Date; {$date}</b>\n\nDear Doctor,\nYour patient\n<b>{$name} Date of Birth- {$patient['dob']},</b>\n\nAddress;\n{$patient['address_line_1']},\nEngland,\nNA,\n{$patient['postcode']};\nhas successfully completed a comprehensive screening programme, for {$supply} by an authorised community pharmacist, who has received appropriate training to provide this service.\nThis PGD is audited by MPS, an Independent Medical Agency (IMA), authorised to provide PGDs to the independent health sector.\nShould {$patient['first_name']} develop any significant side effects, I would be grateful if you could notify me so I can accurately audit the outcome of this PGD scheme.\nPlease contact me if you have any concerns or queries.\nkind regards,\n\n<b>{$clinician['name']} .\nGPhC number {$clinician['gphc_number']}.\n{$pharmacy['name']}\n{$street}\n{$town}.</b>";
    }

    /* ------------------------------------------------------------------ */
    /*  Consultations */
    /* ------------------------------------------------------------------ */

    /**
     * Earlier PGD consultations already on file.
     */
    public static function seededConsultations(): array
    {
        return [
            [
                'id' => 101, 'patient_id' => 6, 'pharmacy_id' => 1, 'clinician_id' => 1, 'pgd_id' => 1,
                'created_at' => '14/08/2026 10:05', 'status' => 'Passed', 'last_application' => '14/08/2026',
                'answers' => ['Yes', 'No', 'No', '0.25mg', '163', '84', 'Yes', 'No', 'No', 'Yes'],
                'vitals' => ['Blood Pressure' => '118/76', 'Weight' => '84', 'Height' => '163', 'BMI (kg)' => '31.6'],
                'clinician_decision' => 'Suitable for supply under the PGD. Starting dose 0.25mg weekly for 4 weeks.',
                'safty_netting_advice' => 'Advised to seek medical help for severe abdominal pain, persistent vomiting or signs of dehydration.',
                'note' => 'Patient counselled on pen technique and dietary advice. Review in 4 weeks before dose escalation.',
                'prescription' => [['medicine_name' => 'Wegovy 0.25mg/0.5ml solution for injection pre-filled pen', 'dosage' => 'Inject 0.25mg once weekly', 'quantity' => 1, 'prescriptionBatchNumber' => 'WG2208A', 'prescriptionExpiryDate' => '31/05/2027']],
                'vaccine' => null,
            ],
            [
                'id' => 102, 'patient_id' => 1, 'pharmacy_id' => 1, 'clinician_id' => 1, 'pgd_id' => 3,
                'created_at' => '02/07/2026 11:40', 'status' => 'Passed', 'last_application' => '02/07/2026',
                'answers' => ['Yes', 'Asia', 'No', 'No', 'No', 'No', 'Yes'],
                'vitals' => ['Tympanic Temperature' => '36.6'],
                'clinician_decision' => 'No contraindications. Hepatitis A vaccine administered.',
                'safty_netting_advice' => 'Mild soreness at the injection site is common; seek help if a high fever or rash develops.',
                'note' => 'Booster due January 2027.',
                'prescription' => null,
                'vaccine' => ['name' => 'Havrix Monodose (Hepatitis A)', 'batch_number' => 'AHAVB547', 'dose' => '1ml', 'expiry_date' => '30/09/2027', 'vaccineRouteOfAdministration' => 'IM', 'vaccineRouteSite' => 'Left arm', 'vaccineAdviceGiven' => 'Booster in 6-12 months', 'vaccineAdverseEvents' => 'None'],
            ],
            [
                'id' => 103, 'patient_id' => 1, 'pharmacy_id' => 1, 'clinician_id' => 2, 'pgd_id' => 2,
                'created_at' => '21/09/2026 15:12', 'status' => 'Failed', 'last_application' => null,
                'answers' => ['Yes', 'No', 'No', '2.5mg', '165', '68', 'No'],
                'vitals' => [],
                'clinician_decision' => 'BMI below the PGD threshold - not suitable for supply.',
                'safty_netting_advice' => '', 'note' => '',
                'prescription' => null, 'vaccine' => null,
            ],
        ];
    }

    /**
     * Seeded consultations plus the ones finished in this session, newest
     * first, each expanded into everything the tab and its slide-overs show.
     */
    public static function consultations(): array
    {
        $patients = collect(DemoData::staffPatients())->keyBy('id');
        $requests = session('pgd_requests', []);

        return collect(self::seededConsultations())
            ->map(fn (array $c) => self::expand($c, $patients[$c['patient_id']]))
            ->merge(session('pgd_consultations', []))
            ->map(function (array $c) use ($requests) {
                if (isset($requests[$c['id']])) {
                    $c['prescription'] = $requests[$c['id']]['prescription'] ?: $c['prescription'];
                    $c['vaccine'] = $requests[$c['id']]['vaccine'] ?: $c['vaccine'];
                }

                return $c;
            })
            ->sortByDesc(fn (array $c) => Carbon::createFromFormat('d/m/Y H:i', $c['created_at'])->timestamp)
            ->values()
            ->all();
    }

    public static function forPatient(int $patientId): array
    {
        return collect(self::consultations())->where('patient_id', $patientId)->values()->all();
    }

    public static function find(int $id): ?array
    {
        return collect(self::consultations())->firstWhere('id', $id);
    }

    /**
     * Fill in the patient/pharmacy snapshot, questionnaire, advice and GP
     * letter the way saveVitals stores them.
     */
    public static function expand(array $c, array $patient): array
    {
        $product = self::product($c['pgd_id']);
        $clinician = self::clinician($c['clinician_id']);
        $pharmacy = Portal::findPharmacy($c['pharmacy_id']);
        $created = Carbon::createFromFormat('d/m/Y H:i', $c['created_at']);
        $result = $c['result'] ?? ($c['status'] === 'Passed' ? 1 : 2);

        $questions = self::questions($c['pgd_id'], $patient);
        $answers = $c['answers'];
        $bmi = self::bmi($questions, $answers);
        $dose = self::answerFor($questions, $answers, 'dose') ?? '';

        $questionnaire = collect($answers)->map(fn ($answer, $i) => [
            'question' => str_replace(':bmi', (string) $bmi, $questions[$i]['question'] ?? ''),
            'answer' => $answer,
        ])->filter(fn (array $qa) => $qa['question'] !== '')->values()->all();

        $date = $created->format('d.m.Y');

        return $c + [
            'order_no' => $created->format('dmyHi'),
            'consultation_date' => $created->format('d/m/Y'),
            'consultation_type' => 'PGD',
            'product' => $product,
            'clinician' => $clinician,
            'pharmacy' => $pharmacy,
            'patient_info' => [
                'first_name' => $patient['first_name'], 'last_name' => $patient['last_name'],
                'dob' => $patient['dob'], 'gender' => self::gender($patient), 'patient_age' => self::age($patient),
                'address' => $patient['address_line_1'].' '.$patient['postcode'], 'contact_number' => $patient['contact_number'],
            ],
            'questionnaire' => $questionnaire,
            'patient_advice' => str_replace(':dose', $dose, self::advice($c['pgd_id'], $patient, $result, $date)),
            'gp_letter' => $c['status'] === 'Passed' ? self::gpLetter($c['pgd_id'], $patient, $clinician, $pharmacy, $date) : '',
            'tags' => $c['tags'] ?? self::patientTags($patient['id']),
            'payment_status' => 'N/A',
        ];
    }

    /** BMI from the height/weight answers, rounded as the API reports it. */
    public static function bmi(array $questions, array $answers): ?int
    {
        $height = (float) self::answerFor($questions, $answers, 'height');
        $weight = (float) self::answerFor($questions, $answers, 'weight');

        return $height > 0 && $weight > 0 ? (int) round($weight / (($height / 100) ** 2)) : null;
    }

    private static function answerFor(array $questions, array $answers, string $key): ?string
    {
        foreach ($questions as $i => $q) {
            if (($q['key'] ?? null) === $key) {
                return $answers[$i] ?? null;
            }
        }

        return null;
    }

    /**
     * saveVitals: store a finished screening for this session.
     */
    public static function store(array $patient, int $clinicianId, int $pgdId, array $answers, int $result, array $extra): array
    {
        $stored = session('pgd_consultations', []);
        $id = 200 + count($stored) + 1;

        $record = self::expand([
            'id' => $id, 'patient_id' => $patient['id'], 'pharmacy_id' => $patient['pharmacy_id'], 'clinician_id' => $clinicianId, 'pgd_id' => $pgdId,
            'created_at' => now('Europe/London')->format('d/m/Y H:i'),
            'status' => $result === 1 ? 'Passed' : 'Failed', 'result' => $result,
            'last_application' => $result === 1 ? now('Europe/London')->format('d/m/Y') : null,
            'answers' => array_values($answers),
            'prescription' => null, 'vaccine' => null,
        ] + $extra, $patient);

        $stored[] = $record;
        session(['pgd_consultations' => $stored]);

        return $record;
    }

    /**
     * savePrescription: the IpConsultationRequest (vaccine + prescription)
     * raised from a passed PGD consultation.
     */
    public static function storeRequest(int $id, ?array $vaccine, array $prescription): void
    {
        $requests = session('pgd_requests', []);
        $requests[$id] = ['vaccine' => $vaccine, 'prescription' => $prescription];
        session(['pgd_requests' => $requests]);
    }

    /**
     * Escape a stored advice / GP letter text but keep its <b>/<strong>
     * headings (the text itself has "<30kg/m2", so strip_tags won't do).
     */
    public static function allowBold(string $text): string
    {
        return str_replace(['&lt;b&gt;', '&lt;/b&gt;', '&lt;strong&gt;', '&lt;/strong&gt;'], ['<b>', '</b>', '<strong>', '</strong>'], e($text));
    }

    /** Medicines the prescription popup's search looks through. */
    public static function medicines(): array
    {
        return [
            'Wegovy 0.25mg/0.5ml solution for injection pre-filled pen', 'Wegovy 0.5mg/0.5ml solution for injection pre-filled pen',
            'Wegovy 1mg/0.5ml solution for injection pre-filled pen', 'Wegovy 1.7mg/0.75ml solution for injection pre-filled pen',
            'Wegovy 2.4mg/0.75ml solution for injection pre-filled pen', 'Mounjaro 2.5mg/0.6ml solution for injection KwikPen',
            'Mounjaro 5mg/0.6ml solution for injection KwikPen', 'Mounjaro 7.5mg/0.6ml solution for injection KwikPen',
            'Mounjaro 10mg/0.6ml solution for injection KwikPen', 'Havrix Monodose vaccine suspension for injection 1ml pre-filled syringe',
            'Avaxim vaccine suspension for injection 0.5ml pre-filled syringe', 'Sharps bin 1 litre', 'Pen needles 4mm x 32G',
        ];
    }
}

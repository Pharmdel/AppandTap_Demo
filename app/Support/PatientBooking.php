<?php

namespace App\Support;

/**
 * Data behind the public booking page (Patient tab): the services patients
 * can book, the group pharmacies offering them, and the demo customer
 * account. The service list is the live booking page's.
 */
class PatientBooking
{
    /** Every OTP the demo "sends". */
    public const DEMO_OTP = '123456';

    public const APPOINTMENT_TYPES = ['In Person', 'Video Call', 'Telephone'];

    /** Days the pharmacies are shut, besides Sundays (holidayDates upstream). */
    public const HOLIDAYS = ['2026-12-25', '2026-12-26', '2027-01-01'];

    public static function services(): array
    {
        $names = [
            'Acute otitis Media', 'Brain hemorrhage vaccination', 'Chickenpox Vaccination', 'Cholera (Oral)',
            'Diptheria, Tetanus & Polio (DTP)', 'Hepatitis A & B Combined (paediatric)', 'Hepatitis B (paediatric)', 'HPV Vaccination Service',
            'Impetigo', 'Insect Bite', 'Japanese Encephalitis Vaccination', 'Minor Ailment Service',
            'Palliative Care Formulary', 'Rabies Vaccination', 'Safe Disposal of Unwanted Medicines', 'Shingles',
            'Shingles (Live)', 'Sinusitis', 'Skin Tag Removal Service', 'Sore throat',
            'Urinary Tract Infection', 'Weight Loss & Management',
        ];

        return array_map(fn (string $name, int $i) => ['id' => $i + 1, 'name' => $name], $names, array_keys($names));
    }

    /**
     * The service form a patient fills in after logging in, registering or
     * continuing as a guest (serviceFormPopup upstream). Every question is
     * mandatory. Types: text, checkbox (pick any), radio (pick one), date, time.
     *
     * @return array{title: string, questions: array<int, array{question: string, type: string, options?: array<int, string>}>}
     */
    public static function serviceForm(int $serviceId): array
    {
        $service = collect(self::services())->firstWhere('id', $serviceId);

        return match ($service['name'] ?? null) {
            'HPV Vaccination Service' => self::hpvForm(),
            'Weight Loss & Management' => self::weightLossForm(),
            default => self::generalForm($service['name'] ?? 'Service'),
        };
    }

    /** @return array<int, array> Every service's form, keyed by service id, for the page. */
    public static function serviceForms(): array
    {
        return collect(self::services())->mapWithKeys(fn (array $s) => [$s['id'] => self::serviceForm($s['id'])])->all();
    }

    private static function hpvForm(): array
    {
        return ['title' => 'HPV Vaccination Form', 'questions' => [
            ['question' => 'Have you had any HPV vaccine doses before?', 'type' => 'radio', 'options' => ['No', 'Yes - 1 dose', 'Yes - 2 doses', 'Not sure']],
            ['question' => 'Which age group is the vaccine for?', 'type' => 'radio', 'options' => ['12 - 14', '15 - 24', '25 - 45', 'Over 45']],
            ['question' => 'Do any of the following apply to you?', 'type' => 'checkbox', 'options' => ['Allergy to yeast', 'Reaction to a previous vaccine', 'Bleeding disorder', 'Currently unwell or feverish', 'Pregnant or trying to conceive', 'Weakened immune system', 'None']],
            ['question' => 'Please list all current medications and supplements you are taking.', 'type' => 'text'],
            ['question' => 'Have you had a live vaccine in the last 4 weeks?', 'type' => 'radio', 'options' => ['Yes', 'No', 'Unsure']],
            ['question' => 'Why are you seeking the HPV vaccine?', 'type' => 'checkbox', 'options' => ['Personal protection', 'GP or nurse recommendation', 'Partner advice', 'Catch-up dose', 'Other']],
            ['question' => 'Is there anything else the pharmacist should know?', 'type' => 'text'],
            ['question' => 'Date of birth?', 'type' => 'date'],
            ['question' => 'Preferred time for us to contact you?', 'type' => 'time'],
        ]];
    }

    /** The live booking page's "Weight Loss AI generation" form, word for word. */
    private static function weightLossForm(): array
    {
        return ['title' => 'Weight Loss AI generation', 'questions' => [
            ['question' => 'What is your current weight in kilograms?', 'type' => 'text'],
            ['question' => 'What is your height in centimeters?', 'type' => 'text'],
            ['question' => 'What is your target weight goal?', 'type' => 'text'],
            ['question' => 'How long have you been at your current weight?', 'type' => 'text'],
            ['question' => 'Which weight loss methods have you tried in the past?', 'type' => 'checkbox', 'options' => ['Low Carb / Keto', 'Intermittent Fasting', 'Calorie Counting', 'Weight Loss Medication', 'Commercial Programs (e.g., Weight Watchers)', 'Increased Exercise', 'Bariatric Surgery', 'dental surgery', 'heart surgery', 'eye surgery', 'leg surgery', 'no surgery']],
            ['question' => 'Please describe your typical daily eating habits.', 'type' => 'text'],
            ['question' => 'How many days per week do you engage in physical activity?', 'type' => 'radio', 'options' => ['0 days', '1-2 days', '3-4 days', '5 or more days']],
            ['question' => 'Do you have any of the following medical conditions?', 'type' => 'checkbox', 'options' => ['Type 2 Diabetes', 'High Blood Pressure', 'Hypothyroidism', 'PCOS', 'Sleep Apnea', 'Heart Disease', 'None']],
            ['question' => 'Please list all current medications and supplements you are taking.', 'type' => 'text'],
            ['question' => 'Do you have a family history of obesity or metabolic disorders?', 'type' => 'radio', 'options' => ['Yes', 'No', 'Unsure']],
            ['question' => 'On average, how many hours of sleep do you get per night?', 'type' => 'radio', 'options' => ['Less than 5 hours', '5-6 hours', '7-8 hours', 'More than 8 hours']],
            ['question' => 'How would you rate your daily stress levels?', 'type' => 'radio', 'options' => ['Low', 'Moderate', 'High', 'Extremely High']],
            ['question' => 'Do you currently smoke or use nicotine products?', 'type' => 'radio', 'options' => ['Yes', 'No', 'Quit recently']],
            ['question' => 'How often do you consume alcohol?', 'type' => 'radio', 'options' => ['Never', 'Occasionally', 'Weekly', 'Daily']],
            ['question' => 'What is your primary motivation for seeking weight loss assistance at this time?', 'type' => 'text'],
            ['question' => 'Date of birth?', 'type' => 'date'],
            ['question' => 'Current time?', 'type' => 'time'],
        ]];
    }

    private static function generalForm(string $service): array
    {
        return ['title' => $service, 'questions' => [
            ['question' => 'Do you have any allergies, if yes please provide full details', 'type' => 'text'],
            ['question' => 'Please list all current medications and supplements you are taking.', 'type' => 'text'],
            ['question' => 'Are you pregnant or breastfeeding?', 'type' => 'radio', 'options' => ['Yes', 'No', 'Not applicable']],
            ['question' => 'Is there anything else the pharmacist should know?', 'type' => 'text'],
        ]];
    }

    /** The group's active pharmacies that take bookings (not the IP pharmacy). */
    public static function pharmacies(): array
    {
        return array_map(fn (array $p) => ['id' => $p['id'], 'name' => $p['name'], 'address' => $p['address'], 'phone' => $p['phone']], Ip::dispensingPharmacies());
    }

    /**
     * A customer account the demo can log in as: any of the pharmacies'
     * patients, by email.
     */
    public static function account(string $email): ?array
    {
        $patient = collect(DemoData::staffPatients())->firstWhere('email', strtolower(trim($email)));

        return $patient === null ? null : [
            'name' => $patient['first_name'].' '.$patient['last_name'],
            'dob' => $patient['dob'],
            'email' => $patient['email'],
            'phone' => $patient['contact_number'],
        ];
    }

    /** The account the login popup suggests (the app's signed-in patient). */
    public static function demoAccount(): array
    {
        return self::account(DemoData::patient()['email']);
    }
}

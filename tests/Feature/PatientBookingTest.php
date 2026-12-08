<?php

namespace Tests\Feature;

use App\Support\PatientBooking;
use Tests\TestCase;

class PatientBookingTest extends TestCase
{
    private function booking(array $overrides = []): array
    {
        return array_replace([
            'service_id' => 8,
            'pharmacy_id' => 1,
            'date' => now('Europe/London')->addDays(3)->format('Y-m-d'),
            'time' => '10:30 AM',
            'appointment_type' => 'In Person',
            'patient_type' => 'login',
            'booking_for' => 'self',
            'name' => 'Patient Two',
            'dob' => '22/08/1988',
            'email' => 'patient.two.ch@example.com',
            'phone' => '07123 456789',
            'confirm' => true,
            'answers' => $this->hpvAnswers(),
        ], $overrides);
    }

    /** One answer per question of the HPV form. */
    private function hpvAnswers(): array
    {
        return collect(PatientBooking::serviceForm(8)['questions'])->map(fn (array $q) => match ($q['type']) {
            'checkbox' => [$q['options'][0]],
            'radio' => $q['options'][0],
            'date' => '1990-01-01',
            'time' => '10:00',
            default => 'None',
        })->all();
    }

    public function test_patient_tab_opens_the_website_in_the_same_tab(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['data-mode="web"', 'data-mode="app"', 'Patient'], false)
            ->assertSee('<a class="mode-btn" href="'.route('website').'">Patient</a>', false);
    }

    public function test_website_is_one_page_with_book_appointment_buttons(): void
    {
        $this->get('/website')
            ->assertOk()
            ->assertSee('Champion Pharmacy')
            ->assertSeeInOrder(['Your', 'Healthcare', 'Partner.', 'Care Beyond Prescriptions', 'Convenience Delivered', 'Fully Prepared for Healthy', 'Find Your Nearest Branch', 'Book an appointment online'])
            ->assertSee('href="'.route('patient-booking.show').'"', false)
            // A service's own button pre-selects it on the booking page.
            ->assertSee('href="'.route('patient-booking.show', ['service' => 8]).'"', false)
            ->assertSee('Champion Pharmacy - High Street')
            ->assertDontSee('Champion IP Pharmacy');
    }

    public function test_booking_page_preselects_a_service_from_the_website(): void
    {
        $this->get('/patient?service=8')->assertOk()->assertSee('const preselected = 8;', false);
        $this->get('/patient?service=999')->assertOk()->assertSee('const preselected = null;', false);
        $this->get('/patient')->assertOk()->assertSee('Back to website');
    }

    public function test_booking_page_follows_the_live_wizard(): void
    {
        $this->get('/patient')
            ->assertOk()
            ->assertSee('Book an Appointment')
            ->assertSeeInOrder(['Select Service', 'Choose Pharmacy', 'Select date and Time', 'Enter your details'])
            ->assertSee('HPV Vaccination Service')
            ->assertSee('Champion Pharmacy - High Street')
            ->assertDontSee('Champion IP Pharmacy')
            ->assertSeeInOrder(['Customer Login', 'Verify &amp; Login', 'Register', 'Continue as Guest'], false)
            ->assertSeeInOrder(['Booking For', 'Yourself', 'Someone Else'])
            ->assertSee('Appointment Booked')
            ->assertSee('*This form and all questions are mandatory to book this service')
            ->assertSee('HPV Vaccination Form')
            ->assertSee('Weight Loss AI generation');
    }

    public function test_each_service_has_a_mandatory_form(): void
    {
        $hpv = PatientBooking::serviceForm(8);
        $this->assertSame('HPV Vaccination Form', $hpv['title']);
        $this->assertSame(['radio', 'radio', 'checkbox', 'text', 'radio', 'checkbox', 'text', 'date', 'time'], array_column($hpv['questions'], 'type'));

        // Weight Loss & Management carries the live page's form word for word.
        $weightLoss = PatientBooking::serviceForm(22);
        $this->assertCount(17, $weightLoss['questions']);
        $this->assertSame('What is your current weight in kilograms?', $weightLoss['questions'][0]['question']);

        $this->assertNotEmpty(PatientBooking::serviceForm(20)['questions']);
    }

    public function test_booking_needs_every_form_answer(): void
    {
        $answers = $this->hpvAnswers();
        $answers[3] = '';

        $this->postJson('/patient/book', $this->booking(['answers' => $answers]))
            ->assertUnprocessable()->assertJsonValidationErrors('answers.3');

        $this->postJson('/patient/book', $this->booking(['answers' => array_slice($this->hpvAnswers(), 0, 4)]))
            ->assertStatus(422);
    }

    public function test_login_otp_needs_an_existing_account(): void
    {
        $this->postJson('/patient/send-otp', ['email' => 'patient.two.ch@example.com', 'mode' => 'login'])
            ->assertOk()->assertJson(['sent' => true]);

        $this->postJson('/patient/send-otp', ['email' => 'nobody@example.com', 'mode' => 'login'])
            ->assertJson(['sent' => false]);

        $this->postJson('/patient/verify-otp', ['email' => 'patient.two.ch@example.com', 'otp' => '000000', 'mode' => 'login'])
            ->assertJson(['verified' => false, 'message' => 'Invalid OTP. Please try again.']);

        $this->postJson('/patient/verify-otp', ['email' => 'patient.two.ch@example.com', 'otp' => PatientBooking::DEMO_OTP, 'mode' => 'login', 'patient' => null])
            ->assertOk()
            ->assertJson(['verified' => true, 'patient' => ['name' => 'Patient Two', 'email' => 'patient.two.ch@example.com']]);
    }

    public function test_register_needs_a_new_email_and_the_details(): void
    {
        $this->postJson('/patient/send-otp', ['email' => 'patient.two.ch@example.com', 'mode' => 'register'])
            ->assertJson(['sent' => false]);

        $this->postJson('/patient/send-otp', ['email' => 'new.patient@example.com', 'mode' => 'register'])
            ->assertJson(['sent' => true]);

        $this->postJson('/patient/verify-otp', ['email' => 'new.patient@example.com', 'otp' => PatientBooking::DEMO_OTP, 'mode' => 'register', 'patient' => [
            'first_name' => 'New', 'last_name' => 'Patient', 'dob' => '01/02/1990', 'phone' => '07000 000000',
        ]])->assertOk()->assertJson(['verified' => true, 'patient' => ['name' => 'New Patient', 'dob' => '01/02/1990']]);
    }

    public function test_booking_is_confirmed_with_a_reference(): void
    {
        $response = $this->postJson('/patient/book', $this->booking())->assertOk();

        $this->assertMatchesRegularExpression('/^APT-\d{6}-\d{4}$/', $response->json('booking.reference'));
        $response->assertJsonPath('booking.service', 'HPV Vaccination Service')
            ->assertJsonPath('booking.pharmacy.name', 'Champion Pharmacy - High Street')
            ->assertJsonPath('booking.time', '10:30 AM')
            ->assertJsonPath('booking.service_form.0.question', 'Have you had any HPV vaccine doses before?');
        $this->assertCount(1, session('patient_bookings'));
    }

    public function test_booking_needs_a_future_date_and_the_confirmation(): void
    {
        $this->postJson('/patient/book', $this->booking([
            'date' => now('Europe/London')->subDay()->format('Y-m-d'),
            'confirm' => false,
            'pharmacy_id' => 4,
        ]))->assertUnprocessable()->assertJsonValidationErrors(['date', 'confirm', 'pharmacy_id']);
    }

    public function test_website_and_booking_pages_show_the_preview_bar(): void
    {
        foreach (['/website', '/patient'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('class="preview-bar"', false)
                ->assertSee('<a class="mode-btn is-active" href="'.route('website').'" aria-current="page">Patient</a>', false)
                ->assertSee('<a class="mode-btn" href="'.route('preview', ['mode' => 'web']).'">Web</a>', false)
                ->assertSee('<a class="mode-btn" href="'.route('preview', ['mode' => 'website']).'">Website</a>', false)
                ->assertSee('Pharmdel Login');
        }
    }

    public function test_booking_forms_are_prefilled_with_demo_data(): void
    {
        $this->get('/patient')
            ->assertOk()
            ->assertSee('value="'.PatientBooking::demoAccount()['email'].'"', false)
            ->assertSee("const demoOtp = '123456';", false)
            ->assertSee('value="jane.test@example.com"', false)
            ->assertSee('<input name="terms" type="checkbox" checked', false)
            ->assertSee('<input id="detailConfirm" type="checkbox" checked', false);
    }
}

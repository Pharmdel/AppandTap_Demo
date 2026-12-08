<?php

namespace Tests\Feature;

use App\Support\Ip;
use App\Support\Portal;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class IpPharmacyTest extends TestCase
{
    private function asIpPharmacy(): static
    {
        return $this->withSession(['portal' => Portal::PHARMACY, 'pharmacy_id' => Ip::PHARMACY_ID]);
    }

    private function gate(int $id, string $mode, string $pin = Ip::DEMO_PIN): TestResponse
    {
        return $this->asIpPharmacy()->postJson('/pharmacy/validate-ip-service', ['gphcNumber' => '0005', 'pinNumber' => $pin, 'consultationId' => $id, 'mode' => $mode]);
    }

    private function notes(): array
    {
        return [
            'tags' => ['allergies' => ['Penicillin'], 'medicines' => []],
            'clinical_decision' => 'Suitable to start treatment.',
            'notes' => 'Diet and activity advice given.',
            'vitals' => ['Heart Rate' => '72', 'Blood Pressure' => '120/80', 'BMI' => ''],
        ];
    }

    public function test_the_ip_pharmacy_is_in_the_header_dropdown(): void
    {
        $this->withSession(['portal' => Portal::GROUP_OWNER])->get('/pharmacy/dashboard')
            ->assertOk()
            ->assertSee('Champion IP Pharmacy (P-0032)')
            ->assertSee('IP Prescriber')
            ->assertSee(route('pharmacy-portal.switch', ['pharmacy', Ip::PHARMACY_ID]), false);
    }

    public function test_ip_pharmacy_has_its_own_menu(): void
    {
        $this->asIpPharmacy()->get('/pharmacy/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Dashboard', 'Patients', 'Calendar', 'Medicine', 'Categorise Options'])
            ->assertDontSee(route('pharmacy-portal.repeat-orders'), false);

        $this->withSession(['portal' => Portal::PHARMACY, 'pharmacy_id' => 1])->get('/pharmacy/dashboard')
            ->assertDontSee(route('pharmacy-portal.ip-medicine'), false);
        $this->withSession(['portal' => Portal::PHARMACY, 'pharmacy_id' => 1])->get('/pharmacy/ip-medicine')
            ->assertRedirect(route('pharmacy-portal.dashboard'));
    }

    public function test_dashboard_shows_view_for_new_requests_and_continue_under_review(): void
    {
        $this->asIpPharmacy()->get('/pharmacy/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Consultation', 'Uncontactable Patients', 'Outstanding Consultations', 'No. of Patients', 'Active Patients'])
            ->assertSeeInOrder(['Patient/DOB', 'Request Date', 'Appointment Date', 'Issue Date', 'Service', 'Status', 'Payment Status', 'Pharmacy', 'Clinician', 'Action'])
            ->assertSee('data-popup-open="ip-request-101"', false)
            ->assertSee("openIpGate(102, 'continue')", false)
            ->assertSee('Dr. Hannah Okoro (0005)')
            ->assertSee('Awaiting GP response')
            ->assertSee('data-popup-open="ip-summary-104"', false)
            // The request popup: patient detail, answers and Start Consultation.
            ->assertSeeInOrder(['Patient Detail', 'Patient Name:', 'Date of Birth:', 'Patient Email:', 'Mobile Number:', 'Questionnaire'])
            ->assertSee("openIpGate(101, 'start')", false)
            ->assertSee('Continue to Consultation');
    }

    public function test_patients_page_lists_the_ip_pharmacys_own_patients(): void
    {
        $this->asIpPharmacy()->get('/pharmacy/patients')->assertOk()->assertSee('Patients (28)');
    }

    public function test_start_needs_gphc_and_pin_and_puts_the_request_under_review(): void
    {
        $this->gate(101, 'start', '000000')->assertJson(['validate' => false, 'message' => 'Invalid GPhC or PIN.']);
        $this->assertSame(Ip::REQUESTED, Ip::find(101)['status']);

        $this->gate(101, 'start')->assertOk()->assertJson(['validate' => true, 'clinicianId' => 1]);
        $this->assertSame(Ip::UNDER_REVIEW, Ip::find(101)['status']);
        $this->assertSame('Dr. Hannah Okoro', Ip::find(101)['clinician']['name']);

        // From now on it is continued, not started again.
        $this->gate(101, 'start')->assertJson(['validate' => false]);
        $this->gate(101, 'continue')->assertJson(['validate' => true]);
    }

    public function test_consultation_page_matches_the_live_layout(): void
    {
        $this->asIpPharmacy()->get('/pharmacy/ip-service-consultation?ip_consultation_service=102&clinician=1')
            ->assertOk()
            ->assertSee('Weight Loss &amp; Management', false)
            ->assertSeeInOrder(['Service', 'Clinician', 'Dr. Hannah Okoro', '0005', 'Patient Details', 'Appointment Detail'])
            ->assertSee('Edit Form')
            ->assertSeeInOrder(['Date', 'Condition / Service', 'Status', 'Pharmacy', 'Actions'])
            ->assertSeeInOrder(['Decline', 'Select an action', 'Prescription', 'Categorise', 'Summary', 'Add Action'])
            ->assertSeeInOrder(['Allergies', 'Current Medicines', 'Relevant Medical history', 'Family history', 'Lifestyle', 'Examination', 'Clinical Assessment', 'Clinical Decision', 'Notes'])
            ->assertSee('Blood oxygen saturation (%)')
            ->assertSeeInOrder(['Prescription', 'Summary', 'Medicines added', 'Select Pharmacy', 'Send to pharmacy', 'Medicine Name', 'Please enter price.'])
            ->assertSee('Send to pharmacy')
            ->assertSee('Add Parked Reason')
            ->assertSee('Cancel Consultation')
            ->assertSee('Mounjaro \\/ Wegovy', false);
    }

    public function test_consultation_page_needs_a_request_under_review(): void
    {
        $this->asIpPharmacy()->get('/pharmacy/ip-service-consultation?ip_consultation_service=101&clinician=1')
            ->assertRedirect(route('pharmacy-portal.dashboard'));
        $this->asIpPharmacy()->get('/pharmacy/ip-service-consultation?ip_consultation_service=102&clinician=99')
            ->assertRedirect(route('pharmacy-portal.dashboard'));
    }

    public function test_edit_form_updates_the_answers(): void
    {
        $answers = array_column(Ip::find(102)['questionnaire'], 'answer');
        $answers[1] = '94';

        $this->asIpPharmacy()->postJson('/pharmacy/ip-service-consultation/102/answers', ['answers' => $answers])
            ->assertOk()
            ->assertJsonPath('questionnaire.1.answer', '94');
    }

    public function test_categorise_parks_the_consultation_and_keeps_it_open(): void
    {
        $this->asIpPharmacy()->postJson('/pharmacy/ip-service-consultation/102/categorise', ['reason' => 'Uncontactable Patient', 'remark' => 'No answer twice.', 'notify' => true])
            ->assertOk();

        $consultation = Ip::find(102);
        $this->assertSame(Ip::UNDER_REVIEW, $consultation['status']);
        $this->assertSame('Uncontactable Patient', $consultation['parked']['reason']);
        $this->assertSame(1, Ip::stats()['uncontactable']);
    }

    public function test_prescription_is_sent_to_the_chosen_pharmacy(): void
    {
        $this->asIpPharmacy()->postJson('/pharmacy/ip-service-consultation/102/prescription', [
            'clinician' => 1,
            'pharmacy_id' => 2,
            'medicines' => [['medicine_name' => 'Mounjaro / Wegovy', 'quantity' => 4, 'price' => '120', 'dosage' => 'Inject ONE dose, once weekly.', 'note' => '']],
            'notes' => $this->notes(),
        ])->assertOk()->assertJson(['redirect' => route('pharmacy-portal.dashboard')]);

        $consultation = Ip::find(102);
        $this->assertSame(Ip::AWAITING_DISPENSE, $consultation['status']);
        $this->assertSame('Champion Pharmacy - Riverside', $consultation['pharmacy']['name']);
        $this->assertSame(['Penicillin'], $consultation['notes']['tags']['allergies']);
        $this->assertSame(['Heart Rate' => '72', 'Blood Pressure' => '120/80'], $consultation['notes']['vitals']);
        $this->assertNull($consultation['parked']);

        $this->get('/pharmacy/dashboard')
            ->assertSee('Prescription sent')
            ->assertSee('Sent to Champion Pharmacy - Riverside to dispense.')
            ->assertSee('data-popup-open="ip-summary-102"', false);
    }

    public function test_prescription_needs_a_dispensing_pharmacy_and_full_medicines(): void
    {
        $this->asIpPharmacy()->postJson('/pharmacy/ip-service-consultation/102/prescription', [
            'clinician' => 1,
            'pharmacy_id' => Ip::PHARMACY_ID,
            'medicines' => [['medicine_name' => 'Mounjaro / Wegovy', 'quantity' => 0, 'dosage' => '']],
        ])->assertUnprocessable()->assertJsonValidationErrors(['pharmacy_id', 'medicines.0.quantity', 'medicines.0.price', 'medicines.0.dosage']);

        $this->assertSame(Ip::UNDER_REVIEW, Ip::find(102)['status']);
    }

    public function test_decline_cancels_with_a_reason(): void
    {
        $this->asIpPharmacy()->postJson('/pharmacy/ip-service-consultation/102/cancel', ['clinician' => 1, 'reason' => ''])
            ->assertUnprocessable();

        $this->asIpPharmacy()->postJson('/pharmacy/ip-service-consultation/102/cancel', ['clinician' => 1, 'reason' => 'History of pancreatitis confirmed by GP.'])
            ->assertOk();

        $consultation = Ip::find(102);
        $this->assertSame(Ip::CANCELLED, $consultation['status']);
        $this->assertSame('History of pancreatitis confirmed by GP.', $consultation['cancel_reason']);

        $this->get('/pharmacy/dashboard')->assertSee('Consultation cancelled');
    }

    public function test_summary_shows_the_completed_consultation(): void
    {
        $this->asIpPharmacy()->get('/pharmacy/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Consultation Summary', 'Patient Details', 'Appointment Detail', 'Consultation Details', 'Number', 'Clinician GPhC Number', 'Questionnaire', 'Prescription'])
            ->assertSee('Malarone 250/100mg Tablets');
    }

    public function test_medicine_page_lists_and_saves_the_medicine_list(): void
    {
        $this->asIpPharmacy()->get('/pharmacy/ip-medicine')
            ->assertOk()
            ->assertSee('Malarone 250/100mg Tablets')
            ->assertSee('28</span> listed', false);

        $this->asIpPharmacy()->post('/pharmacy/ip-medicine', ['medicines' => [
            ['name' => 'Doxycycline 100mg Capsules', 'quantity' => '30', 'dose' => 'Take ONE capsule daily.'],
        ]])->assertRedirect(route('pharmacy-portal.ip-medicine'));

        $this->assertSame([['id' => 1, 'name' => 'Doxycycline 100mg Capsules', 'quantity' => '30', 'dose' => 'Take ONE capsule daily.']], Ip::medicines());
    }
}

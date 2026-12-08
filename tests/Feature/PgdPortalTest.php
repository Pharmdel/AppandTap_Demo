<?php

namespace Tests\Feature;

use App\Support\DemoData;
use App\Support\Pgd;
use App\Support\Portal;
use Tests\TestCase;

class PgdPortalTest extends TestCase
{
    private function asPharmacy(): static
    {
        return $this->withSession(['portal' => Portal::PHARMACY, 'pharmacy_id' => 1]);
    }

    private function consultationUrl(int $patient = 6, int $clinician = 1, int $pgd = 1): string
    {
        return "/pharmacy/pgd-consultation?patient_id={$patient}&clinician={$clinician}&pgd_id={$pgd}";
    }

    private function wegovyAnswers(array $overrides = []): array
    {
        $patient = collect(DemoData::staffPatients())->firstWhere('id', 6);
        $questions = Pgd::questions(1, $patient);
        $values = array_replace(['Yes', 'Yes', 'Yes', '0.25mg', '163', '84', 'Yes', 'No', 'No', 'Yes'], $overrides);

        return collect($questions)->map(fn (array $q, int $i) => ['question' => str_replace(':bmi', '32', $q['question']), 'answer' => $values[$i]])->all();
    }

    public function test_group_owner_sidebar_has_the_pgd_menu(): void
    {
        $this->withSession(['portal' => Portal::GROUP_OWNER])->get('/pharmacy/dashboard')
            ->assertOk()
            ->assertSeeInOrder(['Services', 'Clinician', 'PGDs', 'Notifications'])
            ->assertSee(route('pharmacy-portal.pgd-clinician'), false)
            ->assertSee(route('pharmacy-portal.groupowner-pgd'), false);

        $this->asPharmacy()->get('/pharmacy/dashboard')
            ->assertDontSee(route('pharmacy-portal.groupowner-pgd'), false);
    }

    public function test_clinician_page_lists_pgd_clinicians_with_their_tools(): void
    {
        $this->withSession(['portal' => Portal::GROUP_OWNER])->get('/pharmacy/pgd-clinician')
            ->assertOk()
            ->assertSee('Add Clinician')
            ->assertSeeInOrder(['No', 'Name', 'Email', 'GPhC Number', 'Training', 'Agreement', 'Reset Pin', 'Status', 'Actions'])
            ->assertSee('Dr. Femi Adeyemi')
            ->assertSee('2087341')
            ->assertSee('Sofia Marin')
            ->assertSee('Inactive')
            ->assertSee('Training Certificate')
            ->assertSee('Consultation History')
            ->assertSee('Prescriber Agreement Certificate');
    }

    public function test_pgds_page_lists_assigned_products_first(): void
    {
        $this->withSession(['portal' => Portal::GROUP_OWNER])->get('/pharmacy/groupowner-pgd')
            ->assertOk()
            ->assertSeeInOrder(['PGD Name', 'Plan Type', 'Status', 'Expiry Date'])
            ->assertSeeInOrder(['Weight Loss (Wegovy)', 'Annual', 'Active', '31/03/2027'])
            ->assertSeeInOrder(['Erectile Dysfunction (Sildenafil)', 'Hair Loss (Finasteride)']);
    }

    public function test_pharmacy_can_start_a_pgd_consultation_from_the_consultation_tab(): void
    {
        $this->asPharmacy()->get('/pharmacy/patients/6?type=consultation')
            ->assertOk()
            ->assertSee('Start new consultation')
            ->assertSee('New Consultation')
            ->assertSee('Select Clinician')
            ->assertSee('Enter Pin')
            ->assertSee('Weight Loss (Wegovy) <span class="text-[var(--theme-color)]">(PGD)</span>', false)
            ->assertSee('pgd-summary-101', false)
            ->assertSee('pgd-gp-letter-101', false)
            ->assertSee('pgd-advice-101', false);
    }

    public function test_group_owner_can_start_a_pgd_consultation_inside_pharmacy_show(): void
    {
        $this->withSession(['portal' => Portal::GROUP_OWNER])->get('/pharmacy/patients/6?type=consultation&pharmacy=1')
            ->assertOk()
            ->assertSee('Weight Loss (Wegovy)')
            ->assertSee('Start new consultation')
            ->assertSee('New Consultation');

        $this->withSession(['portal' => Portal::GROUP_OWNER])->get($this->consultationUrl())
            ->assertOk()
            ->assertSee('Start Clinical Assessment')
            // Cancel returns to the patient inside pharmacy.show.
            ->assertSee('pharmacy\\/patients\\/6?pharmacy=1', false);

        // Riverside's patient, with Riverside's clinician (Marcus Delaney holds Hepatitis A).
        $this->withSession(['portal' => Portal::GROUP_OWNER])->get($this->consultationUrl(patient: 2, clinician: 3, pgd: 3))
            ->assertOk();

        $summaryUrl = $this->withSession(['portal' => Portal::GROUP_OWNER])->postJson('/pharmacy/pgd-consultation', [
            'patient_id' => 6, 'clinician' => 1, 'pgd_id' => 1, 'result' => 1, 'answers' => $this->wegovyAnswers(),
        ])->assertOk()->json('summary_url');

        $this->assertStringContainsString('pharmacy=1', $summaryUrl);
        $this->get($summaryUrl)->assertOk();
    }

    public function test_pgd_consultation_page_renders_the_screening(): void
    {
        $this->asPharmacy()->get($this->consultationUrl())
            ->assertOk()
            ->assertSee('PGD Consultation')
            ->assertSee('Weight Loss (Wegovy)')
            ->assertSee('Dr. Femi Adeyemi')
            ->assertSee('Start Clinical Assessment')
            ->assertSee("Please select the patient's biological sex", false)
            ->assertSee('Patient Information Leaflet')
            ->assertSeeInOrder(['Allergies', 'Current Medicines', 'Relevant Medical history', 'Family history', 'Lifestyle', 'Examination', 'Clinical Assessment', 'Clinical Decision'])
            ->assertSee('Respiratory rate (Resp/min)')
            ->assertSee('Please confirm that you are Patient Five and that you are', false)
            ->assertSee('End Consultation');
    }

    public function test_pgd_consultation_needs_a_valid_patient_clinician_and_pgd(): void
    {
        $this->asPharmacy()->get('/pharmacy/pgd-consultation')->assertRedirect(route('pharmacy-portal.patients'));
        // Marcus Delaney isn't trained for Wegovy.
        $this->asPharmacy()->get($this->consultationUrl(clinician: 3))->assertRedirect(route('pharmacy-portal.patients'));
        // Patient 2 belongs to the Riverside pharmacy.
        $this->asPharmacy()->get($this->consultationUrl(patient: 2))->assertRedirect(route('pharmacy-portal.patients'));
        // Rebecca Lawson only works at High Street.
        $this->withSession(['portal' => Portal::GROUP_OWNER])->get($this->consultationUrl(patient: 2, clinician: 2))
            ->assertRedirect(route('pharmacy-portal.patients'));
    }

    public function test_finished_consultation_is_saved_and_shown_with_its_summary(): void
    {
        $response = $this->asPharmacy()->postJson('/pharmacy/pgd-consultation', [
            'patient_id' => 6, 'clinician' => 1, 'pgd_id' => 1, 'result' => 1,
            'answers' => $this->wegovyAnswers(),
            'vitals' => ['Weight' => '84', 'Height' => '163'],
            'clinician_decision' => 'Suitable for supply.',
        ])->assertOk()->assertJsonStructure(['id', 'summary_url']);

        $id = $response->json('id');
        $this->assertStringContainsString("last_consultation_id={$id}", $response->json('summary_url'));

        $this->get('/pharmacy/patients/6?type=consultation&last_consultation_id='.$id)
            ->assertOk()
            ->assertSee("pgd-summary-{$id}", false)
            ->assertSee("openPopup('pgd-summary-{$id}')", false)
            ->assertSee('Suitable for supply.')
            ->assertSee('please confirm your BMI is 32 based on our calculations.')
            ->assertSee('Supply Medication');

        $this->postJson("/pharmacy/pgd-consultation/{$id}/request", [
            'vaccine' => null,
            'prescription' => [['medicine_name' => 'Wegovy 0.25mg/0.5ml solution for injection pre-filled pen', 'dosage' => 'Inject 0.25mg once weekly', 'quantity' => 1]],
        ])->assertOk();

        $this->get('/pharmacy/patients/6?type=consultation')
            ->assertSee('Wegovy 0.25mg/0.5ml solution for injection pre-filled pen')
            ->assertSee('Inject 0.25mg once weekly');
    }

    public function test_failed_screening_is_saved_without_a_gp_letter(): void
    {
        $id = $this->asPharmacy()->postJson('/pharmacy/pgd-consultation', [
            'patient_id' => 6, 'clinician' => 1, 'pgd_id' => 1, 'result' => 3,
            'answers' => array_slice($this->wegovyAnswers(['7' => 'Yes']), 0, 8),
        ])->assertOk()->json('id');

        $this->get('/pharmacy/patients/6?type=consultation')
            ->assertSee("pgd-advice-{$id}", false)
            ->assertDontSee("pgd-gp-letter-{$id}", false)
            ->assertSee('You have failed the screening process');

        $this->postJson("/pharmacy/pgd-consultation/{$id}/request", ['prescription' => []])->assertNotFound();
    }

    public function test_gp_letter_keeps_the_bmi_wording_intact(): void
    {
        $this->asPharmacy()->get('/pharmacy/patients/6?type=consultation')
            ->assertSee('or a BMI =27 kg/m2 to &lt;30kg/m2 with at least one weight-related comorbidity', false)
            ->assertSee('<b>Date; 14.08.2026</b>', false);
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\DemoData;
use App\Support\Pgd;
use App\Support\Portal;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PharmacyPortalController extends Controller
{
    /**
     * Pages that only exist as tabs of the Group Owner's pharmacy.show page
     * (admin/pharmacy/index.blade.php), mapped to the tab they highlight.
     */
    private const TAB_ONLY_PAGES = [
        'patients' => 'patients',
        'new-patients' => 'new-patients',
        'patient-detail' => 'patients',
        'appointments' => 'appointments',
        'orders' => 'orders',
        'new-orders' => 'new-orders',
    ];

    /**
     * Pages a Group Owner also reaches outside pharmacy.show (sidebar or the
     * header's person menu); they sit inside the tab frame only when opened
     * from a tab, which adds ?tab=1.
     */
    private const SHARED_PAGES = [
        'broadcast' => 'broadcast',
        'broadcast-create' => 'broadcast',
        'info' => 'info',
        'services' => 'info',
        'settings' => 'info',
    ];

    /**
     * The header dropdown's choice. Upstream this signs in as the chosen
     * pharmacy or Group Owner; here it just stores the context and lands on
     * that login's dashboard, as DashboardController does for both roles.
     */
    public function switchPortal(string $portal, ?int $pharmacy = null): RedirectResponse
    {
        if ($portal === Portal::PHARMACY) {
            abort_if($pharmacy === null || Portal::findPharmacy($pharmacy) === null, 404);

            session(['pharmacy_id' => $pharmacy]);
        }

        session(['portal' => $portal]);

        return redirect()->route('pharmacy-portal.dashboard');
    }

    public function dashboard(): View
    {
        return $this->page('dashboard', 'dashboard', 'Dashboard');
    }

    public function patients(): View
    {
        return $this->page('patients', 'patients', 'Patient List');
    }

    public function newPatients(): View
    {
        return $this->page('new-patients', 'patients', 'Patient List');
    }

    /**
     * PatientList@createPatient upstream: the Pharmacy list's "+" popup. Same
     * rules and messages, then on to the new patient's Consultation tab.
     */
    public function patientStore(Request $request): JsonResponse
    {
        abort_if(Portal::isGroupOwner(), 403);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'dob' => ['required', 'date_format:d/m/Y', 'before_or_equal:today', 'after_or_equal:1900-01-01'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'email' => ['bail', 'required', 'email', function (string $attribute, string $value, Closure $fail): void {
                // Upstream only refuses an email another IP patient already has.
                $taken = collect(DemoData::staffPatients())->where('user_type', 'IP')
                    ->contains(fn (array $p) => strcasecmp($p['email'], $value) === 0);

                if ($taken) {
                    $fail('This email is already in use.');
                }
            }],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
        ], [
            'first_name.required' => 'Please enter first name.',
            'email.required' => 'Please enter email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter phone number.',
            'address.required' => 'Please enter address.',
            'dob.required' => 'Please select the date of birth.',
            'dob.date_format' => 'The date of birth must be in the DD/MM/YYYY format.',
            'dob.before_or_equal' => 'The date of birth cannot be a future date.',
            'dob.after_or_equal' => 'The date of birth must be on or after January 1, 1900.',
        ]);

        $patient = DemoData::storeStaffPatient(Portal::pharmacy()['id'], $data);

        return response()->json([
            'url' => route('pharmacy-portal.patient-detail', ['id' => $patient['id'], 'type' => 'consultation', 'page' => 1]),
        ]);
    }

    /**
     * patient.show (Pharmacy) / pharmacy.show > patientDetail (Group Owner).
     * ?type= picks the tab; the patient lists always link with one, so a bare
     * URL lands where they would: Consultation from a Pharmacy's list (the
     * group runs the IP clinic); from a Group Owner's, Prescription for an
     * approved NHS patient, otherwise Patient Info.
     */
    public function patientDetail(int $id): View|RedirectResponse
    {
        $patient = collect(DemoData::staffPatients())->firstWhere('id', $id);

        abort_if($patient === null, 404);

        // A Pharmacy only ever sees its own patients; a Group Owner only the
        // ones in the pharmacy frame it's viewing (?pharmacy=).
        $isGroupOwner = Portal::isGroupOwner();
        $framePharmacy = Portal::findPharmacy(request()->integer('pharmacy')) ?? DemoData::staffPharmacies()[0];
        $pharmacyId = $isGroupOwner ? $framePharmacy['id'] : Portal::pharmacy()['id'];

        abort_if($patient['pharmacy_id'] !== $pharmacyId, 404);

        if (! request()->filled('type')) {
            $type = match (true) {
                ! Portal::isGroupOwner() => 'consultation',
                $patient['status'] === 'active' && $patient['user_type'] === 'NHS' => 'prescription',
                default => 'patientinfo',
            };

            return redirect()->route('pharmacy-portal.patient-detail', ['id' => $id, 'type' => $type] + request()->query());
        }

        return $this->page('patient-detail', 'patients', 'Patient List', ['patient' => $patient]);
    }

    public function appointments(): View
    {
        return $this->page('appointments', 'appointments', 'Appointment List');
    }

    public function orders(): View
    {
        return $this->page('orders', 'orders', 'Patient Orders');
    }

    public function newOrders(): View
    {
        return $this->page('new-orders', 'orders', 'Patient Orders');
    }

    public function repeatOrders(): View
    {
        return $this->page('repeat-orders', 'repeat-orders', 'Repeat Order');
    }

    public function repeatOrderMedicine(int $id): View
    {
        $repeatPatient = collect(DemoData::staffRepeatOrderPatients())->firstWhere('id', $id);

        abort_if($repeatPatient === null, 404);

        return $this->page('repeat-order-medicine', 'repeat-orders', 'Repeat Order Medicine', ['repeatPatient' => $repeatPatient]);
    }

    public function broadcast(): View
    {
        return $this->page('broadcast', 'broadcast', 'Broadcast List');
    }

    public function broadcastCreate(): View
    {
        return $this->page('broadcast-create', 'broadcast', 'Broadcast Create');
    }

    public function info(): View
    {
        return $this->page('info', 'info', 'Personal Information');
    }

    public function services(): View
    {
        return $this->page('services', 'services', 'Service List');
    }

    public function settings(): View
    {
        return $this->page('settings', 'settings', 'System Setting');
    }

    public function notifications(): View
    {
        return $this->page('notifications', 'notifications', 'Notification');
    }

    public function pharmacyFirstQueries(): View
    {
        return $this->page('pharmacy-first-queries', 'pharmacy-first-queries', 'Pharmacy First Query');
    }

    public function pharmacyFirstQuery(int $id): View
    {
        $query = collect(DemoData::staffPharmacyFirstQueries())->firstWhere('id', $id);

        abort_if($query === null || empty($query['answers']), 404);

        return $this->page('pharmacy-first-query', 'pharmacy-first-queries', 'Pharmacy First Query', ['query' => $query]);
    }

    public function categoriseOptions(): View
    {
        return $this->page('categorise-options', 'categorise-options', 'Categorise Options');
    }

    public function dispensedConsultations(): View
    {
        return $this->page('dispensed-consultations', 'dispensed-consultations', 'Dispensed Consultations');
    }

    public function pgdClinicians(): View
    {
        return $this->page('pgd-clinician', 'pgd-clinician', 'Clinician');
    }

    public function groupOwnerPgds(): View
    {
        return $this->page('groupowner-pgd', 'groupowner-pgd', 'PGDs');
    }

    /**
     * PgdConsultationController@index: opened from the patient's "Start new
     * consultation" once the clinician's PIN checks out. Upstream a missing
     * patient, clinician or PGD sends you back with an error. A Pharmacy runs
     * it for its own patients; the demo's Group Owner for any of its
     * pharmacies' patients. The clinician has to work at that pharmacy and
     * hold the PGD.
     */
    public function pgdConsultation(Request $request): View|RedirectResponse
    {
        $patient = collect(DemoData::staffPatients())->firstWhere('id', $request->integer('patient_id'));
        $clinician = Pgd::clinician($request->integer('clinician'));
        $product = Pgd::product($request->integer('pgd_id'));

        if ($patient === null || $clinician === null || $product === null
            || (! Portal::isGroupOwner() && $patient['pharmacy_id'] !== Portal::pharmacy()['id'])
            || ! array_key_exists($clinician['id'], Pgd::pharmacyClinicians($patient['pharmacy_id']))
            || ! in_array($product['id'], $clinician['pgds'], true)) {
            return redirect()->route('pharmacy-portal.patients');
        }

        return $this->page('pgd-consultation', 'pgd-consultation', 'PGD Consultation', [
            'patient' => $patient,
            'clinician' => $clinician,
            'product' => $product,
            'patientUrl' => $this->consultationTabUrl($patient),
        ]);
    }

    /**
     * The patient's Consultation tab: patient.show for a Pharmacy, or inside
     * pharmacy.show (?pharmacy=) for a Group Owner.
     */
    private function consultationTabUrl(array $patient, array $extra = []): string
    {
        return route('pharmacy-portal.patient-detail', array_filter([
            'id' => $patient['id'],
            'pharmacy' => Portal::isGroupOwner() ? $patient['pharmacy_id'] : null,
            'type' => 'consultation',
        ]) + $extra);
    }

    /**
     * saveVitals: record the finished screening (kept in the session).
     */
    public function pgdConsultationStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer'],
            'clinician' => ['required', 'integer'],
            'pgd_id' => ['required', 'integer'],
            'result' => ['required', 'integer', 'in:1,2,3'],
            'answers' => ['required', 'array'],
            'answers.*.question' => ['required', 'string', 'max:2000'],
            'answers.*.answer' => ['required', 'string', 'max:200'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['nullable', 'array'],
            'tags.*.*' => ['string', 'max:200'],
            'vitals' => ['nullable', 'array'],
            'vitals.*' => ['nullable', 'string', 'max:50'],
            'clinician_decision' => ['nullable', 'string', 'max:5000'],
            'safty_netting_advice' => ['nullable', 'string', 'max:5000'],
            'note' => ['nullable', 'string', 'max:5000'],
        ]);

        $patient = collect(DemoData::staffPatients())->firstWhere('id', $data['patient_id']);
        abort_if($patient === null || Pgd::clinician($data['clinician']) === null || Pgd::product($data['pgd_id']) === null, 404);

        $record = Pgd::store($patient, $data['clinician'], $data['pgd_id'], array_column($data['answers'], 'answer'), (int) $data['result'], [
            'questionnaire' => array_map(fn (array $qa) => ['question' => $qa['question'], 'answer' => $qa['answer']], $data['answers']),
            'tags' => array_merge(Pgd::patientTags($patient['id']), $data['tags'] ?? []),
            'vitals' => array_filter($data['vitals'] ?? []),
            'clinician_decision' => $data['clinician_decision'] ?? '',
            'safty_netting_advice' => $data['safty_netting_advice'] ?? '',
            'note' => $data['note'] ?? '',
        ]);

        return response()->json([
            'id' => $record['id'],
            'summary_url' => $this->consultationTabUrl($patient, ['last_consultation_id' => $record['id'], 'page' => 1]),
        ]);
    }

    /**
     * savePrescription: the vaccine and/or medicines supplied under a passed PGD.
     */
    public function pgdConsultationRequest(Request $request, int $id): JsonResponse
    {
        $consultation = Pgd::find($id);
        abort_if($consultation === null || $consultation['status'] !== 'Passed', 404);

        $data = $request->validate([
            'vaccine' => ['nullable', 'array'],
            'vaccine.*' => ['nullable', 'string', 'max:200'],
            'prescription' => ['nullable', 'array'],
            'prescription.*.medicine_name' => ['required', 'string', 'max:200'],
            'prescription.*.dosage' => ['required', 'string', 'max:200'],
            'prescription.*.quantity' => ['required', 'integer', 'min:1'],
            'prescription.*.prescriptionBatchNumber' => ['nullable', 'string', 'max:100'],
            'prescription.*.prescriptionExpiryDate' => ['nullable', 'string', 'max:20'],
        ]);

        $vaccine = array_filter($data['vaccine'] ?? []) ?: null;
        Pgd::storeRequest($id, $vaccine, $data['prescription'] ?? []);

        $patient = collect(DemoData::staffPatients())->firstWhere('id', $consultation['patient_id']);

        return response()->json([
            'summary_url' => $this->consultationTabUrl($patient, ['last_consultation_id' => $id, 'page' => 1]),
        ]);
    }

    private function page(string $view, string $activeTab, string $title, array $data = []): View
    {
        $portal = Portal::current();
        $isGroupOwner = $portal === Portal::GROUP_OWNER;

        $frameTab = self::TAB_ONLY_PAGES[$view] ?? (request()->boolean('tab') ? (self::SHARED_PAGES[$view] ?? null) : null);
        $showFrame = $isGroupOwner && $frameTab !== null;

        $currentPharmacy = Portal::pharmacy();
        // The pharmacy open in the Group Owner's pharmacy.show frame (?pharmacy=).
        $framePharmacy = Portal::findPharmacy(request()->integer('pharmacy')) ?? DemoData::staffPharmacies()[0];

        return view("pharmacy.pages.{$view}", [
            // $demo is shared at boot, before the session starts, so re-read
            // the patients to include the ones created in this session.
            'demo' => array_replace(view()->shared('demo'), ['staff_patients' => DemoData::staffPatients()]),
            'portal' => $portal,
            'isGroupOwner' => $isGroupOwner,
            'currentPharmacy' => $currentPharmacy,
            // Each page's meta_title upstream; everything inside pharmacy.show is "Pharmacy List".
            'title' => $showFrame ? 'Pharmacy List' : $title,
            'showFrame' => $showFrame,
            'frameTab' => $frameTab,
            'framePharmacy' => $framePharmacy,
            // Which pharmacy's patients/orders/etc. this page shows: the
            // frame's when framed, otherwise the current login's. Unused by
            // an unframed Group Owner page (dashboard, broadcast, ...),
            // which is organisation-wide.
            'pharmacyId' => $showFrame ? $framePharmacy['id'] : $currentPharmacy['id'],
            'activeTab' => $showFrame ? 'pharmacies' : $activeTab,
        ] + $data);
    }
}

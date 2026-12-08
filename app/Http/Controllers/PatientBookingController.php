<?php

namespace App\Http\Controllers;

use App\Support\PatientBooking;
use App\Support\Website;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * The pharmacy's public "Book an Appointment" page (front.service.book-front-service
 * upstream): service, then the customer logs in, registers or continues as a
 * guest, fills in the service's form, then picks pharmacy, date and time, and
 * confirms their details. Nothing leaves the
 * demo: OTPs are always PatientBooking::DEMO_OTP and bookings live in the session.
 */
class PatientBookingController extends Controller
{
    /**
     * The website's home page: the Home page from Manage Website, in the home
     * template. Its Book Appointment buttons open the booking page (a
     * service's own button pre-selects it).
     */
    public function website(): View
    {
        return view('patient.website', $this->siteData(Website::home()));
    }

    /**
     * Any other published page, rendered from its blocks.
     */
    public function websitePage(string $slug): View
    {
        $page = Website::findBySlug($slug);
        abort_if($page === null || $page['type'] === 'home', 404);

        return view('patient.site.page', $this->siteData($page));
    }

    /** What every public page needs, besides the page itself. */
    public static function siteData(array $page, bool $preview = false): array
    {
        return [
            'page' => $page,
            'preview' => $preview,
            'pharmacies' => PatientBooking::pharmacies(),
            'serviceIds' => collect(PatientBooking::services())->pluck('id', 'name'),
        ];
    }

    public function show(Request $request): View
    {
        return view('patient.booking', [
            'services' => PatientBooking::services(),
            'serviceForms' => PatientBooking::serviceForms(),
            'pharmacies' => PatientBooking::pharmacies(),
            'appointmentTypes' => PatientBooking::APPOINTMENT_TYPES,
            'holidays' => PatientBooking::HOLIDAYS,
            'demoAccount' => PatientBooking::demoAccount(),
            // Arriving from a service's Book button on the website.
            'preselectedService' => collect(PatientBooking::services())->firstWhere('id', $request->integer('service'))['id'] ?? null,
        ]);
    }

    /**
     * sendLoginOtp / otp_register: a login needs an existing account, a
     * registration a new email.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:200'],
            'mode' => ['required', 'in:login,register'],
        ]);

        $account = PatientBooking::account($data['email']);

        if ($data['mode'] === 'login' && $account === null) {
            return response()->json(['sent' => false, 'message' => 'No account found with this email. Please register or continue as guest.']);
        }

        if ($data['mode'] === 'register' && $account !== null) {
            return response()->json(['sent' => false, 'message' => 'An account already exists with this email. Please login.']);
        }

        return response()->json(['sent' => true, 'message' => 'OTP sent! Check your email.']);
    }

    /**
     * verifyLoginOtp: signs the customer in (an existing account, or the one
     * just registered) and hands back the details step 4 fills in.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:200'],
            'otp' => ['required', 'digits:6'],
            'mode' => ['required', 'in:login,register'],
            'patient' => ['required_if:mode,register', 'nullable', 'array'],
            'patient.first_name' => ['required_if:mode,register', 'nullable', 'string', 'max:100'],
            'patient.last_name' => ['required_if:mode,register', 'nullable', 'string', 'max:100'],
            'patient.dob' => ['required_if:mode,register', 'nullable', 'date_format:d/m/Y'],
            'patient.phone' => ['required_if:mode,register', 'nullable', 'string', 'max:30'],
        ]);

        if ($data['otp'] !== PatientBooking::DEMO_OTP) {
            return response()->json(['verified' => false, 'message' => 'Invalid OTP. Please try again.']);
        }

        $patient = $data['mode'] === 'login'
            ? PatientBooking::account($data['email'])
            : [
                'name' => trim($data['patient']['first_name'].' '.$data['patient']['last_name']),
                'dob' => $data['patient']['dob'],
                'email' => $data['email'],
                'phone' => $data['patient']['phone'],
            ];

        abort_if($patient === null, 404);

        return response()->json(['verified' => true, 'message' => 'Login successful.', 'patient' => $patient]);
    }

    /**
     * book-appointment: the finished booking, confirmed in a popup.
     */
    public function book(Request $request): JsonResponse
    {
        $services = collect(PatientBooking::services());
        $pharmacies = collect(PatientBooking::pharmacies());

        $data = $request->validate([
            'service_id' => ['required', 'integer', 'in:'.$services->pluck('id')->implode(',')],
            'pharmacy_id' => ['required', 'integer', 'in:'.$pharmacies->pluck('id')->implode(',')],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:h:i A'],
            'appointment_type' => ['required', 'in:'.implode(',', PatientBooking::APPOINTMENT_TYPES)],
            'patient_type' => ['required', 'in:login,register,guest'],
            'booking_for' => ['required', 'in:self,other'],
            'name' => ['required', 'string', 'max:200'],
            'dob' => ['required', 'date_format:d/m/Y'],
            'email' => ['required', 'email', 'max:200'],
            'phone' => ['required', 'string', 'max:30'],
            'confirm' => ['accepted'],
            'answers' => ['required', 'array'],
            'answers.*' => ['required'],
            'answers.*.*' => ['string', 'max:500'],
        ], [
            'date.after_or_equal' => 'Please choose today or a later date.',
            'confirm.accepted' => 'Please confirm the information you have provided.',
        ]);

        // Every question of the service form is mandatory, as on the live page.
        $form = PatientBooking::serviceForm($data['service_id']);
        abort_unless(count($data['answers']) === count($form['questions']), 422, 'Please complete the service form.');

        $date = Carbon::createFromFormat('Y-m-d', $data['date']);
        $booking = [
            'reference' => 'APT-'.now('Europe/London')->format('dmy').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
            'service' => $services->firstWhere('id', $data['service_id'])['name'],
            'pharmacy' => $pharmacies->firstWhere('id', $data['pharmacy_id']),
            'date' => $date->format('l, d F Y'),
            'time' => $data['time'],
            'service_form' => array_map(fn (array $q, $answer) => ['question' => $q['question'], 'answer' => is_array($answer) ? implode(', ', $answer) : $answer], $form['questions'], array_values($data['answers'])),
        ] + $data;

        session()->push('patient_bookings', $booking);

        return response()->json(['booking' => $booking]);
    }
}

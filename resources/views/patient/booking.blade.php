@php
    // pharmacy-service upstream (front.service.book-front-service): the group's
    // public "Book an Appointment" page, in the demo's Champion colours.
    $group = \App\Support\DemoData::staffGroupOwner();
    $field = 'w-full rounded-md border border-[#B1CDE7] bg-white px-4 py-2.5 text-sm text-[#023362] placeholder:text-[#7c93ab] focus:border-[#0070D5] focus:outline-none focus:ring-2 focus:ring-[#0070D5]/20';
    $primary = 'inline-flex items-center justify-center rounded-md bg-gradient-to-t from-[#002B56] to-[#0070D5] px-6 py-2.5 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50';
    $outline = 'inline-flex items-center justify-center rounded-md border border-[#0070D5] bg-white px-6 py-2.5 text-sm font-semibold text-[#0070D5] transition hover:bg-[#F2F8FE]';
    $stepNav = 'inline-flex items-center justify-center rounded-md px-11 py-2.5 text-base font-bold';
    $chip = 'rounded-lg bg-[#E6F1FB] px-4 py-2 text-base text-[#0070D5]';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Champion Pharmacy | Book Appointment</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.tailwind-cdn')
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .otp-digit { width: 100%; aspect-ratio: 1.15; text-align: center; font-size: 1.25rem; font-weight: 600; }
        [data-step-dot].is-done { background: #fff; }
        [data-step-dot].is-current { background: #fff; box-shadow: 0 0 0 4px rgba(255, 255, 255, .25); }
    </style>
</head>
<body class="min-h-screen bg-white text-[#023362]">
    @include('partials.preview-bar', ['current' => 'patient'])
    <div class="mx-auto flex min-h-screen max-w-[1440px] flex-col px-4 sm:px-7">
        {{-- Header --}}
        <header class="flex items-center justify-between border-b border-[#0070D5]/40 py-3">
            <a href="{{ route('website') }}" class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-t from-[#002B56] to-[#0070D5] text-xl font-bold text-white shadow">C</span>
                <span class="text-2xl font-semibold tracking-tight sm:text-3xl"><span class="text-[#0070D5]">Champion</span> <span class="text-slate-500">Pharmacy</span></span>
            </a>
            <a href="{{ route('website') }}" class="ml-auto mr-4 hidden items-center gap-1 text-sm font-medium text-[#0070D5] hover:underline sm:flex">&larr; Back to website</a>
            <div id="headerAuth">
                <button type="button" onclick="openAuth('login')" class="{{ $primary }}">Login</button>
            </div>
        </header>

        <h1 class="py-5 text-center text-2xl font-medium text-[#0070D5]">Book an Appointment</h1>

        {{-- Wizard --}}
        <div class="grid overflow-hidden rounded-xl border border-[#0070D5]/50 lg:grid-cols-[460px_1fr]">
            <aside class="bg-gradient-to-b from-[#0070D5] to-[#002B56] px-8 py-10">
                <ol class="space-y-0">
                    @foreach (['Select Service', 'Choose Pharmacy', 'Select date and Time', 'Enter your details'] as $i => $label)
                        <li class="relative flex items-center gap-5 pb-7 last:pb-0">
                            @unless ($loop->last)
                                <span class="absolute left-[15px] top-8 h-[calc(100%-26px)] w-px bg-white/40"></span>
                            @endunless
                            <span data-step-dot="{{ $i + 1 }}" class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-full border-2 border-white/60 text-[#0070D5]">
                                <span data-step-mark class="h-2 w-2 rounded-full bg-white/70"></span>
                            </span>
                            <span data-step-label="{{ $i + 1 }}" class="text-base text-white/80">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>
            </aside>

            <main class="flex min-h-[640px] flex-col bg-[#FAFBFC] p-6 sm:p-8">
                {{-- Step 1: service --}}
                <section data-step="1" class="flex flex-1 flex-col">
                    <div class="relative mb-5">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#023362]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input type="search" id="serviceSearch" placeholder="Search" class="{{ $field }} pl-9">
                    </div>
                    <ul id="serviceList" class="grid gap-x-10 gap-y-4 sm:grid-cols-2">
                        @foreach ($services as $service)
                            <li data-service-item="{{ strtolower($service['name']) }}">
                                <label class="flex cursor-pointer items-center gap-3 text-[15px]">
                                    <input type="radio" name="service" value="{{ $service['id'] }}" data-name="{{ $service['name'] }}" class="h-5 w-5 border-[#0070D5] text-[#0070D5] focus:ring-[#0070D5]">
                                    {{ $service['name'] }}
                                </label>
                            </li>
                        @endforeach
                    </ul>
                    <p id="serviceEmpty" class="hidden text-sm text-slate-500">No service found</p>
                    <div class="mt-auto flex gap-8 pt-8">
                        <button type="button" id="serviceNext" onclick="afterService()" class="{{ $primary }} {{ $stepNav }}" disabled>Next</button>
                    </div>
                </section>

                {{-- Step 2: pharmacy --}}
                <section data-step="2" class="hidden flex-1 flex-col">
                    <div class="mb-6 flex flex-wrap gap-3" data-chips></div>
                    <div class="relative mb-5">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        <input type="search" id="pharmacySearch" placeholder="Search" class="{{ $field }} pl-9">
                    </div>
                    <div id="pharmacyList" class="grid gap-4 md:grid-cols-2">
                        @foreach ($pharmacies as $pharmacy)
                            <label data-pharmacy-item="{{ strtolower($pharmacy['name'].' '.$pharmacy['address']) }}" class="flex cursor-pointer gap-3 rounded-xl border border-[#B1CDE7] bg-white p-4 transition has-[:checked]:border-[#0070D5] has-[:checked]:bg-[#F2F8FE]">
                                <input type="radio" name="pharmacy" value="{{ $pharmacy['id'] }}" data-name="{{ $pharmacy['name'] }}" class="mt-1 h-5 w-5 border-[#0070D5] text-[#0070D5] focus:ring-[#0070D5]">
                                <span>
                                    <span class="block font-semibold">{{ $pharmacy['name'] }}</span>
                                    <span class="block text-sm text-slate-500">{{ $pharmacy['address'] }}</span>
                                    <span class="block text-sm text-slate-500">{{ $pharmacy['phone'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p id="pharmacyEmpty" class="hidden text-sm text-slate-500">No Pharmacy Found</p>
                    <div class="mt-auto flex gap-8 pt-8">
                        <button type="button" onclick="goStep(1)" class="{{ $outline }} {{ $stepNav }}">Back</button>
                        <button type="button" id="pharmacyNext" onclick="goStep(3)" class="{{ $primary }} {{ $stepNav }}" disabled>Next</button>
                    </div>
                </section>

                {{-- Step 3: date and time --}}
                <section data-step="3" class="hidden flex-1 flex-col">
                    <div class="mb-6 flex flex-wrap gap-3" data-chips></div>
                    <div class="grid flex-1 gap-5 lg:grid-cols-2">
                        <div class="rounded-xl border border-[#E6EFF7] bg-white p-4">
                            <div class="mb-3 flex items-center justify-between">
                                <button type="button" onclick="moveMonth(-1)" class="rounded-md px-3 py-1 text-lg hover:bg-[#F2F8FE]" aria-label="Previous month">&lsaquo;</button>
                                <p id="calendarTitle" class="font-semibold"></p>
                                <button type="button" onclick="moveMonth(1)" class="rounded-md px-3 py-1 text-lg hover:bg-[#F2F8FE]" aria-label="Next month">&rsaquo;</button>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-slate-400">
                                @foreach (['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'] as $day)
                                    <span class="py-1">{{ $day }}</span>
                                @endforeach
                            </div>
                            <div id="calendarDays" class="grid grid-cols-7 gap-1 text-center text-sm"></div>
                        </div>
                        <div class="relative min-h-[240px] rounded-xl border border-[#E6EFF7] bg-white p-3">
                            <div id="slotList" class="grid grid-cols-2 gap-2.5 sm:grid-cols-3"></div>
                            <h5 id="slotEmpty" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 whitespace-nowrap text-xl font-bold text-slate-400">Please select date</h5>
                        </div>
                    </div>
                    <div class="mt-auto flex gap-8 pt-8">
                        <button type="button" onclick="goStep(2)" class="{{ $outline }} {{ $stepNav }}">Back</button>
                        <button type="button" id="slotNext" onclick="goStep(4)" class="{{ $primary }} {{ $stepNav }}" disabled>Next</button>
                    </div>
                </section>

                {{-- Step 4: details --}}
                <section data-step="4" class="hidden flex-1 flex-col">
                    <div class="mb-6 flex flex-wrap gap-3" data-chips></div>
                    <form id="detailsForm" class="flex flex-1 flex-col" onsubmit="return submitBooking(event)" novalidate>
                        <div class="grid gap-4 md:grid-cols-2">
                            <select id="appointmentType" class="{{ $field }} md:col-span-2" required>
                                <option value="">Select appointment type</option>
                                @foreach ($appointmentTypes as $type)
                                    <option value="{{ $type }}" @selected($loop->first)>{{ $type }}</option>
                                @endforeach
                            </select>
                            <input id="detailName" type="text" placeholder="Full Name" class="{{ $field }}" required maxlength="200">
                            <input id="detailDob" type="text" placeholder="Date of Birth (dd/mm/yyyy)" class="{{ $field }}" required maxlength="10">
                            <input id="detailEmail" type="email" placeholder="Email" class="{{ $field }}" required maxlength="200">
                            <input id="detailPhone" type="tel" placeholder="Phone Number" class="{{ $field }}" required maxlength="30">
                        </div>
                        <p id="detailsFor" class="mt-3 hidden text-xs text-slate-500"></p>
                        <label class="mt-6 flex items-start gap-3 text-sm leading-relaxed text-slate-600">
                            <input id="detailConfirm" type="checkbox" checked class="mt-1 h-4 w-4 rounded border-[#0070D5] text-[#0070D5] focus:ring-[#0070D5]">
                            I confirm that the information I have provided is accurate and complete to the best of my knowledge. I understand that completing this form does not guarantee that I will receive a service/Product selected and that the pharmacist/Clinician will assess my form and determine whether treatment is appropriate.
                        </label>
                        <p id="detailsError" class="mt-3 hidden text-sm text-red-600"></p>
                        <div class="mt-auto flex gap-8 pt-8">
                            <button type="button" onclick="goStep(3)" class="{{ $outline }} {{ $stepNav }}">Back</button>
                            <button type="submit" id="bookingSubmit" class="{{ $primary }} {{ $stepNav }}">Submit</button>
                        </div>
                    </form>
                </section>
            </main>
        </div>

        {{-- Footer --}}
        <footer class="mt-auto pt-16">
            <div class="flex flex-wrap items-end justify-between gap-6 border-t border-[#0070D5]/40 py-6">
                <p class="max-w-[220px] text-sm text-[#0070D5]">{{ $pharmacies[0]['address'] }}</p>
                <div class="text-right">
                    <p class="text-sm font-bold text-[#0070D5]">Powered by</p>
                    <img src="{{ asset('assets/web/images/appntap-logo-big-coloured.svg') }}" alt="APP&amp;TAP" class="ml-auto mt-1 h-14">
                </div>
            </div>
            <div class="flex gap-4 border-t border-[#0070D5]/40 py-3 text-sm text-[#0070D5]">
                <a href="https://www.appandtap.com/privacy-policy" target="_blank" rel="noopener">Privacy Policy</a>
                <a href="https://www.appandtap.com/cookies-policy" target="_blank" rel="noopener">Cookies Policy</a>
            </div>
        </footer>
    </div>

    {{-- Customer Login / Register / Continue as Guest --}}
    <div id="authModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="relative w-full max-w-[450px]">
            <button type="button" onclick="closeAuth()" class="absolute -right-4 -top-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#023362] shadow" aria-label="Close">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
            <div class="overflow-hidden rounded-md bg-white shadow-xl">
                <h2 id="authTitle" class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-6 py-3 text-center text-xl text-white">Customer Login</h2>
                <div class="max-h-[80vh] overflow-y-auto p-5">
                    <div id="authAlert" class="mb-4 hidden rounded-md border px-4 py-2.5 text-sm"></div>

                    {{-- Login: email, then the 6-digit OTP --}}
                    <div data-auth-view="login">
                        <input id="loginEmail" type="email" placeholder="Enter your email" class="{{ $field }}" autocomplete="email" value="{{ $demoAccount['email'] }}">
                        <p class="mt-2 text-xs text-slate-500">Demo account:
                            <button type="button" class="font-semibold text-[#0070D5] underline" onclick="document.getElementById('loginEmail').value = @js($demoAccount['email'])">{{ $demoAccount['email'] }}</button>
                        </p>
                        <button type="button" id="loginSend" onclick="sendOtp('login')" class="{{ $primary }} mt-6 w-full">Login</button>
                    </div>

                    <div data-auth-view="otp" class="hidden">
                        <div class="mb-3 flex items-center justify-between text-xs text-slate-400">
                            <span>OTP sent to <span id="otpEmail" class="font-medium text-[#023362]"></span></span>
                            <button type="button" onclick="changeEmail()" class="font-semibold text-[#0070D5]">Change</button>
                        </div>
                        <div class="grid grid-cols-6 gap-2" id="otpBoxes">
                            @for ($i = 0; $i < 6; $i++)
                                <input type="text" inputmode="numeric" maxlength="1" class="otp-digit rounded-md border border-[#B1CDE7] focus:border-[#0070D5] focus:outline-none focus:ring-2 focus:ring-[#0070D5]/20" aria-label="OTP digit {{ $i + 1 }}">
                            @endfor
                        </div>
                        <div class="mt-2 flex items-center justify-between text-xs">
                            <span class="text-slate-400">Expires in <span id="otpTimer" class="font-medium text-[#023362]">10:00</span></span>
                            <button type="button" id="otpResend" onclick="resendOtp()" class="font-medium text-[#0070D5] disabled:text-slate-300" disabled>Resend OTP</button>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Demo OTP: <span class="font-semibold">{{ \App\Support\PatientBooking::DEMO_OTP }}</span></p>
                        <button type="button" id="otpVerify" onclick="verifyOtp()" class="{{ $primary }} mt-6 w-full">Verify &amp; Login</button>
                    </div>

                    <div data-auth-view="login otp" class="mt-3 grid grid-cols-[1fr_1.6fr] gap-4" id="authSwitches">
                        <button type="button" onclick="showAuth('register')" class="{{ $primary }}">Register</button>
                        <button type="button" onclick="showAuth('guest')" class="{{ $outline }}">Continue as Guest</button>
                    </div>

                    {{-- Register / Continue as Guest share the details form --}}
                    <form data-auth-view="register guest" id="detailsAuthForm" class="hidden space-y-4" onsubmit="return submitAuthForm(event)" novalidate>
                        <div data-guest-only class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
                            <span class="font-semibold">Booking For</span>
                            <label class="flex items-center gap-2"><input type="radio" name="booking_for" value="self" checked class="text-[#0070D5]"> Yourself</label>
                            <label class="flex items-center gap-2"><input type="radio" name="booking_for" value="other" class="text-[#0070D5]"> Someone Else</label>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <input name="first_name" type="text" placeholder="First Name" class="{{ $field }}" required maxlength="100" value="Jane">
                            <input name="last_name" type="text" placeholder="Last Name" class="{{ $field }}" required maxlength="100" value="Test">
                        </div>
                        <input name="dob" type="text" placeholder="Date of Birth (dd/mm/yyyy)" class="{{ $field }}" required maxlength="10" value="14/05/1990">
                        <input name="email" type="email" placeholder="Email" class="{{ $field }}" required maxlength="200" value="jane.test@example.com">
                        <input name="confirm_email" type="email" placeholder="Confirm Email" class="{{ $field }}" required maxlength="200" value="jane.test@example.com">
                        <div class="grid grid-cols-2 gap-3">
                            <input name="phone" type="tel" placeholder="Phone Number" class="{{ $field }}" required maxlength="30" value="07700 900123">
                            <select name="gender" class="{{ $field }}" required>
                                <option value="">Select Gender</option>
                                <option>Male</option>
                                <option selected>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <input name="address" type="text" placeholder="Address" class="{{ $field }}" required maxlength="250" value="1 High Street, Ludlow SY8 1AA">
                        <label class="flex items-start gap-2 text-xs text-slate-600">
                            <input name="terms" type="checkbox" checked class="mt-0.5 h-4 w-4 rounded border-[#0070D5] text-[#0070D5]">
                            I have read and agree with the Terms of Services and Privacy Policy
                        </label>
                        <button type="submit" id="detailsAuthSubmit" class="{{ $primary }} w-full">Register</button>
                        <p class="text-center text-sm">Already have a account? <button type="button" onclick="showAuth('login')" class="font-bold text-[#0070D5]">Login</button></p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Service form (serviceFormPopup): after login / register / guest, before the pharmacy --}}
    <div id="formModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="relative flex max-h-[92vh] w-full max-w-[1024px] flex-col overflow-hidden rounded-md bg-white shadow-xl">
            <button type="button" onclick="closeServiceForm()" class="absolute right-3 top-3 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#023362] shadow" aria-label="Close">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
            <h2 id="formTitle" class="shrink-0 bg-gradient-to-t from-[#002B56] to-[#0070D5] px-14 py-6 text-center text-2xl font-bold text-white"></h2>
            <form id="serviceForm" class="flex min-h-0 flex-1 flex-col" onsubmit="return submitServiceForm(event)" novalidate>
                <div class="min-h-0 flex-1 overflow-y-auto px-8 py-5">
                    <p id="formSubtitle" class="mb-3 text-xs text-slate-500"></p>
                    <div id="formQuestions" class="space-y-5"></div>
                </div>
                <div class="flex shrink-0 items-center justify-between gap-4 border-t-2 border-[#0070D5] px-8 py-3">
                    <p id="formError" class="text-sm font-bold text-red-600">*This form and all questions are mandatory to book this service</p>
                    <button type="submit" class="rounded-md bg-gradient-to-t from-[#002B56] to-[#0070D5] px-5 py-2 text-sm font-medium text-white hover:opacity-90">Submit</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Booking confirmation --}}
    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-[520px] overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-6 pb-6 pt-8 text-center text-white">
                <span class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#0070D5]">
                    <svg class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                </span>
                <h2 class="text-2xl font-semibold">Appointment Booked</h2>
                <p class="mt-1 text-sm text-white/80">Your booking reference is <span id="confirmReference" class="font-semibold text-white"></span></p>
            </div>
            <dl id="confirmDetails" class="grid grid-cols-[140px_1fr] gap-x-4 gap-y-3 px-7 py-6 text-sm"></dl>
            <p class="px-7 text-xs text-slate-500">A confirmation email has been sent to <span id="confirmEmail" class="font-medium text-slate-700"></span>. The pharmacist will review your details before your appointment.</p>
            <div class="flex justify-end gap-3 px-7 py-5">
                <button type="button" onclick="bookAnother()" class="{{ $outline }}">Book another</button>
                <button type="button" onclick="finishBooking()" class="{{ $primary }}">Done</button>
            </div>
        </div>
    </div>

    <script>
    (function () {
        const urls = @json(['sendOtp' => route('patient-booking.send-otp'), 'verifyOtp' => route('patient-booking.verify-otp'), 'book' => route('patient-booking.book')]);
        const holidays = @json($holidays);
        const serviceForms = @json($serviceForms);
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const demoOtp = @js(\App\Support\PatientBooking::DEMO_OTP);
        const state = { step: 1, answers: null, service: null, pharmacy: null, date: null, time: null, patient: null, patientType: null, bookingFor: 'self', other: null, otpMode: 'login', otpEmail: '', pendingRegister: null, month: null };
        const $ = (id) => document.getElementById(id);
        let otpTimer = null;

        async function post(url, body) {
            const response = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify(body) });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) { throw new Error(Object.values(data.errors || {})[0]?.[0] || 'Something went wrong. Please try again.'); }
            return data;
        }

        /* ---------- Wizard ---------- */
        function renderChips() {
            const chips = [state.service?.name, state.pharmacy?.name];
            if (state.step >= 4) { chips.push(formatDate(state.date), state.time); }
            document.querySelectorAll('[data-chips]').forEach((box) => {
                box.innerHTML = '';
                chips.filter(Boolean).forEach((text) => {
                    const chip = document.createElement('span');
                    chip.className = @js($chip);
                    chip.textContent = text;
                    box.appendChild(chip);
                });
            });
        }

        window.goStep = function (step) {
            state.step = step;
            document.querySelectorAll('[data-step]').forEach((section) => {
                const active = Number(section.dataset.step) === step;
                section.classList.toggle('hidden', !active);
                section.classList.toggle('flex', active);
            });
            document.querySelectorAll('[data-step-dot]').forEach((dot) => {
                const n = Number(dot.dataset.stepDot);
                dot.classList.toggle('is-done', n < step);
                dot.classList.toggle('is-current', n === step);
                dot.querySelector('[data-step-mark]').outerHTML = n < step
                    ? '<svg data-step-mark class="h-4 w-4 text-[#0070D5]" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>'
                    : `<span data-step-mark class="h-2 w-2 rounded-full ${n === step ? 'bg-[#0070D5]' : 'bg-white/70'}"></span>`;
                document.querySelector(`[data-step-label="${n}"]`).classList.toggle('text-white', n <= step);
            });
            if (step === 3) { renderCalendar(); }
            if (step === 4) { fillDetails(); }
            renderChips();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        };

        // Step 1
        // As on the live page: choosing a service asks who is booking straight
        // away, then the service's form; the pharmacy list comes after that.
        document.querySelectorAll('input[name="service"]').forEach((radio) => radio.addEventListener('change', () => {
            state.service = { id: Number(radio.value), name: radio.dataset.name };
            state.answers = null;
            $('serviceNext').disabled = false;
            continueBooking();
        }));
        $('serviceSearch').addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            let shown = 0;
            document.querySelectorAll('[data-service-item]').forEach((li) => { const hit = li.dataset.serviceItem.includes(q); li.classList.toggle('hidden', !hit); shown += hit; });
            $('serviceEmpty').classList.toggle('hidden', shown > 0);
        });

        function continueBooking() {
            if (!state.service) { goStep(1); return; }
            if (!state.patient) { openAuth('login'); return; }
            if (!state.answers) { openServiceForm(); return; }
            goStep(2);
        }
        window.afterService = continueBooking;

        /* ---------- Service form ---------- */
        const optionTile = 'flex cursor-pointer items-center gap-3 rounded-md bg-[#EEF5FC] px-4 py-3 text-sm text-[#023362] transition has-[:checked]:bg-[#D6E8FA] has-[:checked]:ring-1 has-[:checked]:ring-[#0070D5]';
        const optionPill = 'flex cursor-pointer items-center gap-2 rounded-md bg-[#EEF5FC] px-4 py-2 text-sm text-[#023362] transition has-[:checked]:bg-[#D6E8FA] has-[:checked]:ring-1 has-[:checked]:ring-[#0070D5]';
        const answerField = 'w-full rounded-md border border-[#B1CDE7] px-4 py-2.5 text-sm text-[#023362] placeholder:text-[#7c93ab] focus:border-[#0070D5] focus:outline-none focus:ring-2 focus:ring-[#0070D5]/20';

        // Demo test data, so the service form only needs submitting.
        function demoAnswer(q) {
            if (q.type === 'date') { return '1990-05-14'; }
            if (q.type === 'time') { return '10:00'; }
            const text = q.question.toLowerCase();
            if (text.includes('current weight')) { return '82'; }
            if (text.includes('height')) { return '175'; }
            if (text.includes('target weight')) { return '72 kg'; }
            if (text.includes('how long')) { return 'About 2 years'; }
            if (text.includes('medication') || text.includes('allerg')) { return 'None'; }
            return 'Test answer (demo data)';
        }

        function openServiceForm() {
            const form = serviceForms[state.service.id];
            $('formTitle').textContent = form.title;
            $('formSubtitle').textContent = form.title;
            $('formError').textContent = '*This form and all questions are mandatory to book this service';
            const box = $('formQuestions');
            box.innerHTML = '';
            form.questions.forEach((q, i) => {
                const card = document.createElement('fieldset');
                card.className = 'rounded-md border border-slate-200 p-4';
                card.dataset.question = i;
                const legend = document.createElement('legend');
                legend.className = 'float-left mb-3 w-full text-sm font-medium text-[#023362]';
                legend.textContent = `${i + 1}. ${q.question}`;
                card.appendChild(legend);
                if (q.type === 'checkbox' || q.type === 'radio') {
                    const grid = document.createElement('div');
                    grid.className = q.type === 'checkbox' ? 'grid clear-both gap-3 sm:grid-cols-3' : 'clear-both flex flex-wrap gap-3';
                    q.options.forEach((option) => {
                        const label = document.createElement('label');
                        label.className = q.type === 'checkbox' ? optionTile : optionPill;
                        const input = document.createElement('input');
                        input.type = q.type;
                        input.name = `q${i}`;
                        input.value = option;
                        input.className = (q.type === 'checkbox' ? 'rounded' : '') + ' h-4 w-4 border-[#B1CDE7] text-[#0070D5] focus:ring-[#0070D5]';
                        // Demo: the first option is chosen.
                        input.checked = option === q.options[0];
                        label.append(input, option);
                        grid.appendChild(label);
                    });
                    card.appendChild(grid);
                } else {
                    const input = document.createElement('input');
                    input.type = q.type === 'text' ? 'text' : q.type;
                    input.name = `q${i}`;
                    input.placeholder = q.type === 'text' ? 'Enter your Answer here' : (q.type === 'date' ? 'Select date' : 'Select Time');
                    input.maxLength = 500;
                    input.value = demoAnswer(q);
                    input.className = answerField + ' clear-both';
                    card.appendChild(input);
                }
                box.appendChild(card);
            });
            $('formModal').classList.replace('hidden', 'flex');
            box.parentElement.scrollTop = 0;
        }

        window.closeServiceForm = function () {
            $('formModal').classList.replace('flex', 'hidden');
        };

        window.submitServiceForm = function (event) {
            event.preventDefault();
            const form = serviceForms[state.service.id];
            const answers = [];
            let missing = null;
            form.questions.forEach((q, i) => {
                const card = document.querySelector(`[data-question="${i}"]`);
                let answer;
                if (q.type === 'checkbox') {
                    answer = [...card.querySelectorAll('input:checked')].map((x) => x.value);
                } else if (q.type === 'radio') {
                    answer = card.querySelector('input:checked')?.value || '';
                } else {
                    answer = card.querySelector('input').value.trim();
                }
                const empty = Array.isArray(answer) ? answer.length === 0 : answer === '';
                card.classList.toggle('border-red-400', empty);
                card.classList.toggle('border-slate-200', !empty);
                if (empty && missing === null) { missing = card; }
                answers.push(answer);
            });
            if (missing) {
                $('formError').textContent = '*Please answer every question to book this service';
                missing.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            state.answers = answers;
            closeServiceForm();
            goStep(2);
            return false;
        };

        // Step 2
        document.querySelectorAll('input[name="pharmacy"]').forEach((radio) => radio.addEventListener('change', () => {
            state.pharmacy = { id: Number(radio.value), name: radio.dataset.name };
            state.date = null; state.time = null;
            $('pharmacyNext').disabled = false;
            renderChips();
        }));
        $('pharmacySearch').addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            let shown = 0;
            document.querySelectorAll('[data-pharmacy-item]').forEach((el) => { const hit = el.dataset.pharmacyItem.includes(q); el.classList.toggle('hidden', !hit); shown += hit; });
            $('pharmacyEmpty').classList.toggle('hidden', shown > 0);
        });

        // Step 3: calendar and slots
        const pad = (n) => String(n).padStart(2, '0');
        const isoDate = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
        function formatDate(iso) {
            if (!iso) { return ''; }
            const [y, m, d] = iso.split('-');
            return `${d}/${m}/${y}`;
        }
        function closedOn(d) { return d.getDay() === 0 || holidays.includes(isoDate(d)); }

        function renderCalendar() {
            const today = new Date(); today.setHours(0, 0, 0, 0);
            if (!state.month) { state.month = new Date(today.getFullYear(), today.getMonth(), 1); }
            const first = state.month;
            $('calendarTitle').textContent = first.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });
            const box = $('calendarDays');
            box.innerHTML = '';
            const offset = (first.getDay() + 6) % 7;
            for (let i = 0; i < offset; i++) { box.appendChild(document.createElement('span')); }
            const days = new Date(first.getFullYear(), first.getMonth() + 1, 0).getDate();
            for (let day = 1; day <= days; day++) {
                const date = new Date(first.getFullYear(), first.getMonth(), day);
                const iso = isoDate(date);
                const disabled = date < today || closedOn(date);
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = day;
                button.disabled = disabled;
                button.className = 'rounded-md py-2 ' + (iso === state.date
                    ? 'bg-gradient-to-t from-[#002B56] to-[#0070D5] font-semibold text-white'
                    : disabled ? 'cursor-not-allowed text-slate-300' : 'hover:bg-[#F2F8FE]');
                button.addEventListener('click', () => { state.date = iso; state.time = null; renderCalendar(); renderSlots(); });
                box.appendChild(button);
            }
            renderSlots();
        }

        window.moveMonth = function (delta) {
            const today = new Date();
            const next = new Date(state.month.getFullYear(), state.month.getMonth() + delta, 1);
            if (next < new Date(today.getFullYear(), today.getMonth(), 1)) { return; }
            state.month = next;
            renderCalendar();
        };

        function renderSlots() {
            const list = $('slotList');
            list.innerHTML = '';
            $('slotNext').disabled = !state.time;
            $('slotEmpty').classList.toggle('hidden', Boolean(state.date));
            if (!state.date) { return; }
            const date = new Date(state.date + 'T00:00:00');
            const now = new Date();
            const close = date.getDay() === 6 ? 13 : 18;
            // A couple of slots a day are already taken, as the live calendar greys out booked ones.
            const seed = date.getDate();
            for (let minutes = 9 * 60; minutes < close * 60; minutes += 15) {
                const slot = new Date(date); slot.setHours(Math.floor(minutes / 60), minutes % 60);
                const hour = Math.floor(minutes / 60);
                const label = `${pad(hour % 12 || 12)}:${pad(minutes % 60)} ${hour < 12 ? 'AM' : 'PM'}`;
                const taken = (minutes / 15 + seed) % 7 === 0;
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = label;
                button.disabled = slot < now || taken;
                button.className = 'rounded-md border py-2 text-sm ' + (label === state.time
                    ? 'border-transparent bg-gradient-to-t from-[#002B56] to-[#0070D5] font-semibold text-white'
                    : button.disabled ? 'cursor-not-allowed border-slate-100 text-slate-300 line-through' : 'border-[#B1CDE7] hover:border-[#0070D5]');
                button.addEventListener('click', () => { state.time = label; renderSlots(); });
                list.appendChild(button);
            }
        }

        // Step 4: details, from the login / registration / guest form
        function fillDetails() {
            // Booking for someone else uses the same fields, filled in with their details.
            const person = state.patient;
            $('detailName').value = person?.name || '';
            $('detailDob').value = person?.dob || '';
            $('detailEmail').value = person?.email || '';
            $('detailPhone').value = person?.phone || '';
            const note = $('detailsFor');
            note.classList.toggle('hidden', state.bookingFor !== 'other');
            note.textContent = state.bookingFor === 'other' ? 'Booking for someone else.' : '';
            $('detailsError').classList.add('hidden');
        }

        window.submitBooking = async function (event) {
            event.preventDefault();
            const error = $('detailsError');
            const show = (message) => { error.textContent = message; error.classList.remove('hidden'); };
            if (!$('appointmentType').value) { show('Please select appointment type.'); return false; }
            for (const [id, label] of [['detailName', 'full name'], ['detailDob', 'date of birth'], ['detailEmail', 'email'], ['detailPhone', 'phone number']]) {
                if (!$(id).value.trim()) { show(`Please enter ${label}.`); return false; }
            }
            if (!/^\d{2}\/\d{2}\/\d{4}$/.test($('detailDob').value.trim())) { show('Please enter date of birth as dd/mm/yyyy.'); return false; }
            if (!$('detailConfirm').checked) { show('Please confirm the information you have provided.'); return false; }
            $('bookingSubmit').disabled = true;
            try {
                const { booking } = await post(urls.book, {
                    service_id: state.service.id, pharmacy_id: state.pharmacy.id, date: state.date, time: state.time,
                    appointment_type: $('appointmentType').value, patient_type: state.patientType, booking_for: state.bookingFor,
                    name: $('detailName').value.trim(), dob: $('detailDob').value.trim(), email: $('detailEmail').value.trim(), phone: $('detailPhone').value.trim(),
                    confirm: true, answers: state.answers,
                });
                showConfirmation(booking);
            } catch (e) {
                show(e.message);
            } finally {
                $('bookingSubmit').disabled = false;
            }
            return false;
        };

        function showConfirmation(booking) {
            $('confirmReference').textContent = booking.reference;
            $('confirmEmail').textContent = booking.email;
            const rows = [['Service', booking.service], ['Pharmacy', `${booking.pharmacy.name}, ${booking.pharmacy.address}`], ['Date', booking.date], ['Time', booking.time], ['Appointment type', booking.appointment_type], ['Patient', `${booking.name} (${booking.dob})`], ['Service form', `Submitted (${booking.service_form.length} answers)`]];
            $('confirmDetails').innerHTML = '';
            rows.forEach(([label, value]) => {
                const dt = document.createElement('dt'); dt.className = 'text-slate-400'; dt.textContent = label;
                const dd = document.createElement('dd'); dd.className = 'font-medium'; dd.textContent = value;
                $('confirmDetails').append(dt, dd);
            });
            $('confirmModal').classList.replace('hidden', 'flex');
        }

        function resetBooking() {
            Object.assign(state, { service: null, answers: null, pharmacy: null, date: null, time: null, month: null });
            document.querySelectorAll('input[name="service"], input[name="pharmacy"]').forEach((r) => { r.checked = false; });
            $('serviceNext').disabled = true; $('pharmacyNext').disabled = true;
            $('detailsForm').reset();
            $('confirmModal').classList.replace('flex', 'hidden');
            goStep(1);
        }
        window.bookAnother = resetBooking;
        window.finishBooking = resetBooking;

        /* ---------- Login / Register / Continue as Guest ---------- */
        const titles = { login: 'Customer Login', otp: 'Customer Login', register: 'Register', guest: 'Continue as Guest' };

        function alertBox(message, ok) {
            const box = $('authAlert');
            box.classList.toggle('hidden', !message);
            box.className = 'mb-4 rounded-md border px-4 py-2.5 text-sm ' + (ok ? 'border-green-200 bg-green-50 text-green-700' : 'border-red-200 bg-red-50 text-red-700') + (message ? '' : ' hidden');
            box.textContent = message || '';
        }

        window.showAuth = function (view) {
            $('authTitle').textContent = titles[view];
            document.querySelectorAll('[data-auth-view]').forEach((el) => el.classList.toggle('hidden', !el.dataset.authView.split(' ').includes(view)));
            const isGuest = view === 'guest';
            document.querySelectorAll('[data-guest-only]').forEach((el) => el.classList.toggle('hidden', !isGuest));
            if (view === 'register' || view === 'guest') {
                $('detailsAuthForm').dataset.mode = view;
                $('detailsAuthSubmit').textContent = isGuest ? 'Next' : 'Register';
            }
            if (view !== 'otp') { alertBox(''); }
        };

        window.openAuth = function (view) {
            $('authModal').classList.replace('hidden', 'flex');
            showAuth(view);
        };
        window.closeAuth = function () {
            $('authModal').classList.replace('flex', 'hidden');
            clearInterval(otpTimer);
        };

        function startOtp(email, mode) {
            state.otpMode = mode;
            state.otpEmail = email;
            $('otpEmail').textContent = email;
            // Demo: the OTP is always the same, so it is filled in.
            document.querySelectorAll('.otp-digit').forEach((d, i) => { d.value = demoOtp[i] || ''; });
            showAuth('otp');
            alertBox('OTP sent! Check your email.', true);
            document.querySelector('.otp-digit').focus();
            let left = 600;
            $('otpResend').disabled = true;
            clearInterval(otpTimer);
            otpTimer = setInterval(() => {
                left -= 1;
                $('otpTimer').textContent = `${pad(Math.floor(left / 60))}:${pad(left % 60)}`;
                if (left <= 540) { $('otpResend').disabled = false; }
                if (left <= 0) { clearInterval(otpTimer); alertBox('OTP expired. Please resend.', false); }
            }, 1000);
            $('otpTimer').textContent = '10:00';
        }

        window.sendOtp = async function (mode, email = $('loginEmail').value.trim()) {
            if (!/^\S+@\S+\.\S+$/.test(email)) { alertBox('Please enter a valid email address', false); return; }
            const button = $('loginSend');
            button.disabled = true; button.textContent = 'Sending...';
            try {
                const data = await post(urls.sendOtp, { email, mode });
                if (!data.sent) { alertBox(data.message, false); return false; }
                startOtp(email, mode);
                return true;
            } catch (e) {
                alertBox(e.message, false);
                return false;
            } finally {
                button.disabled = false; button.textContent = 'Login';
            }
        };

        window.resendOtp = () => startOtp(state.otpEmail, state.otpMode);
        window.changeEmail = () => showAuth(state.otpMode === 'register' ? 'register' : 'login');

        const digits = [...document.querySelectorAll('.otp-digit')];
        digits.forEach((input, i) => {
            input.addEventListener('input', () => {
                input.value = input.value.replace(/\D/g, '').slice(-1);
                if (input.value && digits[i + 1]) { digits[i + 1].focus(); }
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && digits[i - 1]) { digits[i - 1].focus(); }
                if (e.key === 'Enter') { verifyOtp(); }
            });
            input.addEventListener('paste', (e) => {
                const text = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6);
                if (!text) { return; }
                e.preventDefault();
                text.split('').forEach((d, k) => { if (digits[k]) { digits[k].value = d; } });
                digits[Math.min(text.length, 5)].focus();
            });
        });

        window.verifyOtp = async function () {
            const otp = digits.map((d) => d.value).join('');
            if (otp.length < 6) { alertBox('Please enter the complete 6-digit OTP.', false); return; }
            const button = $('otpVerify');
            button.disabled = true;
            try {
                const data = await post(urls.verifyOtp, { email: state.otpEmail, otp, mode: state.otpMode, patient: state.pendingRegister });
                if (!data.verified) { alertBox(data.message, false); return; }
                signIn(data.patient, state.otpMode, 'self');
            } catch (e) {
                alertBox(e.message, false);
            } finally {
                button.disabled = false;
            }
        };

        function signIn(patient, type, bookingFor, other = null) {
            Object.assign(state, { patient, patientType: type, bookingFor, other });
            clearInterval(otpTimer);
            closeAuth();
            $('headerAuth').innerHTML = '';
            const name = document.createElement('span');
            name.className = 'mr-3 text-sm font-medium';
            name.textContent = type === 'guest' ? `Guest: ${patient.name}` : patient.name;
            const out = document.createElement('button');
            out.type = 'button';
            out.className = @js($outline);
            out.textContent = type === 'guest' ? 'Exit guest' : 'Logout';
            out.addEventListener('click', signOut);
            $('headerAuth').append(name, out);
            continueBooking();
        }

        function signOut() {
            Object.assign(state, { patient: null, patientType: null, bookingFor: 'self', other: null });
            $('headerAuth').innerHTML = '';
            const button = document.createElement('button');
            button.type = 'button';
            button.className = @js($primary);
            button.textContent = 'Login';
            button.addEventListener('click', () => openAuth('login'));
            $('headerAuth').appendChild(button);
            resetBooking();
        }

        // Register sends an OTP to the new email; Continue as Guest goes straight on.
        window.submitAuthForm = async function (event) {
            event.preventDefault();
            const form = event.target;
            const mode = form.dataset.mode;
            const v = (name) => (form.elements[name]?.value || '').trim();
            const dob = /^\d{2}\/\d{2}\/\d{4}$/;
            const bookingFor = form.querySelector('input[name="booking_for"]:checked')?.value;
            if (mode === 'guest' && !bookingFor) { alertBox('Please select who the booking is for.', false); return false; }
            for (const [name, label] of [['first_name', 'first name'], ['last_name', 'last name'], ['dob', 'date of birth'], ['email', 'email'], ['confirm_email', 'confirm email'], ['phone', 'phone number'], ['gender', 'gender'], ['address', 'address']]) {
                if (!v(name)) { alertBox(`Please enter ${label}.`, false); return false; }
            }
            if (!dob.test(v('dob'))) { alertBox('Please enter date of birth as dd/mm/yyyy.', false); return false; }
            if (!/^\S+@\S+\.\S+$/.test(v('email'))) { alertBox('Please enter a valid email address', false); return false; }
            if (v('email').toLowerCase() !== v('confirm_email').toLowerCase()) { alertBox('Email and confirm email must match.', false); return false; }
            if (!form.elements.terms.checked) { alertBox('Please agree to the Terms of Services and Privacy Policy.', false); return false; }

            const person = { name: `${v('first_name')} ${v('last_name')}`, dob: v('dob'), email: v('email'), phone: v('phone') };
            if (mode === 'guest') {
                signIn(person, 'guest', bookingFor);
                return false;
            }
            state.pendingRegister = { first_name: v('first_name'), last_name: v('last_name'), dob: v('dob'), phone: v('phone') };
            await sendOtp('register', v('email'));
            return false;
        };

        $('loginEmail').addEventListener('keydown', (e) => { if (e.key === 'Enter') { sendOtp('login'); } });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { closeAuth(); } });

        goStep(1);

        // Arriving from a service's Book button on the website: that service is
        // already chosen, so the login popup opens straight away.
        const preselected = @json($preselectedService);
        if (preselected) {
            const radio = document.querySelector(`input[name="service"][value="${preselected}"]`);
            if (radio) { radio.checked = true; radio.dispatchEvent(new Event('change')); }
        }
    })();
    </script>
</body>
</html>

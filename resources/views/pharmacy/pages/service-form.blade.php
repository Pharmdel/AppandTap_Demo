@extends('layouts.pharmacy')

@php
    // admin/pharmacy-service/create.blade.php (Add service) and
    // admin/pharmacy-service/edit.blade.php (Setting + Schedule tabs).
    use App\Support\ServiceSetup;

    $editing = $service !== null;
    $catalogue = ServiceSetup::catalogue();
    $pharmacies = \App\Support\DemoData::staffPharmacies();
    $grid = $editing ? ServiceSetup::weeklyGrid($service) : null;
    $v = fn (string $key, $default = null) => old($key, $editing ? ($service[$key] ?? $default) : $default);
    $duration = (int) old('service_duration_val', old('service_duration', $editing ? $service['duration'] : null));
    $slots = (int) old('concurrent_slots_val', old('concurrent_slots', $editing ? $service['slots'] : null));
    $paid = old('type', $editing ? ($service['amount'] > 0 ? '1' : '0') : null);
    $form = $v('form', '');

    $label = 'inline-block mb-2 font-semibold';
    $box = 'border border-slate-200 rounded-lg p-4';
    $field = 'transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40';
    $select = $field.' intro-x block min-w-full';
    $toggle = "transition-all duration-100 ease-in-out shadow-sm border-slate-200 cursor-pointer focus:ring-4 focus:ring-offset-0 focus:ring-primary focus:ring-opacity-20 [&[type='checkbox']]:checked:bg-green [&[type='checkbox']]:checked:border-primary [&[type='checkbox']]:checked:border-opacity-10 w-[38px] h-[24px] p-px rounded-full relative before:w-[20px] before:h-[20px] before:shadow-[1px_1px_3px_rgba(0,0,0,0.25)] before:transition-[margin-left] before:duration-200 before:ease-in-out before:absolute before:inset-y-0 before:my-auto before:rounded-full before:bg-white checked:bg-redclr checked:border-primary checked:bg-none before:checked:ml-[14px] before:checked:bg-white bg-redclr";
    $radio = "mr-2 transition-all duration-100 ease-in-out shadow-sm border-slate-200 cursor-pointer focus:ring-4 focus:ring-offset-0 focus:ring-primary focus:ring-opacity-20 [&[type='radio']]:checked:bg-darkGray [&[type='radio']]:checked:border-primary [&[type='radio']]:checked:border-opacity-10 [&:disabled:not(:checked)]:bg-slate-100 [&:disabled:not(:checked)]:cursor-not-allowed";
    $tab = "cursor-pointer block appearance-none px-1 border-b-2 border-transparent text-slate-500 [&.active]:border-darkBlue [&.active]:text-darkBlue [&.active]:font-semibold w-full py-2";
    $primary = 'transition duration-200 inline-flex items-center justify-center py-2 px-5 rounded-md font-medium cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white';
    $outline = 'transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer bg-white border-lightBlue text-lightBlue max-w-[90px] w-full';

    $availability = [
        ['book_app', 'Book by app', 'Turn on this toggle to make this service available for booking via app only.', $editing ? $service['book_app'] : true],
        ['book_phone', 'Book by phone', 'Turn on this toggle to make this service available for booking via phone call only.', $editing ? $service['book_phone'] : false],
        ['is_video_appointment', 'Video Call', 'Turn on this toggle to allow video call appointment booking for this service.', $editing ? $service['video'] : false],
        ['is_same_day_booking', 'Same Day Booking', 'Allow booking on same day.', $editing ? $service['same_day'] : false],
    ];
@endphp

@section('content-class', 'pt-6')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/service-schedule.css') }}?v={{ @filemtime(public_path('css/service-schedule.css')) ?: 1 }}">
@endpush

@section('content')
<div class="lg:col-span-3 mt-8">
    <div class="bg-white rounded-lg">
        <form method="POST" action="{{ $editing ? route('pharmacy-portal.services.update', $service['id']) : route('pharmacy-portal.services.store') }}" enctype="multipart/form-data" id="serviceForm" novalidate>
            @csrf
            @if ($editing) @method('PATCH') @endif
            <div class="my-4 px-5 py-4">
                <ul role="tablist" class="w-full flex gap-8 border-b border-slate-200">
                    <li role="presentation"><a role="tab" data-tab="setting" class="{{ $tab }} active" aria-selected="true">Setting</a></li>
                    @if ($editing)
                        <li role="presentation"><a role="tab" data-tab="schedule" class="{{ $tab }}" aria-selected="false">Schedule</a></li>
                    @endif
                </ul>

                @if ($errors->any())
                    <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-danger" id="formErrors">
                        @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                <div class="tab-content mt-5">
                    {{-- Setting --}}
                    <div id="setting" role="tabpanel" data-panel="setting">
                        <div class="grid lg:grid-cols-3 gap-5">
                            <div class="flex flex-col">
                                <div class="{{ $box }} mb-4">
                                    <p class="font-semibold">Service</p>
                                    <div class="mt-3">
                                        <label for="service_id" class="{{ $label }}">Service name</label>
                                        @if ($editing)
                                            <div class="font-medium text-slate-600">{{ $service['title'] }}</div>
                                        @else
                                            <select class="{{ $select }}" name="service_id" id="service_id" required>
                                                <option value="">Select service</option>
                                                @foreach ($catalogue as $key => $item)
                                                    <option value="{{ $key }}" data-description="{{ $item['description'] }}" data-category="{{ $item['category'] }}" @selected(old('service_id') === $key)>{{ $item['name'] }}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                        <div class="mt-4">
                                            <div class="flex items-center gap-4">
                                                <span class="font-semibold whitespace-nowrap">Service image</span>
                                                <label for="new_service_image" class="cursor-pointer text-darkBlue" title="Upload image"><i data-lucide="image-plus" class="h-5 w-5"></i></label>
                                                <input id="new_service_image" type="file" name="new_service_image" accept="image/*" class="hidden">
                                            </div>
                                            <img class="mt-2 mb-2 w-20 rounded hidden" alt="Service image preview" id="previewImage">
                                            <p class="text-xs text-slate-400 mt-1">Max image size 1 MB, up to 1024 × 1024 pixels.</p>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <label for="service_description" class="font-semibold">Service description</label>
                                            <button type="button" id="editDescriptionBtn" class="{{ $editing ? '' : 'hidden' }} text-darkBlue" title="Edit description"><i data-lucide="pencil" class="h-4 w-4"></i></button>
                                        </div>
                                        <textarea placeholder="Service description" name="service_description" id="service_description" rows="10" readonly
                                            class="{{ $field }} [&[readonly]]:bg-slate-100">{{ $v('service_description', $editing ? $service['description'] : '') }}</textarea>
                                    </div>
                                    <div class="flex items-center space-x-1 mt-3">
                                        <input type="checkbox" class="{{ $toggle }}" name="pin_it" value="1" @checked($v('pin_it', false))>
                                        <span class="inline-block">Pin It</span>
                                        <i data-lucide="info" class="w-5 h-5 stroke-1.5" title="Turn on this toggle to move this service to the top of the list of services you offered."></i>
                                    </div>
                                </div>
                                <div class="{{ $box }} h-full">
                                    <span class="{{ $label }}">Availability</span>
                                    @foreach ($availability as [$name, $text, $tip, $on])
                                        <div class="flex items-center space-x-1 mt-3">
                                            <input type="checkbox" class="{{ $toggle }}" id="{{ $name }}" name="{{ $name }}" value="1" @checked(old($name, $on))>
                                            <span class="inline-block">{{ $text }}</span>
                                            <i data-lucide="info" class="w-5 h-5 stroke-1.5" title="{{ $tip }}"></i>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="lg:col-span-2">
                                <div class="{{ $box }}">
                                    <p class="font-semibold mb-3">Details</p>
                                    <div class="flex items-center justify-start flex-wrap">
                                        @unless ($editing)
                                            <label class="{{ $label }}" for="isIpService">Allow IP Consultation</label>
                                            <div class="flex gap-2 ml-3 mb-2"><input type="checkbox" class="{{ $toggle }}" name="is_ip_clinic_service" value="1" id="isIpService" @checked(old('is_ip_clinic_service'))></div>
                                        @endunless
                                        <label class="{{ $label }} {{ $editing ? '' : 'ml-5' }}" for="deliverable_service">Deliverable service</label>
                                        <div class="flex gap-2 ml-3 mb-2"><input type="checkbox" class="{{ $toggle }}" id="deliverable_service" name="deliverable_service" value="1" @checked($v('deliverable', false))></div>
                                    </div>

                                    <div class="grid sm:grid-cols-2 gap-5">
                                        @if (! $editing && $isGroupOwner)
                                            <div>
                                                <label class="{{ $label }}" for="pharmacy">Pharmacy</label>
                                                <select class="{{ $select }}" multiple size="4" name="pharmacy[]" id="pharmacy" required>
                                                    @foreach ($pharmacies as $pharmacy)
                                                        <option value="{{ $pharmacy['id'] }}" @selected(in_array($pharmacy['id'], old('pharmacy', [])))>{{ $pharmacy['name'] }}</option>
                                                    @endforeach
                                                </select>
                                                <p class="mt-1 text-xs text-slate-400">Hold Ctrl (Cmd on Mac) to choose more than one.</p>
                                            </div>
                                        @endif
                                        <div>
                                            <label class="{{ $label }}" for="category">Category</label>
                                            <select class="{{ $select }}" name="category" id="category" required>
                                                <option value="">Select Category</option>
                                                @foreach (ServiceSetup::CATEGORIES as $category)
                                                    <option value="{{ $category }}" @selected($v('category') === $category)>{{ $category }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="{{ $label }}" for="consultation_type">Consultation type</label>
                                            <select class="{{ $select }}" name="consultation_type" id="consultation_type" required>
                                                <option value="">Consultation type</option>
                                                @foreach (ServiceSetup::CONSULTATION_TYPES as $type)
                                                    <option value="{{ $type }}" @selected($v('consultation_type') === $type)>{{ $type }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="{{ $label }}" for="practitioner_type">Practitioner type</label>
                                            <select class="{{ $select }}" name="practitioner_type" id="practitioner_type" required>
                                                <option value="">Practitioner type</option>
                                                @foreach (ServiceSetup::PRACTITIONER_TYPES as $type)
                                                    <option value="{{ $type }}" @selected($v('practitioner_type') === $type)>{{ $type }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        @unless ($editing)
                                            @include('pharmacy.partials.service-charge')
                                        @endunless
                                        @foreach ([['service_duration', 'Service duration (minutes)', [5, 10, 15], range(5, 60, 5), $duration], ['concurrent_slots', 'Concurrent slots', [1, 2, 3], range(1, 10), $slots]] as [$name, $text, $quick, $more, $current])
                                            <div>
                                                <span class="{{ $label }}">{{ $text }}</span>
                                                <div class="flex justify-between gap-3 h-9">
                                                    <div class="flex">
                                                        @foreach ($quick as $n)
                                                            <label class="flex items-center mr-4">
                                                                <input type="radio" name="{{ $name }}" value="{{ $n }}" class="{{ $radio }}" @checked($current === $n) @disabled($current && ! in_array($current, $quick, true))>
                                                                {{ $name === 'service_duration' ? sprintf('%02d', $n) : $n }}
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                    <select class="py-1 pr-7 {{ $field }} shrink-0" style="width: 110px" name="{{ $name }}_val" data-more="{{ $name }}" aria-label="{{ $text }}, more">
                                                        <option value="">More</option>
                                                        @foreach ($more as $n)
                                                            <option value="{{ $n }}" @selected($current === $n && ! in_array($n, $quick, true))>{{ $name === 'service_duration' ? sprintf('%02d', $n) : $n }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        @endforeach

                                        @if ($editing)
                                            @include('pharmacy.partials.service-charge')
                                        @endif
                                        <div>
                                            <label class="{{ $label }}" for="start_date">Start date</label>
                                            <input type="date" name="start_date" id="start_date" class="{{ $field }}" value="{{ $v('start_date', '') }}">
                                        </div>
                                        <div>
                                            <label class="{{ $label }}" for="end_date">End date</label>
                                            <input type="date" name="end_date" id="end_date" class="{{ $field }}" value="{{ $v('end_date', '') }}">
                                        </div>

                                        <div>
                                            <label class="{{ $label }}" for="service_form">Attach form</label>
                                            <select class="{{ $select }}" name="service_form" id="service_form">
                                                <option value="">Select form</option>
                                                @foreach (ServiceSetup::FORMS as $option)
                                                    <option value="{{ $option }}" @selected($form === $option)>{{ $option }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div id="mandatoryService" class="{{ $form ? '' : 'hidden' }}">
                                            <span class="{{ $label }}">Fill Form</span>
                                            <div class="flex gap-2 mt-2">
                                                <input type="checkbox" class="{{ $toggle }}" id="isMandatoryServiceForm" name="is_mandatory_service_form" value="1" @checked($v('form_mandatory', false))>
                                                <span class="inline-block font-semibold">Mandatory</span>
                                            </div>
                                        </div>

                                        <div id="followUpFormDiv" class="{{ $form ? '' : 'hidden' }}">
                                            <label class="{{ $label }}" for="follow_up_form">Follow up form</label>
                                            <select class="{{ $select }}" name="follow_up_form" id="follow_up_form">
                                                <option value="">Select follow up</option>
                                                @foreach (ServiceSetup::FORMS as $option)
                                                    <option value="{{ $option }}" @selected($v('follow_up_form') === $option)>{{ $option }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="{{ $form ? 'hidden sm:block' : 'hidden' }}" data-follow-spacer></div>

                                        <div id="allowReminderDiv" class="sm:col-span-2 grid grid-cols-2 gap-5 {{ $form ? '' : 'hidden' }}">
                                            <div>
                                                <span class="{{ $label }}">Allow Reminder</span>
                                                <div class="flex gap-2 mt-2"><input type="checkbox" class="{{ $toggle }}" id="allow_reminder" name="allow_reminder" value="1" @checked($v('allow_reminder', false))></div>
                                            </div>
                                            <div id="reminderDayDiv" class="{{ $v('allow_reminder', false) ? '' : 'hidden' }}">
                                                <label class="{{ $label }}" for="reminder_in_days">Reminder in days</label>
                                                <input type="number" min="1" max="99" placeholder="Select Days" class="{{ $field }}" name="reminder_in_days" id="reminder_in_days" value="{{ $v('reminder_days', '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Schedule: the weekly grid stays the source of truth; the list and calendar are drawn from it. --}}
                    @if ($editing)
                        <div id="schedule" role="tabpanel" data-panel="schedule" class="hidden">
                            <div class="sch-toolbar">
                                <h3>Working hours (default)</h3>
                                <div class="sch-toggle" id="schViewToggle">
                                    <button type="button" data-view="list" class="active"><i data-lucide="list" class="h-4 w-4"></i> List</button>
                                    <button type="button" data-view="calendar"><i data-lucide="calendar" class="h-4 w-4"></i> Calendar</button>
                                </div>
                            </div>
                            <input type="hidden" name="date_slots" id="date_slots" value="{{ $service['date_slots'] }}">
                            <div class="sch-banner">Changing the weekly hours updates every date that follows the weekly schedule. Dates with specific hours keep their own hours. Click <b>Save</b> to apply your changes.</div>

                            <div id="schCalendarView" style="display:none;">
                                <div class="sch-cal" id="schCal">
                                    <div class="sch-cal-inner">
                                        <div class="sch-cal-head">
                                            <button type="button" id="schPrev" aria-label="Previous month">&#8249;</button>
                                            <span class="sch-month" id="schMonth"></span>
                                            <button type="button" id="schNext" aria-label="Next month">&#8250;</button>
                                        </div>
                                        <div class="sch-grid" id="schGrid"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="sch-modal" id="schPickModal">
                                <div class="sch-modal-box">
                                    <header><h4>Select the date(s) you want to assign specific hours</h4></header>
                                    <div class="sch-modal-body">
                                        <div class="sch-pick-head">
                                            <span id="schPickMonth"></span>
                                            <span>
                                                <button type="button" id="schPickPrev" aria-label="Previous month">&#8249;</button>
                                                <button type="button" id="schPickNext" aria-label="Next month">&#8250;</button>
                                            </span>
                                        </div>
                                        <div class="sch-pickgrid" id="schPickGrid"></div>
                                    </div>
                                    <div class="sch-modal-foot">
                                        <button type="button" class="sch-btn" id="schPickCancel">Cancel</button>
                                        <button type="button" class="sch-btn" id="schPickApply" disabled>Apply</button>
                                    </div>
                                </div>
                            </div>

                            <div class="sch-modal" id="schHoursModal">
                                <div class="sch-modal-box">
                                    <header><h4 id="schHTitle"></h4><p id="schHSub"></p></header>
                                    <div class="sch-modal-body"><div id="schHRows"></div></div>
                                    <div class="sch-modal-foot">
                                        <button type="button" class="sch-link" id="schReset" style="display:none;">Reset to weekly hours</button>
                                        <button type="button" class="sch-btn" id="schHCancel">Cancel</button>
                                        <button type="button" class="sch-btn" id="schHApply">Apply</button>
                                    </div>
                                </div>
                            </div>

                            <div id="schListView">
                                <div class="sch-list">
                                    <div class="sch-col">
                                        <div class="sch-sec-title"><i data-lucide="repeat" class="h-4 w-4"></i> Weekly hours</div>
                                        <p class="sch-sub">Set when you are typically available for bookings</p>
                                        <div id="schWeekly"></div>
                                        <div class="sch-copy" id="schCopy"></div>
                                    </div>
                                    <div class="sch-col">
                                        <div class="sch-sec-head">
                                            <div>
                                                <div class="sch-sec-title">Date-specific hours</div>
                                                <p class="sch-sub">Override your availability for specific days</p>
                                            </div>
                                            <button type="button" class="sch-btn-outline" id="schAddDate">+ Hours</button>
                                        </div>
                                        <div id="schDates" style="margin-top:12px;"></div>
                                    </div>
                                </div>
                                <table class="hidden" id="time_slots_table" data-duration="{{ $service['duration'] }}" aria-hidden="true">
                                    <tbody>
                                        @foreach ($grid['times'] as $time)
                                            <tr>
                                                <td>{{ $time }}</td>
                                                @foreach (ServiceSetup::DAYS as $day)
                                                    <td><input type="checkbox" class="time-checkbox daywise_{{ $day }}" name="time_slots[{{ $day }}][{{ $time }}]" value="1" @checked($grid['cells'][$time][$day]['checked']) @disabled(! $grid['cells'][$time][$day]['open'])></td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex gap-5 items-center mt-6">
                    <a href="{{ route('pharmacy-portal.services') }}" class="{{ $outline }}">Cancel</a>
                    <button type="submit" class="{{ $primary }}" id="submitBtn">{{ $editing ? 'Save' : 'Add service' }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@if ($editing)
    <script src="{{ asset('admin/js/jquery-3.6.0.min.js') }}"></script>
@endif
<script>
    (function () {
        const $ = (id) => document.getElementById(id);
        const form = $('serviceForm');

        // Setting / Schedule tabs.
        document.querySelectorAll('[data-tab]').forEach((tab) => tab.addEventListener('click', () => {
            document.querySelectorAll('[data-tab]').forEach((t) => {
                t.classList.toggle('active', t === tab);
                t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
            });
            document.querySelectorAll('[data-panel]').forEach((p) => p.classList.toggle('hidden', p.dataset.panel !== tab.dataset.tab));
        }));
        // A link ending in #schedule opens that tab.
        document.querySelector(`[data-tab="${location.hash.slice(1)}"]`)?.click();

        // Choosing a service fills its description and category; Pharmacy First asks to accept its conditions.
        const service = $('service_id');
        if (service) {
            service.addEventListener('change', () => {
                const option = service.selectedOptions[0];
                $('service_description').value = option.dataset.description || '';
                $('editDescriptionBtn').classList.toggle('hidden', !option.value);
                if (option.dataset.category) { $('category').value = option.dataset.category; }
                if (option.value === 'pharmacy-first') {
                    Swal.fire({
                        title: 'Do you want to accept the Pharmacy First services?',
                        html: @js('<ul class="text-left list-disc pl-6">'.collect(ServiceSetup::PHARMACY_FIRST)->map(fn ($c) => '<li>'.e($c).'</li>')->implode('').'</ul>'),
                        showCancelButton: true, confirmButtonColor: '#0070D5', cancelButtonColor: '#d33', confirmButtonText: 'Yes, Accept it!',
                    }).then((result) => {
                        if (!result.isConfirmed) { service.value = ''; service.dispatchEvent(new Event('change')); }
                    });
                }
            });
        }

        // The description is shared by every pharmacy, so editing it starts with the guidelines.
        $('editDescriptionBtn').addEventListener('click', () => {
            Swal.fire({
                title: 'Content Submission Guidelines',
                html: '<ul class="text-left list-disc pl-6"><li>Always copy content from Word, Pages, Text, or DOC files.</li><li>Do not copy content directly from websites or panels.</li><li>Images are not allowed in the content.</li><li>The description will be updated in all the pharmacies.</li></ul>',
                showCancelButton: true, confirmButtonColor: '#0070D5', confirmButtonText: 'Yes, I agree',
            }).then((result) => {
                if (result.isConfirmed) { $('service_description').readOnly = false; $('service_description').focus(); }
            });
        });

        // Service image preview.
        $('new_service_image').addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) { return; }
            if (file.size > 1024 * 1024) { Swal.fire({ icon: 'error', title: 'Max image size 1 MB.' }); e.target.value = ''; return; }
            $('previewImage').src = URL.createObjectURL(file);
            $('previewImage').classList.remove('hidden');
        });

        // Booking channels: app and phone are exclusive, and one channel always stays on.
        const app = $('book_app'), phone = $('book_phone'), video = $('is_video_appointment');
        app.addEventListener('change', () => { if (app.checked) { phone.checked = false; } else if (!video.checked) { phone.checked = true; } });
        phone.addEventListener('change', () => { app.checked = !phone.checked; if (phone.checked) { video.checked = false; } });
        video.addEventListener('change', () => { if (video.checked) { phone.checked = false; } else if (!app.checked) { phone.checked = true; } });

        // Free / Paid.
        form.querySelectorAll('input[name="type"]').forEach((r) => r.addEventListener('change', () => {
            $('paidContentDiv').classList.toggle('hidden', r.value !== '1' || !r.checked);
        }));
        ['amount', 'booking_amount'].forEach((id) => $(id).addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^0-9.]/g, '');
            $('amountError').classList.toggle('hidden', !(parseFloat(e.target.value) >= 10000));
        }));

        // A "More" value replaces the quick radio choices.
        document.querySelectorAll('[data-more]').forEach((more) => more.addEventListener('change', () => {
            form.querySelectorAll(`input[name="${more.dataset.more}"]`).forEach((r) => { r.disabled = !!more.value; if (more.value) { r.checked = false; } });
        }));

        // Attaching a form offers Mandatory, a follow up form and reminders.
        $('service_form').addEventListener('change', (e) => {
            ['mandatoryService', 'followUpFormDiv', 'allowReminderDiv'].forEach((id) => $(id).classList.toggle('hidden', !e.target.value));
            document.querySelector('[data-follow-spacer]').classList.toggle('sm:block', !!e.target.value);
        });
        $('allow_reminder').addEventListener('change', (e) => $('reminderDayDiv').classList.toggle('hidden', !e.target.checked));

        // The same checks as the live form's jQuery validation, before posting.
        form.addEventListener('submit', (e) => {
            const v = (name) => (form.elements[name]?.value || '').trim();
            const picked = (name) => form.querySelector(`input[name="${name}"]:checked`);
            const checks = [
                [service && !v('service_id'), 'Please select the service.'],
                [$('pharmacy') && !$('pharmacy').selectedOptions.length, 'Please select at least one pharmacy.'],
                [!v('category'), 'Please select the category.'],
                [!v('consultation_type'), 'Please select the consultation type.'],
                [!v('practitioner_type'), 'Please select the practitioner type.'],
                [!picked('type'), 'Please select the service charge.'],
                [picked('type')?.value === '1' && !v('amount'), 'Please enter the service amount.'],
                [parseFloat(v('amount')) >= 10000, 'Please enter an amount less than 10,000.'],
                [!picked('service_duration') && !v('service_duration_val'), 'Please select the service duration.'],
                [!picked('concurrent_slots') && !v('concurrent_slots_val'), 'Please select the concurrent slots.'],
                [v('start_date') && v('end_date') && v('end_date') < v('start_date'), 'The end date must be on or after the start date.'],
                [$('allow_reminder').checked && !$('allowReminderDiv').classList.contains('hidden') && !v('reminder_in_days'), 'Please enter the reminder days.'],
            ];
            const failed = checks.find(([bad]) => bad);
            if (failed) {
                e.preventDefault();
                document.querySelector('[data-tab="setting"]').click();
                Swal.fire({ icon: 'error', title: failed[1], confirmButtonColor: '#0070D5' });
            }
        });
    })();
</script>
@if ($editing)
<script>
    /* Schedule: weekly hours (the hidden grid checkboxes stay the source of truth) + date-specific hours,
       from pharmacy-service edit upstream. */
    $(function () {
        const DOW = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
        const DOW_FULL = {SUN: 'Sunday', MON: 'Monday', TUE: 'Tuesday', WED: 'Wednesday', THU: 'Thursday', FRI: 'Friday', SAT: 'Saturday'};
        const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        const duration = parseInt($('#time_slots_table').data('duration')) || 30;
        let saved = {};
        try { saved = JSON.parse($('#date_slots').val() || '{}'); } catch (e) { saved = {}; }
        const overrides = Object.assign({}, saved); // {'Y-m-d': ['H:i', ...]}
        const wk = {};
        const $grid = $('#schGrid'), $cal = $('#schCal');
        const today = new Date(); today.setHours(0, 0, 0, 0);
        let view = new Date(today.getFullYear(), today.getMonth(), 1);
        let pickView = new Date(view), picked = [], hm = null, copyFrom = null;

        const has = (o, k) => Object.prototype.hasOwnProperty.call(o, k);
        const ymd = d => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        const parseYmd = k => { const p = k.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); };
        const toMin = t => { const p = t.split(':'); return parseInt(p[0]) * 60 + parseInt(p[1]); };
        const fmtMin = m => { m = m % 1440; const h = Math.floor(m / 60); return ((h % 12) || 12) + ':' + String(m % 60).padStart(2, '0') + (h >= 12 ? 'pm' : 'am'); };
        const longDate = d => d.toLocaleDateString('en-GB', {weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'});

        const ICON_REPEAT = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>';
        const ICON_DATE = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>';
        const ICON_COPY = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>';
        const ICON_EDIT = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>';
        const ICON_TRASH = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>';

        /* ---- Slot helpers (read the hidden weekly grid) ---- */
        function weekly(dow) {
            const available = [], checked = [];
            $('#time_slots_table input.time-checkbox').each(function () {
                const m = this.name.match(/^time_slots\[(\w+)\]\[(.+)\]$/);
                if (!m || m[1] !== dow) return;
                if (!this.disabled) available.push(m[2]);
                if (this.checked && !this.disabled) checked.push(m[2]);
            });
            available.sort(); checked.sort();
            return {available: available, checked: checked};
        }
        const avail = dow => weekly(dow).available;
        function availUnion(dows) {
            const set = {};
            dows.forEach(d => avail(d).forEach(t => { set[t] = 1; }));
            return Object.keys(set).sort();
        }
        /* Every possible slot start of the day: date-specific hours may be set even on a day the pharmacy is closed. */
        function dayTimes() {
            const out = [];
            for (let m = 0; m + duration <= 1440; m += duration) out.push(String(Math.floor(m / 60)).padStart(2, '0') + ':' + String(m % 60).padStart(2, '0'));
            return out;
        }
        function intervalsOf(slots) {
            const out = []; let cur = null;
            slots.slice().sort().forEach(t => {
                const m = toMin(t);
                if (cur && m === cur.e) cur.e = m + duration;
                else { cur = {s: m, e: m + duration}; out.push(cur); }
            });
            return out;
        }
        function slotsFromTimes(times, list) {
            return times.filter(t => { const m = toMin(t); return list.some(i => i.s <= m && m + duration <= i.e); });
        }
        function slotsOf(dow, list) { return slotsFromTimes(avail(dow), list); }
        function effective(date) {
            const key = ymd(date);
            if (has(overrides, key)) return {slots: overrides[key], custom: true};
            return {slots: weekly(DOW[date.getDay()]).checked, custom: false};
        }
        const textOf = slots => intervalsOf(slots).map(i => fmtMin(i.s) + ' – ' + fmtMin(i.e));
        const syncHidden = () => $('#date_slots').val(JSON.stringify(overrides));

        function loadWeekly() { DOW.forEach(d => { wk[d] = intervalsOf(weekly(d).checked); }); }
        function commitWeekly(d) {
            const slots = slotsOf(d, wk[d]);
            $('#time_slots_table input.daywise_' + d).each(function () {
                if (!this.disabled) this.checked = slots.indexOf(this.name.match(/\]\[(.+)\]$/)[1]) > -1;
            });
        }

        /* ---- Interval rows shared by the weekly list and the hours modal ---- */
        function rowsHtml(times, list, withCopy) {
            const opt = (v, sel) => '<option value="' + v + '"' + (sel ? ' selected' : '') + '>' + fmtMin(v) + '</option>';
            if (!list.length) {
                return '<span class="sch-un">Unavailable <button type="button" class="sch-ib" data-a="add" title="Add hours">+</button></span>';
            }
            return list.map((iv, i) => {
                const starts = times.map(t => toMin(t)).map(m => opt(m, m === iv.s)).join('');
                const ends = times.map(t => toMin(t) + duration).filter(m => m > iv.s).map(m => opt(m, m === iv.e)).join('');
                return '<div class="sch-row" data-i="' + i + '"><select class="sch-s">' + starts + '</select><span>-</span><select class="sch-e">' + ends + '</select>' +
                    '<button type="button" class="sch-ib" data-a="rm" title="Remove">&times;</button>' +
                    (i === list.length - 1 ? '<button type="button" class="sch-ib" data-a="add" title="Add hours">+</button>' : '') +
                    (withCopy && i === 0 ? '<button type="button" class="sch-ib" data-a="copy" title="Copy times to...">' + ICON_COPY + '</button>' : '') + '</div>';
            }).join('');
        }
        function newInterval(times, list) {
            const covered = m => list.some(i => i.s <= m && m + duration <= i.e);
            const free = times.map(toMin).filter(m => !covered(m));
            if (!free.length) return null;
            let e = free[0] + duration;
            while (free.indexOf(e) > -1) e += duration;
            return {s: free[0], e: e};
        }
        function rowAction(times, list, $el, action) {
            const i = $el.closest('.sch-row').data('i');
            if (action === 'rm') { list.splice(i, 1); return true; }
            if (action === 'add') { const n = newInterval(times, list); if (!n) return false; list.push(n); return true; }
            if (action === 's') {
                list[i].s = parseInt($el.val());
                if (list[i].e <= list[i].s) list[i].e = list[i].s + duration;
                return true;
            }
            if (action === 'e') { list[i].e = parseInt($el.val()); return true; }
            return false;
        }

        /* ---- Weekly hours (list view) ---- */
        function renderWeekly() {
            $('#schWeekly').html(DOW.map(d => {
                const times = avail(d);
                const inner = times.length ? rowsHtml(times, wk[d], true) : '<span class="sch-un">Closed</span>';
                return '<div class="sch-day" data-dow="' + d + '"><span class="sch-letter" title="' + DOW_FULL[d] + '">' + DOW_FULL[d].charAt(0) + '</span><div class="sch-rows">' + inner + '</div></div>';
            }).join(''));
        }
        function weeklyAct($el, action) {
            const d = $el.closest('.sch-day').data('dow');
            if (action === 'copy') { openCopy($el, d); return; }
            if (rowAction(avail(d), wk[d], $el, action)) { commitWeekly(d); renderAll(); }
        }
        $('#schWeekly').on('click', 'button[data-a]', function () { weeklyAct($(this), $(this).data('a')); });
        $('#schWeekly').on('change', 'select', function () { weeklyAct($(this), $(this).hasClass('sch-s') ? 's' : 'e'); });

        function openCopy($btn, from) {
            copyFrom = from;
            const $col = $('#schCopy').parent();
            $('#schCopy').html('<h5>Copy times to</h5>' + DOW.map(d =>
                '<label><input type="checkbox" value="' + d + '"' + (d === from ? ' checked disabled' : '') + '> ' + DOW_FULL[d] + '</label>').join('') +
                '<button type="button" class="sch-btn" id="schCopyApply">Apply</button>')
                .css({top: $btn.offset().top - $col.offset().top + 34, left: Math.max(0, $btn.offset().left - $col.offset().left - 100)}).show();
        }
        $('#schCopy').on('click', '#schCopyApply', function () {
            $('#schCopy input:checked:not(:disabled)').each(function () {
                wk[this.value] = wk[copyFrom].map(i => ({s: i.s, e: i.e}));
                commitWeekly(this.value);
            });
            $('#schCopy').hide(); renderAll();
        });

        /* ---- Date-specific hours (list view) ---- */
        function renderDates() {
            const keys = Object.keys(overrides).sort();
            $('#schDates').html(keys.length ? keys.map(k => {
                const t = textOf(overrides[k]);
                return '<div class="sch-drow" data-date="' + k + '"><span class="sch-dd">' + parseYmd(k).toLocaleDateString('en-GB', {weekday: 'short', day: 'numeric', month: 'short', year: 'numeric'}) + '</span>' +
                    '<span class="sch-dt' + (t.length ? '' : ' off') + '">' + (t.length ? t.join('<br>') : 'Unavailable') + '</span>' +
                    '<button type="button" class="sch-ib" data-a="edit" title="Edit">' + ICON_EDIT + '</button>' +
                    '<button type="button" class="sch-ib" data-a="del" title="Remove">' + ICON_TRASH + '</button></div>';
            }).join('') : '<p class="sch-sub">No date-specific hours set.</p>');
        }
        $('#schDates').on('click', 'button[data-a]', function () {
            const key = $(this).closest('.sch-drow').data('date');
            if ($(this).data('a') === 'del') { delete overrides[key]; syncHidden(); renderAll(); }
            else editDate(parseYmd(key));
        });

        /* ---- Hours editor modal ---- */
        function openHours(cfg) {
            hm = {dows: cfg.dows, times: cfg.times || null, list: cfg.list.map(i => ({s: i.s, e: i.e})), apply: cfg.apply, reset: cfg.reset || null};
            $('#schHTitle').text(cfg.title);
            $('#schHSub').text(cfg.sub || '');
            $('#schReset').toggle(!!cfg.reset);
            renderHours();
            $('#schHoursModal').addClass('open');
        }
        function renderHours() {
            const times = hm.times || availUnion(hm.dows);
            $('#schHRows').html(times.length ? '<div class="sch-rows">' + rowsHtml(times, hm.list, false) + '</div>'
                : '<p class="sch-sub">The pharmacy has no opening hours on this day, so no slots can be set.</p>');
        }
        function hoursAct($el, action) {
            if (rowAction(hm.times || availUnion(hm.dows), hm.list, $el, action)) renderHours();
        }
        $('#schHRows').on('click', 'button[data-a]', function () { hoursAct($(this), $(this).data('a')); });
        $('#schHRows').on('change', 'select', function () { hoursAct($(this), $(this).hasClass('sch-s') ? 's' : 'e'); });
        $('#schHCancel').on('click', () => $('#schHoursModal').removeClass('open'));
        $('#schHApply').on('click', function () { hm.apply(hm.list); $('#schHoursModal').removeClass('open'); syncHidden(); renderAll(); });
        $('#schReset').on('click', function () { hm.reset(); $('#schHoursModal').removeClass('open'); syncHidden(); renderAll(); });

        function editDate(date) {
            const key = ymd(date), dow = DOW[date.getDay()];
            openHours({
                title: 'Edit ' + longDate(date), sub: 'Applies to this date only and is not changed by the weekly hours.', dows: [dow], times: dayTimes(),
                list: intervalsOf(effective(date).slots),
                apply: list => { overrides[key] = slotsFromTimes(dayTimes(), list); },
                reset: has(overrides, key) ? () => { delete overrides[key]; } : null
            });
        }
        function editWeekday(dow) {
            openHours({
                title: 'Edit all ' + DOW_FULL[dow] + 's', sub: 'Applies to every ' + DOW_FULL[dow] + ' that has no specific hours. Click Save afterwards.', dows: [dow],
                list: wk[dow], apply: list => { wk[dow] = list; commitWeekly(dow); }
            });
        }

        /* ---- Select date(s) modal ---- */
        function renderPick() {
            $('#schPickMonth').text(MONTHS[pickView.getMonth()] + ' ' + pickView.getFullYear());
            $('#schPickPrev').prop('disabled', pickView.getFullYear() === today.getFullYear() && pickView.getMonth() === today.getMonth());
            let html = DOW.map(d => '<span class="h">' + d + '</span>').join('');
            for (let i = 0; i < pickView.getDay(); i++) html += '<span></span>';
            const last = new Date(pickView.getFullYear(), pickView.getMonth() + 1, 0).getDate();
            for (let n = 1; n <= last; n++) {
                const d = new Date(pickView.getFullYear(), pickView.getMonth(), n), k = ymd(d);
                html += '<button type="button" class="sch-pd' + (d < today ? ' dis' : '') + (picked.indexOf(k) > -1 ? ' sel' : '') + (d.getTime() === today.getTime() ? ' tod' : '') + '" data-date="' + k + '">' + n + '</button>';
            }
            $('#schPickGrid').html(html);
            $('#schPickApply').prop('disabled', !picked.length);
        }
        $('#schAddDate').on('click', function () { picked = []; pickView = new Date(today.getFullYear(), today.getMonth(), 1); renderPick(); $('#schPickModal').addClass('open'); });
        $('#schPickGrid').on('click', '.sch-pd:not(.dis)', function () {
            const k = $(this).data('date'), i = picked.indexOf(k);
            if (i > -1) picked.splice(i, 1); else picked.push(k);
            renderPick();
        });
        $('#schPickPrev').on('click', function () { pickView = new Date(pickView.getFullYear(), pickView.getMonth() - 1, 1); renderPick(); });
        $('#schPickNext').on('click', function () { pickView = new Date(pickView.getFullYear(), pickView.getMonth() + 1, 1); renderPick(); });
        $('#schPickCancel').on('click', () => $('#schPickModal').removeClass('open'));
        $('#schPickApply').on('click', function () {
            const dates = picked.slice().sort(), dows = [...new Set(dates.map(k => DOW[parseYmd(k).getDay()]))];
            $('#schPickModal').removeClass('open');
            let list = intervalsOf(effective(parseYmd(dates[0])).slots);
            if (!list.length && !(dates.length === 1 && has(overrides, dates[0]))) list = intervalsOf(avail(dows[0]));
            openHours({
                title: dates.length === 1 ? 'Set hours for ' + longDate(parseYmd(dates[0])) : 'Set hours for ' + dates.length + ' dates',
                sub: 'These hours apply to the selected date(s) only and are not changed by the weekly hours.', dows: dows, times: dayTimes(), list: list,
                apply: l => dates.forEach(k => { overrides[k] = slotsFromTimes(dayTimes(), l); })
            });
        });

        /* ---- Calendar view ---- */
        function closePop() { $cal.find('.sch-pop, .sch-pop-tip').remove(); $grid.find('.sch-selected').removeClass('sch-selected'); }
        function renderCal() {
            closePop();
            $('#schMonth').text(MONTHS[view.getMonth()] + ' ' + view.getFullYear());
            $('#schPrev').prop('disabled', view.getFullYear() === today.getFullYear() && view.getMonth() === today.getMonth());
            let html = DOW.map(d => '<div class="sch-dow">' + d + '</div>').join('');
            const first = new Date(view.getFullYear(), view.getMonth(), 1);
            const start = new Date(first); start.setDate(1 - first.getDay());
            const weeks = Math.ceil((first.getDay() + new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate()) / 7);
            for (let i = 0; i < weeks * 7; i++) {
                const d = new Date(start); d.setDate(start.getDate() + i);
                const outside = d.getMonth() !== view.getMonth(), past = d < today;
                const e = effective(d), t = textOf(e.slots);
                const cls = 'sch-cell' + (outside ? ' sch-outside' : '') + (past ? ' sch-past' : '') + (d.getTime() === today.getTime() ? ' sch-today' : '');
                html += '<div class="' + cls + '" data-date="' + ymd(d) + '"><span class="sch-num">' + d.getDate() + '</span>' +
                    (!past ? '<span class="sch-ico' + (e.custom ? ' sch-custom' : '') + '">' + (e.custom ? ICON_DATE : ICON_REPEAT) + '</span>' : '') +
                    '<div class="sch-hours' + (t.length ? '' : ' sch-off') + '">' + (t.length ? t.join('<br>') : 'Unavailable') + '</div></div>';
            }
            $grid.html(html);
        }
        $grid.on('click', '.sch-cell', function () {
            if ($(this).hasClass('sch-past')) return;
            const key = $(this).data('date'), date = parseYmd(key), dow = DOW[date.getDay()];
            closePop();
            $(this).addClass('sch-selected');
            const off = $(this).position();
            const $pop = $('<div class="sch-pop"><button type="button" data-act="date">' + ICON_DATE + ' Edit <b>date</b></button>' +
                '<button type="button" data-act="day">' + ICON_REPEAT + ' Edit <b>all ' + DOW_FULL[dow] + 's</b></button></div>');
            const $tip = $('<div class="sch-pop-tip">' + (has(overrides, key) ? 'This date has its own hours' : 'Your availability for this day repeats weekly') + '</div>');
            const top = off.top + $cal.scrollTop() + 34, left = Math.min(off.left + $cal.scrollLeft() + 40, $cal.prop('scrollWidth') - 200);
            $tip.css({top: top - 28, left: left}); $pop.css({top: top, left: left});
            $cal.append($tip, $pop);
            $pop.on('click', 'button', function (ev) {
                ev.stopPropagation(); closePop();
                if ($(this).data('act') === 'date') editDate(date); else editWeekday(dow);
            });
            return false;
        });
        $('#schPrev').on('click', function () { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); renderCal(); });
        $('#schNext').on('click', function () { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); renderCal(); });

        /* ---- Wiring ---- */
        function renderAll() {
            renderWeekly(); renderDates();
            if ($('#schCalendarView').css('display') !== 'none') renderCal();
        }
        $(document).on('click', function (ev) {
            if (!$(ev.target).closest('.sch-pop').length) closePop();
            if (!$(ev.target).closest('#schCopy, [data-a=copy]').length) $('#schCopy').hide();
        });
        $(document).on('keydown', function (ev) { if (ev.key === 'Escape') { closePop(); $('#schCopy').hide(); $('.sch-modal').removeClass('open'); } });
        $('.sch-modal').on('click', function (ev) { if (ev.target === this) $(this).removeClass('open'); });
        $('#schViewToggle').on('click', 'button', function () {
            const cal = $(this).data('view') === 'calendar';
            $('#schViewToggle button').removeClass('active'); $(this).addClass('active');
            $('#schListView').toggle(!cal); $('#schCalendarView').toggle(cal);
            renderAll();
        });

        $('#serviceForm').on('submit', syncHidden);
        loadWeekly(); syncHidden(); renderAll();
    });
</script>
@endif
@endpush

@php
    use App\Support\Ip;

    $field = 'transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 px-4 py-2';
    $ipLists = [
        ['id' => 'ip-request-popup', 'title' => 'IP Consultation', 'rows' => Ip::outstanding(), 'empty' => 'No consultation requests'],
        ['id' => 'ip-completed-popup', 'title' => 'Completed IP Consultation', 'rows' => Ip::completed(), 'empty' => 'No completed consultations'],
    ];
@endphp

@foreach ($ipLists as $list)
    <x-pharmacy.popup :id="$list['id']" box="max-w-[90%] p-7-- pt-7 rounded-[36px]">
        <div class="p-6 bg-white rounded-3xl h-full flex flex-col max-h-[80vh] h-[1000px] min-h-[500px] pt-0">
            <div class="flex items-center justify-between gap-2 mb-3 px-[52px]">
                <h2 class="text-twilight-blue font-bold text-sm">{{ $list['title'] }}</h2>
                <div class="select-type-2 shrink-0 relative flex items-center">
                    <select>{!! $periods('This Week') !!}</select>
                    <label class="text-grayish-blue text-xs leading-none font-medium cursor-pointer inline-flex items-center ps-2" onclick="printPopupTable(this)">
                        @include('pharmacy.partials.print-icon', ['uid' => $list['id']])
                    </label>
                </div>
            </div>
            <div class="overflow-auto theme-scroll px-[52px] mb-5">
                @include('pharmacy.partials.ip.consultation-table', ['rows' => $list['rows'], 'empty' => $list['empty']])
            </div>
        </div>
    </x-pharmacy.popup>
@endforeach

@foreach (Ip::requests() as $c)
    @if ($c['status'] === Ip::REQUESTED)
        @include('pharmacy.partials.ip.request-popup', ['c' => $c])
    @elseif ($c['status'] !== Ip::UNDER_REVIEW)
        @include('pharmacy.partials.ip.summary-popup', ['c' => $c])
    @endif
@endforeach

{{-- #startConsultation / #continueConsultation upstream: the prescriber's
     GPhC number and PIN before the consultation opens. --}}
<div data-tw-backdrop="static" aria-hidden="true" tabindex="-1" id="ipGateModal"
    class="modal group bg-black/60 transition-[visibility,opacity] w-screen h-screen fixed right-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] flex justify-center items-center z-[1500]">
    <div class="w-[90vw] max-w-[450px] flex flex-col">
        <div class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-8 py-3 rounded-t flex items-center relative">
            <a class="bg-white text-darkBlue w-10 h-10 rounded-full absolute -right-4 -top-4 flex justify-center items-center cursor-pointer" data-tw-dismiss="modal">
                <i data-lucide="x" class="stroke-2 w-6 h-6"></i>
            </a>
            <h2 class="text-white text-xl font-medium text-center grow" id="ipGateTitle">Start Consultation</h2>
        </div>
        <div class="bg-white px-4 py-5">
            <input type="hidden" id="ipGateConsultationId" value="">
            <input type="hidden" id="ipGateMode" value="start">
            <label class="inline-block font-semibold" for="ipGphcNumber">Enter GPhC Number</label>
            {{-- Prefilled with the first demo prescriber, as the browser's saved details fill it in. --}}
            <input id="ipGphcNumber" type="text" autocomplete="off" placeholder="Enter GPhC Number" value="{{ Ip::prescribers()[0]['gphc_number'] }}"
                class="{{ $field }} mt-1 mb-4">
            <label class="inline-block font-semibold" for="ipPinNumber">Enter Pin Number</label>
            <div class="flex mt-1">
                <input id="ipPinNumber" type="password" autocomplete="one-time-code" maxlength="6" placeholder="Enter Pin Number" value="{{ Ip::DEMO_PIN }}"
                    class="{{ $field }} rounded-r-none" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                <button type="button" class="flex items-center px-3 bg-slate-100 border border-slate-200 border-l-0 rounded-r-md text-slate-600" onclick="toggleIpPin(this)" aria-label="Show PIN">
                    <i data-lucide="eye-off" class="h-4 w-4"></i>
                </button>
            </div>
        </div>
        <div class="rounded-b-lg overflow-hidden" style="background: linear-gradient(180deg, white, transparent);">
            <div class="text-right py-3 px-2 rounded-lg border border-blue flex justify-between bg-white">
                <button type="button" data-tw-dismiss="modal"
                    class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer bg-white border-lightBlue text-lightBlue w-28">Cancel</button>
                <button type="button" onclick="submitIpGate()" id="ipGateSubmit"
                    class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white ml-auto">Start Consultation</button>
            </div>
        </div>
    </div>
</div>
@include('pharmacy.partials.pgd.loader', ['id' => 'ipStartLoader'])

@push('scripts')
<script>
(function () {
    const validateUrl = @json(route('pharmacy-portal.ip-service.validate'));
    const consultationUrl = @json(route('pharmacy-portal.ip-service-consultation'));
    const warn = (title) => Swal.fire({ title, icon: 'warning', confirmButtonColor: '#3085d6', confirmButtonText: 'OK' });

    window.openIpGate = function (id, mode) {
        document.getElementById('ipGateConsultationId').value = id;
        document.getElementById('ipGateMode').value = mode;
        document.getElementById('ipGateTitle').textContent = mode === 'start' ? 'Start Consultation' : 'Continue Consultation';
        document.getElementById('ipGateSubmit').textContent = mode === 'start' ? 'Start Consultation' : 'Continue to Consultation';
        document.querySelectorAll('[data-popup]:not(.hidden)').forEach((popup) => closePopup(popup));
        showModal('#ipGateModal');
    };

    window.toggleIpPin = function (toggle) {
        const pin = document.getElementById('ipPinNumber');
        pin.type = pin.type === 'password' ? 'text' : 'password';
        toggle.innerHTML = `<i data-lucide="${pin.type === 'password' ? 'eye-off' : 'eye'}" class="h-4 w-4"></i>`;
        if (window.lucide) { lucide.createIcons(); }
    };

    window.submitIpGate = async function () {
        const consultationId = document.getElementById('ipGateConsultationId').value;
        const mode = document.getElementById('ipGateMode').value;
        const gphcNumber = document.getElementById('ipGphcNumber').value.trim();
        const pinNumber = document.getElementById('ipPinNumber').value.trim();
        if (!gphcNumber) { warn('Please enter GPhC number.'); return; }
        if (!pinNumber) { warn('Please enter pin number.'); return; }

        const response = await fetch(validateUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ gphcNumber, pinNumber, consultationId, mode }),
        });
        const data = await response.json();
        if (!data.validate) { warn(data.message || 'Invalid GPhC or PIN.'); return; }

        hideModal('#ipGateModal');
        document.getElementById('ipStartLoader').classList.remove('rx-hidden');
        window.location.href = `${consultationUrl}?ip_consultation_service=${consultationId}&clinician=${data.clinicianId}`;
    };

    @if ($completedId = session('ip_completed'))
        @php $completed = Ip::find($completedId); @endphp
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                title: @json($completed['status'] === Ip::AWAITING_DISPENSE ? 'Prescription sent' : 'Consultation cancelled'),
                text: @json($completed['status'] === Ip::AWAITING_DISPENSE
                    ? 'Sent to '.$completed['pharmacy']['name'].' to dispense.'
                    : 'The consultation has been cancelled.'),
                icon: 'success', confirmButtonColor: '#3085d6', confirmButtonText: 'View summary',
            }).then(() => openPopup('ip-summary-{{ $completedId }}'));
        });
    @endif
})();
</script>
@endpush

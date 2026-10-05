@php
    // pgd-consultation-data.blade.php: #startNewConsultation. Clinicians are
    // the patient's pharmacy's pgdClinicians; picking one loads its PGDs
    // (fetch-clinician-pgd), and the PIN is checked (validate-clinician)
    // before opening pgd-consultation.
    $field = 'transition duration-200 ease-in-out w-full text-sm border-[var(--theme-color)] shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40';
    $label = 'inline-block font-semibold';
@endphp
<div data-tw-backdrop="static" aria-hidden="true" tabindex="-1" id="startNewConsultation"
    class="modal group bg-black/60 transition-[visibility,opacity] w-screen h-screen fixed right-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] flex justify-center items-center modal-overlap overflow-y-auto z-[1500]">
    <div class="w-[90vw] max-w-[450px] flex flex-col">
        <!-- heading block  -->
        <div class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-8 py-3 rounded-t flex items-center relative">
            <a class="bg-white text-darkBlue w-10 h-10 rounded-full absolute -right-4 -top-4 flex justify-center items-center cursor-pointer" data-tw-dismiss="modal" onclick="resetPgdStart()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x stroke-2 w-6 h-6"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
            </a>
            <h2 class="text-white text-xl font-medium text-center grow">New Consultation</h2>
        </div>
        <div class="bg-white">
            <div class="px-2.5 py-3 min-h-[180px] flex flex-col">
                <input type="hidden" id="clinician_id" value="">
                <div class="mb-6">
                    <label class="{{ $label }} mb-2">Select Clinician</label>
                    <div class="preview relative">
                        <div class="w-full text-slate-500 relative">
                            <input type="text" id="clinician_search" placeholder="Search clinician..." autocomplete="new-password"
                                class="{{ $field }} intro-x block w-full px-3 py-2" />
                            <ul id="clinician_suggestions" class="absolute z-[100] w-full bg-white border border-[var(--theme-color)] rounded-md shadow-lg max-h-48 overflow-y-auto hidden mt-1"></ul>
                        </div>
                    </div>

                    <label class="{{ $label }} mt-3">Select Condition</label>
                    <div class="preview relative">
                        <div class="w-full text-slate-500">
                            <select id="condition" class="{{ $field }} block w-full px-3 py-2 pr-8">
                                <option value="">Select condition</option>
                            </select>
                        </div>
                    </div>

                    <label class="{{ $label }} mt-3">Enter Pin</label>
                    <div class="preview relative">
                        <div class="w-full text-slate-500">
                            <div class="inputGroup mt-1">
                                <div class="flex group input-group">
                                    {{-- Prefilled the way the browser's saved PIN fills it in the walkthrough. --}}
                                    <input id="pin_number" autocomplete="one-time-code" maxLength="6" type="password" placeholder="Enter Pin" value="{{ \App\Support\Pgd::DEMO_PIN }}"
                                        class="{{ $field }} group-[.input-group]:rounded-none group-[.input-group]:first:rounded-l group-[.input-group]:z-10 px-4 py-2"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                    <div class="flex items-center py-2 px-3 bg-slate-100 border shadow-sm border-[var(--theme-color)] text-slate-600 group-[.input-group]:rounded-none group-[.input-group]:last:rounded-r cursor-pointer" onclick="togglePgdPin(this)">
                                        <i data-lucide="eye-off" class="stroke-1.5 mr-1 h-4 w-4"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rounded-b-lg overflow-hidden" style="background: linear-gradient(180deg, white, transparent);">
            <div class="mt-auto text-right py-3 px-2 rounded-lg border border-blue flex justify-between bg-white">
                <button type="button" data-tw-dismiss="modal" onclick="resetPgdStart()"
                    class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer bg-white border-lightBlue text-lightBlue w-28">Cancel</button>
                <button type="button" onclick="startPgdConsultation({{ $patient['id'] }})"
                    class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white ml-auto">Start Consultation</button>
            </div>
        </div>
    </div>
</div>
@include('pharmacy.partials.pgd.loader', ['id' => 'pgdStartLoader'])

@push('scripts')
<script>
(function () {
    const clinicianData = @json(\App\Support\Pgd::pharmacyClinicians($patient['pharmacy_id']));
    const conditions = @json(\App\Support\Pgd::clinicianConditions());
    const consultationUrl = @json(route('pharmacy-portal.pgd-consultation'));
    const demoPin = @json(\App\Support\Pgd::DEMO_PIN);
    const clinicians = Object.entries(clinicianData).map(([id, label]) => ({ id, label }));
    const searchInput = document.getElementById('clinician_search');
    const hiddenInput = document.getElementById('clinician_id');
    const suggestionBox = document.getElementById('clinician_suggestions');
    const condition = document.getElementById('condition');
    const warn = (title) => Swal.fire({ title, icon: 'warning', confirmButtonColor: '#3085d6', confirmButtonText: 'OK' });

    function renderSuggestions(filtered) {
        suggestionBox.innerHTML = '';
        if (filtered.length === 0) {
            suggestionBox.innerHTML = '<li class="px-4 py-2 text-slate-400 text-sm">No clinicians found</li>';
            suggestionBox.classList.remove('hidden');
            return;
        }
        filtered.forEach(({ id, label }) => {
            const li = document.createElement('li');
            li.textContent = label;
            li.className = 'px-4 py-2 text-sm cursor-pointer hover:bg-gradient-to-t from-[#002B56] to-[#0070D5] hover:text-white';
            li.addEventListener('mousedown', () => selectClinician(id, label));
            suggestionBox.appendChild(li);
        });
        suggestionBox.classList.remove('hidden');
    }

    // loadClinicianConditions(): the clinician's PGDs.
    function loadConditions(id) {
        condition.innerHTML = '<option value="">Select condition</option>';
        const list = conditions[id] || [];
        if (list.length === 0) {
            condition.insertAdjacentHTML('beforeend', '<option value="" disabled>No conditions available</option>');
        }
        list.forEach((c) => condition.add(new Option(c.product_name, c.id)));
    }

    function selectClinician(id, label) {
        searchInput.value = label;
        hiddenInput.value = id;
        suggestionBox.classList.add('hidden');
        loadConditions(id);
    }

    const filter = () => {
        const q = searchInput.value.trim().toLowerCase();
        renderSuggestions(clinicians.filter((c) => c.label.toLowerCase().includes(q)));
    };
    searchInput.addEventListener('focus', filter);
    searchInput.addEventListener('input', () => { hiddenInput.value = ''; loadConditions(null); filter(); });
    searchInput.addEventListener('blur', () => setTimeout(() => suggestionBox.classList.add('hidden'), 100));

    window.resetPgdStart = function () {
        searchInput.value = '';
        hiddenInput.value = '';
        loadConditions(null);
    };

    window.togglePgdPin = function (toggle) {
        const pin = document.getElementById('pin_number');
        pin.type = pin.type === 'password' ? 'text' : 'password';
        toggle.innerHTML = `<i data-lucide="${pin.type === 'password' ? 'eye-off' : 'eye'}" class="stroke-1.5 mr-1 h-4 w-4"></i>`;
        if (window.lucide) { lucide.createIcons(); }
    };

    window.startPgdConsultation = function (patientId) {
        const clinicianId = hiddenInput.value;
        const conditionId = condition.value;
        const pin = document.getElementById('pin_number').value;
        if (!clinicianId) { warn('Please select clinician.'); return; }
        if (!conditionId) { warn('Please select condition.'); return; }
        if (!pin) { warn('Please enter pin.'); return; }
        if (pin !== demoPin) { warn('Please enter correct pin.'); return; }
        hideModal('#startNewConsultation');
        document.getElementById('pgdStartLoader').classList.remove('rx-hidden');
        window.location.href = `${consultationUrl}?patient_id=${patientId}&clinician=${clinicianId}&pgd_id=${conditionId}`;
    };
})();
</script>
@endpush

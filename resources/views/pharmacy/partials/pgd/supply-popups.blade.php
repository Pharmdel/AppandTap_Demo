@php
    // livewire/admin/pgd-consultation/index.blade.php: the Vaccine and
    // Prescription popups (also opened from the summary's "Administer
    // Vaccine" / "Supply Medication"). Upstream savePrescription stores both
    // as one IpConsultationRequest and returns to the patient's summary.
    $input = 'transition duration-200 ease-in-out w-full text-sm border-[var(--theme-color)] shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 block px-4 py-3';
    $rowInput = 'w-full px-4 py-2.5 text-sm border rounded-lg bg-white focus:outline-none focus:ring-2 transition-all placeholder:text-gray-400 border-[var(--theme-color)] focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40';
    $rowLabel = 'block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wide';
    $closeIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x stroke-2 w-6 h-6"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>';
@endphp

{{-- Vaccine --}}
<section id="pgdVaccinePopup" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[99]">
        <div class="bg-white rounded-lg shadow-lg w-[50vw] max-w-[600px] relative question_form h-fit flex flex-col">
            <a class="bg-white text-[#013464] w-10 h-10 rounded-full absolute -right-4 -top-4 flex justify-center items-center cursor-pointer shadow-md z-[100]" onclick="closePgdVaccine()">{!! $closeIcon !!}</a>
            <div class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-8 py-4 rounded-t-md">
                <h2 class="text-white text-2xl font-semibold text-center">Vaccine</h2>
            </div>
            <div class="p-8 space-y-6" data-vaccine-form>
                <div class="space-y-1.5 focus-within:text-[#0070D5] group transition-all">
                    <label class="text-sm font-semibold text-[#454646]">Vaccine</label>
                    <input type="text" class="{{ $input }}" placeholder="Enter vaccine (e.g., Hepatitis A or Avaxim)..." data-vaccine="name">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5 focus-within:text-[#0070D5] transition-all">
                        <label class="text-sm font-semibold text-[#454646]">Batch Number</label>
                        <input type="text" class="{{ $input }}" placeholder="Enter batch number" data-vaccine="batch_number">
                    </div>
                    <div class="space-y-1.5 focus-within:text-[#0070D5] transition-all">
                        <label class="text-sm font-semibold text-[#454646]">Dose</label>
                        <input type="text" class="{{ $input }}" placeholder="e.g., 0.5ml" data-vaccine="dose">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5 focus-within:text-[#0070D5] transition-all">
                        <label class="text-sm font-semibold text-[#454646]">Route of administration</label>
                        <input type="text" class="{{ $input }}" placeholder="Route of administration (eg. IM)" data-vaccine="vaccineRouteOfAdministration">
                    </div>
                    <div class="space-y-1.5 focus-within:text-[#0070D5] transition-all">
                        <label class="text-sm font-semibold text-[#454646]">Route Site</label>
                        <input type="text" class="{{ $input }}" placeholder="Route site (eg. Left arm)" data-vaccine="vaccineRouteSite">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5 focus-within:text-[#0070D5] transition-all">
                        <label class="text-sm font-semibold text-[#454646]">Advice Given</label>
                        <input type="text" class="{{ $input }}" placeholder="Advice given " data-vaccine="vaccineAdviceGiven">
                    </div>
                    <div class="space-y-1.5 focus-within:text-[#0070D5] transition-all">
                        <label class="text-sm font-semibold text-[#454646]">Adverse Events</label>
                        <input type="text" class="{{ $input }}" placeholder="Adverse events" data-vaccine="vaccineAdverseEvents">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5 focus-within:text-[#0070D5] transition-all">
                        <label class="text-sm font-semibold text-[#454646]">Expiry Date</label>
                        <input type="date" class="{{ $input }}" placeholder="Select expiry date" data-vaccine="expiry_date" min="{{ now()->toDateString() }}">
                    </div>
                </div>
                <div class="flex items-center justify-between pt-4">
                    <button type="button" class="border border-[var(--theme-color)] text-[var(--theme-color)] px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-sm" onclick="closePgdVaccine()">Cancel</button>
                    <button type="button" class="bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 transition shadow-sm" onclick="submitPgdVaccine()">Administer Vaccine</button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Prescription --}}
<section id="pgdPrescriptionPopup" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[99]">
        <div class="bg-white rounded-xl shadow-2xl w-[55vw] max-w-4xl relative h-[85vh] flex flex-col">
            <a class="bg-white text-[#013464] w-10 h-10 rounded-full absolute -right-4 -top-4 flex justify-center items-center cursor-pointer shadow-md hover:scale-110 transition-transform" onclick="closePgdPrescription()">{!! $closeIcon !!}</a>
            <div class="bg-gradient-to-b from-[#0070D5] to-[#002B56] px-8 py-5 rounded-t-xl flex-shrink-0">
                <h2 class="text-white text-xl font-semibold text-center tracking-wide">Prescription</h2>
            </div>
            <div class="flex flex-1 overflow-hidden">
                <div class="flex-1 overflow-y-auto p-6 space-y-5 border-r border-gray-100">
                    <div class="space-y-5" data-medicine-rows></div>
                    <button type="button" onclick="addPgdMedicine()"
                        class="w-full flex items-center justify-center gap-2 py-3 border-2 border-dashed border-[var(--theme-color)] text-[var(--theme-color)] hover:bg-[var(--theme-color)]/5 rounded-xl text-sm font-medium transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><path d="M12 8v8M8 12h8" /></svg>
                        Add More Medicine
                    </button>
                </div>
                <div class="w-64 flex-shrink-0 p-6 flex flex-col gap-3 justify-start">
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-2">
                        <p class="text-xs text-[var(--theme-color)] font-semibold uppercase tracking-wide mb-1">Summary</p>
                        <p class="text-2xl font-bold text-[#002B56]" data-medicine-count>1</p>
                        <p class="text-xs text-gray-500" data-medicine-count-label>Medicine added</p>
                    </div>
                    <div class="flex flex-col gap-3 justify-start">
                        <button type="button" onclick="confirmPgdPrescription()"
                            class="w-full px-4 py-3 rounded-xl bg-gradient-to-b from-[#0070D5] to-[#002B56] text-white text-sm font-semibold hover:opacity-90 transition-opacity shadow-md text-center leading-tight">
                            Generate Prescription
                        </button>
                        <button type="button" onclick="closePgdPrescription()"
                            class="w-full px-4 py-3 rounded-xl border border-[var(--theme-color)] text-[var(--theme-color)] text-sm font-medium hover:bg-[var(--theme-color)]/5 transition-colors">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<template id="pgdMedicineRow">
    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 space-y-3" data-medicine-row>
        <div class="flex items-center justify-between mb-1">
            <span class="text-xs font-bold text-[var(--theme-color)] uppercase tracking-widest" data-medicine-number>Medicine #1</span>
            <button type="button" data-remove-medicine class="hidden flex items-center gap-1 text-xs text-red-400 hover:text-red-600 hover:bg-red-50 px-2 py-1 rounded-lg transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18" /><path d="M19 6l-1 14H6L5 6" /><path d="M8 6V4h8v2" /></svg>
                Remove
            </button>
        </div>
        <div>
            <label class="{{ $rowLabel }}">Medicine Name <span style="color:red;">*</span></label>
            <div class="relative" data-medicine-search>
                <div class="flex justify-end mb-1">
                    <button type="button" data-manual-on class="text-xs text-blue-500 hover:text-blue-700 hover:underline transition-colors">+ Enter manually</button>
                    <button type="button" data-manual-off class="hidden text-xs text-gray-400 hover:text-gray-600 hover:underline transition-colors">← Search instead</button>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400" data-search-icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </span>
                    <span class="hidden absolute inset-y-0 left-3 flex items-center pointer-events-none text-green-500" data-selected-icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                    <span class="hidden absolute inset-y-0 left-3 flex items-center pointer-events-none text-orange-400" data-manual-icon>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                    </span>
                    <input type="text" placeholder="Search medicine..." autocomplete="off" data-field="medicine_name"
                        class="w-full pl-9 pr-9 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 transition-all placeholder:text-gray-400 border-[var(--theme-color)] focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40" />
                    <button type="button" title="Clear selection" data-clear-medicine class="hidden absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-red-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
                <p class="hidden mt-1 text-xs text-red-500 flex items-center gap-1" data-error="medicine_name">Please select a medicine.</p>
                <div class="hidden absolute left-0 right-0 top-full mt-1 bg-white border border-gray-200 rounded-lg shadow-xl z-50 max-h-52 overflow-y-auto" data-medicine-results></div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="{{ $rowLabel }}">Dosage</label>
                <input type="text" placeholder="Take one daily." class="{{ $rowInput }}" data-field="dosage" />
                <p class="hidden mt-1 text-xs text-red-500 flex items-center gap-1" data-error="dosage">Please enter dosage.</p>
            </div>
            <div>
                <label class="{{ $rowLabel }}">Quantity</label>
                <input type="number" placeholder="e.g. 10" min="1" class="{{ $rowInput }}" data-field="quantity" />
                <p class="hidden mt-1 text-xs text-red-500 flex items-center gap-1" data-error="quantity">Please enter quantity.</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="{{ $rowLabel }}">Batch Number</label>
                <input type="text" placeholder="Enter batch number" class="{{ $rowInput }}" data-field="prescriptionBatchNumber" />
            </div>
            <div>
                <label class="{{ $rowLabel }}">Expiry Date</label>
                <input type="date" placeholder="Select expiry date" class="{{ $rowInput }}" data-field="prescriptionExpiryDate" min="{{ now()->toDateString() }}" />
            </div>
        </div>
    </div>
</template>

@push('scripts')
<script>
(function () {
    const medicines = @json(\App\Support\Pgd::medicines());
    const requestUrl = @json(route('pharmacy-portal.pgd-consultation.request', ['id' => '__ID__']));
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const state = { id: null, vaccine: null };
    const rows = () => document.querySelector('[data-medicine-rows]');
    const ukDate = (iso) => iso ? iso.split('-').reverse().join('/') : '';

    function renumber() {
        const all = rows().querySelectorAll('[data-medicine-row]');
        all.forEach((row, i) => {
            row.querySelector('[data-medicine-number]').textContent = `Medicine #${i + 1}`;
            row.querySelector('[data-remove-medicine]').classList.toggle('hidden', i === 0);
        });
        document.querySelector('[data-medicine-count]').textContent = all.length;
        document.querySelector('[data-medicine-count-label]').textContent = `${all.length === 1 ? 'Medicine' : 'Medicines'} added`;
    }

    function setSelected(row, name) {
        const input = row.querySelector('[data-field="medicine_name"]');
        input.value = name;
        input.readOnly = true;
        input.classList.add('bg-green-50', 'border-green-400', 'text-green-800', 'cursor-default');
        row.querySelector('[data-search-icon]').classList.add('hidden');
        row.querySelector('[data-selected-icon]').classList.remove('hidden');
        row.querySelector('[data-clear-medicine]').classList.remove('hidden');
        row.querySelector('[data-medicine-results]').classList.add('hidden');
        row.dataset.selected = '1';
    }

    function clearSelected(row) {
        const input = row.querySelector('[data-field="medicine_name"]');
        input.value = '';
        input.readOnly = false;
        input.classList.remove('bg-green-50', 'border-green-400', 'text-green-800', 'cursor-default');
        row.querySelector('[data-search-icon]').classList.toggle('hidden', row.dataset.manual === '1');
        row.querySelector('[data-selected-icon]').classList.add('hidden');
        row.querySelector('[data-clear-medicine]').classList.add('hidden');
        delete row.dataset.selected;
        input.focus();
    }

    function setManual(row, manual) {
        row.dataset.manual = manual ? '1' : '';
        clearSelected(row);
        const input = row.querySelector('[data-field="medicine_name"]');
        input.placeholder = manual ? 'Type medicine name...' : 'Search medicine...';
        input.classList.toggle('border-orange-400', manual);
        input.classList.toggle('bg-orange-50', manual);
        row.querySelector('[data-manual-on]').classList.toggle('hidden', manual);
        row.querySelector('[data-manual-off]').classList.toggle('hidden', !manual);
        row.querySelector('[data-search-icon]').classList.toggle('hidden', manual);
        row.querySelector('[data-manual-icon]').classList.toggle('hidden', !manual);
    }

    window.addPgdMedicine = function () {
        const row = document.getElementById('pgdMedicineRow').content.firstElementChild.cloneNode(true);
        const input = row.querySelector('[data-field="medicine_name"]');
        const results = row.querySelector('[data-medicine-results]');

        // searchMedicines(): Medicine::where('medicine_name', 'like', ...) once 2+ characters are typed.
        input.addEventListener('input', () => {
            if (row.dataset.manual === '1' || row.dataset.selected) { return; }
            const q = input.value.trim().toLowerCase();
            if (q.length < 2) { results.classList.add('hidden'); return; }
            const found = medicines.filter((m) => m.toLowerCase().includes(q));
            results.innerHTML = found.length
                ? found.map((m) => `<div class="flex items-center justify-between px-4 py-2.5 text-sm hover:bg-[#0070D5] hover:text-white cursor-pointer transition-colors group" data-pick><span class="font-medium"></span></div>`).join('')
                : '<div class="px-4 py-3 text-sm text-gray-400 text-center">No results found</div>';
            results.querySelectorAll('[data-pick]').forEach((el, i) => {
                el.querySelector('span').textContent = found[i];
                el.addEventListener('mousedown', (e) => { e.preventDefault(); setSelected(row, found[i]); });
            });
            results.classList.remove('hidden');
        });
        input.addEventListener('blur', () => setTimeout(() => results.classList.add('hidden'), 150));
        row.querySelector('[data-clear-medicine]').addEventListener('click', () => clearSelected(row));
        row.querySelector('[data-manual-on]').addEventListener('click', () => setManual(row, true));
        row.querySelector('[data-manual-off]').addEventListener('click', () => setManual(row, false));
        row.querySelector('[data-remove-medicine]').addEventListener('click', () => { row.remove(); renumber(); });

        rows().appendChild(row);
        renumber();
    };

    window.openPgdSupply = function (type, id) {
        state.id = id;
        if (type === 'vaccine') {
            document.querySelectorAll('[data-vaccine]').forEach((el) => { el.value = ''; });
            openPopup('pgdVaccinePopup');
        } else {
            rows().innerHTML = '';
            addPgdMedicine();
            openPopup('pgdPrescriptionPopup');
        }
    };

    window.closePgdVaccine = () => closePopup(document.getElementById('pgdVaccinePopup'));
    window.closePgdPrescription = () => closePopup(document.getElementById('pgdPrescriptionPopup'));

    async function saveRequest(prescription) {
        const response = await fetch(requestUrl.replace('__ID__', state.id), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ vaccine: state.vaccine, prescription }),
        });
        if (!response.ok) {
            Swal.fire({ title: 'Something went wrong. Please try again.', icon: 'warning', confirmButtonText: 'OK' });
            return;
        }
        document.getElementById('pgdLoader')?.classList.remove('rx-hidden');
        window.location.href = (await response.json()).summary_url;
    }
    window.pgdSupplyState = state;
    window.savePgdRequest = saveRequest;

    // submitVaccinePopup: the vaccine rides along with the prescription upstream; on
    // its own (from the summary) it's saved straight away.
    window.submitPgdVaccine = function () {
        const vaccine = {};
        document.querySelectorAll('[data-vaccine]').forEach((el) => {
            vaccine[el.dataset.vaccine] = el.dataset.vaccine === 'expiry_date' ? ukDate(el.value) : el.value.trim();
        });
        state.vaccine = Object.values(vaccine).some(Boolean) ? vaccine : null;
        closePgdVaccine();
        if (window.pgdVaccineSavesDirectly && state.vaccine) { saveRequest([]); }
    };

    // savePrescription validation messages, then confirmationPop().
    window.confirmPgdPrescription = function () {
        let valid = true;
        const prescription = [...rows().querySelectorAll('[data-medicine-row]')].map((row) => {
            const value = (f) => row.querySelector(`[data-field="${f}"]`).value.trim();
            const checks = { medicine_name: value('medicine_name') !== '', dosage: value('dosage') !== '', quantity: parseInt(value('quantity'), 10) >= 1 };
            Object.entries(checks).forEach(([field, ok]) => {
                row.querySelector(`[data-error="${field}"]`).classList.toggle('hidden', ok);
                valid = valid && ok;
            });
            return {
                medicine_name: value('medicine_name'), dosage: value('dosage'), quantity: parseInt(value('quantity'), 10) || 0,
                prescriptionBatchNumber: value('prescriptionBatchNumber'), prescriptionExpiryDate: ukDate(value('prescriptionExpiryDate')),
            };
        });
        if (!valid) { return; }
        Swal.fire({
            title: 'Do you want to generate the prescription?', icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#3085d6', cancelButtonColor: '#d33', confirmButtonText: 'Yes',
        }).then((result) => {
            if (result.isConfirmed) { saveRequest(prescription); }
        });
    };
})();
</script>
@endpush

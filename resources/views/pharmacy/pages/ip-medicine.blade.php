@extends('layouts.pharmacy')

@php
    // admin.i-p-medicine: the IP pharmacy's medicine list. Each card is a
    // medicine the prescriber can put on an IP consultation's prescription,
    // with the dose that fills in when it's picked.
    $input = 'w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 text-sm focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100';
    $label = 'block text-xs font-medium text-slate-500 mb-1 uppercase tracking-wide';
@endphp

@section('content')
<form method="POST" action="{{ route('pharmacy-portal.ip-medicine.store') }}" id="medicineForm" autocomplete="off">
    @csrf
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-lg font-bold text-[#002B56]">Medicine</h2>
                <p class="text-sm text-slate-500">Medicines your IP prescribers can prescribe. <span data-medicine-count>{{ count($medicines) }}</span> listed.</p>
            </div>
            <div class="flex items-center gap-3">
                <input type="search" id="medicineSearch" placeholder="Search medicine..." class="{{ $input }} !py-2 sm:w-60">
                <button type="button" onclick="addMedicineEntry()"
                    class="inline-flex items-center gap-2 border border-lightBlue text-lightBlue bg-white text-sm font-medium px-4 py-2 rounded-lg whitespace-nowrap">
                    <i data-lucide="plus" class="w-4 h-4"></i> Add Medicine
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <div id="medicine-entries-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($medicines as $i => $medicine)
                @include('pharmacy.partials.ip.medicine-entry', ['index' => $i, 'medicine' => $medicine])
            @endforeach
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit"
                class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-6 rounded-md font-medium cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white min-w-[138px]">Save</button>
        </div>
    </div>
</form>

<template id="medicineEntryTemplate">
    @include('pharmacy.partials.ip.medicine-entry', ['index' => '__INDEX__', 'medicine' => ['name' => '', 'quantity' => null, 'dose' => '']])
</template>
@endsection

@push('scripts')
<script>
(function () {
    const container = document.getElementById('medicine-entries-container');
    const search = document.getElementById('medicineSearch');
    let nextIndex = container.children.length;

    const updateCount = () => {
        document.querySelector('[data-medicine-count]').textContent = container.querySelectorAll('.medicine-entry').length;
    };

    window.addMedicineEntry = function () {
        const html = document.getElementById('medicineEntryTemplate').innerHTML.replaceAll('__INDEX__', nextIndex++);
        container.insertAdjacentHTML('afterbegin', html);
        search.value = '';
        container.querySelectorAll('.medicine-entry').forEach((entry) => entry.classList.remove('hidden'));
        container.firstElementChild.querySelector('input').focus();
        updateCount();
        if (window.lucide) { lucide.createIcons(); }
    };

    window.removeMedicineEntry = function (button) {
        if (container.querySelectorAll('.medicine-entry').length === 1) {
            Swal.fire({ title: 'At least one medicine is needed.', icon: 'warning', confirmButtonColor: '#3085d6' });
            return;
        }
        button.closest('.medicine-entry').remove();
        updateCount();
    };

    search.addEventListener('input', () => {
        const q = search.value.trim().toLowerCase();
        container.querySelectorAll('.medicine-entry').forEach((entry) => {
            entry.classList.toggle('hidden', q !== '' && !entry.querySelector('.medicine-name-input').value.toLowerCase().includes(q));
        });
    });

    @if (session('status'))
        Swal.fire({ title: @json(session('status')), icon: 'success', timer: 1800, showConfirmButton: false });
    @endif
})();
</script>
@endpush

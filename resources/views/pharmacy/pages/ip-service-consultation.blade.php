@extends('layouts.pharmacy')

@php
    use App\Support\Ip;

    // admin/ip-service-consultation -> livewire/admin/ip-service-consultation:
    // the request on the left with its Decline / Add Action bar, the Notes and
    // Vitals panel on the right, and the patient's consultation history.
    $patient = $consultation['patient'];
    $notes = $consultation['notes'];
    $areaCls = 'w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm text-[#454646] placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 resize-y transition';
    $vitalCls = 'w-full border border-slate-200 rounded-lg px-4 py-3 text-sm text-[#454646] placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 transition';
    $pairCls = 'flex-1 min-w-0 border border-slate-200 rounded-lg px-3 py-3 text-sm text-[#454646] placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 transition';
    $fieldCls = 'w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm text-[#454646] placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 transition';
    $primaryBtn = 'inline-flex items-center justify-center gap-2 bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:opacity-90 transition-opacity';
    $outlineBtn = 'inline-flex items-center justify-center gap-2 border border-lightBlue text-lightBlue bg-white text-sm font-medium px-5 py-2.5 rounded-lg';
    $modalHead = 'bg-gradient-to-t from-[#002B56] to-[#0070D5] px-8 py-4 rounded-t-2xl flex-shrink-0';
    $closeBtn = 'bg-white text-[#013464] w-10 h-10 rounded-full absolute -right-4 -top-4 flex justify-center items-center cursor-pointer shadow-md z-10';
    $tagSections = [
        'allergies' => ['title' => 'Allergies', 'empty' => 'No allergies recorded', 'placeholder' => 'e.g. Nut Allergy, Penicillin…'],
        'medicines' => ['title' => 'Current Medicines', 'empty' => 'No Current Medication', 'placeholder' => 'e.g. Metformin 500mg, Aspirin…'],
        'history' => ['title' => 'Relevant Medical history', 'empty' => 'No medical history recorded', 'placeholder' => 'e.g. Type 2 Diabetes, Hypertension…'],
        'familyhistory' => ['title' => 'Family history', 'empty' => 'No medical family history recorded', 'placeholder' => 'e.g. Type 2 Diabetes, Hypertension…'],
        'socialhistory' => ['title' => 'Lifestyle', 'empty' => 'No lifestyle recorded', 'placeholder' => 'e.g. Smoker, 10 a day…'],
        'examination' => ['title' => 'Examination', 'empty' => 'No examination recorded', 'placeholder' => 'e.g. Chest clear, no rash…'],
    ];
    $vitals = [
        'Respiratory Rate' => ['Respiratory rate (Resp/min)', 'Add respiratory rate (bpm)'],
        'Heart Rate' => ['Heart rate (bpm)', 'Add heart rate (bpm)'],
        'Tympanic Temperature' => ['Tympanic temperature (°C)', 'Add tympanic temperature (°C)'],
        'Blood Oxygen Saturation' => ['Blood oxygen saturation (%)', 'Add blood oxygen saturation (%)'],
    ];
    [$bpSystolic, $bpDiastolic] = array_pad(explode('/', $notes['vitals']['Blood Pressure'] ?? ''), 2, '');
    $actions = [
        ['Prescription', 'pill', 'openIpPrescription()'],
        ['Categorise', 'tags', "openPopup('ip-categorise')"],
        ['Summary', 'file-text', "openPopup('ip-history-".$consultation['id']."')"],
    ];
    $actionUrls = collect(['answers', 'notes', 'categorise', 'prescription', 'cancel'])
        ->mapWithKeys(fn (string $action) => [$action => route('pharmacy-portal.ip-service-consultation.'.$action, $consultation['id'])]);
@endphp

@section('content-class', 'pt-6')

@section('content')
<div class="flex min-h-[calc(100vh-120px)] bg-[#F0F5F9]">
    {{-- Left: the request --}}
    <div class="flex flex-1 flex-col min-w-0 bg-white border-r border-slate-200">
        <div class="px-5 pt-5 pb-4 border-b border-slate-100 space-y-1">
            <p class="text-base"><span class="text-black font-medium">Service</span> <span class="text-[#454646] ml-2">{{ $consultation['service'] }}</span></p>
            <p class="text-base"><span class="text-black font-medium">Clinician</span> <span class="text-[#454646] ml-2">{{ $prescriber['name'] }}</span> <span class="text-slate-400 ml-1">{{ $prescriber['gphc_number'] }}</span></p>
            <p class="text-xs font-medium text-black tracking-widest pt-2">Patient Details</p>
            <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs text-[#454646]">
                <span>{{ $consultation['patient_name'] }}</span>
                <span>DOB: {{ $patient['dob'] }}</span>
                <span>Gender: {{ $consultation['gender'] }}</span>
                <span>Email: {{ $patient['email'] }}</span>
                <span>Mobile: {{ str_replace(' ', '', $patient['contact_number']) }}</span>
            </div>
            <p class="text-xs font-medium text-black tracking-widest pt-2">Appointment Detail</p>
            <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs text-[#454646]">
                <span>Appointment Date: {{ $consultation['appointment_date'] }}</span>
                <span>Appointment Status: {{ $consultation['appointment_status'] }}</span>
                @if ($consultation['parked'])
                    <span class="font-semibold text-[#B25E09]">Categorised: {{ $consultation['parked']['reason'] }}</span>
                @endif
            </div>
        </div>

        <div class="p-5 flex flex-col gap-5 grow">
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 bg-slate-50 border-b border-slate-200">
                    <h2 class="text-base font-bold text-[#002B56]">Questionnaire</h2>
                    <button type="button" onclick="openPopup('ip-edit-form')" class="{{ $outlineBtn }} !px-3 !py-1.5 text-[13px]">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit Form
                    </button>
                </div>
                <div id="ipQuestionnaire">
                    @foreach ($consultation['questionnaire'] as $qa)
                        <div class="flex items-start justify-between gap-6 px-4 py-3 text-[13px] {{ ! $loop->last ? 'border-b border-slate-100' : '' }}">
                            <span class="text-slate-700">{{ $loop->iteration }}. {{ $qa['question'] }}</span>
                            <span class="text-slate-500 text-right" data-answer="{{ $loop->index }}">{{ $qa['answer'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="border border-slate-200 rounded-xl overflow-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-medium">Date</th>
                            <th class="px-4 py-3 font-medium">Condition / Service</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium">Pharmacy</th>
                            <th class="px-4 py-3 font-medium text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($history as $h)
                            <tr class="border-t border-slate-100 {{ $h['id'] === $consultation['id'] ? 'bg-[#F2F8FE]' : '' }}">
                                <td class="px-4 py-3 text-slate-700">{{ $h['request_date'] }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $h['service'] }} <span class="text-slate-400">(IP)</span></td>
                                <td class="px-4 py-3 text-slate-700">{{ $h['status'] }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $h['pharmacy']['name'] ?? '--' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" onclick="openPopup('ip-history-{{ $h['id'] }}')" class="text-[#0070D5] font-semibold underline">Summary</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Add Action bar --}}
        <div class="sticky bottom-0 bg-white border-t border-slate-200 px-5 py-3 flex items-center justify-end gap-3">
            <button type="button" onclick="openPopup('ip-cancel')" class="{{ $outlineBtn }}"><i data-lucide="x-circle" class="w-4 h-4"></i> Decline</button>
            <div class="relative" id="ipActionMenu">
                <div id="ipActionPopover" class="hidden absolute bottom-full right-0 mb-3 w-[300px] bg-white rounded-xl shadow-[0px_6px_24px_#00000026] border border-slate-200 overflow-hidden z-20">
                    <div class="flex items-center justify-between bg-gradient-to-t from-[#002B56] to-[#0070D5] px-4 py-2.5">
                        <h2 class="text-white text-sm font-medium">Select an action</h2>
                        <button type="button" onclick="toggleIpActions(false)" class="text-white"><i data-lucide="x" class="w-4 h-4"></i></button>
                    </div>
                    <div class="grid grid-cols-3 gap-2 p-3">
                        @foreach ($actions as [$label, $icon, $action])
                            <button type="button" onclick="toggleIpActions(false); {{ $action }}"
                                class="flex flex-col items-center gap-2 rounded-lg border border-slate-200 py-3 text-xs font-medium text-[#002B56] hover:border-[#0070D5] hover:bg-[#F2F8FE] transition">
                                <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>{{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <button type="button" onclick="toggleIpActions()" class="{{ $primaryBtn }}"><i data-lucide="plus" class="w-4 h-4"></i> Add Action</button>
            </div>
        </div>
    </div>

    {{-- Right: Notes / Vitals --}}
    <div class="w-[400px] min-w-[400px] flex-shrink-0 flex flex-col bg-white">
        <div class="px-4 py-3 border-b border-slate-200">
            <div class="flex items-stretch border border-slate-200 rounded-lg overflow-hidden shadow-sm">
                <button type="button" data-ip-tab="notes" onclick="ipSwitchTab('notes')" class="flex flex-1 items-center justify-center gap-2 py-2.5 px-3 text-sm transition">
                    <i data-lucide="notebook-pen" class="w-5 h-5"></i> Notes
                </button>
                <div class="w-px bg-slate-200 flex-shrink-0"></div>
                <button type="button" data-ip-tab="vitals" onclick="ipSwitchTab('vitals')" class="flex flex-1 items-center justify-center gap-2 py-2.5 px-3 text-sm transition">
                    <i data-lucide="heart-pulse" class="w-5 h-5 text-green-500"></i> Vitals
                </button>
            </div>
        </div>

        <div id="ip-tab-notes" class="flex flex-col gap-4 p-4 grow overflow-y-auto">
            @foreach ($tagSections as $type => $section)
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-[#454646]">{{ $section['title'] }}</span>
                        <button type="button" onclick="showIpTagInput('{{ $type }}')" class="inline-flex items-center gap-1 text-xs font-semibold text-darkBlue">
                            <i data-lucide="plus" class="w-3 h-3"></i> Add
                        </button>
                    </div>
                    <div data-tag-list="{{ $type }}" data-empty="{{ $section['empty'] }}" class="border border-slate-200 rounded-md px-3 py-2 flex flex-wrap gap-2 min-h-[40px] items-center bg-white"></div>
                    <div data-tag-input-wrap="{{ $type }}" class="hidden flex items-center gap-2">
                        <div class="relative flex-1">
                            <input data-tag-input="{{ $type }}" type="text" placeholder="{{ $section['placeholder'] }}" maxlength="200"
                                class="w-full border border-[#0070D5] rounded-md px-3 py-1.5 text-[13px] text-[#454646] placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-100 pr-16">
                            <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[10px] text-slate-400 pointer-events-none">↵ Enter</span>
                        </div>
                        <button type="button" onclick="hideIpTagInput('{{ $type }}')" class="text-xs text-slate-400 hover:text-slate-600">Cancel</button>
                    </div>
                </div>
            @endforeach

            <p class="text-sm font-bold text-[#454646] pt-2">Clinical Assessment</p>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[13px] font-semibold text-[#454646]">Clinical Decision</span>
                    <span class="text-[11px] text-slate-400" data-count-for="ipClinicalDecision">0</span>
                </div>
                <textarea id="ipClinicalDecision" class="{{ $areaCls }}" style="min-height: 100px;" maxlength="5000" placeholder="Add clinical decision">{{ $notes['clinical_decision'] }}</textarea>
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[13px] font-semibold text-[#454646]">Notes</span>
                    <span class="text-[11px] text-slate-400" data-count-for="ipQuickNote">0</span>
                </div>
                <textarea id="ipQuickNote" class="{{ $areaCls }}" style="min-height: 100px;" maxlength="5000" placeholder="Add notes…">{{ $notes['notes'] }}</textarea>
            </div>
        </div>

        <div id="ip-tab-vitals" class="hidden flex-col gap-5 p-5 grow overflow-y-auto">
            <h2 class="text-lg font-bold text-[#002B56]">Vitals</h2>
            @foreach ($vitals as $key => [$label, $placeholder])
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-bold text-[#454646]">{{ $label }}</label>
                    <input type="text" class="{{ $vitalCls }}" placeholder="{{ $placeholder }}" data-vital="{{ $key }}" value="{{ $notes['vitals'][$key] ?? '' }}">
                </div>
            @endforeach
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-[#454646]">Blood pressure (mmHg)</label>
                <div class="flex items-center gap-2">
                    <input type="number" class="{{ $pairCls }}" placeholder="Systolic" id="ipBpSystolic" value="{{ $bpSystolic }}">
                    <span class="text-slate-400 font-semibold">/</span>
                    <input type="number" class="{{ $pairCls }}" placeholder="Diastolic" id="ipBpDiastolic" value="{{ $bpDiastolic }}">
                </div>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-[#454646]">Weight & Height</label>
                <div class="flex items-center gap-2">
                    <input type="number" class="{{ $pairCls }}" placeholder="Weight (kg)" data-vital="Weight" id="ipWeight" value="{{ $notes['vitals']['Weight'] ?? '' }}" oninput="ipCalculateBmi()">
                    <span class="text-slate-400 font-semibold">/</span>
                    <input type="number" class="{{ $pairCls }}" placeholder="Height (cm)" data-vital="Height" id="ipHeight" value="{{ $notes['vitals']['Height'] ?? '' }}" oninput="ipCalculateBmi()">
                </div>
            </div>
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                    <label class="text-sm font-bold text-[#454646]">BMI (kg/m²)</label>
                    <span class="text-[10px] font-semibold text-green-600 bg-green-50 border border-green-200 rounded-full px-2 py-0.5">Auto-calculated</span>
                </div>
                <input type="text" class="{{ $vitalCls }}" placeholder="Calculated from weight & height" data-vital="BMI" id="ipBmi" value="{{ $notes['vitals']['BMI'] ?? '' }}">
            </div>
            <button type="button" onclick="saveIpVitals()" class="{{ $primaryBtn }} self-end">Save</button>
        </div>
    </div>
</div>

{{-- Edit Form (showServiceform) --}}
<section id="ip-edit-form" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-[99] p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl relative flex flex-col max-h-[90vh]">
            <button type="button" data-popup-close class="{{ $closeBtn }}"><i data-lucide="x" class="w-5 h-5"></i></button>
            <div class="{{ $modalHead }}"><h2 class="text-white text-xl font-medium text-center">{{ $consultation['service'] }}</h2></div>
            <form id="ipEditForm" class="px-8 py-6 overflow-y-auto grow space-y-5" onsubmit="return saveIpAnswers(event)">
                @foreach ($consultation['questionnaire'] as $qa)
                    <div>
                        <p class="text-sm font-semibold text-[#454646] mb-2">{{ $loop->iteration }}. {{ rtrim($qa['question'], '?') }}?</p>
                        @if ($qa['options'])
                            <div class="flex flex-wrap gap-4">
                                @foreach ($qa['options'] as $option)
                                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                        <input type="radio" name="answer_{{ $loop->parent->index }}" value="{{ $option }}" @checked($qa['answer'] === $option) required> {{ $option }}
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <input type="text" name="answer_{{ $loop->index }}" value="{{ $qa['answer'] }}" required maxlength="500" class="{{ $fieldCls }}">
                        @endif
                    </div>
                @endforeach
                <p class="text-xs text-redclr">*All questions are mandatory, if you don't want to fill this form you can close it</p>
                <div class="flex justify-end"><button type="submit" class="{{ $primaryBtn }}">Submit</button></div>
            </form>
        </div>
    </div>
</section>

{{-- Prescription (openPrescriptionPopup): the medicines on the left; the
     summary, dispensing pharmacy and Send to pharmacy on the right. --}}
<section id="ip-prescription" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-[99] p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-6xl relative flex flex-col h-[90vh]">
            <button type="button" data-popup-close class="{{ $closeBtn }}"><i data-lucide="x" class="w-5 h-5"></i></button>
            <div class="{{ $modalHead }}"><h2 class="text-white text-2xl font-bold text-center">Prescription</h2></div>
            <div class="flex flex-1 min-h-0">
                <div class="flex-1 min-w-0 overflow-y-auto px-6 py-5 border-r border-slate-200 theme-scroll">
                    <div id="ipRxRows" class="space-y-5"></div>
                    <button type="button" onclick="addIpRxRow()" class="{{ $outlineBtn }} w-full border-dashed mt-5"><i data-lucide="plus" class="w-4 h-4"></i> Add More Medicine</button>
                </div>
                <div class="w-[320px] shrink-0 p-6 flex flex-col gap-5">
                    <div class="rounded-2xl border border-[#B9D9F7] bg-[#F2F8FE] px-6 py-5">
                        <p class="text-sm font-bold uppercase tracking-wide text-[#0070D5]">Summary</p>
                        <p id="ipRxCount" class="text-4xl font-bold text-[#002B56] my-1">0</p>
                        <p class="text-sm text-slate-500">Medicines added</p>
                    </div>
                    <div>
                        <select id="ipRxPharmacy" class="{{ $fieldCls }} bg-white !py-3" onchange="this.nextElementSibling.classList.add('hidden')">
                            <option value="">Select Pharmacy</option>
                            @foreach (Ip::dispensingPharmacies() as $pharmacy)
                                <option value="{{ $pharmacy['id'] }}">{{ $pharmacy['name'] }}</option>
                            @endforeach
                        </select>
                        <p class="hidden mt-1.5 flex items-center gap-1 text-xs text-redclr" data-rx-pharmacy-error><i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> Please select pharmacy.</p>
                    </div>
                    <button type="button" onclick="sendIpPrescription()" class="{{ $primaryBtn }} !py-3 text-base font-semibold">Send to pharmacy</button>
                    <button type="button" data-popup-close class="{{ $outlineBtn }} !py-3 text-base">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</section>

<template id="ipRxRowTemplate">
    <div class="ip-rx-row rounded-xl border border-slate-200 bg-slate-50/60 p-5">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-bold uppercase tracking-wide text-[#0070D5]" data-rx-title>Medicine #1</p>
            <button type="button" onclick="removeIpRxRow(this)" class="inline-flex items-center gap-1 text-sm text-redclr"><i data-lucide="trash-2" class="w-4 h-4"></i> Remove</button>
        </div>
        <div class="flex items-end justify-between mb-1.5">
            <label class="text-xs font-bold uppercase tracking-wide text-slate-500">Medicine Name <span class="text-redclr">*</span></label>
            <button type="button" data-rx-manual class="text-sm text-[#0070D5]">+ Enter manually</button>
        </div>
        <div class="relative">
            <i data-lucide="check" data-rx-check class="hidden absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-green-600"></i>
            <input type="text" data-rx="medicine_name" autocomplete="off" placeholder="Search medicine..." class="{{ $fieldCls }} pr-9">
            <button type="button" data-rx-clear class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-4 h-4"></i></button>
            <ul data-rx-results class="hidden absolute z-30 w-full bg-white border border-slate-200 rounded-md shadow-lg max-h-56 overflow-y-auto mt-1 text-sm"></ul>
        </div>
        <p data-rx-error="medicine_name" class="hidden mt-1.5 text-xs text-redclr">Please select medicine.</p>
        <div class="grid grid-cols-2 gap-4 mt-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-slate-500 mb-1.5">Quantity <span class="text-redclr">*</span></label>
                <input type="number" min="1" data-rx="quantity" placeholder="e.g. 10" class="{{ $fieldCls }}">
                <p data-rx-error="quantity" class="hidden mt-1.5 text-xs text-redclr">Please enter quantity.</p>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wide text-slate-500 mb-1.5">Price <span class="text-redclr">*</span></label>
                <input type="number" min="0" step="0.01" data-rx="price" placeholder="e.g. 10" class="{{ $fieldCls }}">
                <p data-rx-error="price" class="hidden mt-1.5 text-xs text-redclr">Please enter price.</p>
            </div>
        </div>
        <label class="block text-xs font-bold uppercase tracking-wide text-slate-500 mb-1.5 mt-4">Dosage <span class="text-redclr">*</span></label>
        <textarea data-rx="dosage" rows="4" placeholder="Take one daily." class="{{ $fieldCls }} resize-y"></textarea>
        <p data-rx-error="dosage" class="hidden mt-1.5 text-xs text-redclr">Please enter dosage.</p>
        <textarea data-rx="note" rows="3" placeholder="Additional notes" class="{{ $fieldCls }} resize-y mt-4"></textarea>
    </div>
</template>

{{-- Categorise (openAddParkedPopUp): park under a reason --}}
<section id="ip-categorise" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-[99] p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative flex flex-col">
            <button type="button" data-popup-close class="{{ $closeBtn }}"><i data-lucide="x" class="w-5 h-5"></i></button>
            <div class="{{ $modalHead }}"><h2 class="text-white text-xl font-medium text-center">Add Parked Reason</h2></div>
            <div class="px-8 py-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-[#454646] mb-1.5">Parked reason</label>
                    <div class="flex flex-wrap gap-2" id="ipParkedReasons">
                        @foreach (Ip::parkedReasons() as $reason)
                            <button type="button" data-parked-reason="{{ $reason['name'] }}" onclick="pickIpReason(this)"
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700">
                                <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $reason['color'] }}"></span>{{ $reason['name'] }}
                            </button>
                        @endforeach
                    </div>
                    <button type="button" onclick="document.getElementById('ipNewReason').classList.toggle('hidden')" class="text-xs text-[#0070D5] mt-2">＋ New category</button>
                    <div id="ipNewReason" class="hidden mt-2 flex items-center gap-2">
                        <input type="color" id="ipNewReasonColor" value="#0070D5" class="h-10 w-12 rounded border border-slate-200">
                        <input type="text" id="ipNewReasonName" maxlength="100" placeholder="e.g. Follow up next month" class="{{ $fieldCls }}">
                        <button type="button" onclick="addIpReason()" class="{{ $outlineBtn }} !px-3 !py-1.5">Add</button>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700"><input type="checkbox" id="ipParkedNotify"> Send email notification</label>
                <textarea id="ipParkedRemark" rows="3" maxlength="2000" placeholder="Add remark" class="{{ $fieldCls }} resize-y"></textarea>
                <div class="flex justify-end gap-3">
                    <button type="button" data-popup-close class="{{ $outlineBtn }}">Cancel</button>
                    <button type="button" onclick="saveIpCategorise()" class="{{ $primaryBtn }}">Submit</button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Decline (openCancelPopup) --}}
<section id="ip-cancel" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-[99] p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative flex flex-col">
            <button type="button" data-popup-close class="{{ $closeBtn }}"><i data-lucide="x" class="w-5 h-5"></i></button>
            <div class="{{ $modalHead }}"><h2 class="text-white text-xl font-medium text-center">Cancel Consultation</h2></div>
            <div class="px-8 py-6 space-y-4">
                <label class="block text-sm font-semibold text-[#454646]" for="ipCancelReason">Reason</label>
                <textarea id="ipCancelReason" rows="4" maxlength="2000" placeholder="Enter Reason" class="{{ $fieldCls }} resize-y"></textarea>
                <div class="flex justify-end gap-3">
                    <button type="button" data-popup-close class="{{ $outlineBtn }}">Cancel</button>
                    <button type="button" onclick="cancelIpConsultation()" class="{{ $primaryBtn }}">Submit</button>
                </div>
            </div>
        </div>
    </div>
</section>

@foreach ($history as $h)
    @include('pharmacy.partials.ip.summary-popup', ['c' => $h, 'popupId' => 'ip-history-'.$h['id']])
@endforeach
@include('pharmacy.partials.pgd.loader', ['id' => 'ipLoader'])
@endsection

@push('scripts')
<script>
(function () {
    const medicines = @json(array_values($medicines));
    const suggested = @json($consultation['suggested']);
    const savedTags = @json((object) $notes['tags']);
    const clinicianId = @json($prescriber['id']);
    const urls = @json($actionUrls);
    const tags = {};
    const rows = document.getElementById('ipRxRows');
    const loader = document.getElementById('ipLoader');
    const warn = (title) => Swal.fire({ title, icon: 'warning', confirmButtonColor: '#3085d6', confirmButtonText: 'OK' });
    const toast = (title) => Swal.fire({ title, icon: 'success', timer: 1600, showConfirmButton: false });
    let parkedReason = '';

    async function post(url, payload) {
        loader.classList.remove('rx-hidden');
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify(payload),
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) { warn(Object.values(data.errors || {})[0]?.[0] || 'Something went wrong. Please try again.'); return null; }
            return data;
        } finally {
            loader.classList.add('rx-hidden');
        }
    }

    /* ---------- Notes / Vitals ---------- */
    window.ipSwitchTab = function (tab) {
        document.getElementById('ip-tab-notes').classList.toggle('hidden', tab !== 'notes');
        document.getElementById('ip-tab-vitals').classList.toggle('hidden', tab !== 'vitals');
        document.getElementById('ip-tab-vitals').classList.toggle('flex', tab === 'vitals');
        document.querySelectorAll('[data-ip-tab]').forEach((button) => {
            const active = button.dataset.ipTab === tab;
            button.classList.toggle('text-white', active);
            button.classList.toggle('bg-gradient-to-t', active);
            button.classList.toggle('from-[#002B56]', active);
            button.classList.toggle('to-[#0070D5]', active);
            button.classList.toggle('text-slate-600', !active);
            button.classList.toggle('bg-white', !active);
        });
    };

    function renderTags(type) {
        const list = document.querySelector(`[data-tag-list="${type}"]`);
        list.innerHTML = '';
        if (!tags[type].length) {
            list.innerHTML = `<span class="text-xs text-slate-400 italic">${list.dataset.empty}</span>`;
            return;
        }
        tags[type].forEach((text, i) => {
            const chip = document.createElement('span');
            chip.className = 'inline-flex items-center gap-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1';
            chip.textContent = text;
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'ml-1 text-blue-400 hover:text-blue-700';
            remove.innerHTML = '&times;';
            remove.addEventListener('click', () => { tags[type].splice(i, 1); renderTags(type); });
            chip.appendChild(remove);
            list.appendChild(chip);
        });
    }

    window.showIpTagInput = function (type) {
        document.querySelector(`[data-tag-input-wrap="${type}"]`).classList.remove('hidden');
        document.querySelector(`[data-tag-input="${type}"]`).focus();
    };
    window.hideIpTagInput = function (type) {
        const input = document.querySelector(`[data-tag-input="${type}"]`);
        input.value = '';
        document.querySelector(`[data-tag-input-wrap="${type}"]`).classList.add('hidden');
    };
    document.querySelectorAll('[data-tag-input]').forEach((input) => {
        const type = input.dataset.tagInput;
        tags[type] = Array.isArray(savedTags[type]) ? [...savedTags[type]] : [];
        renderTags(type);
        input.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter') { return; }
            event.preventDefault();
            const value = input.value.trim();
            if (value) { tags[type].push(value); renderTags(type); }
            hideIpTagInput(type);
        });
    });

    document.querySelectorAll('[data-count-for]').forEach((counter) => {
        const area = document.getElementById(counter.dataset.countFor);
        const update = () => { counter.textContent = area.value.length; };
        area.addEventListener('input', update);
        update();
    });

    window.ipCalculateBmi = function () {
        const weight = parseFloat(document.getElementById('ipWeight').value);
        const height = parseFloat(document.getElementById('ipHeight').value) / 100;
        document.getElementById('ipBmi').value = weight > 0 && height > 0 ? (weight / (height * height)).toFixed(1) : '';
    };

    function collectNotes() {
        const vitals = {};
        document.querySelectorAll('[data-vital]').forEach((input) => { if (input.value.trim()) { vitals[input.dataset.vital] = input.value.trim(); } });
        const systolic = document.getElementById('ipBpSystolic').value.trim();
        const diastolic = document.getElementById('ipBpDiastolic').value.trim();
        if (systolic && diastolic) { vitals['Blood Pressure'] = `${systolic}/${diastolic}`; }
        return {
            tags,
            clinical_decision: document.getElementById('ipClinicalDecision').value.trim(),
            notes: document.getElementById('ipQuickNote').value.trim(),
            vitals,
        };
    }

    window.saveIpVitals = async function () {
        const data = await post(urls.notes, { notes: collectNotes() });
        if (data) { toast(data.message); }
    };

    /* ---------- Add Action ---------- */
    window.toggleIpActions = function (open) {
        const popover = document.getElementById('ipActionPopover');
        popover.classList.toggle('hidden', open === undefined ? !popover.classList.contains('hidden') : !open);
    };
    document.addEventListener('click', (event) => {
        if (!document.getElementById('ipActionMenu').contains(event.target)) { toggleIpActions(false); }
    });

    /* ---------- Edit Form ---------- */
    window.saveIpAnswers = async function (event) {
        event.preventDefault();
        const form = event.target;
        const count = document.querySelectorAll('#ipQuestionnaire [data-answer]').length;
        const answers = [...Array(count).keys()].map((i) => {
            const field = form.querySelector(`[name="answer_${i}"]:checked`) || form.querySelector(`[name="answer_${i}"]:not([type="radio"])`);
            return field ? field.value.trim() : '';
        });
        const data = await post(urls.answers, { answers });
        if (!data) { return false; }
        data.questionnaire.forEach((qa, i) => { document.querySelector(`[data-answer="${i}"]`).textContent = qa.answer; });
        closePopup(document.getElementById('ip-edit-form'));
        toast('Questionnaire updated.');
        return false;
    };

    /* ---------- Prescription ---------- */
    const errorBorder = ['!border-red-400', 'bg-red-50/40'];

    function renumberRows() {
        rows.querySelectorAll('.ip-rx-row').forEach((row, i) => { row.querySelector('[data-rx-title]').textContent = `Medicine #${i + 1}`; });
        document.getElementById('ipRxCount').textContent = rows.querySelectorAll('.ip-rx-row').length;
    }

    function setRowError(row, name, show) {
        row.querySelector(`[data-rx-error="${name}"]`)?.classList.toggle('hidden', !show);
        row.querySelector(`[data-rx="${name}"]`).classList.toggle(errorBorder[0], show);
        row.querySelector(`[data-rx="${name}"]`).classList.toggle(errorBorder[1], show);
    }

    window.addIpRxRow = function (values = {}) {
        const row = document.getElementById('ipRxRowTemplate').content.firstElementChild.cloneNode(true);
        const field = (name) => row.querySelector(`[data-rx="${name}"]`);
        const nameInput = field('medicine_name');
        const results = row.querySelector('[data-rx-results]');
        const manualToggle = row.querySelector('[data-rx-manual]');
        const check = row.querySelector('[data-rx-check]');
        const clear = row.querySelector('[data-rx-clear]');
        let manual = false;

        // A picked medicine shows as a locked green chip, like the live popup.
        const setSelected = (selected) => {
            nameInput.readOnly = selected;
            check.classList.toggle('hidden', !selected);
            clear.classList.toggle('hidden', !selected);
            ['bg-green-50', 'border-green-400', 'text-green-800', 'pl-9'].forEach((c) => nameInput.classList.toggle(c, selected));
        };

        Object.entries(values).forEach(([name, value]) => { if (field(name)) { field(name).value = value ?? ''; } });
        if (nameInput.value) { setSelected(true); }

        const showResults = () => {
            if (manual || nameInput.readOnly) { results.classList.add('hidden'); return; }
            const q = nameInput.value.trim().toLowerCase();
            const matches = medicines.filter((m) => m.name.toLowerCase().includes(q)).slice(0, 12);
            results.innerHTML = matches.length ? '' : '<li class="px-3 py-2 text-slate-400">No results found</li>';
            matches.forEach((m) => {
                const li = document.createElement('li');
                li.className = 'px-3 py-2 cursor-pointer hover:bg-[#F2F8FE]';
                li.textContent = m.name;
                li.addEventListener('mousedown', () => {
                    nameInput.value = m.name;
                    if (!field('dosage').value.trim()) { field('dosage').value = m.dose; setRowError(row, 'dosage', false); }
                    results.classList.add('hidden');
                    setSelected(true);
                    setRowError(row, 'medicine_name', false);
                });
                results.appendChild(li);
            });
            results.classList.remove('hidden');
        };
        nameInput.addEventListener('input', () => { showResults(); if (manual && nameInput.value.trim()) { setRowError(row, 'medicine_name', false); } });
        nameInput.addEventListener('focus', showResults);
        nameInput.addEventListener('blur', () => setTimeout(() => results.classList.add('hidden'), 150));
        clear.addEventListener('click', () => { nameInput.value = ''; setSelected(false); nameInput.focus(); });
        manualToggle.addEventListener('click', () => {
            manual = !manual;
            if (manual) { setSelected(false); }
            manualToggle.textContent = manual ? '← Search instead' : '+ Enter manually';
            nameInput.placeholder = manual ? 'Type medicine name...' : 'Search medicine...';
            nameInput.focus();
        });
        ['quantity', 'price', 'dosage'].forEach((name) => field(name).addEventListener('input', () => setRowError(row, name, false)));

        rows.appendChild(row);
        renumberRows();
        if (window.lucide) { lucide.createIcons(); }
    };

    window.removeIpRxRow = function (button) {
        button.closest('.ip-rx-row').remove();
        renumberRows();
    };

    function prescription() {
        return [...rows.querySelectorAll('.ip-rx-row')].map((row) => {
            const value = (name) => row.querySelector(`[data-rx="${name}"]`).value.trim();
            return { medicine_name: value('medicine_name'), quantity: value('quantity'), price: value('price'), dosage: value('dosage'), note: value('note') };
        });
    }

    // Every field's own message, as the live popup shows them.
    function validatePrescription() {
        let firstInvalid = null;
        rows.querySelectorAll('.ip-rx-row').forEach((row) => {
            const value = (name) => row.querySelector(`[data-rx="${name}"]`).value.trim();
            const checks = {
                medicine_name: value('medicine_name') !== '',
                quantity: Number(value('quantity')) >= 1,
                price: value('price') !== '' && Number(value('price')) >= 0,
                dosage: value('dosage') !== '',
            };
            Object.entries(checks).forEach(([name, ok]) => {
                setRowError(row, name, !ok);
                if (!ok && !firstInvalid) { firstInvalid = row.querySelector(`[data-rx="${name}"]`); }
            });
        });
        const pharmacy = document.getElementById('ipRxPharmacy');
        document.querySelector('[data-rx-pharmacy-error]').classList.toggle('hidden', pharmacy.value !== '');
        if (firstInvalid) { firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
        return !firstInvalid && pharmacy.value !== '';
    }

    window.openIpPrescription = function () {
        if (!rows.children.length) { (suggested.length ? suggested : [{}]).forEach((values) => addIpRxRow(values)); }
        openPopup('ip-prescription');
    };

    window.sendIpPrescription = async function () {
        if (!rows.querySelectorAll('.ip-rx-row').length) { warn('Please add at least one medicine.'); return; }
        if (!validatePrescription()) { return; }
        const pharmacyId = Number(document.getElementById('ipRxPharmacy').value);
        const data = await post(urls.prescription, { clinician: clinicianId, pharmacy_id: pharmacyId, medicines: prescription(), notes: collectNotes() });
        if (data) { window.location.href = data.redirect; }
    };

    /* ---------- Categorise ---------- */
    window.pickIpReason = function (button) {
        parkedReason = button.dataset.parkedReason;
        document.querySelectorAll('[data-parked-reason]').forEach((b) => {
            const active = b === button;
            b.classList.toggle('border-[#0070D5]', active);
            b.classList.toggle('bg-[#F2F8FE]', active);
        });
    };

    window.addIpReason = function () {
        const name = document.getElementById('ipNewReasonName').value.trim();
        if (!name) { warn('Please enter a category name.'); return; }
        const button = document.createElement('button');
        button.type = 'button';
        button.dataset.parkedReason = name;
        button.className = 'inline-flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700';
        button.innerHTML = `<span class="w-2.5 h-2.5 rounded-full" style="background:${document.getElementById('ipNewReasonColor').value}"></span>`;
        button.append(name);
        button.addEventListener('click', () => pickIpReason(button));
        document.getElementById('ipParkedReasons').appendChild(button);
        document.getElementById('ipNewReasonName').value = '';
        document.getElementById('ipNewReason').classList.add('hidden');
        pickIpReason(button);
    };

    window.saveIpCategorise = async function () {
        if (!parkedReason) { warn('Please select parked reason.'); return; }
        const data = await post(urls.categorise, {
            reason: parkedReason,
            remark: document.getElementById('ipParkedRemark').value.trim(),
            notify: document.getElementById('ipParkedNotify').checked,
            notes: collectNotes(),
        });
        if (!data) { return; }
        closePopup(document.getElementById('ip-categorise'));
        toast(data.message);
    };

    /* ---------- Decline ---------- */
    window.cancelIpConsultation = async function () {
        const reason = document.getElementById('ipCancelReason').value.trim();
        if (!reason) { warn('Please enter reason.'); return; }
        const data = await post(urls.cancel, { clinician: clinicianId, reason, notes: collectNotes() });
        if (data) { window.location.href = data.redirect; }
    };

    ipSwitchTab('notes');
})();
</script>
@endpush

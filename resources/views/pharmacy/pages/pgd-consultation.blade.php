@extends('layouts.pharmacy')

@php
    use App\Support\Pgd;

    // admin/pgd-consultation/index.blade.php -> livewire/admin/pgd-consultation/index.blade.php,
    // with the step-by-step questions of livewire/admin/pgd-consultation-questions and
    // the answer cards of livewire/admin/questions-history.
    $info = Pgd::productInfo($product['id']);
    $patientSex = Pgd::gender($patient);
    $patientAge = Pgd::age($patient);
    $today = now('Europe/London')->format('d.m.Y');
    $flow = [
        'questions' => Pgd::questions($product['id'], $patient),
        'advice' => [
            1 => Pgd::advice($product['id'], $patient, 1, $today),
            2 => Pgd::advice($product['id'], $patient, 2, $today),
            3 => Pgd::advice($product['id'], $patient, 3, $today),
        ],
        'tags' => Pgd::patientTags($patient['id']),
    ];
    $selectCls = 'transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 intro-x block w-full';
    $textCls = 'cursor-pointer transition duration-200 ease-in-out text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 box w-full pr-10';
    $sexOn = 'bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white border-transparent shadow-md';
    $sexOff = 'bg-white text-slate-500 border-slate-200';
    $vitalCls = 'w-full border border-slate-200 rounded-lg px-4 py-3 text-sm text-[#454646] placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 transition';
    $pairCls = 'flex-1 min-w-0 border border-slate-200 rounded-lg px-3 py-3 text-sm text-[#454646] placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 transition';
    $areaCls = 'w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm text-[#454646] placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 resize-y transition';
    $outlineBtn = 'inline-flex items-center gap-1.5 px-5 py-2 rounded-md border border-lightBlue text-lightBlue text-[13px] font-medium';
    $plus = '<svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>';
    $errorIcon = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" /><line x1="12" y1="8" x2="12" y2="12" /><line x1="12" y1="16" x2="12.01" y2="16" /></svg>';
    $calendarIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar stroke-1.5 h-5 w-5"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect><line x1="16" x2="16" y1="2" y2="6"></line><line x1="8" x2="8" y1="2" y2="6"></line><line x1="3" x2="21" y1="10" y2="10"></line></svg>';
    $tagSections = [
        'allergies' => ['title' => 'Allergies', 'input' => 'allergy', 'empty' => 'No allergies recorded', 'placeholder' => 'e.g. Nut Allergy, Penicillin…'],
        'medicines' => ['title' => 'Current Medicines', 'input' => 'medicine', 'empty' => 'No Current Medication', 'placeholder' => 'e.g. Metformin 500mg, Aspirin…'],
        'history' => ['title' => 'Relevant Medical history', 'input' => 'history', 'empty' => 'No medical history recorded', 'placeholder' => 'e.g. Type 2 Diabetes, Hypertension…'],
        'familyhistory' => ['title' => 'Family history', 'input' => 'familyhistory', 'empty' => 'No medical family history recorded', 'placeholder' => 'e.g. Type 2 Diabetes, Hypertension…'],
        'socialhistory' => ['title' => 'Lifestyle', 'input' => 'socialhistory', 'empty' => 'No lifestyle recorded', 'placeholder' => 'e.g. Type 2 Diabetes, Hypertension…'],
        'examination' => ['title' => 'Examination', 'input' => 'examination', 'empty' => 'No examination recorded', 'placeholder' => 'e.g. Type 2 Diabetes, Hypertension…'],
    ];
@endphp

@section('content-class', 'pt-6')

@section('content')
<div class="flex min-h-[calc(100vh-120px)] bg-[#F0F5F9]">

    <div class="flex flex-1 flex-col min-w-0 bgwhite border-r border-slate-200">
        <div class="px-5 pt-5 border-b border-slate-100">
            <div class="flex flex-wrap flex-col gap-x-6 gap-y-1 mb-3">
                <div class="flex items-center gap-2">
                    <span class="text-base text-black font-medium">Condition</span>
                    <span class="text-base text-[#454646]">{{ Pgd::label($product) }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-base text-black font-medium">Clinician </span>
                    <span class="text-base text-[#454646]">{{ $clinician['name'] }}</span>
                    <span class="text-base text-slate-400">{{ $clinician['gphc_number'] }}</span>
                </div>
            </div>
            <p class="text-xs font-medium text-black tracking-widest mb-1.5">Patient Details</p>
            <div class="flex flex-wrap gap-x-5 gap-y-1">
                <span class="text-xs text-[#454646]">{{ $patient['first_name'].' '.$patient['last_name'] }}</span>
                <span class="text-xs text-[#454646]"><span class="text-[#454646]">DOB:</span> {{ $patient['dob'] }}</span>
                <span class="text-xs text-[#454646]"><span class="text-[#454646]">Gender:</span> {{ $patientSex }}</span>
                <span class="text-xs text-[#454646]"><span class="text-[#454646]">NHS:</span> {{ $patient['nhs_number'] ? str_replace(' ', '', $patient['nhs_number']) : 'NA' }}</span>
                <span class="text-xs text-[#454646]"><span class="text-[#454646]">GP:</span> {{ Pgd::gpCode($patient) }}</span>
                <span class="text-xs text-[#454646]"><span class="text-[#454646]">Address:</span> {{ $patient['address_line_1'] }} {{ $patient['postcode'] }} </span>
                <span class="text-xs text-[#454646]"><span class="text-[#454646]">Email:</span> {{ $patient['email'] }}</span>
                <span class="text-xs text-[#454646]"><span class="text-[#454646]">Mobile:</span>{{ str_replace(' ', '', $patient['contact_number']) }}</span>
            </div>
        </div>
        <div class="px-5 pt-5">
            <div class="text-[13px] text-black leading-relaxed">{!! nl2br(e($info['long_description'])) !!}</div>
            <div class="flex items-center gap-8 mt-2 mb-2 justify-end">
                <a href="{{ $info['leaflet'] }}" target="_blank" rel="noopener"
                    class="flex items-center gap-1 px-2.5 py-2 bg-[#F1F3F4] border border-[#DADCE0] rounded-full shadow-sm hover:bg-[#E8EAED] transition group">
                    <div class="size-6 rounded-full bg-white flex items-center justify-center shadow-inner border border-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0070D5" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z" /><circle cx="12" cy="12" r="3" /></svg>
                    </div>
                    <span class="text-[12px] font-semibold text-[#3C4043] tracking-tight">Patient Information Leaflet</span>
                </a>
            </div>
        </div>

        {{-- ═══ Multi-step wizard wrapper ═══ --}}
        <div id="pgd-wizard" class="flex flex-col flex-1">
            {{-- Step 0 — patient intake --}}
            <div id="step-0" class="flex flex-col flex-1 gap-4 p-5">
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm px-8 py-8 flex flex-col gap-6 mx-auto w-full min-h-[300px]">
                    <div class="text-center">
                        <h2 class="text-xl font-bold text-[#002B56] mb-1">Start Clinical Assessment</h2>
                        <p class="text-sm text-slate-500 leading-relaxed">
                            A single clinical starting point for symptom-led and condition-based assessment.<br>
                            The system will present the most relevant pathways based on what you enter.
                        </p>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-semibold text-[#454646]">Patient's name</label>
                        <div class="grid grid-cols-3 gap-3 ">
                            <div class="preview relative">
                                <select class="{{ $selectCls }}" id="patient_title">
                                    <option value="">Title</option>
                                    <option value="Master">Master</option>
                                    <option value="Mr.">Mr.</option>
                                    <option value="Mrs.">Mrs.</option>
                                    <option value="Miss.">Miss.</option>
                                    <option value="Ms.">Ms.</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="preview relative">
                                <input type="text" readonly placeholder="First Name" value="{{ $patient['first_name'] }}" class="{{ $textCls }}">
                            </div>
                            <div class="preview relative">
                                <input type="text" readonly placeholder="Last Name" value="{{ $patient['last_name'] }}" class="{{ $textCls }}">
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-semibold text-[#454646]">Please select the patient's biological sex</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" data-val="female"
                                class="btn-sex-select flex items-center justify-center gap-2 border rounded-lg py-3 text-sm font-semibold transition-all duration-200 focus:outline-none {{ $patientSex === 'Female' ? $sexOn : $sexOff }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5" /><line x1="12" y1="13" x2="12" y2="21" /><line x1="9" y1="18" x2="15" y2="18" /></svg>
                                Female
                            </button>
                            <button type="button" data-val="male"
                                class="btn-sex-select flex items-center justify-center gap-2 border rounded-lg py-3 text-sm font-semibold transition-all duration-200 focus:outline-none {{ $patientSex === 'Male' ? $sexOn : $sexOff }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="14" r="5" /><line x1="21" y1="3" x2="15" y2="9" /><polyline points="16 3 21 3 21 8" /></svg>
                                Male
                            </button>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <div class="flex flex-col grow gap-2">
                            <label class="text-sm font-semibold text-[#454646]">What is the patient's dob?</label>
                            <div class="preview relative" id="dob-calendar">
                                <input type="text" placeholder="Select DOB" value="{{ $patient['dob'] }}" maxlength="10" class="{{ $textCls }} datepicker-dob" id="patient_date">
                                <div class="absolute right-2 top-2.5 pointer-events-none">{!! $calendarIcon !!}</div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2" @if ($patientAge > 16) style="display:none;" @endif id="guardianDetail">
                            <label class="text-sm font-semibold text-[#454646]">Guardian Detail</label>
                            <div class="grid grid-cols-3 gap-3 ">
                                <div class="preview relative">
                                    <select class="{{ $selectCls }}" id="guardian_title">
                                        <option value="Mr." selected>Mr.</option>
                                        <option value="Mrs.">Mrs.</option>
                                        <option value="Ms.">Ms.</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="preview relative"><input type="text" placeholder="First Name" class="{{ $textCls }}" id="guardian_firstname"></div>
                                <div class="preview relative"><input type="text" placeholder="Last Name" class="{{ $textCls }}" id="guardian_surname"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Validation error --}}
                    <div id="intake-error" class="hidden flex items-center gap-2 bg-red-50 border border-red-200 rounded-lg px-4 py-2.5 text-xs text-red-600">
                        {!! $errorIcon !!}
                        <span class="error-text"></span>
                    </div>
                </div>
            </div>

            {{-- Steps 1–N — one question at a time --}}
            <div id="step-questions" class="hidden flex flex-col flex-1 gap-0 overflow-hidden">
                <div class="flex flex-col flex-1 gap-4 px-5 py-4 overflow-y-auto">
                    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 flex flex-col gap-5 min-h-[300px]" id="pgd-question-card"></div>
                    <div id="intake-pgderror" class="hidden flex items-center gap-2 bg-red-50 border border-red-200 rounded-lg px-4 py-2.5 text-xs text-red-600">
                        {!! $errorIcon !!}
                        <span class="error-text"></span>
                    </div>
                </div>
            </div>

            {{-- Footer buttons --}}
            <div class="flex items-center justify-between py-3.5 px-5 pb-0">
                <div class="flex items-center gap-2.5 border-t border-slate-100 flex-shrink-0">
                    <button type="button" id="btn-cancel" class="{{ $outlineBtn }}" onclick="cancelPgdConsultation()">Cancel</button>
                    <button type="button" id="btn-prev1" class="opacity-40 cursor-not-allowed {{ $outlineBtn }}" disabled>Back</button>
                    <button type="button" id="btn-next"
                        class="inline-flex items-center gap-1.5 px-5 py-2 rounded-md bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white text-[13px] font-medium shadow-sm hover:opacity-90 transition">
                        <span class="btn-text">Next</span>
                    </button>
                </div>

                {{-- Save button (once there's a result) --}}
                <div id="pgd-finish" class="hidden">
                    <button type="button" id="btn-save-vitals" onclick="openPopup('pgdEndConfirm')"
                        class="w-fit flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white text-sm font-semibold shadow-sm hover:opacity-90 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" /><polyline points="17 21 17 13 7 13 7 21" /><polyline points="7 3 7 8 15 8" /></svg>
                        End Consultation
                    </button>

                    {{-- isAddAction: what to do with a passed screening. --}}
                    <div class="hidden flex justify-end items-center px-8 py-6 relative" id="pgd-add-action">
                        <div id="pgd-action-popover" class="hidden absolute bottom-full right-8 mb-3 z-[150] w-[380px] bg-white rounded-lg shadow-2xl border border-slate-200 overflow-hidden transform transition-all origin-bottom-right">
                            <div class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-6 py-3 flex items-center justify-between">
                                <h2 class="text-white text-lg font-medium">Select an action</h2>
                                <a class="text-white/80 hover:text-white cursor-pointer" onclick="togglePgdActions(false)">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                                </a>
                            </div>
                            <div class="bg-white p-4 grid grid-cols-3 gap-3">
                                <button type="button" onclick="pgdAction('vaccine')"
                                    class="w-full py-2.5 px-2 flex flex-col gap-2 rounded-lg text-sm font-semibold border border-[var(--theme-color)] text-[var(--theme-color)] hover:opacity-90 shadow-sm transition-all active:scale-[0.98]">
                                    <span class="flex justify-center">
                                        <svg class="size-7" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="200px" width="200px" xmlns="http://www.w3.org/2000/svg"><path d="M196,116l-89.66,89.66a8,8,0,0,1-5.65,2.34H48V155.31a8,8,0,0,1,2.34-5.65L140,60Z" opacity="0.2"></path><path d="M237.66,66.34l-48-48a8,8,0,0,0-11.32,11.32L196.69,48,168,76.69,133.66,42.34a8,8,0,0,0-11.32,11.32L128.69,60l-84,84A15.86,15.86,0,0,0,40,155.31v49.38L18.34,226.34a8,8,0,0,0,11.32,11.32L51.31,216h49.38A15.86,15.86,0,0,0,112,211.31l84-84,6.34,6.35a8,8,0,0,0,11.32-11.32L179.31,88,208,59.31l18.34,18.35a8,8,0,0,0,11.32-11.32ZM100.69,200H56V155.31l18-18,20.34,20.35a8,8,0,0,0,11.32-11.32L85.31,126,98,113.31l20.34,20.35a8,8,0,0,0,11.32-11.32L109.31,102,140,71.31,184.69,116Z"></path></svg>
                                    </span>
                                    Vaccine
                                </button>
                                <button type="button" onclick="pgdAction('prescription')"
                                    class="w-full py-2.5 px-2 flex flex-col gap-2 rounded-lg text-sm font-semibold border border-[var(--theme-color)] text-[var(--theme-color)] hover:opacity-90 shadow-sm transition-all active:scale-[0.98]">
                                    <span class="flex justify-center">
                                        <svg class="size-7" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" height="200px" width="200px" xmlns="http://www.w3.org/2000/svg"><path d="M217.4 27.43c-27.9.47-53.1 17.11-64.5 42.84l136.5 41.23c6-35.79-15.5-70.49-50.1-81.02-6.2-1.88-12.7-2.91-19.2-3.05h-2.7zm-69.7 60.08c-6.1 35.89 15.4 70.69 50.1 81.19 34.8 10.5 71.9-6.7 86.5-40zm265.5 44.29c-25.3.1-52.2 12.3-72.5 41L215.9 349.7c-33.5 47.4-18.9 97 14.1 120.4 33.1 23.5 84.6 20.8 118.1-26.6l124.7-176.8c33.5-47.5 18.9-97-14.1-120.5-12.4-8.8-27.3-13.9-43-14.4zm-1.8 17.3c1.3 0 2.6 0 3.8.1 12.1.5 23.5 4.8 33.1 11.7 25.7 18.2 38.6 54.5 9.7 95.4l-64.5 91.5c-35.8-9.6-81.8-42.3-102.7-73l64.7-91.6c16.9-23.9 37-33.7 55.9-34.1zM91.25 225.3c-9.62.1-19.11 2.1-27.93 6-33.11 14.5-50.34 51.5-40.24 86.3l130.72-57.1c-13.1-22.1-36.9-35.5-62.55-35.2zm69.65 51.6L30.2 334.1c18.45 31.4 57.3 44 90.6 29.5 33.2-14.6 50.4-51.8 40.1-86.7z"></path></svg>
                                    </span>
                                    Prescription
                                </button>
                                <button type="button" onclick="pgdAction('summary')"
                                    class="w-full py-2.5 px-2 flex flex-col gap-2 rounded-lg text-sm font-semibold border border-[var(--theme-color)] text-[var(--theme-color)] hover:opacity-90 shadow-sm transition-all active:scale-[0.98]">
                                    <span class="flex justify-center">
                                        <svg class="size-7" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" height="200px" width="200px" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke-linejoin="round" stroke-width="32" d="M416 221.25V416a48 48 0 0 1-48 48H144a48 48 0 0 1-48-48V96a48 48 0 0 1 48-48h98.75a32 32 0 0 1 22.62 9.37l141.26 141.26a32 32 0 0 1 9.37 22.62z"></path><path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M256 56v120a32 32 0 0 0 32 32h120"></path></svg>
                                    </span>
                                    Summary
                                </button>
                            </div>
                        </div>
                        <button type="button" onclick="togglePgdActions()"
                            class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-2.5 px-6 rounded-lg font-bold cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white hover:opacity-95 active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus stroke-1.5 mr-2 h-4 w-4"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
                            Add Action
                        </button>
                    </div>
                </div>
            </div>
        </div>{{-- end wizard --}}
    </div>

    <div class="w-[400px] min-w-[400px] flex-shrink-0 flex flex-col bg-white">
        <div class="z-10 bg-white px-4 py-3 border-b border-slate-200">
            <div class="flex items-stretch border border-slate-200 rounded-lg overflow-hidden shadow-sm">
                <button id="pgd-tab-notes-btn" onclick="pgdSwitchTab('notes', this)"
                    class="pgd-tab-btn flex flex-1 items-center justify-center gap-2 py-2.5 px-3 text-sm text-white bg-gradient-to-t from-[#002B56] to-[#0070D5] cursor-pointer transition">
                    <svg class="size-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 27 27" fill="none"><path d="M3.08648e-07 19.6667C3.08648e-07 20.8159 0.456546 21.9181 1.2692 22.7308C2.08186 23.5435 3.18406 24 4.33333 24H10.8867L11.3613 22.1027L11.388 22H4.33333C3.7145 22 3.121 21.7542 2.68342 21.3166C2.24583 20.879 2 20.2855 2 19.6667V10.6667H6.33333L6.57867 10.66C7.68374 10.5973 8.72295 10.1142 9.4831 9.30964C10.2433 8.50511 10.6667 7.44018 10.6667 6.33333V2H19.6667C20.9547 2 22 3.04533 22 4.33333V10.976C22.6387 10.7227 23.3253 10.6253 24 10.6827V4.33333C24 3.18406 23.5435 2.08186 22.7308 1.2692C21.9181 0.456546 20.8159 0 19.6667 0H10.4947C9.69948 0.000346607 8.93695 0.316386 8.37467 0.878667L0.877334 8.37333C0.315215 8.93617 -0.000360263 9.69921 3.08648e-07 10.4947V19.6667ZM6.33333 8.66667H3.41467L8.66667 3.41467V6.33333L8.65867 6.52533C8.61048 7.10893 8.34462 7.65308 7.91386 8.04976C7.48309 8.44644 6.91892 8.66665 6.33333 8.66667ZM21.4667 12.8933L13.596 20.7627C13.1382 21.222 12.813 21.7964 12.6547 22.4253L12.044 24.8667C11.9833 25.1096 11.9865 25.3641 12.0534 25.6053C12.1203 25.8466 12.2485 26.0665 12.4256 26.2434C12.6027 26.4204 12.8227 26.5485 13.064 26.6152C13.3053 26.6819 13.5598 26.6849 13.8027 26.624L16.2427 26.0147C16.8722 25.8562 17.4471 25.5305 17.9067 25.072L25.776 17.2027C26.3255 16.6268 26.6278 15.8588 26.6185 15.0628C26.6091 14.2669 26.2888 13.5062 25.726 12.9434C25.1631 12.3805 24.4024 12.0602 23.6065 12.0508C22.8106 12.0415 22.0426 12.3439 21.4667 12.8933Z" fill="currentColor" /></svg>
                    Notes
                </button>
                <div class="w-px bg-slate-200 flex-shrink-0"></div>
                <button id="pgd-tab-vitals-btn" onclick="pgdSwitchTab('vitals', this)"
                    class="pgd-tab-btn flex flex-1 items-center justify-center gap-2 py-2.5 px-3 text-sm text-slate-600 bg-white cursor-pointer transition">
                    <svg class="w-5 h-5 flex-shrink-0 text-green-500" xmlns="http://www.w3.org/2000/svg" width="27" height="23" viewBox="0 0 27 23" fill="none"><path d="M7.33333 0C5.38841 0 3.52315 0.772617 2.14788 2.14788C0.772617 3.52315 0 5.38841 0 7.33333C0 8 0.12 8.66667 0.293333 9.33333H5.73333L7.42667 4.84C7.82667 3.77333 9.4 3.66667 9.90667 4.84L12.6667 12L13.4533 10.1067C13.6267 9.66667 14.0933 9.33333 14.6667 9.33333H26.3733C26.5467 8.66667 26.6667 8 26.6667 7.33333C26.6667 5.38841 25.894 3.52315 24.5188 2.14788C23.1435 0.772617 21.2783 0 19.3333 0C16.8533 0 14.6667 1.24 13.3333 3.12C12 1.24 9.81333 0 7.33333 0ZM1.33333 11.3333C0.979711 11.3333 0.640573 11.4738 0.390524 11.7239C0.140476 11.9739 0 12.313 0 12.6667C0 13.0203 0.140476 13.3594 0.390524 13.6095C0.640573 13.8595 0.979711 14 1.33333 14H4.58667L12 21.3333C13.3333 22.5333 13.3333 22.5333 14.6667 21.3333L22.08 14H25.3333C25.687 14 26.0261 13.8595 26.2761 13.6095C26.5262 13.3594 26.6667 13.0203 26.6667 12.6667C26.6667 12.313 26.5262 11.9739 26.2761 11.7239C26.0261 11.4738 25.687 11.3333 25.3333 11.3333H15.2L13.96 14.4C13.4267 15.7467 11.8933 15.56 11.4 14.44L8.66667 7.33333L7.38667 10.44C7.18667 10.9467 6.73333 11.3333 6.13333 11.3333H1.33333Z" fill="currentColor" /></svg>
                    Vitals
                </button>
            </div>
        </div>
        <div id="pgd-tab-notes" class="flex flex-col gap-4 p-4 h-10 grow overflow-y-auto">
            @foreach ($tagSections as $type => $section)
                <div class="flex flex-col gap-2" id="section-{{ $type }}">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-bold text-[#454646]">{{ $section['title'] }}</span>
                        <a href="javascript:void(0)" data-add-tag="{{ $type }}" class="inline-flex items-center gap-1 text-xs font-semibold text-darkBlue transition">
                            {!! $plus !!}
                            Add
                        </a>
                    </div>
                    <div id="{{ $type }}-list" class="border border-slate-200 rounded-md px-3 py-2 flex flex-wrap gap-2 min-h-[40px] items-center bg-white">
                        <span class="empty-text text-xs text-slate-400 italic">{{ $section['empty'] }}</span>
                    </div>
                    <div id="{{ $type }}-input-wrapper" class="hidden flex items-center gap-2">
                        <div class="relative flex-1">
                            <input data-tag-input="{{ $type }}" type="text" placeholder="{{ $section['placeholder'] }}"
                                class="w-full border border-[#0070D5] rounded-md px-3 py-1.5 text-[13px] text-[#454646] placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition pr-20">
                            <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[10px] text-slate-400 pointer-events-none">↵ Enter</span>
                        </div>
                        <button type="button" data-cancel-tag="{{ $type }}" class="btn-cancel-add text-xs text-slate-400 hover:text-slate-600 transition whitespace-nowrap">Cancel</button>
                    </div>
                </div>
            @endforeach

            <div id="pgd-assessment-summary">
                <p class="text-sm font-semibold text-[#454646] mb-3">Clinical Assessment</p>
                <div id="assessment-summary-list1" class="hidden flex flex-col gap-2"></div>
                <div id="summary-empty-state" class="flex flex-col items-center gap-2 py-6 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4" /><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" /></svg>
                    <p class="text-xs text-slate-400 italic">Answers will appear here as you go.</p>
                </div>
            </div>

            <div class="rounded-lg ">
                <div class="py-2"><span class="text-[13px] font-semibold text-[#454646]">Clinical Decision</span></div>
                <div class=""><textarea class="{{ $areaCls }}" style="min-height: 100px;" placeholder="Add clinical decision" id="clinicianDecision"></textarea></div>
            </div>
            <div>
                <span class="text-[13px] font-semibold text-[#454646] block mb-2">Safety netting and advice given</span>
                <textarea class="{{ $areaCls }}" style="min-height:  100px;" placeholder="Any safety netting you've put in place" id="saftyNettingAdvice"></textarea>
            </div>
            <div>
                <span class="text-[13px] font-semibold text-[#454646] block mb-2">Notes</span>
                <textarea class="{{ $areaCls }}" style="min-height:  100px;" placeholder="Add notes…" id="quickNote"></textarea>
            </div>
        </div>
        <div id="pgd-tab-vitals" class="hidden flex-col gap-5 p-5 h-[80vh] overflow-y-auto">
            <h2 class="text-lg font-bold text-[#002B56]">Vitals</h2>
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-[#454646]">Respiratory rate (Resp/min)</label>
                <input type="number" class="{{ $vitalCls }}" placeholder="Add respiratory rate (bpm)" data-vital="Respiratory Rate">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-[#454646]">Heart rate (bpm)</label>
                <input type="number" class="{{ $vitalCls }}" placeholder="Add heart rate (bpm)" data-vital="Heart Rate">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-[#454646]">Tympanic temperature (°C)</label>
                <input type="text" class="{{ $vitalCls }}" placeholder="Add tympanic temperature (°C)" data-vital="Tympanic Temperature">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-[#454646]">Blood oxygen saturation (%)</label>
                <input type="number" class="{{ $vitalCls }}" placeholder="Add blood oxygen saturation (%)" data-vital="Blood Oxygen Saturation">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-bold text-[#454646]">Blood pressure (mmHg)</label>
                <div class="flex items-center gap-2">
                    <input type="number" class="{{ $pairCls }}" placeholder="Systolic" id="input-bp-systolic">
                    <span class="text-slate-400 font-semibold text-base select-none flex-shrink-0">/</span>
                    <input type="number" class="{{ $pairCls }}" placeholder="Diastolic" id="input-bp-diastolic">
                </div>
            </div>
            <div id="vitals-bmi-calculator" class="flex flex-col gap-4">
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-bold text-[#454646]">Weight & Height</label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="input-weight" class="{{ $pairCls }}" placeholder="Weight (kg)" data-vital="Weight">
                        <span class="text-slate-400 font-semibold text-base select-none flex-shrink-0">/</span>
                        <input type="number" id="input-height" class="{{ $pairCls }}" placeholder="Height (cm)" data-vital="Height">
                    </div>
                </div>
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <label class="text-sm font-bold text-[#454646]">BMI (kg/m²)</label>
                        <span id="bmi-auto-calc-label" class="hidden inline-flex items-center gap-1 text-[10px] font-semibold text-green-600 bg-green-50 border border-green-200 rounded-full px-2 py-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12" /></svg>
                            Auto-calculated
                        </span>
                    </div>
                    <div class="relative">
                        <input type="text" id="input-bmi" class="w-full border rounded-lg px-4 py-3 text-sm placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 transition border-slate-200 text-[#454646]" placeholder="Calculated from weight & height" data-vital="BMI (kg)">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('pharmacy.partials.pgd.loader', ['id' => 'questionloader'])
    @include('pharmacy.partials.pgd.loader', ['id' => 'pgdLoader'])

    {{-- Confirmation Modal --}}
    <section id="pgdEndConfirm" class="hidden" data-popup>
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-sm mx-4">
                <div class="flex items-center justify-center w-12 h-12 rounded-full bg-blue-100 mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z" /></svg>
                </div>
                <h3 class="text-center text-lg font-semibold text-gray-800">End Consultation?</h3>
                <p class="text-center text-sm text-gray-500 mt-1">Are you sure you want to end this consultation?</p>
                <div class="pt-2 hidden" id="pgd-consent">
                    <div class="flex items-center gap-2 py-2 text-s">
                        <input type="checkbox" id="pgd-consent-gained">
                        <label for="pgd-consent-gained">I have gained consent from the patient or guardian.</label>
                    </div>
                    <div class="flex items-center gap-2 py-2 text-s">
                        <input type="checkbox" id="pgd-consent-explained">
                        <label for="pgd-consent-explained">I have explained all potential side effects and provided the patient with the PIL</label>
                    </div>
                    <span class="text-red-500 text-sm" style="font-size:10px;">(Please confirm both conditions)</span>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" data-popup-close class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="button" onclick="endPgdConsultation()" class="flex-1 px-4 py-2 rounded-lg  bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white text-sm font-semibold hover:opacity-90 transition">Yes, End</button>
                </div>
            </div>
        </div>
    </section>
</div>

@include('pharmacy.partials.pgd.supply-popups')
@endsection

@push('scripts')
<script>
(function () {
    const flow = @json($flow);
    const storeUrl = @json(route('pharmacy-portal.pgd-consultation.store'));
    const patientUrl = @json($patientUrl);
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const ids = { patient_id: {{ $patient['id'] }}, clinician: {{ $clinician['id'] }}, pgd_id: {{ $product['id'] }} };
    const sexOn = @json($sexOn).split(' ');
    const sexOff = @json($sexOff).split(' ');
    const state = {
        step: 0, sex: @json(strtolower($patientSex)), index: 0, answers: [], result: 0, consultationId: null, summaryUrl: null,
        tags: flow.tags,
    };
    const $ = (sel) => document.querySelector(sel);
    const esc = (text) => String(text).replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
    const pause = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

    function showError(msg) { $('#intake-error .error-text').textContent = msg; $('#intake-error').classList.remove('hidden'); }
    function showPgdError(msg) { $('#intake-pgderror .error-text').textContent = msg; $('#intake-pgderror').classList.remove('hidden'); }

    // The questionloader overlay shows while the next question is fetched upstream.
    async function withLoader(fn) {
        $('#questionloader').classList.remove('rx-hidden');
        await pause(450);
        fn();
        $('#questionloader').classList.add('rx-hidden');
    }

    function ageFrom(dob) {
        const [d, m, y] = dob.split('/').map(Number);
        if (!d || !m || !y) { return NaN; }
        const today = new Date();
        let age = today.getFullYear() - y;
        if (today.getMonth() + 1 < m || (today.getMonth() + 1 === m && today.getDate() < d)) { age--; }
        return age;
    }

    function answerFor(key) {
        const i = flow.questions.findIndex((q) => q.key === key);
        return i >= 0 ? state.answers[i] : undefined;
    }

    // The API's BMI from the height and weight answers.
    function questionText(q) {
        if (!q.question.includes(':bmi')) { return q.question; }
        const h = parseFloat(answerFor('height')), w = parseFloat(answerFor('weight'));
        return q.question.replace(':bmi', h > 0 && w > 0 ? Math.round(w / ((h / 100) ** 2)) : '');
    }

    function renderHistory() {
        const list = $('#assessment-summary-list1');
        list.innerHTML = state.answers.map((answer, i) => {
            const pill = answer === 'Yes' ? 'bg-green-50 border-green-200 text-green-700' : answer === 'No' ? 'bg-red-50 border-red-200 text-red-600' : '';
            return `<div class="border border-slate-200 rounded-lg overflow-hidden">
                <div class="px-3 py-2 bg-slate-50 border-b border-slate-200 flex items-start gap-2"><span class="text-xs text-slate-700 leading-relaxed">${esc(questionText(flow.questions[i]))}</span></div>
                <div class="px-3 py-2"><span class="inline-flex items-center gap-1 border rounded-full px-2.5 py-0.5 text-xs font-semibold ${pill}">${esc(answer)}</span></div>
            </div>`;
        }).join('');
        list.classList.toggle('hidden', state.answers.length === 0);
        $('#summary-empty-state').classList.toggle('hidden', state.answers.length > 0);
    }

    function renderQuestion() {
        const card = $('#pgd-question-card');
        $('#intake-pgderror').classList.add('hidden');

        if (state.result !== 0) {
            const headings = { 1: ['text-green-500', 'You have passed the screening process'], 2: ['text-red-500', 'You have not passed the screening process'], 3: ['text-red-500', 'Screening process failed'] };
            const [color, heading] = headings[state.result];
            const advice = flow.advice[state.result].replace(':dose', esc(answerFor('dose') || '')).replace(/\n/g, '<br>');
            card.innerHTML = `<div class="bg-blue-50 border border-blue-100 rounded-lg px-4 py-3 text-xs text-[#002B56] leading-relaxed">
                <h5 class="font-bold !text-[18px] ${color}">${heading}</h5>${advice}</div>`;
            $('#btn-prev1').classList.add('hidden');
            $('#btn-next').classList.add('hidden');
            $('#pgd-finish').classList.remove('hidden');
            $('#pgd-consent').classList.toggle('hidden', state.result !== 1);
            return;
        }

        const q = flow.questions[state.index];
        let control = '';
        if (q.type === 1) {
            control = `<div class="flex border border-slate-300 rounded-lg overflow-hidden min-w-[140px] h-9">
                <label class="flex-1 cursor-pointer group border-r border-slate-300">
                    <input type="radio" name="pgd-answer" value="No" class="pgd-answer sr-only peer">
                    <div class="h-full flex items-center justify-center text-sm font-medium text-slate-500 transition-all peer-checked:bg-red-500 peer-checked:text-white hover:bg-slate-50">No</div>
                </label>
                <label class="flex-1 cursor-pointer group">
                    <input type="radio" name="pgd-answer" value="Yes" class="pgd-answer sr-only peer">
                    <div class="h-full flex items-center justify-center text-sm font-medium text-slate-500 transition-all peer-checked:bg-green-500 peer-checked:text-white hover:bg-slate-50">Yes</div>
                </label>
            </div>`;
        } else if (q.type === 2) {
            control = `<div class="flex border border-slate-300 rounded-lg overflow-hidden min-w-[140px] h-9">
                <select name="pgd-answer" id="pgd-answer" class="transition duration-200 ease-in-out w-full text-sm border-[var(--theme-color)] shadow-sm rounded-md focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 intro-x block w-full">
                    <option value="">Select option</option>${q.options.map((o) => `<option value="${esc(o)}">${esc(o)}</option>`).join('')}
                </select></div>`;
        } else {
            control = `<div class="flex border border-slate-300 rounded-lg overflow-hidden min-w-[140px] h-9">
                <input type="text" name="pgd-answer" id="pgd-answer" class="pgd-answer flex-1 min-w-0 border border-slate-200 rounded-lg px-3 py-3 text-sm text-[#454646] placeholder:text-slate-400 focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100 transition"
                    placeholder="Enter number" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="off" maxLength="5"></div>`;
        }
        card.innerHTML = `<div class="flex flex-col gap-2"><p id="question-text1" class="text-sm text-[#002B56]">${esc(questionText(q))}</p></div>
            <div class="flex items-center gap-3">${control}</div>`;

        const back = $('#btn-prev1');
        back.disabled = state.index === 0;
        back.classList.toggle('opacity-40', state.index === 0);
        back.classList.toggle('cursor-not-allowed', state.index === 0);
    }

    function renderStep() {
        $('#step-0').classList.toggle('hidden', state.step !== 0);
        $('#step-questions').classList.toggle('hidden', state.step === 0);
        if (state.step !== 0) { renderQuestion(); }
        renderHistory();
    }

    // --- biological Sex Selection ---
    document.querySelectorAll('.btn-sex-select').forEach((btn) => btn.addEventListener('click', () => {
        state.sex = btn.dataset.val;
        document.querySelectorAll('.btn-sex-select').forEach((b) => { b.classList.remove(...sexOn); b.classList.add(...sexOff); });
        btn.classList.remove(...sexOff);
        btn.classList.add(...sexOn);
        $('#intake-error').classList.add('hidden');
    }));

    // onDateSelected(): under-16s need a guardian.
    $('#patient_date').addEventListener('input', (e) => {
        const age = ageFrom(e.target.value);
        $('#guardianDetail').style.display = !isNaN(age) && age <= 16 ? '' : 'none';
        $('#intake-error').classList.add('hidden');
    });

    // --- Navigation: Next ---
    $('#btn-next').addEventListener('click', () => {
        if (state.step === 0) {
            const dob = $('#patient_date').value.trim();
            const age = ageFrom(dob);
            if (!$('#patient_title').value) { showError("Please enter the patient's title to continue."); return; }
            if (!state.sex && !dob) { showError("Please select a biological sex and enter the patient's dob to continue."); return; }
            if (!state.sex) { showError("Please select the patient's biological sex to continue."); return; }
            if (!dob) { showError("Please enter the patient's dob to continue."); return; }
            if (!age || isNaN(age) || age < 1) { showError('Please enter valid age min 1 year'); return; }
            if (age < 16 && !$('#guardian_firstname').value.trim()) { showError('Please enter guardian detail'); return; }
            withLoader(() => { state.step = 1; state.index = 0; renderStep(); });
            return;
        }

        const q = flow.questions[state.index];
        let ans = null;
        if (q.type === 1) { ans = document.querySelector('input[name="pgd-answer"]:checked')?.value; }
        else { ans = $('#pgd-answer').value.trim(); }
        if (!ans) { showPgdError('Please enter or select any option.'); return; }
        if (q.type === 3 && (parseFloat(ans) < q.min || parseFloat(ans) > q.max)) {
            showPgdError(`Please enter number between ${q.min} and ${q.max} .`);
            return;
        }

        withLoader(() => {
            state.answers[state.index] = ans;
            if (q.fail && q.fail[0] === ans) {
                state.result = q.fail[1];
            } else if (state.index === flow.questions.length - 1) {
                state.result = 1;
            } else {
                state.index++;
            }
            renderStep();
        });
    });

    // callbackquestion(): step back to the previous question.
    $('#btn-prev1').addEventListener('click', () => {
        if (state.index === 0 || state.result !== 0) { return; }
        withLoader(() => {
            state.index--;
            state.answers.length = state.index;
            renderStep();
        });
    });

    // cancelConsultation(): back to where it was started from.
    window.cancelPgdConsultation = () => { window.location.href = patientUrl; };

    // --- Tag Management ---
    function renderTags(type) {
        const list = document.getElementById(`${type}-list`);
        list.querySelectorAll('.tag-item').forEach((el) => el.remove());
        list.querySelector('.empty-text').classList.toggle('hidden', state.tags[type].length > 0);
        state.tags[type].forEach((tag, idx) => {
            list.insertAdjacentHTML('beforeend', `<span class="tag-item inline-flex items-center gap-1.5 bg-blue-50 border border-blue-200 text-[#0070D5] text-xs font-medium px-2.5 py-1 rounded-full transition group">
                <span class="[overflow-wrap:anywhere]">${esc(tag)}</span>
                <button type="button" data-type="${type}" data-idx="${idx}" class="btn-remove-tag w-3.5 h-3.5 flex items-center justify-center rounded-full text-blue-300 hover:bg-red-100 hover:text-red-500 transition focus:outline-none"><svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12" /></svg></button>
            </span>`);
        });
    }
    document.addEventListener('click', (e) => {
        const remove = e.target.closest('.btn-remove-tag');
        if (remove) { state.tags[remove.dataset.type].splice(Number(remove.dataset.idx), 1); renderTags(remove.dataset.type); return; }
        const add = e.target.closest('[data-add-tag]');
        if (add) { document.getElementById(`${add.dataset.addTag}-input-wrapper`).classList.remove('hidden'); document.querySelector(`[data-tag-input="${add.dataset.addTag}"]`).focus(); return; }
        const cancel = e.target.closest('[data-cancel-tag]');
        if (cancel) { document.getElementById(`${cancel.dataset.cancelTag}-input-wrapper`).classList.add('hidden'); document.querySelector(`[data-tag-input="${cancel.dataset.cancelTag}"]`).value = ''; }
    });
    document.querySelectorAll('[data-tag-input]').forEach((input) => input.addEventListener('keydown', (e) => {
        const type = input.dataset.tagInput;
        if (e.key === 'Enter') {
            const val = input.value.trim();
            if (val) { state.tags[type].push(val); renderTags(type); }
            input.value = '';
            document.getElementById(`${type}-input-wrapper`).classList.add('hidden');
        } else if (e.key === 'Escape') {
            input.value = '';
            document.getElementById(`${type}-input-wrapper`).classList.add('hidden');
        }
    }));

    // --- BMI Calculator ---
    function calculateBMI() {
        const w = parseFloat($('#input-weight').value), h = parseFloat($('#input-height').value);
        const bmi = $('#input-bmi');
        const auto = ['bg-green-50', 'border-green-300', 'text-green-700', 'cursor-default'];
        if (w > 0 && h > 0) {
            bmi.value = (w / ((h / 100) ** 2)).toFixed(1);
            bmi.classList.add(...auto);
            bmi.readOnly = true;
            $('#bmi-auto-calc-label').classList.remove('hidden');
        } else {
            bmi.value = '';
            bmi.classList.remove(...auto);
            bmi.readOnly = false;
            $('#bmi-auto-calc-label').classList.add('hidden');
        }
    }
    $('#input-weight').addEventListener('input', calculateBMI);
    $('#input-height').addEventListener('input', calculateBMI);

    window.pgdSwitchTab = function (tab, clickedBtn) {
        ['notes', 'vitals'].forEach((t) => { const pane = document.getElementById('pgd-tab-' + t); pane.classList.add('hidden'); pane.classList.remove('flex'); });
        document.querySelectorAll('.pgd-tab-btn').forEach((btn) => { btn.classList.remove('bg-gradient-to-t', 'from-[#002B56]', 'to-[#0070D5]', 'text-white'); btn.classList.add('bg-white', 'text-slate-600'); });
        const vitalsIcon = document.querySelector('#pgd-tab-vitals-btn svg');
        vitalsIcon.classList.toggle('text-green-500', tab !== 'vitals');
        vitalsIcon.classList.toggle('text-white', tab === 'vitals');
        const activePane = document.getElementById('pgd-tab-' + tab);
        activePane.classList.remove('hidden');
        activePane.classList.add('flex');
        clickedBtn.classList.remove('bg-white', 'text-slate-600');
        clickedBtn.classList.add('bg-gradient-to-t', 'from-[#002B56]', 'to-[#0070D5]', 'text-white');
    };

    // saveVitals(): store the consultation; a failed screening goes straight to its summary,
    // a passed one offers Add Action (vaccine, prescription or summary).
    window.endPgdConsultation = async function () {
        if (state.result === 1 && !($('#pgd-consent-gained').checked && $('#pgd-consent-explained').checked)) { return; }
        closePopup($('#pgdEndConfirm'));
        $('#pgdLoader').classList.remove('rx-hidden');

        const vitals = {};
        document.querySelectorAll('[data-vital]').forEach((el) => { if (el.value.trim()) { vitals[el.dataset.vital] = el.value.trim(); } });
        const sys = $('#input-bp-systolic').value.trim(), dia = $('#input-bp-diastolic').value.trim();
        if (sys) { vitals['Blood Pressure'] = dia ? `${sys}/${dia}` : sys; }

        const response = await fetch(storeUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({
                ...ids, result: state.result,
                answers: state.answers.map((answer, i) => ({ question: questionText(flow.questions[i]), answer })),
                tags: state.tags, vitals,
                clinician_decision: $('#clinicianDecision').value, safty_netting_advice: $('#saftyNettingAdvice').value, note: $('#quickNote').value,
            }),
        });
        if (!response.ok) {
            $('#pgdLoader').classList.add('rx-hidden');
            Swal.fire({ title: 'Something went wrong. Please try again.', icon: 'warning', confirmButtonText: 'OK' });
            return;
        }
        const saved = await response.json();
        if (state.result !== 1) { window.location.href = saved.summary_url; return; }

        state.consultationId = saved.id;
        state.summaryUrl = saved.summary_url;
        $('#pgdLoader').classList.add('rx-hidden');
        // The temporary answers are cleared once the consultation is saved.
        state.answers = [];
        renderHistory();
        $('#btn-save-vitals').classList.add('hidden');
        $('#pgd-add-action').classList.remove('hidden');
        ['clinicianDecision', 'saftyNettingAdvice', 'quickNote'].forEach((id) => { document.getElementById(id).value = ''; });
    };

    window.togglePgdActions = function (open) {
        const popover = $('#pgd-action-popover');
        popover.classList.toggle('hidden', open === undefined ? !popover.classList.contains('hidden') : !open);
    };
    document.addEventListener('click', (e) => {
        if (!e.target.closest('#pgd-add-action')) { $('#pgd-action-popover').classList.add('hidden'); }
    });

    window.pgdAction = function (type) {
        togglePgdActions(false);
        if (type === 'summary') {
            // openSummary(); a vaccine recorded here is saved with it.
            if (window.pgdSupplyState.vaccine) { window.pgdSupplyState.id = state.consultationId; window.savePgdRequest([]); return; }
            $('#pgdLoader').classList.remove('rx-hidden');
            window.location.href = state.summaryUrl;
            return;
        }
        const vaccine = window.pgdSupplyState.vaccine;
        openPgdSupply(type, state.consultationId);
        window.pgdSupplyState.vaccine = vaccine;
    };

    Object.keys(state.tags).forEach(renderTags);
    renderStep();
})();
</script>
@endpush

@php
    // livewire/admin/pgd-screening/pgd-consultation-data.blade.php: the
    // summaryDetailPopup slide-over, for a PGD consultation ($c).
    // $canManage = managePgdAction (the patient's own pharmacy, group allow_pgd).
    $canManage ??= false;
    $info = $c['patient_info'];
    $prescription = $c['prescription'] ?? null;
    $vaccine = $c['vaccine'] ?? null;
    $tags = $c['tags'];
    $tagGroups = [
        'Allergies' => $tags['allergies'] ?? [],
        'Current Medicines' => $tags['medicines'] ?? [],
        'Relevant Medical History' => $tags['history'] ?? [],
        'Family History' => $tags['familyhistory'] ?? [],
        'Lifestyle' => $tags['socialhistory'] ?? [],
        'Examination' => $tags['examination'] ?? [],
    ];
    $hasTags = collect($tagGroups)->flatten()->isNotEmpty();
    $smallLabel = 'block text-[11px] font-bold uppercase tracking-wide text-slate-800 mb-1';
    $actionBtn = 'transition duration-200 border inline-flex items-center justify-center py-1.5 px-4 rounded-md font-bold cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white hover:opacity-95 active:scale-95';
@endphp
<section id="pgd-summary-{{ $c['id'] }}" class="hidden" data-popup data-pgd-summary="{{ $c['id'] }}">
    <div class="fixed inset-0 bg-black bg-opacity-25 z-[90]"></div>
    <div class="fixed transition overflow-visible duration-300 right-0 top-0 transform w-[90%] md:w-[960px] h-screen bg-white overflow-hidden z-[99]">
        <div class="top-0 h-full overflow-y-scroll" data-print-area>
            <div class="p-5 overflow-y-auto flex-1">
                <div class="grid grid-cols-12 gap-6">
                    <div class="intro-y col-span-12 lg:col-span-12 text-[#333] font-sans">
                        {{-- Client Details --}}
                        <div class="mb-8">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-lg font-bold">Patient Details</h3>
                                <div class="flex items-center gap-2" data-no-print>
                                    @if ($canManage && $c['status'] === 'Passed')
                                        @if (empty($vaccine))
                                            <button type="button" class="{{ $actionBtn }}" onclick="openPgdSupply('vaccine', {{ $c['id'] }})">
                                                <span class="translate-y-[-1px]">Administer Vaccine</span>
                                            </button>
                                        @endif
                                        @if (empty($prescription))
                                            <button type="button" class="{{ $actionBtn }}" onclick="openPgdSupply('prescription', {{ $c['id'] }})">
                                                <span class="translate-y-[-1px]">Supply Medication</span>
                                            </button>
                                        @endif
                                    @endif
                                    <!-- Print Button -->
                                    <button type="button" onclick="printPgdSummary(this)" class="w-[32px] h-[32px] flex items-center justify-center bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white rounded transition duration-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" version="1.1" width="682.66669" height="682.66669" viewBox="0 0 682.66669 682.66669"><defs><clipPath clipPathUnits="userSpaceOnUse" id="clipPathPrintPgd{{ $c['id'] }}"><path d="M 0,512 H 512 V 0 H 0 Z"/></clipPath></defs><g transform="matrix(1.3333333,0,0,-1.3333333,0,682.66667)"><g><g clip-path="url(#clipPathPrintPgd{{ $c['id'] }})"><g transform="translate(408,128)"><path d="m 0,0 h 29 c 33.14,0 60,26.86 60,60 v 120 c 0,33.14 -26.86,60 -60,60 h -362 c -33.14,0 -60,-26.86 -60,-60 V 60 c 0,-33.14 26.86,-60 60,-60 h 29" style="fill:none;stroke:#ffffff;stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"/></g><g transform="translate(432,208)"><path d="M 0,0 H -352" style="fill:none;stroke:#ffffff;stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"/></g><g transform="translate(134,15)"><path d="m 0,0 h 244 c 16.568,0 30,13.432 30,30 V 193 H -30 V 30 C -30,13.432 -16.568,0 0,0 Z" style="fill:none;stroke:#ffffff;stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"/></g><g transform="translate(296,144)"><path d="M 0,0 H -80" style="fill:none;stroke:#ffffff;stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"/></g><g transform="translate(296,80)"><path d="M 0,0 H -80" style="fill:none;stroke:#ffffff;stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"/></g><g transform="translate(128,304)"><path d="M 0,0 H -48" style="fill:none;stroke:#ffffff;stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"/></g><g transform="translate(164,497)"><path d="m 0,0 h 184 c 33.137,0 60,-26.863 60,-60 v -69 H -60 v 69 c 0,33.137 26.863,60 60,60 z" style="fill:none;stroke:#ffffff;stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1"/></g></g></g></g></svg>
                                    </button>
                                    <!-- Download Button -->
                                    <a href="javascript:void(0)" onclick="printPgdSummary(this)" class="relative group w-[32px] h-[32px] flex items-center justify-center rounded bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white">
                                        <svg viewBox="0 0 512 512" class="w-[14px] h-[14px] text-white"><path d="M256 398L122 264h88V32h92v232h88L256 398zM0 368v48c0 53 43 96 96 96h320c53 0 96-43 96-96v-48h-64v48c0 18-14 32-32 32H96c-18 0-32-14-32-32v-48H0z" fill="currentColor" /></svg>
                                    </a>
                                </div>
                            </div>
                            <div class="grid grid-cols-12 gap-y-4 gap-x-6 text-[13px] border p-3">
                                <div class="col-span-12 md:col-span-6"><span class="font-semibold mr-1">Patient Name:</span> {{ ucfirst($info['first_name']).' '.ucfirst($info['last_name']) }}</div>
                                <div class="col-span-12 md:col-span-3"><span class="font-semibold mr-1">Date of Birth:</span> {{ $info['dob'] }}</div>
                                <div class="col-span-12 md:col-span-3"><span class="font-semibold mr-1">Gender:</span> {{ $info['gender'] }}</div>
                                <div class="col-span-12"><span class="font-semibold mr-1">Address:</span> {{ $info['address'] }}</div>
                                <div class="col-span-12 md:col-span-4"><span class="font-semibold mr-1">Mobile Number:</span> {{ $info['contact_number'] }}</div>
                                <div class="col-span-12 md:col-span-8"><span class="font-semibold mr-1">Last Application:</span> {{ $c['last_application'] ?? '-' }}</div>
                            </div>
                        </div>

                        @if (! empty($c['vitals']))
                            <div class="mb-8">
                                <h3 class="text-lg font-bold mb-3">Vitals:</h3>
                                <div class="grid grid-cols-2 gap-4 text-[14px] text-slate-700 border p-3">
                                    @foreach ($c['vitals'] as $label => $value)
                                        <div><span class="font-semibold">{{ $label }}:</span> <span>{{ $value }}</span></div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($hasTags)
                            {{-- Additional Info --}}
                            <div class="mb-8">
                                <h3 class="text-lg font-bold mb-3">Patient Additional Info:</h3>
                                <div class="grid grid-cols-3 gap-4 text-[14px] text-slate-700 border p-3">
                                    @foreach ($tagGroups as $heading => $items)
                                        @if (! empty($items))
                                            <div class="mb-6">
                                                <h3 class="text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide pb-1">{{ $heading }}</h3>
                                                <ul class="list-disc list-inside space-y-1">
                                                    @foreach ($items as $item)
                                                        <li class="text-sm text-slate-600">{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (! empty($c['clinician_decision']))
                            <div class="mb-8">
                                <h3 class="text-lg font-bold mb-3">Clinician Decision:</h3>
                                <div class="flex flex-col gap-6 text-[14px] leading-relaxed border p-3">
                                    <p class="text-slate-600">{{ $c['clinician_decision'] }}</p>
                                </div>
                            </div>
                        @endif

                        @if (! empty($c['note']))
                            <div class="mb-8">
                                <h3 class="text-lg font-bold mb-3">Note:</h3>
                                <div class="flex flex-col gap-6 text-[14px] leading-relaxed border p-3">
                                    <p class="text-slate-600">{{ $c['note'] }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Consultation Details --}}
                        <div class="mb-8">
                            <h3 class="text-lg font-bold mb-4 pb-1">Consultation Details</h3>
                            <div class="grid grid-cols-12 gap-y-4 gap-x-6 text-[13px] border p-3">
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Number</div><div class="text-slate-600">{{ $c['order_no'] }}</div></div>
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Date</div><div class="text-slate-600">{{ $c['consultation_date'] }}</div></div>
                                <div class="col-span-12 md:col-span-3">
                                    <div class="font-semibold mb-1">Status</div>
                                    <div class="{{ $c['status'] === 'Passed' ? 'text-green-600' : 'text-red-600' }} font-medium">{{ $c['status'] }}</div>
                                </div>
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Pharmacy</div><div class="text-slate-600">{{ ($prescription || $vaccine) ? $c['pharmacy']['name'] : '--' }}</div></div>
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Age</div>{{ $info['patient_age'] }}</div>
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Clinician Name</div><div class="text-slate-600">{{ $c['clinician']['name'] }}</div></div>
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Clinician GPhC Number</div><div class="text-slate-600">{{ $c['clinician']['gphc_number'] }}</div></div>
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Request Date</div><div class="text-slate-600">{{ $c['consultation_date'] }}</div></div>
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Issue Date</div><div class="text-slate-600">{{ ($prescription || $vaccine) ? $c['consultation_date'] : 'N/A' }}</div></div>
                                <div class="col-span-12 md:col-span-3"><div class="font-semibold mb-1">Condition / Service</div><div class="text-slate-600 font-medium">{{ $c['product']['product_name'] }}</div></div>
                            </div>
                        </div>

                        {{-- Questionnaire --}}
                        @if (! empty($c['questionnaire']))
                            <div class="mb-8">
                                <h3 class="text-lg font-bold mb-3">Questionnaire</h3>
                                <div class="flex flex-col gap-4 text-[13px] leading-relaxed border p-3">
                                    @foreach ($c['questionnaire'] as $qa)
                                        <div class="flex gap-4 group">
                                            <div class="w-8 text-slate-400 font-medium flex-shrink-0">{{ $loop->iteration }}</div>
                                            <div class="flex-1 min-w-0 text-slate-700 break-words">{{ $qa['question'] }}</div>
                                            <div class="text-right {{ $qa['answer'] === 'Yes' ? 'text-green-600' : ($qa['answer'] === 'No' ? 'text-red-600' : '') }} font-bold flex-shrink-0 max-w-[45%] break-words">{{ $qa['answer'] }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (! empty($c['safty_netting_advice']))
                            <div class="mb-8">
                                <h3 class="text-lg font-bold mb-3">Safty Netting Advice:</h3>
                                <div class="flex flex-col gap-6 text-[14px] leading-relaxed border p-3">
                                    <p class="text-slate-600">{!! nl2br(e($c['safty_netting_advice'])) !!}</p>
                                </div>
                            </div>
                        @endif

                        @if (! empty($prescription))
                            <div class="overflow-auto mb-8">
                                <h2 class="text-lg font-bold mb-3">{{ $c['status'] === 'Passed' ? 'Supply Medication' : 'Prescription' }}</h2>
                                <div class="flex flex-col gap-3 border rounded-md p-3">
                                    @foreach ($prescription as $key => $value)
                                        <div class="rounded-md border border-gray-200 p-3">
                                            <div class="font-semibold text-[14px] text-slate-800 break-words min-w-0 mb-3">{{ $key + 1 }}. {{ $value['medicine_name'] }}</div>
                                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-3 text-[13px]">
                                                <div class="min-w-0"><span class="{{ $smallLabel }}">Quantity</span><span class="text-slate-700 break-words">{{ $value['quantity'] }}</span></div>
                                                <div class="min-w-0"><span class="{{ $smallLabel }}">Dosage</span><span class="text-slate-700 break-words">{{ $value['dosage'] }}</span></div>
                                                <div class="min-w-0"><span class="{{ $smallLabel }}">Batch Number</span><span class="text-slate-700 break-words">{{ ($value['prescriptionBatchNumber'] ?? '') ?: 'N/A' }}</span></div>
                                                <div class="min-w-0"><span class="{{ $smallLabel }}">Expiry Date</span><span class="text-slate-700 break-words">{{ ($value['prescriptionExpiryDate'] ?? '') ?: 'N/A' }}</span></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (! empty($vaccine))
                            <div class="overflow-auto mb-8">
                                <h2 class="text-lg font-bold mb-3">{{ $c['status'] === 'Passed' ? 'Administer Vaccine' : 'Vaccine' }}</h2>
                                <div class="grid grid-cols-1 gap-4 border p-3">
                                    <div class="flex justify-between pb-2">
                                        <div class="font-medium">
                                            <span class="font-semibold mr-1">Name:</span> {{ $vaccine['name'] ?? 'N/A' }}
                                            <div class="flex items-center flex-wrap gap-y-4 gap-x-6 text-[13px]">
                                                @foreach ([
                                                    'Batch Number' => 'batch_number', 'Expiry Date' => 'expiry_date', 'Dosage' => 'dose',
                                                    'Route Of Administration' => 'vaccineRouteOfAdministration', 'Route Site' => 'vaccineRouteSite',
                                                    'Advice Given' => 'vaccineAdviceGiven', 'Adverse Events' => 'vaccineAdverseEvents',
                                                ] as $label => $field)
                                                    <div><span class="font-semibold mr-1">{{ $label }}:</span> {{ ($vaccine[$field] ?? '') ?: 'N/A' }}</div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="javascript:;" onclick="closePgdSummary(this)" class="fixed z-[999] top-4 right-[965px]">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </a>
</section>

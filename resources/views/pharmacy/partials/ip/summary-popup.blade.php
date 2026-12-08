@php
    // summaryDetail: a consultation's record, as the live IP pharmacy shows it
    // from the dashboard's View and the consultation history's Summary.
    $popupId = $popupId ?? 'ip-summary-'.$c['id'];
    $patient = $c['patient'];
    $notes = $c['notes'];
    $tagTitles = ['allergies' => 'Allergies', 'medicines' => 'Current Medicines', 'history' => 'Relevant Medical history', 'familyhistory' => 'Family history', 'socialhistory' => 'Lifestyle', 'examination' => 'Examination'];
    $heading = 'text-base font-bold text-slate-900 pb-2 mb-3 border-b border-slate-200';
    $details = [
        'Number' => $c['number'],
        'Date' => \Illuminate\Support\Str::before($c['issue_date'] ?? $c['request_date'], ' '),
        'Status' => $c['status'],
        'Pharmacy' => $c['pharmacy']['name'] ?? '--',
        'Age' => $c['age'],
        'Clinician Name' => $c['clinician']['name'] ?? '--',
        'Clinician GPhC Number' => $c['clinician']['gphc_number'] ?? '--',
        'Request Date' => $c['request_date'],
        'Issue Date' => isset($c['issue_date']) ? \Illuminate\Support\Str::before($c['issue_date'], ' ') : '--',
        'Condition / Service' => $c['service'],
    ];
@endphp
<section id="{{ $popupId }}" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-[99] p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl relative flex flex-col max-h-[90vh]">
            <button type="button" data-popup-close
                class="bg-white text-[#013464] w-11 h-11 rounded-full absolute -right-4 -top-4 flex justify-center items-center cursor-pointer shadow-md z-10">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <div class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-8 py-4 rounded-t-2xl flex-shrink-0">
                <h2 class="text-white text-xl font-bold text-center">Consultation Summary</h2>
            </div>
            <div class="px-8 py-6 overflow-y-auto grow space-y-6 text-[13px]">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="{{ $heading }}">Patient Details</h3>
                        <dl class="grid grid-cols-[150px_1fr] gap-y-2">
                            <dt class="font-semibold text-slate-800">Patient Name:</dt><dd class="text-slate-600">{{ $c['patient_name'] }}</dd>
                            <dt class="font-semibold text-slate-800">Date of Birth:</dt><dd class="text-slate-600">{{ $patient['dob'] }}</dd>
                            <dt class="font-semibold text-slate-800">Gender:</dt><dd class="text-slate-600">{{ $c['gender'] }}</dd>
                            <dt class="font-semibold text-slate-800">Address:</dt><dd class="text-slate-600">{{ $patient['address_line_1'] }}, {{ $patient['postcode'] }}</dd>
                            <dt class="font-semibold text-slate-800">Mobile Number:</dt><dd class="text-slate-600">{{ str_replace(' ', '', $patient['contact_number']) }}</dd>
                        </dl>
                    </div>
                    <div>
                        <h3 class="{{ $heading }}">Appointment Detail</h3>
                        <dl class="grid grid-cols-[150px_1fr] gap-y-2">
                            <dt class="font-semibold text-slate-800">Appointment Date:</dt><dd class="text-slate-600">{{ $c['appointment_date'] }}</dd>
                            <dt class="font-semibold text-slate-800">Appointment Status:</dt><dd class="text-slate-600">{{ $c['appointment_status'] }}</dd>
                            <dt class="font-semibold text-slate-800">Pharmacy:</dt><dd class="text-slate-600">{{ $c['pharmacy']['name'] ?? '--' }}</dd>
                        </dl>
                    </div>
                </div>

                @if (array_filter($notes['tags']))
                    <div>
                        <h3 class="{{ $heading }}">Patient Additional Info</h3>
                        <div class="space-y-2">
                            @foreach ($tagTitles as $type => $title)
                                @if (! empty($notes['tags'][$type]))
                                    <p><span class="font-semibold text-slate-800">{{ $title }}:</span> <span class="text-slate-600">{{ implode(', ', $notes['tags'][$type]) }}</span></p>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h3 class="{{ $heading }}">Consultation Details</h3>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-x-4 gap-y-4">
                        @foreach ($details as $label => $value)
                            <div>
                                <p class="text-slate-400 mb-0.5">{{ $label }}</p>
                                <p class="font-semibold text-slate-800">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="{{ $heading }}">Questionnaire</h3>
                    <div class="space-y-2">
                        @foreach ($c['questionnaire'] as $qa)
                            <div class="grid grid-cols-[24px_1fr] gap-x-2">
                                <span class="text-slate-400">{{ $loop->iteration }}</span>
                                <div>
                                    <p class="text-slate-800">{{ $qa['question'] }}</p>
                                    <p class="font-semibold text-slate-600">{{ $qa['answer'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($notes['clinical_decision'] || $notes['notes'] || $notes['vitals'])
                    <div>
                        <h3 class="{{ $heading }}">Clinical Assessment</h3>
                        <div class="space-y-2">
                            @if ($notes['clinical_decision'])
                                <p><span class="font-semibold text-slate-800">Clinical Decision:</span> <span class="text-slate-600">{{ $notes['clinical_decision'] }}</span></p>
                            @endif
                            @if ($notes['notes'])
                                <p><span class="font-semibold text-slate-800">Notes:</span> <span class="text-slate-600">{{ $notes['notes'] }}</span></p>
                            @endif
                            @if ($notes['vitals'])
                                <p><span class="font-semibold text-slate-800">Vitals:</span>
                                    <span class="text-slate-600">{{ collect($notes['vitals'])->map(fn ($value, $label) => $label.': '.$value)->implode(' | ') }}</span></p>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($c['status'] === \App\Support\Ip::CANCELLED)
                    <div>
                        <h3 class="{{ $heading }}">Cancellation</h3>
                        <p><span class="font-semibold text-slate-800">Reason:</span> <span class="text-slate-600">{{ $c['cancel_reason'] }}</span></p>
                    </div>
                @endif

                @if ($c['prescription'])
                    <div>
                        <h3 class="{{ $heading }}">Prescription</h3>
                        <div class="space-y-3">
                            @foreach ($c['prescription'] as $rx)
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $loop->iteration }}. {{ $rx['medicine_name'] }}</p>
                                    <div class="grid grid-cols-2 md:grid-cols-5 gap-x-4 mt-1">
                                        <p><span class="text-slate-400">Quantity:</span> <span class="text-slate-700">{{ $rx['quantity'] }}</span></p>
                                        <p><span class="text-slate-400">Price:</span> <span class="text-slate-700">£{{ number_format($rx['price'], 2) }}</span></p>
                                        <p class="md:col-span-3"><span class="text-slate-400">Dosage:</span> <span class="text-slate-700">{{ $rx['dosage'] }}</span></p>
                                    </div>
                                    @if ($rx['note'])
                                        <p class="mt-1"><span class="text-slate-400">Additional note:</span> <span class="text-slate-700">{{ $rx['note'] }}</span></p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <div class="flex justify-end px-8 py-4 border-t border-slate-100 flex-shrink-0">
                <a href="javascript:void(0)" onclick="printIpConsultation(this)"
                    class="w-[32px] h-[32px] flex items-center justify-center rounded bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white" title="Download PDF">
                    <i data-lucide="download" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</section>

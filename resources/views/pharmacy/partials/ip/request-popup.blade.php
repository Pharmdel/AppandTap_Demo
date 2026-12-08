{{-- openServiceForm: a new request's patient and the answers they gave in the app. --}}
<section id="ip-request-{{ $c['id'] }}" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-[99] p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl relative flex flex-col max-h-[90vh]">
            <button type="button" data-popup-close
                class="bg-white text-[#013464] w-11 h-11 rounded-full absolute -right-4 -top-4 flex justify-center items-center cursor-pointer shadow-md z-10">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <div class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-8 py-5 rounded-t-2xl flex-shrink-0">
                <h2 class="text-white text-2xl font-bold text-center">{{ $c['service'] }}</h2>
            </div>
            <div class="px-10 py-6 overflow-y-auto grow">
                <h3 class="text-xl font-bold text-slate-900 pb-3 border-b border-slate-200">Patient Detail</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5 py-6 text-[15px]">
                    <p><span class="font-bold text-slate-900">Patient Name:</span> <span class="text-slate-700 ml-1">{{ $c['patient_name'] }}</span></p>
                    <p><span class="font-bold text-slate-900">Date of Birth:</span> <span class="text-slate-700 ml-1">{{ $c['patient']['dob'] }}</span></p>
                    <p><span class="font-bold text-slate-900">Patient Email:</span> <span class="text-slate-700 ml-1">{{ $c['patient']['email'] }}</span></p>
                    <p><span class="font-bold text-slate-900">Mobile Number:</span> <span class="text-slate-700 ml-1">{{ str_replace(' ', '', $c['patient']['contact_number']) }}</span></p>
                </div>
                <h3 class="text-xl font-bold text-slate-900 pb-3 border-b border-slate-200">Questionnaire</h3>
                <div class="py-3">
                    @foreach ($c['questionnaire'] as $qa)
                        <div class="flex items-start justify-between gap-6 py-4 text-[15px]">
                            <span class="text-slate-800">{{ $loop->iteration }}. {{ $qa['question'] }}</span>
                            <span class="text-slate-600 text-right">{{ $qa['answer'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="flex justify-end px-10 py-5 flex-shrink-0">
                <button type="button" onclick="openIpGate({{ $c['id'] }}, 'start')"
                    class="inline-flex items-center gap-2 bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white text-base font-medium px-6 py-3 rounded-lg shadow-sm hover:opacity-90 transition-opacity">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Start Consultation
                </button>
            </div>
        </div>
    </div>
</section>

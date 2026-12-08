@php
    // group-dashboard.blade.php widgets as the IP pharmacy login shows them:
    // its consultation counts, then its own patients.
    $ipStats = \App\Support\Ip::stats();
    $ipPatients = collect($demo['staff_patients'])->where('pharmacy_id', $currentPharmacy['id']);
    $ipCards = [
        ['label' => 'Consultation', 'value' => $ipStats['consultations'], 'popup' => 'ip-completed-popup'],
        ['label' => 'Uncontactable Patients', 'value' => $ipStats['uncontactable']],
        ['label' => 'Outstanding Consultations', 'value' => $ipStats['outstanding'], 'popup' => 'ip-request-popup'],
        ['label' => 'No. of Patients', 'value' => $ipPatients->count(), 'url' => route('pharmacy-portal.patients')],
        ['label' => 'Active Patients', 'value' => $ipPatients->where('status', 'active')->count(), 'url' => route('pharmacy-portal.patients')],
    ];
@endphp
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-x-6 gap-y-5 col-span-12">
    @foreach ($ipCards as $card)
        <div class="p-4 bg-white rounded-3xl flex flex-col {{ isset($card['popup']) ? 'cursor-pointer' : '' }}" @isset($card['popup']) data-popup-open="{{ $card['popup'] }}" @endisset>
            <div class="flex items-center gap-2">
                @isset($card['url'])
                    <h3 class="text-grayish-blue font-medium text-sm mb-3 underline"><a href="{{ $card['url'] }}">{{ $card['label'] }}</a></h3>
                @else
                    <a href="javascript:void(0)" class="flex gap-[1px]">
                        <h3 class="text-grayish-blue font-medium text-sm mb-3 text-pretty {{ isset($card['popup']) ? 'underline' : '' }}">{{ $card['label'] }}</h3>
                        @isset($card['popup'])
                            <span class="shrink-0"><i data-lucide="arrow-up-right" class="stroke-1.5 w-5 h-5 text-[#368DDD]"></i></span>
                        @endisset
                    </a>
                @endisset
            </div>
            <p class="text-twilight-blue font-bold text-base leadigng-none mt-auto">{{ $card['value'] }}</p>
        </div>
    @endforeach
</div>

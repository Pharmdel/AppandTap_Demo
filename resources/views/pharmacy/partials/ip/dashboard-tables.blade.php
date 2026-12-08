@php
    // The IP pharmacy's dashboard tables: "IP Consultation" (requests from the
    // group's pharmacies still to consult on) and "Completed IP Consultation".
    $ipTables = [
        ['title' => 'IP Consultation', 'popup' => 'ip-request-popup', 'rows' => \App\Support\Ip::outstanding(), 'empty' => 'No consultation requests'],
        ['title' => 'Completed IP Consultation', 'popup' => 'ip-completed-popup', 'rows' => \App\Support\Ip::completed(), 'empty' => 'No completed consultations'],
    ];
@endphp
@foreach ($ipTables as $table)
    <div class="col-span-12 xl:col-span-12 relative">
        <div class="p-6 bg-white rounded-3xl h-full min-h-[375px] max-h-[375px] flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-4 flex-wrap">
                <div class="flex items-center gap-2">
                    <a href="javascript:void(0)" class="flex gap-[1px]" data-popup-open="{{ $table['popup'] }}">
                        <h2 class="text-twilight-blue font-bold text-sm text-pretty underline">{{ $table['title'] }}</h2>
                        <span class="shrink-0"><i data-lucide="arrow-up-right" class="stroke-1.5 w-5 h-5 text-[#368DDD]"></i></span>
                    </a>
                </div>
                <div class="select-type-2 relative"><select>{!! $periods('This Week') !!}</select></div>
            </div>
            <div class="flex-1 relative overflow-auto">
                <div class="overflow-auto theme-scroll px-[52px] mb-5">
                    @include('pharmacy.partials.ip.consultation-table', ['rows' => $table['rows'], 'empty' => $table['empty']])
                </div>
            </div>
        </div>
    </div>
@endforeach

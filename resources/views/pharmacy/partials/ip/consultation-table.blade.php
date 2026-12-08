@php
    use App\Support\Ip;

    // Same columns and actions as the live IP pharmacy's tables: View on a
    // new request, Continue on one under review, View (summary) once done.
    $td = 'py-3 px-2 text-xs leading-none text-twilight-blue font-semibold align-top';
    $btn = 'transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] border-darkBlue text-white';
    $reasonColors = collect(Ip::parkedReasons())->pluck('color', 'name');
@endphp
<table class="w-full text-left border-collapse">
    <thead class="sticky bg-white top-[-1px]">
        <tr>
            <th class="{{ $th }}">Patient/DOB</th>
            <th class="{{ $th }}">Request Date</th>
            <th class="{{ $th }}">Appointment Date</th>
            <th class="{{ $th }}">Issue Date</th>
            <th class="{{ $th }}">Service</th>
            <th class="{{ $th }} whitespace-nowrap">Status</th>
            <th class="{{ $th }} whitespace-nowrap">Payment Status</th>
            <th class="{{ $th }}">Pharmacy</th>
            <th class="{{ $th }} whitespace-nowrap">Clinician</th>
            <th class="{{ $th }} text-center whitespace-nowrap">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $c)
            <tr data-ip-request="{{ $c['id'] }}">
                <td class="{{ $td }} font-bold">
                    <div class="flex flex-col gap-1">
                        <span>{{ $c['patient_name'] }}</span>
                        <span class="text-gray-400 font-normal">{{ $c['patient']['dob'] }}</span>
                    </div>
                </td>
                <td class="{{ $td }}">{{ $c['request_date'] }}</td>
                <td class="{{ $td }}">{{ $c['appointment_date'] }}</td>
                <td class="{{ $td }}">{{ isset($c['issue_date']) ? \Illuminate\Support\Str::before($c['issue_date'], ' ') : 'N/A' }}</td>
                <td class="{{ $td }}">{{ $c['service'] }}</td>
                <td class="{{ $td }}">
                    {{ $c['status'] }}
                    @if ($c['parked'])
                        <span class="mt-1.5 flex items-center gap-1 font-medium text-[11px] cursor-help" title="{{ $c['parked']['remark'] }}">
                            <span class="w-2 h-2 rounded-full shrink-0" style="background: {{ $reasonColors[$c['parked']['reason']] ?? '#64748B' }}"></span>
                            {{ $c['parked']['reason'] }}
                        </span>
                    @endif
                </td>
                <td class="{{ $td }}">{{ $c['payment_status'] }}</td>
                <td class="{{ $td }}">{{ $c['pharmacy']['name'] ?? '--' }}</td>
                <td class="{{ $td }}">{{ $c['clinician'] ? $c['clinician']['name'].' ('.$c['clinician']['gphc_number'].')' : '--' }}</td>
                <td class="{{ $td }} text-center">
                    @if ($c['status'] === Ip::REQUESTED)
                        <button type="button" class="{{ $btn }}" data-popup-open="ip-request-{{ $c['id'] }}">View</button>
                    @elseif ($c['status'] === Ip::UNDER_REVIEW)
                        <button type="button" class="{{ $btn }}" onclick="openIpGate({{ $c['id'] }}, 'continue')">Continue</button>
                    @else
                        <button type="button" class="{{ $btn }}" data-popup-open="ip-summary-{{ $c['id'] }}">View</button>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="py-6 text-center text-xs text-twilight-blue font-semibold">{{ $empty }}</td>
            </tr>
        @endforelse
    </tbody>
</table>

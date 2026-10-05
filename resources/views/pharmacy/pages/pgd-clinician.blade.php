@extends('layouts.pharmacy')

@php
    use App\Support\Pgd;

    // admin/pgd-clinician/index.blade.php -> livewire/admin/pgd-clinician/index.blade.php
    $clinicians = collect(Pgd::clinicians());
    $assignedPgds = collect(Pgd::products())->filter(fn (array $p) => $p['assigned'] !== null);
    $consultations = collect(Pgd::consultations());
    $head = 'font-semibold px-5 py-3 whitespace-nowrap border-b-0';
    $input = 'transition duration-200 ease-in-out w-full text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 intro-x block min-w-full px-4 py-3';
    $label = 'inline-block mb-2 font-semibold';
    $checkSquare = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-square stroke-1.5 mr-2 h-4 w-4 -translate-y-[1px]"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>';
    $eye = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye stroke-1.5 size-6"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
    $calendar = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar stroke-1.5 h-5 w-5"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect><line x1="16" x2="16" y1="2" y2="6"></line><line x1="8" x2="8" y1="2" y2="6"></line><line x1="3" x2="21" y1="10" y2="10"></line></svg>';
    $closeX = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x stroke-1.5 w-5 h-5 w-8 h-8 text-slate-400"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>';
    $gradientBtn = 'transition duration-200 border shadow-sm inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white';
    // IP consultations each clinician has signed off (the History popup lists both kinds).
    $ipByClinician = collect($demo['staff_ip_consultations'])->groupBy('gphc_number');
@endphp

@section('content-class', 'pt-6')

@section('content')
<div>
    <div class="grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 mt-2 flex flex-wrap items-center sm:flex-nowrap">
            <button type="button" data-tw-toggle="modal" data-tw-target="#createPgdClinician"
                class="transition duration-200 inline-flex items-center justify-center py-2 px-3 rounded-md font-medium cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] border-blue text-white mr-2 shadow-md ">
                Add Clinician
            </button>
            <div class="mx-auto hidden text-slate-500 md:block"></div>
            <div class="mt-3 w-full sm:ml-auto sm:mt-0 sm:w-auto md:ml-0 flex">
                <div class="relative w-56 text-slate-500">
                    <input type="search" placeholder="Search..." data-list-search="[data-clinician-row]"
                        class="transition duration-200 ease-in-out text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 box w-full pr-10">
                    <div>
                        <i data-lucide="search" class="stroke-1.5 absolute inset-y-0 right-0 my-auto mr-3 h-4 w-4"></i>
                    </div>
                </div>
                <select class="transition duration-200 ease-in-out text-sm border-slate-200 shadow-sm rounded-md py-2 px-3 pr-8 box w-32 ml-2" data-clinician-status>
                    <option value="">Status</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
        </div>
        <!-- BEGIN: Data List -->
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
            <div class="lg:w-full w-max text-left -mt-2">
                <div>
                    <div class="flex">
                        <div class="w-1/12 {{ $head }} min-w-[50px]">No</div>
                        <div class="w-2/12 {{ $head }}">Name</div>
                        <div class="w-3/12 {{ $head }}">Email</div>
                        <div class="w-2/12 {{ $head }}">GPhC Number</div>
                        <div class="w-1/12 {{ $head }} min-w-[125px] text-center">Training</div>
                        <div class="w-1/12 {{ $head }} min-w-[125px] text-center">Agreement</div>
                        <div class="w-1/12 {{ $head }} text-center">Reset Pin</div>
                        <div class="w-1/12 {{ $head }} text-center">Status</div>
                        <div class="w-3/12 {{ $head }} text-center">Actions</div>
                    </div>
                </div>
                <div>
                    @foreach ($clinicians as $element)
                        <div class="flex transition duration-200 ease-in-out transform cursor-pointer border-b border-slate-200/60 hover:scale-[1.02] hover:relative hover:z-20 hover:shadow-md hover:border hover:rounded bg-white text-slate-800"
                            data-clinician-row data-status="{{ $element['status'] === 1 ? 'Active' : 'Inactive' }}">
                            <div class="w-1/12 px-5 py-3">{{ $loop->iteration }}</div>
                            <div class="w-2/12 px-5 py-3 max-w-2/12 break-all">{{ $element['name'] }}</div>
                            <div class="w-3/12 px-5 py-3 max-w-3/12 break-all">{{ $element['email'] }}</div>
                            <div class="w-2/12 px-5 py-3 max-w-2/12 break-all">{{ $element['gphc_number'] }}</div>
                            <div class="w-1/12 px-5 py-3 min-w-[125px]">
                                @if (count($element['pgds']) > 0)
                                    <a href="javascript:void(0)" data-popup-open="training-{{ $element['id'] }}" class="text-primary w-fit block mx-auto">{!! $eye !!}</a>
                                @endif
                            </div>
                            <div class="w-1/12 px-5 py-3 min-w-[125px]">
                                @if ($element['agreement_certificate'])
                                    <a href="javascript:void(0)" onclick="Swal.fire({ title: 'Prescriber Agreement Certificate', text: 'The uploaded PDF opens in a new tab on the live portal.', icon: 'info', confirmButtonText: 'Ok' })" class="text-primary w-fit block mx-auto">{!! $eye !!}</a>
                                @endif
                            </div>
                            <div class="w-1/12 px-5 py-3">
                                <a href="javascript:void(0);" class="flex items-center justify-center text-danger font-medium" title="Send PIN Reset Link" onclick="sendPinResetLink()">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock-refresh stroke-1.5 mr-2 h-4 w-4"><rect x="3" y="11" width="18" height="11" rx="2" ry="2" /><path d="M7 11V7a5 5 0 0 1 10 0v4" /><path d="M16 17h3v3" /><path d="M21 17a3 3 0 0 1-3 3" /></svg>
                                </a>
                            </div>
                            <div class="w-1/12 px-5 py-3">
                                <a href="javascript:void(0);" class="flex items-center justify-start {{ $element['status'] === 1 ? 'text-success' : 'text-danger' }} font-medium" onclick="event.preventDefault(); toggleClinicianStatus(this);">
                                    {!! $checkSquare !!}<span>{{ $element['status'] === 1 ? 'Active' : 'Inactive' }}</span>
                                </a>
                            </div>
                            <div class="w-3/12 px-5 py-3">
                                <div class="flex items-center justify-start gap-4">
                                    <a href="javascript:void(0);" onclick="editClinician({{ $element['id'] }})" class="flex items-center font-medium transition duration-200 cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-square stroke-1.5 mr-1 h-4 w-4 -translate-y-[1px]"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>Edit
                                    </a>
                                    <a class="flex items-center text-danger font-medium ml-2" href="javascript:void(0);" onclick="deleteClinician(this)">Delete</a>
                                    <a href="javascript:void(0);" data-popup-open="history-{{ $element['id'] }}" class="flex items-center font-medium transition duration-200 cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-history stroke-1.5 mr-1 h-4 w-4 -translate-y-[1px]"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M12 7v5l4 2"></path></svg>History
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- BEGIN: Pagination -->
        <div class="intro-y col-span-12 flex flex-wrap items-center sm:flex-row sm:flex-nowrap">
            @include('pharmacy.partials.pagination-footer', ['count' => $clinicians->count()])
        </div>
        <!-- END: Pagination -->
        <!-- END: Data List -->

        {{-- Create / Edit Pgd Clinician (the same slide-over form) --}}
        @foreach (['create' => null] + $clinicians->keyBy(fn ($c) => 'edit-'.$c['id'])->all() as $key => $form)
            <div id="{{ $key === 'create' ? 'createPgdClinician' : 'editPgdClinician'.$form['id'] }}" data-tw-backdrop="static" tabindex="-1" aria-modal="true" role="dialog"
                class="modal group bg-black/60 transition-[visibility,opacity] w-screen h-screen fixed left-0 top-0 [&:not(.show)]:duration-[0s,0.2s] [&:not(.show)]:delay-[0.2s,0s] [&:not(.show)]:invisible [&:not(.show)]:opacity-0 [&.show]:visible [&.show]:opacity-100 [&.show]:duration-[0s,0.4s] overflow-y-auto z-[100]">
                <div class="w-[90%] ml-auto h-screen flex flex-col bg-white relative shadow-md transition-[margin-right] duration-[0.6s] -mr-[100%] group-[.show]:mr-0 sm:w-[600px] text-[#222222]">
                    <a class="absolute top-0 left-0 right-auto mt-4 -ml-10 sm:-ml-12" data-tw-dismiss="modal" href="javascript:void(0);">{!! $closeX !!}</a>
                    <div class="mt-2 top-0 h-full overflow-y-scroll">
                        <form class="h-full flex flex-col" autocomplete="off" onsubmit="saveClinician(event, this)">
                            <div class="flex items-center px-5 py-3 border-b border-slate-200/60 p-5">
                                <h2 class="text-base font-semibold">{{ $form ? 'Edit Clinician' : 'Add Clinician' }}</h2>
                                <div class="flex pl-6">
                                    <input type="checkbox" class="transition-all duration-100 ease-in-out shadow-sm border-slate-200 cursor-pointer focus:ring-4 focus:ring-offset-0 focus:ring-primary focus:ring-opacity-20 w-[38px] h-[24px] p-px rounded-full relative before:w-[20px] before:h-[20px] before:shadow-[1px_1px_3px_rgba(0,0,0,0.25)] before:transition-[margin-left] before:duration-200 before:ease-in-out before:absolute before:inset-y-0 before:my-auto before:rounded-full checked:bg-primary checked:border-primary checked:bg-none before:checked:ml-[14px] before:checked:bg-white" name="status" value="1" @checked(! $form || $form['status'] === 1)>
                                </div>
                            </div>
                            <div class="flex-1 flex">
                                <div class="grid grid-cols-12 gap-6 w-full">
                                    <div class="intro-y col-span-12 lg:col-span-12 flex flex-col">
                                        <div class="flex flex-col gap-6 grow h-5 overflow-auto px-5 py-4">
                                            <div class="grid grid-cols-2 gap-6 ">
                                                <div>
                                                    <label class="{{ $label }}">Name</label>
                                                    <input type="text" placeholder="Enter name" class="{{ $input }}" name="name" value="{{ $form['name'] ?? '' }}" required>
                                                </div>
                                                <div>
                                                    <label class="{{ $label }}">Email</label>
                                                    <input type="email" placeholder="Enter email" class="{{ $input }}" name="email" value="{{ $form['email'] ?? '' }}" required>
                                                </div>
                                                <div>
                                                    <label class="{{ $label }}">GPhC Number</label>
                                                    <input type="text" placeholder="Enter GPhC number" class="{{ $input }}" name="gphc_number" value="{{ $form['gphc_number'] ?? '' }}" required>
                                                </div>
                                                <div>
                                                    <label class="{{ $label }}">Dob</label>
                                                    <div class="relative">
                                                        <input type="text" placeholder="DD/MM/YYYY" class="{{ $input }}" name="dob" value="{{ $form['dob'] ?? '' }}">
                                                        <div class="absolute right-2 top-2.5 ">{!! $calendar !!}</div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="{{ $label }}">Insurance Name</label>
                                                    <input type="text" placeholder="Enter insurance name" class="{{ $input }}" name="insurance_name" value="{{ $form['insurance_name'] ?? '' }}">
                                                </div>
                                                <div>
                                                    <label class="{{ $label }}">Expiry Date</label>
                                                    <div class="relative">
                                                        <input type="text" placeholder="Select expiry date" class="{{ $input }}" name="insurance_expiry_date" value="{{ $form['insurance_expiry_date'] ?? '' }}">
                                                        <div class="absolute right-2 top-2.5 ">{!! $calendar !!}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="{{ $label }}">Prescriber Agreement Certificate</label>
                                                <input type="file" name="agreement_certificate" accept="application/pdf" class="{{ $input }}">
                                            </div>
                                            {{-- allow_ip_clinic_service --}}
                                            <div class="">
                                                <label class="flex items-center gap-2 font-semibold">
                                                    <span>IP Service</span>
                                                    <input type="checkbox" onchange="this.closest('form').querySelector('[data-ip-certificates]').classList.toggle('hidden', !this.checked)" name="isIpServiceAdd" value="1">
                                                </label>
                                            </div>
                                            <div class="hidden" data-ip-certificates>
                                                <label class="{{ $label }}">Ip Training Certificate</label>
                                                <input type="file" name="ip_training_certificate[]" accept="application/pdf" class="{{ $input }}" multiple>
                                            </div>
                                            {{-- allow_pgd --}}
                                            <div>
                                                <label class="{{ $label }}">PGDs</label>
                                                <select class="{{ $input }} h-[120px]" multiple name="pgds[]">
                                                    @foreach ($assignedPgds as $pgd)
                                                        <option value="{{ $pgd['id'] }}" @selected($form && in_array($pgd['id'], $form['pgds'], true))>{{ $pgd['product_name'] }} ({{ $pgd['medicine'] }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="{{ $label }}">Pharmacy</label>
                                                <select class="{{ $input }} h-[90px]" multiple name="pharmacy_id[]" required>
                                                    @foreach ($demo['staff_pharmacies'] as $pharmacy)
                                                        @if ($pharmacy['active'])
                                                            <option value="{{ $pharmacy['id'] }}" @selected($form && in_array($pharmacy['id'], $form['pharmacies'], true))>{{ $pharmacy['name'] }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mt-auto text-right py-3 px-5 border-t border-slate-200/60 flex justify-between">
                                            <button type="submit" class="{{ $gradientBtn }} w-24">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@foreach ($clinicians as $element)
    {{-- Training Certificate popup --}}
    <section id="training-{{ $element['id'] }}" class="hidden" data-popup>
        <div class="fixed inset-0 bg-black bg-opacity-25 z-[99]" data-popup-close></div>
        <div class="fixed transition duration-300 left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 transform w-full max-w-[750px] p-7 border border-[#989898] rounded-[36px] bg-white z-[100] m-5">
            <div class="p-6 bg-white rounded-3xl h-full flex flex-col max-h-[80vh] min-h-[500px] pt-0">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-twilight-blue font-bold text-sm">Training Certificate</h2>
                </div>
                <div class="h-[280px] overflow-auto theme-scroll shrink-0">
                    <table class="w-full text-left border-collapse">
                        <thead class="sticky bg-white top-[-1px]">
                            <tr class="border-b border-[#E9EDF7]">
                                <th class="py-3 pb-4 px-2 pl-0 text-grayish-blue text-xs font-medium w-1/2">PGD Name</th>
                                <th class="py-3 pb-4 px-2 text-center text-grayish-blue text-xs font-medium w-1/2 text-right">Training Certificate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($element['pgds'] as $pgdId)
                                @php $pgd = Pgd::product($pgdId); @endphp
                                <tr class="border-b border-gray-50">
                                    <td class="py-4 px-2 pl-0 text-xs text-twilight-blue font-semibold">{{ Pgd::label($pgd) }}</td>
                                    <td class="py-4 px-2 text-center" data-certificate-cell>
                                        <div class="flex items-center justify-end gap-3 {{ in_array($pgdId, $element['certificates'], true) ? '' : 'hidden' }}" data-has-cert>
                                            <a href="javascript:void(0)" class="inline-flex items-center gap-1 text-xs text-blue-600 font-medium hover:underline"
                                                onclick="Swal.fire({ title: 'Training Certificate', text: 'The uploaded certificate opens in a new tab on the live portal.', icon: 'info', confirmButtonText: 'Ok' })">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><polyline points="14 2 14 8 20 8" /></svg>
                                                View
                                            </a>
                                            <button type="button" onclick="removeCertificate(this)" class="inline-flex items-center gap-1 text-xs text-red-500 font-medium hover:text-red-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6" /><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" /><path d="M10 11v6" /><path d="M14 11v6" /><path d="M9 6V4h6v2" /></svg>
                                                Remove
                                            </button>
                                        </div>
                                        <div class="flex items-center justify-end gap-2 {{ in_array($pgdId, $element['certificates'], true) ? 'hidden' : '' }}" data-no-cert>
                                            <input type="file" accept=".pdf,.xls,.xlsx,application/pdf," class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 cursor-pointer max-w-[200px]" />
                                            <button type="button" onclick="uploadCertificate(this)" class="inline-flex items-center justify-center gap-1 min-w-[90px] text-xs bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white px-3 py-1.5 rounded-full font-medium hover:opacity-90 whitespace-nowrap">
                                                <span class="leading-none">Upload</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="javascript:;" data-popup-close class="absolute top-0 right-0 w-9 h-9 rounded-full bg-gradient-to-t from-[#002B56] to-[#0070D5] flex justify-center items-center -translate-y-1/2 translate-x-1/2 cursor-pointer z-[999]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </a>
        </div>
    </section>

    {{-- Consultation History popup --}}
    @php
        $history = $consultations->where('clinician_id', $element['id'])->map(fn ($c) => [
            'date' => $c['created_at'], 'patient' => $c['patient_info']['first_name'].' '.$c['patient_info']['last_name'], 'dob' => $c['patient_info']['dob'],
            'condition' => $c['product']['product_name'], 'type' => 'PGD', 'prescription' => $c['prescription'][0]['medicine_name'] ?? null,
            'pharmacy' => $c['pharmacy']['name'], 'status' => $c['status'], 'popup' => 'pgd-summary-'.$c['id'],
        ])->merge(collect($ipByClinician[$element['gphc_number']] ?? [])->map(fn ($c) => [
            'date' => \Illuminate\Support\Carbon::createFromFormat('d/m/Y h:i A', $c['request_date'])->format('d/m/Y H:i'), 'patient' => $c['patient'], 'dob' => $c['dob'],
            'condition' => $c['service'], 'type' => 'IP', 'prescription' => $c['prescription'][0]['medicine_name'] ?? null,
            'pharmacy' => $currentPharmacy['name'], 'status' => $c['status'], 'popup' => 'ip-view-'.$c['id'],
        ]))->sortByDesc(fn ($row) => \Illuminate\Support\Carbon::createFromFormat('d/m/Y H:i', $row['date'])->timestamp)->values();
        $statusPill = fn (string $status) => match ($status) {
            'Passed', 'Dispatch', 'Dispensed' => 'bg-green-100 text-green-700',
            'Failed', 'Cancelled' => 'bg-red-100 text-red-700',
            'Requested' => 'bg-blue-100 text-blue-700',
            'Assigned' => 'bg-orange-100 text-orange-700',
            default => 'bg-red-100 text-slate-600',
        };
        $th = 'py-3 pb-6 px-2 table-header-title text-grayish-blue text-xs leading-none font-medium';
        $search = 'transition duration-200 ease-in-out text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary focus:border-opacity-40 box w-56 pr-10';
    @endphp
    <section id="history-{{ $element['id'] }}" class="hidden" data-popup>
        <div class="fixed inset-0 bg-black bg-opacity-25 z-[99]" data-popup-close></div>
        <div class="fixed transition duration-300 left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 transform w-full max-w-[90%] pt-7 border border-[#989898] rounded-[36px] bg-white z-[99]">
            <div class="p-6 bg-white rounded-3xl h-full flex flex-col max-h-[80vh] min-h-[500px] pt-0">
                <div class="mb-3 px-[52px]">
                    <div class="flex items-center gap-2 mb-2">
                        <h2 class="text-twilight-blue font-bold text-sm">Consultation History</h2>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 shrink-0">
                            <input type="search" placeholder="Search by patient..." class="{{ $search }}" data-list-search="#history-{{ $element['id'] }} [data-history-row]" />
                            <input type="search" placeholder="Search by prescription..." class="{{ $search }}" data-list-search="#history-{{ $element['id'] }} [data-history-row]" />
                        </div>
                    </div>
                </div>
                <div class="overflow-auto theme-scroll px-[52px] mb-5">
                    <table class="w-full text-left border-collapse">
                        <thead class="sticky bg-white top-[-1px]">
                            <tr>
                                <th class="{{ $th }}">Date</th>
                                <th class="{{ $th }}">Patient/Dob</th>
                                <th class="{{ $th }}">Condition / Service</th>
                                <th class="{{ $th }} whitespace-nowrap">Prescription</th>
                                <th class="{{ $th }}">Pharmacy</th>
                                <th class="{{ $th }} whitespace-nowrap">Status</th>
                                <th class="{{ $th }} text-center whitespace-nowrap">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($history as $row)
                                <tr data-history-row>
                                    <td class="py-3 px-2 text-xs leading-none text-twilight-blue font-bold ">{{ $row['date'] }}</td>
                                    <td class="py-3 px-2">
                                        <div class="flex flex-col gap-1">
                                            <span class="text-xs font-bold text-twilight-blue leading-none">{{ $row['patient'] }}</span>
                                            <span class="text-[11px] font-normal text-gray-400 leading-none">{{ $row['dob'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2 text-xs leading-none text-twilight-blue font-semibold"><div>{{ $row['condition'] }} <span class="text-[var(--theme-color)]">({{ $row['type'] }})</span></div></td>
                                    <td class="py-3 px-2 text-xs leading-none text-twilight-blue font-semibold">{{ $row['prescription'] ?? 'NA' }}</td>
                                    <td class="py-3 px-2 text-xs leading-none text-twilight-blue font-semibold">{{ $row['pharmacy'] }}</td>
                                    <td class="py-3 px-2 text-xs leading-none text-twilight-blue font-semibold">
                                        <span class="px-2 py-1 rounded-full text-[11px] font-bold {{ $statusPill($row['status']) }} uppercase tracking-wide">{{ $row['status'] }}</span>
                                    </td>
                                    <td class="py-3 px-2 text-xs leading-none text-twilight-blue font-semibold text-left">
                                        <div class="flex justify-center gap-2">
                                            <a data-popup-open="{{ $row['popup'] }}" class="transition duration-200 border shadow-sm inline-flex items-center justify-center py-1.5 px-3 rounded-md font-medium cursor-pointer bg-gradient-to-t from-[#002B56] to-[#0070D5] whitespace-nowrap text-white text-[13px]">Summary</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="odd:bg-[#FAFAFA]">
                                    <td class="py-3 px-2 text-xs leading-none text-twilight-blue font-semibold text-center" colspan="7">No record found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="javascript:;" data-popup-close class="absolute top-0 right-0 w-9 h-9 rounded-full bg-gradient-to-t from-[#002B56] to-[#0070D5] flex justify-center items-center -translate-y-1/2 translate-x-1/2 cursor-pointer z-[999]">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </a>
        </div>
    </section>
@endforeach

{{-- Summaries the History popups open (on top of them). --}}
@foreach ($consultations->whereIn('clinician_id', $clinicians->pluck('id')) as $c)
    @include('pharmacy.partials.pgd.summary', ['c' => $c, 'canManage' => false])
@endforeach
@foreach ($demo['staff_ip_consultations'] as $c)
    @include('pharmacy.partials.dashboard.ip-consultation-view', ['c' => $c])
@endforeach
@endsection

@push('scripts')
<script>
    const swalConfirm = (options) => Swal.fire({ icon: 'warning', showCancelButton: true, confirmButtonColor: '#3085d6', cancelButtonColor: '#d33', ...options });

    // public/admin/js/custom.js: status_info()
    function toggleClinicianStatus(link) {
        swalConfirm({ title: 'Do you want to change status ?', confirmButtonText: 'Yes, Change it!' }).then((result) => {
            if (!result.isConfirmed) { return; }
            const label = link.querySelector('span');
            const active = label.textContent.trim() === 'Active';
            label.textContent = active ? 'Inactive' : 'Active';
            link.classList.toggle('text-success', !active);
            link.classList.toggle('text-danger', active);
            link.closest('[data-clinician-row]').dataset.status = active ? 'Inactive' : 'Active';
        });
    }

    // delete_info()
    function deleteClinician(link) {
        swalConfirm({ title: 'Are you sure to delete?', text: "You won't be able to revert this!", confirmButtonText: 'Yes, Delete it.' }).then((result) => {
            if (result.isConfirmed) { link.closest('[data-clinician-row]').remove(); }
        });
    }

    // SendPinResetLink(): emails the clinician a pin-setup link.
    function sendPinResetLink() {
        swalConfirm({ title: 'Do you want to send PIN reset link?', confirmButtonText: 'Yes, Send it!', cancelButtonText: 'Cancel' }).then((result) => {
            if (result.isConfirmed) { Swal.fire({ title: 'PIN reset link sent successfully!', icon: 'warning', confirmButtonText: 'Ok' }); }
        });
    }

    function editClinician(id) { showModal('#editPgdClinician' + id); }

    // pgd-clinician.store / pgd-clinician.update redirect back with a success flash.
    function saveClinician(event, form) {
        event.preventDefault();
        const isEdit = form.closest('.modal').id !== 'createPgdClinician';
        form.closest('.modal').classList.remove('show');
        Swal.fire({ title: isEdit ? 'Clinician updated successfully.' : 'Clinician created successfully.', icon: 'success', confirmButtonText: 'Ok' });
        if (!isEdit) { form.reset(); }
    }

    function removeCertificate(button) {
        swalConfirm({ title: 'Are you sure to delete?', text: "You won't be able to revert this!", confirmButtonText: 'Yes, Delete it.' }).then((result) => {
            if (!result.isConfirmed) { return; }
            const cell = button.closest('[data-certificate-cell]');
            cell.querySelector('[data-has-cert]').classList.add('hidden');
            cell.querySelector('[data-no-cert]').classList.remove('hidden');
        });
    }

    function uploadCertificate(button) {
        const cell = button.closest('[data-certificate-cell]');
        const file = cell.querySelector('input[type="file"]');
        if (!file.files.length) {
            Swal.fire({ title: 'Please select a certificate to upload.', icon: 'warning', confirmButtonText: 'OK' });
            return;
        }
        file.value = '';
        cell.querySelector('[data-no-cert]').classList.add('hidden');
        cell.querySelector('[data-has-cert]').classList.remove('hidden');
    }

    document.querySelector('[data-clinician-status]').addEventListener('change', (event) => {
        document.querySelectorAll('[data-clinician-row]').forEach((row) => {
            row.classList.toggle('hidden', event.target.value !== '' && row.dataset.status !== event.target.value);
        });
    });

    // A summary opened from History closes back to the History popup.
    window.closePgdSummary = (el) => closePopup(el.closest('[data-popup]'));
    window.printPgdSummary = (el) => printHtml('Summary', el.closest('[data-popup]').querySelector('[data-print-area]').innerHTML);
</script>
@endpush

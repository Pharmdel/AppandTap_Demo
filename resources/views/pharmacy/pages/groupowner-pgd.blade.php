@extends('layouts.pharmacy')

@php
    // admin/group-owner-pgd/index.blade.php -> livewire/admin/group-owner-pgd/index.blade.php:
    // every active EPGD product, the group's assigned ones first.
    $products = collect(\App\Support\Pgd::products())->sortBy(fn (array $p) => $p['assigned'] === null)->values();
    $head = 'font-semibold px-5 py-3 whitespace-nowrap border-b-0';
@endphp

@section('content-class', 'pt-6')

@section('content')
<div>
    <div class="grid grid-cols-12 gap-6">
        <div class="intro-y col-span-12 mt-2 flex flex-wrap items-center sm:flex-nowrap">
            <div class="mt-3 w-full sm:ml-auto sm:mt-0 sm:w-auto md:ml-0 flex">
                <div class="relative w-56 text-slate-500">
                    <input type="search" placeholder="Search..." data-list-search="[data-pgd-row]"
                        class="transition duration-200 ease-in-out text-sm border-slate-200 shadow-sm rounded-md placeholder:text-slate-400/90 box w-full pr-10">
                    <div>
                        <i data-lucide="search" class="stroke-1.5 absolute inset-y-0 right-0 my-auto mr-3 h-4 w-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- BEGIN: Data List -->
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
            <div class="lg:w-full w-max text-left -mt-2">
                <div>
                    <div class="flex">
                        <div class="w-1/12 {{ $head }}">No</div>
                        <div class="w-4/12 {{ $head }}">PGD Name</div>
                        <div class="w-3/12 {{ $head }}">Plan Type</div>
                        <div class="w-3/12 {{ $head }}">Status</div>
                        <div class="w-3/12 {{ $head }}">Expiry Date</div>
                    </div>
                </div>
                <div>
                    @foreach ($products as $value)
                        @php $assigned = $value['assigned']; @endphp
                        <div class="flex transition duration-200 ease-in-out transform cursor-pointer border-b border-slate-200/60 hover:scale-[1.02] hover:relative hover:z-20 hover:shadow-md hover:border hover:rounded bg-white text-slate-800" data-pgd-row>
                            <div class="w-1/12 px-5 py-3">{{ $loop->iteration }}</div>
                            <div class="w-4/12 px-5 py-3">{{ $value['product_name'] }} ({{ $value['medicine'] ?? 'NA' }})</div>
                            <div class="w-3/12 px-5 py-3">{{ $assigned['plan_type'] ?? '-' }}</div>
                            <div class="w-3/12 px-5 py-3">
                                @if ($assigned && $assigned['status'] === 1)
                                    <div class="text-success">Active</div>
                                @else
                                    <div class="text-danger">Inactive</div>
                                @endif
                            </div>
                            <div class="w-3/12 px-5 py-3">{{ $assigned['expiry_date'] ?? '-' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- END: Data List -->
        <!-- BEGIN: Pagination -->
        <div class="intro-y col-span-12 flex flex-wrap items-center sm:flex-row sm:flex-nowrap">
            @include('pharmacy.partials.pagination-footer', ['count' => $products->count()])
        </div>
        <!-- END: Pagination -->
    </div>
</div>
@endsection

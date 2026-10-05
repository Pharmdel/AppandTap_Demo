{{-- pgd-consultation-data.blade.php: patientAdvicePopup slide-over for a PGD consultation ($c). --}}
<section id="pgd-advice-{{ $c['id'] }}" class="hidden" data-popup>
    <div class="fixed inset-0 bg-black bg-opacity-25 z-[90]"></div>
    <div class="fixed transition overflow-visible duration-300 right-0 top-0 transform w-[90%] md:w-[725px] h-screen bg-white overflow-hidden z-[99]">
        <div class="top-0 h-full overflow-y-scroll">
            <div class="p-5 overflow-y-auto flex-1">
                <div class="grid grid-cols-12 gap-6">
                    <div class="intro-y col-span-12 lg:col-span-12 text-[#333] font-sans">
                        @if ($c['status'] === 'Passed')
                            <h2 class="text-green-600 text-2xl font-bold mb-6">You have passed the screening process</h2>
                        @else
                            <h2 class="text-red-600 text-2xl font-bold mb-6">You have failed the screening process</h2>
                        @endif
                        <div class="flex flex-col gap-6 text-[14px] leading-relaxed">
                            <div>
                                <p class="font-bold">Patient Advice:</p>
                            </div>
                            <p class="text-slate-600">{!! nl2br(\App\Support\Pgd::allowBold($c['patient_advice'])) !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="javascript:;" data-popup-close class="fixed z-[999] top-4 right-[730px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </a>
    </div>
</section>

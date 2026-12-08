@php
    $input = 'w-full text-sm border border-slate-200 shadow-sm rounded-md px-3 py-2 focus:ring-4 focus:ring-primary focus:ring-opacity-20 focus:border-primary';
    $label = 'block text-sm font-semibold mb-1';
    $error = 'text-red-600 text-xs';
@endphp
{{-- livewire/admin/patient/patient-list.blade.php: the "Create Patient"
     offcanvas. public/js/pharmacy-portal.js opens it from the list's "+". --}}
<div id="patient-create" class="invisible">
    <div data-patient-create-backdrop data-patient-create-close class="fixed inset-0 z-[2000] bg-black/60 transition duration-300 opacity-0"></div>

    <form action="{{ route('pharmacy-portal.patients.store') }}" method="POST" novalidate role="dialog" aria-modal="true" aria-labelledby="patient-create-title"
        class="fixed bottom-0 right-0 z-[2001] w-[90vw] max-w-[500px] h-[calc(100vh-65px)] bg-white shadow-2xl flex flex-col transition duration-300 translate-x-full">
        @csrf
        <button type="button" data-patient-create-close aria-label="Close" class="absolute top-5 -left-12 text-white/70 hover:text-white transition-colors hidden lg:block focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18"></path>
                <path d="m6 6 12 12"></path>
            </svg>
        </button>

        <div class="bg-gradient-to-t from-[#002B56] to-[#0070D5] px-6 py-4 flex items-center justify-between">
            <h2 id="patient-create-title" class="text-white text-xl font-medium">Create Patient</h2>
        </div>

        <div class="bg-white px-6 py-6 space-y-6 flex-1 overflow-y-auto">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="cp_first_name" class="{{ $label }}">First Name <span class="text-red-600">*</span></label>
                    <input type="text" id="cp_first_name" name="first_name" placeholder="First name" class="{{ $input }}">
                    <span class="{{ $error }}" data-error="first_name"></span>
                </div>
                <div>
                    <label for="cp_last_name" class="{{ $label }}">Last Name</label>
                    <input type="text" id="cp_last_name" name="last_name" placeholder="Last name" class="{{ $input }}">
                    <span class="{{ $error }}" data-error="last_name"></span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="cp_dob" class="{{ $label }}">Date of Birth</label>
                    <div class="relative">
                        <input type="text" id="cp_dob" name="dob" placeholder="DD/MM/YYYY" inputmode="numeric" maxlength="10" autocomplete="off" data-dob class="{{ $input }} pr-9">
                        {{-- Only there to supply the calendar; the upstream site uses Litepicker. --}}
                        <input type="date" tabindex="-1" aria-hidden="true" data-dob-picker min="1900-01-01" max="{{ now()->toDateString() }}" class="absolute right-0 bottom-0 w-0 h-0 p-0 border-0 opacity-0 pointer-events-none">
                        <button type="button" data-dob-open aria-label="Choose date of birth" class="absolute right-2 top-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
                                <line x1="16" x2="16" y1="2" y2="6"></line>
                                <line x1="8" x2="8" y1="2" y2="6"></line>
                                <line x1="3" x2="21" y1="10" y2="10"></line>
                            </svg>
                        </button>
                    </div>
                    <span class="{{ $error }}" data-error="dob"></span>
                </div>
                <div>
                    <label for="cp_gender" class="{{ $label }}">Gender</label>
                    <select id="cp_gender" name="gender" class="{{ $input }}">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <span class="{{ $error }}" data-error="gender"></span>
                </div>
            </div>
            <div>
                <label for="cp_email" class="{{ $label }}">Email <span class="text-red-600">*</span></label>
                <input type="email" id="cp_email" name="email" placeholder="Email address" class="{{ $input }}">
                <span class="{{ $error }}" data-error="email"></span>
            </div>
            <div>
                <label for="cp_phone" class="{{ $label }}">Phone Number <span class="text-red-600">*</span></label>
                <input type="text" id="cp_phone" name="phone" placeholder="Phone number" class="{{ $input }}">
                <span class="{{ $error }}" data-error="phone"></span>
            </div>
            <div>
                <label for="cp_address" class="{{ $label }}">Address <span class="text-red-600">*</span></label>
                <input type="text" id="cp_address" name="address" placeholder="Address" class="{{ $input }}">
                <span class="{{ $error }}" data-error="address"></span>
            </div>
            <p class="{{ $error }}" data-error="form"></p>
        </div>

        <div class="bg-white border-t border-slate-200 px-6 py-4 flex justify-end gap-3 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
            <button type="button" data-patient-create-close class="border border-slate-300 text-slate-700 px-6 py-2 rounded-md text-sm font-medium hover:bg-slate-50 transition-colors">Cancel</button>
            <button type="submit" class="bg-gradient-to-t from-[#002B56] to-[#0070D5] text-white px-6 py-2 rounded-md text-sm font-medium hover:opacity-90 shadow-md transition-all active:scale-95 disabled:opacity-50">Create Patient</button>
        </div>
    </form>
</div>

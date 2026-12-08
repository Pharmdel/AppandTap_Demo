@php
    $input = 'w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 text-sm focus:outline-none focus:border-[#0070D5] focus:ring-2 focus:ring-blue-100';
    $label = 'block text-xs font-medium text-slate-500 mb-1 uppercase tracking-wide';
@endphp
<div class="medicine-entry relative rounded-xl border border-slate-200 bg-slate-50/60 p-4">
    <button type="button" onclick="removeMedicineEntry(this)" title="Remove"
        class="absolute -top-2.5 -right-2.5 z-10 w-7 h-7 flex items-center justify-center rounded-full bg-white text-red-400 border border-slate-200 shadow-sm hover:text-white hover:bg-red-400">
        <i data-lucide="x" class="w-3.5 h-3.5"></i>
    </button>
    <div class="flex flex-col gap-3">
        <div>
            <label class="{{ $label }}">Medicine Name <span class="text-red-400">*</span></label>
            <input type="text" name="medicines[{{ $index }}][name]" value="{{ $medicine['name'] }}" placeholder="e.g. Paracetamol" required maxlength="200" class="medicine-name-input {{ $input }}">
        </div>
        <div>
            <label class="{{ $label }}">Quantity</label>
            <input type="text" name="medicines[{{ $index }}][quantity]" value="{{ $medicine['quantity'] ?? '' }}" placeholder="e.g. 10" inputmode="numeric" pattern="[0-9]*" class="{{ $input }}">
        </div>
        <div>
            <label class="{{ $label }}">Dose <span class="text-red-400">*</span></label>
            <textarea name="medicines[{{ $index }}][dose]" rows="7" placeholder="e.g. 500mg" required maxlength="2000" class="{{ $input }} resize-y">{{ $medicine['dose'] }}</textarea>
        </div>
    </div>
</div>

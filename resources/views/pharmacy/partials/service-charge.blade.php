{{-- Service charge (Free / Paid with amounts), placed before the durations on Add and after them on Edit. --}}
<div class="sm:col-span-2">
    <span class="{{ $label }}">Service charge</span>
    <div class="flex flex-wrap items-center gap-3 min-h-9">
        <label class="flex items-center"><input type="radio" name="type" value="0" class="{{ $radio }}" @checked($paid === '0')> Free</label>
        <label class="flex items-center"><input type="radio" name="type" value="1" class="{{ $radio }}" @checked($paid === '1')> Paid</label>
        <div id="paidContentDiv" class="grid grid-cols-2 gap-2 flex-1 min-w-[220px] max-w-md {{ $paid === '1' ? '' : 'hidden' }}">
            <input name="amount" id="amount" type="text" inputmode="decimal" maxlength="6" placeholder="Enter Amount (£)" class="{{ $field }}" value="{{ old('amount', $editing && $service['amount'] > 0 ? $service['amount'] : '') }}">
            <input name="booking_amount" id="booking_amount" type="text" inputmode="decimal" maxlength="6" placeholder="Booking Amount (£)" class="{{ $field }}" value="{{ old('booking_amount') }}">
        </div>
    </div>
    <p id="amountError" class="text-danger text-xs mt-1 hidden">Please enter an amount less than 10,000.</p>
</div>

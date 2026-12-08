{{-- The page builder: the page's content blocks (public/js/website-builder.js). --}}
<div data-block-editor>
    <input type="hidden" name="blocks_json" value="{{ old('blocks_json', json_encode($blocks)) }}">
    <div data-blocks class="space-y-4"></div>
    <div class="mt-4 rounded-xl border border-dashed border-[#B1CDE7] bg-[#F7FAFD] p-4">
        <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Add a block</p>
        <div class="flex flex-wrap gap-2">
            @foreach (\App\Support\Website::BLOCK_TYPES as $type => $label)
                <button type="button" data-add-block="{{ $type }}" class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-[#023362] hover:border-[#0070D5] hover:text-[#0070D5]">
                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>{{ $label }}
                </button>
            @endforeach
        </div>
    </div>
</div>

@php
    // A page's SEO score as a coloured pill (SeoChecker: 80+ good, 50+ needs work).
    $tone = ['good' => 'bg-[#E7F6EC] text-[#1E7B3C]', 'warn' => 'bg-[#FFF4E5] text-[#B25E09]', 'poor' => 'bg-[#FDECEC] text-[#C0392B]'][$report['status']];
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $tone }}" title="{{ $report['label'] }}">
    <span class="font-bold">{{ $report['score'] }}</span>/100 · {{ $report['label'] }}
</span>

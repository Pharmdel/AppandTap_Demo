{{-- admin/includes/ajaxloading.blade.php inside .anim_part: the group's loader image in a spinning ring. --}}
<div class="anim_part rx-hidden" id="{{ $id }}">
    <div class="relative">
        <div class="absolute left-[50%] top-1/2 -translate-x-1/2 -translate-y-1/2">
            <img src="{{ asset('admin/images/rxday-logo-new.png') }}" alt="" class="w-[100px] scale-[1.22]">
        </div>
        <div>
            <svg class="w-48" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><radialGradient id="{{ $id }}Gradient" cx=".66" fx=".66" cy=".3125" fy=".3125" gradientTransform="scale(1.5)"><stop offset="0" stop-color="#007ac2"/><stop offset=".3" stop-color="#007ac2" stop-opacity=".9"/><stop offset=".6" stop-color="#007ac2" stop-opacity=".6"/><stop offset=".8" stop-color="#007ac2" stop-opacity=".3"/><stop offset="1" stop-color="#007ac2" stop-opacity="0"/></radialGradient><circle transform-origin="center" fill="none" stroke="url(#{{ $id }}Gradient)" stroke-width="15" stroke-linecap="round" stroke-dasharray="200 1000" stroke-dashoffset="0" cx="100" cy="100" r="70"><animateTransform type="rotate" attributeName="transform" calcMode="spline" dur="2" values="360;0" keyTimes="0;1" keySplines="0 0 1 1" repeatCount="indefinite"/></circle><circle transform-origin="center" fill="none" opacity=".2" stroke="#007ac2" stroke-width="15" stroke-linecap="round" cx="100" cy="100" r="70"/></svg>
        </div>
    </div>
</div>

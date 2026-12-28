@props(['title', 'value', 'icon', 'tone' => 'blue', 'description' => null])
@php
    $tones = [
        'blue' => ['border-[#E4E7EC]', 'text-[#101828]', 'bg-[#EBF5FB] text-[#00629B]'],
        'amber' => ['border-[#FEDF89]', 'text-[#B54708]', 'bg-[#FEF0C7] text-[#B54708]'],
        'green' => ['border-[#A6F4C5]', 'text-[#027A48]', 'bg-[#ECFDF3] text-[#027A48]'],
        'red' => ['border-[#FECDCA]', 'text-[#B42318]', 'bg-[#FEF3F2] text-[#B42318]'],
    ];
    $toneClasses = $tones[$tone] ?? $tones['blue'];
@endphp
<article {{ $attributes->merge(['class' => 'flex items-center justify-between gap-3 rounded-xl border bg-white p-3 shadow-xs transition-shadow hover:shadow-sm ' . $toneClasses[0]]) }}>
    <div class="min-w-0">
        <p class="text-[9.5px] font-bold uppercase tracking-wider text-[#667085]">{{ $title }}</p>
        <p class="mt-0.5 text-base font-bold tabular-nums {{ $toneClasses[1] }}">{{ $value }}</p>
        @if ($description)
            <p class="mt-0.5 text-[10px] text-[#667085]">{{ $description }}</p>
        @endif
    </div>
    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg {{ $toneClasses[2] }}" aria-hidden="true">
        <i class="fa-solid {{ $icon }} text-sm"></i>
    </span>
</article>

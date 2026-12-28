@props([
    'title',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 pb-4 border-b border-[#EAECF0]']) }}>
    <div class="min-w-0">
        <h1 class="text-xl sm:text-[22px] font-bold text-[#101828] tracking-tight leading-snug">
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="text-[13px] text-[#667085] mt-1 leading-relaxed">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            {{ $actions }}
        </div>
    @elseif (!$slot->isEmpty())
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>

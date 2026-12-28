@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 min-h-[42px] sm:min-h-[42px] px-4 rounded-lg text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#00629B] disabled:opacity-55 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'bg-[#00629B] hover:bg-[#004F7D] active:bg-[#003B5C] text-white border border-[#00629B] shadow-xs',
        'secondary' => 'bg-white hover:bg-[#F2F4F7] text-[#344054] border border-[#D0D5DD] shadow-xs',
        'danger' => 'bg-[#FEF3F2] hover:bg-[#FEE4E2] text-[#B42318] border border-[#FECDCA]',
        'ghost' => 'bg-transparent hover:bg-[#F2F4F7] text-[#00629B] border border-transparent',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

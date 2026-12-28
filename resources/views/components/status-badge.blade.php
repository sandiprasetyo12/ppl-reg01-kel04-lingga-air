@props([
    'status' => '',
    'label' => null,
])

@php
    $normalized = strtolower(trim((string) $status));
    $style = match ($normalized) {
        'kritis', 'darurat', 'ditolak' => 'bg-[#FEF3F2] text-[#B42318] border-[#FECDCA]',
        'waspada', 'menunggu verifikasi', 'menunggu', 'revisi', 'perlu revisi' => 'bg-[#FFFAEB] text-[#B54708] border-[#FEDF89]',
        'disetujui', 'dijadwalkan', 'aman', 'terjadwal', 'aktif' => 'bg-[#ECFDF3] text-[#027A48] border-[#A6F4C5]',
        'diajukan', 'menuju lokasi', 'tiba di lokasi', 'dalam perjalanan', 'dalam telaah' => 'bg-[#EBF5FB] text-[#00629B] border-[#BAE3F5]',
        default => 'bg-[#F2F4F7] text-[#344054] border-[#E4E7EC]',
    };
    $displayLabel = $label ?? ($status !== '' ? $status : 'Status');
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-semibold whitespace-nowrap {$style}"]) }}>
    {{ $displayLabel }}
</span>

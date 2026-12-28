{{-- Kartu Gabungan: Pengajuan Terakhir + Progress Stepper 5 Tahap --}}
<section class="bg-white rounded-xl border border-[#D0D5DD] p-5 shadow-xs space-y-5" aria-labelledby="pengajuan-terakhir-title">
    <!-- Header Kartu -->
    <div class="flex flex-col gap-2 border-b border-[#EAECF0] pb-3.5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 id="pengajuan-terakhir-title" class="text-sm font-bold text-[#101828]">Pengajuan Terakhir</h2>
            <p class="text-xs text-[#667085] mt-0.5">Alur penanganan bantuan air bersih dan progres tahap terkini</p>
        </div>
        @if ($timeline && !empty($timeline['nomor_tiket']))
            <span class="inline-flex items-center self-start sm:self-auto px-2.5 py-1 rounded-md text-xs font-semibold font-mono bg-[#F8FAFC] text-[#344054] border border-[#D0D5DD]">
                #{{ $timeline['nomor_tiket'] }}
            </span>
        @endif
    </div>

    <!-- Stepper 5 Tahap di bagian atas -->
    <div class="overflow-x-auto pb-1 -mx-2 px-2 sm:mx-0 sm:px-0">
        <div class="min-w-[540px] sm:min-w-0 flex items-center justify-between relative">
            @foreach ($stepper as $stepNum => $step)
                @php
                    $isCompleted = ($step['status'] === 'completed');
                    $isCurrent = ($step['status'] === 'current');
                    $isFailed = ($step['status'] === 'failed');
                @endphp

                <div class="flex flex-col items-center text-center relative z-10 flex-1">
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full flex items-center justify-center text-xs font-bold transition
                        @if ($isCompleted)
                            bg-[#00629B] text-white
                        @elseif ($isCurrent)
                            bg-white border-2 border-[#00629B] text-[#00629B]
                        @elseif ($isFailed)
                            bg-[#B42318] text-white
                        @else
                            bg-[#F8FAFC] text-[#667085] border border-[#D0D5DD]
                        @endif
                    ">
                        @if ($isCompleted)
                            <i class="fa-solid fa-check text-[10px]" aria-hidden="true"></i>
                        @elseif ($isFailed)
                            <i class="fa-solid fa-xmark text-[10px]" aria-hidden="true"></i>
                        @else
                            <span>{{ $stepNum }}</span>
                        @endif
                    </div>

                    <p class="text-xs font-semibold mt-1.5
                        @if ($isCurrent)
                            text-[#00629B] font-bold
                        @elseif ($isCompleted)
                            text-[#101828]
                        @elseif ($isFailed)
                            text-[#B42318]
                        @else
                            text-[#667085]
                        @endif
                    ">
                        {{ $step['label'] }}
                    </p>

                    <span class="text-[10px] mt-0.5
                        @if ($isCurrent)
                            text-[#00629B] font-medium
                        @elseif ($isCompleted)
                            text-[#475467]
                        @elseif ($isFailed)
                            text-[#B42318]
                        @else
                            text-[#98A2B3]
                        @endif
                    ">
                        @if ($isCurrent)
                            Tahap Saat Ini
                        @elseif ($isCompleted)
                            Selesai
                        @elseif ($isFailed)
                            Ditolak
                        @else
                            Menunggu
                        @endif
                    </span>
                </div>

                @if ($stepNum < count($stepper))
                    <div class="flex-1 h-0.5 -mt-6 transition
                        @if ($stepper[$stepNum]['status'] === 'completed' && ($stepper[$stepNum + 1]['status'] === 'completed' || $stepper[$stepNum + 1]['status'] === 'current'))
                            bg-[#00629B]
                        @else
                            bg-[#D0D5DD]
                        @endif
                    "></div>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Detail Tahap Aktif / Terakhir di bagian bawah -->
    @if ($timeline)
        @php
            $items = collect($timeline['items'] ?? []);
            $activeItem = $items->firstWhere('state', 'current')
                ?? $items->firstWhere('state', 'warning')
                ?? $items->last(fn ($item) => ($item['state'] ?? '') === 'completed')
                ?? $items->first();
        @endphp

        @if ($activeItem)
            <div class="rounded-lg border border-[#EAECF0] bg-[#F8FAFC] p-3.5 sm:p-4">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2">
                        <span class="inline-block h-2 w-2 rounded-full {{ ($activeItem['state'] ?? '') === 'warning' ? 'bg-[#B54708]' : 'bg-[#00629B]' }}"></span>
                        <h3 class="text-xs font-bold text-[#101828]">{{ $activeItem['title'] }}</h3>
                    </div>
                    <span class="text-[11px] font-medium text-[#667085]">{{ $activeItem['time'] }}</span>
                </div>
                <p class="mt-1.5 text-xs text-[#475467] leading-relaxed">{{ $activeItem['desc'] }}</p>
            </div>
        @endif

        <div class="pt-3 border-t border-[#EAECF0] flex flex-wrap items-center justify-between gap-2">
            <span class="text-xs text-[#667085]">Status: <strong class="text-[#344054]">{{ $timeline['status'] }}</strong></span>
            <a
                href="{{ route('pengajuan.index') }}"
                class="inline-flex items-center gap-1 text-xs font-semibold text-[#00629B] hover:underline"
            >
                <span>Lihat riwayat lengkap</span>
                <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
            </a>
        </div>
    @else
        <div class="rounded-lg border border-dashed border-[#D0D5DD] bg-[#F8FAFC] px-4 py-5 text-center">
            <p class="text-xs font-semibold text-[#101828]">Belum Ada Pengajuan Aktif</p>
            <p class="text-xs text-[#667085] mt-1">Desa Anda belum memiliki tiket pengajuan air bersih. Gunakan tombol <strong>Ajukan Bantuan</strong> di atas jika membutuhkan pasokan air.</p>
        </div>
    @endif
</section>

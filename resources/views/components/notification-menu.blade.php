<div class="relative" data-notification-menu-root>
    <button
        type="button"
        data-notification-menu-toggle
        aria-label="Notifikasi{{ $unreadNotificationCount ? ', ' . $unreadNotificationCount . ' belum dibaca' : '' }}"
        aria-expanded="false"
        aria-haspopup="true"
        class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-transparent text-[#475467] transition hover:border-[#EAECF0] hover:bg-[#F8FAFC] hover:text-[#00629B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#00629B]"
    >
        <i class="fa-regular fa-bell text-base" aria-hidden="true"></i>
        @if ($unreadNotificationCount > 0)
            <span class="absolute right-1 top-1 inline-flex min-h-[17px] min-w-[17px] items-center justify-center rounded-full border-2 border-white bg-[#B42318] px-1 text-[9px] font-bold leading-none text-white" aria-hidden="true">
                {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
            </span>
        @endif
    </button>

    <section
        data-notification-menu-panel
        hidden
        aria-label="Daftar notifikasi"
        class="absolute right-0 top-full z-[100] mt-2 w-80 max-w-[calc(100vw-24px)] overflow-hidden rounded-2xl border border-[#EAECF0] bg-white text-left shadow-xl"
    >
        <header class="flex items-center justify-between gap-3 border-b border-[#EAECF0] px-4 py-3">
            <div>
                <h2 class="text-sm font-bold text-[#101828]">Notifikasi</h2>
                <p class="mt-0.5 text-[11px] text-[#667085]">{{ $unreadNotificationCount }} belum dibaca</p>
            </div>
            @if ($unreadNotificationCount > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg px-2 py-1.5 text-[10px] font-semibold text-[#00629B] hover:bg-[#EBF5FB] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#00629B]">
                        Tandai semua sudah dibaca
                    </button>
                </form>
            @endif
        </header>

        @if ($notifications->isNotEmpty())
            <ul class="max-h-[min(65vh,420px)] divide-y divide-[#F2F4F7] overflow-y-auto">
                @foreach ($notifications as $notification)
                    <li>
                        <a href="{{ route('notifications.open', $notification) }}" class="flex items-start gap-3 px-4 py-3 transition hover:bg-[#F8FAFC] focus-visible:bg-[#F8FAFC] focus-visible:outline-none {{ $notification->read_at ? 'bg-white' : 'bg-[#F5FAFD]' }}">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notification->read_at ? 'bg-transparent' : 'bg-[#00629B]' }}" aria-hidden="true"></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs font-semibold leading-5 text-[#101828]">{{ $notification->title }}</span>
                                <span class="mt-0.5 block text-[11px] leading-4 text-[#667085]">{{ $notification->summary }}</span>
                                <time class="mt-1.5 block text-[10px] text-[#98A2B3]" datetime="{{ $notification->created_at?->toIso8601String() }}">{{ $notification->created_at?->diffForHumans() }}</time>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="px-5 py-9 text-center">
                <span class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-[#EBF5FB] text-[#00629B]"><i class="fa-regular fa-bell-slash" aria-hidden="true"></i></span>
                <p class="mt-3 text-xs font-semibold text-[#344054]">Belum ada notifikasi</p>
                <p class="mt-1 text-[11px] text-[#667085]">Info penting akan muncul di sini.</p>
            </div>
        @endif
    </section>
</div>

<script>
    (() => {
        const root = document.currentScript?.previousElementSibling;
        const menu = root?.matches('[data-notification-menu-root]') ? root : null;
        if (!menu || menu.dataset.listenersAttached) return;
        menu.dataset.listenersAttached = 'true';

        const toggle = menu.querySelector('[data-notification-menu-toggle]');
        const panel = menu.querySelector('[data-notification-menu-panel]');
        if (!toggle || !panel) return;

        toggle.addEventListener('click', () => {
            panel.hidden = !panel.hidden;
            toggle.setAttribute('aria-expanded', String(!panel.hidden));
        });

        document.addEventListener('click', (event) => {
            if (!menu.contains(event.target)) {
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
    })();
</script>

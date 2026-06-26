<div class="dropdown" wire:poll.5s>
    <a class="nav-link" data-bs-toggle="dropdown" style="cursor:pointer;position:relative;">
        <i class="bi bi-bell-fill"></i>
        @if ($count)
            <span class="navbar-badge badge text-bg-warning"
                  style="position:absolute;top:-4px;right:-6px;font-size:0.6rem;">
                {{ $count > 9 ? '9+' : $count }}
            </span>
        @endif
    </a>

    <ul class="dropdown-menu dropdown-menu-end shadow p-0"
        style="min-width:320px;max-height:420px;overflow-y:auto;border-radius:12px;">

        {{-- Header --}}
        <li class="px-3 py-2 border-bottom d-flex align-items-center justify-content-between"
            style="background:linear-gradient(135deg,#064e3b,#047857);border-radius:12px 12px 0 0;">
            <span style="font-weight:800;font-size:0.88rem;color:#fff;">
                @lang('word.notifications')
            </span>
            @if ($count)
                <span style="background:rgba(255,255,255,0.2);color:#fff;font-size:0.65rem;
                             font-weight:700;padding:2px 8px;border-radius:20px;">
                    {{ $count }} @lang('word.new')
                </span>
            @endif
        </li>

        {{-- List --}}
        @forelse($unread as $notif)
            <li>
                <a class="dropdown-item py-2 px-3 border-bottom d-flex align-items-start gap-2"
                   href="{{ $notif->data['yes_url'] ?? '#' }}"
                   wire:click.prevent="markRead('{{ $notif->id }}')"
                   style="white-space:normal;">

                    {{-- Text --}}
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:0.83rem;line-height:1.3;">
                            {{ $notif->data['message'] ?? 'New notification' }}
                        </div>
                        <div class="text-muted" style="font-size:0.70rem;margin-top:2px;">
                            {{ $notif->created_at->diffForHumans() }}
                        </div>

                        {{-- Yes / No quick actions --}}
                        @if(!empty($notif->data['yes_url']) && !empty($notif->data['no_url']))
                            <div class="d-flex gap-2 mt-1">
                                <a href="{{ $notif->data['yes_url'] }}"
                                   class="btn btn-success btn-sm py-0 px-2"
                                   style="font-size:0.68rem;border-radius:20px;">
                                    @lang('word.yes')
                                </a>
                                <a href="{{ $notif->data['no_url'] }}"
                                   class="btn btn-outline-danger btn-sm py-0 px-2"
                                   style="font-size:0.68rem;border-radius:20px;">
                                    @lang('word.no')
                                </a>
                            </div>
                        @endif
                    </div>
                </a>
            </li>
        @empty
            <li class="text-center py-4">
                <div style="font-size:2rem;">🔕</div>
                <p class="text-muted mb-0" style="font-size:0.82rem;">@lang('word.no_new_notifications')</p>
            </li>
        @endforelse

        {{-- Mark all read --}}
        @if ($count)
            <li class="border-top">
                <button wire:click="markAllRead"
                        class="dropdown-item text-center text-success fw-bold py-2"
                        style="font-size:0.78rem;">
                    @lang('word.mark_all_as_read')
                </button>
            </li>
        @endif

    </ul>

    {{-- ─── User Notification Sound + SweetAlert ─────────────────── --}}
    <script>
    // Use 'on' instead of addEventListener for Livewire 3 dispatched events
    document.addEventListener('user-new-notification', event => {
        // Livewire 3 puts data directly in event.detail (not event.detail[0])
        const detail = event.detail ?? {};

        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        const isDark = currentTheme === 'dark';

        const audio = new Audio('/storage/admins/sounds/warning.mp3');
        audio.play().catch(err => console.error(@json(__('word.audio_failed')), err));

        Swal.fire({
            title:              detail.title  ?? '🚨 Emergency Alert',
            text:               detail.text   ?? @json(__('word.new_blood_donation_request')),
            icon:               detail.icon   ?? 'warning',
            timer:              detail.timer  ?? 8000,
            timerProgressBar:   true,
            showConfirmButton:  true,
            confirmButtonText:  @json(__('word.view_2')),
            showCancelButton:   true,
            cancelButtonText:   @json(__('word.dismiss')),
            confirmButtonColor: '#047857',
            allowOutsideClick:  true,
            allowEscapeKey:     true,
            background: isDark ? '#1e1e1e' : '#ffffff',
            color:      isDark ? '#f1f1f1' : '#000000',
            didClose: () => {
                audio.pause();
                audio.currentTime = 0;
            }
        }).then(result => {
            if (result.isConfirmed) {
                const bell = document.querySelector('[data-bs-toggle="dropdown"]');
                if (bell) bell.click();
            }
        });
    });
</script>
</div>
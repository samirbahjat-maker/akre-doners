<div>
    <li class="nav-item dropdown" wire:poll.5s>
        @if ($notifications->count() == 0)
            <a class="nav-link" data-bs-toggle="dropdown" href="#">
                <i class="bi bi-bell-fill"></i>


            </a>
        @else
        
            <a class="nav-link  position-relative" data-bs-toggle="dropdown" href="#">
                <i class="bi bi-bell-fill"></i>
                <span class="navbar-badge badge text-bg-warning">{{ $notifications->count() }}</span>

            </a>
        @endif


        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <span class="dropdown-item dropdown-header">
                {{ $notifications->count() }} @lang('word.requests')
            </span>


            <div class="dropdown-divider"></div>

            @forelse($notifications as $notification)
                <a href="#"
                    class="dropdown-item" wire:click="markAsRead('{{ $notification->id }}')">

                    <i class="bi bi-droplet me-2"></i>
                    {{ $notification->data['blood_type'] ?? 'N/A' }}
                    ({{ $notification->data['qty_units'] ?? '0' }} @lang('word.units'))
                    <span class="float-end text-secondary fs-7">
                        {{ $notification->created_at->diffForHumans() }}
                    </span>

                </a>
                <div class="dropdown-divider"></div>
            @empty
                <span class="dropdown-item text-muted">@lang('word.no_requests')</span>
            @endforelse

            <a href="{{ route('adminallrequest') }}" class="dropdown-item dropdown-footer" wire:click="markAllAsRead">
                @lang('word.see_all_requests')
            </a>
        </div>
    </li>

</div>

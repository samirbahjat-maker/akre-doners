<div class="mb-3 card border" wire:poll.3s style="border-radius:16px;overflow:hidden;">

    {{-- Card Header --}}
    <div style="background:linear-gradient(135deg,#064e3b,#047857);padding:1rem 1.25rem;display:flex;align-items:center;justify-content:space-between;">
        <div style="display:flex;align-items:center;gap:8px;">
            <span style="font-size:1.1rem;">🚨</span>
            <span style="font-family:var(--p-font-head,sans-serif);font-size:0.95rem;font-weight:800;color:#fff;">
                @lang('word.emergency_donors')
            </span>
            <span style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);color:#fff;font-size:0.65rem;font-weight:700;padding:2px 8px;border-radius:20px;animation:pulse-badge 2s ease-in-out infinite;">
                ● @lang('word.live')
            </span>
        </div>
        <div style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);border-radius:20px;padding:3px 12px;font-size:0.8rem;font-weight:700;color:#fff;">
            {{ $total }} @lang('word.ready')
        </div>
    </div>

    {{-- Blood Type Selector --}}
    <div class="px-3 py-2 border-bottom" style="background:var(--bs-tertiary-bg);">
        <div class="text-uppercase fw-bold mb-2" style="font-size:0.7rem;color:var(--bs-secondary-color);letter-spacing:0.06em;">
            🩸 @lang('word.select_blood_type_to_send_alert')
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bt)
                @php $isSelected = $selectedBloodType === $bt; @endphp
                <button
                    wire:click="selectBloodType('{{ $bt }}')"
                    class="btn btn-sm {{ $isSelected ? 'btn-success' : 'btn-outline-secondary' }}"
                    style="border-radius:20px;font-size:0.75rem;font-weight:700;padding:3px 13px;">
                    {{ $bt }}
                </button>
            @endforeach

            @if ($selectedBloodType)
                <button
                    wire:click="sendAlert"
                    wire:loading.attr="disabled"
                    class="btn btn-danger btn-sm ms-1"
                    style="border-radius:20px;font-size:0.75rem;font-weight:800;padding:5px 16px;animation:notify-pulse 2s ease-in-out infinite;">
                    <span wire:loading.remove wire:target="sendAlert">🔔 @lang('word.send_alert') → {{ $selectedBloodType }}</span>
                    <span wire:loading wire:target="sendAlert">⏳ @lang('word.sending')</span>
                </button>
            @endif
        </div>

        {{-- Compatible types hint --}}
        @if ($selectedBloodType)
            <div class="mt-2" style="font-size:0.72rem;color:var(--bs-secondary-color);">
                ✅ @lang('word.compatible_donors_for') <strong>{{ $selectedBloodType }}</strong>:
                @php
                    $compat = ['A+'=>['A+','A-','O+','O-'],'A-'=>['A-','O-'],'B+'=>['B+','B-','O+','O-'],'B-'=>['B-','O-'],'AB+'=>['A+','A-','B+','B-','AB+','AB-','O+','O-'],'AB-'=>['A-','B-','AB-','O-'],'O+'=>['O+','O-'],'O-'=>['O-']];
                @endphp
                {{ implode(', ', $compat[$selectedBloodType] ?? []) }}
            </div>
        @endif

        @if (session()->has('alert_success'))
            <div class="alert alert-success py-1 px-3 mt-2 mb-0" style="font-size:0.76rem;">
                ✅ {{ session('alert_success') }}
            </div>
        @endif
        @if (session()->has('alert_error'))
            <div class="alert alert-danger py-1 px-3 mt-2 mb-0" style="font-size:0.76rem;">
                ❌ {{ session('alert_error') }}
            </div>
        @endif
    </div>

    {{-- Donor List --}}
    <div class="list-group list-group-flush">
        @forelse($users as $user)
            @php
                $isTargeted = $selectedBloodType !== null;
                $response   = $notificationResponses[$user->id] ?? null;
            @endphp
            <div class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-2 px-3"
                 style="border-left:none;border-right:none;">

                {{-- Avatar --}}
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#064e3b,#047857);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:0.95rem;color:#fff;flex-shrink:0;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                {{-- Info --}}
                <div class="flex-grow-1 overflow-hidden">
                    <div class="fw-bold text-truncate" style="font-size:0.85rem;">{{ $user->name }}</div>
                    <div style="font-size:0.75rem;color:var(--bs-secondary-color);">📞 {{ $user->phone_num ?? '—' }}</div>
                </div>

                {{-- Blood type badge --}}
                <span class="badge text-bg-success" style="border-radius:20px;font-size:0.75rem;padding:4px 10px;">
                    🩸 {{ $user->blood_type }}
                </span>

                {{-- Response badge (only after alert sent) --}}
                @if ($notificationSent)
                    @if ($response === 'yes')
                        <span class="badge text-bg-success" style="border-radius:20px;font-size:0.7rem;padding:4px 10px;">
                            ✅ @lang('word.can_arrive')
                        </span>
                    @elseif ($response === 'no')
                        <span class="badge text-bg-danger" style="border-radius:20px;font-size:0.7rem;padding:4px 10px;">
                            ❌ @lang('word.cannot_come')
                        </span>
                    @else
                        <span class="badge text-bg-warning" style="border-radius:20px;font-size:0.7rem;padding:4px 10px;animation:pulse-badge 2s ease-in-out infinite;">
                            ⏳ @lang('word.waiting')
                        </span>
                    @endif
                @else
                    <div style="width:8px;height:8px;border-radius:50%;background:#4ade80;box-shadow:0 0 0 3px rgba(74,222,128,0.3);flex-shrink:0;animation:dot-pulse 2s ease-in-out infinite;"></div>
                @endif
            </div>
        @empty
            <div class="text-center py-4">
                <div style="font-size:2rem;">🩺</div>
                <p class="text-secondary mb-0" style="font-size:0.82rem;">
                    {{ $selectedBloodType ? __('word.no_compatible_donors') : __('word.no_donors_available_right_now') }}
                </p>
            </div>
        @endforelse
    </div>

    {{-- Response Summary (after alert sent) --}}
    @if ($notificationSent && $selectedBloodType)
        @php
            $yesCount     = collect($notificationResponses)->filter(fn($r) => $r === 'yes')->count();
            $noCount      = collect($notificationResponses)->filter(fn($r) => $r === 'no')->count();
            $pendingCount = max(0, $users->count() - $yesCount - $noCount);
        @endphp
        <div class="mx-3 my-2 p-3 rounded-3 border" style="background:var(--bs-tertiary-bg);">
            <div class="fw-bold mb-2" style="font-size:0.72rem;color:var(--bs-body-color);">
                📊 @lang('word.responses') — {{ $selectedBloodType }} @lang('word.donors')
            </div>
            <div class="row g-2 text-center">
                <div class="col">
                    <div class="p-2 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25">
                        <div class="fw-bold text-success" style="font-size:1.1rem;">{{ $yesCount }}</div>
                        <div class="text-success" style="font-size:0.65rem;font-weight:600;">✅ @lang('word.coming')</div>
                    </div>
                </div>
                <div class="col">
                    <div class="p-2 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25">
                        <div class="fw-bold text-danger" style="font-size:1.1rem;">{{ $noCount }}</div>
                        <div class="text-danger" style="font-size:0.65rem;font-weight:600;">❌ @lang('word.cannot')</div>
                    </div>
                </div>
                <div class="col">
                    <div class="p-2 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25">
                        <div class="fw-bold text-warning" style="font-size:1.1rem;">{{ $pendingCount }}</div>
                        <div class="text-warning" style="font-size:0.65rem;font-weight:600;">⏳ @lang('word.pending')</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Footer --}}
    @if (!$selectedBloodType && $total > 5)
        <div class="text-center py-2 border-top">
            <a href="{{ route('adminaisreadyusers') }}" class="text-success text-decoration-none fw-bold" style="font-size:0.78rem;">
                @lang('word.view_all') {{ $total }} @lang('word.donors') →
            </a>
        </div>
    @endif

    <style>
        @keyframes pulse-badge  { 0%,100%{opacity:1} 50%{opacity:.65} }
        @keyframes dot-pulse    { 0%,100%{box-shadow:0 0 0 3px rgba(74,222,128,.3)} 50%{box-shadow:0 0 0 6px rgba(74,222,128,.1)} }
        @keyframes notify-pulse { 0%,100%{box-shadow:0 2px 10px rgba(220,38,38,.4)} 50%{box-shadow:0 4px 20px rgba(220,38,38,.65)} }
    </style>
</div>
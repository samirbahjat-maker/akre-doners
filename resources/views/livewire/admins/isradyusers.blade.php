<div class="m-4" wire:poll.3s>
<style>
.er-card {
    border-radius: 14px;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
    height: 100%;
}
.er-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.15);
}
.er-card-top {
    background: linear-gradient(135deg,#064e3b,#047857);
    padding: 1.1rem 1.25rem 0.9rem;
    position: relative;
    overflow: hidden;
}
.er-card-top::after {
    content: attr(data-blood);
    font-size: 4.5rem;
    font-weight: 800;
    color: rgba(255,255,255,0.08);
    position: absolute;
    right: 0.75rem;
    top: -0.5rem;
    line-height: 1;
    pointer-events: none;
    letter-spacing: -2px;
}
.er-card-name  { font-size:1rem; font-weight:700; color:#fff; margin:0 0 2px; }
.er-card-email { font-size:0.75rem; color:rgba(255,255,255,0.7); margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.er-blood-pill {
    display:inline-flex; align-items:center; gap:4px;
    background:rgba(255,255,255,0.2); border:1px solid rgba(255,255,255,0.3);
    color:#fff; font-weight:700; font-size:0.78rem;
    padding:3px 10px; border-radius:20px; margin-top:8px;
}
.er-ready-dot {
    position:absolute; top:12px; right:12px;
    width:10px; height:10px; border-radius:50%;
    background:#4ade80; box-shadow:0 0 0 3px rgba(74,222,128,0.3);
    animation:dot-pulse 2s ease-in-out infinite;
}
@keyframes dot-pulse {
    0%,100%{box-shadow:0 0 0 3px rgba(74,222,128,0.3)}
    50%{box-shadow:0 0 0 6px rgba(74,222,128,0.1)}
}
@keyframes pulse-badge { 0%,100%{opacity:1} 50%{opacity:0.65} }
.er-title-badge {
    font-size:0.72rem; font-weight:700;
    padding:3px 10px; border-radius:20px;
    animation:pulse-badge 2s ease-in-out infinite;
}
</style>

{{-- ── Header ──────────────────────────────────────────── --}}
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <h2 class="fw-bold mb-0 d-flex align-items-center gap-2" style="font-size:1.3rem;">
        🚨 @lang('word.emergency_donors')
        <span class="badge text-bg-success er-title-badge">● @lang('word.live')</span>
    </h2>
</div>

{{-- ── Filters ──────────────────────────────────────────── --}}
<div class="row g-2 mb-3">
    <div class="col">
        <input
            type="text"
            class="form-control"
            wire:model.live="search"
            placeholder="{{ __('word.search_by_name_or_phone') }}"
        >
    </div>
    <div class="col-auto">
        <select class="form-select" wire:model.live="filterBlood">
            <option value="">@lang('word.all_blood_types')</option>
            @foreach($bloodTypes as $bt)
                <option value="{{ $bt }}">{{ $bt }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- ── Count ────────────────────────────────────────────── --}}
<p class="text-secondary mb-3" style="font-size:0.78rem;">
    @lang('word.showing')
    <strong class="text-success">{{ $users->total() }}</strong>
    @lang('word.donors_available_for_emergency')
</p>

{{-- ── Cards ────────────────────────────────────────────── --}}
@if($users->count())
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3 mb-4">
        @foreach($users as $user)
            <div class="col">
                <div class="card er-card border">
                    <div class="er-ready-dot"></div>

                    {{-- Green gradient header --}}
                    <div class="er-card-top" data-blood="{{ $user->blood_type }}">
                        <p class="er-card-name">{{ $user->name }}</p>
                        <p class="er-card-email">{{ $user->email }}</p>
                        <span class="er-blood-pill">🩸 {{ $user->blood_type }}</span>
                    </div>

                    {{-- Body uses Bootstrap vars — auto dark mode --}}
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2 text-secondary" style="font-size:0.82rem;">
                            📞 <strong class="text-body">{{ $user->phone_num }}</strong>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2 text-secondary" style="font-size:0.82rem;">
                            🎂 <span>{{ $user->birthday ?? '—' }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-secondary" style="font-size:0.82rem;">
                            💉 <span>@lang('word.available_for_emergency_donation')</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Load more / all loaded --}}
    @if($hasMore)
        <div class="text-center mt-2">
            <button
                class="btn btn-success px-4 fw-bold"
                wire:click="loadMore"
                wire:loading.attr="disabled"
                wire:target="loadMore"
            >
                <span wire:loading.remove wire:target="loadMore">@lang('word.load_more_donors')</span>
                <span wire:loading wire:target="loadMore">
                    <span class="spinner-border spinner-border-sm me-1"></span>@lang('word.loading_2')
                </span>
            </button>
        </div>
    @else
        <p class="text-center text-secondary mt-3" style="font-size:0.78rem;">
            ✅ @lang('word.all_donors_loaded')
        </p>
    @endif

@else
    <div class="text-center py-5 text-secondary">
        <div style="font-size:3rem;margin-bottom:1rem;">🩺</div>
        <p class="mb-0">@lang('word.no_donors_available_for_emergency')</p>
    </div>
@endif

</div>
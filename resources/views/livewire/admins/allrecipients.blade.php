<div>

{{-- ── Flash messages ───────────────────────────────── --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ── Search + Status Filter Row ──────────────────── --}}
<div class="row align-items-end mb-3 g-2">

    {{-- Search --}}
    <div class="col-md-4">
        <label class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control"
            placeholder="@lang('word.search_recipiners')"
            wire:model.live="query">
    </div>

    {{-- Status checkboxes --}}
    <div class="col-md-8">
        <label class="form-label d-block">@lang('word.status')</label>
        <div class="d-flex flex-wrap gap-2">

            @php
                $statuses = [
                    'requested'  => ['label' => 'requested',  'color' => 'warning'],
                    'accepted'   => ['label' => 'accepted',   'color' => 'primary'],
                    'fulfilled'  => ['label' => 'fulfilled',  'color' => 'success'],
                    'denied'     => ['label' => 'denied',     'color' => 'danger'],
                ];
            @endphp

            @foreach($statuses as $value => $meta)
                <div class="form-check form-check-inline m-0">
                    <input
                        class="btn-check"
                        type="checkbox"
                        id="status_{{ $value }}"
                        value="{{ $value }}"
                        wire:model.live="selectedStatuses"
                        autocomplete="off"
                    >
                    <label
                        class="btn btn-sm btn-outline-{{ $meta['color'] }}"
                        for="status_{{ $value }}"
                    >
                         @lang('word.'.$meta['label']) 
                        {{-- Count badge --}}
                        <span class="badge bg-{{ $meta['color'] }} ms-1" style="font-size:0.65rem;">
                            {{ $allrecipients->where('status', $value)->count() }}
                        </span>
                    </label>
                </div>
            @endforeach

        </div>
    </div>
</div>

{{-- ── Table ─────────────────────────────────────────── --}}
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>@lang('word.name')</th>
                <th>@lang('word.date')</th>
                <th>@lang('word.hospital')</th>
                <th>@lang('word.blood_type')</th>
                <th>@lang('word.status')</th>
                <th>@lang('word.qty')</th>
                <th>@lang('word.action')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allrecipients as $recipient)
                @php
                    $statusColor = match($recipient->status) {
                        'requested'  => 'warning',
                        'accepted'   => 'primary',
                        'fulfilled'  => 'success',
                        'denied'     => 'danger',
                        default      => 'secondary',
                    };
                @endphp
                <tr>
                    <th>{{ $loop->iteration }}</th>
                    <td class="fw-semibold">{{ $recipient->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($recipient->request_date)->translatedFormat('M d, Y') }}</td>
                    <td>@lang('word.'.($recipient->hospitals->name ?? $recipient->hospital)) </td>
                    <td>
                        <span class="badge text-bg-danger rounded-pill">
                            🩸 {{ $recipient->blood_type }}
                        </span>
                    </td>
                    <td>
                        <span class="badge text-bg-{{ $statusColor }}">
                            @lang('word.' . $recipient->status)
                        </span>
                    </td>
                    <td>{{ $recipient->qty_units_needed }}</td>
                    <td>
                        {{-- Edit --}}
                        <button class="btn btn-sm btn-outline-warning"
                            wire:click="editRecipient({{ $recipient->id }})"
                            data-bs-toggle="modal"
                            data-bs-target="#editRecipientModal">
                            <i class="bi bi-pencil-square"></i> @lang('word.update')
                        </button>

                        {{-- Delete --}}
                        <button class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#delModal{{ $recipient->id }}">
                            <i class="bi bi-trash"></i> @lang('word.delete')
                        </button>

                        {{-- Delete Confirm Modal --}}
                        <div class="modal fade" id="delModal{{ $recipient->id }}"
                            tabindex="-1" aria-hidden="true" wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">@lang('word.confirm_delete')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">@lang('word.confirm_delete_text')</div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            @lang('word.cancel')
                                        </button>
                                        <button type="button" class="btn btn-danger"
                                            wire:click="deleterecipient({{ $recipient->id }})"
                                            data-bs-dismiss="modal">
                                            @lang('word.yes_delete')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-secondary py-4">
                        @lang('word.no_recipients_found')
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ── Edit Modal ───────────────────────────────────── --}}
<div class="modal fade" id="editRecipientModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('word.recipient_updated')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="updateDonation">

                    <div class="mb-3">
                        <label class="form-label">@lang('word.donation_date')</label>
                        <input type="date" class="form-control" wire:model="updatedonation_date">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">@lang('word.blood_type')</label>
                        <select class="form-select" wire:model="blood_type">
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                <option value="{{ $bt }}">{{ $bt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">@lang('word.qty')</label>
                        <input type="number" class="form-control" wire:model="qty_units_needed" step="0.25" min="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">@lang('word.status')</label>
                        <select class="form-select" wire:model="status">
                            <option value="requested">@lang('word.requested')</option>
                            <option value="accepted">@lang('word.accepted')</option>
                            <option value="fulfilled">@lang('word.fulfilled')</option>
                            <option value="denied">@lang('word.denied')</option>
                            <option value="cancelled">@lang('word.cancelled')</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">@lang('word.notes')</label>
                        <textarea class="form-control" wire:model="notes" rows="2"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100"
                        wire:loading.attr="disabled" wire:target="updateDonation">
                        <span wire:loading.remove wire:target="updateDonation">
                            @lang('word.save_changes')
                        </span>
                        <span wire:loading wire:target="updateDonation">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            @lang('word.adding') …
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</div>
<div>

    {{-- Search --}}
    <div class="mb-3">
        <label class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control" placeholder="@lang('word.search_record')" wire:model.live="query">
    </div>

    {{-- Date filters --}}
    <div class="row mb-3">
        <div class="col-md-3">
            <label class="form-label">@lang('word.from')</label>
            <input type="date" class="form-control" wire:model.change="fromdate">
        </div>
        <div class="col-md-3">
            <label class="form-label">@lang('word.to')</label>
            <input type="date" class="form-control" wire:model.change="todate">
        </div>
        <div class="col-auto d-flex align-items-end">
            <button class="btn btn-outline-secondary" wire:click="resetdate">
                <i class="bi bi-x-circle me-1"></i>@lang('word.reset_date')
            </button>
        </div>
    </div>

    {{-- Blood type filter buttons --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <button wire:click="setBloodType('all')"
            class="btn btn-sm {{ $selectedBloodType === 'all' ? 'btn-danger' : 'btn-outline-secondary' }}"
            style="border-radius:20px;">
            @lang('word.all')
        </button>
        @foreach ($bloodTypes as $bt)
            <button wire:click="setBloodType('{{ $bt }}')"
                class="btn btn-sm {{ $selectedBloodType === $bt ? 'btn-danger' : 'btn-outline-secondary' }}"
                style="border-radius:20px;">
                🩸 {{ $bt }}
            </button>
        @endforeach
    </div>

    {{-- Tabs --}}
    <ul class="nav nav-tabs mb-0" role="tablist">
        <li class="nav-item">
            <button class="nav-link d-flex align-items-center gap-2 {{ $activeTab === 'incoming' ? 'active' : '' }}"
                wire:click="$set('activeTab','incoming')" type="button">
                <span>↓ @lang('word.incoming')</span>
                <span class="badge rounded-pill text-bg-success">{{ $incomingCount }}</span>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link d-flex align-items-center gap-2 {{ $activeTab === 'outgoing' ? 'active' : '' }}"
                wire:click="$set('activeTab','outgoing')" type="button">
                <span>↑ @lang('word.outgoing')</span>
                <span class="badge rounded-pill text-bg-danger">{{ $outgoingCount }}</span>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link d-flex align-items-center gap-2 {{ $activeTab === 'expired' ? 'active' : '' }}"
                wire:click="$set('activeTab','expired')" type="button">
                <span>⚠ @lang('word.expired')</span>
                <span class="badge rounded-pill text-bg-warning text-dark">{{ $expiredCount }}</span>
            </button>
        </li>
    </ul>

    {{-- Table --}}
    <div class="tab-content border border-top-0 rounded-bottom p-3">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('word.serial')</th>
                        <th>@lang('word.blood_type')</th>
                        <th>@lang('word.inv_id')</th>
                        <th>@lang('word.performed_at')</th>
                        <th>@lang('word.movement_type')</th>
                        <th>@lang('word.performed_by')</th>
                        <th>@lang('word.qty')</th>
                        <th>@lang('word.notes')</th>
                        <th>@lang('word.action')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($moves as $move)
                        @php
                            $serial = '—';
                            $bloodType = $move->inventory?->blood_type ?? '—';

                            // Try to extract serial from this movement's own notes first
if ($move->notes) {
    preg_match('/SN-\d{5}-\d{8}/', $move->notes, $matches);
    $serial = $matches[0] ?? '—';
}

// If not found in notes, look up the incoming movement of same inventory
if ($serial === '—') {
    $incomingMove = $move->inventory?->movements
        ?->where('movement_type', 'incoming')
        ->first();
    if ($incomingMove && $incomingMove->notes) {
        preg_match('/SN-\d{5}-\d{8}/', $incomingMove->notes, $matches);
        $serial = $matches[0] ?? '—';
                                }
                            }
                        @endphp
                        <tr>
                            <th>{{ $loop->iteration }}</th>
                            <td>
                                <span
                                    style="font-family:monospace;font-size:0.8rem;background:var(--bs-tertiary-bg);padding:2px 8px;border-radius:6px;">
                                    {{ $serial }}
                                </span>
                            </td>
                            <td>
                                @if ($bloodType !== '—')
                                    <span class="badge text-bg-danger" style="border-radius:20px;">
                                        🩸 {{ $bloodType }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $move->inventory_id }}</td>
                            <td>{{ \Carbon\Carbon::parse($move->performed_at)->translatedFormat('M d, Y') }}</td>
                            <td>
                                @if ($activeTab === 'incoming')
                                    <span class="badge text-bg-success">↓ @lang('word.incoming')</span>
                                @elseif ($activeTab === 'outgoing')
                                    <span class="badge text-bg-danger">↑ @lang('word.outgoing')</span>
                                @else
                                    <span class="badge text-bg-warning text-dark">⚠ @lang('word.expired')</span>
                                @endif
                            </td>
                            <td>{{ $move->admins->name ?? '—' }}</td>
                            <td>{{ abs($move->qty_units) }}</td>
                            <td style="max-width:200px;font-size:0.8rem;color:var(--bs-secondary-color);">
                                {{ $move->notes ?? '—' }}
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#delModal{{ $move->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>

                                <div class="modal fade" id="delModal{{ $move->id }}" tabindex="-1"
                                    aria-hidden="true" wire:ignore.self>
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">@lang('word.confirm_delete')</h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                @lang('word.confirm_delete_move')
                                                <div class="mt-2" style="font-family:monospace;font-size:0.85rem;">
                                                    {{ $serial }} — {{ $bloodType }}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">@lang('word.cancel')</button>
                                                <button type="button" class="btn btn-danger"
                                                    wire:click="deletemove({{ $move->id }})"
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
                            <td colspan="10" class="text-center text-secondary py-4">
                                <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:6px;"></i>
                                @if ($activeTab === 'incoming')
                                    ↓ @lang('word.no_incoming_found')
                                @elseif ($activeTab === 'outgoing')
                                    ↑ @lang('word.no_outgoing_found')
                                @else
                                    ⚠ @lang('word.no_expired_found')
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

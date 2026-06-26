<div>
    {{-- Search --}}
    <div class="mb-3">
        <label class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control" placeholder="@lang('word.users_record')" wire:model.live="query">
    </div>

    {{-- Blood type filter buttons --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <button wire:click="setBloodType('all')"
            class="btn btn-sm {{ $selectedBloodType === 'all' ? 'btn-danger' : 'btn-outline-secondary' }}"
            style="border-radius:20px;">
            @lang('word.all')
            <span class="badge {{ $selectedBloodType === 'all' ? 'bg-white text-danger' : 'bg-secondary' }} ms-1">
                {{ $inventory->count() }}
            </span>
        </button>

        @foreach ($bloodTypes as $bt)
            @php $count = $inventory->where('blood_type', $bt)->count(); @endphp
            <button wire:click="setBloodType('{{ $bt }}')"
                class="btn btn-sm {{ $selectedBloodType === $bt ? 'btn-danger' : 'btn-outline-secondary' }}"
                style="border-radius:20px;">
                🩸 {{ $bt }}
                @if ($count > 0)
                    <span class="badge {{ $selectedBloodType === $bt ? 'bg-white text-danger' : 'bg-secondary' }} ms-1">
                        {{ $count }}
                    </span>
                @endif
            </button>
        @endforeach
    </div>

    {{-- Legend --}}
    <div class="mb-3" style="font-size:0.82rem;">
        <span class="d-inline-block rounded-circle bg-danger" style="width:12px;height:12px;margin-right:6px;"></span>
        @lang('word.expired_blood_units')
        <span class="d-inline-block rounded-circle bg-warning"
            style="width:12px;height:12px;margin-left:15px;margin-right:6px;"></span>
        @lang('word.expiring_within_7')
        <span class="d-inline-block rounded-circle bg-success"
            style="width:12px;height:12px;margin-left:15px;margin-right:6px;"></span>
        @lang('word.safe_units')
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>@lang('word.serial')</th>
                    <th>@lang('word.name')</th>
                    <th>@lang('word.ex_date')</th>
                    <th>@lang('word.blood_type')</th>
                    <th>@lang('word.added_by')</th>
                    <th>@lang('word.qty')</th>
                    <th>@lang('word.action')</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inventory as $inv)
                    @php
                        $expDate = \Carbon\Carbon::parse($inv->ex_date);
                        $daysLeft = (int) now()->diffInDays($expDate, false);

                        $colorClass = match (true) {
                            $expDate->isPast() || $expDate->isToday() => 'bg-danger',
                            $daysLeft <= 7 => 'bg-warning',
                            default => 'bg-success',
                        };

                        // Get serial from inventory movements notes
                        $movement = $inv->movements?->where('movement_type', 'incoming')->first();

                        $serial = '—';
                        if ($movement && $movement->notes) {
                            preg_match('/SN-\d{5}-\d{8}/', $movement->notes, $matches);
                            $serial = $matches[0] ?? '—';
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
                        <td>{{ $inv->donation->user->name ?? 'N/A' }}</td>
                        <td>
                            <span class="d-inline-block rounded-circle {{ $colorClass }}"
                                style="width:10px;height:10px;margin-right:6px;"></span>
                            {{ $expDate->translatedFormat('M d, Y') }}
                            @if ($daysLeft > 0 && $daysLeft <= 7)
                                <small class="text-warning ms-1">({{ $daysLeft }}d)</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge text-bg-danger" style="border-radius:20px;">
                                🩸 {{ $inv->blood_type }}
                            </span>
                        </td>
                        <td>{{ $inv->admins->name ?? 'N/A' }}</td>
                        <td>{{ $inv->qty_units }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                data-bs-target="#confirmDeleteModal{{ $inv->id }}">
                                <i class="bi bi-trash"></i> @lang('word.delete')
                            </button>

                            <div class="modal fade" id="confirmDeleteModal{{ $inv->id }}" tabindex="-1"
                                aria-hidden="true" wire:ignore.self>
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">@lang('word.delete')</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            @lang('word.confirm_delete_inv')
                                            <div class="mt-2" style="font-family:monospace;font-size:0.85rem;">
                                                {{ $serial }} — {{ $inv->blood_type }}
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">@lang('word.cancel')</button>
                                            <button type="button" class="btn btn-danger"
                                                wire:click="deleteinv({{ $inv->id }})" data-bs-dismiss="modal">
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
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:6px;"></i>
                            @lang('word.no_records_found')
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

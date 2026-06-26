<div>
    {{-- Search --}}
    <div class="mb-3">
        <label class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control" placeholder="@lang('word.search_recipiners')"
            wire:model.live="query">
    </div>

    {{-- Date filters --}}
    <div class="row mb-3">
        <div class="col-md-3 col-6">
            <label class="form-label">@lang('word.from')</label>
            <input type="date" class="form-control" wire:model.change="fromdate">
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label">@lang('word.to')</label>
            <input type="date" class="form-control" wire:model.change="todate">
        </div>
        <div class="col-auto d-flex align-items-end">
            <button class="btn btn-outline-secondary" wire:click="resetdate">
                <i class="bi bi-x-circle me-1"></i>@lang('word.reset_date')
            </button>
        </div>
    </div>

    {{-- Status filter buttons --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        @php
            $statuses = [
                'all'       => ['label' => __('word.all'),       'class' => 'btn-secondary'],
                'requested' => ['label' => __('word.requested'), 'class' => 'btn-warning'],
                'accepted'  => ['label' => __('word.accepted'),  'class' => 'btn-success'],
                'denied'  => ['label' => __('word.denied'),  'class' => 'btn-danger'],
                'fulfilled' => ['label' => __('word.fulfilled'), 'class' => 'btn-primary'],
                
            ];
        @endphp

        @foreach ($statuses as $key => $st)
            <button
                wire:click="setStatus('{{ $key }}')"
                class="btn btn-sm {{ $selectedStatus === $key ? $st['class'] : 'btn-outline-secondary' }}"
                style="border-radius:20px;">
                {{ $st['label'] }}
                @if ($key !== 'all')
                    <span class="badge {{ $selectedStatus === $key ? 'bg-white text-dark' : 'bg-secondary' }} ms-1">
                        {{ $allmove->where('status', $key)->count() }}
                    </span>
                @else
                    <span class="badge {{ $selectedStatus === 'all' ? 'bg-white text-dark' : 'bg-secondary' }} ms-1">
                        {{ $allmove->count() }}
                    </span>
                @endif
            </button>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>@lang('word.name')</th>
                    <th>@lang('word.date')</th>
                    <th>@lang('word.hospital')</th>
                    <th>@lang('word.blood_type')</th>
                    <th>@lang('word.status')</th>
                    <th>@lang('word.qty')</th>
                    <th>@lang('word.accepted_by')</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($allmove as $move)
                    <tr>
                        <th>{{ $loop->iteration }}</th>
                        <td>{{ $move->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($move->request_date)->translatedFormat('M, d Y') }}</td>
                        <td>{{ $move->hospitals->name ?? 'N/A' }}</td>
                        <td>{{ $move->blood_type }}</td>
                        <td>
                            @php
                                $badgeClass = match($move->status) {
                                    'accepted'  => 'text-bg-success',
                                    'denied'  => 'text-bg-danger',
                                    'requested' => 'text-bg-warning',
                                    'fulfilled' => 'text-bg-primary',
                                    default     => 'text-bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">
                                @lang('word.' . $move->status)
                            </span>
                        </td>
                        <td>{{ $move->qty_units_needed }}</td>
                        <td>{{ $move->admin->name ?? 'N/A' }}</td>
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
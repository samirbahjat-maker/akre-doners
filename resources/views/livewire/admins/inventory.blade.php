<div>


    <div class="mb-3">
        <label for="searchInput" class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control" id="searchInput" placeholder="@lang('word.users_record') " wire:model.live="query">
    </div>
    <div class="mt-2">
        <span class="d-inline-block rounded-circle bg-danger" style="width:12px; height:12px; margin-right:6px;"></span>
        @lang('word.expired_blood_units')

        <span class="d-inline-block rounded-circle bg-warning"
            style="width:12px; height:12px; margin-left:15px; margin-right:6px;"></span>
        @lang('word.expiring_within_7')

        <span class="d-inline-block rounded-circle bg-success"
            style="width:12px; height:12px; margin-left:15px; margin-right:6px;"></span>
        @lang('word.safe_units')
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">@lang('word.name')</th>
                <th scope="col">@lang('word.ex_date')</th>
                <th scope="col">@lang('word.blood_type')</th>
                <th scope="col">@lang('word.added_by')</th>
                <th scope="col">@lang('word.qty')</th>
                <th scope="col">@lang('word.action')</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($inventory as $inv)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $inv->donation->user->name }}</td>
                    @php
                        $expDate = \Carbon\Carbon::parse($inv->ex_date);
                        $daysLeft = $expDate->diffInDays(now(), true);
                        $colorClass = '';

                        if ($expDate->isPast() || $expDate->isToday()) {
                            $colorClass = 'bg-danger';
                        } elseif ($daysLeft <= 7) {
                            $colorClass = 'bg-warning';
                        } else {
                            $colorClass = 'bg-success';
                        }
                        
                    @endphp

                    <td>
                        <span class="d-inline-block rounded-circle {{ $colorClass }}"
                            style="width:12px; height:12px;"></span>
                        {{ $expDate->translatedFormat('M d, Y') }}
                    </td>



                    <td>{{ $inv->blood_type }}</td>
                    <td>{{ $inv->admins->name }}</td>
                    <td>{{ $inv->qty_units }}</td>
                    <td>




                        <!-- Delete button -->
                        <!-- Delete button triggers modal -->
                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#confirmDeleteModal{{ $inv->id }}">
                            <i class="bi bi-trash"></i> @lang('word.delete')
                        </button>

                        <!-- Confirmation delete Modal -->
                        <div class="modal fade" id="confirmDeleteModal{{ $inv->id }}" tabindex="-1"
                            aria-labelledby="confirmDeleteLabel{{ $inv->id }}" aria-hidden="true" wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmDeleteLabel{{ $inv->id }}">@lang('word.delete')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        @lang('word.confirm_delete_inv')
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">@lang('word.cancel')</button>

                                        <!-- Call Livewire delete method -->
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
            @endforeach


        </tbody>

    </table>
</div>

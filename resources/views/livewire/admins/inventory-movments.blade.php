<div>


    <div class="mb-3">
        <label for="searchInput" class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control" id="searchInput" placeholder="@lang('word.search_record')" wire:model.live="query">
    </div>
    {{-- <div class="mb-3">
        <input type="checkbox" class="btn-check" id="btn-check-4" autocomplete="off">
        <label class="btn" for="btn-check-4">Single toggle</label>

        <input type="checkbox" class="btn-check" id="btn-check-5" checked autocomplete="off">
        <label class="btn" for="btn-check-5">Checked</label>


    </div> --}}
    <div class="row ">

        <div class="mb-3 col-3">
            <label for="dateInput" class="form-label">@lang('word.from')</label>
            <input type="date" class="form-control" id="dateInput" placeholder="Search for donations "
                wire:model.change="fromdate" wire:key="fromdate-{{ $fromdate }}">
        </div>
        <div class="mb-3 col-3">
            <label for="todateInput" class="form-label">@lang('word.to')</label>
            <input type="date" class="form-control" id="todateInput" placeholder="Search for donations "
                wire:model.change="todate" wire:key="fromdate-{{ $todate }}">
        </div>
        <div class="mb-3 col-auto d-flex align-items-end">
            <button class="btn btn-outline-primary" wire:click="resetdate">@lang('word.reset_date')</button>
        </div>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">@lang('word.inv_id')</th>
                <th scope="col">@lang('word.performed_at')</th>
                <th scope="col">@lang('word.movement_type')</th>
                <th scope="col">@lang('word.performed_by')</th>
                <th scope="col">@lang('word.qty')</th>
                <th scope="col">@lang('word.related_entity_type')</th>
                <th scope="col">@lang('word.related_entity_id')</th>
                <th scope="col">@lang('word.notes')</th>

                <th scope="col">@lang('word.action')</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($moves as $move)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $move->inventory_id }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($move->performed_at)->translatedFormat('M d, Y') }}
                    </td>
                    <td> @lang('word.' . $move->movement_type) </td>
                    <td>{{ $move->admins->name }}</td>
                    <td>{{ $move->qty_units }}</td>
                    <td>{{ $move->related_entity_type }}</td>
                    <td>{{ $move->related_entity_id }}</td>
                    <td>{{ $move->notes }}</td>

                    <td>




                        <!-- Delete button -->
                        <!-- Delete button triggers modal -->
                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#confirmDeleteModal{{ $move->id }}">
                            <i class="bi bi-trash"></i> @lang('word.delete')
                        </button>

                        <!-- Confirmation delete Modal -->
                        <div class="modal fade" id="confirmDeleteModal{{ $move->id }}" tabindex="-1"
                            aria-labelledby="confirmDeleteLabel{{ $move->id }}" aria-hidden="true"
                            wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmDeleteLabel{{ $move->id }}">
                                            @lang('word.confirm_delete')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        @lang('word.confirm_delete_move')
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">@lang('word.cancel')</button>

                                        <!-- Call Livewire delete method -->
                                        <button type="button" class="btn btn-danger"
                                            wire:click="deletemove({{ $move->id }})" data-bs-dismiss="modal">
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

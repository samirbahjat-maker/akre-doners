<div>


    <div class="mb-3">
        <label for="searchInput" class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control" id="searchInput" placeholder="@lang('word.search_record')" wire:model.live="query">
    </div>
   
  
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">@lang('word.inv_id')</th>
                <th scope="col">@lang('word.performed_at')</th>
                <th scope="col">@lang('word.performed_by')</th>
                <th scope="col">@lang('word.qty')</th>
                <th scope="col">@lang('word.related_entity_type')</th>
                <th scope="col">@lang('word.related_entity_id')</th>
                <th scope="col">@lang('word.notes')</th>

                <th scope="col">@lang('word.action')</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($expaires as $ex)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $ex->inventory_id }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($ex->performed_at)->translatedFormat('M d, Y') }}
                    </td>
                    <td>{{ $ex->admins->name }}</td>
                    <td>{{ $ex->qty_units }}</td>
                    <td>{{ $ex->related_entity_type }}</td>
                    <td>{{ $ex->related_entity_id }}</td>
                    <td>{{ $ex->notes }}</td>

                    <td>




                        <!-- Delete button -->
                        <!-- Delete button triggers modal -->
                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#confirmDeleteModal{{ $ex->id }}">
                            <i class="bi bi-trash"></i> @lang('word.delete')
                        </button>

                        <!-- Confirmation delete Modal -->
                        <div class="modal fade" id="confirmDeleteModal{{ $ex->id }}" tabindex="-1"
                            aria-labelledby="confirmDeleteLabel{{ $ex->id }}" aria-hidden="true"
                            wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmDeleteLabel{{ $ex->id }}">
                                            @lang('word.confirm_delete')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        @lang('word.confirm_delete_ex')
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">@lang('word.cancel')</button>

                                        <!-- Call Livewire delete method -->
                                        <button type="button" class="btn btn-danger"
                                            wire:click="deleteex({{ $ex->id }})" data-bs-dismiss="modal">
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

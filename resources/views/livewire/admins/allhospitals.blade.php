<div>
    {{-- ───────────────────────── Table Card ───────────────────────── --}}
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">@lang('word.all_hospitals_2')</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>@lang('word.name')</th>
                        <th>@lang('word.location')</th>
                        <th>@lang('word.map')</th>
                        <th class="text-center">@lang('word.action')</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hospitals as $hospital)
                        <tr>
                            <td> @lang('word.'.$hospital->name) </td>
                            <td>{{ $hospital->location }}</td>
                            <td>
                                @if ($hospital->map_embed)
                                    <span class="badge bg-success">@lang('word.has_map')</span>
                                @else
                                    <span class="badge bg-secondary">@lang('word.no_map')</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button wire:click="edit({{ $hospital->id }})" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil-fill"></i> @lang('word.edit')
                                </button>

                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#confirmDelete{{ $hospital->id }}">
                                    <i class="bi bi-trash-fill"></i> @lang('word.delete')
                                </button>

                                <div class="modal fade" id="confirmDelete{{ $hospital->id }}" tabindex="-1"
                                    aria-hidden="true" wire:ignore.self>
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-danger">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                                    @lang('word.confirm_delete')
                                                </h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                @lang('word.are_you_sure_you_want_to_delete')
                                                <strong>{{ $hospital->name }}</strong>@lang('word.action_cannot_be_undone')
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">@lang('word.cancel')</button>
                                                <button wire:click="delete({{ $hospital->id }})" class="btn btn-danger"
                                                    data-bs-dismiss="modal">
                                                    <i class="bi bi-trash-fill me-1"></i> @lang('word.yes_delete')
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-hospital fs-3 d-block mb-2"></i>
                                @lang('word.no_hospitals_found')
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ───────────────────────── Edit Modal ───────────────────────── --}}
    <div class="modal fade" id="editHospitalModal" tabindex="-1" aria-labelledby="editHospitalModalLabel"
        aria-hidden="true" wire:ignore.self>

        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">

                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="editHospitalModalLabel">
                        <i class="bi bi-pencil-square me-1"></i> @lang('word.edit_hospital') {{ $editName }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">@lang('word.hospital_name')</label>
                        <input type="text" class="form-control @error('editName') is-invalid @enderror"
                            wire:model.defer="editName" placeholder="{{ __('word.enter_hospital_name') }}">
                        @error('editName')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Location</label>
                        <input type="text" class="form-control @error('editLocation') is-invalid @enderror"
                            wire:model.defer="editLocation" placeholder="{{ __('word.enter_location') }}">
                        @error('editLocation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">@lang('word.map_embed_code')</label>

                        @if ($editMapEmbed)
                            <div class="alert alert-info d-flex align-items-center justify-content-between py-2 mb-2">
                                <span><i class="bi bi-geo-alt-fill me-1"></i> @lang('word.map_embed_is_set')</span>
                                <button type="button" wire:click="removeMapEmbed"
                                    class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-x-lg me-1"></i> @lang('word.remove_map')
                                </button>
                            </div>
                            <div class="ratio ratio-16x9 border rounded overflow-hidden" wire:ignore>
                               <iframe src={{ $editMapEmbed }} width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> 
                            </div>
                        @else
                            <textarea class="form-control @error('editMapEmbed') is-invalid @enderror" wire:model.defer="editMapEmbed"
                                rows="4" placeholder="{{ __('word.paste_your_iframe_embed_code_here') }}"></textarea>
                            @error('editMapEmbed')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('word.cancel')</button>
                    <button wire:click="update" class="btn btn-primary">
                       Update 
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            const modalEl = document.getElementById('editHospitalModal');
            const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);

            Livewire.on('open-edit-modal', () => bsModal.show());
            Livewire.on('close-edit-modal', () => bsModal.hide());
        });
    </script>
</div>

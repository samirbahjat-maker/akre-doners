<div>
    <div class="accordion" id="accordionExample">
        @forelse ($allrequest as $al)
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading{{ $al->id }}">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse{{ $al->id }}" aria-expanded="true"
                        aria-controls="collapse{{ $al->id }}">
                        @lang('word.request') #{{ $loop->iteration }} | @lang('word.unit_needed')( {{ $al->qty_units_needed }} )
                        {{ $al->blood_type }}
                    </button>
                </h2>
                <div id="collapse{{ $al->id }}" class="accordion-collapse collapse"
                    aria-labelledby="heading{{ $al->id }}" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        @lang('word.name') : {{ $al->name }} <br>
                        @lang('word.date') : {{ \Carbon\Carbon::parse($al->request_date)->translatedFormat('M d, Y') }} <br>
                        @lang('word.blood_type') : {{ $al->blood_type }} <br>
                        @lang('word.status') : @lang('word.'.$al->status)   <br>
                        @lang('word.hospital') : @lang('word.'.($al->hospitals->name ?? "N/A")) <br>
                        @lang('word.request_for') :  @lang('word.'.$al->request_type)  <br>

                        <!-- Action buttons -->
                        <button class="btn btn-sm btn-outline-success" wire:click="accepted({{ $al->id }})">
                            <i class="bi bi-check2"></i> @lang('word.accepted')
                        </button>
                      
                        <button class="btn btn-sm btn-outline-info" wire:click="fulfilled({{ $al->id }})">
                            <i class="bi bi-check2-all"></i> @lang('word.fulfilled')
                        </button>
                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#confirmDeleteModal{{ $al->id }}">
                            <i class="bi bi-trash"></i> @lang('word.denied')
                        </button>

                        <!-- Confirmation Modal -->
                        <div class="modal fade" id="confirmDeleteModal{{ $al->id }}" tabindex="-1"
                            aria-labelledby="confirmDeleteLabel{{ $al->id }}" aria-hidden="true"
                            wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmDeleteLabel{{ $al->id }}">@lang('word.confirm_denied')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        @lang('word.are_you_sure_you_want_to_deny_this_request_record')
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">@lang('word.cancel')</button>
                                        <button type="button" class="btn btn-danger"
                                            wire:click="denied({{ $al->id }})" data-bs-dismiss="modal">
                                            @lang('word.yes_denied')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body text-center"> <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                    <h5 class="mt-2">@lang('word.no_requests_found')</h5>
                    <p class="text-muted mb-0">@lang('word.no_pending_requests')</p>
                </div>
            </div>
        @endforelse
    </div>

    
</div>

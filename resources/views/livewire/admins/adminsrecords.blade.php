<div>
    <div class="row  ">
        <div class="col-md-12">
            <div class="card mb-4 ">
                <div class="card-header">
                    <h5 class="card-title">@lang('word.all_admins_2') </h5>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>


                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <!--begin::Row-->
                    <div class="mb-3">
                        <input type="checkbox" value="superadmin"  wire:model.live="roles" class="btn-check" id="btn-check-4" autocomplete="off">
                        <label class="btn" for="btn-check-4">@lang('word.super_admin')</label>
                        <input type="checkbox" value="hospital_admin"  wire:model.live="roles" class="btn-check" id="btn-check-5" autocomplete="off">
                        <label class="btn" for="btn-check-5">@lang('word.hospital_admin_2')</label>
                        <input type="checkbox"  value="staff" wire:model.live="roles" class="btn-check" id="btn-check-6" autocomplete="off">
                        <label class="btn"  for="btn-check-6">@lang('word.staff_admin')</label>
                    </div>

                    <div class="mb-3">
                        <label for="searchInput" class="form-label">@lang('word.search')</label>
                        <input type="text" class="form-control" id="searchInput" placeholder="{{ __('word.search_for_admins') }}"
                            wire:model.live="query">
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            @if (!empty($admins))


                                @foreach ($admins as $admin)
                                    <div class="col-md-3 col-sm-4 mb-4">
                                        @php
                                            $adminimage = $admin->img_path
                                                ? 'storage/' . $admin->img_path
                                                : 'cars/default.jpg';
                                        @endphp
                                        <a class="text-decoration-none " href="#" data-bs-toggle="modal"
                                            data-bs-target="#adminModal{{ $admin->id }}">

                                            <div class="card h-100 shadow-sm">
                                                @if ($admin->img_path)
                                                    <img src="{{ asset($adminimage) }}"
                                                        class="img-fluid rounded-circle m-2 shadow"
                                                        style="width:100px; height:100px; object-fit:cover;">
                                                @else
                                                    <i class="bi bi-person-circle" style="font-size:100px;"></i>
                                                @endif

                                                <div class="card-body">
                                                    <h5 class="card-title fw-bold mb-2">{{ $admin->name }}</h5>

                                                    <br>
                                                    <p class="text-secondary mb-0">

                                                    </p>
                                                    <br>
                                                    <p class="text-secondary mb-0">
                                                        <i class="bi bi-telephone me-1"></i> {{ $admin->phone_num }}
                                                    </p><br>
                                                    <p class="text-secondary mb-0">
                                                        <i class="bi bi-droplet"></i> {{ $admin->role }}
                                                    </p>
                                                </div>

                                            </div>
                                        </a>

                                    </div>
                                @endforeach
                                @foreach ($admins as $admin)
                                    <div class="modal fade" id="adminModal{{ $admin->id }}" tabindex="-1"
                                        aria-hidden="true" wire:ignore.self>
                                        <!-- add modal-lg or modal-xl here -->
                                        <div class="modal-dialog modal-dialog-centered ">
                                            <div class="modal-content border-primary">
                                                <div class="modal-header text-body">
                                                    <h5 class="modal-title">@lang('word.admin_info')</h5>
                                                    <button type="button" class="btn-close btn-close-body"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center">

                                                    <div class="mb-2">
                                                        <span class="fw-bold">@lang('word.name'):</span> {{ $admin->name }}
                                                    </div>

                                                    <div class="mb-2">
                                                        <span class="fw-bold">
                                                            <i class="bi bi-telephone me-1"></i> @lang('word.phone') :
                                                        </span> {{ $admin->phone_num }}
                                                    </div>

                                                    <div class="mb-2">
                                                        <span class="fw-bold">
                                                            <i class="bi bi-droplet me-1"></i> @lang('word.admin_role')
                                                        </span> {{ $admin->role }}
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="fw-bold">
                                                            <i class="bi bi-droplet me-1"></i> @lang('word.joined')
                                                        </span>

                                                        {{ $admin->created_at->locale(app()->getLocale())->translatedFormat('j F Y') }}
                                                        ({{ $admin->created_at->diffForHumans() }})
                                                    </div>

                                                    <form wire:submit.prevent="cahngerole({{ $admin->id }})">
                                                        @csrf
                                                        <div class="form-row">

                                                            <div class="form-group col-md-12">
                                                                <label for="role">@lang('word.update_role')</label>
                                                                <select id="role" wire:model="editrole"
                                                                    class="form-select">
                                                                    <option value="superadmin">@lang('word.super_admin')</option>
                                                                    <option value="hospital_admin">@lang('word.hospital_admin')
                                                                    </option>
                                                                    <option value="staff">@lang('word.staff')</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary mt-2"
                                                            wire:loading.attr="disabled">
                                                            <span wire:loading.remove>@lang('word.change_role')</span>
                                                            <span wire:loading>
                                                                <span
                                                                    class="spinner-border spinner-border-sm me-2"></span>
                                                                Changing...
                                                            </span>
                                                        </button>




                                                    </form>
                                                    <!-- Delete button triggers modal -->
                                                    <button class="btn  btn-outline-danger mt-2" data-bs-toggle="modal"
                                                        data-bs-target="#confirmDeleteModal{{ $admin->id }}">
                                                        <i class="bi bi-trash"></i> @lang('word.delete')
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Confirmation Modal -->
                                    <div class="modal fade" id="confirmDeleteModal{{ $admin->id }}"
                                        tabindex="-1" aria-labelledby="confirmDeleteLabel{{ $admin->id }}"
                                        aria-hidden="true" wire:ignore.self>
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="confirmDeleteLabel{{ $admin->id }}">
                                                        @lang('word.confirm_delete')</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body text-danger">
                                                    @lang('word.are_you_sure_you_want_to_delete_this_admin_record')<br>
                                                    <strong>@lang('word.warning_2') </strong>@lang('word.this_action_can_not_be_undoed')
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">@lang('word.cancel')</button>

                                                    <!-- Call Livewire delete method -->
                                                    <button type="button" class="btn btn-danger"
                                                        wire:click="deleteadmin({{ $admin->id }})"
                                                        data-bs-dismiss="modal">
                                                        @lang('word.yes_delete')
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <p class="text-center text-muted mt-3">@lang('word.no_admins_found')</p>
                                </div>

                            @endif

                        </div>


                        @if ($admins->count() >= $perPage)
                            <div class="text-center mt-3">
                                <button wire:click="loadMore" class="btn btn-outline-primary">
                                    @lang('word.load_more')
                                </button>
                            </div>
                        @else
                            <div class="text-center mt-3 text-secondary">
                                @lang('word.all_admins_loaded')
                            </div>
                        @endif

                        <!-- /.card -->
                    </div>
                    <!--end::Row-->
                </div>

            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
    </div>
</div>

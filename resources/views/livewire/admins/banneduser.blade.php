<div>
    <div class="row  ">
        <div class="col-md-12">
            <div class="card mb-4 ">
                <div class="card-header">
                    <h5 class="card-title">@lang('word.badnned_users') </h5>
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
                        <label for="searchInput" class="form-label">@lang('word.search')</label>
                        <input type="text" class="form-control" id="searchInput" placeholder="{{ __('word.search_users') }}"
                            wire:model.live="query">
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            @if (!empty($users))


                                @foreach ($users as $user)
                                    <div class="col-md-3 col-sm-4 mb-4">
                                        @php
                                            $userimage = $user->user->img_path
                                                ? 'storage/' . $user->user->img_path
                                                : 'cars/default.jpg';
                                        @endphp
                                        <a class="text-decoration-none " href="#" data-bs-toggle="modal"
                                            data-bs-target="#userModal{{ $user->id }}">

                                            <div class="card h-100 shadow-sm">
                                                @if ($user->user->img_path)
                                                    <img src="{{ asset($userimage) }}"
                                                        class="img-fluid rounded-circle m-2 shadow"
                                                        style="width:100px; height:100px; object-fit:cover;">
                                                @else
                                                    <i class="bi bi-person-circle" style="font-size:100px;"></i>
                                                @endif

                                                <div class="card-body">
                                                    <h5 class="card-title fw-bold mb-2">{{ $user->user->name }}</h5>

                                                    <br>
                                                    <p class="text-secondary mb-0">

                                                    </p>
                                                    <br>
                                                    <p class="text-secondary mb-0">
                                                        <i class="bi bi-telephone me-1"></i> {{ $user->user->phone_num }}
                                                    </p><br>
                                                    <p class="text-secondary mb-0">
                                                        <i class="bi bi-droplet"></i> {{ $user->user->blood_type }}
                                                    </p>
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                @endforeach
                                @foreach ($users as $user)
                                    <div class="modal fade" id="userModal{{ $user->id }}" tabindex="-1"
                                        aria-hidden="true" wire:ignore.self>
                                        <!-- add modal-lg or modal-xl here -->
                                        <div class="modal-dialog modal-dialog-centered ">
                                            <div class="modal-content border-primary">
                                                <div class="modal-header text-body">
                                                    <h5 class="modal-title">@lang('word.banned_users')</h5>
                                                    <button type="button" class="btn-close btn-close-body"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center">

                                                    <div class="mb-2">
                                                        <span class="fw-bold">@lang('word.name') :</span> {{ $user->user->name }}
                                                    </div>

                                                    <div class="mb-2">
                                                        <span class="fw-bold">
                                                            <i class="bi bi-telephone me-1"></i> @lang('word.phone') :
                                                        </span> {{ $user->user->phone_num }}
                                                    </div>

                                                    <div class="mb-2">
                                                        <span class="fw-bold">
                                                            <i class="bi bi-droplet me-1"></i> @lang('word.blood_type_2')
                                                        </span> {{ $user->user->blood_type }}
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="fw-bold">
                                                            <i class="bi bi-droplet me-1"></i> @lang('word.banned_by')
                                                        </span> {{ $user->admin->name }}
                                                    </div>
                                                    <div class="mb-2">
                                                        <span class="fw-bold">
                                                            <i class="bi bi-droplet me-1"></i> @lang('word.reason') :
                                                        </span> {{ $user->reason }}
                                                    </div>
                                                    <button type="button" wire:click="active({{ $user->id }})" class="btn btn-danger mt-2"
                                                            wire:loading.attr="disabled">
                                                            <span wire:loading.remove>@lang('word.active')</span>
                                                            <span wire:loading>
                                                                <span
                                                                    class="spinner-border spinner-border-sm me-2"></span>
                                                                @lang('word.loading_2')
                                                            </span>
                                                        </button> <button type="button" wire:click="inactive({{ $user->id }})" class="btn btn-danger mt-2"
                                                            wire:loading.attr="disabled">
                                                            <span wire:loading.remove>@lang('word.inactive')</span>
                                                            <span wire:loading>
                                                                <span
                                                                    class="spinner-border spinner-border-sm me-2"></span>
                                                                @lang('word.loading_2')
                                                            </span>
                                                        </button>
                                                 

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <p class="text-center text-muted mt-3">@lang('word.no_users_found')</p>
                                </div>

                            @endif

                        </div>

                        @if ($users->count() >= $perPage)
                            <div class="text-center mt-3">
                                <button wire:click="loadMore" class="btn btn-outline-primary">
                                    @lang('word.load_more')
                                </button>
                            </div>
                        @else
                            <div class="text-center mt-3 text-secondary">
                                @lang('word.all_users_loaded')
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

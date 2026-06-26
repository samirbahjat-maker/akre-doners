<div>
  
    {{-- add new donation --}}
    <div class="row  ">
        <div class="col-md-12">
            <div class="card mb-4 ">
                <div class="card-header">
                    <h5 class="card-title">@lang('word.add_new_donation')</h5>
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
                    <div class="row">
                        <div class="col-md-10 mb-3">
                            <label for="searchInput" class="form-label">@lang('word.search')</label>
                            <input type="text" class="form-control" id="searchInput"
                                placeholder="@lang('word.search_users')" wire:model.live="query">
                        </div>
                        <div class=" mb-3 col-auto d-flex align-items-end">
                            @if ($stickerUrl)
                                <a href="{{ $stickerUrl }}" target="_blank" class="btn  btn-outline-danger">
                                    @lang('word.print_sticker')
                                </a>
                            @endif
                        </div>

                    </div>


                    <div class="col-md-12">
                        <div class="row">
                            @if (!empty($users))


                                @foreach ($users as $user)
                                    <div class="col-md-3 col-sm-4 mb-4">
                                        @php
                                            $userimage = $user->img_path
                                                ? 'storage/' . $user->img_path
                                                : 'cars/default.jpg';
                                        @endphp
                                        <a class="text-decoration-none " href="#" data-bs-toggle="modal"
                                            data-bs-target="#userModal{{ $user->id }}">

                                            <div class="card h-100 shadow-sm">
                                                @if ($user->img_path)
                                                    <img src="{{ asset($userimage) }}"
                                                        class="img-fluid rounded-circle m-2 shadow"
                                                        style="width:100px; height:100px; object-fit:cover;">
                                                @else
                                                    <i class="bi bi-person-circle" style="font-size:100px;"></i>
                                                @endif

                                                <div class="card-body">
                                                    <h5 class="card-title fw-bold mb-2">{{ $user->name }}</h5>

                                                    <br>
                                                    <p class="text-secondary mb-0">

                                                    </p>
                                                    <br>
                                                    <p class="text-secondary mb-0">
                                                        <i class="bi bi-telephone me-1"></i> {{ $user->phone_num }}
                                                    </p><br>
                                                    <p class="text-secondary mb-0">
                                                        <i class="bi bi-droplet"></i> {{ $user->blood_type }}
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
                                                    <h5 class="modal-title">@lang('word.add_donation')</h5>
                                                    <button type="button" class="btn-close btn-close-body"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center">

                                                    {{ $user->name }}
                                                    <p><i class="bi bi-telephone me-1"></i> {{ $user->phone_num }}</p>
                                                    <p><i class="bi bi-droplet"></i> {{ $user->blood_type }}</p>
                                                    <form wire:submit.prevent="adddonation({{ $user->id }})">
                                                        @csrf
                                                        <div class="form-row">
                                                            <div class="form-group ">
                                                                <label for="blood">@lang('word.blood_type')</label>
                                                                <select id="blood" wire:model="selectedbloodtype"
                                                                    class="form-control">
                                                                    <option selected>@lang('word.choose')</option>
                                                                    @foreach ($bloodTypes as $bt)
                                                                        <option value="{{ $bt }}">
                                                                            {{ $bt }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group ">
                                                                <label for="status">@lang('word.status')</label>
                                                                <select id="status" class="form-control"
                                                                    wire:model="status">
                                                                    <option selected>@lang('word.choose')</option>
                                                                    @foreach ($statuesoptions as $st)
                                                                        <option value="{{ $st }}">
                                                                             @lang('word.'.$st) </option>
                                                                    @endforeach

                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-2">
                                                                <label for="qty">@lang('word.qty')</label>
                                                                <input type="number" class="form-control"
                                                                    wire:model="qty" id="qty" min="0.00"
                                                                    step="0.25">
                                                            </div>
                                                            <div class="form-group col-md-12">
                                                                <label for="notes">@lang('word.notes')</label>
                                                                <textarea id="notes" class="form-control" wire:model="notes"></textarea>
                                                            </div>
                                                        </div>
                                                        @if (session()->has('message'))
                                                            <div class="alert alert-success alert-dismissible fade show fade-message"
                                                                role="alert" id="flashMessage">
                                                                {{ session('message') }}
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="alert"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                        @endif



                                                        <button type="submit" class="btn btn-primary"
                                                            wire:loading.attr="disabled">
                                                            <span wire:loading.remove>@lang('word.add_donation')</span>
                                                            <span wire:loading>
                                                                <span
                                                                    class="spinner-border spinner-border-sm me-2"></span>
                                                                @lang('word.adding')
                                                            </span>
                                                        </button>
                                                    </form>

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
    {{-- end add new donation --}}

</div>

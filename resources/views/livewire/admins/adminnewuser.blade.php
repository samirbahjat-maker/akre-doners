<div>
    {{-- new user  --}}
    <div class="row  ">
        <div class="col-md-12">
            <div class="card mb-4 card">
                <div class="card-header">
                    <h5 class="card-title">@lang('word.create_user')</h5>
                    <div class="card-tools">
                        <a type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <!--begin::Row-->
                    <form wire:submit.prevent="register">
                        <!--begin::Body-->
                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                @if ($image)
                                    <img src="{{ $image->temporaryUrl() }}" class="rounded-circle shadow mb-2"
                                        style="width: 80px; height: 80px;">
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3 ">
                                        <label for="image" class="form-label">Choose an image</label>
                                        <input type="file" id="image" wire:model="image" class="form-control"
                                            accept="image/*">
                                        @error('image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="FullName" class="form-label">@lang('word.full_name')</label>
                                        <input type="text" class="form-control" wire:model.live="name" id="FullName"
                                            aria-describedby="nameHelp" />
                                        <div id="namwHelp" class="form-text">
                                            @lang('word.name_instruction')
                                        </div>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">@lang('word.phone_number')</label>
                                        <input type="tel" wire:model="phone" class="form-control" id="phone_num" 
                                         aria-describedby="phoneHelp"/>
                                        <div id="phoneHelp" class="form-text">
                                            ex : 0750-000-0000
                                        </div>
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">@lang('word.email_address')</label>
                                        <input type="email" wire:model="email" class="form-control"
                                            id="exampleInputEmail1" aria-describedby="emailHelp" />
                                        <div id="emailHelp" class="form-text">
                                            @lang('word.email_privacy')
                                        </div>
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">@lang('word.city') </label>

                                        <select class="form-select" wire:model.live="city" name="">
                                            @if (!$citychosed)
                                                <option value="" selected>@lang('word.choose_location') ...</option>
                                            @endif

                                            @foreach ($Citis as $city)
                                                <option value="{{ $city }}">{{ $city }}</option>
                                            @endforeach

                                        </select>
                                        <div class="form-text">
                                            @lang('word.which_city')
                                        </div>
                                        @error('city')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">@lang('word.district') </label>

                                        <select class="form-select" wire:model.live="district"
                                            @if (!$citychosed) disabled @endif>
                                            @if (!$districtchosed)
                                                <option value="" selected>@lang('word.choose_location')...</option>
                                            @endif
                                            @foreach ($districts as $districtOption)
                                                <option value="{{ $districtOption }}">{{ $districtOption }}</option>
                                            @endforeach
                                        </select>
                                        @error('district')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">@lang('word.blood_type') </label>

                                        <select class="form-select" wire:model="blood_type" name="">
                                            <option value="" selected>@lang('word.choose_blood_type') ...</option>
                                            @foreach ($bloodTypes as $bt)
                                                <option value="{{ $bt }}">{{ $bt }}</option>
                                            @endforeach
                                            @error('blood_type')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </select>
                                        <div class="form-text">
                                            @lang('word.please_make_sure')
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label for="birthdayInput" class="form-label">@lang('word.birthday')</label>
                                        <input type="date" wire:model="birthday" class="form-control"
                                            id="birthdayInput" name="birthday" />
                                    </div>
                                    @error('birthday')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3 position-relative">
                                <label class="form-label">@lang('word.password')</label>
                                <div class="input-group">
                                    <input type="password" wire:model.live="password" class="form-control"
                                        id="passwordInput" />
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                <label class="form-label">@lang('word.confirm_password')</label>
                                <input type="password" wire:model.live="password_confirmation" class="form-control"
                                    id="passwordConfirmInput" />
                                @if ($password_confirmation && $password_confirmation === $password)
                                    <div class="text-success">@lang('word.passwords_match') ✅</div>
                                @endif
                                @if ($password_confirmation && $password_confirmation !== $password)
                                    <div class="text-danger">@lang('word.passwords_not_match') ❌</div>
                                @endif
                            </div>
                                </div>
                            </div>



                            

                            

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" wire:model="agree" id="agree">
                                <label class="form-check-label" for="agree">@lang('word.agree_terms')</label>

                            </div>
                            @if (session('success'))
                                <div class="alert alert-success fade-message">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger fade-message">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="mb-3 form-check">

                                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                    <span wire:loading.remove>@lang('word.register')</span>
                                    <span wire:loading>
                                        <span class="spinner-border spinner-border-sm me-2"></span> @lang('word.loading')
                                    </span>
                                </button>
                            </div>

                        </div>
                        <!--end::Body-->
                        <!--begin::Footer-->

                        <!--end::Footer-->
                    </form>
                    <!--end::Row-->
                </div>
                <!-- ./card-body -->

                <!-- /.card-footer -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
    </div>
    {{-- end new user --}}

</div>

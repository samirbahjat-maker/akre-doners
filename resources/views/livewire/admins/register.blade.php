<div>





    <div class="card card-primary card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">@lang('word.admin_registeration') </div>
        </div>



        <!--end::Header-->
        <!--begin::Form-->
        <form wire:submit.prevent="register">
            <!--begin::Body-->
            @csrf
            <div class="card-body">

                <div class="mb-3 text-center">
                    <div wire:loading wire:target="image" class="mb-2">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                style="width: 100%"></div>
                        </div>
                        <small class="text-muted">@lang('word.loading_image')</small>
                    </div>

                    @if ($image)
                        <!-- Loader while Livewire is processing the upload -->
                        <div wire:loading wire:target="image" class="spinner-border text-primary mb-2" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>

                        <!-- Image preview with JS onload -->
                        <img src="{{ $image->temporaryUrl() }}" class="rounded-circle shadow mb-2 d-none"
                            style="width: 80px; height: 80px;" alt="Preview"
                            onload="this.classList.remove('d-none'); this.previousElementSibling?.remove();">
                    @endif

                    <input type="file" id="image" wire:model="image" class="form-control" accept="image/*">

                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>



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
                <div class="mb-3">
                    <label for="phone" class="form-label">@lang('word.phone') Number</label>
                    <input type="tel" wire:model="phone" class="form-control" id="phone_num" />
                    @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror

                </div>

                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">@lang('word.email_address')</label>
                    <input type="email" wire:model="email" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" />
                    <div id="emailHelp" class="form-text">
                        @lang('word.we_ll_never_share_your_email_with_anyone_else')
                    </div>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">@lang('word.admin_for') </label>

                    <select class="form-select" wire:model.live="admintype" name="">
                        @if (!$adminchosed)
                            <option value="" selected>@lang('word.chosee_role')</option>
                        @endif

                        @foreach ($admin_for as $ad)
                            <option value="{{ $ad }}">{{ $ad }}</option>
                        @endforeach

                    </select>
                    <div class="form-text">
                        @lang('word.which_city')
                    </div>
                    @error('city')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="birthdayInput" class="form-label">@lang('word.birthday')</label>
                    <input type="date" wire:model="birthday" class="form-control" id="birthdayInput"
                        name="birthday" />
                </div>
                @error('birthday')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="mb-3 position-relative">
                    <label class="form-label">@lang('word.password')</label>
                    <div class="input-group">
                        <input type="password" wire:model.live="password" class="form-control" id="passwordInput" />
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm @lang('word.password')</label>
                    <input type="password" wire:model.live="password_confirmation" class="form-control"
                        id="passwordConfirmInput" />
                    @if ($password_confirmation && $password_confirmation === $password)
                        <div class="text-success">@lang('word.passwords_match') ✅</div>
                    @endif
                    @if ($password_confirmation && $password_confirmation !== $password)
                        <div class="text-danger">@lang('word.passwords_not_match') ❌</div>
                    @endif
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
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="image">
                        <span wire:loading.remove>Register</span>
                        <span wire:loading>
                            <span class="spinner-border spinner-border-sm me-2"></span> Loading...
                        </span>
                    </button>

                </div>

            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="card-footer">
                <a href="{{ route('adminlogin') }}" type="" class=" btn-primary">@lang('word.already_have_an_acount')</a>

            </div>

            <!--end::Footer-->
        </form>
        <!--end::Form-->
    </div>
</div>

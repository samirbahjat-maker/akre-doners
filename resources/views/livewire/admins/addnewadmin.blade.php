<div>
    <div class="card card-primary card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Admin Registeration </div>
        </div>



        <!--end::Header-->
        <!--begin::Form-->
        <form wire:submit.prevent="register">
            <!--begin::Body-->
            @csrf
            <div class="card-body">
                <div class="d-flex justify-content-center align-items-center">
                    <div wire:loading wire:target="image" class="mb-2">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                style="width: 100%">
                            </div>
                        </div>
                        <small class="text-muted">Loading image...</small>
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
                            <label for="FullName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" wire:model.live="name" id="FullName"
                                aria-describedby="nameHelp" />
                            <div id="namwHelp" class="form-text">
                                Please Write Your Name as National ID OR Passport
                            </div>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" wire:model="phone" class="form-control" id="phone_num"
                                aria-describedby="phoneHelp" />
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
                            <label for="exampleInputEmail1" class="form-label">Email address</label>
                            <input type="email" wire:model="email" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" />
                            <div id="emailHelp" class="form-text">
                                We'll never share your email with anyone else.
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
                            <label class="form-label">Admin for </label>

                            <select class="form-select" wire:model.live="admintype" name="">
                                @if (!$adminchosed)
                                    <option value="" selected>Chosee Role ...</option>
                                @endif

                                @foreach ($admin_for as $ad)
                                    <option value="{{ $ad }}">{{ $ad }}</option>
                                @endforeach

                            </select>
                            <div class="form-text">
                                Which City Are You In
                            </div>
                            @error('city')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="birthdayInput" class="form-label">Birthday</label>
                            <input type="date" wire:model="birthday" class="form-control" id="birthdayInput"
                                name="birthday" />
                        </div>
                        @error('birthday')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3 position-relative">
                            <label class="form-label">Password</label>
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
                            <label class="form-label">Confirm Password</label>
                            <input type="password" wire:model.live="password_confirmation" class="form-control"
                                id="passwordConfirmInput" />
                            @if ($password_confirmation && $password_confirmation === $password)
                                <div class="text-success">Passwords match ✅</div>
                            @endif
                            @if ($password_confirmation && $password_confirmation !== $password)
                                <div class="text-danger">Passwords do not match ❌</div>
                            @endif
                        </div>
                    </div>
                </div>


                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" wire:model="agree" id="agree">
                    <label class="form-check-label" for="agree">I agree to the terms</label>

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

        </form>
        <!--end::Form-->
    </div>
</div>

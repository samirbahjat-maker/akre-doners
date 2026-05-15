<div>





    <div class="card card-primary card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Registeration </div>
        </div>



        <!--end::Header-->
        <!--begin::Form-->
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
                                staff will call this number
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
                            <label class="form-label">City </label>

                            <select class="form-select" wire:model.live="city" name="">
                                @if (!$citychosed)
                                    <option value="" selected>Chosee Location ...</option>
                                @endif

                                @foreach ($Citis as $city)
                                    <option value="{{ $city }}">{{ $city }}</option>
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
                            <label class="form-label">Disrict </label>

                            <select class="form-select" wire:model.live="district"
                                @if (!$citychosed) disabled @endif>
                                @if (!$districtchosed)
                                    <option value="" selected>Chosee Location ...</option>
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
                            <label class="form-label">Blood Type </label>

                            <select class="form-select" wire:model="blood_type" name="">
                                <option value="" selected>Chosee Blood type ...</option>
                                @foreach ($bloodTypes as $bt)
                                    <option value="{{ $bt }}">{{ $bt }}</option>
                                @endforeach
                                @error('blood_type')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </select>
                            <div class="form-text">
                                Please Make It Sure
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label for="birthdayInput" class="form-label">Birthday</label>
                            <input type="date" wire:model="birthday" class="form-control" id="birthdayInput"
                                name="birthday" />
                            @error('birthday')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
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

                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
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
                <a href="{{ route('userlogin') }}" type="" class=" btn-primary">Already Have An Acount!</a>

            </div>

            <!--end::Footer-->
        </form>
        <!--end::Form-->
    </div>
</div>

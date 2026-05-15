<div>

    <div class="card card-primary card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Login Into Your Account</div>
        </div>
        <!--end::Header-->
        <!--begin::Form-->
        <form wire:submit.prevent="login">
            @if (session()->has('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <!--begin::Body-->
            <div class="card-body">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input wire:model="email" type="email" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" />
                    <div id="emailHelp" class="form-text">
                        We'll never share your email with anyone else.
                    </div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" wire:model="password" class="form-control" id="exampleInputPassword1" />
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" wire:model="remember" class="form-check-input" id="exampleCheck1" />
                    <label class="form-check-label" for="exampleCheck1">Remember Me</label>
                </div>
                <div class="mb-3 form-check">

                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Login</span>
                        <span wire:loading>
                            <span class="spinner-border spinner-border-sm me-2"></span> Loading...
                        </span>
                    </button>

                </div>
            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <div class="card-footer">
                <a href="{{ route('userlregister') }}" type="" class=" d-block mb-2 btn-primary">Sign Up</a>
                <a type="submit" class=" btn-primary">Forget Password</a>
            </div>

            <!--end::Footer-->
        </form>
        <!--end::Form-->
    </div>
</div>

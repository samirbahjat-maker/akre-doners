<div>
    <ul class="navbar-nav ms-auto ">


        <!--end::Navbar sell-->
        <!--begin::User Menu Dropdown-->
        @auth('admin')
            @php
                $admin = auth('admin')->user();
                $adminimage = $admin->img_path ? 'storage/' . $admin->img_path : 'cars/default.jpg';
            @endphp
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                    <img src="{{ asset($adminimage) }}" class="user-image rounded-circle shadow" alt="{{ __('word.user_image') }}" />
                    <span class="d-none d-md-inline">{{ $admin->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <!--begin::User Image-->
                    <li
                        class="user-header @if (auth('admin')->user()->role === 'staff') text-bg-warning 
    @elseif(auth('admin')->user()->role === 'hospital_admin') text-bg-primary 
    @elseif(auth('admin')->user()->role === 'superadmin') text-bg-danger @endif">
                        <img src="{{ asset($adminimage) }}" class="rounded-circle shadow" alt="{{ __('word.admin_image_2') }}" />
                        <p>
                            {{ $admin->name }} - @lang('word.' . $admin->role)
                            <small>@lang('word.member_since')
                                {{ $admin->created_at->locale(app()->getLocale())->translatedFormat('j F Y') }}
                            </small>
                        </p>
                    </li>
                    <!--end::User Image-->

                    <!--begin::Menu Footer-->
                    <li class="user-footer">
                        <a href="{{ route('adminprofile') }}" class="btn dropdown-item "><i
                                class="bi bi-person-fill"></i>@lang('word.profile')</a>

                        <form method="POST" action="{{ route('adminlogout') }}">
                            @csrf
                            <button type="submit" class="btn dropdown-item">
                                <i class="bi bi-box-arrow-right"></i> @lang('word.sign_out')
                            </button>
                        </form>
                    </li>
                    <!--end::Menu Footer-->
                </ul>

            </li>
        @endauth
        <!--end::User Menu Dropdown-->
    </ul>
</div>

<div>
    <ul class="navbar-nav ms-auto ">


        <!--end::Navbar sell-->
        <!--begin::User Menu Dropdown-->
        @auth
            @php
                $userimage = $user->img_path ? 'storage/' . $user->img_path : 'cars/default.jpg';
            @endphp
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                    <img src="{{ asset($userimage) }}" class="user-image rounded-circle shadow" alt="User Image" />
                    <span class="d-none d-md-inline">{{ $user->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <!--begin::User Image-->
                    <li class="user-header text-bg-primary">
                        <img src="{{ asset($userimage) }}" class="rounded-circle shadow" alt="User Image" />
                        <p>
                            {{ $user->name }} - {{ $user->role }}
                            <small>Member since {{ $user->created_at->format('j.M.Y') }}</small>
                        </p>
                    </li>
                    <!--end::User Image-->

                    <!--begin::Menu Footer-->
                    <li class="user-footer">
                        <a href="{{ route('userprofile') }}" class="btn dropdown-item "><i
                                class="bi bi-person-fill"></i>Profile</a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn dropdown-item">
                                <i class="bi bi-box-arrow-right"></i> Sign Out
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

<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ar', 'ckb','ku']) ? 'rtl' : 'ltr' }}">
<!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ \App\Models\settings_table::get('site_name', 'Blood Bank') }}</title>

    
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#b91c1c">

    {{-- Apple / iOS --}}
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/ios/180.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/icons/ios/152.png">
    <link rel="apple-touch-icon" sizes="167x167" href="/icons/ios/167.png">

    {{-- Favicon fallback --}}
    <link rel="icon" type="image/png" sizes="96x96" href="/icons/android/launchericon-96x96.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/icons/android/launchericon-192x192.png">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="Akrea Blood Bank" />
    <meta name="author" content="ColorlibHQ" />
    <meta name="description"
        content="Akre Blood Dobation Emengercy System." />
     <!--end::Primary Meta Tags-->

    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
        integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    @if (app()->getLocale() === 'en')
        <link rel="stylesheet" href="../../dist/css/adminlte.css" />
    @else
        <link rel="stylesheet" href="../../dist/css/adminlte.rtl.css" />
    @endif
    <!--end::Required Plugin(AdminLTE)-->
    <!-- apexcharts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
        integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />
    <!-- jsvectormap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
        integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous" />
</head>
<!--end::Head-->
<!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
        <!--begin::Header-->
        <nav class="app-header navbar navbar-expand bg-body">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Start Navbar Links-->
                <ul class="navbar-nav  ">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block"><a href="{{ route('adminhome') }}"
                            class="nav-link">@lang('word.home')</a></li>
                    <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">@lang('word.contact')</a></li>
                </ul>
                <!--end::Start Navbar Links-->
                <!--begin::End Navbar Links-->
                <ul class="navbar-nav ms-auto ">
                    <li class="nav-item dropdown">
                        <button
                            class="btn btn-link nav-link py-2 px-0 px-lg-2 dropdown-toggle d-flex align-items-center"
                            id="bd-theme" type="button" aria-expanded="false" data-bs-toggle="dropdown"
                            data-bs-display="static">
                            <span class="theme-icon-active">
                                <i class="my-1"></i>
                            </span>
                            <span class=" ms-2" id="bd-theme-text">@lang('word.mode')</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme-text"
                            style="--bs-dropdown-min-width: 8rem;">
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center active"
                                    data-bs-theme-value="light" aria-pressed="false">
                                    <i class="bi bi-sun-fill me-2"></i>
                                    @lang('word.light')
                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center"
                                    data-bs-theme-value="dark" aria-pressed="false">
                                    <i class="bi bi-moon-fill me-2"></i>
                                    @lang('word.dark')

                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center"
                                    data-bs-theme-value="auto" aria-pressed="true">
                                    <i class="bi bi-circle-fill-half-stroke me-2"></i>
                                    @lang('word.auto')
                                    <i class="bi bi-check-lg ms-auto d-none"></i>
                                </button>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <button
                            class="btn btn-link nav-link py-2 px-0 px-lg-2 dropdown-toggle d-flex align-items-center"
                            id="lang-dropdown" type="button" aria-expanded="false" data-bs-toggle="dropdown"
                            data-bs-display="static">
                            <span class="lang-icon-active">
                                <i class="bi bi-translate my-1"></i>
                            </span>
                            <span class="ms-2" id="lang-text">@lang('word.language')</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="lang-text"
                            style="--bs-dropdown-min-width: 8rem;">
                            <li>
                                <a href="/set/lang/ckb" class="nav-link">
                                    <img src="{{ asset('dist/Flag_of_Kurdistan.png') }}" alt="{{ __('word.kurdistan_flag') }}"
                                        style="width:20px; height:auto; margin-right:5px;">
                                    @lang('word.kurdish')
                                </a>
                            </li>
                            <li>
                                <a href="/set/lang/ku" class="nav-link">
                                    <img src="{{ asset('dist/Flag_of_Kurdistan.png') }}" alt="{{ __('word.kurdistan_flag') }}"
                                        style="width:20px; height:auto; margin-right:5px;">
                                    @lang('word.kurdish_su')
                                </a>
                            </li>
                            <li>

                                <a href="/set/lang/ar" class="nav-link">
                                    <img src="{{ asset('dist/Flag_of_Saudi_Arabia.png') }}" alt="{{ __('word.sa_flag') }}"
                                        style="width:20px; height:auto; margin-right:5px;">
                                    @lang('word.arabic')</a>
                            </li>
                            <li>

                                <a href="/set/lang/en" class="nav-link">
                                    <img src="{{ asset('dist/Flag_of_the_United_States.svg') }}" alt="{{ __('word.usa_flag') }}"
                                        style="width:25px; height:auto; margin-right:5px;">
                                    @lang('word.english')</a>
                            </li>


                        </ul>
                    </li>



                    <!--begin::Messages Dropdown Menu-->
                    {{-- <li class="nav-item dropdown">
                        <a class="nav-link" data-bs-toggle="dropdown" href="#">
                            <i class="bi bi-chat-text"></i>
                            <span class="navbar-badge badge text-bg-danger">3</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <a href="#" class="dropdown-item">
                                <!--begin::Message-->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="../../dist/assets/img/user1-128x128.jpg" alt="{{ __('word.user_avatar') }}"
                                            class="img-size-50 rounded-circle me-3" />
                                    </div>
                                    <div class="flex-grow-1">
                                        <h3 class="dropdown-item-title">
                                            @lang('word.brad_diesel')
                                            <span class="float-end fs-7 text-danger"><i
                                                    class="bi bi-star-fill"></i></span>
                                        </h3>
                                        <p class="fs-7">@lang('word.call_me_whenever_you_can')</p>
                                        <p class="fs-7 text-secondary">
                                            <i class="bi bi-clock-fill me-1"></i> @lang('word.text_4_hours_ago')
                                        </p>
                                    </div>
                                </div>
                                <!--end::Message-->
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <!--begin::Message-->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="../../dist/assets/img/user8-128x128.jpg" alt="{{ __('word.user_avatar') }}"
                                            class="img-size-50 rounded-circle me-3" />
                                    </div>
                                    <div class="flex-grow-1">
                                        <h3 class="dropdown-item-title">
                                            @lang('word.john_pierce')
                                            <span class="float-end fs-7 text-secondary">
                                                <i class="bi bi-star-fill"></i>
                                            </span>
                                        </h3>
                                        <p class="fs-7">@lang('word.i_got_your_message_bro')</p>
                                        <p class="fs-7 text-secondary">
                                            <i class="bi bi-clock-fill me-1"></i> @lang('word.text_4_hours_ago')
                                        </p>
                                    </div>
                                </div>
                                <!--end::Message-->
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">
                                <!--begin::Message-->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="../../dist/assets/img/user3-128x128.jpg" alt="{{ __('word.user_avatar') }}"
                                            class="img-size-50 rounded-circle me-3" />
                                    </div>
                                    <div class="flex-grow-1">
                                        <h3 class="dropdown-item-title">
                                            @lang('word.nora_silvester')
                                            <span class="float-end fs-7 text-warning">
                                                <i class="bi bi-star-fill"></i>
                                            </span>
                                        </h3>
                                        <p class="fs-7">@lang('word.the_subject_goes_here')</p>
                                        <p class="fs-7 text-secondary">
                                            <i class="bi bi-clock-fill me-1"></i> @lang('word.text_4_hours_ago')
                                        </p>
                                    </div>
                                </div>
                                <!--end::Message-->
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item dropdown-footer">@lang('word.see_all_messages')</a>
                        </div>
                    </li> --}}
                    <!--end::Messages Dropdown Menu-->
                    <!--begin::Notifications Dropdown Menu-->
                    @if (auth()->guard('admin')->user()->role !== 'hospital_admin')
                        <livewire:admins.admin-notifications></livewire:admins.admin-notifications>
                    @endif
                    <!--end::Notifications Dropdown Menu-->
                    <!--begin::Fullscreen Toggle-->
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
                    </li>

                    <!--end::Fullscreen Toggle-->

                    <livewire:admins.adminprofilenav>


                </ul>
                <!--end::End Navbar Links-->
            </div>
            <!--end::Container-->
        </nav>
        <!--end::Header-->
        <!--begin::Sidebar-->

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="body">
            <!--begin::Sidebar Brand-->
            <div class="sidebar-brand">
                <!--begin::Brand Link-->
                <a href="{{ route('adminhome') }}" class="brand-link">
                    <!--begin::Brand Image-->
                    <img src="{{ asset('dist/assets/img/logo.jpg') }}" alt="{{ __('word.bloody_logo') }}"
                        class="brand-image opacity-75 rounded-circle shadow" />
                        
                    <!--end::Brand Image-->
                    <!--begin::Brand Text-->
                    <span class="brand-text fw-light">Bloody</span>
                    <!--end::Brand Text-->
                </a>
                <!--end::Brand Link-->
            </div>
            <!--end::Sidebar Brand-->
            <!--begin::Sidebar Wrapper-->
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <!--begin::Sidebar Menu-->
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="{{ route('adminhome') }}" class="nav-link">
                                <i class="nav-icon bi bi-palette"></i>
                                <p>@lang('word.dashboard') </p>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a href="#" class="nav-link ">
                                <i class="nav-icon bi bi-person"></i>
                                <p>@lang('word.donation')

                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('adminadddonatin') }}" class="nav-link ">
                                        <i class="nav-icon bi bi-person-add"></i>
                                        <p>@lang('word.add_donation') </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('adminalldonations') }}" class="nav-link ">
                                        <i class="nav-icon bi bi-person-vcard"></i>
                                        <p>@lang('word.all_donation')</p>
                                    </a>
                                </li>


                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-people"></i>
                                <p>@lang('word.recipients')

                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('adminhandoverblood') }}" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>@lang('word.blood_handover')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('adminaddrecipients') }}" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>@lang('word.add_recipient')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('adminallrecipients') }}" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>@lang('word.all_recipients')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('adminrecipientsmovments') }}" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>@lang('word.recipients_movements') </p>
                                    </a>
                                </li>

                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-box-seam-fill"></i>
                                <p>@lang('word.inventory')

                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('admininventory') }}" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>
                                            @lang('word.inventory_records')
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admininventorymov') }}" class="nav-link">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>@lang('word.inventory_movements')</p>
                                    </a>
                                </li>


                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-person-arms-up"></i>
                                <p>
                                    @lang('word.users_record')
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('adminadduser') }}" class="nav-link">
                                        <i class="nav-icon bi bi-person-add"></i>

                                        <p>@lang('word.add_new_user')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('adminusersrecord') }}" class="nav-link">
                                        <i class="nav-icon bi bi-person-check"></i>

                                        <p> @lang('word.active_users')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admininactive') }}" class="nav-link">
                                        <i class="nav-icon bi bi-person-exclamation"></i>
                                        <p> @lang('word.inactive_users')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('adminbanned') }}" class="nav-link">
                                        <i class="nav-icon bi bi-person-fill-slash"></i>
                                        <p> @lang('word.banned_users')</p>
                                    </a>
                                </li>


                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-person-gear"></i>
                                <p>
                                    @lang('word.admins_records')
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('adminaddnewadmin') }}" class="nav-link">
                                        <i class="nav-icon bi bi-person-fill-add"></i>

                                        <p>@lang('word.add_new_admin')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('adminadminsrecords') }}" class="nav-link">
                                        <i class="nav-icon bi bi-person-check"></i>

                                        <p>@lang('word.all_admins')</p>
                                    </a>
                                </li>



                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-postcard-heart-fill"></i>
                                <p>
                                    @lang('word.posts')
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('adminposts') }}" class="nav-link">
                                        <i class="nav-icon bi bi-file-earmark-fill"></i>
                                        <p>@lang('word.add_a_post')</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('adminallpost') }}" class="nav-link">
                                        <i class="nav-icon bi bi-file-earmark-fill"></i>
                                        <p>@lang('word.all_posts')</p>
                                    </a>
                                </li>



                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon bi bi-hospital"></i>
                                <p>
                                    @lang('word.hospitals')
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('adminhospitals') }}" class="nav-link">
                                        <i class="nav-icon bi bi-plus-circle"></i>
                                        <p>@lang('word.add_a_hospital')</p>
                                    </a>
                                </li>
                                  <li class="nav-item">
                                    <a href="{{ route('adminallhospitals') }}" class="nav-link">
                                        <i class="nav-icon bi bi-h-circle"></i>
                                        <p>@lang('word.all_hospitals')</p>
                                    </a>
                                </li>
                                



                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('adminreports') }}" class="nav-link">
                                <i class="nav-icon bi bi-file-earmark-fill"></i>
                                <p>@lang('word.reports')</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                           <a href="{{ route('admincontactmasseges') }}" class="nav-link">
    <i class="nav-icon bi bi-envelope-fill"></i>
    <p>
        @lang('word.contact_messages')
        @php $unread = \App\Models\contact_messages_table::where('status','unread')->count(); @endphp
        @if ($unread > 0)
            <span class="badge bg-danger ms-1">{{ $unread }}</span>
        @endif
    </p>
</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('adminsettings') }}" class="nav-link">
                                <i class="nav-icon bi bi-gear"></i>
                                <p>@lang('word.settings')</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="" onclick="window.open('{{ route('adminsystemguide') }}', '_blank')" class="nav-link">
                                <i class="nav-icon bi bi-journal-text"></i>
                                <p>@lang('word.system_guide')</p>
                            </a>
                        </li>
                    </ul>
                    <!--end::Sidebar Menu-->
                </nav>
            </div>
            <!--end::Sidebar Wrapper-->
        </aside>


        <!--end::Sidebar-->
        <!--begin::App Main-->


        <!--begin::App Content-->
        @yield('content')
        <!--end::App Content-->

        <!--end::App Main-->
        <!--begin::Footer-->
        <footer class="app-footer">
            <!--begin::To the end-->
            <div class="float-end d-none d-sm-inline">@lang('word.anything_you_want')</div>
            <!--end::To the end-->
            <!--begin::Copyright-->
            <strong>
                @lang('word.copyright')
                <a href="#" class="text-decoration-none">APSA</a>.
            </strong>
            @lang('word.all_rights_reserved')
            <!--end::Copyright-->
        </footer>
        <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
        integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ=" crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../../dist/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>

    <!--end::OverlayScrollbars Configure-->
    <!-- OPTIONAL SCRIPTS -->
    <!-- sortablejs -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
        integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ=" crossorigin="anonymous"></script>

    <!-- apexcharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
        integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>

    <!-- jsvectormap -->
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
        integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
        integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    {{-- fade messages --}}

    <style>
        .fade-message {
            transition: opacity 1s ease;
            /* smooth fade in/out */
        }
    </style>

    <script>
        setTimeout(() => {
            document.querySelectorAll('.fade-message').forEach(el => {
                el.style.opacity = '0'; // start fade
                setTimeout(() => el.remove(), 4000); // remove after 1s
            });
        }, 5000); // wait 3s before starting fade
    </script>



    {{-- end fade messages --}}
    {{-- show password  --}}
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#passwordInput');
        const passwordConfirmInput = document.querySelector('#passwordConfirmInput');
        const toggleIcon = document.querySelector('#toggleIcon');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            passwordConfirmInput.setAttribute('type', type);

            // Switch icon
            if (type === 'password') {
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        });
    </script>
    {{-- end show password --}}
    {{-- ---------------------------------------- --}}

    {{-- dark mode --}}
    <script>
        (() => {
            "use strict";

            const storedTheme = localStorage.getItem("theme");

            const getPreferredTheme = () => {
                if (storedTheme) {
                    return storedTheme;
                }

                return window.matchMedia("(prefers-color-scheme: dark)").matches ?
                    "dark" :
                    "light";
            };

            const setTheme = function(theme) {
                if (
                    theme === "auto" &&
                    window.matchMedia("(prefers-color-scheme: dark)").matches
                ) {
                    document.documentElement.setAttribute("data-bs-theme", "dark");
                } else {
                    document.documentElement.setAttribute("data-bs-theme", theme);
                }
            };

            setTheme(getPreferredTheme());

            const showActiveTheme = (theme, focus = false) => {
                const themeSwitcher = document.querySelector("#bd-theme");

                if (!themeSwitcher) {
                    return;
                }

                const themeSwitcherText = document.querySelector("#bd-theme-text");
                const activeThemeIcon = document.querySelector(".theme-icon-active i");
                const btnToActive = document.querySelector(
                    `[data-bs-theme-value="${theme}"]`
                );
                const svgOfActiveBtn = btnToActive.querySelector("i").getAttribute("class");

                for (const element of document.querySelectorAll("[data-bs-theme-value]")) {
                    element.classList.remove("active");
                    element.setAttribute("aria-pressed", "false");
                }

                btnToActive.classList.add("active");
                btnToActive.setAttribute("aria-pressed", "true");
                activeThemeIcon.setAttribute("class", svgOfActiveBtn);
                const themeSwitcherLabel = `${themeSwitcherText.textContent} (${btnToActive.dataset.bsThemeValue})`;
                themeSwitcher.setAttribute("aria-label", themeSwitcherLabel);

                if (focus) {
                    themeSwitcher.focus();
                }
            };

            window
                .matchMedia("(prefers-color-scheme: dark)")
                .addEventListener("change", () => {
                    if (storedTheme !== "light" || storedTheme !== "dark") {
                        setTheme(getPreferredTheme());
                    }
                });

            window.addEventListener("DOMContentLoaded", () => {
                showActiveTheme(getPreferredTheme());

                for (const toggle of document.querySelectorAll("[data-bs-theme-value]")) {
                    toggle.addEventListener("click", () => {
                        const theme = toggle.getAttribute("data-bs-theme-value");
                        localStorage.setItem("theme", theme);
                        setTheme(theme);
                        showActiveTheme(theme, true);
                    });
                }
            });
        })();
    </Script>
    {{-- end Dark mode --}}
    {{-- sweet alert --}}

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('alert', event => {
            const currentTheme = document.documentElement.getAttribute("data-bs-theme");
            const isDark = currentTheme === "dark";

            let soundPath;
            switch (event.detail.icon) {
                case 'success':
                    soundPath = '/storage/admins/sounds/notification.mp3';
                    break;
                case 'error':
                    soundPath = '/storage/admins/sounds/z_error.mp3';
                    break;
                case 'warning':
                    soundPath = '/storage/admins/sounds/warning.mp3';
                    break;
                default:
                    soundPath = '/storage/admins/sounds/notification.mp3';
            }

            // Keep audio reference
            const audio = new Audio(soundPath);
            audio.play().catch(err => console.error(@json(__('word.audio_failed')), err));

            Swal.fire({
                title: event.detail.title,
                text: event.detail.text,
                icon: event.detail.icon,
                timer: event.detail.timer,
                showConfirmButton: true, // allow cancel/close
                allowOutsideClick: true, // clicking outside closes
                allowEscapeKey: true, // pressing ESC closes
                background: isDark ? '#1e1e1e' : '#ffffff',
                color: isDark ? '#f1f1f1' : '#000000',
                didClose: () => {
                    // Stop sound when alert is closed
                    audio.pause();
                    audio.currentTime = 0;
                }
            });
        });
    </script>


    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-url', ({
                url
            }) => window.open(url, '_blank'));
        });
    </script>


    {{--  qz-tray  --}}
    <script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.min.js"></script>
    {{-- end qz-tray --}}
    {{-- end sweet alert --}}
    {{-- reload page --}}
    <script>
        document.addEventListener('reloadPage', function() {
            window.location.reload();
        });
    </script>
    {{-- end reload --}}
    <!--end::Script-->
</body>
<!--end::Body-->

</html>

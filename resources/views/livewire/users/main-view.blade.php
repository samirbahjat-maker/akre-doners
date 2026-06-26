<div class="bb-page">
  
    <style>
        /* =========================
   BLOOD BANK FULL CSS
   Supports PC, Mobile, RTL Arabic, Bootstrap Dark Mode
========================= */
        /* TOP BAR */
        .bb-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 3000;
            background: rgba(18, 0, 5, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            height: 42px;
            display: flex;
            align-items: center;
            padding: 0 20px;
        }

        .bb-topbar-inner {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bb-topbar-group {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .bb-topbar-btn {
            background: transparent;
            border: 1px solid transparent;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            line-height: 1;
        }

        .bb-topbar-btn:hover {
            color: #fff;
            border-color: rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }

        .bb-topbar-active {
            background: linear-gradient(135deg, #b91c1c, #7f1d1d) !important;
            color: #fff !important;
            border-color: transparent !important;
        }

        /* push page content down so hero doesn't hide behind topbar */
        .bb-hero {
            padding-top: calc(80px + 42px) !important;
        }

        .bb-page,
        .bb-page * {
            box-sizing: border-box;
        }

        .bb-page {
            width: 100%;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            background: #fff7f7;
            color: #231f20;
            overflow-x: hidden;
        }

        /* HERO */
        .bb-hero {
            min-height: 90vh;
            position: relative;
            display: flex;
            align-items: center;
            padding: 80px 8%;
            background: #120005;
            overflow: hidden;
        }

        .bb-slider,
        .bb-slide {
            position: absolute;
            inset: 0;
        }

        .bb-slider {
            z-index: 0;
        }

        .bb-slide {
            background-size: cover;
            background-position: center;
            opacity: 0;
            transform: scale(1.1);
            transition: 1.2s ease;
        }

        .bb-slide.active {
            opacity: .38;
            transform: scale(1);
        }

        .bb-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(90deg,
                    rgba(80, 0, 10, .96),
                    rgba(130, 0, 20, .72),
                    rgba(0, 0, 0, .45));
        }

        .bb-hero-content {
            position: relative;
            z-index: 3;
            max-width: 650px;
            color: #fff;
        }

        .bb-badge {
            display: inline-block;
            padding: 10px 18px;
            margin-bottom: 18px;
            border-radius: 50px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .3);
            backdrop-filter: blur(12px);
            font-weight: 600;
        }

        .bb-hero h1 {
            font-size: 64px;
            line-height: 1.05;
            margin: 0 0 20px;
            font-weight: 800;
            text-shadow: 0 15px 30px rgba(0, 0, 0, .45);
        }

        .bb-hero p {
            max-width: 560px;
            font-size: 19px;
            line-height: 1.8;
            margin: 0;
        }

        .bb-actions {
            margin-top: 35px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .bb-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 28px;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 800;
            transition: .3s ease;
        }

        .bb-btn.main {
            background: #fff;
            color: #b10020;
            box-shadow: 0 18px 35px rgba(0, 0, 0, .35);
        }

        .bb-btn.glass {
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .45);
            background: rgba(255, 255, 255, .13);
            backdrop-filter: blur(12px);
        }

        .bb-btn:hover {
            transform: translateY(-6px) scale(1.03);
        }

        /* FLOATING HERO CARD */
        .bb-hero-card {
            position: absolute;
            right: 8%;
            bottom: 90px;
            z-index: 3;
            width: 285px;
            padding: 28px;
            color: #fff;
            border-radius: 30px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .28);
            backdrop-filter: blur(18px);
            box-shadow: 0 35px 75px rgba(0, 0, 0, .45);
            animation: floatCard 4s ease-in-out infinite;
        }

        .bb-hero-card h3 {
            margin: 0 0 12px;
            font-size: 24px;
            font-weight: 800;
        }

        .bb-hero-card p {
            font-size: 15px;
            line-height: 1.6;
        }

        .pulse-drop {
            font-size: 48px;
            animation: pulse 1.5s infinite;
        }

        /* DECORATION */
        .bb-bg-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(10px);
            z-index: 2;
        }

        .bb-bg-circle.one {
            width: 260px;
            height: 260px;
            background: rgba(255, 0, 50, .32);
            top: 80px;
            right: 180px;
        }

        .bb-bg-circle.two {
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, .16);
            bottom: 80px;
            left: 45%;
        }

        /* COMMON SECTIONS */
        .bb-section,
        .bb-types,
        .bb-process,
        .bb-contact-info {
            padding: 80px 8%;
            text-align: center;
        }

        .bb-section h2,
        .bb-types h2,
        .bb-process h2,
        .bb-contact-info h2 {
            font-size: 38px;
            margin: 0 0 35px;
            font-weight: 800;
        }

        /* STATS */
        .bb-stats {
            position: relative;
            z-index: 5;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            padding: 60px 8%;
            margin-top: -60px;
        }

        .bb-stat {
            background: #fff;
            padding: 34px;
            border-radius: 28px;
            text-align: center;
            box-shadow: 0 25px 55px rgba(130, 0, 20, .14);
            transition: .35s ease;
        }

        .bb-stat h2 {
            color: #c90024;
            font-size: 38px;
            margin: 0 0 10px;
            font-weight: 900;
        }

        .bb-stat p {
            margin: 0;
            font-weight: 600;
        }

        /* SERVICES */
        .bb-grid,
        .process-grid,
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .bb-card,
        .process-card,
        .contact-card {
            background: #fff;
            border-radius: 30px;
            box-shadow: 0 25px 55px rgba(130, 0, 20, .14);
            transition: .35s ease;
        }

        .bb-card {
            padding: 38px 28px;
        }

        .bb-card .icon,
        .contact-icon {
            font-size: 46px;
            margin-bottom: 16px;
        }

        .bb-card h3,
        .process-card h3,
        .contact-card h3 {
            color: #b80020;
            margin: 0 0 12px;
            font-weight: 800;
        }

        .bb-card p,
        .process-card p,
        .contact-card p {
            margin: 0;
            line-height: 1.7;
        }

        /* BLOOD TYPES */
        .type-wrap {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            max-width: 760px;
            margin: auto;
        }

        .type-card {
            padding: 28px;
            border-radius: 26px;
            color: #fff;
            font-size: 30px;
            font-weight: 900;
            background: linear-gradient(145deg, #e6002d, #8b0017);
            box-shadow: 0 22px 40px rgba(150, 0, 20, .35);
            transition: .35s ease;
        }

        /* PROCESS */
        .bb-process {
            background: #fff;
        }

        .process-card {
            overflow: hidden;
            background: #fff7f7;
        }

        .process-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            display: block;
        }

        .process-card h3 {
            padding: 24px 25px 8px;
        }

        .process-card p {
            padding: 0 25px 28px;
        }

        /* DONATION SHOWCASE */
        .bb-donation-showcase {
            padding: 90px 8%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            align-items: center;
            background: linear-gradient(135deg, #8b0017, #e6002d);
            color: #fff;
        }

        .donation-text span {
            display: inline-block;
            padding: 10px 18px;
            margin-bottom: 18px;
            border-radius: 50px;
            background: rgba(255, 255, 255, .18);
            font-weight: 700;
        }

        .donation-text h2 {
            font-size: 42px;
            margin: 0 0 20px;
            font-weight: 900;
        }

        .donation-text p {
            font-size: 18px;
            line-height: 1.8;
        }

        .donation-points p {
            background: rgba(255, 255, 255, .14);
            padding: 13px 18px;
            border-radius: 16px;
            margin: 12px 0;
        }

        .donation-image-card {
            position: relative;
            border-radius: 35px;
            overflow: hidden;
            box-shadow: 0 35px 70px rgba(0, 0, 0, .35);
            animation: floatCard 4s ease-in-out infinite;
        }

        .donation-image-card img {
            width: 100%;
            height: 430px;
            object-fit: cover;
            display: block;
        }

        .donated-badge {
            position: absolute;
            left: 25px;
            bottom: 25px;
            background: #fff;
            color: #b80020;
            padding: 14px 20px;
            border-radius: 18px;
            font-weight: 900;
            box-shadow: 0 15px 30px rgba(0, 0, 0, .25);
        }

        /* CONTACT */
        .bb-contact-info {
            background: #fff7f7;
        }

        .contact-card {
            padding: 35px 25px;
        }

        /* HOVER */
        .bb-stat:hover,
        .bb-card:hover,
        .type-card:hover,
        .process-card:hover,
        .contact-card:hover {
            transform: translateY(-12px) scale(1.03);
        }

        /* BOOTSTRAP DARK MODE */
        [data-bs-theme="dark"] .bb-page {
            background: #111827;
            color: #f8fafc;
        }

        [data-bs-theme="dark"] .bb-section,
        [data-bs-theme="dark"] .bb-types,
        [data-bs-theme="dark"] .bb-process,
        [data-bs-theme="dark"] .bb-contact-info {
            background: #111827;
        }

        [data-bs-theme="dark"] .bb-stat,
        [data-bs-theme="dark"] .bb-card,
        [data-bs-theme="dark"] .process-card,
        [data-bs-theme="dark"] .contact-card {
            background: #1f2937;
            color: #f8fafc;
        }

        [data-bs-theme="dark"] .bb-stat h2,
        [data-bs-theme="dark"] .bb-card h3,
        [data-bs-theme="dark"] .process-card h3,
        [data-bs-theme="dark"] .contact-card h3 {
            color: #ff4d6d;
        }

        /* RTL ARABIC SUPPORT */
        html[dir="rtl"] .bb-page,
        body[dir="rtl"] .bb-page,
        .bb-page[dir="rtl"] {
            direction: rtl;
        }

        html[dir="rtl"] .bb-hero,
        body[dir="rtl"] .bb-hero,
        .bb-page[dir="rtl"] .bb-hero {
            text-align: right;
        }

        html[dir="rtl"] .bb-hero::after,
        body[dir="rtl"] .bb-hero::after,
        .bb-page[dir="rtl"] .bb-hero::after {
            background: linear-gradient(270deg,
                    rgba(80, 0, 10, .96),
                    rgba(130, 0, 20, .72),
                    rgba(0, 0, 0, .45));
        }

        html[dir="rtl"] .bb-hero-card,
        body[dir="rtl"] .bb-hero-card,
        .bb-page[dir="rtl"] .bb-hero-card {
            right: auto;
            left: 8%;
        }

        html[dir="rtl"] .bb-actions,
        body[dir="rtl"] .bb-actions,
        .bb-page[dir="rtl"] .bb-actions {
            justify-content: flex-start;
        }

        html[dir="rtl"] .donated-badge,
        body[dir="rtl"] .donated-badge,
        .bb-page[dir="rtl"] .donated-badge {
            left: auto;
            right: 25px;
        }

        /* ANIMATIONS */
        @keyframes floatCard {

            0%,
            100% {
                transform: perspective(900px) rotateY(-8deg) rotateX(5deg) translateY(0);
            }

            50% {
                transform: perspective(900px) rotateY(-8deg) rotateX(5deg) translateY(-18px);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                filter: drop-shadow(0 0 0 rgba(255, 0, 0, 0));
            }

            50% {
                transform: scale(1.15);
                filter: drop-shadow(0 0 20px rgba(255, 0, 0, .8));
            }
        }

        /* TABLET */
        @media(max-width: 1100px) {
            .bb-hero h1 {
                font-size: 52px;
            }

            .bb-hero-card {
                width: 250px;
                right: 5%;
            }

            html[dir="rtl"] .bb-hero-card,
            body[dir="rtl"] .bb-hero-card,
            .bb-page[dir="rtl"] .bb-hero-card {
                left: 5%;
            }
        }

        /* MOBILE */
        @media(max-width: 900px) {
            .bb-hero {
                min-height: auto;
                padding: 80px 5%;
                text-align: center;
            }

            .bb-hero-content {
                max-width: 100%;
                margin: auto;
            }

            .bb-hero h1 {
                font-size: 42px;
            }

            .bb-hero p {
                margin: auto;
            }

            .bb-actions {
                justify-content: center;
            }

            .bb-hero-card {
                display: none;
            }

            .bb-stats,
            .bb-grid,
            .process-grid,
            .bb-donation-showcase,
            .contact-grid {
                grid-template-columns: 1fr;
            }

            .bb-stats {
                margin-top: 0;
                padding: 50px 5%;
            }

            .bb-section,
            .bb-types,
            .bb-process,
            .bb-contact-info,
            .bb-donation-showcase {
                padding: 60px 5%;
            }

            .type-wrap {
                grid-template-columns: repeat(2, 1fr);
            }

            .donation-text h2 {
                font-size: 32px;
            }

            html[dir="rtl"] .bb-hero,
            body[dir="rtl"] .bb-hero,
            .bb-page[dir="rtl"] .bb-hero {
                text-align: center;
            }

            html[dir="rtl"] .bb-actions,
            body[dir="rtl"] .bb-actions,
            .bb-page[dir="rtl"] .bb-actions {
                justify-content: center;
            }
        }

        /* SMALL MOBILE */
        @media(max-width: 520px) {
            .bb-hero h1 {
                font-size: 34px;
            }

            .bb-section h2,
            .bb-types h2,
            .bb-process h2,
            .bb-contact-info h2 {
                font-size: 30px;
            }

            .type-card {
                font-size: 24px;
                padding: 22px;
            }

            .donation-image-card img {
                height: 300px;
            }
        }
    </style>
    <style>
    .bb-social {
        display: flex;
        justify-content: center;
        gap: 16px;
        margin-top: 40px;
    }

    .bb-social-btn {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .bb-social-btn svg {
        width: 22px;
        height: 22px;
    }

    .bb-social-btn:hover {
        transform: translateY(-4px) scale(1.08);
        box-shadow: 0 12px 28px rgba(0,0,0,0.2);
    }

    .bb-social-fb { background: #1877f2; }
    .bb-social-ig { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
    .bb-social-x  { background: #000; }
</style>
    {{-- Top Bar --}}

    @guest
       <div class="bb-topbar">
        <div class="bb-topbar-inner">

            {{-- Language --}}
            <div class="bb-topbar-group">
                @foreach (['en' => 'EN', 'ar' => 'AR', 'ku' => 'KU/SU', 'ckb' => 'KU/BA'] as $code => $label)
                    <a href="/set/lang/{{ $code }}"
                        class="bb-topbar-btn {{ app()->getLocale() === $code ? 'bb-topbar-active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

           

        </div>
    </div> 
    @endguest
    
    <section class="bb-hero">
        <div class="bb-bg-circle one"></div>
        <div class="bb-bg-circle two"></div>

        <div class="bb-slider">
            <div class="bb-slide active"
                style="background-image:url('https://images.unsplash.com/photo-1615461066841-6116e61058f4?auto=format&fit=crop&w=1400&q=80')">
            </div>
            <div class="bb-slide"
                style="background-image:url('https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1400&q=80')">
            </div>
            <div class="bb-slide"
                style="background-image:url('https://images.unsplash.com/photo-1538108149393-fbbd81895907?auto=format&fit=crop&w=1400&q=80')">
            </div>
        </div>

        <div class="bb-hero-content">
            <span class="bb-badge">@lang('word.official_blood_bank_system')</span>
            <h1>@lang('word.donate_blood_save_lives')</h1>
            <p>
                @lang('word.blood_bank_platform_intro')
            </p>
            @guest
                <div class="bb-actions">
                    <a href="{{ route('userlregister') }}" class="bb-btn main">@lang('word.become_a_donor')</a>
                    <a href="{{ route('userlogin') }}" class="bb-btn glass">@lang('word.login') </a>
                </div>
            @endguest

        </div>

        <div class="bb-hero-card">
            <h3>@lang('word.emergency_blood_request')</h3>
            <p>@lang('word.available_24_7_for_urgent_cases')</p>
            <div class="pulse-drop">🩸</div>
        </div>
    </section>
    <section class="bb-stats">
        <div class="bb-stat">
            <h2>1,250+</h2>
            <p>@lang('word.active_donors')</p>
        </div>
        <div class="bb-stat">
            <h2>850+</h2>
            <p>@lang('word.successful_requests')</p>
        </div>
        <div class="bb-stat">
            <h2>24/7</h2>
            <p>@lang('word.emergency_support')</p>
        </div>
    </section>

    <section class="bb-section">
        <h2>@lang('word.our_services')</h2>

        <div class="bb-grid">
            <div class="bb-card">
                <div class="icon">🩸</div>
                <h3>@lang('word.blood_donation')</h3>
                <p>@lang('word.blood_donation_service_text')</p>
            </div>

            <div class="bb-card">
                <div class="icon">🏥</div>
                <h3>@lang('word.hospital_requests')</h3>
                <p>@lang('word.hospital_requests_service_text')</p>
            </div>

            <div class="bb-card">
                <div class="icon">📊</div>
                <h3>@lang('word.blood_stock')</h3>
                <p>@lang('word.blood_stock_service_text')</p>
            </div>
        </div>
    </section>

    <section class="bb-types">
        <h2>@lang('word.available_blood_types')</h2>

        <div class="type-wrap">
            @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                <div class="type-card">{{ $type }}</div>
            @endforeach
        </div>
    </section>
    <section class="bb-process">
        <h2>@lang('word.how_blood_donation_works')</h2>

        <div class="process-grid">
            <div class="process-card">
                <img src="https://images.unsplash.com/photo-1615461066841-6116e61058f4?auto=format&fit=crop&w=900&q=80">
                <h3>@lang('word.register_step')</h3>
                <p>@lang('word.register_step_text')</p>
            </div>

            <div class="process-card">
                <img src="https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=900&q=80">
                <h3>@lang('word.medical_check_step')</h3>
                <p>@lang('word.medical_check_step_text')</p>
            </div>

            <div class="process-card">
                <img
                    src="https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=900&q=80">
                <h3>@lang('word.blood_donated_step')</h3>
                <p>@lang('word.blood_donated_step_text')</p>
            </div>
        </div>
    </section>

    <section class="bb-donation-showcase">
        <div class="donation-text">
            <span>@lang('word.donation_completed')</span>
            <h2>@lang('word.every_blood_donation_can_save_lives')</h2>
            <p>
                @lang('word.donation_process_text')
            </p>

            <div class="donation-points">
                <p>✔ @lang('word.safe_donation_process')</p>
                <p>✔ @lang('word.blood_unit_tracking')</p>
                <p>✔ @lang('word.emergency_hospital_support')</p>
            </div>
        </div>

        <div class="donation-image-card">
            <img src="https://images.unsplash.com/photo-1615461066159-fea0960485d5?auto=format&fit=crop&w=900&q=80">
            <div class="donated-badge">🩸 @lang('word.donated_successfully')</div>
        </div>
    </section>

    <section class="bb-contact-info">
        <h2>@lang('word.blood_bank_office')</h2>

        <div class="contact-grid">
            <div class="contact-card">
                <div class="contact-icon">📍</div>
                <h3>@lang('word.office_location')</h3>
                <p>{{ \App\Models\settings_table::get('contact_address', __('word.contact_address')) }}</p>
            </div>

            <div class="contact-card">
                <div class="contact-icon">☎️</div>
                <h3>@lang('word.phone_number')</h3>
                <p>{{ \App\Models\settings_table::get('contact_phone', __('word.contact_phone')) }}</p>
            </div>

            <div class="contact-card">
                <div class="contact-icon">✉️</div>
                <h3>@lang('word.email_address')</h3>
                <p>{{ \App\Models\settings_table::get('contact_email', __('word.contact_email')) }}</p>
            </div>
        </div>
         {{-- Social Media --}}
    <div class="bb-social">
        @php
            $fb  = \App\Models\settings_table::get('facebook_url', '');
            $ig  = \App\Models\settings_table::get('instagram_url', '');
            $x   = \App\Models\settings_table::get('twitter_url', '');
        @endphp

        @if($fb)
            <a href="{{ $fb }}" target="_blank" class="bb-social-btn bb-social-fb" title="Facebook">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
        @endif

        @if($ig)
            <a href="{{ $ig }}" target="_blank" class="bb-social-btn bb-social-ig" title="Instagram">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
            </a>
        @endif

        @if($x)
            <a href="{{ $x }}" target="_blank" class="bb-social-btn bb-social-x" title="X (Twitter)">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            </a>
        @endif
    </div>
    </section>
   
</div>

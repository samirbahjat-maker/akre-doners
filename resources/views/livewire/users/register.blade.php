<div>
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Mulish:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --p-bg: #f6f4f1;
            --p-surface: #ffffff;
            --p-surface2: #f0ede8;
            --p-border: #e5e0d8;
            --p-text: #18181b;
            --p-muted: #78716c;
            --p-red: #b91c1c;
            --p-red-soft: #fef2f2;
            --p-red-dim: rgba(185, 28, 28, 0.12);
            --p-input-bg: #faf9f7;
            --p-shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 4px 16px rgba(0, 0, 0, 0.05);
            --p-shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.10);
            --p-radius: 16px;
            --p-font-head: 'Syne', sans-serif;
            --p-font-body: 'Mulish', sans-serif;
        }

        [data-bs-theme="dark"] {
            --p-bg: #0c0c0d;
            --p-surface: #18181b;
            --p-surface2: #1f1f23;
            --p-border: #27272a;
            --p-text: #f4f4f5;
            --p-muted: #71717a;
            --p-red: #ef4444;
            --p-red-soft: rgba(239, 68, 68, 0.08);
            --p-red-dim: rgba(239, 68, 68, 0.15);
            --p-input-bg: #111113;
            --p-shadow: 0 1px 3px rgba(0, 0, 0, 0.3), 0 4px 16px rgba(0, 0, 0, 0.25);
            --p-shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.4);
        }

        .rg-wrap {
            font-family: var(--p-font-body);
            background: var(--p-bg);
            min-height: 100vh;
            padding: 2rem 1rem 4rem;
            color: var(--p-text);
            transition: background 0.3s, color 0.3s;
        }

        .rg-inner {
            max-width: 820px;
            margin: 0 auto;
        }

        .rg-card {
            background: var(--p-surface);
            border-radius: var(--p-radius);
            box-shadow: var(--p-shadow-lg);
            overflow: hidden;
            animation: fadeUp 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
            transition: background 0.3s, box-shadow 0.3s;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .rg-head-band {
            height: 8px;
            background: linear-gradient(90deg, #7f1d1d, #b91c1c, #dc2626, #991b1b);
            background-size: 200% auto;
            animation: bandShimmer 3s linear infinite;
        }

        @keyframes bandShimmer {
            0% {
                background-position: 0% center;
            }

            100% {
                background-position: 200% center;
            }
        }

        .rg-card-head {
            padding: 1.4rem 1.75rem 1rem;
            border-bottom: 1px solid var(--p-border);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: border-color 0.3s;
        }

        .rg-head-icon {
            width: 38px;
            height: 38px;
            background: var(--p-red-dim);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--p-red);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .rg-head-title {
            font-family: var(--p-font-head);
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--p-text);
            margin: 0;
        }

        .rg-head-sub {
            font-size: 0.78rem;
            color: var(--p-muted);
            margin: 0;
        }

        .rg-card-body {
            padding: 1.75rem;
        }

        /* ── Avatar upload ── */
        .rg-avatar-row {
            display: flex;
            justify-content: center;
            margin-bottom: 1.75rem;
        }

        .rg-avatar-zone {
            position: relative;
            width: 96px;
            height: 96px;
            cursor: pointer;
        }

        .rg-avatar-zone input[type=file] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .rg-avatar-placeholder {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: var(--p-surface2);
            border: 2px dashed var(--p-border);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: border-color 0.2s, background 0.2s;
            font-size: 1.6rem;
        }

        .rg-avatar-zone:hover .rg-avatar-placeholder {
            border-color: var(--p-red);
            background: var(--p-red-soft);
        }

        .rg-avatar-placeholder span {
            font-size: 0.62rem;
            color: var(--p-muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .rg-avatar-preview {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--p-surface);
            box-shadow: var(--p-shadow);
            display: block;
        }

        .rg-avatar-edit-badge {
            position: absolute;
            bottom: 2px;
            right: 2px;
            background: var(--p-red);
            color: #fff;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            border: 2px solid var(--p-surface);
            z-index: 3;
            pointer-events: none;
        }

        /* ── Progress ── */
        .rg-progress {
            height: 3px;
            background: var(--p-border);
            border-radius: 4px;
            overflow: hidden;
            margin: 8px 0 4px;
        }

        .rg-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--p-red), #f87171, var(--p-red));
            background-size: 200% auto;
            animation: bandShimmer 1.2s linear infinite;
        }

        /* ── Section label ── */
        .rg-section-label {
            font-family: var(--p-font-head);
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--p-muted);
            margin: 0 0 1rem;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--p-border);
            display: flex;
            align-items: center;
            gap: 8px;
            transition: border-color 0.3s;
        }

        /* ── Grid ── */
        .rg-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 1.5rem;
        }

        @media(max-width:560px) {
            .rg-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Field ── */
        .rg-field {
            margin-bottom: 1.25rem;
        }

        .rg-field label {
            display: block;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--p-muted);
            margin-bottom: 7px;
        }

        .rg-field input,
        .rg-field select {
            width: 100%;
            background: var(--p-input-bg);
            border: 1.5px solid var(--p-border);
            border-radius: 10px;
            padding: 10px 14px;
            font-family: var(--p-font-body);
            font-size: 0.88rem;
            color: var(--p-text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.3s, color 0.3s;
            box-sizing: border-box;
        }

        .rg-field input:focus,
        .rg-field select:focus {
            border-color: var(--p-red);
            box-shadow: 0 0 0 3px var(--p-red-dim);
        }

        .rg-field select:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .rg-field .rg-hint {
            font-size: 0.72rem;
            color: var(--p-muted);
            margin-top: 5px;
        }

        .rg-field .rg-err {
            font-size: 0.75rem;
            color: #ef4444;
            margin-top: 5px;
            display: block;
        }

        /* ── Password input group ── */
        .rg-pw-group {
            position: relative;
        }

        .rg-pw-group input {
            padding-right: 42px;
        }

        .rg-pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--p-muted);
            cursor: pointer;
            padding: 4px;
            font-size: 0.85rem;
            transition: color 0.2s;
        }

        .rg-pw-toggle:hover {
            color: var(--p-red);
        }

        /* ── Password match indicator ── */
        .rg-pw-match {
            font-size: 0.75rem;
            margin-top: 5px;
            font-weight: 600;
        }

        .rg-pw-match.ok {
            color: #16a34a;
        }

        .rg-pw-match.bad {
            color: #ef4444;
        }

        /* ── Checkbox ── */
        .rg-check {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .rg-check input[type=checkbox] {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            accent-color: var(--p-red);
            flex-shrink: 0;
            cursor: pointer;
        }

        .rg-check label {
            font-size: 0.82rem;
            color: var(--p-muted);
            cursor: pointer;
            line-height: 1.5;
        }

        /* ── Alerts ── */
        .rg-alert {
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.83rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rg-alert.ok {
            background: rgba(22, 163, 74, 0.1);
            border: 1px solid rgba(22, 163, 74, 0.3);
            color: #16a34a;
        }

        .rg-alert.err {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
        }

        [data-bs-theme="dark"] .rg-alert.ok {
            color: #4ade80;
        }

        /* ── Footer ── */
        .rg-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 1rem;
            border-top: 1px solid var(--p-border);
            margin-top: 0.5rem;
            transition: border-color 0.3s;
        }

        .rg-footer-link {
            font-size: 0.82rem;
            color: var(--p-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .rg-footer-link:hover {
            color: var(--p-red);
        }

        .rg-submit {
            background: var(--p-red);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 32px;
            font-family: var(--p-font-body);
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 150px;
            justify-content: center;
            transition: opacity 0.2s, transform 0.15s;
        }

        .rg-submit:hover:not(:disabled) {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .rg-submit:disabled {
            background: linear-gradient(90deg, var(--p-red), #f87171, var(--p-red));
            background-size: 200% auto;
            animation: bandShimmer 1.2s linear infinite;
            cursor: not-allowed;
            transform: none;
        }

        .rg-dots {
            display: inline-flex;
            gap: 4px;
            align-items: center;
        }

        .rg-dots span {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #fff;
            animation: dotBounce 0.7s infinite ease-in-out;
        }

        .rg-dots span:nth-child(1) {
            animation-delay: 0s
        }

        .rg-dots span:nth-child(2) {
            animation-delay: 0.15s
        }

        .rg-dots span:nth-child(3) {
            animation-delay: 0.3s
        }

        @keyframes dotBounce {

            0%,
            80%,
            100% {
                transform: translateY(0);
                opacity: .6
            }

            40% {
                transform: translateY(-5px);
                opacity: 1
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>

    <div class="rg-wrap">
        <div class="rg-inner">
            <div class="rg-card">

                {{-- Animated top band --}}
                <div class="rg-head-band"></div>

                {{-- Header --}}
                <div class="rg-card-head">
                    <div class="rg-head-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <line x1="19" y1="8" x2="19" y2="14" />
                            <line x1="22" y1="11" x2="16" y2="11" />
                        </svg>
                    </div>
                    <div>
                        <p class="rg-head-title">@lang('word.register')</p>
                        <p class="rg-head-sub">Fill in your details to create an account</p>
                    </div>
                </div>

                <div class="rg-card-body">
                    <form wire:submit.prevent="register">
                        @csrf

                        {{-- ── Avatar upload ── --}}
                        <div class="rg-avatar-row">
                            <div class="rg-avatar-zone">
                                <input type="file" wire:model="image" id="image" accept="image/*">
                                @if ($image)
                                    <img src="{{ $image->temporaryUrl() }}" class="rg-avatar-preview" alt="Preview">
                                    <div class="rg-avatar-edit-badge">✎</div>
                                @else
                                    <div class="rg-avatar-placeholder">
                                        <span>👤</span>
                                        <span>@lang('word.photo')</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Image upload progress --}}
                        <div wire:loading wire:target="image" style="text-align:center;margin-bottom:1rem;">
                            <div class="rg-progress">
                                <div class="rg-progress-bar"></div>
                            </div>
                            <p style="font-size:0.72rem;color:var(--p-muted);">@lang('word.loading_image')</p>
                        </div>
                        @error('image')
                            <span class="rg-err"
                                style="display:block;text-align:center;margin-bottom:1rem;">{{ $message }}</span>
                        @enderror

                        {{-- ── Personal info ── --}}
                        <p class="rg-section-label">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                            </svg>
                            @lang('word.personal_info')
                        </p>
                        <div class="rg-grid">
                            <div class="rg-field">
                                <label>@lang('word.full_name')</label>
                                <input type="text" wire:model.live="name" placeholder="{{ __('word.full_name') }}">
                                <span class="rg-hint">@lang('word.name_instruction')</span>
                                @error('name')
                                    <span class="rg-err">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="rg-field">
                                <label>@lang('word.birthday')</label>
                                <input type="date" wire:model="birthday" id="birthdayInput" name="birthday">
                                @error('birthday')
                                    <span class="rg-err">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- ── Contact ── --}}
                        <p class="rg-section-label">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.08 4.18 2 2 0 0 1 5 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L9.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                            @lang('word.contact')
                        </p>
                        <div class="rg-grid">
                            <div class="rg-field">
                                <label>@lang('word.phone')</label>
                                <input type="tel" wire:model="phone" id="phone_num" placeholder="0750 000 0000">
                                <span class="rg-hint">@lang('word.staff_will_call_this_number')</span>
                                @error('phone')
                                    <span class="rg-err">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="rg-field">
                                <label>@lang('word.email_address')</label>
                                <input type="email" wire:model="email" placeholder="user@example.com">
                                <span class="rg-hint">@lang('word.we_ll_never_share_your_email_with_anyone_else')</span>
                                @error('email')
                                    <span class="rg-err">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- ── Location ── --}}
                        <p class="rg-section-label">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            @lang('word.location')
                        </p>
                        <div class="rg-grid">
                            <div class="rg-field">
                                <label>@lang('word.city')</label>
                                <select wire:model.live="city">
                                    @if (!$citychosed)
                                        <option value="" selected>@lang('word.chosee_location')</option>
                                    @endif
                                    @foreach ($Citis as $city)
                                        <option value="{{ $city }}">{{ $city }}</option>
                                    @endforeach
                                </select>
                                <span class="rg-hint">@lang('word.which_city')</span>
                                @error('city')
                                    <span class="rg-err">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="rg-field">
                                <label>@lang('word.district')</label>
                                <select wire:model.live="district" @if (!$citychosed) disabled @endif>
                                    @if (!$districtchosed)
                                        <option value="" selected>@lang('word.chosee_location')</option>
                                    @endif
                                    @foreach ($districts as $districtOption)
                                        <option value="{{ $districtOption }}">{{ $districtOption }}</option>
                                    @endforeach
                                </select>
                                @error('district')
                                    <span class="rg-err">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- ── Medical ── --}}
                        <p class="rg-section-label">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5">
                                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                            </svg>
                            @lang('word.medical')
                        </p>
                        <div class="rg-grid">
                            <div class="rg-field">
                                <label>@lang('word.blood_type')</label>
                                <select wire:model="blood_type">
                                    <option value="" selected>@lang('word.chosee_blood_type')</option>
                                    @foreach ($bloodTypes as $bt)
                                        <option value="{{ $bt }}">{{ $bt }}</option>
                                    @endforeach
                                </select>
                                <span class="rg-hint">@lang('word.please_make_sure')</span>
                                @error('blood_type')
                                    <span class="rg-err">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- ── Password ── --}}
                        <p class="rg-section-label">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            @lang('word.password')
                        </p>
                        <div class="rg-grid">
                            <div class="rg-field">
                                <label>@lang('word.password')</label>
                                <div class="rg-pw-group">
                                    <input type="password" wire:model.live="password" id="pwInput"
                                        placeholder="••••••••">
                                    <button type="button" class="rg-pw-toggle" onclick="togglePw('pwInput', this)">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="rg-err">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="rg-field">
                                <label>@lang('word.confirm_password')</label>
                                <div class="rg-pw-group">
                                    <input type="password" wire:model.live="password_confirmation" id="pwConfirm"
                                        placeholder="••••••••">
                                    <button type="button" class="rg-pw-toggle"
                                        onclick="togglePw('pwConfirm', this)">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                </div>
                                @if ($password_confirmation && $password_confirmation === $password)
                                    <div class="rg-pw-match ok">✅ @lang('word.passwords_match')</div>
                                @elseif($password_confirmation && $password_confirmation !== $password)
                                    <div class="rg-pw-match bad">❌ @lang('word.passwords_not_match')</div>
                                @endif
                            </div>
                        </div>

                        {{-- ── Terms ── --}}
                        <div class="rg-check">
                            <input type="checkbox" wire:model="agree" id="agree">
                            <label for="agree">
                                @lang('word.agree_terms')
                                <button type="button"
                                    onclick="document.getElementById('termsModal').style.display='flex'"
                                    style="background:none;border:none;padding:0;color:var(--p-red);font-size:0.82rem;font-weight:700;cursor:pointer;text-decoration:underline;font-family:var(--p-font-body);">
                                    @lang('word.read_terms')
                                </button>
                            </label>
                        </div>

                        {{-- ── Terms Modal ── --}}
                        <div id="termsModal"
                            style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.55);align-items:flex-end;justify-content:center;backdrop-filter:blur(4px);">
                            <div
                                style="background:var(--p-surface);width:100%;max-width:620px;max-height:82vh;border-radius:20px 20px 0 0;overflow:hidden;display:flex;flex-direction:column;animation:slideUp 0.35s cubic-bezier(0.34,1.56,0.64,1) both;">

                                {{-- Modal handle --}}
                                <div style="display:flex;justify-content:center;padding:12px 0 0;">
                                    <div style="width:40px;height:4px;border-radius:4px;background:var(--p-border);">
                                    </div>
                                </div>

                                {{-- Modal header --}}
                                <div
                                    style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.5rem 0.75rem;border-bottom:1px solid var(--p-border);">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div
                                            style="width:34px;height:34px;background:var(--p-red-dim);border-radius:9px;display:flex;align-items:center;justify-content:center;color:var(--p-red);">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.5">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                <polyline points="14 2 14 8 20 8" />
                                                <line x1="16" y1="13" x2="8" y2="13" />
                                                <line x1="16" y1="17" x2="8" y2="17" />
                                                <polyline points="10 9 9 9 8 9" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p
                                                style="margin:0;font-family:var(--p-font-head);font-weight:700;font-size:0.95rem;color:var(--p-text);">
                                                @lang('word.terms_and_conditions')</p>
                                            <p style="margin:0;font-size:0.72rem;color:var(--p-muted);">
                                                @lang('word.please_read_carefully')</p>
                                        </div>
                                    </div>
                                    <button type="button"
                                        onclick="document.getElementById('termsModal').style.display='none'"
                                        style="background:var(--p-surface2);border:none;width:30px;height:30px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--p-muted);font-size:1rem;transition:background 0.2s;">
                                        ✕
                                    </button>
                                </div>

                                {{-- Modal body --}}
                               <div style="overflow-y:auto;padding:1.25rem 1.5rem;flex:1;line-height:1.7;font-size:0.85rem;color:var(--p-text);">

    <div style="margin-bottom:1.25rem;">
        <p style="font-family:var(--p-font-head);font-weight:700;font-size:0.88rem;color:var(--p-red);margin:0 0 6px;">
            1. @lang('word.terms_eligibility_title')</p>
        <p style="margin:0;color:#ffffff;">@lang('word.terms_eligibility_body')</p>
    </div>

    <div style="margin-bottom:1.25rem;">
        <p style="font-family:var(--p-font-head);font-weight:700;font-size:0.88rem;color:var(--p-red);margin:0 0 6px;">
            2. @lang('word.terms_accuracy_title')</p>
        <p style="margin:0;color:#ffffff;">@lang('word.terms_accuracy_body')</p>
    </div>

    <div style="margin-bottom:1.25rem;">
        <p style="font-family:var(--p-font-head);font-weight:700;font-size:0.88rem;color:var(--p-red);margin:0 0 6px;">
            3. @lang('word.terms_privacy_title')</p>
        <p style="margin:0;color:#ffffff;">@lang('word.terms_privacy_body')</p>
    </div>

    <div style="margin-bottom:1.25rem;">
        <p style="font-family:var(--p-font-head);font-weight:700;font-size:0.88rem;color:var(--p-red);margin:0 0 6px;">
            4. @lang('word.terms_health_title')</p>
        <p style="margin:0;color:#ffffff;">@lang('word.terms_health_body')</p>
    </div>

    <div style="margin-bottom:1.25rem;">
        <p style="font-family:var(--p-font-head);font-weight:700;font-size:0.88rem;color:var(--p-red);margin:0 0 6px;">
            5. @lang('word.terms_conduct_title')</p>
        <p style="margin:0;color:#ffffff;">@lang('word.terms_conduct_body')</p>
    </div>

</div>

                                {{-- Modal footer --}}
                                <div
                                    style="padding:1rem 1.5rem;border-top:1px solid var(--p-border);display:flex;gap:10px;">
                                    <button type="button"
                                        onclick="document.getElementById('termsModal').style.display='none'"
                                        style="flex:1;padding:10px;border-radius:10px;border:1.5px solid var(--p-border);background:var(--p-surface2);color:var(--p-muted);font-family:var(--p-font-body);font-size:0.85rem;font-weight:600;cursor:pointer;">
                                        @lang('word.close')
                                    </button>
                                    <button type="button"
                                        onclick="document.getElementById('agree').checked=true; Livewire.find(document.getElementById('agree').closest('[wire\\:id]').getAttribute('wire:id')).set('agree', true); document.getElementById('termsModal').style.display='none'"
                                        style="flex:1;padding:10px;border-radius:10px;border:none;background:var(--p-red);color:#fff;font-family:var(--p-font-body);font-size:0.85rem;font-weight:700;cursor:pointer;">
                                        ✓ @lang('word.i_agree')
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{-- ── Alerts ── --}}
                        @if (session('success'))
                            <div class="rg-alert ok">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="rg-alert err">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="12" y1="8" x2="12" y2="12" />
                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                </svg>
                                {{ __('word.') session('error') }}
                            </div>
                        @endif

                        {{-- ── Footer ── --}}
                        <div class="rg-footer">
                            <a href="{{ route('userlogin') }}" class="rg-footer-link">
                                @lang('word.already_have_an_acount')
                            </a>

                            <button type="submit" class="rg-submit" wire:loading.attr="disabled"
                                wire:target="register, image">

                                <span wire:loading.remove wire:target="register">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" style="margin-right:5px">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <line x1="19" y1="8" x2="19" y2="14" />
                                        <line x1="22" y1="11" x2="16" y2="11" />
                                    </svg>
                                    @lang('word.register')
                                </span>

                                <span style="display:none" wire:loading.inline-flex wire:target="register"
                                    class="align-items-center gap-2">
                                    <span class="rg-dots"><span></span><span></span><span></span></span>
                                    @lang('word.loading_2')
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePw(id, btn) {
            const inp = document.getElementById(id);
            if (!inp) return;
            const show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            btn.style.color = show ? 'var(--p-red)' : 'var(--p-muted)';
        }
    </script>
</div>

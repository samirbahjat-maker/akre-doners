<div>

    <div>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

            .ul-wrap {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #0f0f0f;
                background-image:
                    radial-gradient(ellipse 80% 50% at 50% -20%, rgba(185, 28, 28, 0.15), transparent),
                    radial-gradient(ellipse 60% 40% at 80% 80%, rgba(185, 28, 28, 0.08), transparent);
                padding: 2rem 1rem;
                font-family: 'DM Sans', sans-serif;
            }

            .ul-card {
                width: 100%;
                max-width: 420px;
                background: #161616;
                border: 1px solid #2a2a2a;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.03);
                animation: ul-rise 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
            }

            @keyframes ul-rise {
                from {
                    opacity: 0;
                    transform: translateY(24px) scale(0.98);
                }

                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            .ul-top {
                background: linear-gradient(135deg, #b91c1c 0%, #7f1d1d 100%);
                padding: 2rem 2rem 1.6rem;
                position: relative;
                overflow: hidden;
            }

            .ul-top::before {
                content: '';
                position: absolute;
                top: -40px;
                right: -40px;
                width: 120px;
                height: 120px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.05);
            }

            .ul-top::after {
                content: '';
                position: absolute;
                bottom: -20px;
                left: -20px;
                width: 80px;
                height: 80px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.04);
            }

            .ul-icon {
                width: 44px;
                height: 44px;
                background: rgba(255, 255, 255, 0.15);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 1rem;
                backdrop-filter: blur(4px);
            }

            .ul-title {
                font-size: 1.4rem;
                font-weight: 700;
                color: #fff;
                margin: 0 0 0.3rem;
                letter-spacing: -0.3px;
            }

            .ul-sub {
                font-size: 0.82rem;
                color: rgba(255, 255, 255, 0.65);
                margin: 0;
                line-height: 1.5;
            }

            .ul-body {
                padding: 1.8rem 2rem;
            }

            .ul-alert {
                display: flex;
                align-items: flex-start;
                gap: 8px;
                padding: 10px 14px;
                border-radius: 8px;
                font-size: 0.82rem;
                margin-bottom: 1.2rem;
                line-height: 1.5;
                background: rgba(239, 68, 68, 0.08);
                border: 1px solid rgba(239, 68, 68, 0.2);
                color: #f87171;
            }

            .ul-field {
                margin-bottom: 1.2rem;
            }

            .ul-field label {
                display: block;
                font-size: 0.8rem;
                font-weight: 600;
                color: #a1a1a1;
                margin-bottom: 6px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .ul-field input[type="email"],
            .ul-field input[type="password"],
            .ul-field input[type="text"] {
                width: 100%;
                background: #1e1e1e;
                border: 1px solid #2e2e2e;
                border-radius: 10px;
                padding: 11px 14px;
                font-size: 0.92rem;
                color: #f5f5f5;
                font-family: 'DM Sans', sans-serif;
                transition: border-color 0.2s, box-shadow 0.2s;
                outline: none;
                box-sizing: border-box;
            }

            .ul-field input:focus {
                border-color: #b91c1c;
                box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.15);
            }

            .ul-field input::placeholder {
                color: #4a4a4a;
            }

            .ul-hint {
                display: block;
                font-size: 0.75rem;
                color: #555;
                margin-top: 5px;
            }

            .ul-pw-wrap {
                position: relative;
            }

            .ul-pw-wrap input {
                padding-right: 44px !important;
            }

            .ul-pw-toggle {
                position: absolute;
                right: 12px;
                top: 50%;
                transform: translateY(-50%);
                background: none;
                border: none;
                color: #555;
                cursor: pointer;
                padding: 4px;
                display: flex;
                align-items: center;
                transition: color 0.2s;
            }

            .ul-pw-toggle:hover {
                color: #b91c1c;
            }

            .ul-remember {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 1.4rem;
                cursor: pointer;
            }

            .ul-remember input[type="checkbox"] {
                width: 16px;
                height: 16px;
                accent-color: #b91c1c;
                cursor: pointer;
                flex-shrink: 0;
            }

            .ul-remember span {
                font-size: 0.84rem;
                color: #888;
            }

            .ul-btn {
                width: 100%;
                padding: 12px;
                background: linear-gradient(135deg, #b91c1c, #991b1b);
                color: #fff;
                border: none;
                border-radius: 10px;
                font-size: 0.9rem;
                font-weight: 600;
                font-family: 'DM Sans', sans-serif;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                transition: opacity 0.2s, transform 0.1s, box-shadow 0.2s;
                box-shadow: 0 4px 16px rgba(185, 28, 28, 0.3);
                text-decoration: none;
            }

            .ul-btn:hover {
                opacity: 0.9;
                box-shadow: 0 6px 20px rgba(185, 28, 28, 0.4);
            }

            .ul-btn:active {
                transform: scale(0.98);
            }

            .ul-btn:disabled {
                opacity: 0.5;
                cursor: not-allowed;
            }

            .ul-footer {
                padding: 1rem 2rem 1.4rem;
                border-top: 1px solid #1f1f1f;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .ul-footer-link {
                font-size: 0.82rem;
                color: #555;
                text-decoration: none;
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 4px;
                transition: color 0.2s;
            }

            .ul-footer-link:hover {
                color: #b91c1c;
            }

            .ul-footer-link.primary {
                color: #b91c1c;
                font-weight: 600;
            }

            .ul-dots span {
                display: inline-block;
                width: 5px;
                height: 5px;
                border-radius: 50%;
                background: currentColor;
                margin: 0 2px;
                animation: ul-bounce 1s infinite;
            }

            .ul-dots span:nth-child(2) {
                animation-delay: 0.15s;
            }

            .ul-dots span:nth-child(3) {
                animation-delay: 0.3s;
            }

            @keyframes ul-bounce {

                0%,
                80%,
                100% {
                    transform: scale(0.7);
                    opacity: 0.5;
                }

                40% {
                    transform: scale(1);
                    opacity: 1;
                }
            }
        </style>

        <div class="ul-wrap">
            <div class="ul-card">

                {{-- ── Header ── --}}
                <div class="ul-top">
                    <div class="ul-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="white">
                            <path d="M12 2C6 10 4 14 4 17a8 8 0 0 0 16 0c0-3-2-7-8-15z" />
                        </svg>
                    </div>
                    <h1 class="ul-title">@lang('word.login')</h1>
                    <p class="ul-sub">@lang('word.text_9880_akre_blood_bank_management_system')</p>
                </div>

                {{-- ── Form ── --}}
                <form wire:submit.prevent="login">
                    <div class="ul-body">

                        {{-- Error --}}
                        @error('email')
                            <div class="ul-alert" style="flex-direction: column; gap: 6px;">
                                @if ($message === 'account_pending_approval')
                                    {{-- Pending approval message --}}
                                    <div style="display:flex; align-items:flex-start; gap:8px;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;margin-top:1px">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                        <div>
                                            <div style="font-weight:600; margin-bottom:3px;">@lang('word.account_pending')</div>
                                            <div style="opacity:0.85; font-size:0.78rem;">@lang('word.account_pending_desc')</div>
                                        </div>
                                    </div>
                                @else
                                    {{-- Invalid credentials --}}
                                    <div style="display:flex; align-items:flex-start; gap:8px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;margin-top:1px">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="12" y1="8" x2="12" y2="12" />
                                            <line x1="12" y1="16" x2="12.01" y2="16" />
                                        </svg>
                                        {{ __('word.' . $message) }}
                                    </div>
                                @endif
                            </div>
                        @enderror

                        {{-- Email --}}
                        <div class="ul-field">
                            <label>@lang('word.email_address')</label>
                            <input wire:model="email" type="email" placeholder="you@example.com" autocomplete="email">
                            <span class="ul-hint">@lang('word.we_ll_never_share_your_email_with_anyone_else')</span>
                        </div>

                        {{-- Password --}}
                        <div class="ul-field">
                            <label>@lang('word.password')</label>
                            <div class="ul-pw-wrap">
                                <input type="password" wire:model="password" id="ulPw" placeholder="••••••••"
                                    autocomplete="current-password">
                                <button type="button" class="ul-pw-toggle" onclick="toggleUlPw(this)">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <span
                                    style="font-size:0.75rem;color:#f87171;margin-top:4px;display:block;">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Remember me --}}
                        <label class="ul-remember">
                            <input type="checkbox" wire:model="remember">
                            <span>@lang('word.remember_me')</span>
                        </label>

                        {{-- Submit --}}
                        <button type="submit" class="ul-btn" wire:loading.attr="disabled" wire:target="login">
                            <span wire:loading.remove wire:target="login">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                                    <polyline points="10 17 15 12 10 7" />
                                    <line x1="15" y1="12" x2="3" y2="12" />
                                </svg>
                                @lang('word.login')
                            </span>
                            <span style="display:none" wire:loading.inline-flex wire:target="login">
                                <span class="ul-dots"><span></span><span></span><span></span></span>
                                @lang('word.loading_2')
                            </span>
                        </button>

                    </div>

                    {{-- ── Footer ── --}}
                    <div class="ul-footer">
                        <a href="{{ route('userlregister') }}" class="ul-footer-link primary">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <line x1="19" y1="8" x2="19" y2="14" />
                                <line x1="22" y1="11" x2="16" y2="11" />
                            </svg>
                            @lang('word.sign_up')
                        </a>
                        <a href="{{ route('userForgotPassword') }}" class="ul-footer-link">
                            @lang('word.forgot_password')
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                    </div>
                </form>

            </div>
        </div>

        <script>
            function toggleUlPw(btn) {
                const inp = document.getElementById('ulPw');
                if (!inp) return;
                const show = inp.type === 'password';
                inp.type = show ? 'text' : 'password';
                btn.style.color = show ? '#b91c1c' : '#555';
            }
        </script>
    </div>
</div>

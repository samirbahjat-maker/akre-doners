
   <div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Mono:wght@500&display=swap');

        .ufp-wrap {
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

        .ufp-card {
            width: 100%;
            max-width: 420px;
            background: #161616;
            border: 1px solid #2a2a2a;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.03);
            animation: ufp-rise 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes ufp-rise {
            from {
                opacity: 0;
                transform: translateY(24px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .ufp-top {
            background: linear-gradient(135deg, #b91c1c 0%, #7f1d1d 100%);
            padding: 2rem 2rem 1.6rem;
            position: relative;
            overflow: hidden;
        }

        .ufp-top::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }

        .ufp-top::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: -20px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
        }

        .ufp-icon {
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

        .ufp-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
            margin: 0 0 0.3rem;
            letter-spacing: -0.3px;
        }

        .ufp-sub {
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.65);
            margin: 0;
            line-height: 1.5;
        }

        .ufp-steps {
            display: flex;
            gap: 6px;
            margin-top: 1.4rem;
        }

        .ufp-step {
            flex: 1;
            height: 3px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.2);
            transition: background 0.3s;
        }

        .ufp-step.active {
            background: #fff;
        }

        .ufp-body {
            padding: 1.8rem 2rem;
        }

        .ufp-alert {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            margin-bottom: 1.2rem;
            line-height: 1.5;
        }

        .ufp-alert.error {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .ufp-alert.success {
            background: rgba(22, 163, 74, 0.08);
            border: 1px solid rgba(22, 163, 74, 0.2);
            color: #4ade80;
        }

        .ufp-field {
            margin-bottom: 1.2rem;
        }

        .ufp-field label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #a1a1a1;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .ufp-field input {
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

        .ufp-field input:focus {
            border-color: #b91c1c;
            box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.15);
        }

        .ufp-field input::placeholder {
            color: #4a4a4a;
        }

        .ufp-hint {
            display: block;
            font-size: 0.75rem;
            color: #555;
            margin-top: 5px;
        }

        .ufp-error {
            font-size: 0.75rem;
            color: #f87171;
            margin-top: 4px;
            display: block;
        }

        .ufp-pw-wrap {
            position: relative;
        }

        .ufp-pw-wrap input {
            padding-right: 44px;
        }

        .ufp-pw-toggle {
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

        .ufp-pw-toggle:hover {
            color: #b91c1c;
        }

        .ufp-match {
            font-size: 0.75rem;
            margin-top: 5px;
            font-weight: 600;
        }

        .ufp-match.ok {
            color: #4ade80;
        }

        .ufp-match.bad {
            color: #f87171;
        }

        .ufp-code-input {
            text-align: center !important;
            font-family: 'DM Mono', monospace !important;
            font-size: 2rem !important;
            letter-spacing: 14px !important;
            font-weight: 500 !important;
            padding: 14px 14px 14px 28px !important;
        }

        .ufp-btn {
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
            margin-top: 0.4rem;
        }

        .ufp-btn:hover {
            opacity: 0.9;
            box-shadow: 0 6px 20px rgba(185, 28, 28, 0.4);
        }

        .ufp-btn:active {
            transform: scale(0.98);
        }

        .ufp-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .ufp-resend {
            text-align: center;
            margin-top: 1rem;
        }

        .ufp-resend button {
            background: none;
            border: none;
            color: #555;
            font-size: 0.8rem;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            text-decoration: underline;
            transition: color 0.2s;
        }

        .ufp-resend button:hover {
            color: #b91c1c;
        }

        .ufp-footer {
            padding: 1rem 2rem 1.4rem;
            border-top: 1px solid #1f1f1f;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ufp-footer-label {
            font-size: 0.8rem;
            color: #444;
        }

        .ufp-footer-link {
            font-size: 0.8rem;
            color: #b91c1c;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: gap 0.2s;
        }

        .ufp-footer-link:hover {
            gap: 7px;
        }

        .ufp-done {
            text-align: center;
            padding: 1rem 0 0.5rem;
        }

        .ufp-done-emoji {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .ufp-done h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #f5f5f5;
            margin: 0 0 0.5rem;
        }

        .ufp-done p {
            font-size: 0.84rem;
            color: #555;
            margin: 0 0 1.5rem;
            line-height: 1.6;
        }

        .ufp-dots span {
            display: inline-block;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: currentColor;
            margin: 0 2px;
            animation: ufp-bounce 1s infinite;
        }

        .ufp-dots span:nth-child(2) {
            animation-delay: 0.15s;
        }

        .ufp-dots span:nth-child(3) {
            animation-delay: 0.3s;
        }

        @keyframes ufp-bounce {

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

    <div class="ufp-wrap">
        <div class="ufp-card">

            {{-- ── Header ── --}}
            <div class="ufp-top">
                <div class="ufp-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="white">
                        <path d="M12 2C6 10 4 14 4 17a8 8 0 0 0 16 0c0-3-2-7-8-15z" />
                    </svg>
                </div>

                @if ($step === 'email')
                    <h1 class="ufp-title">@lang('word.forgot_password')</h1>
                    <p class="ufp-sub">@lang('word.text_9880_akre_blood_bank_management_system')</p>
                @elseif($step === 'code')
                    <h1 class="ufp-title">Enter Reset Code</h1>
                    <p class="ufp-sub">Check your email for the 6-digit code</p>
                @elseif($step === 'reset')
                    <h1 class="ufp-title">Set New Password</h1>
                    <p class="ufp-sub">Choose a strong password to protect your account</p>
                @else
                    <h1 class="ufp-title">All Done!</h1>
                    <p class="ufp-sub">Your password has been changed successfully</p>
                @endif

                <div class="ufp-steps">
                    <div class="ufp-step {{ in_array($step, ['email', 'code', 'reset', 'done']) ? 'active' : '' }}"></div>
                    <div class="ufp-step {{ in_array($step, ['code', 'reset', 'done']) ? 'active' : '' }}"></div>
                    <div class="ufp-step {{ in_array($step, ['reset', 'done']) ? 'active' : '' }}"></div>
                </div>
            </div>

            {{-- ── Body ── --}}
            <div class="ufp-body">

                @if (session('fp_success'))
                    <div class="ufp-alert success">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" style="flex-shrink:0;margin-top:1px">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                        {{ session('fp_success') }}
                    </div>
                @endif

                @if (session('fp_error'))
                    <div class="ufp-alert error">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" style="flex-shrink:0;margin-top:1px">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        {{ session('fp_error') }}
                    </div>
                @endif

                {{-- ══ STEP 1: Email ══ --}}
                @if ($step === 'email')
                    <form wire:submit.prevent="sendCode">
                        <div class="ufp-field">
                            <label>@lang('word.email_address')</label>
                            <input wire:model="email" type="email" placeholder="you@example.com" autocomplete="email">
                            <span class="ufp-hint">We'll send a 6-digit reset code to this email</span>
                            @error('email')
                                <div class="ul-alert error">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;margin-top:1px">
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line x1="12" y1="16" x2="12.01" y2="16" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="ufp-btn" wire:loading.attr="disabled" wire:target="sendCode">
                            <span wire:loading.remove wire:target="sendCode">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5">
                                    <line x1="22" y1="2" x2="11" y2="13" />
                                    <polygon points="22 2 15 22 11 13 2 9 22 2" />
                                </svg>
                                Send Reset Code
                            </span>
                            <span style="display:none" wire:loading.inline-flex wire:target="sendCode">
                                <span class="ufp-dots"><span></span><span></span><span></span></span>
                                Sending…
                            </span>
                        </button>
                    </form>

                    {{-- ══ STEP 2: Code ══ --}}
                @elseif($step === 'code')
                    <div class="ufp-field">
                        <label>6-Digit Reset Code</label>
                        <input wire:model="enteredCode" class="ufp-code-input" type="text" inputmode="numeric"
                            maxlength="6" placeholder="000000" autocomplete="one-time-code">
                        <span class="ufp-hint">
                            Sent to <strong style="color:#f5f5f5">{{ $email ?: session('fp_email') }}</strong>
                            · Expires in 15 minutes
                        </span>
                        @error('enteredCode')
                            <span class="ufp-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="button" class="ufp-btn" wire:click="verifyCode" wire:loading.attr="disabled"
                        wire:target="verifyCode">
                        <span wire:loading.remove wire:target="verifyCode">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            Verify Code
                        </span>
                        <span style="display:none" wire:loading.inline-flex wire:target="verifyCode">
                            <span class="ufp-dots"><span></span><span></span><span></span></span>
                            Verifying…
                        </span>
                    </button>

                    <div class="ufp-resend">
                        <button wire:click="resendCode">Didn't receive it? Send a new code</button>
                    </div>

                    {{-- ══ STEP 3: Reset ══ --}}
                @elseif($step === 'reset')
                    <form wire:submit.prevent="resetPassword">
                        <div class="ufp-field">
                            <label>@lang('word.new_password')</label>
                            <div class="ufp-pw-wrap">
                                <input type="password" wire:model.live="newPassword" id="ufpPw1"
                                    placeholder="••••••••">
                                <button type="button" class="ufp-pw-toggle" onclick="toggleUfpPw('ufpPw1',this)">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                            @error('newPassword')
                                <span class="ufp-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="ufp-field">
                            <label>@lang('word.confirm_new_password')</label>
                            <div class="ufp-pw-wrap">
                                <input type="password" wire:model.live="newPassword_confirmation" id="ufpPw2"
                                    placeholder="••••••••">
                                <button type="button" class="ufp-pw-toggle" onclick="toggleUfpPw('ufpPw2',this)">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                            @if ($newPassword_confirmation && $newPassword_confirmation === $newPassword)
                                <div class="ufp-match ok">✓ @lang('word.passwords_match')</div>
                            @elseif($newPassword_confirmation && $newPassword_confirmation !== $newPassword)
                                <div class="ufp-match bad">✗ @lang('word.passwords_not_match')</div>
                            @endif
                        </div>

                        <button type="submit" class="ufp-btn" wire:loading.attr="disabled"
                            wire:target="resetPassword">
                            <span wire:loading.remove wire:target="resetPassword">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5">
                                    <rect x="3" y="11" width="18" height="11" rx="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                Reset Password
                            </span>
                            <span style="display:none" wire:loading.inline-flex wire:target="resetPassword">
                                <span class="ufp-dots"><span></span><span></span><span></span></span>
                                Saving…
                            </span>
                        </button>
                    </form>

                    {{-- ══ DONE ══ --}}
                @else
                    <div class="ufp-done">
                        <span class="ufp-done-emoji">🎉</span>
                        <h3>Password Changed Successfully!</h3>
                        <p>You can now log in with your new password.</p>
                        <a href="{{ route('userlogin') }}" class="ufp-btn" style="text-decoration:none">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                                <polyline points="10 17 15 12 10 7" />
                                <line x1="15" y1="12" x2="3" y2="12" />
                            </svg>
                            Go to Login
                        </a>
                    </div>
                @endif

            </div>

            {{-- ── Footer ── --}}
            <div class="ufp-footer">
                <span class="ufp-footer-label">@lang('word.remember_now')</span>
                <a href="{{ route('userlogin') }}" class="ufp-footer-link">
                    @lang('word.back_to_login')
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

        </div>
    </div>

    <script>
        function toggleUfpPw(id, btn) {
            const inp = document.getElementById(id);
            if (!inp) return;
            const show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            btn.style.color = show ? '#b91c1c' : '#555';
        }
    </script>
</div>



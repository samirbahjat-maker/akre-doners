
    <div>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Mulish:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        .lg-wrap {
            font-family: var(--p-font-body, 'Mulish', sans-serif);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            transition: background-color 0.3s, color 0.3s;
        }

        .lg-card {
            width: 100%;
            max-width: 420px;
            background-color: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
            overflow: hidden;
            animation: fadeUp 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
            transition: background-color 0.3s, border-color 0.3s, box-shadow 0.3s;
        }

        [data-bs-theme="dark"] .lg-card {
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }

        @keyframes fadeUp {
            from { opacity:0; transform: translateY(24px) scale(0.98); }
            to   { opacity:1; transform: translateY(0) scale(1); }
        }

        .lg-band {
            height: 5px;
            background: linear-gradient(90deg, #7f1d1d, #b91c1c, #dc2626, #991b1b);
            background-size: 200% auto;
            animation: bandShimmer 3s linear infinite;
        }

        @keyframes bandShimmer {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .lg-logo-area {
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid var(--bs-border-color);
            transition: border-color 0.3s;
        }

        .lg-logo-icon {
            width: 56px;
            height: 56px;
            background: rgba(185,28,28,0.12);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #b91c1c;
            margin-bottom: 1rem;
            animation: iconPop 0.6s cubic-bezier(0.34,1.56,0.64,1) 0.2s both;
        }

        [data-bs-theme="dark"] .lg-logo-icon {
            background: rgba(239,68,68,0.15);
            color: #ef4444;
        }

        @keyframes iconPop {
            from { opacity:0; transform: scale(0.5); }
            to   { opacity:1; transform: scale(1); }
        }

        .lg-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--bs-body-color);
            margin: 0 0 4px;
        }

        .lg-sub {
            font-size: 0.8rem;
            color: var(--bs-secondary-color);
            margin: 0;
        }

        .lg-body { padding: 1.75rem 2rem; }

        .lg-alert {
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.82rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.2);
            color: #ef4444;
            animation: fadeUp 0.3s ease both;
        }

        .lg-field { margin-bottom: 1.25rem; }

        .lg-field label {
            display: block;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--bs-secondary-color);
            margin-bottom: 7px;
        }

        .lg-field input {
            width: 100%;
            background-color: var(--bs-tertiary-bg);
            border: 1.5px solid var(--bs-border-color);
            border-radius: 10px;
            padding: 11px 14px;
            font-family: 'Mulish', sans-serif;
            font-size: 0.9rem;
            color: var(--bs-body-color);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.3s, color 0.3s;
            box-sizing: border-box;
        }

        .lg-field input:focus {
            border-color: #b91c1c;
            box-shadow: 0 0 0 3px rgba(185,28,28,0.15);
        }

        [data-bs-theme="dark"] .lg-field input:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,0.15);
        }

        .lg-field input::placeholder { color: var(--bs-secondary-color); opacity: 0.5; }

        .lg-hint {
            font-size: 0.72rem;
            color: var(--bs-secondary-color);
            margin-top: 5px;
            display: block;
        }

        .lg-pw-group { position: relative; }
        .lg-pw-group input { padding-right: 44px; }

        .lg-pw-toggle {
            position: absolute;
            right: 11px; top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--bs-secondary-color);
            cursor: pointer;
            padding: 4px;
            transition: color 0.2s;
        }

        .lg-pw-toggle:hover { color: #b91c1c; }
        [data-bs-theme="dark"] .lg-pw-toggle:hover { color: #ef4444; }

        .lg-check {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 1.5rem;
        }

        .lg-check input[type=checkbox] {
            width: 16px; height: 16px;
            accent-color: #b91c1c;
            cursor: pointer;
            flex-shrink: 0;
        }

        .lg-check label {
            font-size: 0.83rem;
            color: var(--bs-secondary-color);
            cursor: pointer;
        }

        .lg-submit {
            width: 100%;
            background: #b91c1c;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-family: 'Mulish', sans-serif;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: opacity 0.2s, transform 0.15s;
            text-decoration: none;
        }

        [data-bs-theme="dark"] .lg-submit { background: #ef4444; }

        .lg-submit:hover:not(:disabled) { opacity: 0.88; transform: translateY(-1px); }

        .lg-submit:disabled {
            background: linear-gradient(90deg, #b91c1c, #f87171, #b91c1c);
            background-size: 200% auto;
            animation: bandShimmer 1.2s linear infinite;
            cursor: not-allowed;
            transform: none;
        }

        .lg-dots { display: inline-flex; gap: 4px; align-items: center; }

        .lg-dots span {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: #fff;
            animation: dotBounce 0.7s infinite ease-in-out;
        }

        .lg-dots span:nth-child(1) { animation-delay: 0s; }
        .lg-dots span:nth-child(2) { animation-delay: 0.15s; }
        .lg-dots span:nth-child(3) { animation-delay: 0.3s; }

        @keyframes dotBounce {
            0%, 80%, 100% { transform: translateY(0); opacity: .6; }
            40%            { transform: translateY(-5px); opacity: 1; }
        }

        .lg-footer {
            padding: 1.1rem 2rem 1.5rem;
            border-top: 1px solid var(--bs-border-color);
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: border-color 0.3s;
        }

        .lg-footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .lg-footer-label {
            font-size: 0.78rem;
            color: var(--bs-secondary-color);
        }

        .lg-footer-link {
            font-size: 0.82rem;
            font-weight: 700;
            color: #b91c1c;
            text-decoration: none;
            font-family: 'Syne', sans-serif;
            transition: opacity 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        [data-bs-theme="dark"] .lg-footer-link { color: #ef4444; }
        .lg-footer-link:hover { opacity: 0.75; }
    </style>

    <div class="lg-wrap">
        <div class="lg-card">

            <div class="lg-band"></div>

            <div class="lg-logo-area">
                <div class="lg-logo-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6 10 4 14 4 17a8 8 0 0 0 16 0c0-3-2-7-8-15z"/>
                    </svg>
                </div>
                <h1 class="lg-title">@lang('word.login')</h1>
                <p class="lg-sub">@lang('word.text_9880_akre_blood_bank_management_system')</p>
            </div>

            <div class="lg-body">
                <form wire:submit.prevent="login">

                    @if($errors->any())
                        <div class="lg-alert">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            <div>
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="lg-field">
                        <label>@lang('word.email_address')</label>
                        <input wire:model="email" type="email"
                               placeholder="admin@example.com" autocomplete="email"
                               style="{{ $errors->has('email') ? 'border-color:#ef4444;' : '' }}">
                        <span class="lg-hint">@lang('word.we_ll_never_share_your_email_with_anyone_else')</span>
                    </div>

                    <div class="lg-field">
                        <label>@lang('word.password')</label>
                        <div class="lg-pw-group">
                            <input type="password" wire:model="password"
                                   id="lgPw" placeholder="••••••••" autocomplete="current-password"
                                   style="{{ $errors->has('password') ? 'border-color:#ef4444;' : '' }}">
                            <button type="button" class="lg-pw-toggle" onclick="toggleLgPw(this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="lg-check">
                        <input type="checkbox" wire:model="remember" id="rememberMe">
                        <label for="rememberMe">@lang('word.remember_me')</label>
                    </div>

                    <button type="submit" class="lg-submit"
                            wire:loading.attr="disabled" wire:target="login">
                        <span wire:loading.remove wire:target="login">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right:5px">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                <polyline points="10 17 15 12 10 7"/>
                                <line x1="15" y1="12" x2="3" y2="12"/>
                            </svg>
                            @lang('word.login')
                        </span>
                        <span style="display:none" wire:loading.inline-flex wire:target="login" class="align-items-center gap-2">
                            <span class="lg-dots"><span></span><span></span><span></span></span>
                            @lang('word.loading_2')
                        </span>
                    </button>

                </form>
            </div>

            <div class="lg-footer">
                <div class="lg-footer-row">
                    <span class="lg-footer-label">@lang('word.dont_have_an_account')</span>
                    <a href="{{ route('adminregister') }}" class="lg-footer-link">
                        @lang('word.sign_up')
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
                <div class="lg-footer-row">
                    <span class="lg-footer-label">@lang('word.forgot_password')</span>
                    <a href="{{ route('admin.forgot-password') }}" class="lg-footer-link">
                        @lang('word.reset_password')
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleLgPw(btn) {
            const inp = document.getElementById('lgPw');
            if (!inp) return;
            const show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            btn.style.color = show ? '#b91c1c' : '';
        }
    </script>
</div>


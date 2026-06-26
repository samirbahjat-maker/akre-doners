<div>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ct-bg:       #f7f5f2;
            --ct-surface:  #ffffff;
            --ct-border:   #e8e4de;
            --ct-text:     #1a1a1a;
            --ct-muted:    #6b6760;
            --ct-red:      #b91c1c;
            --ct-red-dim:  rgba(185,28,28,0.08);
            --ct-red-glow: rgba(185,28,28,0.15);
            --ct-input-bg: #faf9f7;
            --ct-shadow:   0 2px 8px rgba(0,0,0,0.06), 0 8px 32px rgba(0,0,0,0.05);
        }
        [data-bs-theme="dark"] {
            --ct-bg:       #0f0f10;
            --ct-surface:  #1a1a1c;
            --ct-border:   #2a2a2e;
            --ct-text:     #f0f0f0;
            --ct-muted:    #7a7a82;
            --ct-red:      #ef4444;
            --ct-red-dim:  rgba(239,68,68,0.08);
            --ct-red-glow: rgba(239,68,68,0.12);
            --ct-input-bg: #111114;
            --ct-shadow:   0 2px 8px rgba(0,0,0,0.3), 0 8px 32px rgba(0,0,0,0.25);
        }

        .ct-wrap {
            font-family: 'DM Sans', sans-serif;
            background: var(--ct-bg);
            min-height: 100vh;
            padding: 3rem 1rem;
            color: var(--ct-text);
        }

        .ct-inner {
            max-width: 960px;
            margin: 0 auto;
        }

        /* ── Hero ── */
        .ct-hero {
            text-align: center;
            margin-bottom: 3rem;
        }
        .ct-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--ct-red-dim);
            border: 1px solid var(--ct-red-glow);
            color: var(--ct-red);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 1rem;
        }
        .ct-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 5vw, 3rem);
            font-weight: 700;
            color: var(--ct-text);
            margin: 0 0 0.75rem;
            line-height: 1.2;
        }
        .ct-hero p {
            font-size: 1rem;
            color: var(--ct-muted);
            max-width: 480px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ── Layout ── */
        .ct-layout {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 1.5rem;
            align-items: start;
        }
        @media(max-width: 700px) {
            .ct-layout { grid-template-columns: 1fr; }
        }

        /* ── Info panel ── */
        .ct-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .ct-info-card {
            background: var(--ct-surface);
            border: 1px solid var(--ct-border);
            border-radius: 14px;
            padding: 1.25rem;
            box-shadow: var(--ct-shadow);
            display: flex;
            align-items: flex-start;
            gap: 12px;
            transition: border-color 0.2s;
        }
        .ct-info-card:hover { border-color: var(--ct-red-glow); }

        .ct-info-icon {
            width: 40px; height: 40px;
            background: var(--ct-red-dim);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--ct-red);
            flex-shrink: 0;
            font-size: 1.1rem;
        }
        .ct-info-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--ct-muted);
            margin-bottom: 3px;
        }
        .ct-info-value {
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--ct-text);
            line-height: 1.5;
        }

        /* ── Form card ── */
        .ct-form-card {
            background: var(--ct-surface);
            border: 1px solid var(--ct-border);
            border-radius: 16px;
            box-shadow: var(--ct-shadow);
            overflow: hidden;
        }

        .ct-form-top {
            height: 5px;
            background: linear-gradient(90deg, #7f1d1d, #b91c1c, #dc2626, #991b1b);
            background-size: 200% auto;
            animation: ctShimmer 3s linear infinite;
        }
        @keyframes ctShimmer {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .ct-form-body { padding: 1.75rem 2rem; }
        @media(max-width: 480px) { .ct-form-body { padding: 1.25rem; } }

        /* ── Fields ── */
        .ct-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 1.25rem; }
        @media(max-width: 560px) { .ct-grid { grid-template-columns: 1fr; } }

        .ct-field { margin-bottom: 1.2rem; }
        .ct-field label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--ct-muted);
            margin-bottom: 7px;
        }
        .ct-field input,
        .ct-field textarea {
            width: 100%;
            background: var(--ct-input-bg);
            border: 1.5px solid var(--ct-border);
            border-radius: 10px;
            padding: 10px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem;
            color: var(--ct-text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
            resize: vertical;
        }
        .ct-field input:focus,
        .ct-field textarea:focus {
            border-color: var(--ct-red);
            box-shadow: 0 0 0 3px var(--ct-red-dim);
        }
        .ct-field input::placeholder,
        .ct-field textarea::placeholder { color: var(--ct-muted); opacity: 0.6; }
        .ct-field .ct-err {
            font-size: 0.75rem;
            color: #ef4444;
            margin-top: 5px;
            display: block;
        }

        /* ── Submit ── */
        .ct-submit {
            width: 100%;
            padding: 12px;
            background: var(--ct-red);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: opacity 0.2s, transform 0.15s;
            box-shadow: 0 4px 16px var(--ct-red-glow);
            margin-top: 0.5rem;
        }
        .ct-submit:hover:not(:disabled) { opacity: 0.88; transform: translateY(-1px); }
        .ct-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        .ct-dots { display: inline-flex; gap: 4px; align-items: center; }
        .ct-dots span {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: #fff;
            animation: ctBounce 0.7s infinite ease-in-out;
        }
        .ct-dots span:nth-child(2) { animation-delay: 0.15s; }
        .ct-dots span:nth-child(3) { animation-delay: 0.3s; }
        @keyframes ctBounce {
            0%,80%,100% { transform:translateY(0); opacity:.6; }
            40%          { transform:translateY(-5px); opacity:1; }
        }
    </style>

    <div class="ct-wrap">
        <div class="ct-inner">

            {{-- Hero --}}
            <div class="ct-hero">
                <div class="ct-hero-badge">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                    @lang('word.contact_us')
                </div>
                <h1>@lang('word.get_in_touch')</h1>
                <p>@lang('word.contact_sub')</p>
            </div>

            {{-- Layout --}}
            <div class="ct-layout">

                {{-- Info panel --}}
                <div class="ct-info">
                    <div class="ct-info-card">
                        <div class="ct-info-icon">📍</div>
                        <div>
                            <div class="ct-info-label">@lang('word.address')</div>
                            <div class="ct-info-value">{{ \App\Models\settings_table::get('contact_address', __('word.contact_address')) }}</div>
                        </div>
                    </div>
                    <div class="ct-info-card">
                        <div class="ct-info-icon">📞</div>
                        <div>
                            <div class="ct-info-label">@lang('word.phone')</div>
                            <div class="ct-info-value">{{ \App\Models\settings_table::get('contact_phone', __('word.contact_phone')) }}</div>
                        </div>
                    </div>
                    <div class="ct-info-card">
                        <div class="ct-info-icon">✉️</div>
                        <div>
                            <div class="ct-info-label">@lang('word.email_address')</div>
                            <div class="ct-info-value">{{ \App\Models\settings_table::get('contact_email', __('word.contact_email')) }}</div>
                        </div>
                    </div>
                    <div class="ct-info-card">
                        <div class="ct-info-icon">🕐</div>
                        <div>
                            <div class="ct-info-label">@lang('word.working_hours')</div>
                            <div class="ct-info-value">{{ \App\Models\settings_table::get('contact_hours', __('word.contact_hours')) }}</div>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <div class="ct-form-card">
                    <div class="ct-form-top"></div>
                    <div class="ct-form-body">
                        <form wire:submit.prevent="send">

                            <div class="ct-grid">
                                <div class="ct-field">
                                    <label>@lang('word.full_name')</label>
                                    <input type="text" wire:model="name"
                                        placeholder="{{ __('word.your_name') }}">
                                    @error('name') <span class="ct-err">{{ $message }}</span> @enderror
                                </div>
                                <div class="ct-field">
                                    <label>@lang('word.email_address')</label>
                                    <input type="email" wire:model="email"
                                        placeholder="you@example.com">
                                    @error('email') <span class="ct-err">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="ct-field">
                                <label>@lang('word.subject')</label>
                                <input type="text" wire:model="subject"
                                    placeholder="{{ __('word.subject_placeholder') }}">
                                @error('subject') <span class="ct-err">{{ $message }}</span> @enderror
                            </div>

                            <div class="ct-field">
                                <label>@lang('word.message')</label>
                                <textarea wire:model="message" rows="5"
                                    placeholder="{{ __('word.message_placeholder') }}"></textarea>
                                @error('message') <span class="ct-err">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit" class="ct-submit"
                                wire:loading.attr="disabled"
                                wire:target="send">
                                <span wire:loading.remove wire:target="send">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="margin-right:4px">
                                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                                    </svg>
                                    @lang('word.send_message')
                                </span>
                                <span style="display:none" wire:loading.inline-flex wire:target="send" class="align-items-center gap-2">
                                    <span class="ct-dots"><span></span><span></span><span></span></span>
                                    @lang('word.sending')
                                </span>
                            </button>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
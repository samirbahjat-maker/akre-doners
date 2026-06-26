<div>
    @php
        $userimage = $user->img_path ? 'storage/' . $user->img_path : 'cars/default.jpg';
    @endphp

    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Mulish:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --p-bg: #f6f4f1; --p-surface: #ffffff; --p-surface2: #f0ede8; --p-border: #e5e0d8;
            --p-text: #18181b; --p-muted: #78716c; --p-red: #b91c1c; --p-red-soft: #fef2f2;
            --p-red-dim: rgba(185,28,28,0.12); --p-input-bg: #faf9f7;
            --p-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.05);
            --p-shadow-lg: 0 8px 32px rgba(0,0,0,0.10); --p-radius: 16px;
            --p-font-head: 'Syne', sans-serif; --p-font-body: 'Mulish', sans-serif;
        }
        [data-bs-theme="dark"] {
            --p-bg: #0c0c0d; --p-surface: #18181b; --p-surface2: #1f1f23; --p-border: #27272a;
            --p-text: #f4f4f5; --p-muted: #71717a; --p-red: #ef4444; --p-red-soft: rgba(239,68,68,0.08);
            --p-red-dim: rgba(239,68,68,0.15); --p-input-bg: #111113;
            --p-shadow: 0 1px 3px rgba(0,0,0,0.3), 0 4px 16px rgba(0,0,0,0.25);
            --p-shadow-lg: 0 8px 32px rgba(0,0,0,0.4);
        }
        .pf { font-family: var(--p-font-body); background: var(--p-bg); min-height: 100vh; padding: 2rem 1rem 4rem; color: var(--p-text); transition: background 0.3s, color 0.3s; }
        .pf-cover { max-width: 820px; margin: 0 auto 1.25rem; border-radius: var(--p-radius); overflow: hidden; background: var(--p-surface); box-shadow: var(--p-shadow-lg); }
        .pf-cover-band { height: 130px; background: linear-gradient(120deg, #7f1d1d 0%, #b91c1c 45%, #dc2626 75%, #991b1b 100%); position: relative; overflow: hidden; }
        .pf-cover-band::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(255,255,255,0.03) 20px, rgba(255,255,255,0.03) 40px); }
        .pf-cover-band::after { content: attr(data-blood); font-family: var(--p-font-head); font-size: 9rem; font-weight: 800; color: rgba(255,255,255,0.07); position: absolute; right: 1.5rem; top: -1.5rem; line-height: 1; pointer-events: none; letter-spacing: -4px; }
        .pf-cover-body { padding: 0 1.75rem 1.75rem; }
        .pf-avatar-row { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem; }
        .pf-avatar-group { display: flex; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
        .pf-avatar { width: 96px; height: 96px; border-radius: 50%; border: 4px solid var(--p-surface); object-fit: cover; margin-top: -48px; box-shadow: var(--p-shadow); flex-shrink: 0; }
        .pf-name-block { flex: 1; padding-top: 0.5rem; min-width: 160px; }
        .pf-name { font-family: var(--p-font-head); font-size: 1.45rem; font-weight: 700; color: var(--p-text); margin: 0 0 2px; line-height: 1.2; }
        .pf-email { font-size: 0.82rem; color: var(--p-muted); margin: 0; }
        .pf-blood-pill { background: var(--p-red); color: #fff; font-family: var(--p-font-head); font-weight: 700; font-size: 0.83rem; padding: 4px 13px; border-radius: 30px; display: inline-flex; align-items: center; gap: 5px; margin-top: 8px; }
        .pf-edit-btn { background: var(--p-surface2); color: var(--p-text); border: 1.5px solid var(--p-border); border-radius: 10px; padding: 9px 20px; font-family: var(--p-font-body); font-size: 0.83rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; white-space: nowrap; align-self: center; }
        .pf-edit-btn:hover { background: var(--p-red); color: #fff; border-color: var(--p-red); }
        .pf-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 1px; background: var(--p-border); border-radius: 12px; overflow: hidden; }
        .pf-stat { background: var(--p-surface2); padding: 14px 16px; text-align: center; }
        .pf-stat-num { font-family: var(--p-font-head); font-size: 1.35rem; font-weight: 700; color: var(--p-red); display: block; line-height: 1.2; }
        .pf-stat-lbl { font-size: 0.68rem; color: var(--p-muted); text-transform: uppercase; letter-spacing: 0.07em; font-weight: 600; }
        .pf-grid { max-width: 820px; margin: 0 auto 1.25rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        @media(max-width:580px) { .pf-grid { grid-template-columns: 1fr; } }
        .pf-card { background: var(--p-surface); border-radius: var(--p-radius); box-shadow: var(--p-shadow); overflow: hidden; }
        .pf-card-head { padding: 1rem 1.4rem 0.6rem; font-family: var(--p-font-head); font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--p-muted); border-bottom: 1px solid var(--p-border); }
        .pf-card-body { padding: 0.4rem 0; }
        .pf-row { display: flex; justify-content: space-between; align-items: center; padding: 0.7rem 1.4rem; border-bottom: 1px solid var(--p-border); gap: 1rem; }
        .pf-row:last-child { border-bottom: none; }
        .pf-row-label { font-size: 0.78rem; color: var(--p-muted); flex-shrink: 0; }
        .pf-row-value { font-size: 0.85rem; font-weight: 600; color: var(--p-text); text-align: right; }
        .pf-row-edit { background: none; border: none; color: var(--p-muted); cursor: pointer; padding: 3px 6px; border-radius: 6px; font-size: 0.75rem; transition: all 0.15s; flex-shrink: 0; }
        .pf-row-edit:hover { background: var(--p-surface2); color: var(--p-red); }
        .pf-panel { max-width: 820px; margin: 0 auto 2rem; background: var(--p-surface); border-radius: var(--p-radius); box-shadow: var(--p-shadow-lg); overflow: hidden; }
        .pf-tabs { display: flex; background: var(--p-surface2); border-bottom: 1px solid var(--p-border); }
        .pf-tab { flex: 1; padding: 13px 10px; background: none; border: none; border-bottom: 2.5px solid transparent; margin-bottom: -1px; font-family: var(--p-font-body); font-size: 0.82rem; font-weight: 600; color: var(--p-muted); cursor: pointer; transition: all 0.2s; }
        .pf-tab:hover { color: var(--p-text); }
        .pf-tab.active { color: var(--p-red); border-bottom-color: var(--p-red); }
        .pf-tab.tab-danger.active { color: #ef4444; border-bottom-color: #ef4444; }
        .pf-panel-body { padding: 2rem; }
        .pf-field { margin-bottom: 1.25rem; }
        .pf-field label { display: block; font-size: 0.73rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em; color: var(--p-muted); margin-bottom: 7px; }
        .pf-field input, .pf-field select { width: 100%; background: var(--p-input-bg); border: 1.5px solid var(--p-border); border-radius: 10px; padding: 10px 14px; font-family: var(--p-font-body); font-size: 0.88rem; color: var(--p-text); outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
        .pf-field input:focus, .pf-field select:focus { border-color: var(--p-red); box-shadow: 0 0 0 3px var(--p-red-dim); }
        .pf-field .err { font-size: 0.75rem; color: #ef4444; margin-top: 5px; display: block; }
        .pf-fg { display: grid; grid-template-columns: 1fr 1fr; gap: 0 1.25rem; }
        @media(max-width:480px) { .pf-fg { grid-template-columns: 1fr; } }
        .pf-btn-primary { background: var(--p-red); color: #fff; border: none; border-radius: 10px; padding: 11px 28px; font-family: var(--p-font-body); font-size: 0.88rem; font-weight: 700; cursor: pointer; transition: opacity 0.2s, transform 0.15s; }
        .pf-btn-primary:hover { opacity: 0.88; transform: translateY(-1px); }
        .pf-btn-primary:disabled { opacity: 0.45; cursor: not-allowed; transform: none; }
        .pf-btn-ghost { background: var(--p-surface2); color: var(--p-text); border: 1.5px solid var(--p-border); border-radius: 10px; padding: 10px 24px; font-family: var(--p-font-body); font-size: 0.88rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .pf-btn-ghost:hover { background: var(--p-border); }
        .pf-btn-danger { background: transparent; color: #ef4444; border: 1.5px solid #ef4444; border-radius: 10px; padding: 10px 24px; font-family: var(--p-font-body); font-size: 0.88rem; font-weight: 700; cursor: pointer; transition: all 0.2s; }
        .pf-btn-danger:hover { background: #ef4444; color: #fff; }
        .pf-upload-box { border: 2px dashed var(--p-border); border-radius: 12px; padding: 1.5rem; text-align: center; cursor: pointer; transition: border-color 0.2s, background 0.3s; }
        .pf-upload-box:hover { border-color: var(--p-red); background: var(--p-surface2); }
        .pf-upload-box img { width: 72px; height: 72px; border-radius: 50%; object-fit: cover; margin: 0 auto 10px; display: block; box-shadow: var(--p-shadow); }
        .pf-upload-box p { font-size: 0.8rem; color: var(--p-muted); margin: 0; }
        .pf-danger-zone { background: var(--p-red-soft); border: 1.5px solid rgba(185,28,28,0.2); border-radius: 12px; padding: 1.5rem; }
        [data-bs-theme="dark"] .pf-danger-zone { border-color: rgba(239,68,68,0.25); }
        .pf-danger-zone p { font-size: 0.85rem; color: var(--p-muted); line-height: 1.65; margin-bottom: 1.2rem; }
        .pf-toggle { display: flex; border-radius: 10px; overflow: hidden; border: 1.5px solid var(--p-border); width: fit-content; }
        .pf-toggle-btn { padding: 8px 20px; font-family: var(--p-font-body); font-size: 0.82rem; font-weight: 700; border: none; cursor: pointer; background: var(--p-surface2); color: var(--p-muted); transition: all 0.2s; }
        .pf-toggle-btn + .pf-toggle-btn { border-left: 1.5px solid var(--p-border); }
        .pf-toggle-btn.active-green { background: #047857; color: #fff; }
        .pf-toggle-btn.active-red { background: var(--p-red); color: #fff; }

        /* Banners */
        .pf-top10-banner { max-width: 820px; margin: 0 auto 1.5rem; border-radius: var(--p-radius); overflow: hidden; position: relative; background: linear-gradient(135deg,#7f1d1d 0%,#b91c1c 40%,#dc2626 70%,#7f1d1d 100%); background-size: 200% 200%; animation: gradientShift 4s ease infinite, bannerEntrance 0.6s cubic-bezier(0.34,1.56,0.64,1) both; box-shadow: 0 8px 40px rgba(185,28,28,0.45); }
        .pf-ready-banner { max-width: 820px; margin: 0 auto 1.5rem; border-radius: var(--p-radius); overflow: hidden; position: relative; background: linear-gradient(135deg,#064e3b 0%,#065f46 40%,#047857 70%,#064e3b 100%); background-size: 200% 200%; animation: readyGradient 5s ease infinite, bannerEntrance 0.6s cubic-bezier(0.34,1.56,0.64,1) both; box-shadow: 0 8px 40px rgba(4,120,87,0.4); }
        @keyframes gradientShift { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        @keyframes readyGradient  { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        @keyframes bannerEntrance { from{opacity:0;transform:translateY(-20px) scale(0.97)} to{opacity:1;transform:translateY(0) scale(1)} }
        .pf-top10-inner, .pf-ready-inner { padding: 1.4rem 1.75rem 1.2rem; position: relative; z-index: 1; }
        .pf-top10-confetti { position: absolute; inset: 0; pointer-events: none; overflow: hidden; z-index: 0; }
        .confetti-piece { position: absolute; width: 8px; height: 8px; border-radius: 2px; opacity: 0; animation: confettiFall linear infinite; }
        @keyframes confettiFall { 0%{opacity:1;transform:translateY(-10px) rotate(0deg)} 100%{opacity:0;transform:translateY(140px) rotate(720deg)} }
        .pf-top10-content, .pf-ready-content { display: flex; align-items: center; gap: 1rem; position: relative; z-index: 1; }
        .pf-top10-trophy { font-size: 2.8rem; animation: trophyBounce 1.5s ease-in-out infinite; flex-shrink: 0; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3)); }
        @keyframes trophyBounce { 0%,100%{transform:translateY(0) rotate(-5deg)} 50%{transform:translateY(-6px) rotate(5deg)} }
        .pf-top10-text, .pf-ready-text { flex: 1; }
        .pf-top10-title { font-family: var(--p-font-head); font-size: 1.3rem; font-weight: 800; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.3); margin-bottom: 3px; }
        .pf-ready-title { font-family: var(--p-font-head); font-size: 1.25rem; font-weight: 800; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.3); margin-bottom: 3px; }
        .pf-top10-sub, .pf-ready-sub { font-size: 0.84rem; color: rgba(255,255,255,0.82); line-height: 1.5; }
        .pf-top10-sub strong { color: #ffd700; } .pf-ready-sub strong { color: #6ee7b7; }
        .pf-top10-close, .pf-ready-close { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25); color: #fff; border-radius: 8px; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 0.75rem; flex-shrink: 0; transition: background 0.2s; }
        .pf-top10-close:hover, .pf-ready-close:hover { background: rgba(255,255,255,0.28); }
        .pf-top10-badges, .pf-ready-badges { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 1rem; position: relative; z-index: 1; }
        .pf-top10-badge, .pf-ready-badge { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25); color: #fff; border-radius: 20px; padding: 4px 13px; font-size: 0.75rem; font-weight: 700; font-family: var(--p-font-head); backdrop-filter: blur(4px); animation: badgePop 0.4s cubic-bezier(0.34,1.56,0.64,1) both; }
        .pf-top10-badge:nth-child(1),.pf-ready-badge:nth-child(1){animation-delay:.3s}
        .pf-top10-badge:nth-child(2),.pf-ready-badge:nth-child(2){animation-delay:.45s}
        .pf-top10-badge:nth-child(3),.pf-ready-badge:nth-child(3){animation-delay:.6s}
        @keyframes badgePop { from{opacity:0;transform:scale(0.5)} to{opacity:1;transform:scale(1)} }
        .pf-ready-pulse { position: relative; flex-shrink: 0; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; }
        .pf-ready-pulse::before, .pf-ready-pulse::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: rgba(52,211,153,0.3); animation: pulseRing 2s ease-out infinite; }
        .pf-ready-pulse::after { animation-delay: 0.6s; }
        @keyframes pulseRing { 0%{transform:scale(0.7);opacity:0.8} 100%{transform:scale(1.6);opacity:0} }
        .pf-ready-icon { font-size: 2rem; position: relative; z-index: 1; animation: heartbeat 1.4s ease-in-out infinite; }
        @keyframes heartbeat { 0%,100%{transform:scale(1)} 14%{transform:scale(1.15)} 28%{transform:scale(1)} 42%{transform:scale(1.1)} 70%{transform:scale(1)} }

        /* Modal */
        .pf-modal .modal-content { background: var(--p-surface)!important; border: 1px solid var(--p-border)!important; border-radius: 18px!important; box-shadow: var(--p-shadow-lg)!important; color: var(--p-text)!important; }
        .pf-modal .modal-header { background: var(--p-surface2)!important; border-bottom: 1px solid var(--p-border)!important; border-radius: 17px 17px 0 0!important; padding: 1.2rem 1.5rem!important; }
        .pf-modal .modal-title { font-family: var(--p-font-head)!important; font-size: 1rem!important; font-weight: 700!important; color: var(--p-text)!important; display: flex; align-items: center; gap: 8px; }
        .pf-modal .modal-body { padding: 1.5rem!important; background: var(--p-surface)!important; }
        .pf-modal .modal-footer { background: var(--p-surface2)!important; border-top: 1px solid var(--p-border)!important; padding: 1rem 1.5rem!important; gap: 8px!important; border-radius: 0 0 17px 17px!important; }
        .pf-modal .modal-body p { font-size: 0.83rem; color: var(--p-muted); margin-bottom: 1rem; line-height: 1.6; }
        [data-bs-theme="dark"] .pf-modal .btn-close { filter: invert(1) grayscale(1); }
    </style>

    <div class="pf">

        {{-- ── Top Donor Banner ── --}}
        @if ($isTopDonor)
            <div class="pf-top10-banner" id="top10Banner">
                <div class="pf-top10-inner">
                    <div class="pf-top10-confetti" id="confettiContainer"></div>
                    <div class="pf-top10-content">
                        <div class="pf-top10-trophy">🏆</div>
                        <div class="pf-top10-text">
                            <div class="pf-top10-title">@lang('word.top_donor')</div>
                            <div class="pf-top10-sub">@lang('word.you_rank') <strong>#{{ $userRank }}</strong> @lang('word.out_of_all_donors_thank_you_for_saving_lives')</div>
                        </div>
                        <button class="pf-top10-close" onclick="document.getElementById('top10Banner').style.display='none'">✕</button>
                    </div>
                    <div class="pf-top10-badges">
                        <span class="pf-top10-badge">⭐ @lang('word.elite_donor')</span>
                        <span class="pf-top10-badge">💉 {{ $donationcount }} @lang('word.donations')</span>
                        <span class="pf-top10-badge">🥇 @lang('word.top') {{ $userRank <= 3 ? $userRank : '10' }}</span>
                    </div>
                </div>
            </div>
            <script>
                (function(){const c=document.getElementById('confettiContainer');if(!c)return;const colors=['#ffd700','#fff','#ffa07a','#ff6b6b','#ffeaa7','#fdcb6e'];for(let i=0;i<28;i++){const el=document.createElement('div');el.className='confetti-piece';el.style.cssText=`left:${Math.random()*100}%;top:${Math.random()*30}%;background:${colors[Math.floor(Math.random()*colors.length)]};width:${5+Math.random()*6}px;height:${5+Math.random()*6}px;border-radius:${Math.random()>.5?'50%':'2px'};animation-duration:${2+Math.random()*3}s;animation-delay:${Math.random()*3}s;`;c.appendChild(el);}})();
            </script>
        @endif

        {{-- ── Donation / first-time banners ── --}}
        @if (!$nextdonation && $donationcount > 0)
            <div class="pf-ready-banner" id="readyBanner">
                <div class="pf-ready-inner">
                    <div class="pf-ready-content">
                        <div class="pf-ready-pulse"><span class="pf-ready-icon">💉</span></div>
                        <div class="pf-ready-text">
                            <div class="pf-ready-title">@lang('word.you_are_ready_to_donate')</div>
                            <div class="pf-ready-sub">@lang('word.text_90_days_have_passed_since_your_last_donation_on') <strong>{{ $lastdonation }}</strong> @lang('word.you_re_eligible_again_today')</div>
                        </div>
                        <button class="pf-ready-close" onclick="document.getElementById('readyBanner').style.display='none'">✕</button>
                    </div>
                    <div class="pf-ready-badges">
                        <span class="pf-ready-badge">✅ @lang('word.eligible_now')</span>
                        <span class="pf-ready-badge">💉 {{ $donationcount }} @lang('word.past_donations')</span>
                        <span class="pf-ready-badge">🩸 {{ $user->blood_type }} @lang('word.blood_type')</span>
                    </div>
                </div>
            </div>
        @elseif ($donationcount === 0)
            <div class="pf-ready-banner" id="readyBanner">
                <div class="pf-ready-inner">
                    <div class="pf-ready-content">
                        <div class="pf-ready-pulse"><span class="pf-ready-icon">🩸</span></div>
                        <div class="pf-ready-text">
                            <div class="pf-ready-title">@lang('word.make_your_first_donation')</div>
                            <div class="pf-ready-sub">@lang('word.you_haven_t_donated_yet_your') <strong>{{ $user->blood_type }}</strong> @lang('word.blood_could_save_lives_today')</div>
                        </div>
                        <button class="pf-ready-close" onclick="document.getElementById('readyBanner').style.display='none'">✕</button>
                    </div>
                    <div class="pf-ready-badges">
                        <span class="pf-ready-badge">🩸 {{ $user->blood_type }} @lang('word.blood_type')</span>
                        <span class="pf-ready-badge">✨ @lang('word.first_time_donor')</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- ── Emergency Ready toggle ── --}}
        <div style="max-width:820px;margin:0 auto 1rem;">
            <label style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--p-muted);display:block;margin-bottom:6px;">@lang('word.emergency_availability')</label>
            <p style="font-size:0.78rem;color:var(--p-muted);margin-bottom:8px;line-height:1.5;">@lang('word.enable_this_if_you_re_willing_to_be_contacted_in_a')</p>
            <div class="pf-toggle">
                <button wire:click="setReady(1)" class="pf-toggle-btn {{ $isReady ? 'active-green' : '' }}">@lang('word.available_for_emergency')</button>
                <button wire:click="setReady(0)" class="pf-toggle-btn {{ !$isReady ? 'active-red' : '' }}">@lang('word.not_available')</button>
            </div>
        </div>

        {{-- ── Emergency standby banner ── --}}
        @if ($isReady)
            <div class="pf-ready-banner" id="emergencyBanner">
                <div class="pf-ready-inner">
                    <div class="pf-ready-content">
                        <div class="pf-ready-pulse"><span class="pf-ready-icon">🚨</span></div>
                        <div class="pf-ready-text">
                            <div class="pf-ready-title">@lang('word.you_are_on_emergency_standby')</div>
                            <div class="pf-ready-sub">@lang('word.hospitals_and_patients_in_critical_need_can_reach_you') <strong>{{ $user->blood_type }}</strong> @lang('word.donation_thank_you_for_being_there_when_it_matters_most')</div>
                        </div>
                    </div>
                    <div class="pf-ready-badges">
                        <span class="pf-ready-badge">🚨 @lang('word.emergency_contact_active')</span>
                        <span class="pf-ready-badge">🩸 {{ $user->blood_type }} @lang('word.blood_type')</span>
                        <span class="pf-ready-badge">💉 {{ $donationcount }} @lang('word.donations')</span>
                        <span class="pf-ready-badge">📍 {{ $user->phone_num }}</span>
                    </div>
                </div>
            </div>
        @endif

        {{-- ── Cover ── --}}
        <div class="pf-cover">
            <div class="pf-cover-band" data-blood="{{ $user->blood_type }}"></div>
            <div class="pf-cover-body">
                <div class="pf-avatar-row">
                    <div class="pf-avatar-group">
                        <img src="{{ asset($userimage) }}" class="pf-avatar" alt="Avatar">
                        <div class="pf-name-block">
                            <p class="pf-name">{{ $user->name }}</p>
                            <p class="pf-email">{{ $user->email }}</p>
                            <span class="pf-blood-pill">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6 10 4 14 4 17a8 8 0 0 0 16 0c0-3-2-7-8-15z"/></svg>
                                {{ $user->blood_type }}
                            </span>
                        </div>
                    </div>
                    <button class="pf-edit-btn" data-bs-toggle="modal" data-bs-target="#editImage">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                            <circle cx="12" cy="13" r="4"/>
                        </svg>
                        @lang('word.change_photo')
                    </button>
                </div>
                <div class="pf-stats">
                    <div class="pf-stat">
                        <span class="pf-stat-num">{{ $donationcount }}</span>
                        <span class="pf-stat-lbl">@lang('word.donations')</span>
                    </div>
                    <div class="pf-stat">
                        <span class="pf-stat-num" style="font-size:0.9rem;">{{ $lastdonation ?? '—' }}</span>
                        <span class="pf-stat-lbl">@lang('word.last_donated')</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Info Cards ── --}}
        <div class="pf-grid">
            <div class="pf-card">
                <div class="pf-card-head">@lang('word.personal_info')</div>
                <div class="pf-card-body">
                    <div class="pf-row">
                        <span class="pf-row-label">@lang('word.full_name')</span>
                        <span style="display:flex;align-items:center;gap:8px;">
                            <span class="pf-row-value">{{ $user->name }}</span>
                            <button class="pf-row-edit" data-bs-toggle="modal" data-bs-target="#editName" title="@lang('word.edit_name')">✎</button>
                        </span>
                    </div>
                    <div class="pf-row">
                        <span class="pf-row-label">@lang('word.blood_type')</span>
                        <span style="display:flex;align-items:center;gap:8px;">
                            <span class="pf-row-value">{{ $user->blood_type }}</span>
                            <button class="pf-row-edit" data-bs-toggle="modal" data-bs-target="#editBloodtype" title="@lang('word.edit_blood_type')">✎</button>
                        </span>
                    </div>
                    <div class="pf-row">
                        <span class="pf-row-label">@lang('word.birthday')</span>
                        <span class="pf-row-value">{{ $user->birthday ?? '—' }}</span>
                    </div>
                </div>
            </div>
            <div class="pf-card">
                <div class="pf-card-head">@lang('word.contact')</div>
                <div class="pf-card-body">
                    <div class="pf-row">
                        <span class="pf-row-label">@lang('word.email_address')</span>
                        <span style="display:flex;align-items:center;gap:8px;">
                            <span class="pf-row-value" style="word-break:break-all;">{{ $user->email }}</span>
                            <button class="pf-row-edit" data-bs-toggle="modal" data-bs-target="#editEmail" title="@lang('word.edit_email')">✎</button>
                        </span>
                    </div>
                    <div class="pf-row">
                        <span class="pf-row-label">@lang('word.phone')</span>
                        <span style="display:flex;align-items:center;gap:8px;">
                            <span class="pf-row-value">{{ $user->phone_num }}</span>
                            <button class="pf-row-edit" data-bs-toggle="modal" data-bs-target="#editPhone" title="@lang('word.edit_phone')">✎</button>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Panel: Password + Delete ── --}}
        <div class="pf-panel">
            <div class="pf-tabs">
                <button class="pf-tab {{ $activeTab === 'password' ? 'active' : '' }}" wire:click="setTab('password')">@lang('word.password')</button>
                <button class="pf-tab tab-danger {{ $activeTab === 'delete' ? 'active' : '' }}" wire:click="setTab('delete')">@lang('word.delete_account')</button>
            </div>
            <div class="pf-panel-body">

                @if ($activeTab === 'password')
                    <form wire:submit.prevent="editPassword">
                        <div class="pf-field">
                            <label>@lang('word.current_password')</label>
                            <input type="password" wire:model="currentPassword" placeholder="{{ __('word.current_password') }}" autocomplete="current-password">
                            @error('currentPassword') <span class="err">{{ $message }}</span> @enderror
                        </div>
                        <div class="pf-fg">
                            <div class="pf-field">
                                <label>@lang('word.new_password')</label>
                                <input type="password" wire:model="newPassword" placeholder="{{ __('word.new_password') }}" autocomplete="new-password">
                                @error('newPassword') <span class="err">{{ $message }}</span> @enderror
                            </div>
                            <div class="pf-field">
                                <label>@lang('word.confirm_new_password')</label>
                                <input type="password" wire:model="newPassword_confirmation" placeholder="{{ __('word.confirm_password') }}" autocomplete="new-password">
                            </div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;">
                            <button type="submit" class="pf-btn-primary">@lang('word.update_password')</button>
                        </div>
                    </form>

                @elseif ($activeTab === 'delete')
                    <div class="pf-danger-zone">
                        <p>@lang('word.delete_account_warning_full')</p>
                        <button type="button" class="pf-btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAccount">
                            @lang('word.delete_my_account')
                        </button>
                    </div>
                @endif

            </div>
        </div>

    </div>{{-- /.pf --}}

    {{-- ══ MODAL: Change Image ══ --}}
    <div class="modal fade pf-modal" id="editImage" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('word.change_profile_image')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form wire:submit.prevent="changeImages">
                    <div class="modal-body">
                        <div class="pf-upload-box" onclick="document.getElementById('pfUserImg').click()">
                            @if ($image)
                                <img src="{{ $image->temporaryUrl() }}" alt="Preview">
                                <p>@lang('word.photo_ready_to_upload')</p>
                            @else
                                <img src="{{ asset($userimage) }}" alt="Current">
                                <p>@lang('word.click_to_change_profile_photo')</p>
                            @endif
                            <input type="file" wire:model="image" id="pfUserImg" accept="image/*" style="display:none;" onclick="event.stopPropagation()">
                        </div>
                        @error('image') <span class="err">{{ $message }}</span> @enderror
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="pf-btn-ghost" data-bs-dismiss="modal">@lang('word.cancel')</button>
                        <button type="submit" class="pf-btn-primary" @if(!$image) disabled @endif>@lang('word.upload')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══ MODAL: Edit Name ══ --}}
    <div class="modal fade pf-modal" id="editName" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('word.edit_name')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form wire:submit.prevent="updateName">
                    <div class="modal-body">
                        <div class="pf-field" style="margin-bottom:0;">
                            <label>@lang('word.full_name')</label>
                            <input type="text" wire:model="editname" placeholder="{{ __('word.full_name') }}">
                            @error('editname') <span class="err">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="pf-btn-ghost" data-bs-dismiss="modal">@lang('word.cancel')</button>
                        <button type="submit" class="pf-btn-primary">@lang('word.save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══ MODAL: Edit Email ══ --}}
    <div class="modal fade pf-modal" id="editEmail" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('word.edit_email')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form wire:submit.prevent="updateEmail">
                    <div class="modal-body">
                        <div class="pf-field" style="margin-bottom:0;">
                            <label>@lang('word.email_address')</label>
                            <input type="email" wire:model="editemail" placeholder="{{ __('word.email_address') }}">
                            @error('editemail') <span class="err">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="pf-btn-ghost" data-bs-dismiss="modal">@lang('word.cancel')</button>
                        <button type="submit" class="pf-btn-primary">@lang('word.save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══ MODAL: Edit Phone ══ --}}
    <div class="modal fade pf-modal" id="editPhone" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('word.edit_phone')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form wire:submit.prevent="updatePhone">
                    <div class="modal-body">
                        <div class="pf-field" style="margin-bottom:0;">
                            <label>@lang('word.phone')</label>
                            <input type="tel" wire:model="editphone" placeholder="{{ __('word.phone') }}">
                            @error('editphone') <span class="err">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="pf-btn-ghost" data-bs-dismiss="modal">@lang('word.cancel')</button>
                        <button type="submit" class="pf-btn-primary">@lang('word.save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══ MODAL: Edit Blood Type ══ --}}
    <div class="modal fade pf-modal" id="editBloodtype" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('word.blood_type')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form wire:submit.prevent="updateBloodtype">
                    <div class="modal-body">
                        <div class="pf-field" style="margin-bottom:0;">
                            <label>@lang('word.blood_type')</label>
                            <select wire:model="editbloodtype">
                                @foreach ($bloodtypes as $bt)
                                    <option value="{{ $bt }}" {{ $editbloodtype === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                                @endforeach
                            </select>
                            @error('editbloodtype') <span class="err">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="pf-btn-ghost" data-bs-dismiss="modal">@lang('word.cancel')</button>
                        <button type="submit" class="pf-btn-primary">@lang('word.save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══ MODAL: Delete Account ══ --}}
    <div class="modal fade pf-modal" id="deleteAccount" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background:rgba(239,68,68,0.08)!important;border-bottom-color:rgba(239,68,68,0.2)!important;">
                    <h5 class="modal-title" style="color:#ef4444!important;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                        </svg>
                        @lang('word.delete_account')
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>@lang('word.delete_account_confirm_question')</p>
                    <p><strong style="color:var(--p-text);">@lang('word.all_your_donation_history_and_personal_data_will_be')</strong> @lang('word.this_cannot_be_undone')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="pf-btn-ghost" data-bs-dismiss="modal">@lang('word.cancel')</button>
                    <button wire:click="deleteAccount" class="pf-btn-danger">@lang('word.yes_delete_forever')</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('close-modal', e => {
            const el = document.getElementById(e.detail.id);
            if (el) {
                const m = bootstrap.Modal.getInstance(el);
                if (m) m.hide();
            }
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('padding-right');
        });
    </script>
</div>
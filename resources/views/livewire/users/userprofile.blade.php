<div>
    @php
        $user = Auth::user();
        $userimage = $user->img_path ? 'storage/' . $user->img_path : 'cars/default.jpg';
    @endphp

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

        .pf {
            font-family: var(--p-font-body);
            background: var(--p-bg);
            min-height: 100vh;
            padding: 2rem 1rem 4rem;
            color: var(--p-text);
            transition: background 0.3s, color 0.3s;
        }

        .pf-cover {
            max-width: 820px;
            margin: 0 auto 1.25rem;
            border-radius: var(--p-radius);
            overflow: hidden;
            background: var(--p-surface);
            box-shadow: var(--p-shadow-lg);
            transition: background 0.3s, box-shadow 0.3s;
        }

        .pf-cover-band {
            height: 130px;
            background: linear-gradient(120deg, #7f1d1d 0%, #b91c1c 45%, #dc2626 75%, #991b1b 100%);
            position: relative;
            overflow: hidden;
        }

        .pf-cover-band::before {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(255, 255, 255, 0.03) 20px, rgba(255, 255, 255, 0.03) 40px);
        }

        .pf-cover-band::after {
            content: attr(data-blood);
            font-family: var(--p-font-head);
            font-size: 9rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.07);
            position: absolute;
            right: 1.5rem;
            top: -1.5rem;
            line-height: 1;
            pointer-events: none;
            letter-spacing: -4px;
        }

        .pf-cover-body {
            padding: 0 1.75rem 1.75rem;
        }

        .pf-avatar-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .pf-avatar-group {
            display: flex;
            align-items: flex-end;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .pf-avatar {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            border: 4px solid var(--p-surface);
            object-fit: cover;
            margin-top: -48px;
            box-shadow: var(--p-shadow);
            flex-shrink: 0;
            transition: border-color 0.3s;
        }

        .pf-name-block {
            flex: 1;
            padding-top: 0.5rem;
            min-width: 160px;
        }

        .pf-name {
            font-family: var(--p-font-head);
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--p-text);
            margin: 0 0 2px;
            line-height: 1.2;
        }

        .pf-email {
            font-size: 0.82rem;
            color: var(--p-muted);
            margin: 0;
        }

        .pf-blood-pill {
            background: var(--p-red);
            color: #fff;
            font-family: var(--p-font-head);
            font-weight: 700;
            font-size: 0.83rem;
            padding: 4px 13px;
            border-radius: 30px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 8px;
        }

        .pf-edit-btn {
            background: var(--p-surface2);
            color: var(--p-text);
            border: 1.5px solid var(--p-border);
            border-radius: 10px;
            padding: 9px 20px;
            font-family: var(--p-font-body);
            font-size: 0.83rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            white-space: nowrap;
            align-self: center;
        }

        .pf-edit-btn:hover {
            background: var(--p-red);
            color: #fff;
            border-color: var(--p-red);
        }

        .pf-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 1px;
            background: var(--p-border);
            border-radius: 12px;
            overflow: hidden;
            transition: background 0.3s;
        }

        .pf-stat {
            background: var(--p-surface2);
            padding: 14px 16px;
            text-align: center;
            transition: background 0.3s;
        }

        .pf-stat-num {
            font-family: var(--p-font-head);
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--p-red);
            display: block;
            line-height: 1.2;
        }

        .pf-stat-lbl {
            font-size: 0.68rem;
            color: var(--p-muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            font-weight: 600;
        }

        .pf-grid {
            max-width: 820px;
            margin: 0 auto 1.25rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        @media(max-width: 580px) {
            .pf-grid {
                grid-template-columns: 1fr;
            }
        }

        .pf-card {
            background: var(--p-surface);
            border-radius: var(--p-radius);
            box-shadow: var(--p-shadow);
            overflow: hidden;
            transition: background 0.3s, box-shadow 0.3s;
        }

        .pf-card-head {
            padding: 1rem 1.4rem 0.6rem;
            font-family: var(--p-font-head);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--p-muted);
            border-bottom: 1px solid var(--p-border);
            transition: border-color 0.3s;
        }

        .pf-card-body {
            padding: 0.4rem 0;
        }

        .pf-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.7rem 1.4rem;
            border-bottom: 1px solid var(--p-border);
            gap: 1rem;
            transition: border-color 0.3s;
        }

        .pf-row:last-child {
            border-bottom: none;
        }

        .pf-row-label {
            font-size: 0.78rem;
            color: var(--p-muted);
            flex-shrink: 0;
        }

        .pf-row-value {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--p-text);
            text-align: right;
        }

        .pf-eligibility {
            max-width: 820px;
            margin: 0 auto 1.25rem;
            background: var(--p-red);
            border-radius: var(--p-radius);
            box-shadow: var(--p-shadow);
            overflow: hidden;
            position: relative;
        }

        .pf-eligibility::before {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(-45deg, transparent, transparent 15px, rgba(255, 255, 255, 0.04) 15px, rgba(255, 255, 255, 0.04) 30px);
        }

        .pf-eligibility .pf-card-head {
            color: rgba(255, 255, 255, 0.6);
            border-color: rgba(255, 255, 255, 0.15);
            position: relative;
        }

        .pf-eligibility .pf-row {
            border-color: rgba(255, 255, 255, 0.15);
            position: relative;
        }

        .pf-eligibility .pf-row-label {
            color: rgba(255, 255, 255, 0.65);
        }

        .pf-eligibility .pf-row-value {
            color: #fff;
        }

        .days-badge {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 0.8rem;
            font-weight: 700;
            font-family: var(--p-font-head);
        }

        .pf-panel {
            max-width: 820px;
            margin: 0 auto 2rem;
            background: var(--p-surface);
            border-radius: var(--p-radius);
            box-shadow: var(--p-shadow-lg);
            overflow: hidden;
            transition: background 0.3s, box-shadow 0.3s;
        }

        .pf-tabs {
            display: flex;
            background: var(--p-surface2);
            border-bottom: 1px solid var(--p-border);
            transition: background 0.3s, border-color 0.3s;
        }

        .pf-tab {
            flex: 1;
            padding: 13px 10px;
            background: none;
            border: none;
            border-bottom: 2.5px solid transparent;
            margin-bottom: -1px;
            font-family: var(--p-font-body);
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--p-muted);
            cursor: pointer;
            transition: all 0.2s;
        }

        .pf-tab:hover {
            color: var(--p-text);
        }

        .pf-tab.active {
            color: var(--p-red);
            border-bottom-color: var(--p-red);
        }

        .pf-tab.tab-danger.active {
            color: #ef4444;
            border-bottom-color: #ef4444;
        }

        .pf-panel-body {
            padding: 2rem;
        }

        .pf-field {
            margin-bottom: 1.25rem;
        }

        .pf-field label {
            display: block;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--p-muted);
            margin-bottom: 7px;
        }

        .pf-field input,
        .pf-field select {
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
        }

        .pf-field input:focus,
        .pf-field select:focus {
            border-color: var(--p-red);
            box-shadow: 0 0 0 3px var(--p-red-dim);
        }

        .pf-field .err {
            font-size: 0.75rem;
            color: #ef4444;
            margin-top: 5px;
            display: block;
        }

        .pf-fg {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 1.25rem;
        }

        @media(max-width: 480px) {
            .pf-fg {
                grid-template-columns: 1fr;
            }
        }

        .pf-btn-primary {
            background: var(--p-red);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 28px;
            font-family: var(--p-font-body);
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
        }

        .pf-btn-primary:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .pf-btn-primary:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            transform: none;
        }

        .pf-btn-ghost {
            background: var(--p-surface2);
            color: var(--p-text);
            border: 1.5px solid var(--p-border);
            border-radius: 10px;
            padding: 10px 24px;
            font-family: var(--p-font-body);
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .pf-btn-ghost:hover {
            background: var(--p-border);
        }

        .pf-btn-danger {
            background: transparent;
            color: #ef4444;
            border: 1.5px solid #ef4444;
            border-radius: 10px;
            padding: 10px 24px;
            font-family: var(--p-font-body);
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .pf-btn-danger:hover {
            background: #ef4444;
            color: #fff;
        }

        .pf-upload-box {
            border: 2px dashed var(--p-border);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 1.5rem;
            cursor: pointer;
            transition: border-color 0.2s, background 0.3s;
        }

        .pf-upload-box:hover {
            border-color: var(--p-red);
            background: var(--p-surface2);
        }

        .pf-upload-box img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 10px;
            display: block;
            box-shadow: var(--p-shadow);
        }

        .pf-upload-box p {
            font-size: 0.8rem;
            color: var(--p-muted);
            margin: 0;
        }

        .pf-danger-zone {
            background: var(--p-red-soft);
            border: 1.5px solid rgba(185, 28, 28, 0.2);
            border-radius: 12px;
            padding: 1.5rem;
            transition: background 0.3s, border-color 0.3s;
        }

        [data-bs-theme="dark"] .pf-danger-zone {
            border-color: rgba(239, 68, 68, 0.25);
        }

        .pf-danger-zone p {
            font-size: 0.85rem;
            color: var(--p-muted);
            line-height: 1.65;
            margin-bottom: 1.2rem;
        }

        .pf-alert-ok {
            background: rgba(22, 163, 74, 0.1);
            border: 1px solid rgba(22, 163, 74, 0.3);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.83rem;
            color: #16a34a;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        [data-bs-theme="dark"] .pf-alert-ok {
            color: #4ade80;
            background: rgba(74, 222, 128, 0.08);
            border-color: rgba(74, 222, 128, 0.2);
        }

        /* Modal */
        .pf-modal .modal-content {
            background: var(--p-surface) !important;
            border: 1px solid var(--p-border) !important;
            border-radius: 18px !important;
            box-shadow: var(--p-shadow-lg) !important;
            color: var(--p-text) !important;
        }

        .pf-modal .modal-header {
            background: var(--p-surface2) !important;
            border-bottom: 1px solid var(--p-border) !important;
            border-radius: 17px 17px 0 0 !important;
            padding: 1.2rem 1.5rem !important;
        }

        .pf-modal .modal-title {
            font-family: var(--p-font-head) !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
            color: var(--p-text) !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pf-modal .modal-body {
            padding: 1.5rem !important;
            background: var(--p-surface) !important;
        }

        .pf-modal .modal-footer {
            background: var(--p-surface2) !important;
            border-top: 1px solid var(--p-border) !important;
            padding: 1rem 1.5rem !important;
            gap: 8px !important;
            border-radius: 0 0 17px 17px !important;
        }

        .pf-modal .modal-body p {
            font-size: 0.83rem;
            color: var(--p-muted);
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        [data-bs-theme="dark"] .pf-modal .btn-close {
            filter: invert(1) grayscale(1);
        }
    </style>
    <style>
        .pf-top10-banner {
            max-width: 820px;
            margin: 0 auto 1.5rem;
            border-radius: var(--p-radius);
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 40%, #dc2626 70%, #7f1d1d 100%);
            background-size: 200% 200%;
            animation: gradientShift 4s ease infinite, bannerEntrance 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) both;
            box-shadow: 0 8px 40px rgba(185, 28, 28, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes bannerEntrance {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .pf-top10-inner {
            padding: 1.4rem 1.75rem 1.2rem;
            position: relative;
            z-index: 1;
        }

        .pf-top10-confetti {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .confetti-piece {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 2px;
            opacity: 0;
            animation: confettiFall linear infinite;
        }

        @keyframes confettiFall {
            0% {
                opacity: 1;
                transform: translateY(-10px) rotate(0deg);
            }

            100% {
                opacity: 0;
                transform: translateY(140px) rotate(720deg);
            }
        }

        .pf-top10-content {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .pf-top10-trophy {
            font-size: 2.8rem;
            animation: trophyBounce 1.5s ease-in-out infinite;
            flex-shrink: 0;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
        }

        @keyframes trophyBounce {

            0%,
            100% {
                transform: translateY(0) rotate(-5deg);
            }

            50% {
                transform: translateY(-6px) rotate(5deg);
            }
        }

        .pf-top10-text {
            flex: 1;
        }

        .pf-top10-title {
            font-family: var(--p-font-head);
            font-size: 1.3rem;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            margin-bottom: 3px;
        }

        .pf-top10-sub {
            font-size: 0.84rem;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.5;
        }

        .pf-top10-sub strong {
            color: #ffd700;
            font-size: 1rem;
        }

        .pf-top10-close {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
            border-radius: 8px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.75rem;
            flex-shrink: 0;
            transition: background 0.2s;
        }

        .pf-top10-close:hover {
            background: rgba(255, 255, 255, 0.28);
        }

        .pf-top10-badges {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 1rem;
            position: relative;
            z-index: 1;
        }

        .pf-top10-badge {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
            border-radius: 20px;
            padding: 4px 13px;
            font-size: 0.75rem;
            font-weight: 700;
            font-family: var(--p-font-head);
            backdrop-filter: blur(4px);
            animation: badgePop 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        .pf-top10-badge:nth-child(1) {
            animation-delay: 0.3s;
        }

        .pf-top10-badge:nth-child(2) {
            animation-delay: 0.45s;
        }

        .pf-top10-badge:nth-child(3) {
            animation-delay: 0.6s;
        }

        @keyframes badgePop {
            from {
                opacity: 0;
                transform: scale(0.5);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
    <div class="">
        @if ($isTopDonor)
            <div class="pf-top10-banner" id="top10Banner">
                <div class="pf-top10-inner">
                    <div class="pf-top10-confetti" id="confettiContainer"></div>
                    <div class="pf-top10-content">
                        <div class="pf-top10-trophy">🏆</div>
                        <div class="pf-top10-text">
                            <div class="pf-top10-title">You're a Top Donor!</div>
                            <div class="pf-top10-sub">
                                You rank <strong>#{{ $userRank }}</strong> out of all donors — thank you for saving
                                lives!
                            </div>
                        </div>
                        <button class="pf-top10-close"
                            onclick="document.getElementById('top10Banner').style.display='none'">✕</button>
                    </div>
                    <div class="pf-top10-badges">
                        <span class="pf-top10-badge">⭐ Elite Donor</span>
                        <span class="pf-top10-badge">💉 {{ $donationcount }} Donations</span>
                        <span class="pf-top10-badge">🥇 Top {{ $userRank <= 3 ? $userRank : '10' }}</span>
                    </div>
                </div>
            </div>
            <script>
                (function() {
                    const container = document.getElementById('confettiContainer');
                    if (!container) return;
                    const colors = ['#ffd700', '#fff', '#ffa07a', '#ff6b6b', '#ffeaa7', '#fdcb6e'];
                    for (let i = 0; i < 28; i++) {
                        const el = document.createElement('div');
                        el.className = 'confetti-piece';
                        el.style.cssText = `
            left: ${Math.random()*100}%;
            top: ${Math.random()*30}%;
            background: ${colors[Math.floor(Math.random()*colors.length)]};
            width: ${5+Math.random()*6}px;
            height: ${5+Math.random()*6}px;
            border-radius: ${Math.random() > 0.5 ? '50%' : '2px'};
            animation-duration: ${2+Math.random()*3}s;
            animation-delay: ${Math.random()*3}s;
        `;
                        container.appendChild(el);
                    }
                })();
            </script>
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
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6 10 4 14 4 17a8 8 0 0 0 16 0c0-3-2-7-8-15z" />
                                </svg>
                                {{ $user->blood_type }}
                            </span>
                        </div>
                    </div>
                    @if (!$canEdit)
                        <button class="pf-edit-btn" data-bs-toggle="modal" data-bs-target="#verifyModal">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Edit Profile
                        </button>
                    @endif
                </div>

                <div class="pf-stats">
                    <div class="pf-stat">
                        <span class="pf-stat-num">{{ $donationcount }}</span>
                        <span class="pf-stat-lbl">Donations</span>
                    </div>
                    <div class="pf-stat">
                        <span class="pf-stat-num" style="font-size:0.9rem;">{{ $lastdonation ?? '—' }}</span>
                        <span class="pf-stat-lbl">Last Donated</span>
                    </div>
                    @if ($nextdonation)
                        <div class="pf-stat">
                            <span class="pf-stat-num"
                                style="font-size:0.9rem;">{{ $nextdonation->toDateString() }}</span>
                            <span class="pf-stat-lbl">Next Eligible</span>
                        </div>
                    @endif
                    @if ($daysleft)
                        <div class="pf-stat">
                            <span class="pf-stat-num" style="color:#f59e0b;">{{ $daysleft }}</span>
                            <span class="pf-stat-lbl">Days Left</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Info cards ── --}}
        <div class="pf-grid">
            <div class="pf-card">
                <div class="pf-card-head">Personal Info</div>
                <div class="pf-card-body">
                    <div class="pf-row"><span class="pf-row-label">Full Name</span><span
                            class="pf-row-value">{{ $user->name }}</span></div>
                    <div class="pf-row"><span class="pf-row-label">Birthday</span><span
                            class="pf-row-value">{{ $user->birthday }}</span></div>
                    <div class="pf-row"><span class="pf-row-label">Blood Type</span><span
                            class="pf-row-value">{{ $user->blood_type }}</span></div>
                </div>
            </div>
            <div class="pf-card">
                <div class="pf-card-head">Contact</div>
                <div class="pf-card-body">
                    <div class="pf-row"><span class="pf-row-label">Email</span><span class="pf-row-value"
                            style="word-break:break-all;">{{ $user->email }}</span></div>
                    <div class="pf-row"><span class="pf-row-label">Phone</span><span
                            class="pf-row-value">{{ $user->phone_num }}</span></div>
                </div>
            </div>
        </div>

        {{-- ── Eligibility ── --}}
        @if ($nextdonation || $daysleft)
            <div class="pf-eligibility">
                <div class="pf-card-head">Donation Eligibility</div>
                <div class="pf-card-body">
                    @if ($nextdonation)
                        <div class="pf-row"><span class="pf-row-label">Next Eligible Date</span><span
                                class="pf-row-value">{{ $nextdonation->toDateString() }}</span></div>
                    @endif
                    @if ($daysleft)
                        <div class="pf-row"><span class="pf-row-label">Days Remaining</span><span
                                class="pf-row-value"><span class="days-badge">{{ $daysleft }} days</span></span>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- ── Edit panel ── --}}
        @if ($canEdit)
            <div class="pf-panel">
                <div class="pf-tabs">
                    <button class="pf-tab {{ $activeTab === 'edit' ? 'active' : '' }}"
                        wire:click="setTab('edit')">Edit Info</button>
                    <button class="pf-tab {{ $activeTab === 'password' ? 'active' : '' }}"
                        wire:click="setTab('password')">Password</button>
                    <button class="pf-tab tab-danger {{ $activeTab === 'delete' ? 'active' : '' }}"
                        wire:click="setTab('delete')">Delete Account</button>
                </div>
                <div class="pf-panel-body">

                    @if ($activeTab === 'edit')
                        <form wire:submit.prevent="changeimage">
                            <div class="pf-upload-box" onclick="document.getElementById('pfImg').click()">
                                @if ($image)
                                    <img src="{{ $image->temporaryUrl() }}" alt="Preview">
                                    <p>Photo ready to upload</p>
                                @else
                                    <img src="{{ asset($userimage) }}" alt="Current">
                                    <p>Click to change your profile photo</p>
                                @endif
                                <input type="file" wire:model="image" id="pfImg" accept="image/*"
                                    style="display:none;" onclick="event.stopPropagation()">
                            </div>
                            @if ($image)
                                <div style="margin-top:-1rem;margin-bottom:1.5rem;">
                                    <button type="submit" class="pf-btn-primary">Upload Photo</button>
                                </div>
                            @endif
                        </form>

                        <form wire:submit.prevent="ediesave">
                            @if (session()->has('success'))
                                <div class="pf-alert-ok">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    {{ session('success') }}
                                </div>
                            @endif
                            <div class="pf-fg">
                                <div class="pf-field">
                                    <label>Full Name</label>
                                    <input type="text" wire:model="editname" placeholder="Full name">
                                    @error('editname')
                                        <span class="err">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="pf-field">
                                    <label>Email Address</label>
                                    <input type="email" wire:model="editemail" placeholder="Email">
                                    @error('editemail')
                                        <span class="err">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="pf-field">
                                    <label>Phone Number</label>
                                    <input type="tel" wire:model="editphone" placeholder="Phone">
                                    @error('editphone')
                                        <span class="err">Phone number is required</span>
                                    @enderror
                                </div>
                                <div class="pf-field">
                                    <label>Blood Type</label>
                                    <select wire:model="editbloodtype">
                                        @foreach ($bloodtypes as $bt)
                                            <option value="{{ $bt }}">{{ $bt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="pf-btn-primary" wire:loading.attr="disabled">
                                <span wire:loading.remove>Save Changes</span>
                                <span wire:loading>Saving…</span>
                            </button>
                        </form>
                    @elseif ($activeTab === 'password')
                        <form wire:submit.prevent="editPassword">
                            @if (session()->has('success'))
                                <div class="pf-alert-ok">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    {{ session('success') }}
                                </div>
                            @endif
                            <div class="pf-field">
                                <label>Current Password</label>
                                <input type="password" wire:model="currentPassword" placeholder="Current password">
                                @error('currentPassword')
                                    <span class="err">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="pf-fg">
                                <div class="pf-field">
                                    <label>New Password</label>
                                    <input type="password" wire:model="newPassword" placeholder="New password">
                                    @error('newPassword')
                                        <span class="err">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="pf-field">
                                    <label>Confirm Password</label>
                                    <input type="password" wire:model="newPassword_confirmation"
                                        placeholder="Confirm password">
                                </div>
                            </div>
                            <div style="display:flex;justify-content:flex-end;">
                                <button type="submit" class="pf-btn-primary">Update Password</button>
                            </div>
                        </form>
                    @elseif ($activeTab === 'delete')
                        <div class="pf-danger-zone">
                            <p>Once your account is deleted, all your donation history and personal data will be
                                permanently removed. This action cannot be undone.</p>
                            <button type="button" class="pf-btn-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteModal">
                                Delete My Account
                            </button>
                        </div>
                    @endif

                </div>
            </div>
        @endif

    </div>{{-- /.pf --}}

    {{-- ══════════════════════════════════════
     MODAL 1 — Verify Password
     ══════════════════════════════════════ --}}
    <div class="modal fade pf-modal" id="verifyModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--p-red)"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        Verify Your Password
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form wire:submit.prevent="verifyPassword">
                    <div class="modal-body">
                        <p>Enter your current password to unlock profile editing.</p>
                        <div class="pf-field" style="margin-bottom:0;">
                            <label>Password</label>
                            <input type="password" wire:model.lazy="password" placeholder="Your current password"
                                style="{{ $errors->has('password') ? 'border-color:#ef4444;' : '' }}">
                            @error('password')
                                <span class="err">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="pf-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="pf-btn-primary">Verify &amp; Continue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════
     MODAL 2 — Confirm Delete Account
     ══════════════════════════════════════ --}}
    <div class="modal fade pf-modal" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"
                    style="background:rgba(239,68,68,0.08)!important;border-bottom-color:rgba(239,68,68,0.2)!important;">
                    <h5 class="modal-title" style="color:#ef4444!important;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#ef4444"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6" />
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                            <path d="M10 11v6" />
                            <path d="M14 11v6" />
                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                        </svg>
                        Delete Account
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to permanently delete your account?</p>
                    <p><strong style="color:var(--p-text);">All your donation history and personal data will be lost
                            forever.</strong> This cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="pf-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button wire:click="deleteAccount" class="pf-btn-danger">Yes, Delete Forever</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('close-modal', e => {
            const el = document.getElementById(e.detail.id);
            if (el) bootstrap.Modal.getInstance(el)?.hide();
        });
    </script>
</div>

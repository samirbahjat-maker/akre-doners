<div>

    <style>
        /* ── Dark mode aware variables ───────────────────── */
        :root {
            --fb-bg: #fff;
            --fb-bg2: #f0f2f5;
            --fb-border: #e4e6eb;
            --fb-text: #050505;
            --fb-muted: #65676b;
            --fb-bubble: #f0f2f5;
            --fb-input-bg: #f0f2f5;
            --fb-shadow: 0 1px 3px rgba(0, 0, 0, .12), 0 1px 2px rgba(0, 0, 0, .08);
            --fb-blue: #1877f2;
            --fb-hover: #f0f2f5;
        }

        [data-bs-theme="dark"] {
            --fb-bg: #242526;
            --fb-bg2: #3a3b3c;
            --fb-border: #3a3b3c;
            --fb-text: #e4e6eb;
            --fb-muted: #b0b3b8;
            --fb-bubble: #3a3b3c;
            --fb-input-bg: #3a3b3c;
            --fb-shadow: 0 1px 4px rgba(0, 0, 0, .4);
            --fb-blue: #2d88ff;
            --fb-hover: #3a3b3c;
        }

        /* ── Video Player ─────────────────────────────────── */
        .fb-video-wrap {
            position: relative;
            background: #000;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            user-select: none;
        }

        .fb-video-wrap video {
            width: 100%;
            max-height: 520px;
            display: block;
            object-fit: contain;
        }

        .fb-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            opacity: 0;
            transition: opacity .18s;
        }

        .fb-overlay.show {
            opacity: 1;
        }

        .fb-overlay-ring {
            background: rgba(0, 0, 0, .52);
            backdrop-filter: blur(3px);
            border-radius: 50%;
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fb-overlay-ring svg {
            fill: #fff;
            width: 30px;
            height: 30px;
        }

        .fb-bar {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 28px 12px 10px;
            background: linear-gradient(transparent, rgba(0, 0, 0, .72));
            display: flex;
            flex-direction: column;
            gap: 6px;
            opacity: 0;
            transition: opacity .2s;
        }

        .fb-video-wrap:hover .fb-bar,
        .fb-video-wrap.paused .fb-bar {
            opacity: 1;
        }

        .fb-scrub {
            width: 100%;
            height: 14px;
            display: flex;
            align-items: center;
            cursor: pointer;
            position: relative;
        }

        .fb-scrub-track {
            position: relative;
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, .28);
            border-radius: 2px;
            transition: height .15s;
        }

        .fb-scrub:hover .fb-scrub-track {
            height: 6px;
        }

        .fb-scrub-fill {
            height: 100%;
            background: var(--fb-blue);
            border-radius: 2px;
            width: 0%;
            pointer-events: none;
        }

        .fb-scrub-thumb {
            position: absolute;
            top: 50%;
            right: -6px;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            background: #fff;
            border-radius: 50%;
            opacity: 0;
            transition: opacity .15s;
            pointer-events: none;
        }

        .fb-scrub:hover .fb-scrub-thumb {
            opacity: 1;
        }

        .fb-scrub-tip {
            position: absolute;
            bottom: 18px;
            background: rgba(0, 0, 0, .78);
            color: #fff;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 4px;
            pointer-events: none;
            display: none;
            transform: translateX(-50%);
            white-space: nowrap;
        }

        .fb-btn-row {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .fb-ibtn {
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            border-radius: 6px;
            transition: background .15s;
        }

        .fb-ibtn:hover {
            background: rgba(255, 255, 255, .15);
        }

        .fb-ibtn svg {
            fill: #fff;
            width: 20px;
            height: 20px;
        }

        .fb-time {
            color: #fff;
            font-size: 12px;
            white-space: nowrap;
            margin: 0 4px;
            opacity: .9;
        }

        .fb-spacer {
            flex: 1;
        }

        .fb-speed-wrap {
            position: relative;
        }

        .fb-speed-btn {
            background: rgba(255, 255, 255, .18);
            border: none;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
            cursor: pointer;
            transition: background .15s;
            white-space: nowrap;
        }

        .fb-speed-btn:hover {
            background: rgba(255, 255, 255, .3);
        }

        .fb-speed-menu {
            position: absolute;
            bottom: calc(100% + 6px);
            right: 0;
            background: rgba(28, 28, 28, .96);
            border-radius: 10px;
            overflow: hidden;
            display: none;
            flex-direction: column;
            min-width: 90px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .5);
            z-index: 99;
        }

        .fb-speed-menu.open {
            display: flex;
        }

        .fb-speed-opt {
            padding: 9px 16px;
            color: #fff;
            font-size: 13px;
            cursor: pointer;
            transition: background .12s;
            text-align: center;
        }

        .fb-speed-opt:hover {
            background: rgba(255, 255, 255, .12);
        }

        .fb-speed-opt.active {
            color: var(--fb-blue);
            font-weight: 700;
        }

        /* ── Post Card ───────────────────────────────────── */
        .fb-card {
            background: var(--fb-bg);
            border-radius: 12px;
            box-shadow: var(--fb-shadow);
            margin: 12px 4px;
            overflow: hidden;
            border: 1px solid var(--fb-border);
        }

        .fb-card-header {
            display: flex;
            align-items: center;
            padding: 12px 16px 8px;
            gap: 10px;
        }

        .fb-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .fb-header-info {
            flex: 1;
        }

        .fb-author {
            font-weight: 700;
            font-size: 14px;
            color: var(--fb-text);
            line-height: 1.2;
        }

        .fb-meta {
            font-size: 12px;
            color: var(--fb-muted);
        }

        .fb-card-body {
            padding: 0 16px 12px;
        }

        .fb-content {
            white-space: pre-wrap;
            word-break: break-word;
            font-size: 15px;
            color: var(--fb-text);
            line-height: 1.5;
            margin-bottom: 10px;
        }

        /* ── Reaction Bar ────────────────────────────────── */
        .fb-reaction-bar {
            border-top: 1px solid var(--fb-border);
            padding: 4px 8px;
            display: flex;
            gap: 2px;
        }

        .fb-react-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 4px;
            border-radius: 8px;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: var(--fb-muted);
            transition: background .15s, color .15s, transform .12s;
        }

        .fb-react-btn:hover {
            background: var(--fb-hover);
        }

        .fb-react-btn:active {
            transform: scale(.93);
        }

        .fb-react-btn.active-like {
            color: var(--fb-blue);
        }

        .fb-react-btn.active-hate {
            color: var(--fb-text);
        }

        .fb-react-btn.active-love {
            color: #f33e58;
        }

        .fb-react-btn .rb-icon {
            font-size: 20px;
            transition: transform .2s cubic-bezier(.34, 1.56, .64, 1);
        }

        .fb-react-btn:hover .rb-icon,
        .fb-react-btn.active-like .rb-icon,
        .fb-react-btn.active-hate .rb-icon,
        .fb-react-btn.active-love .rb-icon {
            transform: scale(1.25);
        }

        @keyframes rbounce {
            0% {
                transform: scale(1)
            }

            40% {
                transform: scale(1.45)
            }

            70% {
                transform: scale(.9)
            }

            100% {
                transform: scale(1.25)
            }
        }

        .fb-react-btn.pop .rb-icon {
            animation: rbounce .35s forwards;
        }

        .fb-react-count {
            font-size: 13px;
        }

        /* ── Comment Toggle ──────────────────────────────── */
        .fb-comment-toggle {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 4px;
            border-radius: 8px;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: var(--fb-muted);
            transition: background .15s;
        }

        .fb-comment-toggle:hover {
            background: var(--fb-hover);
        }

        /* ── Comment Input ───────────────────────────────── */
        .fb-comment-box {
            padding: 10px 16px 4px;
            border-top: 1px solid var(--fb-border);
        }

        .fb-comment-input-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .fb-comment-input {
            flex: 1;
            background: var(--fb-input-bg);
            border: none;
            border-radius: 20px;
            padding: 8px 14px;
            font-size: 14px;
            outline: none;
            color: var(--fb-text);
        }

        .fb-comment-input::placeholder {
            color: var(--fb-muted);
        }

        .fb-send-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--fb-blue);
            display: flex;
            padding: 4px;
            border-radius: 50%;
            transition: background .15s;
        }

        .fb-send-btn:hover {
            background: var(--fb-hover);
        }

        .fb-send-btn svg {
            fill: currentColor;
            width: 22px;
            height: 22px;
        }

        /* ── Comments List ───────────────────────────────── */
        .fb-comments-list {
            padding: 6px 16px 10px;
        }

        .fb-comment-item {
            display: flex;
            gap: 8px;
            margin-bottom: 10px;
            align-items: flex-start;
        }

        .fb-comment-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            cursor: pointer;
        }

        .fb-comment-bubble {
            background: var(--fb-bubble);
            border-radius: 18px;
            padding: 8px 12px;
            max-width: calc(100% - 80px);
        }

        .fb-comment-name {
            font-weight: 700;
            font-size: 13px;
            color: var(--fb-text);
        }

        .fb-comment-text {
            font-size: 14px;
            color: var(--fb-text);
            white-space: pre-wrap;
            word-break: break-word;
        }

        .fb-comment-time {
            font-size: 11px;
            color: var(--fb-muted);
            margin-top: 2px;
            margin-left: 4px;
        }

        .fb-comment-act-btn {
            background: none;
            border: none;
            padding: 0;
            font-size: 12px;
            font-weight: 700;
            color: var(--fb-muted);
            cursor: pointer;
            transition: color .15s;
        }

        .fb-comment-act-btn:hover {
            color: var(--fb-blue);
        }

        .fb-comment-act-btn.danger:hover {
            color: #e41e3f;
        }

        /* Show more button */
        .fb-show-more {
            display: flex;
            align-items: center;
            gap: 6px;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--fb-muted);
            font-size: 13px;
            font-weight: 600;
            padding: 4px 0 8px 40px;
            transition: color .15s;
        }

        .fb-show-more:hover {
            color: var(--fb-blue);
        }

        /* New comment badge */
        .fb-new-badge {
            display: inline-block;
            background: var(--fb-blue);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 8px;
            margin-left: 6px;
            vertical-align: middle;
        }

        /* Edit inline */
        .fb-edit-input {
            width: 100%;
            background: var(--fb-bg);
            border: 1.5px solid var(--fb-blue);
            border-radius: 12px;
            padding: 6px 10px;
            font-size: 14px;
            outline: none;
            color: var(--fb-text);
            margin-top: 4px;
        }

        .fb-edit-actions {
            display: flex;
            gap: 8px;
            margin-top: 6px;
        }

        .fb-edit-save {
            background: var(--fb-blue);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 4px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s;
        }

        .fb-edit-save:hover {
            background: #166fe5;
        }

        .fb-edit-cancel {
            background: var(--fb-bg2);
            color: var(--fb-text);
            border: none;
            border-radius: 8px;
            padding: 4px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        /* firs commernt */
        /* ── First comment celebration ───────────────────── */
        @keyframes rocketUp {
            0% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }

            60% {
                transform: translateY(-120px) scale(1.2);
                opacity: 1;
            }

            100% {
                transform: translateY(-180px) scale(.8);
                opacity: 0;
            }
        }

        @keyframes burstIn {
            0% {
                transform: scale(0) rotate(-10deg);
                opacity: 0;
            }

            60% {
                transform: scale(1.12) rotate(3deg);
                opacity: 1;
            }

            80% {
                transform: scale(.95) rotate(-1deg);
            }

            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        @keyframes burstOut {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            100% {
                transform: scale(.8) translateY(-20px);
                opacity: 0;
            }
        }

        @keyframes confettiFall {
            0% {
                transform: translateY(-10px) rotate(0deg);
                opacity: 1;
            }

            100% {
                transform: translateY(120px) rotate(720deg);
                opacity: 0;
            }
        }

        @keyframes shimmer {

            0%,
            100% {
                background-position: -200% center;
            }

            50% {
                background-position: 200% center;
            }
        }

        .fb-first-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            background: rgba(0, 0, 0, .45);
            backdrop-filter: blur(4px);
            opacity: 0;
            transition: opacity .3s;
        }

        .fb-first-overlay.visible {
            opacity: 1;
            pointer-events: all;
        }

        .fb-first-card {
            position: relative;
            background: var(--fb-bg);
            border-radius: 24px;
            padding: 40px 48px 32px;
            text-align: center;
            max-width: 340px;
            width: 90%;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .35);
            animation: burstIn .5s cubic-bezier(.34, 1.56, .64, 1) forwards;
        }

        .fb-first-card.leaving {
            animation: burstOut .4s ease-in forwards;
        }

        .fb-first-rocket {
            font-size: 52px;
            display: block;
            margin-bottom: 8px;
            animation: rocketUp 1.8s ease-in 1s forwards;
        }

        .fb-first-trophy {
            font-size: 56px;
            display: block;
            margin-bottom: 12px;
        }

        .fb-first-title {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(90deg, #1877f2, #a855f7, #f33e58, #1877f2);
            background-size: 300% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 2s linear infinite;
            margin-bottom: 6px;
        }

        .fb-first-sub {
            font-size: 14px;
            color: var(--fb-muted);
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .fb-first-btn {
            background: var(--fb-blue);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 10px 32px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s, transform .12s;
        }

        .fb-first-btn:hover {
            background: #166fe5;
            transform: scale(1.04);
        }

        /* Confetti pieces */
        .fb-confetti-piece {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 2px;
            animation: confettiFall .9s ease-in forwards;
            pointer-events: none;
        }
    </style>


    <style>
        .fb-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1055;
            background: rgba(0, 0, 0, .55);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: flex-end;
            /* ← bottom */
            justify-content: center;
            animation: fbFadeIn .18s ease both;
        }

        @keyframes fbFadeIn {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        .fb-modal {
            background: var(--fb-bg);
            border-radius: 16px 16px 0 0;
            width: 100%;
            max-width: 860px;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 -8px 40px rgba(0, 0, 0, .3);
            animation: fbSlideUp .28s cubic-bezier(.34, 1.2, .64, 1) both;
            overflow: hidden;
        }

        /* tablet */
        @media (max-width: 768px) {
            .fb-modal {
                max-width: 100%;
                max-height: 88vh;
                border-radius: 12px 12px 0 0;
            }
        }

        /* mobile */
        @media (max-width: 480px) {
            .fb-modal {
                max-height: 95vh;
                border-radius: 10px 10px 0 0;
            }
        }

        @keyframes fbSlideUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .fb-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-bottom: 1px solid var(--fb-border);
            font-weight: 700;
            font-size: 16px;
            color: var(--fb-text);
            flex-shrink: 0;
        }

        /* drag handle */
        .fb-modal-handle {
            width: 36px;
            height: 4px;
            background: var(--fb-border);
            border-radius: 4px;
            margin: 10px auto 0;
            flex-shrink: 0;
        }

        .fb-modal-close {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: none;
            background: var(--fb-bg2);
            color: var(--fb-muted);
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .15s;
        }

        .fb-modal-close:hover {
            background: var(--fb-hover);
        }

        .fb-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 10px 16px;
            display: flex;
            flex-direction: column-reverse;
            /* ← newest at bottom, scroll from bottom */
        }

        .fb-modal-input-row {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px 14px;
            border-top: 1px solid var(--fb-border);
            flex-shrink: 0;
            background: var(--fb-bg);
        }

        .fb-modal-input {
            flex: 1;
            background: var(--fb-input-bg);
            border: none;
            border-radius: 20px;
            padding: 9px 14px;
            font-size: 14px;
            outline: none;
            color: var(--fb-text);
        }

        .fb-modal-input::placeholder {
            color: var(--fb-muted);
        }
    </style>

    {{-- ── Posts ── --}}
    @foreach ($posts as $post)
        @php
            $allComments = $post->comments->sortBy('created_at')->values();
            $previewTwo = $allComments->take(2);
            $totalCount = $allComments->count();
            $first = $allComments->first();
        @endphp

        <div class="fb-card" wire:key="post-{{ $post->id }}">

            {{-- Header --}}
            <div class="fb-card-header">
                @php $adminimage = $post->admin->img_path ? 'storage/'.$post->admin->img_path : 'cars/default.jpg'; @endphp
                <img src="{{ asset($adminimage) }}" class="fb-avatar" alt="Avatar">
                <div class="fb-header-info">
                    <div class="fb-author">
                        {{ $post->admin->name }}
                        <span
                            style="font-weight:400;color:var(--fb-muted);font-size:13px;">({{ $post->admin->role }})</span>
                    </div>
                    <div class="fb-meta">{{ $post->created_at->diffForHumans() }}</div>
                </div>
            </div>

            {{-- Body --}}
            <div class="fb-card-body">
                <p class="fb-content">{{ $post->content }}</p>

                @if ($post->media)
                    @php
                        $ext = strtolower(pathinfo($post->media, PATHINFO_EXTENSION));
                        $isVideo = in_array($ext, ['mp4', 'mov', 'avi', 'wmv']);
                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                    @endphp

                    @if ($isImage)
                        <img src="{{ asset('storage/' . $post->media) }}" class="img-fluid rounded"
                            style="width:100%;max-height:520px;object-fit:cover;border-radius:10px;">
                    @elseif ($isVideo)
                        <div class="fb-video-wrap paused" id="wrap-{{ $post->id }}"
                            onclick="fbToggle({{ $post->id }}, event)">
                            <video id="vid-{{ $post->id }}" preload="metadata" playsinline>
                                <source
                                    src="{{ asset('storage/' . $post->media) }}?v={{ $post->updated_at->timestamp }}"
                                    type="video/mp4">
                            </video>
                            <div class="fb-overlay show" id="ov-{{ $post->id }}">
                                <div class="fb-overlay-ring">
                                    <svg id="ov-icon-{{ $post->id }}" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="fb-bar" onclick="event.stopPropagation()">
                                <div class="fb-scrub" id="scrub-{{ $post->id }}"
                                    onmousedown="fbStartScrub({{ $post->id }}, event)"
                                    onmousemove="fbHoverScrub({{ $post->id }}, event)"
                                    onmouseleave="fbHideTip({{ $post->id }})">
                                    <div class="fb-scrub-track">
                                        <div class="fb-scrub-fill" id="fill-{{ $post->id }}">
                                            <div class="fb-scrub-thumb"></div>
                                        </div>
                                    </div>
                                    <div class="fb-scrub-tip" id="tip-{{ $post->id }}"></div>
                                </div>
                                <div class="fb-btn-row">
                                    <button class="fb-ibtn" onclick="fbToggle({{ $post->id }}, event)">
                                        <svg id="pb-{{ $post->id }}" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z" />
                                        </svg>
                                    </button>
                                    <button class="fb-ibtn" onclick="fbMute({{ $post->id }})">
                                        <svg id="vb-{{ $post->id }}" viewBox="0 0 24 24">
                                            <path
                                                d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02z" />
                                        </svg>
                                    </button>
                                    <span class="fb-time" id="tm-{{ $post->id }}">0:00 / 0:00</span>
                                    <div class="fb-spacer"></div>
                                    <div class="fb-speed-wrap" id="spwrap-{{ $post->id }}">
                                        <button class="fb-speed-btn" id="spbtn-{{ $post->id }}"
                                            onclick="fbSpeedMenu({{ $post->id }}, event)">1×</button>
                                        <div class="fb-speed-menu" id="spmenu-{{ $post->id }}">
                                            @foreach ([0.25, 0.5, 0.75, 1, 1.25, 1.5, 1.75, 2] as $spd)
                                                <div class="fb-speed-opt {{ $spd == 1 ? 'active' : '' }}"
                                                    onclick="fbSetSpeed({{ $post->id }}, {{ $spd }})">
                                                    {{ $spd }}×</div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <button class="fb-ibtn" onclick="fbFull({{ $post->id }})">
                                        <svg viewBox="0 0 24 24">
                                            <path
                                                d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Reaction bar --}}
            <div class="fb-reaction-bar">
                @php $userReaction = $post->reactions->where('user_id', Auth::id())->first(); @endphp

                <button wire:click="react({{ $post->id }}, 'like')" onclick="fbPop(this)"
                    class="fb-react-btn {{ $userReaction && $userReaction->type === 'like' ? 'active-like' : '' }}">
                    <span class="rb-icon">👍</span>
                    <span class="fb-react-count">
                        {{ $post->reactions->where('type', 'like')->count() ?: '' }}
                        <span class="d-none d-sm-inline">@lang('word.like')</span>
                    </span>
                </button>

                <button wire:click="react({{ $post->id }}, 'hate')" onclick="fbPop(this)"
                    class="fb-react-btn {{ $userReaction && $userReaction->type === 'hate' ? 'active-hate' : '' }}">
                    <span class="rb-icon">👎</span>
                    <span class="fb-react-count">
                        {{ $post->reactions->where('type', 'hate')->count() ?: '' }}
                        <span class="d-none d-sm-inline">@lang('word.dislike')</span>
                    </span>
                </button>

                <button wire:click="react({{ $post->id }}, 'love')" onclick="fbPop(this)"
                    class="fb-react-btn {{ $userReaction && $userReaction->type === 'love' ? 'active-love' : '' }}">
                    <span class="rb-icon">❤️</span>
                    <span class="fb-react-count">
                        {{ $post->reactions->where('type', 'love')->count() ?: '' }}
                        <span class="d-none d-sm-inline">@lang('word.love')</span>
                    </span>
                </button>

                {{-- Comment button → opens modal --}}
                <button wire:click="openModal({{ $post->id }})" class="fb-comment-toggle">
                    <span style="font-size:20px;">💬</span>
                    <span class="fb-react-count">
                        {{ $totalCount ?: '' }}
                        <span class="d-none d-sm-inline">@lang('word.comment')</span>
                    </span>
                </button>
            </div>

            {{-- ── 2 comment preview ── --}}
            @if ($totalCount > 0)
                <div class="fb-comments-list" style="padding-bottom:4px;">

                  @foreach ($previewTwo as $comment)
    @php $userimage = $comment->user->img_path ? 'storage/'.$comment->user->img_path : 'cars/default.jpg'; @endphp
    <div class="fb-comment-item" wire:key="preview-comment-{{ $comment->id }}">
        <img src="{{ asset($userimage) }}" class="fb-comment-avatar" alt="Avatar">
        <div style="flex:1;min-width:0;">
            <div class="fb-comment-bubble">
                <div class="fb-comment-name">
                    {{ $comment->user->name }}
                    @if ($first && $comment->id === $first->id)
                        <span class="fb-new-badge">@lang('word.first')</span>
                    @endif
                </div>
                <div class="fb-comment-text">{{ $comment->content }}</div>
            </div>
            <div style="display:flex;align-items:center;gap:12px;margin-top:3px;margin-left:6px;">
                <span class="fb-comment-time">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
@endforeach

                    {{-- View all link --}}
                    @if ($totalCount > 2)
                        <button wire:click="openModal({{ $post->id }})"
                            style="background:none;border:none;padding:2px 0 8px 40px;font-size:13px;font-weight:600;color:var(--fb-muted);cursor:pointer;transition:color .15s;"
                            onmouseover="this.style.color='var(--fb-blue)'"
                            onmouseout="this.style.color='var(--fb-muted)'">
                            @lang('word.view_all') {{ $totalCount }} @lang('word.comments') →
                        </button>
                    @endif

                </div>
            @endif

        </div>

        {{-- Avatar modals --}}
        @foreach ($post->comments as $comment)
            @php $userimage = $comment->user->img_path ? 'storage/'.$comment->user->img_path : 'cars/default.jpg'; @endphp
            <div class="modal fade" id="imgMod{{ $comment->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0" style="background:var(--fb-bg);">
                        <div class="modal-body text-center p-2">
                            <img src="{{ asset($userimage) }}" class="img-fluid rounded-3" alt="Avatar">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    @endforeach

    {{-- ══════════════════════════════════════════
         Facebook-style Comments Modal
    ══════════════════════════════════════════ --}}
    @if ($modalPostId)
        @php
            $modalPost = $posts->firstWhere('id', $modalPostId);
            $modalComments = $modalPost?->comments->sortByDesc('created_at')->values();
            $modalFirst = $modalPost?->comments->sortBy('created_at')->first();
        @endphp

        <div class="fb-modal-backdrop" wire:click.self="closeModal" 
    data-wire-id="{{ $__livewire->getId() }}" >
            <div class="fb-modal">

                {{-- Drag handle --}}
                <div class="fb-modal-handle"></div>

                {{-- Header --}}
                <div class="fb-modal-header">
                    <span>
                        {{ $modalPost?->comments->count() }} @lang('word.comments')
                    </span>
                    <button class="fb-modal-close" wire:click="closeModal">✕</button>
                </div>

                {{-- Comments — newest first visually (column-reverse) --}}
                <div class="fb-modal-body">
                  @forelse ($modalComments as $comment)
    @php $userimage = $comment->user->img_path ? 'storage/'.$comment->user->img_path : 'cars/default.jpg'; @endphp
    <div class="fb-comment-item" wire:key="modal-comment-{{ $comment->id }}" style="margin-bottom:10px;">
        <img src="{{ asset($userimage) }}" class="fb-comment-avatar" alt="Avatar">
        <div style="flex:1;min-width:0;">
            @if ($editingCommentId === $comment->id)
                <input type="text" wire:model.defer="editingContent" class="fb-edit-input">
                <div class="fb-edit-actions">
                    <button wire:click="updateComment" class="fb-edit-save">@lang('word.save')</button>
                    <button wire:click="$set('editingCommentId', null)" class="fb-edit-cancel">@lang('word.cancel')</button>
                </div>
            @else
                <div class="fb-comment-bubble">
                    <div class="fb-comment-name">
                        {{ $comment->user->name }}
                        @if ($modalFirst && $comment->id === $modalFirst->id)
                            <span class="fb-new-badge">@lang('word.first')</span>
                        @endif
                    </div>
                    <div class="fb-comment-text">{{ $comment->content }}</div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;margin-top:3px;margin-left:6px;">
                    <span class="fb-comment-time">{{ $comment->created_at->diffForHumans() }}</span>
                    @if ($comment->user_id === Auth::id())
                        <button wire:click="editComment({{ $comment->id }})" class="fb-comment-act-btn">@lang('word.edit')</button>
                        <button wire:click="deleteComment({{ $comment->id }})" class="fb-comment-act-btn danger">@lang('word.delete')</button>
                    @endif
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="text-center py-5" style="color:var(--fb-muted);font-size:14px;">
        💬 @lang('word.no_comments_yet')
    </div>
@endforelse
                </div>

                {{-- Input --}}
                <div class="fb-modal-input-row">
    @php $meImg = Auth::user()->img_path ? 'storage/'.Auth::user()->img_path : 'cars/default.jpg'; @endphp
    <img src="{{ asset($meImg) }}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;" alt="">
    <input type="text"
        id="modal-comment-input"
        class="fb-modal-input"
        placeholder="{{ __('word.write_a_comment_2') }}"
        onkeydown="if(event.key==='Enter') fbSubmitComment({{ $modalPostId }})">
    <button onclick="fbSubmitComment({{ $modalPostId }})" class="fb-send-btn">
        <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
    </button>
</div>

            </div>
        </div>
    @endif

    {{-- keep all existing @push('scripts') block unchanged --}}


</div>
@push('scripts')
    <script>
   function fbSubmitComment(postId) {
    const input = document.getElementById('modal-comment-input');
    const value = input?.value?.trim();
    if (!value) return;
    input.value = '';

    const wireId = document.querySelector('[data-wire-id]')?.getAttribute('data-wire-id');
    if (!wireId) return;

    Livewire.find(wireId).call('addModalComment', postId, value);
}
        document.addEventListener('livewire:init', () => {
            Livewire.on('firstComment', () => {
                fbFirstCommentCelebration();
            });
        });
        /* ── SVG paths ───────────────────────────────────── */
        const PLAY = 'M8 5v14l11-7z';
        const PAUSE = 'M6 19h4V5H6v14zm8-14v14h4V5h-4z';
        const VOL = 'M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02z';
        const MUTE =
            'M16.5 12A4.5 4.5 0 0 0 14 7.97v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z';

        const fmt = s => isNaN(s) ? '0:00' : Math.floor(s / 60) + ':' + String(Math.floor(s % 60)).padStart(2, '0');
        const el = id => document.getElementById(id);
        const svgD = (id, d) => el(id)?.querySelector('path')?.setAttribute('d', d);

        /* ── Play/Pause ──────────────────────────────────── */
        function fbToggle(id, e) {
            if (e) e.stopPropagation();
            const v = el('vid-' + id),
                wrap = el('wrap-' + id),
                ov = el('ov-' + id);
            if (v.paused) {
                document.querySelectorAll('video').forEach(x => {
                    if (x !== v && !x.paused) x.pause();
                });
                v.play();
                wrap.classList.remove('paused');
                svgD('pb-' + id, PAUSE);
                svgD('ov-icon-' + id, PAUSE);
            } else {
                v.pause();
                wrap.classList.add('paused');
                svgD('pb-' + id, PLAY);
                svgD('ov-icon-' + id, PLAY);
            }
            ov.classList.add('show');
            clearTimeout(ov._t);
            ov._t = setTimeout(() => {
                if (!v.paused) ov.classList.remove('show');
            }, 650);
        }

        /* ── Mute ────────────────────────────────────────── */
        function fbMute(id) {
            const v = el('vid-' + id);
            v.muted = !v.muted;
            svgD('vb-' + id, v.muted ? MUTE : VOL);
        }

        /* ── Scrub ───────────────────────────────────────── */
        let _sid = null,
            _scrubbing = false;

        function fbStartScrub(id, e) {
            _sid = id;
            _scrubbing = true;
            fbDoScrub(id, e);
            const up = () => {
                _scrubbing = false;
                _sid = null;
                window.removeEventListener('mouseup', up);
                window.removeEventListener('mousemove', mv);
            };
            const mv = ev => {
                if (_scrubbing && _sid) fbDoScrub(_sid, ev);
            };
            window.addEventListener('mouseup', up);
            window.addEventListener('mousemove', mv);
        }

        function fbDoScrub(id, e) {
            const v = el('vid-' + id),
                bar = el('scrub-' + id);
            const rect = bar.getBoundingClientRect();
            const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
            if (v.duration) v.currentTime = pct * v.duration;
        }

        function fbHoverScrub(id, e) {
            const v = el('vid-' + id),
                bar = el('scrub-' + id),
                tip = el('tip-' + id);
            if (!v.duration) return;
            const rect = bar.getBoundingClientRect();
            const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
            tip.style.display = 'block';
            tip.style.left = (pct * 100) + '%';
            tip.textContent = fmt(pct * v.duration);
        }

        function fbHideTip(id) {
            const t = el('tip-' + id);
            if (t) t.style.display = 'none';
        }

        /* ── Speed ───────────────────────────────────────── */
        function fbSpeedMenu(id, e) {
            e.stopPropagation();
            const m = el('spmenu-' + id);
            m.classList.toggle('open');
            const close = ev => {
                if (!el('spwrap-' + id)?.contains(ev.target)) {
                    m.classList.remove('open');
                    document.removeEventListener('click', close);
                }
            };
            document.addEventListener('click', close);
        }

        function fbSetSpeed(id, spd) {
            el('vid-' + id).playbackRate = spd;
            el('spbtn-' + id).textContent = spd + '×';
            el('spmenu-' + id).querySelectorAll('.fb-speed-opt').forEach(o => {
                o.classList.toggle('active', parseFloat(o.textContent) === spd);
            });
            el('spmenu-' + id).classList.remove('open');
        }

        /* ── Fullscreen ──────────────────────────────────── */
        function fbFull(id) {
            const wrap = el('wrap-' + id);
            const vid = el('vid-' + id);

            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else if (wrap.requestFullscreen) {
                wrap.requestFullscreen(); // Chrome / Firefox
            } else if (vid.webkitEnterFullscreen) {
                vid.webkitEnterFullscreen(); // ← Safari fix
            }
        }

        /* ── Reaction pop ────────────────────────────────── */
        function fbPop(btn) {
            btn.classList.remove('pop');
            void btn.offsetWidth;
            btn.classList.add('pop');
            btn.addEventListener('animationend', () => btn.classList.remove('pop'), {
                once: true
            });
        }

        /* ── Show more comments ──────────────────────────── */
        /* ── Show more comments ──────────────────────────── */
        function fbShowMore(id) {
            const more = el('more-' + id);
            const btnMore = el('showmore-' + id);
            const btnLess = el('showless-' + id);
            more.style.display = 'block';
            btnMore.style.display = 'none';
            btnLess.style.display = 'flex'; // ← show "Show less"
        }

        /* ── Show less comments ──────────────────────────── */
        function fbShowLess(id) {
            const more = el('more-' + id);
            const btnMore = el('showmore-' + id);
            const btnLess = el('showless-' + id);
            more.style.display = 'none';
            btnMore.style.display = 'flex'; // ← show "View X more"
            btnLess.style.display = 'none';

            // Scroll back up to the comment section smoothly
            el('more-' + id)?.closest('.fb-comments-list')?.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }
        /* ── First comment celebration ───────────────────── */
        function fbFirstCommentCelebration() {
            // Build overlay
            const overlay = document.createElement('div');
            overlay.className = 'fb-first-overlay';
            overlay.innerHTML = `
        <div class="fb-first-card" id="fb-first-card">
            <span class="fb-first-trophy">🏆</span>
            <span class="fb-first-rocket">🚀</span>
            <div class="fb-first-title">@lang('word.you_are_first')</div>
            <div class="fb-first-sub">You left the very first comment<br>on this post. Legend! 🎉</div>
            <button class="fb-first-btn" onclick="fbDismissFirst()">@lang('word.awesome')</button>
        </div>
    `;
            document.body.appendChild(overlay);
            window._fbFirstOverlay = overlay;

            // Trigger visible
            requestAnimationFrame(() => requestAnimationFrame(() => overlay.classList.add('visible')));

            // Shoot confetti
            const card = overlay.querySelector('#fb-first-card');
            const colors = ['#1877f2', '#a855f7', '#f33e58', '#f59e0b', '#10b981', '#fff'];
            for (let i = 0; i < 28; i++) {
                const c = document.createElement('div');
                c.className = 'fb-confetti-piece';
                c.style.cssText = `
            left: ${10 + Math.random() * 80}%;
            top: ${Math.random() * 40}%;
            background: ${colors[Math.floor(Math.random() * colors.length)]};
            animation-delay: ${Math.random() * .6}s;
            animation-duration: ${.7 + Math.random() * .8}s;
            transform: rotate(${Math.random()*360}deg);
            border-radius: ${Math.random() > .5 ? '50%' : '2px'};
        `;
                card.appendChild(c);
            }

            // Auto-dismiss after 5s
            window._fbFirstTimer = setTimeout(fbDismissFirst, 5000);
        }

        function fbDismissFirst() {
            clearTimeout(window._fbFirstTimer);
            const overlay = window._fbFirstOverlay;
            if (!overlay) return;
            const card = overlay.querySelector('#fb-first-card');
            card.classList.add('leaving');
            overlay.style.opacity = '0';
            setTimeout(() => overlay.remove(), 400);
        }
        /* ── Init videos ─────────────────────────────────── */
        function fbInit() {
            document.querySelectorAll('[id^="vid-"]').forEach(v => {
                if (v._fbInited) return; // ← skip already initialized videos
                v._fbInited = true; // ← mark as initialized
                v.load();

                const id = v.id.replace('vid-', '');
                v.addEventListener('timeupdate', () => {
                    if (!v.duration) return;
                    const f = el('fill-' + id),
                        t = el('tm-' + id);
                    if (f) f.style.width = (v.currentTime / v.duration * 100) + '%';
                    if (t) t.textContent = fmt(v.currentTime) + ' / ' + fmt(v.duration);
                });
                v.addEventListener('ended', () => {
                    el('wrap-' + id)?.classList.add('paused');
                    svgD('pb-' + id, PLAY);
                    svgD('ov-icon-' + id, PLAY);
                    el('ov-' + id)?.classList.add('show');
                });
            });

            const obs = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    const v = en.target;
                    if (!en.isIntersecting && !v.paused) {
                        const id = v.id.replace('vid-', '');
                        v.pause();
                        el('wrap-' + id)?.classList.add('paused');
                        svgD('pb-' + id, PLAY);
                        svgD('ov-icon-' + id, PLAY);
                    }
                });
            }, {
                threshold: .2
            });

            document.querySelectorAll('[id^="vid-"]').forEach(v => obs.observe(v));
        }
        document.addEventListener('DOMContentLoaded', fbInit);
        document.addEventListener('livewire:navigated', fbInit);
        document.addEventListener('livewire:updated', fbInit);
    </script>
@endpush

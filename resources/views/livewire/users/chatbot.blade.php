<div>
    <style>
        .cb-fab {
            position: fixed;
            bottom: 28px;
            right: 28px;
            z-index: 1050;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, #b91c1c, #7f1d1d);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(185, 28, 28, 0.45);
            transition: transform 0.2s, box-shadow 0.2s;
            animation: cb-pulse 2.5s ease-in-out infinite;
        }

        .cb-fab:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 28px rgba(185, 28, 28, 0.6);
        }

        @keyframes cb-pulse {

            0%,
            100% {
                box-shadow: 0 4px 20px rgba(185, 28, 28, 0.45);
            }

            50% {
                box-shadow: 0 4px 32px rgba(185, 28, 28, 0.7);
            }
        }

        .cb-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 16px;
            height: 16px;
            background: #22c55e;
            border-radius: 50%;
            border: 2px solid white;
            animation: cb-blink 2s ease-in-out infinite;
        }

        @keyframes cb-blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
        }

        .cb-window {
            position: fixed;
            bottom: 100px;
            right: 28px;
            z-index: 1049;
            width: 360px;
            max-height: 560px;
            display: flex;
            flex-direction: column;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            animation: cb-slideup 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) both;
            background: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
        }

        @keyframes cb-slideup {
            from {
                transform: translateY(30px) scale(0.95);
                opacity: 0;
            }

            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        @media(max-width: 480px) {
            .cb-window {
                right: 12px;
                left: 12px;
                width: auto;
                bottom: 90px;
            }

            .cb-fab {
                bottom: 20px;
                right: 16px;
            }
        }

        .cb-header {
            background: linear-gradient(135deg, #b91c1c, #7f1d1d);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .cb-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .cb-header-text {
            flex: 1;
        }

        .cb-header-name {
            font-weight: 700;
            font-size: 0.92rem;
            color: #fff;
            line-height: 1.2;
        }

        .cb-header-status {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.75);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .cb-online-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #4ade80;
        }

        .cb-close-btn {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #fff;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            transition: background 0.15s;
        }

        .cb-close-btn:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .cb-clear-btn {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.65);
            font-size: 0.7rem;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 6px;
            transition: color 0.15s;
        }

        .cb-clear-btn:hover {
            color: #fff;
        }

        .cb-messages {
            flex: 1;
            overflow-y: auto;
            padding: 14px 14px 8px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 380px;
            scroll-behavior: smooth;
        }

        .cb-msg {
            display: flex;
            gap: 8px;
            animation: cb-msgin 0.25s ease both;
        }

        @keyframes cb-msgin {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cb-msg.user {
            flex-direction: row-reverse;
        }

        .cb-msg-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }

        .cb-msg.assistant .cb-msg-avatar {
            background: linear-gradient(135deg, #b91c1c, #7f1d1d);
        }

        .cb-msg.user .cb-msg-avatar {
            background: var(--bs-secondary-bg);
            border: 1px solid var(--bs-border-color);
        }

        .cb-bubble {
            max-width: 78%;
            padding: 9px 13px;
            border-radius: 16px;
            font-size: 0.84rem;
            line-height: 1.55;
            white-space: normal;
            word-break: break-word;
        }

        .cb-msg.assistant .cb-bubble {
            background: var(--bs-tertiary-bg);
            color: var(--bs-body-color);
            border-radius: 4px 16px 16px 16px;
        }

        .cb-msg.user .cb-bubble {
            background: linear-gradient(135deg, #b91c1c, #991b1b);
            color: #fff;
            border-radius: 16px 4px 16px 16px;
        }

        .cb-time {
            font-size: 0.65rem;
            color: var(--bs-secondary-color);
            margin-top: 3px;
            text-align: right;
        }

        .cb-msg.assistant .cb-time {
            text-align: left;
        }

        .cb-typing {
            display: flex;
            gap: 4px;
            align-items: center;
            padding: 10px 14px;
        }

        .cb-typing span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--bs-secondary-color);
            animation: cb-dot 1s infinite ease-in-out;
        }

        .cb-typing span:nth-child(2) {
            animation-delay: 0.15s;
        }

        .cb-typing span:nth-child(3) {
            animation-delay: 0.3s;
        }

        @keyframes cb-dot {

            0%,
            80%,
            100% {
                transform: scale(0.7);
                opacity: 0.4;
            }

            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .cb-input-row {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px 12px;
            border-top: 1px solid var(--bs-border-color);
            flex-shrink: 0;
        }

        .cb-input {
            flex: 1;
            background: var(--bs-tertiary-bg);
            border: 1.5px solid var(--bs-border-color);
            border-radius: 20px;
            padding: 8px 14px;
            font-size: 0.84rem;
            color: var(--bs-body-color);
            outline: none;
            transition: border-color 0.2s;
        }

        .cb-input:focus {
            border-color: #b91c1c;
        }

        .cb-input::placeholder {
            color: var(--bs-secondary-color);
        }

        .cb-send {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #b91c1c, #7f1d1d);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: opacity 0.2s, transform 0.15s;
            box-shadow: 0 2px 8px rgba(185, 28, 28, 0.3);
        }

        .cb-send:hover {
            opacity: 0.88;
            transform: scale(1.05);
        }

        .cb-send:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            transform: none;
        }

        .cb-send svg {
            fill: #fff;
            width: 16px;
            height: 16px;
        }

        .cb-suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 0 12px 10px;
        }

        .cb-suggestion {
            background: var(--bs-tertiary-bg);
            border: 1px solid var(--bs-border-color);
            border-radius: 14px;
            padding: 4px 10px;
            font-size: 0.75rem;
            color: var(--bs-body-color);
            cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
        }

        .cb-suggestion:hover {
            border-color: #b91c1c;
            background: rgba(185, 28, 28, 0.06);
        }
    </style>

    {{-- FAB button --}}
    <button class="cb-fab" wire:click="toggle" aria-label="Chat">
        @if ($isOpen)
            <svg width="22" height="22" viewBox="0 0 24 24" fill="white">
                <path
                    d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
            </svg>
        @else
            <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                <path
                    d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z" />
            </svg>
            <div class="cb-badge"></div>
        @endif
    </button>

    {{-- Chat window --}}
    @if ($isOpen)
        <div class="cb-window">

            {{-- Header --}}
            <div class="cb-header">
                <div class="cb-avatar">🩸</div>
                <div class="cb-header-text">
                    <div class="cb-header-name">@lang('word.chatbot_name')</div>
                    <div class="cb-header-status">
                        <div class="cb-online-dot"></div>
                        @lang('word.chatbot_online')
                    </div>
                </div>
                <button class="cb-clear-btn" wire:click="clearChat" title="@lang('word.clear_chat')">
                    🗑
                </button>
                <button class="cb-close-btn" wire:click="toggle">✕</button>
            </div>

            {{-- Messages --}}
            <div class="cb-messages" id="cb-messages-list">
                @foreach ($messages as $msg)
                    <div class="cb-msg {{ $msg['role'] }}">
                        <div class="cb-msg-avatar">
                            {{ $msg['role'] === 'assistant' ? '🩸' : '👤' }}
                        </div>
                        <div>
                            <div class="cb-bubble">{{ $msg['content'] }}</div>
                            <div class="cb-time">{{ $msg['time'] }}</div>
                        </div>
                    </div>
                @endforeach

                @if ($isTyping)
                    <div class="cb-msg assistant">
                        <div class="cb-msg-avatar">🩸</div>
                        <div class="cb-bubble cb-typing">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Quick suggestions (only if no messages yet beyond greeting) --}}
            @if (count($messages) <= 1)
                <div class="cb-suggestions">
                    @foreach ([__('word.chatbot_q1'), __('word.chatbot_q2'), __('word.chatbot_q3'), __('word.chatbot_q4')] as $suggestion)
                        <button class="cb-suggestion" wire:click="quickSend('{{ addslashes($suggestion) }}')">
                            {{ $suggestion }}
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Input --}}
            <div class="cb-input-row">
                <input type="text" id="cb-input" class="cb-input" wire:model.live="input" wire:keydown.enter="send"
                    x-on:clear-input.window="$el.value = ''; $el.dispatchEvent(new Event('input'))"
                    placeholder="{{ __('word.chatbot_placeholder') }}"
                    @if ($isTyping) disabled @endif>
                <button class="cb-send" wire:click="send" onclick="window.__cbSent = true"
                    @if ($isTyping || empty(trim($input))) disabled @endif>
                    <svg viewBox="0 0 24 24">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z" />
                    </svg>
                </button>
            </div>

        </div>

        <script>
            // Auto-scroll to bottom when new messages arrive
            (function() {
                const list = document.getElementById('cb-messages-list');
                if (list) list.scrollTop = list.scrollHeight;
            })();
            document.addEventListener('livewire:updated', () => {
                const input = document.getElementById('cb-input');
                if (input && input.value && window.__cbSent) {
                    input.value = '';
                    window.__cbSent = false;
                }
            });
        </script>
    @endif
</div>

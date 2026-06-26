<div>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Mulish:wght@300;400;500;600&display=swap" rel="stylesheet">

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
            --p-red-dim: rgba(185,28,28,0.12);
            --p-input-bg: #faf9f7;
            --p-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.05);
            --p-shadow-lg: 0 8px 32px rgba(0,0,0,0.10);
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
            --p-red-soft: rgba(239,68,68,0.08);
            --p-red-dim: rgba(239,68,68,0.15);
            --p-input-bg: #111113;
            --p-shadow: 0 1px 3px rgba(0,0,0,0.3), 0 4px 16px rgba(0,0,0,0.25);
            --p-shadow-lg: 0 8px 32px rgba(0,0,0,0.4);
        }

        .po-wrap {
            font-family: var(--p-font-body);
            background: var(--p-bg);
            min-height: 100vh;
            padding: 2rem 1rem 4rem;
            color: var(--p-text);
            transition: background 0.3s, color 0.3s;
        }

        .po-inner { max-width: 680px; margin: 0 auto; }

        /* ── Composer card ── */
        .po-composer {
            background: var(--p-surface);
            border-radius: var(--p-radius);
            box-shadow: var(--p-shadow-lg);
            overflow: hidden;
            margin-bottom: 2rem;
            transition: background 0.3s, box-shadow 0.3s;
            animation: fadeUp 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .po-composer-head {
            padding: 1.1rem 1.5rem 0.8rem;
            border-bottom: 1px solid var(--p-border);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: border-color 0.3s;
        }

        .po-composer-head-icon {
            width: 34px; height: 34px;
            background: var(--p-red-dim);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--p-red);
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .po-composer-title {
            font-family: var(--p-font-head);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--p-text);
            margin: 0;
        }

        .po-composer-body { padding: 1.4rem 1.5rem; }

        /* ── Textarea ── */
        .po-textarea-wrap { position: relative; margin-bottom: 1rem; }

        .po-textarea {
            width: 100%;
            background: var(--p-input-bg);
            border: 1.5px solid var(--p-border);
            border-radius: 12px;
            padding: 12px 14px;
            font-family: var(--p-font-body);
            font-size: 0.92rem;
            color: var(--p-text);
            resize: vertical;
            min-height: 110px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.3s, color 0.3s;
            line-height: 1.6;
        }
        .po-textarea:focus {
            border-color: var(--p-red);
            box-shadow: 0 0 0 3px var(--p-red-dim);
        }
        .po-char-count {
            position: absolute;
            bottom: 10px; right: 12px;
            font-size: 0.7rem;
            color: var(--p-muted);
            font-family: var(--p-font-head);
            pointer-events: none;
        }
        .po-char-count.warn { color: #f59e0b; }
        .po-char-count.over { color: #ef4444; }

        /* ── Media upload ── */
        .po-upload-zone {
            border: 2px dashed var(--p-border);
            border-radius: 12px;
            padding: 1.25rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            margin-bottom: 1rem;
            position: relative;
        }
        .po-upload-zone:hover { border-color: var(--p-red); background: var(--p-surface2); }
        .po-upload-zone input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .po-upload-icon {
            font-size: 1.6rem;
            display: block;
            margin-bottom: 6px;
        }
        .po-upload-label {
            font-size: 0.8rem;
            color: var(--p-muted);
            font-weight: 600;
        }
        .po-upload-sub {
            font-size: 0.72rem;
            color: var(--p-muted);
            margin-top: 3px;
        }

        /* ── Loading bar ── */
        .po-progress {
            height: 4px;
            background: var(--p-border);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 8px;
        }
        .po-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--p-red), #f87171, var(--p-red));
            background-size: 200% auto;
            animation: progressShimmer 1.2s linear infinite;
            border-radius: 4px;
        }
        @keyframes progressShimmer {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        /* ── Preview ── */
        .po-preview {
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 1rem;
            background: var(--p-surface2);
            position: relative;
            border: 1px solid var(--p-border);
        }
        .po-preview img { width: 100%; max-height: 260px; object-fit: cover; display: block; }
        .po-preview video { width: 100%; max-height: 260px; display: block; border-radius: 0; }
        .po-preview-remove {
            position: absolute;
            top: 8px; right: 8px;
            background: rgba(0,0,0,0.55);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 28px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            font-size: 0.75rem;
            transition: background 0.2s;
        }
        .po-preview-remove:hover { background: rgba(239,68,68,0.85); }

        /* ── Footer bar ── */
        .po-composer-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 0.5rem;
            border-top: 1px solid var(--p-border);
            margin-top: 0.5rem;
        }

        /* ── Submit button ── */
        .po-submit {
            background: var(--p-red);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-family: var(--p-font-body);
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: opacity 0.2s, transform 0.15s;
            min-width: 130px;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .po-submit:hover:not(:disabled) { opacity: 0.88; transform: translateY(-1px); }
        .po-submit:disabled {
            background: linear-gradient(90deg, var(--p-red), #f87171, var(--p-red));
            background-size: 200% auto;
            animation: progressShimmer 1.2s linear infinite;
            cursor: not-allowed;
            transform: none;
        }

        /* ── Bouncing dots ── */
        .po-dots { display: inline-flex; gap: 4px; align-items: center; }
        .po-dots span { width: 5px; height: 5px; border-radius: 50%; background: #fff; animation: dotBounce 0.7s infinite ease-in-out; }
        .po-dots span:nth-child(1){animation-delay:0s}
        .po-dots span:nth-child(2){animation-delay:0.15s}
        .po-dots span:nth-child(3){animation-delay:0.3s}
        @keyframes dotBounce {
            0%,80%,100%{transform:translateY(0);opacity:.6}
            40%{transform:translateY(-5px);opacity:1}
        }

        /* ── Error text ── */
        .po-err { font-size: 0.75rem; color: #ef4444; margin-top: 5px; display: block; }
    </style>

    <div class="po-wrap">
        <div class="po-inner">

            {{-- ── Composer ── --}}
            <div class="po-composer">
                <div class="po-composer-head">
                    <div class="po-composer-head-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/>
                        </svg>
                    </div>
                    <p class="po-composer-title">@lang('word.add_new_post')</p>
                </div>

                <div class="po-composer-body">
                    <form wire:submit.prevent="save">

                        {{-- Content --}}
                        <div class="po-textarea-wrap">
                            <textarea
                                wire:model="content"
                                id="content"
                                class="po-textarea"
                                rows="4"
                                placeholder="{{ __('word.whats_on_your_mind') ?? "What's on your mind?" }}"
                                maxlength="610"
                                oninput="updateCount(this)"
                            ></textarea>
                            <span class="po-char-count" id="charCount">0 / 610</span>
                        </div>
                        @error('content') <span class="po-err" style="margin-top:-10px;margin-bottom:10px;display:block;">{{ $message }}</span> @enderror

                        {{-- Media upload zone --}}
                        @if (!$media)
                            <div class="po-upload-zone">
                                <input type="file" wire:model="media" accept="image/*,video/*">
                                <span class="po-upload-icon">📎</span>
                                <div class="po-upload-label">@lang('word.media')</div>
                                <div class="po-upload-sub">JPG, PNG, GIF, MP4, MOV · max 10 MB</div>
                            </div>
                        @endif
                        @error('media') <span class="po-err">{{ $message }}</span> @enderror

                        {{-- Upload progress --}}
                        <div wire:loading wire:target="media">
                            <div class="po-progress"><div class="po-progress-bar"></div></div>
                            <p style="font-size:0.75rem;color:var(--p-muted);margin-bottom:10px;">@lang('word.loading_media')</p>
                        </div>

                        {{-- Preview --}}
                        @if ($media)
                            @php $ext = strtolower($media->getClientOriginalExtension()); @endphp
                            <div class="po-preview">
                                @if (in_array($ext, ['jpg','jpeg','png','gif']))
                                    <img src="{{ $media->temporaryUrl() }}" alt="preview">
                                @elseif(in_array($ext, ['mp4','mov','avi','wmv']))
                                    <video controls playsinline muted>
                                        <source src="{{ $media->temporaryUrl() }}" type="video/mp4">
                                    </video>
                                @else
                                    <div style="padding:1rem;font-size:0.82rem;color:var(--p-muted);">
                                        📄 {{ $media->getClientOriginalName() }}
                                    </div>
                                @endif
                                <button type="button" class="po-preview-remove" wire:click="$set('media', null)" title="Remove">✕</button>
                            </div>
                        @endif

                        {{-- Footer --}}
                        <div class="po-composer-footer">
                            <button type="submit" class="po-submit"
                                wire:loading.attr="disabled"
                                wire:target="save, media">

                                {{-- Default label --}}
                                <span wire:loading.remove wire:target="save">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:5px"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                    @lang('word.save_post')
                                </span>

                                {{-- Saving state --}}
                                <span style="display:none" wire:loading.inline-flex wire:target="save"
                                    class="align-items-center gap-2">
                                    <span class="po-dots"><span></span><span></span><span></span></span>
                                    @lang('word.saving')
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        function updateCount(el) {
            const len = el.value.length;
            const counter = document.getElementById('charCount');
            if (!counter) return;
            counter.textContent = len + ' / 610';
            counter.className = 'po-char-count' + (len > 580 ? ' over' : len > 500 ? ' warn' : '');
        }
    </script>
</div>
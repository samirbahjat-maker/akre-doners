<div>
    <style>
        .cm-badge-unread {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #dc2626;
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 20px;
            padding: 0 5px;
        }

        .cm-row {
            cursor: pointer;
            transition: background 0.15s;
        }

        .cm-row:hover {
            background: var(--bs-tertiary-bg);
        }

        .cm-row.unread td {
            font-weight: 600;
        }

        .cm-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1060;
            background: rgba(0, 0, 0, .5);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            animation: cmFade .18s ease both;
        }

        @keyframes cmFade {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        .cm-modal {
            background: var(--bs-body-bg);
            border-radius: 14px;
            width: 100%;
            max-width: 560px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .35);
            overflow: hidden;
            animation: cmPop .22s cubic-bezier(.34, 1.56, .64, 1) both;
        }

        @keyframes cmPop {
            from {
                transform: scale(.94) translateY(20px);
                opacity: 0;
            }

            to {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        .cm-modal-header {
            background: linear-gradient(135deg, #7f1d1d, #b91c1c);
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fff;
        }

        .cm-modal-body {
            padding: 1.25rem;
        }

        .cm-meta-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            color: var(--bs-secondary-color);
            margin-bottom: 6px;
        }

        .cm-message-box {
            background: var(--bs-tertiary-bg);
            border-radius: 10px;
            padding: 1rem;
            font-size: 0.9rem;
            line-height: 1.7;
            color: var(--bs-body-color);
            margin-top: 1rem;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .cm-modal-footer {
            padding: 0.75rem 1.25rem;
            border-top: 1px solid var(--bs-border-color);
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }
    </style>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0">
                @lang('word.contact_messages')
                @if ($unreadCount > 0)
                    <span class="cm-badge-unread ms-2">{{ $unreadCount }}</span>
                @endif
            </h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover m-0">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>@lang('word.name')</th>
                            <th>@lang('word.email_address')</th>
                            <th>@lang('word.subject')</th>
                            <th>@lang('word.status')</th>
                            <th>@lang('word.time')</th>
                            <th>@lang('word.action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($messages as $msg)
                            <tr class="cm-row {{ $msg->status === 'unread' ? 'unread' : '' }}"
                                wire:click="open({{ $msg->id }})">
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($msg->status === 'unread')
                                        <span
                                            style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#dc2626;margin-right:6px;"></span>
                                    @endif
                                    {{ $msg->name }}
                                </td>
                                <td>{{ $msg->email }}</td>
                                <td>{{ Str::limit($msg->subject, 40) }}</td>
                                <td>
                                    @if ($msg->status === 'unread')
                                        <span class="badge text-bg-danger">@lang('word.unread')</span>
                                    @else
                                        <span class="badge text-bg-secondary">@lang('word.read')</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;font-size:0.8rem;color:var(--bs-secondary-color);">
                                    {{ $msg->created_at->diffForHumans() }}
                                </td>
                                <td>
                                    <button wire:click.stop="delete({{ $msg->id }})"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('{{ __('word.confirm_delete') }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;"></i>
                                    @lang('word.no_messages_yet')
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Message detail modal --}}
    @if ($selectedMessage)
        <div class="cm-modal-backdrop" wire:click.self="close">
            <div class="cm-modal">

                <div class="cm-modal-header">
                    <div>
                        <div style="font-weight:700;font-size:1rem;">{{ $selectedMessage->subject }}</div>
                        <div style="font-size:0.75rem;opacity:.8;">
                            {{ $selectedMessage->created_at->translatedFormat('d M Y, h:i A') }}</div>
                    </div>
                    <button wire:click="close"
                        style="background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;">
                        ✕
                    </button>
                </div>

                <div class="cm-modal-body">

                    <div class="cm-meta-row">
                        <i class="bi bi-person-fill"></i>
                        <strong>{{ $selectedMessage->name }}</strong>
                    </div>
                    <div class="cm-meta-row">
                        <i class="bi bi-envelope-fill"></i>
                        <a href="mailto:{{ $selectedMessage->email }}"
                            style="color:inherit;">{{ $selectedMessage->email }}</a>
                    </div>

                    <div class="cm-message-box">{{ $selectedMessage->message }}</div>

                </div>

                <div class="cm-modal-footer">
                    <div class="btn-group btn-group-sm">

                        <button type="button"
                            onclick="window.open('https://mail.google.com/mail/?view=cm&to={{ $selectedMessage->email }}&su=Re: {{ urlencode($selectedMessage->subject) }}')"
                            class="btn btn-outline-primary" title="Open in Gmail">
                            <i class="bi bi-reply-fill me-1"></i>
                            @lang('word.reply')
                            <i class="bi bi-google"></i>

                        </button>
                    </div>
                    <button wire:click="delete({{ $selectedMessage->id }})" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash me-1"></i>
                        @lang('word.delete')
                    </button>
                    <button wire:click="close" class="btn btn-sm btn-secondary">
                        @lang('word.close')
                    </button>
                </div>

            </div>
        </div>
    @endif
</div>

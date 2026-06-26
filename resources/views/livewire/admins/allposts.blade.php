<div>
    <style>
        .post-card {
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
            border: 1px solid #dee2e6;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }

        [data-bs-theme="dark"] .post-card {
            background: #2b2d2f;
            border-color: #3a3b3c;
        }

        .post-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
        }

        .post-card-media {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #000;
        }

        .post-card-media-placeholder {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #f0f2f5, #e4e6eb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        [data-bs-theme="dark"] .post-card-media-placeholder {
            background: linear-gradient(135deg, #3a3b3c, #242526);
        }

        .post-card-body {
            padding: 12px 14px;
        }

        .post-card-author {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .post-card-author img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .post-card-content {
            font-size: 13px;
            color: #444;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.5;
        }

        [data-bs-theme="dark"] .post-card-content {
            color: #b0b3b8;
        }

        .post-card-stats {
            display: flex;
            gap: 12px;
            margin-top: 10px;
            font-size: 12px;
            color: #65676b;
        }

        /* Preview Modal */
        .preview-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .6);
            backdrop-filter: blur(4px);
            z-index: 1055;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            animation: fadeIn .2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .preview-modal {
            background: #fff;
            border-radius: 16px;
            max-width: 540px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .3);
            animation: slideUp .25s cubic-bezier(.34, 1.56, .64, 1);
        }

        [data-bs-theme="dark"] .preview-modal {
            background: #242526;
            color: #e4e6eb;
        }

        @keyframes slideUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px 12px;
            border-bottom: 1px solid #e4e6eb;
            position: sticky;
            top: 0;
            background: inherit;
            z-index: 1;
        }

        [data-bs-theme="dark"] .preview-header {
            border-color: #3a3b3c;
        }

        .preview-close {
            background: #f0f2f5;
            border: none;
            border-radius: 50%;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            color: #444;
            transition: background .15s;
        }

        .preview-close:hover {
            background: #e4e6eb;
        }

        [data-bs-theme="dark"] .preview-close {
            background: #3a3b3c;
            color: #e4e6eb;
        }

        .preview-author {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px 10px;
        }

        .preview-author img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
        }

        .preview-content {
            padding: 0 20px 14px;
            font-size: 15px;
            line-height: 1.6;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .preview-media img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
        }

        .preview-media video {
            width: 100%;
            max-height: 400px;
            background: #000;
        }

        .preview-stats {
            display: flex;
            gap: 20px;
            padding: 12px 20px;
            border-top: 1px solid #e4e6eb;
            font-size: 13px;
            color: #65676b;
        }

        [data-bs-theme="dark"] .preview-stats {
            border-color: #3a3b3c;
        }

        .preview-stat {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .preview-actions {
            display: flex;
            gap: 8px;
            padding: 12px 20px 16px;
        }

        .search-bar {
            max-width: 340px;
        }
    </style>

    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold">@lang('word.all_posts_2')</h4>
            <small class="text-muted">@lang('word.total') @lang('word.posts') : {{ $posts->total() }}</small>
        </div>
        <div class="search-bar">
            <div class="input-group">
                <span class="input-group-text bg-transparent">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                    placeholder="{{ __('word.search_posts') }}">
            </div>
        </div>
    </div>

    {{-- Posts Grid --}}
    @if ($posts->count())
        <div class="row g-3">
            @foreach ($posts as $post)
                @php
                    $adminImg = $post->admin->img_path
                        ? asset('storage/' . $post->admin->img_path)
                        : asset('cars/default.jpg');
                    $ext = $post->media ? strtolower(pathinfo($post->media, PATHINFO_EXTENSION)) : null;
                    $isImage = $ext && in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
                    $isVideo = $ext && in_array($ext, ['mp4', 'mov', 'avi', 'wmv']);
                @endphp

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="post-card" wire:click="showPreview({{ $post->id }})">

                        {{-- Media thumbnail --}}
                        @if ($isImage)
                            <img src="{{ asset('storage/' . $post->media) }}" class="post-card-media" alt="Media">
                        @elseif ($isVideo)
                            <div class="post-card-media-placeholder" style="position:relative;">
                                <video class="post-card-media" muted preload="metadata"
                                    src="{{ asset('storage/' . $post->media) }}#t=0.5"></video>
                                <div
                                    style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.3);border-radius:0;">
                                    <div
                                        style="background:rgba(0,0,0,.6);border-radius:50%;width:48px;height:48px;display:flex;align-items:center;justify-content:center;">
                                        <svg fill="#fff" width="22" height="22" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="post-card-media-placeholder">📝</div>
                        @endif

                        {{-- Card body --}}
                        <div class="post-card-body">
                            <div class="post-card-author">
                                <img src="{{ $adminImg }}" alt="Avatar">
                                <div>
                                    <div style="font-weight:700;font-size:13px;">{{ $post->admin->name }}</div>
                                    <div style="font-size:11px;color:#65676b;">{{ $post->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                            <div class="post-card-content">{{ $post->content }}</div>
                            <div class="post-card-stats">
                                <span>👍 {{ $post->reactions->where('type', 'like')->count() }}</span>
                                <span>❤️ {{ $post->reactions->where('type', 'love')->count() }}</span>
                                <span>💬 {{ $post->comments->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    @else
        <div class="text-center py-5 text-muted">
            <div style="font-size:48px;">📭</div>
            <h5 class="mt-3">@lang('word.no_posts_found')</h5>
            @if ($search)
                <p>@lang('word.no_results_for')<strong>{{ $search }}</strong>"</p>
                <button wire:click="$set('search','')" class="btn btn-outline-secondary btn-sm">@lang('word.clear_search')</button>
            @endif
        </div>
    @endif

    {{-- Preview Modal --}}
    @if ($previewPost)
        <div class="preview-overlay" wire:click.self="closePreview">
            <div class="preview-modal">

                {{-- Modal header --}}
                <div class="preview-header">
                    <span class="fw-bold fs-6">@lang('word.post_preview')</span>
                    <button class="preview-close" wire:click="closePreview">✕</button>
                </div>

                {{-- Author --}}
                <div class="preview-author">
                    @php
                        $pImg = $previewPost->admin->img_path
                            ? asset('storage/' . $previewPost->admin->img_path)
                            : asset('cars/default.jpg');
                        $pExt = $previewPost->media
                            ? strtolower(pathinfo($previewPost->media, PATHINFO_EXTENSION))
                            : null;
                        $pIsImage = $pExt && in_array($pExt, ['jpg', 'jpeg', 'png', 'gif']);
                        $pIsVideo = $pExt && in_array($pExt, ['mp4', 'mov', 'avi', 'wmv']);
                    @endphp
                    <img src="{{ $pImg }}" alt="Avatar">
                    <div>
                        <div style="font-weight:700;font-size:14px;">
                            {{ $previewPost->admin->name }}
                            <span
                                style="font-weight:400;color:#65676b;font-size:12px;">({{ $previewPost->admin->role }})</span>
                        </div>
                        <div style="font-size:12px;color:#65676b;">{{ $previewPost->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="preview-content">{{ $previewPost->content }}</div>

                {{-- Media --}}
                @if ($previewPost->media)
                    <div class="preview-media">
                        @if ($pIsImage)
                            <img src="{{ asset('storage/' . $previewPost->media) }}" alt="Media">
                        @elseif ($pIsVideo)
                            <video controls playsinline
                                src="{{ asset('storage/' . $previewPost->media) }}?v={{ $previewPost->updated_at->timestamp }}">
                            </video>
                        @endif
                    </div>
                @endif

                {{-- Stats --}}
                <div class="preview-stats">
                    <div class="preview-stat">👍 {{ $previewPost->reactions->where('type', 'like')->count() }} @lang('word.likes')
                    </div>
                    <div class="preview-stat">👎 {{ $previewPost->reactions->where('type', 'hate')->count() }} @lang('word.dislikes')
                    </div>
                    <div class="preview-stat">❤️ {{ $previewPost->reactions->where('type', 'love')->count() }} @lang('word.loves')
                    </div>
                    <div class="preview-stat">💬 {{ $previewPost->comments->count() }} @lang('word.comments')</div>
                </div>

                {{-- Actions --}}
                <div class="preview-actions" style="flex-direction: column; gap: 10px;">

                    {{-- Normal state --}}
                    @if (!$confirmingDelete)
                        <div class="d-flex gap-2">
                            <button class="btn btn-danger btn-sm" wire:click="confirmDelete">
                                <i class="bi bi-trash me-1"></i> @lang('word.delete')
                            </button>
                            <button class="btn btn-outline-secondary btn-sm ms-auto" wire:click="closePreview">
                                @lang('word.close')
                            </button>
                        </div>
                    @endif

                    {{-- Confirmation state — slides in when delete is clicked --}}
                   @if ($confirmingDelete)
    <div style="
        background: var(--confirm-bg, #fff3cd);
        border: 1.5px solid var(--confirm-border, #ffc107);
        border-radius: 12px;
        padding: 14px 16px;
        animation: slideDown .2s ease;
    ">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:10px;">
            <span style="font-size:22px;">⚠️</span>
            <div>
                <div style="font-weight:700; font-size:14px; color:var(--confirm-title, #856404);">
                    @lang('word.are_you_sure')
                </div>
                <div style="font-size:12px; color:var(--confirm-text, #856404);">
                    @lang('word.delete_post_warning')
                </div>
            </div>
        </div>
        <div style="display:flex; gap:8px;">
            <button class="btn btn-danger btn-sm"
                wire:click="deletePost({{ $previewPost->id }})"
                wire:loading.attr="disabled"
                wire:target="deletePost">
                <span wire:loading.remove wire:target="deletePost">
                    <i class="bi bi-trash me-1"></i> @lang('word.yes_delete')
                </span>
                <span wire:loading wire:target="deletePost">
                    @lang('word.deleting')
                </span>
            </button>
            <button class="btn btn-outline-secondary btn-sm"
                wire:click="$set('confirmingDelete', false)">
                @lang('word.cancel')
            </button>
        </div>
    </div>
@endif

<style>
    @keyframes slideDown {
        from { transform: translateY(-8px); opacity: 0; }
        to   { transform: translateY(0);    opacity: 1; }
    }

    [data-bs-theme="dark"] {
        --confirm-bg:     #332200;
        --confirm-border: #cc8800;
        --confirm-title:  #ffc107;
        --confirm-text:   #e0a800;
    }
</style>

                </div>

                <style>
                    @keyframes slideDown {
                        from {
                            transform: translateY(-8px);
                            opacity: 0;
                        }

                        to {
                            transform: translateY(0);
                            opacity: 1;
                        }
                    }
                </style>
            </div>
        </div>
    @endif

</div>

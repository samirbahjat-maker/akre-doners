<div>
    <style>
    /* Shimmer sweep on the button while saving */
    .save-btn[disabled] {
        background: linear-gradient(90deg, #0d6efd, #3d8bfd, #0d6efd);
        background-size: 200% auto;
        animation: btnShimmer 1.2s linear infinite;
        border-color: transparent;
    }

    @keyframes btnShimmer {
        0%   { background-position: 0% center; }
        100% { background-position: 200% center; }
    }

    /* Bouncing dots */
    .save-dots {
        display: inline-flex;
        gap: 4px;
        align-items: center;
    }

    .save-dots span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #fff;
        animation: dotBounce 0.7s infinite ease-in-out;
    }

    .save-dots span:nth-child(1) { animation-delay: 0s; }
    .save-dots span:nth-child(2) { animation-delay: 0.15s; }
    .save-dots span:nth-child(3) { animation-delay: 0.3s; }

    @keyframes dotBounce {
        0%, 80%, 100% { transform: translateY(0);    opacity: .6; }
        40%            { transform: translateY(-6px); opacity: 1;  }
    }
</style>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Add New Post</h5>
            <div class="card-tools">
                <a type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </a>
            </div>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="save">
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea wire:model="content" id="content" class="form-control" rows="4"
                        style="white-space: pre-wrap; resize: vertical;"></textarea>
                    @error('content')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
               
                <div class="mb-3">
                    <label for="media" class="form-label">Media</label>
                    <input type="file" wire:model="media" id="media" class="form-control">
                    @error('media')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                     
                <div wire:loading wire:target="media" class="mb-2 mt-3">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-info"
                                style="width: 100%"></div>
                        </div>
                        <small class="text-muted">Loading media...</small>
                    </div>
                    @if ($media)

                        @php
                            $extension = strtolower($media->getClientOriginalExtension());
                        @endphp

                        <div class="mt-2">
                            @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                                <img src="{{ $media->temporaryUrl() }}" class="img-thumbnail" width="150">
                            @elseif(in_array($extension, ['mp4', 'mov', 'avi', 'wmv']))
                                {{-- Always use video/mp4 — file will be converted to mp4 by FFmpeg --}}
                                <video controls playsinline muted width="250" class="rounded" style="display:block">
                                    <source src="{{ $media->temporaryUrl() }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @else
                                <p>Selected file: {{ $media->getClientOriginalName() }}</p>
                            @endif
                        </div>
                    @endif
                </div>

           <button type="submit" class="btn btn-primary save-btn" 
    wire:loading.attr="disabled" 
    wire:target="save, media"
    style="min-width: 130px; position: relative; overflow: hidden; transition: all .3s;">

    {{-- Always show this EXCEPT when save is running --}}
    <span wire:loading.remove wire:target="save">
        <i class="bi bi-send-fill me-1"></i> Save Post
    </span>

    {{-- Only show dots when save is specifically running --}}
    <span style="display:none" wire:loading.inline-flex wire:target="save" 
        class="align-items-center justify-content-center gap-2">
        <span class="save-dots">
            <span></span><span></span><span></span>
        </span>
        Saving...
    </span>

</button>
        </div>
    </div>
</div>

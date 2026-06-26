<div>
    {{-- Search --}}
    <div class="mb-4">
        <input type="text" wire:model.live="search" class="form-control"
            placeholder="{{ __('word.search_hospitals') }}">
    </div>

    {{-- Results count --}}
    <p class="text-muted small mb-3">{{ $hospitals->total() }} hospital(s) found</p>

    {{-- Hospital Cards --}}
    @if ($hospitals->count())
        <div class="row g-4">
            @foreach ($hospitals as $hospital)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">

                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-hospital me-2 text-primary"></i>
                                {{ $hospital->name }}
                            </h5>
                            <p class="card-text text-muted">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $hospital->location }}
                            </p>
                        </div>

                        {{-- Map --}}
                        @if ($hospital->map_embed)
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $hospital->map_embed }}" style="border:0;" allowfullscreen=""
                                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center py-4
                bg-body-secondary text-body-secondary"
                                style="min-height: 180px;">
                                <i class="bi bi-map" style="font-size: 2.5rem;"></i>
                                <span class="mt-2 small fw-semibold">@lang('word.no_map_available')</span>
                            </div>
                        @endif



                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $hospitals->links() }}
        </div>
    @else
        <div class="text-center py-5 text-muted">
            <i class="bi bi-hospital fs-1"></i>
            <p class="mt-3">@lang('word.no_hospitals_found')</p>
        </div>
    @endif
</div>

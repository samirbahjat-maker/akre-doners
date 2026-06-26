<div>
    <div class="card card-primary card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <h3 class="card-title">@lang('word.new_hospital')</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>

            </div>
        </div>



        <!--end::Header-->
        <!--begin::Form-->
        <form wire:submit.prevent="save">
            <!--begin::Body-->
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label for="FullName" class="form-label">@lang('word.name')</label>
                    <input type="text" class="form-control" wire:model="name" id="FullName" />

                </div>
                <div class="mb-3">
                    <label for="FullName" class="form-label">@lang('word.location')</label>
                    <input type="text" class="form-control" wire:model="location" id="FullName" />

                </div>
                <div class="mb-3">
                    <label for="FullName" class="form-label">@lang('word.map_embed_optional')</label>
                    <textarea class="form-control" wire:model="map_embed" id="exampleFormControlTextarea1" rows="3"
                        aria-describedby="embedHelp"></textarea>

                </div>
                <div id="embedHelp" class="form-text">
                    @lang('word.like_iframe_src_https_www_google_com_maps_embed_just')
                </div>

                <div class="mb-3
                    form-check">
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="image">
                        <span wire:loading.remove>@lang('word.add')</span>
                        <span wire:loading>
                            <span class="spinner-border spinner-border-sm me-2"></span> @lang('word.loading')
                        </span>
                    </button>

                </div>

            </div>
            <!--end::Body-->
            <!--begin::Footer-->

        </form>
        <!--end::Form-->
    </div>
    

</div>

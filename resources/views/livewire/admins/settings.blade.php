<div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-gear-fill me-2"></i>
                        @lang('word.system_settings')
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="row g-0">

                        {{-- Sidebar tabs --}}
                        <div class="col-md-3 border-end">
                            <div class="p-3">
                                @php
                                    $tabs = [
                                        'contact'  => ['icon' => 'bi-telephone-fill',  'label' => __('word.contact_info')],
                                        'system'   => ['icon' => 'bi-info-circle-fill', 'label' => __('word.system_info')],
                                        'social'   => ['icon' => 'bi-share-fill',       'label' => __('word.social_media')],
                                    ];
                                @endphp

                                @foreach ($tabs as $key => $tab)
                                    <button wire:click="setTab('{{ $key }}')"
                                        class="btn w-100 text-start mb-1 d-flex align-items-center gap-2
                                               {{ $activeTab === $key ? 'btn-danger' : 'btn-outline-secondary' }}"
                                        style="border-radius:10px;">
                                        <i class="bi {{ $tab['icon'] }}"></i>
                                        {{ $tab['label'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Tab content --}}
                        <div class="col-md-9">
                            <div class="p-4">

                                {{-- ── Contact Info ── --}}
                                @if ($activeTab === 'contact')
                                    <h5 class="fw-bold mb-4">
                                        <i class="bi bi-telephone-fill text-danger me-2"></i>
                                        @lang('word.contact_info')
                                    </h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">@lang('word.email_address')</label>
                                            <input type="email" wire:model="contact_email"
                                                class="form-control @error('contact_email') is-invalid @enderror">
                                            @error('contact_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">@lang('word.phone')</label>
                                            <input type="text" wire:model="contact_phone"
                                                class="form-control @error('contact_phone') is-invalid @enderror">
                                            @error('contact_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">@lang('word.address')</label>
                                            <input type="text" wire:model="contact_address"
                                                class="form-control @error('contact_address') is-invalid @enderror">
                                            @error('contact_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">@lang('word.working_hours')</label>
                                            <input type="text" wire:model="contact_hours"
                                                class="form-control @error('contact_hours') is-invalid @enderror">
                                            @error('contact_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-12">
                                            <button wire:click="saveContact" class="btn btn-danger">
                                                <i class="bi bi-floppy-fill me-1"></i>
                                                @lang('word.save_changes')
                                                <span wire:loading wire:target="saveContact" class="spinner-border spinner-border-sm ms-1"></span>
                                            </button>
                                        </div>
                                    </div>
                                @endif

                                {{-- ── System Info ── --}}
                                @if ($activeTab === 'system')
                                    <h5 class="fw-bold mb-4">
                                        <i class="bi bi-info-circle-fill text-danger me-2"></i>
                                        @lang('word.system_info')
                                    </h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">@lang('word.site_name')</label>
                                            <input type="text" wire:model="site_name"
                                                class="form-control @error('site_name') is-invalid @enderror">
                                            @error('site_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">@lang('word.site_description')</label>
                                            <input type="text" wire:model="site_description"
                                                class="form-control">
                                        </div>
                                        <div class="col-12">
                                            <button wire:click="saveSystem" class="btn btn-danger">
                                                <i class="bi bi-floppy-fill me-1"></i>
                                                @lang('word.save_changes')
                                                <span wire:loading wire:target="saveSystem" class="spinner-border spinner-border-sm ms-1"></span>
                                            </button>
                                        </div>
                                    </div>
                                @endif

                                {{-- ── Social Media ── --}}
                                @if ($activeTab === 'social')
                                    <h5 class="fw-bold mb-4">
                                        <i class="bi bi-share-fill text-danger me-2"></i>
                                        @lang('word.social_media')
                                    </h5>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">
                                                <i class="bi bi-facebook text-primary me-1"></i> Facebook
                                            </label>
                                            <input type="url" wire:model="facebook_url"
                                                class="form-control @error('facebook_url') is-invalid @enderror"
                                                placeholder="https://facebook.com/...">
                                            @error('facebook_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">
                                                <i class="bi bi-instagram text-danger me-1"></i> Instagram
                                            </label>
                                            <input type="url" wire:model="instagram_url"
                                                class="form-control @error('instagram_url') is-invalid @enderror"
                                                placeholder="https://instagram.com/...">
                                            @error('instagram_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold">
                                                <i class="bi bi-twitter-x me-1"></i> Twitter / X
                                            </label>
                                            <input type="url" wire:model="twitter_url"
                                                class="form-control @error('twitter_url') is-invalid @enderror"
                                                placeholder="https://twitter.com/...">
                                            @error('twitter_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-12">
                                            <button wire:click="saveSocial" class="btn btn-danger">
                                                <i class="bi bi-floppy-fill me-1"></i>
                                                @lang('word.save_changes')
                                                <span wire:loading wire:target="saveSocial" class="spinner-border spinner-border-sm ms-1"></span>
                                            </button>
                                        </div>
                                    </div>
                                @endif

                              

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
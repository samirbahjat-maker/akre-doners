<div>

{{-- ── Top bar: search + sticker buttons ──────────────── --}}
<div class="row align-items-end mb-3 g-2">

    {{-- Search --}}
    <div class="col-md-5">
        <label class="form-label">@lang('word.search')</label>
        <input type="text" class="form-control"
            placeholder="@lang('word.search_donations')"
            wire:model.live="query">
    </div>

    {{-- Status checkboxes --}}
    <div class="col-md-5">
        <label class="form-label d-block">@lang('word.status')</label>
        <div class="d-flex flex-wrap gap-2">
            @php
                $statuses = [
                    'collected' => 'success',
                    'testing'   => 'primary',
                    'rejected'  => 'danger',
                ];
            @endphp
            @foreach($statuses as $value => $color)
                <div class="form-check form-check-inline m-0">
                    <input
                        class="btn-check"
                        type="checkbox"
                        id="dst_{{ $value }}"
                        value="{{ $value }}"
                        wire:model.live="selectedStatuses"
                        autocomplete="off"
                    >
                    <label class="btn btn-sm btn-outline-{{ $color }}" for="dst_{{ $value }}">
                        @lang('word.' . $value)
                        <span class="badge bg-{{ $color }} ms-1" style="font-size:0.65rem;">
                            {{ $alldonation->where('status', $value)->count() }}
                        </span>
                    </label>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Sticker buttons --}}
    <div class="col-md-2 d-flex align-items-end gap-2 flex-wrap justify-content-end">
        @if($stickerUrl)
            <a href="{{ $stickerUrl }}" target="_blank" class="btn btn-outline-danger btn-sm">
                🖨 @lang('word.print_sticker')
            </a>
            <button onclick="printStickerWithQZ('{{ $stickerUrl }}')" class="btn btn-outline-success btn-sm">
                <i class="bi bi-printer"></i> @lang('word.direct_print_sticker')
            </button>
        @endif
    </div>
</div>

{{-- ── Table ─────────────────────────────────────────── --}}
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>@lang('word.name')</th>
                <th>@lang('word.date')</th>
                <th>@lang('word.blood_type')</th>
                <th>@lang('word.status')</th>
                <th>@lang('word.qty')</th>
                <th>@lang('word.action')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alldonation as $donation)
                @php
                    $statusColor = match($donation->status) {
                        'collected' => 'success',
                        'testing'   => 'primary',
                        'rejected'  => 'danger',
                        'stored'    => 'info',
                        default     => 'secondary',
                    };
                @endphp
                <tr>
                    <th>{{ $loop->iteration }}</th>
                    <td class="fw-semibold">{{ $donation->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($donation->donation_date)->translatedFormat('M d, Y') }}</td>
                    <td>
                        <span class="badge text-bg-danger rounded-pill">🩸 {{ $donation->blood_type }}</span>
                    </td>
                    <td>
                        <span class="badge text-bg-{{ $statusColor }}">
                            @lang('word.' . $donation->status)
                        </span>
                    </td>
                    <td>{{ $donation->qty_units }}</td>
                    <td>
                        {{-- Testing --}}
                        <button class="btn btn-sm btn-outline-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#confirmTestModal{{ $donation->id }}">
                            <i class="bi bi-check2-circle"></i> @lang('word.testing')
                        </button>

                        {{-- Store --}}
                        <button class="btn btn-sm btn-outline-success"
                            data-bs-toggle="modal"
                            data-bs-target="#confirmStoreModal{{ $donation->id }}">
                            <i class="bi bi-check2-circle"></i> @lang('word.stored')
                        </button>

                        {{-- Delete --}}
                        <button class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#confirmDeleteModal{{ $donation->id }}">
                            <i class="bi bi-trash"></i> @lang('word.delete')
                        </button>

                        {{-- Delete Modal --}}
                        <div class="modal fade" id="confirmDeleteModal{{ $donation->id }}"
                            tabindex="-1" aria-hidden="true" wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">@lang('word.confirm_delete')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">@lang('word.confirm_delete_text')</div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            @lang('word.cancel')
                                        </button>
                                        <button type="button" class="btn btn-danger"
                                            wire:click="deletedonation({{ $donation->id }})"
                                            data-bs-dismiss="modal">
                                            @lang('word.yes_delete')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Test Modal --}}
                        <div class="modal fade" id="confirmTestModal{{ $donation->id }}"
                            tabindex="-1" aria-hidden="true" wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">@lang('word.confirm_testing')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">@lang('word.confirm_testing_text')</div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            @lang('word.cancel')
                                        </button>
                                        <button type="button" class="btn btn-primary"
                                            wire:click="testing({{ $donation->id }})"
                                            data-bs-dismiss="modal">
                                            @lang('word.yes')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Store Modal --}}
                        <div class="modal fade" id="confirmStoreModal{{ $donation->id }}"
                            tabindex="-1" aria-hidden="true" wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">@lang('word.confirm_stored')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">@lang('word.confirm_stored_text')</div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            @lang('word.cancel')
                                        </button>
                                        <button type="button" class="btn btn-success"
                                            wire:click="stored({{ $donation->id }})"
                                            data-bs-dismiss="modal">
                                            @lang('word.yes')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">
                        @lang('word.no_donations_found')
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ── Edit Modal ───────────────────────────────────── --}}
<div class="modal fade" id="editDonationModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $user_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="updateDonation">
                    <div class="mb-3">
                        <label class="form-label">@lang('word.donation_date')</label>
                        <input type="date" class="form-control" wire:model="donation_date">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">@lang('word.blood_type')</label>
                        <select class="form-select" wire:model="blood_type">
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                <option value="{{ $bt }}">{{ $bt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">@lang('word.qty')</label>
                        <input type="number" class="form-control" wire:model="qty_units_needed" step="0.25">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">@lang('word.status')</label>
                        <select class="form-select" wire:model="status">
                            <option value="collected">@lang('word.collected')</option>
                            <option value="testing">@lang('word.testing')</option>
                            <option value="rejected">@lang('word.rejected')</option>
                            <option value="stored">@lang('word.stored')</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">@lang('word.notes')</label>
                        <textarea class="form-control" wire:model="notes" rows="2"></textarea>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary w-100"
                        wire:loading.attr="disabled" wire:target="updateDonation">
                        <span wire:loading.remove wire:target="updateDonation">@lang('word.save_changes')</span>
                        <span wire:loading wire:target="updateDonation">
                            <span class="spinner-border spinner-border-sm me-1"></span> @lang('word.adding')…
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ── Scripts (kept exactly as original) ─────────────── --}}
<script>
    async function printStickerWithQZ(stickerUrl) {
        const btn = event.currentTarget;
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Connecting...';

        try {
            qz.security.setCertificatePromise(function(resolve, reject) {
                fetch("/assets/signing/digital-certificate.txt", { cache: 'no-store', headers: { 'Content-Type': 'text/plain' } })
                    .then(response => response.text()).then(text => resolve(text)).catch(err => reject(err));
            });

            qz.security.setSignatureAlgorithm('SHA512');
            qz.security.setSignaturePromise(function(toSign) {
                return function(resolve, reject) {
                    fetch('/sign-message?request=' + toSign).then(res => res.text()).then(resolve).catch(reject);
                };
            });

            if (!qz.websocket.isActive()) await qz.websocket.connect();

            const printers = await qz.printers.find();
            const { value: selectedPrinter } = await Swal.fire({
                title: @json(__('word.select_sticker_printer')),
                input: 'select',
                inputOptions: Object.fromEntries(printers.map(p => [p, p])),
                inputPlaceholder: 'Select a printer',
                showCancelButton: true,
                confirmButtonText: @json(__('word.print')),
                background: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? '#1e1e1e' : '#ffffff',
                color: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? '#f1f1f1' : '#000000',
            });

            if (!selectedPrinter) {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-printer"></i> @lang("word.direct_print_sticker")';
                return;
            }

            const pdfResponse = await fetch(stickerUrl);
            const pdfBlob = await pdfResponse.blob();
            const base64 = await new Promise((resolve) => {
                const reader = new FileReader();
                reader.onloadend = () => resolve(reader.result.split(',')[1]);
                reader.readAsDataURL(pdfBlob);
            });

            const config = qz.configs.create(selectedPrinter, { size: { width: 80, height: 50 }, units: 'mm', scaleContent: false, margins: 0 });
            await qz.print(config, [{ type: 'pdf', format: 'base64', data: base64 }]);

            window.dispatchEvent(new CustomEvent('alert', { detail: { title: @json(__('word.success_3')), text: @json(__('word.sticker_sent_to_printer')), icon: 'success', timer: 3000 } }));
            btn.innerHTML = '<i class="bi bi-check-lg"></i> Sent!';
            setTimeout(() => { btn.disabled = false; btn.innerHTML = '<i class="bi bi-printer"></i> @lang("word.direct_print_sticker")'; }, 3000);

        } catch (err) {
            console.error(err);
            window.dispatchEvent(new CustomEvent('alert', { detail: { title: @json(__('word.print_error')), text: err.message, icon: 'error', timer: 4000 } }));
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-printer"></i> @lang("word.direct_print_sticker")';
        }
    }
</script>

<script>
    Livewire.on('sticker-ready', ({ url }) => {
        const win = window.open(url, '_blank');
        win.onload = () => win.print();
    });
</script>

</div>
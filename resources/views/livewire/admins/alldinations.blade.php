<div>
    <div class="row">

        <div class="mb-3 col-md-10">
            <label for="searchInput" class="form-label">@lang('word.search')</label>
            <input type="text" class="form-control" id="searchInput" placeholder="@lang('word.search_donations') "
                wire:model.live="query">
        </div>
        <div class="mb-3 col-auto d-flex align-items-end gap-2">
            @if ($stickerUrl)
                <a href="{{ $stickerUrl }}" target="_blank" class="btn btn-outline-danger">
                    🖨️ Print Sticker
                </a>
                <button onclick="printStickerWithQZ('{{ $stickerUrl }}')" class="btn btn-outline-success">
                    <i class="bi bi-printer"></i> Direct Print Sticker
                </button>
            @endif
        </div>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">@lang('word.name')</th>
                <th scope="col">@lang('word.date')</th>
                <th scope="col">@lang('word.blood_type')</th>
                <th scope="col">@lang('word.status')</th>
                <th scope="col">@lang('word.qty')</th>
                <th scope="col">@lang('word.action')</th>

            </tr>
        </thead>
        <tbody>
            {{-- Print button shown after storing --}}

            @foreach ($alldonation as $donation)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $donation->user->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($donation->donation_date)->translatedFormat('M d, Y') }}</td>
                    <td>{{ $donation->blood_type }}</td>
                    <td> @lang('word.' . $donation->status)</td>
                    <td>{{ $donation->qty_units }}</td>
                    <td>



                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#confirmTestModal{{ $donation->id }}">
                            <i class="bi bi-check2-circle"></i>@lang('word.testing')
                        </button>

                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                            data-bs-target="#confirmStoreModal{{ $donation->id }}">
                            <i class="bi bi-check2-circle"></i>@lang('word.stored')
                        </button>
                        <!-- Delete button -->
                        <!-- Delete button triggers modal -->
                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                            data-bs-target="#confirmDeleteModal{{ $donation->id }}">
                            <i class="bi bi-trash"></i> @lang('word.delete')
                        </button>

                        <!-- Confirmation delete Modal -->
                        <div class="modal fade" id="confirmDeleteModal{{ $donation->id }}" tabindex="-1"
                            aria-labelledby="confirmDeleteLabel{{ $donation->id }}" aria-hidden="true"
                            wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmDeleteLabel{{ $donation->id }}">
                                            @lang('word.confirm_delete')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        @lang('word.confirm_delete_text')
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">@lang('word.cancel')</button>

                                        <!-- Call Livewire delete method -->
                                        <button type="button" class="btn btn-danger"
                                            wire:click="deletedonation({{ $donation->id }})" data-bs-dismiss="modal">
                                            @lang('word.yes_delete')
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Confirmation testing Modal -->
                        <div class="modal fade" id="confirmTestModal{{ $donation->id }}" tabindex="-1"
                            aria-labelledby="confirmTestingLabel{{ $donation->id }}" aria-hidden="true"
                            wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmTestingLabel{{ $donation->id }}">
                                            @lang('word.confirm_testing')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        @lang('word.confirm_testing_text')
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">@lang('word.cancel')</button>

                                        <!-- Call Livewire delete method -->
                                        <button type="button" class="btn btn-primary"
                                            wire:click="testing({{ $donation->id }})" data-bs-dismiss="modal">
                                            @lang('word.yes')
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- Confirmation store Modal -->
                        <div class="modal fade" id="confirmStoreModal{{ $donation->id }}" tabindex="-1"
                            aria-labelledby="confirmStoreLabel{{ $donation->id }}" aria-hidden="true" wire:ignore.self>
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmStoreLabel{{ $donation->id }}">
                                            @lang('word.confirm_stored')</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">

                                        @lang('word.confirm_stored_text')
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">@lang('word.cancel')</button>

                                        <!-- Call Livewire Store method -->
                                        <button type="button" class="btn btn-success"
                                            wire:click="stored({{ $donation->id }})" data-bs-dismiss="modal">
                                            @lang('word.yes')
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>


                    </td>

                </tr>
            @endforeach


        </tbody>

    </table>
    <div class="modal fade" id="editDonationModal" tabindex="-1" aria-labelledby="editDonationLabel"
        aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="editDonationLabel">{{ $user_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Livewire form fields populated by editDonation() -->
                    <form wire:submit.prevent="updateDonation">
                        <div class="mb-3">
                            <label for="donationDate" class="form-label">@lang('word.donation_date')</label>
                            <input type="date" class="form-control" id="donationDate" wire:model="donation_date">
                        </div>

                        <div class="mb-3">
                            <label for="bloodType" class="form-label">@lang('word.blood_type')</label>


                            <select class="form-select" id="bloodType" wire:model="blood_type">
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="qty" class="form-label">@lang('word.qty')</label>
                            <input type="number" class="form-control" id="qty" wire:model="qty_units_needed"
                                step="0.25">
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">@lang('word.status')</label>
                            <select class="form-select" id="status" wire:model="status">
                                <option value="collected">@lang('word.collected')</option>
                                <option value="testing">@lang('word.testing')</option>
                                <option value="rejected">@lang('word.rejected')</option>
                                <option value="stored">@lang('word.stored')</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">@lang('word.notes')</label>
                            <textarea class="form-control" id="notes" wire:model="notes"></textarea>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade-message fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade-message fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary">@lang('word.save_changes')</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        async function printStickerWithQZ(stickerUrl) {
            const btn = event.currentTarget;
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Connecting...';

            try {
                qz.security.setCertificatePromise(function(resolve, reject) {
                    fetch("/assets/signing/digital-certificate.txt", {
                            cache: 'no-store',
                            headers: {
                                'Content-Type': 'text/plain'
                            }
                        })
                        .then(response => response.text())
                        .then(text => resolve(text))
                        .catch(err => reject(err));
                });

                qz.security.setSignatureAlgorithm('SHA512');

                qz.security.setSignaturePromise(function(toSign) {
                    return function(resolve, reject) {
                        fetch('/sign-message?request=' + toSign)
                            .then(res => res.text())
                            .then(resolve)
                            .catch(reject);
                    };
                });

                if (!qz.websocket.isActive()) {
                    await qz.websocket.connect();
                }

                // Get all available printers and let user pick
                const printers = await qz.printers.find();

                const {
                    value: selectedPrinter
                } = await Swal.fire({
                    title: 'Select Sticker Printer',
                    input: 'select',
                    inputOptions: Object.fromEntries(printers.map(p => [p, p])),
                    inputPlaceholder: 'Select a printer',
                    showCancelButton: true,
                    confirmButtonText: 'Print',
                    background: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? '#1e1e1e' :
                        '#ffffff',
                    color: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? '#f1f1f1' :
                        '#000000',
                });

                if (!selectedPrinter) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-printer"></i> Direct Print Sticker';
                    return;
                }

                // Fetch the PDF as base64
                const pdfResponse = await fetch(stickerUrl);
                const pdfBlob = await pdfResponse.blob();
                const base64 = await new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onloadend = () => resolve(reader.result.split(',')[1]);
                    reader.readAsDataURL(pdfBlob);
                });

                const config = qz.configs.create(selectedPrinter, {
                    size: {
                        width: 80,
                        height: 50
                    },
                    units: 'mm',
                    scaleContent: false,
                    margins: 0,
                });
                const data = [{
                    type: 'pdf',
                    format: 'base64',
                    data: base64
                }];
                await qz.print(config, data);

                window.dispatchEvent(new CustomEvent('alert', {
                    detail: {
                        title: 'Success!',
                        text: 'Sticker sent to printer!',
                        icon: 'success',
                        timer: 3000
                    }
                }));

                btn.innerHTML = '<i class="bi bi-check-lg"></i> Sent!';
                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-printer"></i> Direct Print Sticker';
                }, 3000);

            } catch (err) {
                console.error(err);
                window.dispatchEvent(new CustomEvent('alert', {
                    detail: {
                        title: 'Print Error',
                        text: err.message,
                        icon: 'error',
                        timer: 4000
                    }
                }));
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-printer"></i> Direct Print Sticker';
            }
        }
    </script>
    {{-- Auto-trigger print dialog when sticker is ready --}}
    <script>
        Livewire.on('sticker-ready', ({
            url
        }) => {
            const win = window.open(url, '_blank');
            win.onload = () => win.print();
        });
    </script>
</div>

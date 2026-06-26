<div>
    <div class="container my-4">
        <div class="card shadow-sm mb-4 border-0">

            <div class="card-header bg-body text-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h2 class="h5 mb-0">@lang('word.blood_donation') </h2>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-body text-primary border">{{ date('M d, Y') }}</span>
                    <span class="badge bg-body text-primary border" id="digitalClock"
                        style="font-size:0.9rem; font-variant-numeric: tabular-nums;"></span>
                </div>
            </div>

            <div class="card-body">

                {{-- Filters --}}
                <div class="row g-3 mb-4 p-3 bg-body rounded shadow-sm border">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-body">@lang('word.start_date')</label>
                        <input type="date" class="form-control form-control-sm" wire:model.live="startDate">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-body">@lang('word.end_date')</label>
                        <input type="date" class="form-control form-control-sm" wire:model.live="endDate">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-body">@lang('word.filter') @lang('word.blood_type')</label>
                        <select class="form-select form-select-sm" wire:model.live="bloodType">
                            <option value="">@lang('word.all_types')</option>
                            @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Section Toggles --}}
                <p class="small fw-bold text-muted mb-2">@lang('word.sections_to_include_in_report')</p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @php
                        $sections = [
                            'usersummary'       => 'User Summary',
                            'bdt'               => 'Donations by Blood Type',
                            'storedUnits'       => 'Stored Units by Blood Type',
                            'inventoryStatus'   => 'Inventory Status',
                            'requestSummary'    => 'Request Summary',
                            'requestByHospital' => 'Requests by Hospital',
                            'donorActivity'     => 'Top Donors',
                            'criticalBlood'     => 'Critical Blood Alert',
                        ];
                    @endphp

                    @foreach ($sections as $prop => $label)
                        <div class="d-inline-block">
                            <input type="checkbox" class="btn-check" id="toggle-{{ $prop }}"
                                wire:model.live="{{ $prop }}" autocomplete="off">
                            <label class="btn p-2 d-flex align-items-center gap-2 {{ $$prop ? 'border-success' : 'border-danger' }}"
                                for="toggle-{{ $prop }}"
                                style="border:1.5px solid;border-radius:8px;transition:all 0.2s ease;">
                                <div style="width:22px;height:22px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:{{ $$prop ? '#d4edda' : '#f8d7da' }};">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                        fill="none" stroke="{{ $$prop ? '#198754' : '#dc3545' }}"
                                        stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                        @if ($$prop)
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        @else
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        @endif
                                    </svg>
                                </div>
                                <div class="text-start" style="line-height:1;">
                                    <span class="d-block fw-bold small {{ $$prop ? 'text-success' : 'text-danger' }}">@lang('word.'.$label) </span>
                                    <small class="text-muted" style="font-size:0.65rem;">{{ $$prop ? __('word.visible') : __('word.hidden') }}</small>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>

                {{-- Preview --}}
                <div class="row g-4">

                    {{-- User Summary --}}
                    @if ($usersummary)
                        <div class="col-12">
                            <h6 class="fw-bold text-primary border-bottom pb-1">@lang('word.user_registration_data')</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr><th>@lang('word.total_users')</th><th>@lang('word.active')</th><th>@lang('word.suspended')</th></tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold">{{ $usersCount['total'] }}</td>
                                            <td class="text-success fw-bold">{{ $usersCount['active'] }}</td>
                                            <td class="text-danger fw-bold">{{ $usersCount['suspended'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- Donations by Blood Type --}}
                    @if ($bdt)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary border-bottom pb-1">@lang('word.donation_by') @lang('word.blood_type')</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover table-striped border">
                                    <thead class="table-light">
                                        <tr><th>@lang('word.blood_type')</th><th>@lang('word.total') @lang('word.donations')</th><th>@lang('word.status')</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($donationsByBloodType as $type => $total)
                                            <tr>
                                                <td class="fw-bold">{{ $type }}</td>
                                                <td>{{ $total }}</td>
                                                <td>
                                                    @if ($total < 5)
                                                        <span class="badge bg-danger">@lang('word.critical_low')</span>
                                                    @else
                                                        <span class="badge bg-success">@lang('word.healthy')</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- Stored Units by Blood Type --}}
                    @if ($storedUnits)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary border-bottom pb-1"> @lang('word.stored_units_by_blood_type')</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr><th>@lang('word.blood_type')</th><th>@lang('word.stored_units')</th><th>@lang('word.status')</th></tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($storedByBloodType as $type => $count)
                                            <tr>
                                                <td class="fw-bold">{{ $type }}</td>
                                                <td>{{ $count }}</td>
                                                <td>
                                                    @if ($count < 5)
                                                        <span class="badge bg-danger">@lang('word.critical_low')</span>
                                                    @elseif ($count < 10)
                                                        <span class="badge bg-warning text-dark">@lang('word.low')</span>
                                                    @else
                                                        <span class="badge bg-success">@lang('word.healthy')</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-muted">@lang('word.no_stored_units_found')</td></tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td class="fw-bold">@lang('word.total')</td>
                                            <td class="fw-bold">{{ array_sum($storedByBloodType) }}</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- Inventory Status --}}
                    @if ($inventoryStatus)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary border-bottom pb-1">@lang('word.inventory_by_status')</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr><th>@lang('word.status')</th><th>@lang('word.count')</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($inventoryByStatus as $status => $count)
                                            <tr>
                                                <td class="text-capitalize">@lang('word.'.$status)</td>
                                                <td>{{ $count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- Request Summary --}}
                    @if ($requestSummary)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary border-bottom pb-1">
                                @lang('word.requests_by_type')
                                <small class="text-muted fw-normal">(@lang('word.total') {{ $totalRequests }})</small>
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr><th>@lang('word.request_type')</th><th>@lang('word.count')</th><th>%</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($requestsByType as $type => $count)
                                            <tr>
                                                <td> @lang('word.'.$type) </td>
                                                <td>{{ $count }}</td>
                                                <td>{{ $totalRequests > 0 ? number_format(($count / $totalRequests) * 100, 1) : 0 }}%</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <h6 class="fw-bold text-primary border-bottom pb-1 mt-3"> @lang('word.requests_by_status')</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr><th>@lang('word.status')</th><th>@lang('word.count')</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($requestsByStatus as $status => $count)
                                            <tr>
                                                <td class="text-capitalize">@lang('word.'.$status)</td>
                                                <td>{{ $count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- Requests by Hospital --}}
                    @if ($requestByHospital)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary border-bottom pb-1">@lang('word.requests_by_hospital_top_10')</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover table-striped border">
                                    <thead class="table-light">
                                        <tr><th>#</th><th>@lang('word.hospital')</th><th>@lang('word.request')</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($requestsByHospital as $hospital => $count)
                                            <tr>
                                                <td class="text-muted">{{ $loop->iteration }}</td>
                                                <td>@lang('word.'.$hospital) </td>
                                                <td>{{ $count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- Top Donors --}}
                    @if ($donorActivity)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary border-bottom pb-1">@lang('word.top_5_donors')</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr><th>@lang('word.rank')</th><th>@lang('word.donor') @lang('word.name')</th><th>@lang('word.donations')</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($topDonors as $i => $donor)
                                            <tr>
                                                <td>
                                                    @if ($i === 0) 🥇
                                                    @elseif ($i === 1) 🥈
                                                    @elseif ($i === 2) 🥉
                                                    @else {{ $i + 1 }}
                                                    @endif
                                                </td>
                                                <td>{{ $donor['name'] }}</td>
                                                <td>{{ $donor['total'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    {{-- Critical Blood Alert --}}
                    @if ($criticalBlood)
                        <div class="col-md-6">
                            <h6 class="fw-bold text-danger border-bottom pb-1">@lang('word.critical_blood_types_less_than_5_units_stored')</h6>
                            @if (count($criticalBloodTypes) === 0)
                                <div class="alert alert-success py-2 small">@lang('word.all_blood_types_are_at_healthy_levels')</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered border-danger">
                                        <thead class="table-danger">
                                            <tr><th>@lang('word.blood_type')</th><th>@lang('word.stored_units')</th><th>@lang('word.alert')</th></tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($criticalBloodTypes as $type => $count)
                                                <tr>
                                                    <td class="fw-bold">{{ $type }}</td>
                                                    <td>{{ $count }}</td>
                                                    <td><span class="badge bg-danger">@lang('word.urgent_restock') </span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    @endif

                </div>{{-- end row --}}

                {{-- Export Bar --}}
                <div class="border-top mt-4 pt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="text-muted small">@lang('word.toggle_sections_report_export')</span>
                    <div class="btn-group shadow-sm">
                        <button wire:click="exportReport('A4')" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-file-earmark-pdf"></i> @lang('word.export_a4')
                        </button>
                        <button wire:click="exportReport('A3')" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-file-earmark-pdf"></i> @lang('word.export_a3')
                        </button>
                        <button onclick="printWithQZ('A4')" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-printer"></i> @lang('word.print')
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.min.js"></script>
    <script>
        async function printWithQZ(size) {
            const btn = event.currentTarget;
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Connecting...';

            const tog = id => document.getElementById('toggle-' + id)?.checked ? '1' : '0';

            const params = new URLSearchParams({
                size,
                startDate:         document.querySelector('[wire\\:model\\.live="startDate"]')?.value ?? '',
                endDate:           document.querySelector('[wire\\:model\\.live="endDate"]')?.value ?? '',
                bloodType:         document.querySelector('[wire\\:model\\.live="bloodType"]')?.value ?? '',
                usersummary:       tog('usersummary'),
                bdt:               tog('bdt'),
                storedUnits:       tog('storedUnits'),
                inventoryStatus:   tog('inventoryStatus'),
                requestSummary:    tog('requestSummary'),
                requestByHospital: tog('requestByHospital'),
                donorActivity:     tog('donorActivity'),
                criticalBlood:     tog('criticalBlood'),
            });

            try {
                qz.security.setCertificatePromise((resolve, reject) => {
                    fetch('/assets/signing/digital-certificate.txt', { cache: 'no-store' })
                        .then(r => r.text()).then(resolve).catch(reject);
                });
                qz.security.setSignatureAlgorithm('SHA512');
                qz.security.setSignaturePromise(toSign => (resolve, reject) => {
                    fetch('/sign-message?request=' + toSign)
                        .then(r => r.text()).then(resolve).catch(reject);
                });

                if (!qz.websocket.isActive()) await qz.websocket.connect();

                const printer = await qz.printers.getDefault();
                if (!printer) throw new Error(@json(__('word.no_default_printer_found')));

                const response = await fetch(`{{ route('admin.report.printBase64') }}?${params}`);
                const text = await response.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    console.error(@json(__('word.server_returned_non_json')), text);
                    throw new Error(@json(__('word.server_error_check_console_for_details')));
                }

                await qz.print(qz.configs.create(printer), [{
                    type: 'pdf', format: 'base64', data: json.pdf
                }]);

                btn.innerHTML = '<i class="bi bi-check-lg"></i> Sent to Printer!';
                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-printer"></i> Print';
                }, 3000);

            } catch (err) {
                console.error(err);
                if (err.message.includes('Unable to establish')) {
                    window.dispatchEvent(new CustomEvent('alert', {
                        detail: { title: @json(__('word.qz_tray_not_running')), text: @json(__('word.falling_back_to_browser_print')), icon: 'warning', timer: 3000 }
                    }));
                    setTimeout(() => window.open(`{{ route('admin.report.printHtml') }}?${params}`, '_blank'), 1500);
                } else {
                    window.dispatchEvent(new CustomEvent('alert', {
                        detail: { title: @json(__('word.print_error')), text: err.message, icon: 'error', timer: 4000 }
                    }));
                }
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-printer"></i> Print';
            }
        }

        function updateDigitalClock() {
            const now = new Date();
            document.getElementById('digitalClock').innerText =
                String(now.getHours()).padStart(2, '0') + ':' +
                String(now.getMinutes()).padStart(2, '0') + ':' +
                String(now.getSeconds()).padStart(2, '0');
        }
        setInterval(updateDigitalClock, 1000);
        updateDigitalClock();
    </script>
</div>

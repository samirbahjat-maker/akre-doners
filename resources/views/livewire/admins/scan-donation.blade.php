<div>
    <style>
        .sd-wrap {
            max-width: 700px;
            margin: 0 auto;
        }

        /* Scanner box */
        .sd-scanner-box {
            background: var(--bs-body-bg);
            border: 2px dashed var(--bs-border-color);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .sd-scanner-box:focus-within {
            border-color: #047857;
            box-shadow: 0 0 0 4px rgba(4, 120, 87, 0.1);
        }

        .sd-scan-icon {
            font-size: 3rem;
            animation: scan-pulse 2s ease-in-out infinite;
            margin-bottom: 0.5rem;
        }

        @keyframes scan-pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0.4
            }
        }

        .sd-serial-input {
            font-family: 'Courier New', monospace;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-align: center;
            border-radius: 10px;
            border: 1.5px solid var(--bs-border-color);
            background: var(--bs-body-bg);
            color: var(--bs-body-color);
            padding: 10px 16px;
            width: 100%;
            transition: border-color 0.2s;
        }

        .sd-serial-input:focus {
            outline: none;
            border-color: #047857;
        }

        /* Donation info card */
        .sd-donation-card {
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid var(--bs-border-color);
            background: var(--bs-body-bg);
        }

        .sd-donation-header {
            background: linear-gradient(135deg, #7f1d1d, #dc2626);
            padding: 1rem 1.25rem;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .sd-donation-header h6 {
            margin: 0;
            font-weight: 800;
            font-size: 0.95rem;
        }

        .sd-blood-badge {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 20px;
            padding: 3px 14px;
            font-weight: 900;
            font-size: 1rem;
        }

        .sd-info-row {
            display: flex;
            padding: 0.55rem 1.25rem;
            border-bottom: 1px solid var(--bs-border-color);
            font-size: 0.84rem;
            align-items: center;
            gap: 8px;
        }

        .sd-info-row:last-child {
            border-bottom: none;
        }

        .sd-info-label {
            color: var(--bs-secondary-color);
            min-width: 130px;
            font-size: 0.76rem;
            flex-shrink: 0;
        }

        .sd-info-value {
            font-weight: 600;
            color: var(--bs-body-color);
        }

        /* Recipients list */
        .sd-recipients-header {
            background: linear-gradient(135deg, #1e3a5f, #1d4ed8);
            padding: 0.9rem 1.25rem;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 14px 14px 0 0;
        }

        .sd-recipients-header h6 {
            margin: 0;
            font-weight: 800;
            font-size: 0.9rem;
        }

        .sd-recipient-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid var(--bs-border-color);
            cursor: pointer;
            transition: background 0.15s;
        }

        .sd-recipient-row:last-child {
            border-bottom: none;
        }

        .sd-recipient-row:hover {
            background: var(--bs-tertiary-bg);
        }

        .sd-recipient-row.selected {
            background: rgba(4, 120, 87, 0.15);
            border-left: 4px solid #047857;
            outline: 2px solid #047857;
            outline-offset: -2px;
        }

        [data-bs-theme="dark"] .sd-recipient-row.selected {
            background: rgba(4, 120, 87, 0.25);
            border-left: 4px solid #4ade80;
            outline: 2px solid #4ade80;
            outline-offset: -2px;
        }

        .sd-r-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            flex-shrink: 0;
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            color: #fff;
        }

        .sd-r-name {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--bs-body-color);
        }

        .sd-recipient-row.selected .sd-r-name {
            color: #047857;
            font-size: 0.9rem;
        }

        [data-bs-theme="dark"] .sd-recipient-row.selected .sd-r-name {
            color: #4ade80;
        }

        .sd-r-sub {
            font-size: 0.72rem;
            color: var(--bs-secondary-color);
        }

        .sd-r-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-left: auto;
            flex-shrink: 0;
        }

        .sd-badge {
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 0.68rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .sd-badge-blood {
            background: #fee2e2;
            color: #991b1b;
        }

        .sd-badge-type {
            background: #dbeafe;
            color: #1e40af;
        }

        .sd-badge-qty {
            background: #dcfce7;
            color: #166534;
        }

        .sd-badge-urgent {
            background: #fef9c3;
            color: #92400e;
        }

        [data-bs-theme="dark"] .sd-badge-blood {
            background: #450a0a;
            color: #fca5a5;
        }

        [data-bs-theme="dark"] .sd-badge-type {
            background: #1e3a5f;
            color: #93c5fd;
        }

        [data-bs-theme="dark"] .sd-badge-qty {
            background: #052e16;
            color: #86efac;
        }

        [data-bs-theme="dark"] .sd-badge-urgent {
            background: #422006;
            color: #fde68a;
        }

        .sd-radio {
            width: 18px;
            height: 18px;
            accent-color: #047857;
            flex-shrink: 0;
            cursor: pointer;
        }

        /* Buttons */
        .sd-btn-green {
            background: linear-gradient(135deg, #064e3b, #047857);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 26px;
            font-weight: 700;
            font-size: 0.875rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s;
        }

        .sd-btn-green:hover {
            opacity: 0.9;
        }

        .sd-btn-green:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .sd-btn-scan {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 0.875rem;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .sd-btn-reset {
            background: var(--bs-secondary-bg);
            color: var(--bs-body-color);
            border: 1.5px solid var(--bs-border-color);
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Success */
        .sd-success {
            text-align: center;
            padding: 2.5rem 2rem;
            background: var(--bs-body-bg);
            border: 1.5px solid #86efac;
            border-radius: 14px;
        }

        [data-bs-theme="dark"] .sd-success {
            border-color: #166534;
        }

        /* Already used */
        .sd-used {
            text-align: center;
            padding: 2rem;
            background: var(--bs-body-bg);
            border: 1.5px solid #fca5a5;
            border-radius: 14px;
        }

        [data-bs-theme="dark"] .sd-used {
            border-color: #991b1b;
        }

        .sd-empty {
            text-align: center;
            padding: 2rem;
            color: var(--bs-secondary-color);
            font-size: 0.85rem;
        }
    </style>

    <div class="sd-wrap">

        {{-- Title --}}
        <div class="d-flex align-items-center gap-3 mb-4">
            <div
                style="width:46px;height:46px;border-radius:12px;background:linear-gradient(135deg,#7f1d1d,#dc2626);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">
                🩸
            </div>
            <div>
                <h5 class="mb-0 fw-bold">@lang('word.dispense_blood_by_barcode')</h5>
                <div class="text-secondary" style="font-size:0.78rem;">
                    @lang('word.scan_the_donation_sticker_barcode_pick_recipient')
                </div>
            </div>
        </div>

        {{-- ── Step 1: Scan ─────────────────────────────────────── --}}
        @if (!$confirmed)
            <div class="sd-scanner-box mb-3">
                <div class="sd-scan-icon">📊</div>
                <p class="text-secondary mb-3" style="font-size:0.85rem;">
                    @lang('word.scan_barcode_or_type_serial')
                </p>
                <div class="d-flex gap-2">
                    <input type="text" class="sd-serial-input" wire:model="serial" wire:keydown.enter="findDonation"
                        placeholder="SN-00042-20260528" autofocus>
                    <button class="sd-btn-scan" wire:click="findDonation" wire:loading.attr="disabled"
                        wire:target="findDonation">
                        <span wire:loading.remove wire:target="findDonation">🔍 @lang('word.find')</span>
                        <span wire:loading wire:target="findDonation">
                            <span class="spinner-border spinner-border-sm"></span>
                        </span>
                    </button>
                </div>
                <div class="mt-2 text-secondary" style="font-size:0.72rem;">
                    @lang('word.scanner_enter_help')
                </div>
            </div>
        @endif

        {{-- Error --}}
        @if ($errorMsg)
            <div class="alert alert-danger mb-3" style="border-radius:10px;">❌ {{ $errorMsg }}</div>
        @endif

        {{-- Already dispensed --}}
        @if ($alreadyUsed && $donation)
            <div class="sd-used mb-3">
                <div style="font-size:2.5rem;margin-bottom:0.75rem;">⚠️</div>
                <h5 class="fw-bold text-danger mb-2">@lang('word.already_dispensed')</h5>
                <p class="text-secondary mb-0" style="font-size:0.85rem;">
                    This <strong>{{ $donation->blood_type }}</strong> unit
                    (Donation #{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }})
                    has already been dispensed.
                </p>
                <div class="mt-3">
                    <button class="sd-btn-reset" wire:click="scanAnother">↩ @lang('word.scan_another')</button>
                </div>
            </div>
        @endif

        {{-- ── Step 2: Donation found → show unit + pick recipient ─ --}}
        @if ($donation && !$alreadyUsed && !$confirmed)

            {{-- Donation unit card --}}
            <div class="sd-donation-card mb-3">
                <div class="sd-donation-header">
                    <div>
                        <h6>🩸 @lang('word.blood_unit_scanned')</h6>
                        <div style="font-size:0.72rem;opacity:0.8;">
                            SN-{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }}-{{ \Carbon\Carbon::parse($donation->donation_date)->format('Ymd') }}
                        </div>
                    </div>
                    <span class="sd-blood-badge">{{ $donation->blood_type }}</span>
                </div>
                <div class="sd-info-row">
                    <span class="sd-info-label">@lang('word.donor')</span>
                    <span class="sd-info-value">{{ $donation->user->name ?? '—' }}</span>
                </div>
                <div class="sd-info-row">
                    <span class="sd-info-label">@lang('word.available_units')</span>
                    <span class="sd-info-value fw-bold" style="color:#047857;">
                        {{ $donation->qty_units }} @lang('word.unit_s')
                    </span>
                </div>
                <div class="sd-info-row">
                    <span class="sd-info-label">@lang('word.donation_date')</span>
                    <span class="sd-info-value">
                        {{ \Carbon\Carbon::parse($donation->donation_date)->format('d M Y') }}
                    </span>
                </div>
                <div class="sd-info-row">
                    <span class="sd-info-label">@lang('word.expire_date')</span>
                    <span class="sd-info-value">
                        {{ \Carbon\Carbon::parse($donation->ex_date)->addDays(30)->format('d M Y') }}
                    </span>
                </div>
                <div class="sd-info-row">
                    <span class="sd-info-label">@lang('word.status')</span>
                    <span class="badge bg-success">{{ $donation->status }}</span>
                </div>
            </div>

            {{-- Recipients waiting for this blood type --}}
            <div class="mb-3" style="border:1.5px solid var(--bs-border-color);border-radius:14px;overflow:hidden;">
                <div class="sd-recipients-header">
                    <h6>👥 @lang('word.select_recipient')</h6>
                    <span class="badge bg-light text-dark">
                        {{ count($pendingRecipients) }} @lang('word.waiting_count')
                    </span>
                </div>

                @if (count($pendingRecipients) > 0)
                    @foreach ($pendingRecipients as $r)
                        <div class="sd-recipient-row {{ $selectedRecipient == $r['id'] ? 'selected' : '' }}"
                            wire:click="$set('selectedRecipient', {{ $r['id'] }})">
                            <input type="radio" class="sd-radio" name="recipient_pick" value="{{ $r['id'] }}"
                                @if ($selectedRecipient == $r['id']) checked @endif onclick="event.stopPropagation()">
                            <div class="sd-r-avatar">
                                {{ strtoupper(substr($r['name'], 0, 1)) }}
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="sd-r-name text-truncate">{{ $r['name'] }}</div>
                                <div class="sd-r-sub">
                                    @if ($r['status'] === 'requested')
                                        📅 Requested: {{ \Carbon\Carbon::parse($r['request_date'])->format('d M Y') }}
                                    @else
                                        📅 Accepted: {{ \Carbon\Carbon::parse($r['request_date'])->format('d M Y') }}
                                    @endif

                                    @if (isset($r['hospitals']) && $r['hospitals'])
                                        · 🏥 {{ $r['hospitals']['name'] ?? '' }}
                                    @endif
                                </div>
                            </div>
                            <div class="sd-r-badges">
                                <span class="sd-badge sd-badge-blood">🩸 {{ $r['blood_type'] }}</span>
                                <span class="sd-badge sd-badge-qty">{{ $r['qty_units_needed'] }} @lang('word.unit_s')</span>
                                <span class="sd-badge sd-badge-type">{{ $r['request_type'] }}</span>
                                @if ($r['request_type'] === 'Emergency')
                                    <span class="sd-badge sd-badge-urgent">🚨 @lang('word.urgent')</span>
                                @endif
                                @if ($selectedRecipient == $r['id'])
                                    <span class="sd-badge" style="background:#047857;color:#fff;font-size:0.72rem;">
                                        @lang('word.selected')
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="sd-empty">
                        <div style="font-size:2rem;margin-bottom:0.5rem;">🔍</div>
                        @lang('word.no_pending_recipients_for_blood')
                        <strong>{{ $donation->blood_type }}</strong>.
                    </div>
                @endif
            </div>

            {{-- Notes + confirm --}}
            @if ($selectedRecipient)
                <div class="card border mb-3" style="border-radius:12px;">
                    <div class="card-body">
                        <label class="form-label fw-semibold" style="font-size:0.82rem;">
                            @lang('word.notes_optional')
                        </label>
                        <textarea class="form-control mb-3" wire:model="notes" rows="2" placeholder="{{ __('word.ward_doctor_or_notes') }}"
                            style="border-radius:8px;"></textarea>

                        <div class="alert alert-warning py-2 mb-3" style="border-radius:8px;font-size:0.82rem;">
                            ⚠️ @lang('word.confirm_dispense_warning')
                            <strong>SN-{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }}</strong>
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <button class="sd-btn-green" wire:click="dispense" wire:loading.attr="disabled"
                                wire:target="dispense">
                                <span wire:loading.remove wire:target="dispense">
                                    ✅ @lang('word.confirm_dispense_blood')
                                </span>
                                <span wire:loading wire:target="dispense">
                                    <span class="spinner-border spinner-border-sm"></span> @lang('word.saving')
                                </span>
                            </button>
                            <button class="sd-btn-reset" wire:click="scanAnother">✕ @lang('word.cancel')</button>
                        </div>
                    </div>
                </div>
            @endif
        @endif

        {{-- ── Success ──────────────────────────────────────────── --}}
        @if ($confirmed && $donation)
            <div class="sd-success">
                <div style="font-size:3.5rem;margin-bottom:1rem;">✅</div>
                <h5 class="fw-bold mb-2">@lang('word.blood_dispensed_successfully')</h5>
                <p class="text-secondary mb-1" style="font-size:0.875rem;">
                    <strong>{{ $donation->blood_type }}</strong> @lang('word.unit_s')
                    (SN-{{ str_pad($donation->id, 5, '0', STR_PAD_LEFT) }})
                    @lang('word.blood_dispensed_success_text')
                </p>
                <p class="text-secondary mb-0" style="font-size:0.78rem;">
                    @lang('word.recipient_status_updated_fulfilled')
                </p>
                <div class="mt-4">
                    <button class="sd-btn-green" wire:click="scanAnother">
                        📷 @lang('word.scan_next_bag')
                    </button>
                </div>
            </div>
        @endif

    </div>
</div>

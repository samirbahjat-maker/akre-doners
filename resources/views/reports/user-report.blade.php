<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }

    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 10pt;
        color: #18181b;
        background: #fff;
    }

    /* ── Header band ── */
    .header-band {
        background: #b91c1c;
        padding: 14mm 18mm 12mm;
        position: relative;
        overflow: hidden;
    }
    .header-band-circle1 {
        position: absolute;
        top: -15mm; right: -10mm;
        width: 55mm; height: 55mm;
        border-radius: 50%;
        background: rgba(255,255,255,0.07);
    }
    .header-band-circle2 {
        position: absolute;
        bottom: -12mm; left: 25%;
        width: 70mm; height: 35mm;
        border-radius: 50%;
        background: rgba(0,0,0,0.1);
    }
    .header-top-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8mm;
    }
    .header-logo { display: flex; align-items: center; gap: 8px; }
    .header-logo-icon {
        width: 10mm; height: 10mm;
        background: rgba(255,255,255,0.18);
        border-radius: 2.5mm;
        text-align: center; line-height: 10mm;
        font-size: 14pt;
    }
    .header-logo-name { color: #fff; font-size: 13pt; font-weight: 700; letter-spacing: -0.3px; }
    .header-logo-sub  { color: rgba(255,255,255,0.7); font-size: 7pt; margin-top: 1px; }
    .header-meta { color: rgba(255,255,255,0.75); font-size: 7.5pt; text-align: right; line-height: 1.6; }

    .header-title    { color: #fff; font-size: 17pt; font-weight: 700; margin-bottom: 1.5mm; }
    .header-subtitle { color: rgba(255,255,255,0.72); font-size: 8.5pt; }

    /* ── Body ── */
    .body { padding: 9mm 18mm 18mm; }

    /* ── User identity row ── */
    .user-row {
        display: flex; align-items: center; gap: 7mm;
        padding: 6mm 8mm; margin-bottom: 7mm;
        background: #f8f7f5;
        border-radius: 3mm;
        border: 0.4mm solid #e5e0d8;
    }
    .user-avatar {
        width: 18mm; height: 18mm; border-radius: 50%;
        border: 0.8mm solid #e5e0d8;
        object-fit: cover; flex-shrink: 0;
    }
    .user-avatar-placeholder {
        width: 18mm; height: 18mm; border-radius: 50%;
        background: #047857;
        color: #fff; font-size: 14pt; font-weight: 700;
        text-align: center; line-height: 18mm;
        flex-shrink: 0;
    }
    .user-name  { font-size: 13pt; font-weight: 700; color: #18181b; margin-bottom: 1mm; }
    .user-email { font-size: 8.5pt; color: #78716c; margin-bottom: 1.5mm; }
    .user-blood {
        display: inline-block;
        background: #b91c1c; color: #fff;
        padding: 0.8mm 3mm; border-radius: 8mm;
        font-size: 8pt; font-weight: 700;
    }

    /* ── Section ── */
    .section { margin-bottom: 6mm; }
    .section-title {
        font-size: 7pt; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.9px;
        color: #78716c;
        padding-bottom: 1.5mm;
        border-bottom: 0.3mm solid #e5e0d8;
        margin-bottom: 2.5mm;
    }

    /* ── Info table ── */
    table.info { width: 100%; border-collapse: collapse; }
    table.info td { padding: 2mm 0; border-bottom: 0.2mm solid #f0ede8; font-size: 9pt; vertical-align: middle; }
    table.info td.lbl { color: #78716c; width: 38%; }
    table.info td.val { font-weight: 600; color: #18181b; }
    table.info tr:last-child td { border-bottom: none; }

    /* ── Status badge ── */
    .badge-active {
        display: inline-block;
        background: #dcfce7; color: #166534;
        padding: 0.5mm 2.5mm; border-radius: 6mm;
        font-size: 7.5pt; font-weight: 700;
    }

    /* ── System info band ── */
    .sys-band {
        background: #18181b;
        padding: 5mm 8mm; border-radius: 3mm;
        margin-bottom: 6mm;
    }
    .sys-band table { width: 100%; border-collapse: collapse; }
    .sys-band td { padding: 1.5mm 0; font-size: 8.5pt; vertical-align: middle; border-bottom: 0.2mm solid #27272a; }
    .sys-band tr:last-child td { border-bottom: none; }
    .sys-band td.lbl { color: #71717a; width: 38%; }
    .sys-band td.val { color: #f4f4f5; font-weight: 600; }
    .sys-band td.mono { font-family: 'DejaVu Sans Mono', monospace; font-size: 8pt; color: #a1a1aa; }

    /* ── Note ── */
    .note-box {
        background: #fff7ed;
        border: 0.4mm solid #fed7aa;
        border-radius: 2.5mm;
        padding: 3.5mm;
        font-size: 8pt;
        color: #92400e;
        line-height: 1.6;
    }

    /* ── Footer ── */
    .footer {
        margin-top: 6mm;
        padding-top: 3mm;
        border-top: 0.3mm solid #e5e0d8;
        display: flex; justify-content: space-between;
        font-size: 7pt; color: #a8a29e;
    }
    .footer-id {
        font-family: 'DejaVu Sans Mono', monospace;
        background: #f4f4f5; padding: 0.5mm 2mm; border-radius: 1.5mm;
    }

    /* ── Watermark ── */
    .watermark {
        position: fixed;
        top: 50%; left: 50%;
        transform: translate(-50%,-50%) rotate(-35deg);
        font-size: 50pt; font-weight: 800;
        color: rgba(185,28,28,0.04);
        pointer-events: none;
        white-space: nowrap;
        letter-spacing: -2px;
        z-index: 0;
    }
</style>
</head>
<body>

<div class="watermark">BLOOD BANK</div>

{{-- ── Header ── --}}
<div class="header-band">
    <div class="header-band-circle1"></div>
    <div class="header-band-circle2"></div>

    <div class="header-top-row">
        <div class="header-logo">
            <div class="header-logo-icon">🩸</div>
            <div>
                <div class="header-logo-name">Akre Blood Bank</div>
                <div class="header-logo-sub">Donor Management System</div>
            </div>
        </div>
        <div class="header-meta">
            Generated: {{ $createdAt }}<br>
            Report #{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}<br>
            Created by : {{ $adminname }}

        </div>
    </div>

    <div class="header-title">User Registration Report</div>
    <div class="header-subtitle">Official record of newly registered donor account</div>
</div>

{{-- ── Body ── --}}
<div class="body">

    {{-- User identity --}}
    <div class="user-row">
        @if($user->img_path)
            <img src="{{ storage_path('app/public/' . $user->img_path) }}"
                 class="user-avatar" alt="{{ $user->name }}">
        @else
            <div class="user-avatar-placeholder">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        @endif
        <div>
            <div class="user-name">{{ $user->name }}</div>
        </div>
    </div>

    {{-- Personal info --}}
    <div class="section">
        <div class="section-title">Personal Information</div>
        <table class="info">
            <tr><td class="lbl">Full Name</td>    <td class="val">{{ $user->name }}</td></tr>
            <tr><td class="lbl">Date of Birth</td><td class="val">{{ $user->birthday ?? '—' }}</td></tr>
            <tr><td class="lbl">Blood Type</td>   <td class="val">{{ $user->blood_type }}</td></tr>
        </table>
    </div>

    {{-- Contact --}}
    <div class="section">
        <div class="section-title">Contact &amp; Login Details</div>
        <table class="info">
            <tr><td class="lbl">Phone Number</td>  <td class="val">{{ $user->phone_num }}</td></tr>
            <tr><td class="lbl">Email Address</td> <td class="val">{{ $user->email }}</td></tr>
            <tr>
                <td class="lbl">Password</td>
                <td class="val" style="font-family:'DejaVu Sans Mono',monospace;letter-spacing:1px;font-size:9.5pt;">
                    {{ $plainPassword }}
                </td>
            </tr>
        </table>
    </div>


   
    {{-- Note --}}
    <div class="note-box">
        ⚠ This document contains sensitive information including the user's login password.
        Hand it directly to the user and advise them to change their password after first login.
        Do not leave this document unattended or make copies.
    </div>

    {{-- Footer --}}
    <div class="footer">
        <span>Akre Blood Bank —  Donor Management System</span>
        <span class="footer-id">UID-{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</span>
        <span>{{ $createdAt }}</span>
    </div>

</div>
</body>
</html>
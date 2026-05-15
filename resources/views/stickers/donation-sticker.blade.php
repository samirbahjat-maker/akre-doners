<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    @page {
    margin: 0mm;
    size: 80mm 50mm;
}
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        width: 80mm; height: 50mm;
        font-family: Helvetica, Arial, sans-serif;
        font-size: 8pt;
        overflow: hidden;
    }

    /* ── Header ── */
    .header {
        background: #C0392B;
        color: #fff;
        border-radius: 10%;
        text-align: center;
        font-size: 10pt;
        font-weight: bold;
        padding: 2.5mm 0;
        margin: 2px;
        letter-spacing: 0.5pt;
    }

    /* ── Body ── */
    .body {
        display: table;
        width: 100%;
        padding: 2mm 3mm;
    }
    .info  { display: table-cell; width: 62mm; vertical-align: top; }
    .badge { display: table-cell; width: 16mm; vertical-align: middle; text-align: center; }

    /* Info rows */
    .row { margin-bottom: 1.8mm; }
    .label {
        font-size: 5pt;
        color: #95A5A6;
        text-transform: uppercase;
        letter-spacing: 0.3pt;
    }
    .value { font-size: 8pt; font-weight: bold; color: #2C3E50; }

    /* Blood type circle */
    .blood-circle {
        width: 12mm; height: 12mm;
        background: #C0392B;
        border-radius: 50%;
        display: inline-block;
        line-height: 9mm;
        text-align: center;
        color: #fff;
        font-size: 11pt;
        
        font-weight: bold;
    }

    /* ── Footer ── */
    .footer {
        border-top: 0.4pt solid #ECECEC;
        padding: 1.5mm 3mm;
        display: table;
        width: 100%;
    }
    .footer-left  { display: table-cell; vertical-align: middle; }
    .footer-right { display: table-cell; vertical-align: middle; text-align: right; }
    .footer-center { display: table-cell; vertical-align: middle; text-align: center; }

    .status-pill {
        display: inline-block;
        background: {{ $statusColor }};
        color: #fff;
        font-size: 6.5pt;
        font-weight: bold;
        padding: 0.8mm 2.5mm;
        border-radius: 2mm;
        text-transform: uppercase;
        letter-spacing: 0.3pt;
    }
    .expiry {
        font-size: 6pt;
        color: #E74C3C;
        font-weight: bold;
        margin-left: 2mm;
    }
    .serial { font-size: 5pt; color: #BDC3C7; }
    .notes  { font-size: 5.5pt; color: #95A5A6; font-style: italic; margin-top: 0.5mm; }
</style>
</head>
<body>
    <div class="header"> BLOOD DONATION UNIT</div>

    <div class="body">
        <div class="info">
            <div class="row">
                <div class="label">Donor</div>
                <div class="value">{{ $donation->user->name ?? 'N/A' }} &nbsp;#{{ $donation->user_id }}</div>
            </div>
            <div class="row">
                <div class="label">Volume</div>
                <div class="value">{{ $donation->qty_units }} mL</div>
            </div>
            <div class="row">
                <div class="label">Collected on</div>
                <div class="value">{{ $donationDate }}</div>
            </div>
        </div>
        <div class="badge">
            <div class="blood-circle">{{ $donation->blood_type }}</div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-left">
            <span class="status-pill">{{ strtoupper($donation->status) }}</span>
            
            
        </div>
        <div class="footer-center">
            <span class="expiry">EXP: {{ $exDate }}</span>
        </div>
        <div class="footer-right">
            <div class="serial">{{ $serial }}</div>
        </div>
    </div>

</body>
</html>
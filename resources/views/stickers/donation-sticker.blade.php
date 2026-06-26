<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    @page { margin: 0; size: 60mm 40mm; }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html, body { width: 60mm; height: 40mm; overflow: hidden; }
    body {
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        background: #fff;
        padding: 0 0 0 14mm;
    }

    /* ── Header / Status Bar ── */
    .header {
        width: 100%;
        padding: 0 ;
        margin-bottom: 2mm;
    }

    .status-bar {
        background-color: {{ $statusColor }};
        color: #FFFFFF;
        height: 7mm;
        border-radius: 3.5mm;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 6pt;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.8pt;
    }

    .status-bar::before {
        content: '🗒 '; /* Simple glyph for report icon */
        font-size: 8pt;
        margin-right: 1.5mm;
    }

    /* ── Details Section ── */
    .details {
        padding: 0 4mm;
        margin-bottom: 2mm;
        line-height: 1.3;
    }

    .line {
        font-size: 6pt;
        color: #555;
        margin-bottom: 0.5mm;
        vertical-align: middle;
    }

    .bold-val {
        font-weight: bold;
        color: #000;
        margin-left: 1mm;
    }

    /* ── Blood Type Capsule ── */
    .blood-capsule {
        background-color: #C0392B;
        color: #FFFFFF;
        padding: 0.2mm 1.5mm 0.2mm; /* Micro adjustment for vertical centeing */
        border-radius: 2mm;
        font-size: 6pt;
        font-weight: 900;
        margin: 0 1mm;
        display: inline-block;
        vertical-align: middle;
    }

    .date-row {
        font-size: 5.5pt;
        color: #555;
        margin-top: 1.5mm;
    }

    /* ── Barcode ── */
    .barcode-container {
        padding: 0 3mm;
        text-align: center;
    }

    .barcode-container img {
        width: 100%;
        height: auto;
        max-height: 12mm;
        display: block;
    }

    .serial {
        font-size: 4pt;
        color: #777;
        font-family: 'Courier New', monospace;
        letter-spacing: 0.5pt;
        margin-top: 1mm;
    }
</style>
</head>
<body>

    

    <div class="details">
        <div class="line">
            Donor:<span class="bold-val">{{ $donation->user->name ?? 'N/A' }}</span>
        </div>
        <div class="line">
            Blood Type:<span class="blood-capsule">{{ $donation->blood_type }}</span> Qty:<span class="bold-val">{{ $donation->qty_units }} unit(s)</span>
        </div>
        <div class="line date-row">
            Date:<span class="bold-val">{{ $donationDate }}</span> Expires:<span class="bold-val">{{ $exDate }}</span>
        </div>
    </div>

    <div class="barcode-container">
        <div>
            {!! $barcodeHtml !!}
            </div> 
        <div class="serial">{{ $serial }}</div>
    </div>

</body>
</html>
<!DOCTYPE html>
<html>

<head>
    <title>Blood Donation Report</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            margin: 10px;
            padding: 5px;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #1a1a1a;
            line-height: 1.5;
            margin: 2px;
        }

        header {
            border-bottom: 3px solid #991B1B;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .logo {
            color: #991B1B;
            font-size: 20px;
            font-weight: bold;
            margin: 0 0 2px;
        }

        .sub {
            font-size: 11px;
            color: #555;
        }

        .meta-row {
            display: table;
            width: 100%;
            margin-bottom: 6px;
            font-size: 11px;
        }

        .meta-cell {
            display: table-cell;
        }

        .meta-cell.right {
            text-align: right;
            color: #555;
        }

        h3 {
            font-size: 13px;
            font-weight: bold;
            color: #991B1B;
            border-bottom: 1px solid #f0c0c0;
            padding-bottom: 4px;
            margin: 22px 0 10px;
        }

        h3.alert-head {
            color: #b91c1c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 11px;
        }

        th {
            background: #f5f5f5;
            border: 1px solid #ddd;
            padding: 7px 10px;
            text-align: left;
            font-weight: bold;
        }

        td {
            border: 1px solid #ddd;
            padding: 7px 10px;
        }

        tr:nth-child(even) td {
            background: #fafafa;
        }

        tfoot td {
            background: #f5f5f5;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991B1B;
            border: 1px solid #fca5a5;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .badge-warning {
            background: #fef9c3;
            color: #713f12;
            border: 1px solid #fde047;
        }

        .two-col {
            display: table;
            width: 100%;
        }

        .col-half {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 12px;
        }

        .col-half.right {
            padding-right: 0;
            padding-left: 12px;
        }

        .critical-box {
            border: 1.5px solid #fca5a5;
            background: #fff5f5;
            padding: 8px 12px;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            font-size: 9px;
            color: #888;
            text-align: center;
            border-top: 1px solid #ddd;
            padding: 5px 0;
            background: #fff;
        }

        .sig-section {
            margin-top: 50px;
            display: table;
            width: 100%;
        }

        .sig-box {
            display: table-cell;
            width: 45%;
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid #333;
            font-size: 11px;
        }

        .sig-box.right {
            padding-left: 10%;
        }
    </style>
</head>

<body>

    <header>
        <p class="logo">&#9880; AKRE BLOOD BANK MANAGEMENT SYSTEM</p>
        <p class="sub">Official Inventory &amp; Donor Activity Report</p>
    </header>

    <div class="meta-row">
        <div class="meta-cell">
            <strong>Generated:</strong>
            {{ \Carbon\Carbon::now('Asia/Baghdad')->translatedFormat('d F Y \a\t H:i') }}
        </div>
        <div class="meta-cell right">
            <strong>Period:</strong>
            {{ $filters['startDate'] ? $filters['startDate'] . ' → ' . $filters['endDate'] : 'All time' }}
            @if ($filters['bloodType'])
                &nbsp;|&nbsp;<strong>Blood Type:</strong> {{ $filters['bloodType'] }}
            @endif
        </div>
    </div>

    {{-- 1. User Summary --}}
    @if ($usersummary)
        <h3>User Registration Summary</h3>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Count</th>
                    <th>Share</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usersCount['byStatus'] as $status => $count)
                    <tr>
                        <td style="text-transform:capitalize;">{{ $status }}</td>
                        <td>{{ $count }}</td>
                        <td>{{ $usersCount['total'] > 0 ? number_format(($count / $usersCount['total']) * 100, 1) : 0 }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td><strong>Total</strong></td>
                    <td><strong>{{ $usersCount['total'] }}</strong></td>
                    <td>100%</td>
                </tr>
            </tfoot>
        </table>
    @endif

    {{-- 2 & 3. Donations + Stored Units --}}
    @if ($bdt || $storedUnits)
        <div class="two-col">
            @if ($bdt)
                <div class="col-half">
                    <h3>Donations by Blood Type</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Total Donations</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donationsByBloodType as $type => $total)
                                <tr>
                                    <td><strong>{{ $type }}</strong></td>
                                    <td>{{ $total }}</td>
                                    <td>
                                        @if ($total < 5)
                                            <span class="badge badge-danger">Critical Low</span>
                                        @else
                                            <span class="badge badge-success">Healthy</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($storedUnits)
                <div class="col-half {{ $bdt ? 'right' : '' }}">
                    <h3>Stored Units by Blood Type</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Blood Type</th>
                                <th>Stored Units</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($storedByBloodType as $type => $count)
                                <tr>
                                    <td><strong>{{ $type }}</strong></td>
                                    <td>{{ $count }}</td>
                                    <td>
                                        @if ($count < 5)
                                            <span class="badge badge-danger">Critical Low</span>
                                        @elseif($count < 10)
                                            <span class="badge badge-warning">Low</span>
                                        @else
                                            <span class="badge badge-success">Healthy</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align:center;color:#888;">No stored units found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td><strong>Total</strong></td>
                                <td><strong>{{ array_sum($storedByBloodType) }}</strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    @endif

    {{-- 4. Inventory by Status --}}
    @if ($inventoryStatus)
        <h3>Inventory by Status</h3>
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventoryByStatus as $status => $count)
                    <tr>
                        <td style="text-transform:capitalize;">{{ $status }}</td>
                        <td>{{ $count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- 5. Request Summary --}}
    @if ($requestSummary)
        <h3>Request Summary (Total: {{ $totalRequests }})</h3>
        <div class="two-col">
            <div class="col-half">
                <table>
                    <thead>
                        <tr>
                            <th>Request Type</th>
                            <th>Count</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requestsByType as $type => $count)
                            <tr>
                                <td>{{ $type }}</td>
                                <td>{{ $count }}</td>
                                <td>{{ $totalRequests > 0 ? number_format(($count / $totalRequests) * 100, 1) : 0 }}%
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="col-half right">
                <table>
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requestsByStatus as $status => $count)
                            <tr>
                                <td style="text-transform:capitalize;">{{ $status }}</td>
                                <td>{{ $count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 6. Requests by Hospital --}}
    @if ($requestByHospital)
        <h3>Requests by Hospital (Top 10)</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Hospital</th>
                    <th>Requests</th>
                    <th>Share</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($requestsByHospital as $hospital => $count)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $hospital }}</td>
                        <td>{{ $count }}</td>
                        <td>{{ $totalRequests > 0 ? number_format(($count / $totalRequests) * 100, 1) : 0 }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- 7. Top Donors --}}
    @if ($donorActivity)
        <h3>Top 5 Active Donors</h3>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Donor Name</th>
                    <th>Donations</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topDonors as $i => $donor)
                    <tr>
                        <td>#{{ $i + 1 }}</td>
                        <td>{{ $donor['name'] }}</td>
                        <td>{{ $donor['total'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- 8. Critical Blood Alert --}}
    @if ($criticalBlood)
        <h3 class="alert-head">&#9888; Critical Blood Type Alert</h3>
        @if (count($criticalBloodTypes) === 0)
            <div class="critical-box">
                <strong style="color:#166534;">&#10003; All blood types are at healthy stock levels.</strong>
            </div>
        @else
            <div class="critical-box">
                <strong style="color:#991B1B;">The following blood types are critically low (fewer than 5 stored
                    units):</strong>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Blood Type</th>
                        <th>Stored Units</th>
                        <th>Action Required</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($criticalBloodTypes as $type => $count)
                        <tr>
                            <td><strong>{{ $type }}</strong></td>
                            <td>{{ $count }}</td>
                            <td><span class="badge badge-danger">Urgent Restock Needed</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif

    <div class="sig-section">
        <div class="sig-box">Prepared By ({{ Auth::guard('admin')->user()->name }})</div>
        <div class="sig-box right">Authorized By (Medical Officer)</div>
    </div>

    <div class="footer">
        Generated by BBMS &bull; Confidential &bull;
        {{ \Carbon\Carbon::now('Asia/Baghdad')->format('d/m/Y H:i') }}
    </div>

</body>

</html>

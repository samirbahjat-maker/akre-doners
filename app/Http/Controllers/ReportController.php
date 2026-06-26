<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blood_inventories;
use App\Models\Recipient;
use App\Models\User;
use ArPHP\I18N\Arabic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private ?Arabic $arabic = null;

    private function arabic(): Arabic
    {
        if (!$this->arabic) {
            $this->arabic = new Arabic();
        }
        return $this->arabic;
    }

    /**
     * utf8Glyphs() already handles both shaping AND RTL reordering internally.
     * Do NOT reverse words manually — that was doubling the reversal.
     */
    private function reshapeString(string $value): string
    {
        if (!preg_match('/\p{Arabic}/u', $value)) {
            return $value;
        }
        return $this->arabic()->utf8Glyphs($value);
    }

    private function reshapeData(array $data): array
    {
        array_walk_recursive($data, function (&$value) {
            if (is_string($value)) {
                $value = $this->reshapeString($value);
            }
        });
        return $data;
    }

    private function isRtl(): bool
    {
        return in_array(app()->getLocale(), ['ar', 'ku', 'ckb']);
    }

    // ── Public actions ────────────────────────────────────────────────────────

    public function print(Request $request)
    {
        $data = $this->buildReportData($request);
        $size = $request->get('size', 'A4');

        if ($this->isRtl()) {
            $data = $this->reshapeData($data);
        }

        $pdf = Pdf::loadView('admins.reportpdf', $data)
            ->setPaper($size, 'portrait');

        return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="report.pdf"');
    }

    public function printHtml(Request $request)
    {
        $data = $this->buildReportData($request);
        return view('admins.reportpdf', $data);
    }

    public function export(Request $request)
    {
        $data     = $this->buildReportData($request);
        $size     = $request->get('size', 'A4');

        if ($this->isRtl()) {
            $data = $this->reshapeData($data);
        }

        $pdf      = Pdf::loadView('admins.reportpdf', $data)->setPaper($size, 'portrait');
        $filename = 'report-' . ($request->startDate ?? 'all') . '-' . ($request->endDate ?? 'all') . '.pdf';

        return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function printBase64(Request $request)
    {
        $data = $this->buildReportData($request);
        $size = $request->get('size', 'A4');

        if ($this->isRtl()) {
            $data = $this->reshapeData($data);
        }

        $pdf = Pdf::loadView('admins.reportpdf', $data)->setPaper($size, 'portrait');

        return response()->json(['pdf' => base64_encode($pdf->output())]);
    }

    // ── Data builder ──────────────────────────────────────────────────────────

    private function buildReportData(Request $request): array
    {
        $startDate = $request->get('startDate');
        $endDate   = $request->get('endDate');
        $bloodType = $request->get('bloodType');

        $userQ = User::query();
        if ($startDate && $endDate) {
            $userQ->whereBetween('created_at', [$startDate, $endDate]);
        }

        $usersCount = [
            'active'    => (clone $userQ)->where('status', 'active')->count(),
            'suspended' => (clone $userQ)->where('status', 'suspended')->count(),
            'total'     => (clone $userQ)->count(),
            'byStatus'  => (clone $userQ)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),
        ];

        $donQ = Blood_inventories::query();
        if ($bloodType)             $donQ->where('blood_type', $bloodType);
        if ($startDate && $endDate) $donQ->whereBetween('created_at', [$startDate, $endDate]);

        $donationsByBloodType = (clone $donQ)
            ->selectRaw('blood_type, COUNT(*) as total')
            ->groupBy('blood_type')
            ->pluck('total', 'blood_type')
            ->toArray();

        $inventoryByStatus = (clone $donQ)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $storedByBloodType = Blood_inventories::query()
            ->where('status', 'stored')
            ->when($bloodType, fn($q) => $q->where('blood_type', $bloodType))
            ->when($startDate && $endDate, fn($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
            ->selectRaw('blood_type, COUNT(*) as total')
            ->groupBy('blood_type')
            ->orderBy('blood_type')
            ->pluck('total', 'blood_type')
            ->toArray();

        $criticalBloodTypes = Blood_inventories::query()
            ->where('status', 'stored')
            ->when($bloodType, fn($q) => $q->where('blood_type', $bloodType))
            ->selectRaw('blood_type, COUNT(*) as total')
            ->groupBy('blood_type')
            ->having('total', '<', 5)
            ->pluck('total', 'blood_type')
            ->toArray();

        $topDonors = Blood_inventories::query()
            ->join('donations', 'blood_inventories.donation_id', '=', 'donations.id')
            ->join('users', 'donations.user_id', '=', 'users.id')
            ->when($startDate && $endDate, fn($q) => $q->whereBetween('blood_inventories.created_at', [$startDate, $endDate]))
            ->selectRaw('donations.user_id, users.name, COUNT(*) as total')
            ->groupBy('donations.user_id', 'users.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn($row) => ['name' => $row->name, 'total' => $row->total])
            ->toArray();

        $reqQ = Recipient::query();
        if ($startDate && $endDate) $reqQ->whereBetween('request_date', [$startDate, $endDate]);
        if ($bloodType)             $reqQ->where('blood_type', $bloodType);

        $totalRequests = (clone $reqQ)->count();

        $requestsByType = (clone $reqQ)
            ->selectRaw('request_type, COUNT(*) as total')
            ->groupBy('request_type')
            ->pluck('total', 'request_type')
            ->toArray();

        $requestsByStatus = (clone $reqQ)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $requestsByHospital = (clone $reqQ)
            ->join('hospitals', 'recipients.hospital', '=', 'hospitals.id')
            ->selectRaw('hospitals.name as hospital, COUNT(*) as total')
            ->groupBy('hospitals.name')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'hospital')
            ->toArray();

        $tog = fn($key) => $request->has($key) ? $request->boolean($key) : true;

        return [
            'usersCount'           => $usersCount,
            'donationsByBloodType' => $donationsByBloodType,
            'inventoryByStatus'    => $inventoryByStatus,
            'storedByBloodType'    => $storedByBloodType,
            'criticalBloodTypes'   => $criticalBloodTypes,
            'topDonors'            => $topDonors,
            'totalDonations'       => array_sum($donationsByBloodType),
            'totalRequests'        => $totalRequests,
            'requestsByType'       => $requestsByType,
            'requestsByStatus'     => $requestsByStatus,
            'requestsByHospital'   => $requestsByHospital,
            'usersummary'          => $tog('usersummary'),
            'bdt'                  => $tog('bdt'),
            'storedUnits'          => $tog('storedUnits'),
            'inventoryStatus'      => $tog('inventoryStatus'),
            'requestSummary'       => $tog('requestSummary'),
            'requestByHospital'    => $tog('requestByHospital'),
            'donorActivity'        => $tog('donorActivity'),
            'criticalBlood'        => $tog('criticalBlood'),
            'filters' => [
                'startDate' => $startDate,
                'endDate'   => $endDate,
                'bloodType' => $bloodType,
            ],
        ];
    }
}
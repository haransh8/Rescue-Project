<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Alert;
use App\Models\Message;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // ── Shared data builder ──────────────────────────────────────────────
    private function buildReportData(): array
    {
        // ── 1. Agency status breakdown ───────────────────────────────────
        $agencyStats = Agency::get()
            ->groupBy('status')
            ->map(fn($group) => $group->count())
            ->toArray();

        $totalAgencies  = array_sum($agencyStats);
        $approvedCount  = $agencyStats['approved']  ?? 0;
        $pendingCount   = $agencyStats['pending']   ?? 0;
        $rejectedCount  = $agencyStats['rejected']  ?? 0;

        // ── 2. Agencies by type (for chart) ──────────────────────────────
        $agenciesByType = Agency::get()
            ->groupBy('type')
            ->map(fn($group) => $group->count())
            ->toArray();

        // ── 3. Resource utilization per agency type ───────────────────────
        $resourceUtilization = [];
        foreach (Agency::get() as $agency) {
            $type = $agency->type ?? 'unknown';
            if (!isset($resourceUtilization[$type])) {
                $resourceUtilization[$type] = [];
            }
            foreach ($agency->resources as $r) {
                $status = $r->status ?? 'unknown';
                $resourceUtilization[$type][$status] = ($resourceUtilization[$type][$status] ?? 0) + 1;
            }
        }

        // ── 4. Alert history + severity breakdown ─────────────────────────
        $alertsBySeverity = Alert::get()
            ->groupBy('severity')
            ->map(function ($group, $severity) {
                return (object) [
                    'severity' => $severity,
                    'total' => $group->count(),
                    'active' => $group->where('is_active', true)->count(),
                ];
            })
            ->values();

        $recentAlerts = Alert::with('issuer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // ── 5. Alerts per day (last 30 days) — for timeline chart ─────────
        $alertsTimeline = Alert::where('created_at', '>=', now()->subDays(30))
            ->get()
            ->groupBy(fn($a) => $a->created_at->format('Y-m-d'))
            ->map(fn($group) => $group->count())
            ->sortKeys()
            ->toArray();

        // ── 6. All approved agencies for table ────────────────────────────
        $agencies = Agency::with(['receivedMessages'])
            ->where('status', 'approved')
            ->orderBy('name')
            ->get()
            ->map(function (Agency $a) {
                $total      = $a->resources->count();
                $available  = $a->resources->where('status', 'available')->count();
                $deployed   = $a->resources->where('status', 'deployed')->count();
                $maintenance= $a->resources->where('status', 'maintenance')->count();
                return [
                    'id'          => $a->id,
                    'name'        => $a->name,
                    'type'        => $a->type,
                    'resources'   => $total,
                    'available'   => $available,
                    'deployed'    => $deployed,
                    'maintenance' => $maintenance,
                    'utilization' => $total > 0 ? round(($deployed / $total) * 100) : 0,
                    'received_messages_count' => $a->receivedMessages->count(),
                ];
            });

        return compact(
            'totalAgencies', 'approvedCount', 'pendingCount', 'rejectedCount',
            'agenciesByType', 'resourceUtilization', 'alertsBySeverity',
            'recentAlerts', 'alertsTimeline', 'agencies'
        );
    }

    // ── Main dashboard ───────────────────────────────────────────────────
    public function index()
    {
        return view('admin.reports.index', $this->buildReportData());
    }

    // ── CSV export ───────────────────────────────────────────────────────
    public function exportCsv()
    {
        $data = $this->buildReportData();

        $filename = 'rescue-platform-report-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data) {
            $f = fopen('php://output', 'w');

            // ── Agency Summary ────────────────────────────────────────
            fputcsv($f, ['RESCUE PLATFORM REPORT — ' . now()->format('d M Y H:i')]);
            fputcsv($f, []);
            fputcsv($f, ['AGENCY SUMMARY']);
            fputcsv($f, ['Total', 'Approved', 'Pending', 'Rejected']);
            fputcsv($f, [$data['totalAgencies'], $data['approvedCount'], $data['pendingCount'], $data['rejectedCount']]);

            fputcsv($f, []);
            fputcsv($f, ['APPROVED AGENCIES — RESOURCE UTILIZATION']);
            fputcsv($f, ['Agency', 'Type', 'Total Resources', 'Available', 'Deployed', 'Maintenance', 'Utilization %']);
            foreach ($data['agencies'] as $a) {
                fputcsv($f, [$a['name'], $a['type'], $a['resources'], $a['available'], $a['deployed'], $a['maintenance'], $a['utilization'] . '%']);
            }

            fputcsv($f, []);
            fputcsv($f, ['ALERT HISTORY']);
            fputcsv($f, ['Severity', 'Total Issued', 'Currently Active']);
            foreach ($data['alertsBySeverity'] as $row) {
                fputcsv($f, [$row->severity, $row->total, $row->active]);
            }

            fclose($f);
        };

        return response()->stream($callback, 200, $headers);
    }}

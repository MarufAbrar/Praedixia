<?php

namespace App\Http\Controllers\Official;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\Report;
use App\Models\ClimateData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Get alert statistics
        $stats = [
            'total_pending' => Alert::where('status', 'pending')->count(),
            'total_verified' => Alert::where('status', 'verified')->count(),
            'total_dismissed' => Alert::where('status', 'dismissed')->count(),
            'high_risk' => Alert::where('risk_level', 'high')->where('status', 'pending')->count(),
            'medium_risk' => Alert::where('risk_level', 'medium')->where('status', 'pending')->count(),
            'low_risk' => Alert::where('risk_level', 'low')->where('status', 'pending')->count(),
        ];

        // Get recent alerts (last 10)
        $recentAlerts = Alert::orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Get recent reports for activity feed
        $recentReports = Report::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Pass all variables to the view
        return view('official.dashboard', [
            'stats' => $stats,
            'recentAlerts' => $recentAlerts,
            'recentReports' => $recentReports
        ]);
    }

    public function alerts(Request $request)
    {
        $query = Alert::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by risk level
        if ($request->filled('risk')) {
            $query->where('risk_level', $request->risk);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('location', 'like', '%' . $request->search . '%')
                    ->orWhere('disease', 'like', '%' . $request->search . '%')
                    ->orWhere('ai_reasoning', 'like', '%' . $request->search . '%');
            });
        }

        $alerts = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        // Get unique locations for filter
        $locations = Alert::distinct()->pluck('location');

        return view('official.alerts', compact('alerts', 'locations'));
    }

    public function showAlert($id)
    {
        $alert = Alert::with('verifier')->findOrFail($id);

        // Get triggering reports
        $triggeringReports = [];
        if ($alert->triggering_reports) {
            $triggeringReports = Report::whereIn('id', $alert->triggering_reports)->get();
        }

        // Get climate data for the location
        $climateData = ClimateData::where('region', $alert->location)
            ->orderBy('recorded_at', 'desc')
            ->first();

        // Get all reports from this location in last 7 days
        $recentReports = Report::where('location', $alert->location)
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('official.alert-details', compact('alert', 'triggeringReports', 'climateData', 'recentReports'));
    }

    public function verifyAlert($id)
    {
        $alert = Alert::findOrFail($id);

        $alert->update([
            'status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('official.alerts.show', $id)
            ->with('success', 'Alert has been verified. Response team will be notified.');
    }

    public function dismissAlert($id)
    {
        $alert = Alert::findOrFail($id);

        $alert->update([
            'status' => 'dismissed',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('official.alerts.show', $id)
            ->with('info', 'Alert has been dismissed as false alarm.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Alert;
use Illuminate\Support\Facades\Auth;
use App\Services\RiskEngineService;

class ReportController extends Controller
{
    // List all reports for the logged-in CHW
    public function index(Request $request)
    {
        $query = Report::where('chw_name', Auth::user()->name);

        // Search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('location', 'like', '%' . $request->search . '%')
                    ->orWhere('notes', 'like', '%' . $request->search . '%')
                    ->orWhere('symptom', 'like', '%' . $request->search . '%');
            });
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Symptom filter
        if ($request->filled('symptom')) {
            $query->where('symptom', 'like', '%' . $request->symptom . '%');
        }

        // Per page
        $perPage = $request->get('per_page', 10);

        // Get reports
        $reports = $query->orderBy('created_at', 'desc')->paginate($perPage);

        // Get unique locations for filter dropdown
        $locations = Report::where('chw_name', Auth::user()->name)
            ->distinct()
            ->pluck('location');

        return view('chw.reports.index', compact('reports', 'locations'));
    }

    // Show create report form
    public function create()
    {
        return view('chw.reports.create');
    }

    // Store a new report with Risk Engine integration
    public function store(Request $request, RiskEngineService $riskEngine)
    {
        // Validation rules
        $request->validate([
            'location' => 'required|in:Amhara,Oromia,SNNPR,Tigray',
            'symptoms' => 'required|array|min:1',
            'symptoms.*' => 'in:diarrhea,fever,vomiting,rash,cough',
            'cases' => 'required|integer|min:1|max:1000',
            'notes' => 'nullable|string|max:500',
            'image' => 'nullable|image|max:5120',
        ], [
            'symptoms.required' => 'Please select at least one symptom.',
            'symptoms.min' => 'Please select at least one symptom.',
            'location.required' => 'Please select a location.',
            'cases.min' => 'Cases must be at least 1.',
            'image.max' => 'Image must be less than 5MB.',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('report-images', 'public');
        }

        // Convert symptoms array to comma-separated string
        $symptomsString = implode(', ', $request->symptoms);

        // Create the report
        $report = Report::create([
            'location' => $request->location,
            'symptom' => $symptomsString,
            'cases' => $request->cases,
            'notes' => $request->notes,
            'chw_name' => Auth::user()->name,
            'image_path' => $imagePath,
        ]);

        // Run AI Risk Detection Engine after report is created
        // This will analyze the new report along with existing reports and climate data
        try {
            $riskEngine->evaluateReports($report);

            // Check if any alerts were created for this location
            $pendingAlerts = Alert::where('location', $request->location)
                ->where('status', 'pending')
                ->count();

            if ($pendingAlerts > 0) {
                session()->flash('warning', "⚠️ Alert triggered! Health officials have been notified. Alert ID: Check dashboard.");
            }
        } catch (\Exception $e) {
            // Log error but don't break the report submission
            \Log::error('Risk Engine failed: ' . $e->getMessage());
        }

        return redirect()->route('chw.reports.index')
            ->with('success', 'Report submitted successfully! Thank you for protecting your community.');
    }

    // Show single report details
    public function show($id)
    {
        $report = Report::where('id', $id)
            ->where('chw_name', Auth::user()->name)
            ->firstOrFail();

        return view('chw.reports.show', compact('report'));
    }
}

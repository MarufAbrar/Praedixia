<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function create()
    {
        return view('reports.create');
    }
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

        return view('reports.index', compact('reports', 'locations'));
    }

    public function show($id)
    {
        $report = Report::where('id', $id)
            ->where('chw_name', Auth::user()->name)
            ->firstOrFail();

        return view('reports.show', compact('report'));
    }
    public function store(Request $request)
    {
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
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('report-images', 'public');
        }

        // Convert symptoms array to comma-separated string for storage
        $symptomsString = implode(', ', $request->symptoms);

        Report::create([
            'location' => $request->location,
            'symptom' => $symptomsString,
            'cases' => $request->cases,
            'notes' => $request->notes,
            'chw_name' => Auth::user()->name,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('chw.dashboard')->with('success', 'Report submitted successfully! Thank you for protecting your community.');
    }
}

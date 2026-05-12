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

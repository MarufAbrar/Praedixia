<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ReportForm extends Component
{
    use WithFileUploads;

    public $location = '';
    public $symptom = '';
    public $cases = 1;
    public $notes = '';
    public $image;
    public $successMessage = '';

    public function submitReport()
    {
        $this->validate([
            'location' => 'required',
            'symptom' => 'required',
            'cases' => 'required|min:1',
            'image' => 'nullable|image|max:5120',
        ]);

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('reports', 'public');
        }

        Report::create([
            'location' => $this->location,
            'symptom' => $this->symptom,
            'cases' => $this->cases,
            'notes' => $this->notes,
            'chw_name' => Auth::user()->name,
            'image_path' => $imagePath,
        ]);

        $this->reset(['location', 'symptom', 'cases', 'notes', 'image']);
        $this->successMessage = 'Report submitted successfully!';
    }

    public function render()
    {
        // FIXED: Use 'layouts.app' instead of 'components.layouts.app'
        return view('livewire.report-form')->layout('layouts.app');
    }
}

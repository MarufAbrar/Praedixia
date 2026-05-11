<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class DashboardRedirect extends Component
{
    public function mount()
    {
        $user = Auth::user();

        // Make sure user exists
        if (!$user) {
            return redirect()->route('login');
        }

        // Redirect based on role
        if ($user->isChw()) {
            return redirect()->route('chw.dashboard');
        } elseif ($user->isOfficial()) {
            return redirect()->route('official.dashboard');
        } elseif ($user->isAdmin()) {
            // You can create admin dashboard later
            return redirect('/admin/dashboard');
        }

        // Default fallback
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.dashboard-redirect');
    }
}

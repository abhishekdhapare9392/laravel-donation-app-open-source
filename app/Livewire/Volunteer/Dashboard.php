<?php

namespace App\Livewire\Volunteer;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();

        return view('livewire.volunteer.dashboard', [
            'total_collected' => $user->donations()->sum('amount'),
            'recent_donations' => $user->donations()->with('organization')->latest()->take(5)->get(),
        ]);
    }
}

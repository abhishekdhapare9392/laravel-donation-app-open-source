<?php

namespace App\Livewire\Admin;

use App\Models\Donation;
use App\Models\Organization;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'total_collection' => Donation::where('status', 'Success')->sum('amount'),
            'active_volunteers' => User::where('role', 'volunteer')->where('is_active', true)->count(),
            'organizations' => Organization::where('is_deleted', false)->count(),
            'pending_approvals' => User::where('role', 'volunteer')->where('is_active', false)->count(),
        ]);
    }
}

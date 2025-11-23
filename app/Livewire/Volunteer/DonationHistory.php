<?php

namespace App\Livewire\Volunteer;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class DonationHistory extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $user = Auth::user();
        $query = $user->donations()->with('organization');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('receipt_no', 'like', '%'.$this->search.'%')
                    ->orWhere('donor_name', 'like', '%'.$this->search.'%')
                    ->orWhere('donor_mobile', 'like', '%'.$this->search.'%');
            });
        }

        return view('livewire.volunteer.donation-history', [
            'donations' => $query->latest()->paginate(10),
        ]);
    }
}

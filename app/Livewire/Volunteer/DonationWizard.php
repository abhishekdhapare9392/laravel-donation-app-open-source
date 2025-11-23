<?php

namespace App\Livewire\Volunteer;

use App\Models\Donation;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;

#[Layout('layouts.app')]
class DonationWizard extends Component
{
    public $step = 1;

    #[Rule('required')]
    public $org_id;

    #[Rule('required|min:3')]
    public $donor_name = '';

    #[Rule('required|digits:10')]
    public $donor_mobile = '';

    public $donor_address = '';

    #[Rule('required|numeric|min:1')]
    public $amount = '';

    #[Rule('required')]
    public $payment_mode = 'Cash';

    public $payment_details = []; // For cheque etc.

    public $donationId;

    public function mount()
    {
        $user = Auth::user();
        $orgs = $user->organizations;
        if ($orgs->count() === 1) {
            $this->org_id = $orgs->first()->id;
        }
    }

    public function render()
    {
        return view('livewire.volunteer.donation-wizard', [
            'organizations' => Auth::user()->organizations,
        ]);
    }

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate(['org_id' => 'required']);
        } elseif ($this->step === 2) {
            $this->validate([
                'donor_name' => 'required|min:3',
                'donor_mobile' => 'required|digits:10',
            ]);
        } elseif ($this->step === 3) {
            $this->validate([
                'amount' => 'required|numeric|min:1',
                'payment_mode' => 'required',
            ]);
        }
        $this->step++;
    }

    public function prevStep()
    {
        $this->step--;
    }

    public function submit()
    {
        $donation = Donation::create([
            'receipt_no' => 'REC-' . strtoupper(uniqid()),
            'org_id' => $this->org_id,
            'collected_by' => Auth::id(),
            'donor_name' => $this->donor_name,
            'donor_mobile' => $this->donor_mobile,
            'donor_address' => $this->donor_address,
            'amount' => $this->amount,
            'payment_mode' => $this->payment_mode,
            'payment_details' => $this->payment_details,
            'status' => 'Success',
        ]);

        $this->donationId = $donation->id;
        $this->step = 5; // Success Step
    }
}

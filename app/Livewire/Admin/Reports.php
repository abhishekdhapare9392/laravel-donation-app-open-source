<?php

namespace App\Livewire\Admin;

use App\Models\Donation;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Reports extends Component
{
    use WithPagination;

    public $startDate;

    public $endDate;

    public $collectorId = '';

    public function mount()
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function render()
    {
        $query = Donation::query();

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate.' 00:00:00', $this->endDate.' 23:59:59']);
        }

        if ($this->collectorId) {
            $query->where('collected_by', $this->collectorId);
        }

        // Clone query for total calculation before pagination
        $total_amount = $query->clone()->sum('amount');

        $donations = $query->with(['collector', 'organization'])->latest()->paginate(20);
        $collectors = User::where('role', 'volunteer')->get();

        return view('livewire.admin.reports', [
            'donations' => $donations,
            'collectors' => $collectors,
            'total_amount' => $total_amount,
        ]);
    }

    public function exportCsv()
    {
        $query = Donation::query();
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate.' 00:00:00', $this->endDate.' 23:59:59']);
        }
        if ($this->collectorId) {
            $query->where('collected_by', $this->collectorId);
        }
        $donations = $query->with(['collector', 'organization'])->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=donations.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Receipt No', 'Date', 'Donor Name', 'Donor Mobile', 'Amount', 'Payment Mode', 'Collector', 'Organization'];

        $callback = function () use ($donations, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($donations as $donation) {
                fputcsv($file, [
                    $donation->receipt_no,
                    $donation->created_at->format('Y-m-d H:i'),
                    $donation->donor_name,
                    $donation->donor_mobile,
                    $donation->amount,
                    $donation->payment_mode,
                    $donation->collector->name ?? 'N/A',
                    $donation->organization->name ?? 'N/A',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

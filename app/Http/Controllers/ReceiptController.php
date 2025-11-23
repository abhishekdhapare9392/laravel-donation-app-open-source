<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ReceiptController extends Controller
{
    public function show($id)
    {
        $donation = Donation::with(['organization', 'collector'])->findOrFail($id);

        // Check access (Admin or Collector)
        if (Auth::user()->role !== 'admin' && $donation->collected_by !== Auth::id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('receipts.standard', compact('donation'));
        return $pdf->stream('receipt-' . $donation->receipt_no . '.pdf');
    }
}

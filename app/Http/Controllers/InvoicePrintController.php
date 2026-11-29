<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoicePrintController extends Controller
{
    public function show(Invoice $invoice, Request $request): View
    {
        $invoice->load([
            'workOrder.customer',
            'workOrder.vehicle',
            'workOrder.workOrderServices',
            'workOrder.workOrderParts',
            'payments',
        ]);

        if ($request->query('format') === 'thermal') {
            return view('print.invoice-thermal', compact('invoice'));
        }

        return view('print.invoice-a4', compact('invoice'));
    }
}

<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;


class InvoiceController extends Controller
{
    public function invoice()
    {
        $invoices = Invoice::with('order')->orderBy('created_at', 'desc')->get();

        return view('web_pages/new-invoice', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('order');
        return view('web_pages.invoice-view', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $pdf = \PDF::loadView('web_pages.invoice-pdf', [
            'invoice' => $invoice,
        ]);

        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'status'     => 'required|in:paid,unpaid,cancelled',
        ]);

        $invoice         = Invoice::findOrFail($request->invoice_id);
        $invoice->status = $request->status;
        $invoice->save();

        return redirect()->back()->with('success', 'Invoice status updated successfully!');
    }

}

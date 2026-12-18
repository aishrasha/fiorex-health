<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Order;
use Carbon\Carbon;

use Illuminate\Http\Request;

class Billing extends Controller
{
    // public function billing()
    // {

    //     $invoices = Invoice::latest()->get();

    //     // 🔥 Dynamic Summary
    //     $balance = $invoices->sum('amount');

    //     $due = $invoices->where('status', 'Pending')->sum('amount');

    //     $overdue = $invoices->where('delivery_datetime', '<', now())
    //         ->where('status', 'Pending')
    //         ->sum('amount');
    //     return view('web_pages/billing', compact('invoices', 'balance', 'due', 'overdue'));
    // }

    public function billing()
    {
        $invoices = Invoice::whereHas('order', function ($q) {
            $q->where('user_id', auth()->id());
        })
            ->latest()
            ->get();

        // Only unpaid invoices in current balance
        $balance = $invoices
            ->whereIn('status', ['Pending', 'Due'])
            ->sum('amount');

        $due = $balance;

        $overdue = $invoices->filter(function ($invoice) {

            return in_array($invoice->status, ['Pending', 'Due']) &&

                optional($invoice->order)->status == 0 &&

                \Carbon\Carbon::parse(
                    $invoice->delivery_datetime
                )->lt(now());
        })->sum('amount');

        return view(
            'web_pages.billing',
            compact(
                'invoices',
                'balance',
                'due',
                'overdue'
            )
        );
    }


    public function downloadPdf($id)
    {
        $invoice = Invoice::findOrFail($id);

        // breakdown same logic
        $breakdown = [
            ['title' => 'Order Base Price', 'amount' => $invoice->amount * 0.6],
            ['title' => 'Mileage', 'amount' => $invoice->amount * 0.2],
            ['title' => 'Fuel Surcharge', 'amount' => $invoice->amount * 0.1],
            ['title' => 'Wait Time', 'amount' => $invoice->amount * 0.05],
            ['title' => 'After Hours', 'amount' => $invoice->amount * 0.05],
        ];

        $pdf = Pdf::loadView('billing.invoice_pdf', compact('invoice', 'breakdown'));

        return $pdf->download($invoice->invoice_number . '.pdf');
    }


    public function reports()
    {
        $totalOrders = Order::count();
        $onTimeOrders = Order::where('status', 'Delivered')->count();

        $onTime = $totalOrders ? round(($onTimeOrders / $totalOrders) * 100, 2) : 0;

        // ================= AVG DELIVERY TIME =================
        $avgSeconds = Order::selectRaw("
            AVG(TIMESTAMPDIFF(SECOND, pickup_datetime, delivery_datetime)) as avg_time
          ")->value('avg_time');

        $avgTime = $avgSeconds
            ? gmdate("H:i", $avgSeconds) . ' hrs'
            : '0 min';

        $sla = $onTime; // you can customize later

        $tempOk = Order::where('temperature_required', 0)->count();
        $temp = $totalOrders ? round(($tempOk / $totalOrders) * 100, 2) : 0;

        $volume = Order::whereMonth('created_at', Carbon::now()->month)->count();

        $facilityUsed = Order::whereNotNull('pickup_facility_id')->count();
        $facility = $totalOrders ? round(($facilityUsed / $totalOrders) * 100, 2) : 0;

        $data = [
            'on_time' => $onTime,
            'avg_time' => $avgTime,
            'sla' => $sla,
            'temp' => $temp,
            'volume' => $volume,
            'facility' => $facility
        ];

        return view('web_pages.reports', compact('data'));
    }

    public function exportCSV()
    {
        $fileName = 'reports.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $data = [
            ['Metric', 'Value'],
            ['On-Time %', '92%'],
            ['Avg Delivery Time', '38 min'],
            ['SLA Compliance', '88%'],
            ['Temperature Compliance', '95%'],
            ['Monthly Volume', '1240'],
            ['Facility Usage', '76%'],
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPDF()
    {
        $data = [
            'on_time' => 92,
            'avg_time' => '38 min',
            'sla' => 88,
            'temp' => 95,
            'volume' => 1240,
            'facility' => 76
        ];

        $pdf = Pdf::loadView('reports.pdf', compact('data'));

        return $pdf->download('reports.pdf');
    }
}

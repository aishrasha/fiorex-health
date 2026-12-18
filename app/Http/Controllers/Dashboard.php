<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Driver;
use App\Models\Invoice;
use App\Models\NotificationSetting;
use App\Models\Facilitie;
use App\Models\Alert;

class Dashboard extends Controller
{

    public function dashboard()
    {
        $user = auth()->user();

        $baseQuery = Order::query();

        if ($user->role == 'customer') {
            $baseQuery->where('user_id', $user->id);
        }

        $lastHour = now()->subHour();

        $pending = (clone $baseQuery)->where('status', 0)->count();

        $inTransit = (clone $baseQuery)
            ->whereIn('status', [4, 5])
            ->count();

        $deliveredToday = (clone $baseQuery)
            ->whereIn('status', [6, 7])
            ->whereDate('updated_at', today())
            ->count();

        $orders = (clone $baseQuery)
            ->latest()
            ->take(5)
            ->get();

        // $alerts = Alert::latest()->take(5)->get();

        $settings = NotificationSetting::where(

            'user_id',
            auth()->id()

        )->first();

        $enabledTypes = ['order_created'
        ];

        if ($settings && $settings->delivery_complete == 1) {
            $enabledTypes[] ='delivery_complete';
        }
        if ($settings && $settings->delay_alert == 1) {
            $enabledTypes[] ='delay_alert';
        }

        if ($settings && $settings->temperature_breach == 1) {
            $enabledTypes[] ='temperature_breach';
        }

        if ($settings && $settings->invoice_reminder == 1) {
             $enabledTypes[] ='invoice_reminder';
        }

        $enabledTypes[] ='billing_alert';
        $alerts = Alert::where(
            'user_id',
            auth()->id() )
            ->whereIn('type', $enabledTypes)
            ->latest()
            ->take(5)
            ->get();

        $facilities = Facilitie::latest()->take(5)->get();

        $recentDeliveries = (clone $baseQuery)
            ->whereIn('status', [6, 8])
            ->latest()
            ->take(5)
            ->get();

        // ==========================================
        // CUSTOMER DASHBOARD VARIABLES
        // FIXED ERROR HERE
        // ==========================================
        $activeDeliveries = (clone $baseQuery)
            ->whereIn('status', [1, 2, 3, 4, 5, 6, 8])
            ->count();

        $activeChange = (clone $baseQuery)
            ->whereIn('status', [1, 2, 3, 4, 5, 6, 8, 9])
            ->where('updated_at', '>=', $lastHour)
            ->count();

        $pendingChange = (clone $baseQuery)
            ->where('status', 0)
            ->where('created_at', '>=', $lastHour)
            ->count();

        $transitChange = (clone $baseQuery)
            ->whereIn('status', [4, 5])
            ->where('updated_at', '>=', $lastHour)
            ->count();

        $deliveredChange = (clone $baseQuery)
            ->whereIn('status', [6, 7])
            ->where('updated_at', '>=', $lastHour)
            ->count();

        $onTimePercent = 96;

        // ==========================================
        // ADMIN DASHBOARD VARIABLES
        // ==========================================
        $activeOrders = (clone $baseQuery)
            ->whereIn('status', [0, 1, 2, 3, 4, 5, 6, 8, 9])
            ->count();

        $statOrders = (clone $baseQuery)
            ->where('service_id', 1)
            ->count();

        $delayedOrders = (clone $baseQuery)
            ->whereIn('status', [4, 5])
            ->where('updated_at', '<', now()->subMinutes(30))
            ->count();

        $activeDrivers = Driver::where('available_status', 1)->count();
        $offlineDrivers = Driver::where('available_status', 0)->count();
        $totalDrivers = Driver::count();

        $driverIssues = Driver::where('available_status', 1)
            ->where('updated_at', '<', now()->subMinutes(30))
            ->count();

        $activeLastHour = (clone $baseQuery)
            ->whereIn('status', [0, 1, 2, 3, 4, 5, 6, 8, 9])
            ->where('created_at', '>=', $lastHour)
            ->count();

        $statLastHour = (clone $baseQuery)
            ->where('service_id', 1)
            ->where('created_at', '>=', $lastHour)
            ->count();

        $delayedLastHour = (clone $baseQuery)
            ->whereIn('status', [4, 5])
            ->where('updated_at', '>=', $lastHour)
            ->count();

        $driversLastHour = Driver::where('available_status', 1)
            ->where('updated_at', '>=', $lastHour)
            ->count();

        $totalTodayOrders = (clone $baseQuery)
            ->whereDate('created_at', today())
            ->count();

        $statTodayOrders = (clone $baseQuery)
            ->whereDate('created_at', today())
            ->where('service_id', 1)
            ->count();

        $sla = $totalTodayOrders > 0
            ? round(($statTodayOrders / $totalTodayOrders) * 100, 1) . '%'
            : '0%';

        $todayRevenue = (clone $baseQuery)
            ->whereIn('status', [6, 7]) // Delivered, Completed
            ->whereDate('updated_at', today())
            ->sum('total_amount');

        $weekRevenue = (clone $baseQuery)
            ->whereIn('status', [6, 7]) // Delivered, Completed
            ->whereBetween('updated_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->sum('total_amount');

        $pendingPayout = (clone $baseQuery)
            ->whereNotIn('status', [6, 7]) // not completed
            ->sum('total_amount');

        $currentBalance = Invoice::where('status', 'Pending')->sum('amount');
        $invoiceCount = Invoice::where('status', 'Pending')->count();

        return view('web_pages.dashboard', compact(

            // customer
            'activeDeliveries',
            'activeChange',
            'pending',
            'pendingChange',
            'inTransit',
            'transitChange',
            'deliveredToday',
            'deliveredChange',
            'onTimePercent',

            // admin
            'activeOrders',
            'statOrders',
            'delayedOrders',
            'activeDrivers',
            'offlineDrivers',
            'totalDrivers',
            'driverIssues',
            'activeLastHour',
            'statLastHour',
            'delayedLastHour',
            'driversLastHour',
            'sla',
            'todayRevenue',
            'weekRevenue',
            'pendingPayout',

            // common
            'currentBalance',
            'invoiceCount',
            'orders',
            'alerts',
            'facilities',
            'recentDeliveries'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Wallet;

class EarningController extends Controller
{

    // public function adminEarnings()
    // {
    //     $admin = User::where('role', 'admin')->first();
    //     $adminWallet = Wallet::where('user_id', optional($admin)->id)
    //         ->where('user_type', 'admin')
    //         ->first();
    //     $adminBalance = $adminWallet->balance ?? 0;
    //     $companyWallets = Wallet::where('user_type', 'company')->get();
    //     $totalCompanyBalance = $companyWallets->sum('balance');
    //     $orders = Order::where('status', 'Completed')->latest()->get();
    //     $totalAdminCommission = $orders->sum('commission_amount');
    //     $totalDriverEarning   = $orders->sum('driver_amount');
    //     $totalCompanyEarning = $orders->sum(function ($order) {
    //         return $order->total_amount
    //             - $order->commission_amount
    //             - $order->driver_amount;
    //     });

    //     return view('web_pages/admin-earning', compact(
    //         'adminBalance',
    //         'totalCompanyBalance',
    //         'totalAdminCommission',
    //         'totalDriverEarning',
    //         'totalCompanyEarning',
    //         'orders'
    //     ));
    // }

    public function adminEarnings()
    {
        // ==========================================
        // ADMIN WALLET
        // ==========================================
        $admin = User::where('role', 'admin')->first();

        $adminWallet = Wallet::where('user_id', optional($admin)->id)
            ->where('user_type', 'admin')
            ->first();

        $adminBalance = $adminWallet->balance ?? 0;


        // ==========================================
        // COMPANY WALLET
        // ==========================================
        $companyWallets = Wallet::where('user_type', 'company')->get();

        $totalCompanyBalance = $companyWallets->sum('balance');


        // ==========================================
        // FIXED HERE
        // OLD = where('status','Completed')
        // WRONG because status is integer now
        //
        // NEW:
        // 6 = Delivered
        // 7 = Completed
        // ==========================================
        $orders = Order::whereIn('status', [6, 7])
            ->latest()
            ->get();


        // ==========================================
        // TOTALS
        // ==========================================
        $totalAdminCommission = $orders->sum('commission_amount');

        $totalDriverEarning = $orders->sum('driver_amount');

        $totalCompanyEarning = $orders->sum(function ($order) {

            return $order->total_amount
                - $order->commission_amount
                - $order->driver_amount;
        });


        // ==========================================
        // RETURN VIEW
        // ==========================================
        return view('web_pages.admin-earning', compact(

            'adminBalance',
            'totalCompanyBalance',
            'totalAdminCommission',
            'totalDriverEarning',
            'totalCompanyEarning',
            'orders'
        ));
    }
}

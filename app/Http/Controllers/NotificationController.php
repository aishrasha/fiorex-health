<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NotificationSetting;
use App\Models\Alert;

class NotificationController extends Controller
{


    //  public function notification()
    // {
    //     $settings = NotificationSetting::firstOrCreate(
    //         ['user_id' => auth()->id()],
    //         [
    //             'email_alerts' => 0,
    //             'sms_alerts' => 0,
    //             'delivery_complete' => 0,
    //             'delay_alert' => 0,
    //             'temperature_breach' => 0,
    //             'invoice_reminder' => 0,
    //         ]
    //     );

    //     $alerts = Alert::where('user_id', auth()->id())
    //         ->latest()
    //         ->get();

    //     return view('web_pages.notification', compact('settings', 'alerts'));
    // }

    public function notification()
    {
        $settings = NotificationSetting::firstOrCreate(
            [
                'user_id' => auth()->id()
            ],

            [
                'email_alerts' => 0,
                'sms_alerts' => 0,
                'delivery_complete' => 0,
                'delay_alert' => 0,
                'temperature_breach' => 0,
                'invoice_reminder' => 0,
            ]
        );

        $enabledTypes = ['order_created',
        ];

        // DELIVERY COMPLETE
        if ($settings->delivery_complete) {
            $enabledTypes[] =
                'delivery_complete';
        }

        if ($settings->delay_alert) {
            $enabledTypes[] =
                'delay_alert';
        }

        if ($settings->temperature_breach) {
            $enabledTypes[] =
                'temperature_breach';
        }

        if ($settings->invoice_reminder) {
            $enabledTypes[] =
                'invoice_reminder';
        }

        $enabledTypes[] ='billing_alert';
        $alerts = Alert::where(
            'user_id', auth()->id()

        )
            ->whereIn(
                'type',
                $enabledTypes
            )
            ->latest()
            ->get();
        return view(
            'web_pages.notification',
            compact(
                'settings',
                'alerts'
            )
        );
    }

    public function update(Request $request)
    {
        $settings = NotificationSetting::where('user_id', auth()->id())->first();

        $settings->update([
            'email_alerts' => $request->has('email_alerts'),
            'sms_alerts' => $request->has('sms_alerts'),
            'delivery_complete' => $request->has('delivery_complete'),
            'delay_alert' => $request->has('delay_alert'),
            'temperature_breach' => $request->has('temperature_breach'),
            'invoice_reminder' => $request->has('invoice_reminder'),
        ]);

        return back()->with('success', 'Notification settings updated successfully!');
    }


    public function markAsRead($id)
    {
        Alert::where('id', $id)
            ->where('user_id', auth()->id())
            ->update([
                'is_read' => true
            ]);

        return response()->json([
            'success' => true
        ]);
    }
}

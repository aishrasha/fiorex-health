<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $table = 'notification_settings';
     protected $fillable = [
        'user_id',
        'email_alerts',
        'sms_alerts',
        'delivery_complete',
        'delay_alert',
        'temperature_breach',
        'invoice_reminder',
    ];
}

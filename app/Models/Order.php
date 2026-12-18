<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'driver_id',
        'order_number',
        'daily_pickup',
        'pickup_address',
        'pickup_phone',
        'pickup_contact',
        'pickup_datetime',
        'pickup_steps',
        'item_type_id',
        'temperature_option_id',
        'package_count',
        'dropoff_address',
        'dropoff_phone',
        'dropoff_contact',
        'dropoff_steps',
        'pickup_lat',
        'pickup_lng',
        'dropoff_lat',
        'dropoff_lng',
        'delivery_option_id',
        'delivery_datetime',
        'industry_id',
        'service_id',
        'notes',
        'attachments',
        'placed_by',
        'status',
        'distance',
        'base_fare',
        'rate_per_km',
        'fuel_surcharge',
        'total_amount',
        'payment_method',
        'commission_amount',
        'driver_amount',
        'company_amount',
        'pickup_facility_id',
        'dropoff_facility_id',
        'pickup_department',
        'dropoff_department',
        'contact_name',
        'signature_required',
        'photo_required',
        'temperature_required',
        'signature_image',
        'recipient_image',
        'recipient_name',
        'delivery_temperature',
        'gps_lat',
        'gps_lng',
        'delivered_at',
        'order_type',
        'cod_amount',
        'pickup_country_code',
        'dropoff_country_code',
    ];



    // const STATUS_PENDING        = 0;
    // const STATUS_ASSIGNED       = 1;
    // const STATUS_ARRIVED_PICKUP = 2;
    // const STATUS_PICKED         = 3;
    // const STATUS_IN_TRANSIT     = 4;
    // const STATUS_ARRIVED_DROP   = 5;
    // const STATUS_DELIVERED      = 6;
    // const STATUS_COMPLETED      = 7;
    // const STATUS_TEMP_LOG       = 8;
    // const STATUS_SCHEDULED      = 9;

    // public const STATUS = [
    //     0 => 'Pending / Created',
    //     1 => 'Assigned',
    //     2 => 'Arrived Pickup',
    //     3 => 'Picked Up',
    //     4 => 'In Transit',
    //     5 => 'Arrived Drop',
    //     6 => 'Delivered',
    //     7 => 'Completed',
    //     8 => 'Temperature Log',
    //     9 => 'Scheduled',
    // ];


    const STATUS_PENDING        = 0;
    const STATUS_ASSIGNED       = 2;
    const STATUS_ARRIVED_PICKUP = 11;
    const STATUS_PICKED         = 4;
    const STATUS_IN_TRANSIT     = 5;
    const STATUS_ARRIVED_DROP   = 12;
    const STATUS_DELIVERED      = 6;
    const STATUS_CANCELLED      = 7;
    const STATUS_COMPLETED      = 8;
    // const STATUS_TEMP_LOG       = 8;
    const STATUS_SCHEDULED      = 9;

    // public const STATUS = [
    //     0 => 'Pending / Created',
    //     1 => 'Assigned',
    //     2 => 'Arrived Pickup',
    //     3 => 'Picked Up',
    //     4 => 'In Transit',
    //     5 => 'Arrived Drop',
    //     6 => 'Delivered',
    //     7 => 'Completed',
    //     8 => 'Temperature Log',
    //     9 => 'Scheduled',
    // ];

    public const STATUS = [

    self::STATUS_PENDING         => 'Pending / Created',

    self::STATUS_ASSIGNED        => 'Assigned',

    self::STATUS_ARRIVED_PICKUP  => 'Arrived Pickup',

    self::STATUS_PICKED          => 'Picked Up',

    self::STATUS_IN_TRANSIT      => 'In Transit',

    self::STATUS_ARRIVED_DROP    => 'Arrived Drop',

    self::STATUS_DELIVERED       => 'Delivered',

    self::STATUS_CANCELLED       => 'Cancelled',

    self::STATUS_COMPLETED       => 'Completed',

    self::STATUS_SCHEDULED       => 'Scheduled',
];

    public function getStatusLabelAttribute()
    {
        return self::STATUS[$this->status] ?? 'Unknown';
    }

    /**
     * Cast JSON fields automatically
     */
    protected $casts = [
        'pickup_steps'  => 'array',
        'dropoff_steps' => 'array',
        'attachments'   => 'array',
        'proof_image' => 'array',

        'signature_required'   => 'boolean',
        'photo_required'       => 'boolean',
        'temperature_required' => 'boolean',

        'delivered_at' => 'datetime',
    ];

    public const STATUS_FLOW = [
        'Pending',
        'Driver Assigned',
        'Picked',
        'Transit',
        'Delivered',
    ];

    public const CANCELLED = 'Cancelled';

    /*---------------------------------
    | Relationships
    |--------------------------------*/

    // User who created order
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Pickup option (one selected)
    public function pickupOption()
    {
        return $this->belongsTo(OrderPickupOption::class);
    }

    // Item type
    public function itemType()
    {
        return $this->belongsTo(OrderItemType::class);
    }

    // Temperature option
    public function temperature()
    {
        return $this->belongsTo(OrderTemperature::class, 'temperature_option_id');
    }

    // Delivery option (single selection)
    public function deliveryOption()
    {
        return $this->belongsTo(OrderDelivery::class, 'delivery_option_id');
    }

    public function industry()
    {
        return $this->belongsTo(OrderIndustry::class, 'industry_id');
    }

    /**
     * 🔹 Service Relationship
     */
    public function service()
    {
        return $this->belongsTo(OrderService::class, 'service_id');
    }

    // App\Models\Order.php

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function activities()
    {
        return $this->hasMany(OrderActivity::class)->orderBy('activity_time');
    }

    // public function nextStage()
    // {
    //     if ($this->status === self::CANCELLED) {
    //         return null;
    //     }

    //     $index = array_search($this->status, self::STATUS_FLOW);

    //     return $index !== false && $index < count(self::STATUS_FLOW) - 1
    //         ? self::STATUS_FLOW[$index + 1]
    //         : null;
    // }

    public function nextStage()
    {
        return match ($this->status) {
            0 => 1,
            1 => 2,
            2 => 3,
            3 => 4,
            4 => 5,
            5 => 6,
            6 => 7,
            default => null,
        };
    }

    // public function isCompleted()
    // {
    //     return $this->status === 'Delivered';
    // }

    public function isCompleted()
    {
        return in_array($this->status, [7]);
    }

    // public function availableActions()
    // {
    //     return match ($this->status) {
    //         'Driver Assigned' => ['Picked Up'],
    //         'Picked Up'       => ['In Transit'],
    //         'In Transit'      => ['Delivered', 'Cancel'],
    //         default           => [], // Pending, Delivered, Cancelled have no action
    //     };
    // }

    public function availableActions()
    {
        return match ($this->status) {
            1 => ['Arrived Pickup'],
            2 => ['Picked Up'],
            3 => ['In Transit'],
            4 => ['Arrived Drop'],
            5 => ['Delivered'],
            6 => ['Completed'],
            default => [],
        };
    }



    public static function generateOrderNumber()
    {
        $prefix = "ORD-";
        $date   = date("Ymd");

        // Find latest order for today
        $lastOrder = self::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $lastNumber = $lastOrder ? intval(substr($lastOrder->order_number, -4)) : 0;

        $newNumber  = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $date . "-" . $newNumber;
    }

    public function pickupFacility()
    {
        return $this->belongsTo(Facilitie::class, 'pickup_facility_id');
    }

    public function dropoffFacility()
    {
        return $this->belongsTo(Facilitie::class, 'dropoff_facility_id');
    }

    protected static function booted()
    {
        static::updated(function ($order) {

            // 🚨 DELAYED
            if ($order->status === 'Delayed') {
                Alert::firstOrCreate([
                    'order_id' => $order->id,
                    'type' => 'warning',
                ], [
                    'user_id' => $order->user_id,
                    'title' => 'STAT Order Delayed',
                    'message' => "#{$order->order_id} was delayed."
                ]);
            }

            // ❌ FAILED
            if ($order->status === 'Failed') {
                Alert::firstOrCreate([
                    'order_id' => $order->id,
                    'type' => 'danger',
                ], [
                    'user_id' => $order->user_id,
                    'title' => 'Delivery Failed',
                    'message' => "#{$order->order_id} delivery attempt failed"
                ]);
            }

            // 🌡 TEMPERATURE
            if (
                $order->temperature &&
                !is_null($order->temperature->temperature) &&
                $order->temperature->temperature > 8
            ) {
                Alert::firstOrCreate([
                    'order_id' => $order->id,
                    'type' => 'temp',
                ], [
                    'user_id' => $order->user_id,
                    'title' => 'Temperature Issue',
                    'message' => "#{$order->order_id} exceeded temp threshold."
                ]);
            }
        });
    }
}

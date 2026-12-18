<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;

class UpdateScheduledOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:scheduled-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Order::where('status', Order::STATUS_SCHEDULED)
            ->where('pickup_datetime', '<=', now())
            ->update([
                'status' => Order::STATUS_PENDING
            ]);

        Log::info('Scheduled orders updated successfully');
    }
}

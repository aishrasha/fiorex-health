<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\ProcessRecurringRoutesJob;



Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('update:scheduled-orders')->everyMinute();

Schedule::job(new ProcessRecurringRoutesJob)->everyMinute();
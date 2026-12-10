<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:generate-tagihan-bulanan')->monthlyOn(1, '00:01');
Schedule::command('app:cek-tagihan-menunggak')->dailyAt('00:05');

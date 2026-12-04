<?php

use App\Models\VisitorLog;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Prune visitor logs older than config('analytics.retention_days', 90) days.
// Runs at 02:00 each night to stay within the index-friendly created_at range.
Schedule::command('model:prune', ['--model' => [VisitorLog::class]])->dailyAt('02:00');

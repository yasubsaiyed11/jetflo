<?php
use Illuminate\Support\Facades\Schedule;

// Needs the scheduler running: locally `php artisan schedule:work`, on a server a cron entry `* * * * * php artisan schedule:run`.
Schedule::command('jetflo:reminders')->dailyAt('08:00');

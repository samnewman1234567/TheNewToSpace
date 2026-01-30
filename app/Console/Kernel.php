<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // كل يوم الساعة 12 بالليل
        $schedule->command('stories:cleanup')->dailyAt('00:00');
         // حذف الإحصائيات الأقدم من 24 ساعة
        $schedule->call(function () {
        \App\Models\DailyStat::where('created_at', '<', now()->subDay())->delete();
          })->hourly();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }







}

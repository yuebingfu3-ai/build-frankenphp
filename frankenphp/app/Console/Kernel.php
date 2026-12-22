<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
/**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
protected $commands = [
 
];

/**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
protected function schedule(Schedule $schedule)
{
 
}

/**
     * Register the commands for the application.
     *
     * @return void
     */
protected function commands()
{
$this->load(__DIR__."\x2f\x43\x6f\x6d\x6d\x61\x6e\x64\x73");

require base_path("\x72\x6f\x75\x74\x65\x73\x2f\x63\x6f\x6e\x73\x6f\x6c\x65\x2e\x70\x68\x70");
}
}

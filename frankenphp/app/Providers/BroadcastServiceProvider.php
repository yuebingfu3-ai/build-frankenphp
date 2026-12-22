<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
/**
     * Bootstrap any application services.
     *
     * @return void
     */
public function boot()
{
Broadcast::routes();

require base_path("\x72\x6f\x75\x74\x65\x73\x2f\x63\x68\x61\x6e\x6e\x65\x6c\x73\x2e\x70\x68\x70");
}
}

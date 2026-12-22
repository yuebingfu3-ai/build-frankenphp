<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
/**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
protected $namespace = "\x41\x70\x70\x5c\x48\x74\x74\x70\x5c\x43\x6f\x6e\x74\x72\x6f\x6c\x6c\x65\x72\x73";

/**
     * The path to the "home" route for your application.
     *
     * @var string
     */
public const HOME = "\x2f\x68\x6f\x6d\x65";

/**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
public function boot()
{
 

parent::boot();
}

/**
     * Define the routes for the application.
     *
     * @return void
     */
public function map()
{
$this->mapApiRoutes();

$this->mapWebRoutes();

 
}

/**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
protected function mapWebRoutes()
{
Route::middleware("\x77\x65\x62")
->namespace($this->namespace)
->group(base_path("\x72\x6f\x75\x74\x65\x73\x2f\x77\x65\x62\x2e\x70\x68\x70"));
}

/**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
protected function mapApiRoutes()
{
Route::prefix("\x61\x70\x69")
->middleware("\x61\x70\x69")
->namespace($this->namespace)
->group(base_path("\x72\x6f\x75\x74\x65\x73\x2f\x61\x70\x69\x2e\x70\x68\x70"));
}
}

<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
/**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
protected $middleware = [
\App\Http\Middleware\TrustProxies::class,
\Fruitcake\Cors\HandleCors::class,
\App\Http\Middleware\CheckForMaintenanceMode::class,
\Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
\App\Http\Middleware\TrimStrings::class,
\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
];

/**
     * The application's route middleware groups.
     *
     * @var array
     */
protected $middlewareGroups = [
"\x77\x65\x62" => [
\App\Http\Middleware\EncryptCookies::class,
\Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
\Illuminate\Session\Middleware\StartSession::class,
 
\Illuminate\View\Middleware\ShareErrorsFromSession::class,
\App\Http\Middleware\VerifyCsrfToken::class,
\Illuminate\Routing\Middleware\SubstituteBindings::class,
],

"\x61\x70\x69" => [
"\x74\x68\x72\x6f\x74\x74\x6c\x65\x3a\x36\x30\x2c\x31",
\Illuminate\Routing\Middleware\SubstituteBindings::class,
],
];

/**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
protected $routeMiddleware = [
"\x61\x75\x74\x68" => \App\Http\Middleware\Authenticate::class,
"\x61\x75\x74\x68\x2e\x62\x61\x73\x69\x63" => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
"\x62\x69\x6e\x64\x69\x6e\x67\x73" => \Illuminate\Routing\Middleware\SubstituteBindings::class,
"\x63\x61\x63\x68\x65\x2e\x68\x65\x61\x64\x65\x72\x73" => \Illuminate\Http\Middleware\SetCacheHeaders::class,
"\x63\x61\x6e" => \Illuminate\Auth\Middleware\Authorize::class,
"\x67\x75\x65\x73\x74" => \App\Http\Middleware\RedirectIfAuthenticated::class,
"\x70\x61\x73\x73\x77\x6f\x72\x64\x2e\x63\x6f\x6e\x66\x69\x72\x6d" => \Illuminate\Auth\Middleware\RequirePassword::class,
"\x73\x69\x67\x6e\x65\x64" => \Illuminate\Routing\Middleware\ValidateSignature::class,
"\x74\x68\x72\x6f\x74\x74\x6c\x65" => \Illuminate\Routing\Middleware\ThrottleRequests::class,
"\x76\x65\x72\x69\x66\x69\x65\x64" => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
];
}

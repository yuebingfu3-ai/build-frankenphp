<?php

 










$app = new Illuminate\Foundation\Application(
$_ENV["\x41\x50\x50\x5f\x42\x41\x53\x45\x5f\x50\x41\x54\x48"] ?? dirname(__DIR__)
);

 










$app->singleton(
Illuminate\Contracts\Http\Kernel::class,
App\Http\Kernel::class
);

$app->singleton(
Illuminate\Contracts\Console\Kernel::class,
App\Console\Kernel::class
);

$app->singleton(
Illuminate\Contracts\Debug\ExceptionHandler::class,
App\Exceptions\Handler::class
);

 










return $app;

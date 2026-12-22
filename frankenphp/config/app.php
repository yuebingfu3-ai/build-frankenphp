<?php

return [

 










"\x6e\x61\x6d\x65" => env("\x41\x50\x50\x5f\x4e\x41\x4d\x45", "\x4c\x61\x72\x61\x76\x65\x6c"),

 










"\x65\x6e\x76" => env("\x41\x50\x50\x5f\x45\x4e\x56", "\x70\x72\x6f\x64\x75\x63\x74\x69\x6f\x6e"),

 










"\x64\x65\x62\x75\x67" => (bool) env("\x41\x50\x50\x5f\x44\x45\x42\x55\x47", false),

 










"\x75\x72\x6c" => env("\x41\x50\x50\x5f\x55\x52\x4c", "\x68\x74\x74\x70\x3a\x2f\x2f\x6c\x6f\x63\x61\x6c\x68\x6f\x73\x74"),

"\x61\x73\x73\x65\x74\x5f\x75\x72\x6c" => env("\x41\x53\x53\x45\x54\x5f\x55\x52\x4c", null),

 










"\x74\x69\x6d\x65\x7a\x6f\x6e\x65" => "\x50\x52\x43",

 










"\x6c\x6f\x63\x61\x6c\x65" => "\x65\x6e",

 










"\x66\x61\x6c\x6c\x62\x61\x63\x6b\x5f\x6c\x6f\x63\x61\x6c\x65" => "\x65\x6e",

 










"\x66\x61\x6b\x65\x72\x5f\x6c\x6f\x63\x61\x6c\x65" => "\x65\x6e\x5f\x55\x53",

 










"\x6b\x65\x79" => env("\x41\x50\x50\x5f\x4b\x45\x59"),

"\x63\x69\x70\x68\x65\x72" => "\x41\x45\x53\x2d\x32\x35\x36\x2d\x43\x42\x43",

 










"\x70\x72\x6f\x76\x69\x64\x65\x72\x73" => [

 


Illuminate\Auth\AuthServiceProvider::class,
Illuminate\Broadcasting\BroadcastServiceProvider::class,
Illuminate\Bus\BusServiceProvider::class,
Illuminate\Cache\CacheServiceProvider::class,
Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
Illuminate\Cookie\CookieServiceProvider::class,
Illuminate\Database\DatabaseServiceProvider::class,
Illuminate\Encryption\EncryptionServiceProvider::class,
Illuminate\Filesystem\FilesystemServiceProvider::class,
Illuminate\Foundation\Providers\FoundationServiceProvider::class,
Illuminate\Hashing\HashServiceProvider::class,
Illuminate\Mail\MailServiceProvider::class,
Illuminate\Notifications\NotificationServiceProvider::class,
Illuminate\Pagination\PaginationServiceProvider::class,
Illuminate\Pipeline\PipelineServiceProvider::class,
Illuminate\Queue\QueueServiceProvider::class,
Illuminate\Redis\RedisServiceProvider::class,
Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
Illuminate\Session\SessionServiceProvider::class,
Illuminate\Translation\TranslationServiceProvider::class,
Illuminate\Validation\ValidationServiceProvider::class,
Illuminate\View\ViewServiceProvider::class,

 



 


App\Providers\AppServiceProvider::class,
App\Providers\AuthServiceProvider::class,
 
App\Providers\EventServiceProvider::class,
App\Providers\RouteServiceProvider::class,
Madnest\Madzipper\MadzipperServiceProvider::class
],

 










"\x61\x6c\x69\x61\x73\x65\x73" => [

"\x41\x70\x70" => Illuminate\Support\Facades\App::class,
"\x41\x72\x72" => Illuminate\Support\Arr::class,
"\x41\x72\x74\x69\x73\x61\x6e" => Illuminate\Support\Facades\Artisan::class,
"\x41\x75\x74\x68" => Illuminate\Support\Facades\Auth::class,
"\x42\x6c\x61\x64\x65" => Illuminate\Support\Facades\Blade::class,
"\x42\x72\x6f\x61\x64\x63\x61\x73\x74" => Illuminate\Support\Facades\Broadcast::class,
"\x42\x75\x73" => Illuminate\Support\Facades\Bus::class,
"\x43\x61\x63\x68\x65" => Illuminate\Support\Facades\Cache::class,
"\x43\x6f\x6e\x66\x69\x67" => Illuminate\Support\Facades\Config::class,
"\x43\x6f\x6f\x6b\x69\x65" => Illuminate\Support\Facades\Cookie::class,
"\x43\x72\x79\x70\x74" => Illuminate\Support\Facades\Crypt::class,
"\x44\x42" => Illuminate\Support\Facades\DB::class,
"\x45\x6c\x6f\x71\x75\x65\x6e\x74" => Illuminate\Database\Eloquent\Model::class,
"\x45\x76\x65\x6e\x74" => Illuminate\Support\Facades\Event::class,
"\x46\x69\x6c\x65" => Illuminate\Support\Facades\File::class,
"\x47\x61\x74\x65" => Illuminate\Support\Facades\Gate::class,
"\x48\x61\x73\x68" => Illuminate\Support\Facades\Hash::class,
"\x48\x74\x74\x70" => Illuminate\Support\Facades\Http::class,
"\x4c\x61\x6e\x67" => Illuminate\Support\Facades\Lang::class,
"\x4c\x6f\x67" => Illuminate\Support\Facades\Log::class,
"\x4d\x61\x69\x6c" => Illuminate\Support\Facades\Mail::class,
"\x4e\x6f\x74\x69\x66\x69\x63\x61\x74\x69\x6f\x6e" => Illuminate\Support\Facades\Notification::class,
"\x50\x61\x73\x73\x77\x6f\x72\x64" => Illuminate\Support\Facades\Password::class,
"\x51\x75\x65\x75\x65" => Illuminate\Support\Facades\Queue::class,
"\x52\x65\x64\x69\x72\x65\x63\x74" => Illuminate\Support\Facades\Redirect::class,
"\x52\x65\x64\x69\x73" => Illuminate\Support\Facades\Redis::class,
"\x52\x65\x71\x75\x65\x73\x74" => Illuminate\Support\Facades\Request::class,
"\x52\x65\x73\x70\x6f\x6e\x73\x65" => Illuminate\Support\Facades\Response::class,
"\x52\x6f\x75\x74\x65" => Illuminate\Support\Facades\Route::class,
"\x53\x63\x68\x65\x6d\x61" => Illuminate\Support\Facades\Schema::class,
"\x53\x65\x73\x73\x69\x6f\x6e" => Illuminate\Support\Facades\Session::class,
"\x53\x74\x6f\x72\x61\x67\x65" => Illuminate\Support\Facades\Storage::class,
"\x53\x74\x72" => Illuminate\Support\Str::class,
"\x55\x52\x4c" => Illuminate\Support\Facades\URL::class,
"\x56\x61\x6c\x69\x64\x61\x74\x6f\x72" => Illuminate\Support\Facades\Validator::class,
"\x56\x69\x65\x77" => Illuminate\Support\Facades\View::class,
"\x4d\x61\x64\x7a\x69\x70\x70\x65\x72" => Madnest\Madzipper\Madzipper::class
],

];

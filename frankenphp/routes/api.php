<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

 










Route::middleware("\x61\x75\x74\x68\x3a\x61\x70\x69")->get("\x2f\x75\x73\x65\x72", function (Request $request) {
return $request->user();
});

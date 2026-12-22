<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

class TrimStrings extends Middleware
{
/**
     * The names of the attributes that should not be trimmed.
     *
     * @var array
     */
protected $except = [
"\x70\x61\x73\x73\x77\x6f\x72\x64",
"\x70\x61\x73\x73\x77\x6f\x72\x64\x5f\x63\x6f\x6e\x66\x69\x72\x6d\x61\x74\x69\x6f\x6e",
];
}

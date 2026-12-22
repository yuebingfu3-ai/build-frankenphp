<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
use Notifiable;

/**
     * The attributes that are mass assignable.
     *
     * @var array
     */
protected $fillable = [
"\x6e\x61\x6d\x65", "\x65\x6d\x61\x69\x6c", "\x70\x61\x73\x73\x77\x6f\x72\x64",
];

/**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
protected $hidden = [
"\x70\x61\x73\x73\x77\x6f\x72\x64", "\x72\x65\x6d\x65\x6d\x62\x65\x72\x5f\x74\x6f\x6b\x65\x6e",
];

/**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
protected $casts = [
"\x65\x6d\x61\x69\x6c\x5f\x76\x65\x72\x69\x66\x69\x65\x64\x5f\x61\x74" => "\x64\x61\x74\x65\x74\x69\x6d\x65",
];
}

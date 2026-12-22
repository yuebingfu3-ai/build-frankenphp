<?php

use Illuminate\Support\Facades\Broadcast;

 










Broadcast::channel("\x41\x70\x70\x2e\x55\x73\x65\x72\x2e\x7b\x69\x64\x7d", function ($user, $id) {
return (int) $user->id === (int) $id;
});

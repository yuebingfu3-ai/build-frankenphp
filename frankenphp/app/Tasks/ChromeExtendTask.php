<?php
namespace App\Tasks;

@error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

use App\Module\Base;
use App\Module\Chat;
use DB;
use Hhxsv5\LaravelS\Swoole\Task\Task;

class ChromeExtendTask extends Task
{
private $username;

/**
     * ChromeExtendTask constructor.
     * @param $username
     */
public function __construct($username)
{
$this->username = $username;
}

public function handle()
{
$lists = Base::DBC2A(DB::table("\x77\x73")->select(["\x66\x64", "\x75\x73\x65\x72\x6e\x61\x6d\x65", "\x63\x68\x61\x6e\x6e\x65\x6c"])->where([
"\x75\x73\x65\x72\x6e\x61\x6d\x65" => $this->username,
"\x63\x68\x61\x6e\x6e\x65\x6c" => "\x63\x68\x72\x6f\x6d\x65\x45\x78\x74\x65\x6e\x64",
])->where([
["\x75\x70\x64\x61\x74\x65", "\x3e", time() - 600],
])->get());
if (count($lists) > 0) {
$unread = intval(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where("\x75\x73\x65\x72\x31", $this->username)->sum("\x75\x6e\x72\x65\x61\x64\x31"));
$unread+= intval(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where("\x75\x73\x65\x72\x32", $this->username)->sum("\x75\x6e\x72\x65\x61\x64\x32"));
 
$swoole = app("\x73\x77\x6f\x6f\x6c\x65");
foreach ($lists AS $item) {
$swoole->push($item["\x66\x64"], Chat::formatMsgSend([
"\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65" => "\x75\x6e\x72\x65\x61\x64",
"\x62\x6f\x64\x79" => [
"\x75\x6e\x72\x65\x61\x64" => $unread
],
]));
}
}
}
}

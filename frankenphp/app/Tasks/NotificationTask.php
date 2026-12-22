<?php
namespace App\Tasks;

@error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

use App\Module\Base;
use App\Module\Chat;
use App\Module\Umeng;
use App\Module\Users;
use Cache;
use DB;
use Hhxsv5\LaravelS\Swoole\Task\Task;

class NotificationTask extends Task
{
private $contentId;

/**
     * NotificationTask constructor.
     * @param int $contentId
     */
public function __construct($contentId)
{
$this->contentId = intval($contentId);
}

public function handle()
{
$row = Base::DBC2A(DB::table("\x63\x68\x61\x74\x5f\x6d\x73\x67")->where("\x69\x64", $this->contentId)->first());
if (empty($row)) {
return;
}
if ($row["\x72\x6f\x67\x65\x72"]) {
return;
}
 
$receive = $row["\x72\x65\x63\x65\x69\x76\x65"];
$username = $row["\x75\x73\x65\x72\x6e\x61\x6d\x65"];
$message = Base::string2array($row["\x6d\x65\x73\x73\x61\x67\x65"]);
$lists = Base::DBC2A(DB::table("\x75\x6d\x65\x6e\x67")->where("\x75\x73\x65\x72\x6e\x61\x6d\x65", $receive)->get());
foreach ($lists AS $item) {
Umeng::notification($item["\x70\x6c\x61\x74\x66\x6f\x72\x6d"], $item["\x74\x6f\x6b\x65\x6e"], Users::nickname($username), Chat::messageDesc($message), [
"\x6e\x6f\x74\x69\x66\x79\x54\x79\x70\x65" => "\x75\x73\x65\x72\x4d\x73\x67",
"\x63\x6f\x6e\x74\x65\x6e\x74\x49\x64" => $this->contentId,
"\x75\x73\x65\x72\x6e\x61\x6d\x65" => $username,
]);
Cache::forever("ws::immediatelyNotify-" . $receive, "yes");
}
}
}

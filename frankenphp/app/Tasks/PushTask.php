<?php
namespace App\Tasks;

use App\Module\Chat;
use Hhxsv5\LaravelS\Swoole\Task\Task;

class PushTask extends Task
{
private $lists;

/**
     * PushTask constructor.
     * @param array $lists      [fd, msg]
     */
public function __construct($lists)
{
$this->lists = $lists;
}

public function handle()
{
$swoole = app("\x73\x77\x6f\x6f\x6c\x65");
foreach ($this->lists AS $item) {
$swoole->push($item["\x66\x64"], Chat::formatMsgSend($item["\x6d\x73\x67"]));
}
}
}

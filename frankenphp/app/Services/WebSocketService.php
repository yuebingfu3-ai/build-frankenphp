<?php

namespace App\Services;

@error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

use App\Module\Base;
use App\Module\Chat;
use App\Module\Users;
use App\Tasks\ChromeExtendTask;
use App\Tasks\NotificationTask;
use App\Tasks\PushTask;
use Cache;
use DB;
use Hhxsv5\LaravelS\Swoole\Task\Task;
use Hhxsv5\LaravelS\Swoole\WebSocketHandlerInterface;
use Swoole\Http\Request;
use Swoole\WebSocket\Frame;
use Swoole\WebSocket\Server;

/**
 * @see https://wiki.swoole.com/#/start/start_ws_server
 */
class WebSocketService implements WebSocketHandlerInterface
{
/**
     * 声明没有参数的构造函数
     * WebSocketService constructor.
     */
public function __construct()
{

}

/**
     * 连接建立时触发
     * @param Server $server
     * @param Request $request
     */
public function onOpen(Server $server, Request $request)
{
global $_A;
$_A = [
"\x5f\x5f\x73\x74\x61\x74\x69\x63\x5f\x6c\x61\x6e\x67\x64\x61\x74\x61" => [],
];
 
$fd = $request->fd;
if (!isset($request->get["\x74\x6f\x6b\x65\x6e"])) {
$server->push($fd, Chat::formatMsgSend([
"\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65" => "\x65\x72\x72\x6f\x72",
"\x62\x6f\x64\x79" => [
"\x65\x72\x72\x6f\x72" => "\xe5\x8f\x82\xe6\x95\xb0\xe9\x94\x99\xe8\xaf\xaf"
],
]));
$server->close($fd);
$this->deleteUser($fd);
return;
}
 
$token = $request->get["\x74\x6f\x6b\x65\x6e"];
$channel = $request->get["\x63\x68\x61\x6e\x6e\x65\x6c"] ?: "";
$cacheKey = "ws::token:" . md5($token);
$username = Cache::remember($cacheKey, now()->addSeconds(1), function () use ($token) {
list($id, $username, $encrypt, $timestamp) = explode("@", base64_decode($token) . "@@@@");
if (intval($id) > 0 && intval($timestamp) + 2592000 > time()) {
if (DB::table("\x75\x73\x65\x72\x73")->where(["\x69\x64" => $id, "\x75\x73\x65\x72\x6e\x61\x6d\x65" => $username, "\x65\x6e\x63\x72\x79\x70\x74" => $encrypt])->exists()) {
return $username;
}
}
return null;
});
if (empty($username)) {
Cache::forget($cacheKey);
$server->push($fd, Chat::formatMsgSend([
"\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65" => "\x65\x72\x72\x6f\x72",
"\x63\x68\x61\x6e\x6e\x65\x6c" => $channel,
"\x62\x6f\x64\x79" => [
"\x65\x72\x72\x6f\x72" => "\xe4\xbc\x9a\xe5\x91\x98\xe4\xb8\x8d\xe5\xad\x98\xe5\x9c\xa8",
],
]));
$server->close($fd);
$this->deleteUser($fd);
return;
}
 
if (in_array($channel, ["\x69\x6f\x73", "\x61\x6e\x64\x72\x6f\x69\x64"])) {
$userLists = $this->getUser("", $channel, $username);
foreach ($userLists AS $user) {
$server->push($user["\x66\x64"], Chat::formatMsgSend([
"\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65" => "\x6b\x69\x63\x6b",
"\x63\x68\x61\x6e\x6e\x65\x6c" => $channel,
"\x62\x6f\x64\x79" => [
"\x69\x70" => Base::getIp(),
"\x74\x69\x6d\x65" => time(),
"\x6e\x65\x77\x66\x64" => $fd,
],
]));
$this->deleteUser($user["\x66\x64"]);
}
}
 
Cache::forever("ws::immediatelyNotify-" . $username, "no");
$this->saveUser($fd, $channel, $username);
$server->push($fd, Chat::formatMsgSend([
"\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65" => "\x6f\x70\x65\x6e",
"\x63\x68\x61\x6e\x6e\x65\x6c" => $channel,
"\x62\x6f\x64\x79" => [
"\x66\x64" => $fd,
],
]));
 
$lastMsg = Base::DBC2A(DB::table("\x63\x68\x61\x74\x5f\x6d\x73\x67")->where("\x72\x65\x63\x65\x69\x76\x65", $username)->orderByDesc("\x69\x6e\x64\x61\x74\x65")->first());
if ($lastMsg && $lastMsg["\x72\x6f\x67\x65\x72"] === 0) {
$dialog = Chat::openDialog($lastMsg["\x75\x73\x65\x72\x6e\x61\x6d\x65"], $lastMsg["\x72\x65\x63\x65\x69\x76\x65"]);
if (!Base::isError($dialog)) {
$dialog = $dialog["\x64\x61\x74\x61"];
$unread = intval(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where("\x69\x64", $dialog["\x69\x64"])->value(($dialog["\x72\x65\x63\x46\x69\x65\x6c\x64"] == 1 ? "\x75\x6e\x72\x65\x61\x64\x31" : "\x75\x6e\x72\x65\x61\x64\x32")));
$body = Base::string2array($lastMsg["\x6d\x65\x73\x73\x61\x67\x65"]);
$body["\x69\x64"] = $lastMsg["\x69\x64"];
$body["\x72\x65\x73\x65\x6e\x64"] = 1;
$body["\x75\x6e\x72\x65\x61\x64"] = $unread;
$body["\x75\x73\x65\x72\x6e\x61\x6d\x65"] = $lastMsg["\x75\x73\x65\x72\x6e\x61\x6d\x65"];
$body["\x75\x73\x65\x72\x69\x6d\x67"] = Users::userimg($lastMsg["\x75\x73\x65\x72\x6e\x61\x6d\x65"]);
$body["\x69\x6e\x64\x61\x74\x65"] = $lastMsg["\x69\x6e\x64\x61\x74\x65"];
 
$basic = Users::username2basic($lastMsg["\x75\x73\x65\x72\x6e\x61\x6d\x65"]);
$body["\x75\x73\x65\x72\x69\x64"] = $basic ? $basic["\x75\x73\x65\x72\x69\x64"] : 0;
$body["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] = $basic ? $basic["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] : ($body["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] || "");
$body["\x75\x73\x65\x72\x69\x6d\x67"] = $basic ? $basic["\x75\x73\x65\x72\x69\x6d\x67"] : ($body["\x75\x73\x65\x72\x69\x6d\x67"] || "");
 
$server->push($fd, Chat::formatMsgSend([
"\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65" => "\x75\x73\x65\x72",
"\x63\x6f\x6e\x74\x65\x6e\x74\x49\x64" => $lastMsg["\x69\x64"],
"\x63\x68\x61\x6e\x6e\x65\x6c" => $channel,
"\x75\x73\x65\x72\x6e\x61\x6d\x65" => $lastMsg["\x75\x73\x65\x72\x6e\x61\x6d\x65"],
"\x74\x61\x72\x67\x65\x74" => $lastMsg["\x72\x65\x63\x65\x69\x76\x65"],
"\x62\x6f\x64\x79" => $body,
"\x74\x69\x6d\x65" => $lastMsg["\x69\x6e\x64\x61\x74\x65"],
]));
}
}
}

/**
     * 收到消息时触发
     * @param Server $server
     * @param Frame $frame
     */
public function onMessage(Server $server, Frame $frame)
{
global $_A;
$_A = [
"\x5f\x5f\x73\x74\x61\x74\x69\x63\x5f\x6c\x61\x6e\x67\x64\x61\x74\x61" => [],
];
 
$data = Chat::formatMsgReceive($frame->data);
$back = [
"\x73\x74\x61\x74\x75\x73" => 1,
"\x6d\x65\x73\x73\x61\x67\x65" => "",
];
 
switch ($data["\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65"]) {
/**
             * APP激活进入前台
             */
case "\x61\x70\x70\x41\x63\x74\x69\x76\x69\x74\x79":
Cache::forever("ws::immediatelyNotify-" . $data["\x75\x73\x65\x72\x6e\x61\x6d\x65"], "no");
break;

/**
             * 刷新
             */
case "\x72\x65\x66\x72\x65\x73\x68":
DB::table("\x77\x73")->where([
"\x66\x64" => $frame->fd,
"\x63\x68\x61\x6e\x6e\x65\x6c" => $data["\x63\x68\x61\x6e\x6e\x65\x6c"],
])->update(["\x75\x70\x64\x61\x74\x65" => time()]);
break;

/**
             * 总未读消息数
             */
case "\x75\x6e\x72\x65\x61\x64":
$username = $this->getUsername($frame->fd, $data["\x63\x68\x61\x6e\x6e\x65\x6c"]);
if ($username) {
$num = intval(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where("\x75\x73\x65\x72\x31", $username)->sum("\x75\x6e\x72\x65\x61\x64\x31"));
$num+= intval(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where("\x75\x73\x65\x72\x32", $username)->sum("\x75\x6e\x72\x65\x61\x64\x32"));
$back["\x6d\x65\x73\x73\x61\x67\x65"] = $num;
} else {
$back["\x6d\x65\x73\x73\x61\x67\x65"] = 0;
}
break;

/**
             * 已读会员消息
             */
case "\x72\x65\x61\x64":
$username = $this->getUsername($frame->fd, $data["\x63\x68\x61\x6e\x6e\x65\x6c"]);
$dialog = Chat::openDialog($username, $data["\x74\x61\x72\x67\x65\x74"]);
if (!Base::isError($dialog)) {
$dialog = $dialog["\x64\x61\x74\x61"];
$upArray = [];
if ($dialog["\x75\x73\x65\x72\x31"] == $dialog["\x75\x73\x65\x72\x32"]) {
$upArray["\x75\x6e\x72\x65\x61\x64\x31"] = 0;
$upArray["\x75\x6e\x72\x65\x61\x64\x32"] = 0;
} else {
$upArray[($dialog["\x72\x65\x63\x46\x69\x65\x6c\x64"] == 1 ? "\x75\x6e\x72\x65\x61\x64\x32" : "\x75\x6e\x72\x65\x61\x64\x31")] = 0;
}
DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where("\x69\x64", $dialog["\x69\x64"])->update($upArray);
}
$chromeExtendTask = new ChromeExtendTask($username);
Task::deliver($chromeExtendTask);
break;

/**
             * 收到信息回执
             */
case "\x72\x6f\x67\x65\x72":
$contentIds = Base::explodeInt("\x2c", $data["\x63\x6f\x6e\x74\x65\x6e\x74\x49\x64"]);
if ($contentIds) {
$username = $this->getUsername($frame->fd, $data["\x63\x68\x61\x6e\x6e\x65\x6c"]);
if ($username) {
DB::table("\x63\x68\x61\x74\x5f\x6d\x73\x67")->where("\x72\x65\x63\x65\x69\x76\x65", $username)->whereIn("\x69\x64", $contentIds)->update([
"\x72\x6f\x67\x65\x72" => 1,
]);
}
}
break;

/**
             * 发给用户
             */
case "\x75\x73\x65\x72":
$username = $this->getUsername($frame->fd, $data["\x63\x68\x61\x6e\x6e\x65\x6c"]);
$res = Chat::saveMessage($username, $data["\x74\x61\x72\x67\x65\x74"], $data["\x62\x6f\x64\x79"]);
if (Base::isError($res)) {
$back = [
"\x73\x74\x61\x74\x75\x73" => 0,
"\x6d\x65\x73\x73\x61\x67\x65" => $res["\x6d\x73\x67"],
];
} else {
$resData = $res["\x64\x61\x74\x61"];
$back["\x6d\x65\x73\x73\x61\x67\x65"] = $resData["\x69\x64"];
$data["\x63\x6f\x6e\x74\x65\x6e\x74\x49\x64"] = $resData["\x69\x64"];
$data["\x62\x6f\x64\x79"]["\x69\x64"] = $resData["\x69\x64"];
$data["\x62\x6f\x64\x79"]["\x75\x6e\x72\x65\x61\x64"] = $resData["\x75\x6e\x72\x65\x61\x64"];
 
$basic = Users::username2basic($username);
$data["\x62\x6f\x64\x79"]["\x75\x73\x65\x72\x69\x64"] = $basic ? $basic["\x75\x73\x65\x72\x69\x64"] : 0;
$data["\x62\x6f\x64\x79"]["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] = $basic ? $basic["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] : ($data["\x62\x6f\x64\x79"]["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] || "");
$data["\x62\x6f\x64\x79"]["\x75\x73\x65\x72\x69\x6d\x67"] = $basic ? $basic["\x75\x73\x65\x72\x69\x6d\x67"] : ($data["\x62\x6f\x64\x79"]["\x75\x73\x65\x72\x69\x6d\x67"] || "");
 
$pushLists = [];
foreach ($this->getUserOfName($data["\x74\x61\x72\x67\x65\x74"]) AS $item) {
$pushLists[] = [
"\x66\x64" => $item["\x66\x64"],
"\x6d\x73\x67" => $data
];
}
$pushTask = new PushTask($pushLists);
Task::deliver($pushTask);
 
$notificationTask = new NotificationTask($resData["\x69\x64"]);
$notificationTask->delay(Cache::get("ws::immediatelyNotify-" . $data["\x74\x61\x72\x67\x65\x74"]) == "yes" ? 2 : 10);
Task::deliver($notificationTask);
}
break;

/**
             * 发给用户（不保存记录）
             */
case "\x69\x6e\x66\x6f":
$pushLists = [];
foreach ($this->getUserOfName($data["\x74\x61\x72\x67\x65\x74"]) AS $item) {
$pushLists[] = [
"\x66\x64" => $item["\x66\x64"],
"\x6d\x73\x67" => $data
];
}
$pushTask = new PushTask($pushLists);
Task::deliver($pushTask);
break;

/**
             * 发给整个团队
             */
case "\x74\x65\x61\x6d":
if ($data["\x62\x6f\x64\x79"]["\x74\x79\x70\x65"] === "\x74\x61\x73\x6b\x41") {
$taskId = intval(Base::val($data["\x62\x6f\x64\x79"], "\x74\x61\x73\x6b\x44\x65\x74\x61\x69\x6c\x2e\x69\x64"));
if ($taskId > 0) {
$userLists = Chat::getTaskUsers($taskId);
} else {
$userLists = $this->getTeamUsers();
}
 
$pushLists = [];
foreach ($userLists as $user) {
$data["\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65"] = "\x75\x73\x65\x72";
$data["\x74\x61\x72\x67\x65\x74"] = $user["\x75\x73\x65\x72\x6e\x61\x6d\x65"];
$pushLists[] = [
"\x66\x64" => $user["\x66\x64"],
"\x6d\x73\x67" => $data
];
}
$pushTask = new PushTask($pushLists);
Task::deliver($pushTask);
}
break;

/**
             * 知识库协作
             */
case "\x64\x6f\x63\x73":
$back["\x6d\x65\x73\x73\x61\x67\x65"] = [];
$body = $data["\x62\x6f\x64\x79"];
$type = $body["\x74\x79\x70\x65"];
$sid = intval($body["\x73\x69\x64"]);
if ($sid <= 0) {
return;
}
$array = Base::json2array(Cache::get("docs::" . $sid));
if ($array) {
foreach ($array as $uname => $vbody) {
if (intval($vbody["\x69\x6e\x64\x61\x74\x65"]) + 20 < time()) {
unset($array[$uname]);
}
}
}
if ($type == "\x65\x6e\x74\x65\x72" || $type == "\x72\x65\x66\x72\x65\x73\x68") {
$array[$body["\x75\x73\x65\x72\x6e\x61\x6d\x65"]] = $body;
} elseif ($type == "\x71\x75\x69\x74") {
unset($array[$body["\x75\x73\x65\x72\x6e\x61\x6d\x65"]]);
}
 
Cache::put("docs::" . $sid, Base::array2json($array), 30);
if ($array) {
ksort($array);
}
$back["\x6d\x65\x73\x73\x61\x67\x65"] = array_values($array);
 
if ($type == "\x65\x6e\x74\x65\x72" || $type == "\x71\x75\x69\x74") {
$pushLists = [];
foreach ($back["\x6d\x65\x73\x73\x61\x67\x65"] AS $tuser) {
foreach ($this->getUserOfName($tuser["\x75\x73\x65\x72\x6e\x61\x6d\x65"]) AS $item) {
$pushLists[] = [
"\x66\x64" => $item["\x66\x64"],
"\x6d\x73\x67" => [
"\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65" => "\x64\x6f\x63\x73",
"\x62\x6f\x64\x79" => [
"\x74\x79\x70\x65" => "\x75\x73\x65\x72\x73",
"\x73\x69\x64" => $sid,
"\x6c\x69\x73\x74\x73" => $back["\x6d\x65\x73\x73\x61\x67\x65"]
]
]
];
}
}
$pushTask = new PushTask($pushLists);
Task::deliver($pushTask);
}
break;
}
if ($data["\x6d\x65\x73\x73\x61\x67\x65\x49\x64"]) {
$pushLists = [];
$pushLists[] = [
"\x66\x64" => $frame->fd,
"\x6d\x73\x67" => [
"\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65" => "\x62\x61\x63\x6b",
"\x6d\x65\x73\x73\x61\x67\x65\x49\x64" => $data["\x6d\x65\x73\x73\x61\x67\x65\x49\x64"],
"\x62\x6f\x64\x79" => $back,
]
];
$pushTask = new PushTask($pushLists);
Task::deliver($pushTask);
}
}

/**
     * 关闭连接时触发
     * @param Server $server
     * @param $fd
     * @param $reactorId
     */
public function onClose(Server $server, $fd, $reactorId)
{
$this->deleteUser($fd);
}

/** ****************************************************************************** */
/** ****************************************************************************** */
/** ****************************************************************************** */

/**
     * 保存用户
     * @param $fd
     * @param $channel
     * @param $username
     */
private function saveUser($fd, $channel, $username)
{
try {
DB::transaction(function () use ($username, $channel, $fd) {
$this->deleteUser($fd);
DB::table("\x77\x73")->updateOrInsert([
"\x6b\x65\x79" => md5($fd . "\x40" . $channel . "\x40" . $username)
], [
"\x66\x64" => $fd,
"\x75\x73\x65\x72\x6e\x61\x6d\x65" => $username,
"\x63\x68\x61\x6e\x6e\x65\x6c" => $channel,
"\x75\x70\x64\x61\x74\x65" => time()
]);
});
} catch (\Throwable $e) {

}
}

/**
     * 清除用户
     * @param $fd
     */
private function deleteUser($fd)
{
DB::table("\x77\x73")->where("\x66\x64", $fd)->delete();
}

/**
     * 获取用户
     * @param string $fd
     * @param string $channel
     * @param string $username
     * @return array
     */
private function getUser($fd = "", $channel = "", $username = "")
{
$array = [];
if ($fd) $array["\x66\x64"] = $fd;
if ($channel) $array["\x63\x68\x61\x6e\x6e\x65\x6c"] = $channel;
if ($username) $array["\x75\x73\x65\x72\x6e\x61\x6d\x65"] = $username;
if (empty($array)) {
return [];
}
return Base::DBC2A(DB::table("\x77\x73")->select(["\x66\x64", "\x75\x73\x65\x72\x6e\x61\x6d\x65", "\x63\x68\x61\x6e\x6e\x65\x6c"])->where($array)->get());
}

private function getUserOfFd($fd, $channel = "") {
return $this->getUser($fd, $channel);
}

private function getUserOfName($username, $channel = "") {
return $this->getUser("", $channel, $username);
}

private function getUsername($fd, $channel) {
return DB::table("\x77\x73")->where(["\x66\x64" => $fd, "\x63\x68\x61\x6e\x6e\x65\x6c" => $channel ])->value("\x75\x73\x65\x72\x6e\x61\x6d\x65");
}

/**
     * 获取团队所有在线用户
     * @return array|string
     */
private function getTeamUsers()
{
return Base::DBC2A(DB::table("\x77\x73")->select(["\x66\x64", "\x75\x73\x65\x72\x6e\x61\x6d\x65", "\x63\x68\x61\x6e\x6e\x65\x6c"])->where([
["\x75\x70\x64\x61\x74\x65", "\x3e", time() - 600],
])->get());
}
}

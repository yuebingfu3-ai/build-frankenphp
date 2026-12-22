<?php

namespace App\Module;

use Cache;
use DB;

/**
 * Class Chat
 * @package App\Module
 */
class Chat
{
/**
     * 打开对话（创建对话）
     * @param string $username      发送者用户名
     * @param string $receive       接受者用户名
     * @param bool $forceRefresh    是否强制刷新缓存
     * @return mixed
     */
public static function openDialog($username, $receive, $forceRefresh = false)
{
if (!$username || !$receive) {
return Base::retError("\xe5\x8f\x82\xe6\x95\xb0\xe9\x94\x99\xe8\xaf\xaf\xef\xbc\x81");
}
$cacheKey = $username . "@" . $receive;
if ($forceRefresh === true) {
Cache::forget($cacheKey);
}
$result = Cache::remember($cacheKey, now()->addMinutes(10), function() use ($receive, $username) {
$row = Base::DBC2A(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where([
"\x75\x73\x65\x72\x31" => $username,
"\x75\x73\x65\x72\x32" => $receive,
])->first());
if ($row) {
$row["\x72\x65\x63\x46\x69\x65\x6c\x64"] = 2;  
return Base::retSuccess("\x61\x6c\x72\x65\x61\x64\x79\x31", $row);
}
$row = Base::DBC2A(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where([
"\x75\x73\x65\x72\x31" => $receive,
"\x75\x73\x65\x72\x32" => $username,
])->first());
if ($row) {
$row["\x72\x65\x63\x46\x69\x65\x6c\x64"] = 1;
return Base::retSuccess("\x61\x6c\x72\x65\x61\x64\x79\x32", $row);
}
 
DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->insert([
"\x75\x73\x65\x72\x31" => $username,
"\x75\x73\x65\x72\x32" => $receive,
"\x69\x6e\x64\x61\x74\x65" => Base::time()
]);
$row = Base::DBC2A(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where([
"\x75\x73\x65\x72\x31" => $username,
"\x75\x73\x65\x72\x32" => $receive,
])->first());
if ($row) {
$row["\x72\x65\x63\x46\x69\x65\x6c\x64"] = 2;
return Base::retSuccess("\x73\x75\x63\x63\x65\x73\x73", $row);
}
 
return Base::retError("\xe7\xb3\xbb\xe7\xbb\x9f\xe7\xb9\x81\xe5\xbf\x99\xef\xbc\x8c\xe8\xaf\xb7\xe7\xa8\x8d\xe5\x90\x8e\xe5\x86\x8d\xe8\xaf\x95\xef\xbc\x81");
});
if (Base::isError($result)) {
Cache::forget($cacheKey);
}
return $result;
}

/**
     * 删除对话缓存
     * @param $username
     * @param $receive
     * @return bool
     */
public static function forgetDialog($username, $receive)
{
if (!$username || !$receive) {
return false;
}
Cache::forget($username . "@" . $receive);
Cache::forget($receive . "@" . $username);
return true;
}

/**
     * 保存对话消息
     * @param string $username      发送者用户名
     * @param string $receive       接受者用户名
     * @param array $message
     * @return mixed
     */
public static function saveMessage($username, $receive, $message)
{
$dialog = self::openDialog($username, $receive);
if (Base::isError($dialog)) {
return $dialog;
} else {
$dialog = $dialog["\x64\x61\x74\x61"];
}
 
$indate = abs($message["\x69\x6e\x64\x61\x74\x65"] - time()) > 60 ? time() : $message["\x69\x6e\x64\x61\x74\x65"];
if (isset($message["\x69\x64"])) unset($message["\x69\x64"]);
if (isset($message["\x75\x73\x65\x72\x6e\x61\x6d\x65"])) unset($message["\x75\x73\x65\x72\x6e\x61\x6d\x65"]);
if (isset($message["\x75\x73\x65\x72\x69\x6d\x67"])) unset($message["\x75\x73\x65\x72\x69\x6d\x67"]);
if (isset($message["\x69\x6e\x64\x61\x74\x65"])) unset($message["\x69\x6e\x64\x61\x74\x65"]);
if (isset($message["\x72\x65\x70\x6c\x61\x63\x65\x49\x64"])) unset($message["\x72\x65\x70\x6c\x61\x63\x65\x49\x64"]);
$inArray = [
"\x64\x69\x64" => $dialog["\x69\x64"],
"\x75\x73\x65\x72\x6e\x61\x6d\x65" => $username,
"\x72\x65\x63\x65\x69\x76\x65" => $receive,
"\x6d\x65\x73\x73\x61\x67\x65" => Base::array2string($message),
"\x69\x6e\x64\x61\x74\x65" => $indate
];
 
if (mb_strlen($message["\x74\x65\x78\x74"]) > 20000) {
return Base::retError("发送内容长度已超出最大限制！");
}
$field = ($dialog["\x72\x65\x63\x46\x69\x65\x6c\x64"] == 1 ? "\x75\x6e\x72\x65\x61\x64\x31" : "\x75\x6e\x72\x65\x61\x64\x32");
$unread = intval(DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where("\x69\x64", $dialog["\x69\x64"])->value($field));
$lastText = self::messageDesc($message);
if ($lastText) {
$upArray = [];
if ($username != $receive) {
$upArray = Base::DBUP([
$field => 1,
]);
$unread += 1;
}
$upArray["\x6c\x61\x73\x74\x74\x65\x78\x74"] = mb_substr($lastText, 0, 100);
$upArray["\x6c\x61\x73\x74\x64\x61\x74\x65"] = $indate;
if ($dialog["\x64\x65\x6c\x31"]) {
$upArray["\x64\x65\x6c\x31"] = 0;
}
if ($dialog["\x64\x65\x6c\x32"]) {
$upArray["\x64\x65\x6c\x32"] = 0;
}
DB::table("\x63\x68\x61\x74\x5f\x64\x69\x61\x6c\x6f\x67")->where("\x69\x64", $dialog["\x69\x64"])->update($upArray);
if ($dialog["\x64\x65\x6c\x31"] || $dialog["\x64\x65\x6c\x32"]) {
Chat::forgetDialog($dialog["\x75\x73\x65\x72\x31"], $dialog["\x75\x73\x65\x72\x32"]);
}
}
$inArray["\x69\x64"] = DB::table("\x63\x68\x61\x74\x5f\x6d\x73\x67")->insertGetId($inArray);
$inArray["\x6d\x65\x73\x73\x61\x67\x65"] = $message;
$inArray["\x75\x6e\x72\x65\x61\x64"] = $unread;
 
return Base::retSuccess("\x73\x75\x63\x63\x65\x73\x73", $inArray);
}

/**
     * 格式化信息（来自接收）
     * @param $data
     * @return array
     */
public static function formatMsgReceive($data) {
return self::formatMsgData(Base::json2array($data));
}

/**
     * 格式化信息（用于发送）
     * @param $array
     * @return string
     */
public static function formatMsgSend($array) {
return Base::array2json(self::formatMsgData($array));
}

/**
     * 格式化信息
     * @param array $array
     * @return array
     */
public static function formatMsgData($array = []) {
if (!is_array($array)) {
$array = [];
}
 
 
if (!isset($array["\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65"])) $array["\x6d\x65\x73\x73\x61\x67\x65\x54\x79\x70\x65"] = "";  
if (!isset($array["\x6d\x65\x73\x73\x61\x67\x65\x49\x64"])) $array["\x6d\x65\x73\x73\x61\x67\x65\x49\x64"] = "";  
if (!isset($array["\x63\x6f\x6e\x74\x65\x6e\x74\x49\x64"])) $array["\x63\x6f\x6e\x74\x65\x6e\x74\x49\x64"] = 0;  
if (!isset($array["\x63\x68\x61\x6e\x6e\x65\x6c"])) $array["\x63\x68\x61\x6e\x6e\x65\x6c"] = "";  
if (!isset($array["\x75\x73\x65\x72\x6e\x61\x6d\x65"])) $array["\x75\x73\x65\x72\x6e\x61\x6d\x65"] = "";  
if (!isset($array["\x74\x61\x72\x67\x65\x74"])) $array["\x74\x61\x72\x67\x65\x74"] = null;  
if (!isset($array["\x62\x6f\x64\x79"])) $array["\x62\x6f\x64\x79"] = [];  
if (!isset($array["\x74\x69\x6d\x65"])) $array["\x74\x69\x6d\x65"] = time();  
 
$array["\x63\x6f\x6e\x74\x65\x6e\x74\x49\x64"] = intval($array["\x63\x6f\x6e\x74\x65\x6e\x74\x49\x64"]);
if (!is_array($array["\x62\x6f\x64\x79"]) || empty($array["\x62\x6f\x64\x79"])) $array["\x62\x6f\x64\x79"] = ["\x5f" => time()];
return $array;
}

/**
     * 获取跟任务有关系的（在线）用户（关注的、在项目里的、负责人、创建者）
     * @param $taskId
     * @return array
     */
public static function getTaskUsers($taskId)
{
$tmpLists = Project::taskSomeUsers($taskId);
if (empty($tmpLists)) {
return [];
}
 
return Base::DBC2A(DB::table("\x77\x73")->select(["\x66\x64", "\x75\x73\x65\x72\x6e\x61\x6d\x65", "\x63\x68\x61\x6e\x6e\x65\x6c"])->where([
["\x75\x70\x64\x61\x74\x65", "\x3e", time() - 600],
])->whereIn("\x75\x73\x65\x72\x6e\x61\x6d\x65", array_values(array_unique($tmpLists)))->get());
}

/**
     * 获取消息简述
     * @param array $message
     * @return mixed|string
     */
public static function messageDesc($message)
{
switch ($message["\x74\x79\x70\x65"]) {
case "\x74\x65\x78\x74":
$lastText = $message["\x74\x65\x78\x74"];
break;
case "\x69\x6d\x61\x67\x65":
$lastText = "\x5b\xe5\x9b\xbe\xe7\x89\x87\x5d";
break;
case "\x66\x69\x6c\x65":
$lastText = "\x5b\xe6\x96\x87\xe4\xbb\xb6\x5d";
break;
case "\x74\x61\x73\x6b\x42":
$lastText = $message["\x74\x65\x78\x74"] . " [来自关注任务]";
break;
case "\x72\x65\x70\x6f\x72\x74":
$lastText = $message["\x74\x65\x78\x74"] . " [来自工作报告]";
break;
case "\x76\x69\x64\x65\x6f":
$lastText = "\x5b\xe8\xa7\x86\xe9\xa2\x91\xe9\x80\x9a\xe8\xaf\x9d\x5d";
break;
case "\x76\x6f\x69\x63\x65":
$lastText = "\x5b\xe8\xaf\xad\xe9\x9f\xb3\xe9\x80\x9a\xe8\xaf\x9d\x5d";
break;
default:
$lastText = "\x5b\xe6\x9c\xaa\xe7\x9f\xa5\xe7\xb1\xbb\xe5\x9e\x8b\x5d";
break;
}
return $lastText;
}
}

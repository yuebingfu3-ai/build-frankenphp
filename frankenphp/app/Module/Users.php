<?php

namespace App\Module;

use App\Model\DBCache;
use DB;
use Request;
use Session;

/**
 * Class Users
 * @package App\Module
 */
class Users
{
/**
     * 注册会员
     * @param $username
     * @param $userpass
     * @param array $other
     * @return array
     */
public static function reg($username, $userpass, $other = [])
{
 
if (strlen($username) < 2) {
return Base::retError("\xe7\x94\xa8\xe6\x88\xb7\xe5\x90\x8d\xe4\xb8\x8d\xe5\x8f\xaf\xe4\xbb\xa5\xe5\xb0\x91\xe4\xba\x8e\x32\xe4\xb8\xaa\xe5\xad\x97\xe7\xac\xa6\xef\xbc\x81");
} elseif (strlen($username) > 16) {
return Base::retError("\xe7\x94\xa8\xe6\x88\xb7\xe5\x90\x8d\xe6\x9c\x80\xe5\xa4\x9a\xe5\x8f\xaa\xe8\x83\xbd\xe8\xae\xbe\xe7\xbd\xae\x31\x36\xe4\xb8\xaa\xe5\xad\x97\xe7\xac\xa6\xef\xbc\x81");
}
if (!preg_match("\x2f\x5e\x5b\x41\x2d\x5a\x61\x2d\x7a\x30\x2d\x39\x5f\x5c\x78\x7b\x34\x65\x30\x30\x7d\x2d\x5c\x78\x7b\x39\x66\x61\x35\x7d\x5d\x2b\x24\x2f\x75", $username)) {
return Base::retError("\xe7\x94\xa8\xe6\x88\xb7\xe5\x90\x8d\xe7\x94\xb1\x32\x2d\x31\x36\xe4\xbd\x8d\xe6\x95\xb0\xe5\xad\x97\xe6\x88\x96\xe5\xad\x97\xe6\xaf\x8d\xe3\x80\x81\xe6\xb1\x89\xe5\xad\x97\xe3\x80\x81\xe4\xb8\x8b\xe5\x88\x92\xe7\xba\xbf\xe7\xbb\x84\xe6\x88\x90\xef\xbc\x81");
}
if (Users::username2id($username) > 0) {
return Base::retError("\xe7\x94\xa8\xe6\x88\xb7\xe5\x90\x8d\xe5\xb7\xb2\xe5\xad\x98\xe5\x9c\xa8\xef\xbc\x81");
}
 
if (strlen($userpass) < 6) {
return Base::retError("\xe5\xaf\x86\xe7\xa0\x81\xe8\xae\xbe\xe7\xbd\xae\xe4\xb8\x8d\xe8\x83\xbd\xe5\xb0\x8f\xe4\xba\x8e\x36\xe4\xbd\x8d\xe6\x95\xb0\xef\xbc\x81");
} elseif (strlen($userpass) > 32) {
return Base::retError("\xe5\xaf\x86\xe7\xa0\x81\xe6\x9c\x80\xe5\xa4\x9a\xe5\x8f\xaa\xe8\x83\xbd\xe8\xae\xbe\xe7\xbd\xae\x33\x32\xe4\xbd\x8d\xe6\x95\xb0\xef\xbc\x81");
}
 
$encrypt = Base::generatePassword(6);
$inArray = [
"\x65\x6e\x63\x72\x79\x70\x74" => $encrypt,
"\x75\x73\x65\x72\x6e\x61\x6d\x65" => $username,
"\x75\x73\x65\x72\x70\x61\x73\x73" => Base::md52($userpass, $encrypt),
"\x72\x65\x67\x69\x70" => Base::getIp(),
"\x72\x65\x67\x64\x61\x74\x65" => Base::time()
];
if ($other) {
$inArray = array_merge($inArray, $other);
}
DB::table("\x75\x73\x65\x72\x73")->insert($inArray);
$user = Base::DBC2A(DB::table("\x75\x73\x65\x72\x73")->where("\x75\x73\x65\x72\x6e\x61\x6d\x65", $username)->first());
if (empty($user)) {
return Base::retError("\xe6\xb3\xa8\xe5\x86\x8c\xe5\xa4\xb1\xe8\xb4\xa5\xef\xbc\x8c\xe8\xaf\xb7\xe7\xa8\x8d\xe5\x90\x8e\xe5\x86\x8d\xe8\xaf\x95\xe3\x80\x82");
}
Users::AZUpdate($user["\x69\x64"]);
return Base::retSuccess("\x73\x75\x63\x63\x65\x73\x73", $user);
}

/**
     * 临时身份标识
     * @param int $length
     * @return mixed|string
     */
public static function tmpID($length = 8)
{
if (strlen(Request::input("tmpid")) == $length) {
return Request::input("tmpid");
}
$tmpID = Session::get("\x75\x73\x65\x72\x3a\x3a\x74\x6d\x70\x49\x44");
if (strlen($tmpID) != $length) {
$tmpID = Base::generatePassword($length);
Session::put("\x75\x73\x65\x72\x3a\x3a\x74\x6d\x70\x49\x44", $tmpID);
}
return $tmpID;
}

/**
     * id获取用户名
     * @param $id
     * @return mixed
     */
public static function id2username($id) {
return DB::table("\x75\x73\x65\x72\x73")->where("\x69\x64", intval($id))->value("\x75\x73\x65\x72\x6e\x61\x6d\x65");
}

/**
     * 用户名获取id
     * @param $username
     * @return mixed
     */
public static function username2id($username) {
return intval(DB::table("\x75\x73\x65\x72\x73")->where("\x75\x73\x65\x72\x6e\x61\x6d\x65", $username)->value("\x69\x64"));
}

/**
     * token获取会员ID
     * @return int
     */
public static function token2userid()
{
$authorization = Base::getToken();
$id = 0;
if ($authorization) {
list($id, $username, $encrypt, $timestamp) = explode("@", base64_decode($authorization) . "@@@@");
}
return intval($id);
}

/**
     * token获取会员手机号
     * @return int
     */
public static function token2username()
{
$authorization = Base::getToken();
$username = "";
if ($authorization) {
list($id, $username, $encrypt, $timestamp) = explode("@", base64_decode($authorization) . "@@@@");
}
return Base::isMobile($username) ? $username : "";
}

/**
     * token获取encrypt
     * @return mixed|string
     */
public static function token2encrypt()
{
$authorization = Base::getToken();
$encrypt = "";
if ($authorization) {
list($id, $username, $encrypt, $timestamp) = explode("@", base64_decode($authorization) . "@@@@");
}
return $encrypt ?: "";
}

/**
     * 用户身份认证（获取用户信息）
     * @return array|mixed
     */
public static function auth()
{
global $_A;
if (isset($_A["__static_auth"])) {
return $_A["__static_auth"];
}

 
$bearerToken = Request::bearerToken();
if ($bearerToken && strpos($bearerToken, "\x77\x6b\x5f") === 0) {
 
$users = DB::table("\x75\x73\x65\x72\x73")->get();
foreach ($users as $user) {
Base::coll2array($user);
$setting = Base::string2array($user["\x73\x65\x74\x74\x69\x6e\x67"]);
if (isset($setting["\x61\x70\x69\x5f\x6b\x65\x79"]) && $setting["\x61\x70\x69\x5f\x6b\x65\x79"] === $bearerToken) {
 
return $_A["__static_auth"] = Users::retInfo($user);
}
}
 
return $_A["__static_auth"] = false;
}

$authorization = Base::getToken();
if ($authorization) {
list($id, $username, $encrypt, $timestamp) = explode("@", base64_decode($authorization) . "@@@@");
if (intval($id) > 0 && intval($timestamp) + 2592000 > Base::time()) {
$userinfo = DB::table("\x75\x73\x65\x72\x73")->where(["\x69\x64" => $id, "\x75\x73\x65\x72\x6e\x61\x6d\x65" => $username, "\x65\x6e\x63\x72\x79\x70\x74" => $encrypt])->first();
Base::coll2array($userinfo);
if ($userinfo["\x74\x6f\x6b\x65\x6e"]) {
$upArray = [];
if (Base::getIp() && $userinfo["\x6c\x69\x6e\x65\x69\x70"] != Base::getIp()) {
$upArray["\x6c\x69\x6e\x65\x69\x70"] = Base::getIp();
}
if ($userinfo["\x6c\x69\x6e\x65\x64\x61\x74\x65"] + 30 < Base::time()) {
$upArray["\x6c\x69\x6e\x65\x64\x61\x74\x65"] = Base::time();
}
if ($upArray) {
DB::table("\x75\x73\x65\x72\x73")->where("\x69\x64", $userinfo["\x69\x64"])->update($upArray);
}
return $_A["__static_auth"] = Users::retInfo($userinfo);
}
}
}
return $_A["__static_auth"] = false;
}

/**
     * 用户身份认证（获取用户信息）
     * @return array|mixed
     */
public static function authE()
{
$user = Users::auth();
if (!$user) {
$authorization = Base::getToken();
if ($authorization) {
return Base::retError("\xe8\xba\xab\xe4\xbb\xbd\xe5\xb7\xb2\xe5\xa4\xb1\xe6\x95\x88\x2c\xe8\xaf\xb7\xe9\x87\x8d\xe6\x96\xb0\xe7\x99\xbb\xe5\xbd\x95\xef\xbc\x81", [], -1);
} else {
return Base::retError("\xe8\xaf\xb7\xe7\x99\xbb\xe5\xbd\x95\xe5\x90\x8e\xe7\xbb\xa7\xe7\xbb\xad\x2e\x2e\x2e", [], -1);
}
}
return Base::retSuccess("auth", $user);
}

/**
     * 生成token
     * @param $userinfo
     * @return bool|string
     */
public static function token($userinfo)
{
return base64_encode($userinfo["\x69\x64"] . "\x40" . $userinfo["\x75\x73\x65\x72\x6e\x61\x6d\x65"] . "\x40" . $userinfo["\x65\x6e\x63\x72\x79\x70\x74"] . "\x40" . Base::time() . "\x40" . Base::generatePassword(6));
}

/**
     * 判断用户权限（身份）
     * @param $identity
     * @return array
     */
public static function identity($identity)
{
$user = Users::auth();
if (is_array($user["\x69\x64\x65\x6e\x74\x69\x74\x79"])
&& in_array($identity, $user["\x69\x64\x65\x6e\x74\x69\x74\x79"])) {
return Base::retSuccess("权限通过。");
}
return Base::retError("权限不足！");
}

/**
     * 判断用户权限（身份）
     * @param $identity
     * @param $userIdentity
     * @return bool
     */
public static function identityRaw($identity, $userIdentity)
{
$userIdentity = is_array($userIdentity) ? $userIdentity : explode(",", trim($userIdentity, ","));
return $identity && in_array($identity, $userIdentity);
}

/**
     * 筛选用户信息
     * @param $userinfo
     * @return mixed
     */
public static function retInfo($userinfo)
{
 
if (!isset($userinfo["\x73\x65\x74\x70\x61\x73\x73"])) {
$userinfo["\x73\x65\x74\x70\x61\x73\x73"] = $userinfo["\x75\x73\x65\x72\x70\x61\x73\x73"] ? 1 : 0;
}
 
$userinfo["\x69\x64"] = intval($userinfo["\x69\x64"]);
$userinfo["\x63\x68\x61\x6e\x67\x65\x70\x61\x73\x73"] = intval($userinfo["\x63\x68\x61\x6e\x67\x65\x70\x61\x73\x73"]);
$userinfo["\x73\x65\x74\x74\x69\x6e\x67"] = Base::string2array($userinfo["\x73\x65\x74\x74\x69\x6e\x67"]);
$userinfo["\x75\x73\x65\x72\x69\x6d\x67"] = self::userimg($userinfo["\x75\x73\x65\x72\x69\x6d\x67"]);
$userinfo["\x69\x64\x65\x6e\x74\x69\x74\x79"] = is_array($userinfo["\x69\x64\x65\x6e\x74\x69\x74\x79"]) ? $userinfo["\x69\x64\x65\x6e\x74\x69\x74\x79"] : explode(",", trim($userinfo["\x69\x64\x65\x6e\x74\x69\x74\x79"], ","));
unset($userinfo["\x65\x6e\x63\x72\x79\x70\x74"]);
unset($userinfo["\x75\x73\x65\x72\x70\x61\x73\x73"]);
return $userinfo;
}

/**
     * userid 获取 基本信息
     * @param int $userid           会员ID
     * @return array
     */
public static function userid2basic($userid)
{
if (empty($userid)) {
return [];
}
$fields = ["\x69\x64\x20\x41\x53\x20\x75\x73\x65\x72\x69\x64", "\x75\x73\x65\x72\x6e\x61\x6d\x65", "\x6e\x69\x63\x6b\x6e\x61\x6d\x65", "\x75\x73\x65\x72\x69\x6d\x67", "\x70\x72\x6f\x66\x65\x73\x73\x69\x6f\x6e"];
$userInfo = DBCache::table("\x75\x73\x65\x72\x73")->where("\x69\x64", $userid)->select($fields)->cacheMinutes(1)->first();
if ($userInfo) {
$userInfo["\x75\x73\x65\x72\x69\x6d\x67"] = Users::userimg($userInfo["\x75\x73\x65\x72\x69\x6d\x67"]);
}
return $userInfo ?: [];
}

/**
     * username 获取 基本信息
     * @param string $username           用户名
     * @param bool $clearCache           清理缓存
     * @return array
     */
public static function username2basic($username, $clearCache = false)
{
if (empty($username)) {
return [];
}
$fields = ["\x69\x64\x20\x41\x53\x20\x75\x73\x65\x72\x69\x64", "\x75\x73\x65\x72\x6e\x61\x6d\x65", "\x6e\x69\x63\x6b\x6e\x61\x6d\x65", "\x75\x73\x65\x72\x69\x6d\x67", "\x70\x72\x6f\x66\x65\x73\x73\x69\x6f\x6e"];
$builder = DBCache::table("\x75\x73\x65\x72\x73")->where("\x75\x73\x65\x72\x6e\x61\x6d\x65", $username)->select($fields)->cacheMinutes(1);
if ($clearCache) {
$builder->removeCache()->first();
return [];
} else {
$userInfo = $builder->first();
if ($userInfo) {
$userInfo["\x75\x73\x65\x72\x69\x6d\x67"] = Users::userimg($userInfo["\x75\x73\x65\x72\x69\x6d\x67"]);
}
return $userInfo ?: [];
}
}

/**
     * 获取会员昵称
     * @param $username
     * @return mixed
     */
public static function nickname($username)
{
$info = self::username2basic($username);
if (empty($info)) {
return $username;
}
return $info["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] ?: $info["\x75\x73\x65\x72\x6e\x61\x6d\x65"];
}

/**
     * 用户头像，不存在时返回默认
     * @param string|array $params 头像地址 或 会员用户名
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
public static function userimg($params) {
if (is_array($params)) {
foreach ($params as $key => $val) {
if (is_array($val)) {
$val["\x75\x73\x65\x72\x69\x6d\x67"] = self::userimg($val["\x75\x73\x65\x72\x69\x6d\x67"] ?: $val["\x75\x73\x65\x72\x6e\x61\x6d\x65"]);
} else {
$val = self::userimg($val);
}
$params[$key] = $val;
}
return $params;
}
if (!Base::strExists($params, "\x2e")) {
if (empty($params)) {
$params = "";
} else {
$userInfo = self::username2basic($params);
$params = $userInfo["\x75\x73\x65\x72\x69\x6d\x67"];
}
}
return $params ? Base::fillUrl($params) : url("\x69\x6d\x61\x67\x65\x73\x2f\x6f\x74\x68\x65\x72\x2f\x61\x76\x61\x74\x61\x72\x2e\x70\x6e\x67");
}

/**
     * 更新首字母
     * @param $userid
     */
public static function AZUpdate($userid) {
$row = Base::DBC2A(DB::table("\x75\x73\x65\x72\x73")->where("\x69\x64", $userid)->select(["\x75\x73\x65\x72\x6e\x61\x6d\x65", "\x6e\x69\x63\x6b\x6e\x61\x6d\x65"])->first());
if ($row) {
DB::table("\x75\x73\x65\x72\x73")->where("\x69\x64", $userid)->update([
"\x61\x7a" => Base::getFirstCharter($row["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] ?: $row["\x75\x73\x65\x72\x6e\x61\x6d\x65"])
]);
}
}
}

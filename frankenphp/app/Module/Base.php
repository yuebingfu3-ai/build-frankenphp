<?php

namespace App\Module;

use App\Model\DBCache;
use Cache;
use DB;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Redirect;
use Request;
use Storage;

class Base
{

/** Resolve a public uploads URL path to the configured persistent directory. */
public static function uploadPath($path = "")
{
$root = rtrim(config("\x66\x69\x6c\x65\x73\x79\x73\x74\x65\x6d\x73\x2e\x64\x69\x73\x6b\x73\x2e\x75\x70\x6c\x6f\x61\x64\x73\x2e\x72\x6f\x6f\x74"), DIRECTORY_SEPARATOR);
$relative = ltrim(str_replace("\x5c", "\x2f", $path), "\x2f");
$relative = preg_replace("\x23\x5e\x75\x70\x6c\x6f\x61\x64\x73\x2f\x23", "", $relative);
return $root . ($relative !== "" ? DIRECTORY_SEPARATOR . str_replace("\x2f", DIRECTORY_SEPARATOR, $relative) : "");
}

/**
     * 获取版本号
     * @return string
     */
public static function getVersion()
{
return Cache::remember("Base::version", now()->addSeconds(10), function () {
$file = base_path("\x70\x61\x63\x6b\x61\x67\x65\x2e\x6a\x73\x6f\x6e");
if (file_exists($file)) {
$packageArray = json_decode(file_get_contents($file), true);
return isset($packageArray["\x76\x65\x72\x73\x69\x6f\x6e"]) ? $packageArray["\x76\x65\x72\x73\x69\x6f\x6e"] : "\x31\x2e\x30\x2e\x30";
}
return "\x31\x2e\x30\x2e\x30";
});
}

/**
     * 获取数组或对象值
     * @param $obj
     * @param string $key
     * @param string $default
     * @return string
     */
public static function val($obj, $key = "", $default = "")
{
if (is_object($obj)) $obj = Base::object2array($obj);
if (is_int($key)) {
if (isset($obj[$key])){
$obj = $obj[$key];
}else{
$obj = "";
}
}elseif (!empty($key)){
$arr = explode(".", str_replace("|", ".", $key));
foreach ($arr as $val){
if (isset($obj[$val])){
$obj = $obj[$val];
}else{
$obj = ""; break;
}
}
}
if ($default && empty($obj)) $obj = $default;
return $obj;
}

/**
     * 获取当前uri
     * @return string
     */
public static function getUrl()
{
return Request::getRequestUri();
}

/**
     * 跳转
     * @param null $url
     * @return mixed
     */
public static function goUrl($url = null)
{
if (empty($url)) {
$url = Base::getUrl();
}
return Redirect::to($url, 301);
}

/**
     * 默认显示
     * @param $str
     * @param $val
     * @param $default
     * @return mixed
     */
public static function nullShow($str, $val, $default = "")
{
return $str ? ($default ? $default : $str) : $val;
}

/**
     * 补零
     * @param $str
     * @param int $length       长度
     * @param bool $before      是否补在前面
     * @return string
     */
public static function zeroFill($str, $length = 0, $before = true)
{
if (strlen($str) >= $length) {
return $str;
}
$_str = "";
for ($i = 0; $i < $length; $i++) {
$_str .= "\x30";
}
if ($before) {
$_ret = substr($_str . $str, $length * -1);
} else {
$_ret = substr($str . $_str, 0, $length);
}
return $_ret;
}

/**
     * 新建目录
     * @param $path
     * @return mixed
     */
public static function makeDir($path)
{
if (!is_dir($path)) {
@mkdir($path, 0777, true);
@chmod($path, 0777);
}
return $path;
}

/**
     * 删除目录
     * @param $path
     */
public static function deleteDir($path)
{
Storage::deleteDirectory($path);
}

/**
     * 删除目录及目录下所有的文件
     * @param $dirName
     * @param bool $undeleteDir 不删除目录（只删除文件）
     */
public static function deleteDirAndFile($dirName, $undeleteDir = false)
{
if ($handle = opendir($dirName)) {
while (false !== ($item = readdir($handle))) {
if ($item != "." && $item != "..") {
if (is_dir($dirName . "/" . $item)) {
self::deleteDirAndFile($dirName . "/" . $item);
} else {
@unlink($dirName . "/" . $item);
}
}
}
closedir($handle);
if ($undeleteDir === false) {
rmdir($dirName);
}
}
}

/**
     * 去除html
     * @param $text
     * @param int $length
     * @return mixed|string
     */
public static function getHtml($text, $length = 255)
{
$text = Base::cutStr(strip_tags($text), $length, 0, "...");
return $text;
}

/**
     *
     * 截取字符串
     * @param string $string 字符串
     * @param int $length 截取长度
     * @param int $start 何处开始
     * @param string $dot 超出尾部添加
     * @param string $charset 默认编码
     * @return mixed|string
     */
public static function cutStr($string, $length, $start = 0, $dot = "", $charset = "\x75\x74\x66\x2d\x38")
{
if (strtolower($charset) == "\x75\x74\x66\x2d\x38") {
if (Base::getStrlen($string) <= $length) return $string;
$strcut = str_replace(array("\x26\x61\x6d\x70\x3b", "\x26\x71\x75\x6f\x74\x3b", "\x26\x6c\x74\x3b", "\x26\x67\x74\x3b"), array("\x26", "\x22", "\x3c", "\x3e"), $string);
$strcut = Base::utf8Substr($strcut, $length, $start);
$strcut = str_replace(array("\x26", "\x22", "\x3c", "\x3e"), array("\x26\x61\x6d\x70\x3b", "\x26\x71\x75\x6f\x74\x3b", "\x26\x6c\x74\x3b", "\x26\x67\x74\x3b"), $strcut);
return $strcut . $dot;
} else {
$length = $length * 2;
if (strlen($string) <= $length) return $string;
$string = str_replace(array("\x26\x61\x6d\x70\x3b", "\x26\x71\x75\x6f\x74\x3b", "\x26\x6c\x74\x3b", "\x26\x67\x74\x3b"), array("\x26", "\x22", "\x3c", "\x3e"), $string);
$strcut = "";
for ($i = 0; $i < $length; $i++) {
$strcut .= ord($string[$i]) > 127 ? $string[$i] . $string[++$i] : $string[$i];
}
$strcut = str_replace(array("\x26", "\x22", "\x3c", "\x3e"), array("\x26\x61\x6d\x70\x3b", "\x26\x71\x75\x6f\x74\x3b", "\x26\x6c\x74\x3b", "\x26\x67\x74\x3b"), $strcut);
}
return $strcut . $dot;
}

/**
     * PHP获取字符串中英文混合长度
     * @param string $str 字符串
     * @param string $charset 编码
     * @return float            返回长度，1中文=1位，2英文=1位
     */
public static function getStrlen($str, $charset = "\x75\x74\x66\x2d\x38")
{
if (strtolower($charset) == "\x75\x74\x66\x2d\x38") {
$str = iconv("\x75\x74\x66\x2d\x38", "\x47\x42\x4b\x2f\x2f\x49\x47\x4e\x4f\x52\x45", $str);
}
$num = strlen($str);
$cnNum = 0;
for ($i = 0; $i < $num; $i++) {
if (ord(substr($str, $i + 1, 1)) > 127) {
$cnNum++;
$i++;
}
}
$enNum = $num - ($cnNum * 2);
$number = ($enNum / 2) + $cnNum;
return ceil($number);
}

/**
     * PHP截取UTF-8字符串，解决半字符问题。
     * @param string $str 源字符串
     * @param int $len 左边的子串的长度
     * @param int $start 何处开始
     * @return string           取出的字符串, 当$len小于等于0时, 会返回整个字符串
     */
public static function utf8Substr($str, $len, $start = 0)
{
$len = $len * 2;
$new_str = [];
for ($i = 0; $i < $len; $i++) {
$temp_str = substr($str, 0, 1);
if (ord($temp_str) > 127) {
$i++;
if ($i < $len) {
$new_str[] = substr($str, 0, 3);
$str = substr($str, 3);
}
} else {
$new_str[] = substr($str, 0, 1);
$str = substr($str, 1);
}
}
return join(array_slice($new_str, $start));
}

/**
     * 将字符串转换为数组
     * @param string    $data 字符串
     * @param array     $default 为空时返回的默认数组
     * @return    array    返回数组格式，如果，data为空，则返回$default
     */
public static function string2array($data, $default = [])
{
if (is_array($data)) {
return $data ? $data : $default;
}
$data = trim($data);
if ($data == "") return $default;
if (strpos(strtolower($data), "\x61\x72\x72\x61\x79") === 0 && strtolower($data) !== "\x61\x72\x72\x61\x79") {
@ini_set("\x64\x69\x73\x70\x6c\x61\x79\x5f\x65\x72\x72\x6f\x72\x73", "\x6f\x6e");
@eval("\$array = $data;");
@ini_set("\x64\x69\x73\x70\x6c\x61\x79\x5f\x65\x72\x72\x6f\x72\x73", "\x6f\x66\x66");
} else {
if (strpos($data, "\x7b\x5c") === 0) {
$data = stripslashes($data);
}
$array = json_decode($data, true);
}
return isset($array) && is_array($array) && $data ? $array : $default;
}

/**
     * 将数组转换为字符串
     * @param    array $data 数组
     * @param    int $isformdata 如果为0，则不使用new_stripslashes处理，可选参数，默认为1
     * @return    string    返回字符串，如果，data为空，则返回空
     */
public static function array2string($data, $isformdata = 1)
{
if ($data == "" || empty($data)) return "";
if ($isformdata) $data = Base::newStripslashes($data);
if (version_compare(PHP_VERSION, "\x35\x2e\x33\x2e\x30", "\x3c")) {
return Base::newAddslashes(json_encode($data));
} else {
return Base::newAddslashes(json_encode($data, JSON_FORCE_OBJECT));
}
}

/**
     * 将数组转换为字符串 (格式化)
     * @param    array $data 数组
     * @param    int $isformdata 如果为0，则不使用new_stripslashes处理，可选参数，默认为1
     * @return    string    返回字符串，如果，data为空，则返回空
     */
public static function array2string_discard($data, $isformdata = 1)
{
if ($data == "" || empty($data)) return "";
if ($isformdata) $data = Base::newStripslashes($data);
return var_export($data, TRUE);
}

/**
     * json字符串转换成array
     * @param $string
     * @return array|mixed
     */
public static function json2array($string)
{
if (is_array($string)) {
return $string;
}
try {
return json_decode($string, true);
} catch (Exception $e) {
return [];
}
}

/**
     * array转换成功json字符串
     * @param $array
     * @return string
     */
public static function array2json($array)
{
if (!is_array($array)) {
return $array;
}
try {
return json_encode($array);
} catch (Exception $e) {
return "";
}
}

/**
     * 叠加数组或对象
     * @param object|array $array
     * @param array $over
     * @return object|array
     */
public static function array_over(&$array, $over = [])
{
if (is_array($over)) {
foreach ($over AS $key=>$val) {
if (is_array($array)) {
$array[$key] = $val;
}
if (is_object($array)) {
$array->$key = $val;
}
}
}
return $array;
}

/**
     * 获取数组第一个值
     * @param $array
     * @return mixed
     */
public static function arrayFirst($array)
{
$val = "";
if (is_array($array)) {
foreach ($array AS $item) {
$val = $item;
break;
}
}
return $val;
}

/**
     * 获取数组最后一个值
     * @param $array
     * @return mixed
     */
public static function arrayLast($array)
{
$val = "";
if (is_array($array)) {
foreach (array_reverse($array) AS $item) {
$val = $item;
break;
}
}
return $val;
}

/**
     * 数组指定值作为数组键
     * @param $array
     * @param $valkey
     * @return array
     */
public static function arrayValkey($array, $valkey)
{
self::coll2array($array);
if (is_array($array)) {
$items = [];
foreach ($array AS $item) {
$items[$item[$valkey]] = $item;
}
$array = $items;
}
return $array;
}

/**
     * 对象转数组
     * @param $array
     * @return array
     */
public static function object2array(&$array)
{
if (is_object($array)) {
$array = (array)$array;
}
if (is_array($array)) {
foreach ($array as $key => $value) {
$array[$key] = Base::object2array($value);
}
}
return $array;
}

/**
     * 数据库返回对象转数组
     * @param $array
     * @return array
     */
public static function coll2array(&$array)
{
if (is_object($array) && $array) {
$obj = $array;
$array = [];
foreach ($obj AS $key=>$item) {
$array[$key] = $item;
}
Base::object2array($array);
}
return $array;
}

/**
     * 数据库返回对象转数组
     * @param $array
     * @return array
     */
public static function DBC2A($array)
{
return Base::coll2array($array);
}

/**
     * 数据库自更新数组
     * @param $array
     * @return array|\Illuminate\Database\Query\Expression
     */
public static function DBUP($array) {
if (is_array($array)) {
foreach ($array AS $key => $val) {
$array[$key] = DB::raw(Base::DBRAW($key . ($val < 0 ? "\x2d" : "\x2b") . abs($val)));
}
} else {
$array = DB::raw(Base::DBRAW($array));
}
return $array;
}

/**
     * 数据库更新或插入
     * @param $builder
     * @param $where
     * @param $update
     * @param array $insert
     * @return bool
     */
public static function DBUPIN($builder, $where, $update, $insert = [])
{
if (is_string($builder)) {
$builder = DB::table($builder);
}
if (!$builder->where($where)->exists()) {
return $builder->insert(array_merge($where, $insert));
}
return (bool)$builder->take(1)->update($update);
}

/**
     * 处理数据库原生符号
     * @param string $value
     * @return mixed
     */
public static function DBRAW($value = "")
{
if (env("\x44\x42\x5f\x43\x4f\x4e\x4e\x45\x43\x54\x49\x4f\x4e") === "\x70\x67\x73\x71\x6c") {
$value = str_replace("`", "\"", $value);
}
return $value;
}

/**
     * array转xml
     * @param $data
     * @param string $root 根节点
     * @return string
     */
public static function array2xml($data, $root = "\x3c\x78\x6d\x6c\x3e"){
$str = "";
if ($root) $str .= $root;
foreach ($data as $key => $val) {
if (is_array($val)) {
$child = self::array2xml($val, false);
$str .= "<$key>$child</$key>";
} else {
$str .= "<$key><![CDATA[$val]]></$key>";
}
}
if ($root) $str .= "\x3c\x2f\x78\x6d\x6c\x3e";
return $str;
}

/**
     * xml转json
     * @param string $source 传的是文件，还是xml的string的判断
     * @return string
     */
public static function xml2json($source)
{
if (is_file($source)) {
$xml_array = @simplexml_load_file($source);
} else {
$xml_array = @simplexml_load_string($source, NULL, LIBXML_NOCDATA);
}
return json_encode($xml_array);
}

/**
     * 返回经stripslashes处理过的字符串或数组
     * @param array|string $string 需要处理的字符串或数组
     * @return mixed
     */
public static function newStripslashes($string)
{
if (is_numeric($string)) {
return $string;
}elseif (!is_array($string)) {
return stripslashes($string);
}
foreach ($string as $key => $val) $string[$key] = Base::newStripslashes($val);
return $string;
}

/**
     * 返回经addslashes处理过的字符串或数组
     * @param array|string $string 需要处理的字符串或数组
     * @return mixed
     */
public static function newAddslashes($string)
{
if (is_numeric($string)) {
return $string;
}elseif (!is_array($string)) {
return addslashes($string);
}
foreach ($string as $key => $val) $string[$key] = Base::newAddslashes($val);
return $string;
}

/**
     * 返回经trim处理过的字符串或数组
     * @param $string
     * @return array|string
     */
public static function newTrim($string)
{
if (!is_array($string)) return trim($string);
foreach ($string as $key => $val) $string[$key] = Base::newTrim($val);
return $string;
}

/**
     * 返回经intval处理过的字符串或数组
     * @param $string
     * @return array|string
     */
public static function newIntval($string)
{
if (!is_array($string)) return intval($string);
foreach ($string as $key => $val) $string[$key] = Base::newIntval($val);
return $string;
}

/**
     * 重MD5加密
     * @param $text
     * @param string $pass
     * @return string
     */
public static function md52($text, $pass = "")
{
$_text = md5($text) . $pass;
return md5($_text);
}

/**
     * 随机字符串
     * @param int $length 随机字符长度
     * @param string $type
     * @return string 1数字、2大小写字母、21小写字母、22大写字母、默认全部;
     */
public static function generatePassword($length = 8, $type = "")
{
 
switch ($type) {
case "\x31":
$chars = "\x30\x31\x32\x33\x34\x35\x36\x37\x38\x39";
break;
case "\x32":
$chars = "\x61\x62\x63\x64\x65\x66\x67\x68\x69\x6a\x6b\x6c\x6d\x6e\x6f\x70\x71\x72\x73\x74\x75\x76\x77\x78\x79\x7a\x41\x42\x43\x44\x45\x46\x47\x48\x49\x4a\x4b\x4c\x4d\x4e\x4f\x50\x51\x52\x53\x54\x55\x56\x57\x58\x59\x5a";
break;
case "\x32\x31":
$chars = "\x61\x62\x63\x64\x65\x66\x67\x68\x69\x6a\x6b\x6c\x6d\x6e\x6f\x70\x71\x72\x73\x74\x75\x76\x77\x78\x79\x7a";
break;
case "\x32\x32":
$chars = "\x41\x42\x43\x44\x45\x46\x47\x48\x49\x4a\x4b\x4c\x4d\x4e\x4f\x50\x51\x52\x53\x54\x55\x56\x57\x58\x59\x5a";
break;
default:
$chars = $type ? $type : "\x61\x62\x63\x64\x65\x66\x67\x68\x69\x6a\x6b\x6c\x6d\x6e\x6f\x70\x71\x72\x73\x74\x75\x76\x77\x78\x79\x7a\x41\x42\x43\x44\x45\x46\x47\x48\x49\x4a\x4b\x4c\x4d\x4e\x4f\x50\x51\x52\x53\x54\x55\x56\x57\x58\x59\x5a\x30\x31\x32\x33\x34\x35\x36\x37\x38\x39";
break;
}
$passwordstr = "";
$max = strlen($chars) - 1;
for ($i = 0; $i < $length; $i++) {
$passwordstr .= $chars[mt_rand(0, $max)];
}
return $passwordstr;
}

/**
     * 同 generate_password 默认获取纯数字
     * @param $length
     * @param string $chars
     * @return string
     */
public static function strRandom($length, $chars = "\x30\x31\x32\x33\x34\x35\x36\x37\x38\x39")
{
return Base::generatePassword($length, $chars);
}

/**
     * 判断两个地址域名是否相同
     * @param string $var1
     * @param string $var2
     * @return bool
     */
public static function hostContrast($var1, $var2)
{
$arr1 = parse_url($var1);
$arr2 = parse_url($var2);
 
$host1 = $var1;
if (isset($arr1["\x68\x6f\x73\x74"])) {
$host1 = $arr1["\x68\x6f\x73\x74"];
}
 
$host2 = $var2;
if (isset($arr2["\x68\x6f\x73\x74"])) {
$host2 = $arr2["\x68\x6f\x73\x74"];
}
return $host1== $host2;
}

/**
     * 获取url域名
     * @param string $var
     * @return mixed
     */
public static function getHost($var = "")
{
if (empty($var)) {
$var = url("/");
}
$arr = parse_url($var);
return $arr["\x68\x6f\x73\x74"];
}

/**
     * 相对路径补全
     * @param string|array $str
     * @return string
     */
public static function fillUrl($str = "")
{
if (is_array($str)) {
foreach ($str AS $key=>$item) {
$str[$key] = Base::fillUrl($item);
}
return $str;
}
if (empty($str)) {
return $str;
}
if (preg_match("\x23\x5e\x2f\x3f\x75\x70\x6c\x6f\x61\x64\x73\x2f\x23", $str)) {
return "\x2f" . ltrim($str, "\x2f");
}
if (substr($str, 0, 2) == "//" ||
substr($str, 0, 7) == "http://" ||
substr($str, 0, 8) == "https://" ||
substr($str, 0, 6) == "ftp://" ||
substr($str, 0, 1) == "/" ||
substr(str_replace("\x20", "", $str), 0, 11) == "data:image/"
) {
return $str;
} else {
return url($str);
}
}

/**
     * 反 fillUrl
     * @param string $str
     * @return array|string
     */
public static function unFillUrl($str = "")
{
if (is_array($str)) {
foreach ($str AS $key=>$item) {
$str[$key] = Base::unFillUrl($item);
}
return $str;
}
return Base::leftDelete($str, url("") . "\x2f");
}

/**
     * 格式化内容图片地址
     * @param $content
     * @return mixed
     */
public static function formatContentImg($content)
{
$pattern = "\x2f\x3c\x69\x6d\x67\x28\x2e\x2a\x3f\x29\x73\x72\x63\x3d\x28\x22\x7c\x27\x29\x28\x2e\x2a\x3f\x29\x5c\x32\x2f\x69\x73";
if (preg_match($pattern, $content)) {
preg_match_all($pattern, $content, $matchs);
foreach ($matchs[3] AS $index => $value) {
if (!(substr($value, 0, 7) == "http://" ||
substr($value, 0, 8) == "https://" ||
substr($value, 0, 6) == "ftp://" ||
substr(str_replace("\x20", "", $value), 0, 11) == "data:image/"
)) {
if (substr($value, 0, 2) == "//") {
$value = "http:" . $value;
}elseif (substr($value, 0, 1) == "/") {
$value = substr($value, 1);
}
$newValue = "<img" . $matchs[1][$index] . "src=" . $matchs[2][$index] . self::fillUrl($value) . $matchs[2][$index];
$content = str_replace($matchs[0][$index], $newValue, $content);
}
}
}
return $content;
}

/**
     * 打散字符串，只留为数字的项
     * @param $delimiter
     * @param $string
     * @return array
     */
public static function explodeInt($delimiter, $string)
{
$array = is_array($string) ? $string : explode($delimiter, $string);
foreach ($array AS $k => $v) {
if (!is_numeric($v)) {
unset($array[$k]);
}
}
return array_values($array);
}

/**
     * 检测日期格式
     * @param string $str 需要检测的字符串
     * @return bool
     */
public static function isDate($str)
{
$strArr = explode("\x2d", $str);
if (empty($strArr) || count($strArr) != 3) {
return false;
} else {
list($year, $month, $day) = $strArr;
if (checkdate($month, $day, $year)) {
return true;
} else {
return false;
}
}
}

/**
     * 检测时间格式
     * @param string $str 需要检测的字符串
     * @return bool
     */
public static function isTime($str)
{
$strArr = explode("\x3a", $str);
if (empty($strArr) || count($strArr) != 2) {
return false;
} else {
list($hour, $minute) = $strArr;
if (intval($hour) > 23 || intval($minute) > 59) {
return false;
} else {
return true;
}
}
}

/**
     * 检测手机号码格式
     * @param string $str   需要检测的字符串
     * @return bool
     */
public static function isMobile($str)
{
if (preg_match("/^1([3456789])\d{9}$/", $str)) {
return true;
}else{
return false;
}
}

/**
     * 检测邮箱格式
     * @param string $str 需要检测的字符串
     * @return int
     */
public static function isMail($str)
{
$RegExp = "\x2f\x5e\x5b\x61\x2d\x7a\x30\x2d\x39\x5d\x5b\x61\x2d\x7a\x5c\x2e\x30\x2d\x39\x2d\x5f\x5d\x2b\x40\x5b\x61\x2d\x7a\x30\x2d\x39\x5f\x2d\x5d\x2b\x28\x3f\x3a\x5c\x2e\x5b\x61\x2d\x7a\x5d\x7b\x30\x2c\x33\x7d\x5c\x2e\x5b\x61\x2d\x7a\x5d\x7b\x30\x2c\x32\x7d\x7c\x5c\x2e\x5b\x61\x2d\x7a\x5d\x7b\x30\x2c\x33\x7d\x7c\x5c\x2e\x5b\x61\x2d\x7a\x5d\x7b\x30\x2c\x32\x7d\x29\x24\x2f\x69";
return preg_match($RegExp, $str);
}

/**
     * 正则判断是否纯数字
     * @param $str
     * @return bool
     */
public static function isNumber($str)
{
if (preg_match("/^\d*$/", $str)) {
return true;
} else {
return false;
}
}

/**
     * 判断身份证是否正确
     * @param $id
     * @return bool
     */
public static function isIdcard($id)
{
$id = strtoupper($id);
$regx = "/(^\d{15}$)|(^\d{17}([0-9]|X)$)/";
$arr_split = array();
if(!preg_match($regx, $id)) {
return FALSE;
}
if(15==strlen($id)) {
 
$regx = "/^(\d{6})+(\d{2})+(\d{2})+(\d{2})+(\d{3})$/";
@preg_match($regx, $id, $arr_split);
 
$dtm_birth = "19".$arr_split[2] . "\x2f" . $arr_split[3]. "\x2f" .$arr_split[4];
if(!strtotime($dtm_birth)) {
return FALSE;
} else {
return TRUE;
}
} else {
 
$regx = "/^(\d{6})+(\d{4})+(\d{2})+(\d{2})+(\d{3})([0-9]|X)$/";
@preg_match($regx, $id, $arr_split);
$dtm_birth = $arr_split[2] . "\x2f" . $arr_split[3]. "\x2f" .$arr_split[4];
 
if(!strtotime($dtm_birth)) {
return FALSE;
} else {
 
 
$arr_int = array(7, 9, 10, 5, 8, 4, 2, 1, 6, 3, 7, 9, 10, 5, 8, 4, 2);
$arr_ch = array("\x31", "\x30", "\x58", "\x39", "\x38", "\x37", "\x36", "\x35", "\x34", "\x33", "\x32");
$sign = 0;
for ( $i = 0; $i < 17; $i++ ) {
$b = (int) $id[$i];
$w = $arr_int[$i];
$sign += $b * $w;
}
$n = $sign % 11;
$val_num = $arr_ch[$n];
if ($val_num != substr($id,17, 1)) {
return FALSE;
} else {
return TRUE;
}
}
}
}

/**
     * 阵列数组
     * @param $keys
     * @param $src
     * @param bool $default
     * @return array
     */
public static function arrayElements($keys, $src, $default = FALSE)
{
$return = [];
if (!is_array($keys)) {
$keys = array($keys);
}
foreach ($keys as $key) {
if (isset($src[$key])) {
$return[$key] = $src[$key];
} else {
$return[$key] = $default;
}
}
return $return;
}

/**
     * 判断字符串存在(包含)
     * @param string $string
     * @param string $find
     * @return bool
     */
public static function strExists($string, $find)
{
if (!is_string($string) || !is_string($find)) {
return false;
}
return !(strpos($string, $find) === FALSE);
}

/**
     * 判断字符串开头包含
     * @param string $string //原字符串
     * @param string $find //判断字符串
     * @param bool|false $lower //是否不区分大小写
     * @return int
     */
public static function leftExists($string, $find, $lower = false)
{
if (!is_string($string) || !is_string($find)) {
return false;
}
if ($lower) {
$string = strtolower($string);
$find = strtolower($find);
}
return (substr($string, 0, strlen($find)) == $find);
}

/**
     * 判断字符串结尾包含
     * @param string $string //原字符串
     * @param string $find //判断字符串
     * @param bool|false $lower //是否不区分大小写
     * @return int
     */
public static function rightExists($string, $find, $lower = false)
{
if (!is_string($string) || !is_string($find)) {
return false;
}
if ($lower) {
$string = strtolower($string);
$find = strtolower($find);
}
return (substr($string, strlen($find) * -1) == $find);
}

/**
     * 删除开头指定字符串
     * @param $string
     * @param $find
     * @param bool $lower
     * @return string
     */
public static function leftDelete($string, $find, $lower = false)
{
if (Base::leftExists($string, $find, $lower)) {
$string = substr($string, strlen($find));
}
return $string ? $string : "";
}

/**
     * 删除结尾指定字符串
     * @param $string
     * @param $find
     * @param bool $lower
     * @return string
     */
public static function rightDelete($string, $find, $lower = false)
{
if (Base::rightExists($string, $find, $lower)) {
$string = substr($string, 0, strlen($find) * -1);
}
return $string;
}

/**
     * 截取指定字符串
     * @param $str
     * @param string $ta
     * @param string $tb
     * @return string
     */
public static function getMiddle($str, $ta = "", $tb = ""){
if ($ta && strpos($str, $ta) !== false){
$str = substr($str, strpos($str, $ta) + strlen($ta));
}
if ($tb && strpos($str, $tb) !== false){
$str = substr($str, 0, strpos($str, $tb));
}
return $str;
}

/**
     * 自定义替换次数
     * @param $search
     * @param $replace
     * @param $subject
     * @param int $limit
     * @return string|string[]|null
     */
public static function strReplaceLimit($search, $replace, $subject, $limit = -1)
{
if (is_array($search)) {
foreach ($search as $k => $v) {
$search[$k] = "\x60" . preg_quote($search[$k], "\x60") . "\x60";
}
} else {
$search = "\x60" . preg_quote($search, "\x60") . "\x60";
}
return preg_replace($search, $replace, $subject, $limit);
}

/**
     * 获取或设置
     * @param $setname          //配置名称
     * @param bool $array       //保存内容
     * @param bool $isCache     //读取缓存
     * @return array
     */
public static function setting($setname, $array = false, $isCache = false)
{
global $_A;
if (empty($setname)) {
return [];
}
if ($array === false && isset($_A["__static_setting_" . $setname])) {
return $_A["__static_setting_" . $setname];
}
$setting = [];
$setrow = DBCache::table("\x73\x65\x74\x74\x69\x6e\x67")->where("\x74\x69\x74\x6c\x65", $setname)->cache($isCache)->first();
if (!empty($setrow)) {
$setting = Base::string2array($setrow["\x73\x65\x74\x74\x69\x6e\x67"]);
} else {
DB::table("\x73\x65\x74\x74\x69\x6e\x67")->insert(["\x74\x69\x74\x6c\x65" => $setname]);
}
if ($array !== false) {
$setting = $array;
DB::table("\x73\x65\x74\x74\x69\x6e\x67")->where("\x74\x69\x74\x6c\x65", $setname)->update(["\x73\x65\x74\x74\x69\x6e\x67" => (is_array($array) ? Base::array2string($array) : $array)]);
DBCache::table("\x73\x65\x74\x74\x69\x6e\x67")->where("\x74\x69\x74\x6c\x65", $setname)->removeCache()->first();
}
$_A["__static_setting_" . $setname] = $setting;
return $setting;
}

/**
     * 获取设置值
     * @param $setname
     * @param $keyname
     * @param $defaultVal
     * @return mixed
     */
public static function settingFind($setname, $keyname, $defaultVal = "")
{
$array = Base::setting($setname);
return isset($array[$keyname]) ? $array[$keyname] : $defaultVal;
}

/**
     * 秒 （转） 年、天、时、分、秒
     * @param $time
     * @return array|bool
     */
public static function sec2time($time)
{
if (is_numeric($time)) {
$value = array(
"years" => 0, "days" => 0, "hours" => 0,
"minutes" => 0, "seconds" => 0,
);
 





if ($time >= 86400) {
$value["days"] = floor($time / 86400);
$time = ($time % 86400);
}
if ($time >= 3600) {
$value["hours"] = floor($time / 3600);
$time = ($time % 3600);
}
if ($time >= 60) {
$value["minutes"] = floor($time / 60);
$time = ($time % 60);
}
$value["seconds"] = floor($time);
return (array)$value;
} else {
return (bool)FALSE;
}
}

/**
     * 年、天、时、分、秒 （转） 秒
     * @param $value
     * @return int
     */
public static function time2sec($value)
{
$time = intval($value["seconds"]);
$time += intval($value["minutes"] * 60);
$time += intval($value["hours"] * 3600);
$time += intval($value["days"] * 86400);
$time += intval($value["years"] * 31536000);
return $time;
}

/**
     * 阿拉伯数字转化为中文
     * @param $num
     * @return string
     */
public static function chinaNum($num)
{
$china = array("\xe9\x9b\xb6", "\xe4\xb8\x80", "\xe4\xba\x8c", "\xe4\xb8\x89", "\xe5\x9b\x9b", "\xe4\xba\x94", "\xe5\x85\xad", "\xe4\xb8\x83", "\xe5\x85\xab", "\xe4\xb9\x9d");
$arr = str_split($num);
$txt = "";
for ($i = 0; $i < count($arr); $i++) {
$txt .= $china[$arr[$i]];
}
return $txt;
}

/**
     * 阿拉伯数字转化为中文（用于星期，七改成日）
     * @param $num
     * @return string
     */
public static function chinaNumZ($num)
{
return str_replace("七", "日", Base::chinaNum($num));
}

/**
     * 获取(时间戳转)今天是星期几，只返回（几）
     * @param string|number $unixTime
     * @return string
     */
public static function getTimeWeek($unixTime = "")
{
$unixTime = is_numeric($unixTime) ? $unixTime : Base::time();
$weekarray = ["\xe6\x97\xa5", "\xe4\xb8\x80", "\xe4\xba\x8c", "\xe4\xb8\x89", "\xe5\x9b\x9b", "\xe4\xba\x94", "\xe5\x85\xad"];
return $weekarray[date("\x77", $unixTime)];
}

/**
     * 获取(时间戳转)现在时间段：深夜、凌晨、早晨、上午.....
     * @param string|number $unixTime
     * @return string
     */
public static function getTimeDayeSegment($unixTime = "")
{
$unixTime = is_numeric($unixTime) ? $unixTime : Base::time();
$H = date("\x48", $unixTime);
if ($H >= 19) {
return "\xe6\x99\x9a\xe4\xb8\x8a";
} elseif ($H >= 18) {
return "\xe5\x82\x8d\xe6\x99\x9a";
} elseif ($H >= 13) {
return "\xe4\xb8\x8b\xe5\x8d\x88";
} elseif ($H >= 12) {
return "\xe4\xb8\xad\xe5\x8d\x88";
} elseif ($H >= 8) {
return "\xe4\xb8\x8a\xe5\x8d\x88";
} elseif ($H >= 5) {
return "\xe6\x97\xa9\xe6\x99\xa8";
} elseif ($H >= 1) {
return "\xe5\x87\x8c\xe6\x99\xa8";
} elseif ($H >= 0) {
return "\xe6\xb7\xb1\xe5\xa4\x9c";
} else {
return "";
}
}

/**
     * 国际化（替换国际语言）
     * @param $val
     * @return mixed
     */
public static function Lang($val)
{
$repArray = [];
if (is_array($val)) {
if (self::strExists($val[0], "\x25") && count($val) > 1) {
$repArray = array_slice($val, 1);
}
$val = $val[0];
}
$data = self::langData();
if (isset($data[$val]) && $data[$val] !== null) {
$val = $data[$val];
}
if ($repArray) {
foreach ($repArray AS $item) {
$val = self::strReplaceLimit("\x25", $item, $val, 1);
}
}
return $val;
}

/**
     * 加载语言数据
     * @param bool $refresh
     * @return array|mixed
     */
public static function langData($refresh = false)
{
global $_A;
if (!isset($_A["__static_langdata"]) || $refresh === true) {
$_A["__static_langdata"] = [];
$language = trim(Request::header("\x6c\x61\x6e\x67\x75\x61\x67\x65"));
$langpath = resource_path("\x6c\x61\x6e\x67\x2f" . $language . "\x2f\x67\x65\x6e\x65\x72\x61\x6c\x2e\x6a\x73\x6f\x6e");
if (file_exists($langpath)) {
$data = json_decode(file_get_contents($langpath), true);
if (is_array($data)) {
$_A["__static_langdata"] = $data;
}
}
}
return $_A["__static_langdata"];
}

/**
     * JSON返回
     * @param $param
     * @return string
     */
public static function jsonEcho($param)
{
global $_GPC;
 
$json = json_encode($param);
$callback = $_GPC["\x63\x61\x6c\x6c\x62\x61\x63\x6b"];
if ($callback) {
return $callback . "\x28" . $json . "\x29";
} else {
return $json;
}
}

/**
     * 数组返回 正确
     * @param $msg
     * @param array $data
     * @param int $ret
     * @return array
     */
public static function retSuccess($msg, $data = [], $ret = 1)
{
return array(
"\x72\x65\x74" => $ret,
"\x6d\x73\x67" => self::Lang($msg),
"\x64\x61\x74\x61" => $data
);
}

/**
     * 数组返回 错误
     * @param $msg
     * @param array $data
     * @param int $ret
     * @return array
     */
public static function retError($msg, $data = [], $ret = 0)
{
return array(
"\x72\x65\x74" => $ret,
"\x6d\x73\x67" => self::Lang($msg),
"\x64\x61\x74\x61" => $data
);
}

/**
     * Ajax 错误返回
     * @param $msg
     * @param array $data
     * @param int $ret
     * @param int $abortCode
     * @return array|void
     */
public static function ajaxError($msg, $data = [], $ret = 0, $abortCode = 404)
{
if (Request::input("\x5f\x5f\x41\x63\x63\x65\x73\x73\x2d\x43\x6f\x6e\x74\x72\x6f\x6c\x2d\x41\x6c\x6c\x6f\x77\x2d\x4f\x72\x69\x67\x69\x6e") || Request::header("\x43\x6f\x6e\x74\x65\x6e\x74\x2d\x54\x79\x70\x65") === "\x61\x70\x70\x6c\x69\x63\x61\x74\x69\x6f\x6e\x2f\x6a\x73\x6f\x6e") {
return Base::retError($msg, $data, $ret);
}else{
return abort($abortCode, $msg);
}
}

/**
     * JSON返回 正确
     * @param $msg
     * @param array $data
     * @param int $ret
     * @return string
     */
public static function jsonSuccess($msg, $data = [], $ret = 1)
{
return Base::jsonEcho(Base::retSuccess($msg, $data, $ret));
}

/**
     * JSON返回 错误
     * @param $msg
     * @param array $data
     * @param int $ret
     * @return string
     */
public static function jsonError($msg, $data = [], $ret = 0)
{
return Base::jsonEcho(Base::retError($msg, $data, $ret));
}

/**
     * 是否错误
     * @param $param
     * @return bool
     */
public static function isError($param)
{
return intval($param["\x72\x65\x74"]) <= 0;
}

/**
     * 异常模板
     * @param $msg
     * @param bool $catch
     * @return bool
     */
public static function Exce($msg, $catch = false)
{
if ($catch === false) {
return "{{ExceMsg:".$msg.":ExceMsg}}";
}else{
if (Base::strExists($msg . "", "{{ExceMsg:") && Base::strExists($msg . "", ":ExceMsg}}")) {
$msg = Base::getMiddle($msg, "{{ExceMsg:", ":ExceMsg}}");
$catch = $msg?$msg:$catch;
}
return $catch;
}
}

/**
     * 获取数组的第几个值
     * @param $arr
     * @param int $i
     * @return array
     */
public static function getArray($arr, $i = 1)
{
$array = [];
$j = 1;
foreach ($arr AS $item) {
$array[] = $item;
if ($i >= $j) {
break;
}
$j++;
}
return $array;
}

/**
     * 小时转天/小时
     * @param $hour
     * @return string
     */
public static function forumHourDay($hour)
{
$hour = intval($hour);
if ($hour > 24) {
$day = floor($hour / 24);
$hour-= $day * 24;
return $day."\xe5\xa4\xa9".$hour."\xe5\xb0\x8f\xe6\x97\xb6";
}
return $hour."\xe5\xb0\x8f\xe6\x97\xb6";
}

/**
     * 时间格式化
     * @param $date
     * @return false|string
     */
public static function forumDate($date)
{
$dur = time() - $date;
if ($date > strtotime(date("Y-m-d"))) {
 
if ($dur < 60) {
return max($dur, 1) . "\xe7\xa7\x92\xe5\x89\x8d";
} elseif ($dur < 3600) {
return floor($dur / 60) . "\xe5\x88\x86\xe9\x92\x9f\xe5\x89\x8d";
} elseif ($dur < 86400) {
return floor($dur / 3600) . "\xe5\xb0\x8f\xe6\x97\xb6\xe5\x89\x8d";
} else {
return date("H:i", $date);
}
} elseif ($date > strtotime(date("Y-m-d", strtotime("-1 day")))) {
 
return "\xe6\x98\xa8\xe5\xa4\xa9";
} elseif ($date > strtotime(date("Y-m-d", strtotime("-2 day")))) {
 
return "\xe5\x89\x8d\xe5\xa4\xa9";
} elseif ($dur > 86400) {
 
return floor($dur / 86400) . "\xe5\xa4\xa9\xe5\x89\x8d";
}
return date("Y-m-d", $date);
}

/**
     * 获取时间戳今天的第一秒时间戳
     * @param $time
     * @return false|int
     */
public static function dayTimeF($time)
{
return strtotime(date("Y-m-d 00:00:00", self::isNumber($time) ? $time : strtotime($time)));
}

/**
     * 获取时间戳今天的最后一秒时间戳
     * @param $time
     * @return false|int
     */
public static function dayTimeE($time)
{
return strtotime(date("Y-m-d 23:59:59", self::isNumber($time) ? $time : strtotime($time)));
}

/**
     * 用户名、邮箱、手机账号、银行卡号中间字符串以*隐藏
     * @param $str
     * @return mixed|string
     */
public static function cardFormat($str)
{
if (strpos($str, "\x40")) {
$email_array = explode("@", $str);
$prevfix = (strlen($email_array[0]) < 4) ? "" : substr($str, 0, 3);  
$count = 0;
$str = preg_replace("\x2f\x28\x5b\x5c\x64\x5c\x77\x2b\x5f\x2d\x5d\x7b\x30\x2c\x31\x30\x30\x7d\x29\x40\x2f", "\x2a\x2a\x2a\x40", $str, -1, $count);
return $prevfix . $str;
}
if (Base::isMobile($str)) {
return substr($str, 0, 3) . "****" . substr($str, -4);
}
$pattern = "\x2f\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x30\x2c\x7d\x29\x3f\x2f\x69";
if (preg_match($pattern, $str)) {
return preg_replace($pattern, "\x24\x31\x20\x2a\x2a\x2a\x2a\x20\x2a\x2a\x2a\x2a\x20\x2a\x2a\x2a\x2a\x20\x24\x35", $str);
}
$pattern = "\x2f\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x30\x2c\x7d\x29\x3f\x2f\x69";
if (preg_match($pattern, $str)) {
return preg_replace($pattern, "\x24\x31\x20\x2a\x2a\x2a\x2a\x20\x2a\x2a\x2a\x2a\x20\x24\x34", $str);
}
$pattern = "\x2f\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x34\x7d\x29\x28\x5b\x5c\x64\x5d\x7b\x30\x2c\x7d\x29\x3f\x2f\x69";
if (preg_match($pattern, $str)) {
return preg_replace($pattern, "\x24\x31\x20\x2a\x2a\x2a\x2a\x20\x24\x33", $str);
}
return substr($str, 0, 3) . "***" . substr($str, -1);
}

/**
     * 数字每4位加一空格
     * @param $str
     * @param string $interval
     * @return string
     */
public static function fourFormat($str, $interval = " ")
{
if (!is_numeric($str)) return $str;
 
$text = "";
for ($i = 0; $i < strlen($str); $i++) {
$text .= $str[$i];
if ($i % 4 == 3) {
$text .= $interval;
}
}
return $text;
}

/**
     * 保留两位小数点
     * @param $str
     * @param bool $float
     * @return float
     */
public static function twoFloat($str, $float = false)
{
$str = sprintf("%.2f", floatval($str));
if ($float === true) {
$str = floatval($str);
}
return $str;
}

/**
     * 获取时间戳
     * @param bool $refresh
     * @return int
     */
public static function time($refresh = false)
{
global $_A;
if (!isset($_A["__static_time"]) || $refresh === true) {
$_A["__static_time"] = time();
}
return $_A["__static_time"];
}

/**
     * 获取毫秒时间戳
     * @return float
     */
public static function msecTime()
{
list($msec, $sec) = explode("\x20", microtime());
$time = explode(".", $sec . ($msec * 1000));
return $time[0];
}

/**
     * 时间差(不够1个小时算一个小时)
     * @param int $s    开始时间戳
     * @param int $e    结束时间戳
     * @return string
     */
public static function timeDiff($s, $e)
{
$d = $e - $s;
if ($d > 86400) {
$day = floor($d / 86400);
$hour = ceil(($d - ($day * 86400)) / 3600);
if ($hour > 0) {
return $day . "\xe5\xa4\xa9" . $hour . "\xe5\xb0\x8f\xe6\x97\xb6";
} else {
return $day . "\xe5\xa4\xa9";
}
} elseif ($d > 3600) {
return ceil($d / 3600) . "\xe5\xb0\x8f\xe6\x97\xb6";
} elseif ($d > 60) {
return ceil($d / 60) . "\xe5\x88\x86\xe9\x92\x9f";
} elseif ($d > 1) {
return "\x31\xe5\x88\x86\xe9\x92\x9f\xe5\x86\x85";
} else {
return "\x30\xe7\xa7\x92";
}
}

/**
     * 获取IP地址
     * @return string
     */
public static function getIp()
{
global $_A;
if (!isset($_A["__static_ip"])) {
if (getenv("\x48\x54\x54\x50\x5f\x43\x4c\x49\x45\x4e\x54\x5f\x49\x50") and strcasecmp(getenv("\x48\x54\x54\x50\x5f\x43\x4c\x49\x45\x4e\x54\x5f\x49\x50"), "\x75\x6e\x6b\x6e\x6f\x77\x6e")) {
$onlineip = getenv("\x48\x54\x54\x50\x5f\x43\x4c\x49\x45\x4e\x54\x5f\x49\x50");
} elseif (getenv("\x48\x54\x54\x50\x5f\x58\x5f\x46\x4f\x52\x57\x41\x52\x44\x45\x44\x5f\x46\x4f\x52") and strcasecmp(getenv("\x48\x54\x54\x50\x5f\x58\x5f\x46\x4f\x52\x57\x41\x52\x44\x45\x44\x5f\x46\x4f\x52"), "\x75\x6e\x6b\x6e\x6f\x77\x6e")) {
$onlineip = getenv("\x48\x54\x54\x50\x5f\x58\x5f\x46\x4f\x52\x57\x41\x52\x44\x45\x44\x5f\x46\x4f\x52");
} elseif (getenv("\x52\x45\x4d\x4f\x54\x45\x5f\x41\x44\x44\x52") and strcasecmp(getenv("\x52\x45\x4d\x4f\x54\x45\x5f\x41\x44\x44\x52"), "\x75\x6e\x6b\x6e\x6f\x77\x6e")) {
$onlineip = getenv("\x52\x45\x4d\x4f\x54\x45\x5f\x41\x44\x44\x52");
} elseif (isset($_SERVER["\x52\x45\x4d\x4f\x54\x45\x5f\x41\x44\x44\x52"]) and $_SERVER["\x52\x45\x4d\x4f\x54\x45\x5f\x41\x44\x44\x52"] and strcasecmp($_SERVER["\x52\x45\x4d\x4f\x54\x45\x5f\x41\x44\x44\x52"], "\x75\x6e\x6b\x6e\x6f\x77\x6e")) {
$onlineip = $_SERVER["\x52\x45\x4d\x4f\x54\x45\x5f\x41\x44\x44\x52"];
} elseif (Request::header("\x58\x2d\x52\x65\x61\x6c\x2d\x49\x50")) {
$onlineip = Request::header("\x58\x2d\x52\x65\x61\x6c\x2d\x49\x50");
} else {
$onlineip = "\x30\x2c\x30\x2c\x30\x2c\x30";
}
preg_match("/\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}/", $onlineip, $match);
$_A["__static_ip"] = $match[0] ?? "\x75\x6e\x6b\x6e\x6f\x77\x6e";
}
return $_A["__static_ip"];
}

/**
     * 获取IP地址
     * @param string $ip
     * @return array|mixed
     */
public static function getIpInfo($ip = "")
{
if (empty($ip)) {
$ip = self::getIp();
}
$cacheKey = "getIpInfo::" . md5($ip);
$result = Cache::rememberForever($cacheKey, function() use ($ip) {
return Ihttp::ihttp_request("http://ip.taobao.com/service/getIpInfo.php?accessKey=alibaba-inc&ip=" . $ip, [], [], 8);
});
if (Base::isError($result)) {
return $result;
}
$data = json_decode($result["\x64\x61\x74\x61"], true);
if (!is_array($data) || intval($data["\x63\x6f\x64\x65"]) != 0) {
Cache::forget($cacheKey);
return Base::retError("error ip: -1");
}
$data = $data["\x64\x61\x74\x61"];
if (!is_array($data) || !isset($data["\x63\x6f\x75\x6e\x74\x72\x79"])) {
return Base::retError("error ip: -2");
}
$data["\x74\x65\x78\x74"] = $data["\x63\x6f\x75\x6e\x74\x72\x79"];
$data["\x74\x65\x78\x74\x53\x6d\x61\x6c\x6c"] = $data["\x63\x6f\x75\x6e\x74\x72\x79"];
if ($data["\x72\x65\x67\x69\x6f\x6e"] && $data["\x72\x65\x67\x69\x6f\x6e"] != $data["\x63\x6f\x75\x6e\x74\x72\x79"] && $data["\x72\x65\x67\x69\x6f\x6e"] != "XX") {
$data["\x74\x65\x78\x74"].= " " . $data["\x72\x65\x67\x69\x6f\x6e"];
$data["\x74\x65\x78\x74\x53\x6d\x61\x6c\x6c"] = $data["\x72\x65\x67\x69\x6f\x6e"];
}
if ($data["\x63\x69\x74\x79"] && $data["\x63\x69\x74\x79"] != $data["\x72\x65\x67\x69\x6f\x6e"] && $data["\x63\x69\x74\x79"] != "XX") {
$data["\x74\x65\x78\x74"].= " " . $data["\x63\x69\x74\x79"];
$data["\x74\x65\x78\x74\x53\x6d\x61\x6c\x6c"].= " " . $data["\x63\x69\x74\x79"];
}
if ($data["\x63\x6f\x75\x6e\x74\x79"] && $data["\x63\x6f\x75\x6e\x74\x79"] != $data["\x63\x69\x74\x79"] && $data["\x63\x6f\x75\x6e\x74\x79"] != "XX") {
$data["\x74\x65\x78\x74"].= " " . $data["\x63\x6f\x75\x6e\x74\x79"];
$data["\x74\x65\x78\x74\x53\x6d\x61\x6c\x6c"].= " " . $data["\x63\x6f\x75\x6e\x74\x79"];
}
return Base::retSuccess("success", $data);
}

/**
     * 是否是中国IP：-1错误、1是、0否
     * @param string $ip
     * @return int
     */
public static function isCnIp($ip = "")
{
if (empty($ip)) {
$ip = self::getIp();
}
$cacheKey = "isCnIp::" . md5($ip);
 
$result = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($ip) {
$file = dirname(__FILE__) . "\x2f\x69\x70\x2f\x61\x6c\x6c\x5f\x63\x6e\x2e\x74\x78\x74";
if (!file_exists($file)) {
return -1;
}
$in = false;
$myFile = fopen($file, "r");
$i = 0;
while (!feof($myFile)) {
$i++;
$cidr = trim(fgets($myFile));
if (Base::ipInRange($ip, $cidr)) {
$in = true;
break;
}
}
fclose($myFile);
return $in ? 1 : 0;
});
if ($result === -1) {
Cache::forget($cacheKey);
}
 
return intval($result);
}

/**
     * 验证IP地址范围
     * $range 支持多种写法
     *  - Wildcard： 1.2.3.*
     *  - CIRD：1.2.3/24 或者 1.2.3.4/255.255.255.0
     *  - Start-End: 1.2.3.0-1.2.3.255
     * @param $ip
     * @param $range
     * @return bool
     */
public static function ipInRange($ip, $range)
{
if (substr_count($ip, "\x2e") == 3 && $ip == $range) {
return true;
}
if (strpos($range, "\x2f") !== false) {
list($range, $netmask) = explode("\x2f", $range, 2);
if (strpos($netmask, "\x2e") !== false) {
$netmask = str_replace("\x2a", "\x30", $netmask);
$netmask_dec = ip2long($netmask);
return ((ip2long($ip) & $netmask_dec) == (ip2long($range) & $netmask_dec));
} else {
$x = explode("\x2e", $range);
while (count($x) < 4) {
$x[] = "\x30";
}
list($a, $b, $c, $d) = $x;
$range = sprintf("%u.%u.%u.%u", empty($a) ? "\x30" : $a, empty($b) ? "\x30" : $b, empty($c) ? "\x30" : $c, empty($d) ? "\x30" : $d);
$range_dec = ip2long($range);
$ip_dec = ip2long($ip);
$wildcard_dec = pow(2, (32 - $netmask)) - 1;
$netmask_dec = ~$wildcard_dec;
return (($ip_dec & $netmask_dec) == ($range_dec & $netmask_dec));
}
} else {
if (strpos($range, "\x2a") !== false) {
$lower = str_replace("\x2a", "\x30", $range);
$upper = str_replace("\x2a", "\x32\x35\x35", $range);
$range = "$lower-$upper";
}
if (strpos($range, "\x2d") !== false) {
list($lower, $upper) = explode("\x2d", $range, 2);
$lower_dec = (float)sprintf("%u", ip2long($lower));
$upper_dec = (float)sprintf("%u", ip2long($upper));
$ip_dec = (float)sprintf("%u", ip2long($ip));
return (($ip_dec >= $lower_dec) && ($ip_dec <= $upper_dec));
}
return false;
}
}

/**
     * php://input 字符串解析到变量并获取指定值
     * @param $key
     * @return array
     */
public static function getContentsParse($key)
{
parse_str(Request::getContent(), $input);
if ($key) {
$input = isset($input[$key]) ? $input[$key] : array();
}
return is_array($input) ? $input : array($input);
}

/**
     * php://input 字符串解析到变量并获取指定值
     * @param $key
     * @param null $default
     * @return mixed|null
     */
public static function getContentValue($key, $default = null)
{
global $_A;
if (!isset($_A["__static_input_content"])) {
parse_str(Request::getContent(), $input);
$_A["__static_input_content"] = $input;
}
return isset($_A["__static_input_content"][$key]) ? $_A["__static_input_content"][$key] : $default;
}

public static function getPostValue($key, $default = null)
{
return self::getContentValue($key, $default);
}

/**
     * 多维 array_values
     * @param $array
     * @param string $keyName
     * @param string $valName
     * @return array
     */
public static function array_values_recursive($array, $keyName = "\x6b\x65\x79", $valName = "\x69\x74\x65\x6d") {
if (is_array($array) && count($array) > 0) {
$temp = [];
foreach ($array as $key => $value) {
$continue = false;
if (is_array($value) && count($value) > 0) {
$continue = true;
foreach ($value AS $item) {
if (!is_array($item)) {
$continue = false;
break;
}
}
}
$temp[] = [
$keyName => $key,
$valName => $continue ? self::array_values_recursive($value, $keyName, $valName) : $value,
];
}
return $temp;
}
return $array;
}

/**
     * 获取tonken
     * @return string
     */
public static function getToken()
{
global $_A;
if (!isset($_A["__static_token"])) {
$_A["__static_token"] = Base::nullShow(Request::header("\x74\x6f\x6b\x65\x6e"), Request::input("\x74\x6f\x6b\x65\x6e"));
}
return $_A["__static_token"];
}

/**
     * 设置tonken
     * @param $token
     */
public static function setToken($token)
{
global $_A;
$_A["__static_token"] = $token;
}

/**
     * 是否微信
     * @return bool
     */
public static function isWechat()
{
return strpos(Request::server("\x48\x54\x54\x50\x5f\x55\x53\x45\x52\x5f\x41\x47\x45\x4e\x54"), "\x4d\x69\x63\x72\x6f\x4d\x65\x73\x73\x65\x6e\x67\x65\x72") !== false;
}

/**
     * 获取浏览器类型
     * @return string
     */
public static function browser()
{
$user_agent = Request::server("\x48\x54\x54\x50\x5f\x55\x53\x45\x52\x5f\x41\x47\x45\x4e\x54");
if (strpos($user_agent, "\x41\x6c\x69\x70\x61\x79\x43\x6c\x69\x65\x6e\x74") !== false) {
return "\x61\x6c\x69\x70\x61\x79";
}elseif (strpos($user_agent, "\x4d\x69\x63\x72\x6f\x4d\x65\x73\x73\x65\x6e\x67\x65\x72") !== false) {
return "\x77\x65\x69\x78\x69\x6e";
}else{
return "\x6e\x6f\x6e\x65";
}
}

/**
     * 返回根据距离sql排序语句
     * @param $lat
     * @param $lng
     * @param string $latName
     * @param string $lngName
     * @return string
     */
public static function acos($lat , $lng, $latName = "\x6c\x61\x74", $lngName = "\x6c\x6e\x67") {
$lat = floatval($lat);
$lng = floatval($lng);
return "\x41\x43\x4f\x53\x28\x0a\x09\x09\x53\x49\x4e\x28\x28".$lat."\x20\x2a\x20\x33\x2e\x31\x34\x31\x35\x29\x20\x2f\x20\x31\x38\x30\x29\x20\x2a\x20\x53\x49\x4e\x28\x28".$latName."\x20\x2a\x20\x33\x2e\x31\x34\x31\x35\x29\x20\x2f\x20\x31\x38\x30\x29\x20\x2b\x20\x43\x4f\x53\x28\x28".$lat."\x20\x2a\x20\x33\x2e\x31\x34\x31\x35\x29\x20\x2f\x20\x31\x38\x30\x29\x20\x2a\x20\x43\x4f\x53\x28\x28".$latName."\x20\x2a\x20\x33\x2e\x31\x34\x31\x35\x29\x20\x2f\x20\x31\x38\x30\x29\x20\x2a\x20\x43\x4f\x53\x28\x0a\x09\x09\x09\x28".$lng."\x20\x2a\x20\x33\x2e\x31\x34\x31\x35\x29\x20\x2f\x20\x31\x38\x30\x20\x2d\x20\x28".$lngName."\x20\x2a\x20\x33\x2e\x31\x34\x31\x35\x29\x20\x2f\x20\x31\x38\x30\x0a\x09\x09\x29\x0a\x09\x29\x20\x2a\x20\x36\x33\x38\x30";
}

/**
     * 获取分页详细信息
     * @param LengthAwarePaginator $lists
     * @param bool $getTotal
     * @return array
     */
public static function getPageInfo(LengthAwarePaginator $lists, $getTotal = true)
{
return [
"currentPage" => $lists->currentPage(),
"firstItem" => $lists->firstItem(),
"hasMorePages" => $lists->hasMorePages(),
"lastItem" => $lists->lastItem(),
"lastPage" => $lists->lastPage(),
"nextPageUrl" => $lists->nextPageUrl(),
"previousPageUrl" => $lists->previousPageUrl(),
"perPage" => $lists->perPage(),
"total" => $getTotal === true ? $lists->total() : -1,
];
}

/**
     * 获取分页数据
     * @param $lists
     * @param bool $getTotal
     * @return array
     */
public static function getPageList($lists, $getTotal = true)
{
$data = Base::getPageInfo($lists, $getTotal);
$data["\x6c\x69\x73\x74\x73"] = Base::coll2array($lists);
return $data;
}

/**
     * 获取每页数量
     * @param $max
     * @param $default
     * @param string $inputName
     * @return mixed
     */
public static function getPaginate($max, $default, $inputName = "\x70\x61\x67\x65\x73\x69\x7a\x65") {
return Min(Max(Base::nullShow(Request::input($inputName), $default), 1), $max);
}

/**
     * image64图片保存
     * @param array $param [ image64=带前缀的base64, path=>文件路径, fileName=>文件名称, scale=>[压缩原图宽,高, 压缩方式] ]
     * @return array [name=>文件名, size=>文件大小(单位KB),file=>绝对地址, path=>相对地址, url=>全路径地址, ext=>文件后缀名]
     */
public static function image64save($param)
{
$imgBase64 = $param["\x69\x6d\x61\x67\x65\x36\x34"];
if (preg_match("\x2f\x5e\x28\x64\x61\x74\x61\x3a\x5c\x73\x2a\x69\x6d\x61\x67\x65\x5c\x2f\x28\x5c\x77\x2b\x29\x3b\x62\x61\x73\x65\x36\x34\x2c\x29\x2f", $imgBase64, $res)) {
$extension = $res[2];
if (!in_array($extension, ["\x70\x6e\x67", "\x6a\x70\x67", "\x6a\x70\x65\x67", "\x67\x69\x66"])) {
return Base::retError("\xe5\x9b\xbe\xe7\x89\x87\xe6\xa0\xbc\xe5\xbc\x8f\xe9\x94\x99\xe8\xaf\xaf\xef\xbc\x81");
}
$scaleName = "";
if ($param["\x66\x69\x6c\x65\x4e\x61\x6d\x65"]) {
$fileName = basename($param["\x66\x69\x6c\x65\x4e\x61\x6d\x65"]);
}else{
if ($param["\x73\x63\x61\x6c\x65"] && is_array($param["\x73\x63\x61\x6c\x65"])) {
list($width, $height) = $param["\x73\x63\x61\x6c\x65"];
if ($width > 0 || $height > 0) {
$scaleName = "_{WIDTH}x{HEIGHT}";
if (isset($param["\x73\x63\x61\x6c\x65"][2])) {
$scaleName.= $param["\x73\x63\x61\x6c\x65"][2];
}
}
}
$fileName = "\x70\x61\x73\x74\x65\x5f" . md5($imgBase64) . "\x2e" . $extension;
$scaleName = md5_file($imgBase64) . $scaleName . "\x2e" . $extension;
}
$fileDir = $param["\x70\x61\x74\x68"];
$filePath = Base::uploadPath($fileDir) . DIRECTORY_SEPARATOR;
Base::makeDir($filePath);
if (file_put_contents($filePath . $fileName, base64_decode(str_replace($res[1], "", $imgBase64)))) {
$fileSize = filesize($filePath . $fileName);
$array = [
"name" => $fileName,  
"size" => Base::twoFloat($fileSize / 1024, true),  
"file" => $filePath . $fileName,  
"path" => $fileDir . $fileName,  
"url" => Base::fillUrl($fileDir . $fileName),  
"thumb" => "",  
"width" => -1,  
"height" => -1,  
"ext" => $extension,  
];
if (in_array($extension, ["\x70\x6e\x67", "\x6a\x70\x67", "\x6a\x70\x65\x67", "\x67\x69\x66"])) {
 
$paramet = getimagesize($array["\x66\x69\x6c\x65"]);
$array["\x77\x69\x64\x74\x68"] = $paramet[0];
$array["\x68\x65\x69\x67\x68\x74"] = $paramet[1];
 
if ($param["\x73\x63\x61\x6c\x65"] && is_array($param["\x73\x63\x61\x6c\x65"])) {
list($width, $height) = $param["\x73\x63\x61\x6c\x65"];
if (($width > 0 && $array["\x77\x69\x64\x74\x68"] > $width) || ($height > 0 && $array["\x68\x65\x69\x67\x68\x74"] > $height)) {
$cut = ($width > 0 && $height > 0) ? 1 : -1;
$cut = $param["\x73\x63\x61\x6c\x65"][2] ?? $cut;
 
$tmpFile = $array["\x66\x69\x6c\x65"] . "\x5f\x74\x6d\x70\x2e\x6a\x70\x67";
if (Base::imgThumb($array["\x66\x69\x6c\x65"], $tmpFile, $width, $height, $cut)) {
$tmpSize = filesize($tmpFile);
if ($tmpSize > $fileSize) {
@unlink($tmpFile);
}else{
@unlink($array["\x66\x69\x6c\x65"]);
rename($tmpFile, $array["\x66\x69\x6c\x65"]);
}
}
 
$paramet = getimagesize($array["\x66\x69\x6c\x65"]);
$array["\x77\x69\x64\x74\x68"] = $paramet[0];
$array["\x68\x65\x69\x67\x68\x74"] = $paramet[1];
 
if ($scaleName) {
$scaleName = str_replace(["\x7b\x57\x49\x44\x54\x48\x7d", "\x7b\x48\x45\x49\x47\x48\x54\x7d"], [$array["\x77\x69\x64\x74\x68"], $array["\x68\x65\x69\x67\x68\x74"]], $scaleName);
if (rename($array["\x66\x69\x6c\x65"], Base::rightDelete($array["\x66\x69\x6c\x65"], $fileName) . $scaleName)) {
$array["\x66\x69\x6c\x65"] = Base::rightDelete($array["\x66\x69\x6c\x65"], $fileName) . $scaleName;
$array["\x70\x61\x74\x68"] = Base::rightDelete($array["\x70\x61\x74\x68"], $fileName) . $scaleName;
$array["\x75\x72\x6c"] = Base::rightDelete($array["\x75\x72\x6c"], $fileName) . $scaleName;
}
}
}
}
 
$array["\x74\x68\x75\x6d\x62"] = $array["\x70\x61\x74\x68"];
if (Base::imgThumb($array["\x66\x69\x6c\x65"], $array["\x66\x69\x6c\x65"]."_thumb.jpg", 180, 0)) {
$array["\x74\x68\x75\x6d\x62"].= "_thumb.jpg";
}
$array["\x74\x68\x75\x6d\x62"] = Base::fillUrl($array["\x74\x68\x75\x6d\x62"]);
}
return Base::retSuccess("\x73\x75\x63\x63\x65\x73\x73", $array);
}
}
return Base::retError("\xe5\x9b\xbe\xe7\x89\x87\xe4\xbf\x9d\xe5\xad\x98\xe5\xa4\xb1\xe8\xb4\xa5\xef\xbc\x81");
}

/**
     * 上传文件
     * @param array $param [ type=[文件类型], file=>Request::file, path=>文件路径, fileName=>文件名称, scale=>[压缩原图宽,高, 压缩方式], size=>限制大小KB, autoThumb=>false不要自动生成缩略图 ]
     * @return array [name=>原文件名, size=>文件大小(单位KB),file=>绝对地址, path=>相对地址, url=>全路径地址, ext=>文件后缀名]
     */
public static function upload($param)
{
$file = $param["\x66\x69\x6c\x65"];
if (empty($file)) {
return Base::retError("您没有选择要上传的文件！");
}
if($file->isValid()){
Base::makeDir(Base::uploadPath($param["\x70\x61\x74\x68"]));
 
switch ($param["\x74\x79\x70\x65"]) {
case "\x70\x6e\x67":
$type = ["\x70\x6e\x67"];
break;
case "\x70\x6e\x67\x2b\x6a\x70\x67":
$type = ["\x6a\x70\x67", "\x6a\x70\x65\x67", "\x70\x6e\x67"];
break;
case "\x69\x6d\x61\x67\x65":
$type = ["\x6a\x70\x67", "\x6a\x70\x65\x67", "\x67\x69\x66", "\x70\x6e\x67"];
break;
case "\x76\x69\x64\x65\x6f":
$type = ["\x72\x6d", "\x72\x6d\x76\x62", "\x77\x6d\x76", "\x61\x76\x69", "\x6d\x70\x67", "\x6d\x70\x65\x67", "\x6d\x70\x34"];
break;
case "\x61\x75\x64\x69\x6f":
$type = ["\x6d\x70\x33", "\x77\x6d\x61", "\x77\x61\x76", "\x61\x6d\x72"];
break;
case "\x65\x78\x63\x65\x6c":
$type = ["\x78\x6c\x73", "\x78\x6c\x73\x78"];
break;
case "\x61\x70\x70":
$type = ["\x61\x70\x6b"];
break;
case "\x7a\x69\x70":
$type = ["\x7a\x69\x70"];
break;
case "\x66\x69\x6c\x65":
$type = ["\x6a\x70\x67", "\x6a\x70\x65\x67", "\x70\x6e\x67", "\x67\x69\x66", "\x64\x6f\x63", "\x64\x6f\x63\x78", "\x78\x6c\x73", "\x78\x6c\x73\x78", "\x70\x70\x74", "\x70\x70\x74\x78", "\x74\x78\x74", "\x65\x73\x70", "\x70\x64\x66", "\x72\x61\x72", "\x7a\x69\x70", "\x67\x7a", "\x61\x69", "\x61\x76\x69", "\x62\x6d\x70", "\x63\x64\x72", "\x65\x70\x73", "\x6d\x6f\x76", "\x6d\x70\x33", "\x6d\x70\x34", "\x70\x72", "\x70\x73\x64", "\x73\x76\x67", "\x74\x69\x66"];
break;
default:
return Base::retError("\xe9\x94\x99\xe8\xaf\xaf\xe7\x9a\x84\xe7\xb1\xbb\xe5\x9e\x8b\xe5\x8f\x82\xe6\x95\xb0");
}
$extension = strtolower($file->getClientOriginalExtension());
if ($type && is_array($type) && !in_array($extension, $type)) {
return Base::retError(["\xe6\x96\x87\xe4\xbb\xb6\xe6\xa0\xbc\xe5\xbc\x8f\xe9\x94\x99\xe8\xaf\xaf\xef\xbc\x8c\xe9\x99\x90\xe5\x88\xb6\xe7\xb1\xbb\xe5\x9e\x8b\xef\xbc\x9a\x25\xef\xbc\x81", implode(",", $type)]);
}
try {
$fileSize = $file->getSize();
if ($param["\x73\x69\x7a\x65"] > 0 && $fileSize > $param["\x73\x69\x7a\x65"] * 1024) {
return Base::retError(["\xe6\x96\x87\xe4\xbb\xb6\xe5\xa4\xa7\xe5\xb0\x8f\xe8\xb6\x85\xe9\x99\x90\xef\xbc\x8c\xe6\x9c\x80\xe5\xa4\xa7\xe9\x99\x90\xe5\x88\xb6\xef\xbc\x9a\x25\x4b\x42\xef\xbc\x81", $param["\x73\x69\x7a\x65"]]);
}
} catch (Exception $e) {
$fileSize = 0;
}
$scaleName = "";
if ($param["\x66\x69\x6c\x65\x4e\x61\x6d\x65"]) {
$fileName = basename($param["\x66\x69\x6c\x65\x4e\x61\x6d\x65"]);
}else{
if ($param["\x73\x63\x61\x6c\x65"] && is_array($param["\x73\x63\x61\x6c\x65"])) {
list($width, $height) = $param["\x73\x63\x61\x6c\x65"];
if ($width > 0 || $height > 0) {
$scaleName = "_{WIDTH}x{HEIGHT}";
if (isset($param["\x73\x63\x61\x6c\x65"][2])) {
$scaleName.= $param["\x73\x63\x61\x6c\x65"][2];
}
}
}
$fileName = md5_file($file) . "\x2e" . $extension;
$scaleName = md5_file($file) . $scaleName . "\x2e" . $extension;
}
 
$file->move(Base::uploadPath($param["\x70\x61\x74\x68"]), $fileName);
 
$array = [
"name" => $file->getClientOriginalName(),  
"size" => Base::twoFloat($fileSize / 1024, true),  
"file" => Base::uploadPath($param["\x70\x61\x74\x68"].$fileName),  
"path" => $param["\x70\x61\x74\x68"].$fileName,  
"url" => Base::fillUrl($param["\x70\x61\x74\x68"].$fileName),  
"thumb" => "",  
"width" => -1,  
"height" => -1,  
"ext" => $extension,  
];
if (!is_file($array["\x66\x69\x6c\x65"])) {
return Base::retError("\xe4\xb8\x8a\xe4\xbc\xa0\xe5\xa4\xb1\xe8\xb4\xa5\xef\xbc\x81");
}
 
if (in_array($extension, ["\x6a\x70\x67", "\x6a\x70\x65\x67"]) && function_exists("\x65\x78\x69\x66\x5f\x72\x65\x61\x64\x5f\x64\x61\x74\x61")) {
$data = imagecreatefromstring(file_get_contents($array["\x66\x69\x6c\x65"]));
$exif = @exif_read_data($array["\x66\x69\x6c\x65"]);
if (!empty($exif["\x4f\x72\x69\x65\x6e\x74\x61\x74\x69\x6f\x6e"])) {
switch ($exif["\x4f\x72\x69\x65\x6e\x74\x61\x74\x69\x6f\x6e"]) {
case 8:
$data = imagerotate($data, 90, 0);
break;
case 3:
$data = imagerotate($data, 180, 0);
break;
case 6:
$data = imagerotate($data, -90, 0);
break;
default:
$data = null;
break;
}
if ($data !== null) {
imagejpeg($data, $array["\x66\x69\x6c\x65"]);
}
}
}
 
if (in_array($extension, ["\x6a\x70\x67", "\x6a\x70\x65\x67", "\x67\x69\x66", "\x70\x6e\x67"])) {
 
$paramet = getimagesize($array["\x66\x69\x6c\x65"]);
$array["\x77\x69\x64\x74\x68"] = $paramet[0];
$array["\x68\x65\x69\x67\x68\x74"] = $paramet[1];
 
if ($param["\x73\x63\x61\x6c\x65"] && is_array($param["\x73\x63\x61\x6c\x65"])) {
list($width, $height) = $param["\x73\x63\x61\x6c\x65"];
if (($width > 0 && $array["\x77\x69\x64\x74\x68"] > $width) || ($height > 0 && $array["\x68\x65\x69\x67\x68\x74"] > $height)) {
$cut = ($width > 0 && $height > 0) ? 1 : -1;
$cut = $param["\x73\x63\x61\x6c\x65"][2] ?? $cut;
 
$tmpFile = $array["\x66\x69\x6c\x65"] . "\x5f\x74\x6d\x70\x2e\x6a\x70\x67";
if (Base::imgThumb($array["\x66\x69\x6c\x65"], $tmpFile, $width, $height, $cut)) {
$tmpSize = filesize($tmpFile);
if ($tmpSize > $fileSize) {
@unlink($tmpFile);
}else{
@unlink($array["\x66\x69\x6c\x65"]);
rename($tmpFile, $array["\x66\x69\x6c\x65"]);
}
}
 
$paramet = getimagesize($array["\x66\x69\x6c\x65"]);
$array["\x77\x69\x64\x74\x68"] = $paramet[0];
$array["\x68\x65\x69\x67\x68\x74"] = $paramet[1];
 
if ($scaleName) {
$scaleName = str_replace(["\x7b\x57\x49\x44\x54\x48\x7d", "\x7b\x48\x45\x49\x47\x48\x54\x7d"], [$array["\x77\x69\x64\x74\x68"], $array["\x68\x65\x69\x67\x68\x74"]], $scaleName);
if (rename($array["\x66\x69\x6c\x65"], Base::rightDelete($array["\x66\x69\x6c\x65"], $fileName) . $scaleName)) {
$array["\x66\x69\x6c\x65"] = Base::rightDelete($array["\x66\x69\x6c\x65"], $fileName) . $scaleName;
$array["\x70\x61\x74\x68"] = Base::rightDelete($array["\x70\x61\x74\x68"], $fileName) . $scaleName;
$array["\x75\x72\x6c"] = Base::rightDelete($array["\x75\x72\x6c"], $fileName) . $scaleName;
}
}
}
}
 
$array["\x74\x68\x75\x6d\x62"] = $array["\x70\x61\x74\x68"];
if ($param["\x61\x75\x74\x6f\x54\x68\x75\x6d\x62"] === "false") $param["\x61\x75\x74\x6f\x54\x68\x75\x6d\x62"] = false;
if ($param["\x61\x75\x74\x6f\x54\x68\x75\x6d\x62"] !== false) {
if (Base::imgThumb($array["\x66\x69\x6c\x65"], $array["\x66\x69\x6c\x65"]."_thumb.jpg", 180, 0)) {
$array["\x74\x68\x75\x6d\x62"].= "_thumb.jpg";
}
}
$array["\x74\x68\x75\x6d\x62"] = Base::fillUrl($array["\x74\x68\x75\x6d\x62"]);
}
 
return Base::retSuccess("\x73\x75\x63\x63\x65\x73\x73", $array);
}else{
return Base::retError($file->getErrorMessage());
}
}

/**
     * 生成缩略图
     * @param string $src_img 源图绝对完整地址{带文件名及后缀名}
     * @param string $dst_img 目标图绝对完整地址{带文件名及后缀名}
     * @param int $width 缩略图宽{0:此时目标高度不能为0，目标宽度为源图宽*(目标高度/源图高)}
     * @param int $height 缩略图高{0:此时目标宽度不能为0，目标高度为源图高*(目标宽度/源图宽)}
     * @param int $cut 是否裁切{宽,高必须非0}：1是、0否、-1或'auto'保持等比
     * @param int $proportion 缩放{0:不缩放, 0<this<1:缩放到相应比例(此时宽高限制和裁切均失效)}
     * @return bool
     */
public static function imgThumb($src_img, $dst_img, $width = 75, $height = 75, $cut = 0, $proportion = 0)
{
if (!is_file($src_img)) {
return false;
}
if (empty($dst_img)) {
$dst_img = $src_img;
}
$st = pathinfo($src_img, PATHINFO_EXTENSION);
if (!in_array(strtolower($st), array("\x6a\x70\x67", "\x6a\x70\x65\x67", "\x70\x6e\x67", "\x67\x69\x66", "\x62\x6d\x70"))) {
return false;
}
$ot = pathinfo($dst_img, PATHINFO_EXTENSION);
$otfunc = "\x69\x6d\x61\x67\x65" . ($ot == "\x6a\x70\x67" ? "\x6a\x70\x65\x67" : $ot);
$srcinfo = getimagesize($src_img);
$src_w = $srcinfo[0];
$src_h = $srcinfo[1];
$type = strtolower(substr(image_type_to_extension($srcinfo[2]), 1));
if (empty($type)) {
return false;
}
$createfun = "\x69\x6d\x61\x67\x65\x63\x72\x65\x61\x74\x65\x66\x72\x6f\x6d" . ($type == "\x6a\x70\x67" ? "\x6a\x70\x65\x67" : $type);

$dst_h = $height;
$dst_w = $width;
$x = $y = 0;

/**
         * 缩略图不超过源图尺寸（前提是宽或高只有一个）
         */
if (($width > $src_w && $height > $src_h) || ($height > $src_h && $width == 0) || ($width > $src_w && $height == 0)) {
$proportion = 1;
}
if ($width > $src_w) {
$dst_w = $width = $src_w;
}
if ($height > $src_h) {
$dst_h = $height = $src_h;
}

if (!$width && !$height && !$proportion) {
return false;
}
if (!$proportion) {
if ($cut == "\x61\x75\x74\x6f" || $cut == -1) {
if ($dst_w && $dst_h) {
$wB = $dst_w / $src_w;
$hB = $dst_h / $src_h;
if ($wB > $hB) {
$dst_w = 0;
}else{
$dst_h = 0;
}
}
$cut = 0;
}
if ($cut == 0) {

if ($dst_w && $dst_h) {
if ($dst_w / $src_w > $dst_h / $src_h) {
$dst_w = $src_w * ($dst_h / $src_h);
$x = 0 - ($dst_w - $width) / 2;
} else {
$dst_h = $src_h * ($dst_w / $src_w);
$y = 0 - ($dst_h - $height) / 2;
}
} else if ($dst_w xor $dst_h) {
if ($dst_w && !$dst_h)  
{
$propor = $dst_w / $src_w;
$height = $dst_h = $src_h * $propor;
} else if (!$dst_w && $dst_h)  
{
$propor = $dst_h / $src_h;
$width = $dst_w = $src_w * $propor;
}
}
} else {
if (!$dst_h)  
{
$height = $dst_h = $dst_w;
}
if (!$dst_w)  
{
$width = $dst_w = $dst_h;
}
$propor = min(max($dst_w / $src_w, $dst_h / $src_h), 1);
$dst_w = (int)round($src_w * $propor);
$dst_h = (int)round($src_h * $propor);
$x = ($width - $dst_w) / 2;
$y = ($height - $dst_h) / 2;
}
} else {
$proportion = min($proportion, 1);
$height = $dst_h = $src_h * $proportion;
$width = $dst_w = $src_w * $proportion;
}

if (!function_exists($createfun)) {
return false;
}

$src = $createfun($src_img);
$dst = imagecreatetruecolor($width ? $width : $dst_w, $height ? $height : $dst_h);
try {
$white = imagecolorallocate($dst, 255, 255, 255);
imagefill($dst, 0, 0, $white);
} catch (Exception $e) {

}
if (function_exists("\x69\x6d\x61\x67\x65\x63\x6f\x70\x79\x72\x65\x73\x61\x6d\x70\x6c\x65\x64")) {
imagecopyresampled($dst, $src, $x, $y, 0, 0, $dst_w, $dst_h, $src_w, $src_h);
} else {
imagecopyresized($dst, $src, $x, $y, 0, 0, $dst_w, $dst_h, $src_w, $src_h);
}
$otfunc($dst, $dst_img);
imagedestroy($dst);
imagedestroy($src);
return true;
}

/**
     * 排列组合（无重复）
     * @param $arr
     * @param $m
     * @return array
     */
public static function getCombinationToString($arr, $m)
{
$result = [];
if ($m == 1) {
return $arr;
}

if ($m == count($arr)) {
$result[] = implode("\x2c", $arr);
return $result;
}

$temp_firstelement = $arr[0];
unset($arr[0]);
$arr = array_values($arr);
$temp_list1 = self::getCombinationToString($arr, ($m - 1));

foreach ($temp_list1 as $s) {
$s = $temp_firstelement . "\x2c" . $s;
$result[] = $s;
}
unset($temp_list1);

$temp_list2 = self::getCombinationToString($arr, $m);
foreach ($temp_list2 as $s) {
$result[] = $s;
}
unset($temp_list2);

return $result;
}

/**
     * 不同元素交叉组合（多个数组）
     * @return array
     */
public static function getNewArray()
{
$args = func_get_args();
$pailie = function ($arr1, $arr2) {
$arr = [];
$k = 0;
foreach ($arr1 as $k1 => $v1) {
foreach ($arr2 as $k2 => $v2) {
$arr[$k] = $v1 . "," . $v2;
$k++;
}
}
return $arr;
};
$arr = [];
foreach ($args as $k => $v) {
if (isset($args[$k + 1]) && $args[$k + 1]) {
switch ($k) {
case 0:
$arr[$k] = $pailie($v, $args[$k + 1]);
break;
default:
$arr[$k] = $pailie($arr[$k - 1], $args[$k + 1]);
break;
}
}
}
$key = count($arr) - 1;
return array_values($arr[$key]);
}

/**
     * 获取当前是本月第几个星期
     * @return false|float
     */
public static function getMonthWeek()
{
$time = strtotime(date("Y-m-01"));
$w = date("\x77", $time);
$j = date("j");
return ceil(($j + $w) / 7);
}

/**
     * 把返回的数据集转换成Tree
     * @param array $list           要转换的数据集
     * @param string $pk            id标记字段
     * @param string $pid           parent标记字段
     * @param string $child         生成子类字段
     * @param int $root
     * @return array
     */
public static function list2Tree($list, $pk="\x69\x64", $pid = "\x70\x69\x64", $child = "\x63\x68\x69\x6c\x64\x72\x65\x6e", $root = 0) {
if (!is_array($list)) {
return [];
}

 
$aRefer = [];
foreach ($list as $key => $data) {
$list[$key][$child] = [];
$aRefer[$data[$pk]] = & $list[$key];
}

$tree = [];

foreach ($list as $key => $data) {
 
$parentId = $data[$pid];
 
 
if ($root == $parentId) {
$tree[] = & $list[$key];
} else {
if (isset($aRefer[$parentId])) {
$parent = & $aRefer[$parentId];
$parent[$child][] = & $list[$key];
}
}
}

return $tree;
}

/**
     * 遍历获取文件
     * @param $dir
     * @return array
     */
public static function readDir($dir)
{
$files = array();
$dir_list = scandir($dir);
foreach ($dir_list as $file) {
if ($file != "\x2e\x2e" && $file != "\x2e") {
if (is_dir($dir . "\x2f" . $file)) {
$files = array_merge($files, self::readDir($dir . "\x2f" . $file));
} else {
$files[] = $dir . "/" . $file;
}
}
}
return $files;
}

/**
     * 获取中文字符拼音首字母
     * @param $str
     * @return string
     */
public static function getFirstCharter($str)
{
if (empty($str)) {
return "";
}
$fchar = ord($str[0]);
if ($fchar >= ord("\x41") && $fchar <= ord("\x7a")) return strtoupper($str[0]);
$s1 = iconv("\x55\x54\x46\x2d\x38", "\x67\x62\x32\x33\x31\x32", $str);
$s2 = iconv("\x67\x62\x32\x33\x31\x32", "\x55\x54\x46\x2d\x38", $s1);
$s = $s2 == $str ? $s1 : $str;
$asc = ord($s[0]) * 256 + ord($s[1]) - 65536;
if ($asc >= -20319 && $asc <= -20284) return "\x41";
if ($asc >= -20283 && $asc <= -19776) return "\x42";
if ($asc >= -19775 && $asc <= -19219) return "\x43";
if ($asc >= -19218 && $asc <= -18711) return "\x44";
if ($asc >= -18710 && $asc <= -18527) return "\x45";
if ($asc >= -18526 && $asc <= -18240) return "\x46";
if ($asc >= -18239 && $asc <= -17923) return "\x47";
if ($asc >= -17922 && $asc <= -17418) return "\x48";
if ($asc >= -17417 && $asc <= -16475) return "\x4a";
if ($asc >= -16474 && $asc <= -16213) return "\x4b";
if ($asc >= -16212 && $asc <= -15641) return "\x4c";
if ($asc >= -15640 && $asc <= -15166) return "\x4d";
if ($asc >= -15165 && $asc <= -14923) return "\x4e";
if ($asc >= -14922 && $asc <= -14915) return "\x4f";
if ($asc >= -14914 && $asc <= -14631) return "\x50";
if ($asc >= -14630 && $asc <= -14150) return "\x51";
if ($asc >= -14149 && $asc <= -14091) return "\x52";
if ($asc >= -14090 && $asc <= -13319) return "\x53";
if ($asc >= -13318 && $asc <= -12839) return "\x54";
if ($asc >= -12838 && $asc <= -12557) return "\x57";
if ($asc >= -12556 && $asc <= -11848) return "\x58";
if ($asc >= -11847 && $asc <= -11056) return "\x59";
if ($asc >= -11055 && $asc <= -10247) return "\x5a";
return "\x23";
}

/**
     * 缓存数据
     * @param $title
     * @param null $value
     * @return mixed|null
     */
public static function cacheData($title, $value = null)
{
$title = "cacheData::" . $title;
$tmp = DB::table("\x74\x6d\x70")->where("\x74\x69\x74\x6c\x65", $title)->select("\x76\x61\x6c\x75\x65")->first();
if ($value !== null ) {
if (empty($tmp)) {
DB::table("\x74\x6d\x70")->insert(["\x74\x69\x74\x6c\x65"=>$title, "\x76\x61\x6c\x75\x65"=>$value]);
}else{
DB::table("\x74\x6d\x70")->where("\x74\x69\x74\x6c\x65", $title)->update(["\x76\x61\x6c\x75\x65"=>$value]);
}
return $value;
}else{
return $tmp->value;
}
}
}

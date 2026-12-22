<?php

namespace App\Module;

use Exception;

@error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

class Ihttp
{

public static function ihttp_request($url, $post = [], $extra = [], $timeout = 60, $retRaw = false, $isGb2312 = false) {
$urlset = parse_url($url);
if(empty($urlset["\x70\x61\x74\x68"])) {
$urlset["\x70\x61\x74\x68"] = "\x2f";
}
if(!empty($urlset["\x71\x75\x65\x72\x79"])) {
$urlset["\x71\x75\x65\x72\x79"] = "?{$urlset["\x71\x75\x65\x72\x79"]}";
}
if(empty($urlset["\x70\x6f\x72\x74"])) {
$urlset["\x70\x6f\x72\x74"] = $urlset["\x73\x63\x68\x65\x6d\x65"] == "\x68\x74\x74\x70\x73" ? "\x34\x34\x33" : "\x38\x30";
}
if (Base::strExists($url, "\x68\x74\x74\x70\x73\x3a\x2f\x2f") && !extension_loaded("\x6f\x70\x65\x6e\x73\x73\x6c")) {
if (!extension_loaded("openssl")) {
return Base::retError("\xe8\xaf\xb7\xe5\xbc\x80\xe5\x90\xaf\xe6\x82\xa8\x50\x48\x50\xe7\x8e\xaf\xe5\xa2\x83\xe7\x9a\x84\x6f\x70\x65\x6e\x73\x73\x6c");
}
}
if(function_exists("\x63\x75\x72\x6c\x5f\x69\x6e\x69\x74") && function_exists("\x63\x75\x72\x6c\x5f\x65\x78\x65\x63")) {
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $urlset["\x73\x63\x68\x65\x6d\x65"]. "\x3a\x2f\x2f" .$urlset["\x68\x6f\x73\x74"].($urlset["\x70\x6f\x72\x74"] == "\x38\x30" ? "" : "\x3a".$urlset["\x70\x6f\x72\x74"]).$urlset["\x70\x61\x74\x68"].$urlset["\x71\x75\x65\x72\x79"]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HEADER, 1);
if($post) {
if (is_array($post)) {
$filepost = false;
foreach ($post as $name => $value) {
if (is_string($value) && substr($value, 0, 1) == "\x40") {
$filepost = true;
break;
}
}
if (!$filepost) {
$post = http_build_query($post);
}
}
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
}
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSLVERSION, 1);
if (defined("\x43\x55\x52\x4c\x5f\x53\x53\x4c\x56\x45\x52\x53\x49\x4f\x4e\x5f\x54\x4c\x53\x76\x31")) {
curl_setopt($ch, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1);
}
curl_setopt($ch, CURLOPT_USERAGENT, "\x4d\x6f\x7a\x69\x6c\x6c\x61\x2f\x35\x2e\x30\x20\x28\x57\x69\x6e\x64\x6f\x77\x73\x20\x4e\x54\x20\x36\x2e\x31\x3b\x20\x57\x4f\x57\x36\x34\x3b\x20\x72\x76\x3a\x39\x2e\x30\x2e\x31\x29\x20\x47\x65\x63\x6b\x6f\x2f\x32\x30\x31\x30\x30\x31\x30\x31\x20\x46\x69\x72\x65\x66\x6f\x78\x2f\x39\x2e\x30\x2e\x31");
if (!empty($extra) && is_array($extra)) {
$headers = array();
foreach ($extra as $opt => $value) {
if (Base::strExists($opt, "\x43\x55\x52\x4c\x4f\x50\x54\x5f")) {
curl_setopt($ch, constant($opt), $value);
} elseif (is_numeric($opt)) {
curl_setopt($ch, $opt, $value);
} else {
$headers[] = "{$opt}: {$value}";
}
}
if(!empty($headers)) {
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
}
}
$data = curl_exec($ch);
 
$errno = curl_errno($ch);
$error = curl_error($ch);
curl_close($ch);
if($errno || empty($data)) {
return Base::retError($error);
} else {
if ($isGb2312) {
try { $data = iconv("\x47\x42\x32\x33\x31\x32", "\x55\x54\x46\x2d\x38", $data); }catch (Exception $e) { }
}
$response = self::ihttp_response_parse($data);
if ($retRaw === true) {
return Base::retSuccess($response["\x63\x6f\x64\x65"], $response);
}
return Base::retSuccess($response["\x63\x6f\x64\x65"], $response["\x63\x6f\x6e\x74\x65\x6e\x74"]);
}
}
$method = empty($post) ? "\x47\x45\x54" : "\x50\x4f\x53\x54";
$fdata = "{$method} {$urlset["\x70\x61\x74\x68"]}{$urlset["\x71\x75\x65\x72\x79"]} HTTP/1.1\r\n";
$fdata .= "Host: {$urlset["\x68\x6f\x73\x74"]}\r\n";
if(function_exists("\x67\x7a\x64\x65\x63\x6f\x64\x65")) {
$fdata .= "Accept-Encoding: gzip, deflate\r\n";
}
$fdata .= "Connection: close\r\n";
if (!empty($extra) && is_array($extra)) {
foreach ($extra as $opt => $value) {
if (!Base::strExists($opt, "\x43\x55\x52\x4c\x4f\x50\x54\x5f")) {
$fdata .= "{$opt}: {$value}\r\n";
}
}
}
 
if ($post) {
if (is_array($post)) {
$body = http_build_query($post);
} else {
$body = urlencode((string)$post);
}
$fdata .= "\x43\x6f\x6e\x74\x65\x6e\x74\x2d\x4c\x65\x6e\x67\x74\x68\x3a\x20" . strlen($body) . "\r\n\r\n{$body}";
} else {
$fdata .= "\r\n";
}
if($urlset["\x73\x63\x68\x65\x6d\x65"] == "\x68\x74\x74\x70\x73") {
$fp = fsockopen("\x73\x73\x6c\x3a\x2f\x2f" . $urlset["\x68\x6f\x73\x74"], $urlset["\x70\x6f\x72\x74"], $errno, $error);
} else {
$fp = fsockopen($urlset["\x68\x6f\x73\x74"], $urlset["\x70\x6f\x72\x74"], $errno, $error);
}
stream_set_blocking($fp, true);
stream_set_timeout($fp, $timeout);
if (!$fp) {
return Base::retError( $error);
} else {
fwrite($fp, $fdata);
$content = "";
while (!feof($fp))
$content .= fgets($fp, 512);
fclose($fp);
if ($isGb2312) {
try { $content = iconv("\x47\x42\x32\x33\x31\x32", "\x55\x54\x46\x2d\x38", $content); }catch (Exception $e) { }
}
$response = self::ihttp_response_parse($content, true);
if ($retRaw === true) {
return Base::retSuccess($response["\x63\x6f\x64\x65"], $response);
}
return Base::retSuccess($response["\x63\x6f\x64\x65"], $response["\x63\x6f\x6e\x74\x65\x6e\x74"]);
}
}

public static function ihttp_get($url) {
return self::ihttp_request($url);
}

public static function ihttp_post($url, $data, $timeout = 60) {
$headers = array("\x43\x6f\x6e\x74\x65\x6e\x74\x2d\x54\x79\x70\x65" => "\x61\x70\x70\x6c\x69\x63\x61\x74\x69\x6f\x6e\x2f\x78\x2d\x77\x77\x77\x2d\x66\x6f\x72\x6d\x2d\x75\x72\x6c\x65\x6e\x63\x6f\x64\x65\x64");
return self::ihttp_request($url, $data, $headers, $timeout);
}

public static function ihttp_proxy($url, $post = [], $timeout = 20, $extra = []) {
return self::ihttp_request($url, $post, $extra, $timeout);
}

private static function ihttp_response_parse($data, $chunked = false) {
$rlt = array();
$pos = strpos($data, "\r\n\r\n");
if (Base::strExists(substr($data, 0, $pos), "Proxy-agent:")) {
$data = substr($data, $pos + 4, strlen($data));
$pos = strpos($data, "\r\n\r\n");
}
$split1[0] = substr($data, 0, $pos);
$split1[1] = substr($data, $pos + 4, strlen($data));

$split2 = explode("\r\n", $split1[0], 2);
preg_match("\x2f\x5e\x28\x5c\x53\x2b\x29\x20\x28\x5c\x53\x2b\x29\x20\x28\x5c\x53\x2b\x29\x24\x2f", $split2[0], $matches);
$rlt["\x63\x6f\x64\x65"] = $matches[2];
$rlt["\x73\x74\x61\x74\x75\x73"] = $matches[3];
$rlt["\x72\x65\x73\x70\x6f\x6e\x73\x65\x6c\x69\x6e\x65"] = $split2[0];
$header = explode("\r\n", $split2[1]);
$isgzip = false;
$ischunk = false;
foreach ($header as $v) {
$row = explode("\x3a", $v);
$key = trim($row[0]);
$value = trim(substr($v, strlen($row[0]) + 1));
if (is_array($rlt["\x68\x65\x61\x64\x65\x72\x73"][$key])) {
$rlt["\x68\x65\x61\x64\x65\x72\x73"][$key][] = $value;
} elseif (!empty($rlt["\x68\x65\x61\x64\x65\x72\x73"][$key])) {
$temp = $rlt["\x68\x65\x61\x64\x65\x72\x73"][$key];
unset($rlt["\x68\x65\x61\x64\x65\x72\x73"][$key]);
$rlt["\x68\x65\x61\x64\x65\x72\x73"][$key][] = $temp;
$rlt["\x68\x65\x61\x64\x65\x72\x73"][$key][] = $value;
} else {
$rlt["\x68\x65\x61\x64\x65\x72\x73"][$key] = $value;
}
if(!$isgzip && strtolower($key) == "\x63\x6f\x6e\x74\x65\x6e\x74\x2d\x65\x6e\x63\x6f\x64\x69\x6e\x67" && strtolower($value) == "\x67\x7a\x69\x70") {
$isgzip = true;
}
if(!$ischunk && strtolower($key) == "\x74\x72\x61\x6e\x73\x66\x65\x72\x2d\x65\x6e\x63\x6f\x64\x69\x6e\x67" && strtolower($value) == "\x63\x68\x75\x6e\x6b\x65\x64") {
$ischunk = true;
}
}
if($chunked && $ischunk) {
$rlt["\x63\x6f\x6e\x74\x65\x6e\x74"] = self::ihttp_response_parse_unchunk($split1[1]);
} else {
$rlt["\x63\x6f\x6e\x74\x65\x6e\x74"] = $split1[1];
}
if($isgzip && function_exists("\x67\x7a\x64\x65\x63\x6f\x64\x65")) {
$rlt["\x63\x6f\x6e\x74\x65\x6e\x74"] = gzdecode($rlt["\x63\x6f\x6e\x74\x65\x6e\x74"]);
}

$rlt["\x6d\x65\x74\x61"] = $data;
if($rlt["\x63\x6f\x64\x65"] == "\x31\x30\x30") {
return self::ihttp_response_parse($rlt["\x63\x6f\x6e\x74\x65\x6e\x74"]);
}
return $rlt;
}

private static function ihttp_response_parse_unchunk($str = null) {
if(!is_string($str) or strlen($str) < 1) {
return false;
}
$eol = "\r\n";
$add = strlen($eol);
$tmp = $str;
$str = "";
do {
$tmp = ltrim($tmp);
$pos = strpos($tmp, $eol);
if($pos === false) {
return false;
}
$len = hexdec(substr($tmp, 0, $pos));
if(!is_numeric($len) or $len < 0) {
return false;
}
$str .= substr($tmp, ($pos + $add), $len);
$tmp = substr($tmp, ($len + $pos + $add));
$check = trim($tmp);
} while(!empty($check));
unset($tmp);
return $str;
}
}

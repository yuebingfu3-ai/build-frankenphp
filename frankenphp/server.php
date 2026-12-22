<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
parse_url($_SERVER["\x52\x45\x51\x55\x45\x53\x54\x5f\x55\x52\x49"], PHP_URL_PATH)
);

 
 
 
if ($uri !== "\x2f" && file_exists(__DIR__."\x2f\x70\x75\x62\x6c\x69\x63".$uri)) {
return false;
}

require_once __DIR__."\x2f\x70\x75\x62\x6c\x69\x63\x2f\x69\x6e\x64\x65\x78\x2e\x70\x68\x70";

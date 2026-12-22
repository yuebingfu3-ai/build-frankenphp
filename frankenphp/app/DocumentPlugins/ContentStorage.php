<?php

namespace App\DocumentPlugins;

use App\Module\Base;
use RuntimeException;

/**
 * Store editable document revisions using the plugin's selected storage mode.
 * Database revisions remain readable after a plugin changes storage mode.
 */
class ContentStorage
{
private const MARKER = "\x5f\x5f\x64\x6f\x63\x75\x6d\x65\x6e\x74\x5f\x63\x6f\x6e\x74\x65\x6e\x74\x5f\x66\x69\x6c\x65";
private const REVISION = "\x5f\x5f\x64\x6f\x63\x75\x72\x69\x6f\x5f\x72\x65\x76\x69\x73\x69\x6f\x6e";
private const JSON_FLAGS = JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION;

public static function store(string $type, int $sid, string $content): string
{
$entry = Registry::type($type);
$data = json_decode($content, true);
$metadata = [
"\x74\x79\x70\x65" => $type,
"\x70\x6c\x75\x67\x69\x6e" => $entry["\x70\x6c\x75\x67\x69\x6e"] ?? null,
"\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e" => Registry::schemaVersion($type),
"\x64\x69\x73\x70\x6c\x61\x79\x5f\x74\x79\x70\x65" => Registry::handler($type)->displayType($type, is_array($data) ? $data : []),
];

if (is_array($data) && (array_key_exists(self::REVISION, $data) || array_key_exists(self::MARKER, $data))) {
throw new RuntimeException("\x44\x6f\x63\x75\x6d\x65\x6e\x74\x20\x63\x6f\x6e\x74\x61\x69\x6e\x73\x20\x61\x20\x72\x65\x73\x65\x72\x76\x65\x64\x20\x73\x74\x6f\x72\x61\x67\x65\x20\x66\x69\x65\x6c\x64");
}

if (($entry["\x63\x6f\x6e\x74\x65\x6e\x74\x53\x74\x6f\x72\x61\x67\x65"] ?? "\x64\x61\x74\x61\x62\x61\x73\x65") !== "\x66\x69\x6c\x65") {
return self::inline($content, $metadata);
}

$name = bin2hex(random_bytes(16)) . "\x2e\x6a\x73\x6f\x6e";
$directory = self::root() . DIRECTORY_SEPARATOR . $sid;
if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
throw new RuntimeException("\x43\x61\x6e\x6e\x6f\x74\x20\x63\x72\x65\x61\x74\x65\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x63\x6f\x6e\x74\x65\x6e\x74\x20\x64\x69\x72\x65\x63\x74\x6f\x72\x79");
}
$path = $directory . DIRECTORY_SEPARATOR . $name;
$temporary = $directory . DIRECTORY_SEPARATOR . "\x2e" . $name . "\x2e\x74\x6d\x70";
try {
if (file_put_contents($temporary, $content, LOCK_EX) !== strlen($content)
|| !rename($temporary, $path)) {
throw new RuntimeException("\x43\x61\x6e\x6e\x6f\x74\x20\x77\x72\x69\x74\x65\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x63\x6f\x6e\x74\x65\x6e\x74");
}
} finally {
if (is_file($temporary)) {
@unlink($temporary);
}
}

return json_encode([
self::MARKER => $name,
"\x73\x68\x61\x32\x35\x36" => hash("\x73\x68\x61\x32\x35\x36", $content),
] + $metadata, self::JSON_FLAGS);
}

private static function inline(string $content, array $metadata): string
{
 
 
 
$trimmed = ltrim($content);
if ($trimmed !== "" && $trimmed[0] === "\x7b" && is_object(json_decode($content))) {
$metadata["\x65\x6e\x63\x6f\x64\x69\x6e\x67"] = "\x6f\x62\x6a\x65\x63\x74";
$prefixLength = strlen($content) - strlen($trimmed);
$separator = trim(substr($trimmed, 1)) === "\x7d" ? "" : "\x2c";
$property = json_encode(self::REVISION) . "\x3a" . json_encode($metadata, self::JSON_FLAGS);
return substr($content, 0, $prefixLength + 1) . $property . $separator . substr($trimmed, 1);
}

$metadata["\x65\x6e\x63\x6f\x64\x69\x6e\x67"] = "\x73\x74\x72\x69\x6e\x67";
return json_encode([self::REVISION => $metadata, "\x70\x61\x79\x6c\x6f\x61\x64" => $content], self::JSON_FLAGS);
}

public static function read(?string $stored, int $sid, ?string $legacyType = null): string
{
$reference = self::reference($stored);
if ($reference !== null) {
$path = self::root() . DIRECTORY_SEPARATOR . $sid . DIRECTORY_SEPARATOR . $reference[self::MARKER];
$content = is_file($path) ? file_get_contents($path) : false;
if ($content === false || hash("\x73\x68\x61\x32\x35\x36", $content) !== $reference["\x73\x68\x61\x32\x35\x36"]) {
throw new RuntimeException("\x44\x6f\x63\x75\x6d\x65\x6e\x74\x20\x63\x6f\x6e\x74\x65\x6e\x74\x20\x69\x73\x20\x6d\x69\x73\x73\x69\x6e\x67\x20\x6f\x72\x20\x69\x6e\x63\x6f\x6d\x70\x6c\x65\x74\x65");
}
return self::migrate($content, $reference["\x74\x79\x70\x65"], $reference["\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e"] ?? 1);
}

$metadata = self::inlineMetadata($stored);
if ($metadata === null) {
return $legacyType === null ? ($stored ?? "") : self::migrate($stored ?? "", $legacyType, 1);
}
if ($metadata["\x65\x6e\x63\x6f\x64\x69\x6e\x67"] === "\x73\x74\x72\x69\x6e\x67") {
$content = json_decode($stored, true)["\x70\x61\x79\x6c\x6f\x61\x64"] ?? null;
if (!is_string($content)) throw new RuntimeException("\x49\x6e\x76\x61\x6c\x69\x64\x20\x69\x6e\x6c\x69\x6e\x65\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x63\x6f\x6e\x74\x65\x6e\x74");
} else {
$trimmed = ltrim($stored);
$prefix = "\x7b" . json_encode(self::REVISION) . "\x3a" . json_encode($metadata, self::JSON_FLAGS);
if (strpos($trimmed, $prefix) === 0) {
 
$remainder = substr($trimmed, strlen($prefix));
if (substr($remainder, 0, 1) === "\x2c") $remainder = substr($remainder, 1);
$content = substr($stored, 0, strlen($stored) - strlen($trimmed)) . "\x7b" . $remainder;
} else {
 
$object = json_decode($stored, false, 512, JSON_THROW_ON_ERROR);
unset($object->{self::REVISION});
$content = json_encode($object, self::JSON_FLAGS);
}
}
return self::migrate($content, $metadata["\x74\x79\x70\x65"], $metadata["\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e"]);
}

private static function migrate(string $content, string $type, int $fromVersion): string
{
$toVersion = Registry::schemaVersion($type);
if ($fromVersion === $toVersion) return $content;
if ($fromVersion > $toVersion) throw new RuntimeException("\x44\x6f\x63\x75\x6d\x65\x6e\x74\x20\x73\x63\x68\x65\x6d\x61\x20\x69\x73\x20\x6e\x65\x77\x65\x72\x20\x74\x68\x61\x6e\x20\x74\x68\x65\x20\x69\x6e\x73\x74\x61\x6c\x6c\x65\x64\x20\x70\x6c\x75\x67\x69\x6e");
return Registry::handler($type)->migrate($content, $fromVersion, $toVersion);
}

public static function isFileReference(?string $stored): bool
{
return self::reference($stored) !== null;
}

public static function versionType(?string $stored): ?string
{
return self::metadata($stored)["\x74\x79\x70\x65"] ?? null;
}

public static function schemaVersion(?string $stored): int
{
return self::metadata($stored)["\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e"] ?? 1;
}

public static function displayType(?string $stored): ?string
{
return self::metadata($stored)["\x64\x69\x73\x70\x6c\x61\x79\x5f\x74\x79\x70\x65"] ?? null;
}

private static function metadata(?string $stored): ?array
{
return self::reference($stored) ?? self::inlineMetadata($stored);
}

private static function inlineMetadata(?string $stored): ?array
{
$data = json_decode($stored ?? "", true);
if (!is_array($data) || !array_key_exists(self::REVISION, $data)) return null;
$metadata = $data[self::REVISION];
if (!is_array($metadata) || !is_string($metadata["\x74\x79\x70\x65"] ?? null)
|| !is_int($metadata["\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e"] ?? null) || $metadata["\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e"] < 1
|| !in_array($metadata["\x65\x6e\x63\x6f\x64\x69\x6e\x67"] ?? null, ["\x6f\x62\x6a\x65\x63\x74", "\x73\x74\x72\x69\x6e\x67"], true)) {
throw new RuntimeException("\x49\x6e\x76\x61\x6c\x69\x64\x20\x69\x6e\x6c\x69\x6e\x65\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x6d\x65\x74\x61\x64\x61\x74\x61");
}
return $metadata;
}

public static function syncPath(?string $stored, int $sid): ?string
{
$reference = self::reference($stored);
$uploadContentRoot = rtrim(Base::uploadPath(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "\x64\x6f\x63\x73" . DIRECTORY_SEPARATOR . "\x63\x6f\x6e\x74\x65\x6e\x74";
if ($reference === null || self::root() !== $uploadContentRoot) return null;
return "\x75\x70\x6c\x6f\x61\x64\x73\x2f\x64\x6f\x63\x73\x2f\x63\x6f\x6e\x74\x65\x6e\x74\x2f" . $sid . "\x2f" . $reference[self::MARKER];
}

public static function remove(?string $stored, int $sid): void
{
$reference = self::reference($stored);
if ($reference === null) {
return;
}
$path = self::root() . DIRECTORY_SEPARATOR . $sid . DIRECTORY_SEPARATOR . $reference[self::MARKER];
if (is_file($path)) {
unlink($path);
}
}

private static function reference(?string $stored): ?array
{
$data = json_decode($stored ?? "", true);
if (!is_array($data) || !isset($data[self::MARKER])) {
return null;
}
if (!is_string($data[self::MARKER]) || !preg_match("\x2f\x5e\x5b\x61\x2d\x66\x30\x2d\x39\x5d\x7b\x33\x32\x7d\x5c\x2e\x6a\x73\x6f\x6e\x24\x2f\x44", $data[self::MARKER])
|| !is_string($data["\x73\x68\x61\x32\x35\x36"] ?? null) || !preg_match("\x2f\x5e\x5b\x61\x2d\x66\x30\x2d\x39\x5d\x7b\x36\x34\x7d\x24\x2f\x44", $data["\x73\x68\x61\x32\x35\x36"])
|| !is_string($data["\x74\x79\x70\x65"] ?? null)
|| (isset($data["\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e"]) && (!is_int($data["\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e"]) || $data["\x73\x63\x68\x65\x6d\x61\x5f\x76\x65\x72\x73\x69\x6f\x6e"] < 1))) {
throw new RuntimeException("\x49\x6e\x76\x61\x6c\x69\x64\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x63\x6f\x6e\x74\x65\x6e\x74\x20\x72\x65\x66\x65\x72\x65\x6e\x63\x65");
}
return $data;
}

private static function root(): string
{
 
 
$uploads = rtrim(Base::uploadPath(), DIRECTORY_SEPARATOR);
$public = realpath(public_path());
$resolved = realpath($uploads) ?: $uploads;
if ($public && ($resolved === $public || strpos($resolved, $public . DIRECTORY_SEPARATOR) === 0
|| $uploads === $public || strpos($uploads, $public . DIRECTORY_SEPARATOR) === 0)) {
return storage_path("\x61\x70\x70\x2f\x64\x6f\x63\x75\x6d\x65\x6e\x74\x2d\x63\x6f\x6e\x74\x65\x6e\x74");
}
return $uploads . DIRECTORY_SEPARATOR . "\x64\x6f\x63\x73" . DIRECTORY_SEPARATOR . "\x63\x6f\x6e\x74\x65\x6e\x74";
}
}

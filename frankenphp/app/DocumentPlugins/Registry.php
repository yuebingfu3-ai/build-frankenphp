<?php

namespace App\DocumentPlugins;

class Registry
{
private static function manifests(): array
{
static $manifests;
if ($manifests !== null) return $manifests;

$root = resource_path("\x64\x6f\x63\x75\x6d\x65\x6e\x74\x2d\x70\x6c\x75\x67\x69\x6e\x73");
$catalog = json_decode(file_get_contents($root . "\x2f\x63\x61\x74\x61\x6c\x6f\x67\x2e\x6a\x73\x6f\x6e"), true, 512, JSON_THROW_ON_ERROR);
if (($catalog["\x61\x70\x69\x56\x65\x72\x73\x69\x6f\x6e"] ?? null) !== 1) {
throw new \LogicException("\x55\x6e\x73\x75\x70\x70\x6f\x72\x74\x65\x64\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x70\x6c\x75\x67\x69\x6e\x20\x63\x61\x74\x61\x6c\x6f\x67");
}

$loaded = [];
foreach ($catalog["\x70\x6c\x75\x67\x69\x6e\x73"] as $id) {
$manifest = json_decode(file_get_contents($root . "\x2f" . $id . "\x2f\x6d\x61\x6e\x69\x66\x65\x73\x74\x2e\x6a\x73\x6f\x6e"), true, 512, JSON_THROW_ON_ERROR);
if (($manifest["\x69\x64"] ?? null) !== $id || ($manifest["\x61\x70\x69\x56\x65\x72\x73\x69\x6f\x6e"] ?? null) !== $catalog["\x61\x70\x69\x56\x65\x72\x73\x69\x6f\x6e"]) {
throw new \LogicException("\x49\x6e\x76\x61\x6c\x69\x64\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x70\x6c\x75\x67\x69\x6e\x20\x6d\x61\x6e\x69\x66\x65\x73\x74\x3a\x20" . $id);
}
$loaded[$id] = $manifest;
}
return $manifests = $loaded;
}

public static function types(): array
{
static $types;
if ($types !== null) return $types;
$create = [];
$upload = [];
foreach (self::manifests() as $id => $manifest) {
foreach ($manifest["\x74\x79\x70\x65\x73"] as $entry) {
$entry["\x70\x6c\x75\x67\x69\x6e"] = !empty($manifest["\x63\x6f\x72\x65"]) ? null : $id;
if ($entry["\x61\x63\x74\x69\x6f\x6e"] === "\x63\x72\x65\x61\x74\x65") {
$create[] = $entry;
} elseif ($entry["\x61\x63\x74\x69\x6f\x6e"] === "\x75\x70\x6c\x6f\x61\x64") {
$upload[] = $entry;
}
}
}
return $types = array_merge($create, $upload);
}

public static function type(string $type): ?array
{
foreach (self::types() as $entry) {
if ($entry["\x74\x79\x70\x65"] === $type) {
return $entry;
}
}
return null;
}

public static function canCreate(string $type): bool
{
return (self::type($type)["\x61\x63\x74\x69\x6f\x6e"] ?? null) === "\x63\x72\x65\x61\x74\x65";
}

public static function extensions(string $type): array
{
return self::type($type)["\x65\x78\x74\x65\x6e\x73\x69\x6f\x6e\x73"] ?? [];
}

public static function uploadLimit(string $type): int
{
return self::type($type)["\x6d\x61\x78\x55\x70\x6c\x6f\x61\x64\x42\x79\x74\x65\x73"] ?? 50 * 1024 * 1024;
}

public static function uploadedTypeForExtension(string $extension): ?string
{
foreach (self::types() as $entry) {
if (in_array($extension, $entry["\x65\x78\x74\x65\x6e\x73\x69\x6f\x6e\x73"] ?? [], true)) {
return $entry["\x74\x79\x70\x65"];
}
}
return null;
}

public static function schemaVersion(string $type): int
{
$plugin = self::type($type)["\x70\x6c\x75\x67\x69\x6e"] ?? null;
return self::manifests()[$plugin]["\x73\x63\x68\x65\x6d\x61\x56\x65\x72\x73\x69\x6f\x6e"] ?? 1;
}

public static function canEdit(string $type): bool
{
$entry = self::type($type);
return $entry && $entry["\x61\x63\x74\x69\x6f\x6e"] === "\x63\x72\x65\x61\x74\x65" && !empty($entry["\x70\x6c\x75\x67\x69\x6e"]);
}

public static function handler(string $type): ContentHandler
{
$entry = self::type($type);
$plugin = ($entry["\x61\x63\x74\x69\x6f\x6e"] ?? null) === "\x63\x72\x65\x61\x74\x65" ? $entry["\x70\x6c\x75\x67\x69\x6e"] : null;
$handler = self::manifests()[$plugin]["\x62\x61\x63\x6b\x65\x6e\x64"]["\x68\x61\x6e\x64\x6c\x65\x72"] ?? ContentHandler::class;
if (!is_a($handler, ContentHandler::class, true)) {
throw new \LogicException("\x49\x6e\x76\x61\x6c\x69\x64\x20\x63\x6f\x6e\x74\x65\x6e\x74\x20\x68\x61\x6e\x64\x6c\x65\x72\x20\x66\x6f\x72\x20" . $type);
}
return new $handler();
}

public static function versionType(?string $content, string $currentType): string
{
$versionType = ContentStorage::versionType($content);
if ($versionType !== null) return $versionType;
$data = json_decode($content ?? "", true);
if (!is_array($data)) return $currentType;
if (!empty($data["\x66\x69\x6c\x65\x5f\x70\x61\x74\x68"])) {
return self::uploadedTypeForExtension(strtolower($data["\x66\x69\x6c\x65\x5f\x65\x78\x74"] ?? pathinfo($data["\x66\x69\x6c\x65\x5f\x70\x61\x74\x68"], PATHINFO_EXTENSION))) ?? $currentType;
}
foreach (self::types() as $entry) {
if ($entry["\x61\x63\x74\x69\x6f\x6e"] === "\x63\x72\x65\x61\x74\x65" && empty($entry["\x73\x74\x6f\x72\x61\x67\x65\x54\x79\x70\x65"]) && self::handler($entry["\x74\x79\x70\x65"])->matchesLegacy($data)) {
return $entry["\x74\x79\x70\x65"];
}
}
return $currentType;
}

public static function displayType(string $type, ?string $content): string
{
$data = json_decode($content ?? "", true);
return ContentStorage::displayType($content) ?? self::handler($type)->displayType($type, is_array($data) ? $data : []);
}

public static function route(string $action): ?callable
{
foreach (self::manifests() as $manifest) {
$route = $manifest["\x62\x61\x63\x6b\x65\x6e\x64"]["\x72\x6f\x75\x74\x65\x73"][$action] ?? null;
if ($route === null) continue;
[$class, $method] = $route;
$callback = [new $class(), $method];
if (!is_callable($callback)) throw new \LogicException("\x49\x6e\x76\x61\x6c\x69\x64\x20\x70\x6c\x75\x67\x69\x6e\x20\x72\x6f\x75\x74\x65\x3a\x20" . $action);
return $callback;
}
return null;
}

public static function conversionSourceForRoute(string $action): ?string
{
foreach (self::types() as $entry) {
$api = $entry["\x63\x6f\x6e\x76\x65\x72\x73\x69\x6f\x6e"]["\x61\x70\x69"] ?? null;
if ($api === null || strpos($api, "\x64\x6f\x63\x73\x2f") !== 0) continue;
$route = str_replace("\x2f", "\x5f\x5f", trim(substr($api, 5), "\x2f"));
if ($route === $action) return $entry["\x74\x79\x70\x65"];
}
return null;
}

public static function conversionExtensionPattern(string $source): string
{
$extensions = self::type($source)["\x63\x6f\x6e\x76\x65\x72\x73\x69\x6f\x6e"]["\x65\x78\x74\x65\x6e\x73\x69\x6f\x6e\x73"] ?? [];
return "\x28\x3f\x3a" . implode("\x7c", array_map(fn ($extension) => preg_quote($extension, "\x2f"), $extensions)) . "\x29";
}

public static function converter(string $source): ?FileConverter
{
$plugin = self::type($source)["\x70\x6c\x75\x67\x69\x6e"] ?? null;
$converter = self::manifests()[$plugin]["\x62\x61\x63\x6b\x65\x6e\x64"]["\x63\x6f\x6e\x76\x65\x72\x74\x65\x72\x73"][$source] ?? null;
if ($converter === null) return null;
if (!is_a($converter, FileConverter::class, true)) {
throw new \LogicException("\x49\x6e\x76\x61\x6c\x69\x64\x20\x66\x69\x6c\x65\x20\x63\x6f\x6e\x76\x65\x72\x74\x65\x72\x20\x66\x6f\x72\x20" . $source);
}
return new $converter();
}

public static function isUploaded(string $type): bool
{
return (self::type($type)["\x61\x63\x74\x69\x6f\x6e"] ?? null) === "\x75\x70\x6c\x6f\x61\x64";
}
}

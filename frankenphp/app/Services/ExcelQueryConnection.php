<?php

namespace App\Services;

use DocumentPlugins\sheet\backend\SpreadsheetConverter;
use PDO;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use RuntimeException;

class ExcelQueryConnection
{
private const META_TABLE = "\x5f\x5f\x77\x6f\x6f\x6b\x5f\x65\x78\x63\x65\x6c\x5f\x63\x61\x63\x68\x65\x5f\x6d\x65\x74\x61\x64\x61\x74\x61";
private const CACHE_VERSION = 1;

/** Reuse a per-document cache only while its source revision and content match. */
public static function open(string $path, array &$tables, string $directory, string $key, string $revision): PDO
{
return self::openCached($tables, $directory, $key, $revision,
static function () use ($path) {
$fingerprint = hash_file("\x73\x68\x61\x32\x35\x36", $path);
if ($fingerprint === false) throw new RuntimeException("\xe6\x97\xa0\xe6\xb3\x95\xe8\xaf\xbb\xe5\x8f\x96\x20\x45\x78\x63\x65\x6c\x20\xe6\x96\x87\xe4\xbb\xb6\xe7\x89\x88\xe6\x9c\xac\xef\xbc\x81");
return $fingerprint;
},
static function ($database, $fingerprint, &$tables) use ($path, $revision) {
self::build($path, $tables, $database, $fingerprint, $revision);
if (hash_file("\x73\x68\x61\x32\x35\x36", $path) !== $fingerprint) throw new RuntimeException("\x45\x78\x63\x65\x6c\x20\xe6\x96\x87\xe4\xbb\xb6\xe5\x9c\xa8\xe5\xaf\xbc\xe5\x85\xa5\xe6\x97\xb6\xe5\x8f\x91\xe7\x94\x9f\xe5\x8f\x98\xe5\x8c\x96\xef\xbc\x8c\xe8\xaf\xb7\xe9\x87\x8d\xe8\xaf\x95\xef\xbc\x81");
}
);
}

/** Internal document revisions are immutable. Only export a workbook on a cache miss. */
public static function openDocument(callable $loadContent, array &$tables, string $directory, string $key, string $revision): PDO
{
return self::openCached($tables, $directory, $key, $revision,
static function () use ($revision) { return hash("\x73\x68\x61\x32\x35\x36", "\x64\x6f\x63\x75\x6d\x65\x6e\x74\x3a" . $revision); },
static function ($database, $fingerprint, &$tables) use ($loadContent, $revision) {
$path = tempnam(sys_get_temp_dir(), "\x77\x6f\x6f\x6b\x5f\x73\x68\x65\x65\x74\x5f");
if (!$path) throw new RuntimeException("\xe6\x97\xa0\xe6\xb3\x95\xe5\x88\x9b\xe5\xbb\xba\xe4\xb8\xb4\xe6\x97\xb6\xe6\x96\x87\xe4\xbb\xb6\xef\xbc\x81");
try {
$converter = new SpreadsheetConverter();
$converter->export($converter->workbookFromDocument($loadContent()), $path, "\x78\x6c\x73\x78");
self::build($path, $tables, $database, $fingerprint, $revision);
} finally {
@unlink($path);
}
}
);
}

private static function openCached(array &$tables, string $directory, string $key, string $revision, callable $getFingerprint, callable $build): PDO
{
if (!preg_match("\x2f\x5e\x5b\x61\x2d\x66\x30\x2d\x39\x5d\x7b\x36\x34\x7d\x24\x2f", $key)) throw new RuntimeException("\xe6\x97\xa0\xe6\x95\x88\xe7\x9a\x84\x20\x45\x78\x63\x65\x6c\x20\xe7\xbc\x93\xe5\xad\x98\xe6\xa0\x87\xe8\xaf\x86\xef\xbc\x81");
if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
throw new RuntimeException("\xe6\x97\xa0\xe6\xb3\x95\xe5\x88\x9b\xe5\xbb\xba\x20\x45\x78\x63\x65\x6c\x20\xe7\xbc\x93\xe5\xad\x98\xe7\x9b\xae\xe5\xbd\x95\xef\xbc\x81");
}
$target = $directory . DIRECTORY_SEPARATOR . $key . "\x2e\x73\x71\x6c\x69\x74\x65";
$lock = fopen($directory . DIRECTORY_SEPARATOR . $key . "\x2e\x6c\x6f\x63\x6b", "\x63");
if (!$lock || !flock($lock, LOCK_EX)) throw new RuntimeException("\xe6\x97\xa0\xe6\xb3\x95\xe9\x94\x81\xe5\xae\x9a\x20\x45\x78\x63\x65\x6c\x20\xe7\xbc\x93\xe5\xad\x98\xef\xbc\x81");
$temporary = null;
try {
$fingerprint = $getFingerprint();
if (is_file($target)) {
try {
$cached = new PDO("\x73\x71\x6c\x69\x74\x65\x3a" . $target, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$metadata = $cached->query("\x53\x45\x4c\x45\x43\x54\x20\x2a\x20\x46\x52\x4f\x4d\x20" . self::quoteIdentifier(self::META_TABLE))->fetch(PDO::FETCH_ASSOC);
$cachedTables = json_decode($metadata["\x74\x61\x62\x6c\x65\x73\x5f\x6a\x73\x6f\x6e"] ?? "", true);
if (($metadata["\x66\x69\x6e\x67\x65\x72\x70\x72\x69\x6e\x74"] ?? "") === $fingerprint && ($metadata["\x72\x65\x76\x69\x73\x69\x6f\x6e"] ?? "") === $revision
&& (int) ($metadata["\x63\x61\x63\x68\x65\x5f\x76\x65\x72\x73\x69\x6f\x6e"] ?? 0) === self::CACHE_VERSION && is_array($cachedTables)) {
$tables = $cachedTables;
$cached->exec("\x50\x52\x41\x47\x4d\x41\x20\x71\x75\x65\x72\x79\x5f\x6f\x6e\x6c\x79\x20\x3d\x20\x4f\x4e");
return $cached;
}
} catch (\Throwable $ignored) {
 
}
$cached = null;
}
$temporary = tempnam($directory, "\x65\x78\x63\x65\x6c\x2d");
if ($temporary === false) throw new RuntimeException("\xe6\x97\xa0\xe6\xb3\x95\xe5\x88\x9b\xe5\xbb\xba\x20\x45\x78\x63\x65\x6c\x20\xe7\xbc\x93\xe5\xad\x98\xe6\x96\x87\xe4\xbb\xb6\xef\xbc\x81");
$build($temporary, $fingerprint, $tables);
 
if (!@rename($temporary, $target)) {
if ((is_file($target) && !@unlink($target)) || !@rename($temporary, $target)) {
throw new RuntimeException("\xe6\x97\xa0\xe6\xb3\x95\xe6\x9b\xb4\xe6\x96\xb0\x20\x45\x78\x63\x65\x6c\x20\xe7\xbc\x93\xe5\xad\x98\xe6\x96\x87\xe4\xbb\xb6\xef\xbc\x81");
}
}
$temporary = null;
$pdo = new PDO("\x73\x71\x6c\x69\x74\x65\x3a" . $target, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("\x50\x52\x41\x47\x4d\x41\x20\x71\x75\x65\x72\x79\x5f\x6f\x6e\x6c\x79\x20\x3d\x20\x4f\x4e");
return $pdo;
} finally {
if ($temporary && is_file($temporary)) @unlink($temporary);
flock($lock, LOCK_UN);
fclose($lock);
}
}

private static function build(string $path, array &$tables, string $database, string $fingerprint, string $revision): PDO
{
$reader = strtolower(pathinfo($path, PATHINFO_EXTENSION)) === "\x78\x6c\x73" ? new Xls() : new Xlsx();
$reader->setReadEmptyCells(false);
$workbook = $reader->load($path);
$pdo = new PDO("\x73\x71\x6c\x69\x74\x65\x3a" . $database, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$tables = [];
$usedTables = [mb_strtolower(self::META_TABLE) => true];
try {
$pdo->beginTransaction();
foreach ($workbook->getAllSheets() as $index => $sheet) {
$sheetName = $sheet->getTitle();
$name = self::uniqueName(preg_match("\x2f\x5e\x73\x71\x6c\x69\x74\x65\x5f\x2f\x69", $sheetName) ? "\x73\x68\x65\x65\x74\x5f" . ($index + 1) : $sheetName, $usedTables);
$lastColumn = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());
if ($lastColumn > 2000) {
throw new RuntimeException("\x45\x78\x63\x65\x6c\x20\xe5\xb7\xa5\xe4\xbd\x9c\xe8\xa1\xa8\xe5\x88\x97\xe6\x95\xb0\xe8\xb6\x85\xe8\xbf\x87\x20\x53\x51\x4c\x69\x74\x65\x20\xe6\x94\xaf\xe6\x8c\x81\xe7\x9a\x84\xe8\x8c\x83\xe5\x9b\xb4\xef\xbc\x81");
}
$columns = [];
$usedColumns = [];
for ($column = 1; $column <= $lastColumn; $column++) {
$cell = Coordinate::stringFromColumnIndex($column) . "\x31";
$header = $sheet->cellExists($cell) ? trim((string) self::cellValue($sheet->getCell($cell))) : "";
$columns[] = self::uniqueName($header !== "" ? $header : "\x63\x6f\x6c\x75\x6d\x6e\x5f" . Coordinate::stringFromColumnIndex($column), $usedColumns);
}
$table = self::quoteIdentifier($name);
$pdo->exec("\x43\x52\x45\x41\x54\x45\x20\x54\x41\x42\x4c\x45\x20" . $table . "\x20\x28" . implode("\x2c\x20", array_map([self::class, "\x71\x75\x6f\x74\x65\x49\x64\x65\x6e\x74\x69\x66\x69\x65\x72"], $columns)) . "\x29");
$statements = [];
foreach (self::dataRows($sheet, $lastColumn) as $values) {
if (count(array_filter($values, static function ($value) { return $value !== null && $value !== ""; })) === 0) {
continue;
}
$pattern = implode("\x2c\x20", array_map(static function ($value) {
return is_float($value) ? "\x43\x41\x53\x54\x28\x3f\x20\x41\x53\x20\x52\x45\x41\x4c\x29" : "\x3f";
}, $values));
if (!isset($statements[$pattern])) {
 
if (count($statements) >= 32) $statements = [];
$statements[$pattern] = $pdo->prepare("\x49\x4e\x53\x45\x52\x54\x20\x49\x4e\x54\x4f\x20" . $table . "\x20\x56\x41\x4c\x55\x45\x53\x20\x28" . $pattern . "\x29");
}
$statement = $statements[$pattern];
foreach ($values as $position => $value) {
$type = $value === null ? PDO::PARAM_NULL : (is_int($value) || is_bool($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
$statement->bindValue($position + 1, $value, $type);
}
$statement->execute();
}
$tables[] = ["\x73\x68\x65\x65\x74" => $sheetName, "\x6e\x61\x6d\x65" => $name, "\x63\x6f\x6c\x75\x6d\x6e\x73" => $columns];
}
$pdo->exec("\x43\x52\x45\x41\x54\x45\x20\x54\x41\x42\x4c\x45\x20" . self::quoteIdentifier(self::META_TABLE) . "\x20\x28\x66\x69\x6e\x67\x65\x72\x70\x72\x69\x6e\x74\x20\x54\x45\x58\x54\x2c\x20\x72\x65\x76\x69\x73\x69\x6f\x6e\x20\x54\x45\x58\x54\x2c\x20\x63\x61\x63\x68\x65\x5f\x76\x65\x72\x73\x69\x6f\x6e\x20\x49\x4e\x54\x45\x47\x45\x52\x2c\x20\x74\x61\x62\x6c\x65\x73\x5f\x6a\x73\x6f\x6e\x20\x54\x45\x58\x54\x29");
$metadata = $pdo->prepare("\x49\x4e\x53\x45\x52\x54\x20\x49\x4e\x54\x4f\x20" . self::quoteIdentifier(self::META_TABLE) . "\x20\x56\x41\x4c\x55\x45\x53\x20\x28\x3f\x2c\x20\x3f\x2c\x20\x3f\x2c\x20\x3f\x29");
$metadata->execute([$fingerprint, $revision, self::CACHE_VERSION, json_encode($tables, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
$pdo->commit();
$pdo->exec("\x50\x52\x41\x47\x4d\x41\x20\x71\x75\x65\x72\x79\x5f\x6f\x6e\x6c\x79\x20\x3d\x20\x4f\x4e");
return $pdo;
} finally {
$workbook->disconnectWorksheets();
}
}

private static function dataRows($sheet, int $columnCount): \Generator
{
$currentRow = 0;
$values = [];
 
foreach ($sheet->getCoordinates() as $address) {
[$column, $row] = Coordinate::coordinateFromString($address);
$row = (int) $row;
if ($row === 1) continue;
if ($row !== $currentRow) {
if ($currentRow > 0) yield $values;
$currentRow = $row;
$values = array_fill(0, $columnCount, null);
}
$values[Coordinate::columnIndexFromString($column) - 1] = self::cellValue($sheet->getCell($address));
}
if ($currentRow > 0) yield $values;
}

private static function cellValue($cell)
{
$value = $cell->getDataType() === DataType::TYPE_FORMULA ? $cell->getOldCalculatedValue() : $cell->getValue();
if ((is_int($value) || is_float($value)) && Date::isDateTime($cell, $value)) {
$date = Date::excelToDateTimeObject($value);
return $date->format($date->format("\x48\x3a\x69\x3a\x73") === "\x30\x30\x3a\x30\x30\x3a\x30\x30" ? "\x59\x2d\x6d\x2d\x64" : "\x59\x2d\x6d\x2d\x64\x20\x48\x3a\x69\x3a\x73");
}
return is_object($value) ? (string) $value : $value;
}

private static function uniqueName(string $name, array &$used): string
{
$candidate = $name;
$suffix = 2;
while (isset($used[mb_strtolower($candidate)])) {
$candidate = $name . "\x5f" . $suffix++;
}
$used[mb_strtolower($candidate)] = true;
return $candidate;
}

private static function quoteIdentifier(string $value): string
{
return "\x22" . str_replace("\x22", "\x22\x22", $value) . "\x22";
}
}

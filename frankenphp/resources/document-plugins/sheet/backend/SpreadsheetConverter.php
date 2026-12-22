<?php

namespace DocumentPlugins\sheet\backend;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Shared\Drawing;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Writer\Xls as XlsWriter;

class SpreadsheetConverter
{
public const VERSION = "\x77\x6f\x6f\x6b\x74\x65\x61\x6d\x2d\x75\x6e\x69\x76\x65\x72\x2d\x73\x68\x65\x65\x74\x2d\x76\x32";

private const HORIZONTAL = [1 => "\x6c\x65\x66\x74", 2 => "\x63\x65\x6e\x74\x65\x72", 3 => "\x72\x69\x67\x68\x74", 4 => "\x6a\x75\x73\x74\x69\x66\x79", 6 => "\x64\x69\x73\x74\x72\x69\x62\x75\x74\x65\x64"];
private const VERTICAL = [1 => "\x74\x6f\x70", 2 => "\x63\x65\x6e\x74\x65\x72", 3 => "\x62\x6f\x74\x74\x6f\x6d"];
private const BORDERS = [0 => "\x6e\x6f\x6e\x65", 1 => "\x74\x68\x69\x6e", 2 => "\x68\x61\x69\x72", 3 => "\x64\x6f\x74\x74\x65\x64", 4 => "\x64\x61\x73\x68\x65\x64", 5 => "\x64\x61\x73\x68\x44\x6f\x74",
6 => "\x64\x61\x73\x68\x44\x6f\x74\x44\x6f\x74", 7 => "\x64\x6f\x75\x62\x6c\x65", 8 => "\x6d\x65\x64\x69\x75\x6d", 9 => "\x6d\x65\x64\x69\x75\x6d\x44\x61\x73\x68\x65\x64", 10 => "\x6d\x65\x64\x69\x75\x6d\x44\x61\x73\x68\x44\x6f\x74",
11 => "\x6d\x65\x64\x69\x75\x6d\x44\x61\x73\x68\x44\x6f\x74\x44\x6f\x74", 12 => "\x73\x6c\x61\x6e\x74\x44\x61\x73\x68\x44\x6f\x74", 13 => "\x74\x68\x69\x63\x6b"];
private const SIDES = ["\x74" => "\x54\x6f\x70", "\x72" => "\x52\x69\x67\x68\x74", "\x62" => "\x42\x6f\x74\x74\x6f\x6d", "\x6c" => "\x4c\x65\x66\x74"];

public function import(string $path, string $extension, string $title): array
{
$reader = strtolower($extension) === "\x78\x6c\x73" ? new Xls() : new Xlsx();
$previousCalendar = Date::getExcelCalendar();
try {
$spreadsheet = $reader->load($path);
$workbook = ["\x69\x64" => "\x77\x6f\x72\x6b\x62\x6f\x6f\x6b\x2d\x30\x31", "\x6e\x61\x6d\x65" => $title, "\x73\x74\x79\x6c\x65\x73" => [], "\x73\x68\x65\x65\x74\x4f\x72\x64\x65\x72" => [], "\x73\x68\x65\x65\x74\x73" => []];
foreach ($spreadsheet->getCellXfCollection() as $index => $style) {
$workbook["\x73\x74\x79\x6c\x65\x73"]["\x73\x74\x79\x6c\x65\x2d" . $index] = $this->importStyle($style);
}
$font = $spreadsheet->getDefaultStyle()->getFont();
foreach ($spreadsheet->getAllSheets() as $index => $sheet) {
$id = "\x73\x68\x65\x65\x74\x2d" . ($index + 1);
$cells = [];
foreach ($sheet->getCoordinates(false) as $coordinate) {
$cell = $sheet->getCell($coordinate);
[$column, $row] = Coordinate::indexesFromString($coordinate);
$value = $cell->getValue();
if ($value === null && $cell->getXfIndex() === 0) continue;
$data = ["\x73" => "\x73\x74\x79\x6c\x65\x2d" . $cell->getXfIndex()];
if ($cell->getDataType() === DataType::TYPE_FORMULA) {
$data["\x66"] = $value;
$value = $cell->getOldCalculatedValue();
}
if ($value instanceof RichText) $value = $value->getPlainText();
if (Date::getExcelCalendar() === Date::CALENDAR_MAC_1904 && is_numeric($value) && Date::isDateTime($cell, $value)) {
$value += 1462;
}
if ($value !== null && is_scalar($value)) {
$data["\x76"] = $value;
$data["\x74"] = is_bool($value) ? 3 : (is_numeric($value) && !is_string($value) ? 2 : 1);
}
$cells[$row - 1][$column - 1] = $data;
}
$merges = [];
foreach ($sheet->getMergeCells() as $range) {
[[$startColumn, $startRow], [$endColumn, $endRow]] = Coordinate::rangeBoundaries($range);
$merges[] = ["\x73\x74\x61\x72\x74\x52\x6f\x77" => $startRow - 1, "\x65\x6e\x64\x52\x6f\x77" => $endRow - 1,
"\x73\x74\x61\x72\x74\x43\x6f\x6c\x75\x6d\x6e" => $startColumn - 1, "\x65\x6e\x64\x43\x6f\x6c\x75\x6d\x6e" => $endColumn - 1];
}
$rows = [];
foreach ($sheet->getRowDimensions() as $row => $dimension) {
$rows[$row - 1] = ["\x68\x64" => (int) !$dimension->getVisible()];
if ($dimension->getRowHeight() >= 0) $rows[$row - 1]["\x68"] = Drawing::pointsToPixels($dimension->getRowHeight());
}
$columns = [];
foreach ($sheet->getColumnDimensions() as $column => $dimension) {
$column = Coordinate::columnIndexFromString($column) - 1;
$columns[$column] = ["\x68\x64" => (int) !$dimension->getVisible()];
if ($dimension->getWidth() >= 0) $columns[$column]["\x77"] = Drawing::cellDimensionToPixels($dimension->getWidth(), $font);
}
[$freezeColumn, $freezeRow] = Coordinate::indexesFromString($sheet->getFreezePane() ?: "\x41\x31");
$workbook["\x73\x68\x65\x65\x74\x4f\x72\x64\x65\x72"][] = $id;
$workbook["\x73\x68\x65\x65\x74\x73"][$id] = [
"\x69\x64" => $id, "\x6e\x61\x6d\x65" => $sheet->getTitle(),
"\x63\x65\x6c\x6c\x44\x61\x74\x61" => (object) array_map(static function ($row) { return (object) $row; }, $cells),
"\x72\x6f\x77\x43\x6f\x75\x6e\x74" => max(1000, $sheet->getHighestRow()),
"\x63\x6f\x6c\x75\x6d\x6e\x43\x6f\x75\x6e\x74" => max(26, Coordinate::columnIndexFromString($sheet->getHighestColumn())),
"\x72\x6f\x77\x44\x61\x74\x61" => (object) $rows, "\x63\x6f\x6c\x75\x6d\x6e\x44\x61\x74\x61" => (object) $columns,
"\x6d\x65\x72\x67\x65\x44\x61\x74\x61" => $merges, "\x73\x68\x6f\x77\x47\x72\x69\x64\x6c\x69\x6e\x65\x73" => (int) $sheet->getShowGridlines(),
"\x68\x69\x64\x64\x65\x6e" => (int) ($sheet->getSheetState() !== "\x76\x69\x73\x69\x62\x6c\x65"),
"\x66\x72\x65\x65\x7a\x65" => ["\x78\x53\x70\x6c\x69\x74" => $freezeColumn - 1, "\x79\x53\x70\x6c\x69\x74" => $freezeRow - 1,
"\x73\x74\x61\x72\x74\x43\x6f\x6c\x75\x6d\x6e" => $freezeColumn > 1 ? $freezeColumn - 1 : -1,
"\x73\x74\x61\x72\x74\x52\x6f\x77" => $freezeRow > 1 ? $freezeRow - 1 : -1],
];
if ($sheet->getDefaultRowDimension()->getRowHeight() > 0) {
$workbook["\x73\x68\x65\x65\x74\x73"][$id]["\x64\x65\x66\x61\x75\x6c\x74\x52\x6f\x77\x48\x65\x69\x67\x68\x74"] = Drawing::pointsToPixels($sheet->getDefaultRowDimension()->getRowHeight());
}
if ($sheet->getDefaultColumnDimension()->getWidth() > 0) {
$workbook["\x73\x68\x65\x65\x74\x73"][$id]["\x64\x65\x66\x61\x75\x6c\x74\x43\x6f\x6c\x75\x6d\x6e\x57\x69\x64\x74\x68"] = Drawing::cellDimensionToPixels($sheet->getDefaultColumnDimension()->getWidth(), $font);
}
}
return ["\x76\x65\x72\x73\x69\x6f\x6e" => self::VERSION, "\x77\x6f\x72\x6b\x62\x6f\x6f\x6b" => $workbook, "\x63\x68\x61\x72\x74\x73" => [], "\x64\x62\x49\x6d\x70\x6f\x72\x74\x43\x6f\x6e\x66\x69\x67" => (object) []];
} finally {
if (isset($spreadsheet)) $spreadsheet->disconnectWorksheets();
Date::setExcelCalendar($previousCalendar);
}
}

public function workbookFromDocument(array $data): array
{
 
if (($data["\x76\x65\x72\x73\x69\x6f\x6e"] ?? "") === self::VERSION) {
$data = $data["\x77\x6f\x72\x6b\x62\x6f\x6f\x6b"] ?? [];
}
if (!empty($data["\x73\x68\x65\x65\x74\x73"])) {
return $data;
}

 
$sheets = [];
$legacySheets = isset($data[0]) ? $data : [$data];
foreach ($legacySheets as $index => $legacySheet) {
$id = "\x73\x68\x65\x65\x74\x2d" . ($index + 1);
$cellData = [];
foreach ($legacySheet["\x72\x6f\x77\x73"] ?? [] as $row => $rowData) {
if (!is_numeric($row)) continue;
foreach ($rowData["\x63\x65\x6c\x6c\x73"] ?? [] as $column => $cell) {
if (!is_numeric($column)) continue;
$cellData[$row][$column] = ["\x76" => $cell["\x74\x65\x78\x74"] ?? ""];
}
}
$sheets[$id] = ["\x6e\x61\x6d\x65" => $legacySheet["\x6e\x61\x6d\x65"] ?? "\x53\x68\x65\x65\x74" . ($index + 1), "\x63\x65\x6c\x6c\x44\x61\x74\x61" => $cellData];
}
return ["\x73\x68\x65\x65\x74\x4f\x72\x64\x65\x72" => array_keys($sheets), "\x73\x68\x65\x65\x74\x73" => $sheets];
}

public function export(array $workbook, string $path, string $extension = "\x78\x6c\x73\x78"): void
{
$sheets = $workbook["\x73\x68\x65\x65\x74\x73"] ?? [];
if (!is_array($sheets) || !$sheets) throw new \InvalidArgumentException("\x45\x6d\x70\x74\x79\x20\x77\x6f\x72\x6b\x62\x6f\x6f\x6b");
$order = array_unique(array_merge($workbook["\x73\x68\x65\x65\x74\x4f\x72\x64\x65\x72"] ?? [], array_keys($sheets)));
$spreadsheet = new Spreadsheet();
$font = $spreadsheet->getDefaultStyle()->getFont();
$previousCalendar = Date::getExcelCalendar();
Date::setExcelCalendar(Date::CALENDAR_WINDOWS_1900);
try {
$spreadsheet->removeSheetByIndex(0);
foreach ($order as $id) {
if (!isset($sheets[$id])) continue;
$data = $sheets[$id];
$sheet = $spreadsheet->createSheet();
$sheet->setTitle($data["\x6e\x61\x6d\x65"] ?? "\x53\x68\x65\x65\x74" . $spreadsheet->getSheetCount(), false);
if (!empty($data["\x64\x65\x66\x61\x75\x6c\x74\x52\x6f\x77\x48\x65\x69\x67\x68\x74"])) $sheet->getDefaultRowDimension()->setRowHeight(Drawing::pixelsToPoints($data["\x64\x65\x66\x61\x75\x6c\x74\x52\x6f\x77\x48\x65\x69\x67\x68\x74"]));
if (!empty($data["\x64\x65\x66\x61\x75\x6c\x74\x43\x6f\x6c\x75\x6d\x6e\x57\x69\x64\x74\x68"])) $sheet->getDefaultColumnDimension()->setWidth(Drawing::pixelsToCellDimension($data["\x64\x65\x66\x61\x75\x6c\x74\x43\x6f\x6c\x75\x6d\x6e\x57\x69\x64\x74\x68"], $font));
foreach ($data["\x63\x65\x6c\x6c\x44\x61\x74\x61"] ?? [] as $row => $cells) {
foreach ($cells ?? [] as $column => $cell) {
if (!is_array($cell)) continue;
if ((int) $row < 0 || (int) $column < 0 || (int) $row >= ($extension === "\x78\x6c\x73" ? 65536 : 1048576)
|| (int) $column >= ($extension === "\x78\x6c\x73" ? 256 : 16384)) {
throw new \InvalidArgumentException("\x43\x65\x6c\x6c\x20\x65\x78\x63\x65\x65\x64\x73\x20\x45\x78\x63\x65\x6c\x20\x66\x6f\x72\x6d\x61\x74\x20\x6c\x69\x6d\x69\x74\x73");
}
$address = Coordinate::stringFromColumnIndex((int) $column + 1) . ((int) $row + 1);
if (!empty($cell["\x66"])) {
$sheet->setCellValueExplicit($address, $cell["\x66"], DataType::TYPE_FORMULA);
} elseif (isset($cell["\x76"]) || isset($cell["\x70"]["\x62\x6f\x64\x79"]["\x64\x61\x74\x61\x53\x74\x72\x65\x61\x6d"])) {
$value = $cell["\x76"] ?? rtrim($cell["\x70"]["\x62\x6f\x64\x79"]["\x64\x61\x74\x61\x53\x74\x72\x65\x61\x6d"], "\r\n");
$type = $cell["\x74"] ?? null;
$excelType = $type === 3 || is_bool($value) ? DataType::TYPE_BOOL
: ($type === 2 || is_int($value) || is_float($value) ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING);
if (in_array($type, [1, 4], true)) $excelType = DataType::TYPE_STRING;
$sheet->setCellValueExplicit($address, $value, $excelType);
}
$style = $cell["\x73"] ?? null;
if (is_string($style)) $style = $workbook["\x73\x74\x79\x6c\x65\x73"][$style] ?? null;
if (is_array($style)) $this->exportStyle($sheet->getStyle($address), $style);
}
}
foreach ($data["\x6d\x65\x72\x67\x65\x44\x61\x74\x61"] ?? [] as $range) {
$sheet->mergeCells(Coordinate::stringFromColumnIndex($range["\x73\x74\x61\x72\x74\x43\x6f\x6c\x75\x6d\x6e"] + 1) . ($range["\x73\x74\x61\x72\x74\x52\x6f\x77"] + 1)
. "\x3a" . Coordinate::stringFromColumnIndex($range["\x65\x6e\x64\x43\x6f\x6c\x75\x6d\x6e"] + 1) . ($range["\x65\x6e\x64\x52\x6f\x77"] + 1));
}
foreach ($data["\x72\x6f\x77\x44\x61\x74\x61"] ?? [] as $row => $info) {
if (!is_array($info)) continue;
$dimension = $sheet->getRowDimension((int) $row + 1);
if (isset($info["\x68"])) $dimension->setRowHeight(Drawing::pixelsToPoints($info["\x68"]));
$dimension->setVisible(empty($info["\x68\x64"]));
}
foreach ($data["\x63\x6f\x6c\x75\x6d\x6e\x44\x61\x74\x61"] ?? [] as $column => $info) {
if (!is_array($info)) continue;
$dimension = $sheet->getColumnDimensionByColumn((int) $column + 1);
if (isset($info["\x77"])) $dimension->setWidth(Drawing::pixelsToCellDimension($info["\x77"], $font));
$dimension->setVisible(empty($info["\x68\x64"]));
}
$sheet->setShowGridlines(!isset($data["\x73\x68\x6f\x77\x47\x72\x69\x64\x6c\x69\x6e\x65\x73"]) || (bool) $data["\x73\x68\x6f\x77\x47\x72\x69\x64\x6c\x69\x6e\x65\x73"]);
$freeze = $data["\x66\x72\x65\x65\x7a\x65"] ?? [];
if (!empty($freeze["\x78\x53\x70\x6c\x69\x74"]) || !empty($freeze["\x79\x53\x70\x6c\x69\x74"])) {
$sheet->freezePane(Coordinate::stringFromColumnIndex(max(0, $freeze["\x73\x74\x61\x72\x74\x43\x6f\x6c\x75\x6d\x6e"] ?? $freeze["\x78\x53\x70\x6c\x69\x74"] ?? 0) + 1)
. (max(0, $freeze["\x73\x74\x61\x72\x74\x52\x6f\x77"] ?? $freeze["\x79\x53\x70\x6c\x69\x74"] ?? 0) + 1));
}
if (!empty($data["\x68\x69\x64\x64\x65\x6e"])) $sheet->setSheetState("\x68\x69\x64\x64\x65\x6e");
}
foreach ($spreadsheet->getAllSheets() as $index => $sheet) {
if ($sheet->getSheetState() === "\x76\x69\x73\x69\x62\x6c\x65") {
$spreadsheet->setActiveSheetIndex($index);
break;
}
}
$writer = $extension === "\x78\x6c\x73" ? new XlsWriter($spreadsheet) : new XlsxWriter($spreadsheet);
$writer->setPreCalculateFormulas(false);
$writer->save($path);
} finally {
$spreadsheet->disconnectWorksheets();
Date::setExcelCalendar($previousCalendar);
}
}

private function importStyle(Style $style): array
{
$font = $style->getFont();
$alignment = $style->getAlignment();
$data = ["\x66\x66" => $font->getName(), "\x66\x73" => $font->getSize(), "\x62\x6c" => (int) $font->getBold(),
"\x69\x74" => (int) $font->getItalic(), "\x75\x6c" => ["\x73" => (int) ($font->getUnderline() !== Font::UNDERLINE_NONE)],
"\x73\x74" => ["\x73" => (int) $font->getStrikethrough()], "\x63\x6c" => ["\x72\x67\x62" => "\x23" . $font->getColor()->getRGB()],
"\x68\x74" => array_search($alignment->getHorizontal(), self::HORIZONTAL, true) ?: 0,
"\x76\x74" => array_search($alignment->getVertical(), self::VERTICAL, true) ?: 0,
"\x74\x62" => $alignment->getWrapText() ? 3 : 1];
if ($style->getFill()->getFillType() !== Fill::FILL_NONE) $data["\x62\x67"] = ["\x72\x67\x62" => "\x23" . $style->getFill()->getStartColor()->getRGB()];
$pattern = $style->getNumberFormat()->getFormatCode();
if ($pattern && $pattern !== "\x47\x65\x6e\x65\x72\x61\x6c") $data["\x6e"] = ["\x70\x61\x74\x74\x65\x72\x6e" => $pattern];
foreach (self::SIDES as $key => $side) {
$border = $style->getBorders()->{"\x67\x65\x74" . $side}();
$type = array_search($border->getBorderStyle(), self::BORDERS, true);
if ($type) $data["\x62\x64"][$key] = ["\x73" => $type, "\x63\x6c" => ["\x72\x67\x62" => "\x23" . $border->getColor()->getRGB()]];
}
return $data;
}

private function exportStyle(Style $style, array $data): void
{
$font = $style->getFont();
if (isset($data["\x66\x66"])) $font->setName($data["\x66\x66"]);
if (!empty($data["\x66\x73"])) $font->setSize($data["\x66\x73"]);
if (isset($data["\x62\x6c"])) $font->setBold((bool) $data["\x62\x6c"]);
if (isset($data["\x69\x74"])) $font->setItalic((bool) $data["\x69\x74"]);
if (isset($data["\x75\x6c"]["\x73"])) $font->setUnderline($data["\x75\x6c"]["\x73"] ? Font::UNDERLINE_SINGLE : Font::UNDERLINE_NONE);
if (isset($data["\x73\x74"]["\x73"])) $font->setStrikethrough((bool) $data["\x73\x74"]["\x73"]);
if ($color = $this->rgb($data["\x63\x6c"]["\x72\x67\x62"] ?? null)) $font->getColor()->setRGB($color);
if ($color = $this->rgb($data["\x62\x67"]["\x72\x67\x62"] ?? null)) $style->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($color);
if (isset(self::HORIZONTAL[$data["\x68\x74"] ?? 0])) $style->getAlignment()->setHorizontal(self::HORIZONTAL[$data["\x68\x74"]]);
if (isset(self::VERTICAL[$data["\x76\x74"] ?? 0])) $style->getAlignment()->setVertical(self::VERTICAL[$data["\x76\x74"]]);
if (isset($data["\x74\x62"])) $style->getAlignment()->setWrapText($data["\x74\x62"] === 3);
if (!empty($data["\x6e"]["\x70\x61\x74\x74\x65\x72\x6e"])) $style->getNumberFormat()->setFormatCode($data["\x6e"]["\x70\x61\x74\x74\x65\x72\x6e"]);
foreach (self::SIDES as $key => $side) {
if (!isset($data["\x62\x64"][$key])) continue;
$definition = $data["\x62\x64"][$key];
$border = $style->getBorders()->{"\x67\x65\x74" . $side}();
$border->setBorderStyle(self::BORDERS[$definition["\x73"] ?? 0] ?? Border::BORDER_NONE);
if ($color = $this->rgb($definition["\x63\x6c"]["\x72\x67\x62"] ?? null)) $border->getColor()->setRGB($color);
}
}

private function rgb($value): ?string
{
if (is_string($value) && preg_match("\x2f\x5e\x23\x3f\x28\x5b\x30\x2d\x39\x61\x2d\x66\x5d\x7b\x36\x7d\x29\x24\x2f\x69", $value, $matches)) return $matches[1];
return null;
}
}

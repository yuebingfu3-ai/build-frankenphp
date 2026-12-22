<?php

namespace DocumentPlugins\document\backend;

use InvalidArgumentException;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Element\AbstractContainer;

class TiptapJsonToDocx
{
private PhpWord $phpWord;
private string $publicRootDir;
private array $temporaryImages = [];
private int $maxImageWidthPx = 560;  
private int $pageContentWidthTwips = 9000;  

/**
     * @param string $publicRootDir 静态资源根目录绝对路径（用于将 /uploads/a.png 映射为磁盘路径）
     */
public function __construct(string $publicRootDir)
{
$this->publicRootDir = rtrim($publicRootDir, "\x2f\x5c");
$this->phpWord = new PhpWord();
$this->initDefaultStyles();
}

private function initDefaultStyles(): void
{
 
$this->phpWord->setDefaultFontName("\x43\x61\x6c\x69\x62\x72\x69");
$this->phpWord->setDefaultFontSize(11);
$this->phpWord->setDefaultParagraphStyle([
"\x73\x70\x61\x63\x65\x41\x66\x74\x65\x72" => Converter::pointToTwip(6),
"\x6c\x69\x6e\x65\x48\x65\x69\x67\x68\x74" => 1.25,
]);

 
$headingSizes = [1 => 22, 2 => 18, 3 => 15, 4 => 13, 5 => 12, 6 => 11];
foreach ($headingSizes as $level => $size) {
$this->phpWord->addTitleStyle($level, [
"\x6e\x61\x6d\x65" => "\x43\x61\x6c\x69\x62\x72\x69",
"\x73\x69\x7a\x65" => $size,
"\x62\x6f\x6c\x64" => true,
"\x63\x6f\x6c\x6f\x72" => "\x31\x46\x32\x39\x33\x37",
], [
"\x73\x70\x61\x63\x65\x42\x65\x66\x6f\x72\x65" => Converter::pointToTwip(12),
"\x73\x70\x61\x63\x65\x41\x66\x74\x65\x72" => Converter::pointToTwip(6),
]);
}

 
$this->phpWord->addNumberingStyle("\x74\x69\x70\x74\x61\x70\x5f\x6f\x72\x64\x65\x72\x65\x64", [
"\x74\x79\x70\x65" => "\x6d\x75\x6c\x74\x69\x6c\x65\x76\x65\x6c",
"\x6c\x65\x76\x65\x6c\x73" => [
["\x66\x6f\x72\x6d\x61\x74" => "\x64\x65\x63\x69\x6d\x61\x6c", "\x74\x65\x78\x74" => "\x25\x31\x2e", "\x6c\x65\x66\x74" => 360, "\x68\x61\x6e\x67\x69\x6e\x67" => 360, "\x74\x61\x62\x50\x6f\x73" => 360],
["\x66\x6f\x72\x6d\x61\x74" => "\x6c\x6f\x77\x65\x72\x4c\x65\x74\x74\x65\x72", "\x74\x65\x78\x74" => "\x25\x32\x29", "\x6c\x65\x66\x74" => 720, "\x68\x61\x6e\x67\x69\x6e\x67" => 360, "\x74\x61\x62\x50\x6f\x73" => 720],
],
]);
}

/**
     * 将 Tiptap JSON（数组或 JSON 字符串）导出为 .docx 文件
     *
     * @param array|string $tiptapJson 前端 editor.getJSON() 数据
     * @param string       $outputPath 输出的 .docx 磁盘绝对路径
     */
public function export(array|string $tiptapJson, string $outputPath): void
{
$doc = is_string($tiptapJson) ? json_decode($tiptapJson, true) : $tiptapJson;
if (!is_array($doc) || ($doc["\x74\x79\x70\x65"] ?? "") !== "\x64\x6f\x63") {
throw new InvalidArgumentException("\xe6\x97\xa0\xe6\x95\x88\xe7\x9a\x84\x20\x54\x69\x70\x74\x61\x70\x20\x4a\x53\x4f\x4e\x20\xe5\x86\x85\xe5\xae\xb9");
}

$section = $this->phpWord->addSection([
"\x6d\x61\x72\x67\x69\x6e\x54\x6f\x70" => Converter::cmToTwip(2.0),
"\x6d\x61\x72\x67\x69\x6e\x42\x6f\x74\x74\x6f\x6d" => Converter::cmToTwip(2.0),
"\x6d\x61\x72\x67\x69\x6e\x4c\x65\x66\x74" => Converter::cmToTwip(2.2),
"\x6d\x61\x72\x67\x69\x6e\x52\x69\x67\x68\x74" => Converter::cmToTwip(2.2),
]);

try {
$this->renderNodes($section, $doc["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? []);

$dir = dirname($outputPath);
if (!is_dir($dir)) {
mkdir($dir, 0755, true);
}

$writer = IOFactory::createWriter($this->phpWord, "\x57\x6f\x72\x64\x32\x30\x30\x37");
$writer->save($outputPath);
} finally {
foreach ($this->temporaryImages as $image) {
@unlink($image);
}
$this->temporaryImages = [];
}
}

private function renderNodes(AbstractContainer $container, array $nodes, array $context = []): void
{
foreach ($nodes as $node) {
$type = $node["\x74\x79\x70\x65"] ?? "";
$attrs = $node["\x61\x74\x74\x72\x73"] ?? [];
$children = $node["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? [];

switch ($type) {
case "\x68\x65\x61\x64\x69\x6e\x67":
$level = (int)($attrs["\x6c\x65\x76\x65\x6c"] ?? 1);
$text = $this->extractPlainText($children);
$container->addTitle($text, $level);
break;

case "\x70\x61\x72\x61\x67\x72\x61\x70\x68":
$this->renderParagraph($container, $children, $attrs);
break;

case "\x62\x75\x6c\x6c\x65\x74\x4c\x69\x73\x74":
$this->renderList($container, $children, false, $context["\x6c\x69\x73\x74\x44\x65\x70\x74\x68"] ?? 0);
break;

case "\x6f\x72\x64\x65\x72\x65\x64\x4c\x69\x73\x74":
$this->renderList($container, $children, true, $context["\x6c\x69\x73\x74\x44\x65\x70\x74\x68"] ?? 0);
break;

case "\x62\x6c\x6f\x63\x6b\x71\x75\x6f\x74\x65":
$this->renderBlockquote($container, $children);
break;

case "\x63\x6f\x64\x65\x42\x6c\x6f\x63\x6b":
$this->renderCodeBlock($container, $children);
break;

case "\x69\x6d\x61\x67\x65":
$this->renderImage($container, $attrs);
break;

case "\x74\x61\x62\x6c\x65":
$this->renderTable($container, $children);
break;

case "\x68\x6f\x72\x69\x7a\x6f\x6e\x74\x61\x6c\x52\x75\x6c\x65":
$container->addLine([
"\x77\x65\x69\x67\x68\x74" => 1,
"\x77\x69\x64\x74\x68" => 450,
"\x68\x65\x69\x67\x68\x74" => 0,
"\x63\x6f\x6c\x6f\x72" => "\x44\x31\x44\x35\x44\x42",
]);
break;
}
}
}

private function renderParagraph(AbstractContainer $container, array $children, array $attrs = []): void
{
$pStyle = [];
if (!empty($attrs["\x74\x65\x78\x74\x41\x6c\x69\x67\x6e"])) {
$alignMap = [
"\x6c\x65\x66\x74" => Jc::LEFT,
"\x63\x65\x6e\x74\x65\x72" => Jc::CENTER,
"\x72\x69\x67\x68\x74" => Jc::RIGHT,
"\x6a\x75\x73\x74\x69\x66\x79" => Jc::BOTH,
];
if (isset($alignMap[$attrs["\x74\x65\x78\x74\x41\x6c\x69\x67\x6e"]])) {
$pStyle["\x61\x6c\x69\x67\x6e\x6d\x65\x6e\x74"] = $alignMap[$attrs["\x74\x65\x78\x74\x41\x6c\x69\x67\x6e"]];
}
}

if (empty($children)) {
$container->addTextBreak(1);
return;
}

$textRun = $container->addTextRun($pStyle);
$this->renderInlineNodes($textRun, $children);
}

private function renderInlineNodes($textRun, array $nodes): void
{
foreach ($nodes as $node) {
$type = $node["\x74\x79\x70\x65"] ?? "";

if ($type === "\x68\x61\x72\x64\x42\x72\x65\x61\x6b") {
$textRun->addTextBreak();
continue;
}

if ($type === "\x69\x6d\x61\x67\x65") {
$this->renderImage($textRun, $node["\x61\x74\x74\x72\x73"] ?? []);
continue;
}

if ($type !== "\x74\x65\x78\x74") {
continue;
}

$text = $node["\x74\x65\x78\x74"] ?? "";
$marks = $node["\x6d\x61\x72\x6b\x73"] ?? [];
$fontStyle = [];
$linkHref = null;

foreach ($marks as $mark) {
$markType = $mark["\x74\x79\x70\x65"] ?? "";
$markAttrs = $mark["\x61\x74\x74\x72\x73"] ?? [];

switch ($markType) {
case "\x62\x6f\x6c\x64":
$fontStyle["\x62\x6f\x6c\x64"] = true;
break;
case "\x69\x74\x61\x6c\x69\x63":
$fontStyle["\x69\x74\x61\x6c\x69\x63"] = true;
break;
case "\x75\x6e\x64\x65\x72\x6c\x69\x6e\x65":
$fontStyle["\x75\x6e\x64\x65\x72\x6c\x69\x6e\x65"] = "\x73\x69\x6e\x67\x6c\x65";
break;
case "\x73\x74\x72\x69\x6b\x65":
$fontStyle["\x73\x74\x72\x69\x6b\x65\x74\x68\x72\x6f\x75\x67\x68"] = true;
break;
case "\x63\x6f\x64\x65":
$fontStyle["\x6e\x61\x6d\x65"] = "\x43\x6f\x6e\x73\x6f\x6c\x61\x73";
$fontStyle["\x73\x69\x7a\x65"] = 10;
$fontStyle["\x63\x6f\x6c\x6f\x72"] = "\x44\x43\x32\x36\x32\x36";
$fontStyle["\x62\x67\x43\x6f\x6c\x6f\x72"] = "\x46\x33\x46\x34\x46\x36";
break;
case "\x74\x65\x78\x74\x53\x74\x79\x6c\x65":
if (!empty($markAttrs["\x63\x6f\x6c\x6f\x72"])) {
$fontStyle["\x63\x6f\x6c\x6f\x72"] = ltrim($markAttrs["\x63\x6f\x6c\x6f\x72"], "\x23");
}
break;
case "\x6c\x69\x6e\x6b":
$linkHref = $markAttrs["\x68\x72\x65\x66"] ?? null;
$fontStyle["\x63\x6f\x6c\x6f\x72"] = "\x32\x35\x36\x33\x45\x42";
$fontStyle["\x75\x6e\x64\x65\x72\x6c\x69\x6e\x65"] = "\x73\x69\x6e\x67\x6c\x65";
break;
}
}

if ($linkHref) {
$textRun->addLink($linkHref, $text, $fontStyle);
} else {
$textRun->addText($text, $fontStyle);
}
}
}

private function renderList(AbstractContainer $container, array $items, bool $isOrdered, int $depth): void
{
$listType = $isOrdered ? "\x74\x69\x70\x74\x61\x70\x5f\x6f\x72\x64\x65\x72\x65\x64" : \PhpOffice\PhpWord\Style\ListItem::TYPE_BULLET_FILLED;

foreach ($items as $item) {
if (($item["\x74\x79\x70\x65"] ?? "") !== "\x6c\x69\x73\x74\x49\x74\x65\x6d") {
continue;
}
$itemChildren = $item["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? [];
foreach ($itemChildren as $child) {
$childType = $child["\x74\x79\x70\x65"] ?? "";
if ($childType === "\x70\x61\x72\x61\x67\x72\x61\x70\x68") {
$listItemRun = $container->addListItemRun($depth, $listType);
$this->renderInlineNodes($listItemRun, $child["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? []);
} elseif ($childType === "\x62\x75\x6c\x6c\x65\x74\x4c\x69\x73\x74") {
$this->renderList($container, $child["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? [], false, $depth + 1);
} elseif ($childType === "\x6f\x72\x64\x65\x72\x65\x64\x4c\x69\x73\x74") {
$this->renderList($container, $child["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? [], true, $depth + 1);
}
}
}
}

private function renderBlockquote(AbstractContainer $container, array $children): void
{
 
$table = $container->addTable([
"\x62\x6f\x72\x64\x65\x72\x4c\x65\x66\x74\x53\x69\x7a\x65" => 18,
"\x62\x6f\x72\x64\x65\x72\x4c\x65\x66\x74\x43\x6f\x6c\x6f\x72" => "\x39\x43\x41\x33\x41\x46",
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x4c\x65\x66\x74" => 180,
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x54\x6f\x70" => 80,
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x42\x6f\x74\x74\x6f\x6d" => 80,
]);
$table->addRow();
$cell = $table->addCell($this->pageContentWidthTwips, ["\x62\x67\x43\x6f\x6c\x6f\x72" => "\x46\x39\x46\x41\x46\x42"]);
$this->renderNodes($cell, $children);
}
private function renderCodeBlock(AbstractContainer $container, array $children): void
{
$codeText = $this->extractPlainText($children);
$lines = explode("\n", $codeText);

$table = $container->addTable([
"\x62\x6f\x72\x64\x65\x72\x53\x69\x7a\x65" => 4,
"\x62\x6f\x72\x64\x65\x72\x43\x6f\x6c\x6f\x72" => "\x45\x35\x45\x37\x45\x42",
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x4c\x65\x66\x74" => 160,
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x52\x69\x67\x68\x74" => 160,
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x54\x6f\x70" => 120,
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x42\x6f\x74\x74\x6f\x6d" => 120,
]);
$table->addRow();
$cell = $table->addCell($this->pageContentWidthTwips, ["\x62\x67\x43\x6f\x6c\x6f\x72" => "\x46\x33\x46\x34\x46\x36"]);

foreach ($lines as $line) {
$cell->addText($line === "" ? "\x20" : $line, [
"\x6e\x61\x6d\x65" => "\x43\x6f\x6e\x73\x6f\x6c\x61\x73",
"\x73\x69\x7a\x65" => 9.5,
"\x63\x6f\x6c\x6f\x72" => "\x31\x31\x31\x38\x32\x37",
], [
"\x73\x70\x61\x63\x65\x41\x66\x74\x65\x72" => 0,
"\x6c\x69\x6e\x65\x48\x65\x69\x67\x68\x74" => 1.15,
]);
}
$container->addTextBreak(1);
}

private function renderImage($container, array $attrs): void
{
$src = $attrs["\x73\x72\x63"] ?? "";
if ($src === "") {
return;
}

$localPath = $this->resolveImagePath($src);
if (!$localPath || !file_exists($localPath)) {
return;
}

$imgStyle = [];
$info = @getimagesize($localPath);
if ($info && $info[0] > 0 && $info[1] > 0) {
$origW = $info[0];
$origH = $info[1];
 
$targetW = !empty($attrs["\x77\x69\x64\x74\x68"]) ? (int)$attrs["\x77\x69\x64\x74\x68"] : $origW;
if ($targetW > $this->maxImageWidthPx) {
$targetW = $this->maxImageWidthPx;
}
$targetH = (int)round($origH * ($targetW / $origW));

$imgStyle["\x77\x69\x64\x74\x68"] = $targetW;
$imgStyle["\x68\x65\x69\x67\x68\x74"] = $targetH;
}

$container->addImage($localPath, $imgStyle);
}

private function renderTable(AbstractContainer $container, array $rows): void
{
if (empty($rows)) {
return;
}

 
$colCount = 1;
foreach ($rows as $row) {
$count = count($row["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? []);
if ($count > $colCount) {
$colCount = $count;
}
}
$cellWidth = (int)floor($this->pageContentWidthTwips / $colCount);

$table = $container->addTable([
"\x62\x6f\x72\x64\x65\x72\x53\x69\x7a\x65" => 6,
"\x62\x6f\x72\x64\x65\x72\x43\x6f\x6c\x6f\x72" => "\x44\x31\x44\x35\x44\x42",
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x4c\x65\x66\x74" => 120,
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x52\x69\x67\x68\x74" => 120,
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x54\x6f\x70" => 80,
"\x63\x65\x6c\x6c\x4d\x61\x72\x67\x69\x6e\x42\x6f\x74\x74\x6f\x6d" => 80,
]);

foreach ($rows as $row) {
if (($row["\x74\x79\x70\x65"] ?? "") !== "\x74\x61\x62\x6c\x65\x52\x6f\x77") {
continue;
}
$table->addRow();
foreach ($row["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? [] as $cellNode) {
$isHeader = (($cellNode["\x74\x79\x70\x65"] ?? "") === "\x74\x61\x62\x6c\x65\x48\x65\x61\x64\x65\x72");
$cellStyle = $isHeader ? ["\x62\x67\x43\x6f\x6c\x6f\x72" => "\x46\x33\x46\x34\x46\x36"] : [];
$cell = $table->addCell($cellWidth, $cellStyle);
$this->renderNodes($cell, $cellNode["\x63\x6f\x6e\x74\x65\x6e\x74"] ?? []);
}
}
$container->addTextBreak(1);
}

private function resolveImagePath(string $src): ?string
{
if (preg_match("\x23\x5e\x64\x61\x74\x61\x3a\x69\x6d\x61\x67\x65\x2f\x28\x70\x6e\x67\x7c\x6a\x70\x65\x67\x7c\x6a\x70\x67\x7c\x67\x69\x66\x7c\x62\x6d\x70\x29\x3b\x62\x61\x73\x65\x36\x34\x2c\x28\x2e\x2b\x29\x24\x23\x69", $src, $matches)) {
$bytes = base64_decode($matches[2], true);
if ($bytes === false || !@getimagesizefromstring($bytes)) return null;
$tmpFile = tempnam(sys_get_temp_dir(), "\x77\x6f\x6f\x6b\x5f\x64\x6f\x63\x78\x5f\x69\x6d\x61\x67\x65\x5f");
if ($tmpFile === false) return null;
$this->temporaryImages[] = $tmpFile;
return file_put_contents($tmpFile, $bytes) !== false ? $tmpFile : null;
}

$urlPath = parse_url($src, PHP_URL_PATH);
if (!$urlPath) return null;
$root = realpath($this->publicRootDir);
$path = realpath($this->publicRootDir . "\x2f" . ltrim(rawurldecode($urlPath), "\x2f"));
return $root && $path && strpos($path, $root . DIRECTORY_SEPARATOR) === 0 && is_file($path) ? $path : null;
}

private function extractPlainText(array $nodes): string
{
$text = "";
foreach ($nodes as $node) {
if (($node["\x74\x79\x70\x65"] ?? "") === "\x74\x65\x78\x74") {
$text .= $node["\x74\x65\x78\x74"] ?? "";
} elseif (!empty($node["\x63\x6f\x6e\x74\x65\x6e\x74"])) {
$text .= $this->extractPlainText($node["\x63\x6f\x6e\x74\x65\x6e\x74"]);
}
}
return $text;
}
}

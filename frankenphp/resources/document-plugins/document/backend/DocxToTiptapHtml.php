<?php

namespace DocumentPlugins\document\backend;

use DOMDocument;
use DOMNode;
use DOMXPath;
use RuntimeException;
use ZipArchive;

class DocxToTiptapHtml
{
private string $imageSaveDir;
private string $imageUrlPrefix;
private array $rels = [];
private array $createdImages = [];
private array $numbering = [];

/**
     * @param string $imageSaveDir   图片保存的本地磁盘绝对路径
     * @param string $imageUrlPrefix 前端 Tiptap 引用图片的 URL 前缀
     */
public function __construct(string $imageSaveDir, string $imageUrlPrefix)
{
$this->imageSaveDir = rtrim($imageSaveDir, "\x2f\x5c");
$this->imageUrlPrefix = rtrim($imageUrlPrefix, "\x2f");

if (!is_dir($this->imageSaveDir)) {
mkdir($this->imageSaveDir, 0755, true);
}
}

public function convert(string $docxFilePath): string
{
if (!file_exists($docxFilePath)) {
throw new RuntimeException("文件不存在: {$docxFilePath}");
}

$zip = new ZipArchive();
if ($zip->open($docxFilePath) !== true) {
throw new RuntimeException("无法打开 docx 文件");
}

$this->parseRelationships($zip);
$this->parseNumbering($zip);

$documentXml = $zip->getFromName("\x77\x6f\x72\x64\x2f\x64\x6f\x63\x75\x6d\x65\x6e\x74\x2e\x78\x6d\x6c");
if ($documentXml === false) {
$zip->close();
throw new RuntimeException("docx 内部缺少 word/document.xml");
}

$dom = new DOMDocument();
if (!$dom->loadXML($documentXml, LIBXML_NONET)) {
$zip->close();
throw new RuntimeException("\x49\x6e\x76\x61\x6c\x69\x64\x20\x57\x6f\x72\x64\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x58\x4d\x4c");
}
$xpath = new DOMXPath($dom);

$body = $xpath->query("//*[local-name()='body']")->item(0);
if (!$body) {
$zip->close();
return "";
}

$htmlBlocks = [];
$listBuffer = [];
$currentListType = null;

foreach ($body->childNodes as $node) {
if ($node->localName === "\x70") {
$listInfo = $this->getListInfo($xpath, $node);

if ($listInfo !== null) {
$tag = $listInfo["\x6f\x72\x64\x65\x72\x65\x64"] ? "\x6f\x6c" : "\x75\x6c";
if ($currentListType !== null && $currentListType !== $tag) {
$htmlBlocks[] = "<{$currentListType}>" . implode("", $listBuffer) . "</{$currentListType}>";
$listBuffer = [];
}
$currentListType = $tag;
$innerHtml = $this->parseParagraphContent($xpath, $node, $zip);
$listBuffer[] = "<li><p>{$innerHtml}</p></li>";
continue;
}

if ($currentListType !== null) {
$htmlBlocks[] = "<{$currentListType}>" . implode("", $listBuffer) . "</{$currentListType}>";
$listBuffer = [];
$currentListType = null;
}

$htmlBlocks[] = $this->parseParagraph($xpath, $node, $zip);
} elseif ($node->localName === "\x74\x62\x6c") {
if ($currentListType !== null) {
$htmlBlocks[] = "<{$currentListType}>" . implode("", $listBuffer) . "</{$currentListType}>";
$listBuffer = [];
$currentListType = null;
}
$htmlBlocks[] = $this->parseTable($xpath, $node, $zip);
}
}

if ($currentListType !== null) {
$htmlBlocks[] = "<{$currentListType}>" . implode("", $listBuffer) . "</{$currentListType}>";
}

$zip->close();

return implode("\n", array_filter($htmlBlocks));
}

public function removeCreatedImages(): void
{
foreach ($this->createdImages as $path) @unlink($path);
$this->createdImages = [];
}

private function parseRelationships(ZipArchive $zip): void
{
$this->rels = [];
$relsXml = $zip->getFromName("\x77\x6f\x72\x64\x2f\x5f\x72\x65\x6c\x73\x2f\x64\x6f\x63\x75\x6d\x65\x6e\x74\x2e\x78\x6d\x6c\x2e\x72\x65\x6c\x73");
if ($relsXml === false) {
return;
}

$dom = new DOMDocument();
$dom->loadXML($relsXml, LIBXML_NONET);
foreach ($dom->getElementsByTagName("\x52\x65\x6c\x61\x74\x69\x6f\x6e\x73\x68\x69\x70") as $rel) {
$id = $rel->getAttribute("\x49\x64");
$this->rels[$id] = [
"\x74\x79\x70\x65" => $rel->getAttribute("\x54\x79\x70\x65"),
"\x74\x61\x72\x67\x65\x74" => $rel->getAttribute("\x54\x61\x72\x67\x65\x74"),
"\x74\x61\x72\x67\x65\x74\x4d\x6f\x64\x65" => $rel->getAttribute("\x54\x61\x72\x67\x65\x74\x4d\x6f\x64\x65"),
];
}
}

private function parseNumbering(ZipArchive $zip): void
{
$this->numbering = [];
$numXml = $zip->getFromName("\x77\x6f\x72\x64\x2f\x6e\x75\x6d\x62\x65\x72\x69\x6e\x67\x2e\x78\x6d\x6c");
if ($numXml === false) {
return;
}

$dom = new DOMDocument();
$dom->loadXML($numXml, LIBXML_NONET);
$xpath = new DOMXPath($dom);

$abstractMap = [];
foreach ($xpath->query("//*[local-name()='abstractNum']") as $abs) {
$absId = $this->getAttr($abs, "\x61\x62\x73\x74\x72\x61\x63\x74\x4e\x75\x6d\x49\x64");
$fmtNode = $xpath->query(".//*[local-name()='lvl' and @*[local-name()='ilvl']='0']/*[local-name()='numFmt']", $abs)->item(0);
$fmt = $fmtNode ? $this->getAttr($fmtNode, "\x76\x61\x6c") : "\x62\x75\x6c\x6c\x65\x74";
$abstractMap[$absId] = ($fmt !== "\x62\x75\x6c\x6c\x65\x74");
}

foreach ($xpath->query("//*[local-name()='num']") as $num) {
$numId = $this->getAttr($num, "\x6e\x75\x6d\x49\x64");
$absIdNode = $xpath->query("./*[local-name()='abstractNumId']", $num)->item(0);
if ($absIdNode) {
$absId = $this->getAttr($absIdNode, "\x76\x61\x6c");
$this->numbering[$numId] = $abstractMap[$absId] ?? false;
}
}
}

private function getListInfo(DOMXPath $xpath, DOMNode $pNode): ?array
{
$numPr = $xpath->query("./*[local-name()='pPr']/*[local-name()='numPr']", $pNode)->item(0);
if (!$numPr) {
return null;
}
$numIdNode = $xpath->query("./*[local-name()='numId']", $numPr)->item(0);
$numId = $numIdNode ? $this->getAttr($numIdNode, "\x76\x61\x6c") : "\x30";
if ($numId === "\x30" || $numId === "") {
return null;
}

return [
"\x6f\x72\x64\x65\x72\x65\x64" => $this->numbering[$numId] ?? false,
];
}

private function parseParagraph(DOMXPath $xpath, DOMNode $pNode, ZipArchive $zip): string
{
$styleNode = $xpath->query("./*[local-name()='pPr']/*[local-name()='pStyle']", $pNode)->item(0);
$styleVal = $styleNode ? $this->getAttr($styleNode, "\x76\x61\x6c") : "";

$content = $this->parseParagraphContent($xpath, $pNode, $zip);

if (preg_match("\x2f\x5e\x28\x3f\x3a\x48\x65\x61\x64\x69\x6e\x67\x7c\xe6\xa0\x87\xe9\xa2\x98\x5c\x73\x2a\x29\x3f\x28\x5b\x31\x2d\x36\x5d\x29\x24\x2f\x69", $styleVal, $matches)) {
$level = $matches[1];
return "<h{$level}>{$content}</h{$level}>";
}

if (preg_match("\x2f\x5e\x3c\x69\x6d\x67\x5c\x62\x5b\x5e\x3e\x5d\x2a\x3e\x24\x2f", trim($content))) {
return trim($content);
}

return $content === "" ? "\x3c\x70\x3e\x3c\x2f\x70\x3e" : "<p>{$content}</p>";
}

private function parseParagraphContent(DOMXPath $xpath, DOMNode $pNode, ZipArchive $zip): string
{
$result = "";

foreach ($pNode->childNodes as $child) {
if ($child->localName === "\x72") {
$result .= $this->parseRun($xpath, $child, $zip);
} elseif ($child->localName === "\x68\x79\x70\x65\x72\x6c\x69\x6e\x6b") {
$rId = $this->getAttr($child, "\x69\x64");
$href = $this->rels[$rId]["\x74\x61\x72\x67\x65\x74"] ?? "\x23";
$linkText = "";
foreach ($xpath->query("./*[local-name()='r']", $child) as $runNode) {
$linkText .= $this->parseRun($xpath, $runNode, $zip);
}
if (!preg_match("\x23\x5e\x28\x68\x74\x74\x70\x73\x3f\x3a\x2f\x2f\x7c\x6d\x61\x69\x6c\x74\x6f\x3a\x7c\x74\x65\x6c\x3a\x7c\x5c\x23\x29\x23\x69", $href)) {
$result .= $linkText;
continue;
}
$safeHref = htmlspecialchars($href, ENT_QUOTES, "\x55\x54\x46\x2d\x38");
$result .= "<a href=\"{$safeHref}\">{$linkText}</a>";
}
}

return $result;
}

private function parseRun(DOMXPath $xpath, DOMNode $rNode, ZipArchive $zip): string
{
$html = "";

 
$blips = $xpath->query(".//*[local-name()='blip']", $rNode);
if ($blips->length > 0) {
foreach ($blips as $blip) {
$embedId = $this->getAttr($blip, "\x65\x6d\x62\x65\x64") ?: $this->getAttr($blip, "\x6c\x69\x6e\x6b");
if ($embedId !== "") {
$html .= $this->extractAndRenderImage($embedId, $zip);
}
}
return $html;
}

 
$vmlImages = $xpath->query(".//*[local-name()='imagedata']", $rNode);
if ($vmlImages->length > 0) {
foreach ($vmlImages as $vImg) {
$embedId = $this->getAttr($vImg, "\x69\x64");
if ($embedId !== "") {
$html .= $this->extractAndRenderImage($embedId, $zip);
}
}
return $html;
}

 
$text = "";
foreach ($rNode->childNodes as $child) {
if ($child->localName === "\x74") {
$text .= htmlspecialchars($child->textContent, ENT_QUOTES, "\x55\x54\x46\x2d\x38");
} elseif ($child->localName === "\x62\x72") {
$text .= "\x3c\x62\x72\x3e";
} elseif ($child->localName === "\x74\x61\x62") {
$text .= "\x26\x65\x6d\x73\x70\x3b";
}
}

if ($text === "") {
return "";
}

$rPr = $xpath->query("./*[local-name()='rPr']", $rNode)->item(0);
if ($rPr) {
if ($xpath->query("./*[local-name()='b']", $rPr)->length > 0) {
$text = "<strong>{$text}</strong>";
}
if ($xpath->query("./*[local-name()='i']", $rPr)->length > 0) {
$text = "<em>{$text}</em>";
}
if ($xpath->query("./*[local-name()='u']", $rPr)->length > 0) {
$text = "<u>{$text}</u>";
}
if ($xpath->query("./*[local-name()='strike']", $rPr)->length > 0) {
$text = "<s>{$text}</s>";
}
}

return $text;
}

private function extractAndRenderImage(string $embedId, ZipArchive $zip): string
{
if (!isset($this->rels[$embedId])) {
return "";
}

$target = ltrim($this->rels[$embedId]["\x74\x61\x72\x67\x65\x74"], "\x2f");
 
$target = preg_replace("\x23\x5e\x5c\x2e\x5c\x2e\x2f\x23", "", $target);
$zipPath = str_starts_with($target, "\x77\x6f\x72\x64\x2f") ? $target : "\x77\x6f\x72\x64\x2f" . $target;

$imageData = $zip->getFromName($zipPath);
if ($imageData === false) {
return "";
}

$info = @getimagesizefromstring($imageData);
$extensions = [IMAGETYPE_PNG => "\x70\x6e\x67", IMAGETYPE_JPEG => "\x6a\x70\x65\x67", IMAGETYPE_GIF => "\x67\x69\x66", IMAGETYPE_BMP => "\x62\x6d\x70", IMAGETYPE_WEBP => "\x77\x65\x62\x70"];
$ext = $extensions[$info[2] ?? 0] ?? null;
if (!$ext) return "";
$fileName = md5(base64_encode($imageData)) . "\x2e" . $ext;
$fullSavePath = $this->imageSaveDir . DIRECTORY_SEPARATOR . $fileName;

if (!is_file($fullSavePath)) {
$this->createdImages[] = $fullSavePath;
if (file_put_contents($fullSavePath, $imageData) === false) {
throw new RuntimeException("\x55\x6e\x61\x62\x6c\x65\x20\x74\x6f\x20\x73\x61\x76\x65\x20\x57\x6f\x72\x64\x20\x69\x6d\x61\x67\x65");
}
}

$publicUrl = htmlspecialchars($this->imageUrlPrefix . "\x2f" . $fileName, ENT_QUOTES, "\x55\x54\x46\x2d\x38");
return "<img src=\"{$publicUrl}\" alt=\"\" />";
}

private function parseTable(DOMXPath $xpath, DOMNode $tblNode, ZipArchive $zip): string
{
$rowsHtml = [];
$rows = $xpath->query("./*[local-name()='tr']", $tblNode);

foreach ($rows as $rowIndex => $trNode) {
$cellsHtml = [];
$cellTag = ($rowIndex === 0) ? "\x74\x68" : "\x74\x64";

foreach ($xpath->query("./*[local-name()='tc']", $trNode) as $tcNode) {
$cellContent = [];
foreach ($xpath->query("./*[local-name()='p']", $tcNode) as $pNode) {
$cellContent[] = $this->parseParagraph($xpath, $pNode, $zip);
}
$inner = implode("", $cellContent) ?: "\x3c\x70\x3e\x3c\x2f\x70\x3e";
$cellsHtml[] = "<{$cellTag}>{$inner}</{$cellTag}>";
}

$rowsHtml[] = "\x3c\x74\x72\x3e" . implode("", $cellsHtml) . "\x3c\x2f\x74\x72\x3e";
}

return "\x3c\x74\x61\x62\x6c\x65\x3e\x3c\x74\x62\x6f\x64\x79\x3e" . implode("", $rowsHtml) . "\x3c\x2f\x74\x62\x6f\x64\x79\x3e\x3c\x2f\x74\x61\x62\x6c\x65\x3e";
}

/**
     * 忽略前缀获取节点属性值（兼容 r:embed、w:val、Id 等各种写法）
     */
private function getAttr(DOMNode $node, string $localName): string
{
if (!$node->hasAttributes()) {
return "";
}
foreach ($node->attributes as $attr) {
if ($attr->localName === $localName) {
return $attr->nodeValue;
}
}
return "";
}
}

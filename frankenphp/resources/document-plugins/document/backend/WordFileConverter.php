<?php

namespace DocumentPlugins\document\backend;

use App\DocumentPlugins\FileConverter;
use App\Module\Base;

class WordFileConverter implements FileConverter
{
private $converter;

public function convert(string $path, string $extension, string $title, int $sid): array
{
$relative = "\x75\x70\x6c\x6f\x61\x64\x73\x2f\x64\x6f\x63\x73\x2f\x64\x6f\x63\x75\x6d\x65\x6e\x74\x2f" . $sid . "\x2f";
$this->converter = new DocxToTiptapHtml(Base::uploadPath($relative), Base::fillUrl($relative));
$html = $this->converter->convert($path) ?: "\x3c\x70\x3e\x3c\x2f\x70\x3e";
return [
"\x63\x6f\x6e\x74\x65\x6e\x74" => ["\x74\x79\x70\x65" => "\x74\x65\x78\x74", "\x63\x6f\x6e\x74\x65\x6e\x74" => $html],
"\x74\x65\x78\x74" => strip_tags($html),
];
}

public function rollback(): void
{
if ($this->converter) {
$this->converter->removeCreatedImages();
}
}
}

<?php

namespace DocumentPlugins\sheet\backend;

use App\DocumentPlugins\FileConverter;

class SpreadsheetFileConverter implements FileConverter
{
public function convert(string $path, string $extension, string $title, int $sid): array
{
return [
"\x63\x6f\x6e\x74\x65\x6e\x74" => ["\x74\x79\x70\x65" => "\x73\x68\x65\x65\x74", "\x63\x6f\x6e\x74\x65\x6e\x74" => (new SpreadsheetConverter())->import($path, $extension, $title)],
"\x74\x65\x78\x74" => "",
];
}

public function rollback(): void
{
 
}
}

<?php

namespace DocumentPlugins\sheet\backend;

use App\DocumentPlugins\ContentHandler;

class SheetContent extends ContentHandler
{
public function matchesLegacy(array $content): bool
{
return ($content["\x74\x79\x70\x65"] ?? "") === "\x73\x68\x65\x65\x74"
|| ($content["\x63\x6f\x6e\x74\x65\x6e\x74"]["\x76\x65\x72\x73\x69\x6f\x6e"] ?? "") === SpreadsheetConverter::VERSION
|| isset($content["\x63\x6f\x6e\x74\x65\x6e\x74"]["\x73\x68\x65\x65\x74\x73"]);
}
}

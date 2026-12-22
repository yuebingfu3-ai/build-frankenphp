<?php

namespace DocumentPlugins\timeline\backend;

use App\DocumentPlugins\ContentHandler;
use App\Module\Base;

class TimelineContent extends ContentHandler
{
public function emptyContent(): string
{
return Base::array2json(["\x65\x76\x65\x6e\x74\x73" => []]);
}
}

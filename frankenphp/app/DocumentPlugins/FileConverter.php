<?php

namespace App\DocumentPlugins;

interface FileConverter
{
public function convert(string $path, string $extension, string $title, int $sid): array;

public function rollback(): void;
}

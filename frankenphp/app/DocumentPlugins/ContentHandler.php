<?php

namespace App\DocumentPlugins;

class ContentHandler
{
public function initial(string $type, string $title): ?array
{
return null;
}

public function emptyContent(): string
{
return "";
}

public function prepare(string $content, int $sid): array
{
return ["\x63\x6f\x6e\x74\x65\x6e\x74" => $content, "\x74\x65\x78\x74" => ""];
}

public function searchText(array $content): string
{
return "";
}

/**
     * Upgrade an older payload in memory. Plugins with a new schema implement
     * their own migration, keeping the persisted historical revision intact.
     */
public function migrate(string $content, int $fromVersion, int $toVersion): string
{
if ($fromVersion !== $toVersion) {
throw new \RuntimeException("\x55\x6e\x73\x75\x70\x70\x6f\x72\x74\x65\x64\x20\x64\x6f\x63\x75\x6d\x65\x6e\x74\x20\x73\x63\x68\x65\x6d\x61\x20\x76\x65\x72\x73\x69\x6f\x6e");
}
return $content;
}

public function matchesLegacy(array $content): bool
{
return false;
}

public function displayType(string $type, array $content): string
{
return $type;
}
}

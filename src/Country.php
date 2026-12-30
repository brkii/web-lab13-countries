<?php
declare(strict_types=1);
namespace App;

final class Country
{
    public static function validateQuery(mixed $query): string
    {
        if (!is_string($query) || !preg_match('/^[A-Za-z]{2}$/', trim($query))) {
            throw new \InvalidArgumentException('Choose a country using its two-letter code.');
        }
        return strtoupper(trim($query));
    }

    public static function summarize(array $raw): array
    {
        if (!is_string($raw['commonName'] ?? null)) {
            return [];
        }
        $borders = [];
        foreach ($raw['borders'] ?? [] as $border) {
            if (is_string($border['commonName'] ?? null)) {
                $borders[] = $border['commonName'];
            }
        }
        sort($borders);
        return [[
            'name' => $raw['commonName'],
            'code' => $raw['countryCode'] ?? '',
            'officialName' => $raw['officialName'] ?? $raw['commonName'],
            'nativeName' => $raw['nativeName'] ?? 'Not available',
            'region' => $raw['region'] ?? 'Not available',
            'borders' => $borders,
        ]];
    }
}

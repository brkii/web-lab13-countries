<?php
declare(strict_types=1);

namespace App;

final class NagerDateClient
{
    public function search(string $name): array
    {
        $url = 'https://date.nager.at/api/v3/CountryInfo/' . rawurlencode($name);
        $context = stream_context_create(['http' => [
            'timeout' => 10,
            'ignore_errors' => true,
            'follow_location' => 0,
            'header' => "Accept: application/json\r\nUser-Agent: Lab13-CountryExplorer/1.0\r\n",
        ]]);
        $body = @file_get_contents($url, false, $context);
        $status = 0;
        foreach ($http_response_header ?? [] as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $matches)) {
                $status = (int) $matches[1];
            }
        }
        if ($status === 404 || $status === 204) {
            return [];
        }
        if ($body === false || $status !== 200) {
            throw new \RuntimeException('The country service is unavailable. Please try again later.');
        }
        try {
            $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new \RuntimeException('The country service returned an invalid response.', 0, $exception);
        }
        if (!is_array($data) || !isset($data['commonName'])) {
            throw new \RuntimeException('The country service returned an invalid response.');
        }
        return $data;
    }
}

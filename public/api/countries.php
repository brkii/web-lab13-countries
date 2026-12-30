<?php
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use App\Country;
use App\NagerDateClient;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['error' => 'Only GET requests are supported.']);
    exit;
}

try {
    $query = Country::validateQuery($_GET['name'] ?? '');
    $countries = Country::summarize((new NagerDateClient())->search($query));
    echo json_encode(['query' => $query, 'countries' => $countries], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    echo json_encode(['error' => $exception->getMessage()]);
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(502);
    echo json_encode(['error' => 'The country service is unavailable. Please try again later.']);
}

# Country Info - Lab 13

[![CI](https://github.com/brkii/web-lab13-countries/actions/workflows/ci.yml/badge.svg)](https://github.com/brkii/web-lab13-countries/actions/workflows/ci.yml)

Live app: https://web-lab13-countries-s9gq.onrender.com/

A PHP app based on the Lab 13 starter. Select a country to see its name, region and neighbouring countries. The page calls our PHP endpoint, which gets data from the Nager.Date API. No API key is needed.

## Run locally

Requires PHP 8.2+ and Composer.

```sh
composer install
php -S localhost:8000 -t public
```

Open http://localhost:8000.

## Tests

```sh
composer test
```

The tests check country data processing and input validation using sample data, without calling the API. GitHub Actions runs the tests on pushes to main and pull requests.

## Deployment

Hosted on Render using the starter Dockerfile (PHP 8.3 and Apache). Auto-Deploy should be set to **After CI Checks Pass**.

`/api/health.php` shows the deployed commit.

## Red run (not deployed)

Pending: add the failed GitHub Actions run link after checking that Render keeps the previous commit live.

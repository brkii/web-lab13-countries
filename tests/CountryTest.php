<?php
declare(strict_types=1);
namespace Tests;
use App\Country;
use PHPUnit\Framework\TestCase;

final class CountryTest extends TestCase
{
    public function test_summarize_keeps_the_fields_needed_by_the_page(): void
    {
        $raw = ['commonName' => 'Bosnia and Herzegovina', 'countryCode' => 'BA',
            'officialName' => 'Bosnia and Herzegovina', 'nativeName' => 'Bosna i Hercegovina',
            'region' => 'Europe', 'borders' => [['commonName' => 'Serbia'], ['commonName' => 'Croatia']],
            'unneeded' => 'discard me'];
        self::assertSame([['name' => 'Bosnia and Herzegovina', 'code' => 'BA',
            'officialName' => 'Bosnia and Herzegovina', 'nativeName' => 'Bosna i Hercegovina',
            'region' => 'Europe', 'borders' => ['Croatia', 'Serbia']]], Country::summarize($raw));
    }
    public function test_empty_result_is_supported(): void
    {
        self::assertSame([], Country::summarize([]));
    }
    public function test_missing_optional_fields_have_defaults(): void
    {
        self::assertSame([['name' => 'Example', 'code' => '', 'officialName' => 'Example',
            'nativeName' => 'Not available', 'region' => 'Not available', 'borders' => []]],
            Country::summarize(['commonName' => 'Example']));
    }
    public function test_island_country_has_no_borders(): void
    {
        self::assertSame([], Country::summarize(['commonName' => 'Japan', 'borders' => []])[0]['borders']);
    }
    public function test_invalid_border_records_are_skipped(): void
    {
        self::assertSame(['Croatia'], Country::summarize(['commonName' => 'Example',
            'borders' => [[], ['commonName' => 'Croatia']]])[0]['borders']);
    }
    public function test_query_is_trimmed_and_uppercased(): void
    {
        self::assertSame('BA', Country::validateQuery(' ba '));
    }
    public function test_array_query_is_rejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Country::validateQuery(['BA']);
    }
    public function test_empty_query_is_rejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Country::validateQuery('  ');
    }
    public function test_url_input_is_rejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Country::validateQuery('https://example.com');
    }
}

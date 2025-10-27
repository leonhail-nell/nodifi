<?php

namespace Tests\Unit;

use Illuminate\Support\Str;
use League\ISO3166\ISO3166;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StringableTest extends TestCase
{
    public static function phoneNumberProvider(): array
    {
        return [
            'ACT number' => ['02 9876 5432', '0298765432'],
            'ACT number - hyphens' => ['02-9876-5432', '0298765432'],
            'Mobile number' => ['0498 765 432', '0498765432'],
            'Mobile number - hyphens' => ['0498-765-432', '0498765432'],
            'NSW number' => ['02 9876 5432', '0298765432'],
            'NSW number - hyphens' => ['02-9876-5432', '0298765432'],
            'NT number' => ['08 9876 5432', '0898765432'],
            'NT number - hyphens' => ['08-9876-5432', '0898765432'],
            'QLD number' => ['07 9876 5432', '0798765432'],
            'QLD number - hyphens' => ['07-9876-5432', '0798765432'],
            'SA number' => ['08 9876 5432', '0898765432'],
            'SA number - hyphens' => ['08-9876-5432', '0898765432'],
            'TAS number' => ['03 9876 5432', '0398765432'],
            'TAS number - hyphens' => ['03-9876-5432', '0398765432'],
            'VIC number' => ['03 9876 5432', '0398765432'],
            'VIC number - hyphens' => ['03-9876-5432', '0398765432'],
            'WA number' => ['08 9876 5432', '0898765432'],
            'WA number - hyphens' => ['08-9876-5432', '0898765432'],
            '13 number' => ['13 22 33', '132233'],
            '13 number - hyphens' => ['13-22-33', '132233'],
            '1300 number' => ['1300 123 456', '1300123456'],
            '1300 number - hyphens' => ['1300-123-456', '1300123456'],
            '1800 number' => ['1800 123 456', '1800123456'],
            '1800 number - hyphens' => ['1800-123-456', '1800123456'],
        ];
    }

    #[DataProvider('phoneNumberProvider')]
    #[Test]
    public function it_handles_phone_numbers(?string $number, string $expected): void
    {
        $this->assertSame($expected, Str::of($number)->toPhoneNumber()->__toString());
    }

    #[Test]
    public function it_optionally_handles_australian_mobile_numbers(): void
    {
        $this->assertSame('', Str::of('0498 765 432')->toAustralianPhoneNumber()->__toString());
        $this->assertSame('0498765432', Str::of('0498 765 432')->toAustralianPhoneNumber(disallowMobile: false)->__toString());
    }

    #[Test]
    public function it_truncates_australian_phone_numbers(): void
    {
        $this->assertSame('132233', Str::of('1322332223333')->toAustralianPhoneNumber()->__toString());
        $this->assertSame('1300123456', Str::of('1300123456777777')->toAustralianPhoneNumber()->__toString());
        $this->assertSame('1800123456', Str::of('1800123456777777')->toAustralianPhoneNumber()->__toString());

        $this->assertSame('0298765432', Str::of('0298765432222222')->toAustralianPhoneNumber()->__toString());
        $this->assertSame('0398765432', Str::of('0398765432222222')->toAustralianPhoneNumber()->__toString());
        $this->assertSame('0798765432', Str::of('0798765432222222')->toAustralianPhoneNumber()->__toString());
        $this->assertSame('0898765432', Str::of('0898765432222222')->toAustralianPhoneNumber()->__toString());

        // We disallow mobile numbers by default, looking instead for 'landline' numbers
        $this->assertSame('', Str::of('0498765432222222')->toAustralianPhoneNumber()->__toString());
        $this->assertSame('0498765432', Str::of('0498765432222222')->toAustralianPhoneNumber(disallowMobile: false)->__toString());

        // Mobile numbers must be 10 digits, so anything shorter is invalid
        $this->assertSame('', Str::of('0498 765 43')->toAustralianPhoneNumber()->__toString());
    }

    #[Test]
    public function it_handles_mobile_numbers(): void
    {
        $this->assertSame('0498765432', Str::of('0498 765 432')->toMobileNumber()->__toString());
        $this->assertSame('0498765432', Str::of('61498 765 432')->toMobileNumber(replaceCountryPrefix: true)->__toString());
        $this->assertSame('', Str::of('61498 765 432')->toMobileNumber()->__toString());
        $this->assertSame('', Str::of('0498 765 43')->toMobileNumber()->toString());

        $this->assertSame('', Str::of('13 22 33')->toMobileNumber()->__toString());
        $this->assertSame('', Str::of('1800 123 456')->toMobileNumber()->__toString());
        $this->assertSame('', Str::of('02 9876 5432')->toMobileNumber()->__toString());
        $this->assertSame('', Str::of('03 9876 5432')->toMobileNumber()->__toString());
        $this->assertSame('', Str::of('07 9876 5432')->toMobileNumber()->__toString());
        $this->assertSame('', Str::of('08 9876 5432')->toMobileNumber()->__toString());
    }

    #[Test]
    public function it_converts_country_name_to_iso_alpha3(): void
    {
        $this->assertSame('AUS', Str::of('Australia')->toISO3166()->__toString());
        $this->assertSame('AUS', Str::of('Australia')->toCountryCode()->__toString());

        $this->assertSame('NZL', Str::of('New Zealand')->toISO3166()->__toString());
        $this->assertSame('NZL', Str::of('New Zealand')->toCountryCode()->__toString());

        // Handle empty
        $this->assertSame('', Str::of('')->toISO3166()->__toString());
        $this->assertSame('', Str::of('')->toCountryCode()->__toString());

        $this->assertSame('', Str::of(null)->toISO3166()->__toString());
        $this->assertSame('', Str::of(null)->toCountryCode()->__toString());
    }

    #[Test]
    public function it_supports_different_key_names(): void
    {
        $string = Str::of('Australia');

        $this->assertSame('Australia', $string->toISO3166(key: ISO3166::KEY_NAME)->__toString());
        $this->assertSame('Australia', $string->toCountryCode(key: ISO3166::KEY_NAME)->__toString());

        $this->assertSame('AU', $string->toISO3166(key: ISO3166::KEY_ALPHA2)->__toString());
        $this->assertSame('AU', $string->toCountryCode(key: ISO3166::KEY_ALPHA2)->__toString());

        $this->assertSame('AUS', $string->toISO3166(key: ISO3166::KEY_ALPHA3)->__toString());
        $this->assertSame('AUS', $string->toCountryCode(key: ISO3166::KEY_ALPHA3)->__toString());

        $this->assertSame('036', $string->toISO3166(key: ISO3166::KEY_NUMERIC)->__toString());
        $this->assertSame('036', $string->toCountryCode(key: ISO3166::KEY_NUMERIC)->__toString());

        // Default is Alpha-3
        $this->assertSame('AUS', $string->toISO3166()->__toString());
        $this->assertSame('AUS', $string->toCountryCode()->__toString());
    }

    #[Test]
    public function it_handles_abn_conversion(): void
    {
        $this->assertSame('89105230019', Str::of('89 105 230 019')->toAbn()->toString());
        $this->assertSame('89105230019', Str::of('89105230019')->toAbn()->toString());
        $this->assertSame('89105230019', Str::of(' 89 105 230 019 ')->toAbn()->toString());
        $this->assertSame('89105230019', Str::of('89 105 230 019 ')->toAbn()->toString());
        $this->assertSame('89105230019', Str::of('abc89 105 230 019 xyz')->toAbn()->toString());
        $this->assertSame('89105230019', Str::of('89 abc 105 230  xyz 019')->toAbn()->toString());

        $this->assertSame('', Str::of('abc123')->toAbn()->toString());
        $this->assertSame('', Str::of('105 230 019')->toAbn()->toString());
        $this->assertSame('', Str::of(' 90 105 230 19 ')->toAbn()->toString());
        $this->assertSame('', Str::of('ab 90 cd105 ef 230 19g hi')->toAbn()->toString());
    }

    #[Test]
    public function it_handles_acn_conversion(): void
    {
        $this->assertSame('105230019', Str::of('105 230 019')->toAcn()->toString());
        $this->assertSame('105230019', Str::of('105230019')->toAcn()->toString());
        $this->assertSame('105230019', Str::of(' 105 230 019 ')->toAcn()->toString());
        $this->assertSame('105230019', Str::of('105 230 019 ')->toAcn()->toString());
        $this->assertSame('105230019', Str::of('abc105 230 019 xyz')->toAcn()->toString());
        $this->assertSame('105230019', Str::of('105 230  xyz 019')->toAcn()->toString());

        $this->assertSame('', Str::of('abc123')->toAcn()->toString());
        $this->assertSame('', Str::of('105 230 00')->toAcn()->toString());
        $this->assertSame('', Str::of(' 105 230 00 ')->toAcn()->toString());
        $this->assertSame('', Str::of('cd105 ef 20 020g hi')->toAcn()->toString());
    }

    #[Test]
    public function it_strips_html_tags(): void
    {
        $this->assertSame("Test\nTest", Str::of('<p>Test</p><p>Test</p>')->stripHtml()->toString());
        $this->assertSame("Test\nTest", Str::of('<h1>Test</h1><p>Test</p>')->stripHtml()->toString());
        $this->assertSame("Test\nTest", Str::of('<h2>Test</h2><p>Test</p>')->stripHtml()->toString());
        $this->assertSame("Test\nTest", Str::of('<h3>Test</h3><p>Test</p>')->stripHtml()->toString());
        $this->assertSame("Test\nTest", Str::of('<h4>Test</h4><p>Test</p>')->stripHtml()->toString());
        $this->assertSame("Test\nTest", Str::of('<h5>Test</h5><p>Test</p>')->stripHtml()->toString());
        $this->assertSame("Test\nTest", Str::of('<h6>Test</h6><p>Test</p>')->stripHtml()->toString());
        $this->assertSame("Test\n\n\nTest", Str::of('<h6>Test</h6><br/><br><p>Test</p>')->stripHtml()->toString());
        $this->assertSame('TestTest', Str::of('<span>Test</span><script>Test</script><img src="https://test.test.com" />')->stripHtml()->toString());
        $this->assertSame("Test\nTest", Str::of("Test\nTest")->stripHtml()->toString());
        $this->assertSame("😎Test\n😎😎\n😎😎Test😎", Str::of("😎<p>Test\n😎😎</p><span>😎😎Test</span>😎")->stripHtml()->toString());
    }

    #[Test]
    public function it_strips_unicode(): void
    {
        $this->assertSame("Test\nTest", Str::of("😎Test\n😎😎😎😎Test😎")->stripUnicode()->toString());
        $this->assertSame("Test\nTest", Str::of("Test\nTest")->stripUnicode()->toString());
    }
}

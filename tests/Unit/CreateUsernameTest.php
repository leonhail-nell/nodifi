<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Helpers\TenantUserHelpers;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

class CreateUsernameTest extends TenantedTestCase
{
    use MocksSnowflakes;

    protected function setUp(): void
    {
        $this->travelTo('2023-11-22 13:52:00.000');

        parent::setUp();
    }

    /**
     * @test
     *
     * @dataProvider usernameProvider
     */
    public function it_generates_usernames_as_expected(string $firstName, string $lastName, string $expected): void
    {
        $this->assertMatchesRegularExpression(
            "/{$expected}.\d+/",
            TenantUserHelpers::createUsername($firstName, $lastName)
        );
    }

    /** @test */
    public function it_uses_a_random_string_if_first_name_is_missing(): void
    {
        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('', 'Last'));
    }

    /** @test */
    public function it_uses_a_random_string_if_first_name_is_null(): void
    {
        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername(null, 'Last'));
    }

    /** @test */
    public function it_uses_a_random_string_if_last_name_is_missing(): void
    {
        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('First', ''));
    }

    /** @test */
    public function it_uses_a_random_string_if_last_name_is_null(): void
    {
        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('First', null));
    }

    /** @test */
    public function it_uses_a_random_string_if_both_names_missing(): void
    {
        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('', ''));
    }

    /** @test */
    public function it_uses_a_random_string_if_both_names_null(): void
    {
        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername(null, null));
    }

    /** @test */
    public function it_uses_a_random_string_if_names_omitted(): void
    {
        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername());
    }

    public function usernameProvider(): array
    {
        return [
            'simple' => ['Michael', 'Dyrynda', 'michael.dyrynda'],
            'apostrophe' => ['John Wayne', "O'Sullivan", 'johnwayne.osullivan'],
            'symbols' => ['D@dgy', 'McDodgef4c3', 'ddgy.mcdodgef4c3'],
            'period' => ['Period.Is', 'Allowed', 'period.is.allowed'],
        ];
    }
}

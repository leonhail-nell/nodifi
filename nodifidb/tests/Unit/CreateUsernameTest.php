<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use Tests\TenantedTestCase;

class CreateUsernameTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider usernameProvider
     */
    public function it_generates_usernames_as_expected(string $firstName, string $lastName, string $expected)
    {
        $next = Resources::getModel('users')->nextId();

        $this->assertSame(
            "{$expected}.{$next}",
            TenantUserHelpers::createUsername($firstName, $lastName)
        );
    }

    /** @test */
    public function it_uses_a_random_string_if_first_name_is_missing()
    {
        $next = Resources::getModel('users')->nextId();

        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('', 'Last'));
        $this->assertStringEndsWith(".{$next}", $username);
    }

    /** @test */
    public function it_uses_a_random_string_if_first_name_is_null()
    {
        $next = Resources::getModel('users')->nextId();

        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername(null, 'Last'));
        $this->assertStringEndsWith(".{$next}", $username);
    }

    /** @test */
    public function it_uses_a_random_string_if_last_name_is_missing()
    {
        $next = Resources::getModel('users')->nextId();

        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('First', ''));
        $this->assertStringEndsWith(".{$next}", $username);
    }

    /** @test */
    public function it_uses_a_random_string_if_last_name_is_null()
    {
        $next = Resources::getModel('users')->nextId();

        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('First', null));
        $this->assertStringEndsWith(".{$next}", $username);
    }

    /** @test */
    public function it_uses_a_random_string_if_both_names_missing()
    {
        $next = Resources::getModel('users')->nextId();

        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername('', ''));
        $this->assertStringEndsWith(".{$next}", $username);
    }

    /** @test */
    public function it_uses_a_random_string_if_both_names_null()
    {
        $next = Resources::getModel('users')->nextId();

        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername(null, null));
        $this->assertStringEndsWith(".{$next}", $username);
    }

    /** @test */
    public function it_uses_a_random_string_if_names_omitted()
    {
        $next = Resources::getModel('users')->nextId();

        $this->assertMatchesRegularExpression('/^[a-z0-9]{6}\.\d+$/i', $username = TenantUserHelpers::createUsername());
        $this->assertStringEndsWith(".{$next}", $username);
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

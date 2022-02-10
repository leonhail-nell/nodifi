<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use Tests\TenantedTestCase;

class CreateUsernameTest extends TenantedTestCase
{
    /**
     * @test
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

    public function usernameProvider(): array
    {
        return [
            ['Michael', 'Dyrynda', 'michael.dyrynda'],
            ['John Wayne', "O'Sullivan", 'johnwayne.osullivan'],
            ['D@dgy', 'McDodgef4c3', 'ddgy.mcdodgef4c3'],
            ['Period.Is', 'Allowed', 'period.is.allowed'],
        ];
    }
}

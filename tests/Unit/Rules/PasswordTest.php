<?php

namespace Tests\Unit\Rules;

use App\Rules\Password;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase as TestsTestCase;

class PasswordTest extends TestsTestCase
{
    /**
     * @test
     *
     * @dataProvider passwordProvider
     */
    public function it_ensures_password_validity(?string $password, bool $passes)
    {
        $this->assertSame(
            $passes,
            Validator::make(['password' => $password], ['password' => new Password])->passes()
        );
    }

    public function passwordProvider(): iterable
    {
        yield 'Too short' => ['abcdefg', false];
        yield 'All lowercase' => ['abcdefgh', false];
        yield 'No numbers' => ['Abcdefgh', false];
        yield 'No symbols' => ['Abcd3fgh', false];
        yield 'Not a string' => [null, false];
        yield 'Valid' => ['Abcd3fgh!', true];
    }
}

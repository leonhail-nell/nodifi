<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

use PHPUnit\Framework\Assert;

expect()->extend('toBeOne', function () {
    $this->toBe(1);

    return $this;
});

expect()->extend('toHaveDataStructure', function (string $dataClass) {
    $this->value->assertJsonStructure($dataClass::structure());

    return $this;
});

expect()->extend('toHaveDataStructureInCollection', function (string $dataClass) {
    $this->value->assertJsonStructure([$dataClass::structure()]);

    return $this;
});

expect()->extend('toHavePaginatedDataCollection', function (string $dataClass) {
    $this->assertJsonStructure([$dataClass::structure()], $this->value->json('data'));

    return $this;
});

expect()->extend('toOnlyHaveKeys', function (array|string $keys) {
    if (is_string($keys)) {
        $keys = [$keys];
    }

    Assert::assertEmpty(
        $diff = array_diff_key($this->value, array_flip($keys)),
        vsprintf('Failed asserting array only contains keys: %s. Found additional %s: %s', [
            implode(', ', $keys),
            count($diff) === 1 ? 'key' : 'keys',
            implode(', ', array_keys($diff)),
        ])
    );

    Assert::assertEmpty(
        $diff = array_diff_key(array_flip($keys), $this->value),
        vsprintf('Failed asserting array only contains keys: %s. The following %s are missing: %s', [
            implode(', ', $keys),
            count($diff) === 1 ? 'key' : 'keys',
            implode(', ', array_keys($diff)),
        ])
    );

    return $this;
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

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

use Illuminate\Foundation\Http\FormRequest;
use PHPUnit\Framework\Assert;
use Saloon\Http\Request;
use Saloon\Laravel\Facades\Saloon;

use function Illuminate\Support\enum_value;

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

expect()->extend('toHaveHeader', function (\BackedEnum|string $name, mixed $expected) {
    $name = enum_value($name);
    $class = is_object($this->value) ? $this->value::class : null;

    Assert::assertNotNull($class, 'Expected class, got '.gettype($this->value));

    Assert::assertInstanceOf(Request::class, $this->value, "Expected `{$class}` to be instanceof \Saloon\Http\Request.");

    $headers = Saloon::mockClient()->findResponseByRequest($class)->getPendingRequest()->headers()->all();

    Assert::assertArrayHasKey($name, $headers, "Expected header `{$name}` was not sent.");

    Assert::assertEquals(
        $actual = $headers[$name],
        $expected,
        "Expected header `{$name}` to equal `{$expected}`. Got `{$actual}`",
    );
});

/**
 * @link https://github.com/jasonmccreary/laravel-test-assertions/blob/master/src/Traits/AdditionalAssertions.php#L14-L32
 */
expect()->extend('toUseFormRequest', function (string $method, string $formRequest) {
    expect(is_subclass_of($formRequest, FormRequest::class))->toBeTrue();

    try {
        $reflector = new ReflectionClass($this->value);
        $action = $reflector->getMethod($method);
    } catch (ReflectionException $e) {
        Assert::fail(sprintf('Controller action `%s@%s` could not be found', $this->value, $method));
    }

    expect($action->isPublic())->toBeTrue("Method `{$method}` is not public. Controller methods must be public.");

    expect(collect($action->getParameters()))->contains(function ($parameter) use ($formRequest) {
        return $parameter->getType() instanceof ReflectionNamedType
            && (($name = $parameter->getType()->getName()) === $formRequest || is_subclass_of($name, $formRequest));
    })->toBeTrue("Method `{$method}` does not use the `{$formRequest}` form request.");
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

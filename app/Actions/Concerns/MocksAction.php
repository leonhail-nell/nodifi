<?php

declare(strict_types=1);

namespace App\Actions\Concerns;

use Mockery;
use Mockery\Expectation;
use Mockery\ExpectationInterface;
use Mockery\HigherOrderMessage;
use Mockery\MockInterface;

trait MocksAction
{
    public static function mock(): MockInterface
    {
        $instance = app(self::class);

        if ($instance instanceof MockInterface) {
            return $instance;
        }

        return tap(Mockery::getContainer()->mock(self::class), function ($instance) {
            app()->instance(self::class, $instance);
        });
    }

    public static function shouldBeInvoked(): Expectation|ExpectationInterface|HigherOrderMessage
    {
        return self::mock()->shouldReceive('__invoke');
    }
}

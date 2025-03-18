<?php

declare(strict_types=1);

use App\MyCRM\Subscription\Data\Subscription;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(
    TestCase::class,
    HasPayloads::class
)->group('MyCRM');

describe(Subscription::class, function () {
    it('can deserialize subscription payload', function (string $fixture) {
        $fixture = test()->fixture("mycrm/subscription/{$fixture}");
        expect(Subscription::fromArray($fixture['data']['attributes']['input']))->toBeInstanceOf(Subscription::class);
    })->with([
        'package',
        'ultimo',
    ]);
});

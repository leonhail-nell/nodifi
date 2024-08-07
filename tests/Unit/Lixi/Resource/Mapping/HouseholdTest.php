<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps a household', function () {
    $household = new Household($this->fixture('household'));

    expect($household->toNodifi())->toBe([
        'number_of_dependants' => 2,
        'age_of_dependants' => '7,6',
    ]);
});

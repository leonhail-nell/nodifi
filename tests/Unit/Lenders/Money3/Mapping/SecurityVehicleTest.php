<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\SecurityVehicle;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps security vehicle', function () {
    expect(
        SecurityVehicle::fromModel($this->application->purchases->first())->toArray()
    )->toMatchSnapshot();
});

it('correctly sets the color to unknown if not provided', function () {
    $this->application->purchases->first()->update([
        'colour' => null,
    ]);
    $security = SecurityVehicle::fromModel($this->application->purchases->first())->toArray();
    expect($security['color'])->toBe('Unknown');
});

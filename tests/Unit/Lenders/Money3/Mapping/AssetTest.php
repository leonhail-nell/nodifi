<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Asset;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps asset', function () {
    expect(
        Arr::except(
            Asset::fromModel($this->application->primaryApplicant()->assets->first())->toArray(),
            ['owners']
        )

    )->toMatchSnapshot();
});

it('links to owners', function () {
    $asset = Asset::fromModel($this->application->primaryApplicant()->assets->first())->toArray();

    expect(count($asset['owners']))->toEqual(1);
});

<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\ResidentialAsset;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps residential asset', function () {
    expect(
        Arr::except(
            ResidentialAsset::fromModel($this->application->primaryApplicant()->assets->first->isOwnerOccupied())->toArray(),
            ['owners']
        )

    )->toMatchSnapshot();
});

it('links to owners', function () {
    $residentialAsset = ResidentialAsset::fromModel($this->application->primaryApplicant()->assets->first->isOwnerOccupied())->toArray();

    expect(count($residentialAsset['owners']))->toEqual(2);
});

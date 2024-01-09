<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails\AssetDetails\Property;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('handles property details', function () {
    expect(
        Property::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->assets->first->isProperty()
        )->toArray()
    )->toMatchSnapshot();
});

it('handles mortgage details correctly', function () {
    $asset = $this->traveler->getApplication()->getPrimaryPerson()->assets->first->isProperty();
    $asset->liabilities->first()->update([
        'amount_owing' => 1000,
        'financial_institution' => 'Wisr Auto',
    ]);
    $property = Property::fromModel($asset)->toArray();

    expect($property['mortgageDetails']['financialInstitution'])->toBe('Wisr Auto');
    expect($property['mortgageDetails']['balance'])->toBe(1000.00);
    expect($property['mortgageDetails']['isInvestmentProperty'])->toBeTrue();
});

it('handles a property without liability', function () {
    $asset = $this->traveler->getApplication()->getPrimaryPerson()->assets->first->isProperty();
    $asset->liabilities->each->delete();

    expect(Property::fromModel($asset->refresh())->toArray()['mortgageDetails'])->toBeNull();
});

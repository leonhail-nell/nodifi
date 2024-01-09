<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialAsset;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps asset', function () {
    $asset = $this->application->getPrimaryPerson()->assets->first();
    $financialAsset = FinancialAsset::fromAsset($asset)->withSequence(1)->toArray();

    expect($financialAsset['sequence'])->toBe(1);
    expect($financialAsset)->toMatchSnapshot();
});

it('identifies if liability is linked to asset', function () {
    $asset = $this->application->getPrimaryPerson()->assets->first();
    $financialAsset = FinancialAsset::fromAsset($asset)->withSequence(1)->toArray();

    expect($asset->liabilities->first())->not->toBeEmpty();
    expect($financialAsset['owned_outright_flag'])->toBeFalse();
});

it('sets owned outright flag to true if asset not linked to liabilities', function () {
    $asset = $this->application->getPrimaryPerson()->assets->first();
    $asset->liabilities()->delete();
    $financialAsset = FinancialAsset::fromAsset($asset)->withSequence(1)->toArray();

    expect($asset->liabilities->first())->toBeEmpty();
    expect($financialAsset['owned_outright_flag'])->toBeTrue();
});

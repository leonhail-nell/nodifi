<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialAsset;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialLiability;
use App\Models\Application\Liability;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps liability', function () {
    $liability = $this->application->getPrimaryPerson()->liabilities->first();
    $financialLiability = FinancialLiability::fromLiability($liability)
        ->withSequence(1)
        ->withAssetSequenceLink(1)
        ->toArray();

    expect($financialLiability)->toMatchSnapshot();
});

it('correctly links sequence for assets and liabilities', function () {
    $liability1 = $this->application->getPrimaryPerson()->liabilities->first();
    $financialAsset1 = FinancialAsset::fromAsset($liability1->assets->first())->withSequence(1)->toArray();
    $financialLiability = FinancialLiability::fromLiability($liability1)
        ->withSequence(1)
        ->withAssetSequenceLink($financialAsset1['sequence'])
        ->toArray();

    expect($financialAsset1['sequence'])->toBe($financialLiability['asset_sequence_link']);

    $liability2 = $this->application->getPrimaryPerson()->liabilities()->save(
        Liability::factory()->mortgageInvestment()->create([
            'interest_rate' => 3.75,
            'to_be_paid_out' => 'Yes',
            'financial_institution' => 'AMP',
            'end_date' => '2001-12-01',
        ])
    );
    $financialLiability2 = FinancialLiability::fromLiability($liability2)
        ->withSequence(1)
        ->toArray();

    expect($liability2->assets()->count())->toBe(0);
    expect($financialLiability2['asset_sequence_link'])->toBeNull();

    $liability3 = $this->application->getPrimaryPerson()->liabilities->last();
    $financialAsset3 = FinancialAsset::fromAsset($liability3->assets->first())->withSequence(1)->toArray();
    $financialLiability3 = FinancialLiability::fromLiability($liability3)
        ->withSequence(1)
        ->withAssetSequenceLink($financialAsset3['sequence'])
        ->toArray();

    expect($financialAsset3['sequence'])->toBe($financialLiability3['asset_sequence_link']);
});

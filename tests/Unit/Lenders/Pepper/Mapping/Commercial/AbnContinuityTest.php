<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\PrimaryApplicant\AbnContinuity;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;
use App\Models\Application\Income;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('maps abn continuity from business', function () {
    $continuity = AbnContinuity::fromBusiness(
        Business::factory()->lmgaf()->make()
    );

    expect($continuity->abn)->toBe('89105230019');
    expect($continuity->acn)->toBe('105230019');
    expect($continuity->mainBusinessActivity)->toBe('Financial aggregation services');

    EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $continuity->industry);

    expect($continuity->toArray())->toMatchSnapshot();
});

it('maps abn continuity from income', function () {
    $continuity = AbnContinuity::fromIncome(
        Income::factory()->make([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
            'lender' => [
                'pepper' => [
                    'industry' => (string) IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ])
    );

    expect($continuity->abn)->toBe('89105230019');
    expect($continuity->acn)->toBeNull();
    expect($continuity->mainBusinessActivity)->toBe('Financial aggregation services');

    EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $continuity->industry);

    expect($continuity->toArray())->toMatchSnapshot();
});

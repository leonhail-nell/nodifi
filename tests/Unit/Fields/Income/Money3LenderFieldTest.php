<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Income as LenderIncome;
use App\Lenders\Integrations\Money3\Enum\IndustryType;
use App\Lenders\Integrations\Money3\Enum\Occupation;
use App\Models\Application\Income;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $income = Income::factory()->create([
        'lender' => null,
    ]);

    $this->assertNull($income->lender->money3->industry);
    $this->assertNull($income->lender->money3->occupation);
});

it('can access lender field data', function () {
    $income = Income::factory()->make([
        'lender' => [
            'money3' => [
                'industry' => IndustryType::accounting(),
                'occupation' => Occupation::accountant(),
            ],
        ],
    ]);

    EnumAssertions::assertSameEnum(IndustryType::accounting(), $income->lender->money3->industry);
    EnumAssertions::assertSameEnum(Occupation::accountant(), $income->lender->money3->occupation);

    expect($income->lender->money3->toArray())->toMatchSnapshot();
});

it('can update lender field data', function () {

    $income = Income::factory()->create([
        'lender' => [
            'money3' => [
                'industry' => IndustryType::accounting(),
                'occupation' => Occupation::accountant(),
            ],
        ],
    ]);

    $income->lender->money3->industry = IndustryType::broadcastingPrintingAndPublishing();
    $income->lender->money3->occupation = Occupation::managingDirector();

    EnumAssertions::assertSameEnum(IndustryType::broadcastingPrintingAndPublishing(), $income->lender->money3->industry);
    EnumAssertions::assertSameEnum(Occupation::managingDirector(), $income->lender->money3->occupation);

    $income->save();

    tap($income->fresh(), function (Income $income) {
        EnumAssertions::assertSameEnum(IndustryType::broadcastingPrintingAndPublishing(), $income->lender->money3->industry);
        EnumAssertions::assertSameEnum(Occupation::managingDirector(), $income->lender->money3->occupation);
    });
});

it('can set a lender field null', function () {
    $income = Income::factory()->create([
        'lender' => [
            'money3' => [
                'industry' => IndustryType::accounting(),
                'occupation' => Occupation::accountant(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderIncome::class, $income->lender);

    EnumAssertions::assertSameEnum(IndustryType::accounting(), $income->lender->money3->industry);

    $income->lender->money3->industry = null;

    $this->assertNull($income->lender->money3->industry);

    $income->save();

    $this->assertNull($income->lender->money3->industry);
});

it('can persist a lender field as null', function () {
    $income = Income::factory()->create([
        'lender' => [
            'money3' => [
                'industry' => IndustryType::accounting(),
                'occupation' => Occupation::accountant(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderIncome::class, $income->lender);

    $income->update([
        'lender' => null,
    ]);

    $this->assertInstanceOf(Lenderincome::class, $income->lender);
    $this->assertNull($income->lender->money3->industry);
    $this->assertNull($income->lender->money3->occupation);
});

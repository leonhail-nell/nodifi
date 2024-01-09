<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Application as LenderApplication;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $application = Application::factory()->create([
        'lender' => null,
    ]);

    $this->assertNull($application->lender->moneyPlace->bankStatementsDocId);
    $this->assertNull($application->lender->moneyPlace->estimateId);
});

it('can access lender field data', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->make([
        'lender' => [
            'moneyPlace' => [
                'bankStatementsDocId' => '1111111',
                'estimateId' => 'money-place-estimate-id',
            ],
        ],
    ]);

    $this->assertSame('1111111', $application->lender->moneyPlace->bankStatementsDocId);
    $this->assertSame('money-place-estimate-id', $application->lender->moneyPlace->estimateId);

    expect($application->lender->moneyPlace->toArray())->toMatchSnapshot();
});

it('can update lender field data', function () {

    $application = Application::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'bankStatementsDocId' => '1111111',
                'estimateId' => 'money-place-estimate-id',
            ],
        ],
    ]);

    $application->lender->moneyPlace->bankStatementsDocId = '22222222';
    $application->lender->moneyPlace->estimateId = 'update-money-place-estimate-id';

    $this->assertSame('22222222', $application->lender->moneyPlace->bankStatementsDocId);
    $this->assertSame('update-money-place-estimate-id', $application->lender->moneyPlace->estimateId);

    $application->save();

    $this->assertSame('22222222', $application->fresh()->lender->moneyPlace->bankStatementsDocId);
    $this->assertSame('update-money-place-estimate-id', $application->lender->moneyPlace->estimateId);
});

it('can set a lender field null', function () {
    $application = Application::factory()->make([
        'lender' => [
            'moneyPlace' => [
                'bankStatementsDocId' => '1111111',
                'estimateId' => 'money-place-estimate-id',
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderApplication::class, $application->lender);

    $application->lender->moneyPlace->bankStatementsDocId = null;
    $application->lender->moneyPlace->estimateId = null;

    $this->assertNull($application->lender->moneyPlace->bankStatementsDocId);
    $this->assertNull($application->lender->moneyPlace->estimateId);

    $application->save();

    $this->assertNull($application->lender->moneyPlace->bankStatementsDocId);
    $this->assertNull($application->lender->moneyPlace->estimateId);
});

it('can persist a lender field as null', function () {
    $application = Application::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'bankStatementsDocId' => '1111111',
                'estimateId' => 'money-place-estimate-id',
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderApplication::class, $application->lender);

    $application->update([
        'lender' => null,
    ]);

    $this->assertInstanceOf(LenderApplication::class, $application->lender);
    $this->assertNull($application->lender->moneyPlace->bankStatementsDocId);
    $this->assertNull($application->lender->moneyPlace->estimateId);
});

<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\CompanyTrustee;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps the company trustee', function () {
    $companyTrustee = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect(
        Arr::except(
            $companyTrustee,
            ['residential.postal.address']
        )
    )->toMatchSnapshot();
});

it('correctly maps the company credit history', function () {
    $companyTrustee = CompanyTrustee::fromBusiness($this->application->primaryBusiness());

    expect($companyTrustee->creditHistory->details)->not->toBeNull();
    expect($companyTrustee->creditHistory->details)->toBe('A brief history');
});

it('set the address to object', function () {
    $companyTrustee = CompanyTrustee::fromBusiness($this->application->primaryBusiness());

    expect($companyTrustee->entity->address)->not->toBeNull();
    expect($companyTrustee->entity->address)->toBeObject();
});

it('set the reference to object', function () {
    $companyTrustee = CompanyTrustee::fromBusiness($this->application->primaryBusiness());

    expect($companyTrustee->entity->accountant)->not->toBeNull();
    expect($companyTrustee->entity->accountant)->toBeObject();
});

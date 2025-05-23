<?php

declare(strict_types=1);

use App\Equifax\BeneficialOwner\Data\BeneficialOwnerData;
use App\Equifax\BeneficialOwner\SaloonRequests\BeneficialOwnerRequest;
use App\Models\Application\EquifaxReport;
use App\User;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-BeneficialOwner-SaloonRequests');

it('can request for beneficial owner data', function () {
    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()
        ->for(User::factory()->create())
        ->create([
            'form_request' => [
                'acn' => '000425865',
            ],
        ]);

    $response = BeneficialOwnerRequest::make(BeneficialOwnerData::fromEquifaxReport($equifaxReport), $equifaxReport->user)->send();

    $this->assertTrue($response->ok());
});

it('fails the status if acn is invalid', function () {
    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-invalid-acn-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()
        ->for(User::factory()->create())
        ->create([
            'form_request' => [
                'acn' => '123456',
            ],
        ]);

    BeneficialOwnerRequest::make(BeneficialOwnerData::fromEquifaxReport($equifaxReport), $equifaxReport->user)->send();
})->throws(RequestException::class);

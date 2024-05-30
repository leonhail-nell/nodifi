<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\IdentityData;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Equifax\SaloonRequests\PpsrSerialNumberRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Responses');

it('can fetch the transaction reference id from ppsr response', function () {
    Saloon::fake([
        PpsrSerialNumberRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response'),
    ]);

    $request = new PpsrSerialNumberRequest(
        SerialNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest([
            'searchTerm' => 'test-serial-number',
        ])),
        IdentityData::from(new FakePpsrRequest([
            'clientReference' => '123',
            'clientCode' => 'test-client-code',
            'businessUnitCode' => 'test-business-unit',
            'securityCode' => 'test-security-code',
        ]))
    );
    expect($request->send()->transactionReferenceId())->tobe('240521-239D0-0DC4A');
});

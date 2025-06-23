<?php

declare(strict_types=1);

use App\Equifax\Data\PreviousEnquiry\PreviousEnquiryData;
use App\Equifax\SaloonRequests\PreviousEnquiryRequest;
use App\Models\Application\EquifaxReport;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-SaloonRequest');

it('returns the previous enquiry response correctly', function () {
    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/previous-enquiry-successful-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'equifax_id' => '240327-1B486-92284',
    ]);

    $request = PreviousEnquiryRequest::make(
        PreviousEnquiryData::fromEquifaxReport($equifaxReport),
    );

    $response = $request->send();

    $this->assertTrue($response->ok());
});

it('throws an error if invalid enquiry id', function () {
    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/previous-enquiry-not-found'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'equifax_id' => '240327-1B486-22222',
    ]);

    PreviousEnquiryRequest::make(
        PreviousEnquiryData::fromEquifaxReport($equifaxReport),
    )->send();
})->throws(RequestException::class);

it('ensures it uses the correct credentials', function (
    bool $isInteralUser,
    array $expected,
) {
    $request = PreviousEnquiryRequest::make(
        PreviousEnquiryData::fromEquifaxReport(EquifaxReport::factory()->create([
            'equifax_id' => '240327-1B486-22222',
        ])),
        $isInteralUser
    );

    expect($request->soapHeaders()['wsse:Security']['wsse:UsernameToken'])
        ->toMatchArray($expected);
})->with([
    'Internal User' => [
        true,
        [
            'wsse:Username' => 'equifaxInternalUsername',
            'wsse:Password' => 'equifaxInternalPassword',
        ],
    ],
    'External User' => [
        false,
        [
            'wsse:Username' => 'equifaxUsername',
            'wsse:Password' => 'equifaxPassword',
        ],
    ],
]);

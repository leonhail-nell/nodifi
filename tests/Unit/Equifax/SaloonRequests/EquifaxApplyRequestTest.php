<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\EquifaxApplyData;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use App\Equifax\SaloonRequests\EquifaxApplyRequest;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-SaloonRequest');

it('returns the equifax apply response correctly', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
    ]);

    $request = new EquifaxApplyRequest(
        EquifaxApplyData::from(new FakeEquifaxApplyRequest([
            'operatorId' => '1',
            'operatorName' => 'testing.admin',
            'clientReference' => '123',
        ])),
    );
    $response = $request->send();

    $this->assertTrue($response->ok());
});

it('ensures matches the equifax apply xml request', function (
    /** @var \App\Equifax\Enums\ConsentAndReport $consentAndReport */
    string $consentAndReport,
    InterfaceScoreCard $scorecardId,
) {
    $consent = match ($consentAndReport) {
        ConsentAndReport::Consumer->name => ConsentAndReport::Consumer->value,
        ConsentAndReport::ConsumerCommercial->name => ConsentAndReport::ConsumerCommercial->value,
    };

    $request = new FakeEquifaxApplyRequest([
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
        'clientReference' => '123',
        'consentAndReport' => [$consent],
        'scorecardId' => [
            $scorecardId->value,
        ],
    ]);

    expect(
        new EquifaxApplyRequest(EquifaxApplyData::from($request)),
    )->body()->toMatchSnapshot();
})->with([
    'Consumer' => [
        ConsentAndReport::Consumer->name,
        InterfaceScoreCard::Comprehensive,
    ],
    'Consumer Commercial' => [
        ConsentAndReport::ConsumerCommercial->name,
        InterfaceScoreCard::Comprehensive,
    ],
]);

it('throws an error if score card id is not supported', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-not-supported'),
    ]);

    $request = new FakeEquifaxApplyRequest([
        'familyName' => 'Orlando',
        'firstGivenName' => 'Ruth',
        'otherGivenName' => 'Grace',
        'consentAndReport' => [ConsentAndReport::ConsumerCommercial->value],
        'scorecardId' => [
            InterfaceScoreCard::OneScore->value,
            InterfaceScoreCard::Negative->value,
            InterfaceScoreCard::Veda->value,
        ],
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
        'clientReference' => '123',
        'driversLicenceNumber' => 'DL8518',
        'dateOfBirth' => '1987-05-04',
        'gender' => Gender::Female->value,
        'previousAddress' => null,
    ]);

    (new EquifaxApplyRequest(
        EquifaxApplyData::from($request),
    ))->send()->dto();
})->throws(RequestException::class);

it('can submit to equifax apply with file number', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response-with-file'),
    ]);

    $request = new EquifaxApplyRequest(
        EquifaxApplyData::from(new EquifaxApplyFormRequest([
            'familyName' => 'Orlando',
            'firstGivenName' => 'Ruth',
            'otherGivenName' => null,
            'operatorId' => '1',
            'operatorName' => 'testing.admin',
            'clientReference' => '123',
            'fileNumber' => '203220818',
            'scorecardId' => [
                InterfaceScoreCard::Comprehensive->value,
            ],
            'consentAndReport' => [
                ConsentAndReport::Consumer->value,
            ],
            'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
            'enquiryAmount' => 1500,
        ])),
    );

    $response = $request->send();
    expect($response->dto()->equifaxId)->toBe('240403-4C258-04D2C');
});

it('throws error if file is banned', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response-banned-file'),
    ]);

    $request = (new EquifaxApplyRequest(
        EquifaxApplyData::from(new FakeEquifaxApplyRequest([
            'operatorId' => '1',
            'operatorName' => 'testing.admin',
            'clientReference' => '123',
            'fileNumber' => '168893508',
        ])),
    ))->send()->dto();
})->throws(RequestException::class);

it('ensures it uses the correct credentials', function (
    bool $isInteralUser,
    array $expected,
) {
    $request = new EquifaxApplyRequest(
        EquifaxApplyData::from(new FakeEquifaxApplyRequest([
            'operatorId' => '1',
            'clientReference' => '123',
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

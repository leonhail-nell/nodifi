<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType as FormReportType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\SaloonRequests\ScoreSeekerRequest;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest as FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-SaloonRequest');

it('returns the score seeker response correctly', function () {
    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-response'),
    ]);

    $request = new ScoreSeekerRequest(
        ScoreSeekerData::fromRequest(new FakeScoreSeekerRequest([
            'clientReference' => '123',
        ])),
    );
    $response = $request->send();

    $this->assertTrue($response->ok());
});

it('ensures it matches the equifax xml request', function (FormReportType $reportType, InterfaceScoreCard $scorecardId) {
    $request = new FakeScoreSeekerRequest([
        'reportType' => $reportType->value,
        'scorecardId' => [
            $scorecardId->value,
        ],
        'clientReference' => '892612274473336832',
    ]);

    expect(
        new ScoreSeekerRequest(ScoreSeekerData::fromRequest($request)),
    )->body()->toMatchSnapshot();
})->with([
    'WhatIf' => [
        FormReportType::WhatIf,
        InterfaceScoreCard::Comprehensive,
    ],
    'Behavioural' => [
        FormReportType::Behavioural,
        InterfaceScoreCard::Comprehensive,
    ],
]);

it('throws an error if score card is not found', function () {
    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-not-found-response'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'familyName' => 'dummy',
        'firstGivenName' => 'dummy Given name',
        'otherGivenName' => 'dummy',
        'clientReference' => '123',
    ]);

    (new ScoreSeekerRequest(
        ScoreSeekerData::fromRequest($request),
    ))->send()->dto();
})->throws(RequestException::class);

it('throws an error if score card id is not supported', function () {
    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-not-supported'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'reportType' => FormReportType::WhatIf->value,
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
            InterfaceScoreCard::OneScore->value,
            InterfaceScoreCard::Negative->value,
        ],
        'clientReference' => '123',
    ]);

    (new ScoreSeekerRequest(
        ScoreSeekerData::fromRequest($request),
    ))->send()->dto();
})->throws(RequestException::class);

it('ensures it uses the correct credentials', function (
    bool $isInteralUser,
    array $expected,
) {
    $request = new ScoreSeekerRequest(
        ScoreSeekerData::fromRequest(new FakeScoreSeekerRequest([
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

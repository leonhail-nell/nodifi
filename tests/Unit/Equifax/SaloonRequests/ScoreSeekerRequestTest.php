<?php

declare(strict_types=1);

use App\Equifax\Enums\FormRequest\ScoreSeekerReportType as FormReportType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Exceptions\ScoreSeekerClientException;
use App\Equifax\SaloonRequests\ScoreSeekerRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest as FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-SaloonRequest');

it('returns the score seeker response correctly', function () {
    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/equifax-scoreseeker-response'),
    ]);

    $request = ScoreSeekerRequest::forSubmission(new FakeScoreSeekerRequest());
    $response = $request->send();

    $this->assertTrue($response->ok());
});

it('ensures it matches the equifax xml request', function (FormReportType $reportType, InterfaceScoreCard $scorecardId) {
    $request = new FakeScoreSeekerRequest([
        'reportType' => $reportType->value,
        'scorecardId' => [
            $scorecardId->value,
        ],
    ]);

    expect(ScoreSeekerRequest::forSubmission($request)->defineXmlBody())->toMatchSnapshot();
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
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/equifax-scoreseeker-not-foud-response'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'familyName' => 'dummy',
        'firstGivenName' => 'dummy Given name',
        'otherGivenName' => 'dummy',
    ]);

    ScoreSeekerRequest::forSubmission($request)->send()->dto();
})->throws(ScoreSeekerClientException::class);

it('throws an error if score card id is not supported', function () {
    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/equifax-scoreseeker-not-supported'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'reportType' => FormReportType::WhatIf->value,
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
            InterfaceScoreCard::OneScore->value,
            InterfaceScoreCard::Negative->value,
        ],
    ]);

    ScoreSeekerRequest::forSubmission($request)->send()->dto();
})->throws(ScoreSeekerClientException::class);

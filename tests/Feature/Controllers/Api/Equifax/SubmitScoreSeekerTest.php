<?php

declare(strict_types=1);

use App\Equifax\Data\Description;
use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\ScoreSeekerRequest;
use App\Jobs\SubmitScoreSeeker;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Score-Seeker');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);
});

it('authenticates the endpoint', function () {
    postJson(route('api.v2.equifax-reports.score-seeker'))->assertUnauthorized();
});

it('authorises the endpoint', function () {
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => false,
        ],
    ]);

    $request = new FakeScoreSeekerRequest([
        'user' => $this->user,
    ]);

    postJson(route('api.v2.equifax-reports.score-seeker'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertForbidden();
});

it('returns the score seeker correctly', function () {
    Date::setTestNow('2024-03-01 03:00:48');
    Bus::fake(SubmitScoreSeeker::class);

    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-response'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'user' => $this->user,
    ]);

    $response = postJson(route('api.v2.equifax-reports.score-seeker'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertCreated();

    expect(Arr::except(
        $body = $response->json(), ['id']
    ))
        ->toMatchSnapshot()
        ->and($body)
        ->id->toBe($body['id'])
        ->reportType->toBe(ReportType::ScoreSeeker->value)
        ->description->toBe('Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011')
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitScoreSeeker $job) use ($body) {
        return $job->report->id === $body['id']
            && $job->report->description === 'Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011'
            && $job->data->request->enquiryHeader->operatorId === '5'
            && $job->data->request->enquiryHeader->operatorName === 'testing.group_app_manager'
            && $job->data->request->enquiryHeader->clientReference === $body['id'];
    });
});

it('stores the returned score seeker response', function () {
    Date::setTestNow('2024-03-01 03:00:48');

    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-response'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'user' => $this->user,
    ]);

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::ScoreSeeker,
        'description' => (string) Description::from($request),
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
    ]);

    SubmitScoreSeeker::dispatch($report, ScoreSeekerData::fromRequest($request->merge([
        'clientReference' => $report->id,
    ])));

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'equifax_id' => '240221-46215-9E194',
        'report_type' => ReportType::ScoreSeeker,
        'description' => 'Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
        'status' => Status::Complete,
    ]))
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});

it('it handles score seeker not found', function () {
    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-not-found-response'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'user' => $this->user,
        'familyName' => 'dummy',
        'firstGivenName' => 'dummy',
        'otherGivenName' => 'dummy',
    ]);

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::ScoreSeeker,
        'description' => (string) Description::from($request),
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
    ]);

    SubmitScoreSeeker::dispatch($report, ScoreSeekerData::fromRequest($request->merge([
        'clientReference' => $report->id,
    ])));

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::ScoreSeeker,
        'description' => 'dummy dummy - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
        'status' => Status::Failed,
    ]))
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});

it('handles unsupported scorecard error', function () {
    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-not-supported'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'reportType' => ScoreSeekerReportType::WhatIf->value,
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
            InterfaceScoreCard::OneScore->value,
            InterfaceScoreCard::Negative->value,
        ],
    ]);

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::ScoreSeeker,
        'description' => (string) Description::from($request),
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
    ]);

    SubmitScoreSeeker::dispatch($report, ScoreSeekerData::fromRequest($request->merge([
        'clientReference' => $report->id,
    ])));

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::ScoreSeeker,
        'description' => 'Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
        'status' => Status::Failed,
    ]))
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});

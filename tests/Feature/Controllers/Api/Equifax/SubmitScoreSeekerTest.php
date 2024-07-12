<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\Product;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\ScoreSeekerRequest;
use App\Jobs\SubmitScoreSeeker;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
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
        'fileNumber' => null,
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
        ->description->toBe('Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011')
        ->reportType->toBe(ReportType::ScoreSeeker->value)
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitScoreSeeker $job) use ($body) {
        return $job->report->id === $body['id']
            && $job->data->request->enquiryHeader->operatorId === '5'
            && $job->data->request->enquiryHeader->clientReference === $body['id'];
    });

    expect(EquifaxReport::find($body['id']))
        ->price->toEqual(Product::ScoreSeeker->price());
});

it('stores the returned score seeker response', function () {
    Date::setTestNow('2024-03-01 03:00:48');

    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-response'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'user' => $this->user,
        'file_number' => null,
    ]);

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::ScoreSeeker,
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
        'current_address' => '12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
    ]);

    SubmitScoreSeeker::dispatch($report, ScoreSeekerData::fromRequest($request->merge([
        'clientReference' => $report->id,
    ])));

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'equifax_id' => '240221-46215-9E194',
        'report_type' => ReportType::ScoreSeeker,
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
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
        'current_address' => '12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
    ]);

    SubmitScoreSeeker::dispatch($report, ScoreSeekerData::fromRequest($request->merge([
        'clientReference' => $report->id,
    ])));

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::ScoreSeeker,
        'status' => Status::Failed,
        'equifax_id' => '240224-69E4F-C8248',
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
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
        'current_address' => '12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
    ]);

    SubmitScoreSeeker::dispatch($report, ScoreSeekerData::fromRequest($request->merge([
        'clientReference' => $report->id,
    ])));

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::ScoreSeeker,
        'status' => Status::Failed,
        'equifax_id' => '240226-B8E0E-462C8',
    ]))
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});

it('does not allows non-internal user', function () {
    Bus::fake(SubmitScoreSeeker::class);

    Passport::actingAs($actor = User::factory()->registered()->create([
        'email' => 'test@test.com',
    ]));

    tap(Group::factory()->canUseEquifax()->create(['crm' => Crm::NodifiCRM]), function ($group) use ($actor) {
        $actor->groups()->attach($group);
        $actor->defaultGroup()->associate($group)->save();
    });

    $this
        ->postJson(route('api.v2.equifax-reports.score-seeker'))
        ->assertForbidden();

    Bus::assertNotDispatched(SubmitScoreSeeker::class);
});

it('allows internal user', function () {
    Bus::fake(SubmitScoreSeeker::class);

    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-response'),
    ]);

    Passport::actingAs($actor = User::factory()->registered()->create([
        'email' => 'testing_admin@lmg.broker',
    ]));

    tap(Group::factory()->canUseEquifax()->create(['crm' => Crm::NodifiCRM]), function ($group) use ($actor) {
        $actor->groups()->attach($group);
        $actor->defaultGroup()->associate($group)->save();
    });

    $response = $this
        ->postJson(route('api.v2.equifax-reports.score-seeker'), (new FakeScoreSeekerRequest)->all())
        ->assertCreated();

    Bus::assertDispatched(function (SubmitScoreSeeker $job) use ($response) {
        return $job->report->id === $response->json()['id'];
    });
});

it('returns request fields correctly', function () {
    Date::setTestNow('2024-03-01 03:00:48');
    Bus::fake(SubmitScoreSeeker::class);

    Saloon::fake([
        ScoreSeekerRequest::class => MockResponse::fixture('equifax/scoreseeker-response'),
    ]);

    $request = new FakeScoreSeekerRequest([
        'user' => $this->user,
        'otherGivenName' => 'Doe',
        'dateOfBirth' => '1970-01-26',
        'employerName' => 'Company HR',
        'driversLicenceNumber' => '123ABC',
        'fileNumber' => null,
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
        ->formRequest->toBeArray()
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull()
        ->description->toBe('Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011');

    $equifaxRecord = EquifaxReport::find($body['id']);

    expect($equifaxRecord->form_request)
        ->otherGivenName->toBe('Doe')
        ->driversLicenceNumber->toBe('123ABC')
        ->dateOfBirth->toBe('1970-01-26')
        ->employerName->toBe('Company HR')
        ->scorecardId->toBeArray()
        ->currentAddress->toBeArray()
        ->previousAddress->toBeArray()
        ->previousAddress->unitNumber->toBe('1');

    Bus::assertDispatched(function (SubmitScoreSeeker $job) use ($body) {
        return $job->report->id === $body['id']
            && $job->data->request->enquiryHeader->operatorId === '5'
            && $job->data->request->enquiryHeader->clientReference === $body['id'];
    });
});

<?php

declare(strict_types=1);

use App\Equifax\Data\Description;
use App\Equifax\Data\EquifaxApply\EquifaxApplyData;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\EquifaxApplyRequest;
use App\Equifax\SaloonRequests\PreviousEnquiryRequest;
use App\Jobs\SubmitEquifaxApply;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Apply');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);
});

it('authenticates the endpoint', function () {
    postJson(route('api.v2.equifax-reports.apply'))->assertUnauthorized();
});

it('authorises the endpoint', function () {
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => false,
        ],
    ]);

    $request = new FakeEquifaxApplyRequest([
        'user' => $this->user,
    ]);

    postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertForbidden();
});

it('returns equifax apply record correctly', function () {
    Date::setTestNow('2024-03-27 03:00:48');
    Bus::fake(SubmitEquifaxApply::class);

    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
    ]);

    $request = new FakeEquifaxApplyRequest([
        'user' => $this->user,
    ]);

    $response = postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertCreated();

    expect(Arr::except(
        $body = $response->json(), ['id']
    ))
        ->toMatchSnapshot()
        ->and($body)
        ->id->toBe($body['id'])
        ->reportType->toBe(ReportType::Apply->value)
        ->description->toBe('Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011')
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitEquifaxApply $job) use ($body) {
        return $job->report->id === $body['id']
            && $job->report->description === 'Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011'
            && $job->data->request->enquiryHeader->operatorId === '5'
            && $job->data->request->enquiryHeader->operatorName === 'testing.group_app_manager'
            && $job->data->request->enquiryHeader->clientReference === $body['id'];
    });
});

it('stores the returned equifax apply response', function () {
    Date::setTestNow('2024-03-01 03:00:48');

    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-previous-enquiry-response'),
    ]);

    $request = new FakeEquifaxApplyRequest();

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::Apply,
        'description' => (string) Description::from($request),
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
    ]);

    SubmitEquifaxApply::dispatch($report, EquifaxApplyData::from($request->merge([
        'clientReference' => $report->id,
        'operatorId' => $this->user->id,
        'operatorName' => 'testing.admin',
    ])));

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::Apply,
        'description' => 'Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
        'status' => Status::Complete,
    ]))
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});

it('handles unsupported scorecard error', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-not-supported'),
    ]);

    $request = new FakeEquifaxApplyRequest([
        'familyName' => 'Orlando',
        'firstGivenName' => 'Ruth',
        'otherGivenName' => 'Grace',
        'consentAndReport' => [
            ConsentAndReport::ConsumerCommercial->value,
        ],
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

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::Apply,
        'description' => (string) Description::from($request),
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
    ]);

    SubmitEquifaxApply::dispatch($report, EquifaxApplyData::fromRequest($request->merge([
        'clientReference' => $report->id,
    ])));

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::Apply,
        'description' => 'Ruth Orlando - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
        'status' => Status::Failed,
    ]))
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});

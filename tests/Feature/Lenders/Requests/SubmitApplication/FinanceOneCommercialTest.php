<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\Requests\Commercial\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\ApplicationType;
use Database\Seeders\Tests\FinanceOneCommercialApplicationTestSeeder;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksSnowflakes::class,
)->group('Lenders', 'SubmitApplication', 'SubmitApplicationRequests');

beforeEach(function () {
    $this->travelTo('2023-05-20');

    $this->seed(FinanceOneCommercialApplicationTestSeeder::class);

    Storage::fake();
});

afterEach(fn () => $this->travelBack());

it('builds request from company application secured', function () {
    $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fdbe8593-959d-45a8-b686-7578a53ee966');
});

it('builds request from individual trust application secured', function () {
    $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->loan->kind_id = LoanKind::trust();
    $application->loan->save();

    $business = $application->businesses->first();
    $business->kind_id = BusinessKind::trust();
    $application->loan->save();

    $part = $application->people->first()->parentParts->first();
    $part->kind_id = PartKind::trustee();
    $part->save();

    $application->calculation->application_type = ApplicationType::commercialTrustIndividualTrustee()->value;
    $application->calculation->save();

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fdbe8593-959d-45a8-b686-7578a53ee966');
});

it('builds request from company trust application secured', function () {
    $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->loan->kind_id = LoanKind::trust();
    $application->loan->save();

    $businessTrust = $application->businesses->first->isTrust();
    $part = $application->parts()->save(
        Part::factory()->trustee()->make()
    );
    $part->parent()->associate($application->businesses->first());
    $part->child()->associate($businessTrust);
    $part->save();

    $application->calculation->application_type = ApplicationType::commercialTrustCompanyTrustee()->value;
    $application->calculation->save();

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fdbe8593-959d-45a8-b686-7578a53ee966');
});

it('builds request from partnership application secured', function () {
    $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);
    $application->loan->kind_id = LoanKind::partnership();
    $application->loan->save();

    $part = $application->parts()->save(
        Part::factory()->partner()->make()
    );

    $part->parent()->associate($application->businesses->first());
    $part->child()->associate(($application->people->last()));
    $part->save();

    $application->calculation->application_type = ApplicationType::commercialPartnership()->value;
    $application->calculation->save();

    financeOneApplicationRequestFromApplication(SubmitApplicationRequest::class, $application, 'fdbe8593-959d-45a8-b686-7578a53ee966');
});

it('set the broker id correctly', function () {
    $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

    $request = new SubmitApplicationRequest(
        $application->lenderSubmission,
        'fdbe8593-959d-45a8-b686-7578a53ee966',
    );
    $this->assertNotEmpty($request->defaultQuery());

    $this->assertSame('BE-SJOHN', $request->defaultQuery()['brokerId']);
});

it('correctly gets x api key from default headers', function () {
    $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

    $request = new SubmitApplicationRequest(
        $application->lenderSubmission,
        'fdbe8593-959d-45a8-b686-7578a53ee966',
    );

    $this->assertSame($request->defaultHeaders()['x-api-key'], config('services.finance-one.nodifi.x-api-key'));
});

it('does not set applicant mapping in commercial application', function () {
    $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

    /** @var \App\Models\Application\Person */
    $person = $application->getPrimaryPerson();

    $this->assertNull($person->lender->financeOne->driversLicenceHasSpecialRestriction);
    $this->assertNull($person->lender->financeOne->driversLicenceSpecialRestrictionDetails);
    $this->assertNull($person->lender->financeOne->driversLicenceClass);
    $this->assertNull($person->lender->financeOne->driversLicenceType);
});

it('does not send applicant mapping in commercial application', function () {
    $application = Application::firstWhere('guid', FinanceOneCommercialApplicationTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

    $request = new SubmitApplicationRequest(
        $application->lenderSubmission,
        'fdbe8593-959d-45a8-b686-7578a53ee966',
    );

    expect($request->body()->all()['directors'])->not->toContain('licence');
});

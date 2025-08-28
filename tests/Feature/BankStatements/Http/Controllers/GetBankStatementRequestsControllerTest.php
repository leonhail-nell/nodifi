<?php

declare(strict_types=1);

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\BankStatements\Http\Controllers\GetBankStatementRequestsController;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('BankStatements');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->business = Business::factory()
        ->for($this->application)
        ->create([
            'business_legal_name' => 'Business One',
        ]);

    $this->director = Person::factory()
        ->director()
        ->create([
            'first_name' => 'Director',
            'middle_name' => null,
            'last_name' => 'One',
            'mobile_phone' => '0400000001',
            'email' => 'director.one@business.dev',
        ]);

    AddApplicationPart::make($this->application)
        ->add($this->business)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($this->application)
        ->add($this->director)
        ->as(Kinds\Part::director())
        ->to($this->business)
        ->save();
});

describe(GetBankStatementRequestsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.enablement.bank-statements.index', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        Passport::actingAs($this->actor);

        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(route('api.v2.applications.enablement.bank-statements.index', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('returns a list of bank statement requests', function () {
        Passport::actingAs($this->actor);

        $anotherDirector = Person::factory()
            ->director()
            ->create([
                'first_name' => 'Director',
                'middle_name' => null,
                'last_name' => 'Two',
                'mobile_phone' => '0400000002',
                'email' => 'director.two@business.dev',
            ]);

        $thirdDirector = Person::factory()
            ->director()
            ->create([
                'first_name' => 'Director',
                'middle_name' => null,
                'last_name' => 'Three',
                'mobile_phone' => '0400000003',
                'email' => 'director.three@business.dev',
            ]);

        $thirdDirector->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->signed()->create()
        );

        AddApplicationPart::make($this->application)
            ->add($anotherDirector)
            ->as(Kinds\Part::director())
            ->to($this->business)
            ->save();

        AddApplicationPart::make($this->application)
            ->add($thirdDirector)
            ->as(Kinds\Part::director())
            ->to($this->business)
            ->save();

        BankStatementRequest::sendToIndividualOnApplication($this->director, $this->application)
            ->withBusinessSubject($this->business);

        BankStatementRequest::sendToIndividualOnApplication($this->director, $this->application)
            ->forPeriod(StatementPeriod::OneHundredAndEightyDays)
            ->withIndividualSubjects(collect([$this->director, $anotherDirector]));

        BankStatementRequest::sendToIndividualOnApplication($anotherDirector, $this->application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$anotherDirector, $thirdDirector]));

        getJson(route('api.v2.applications.enablement.bank-statements.index', [
            'application' => $this->application->guid,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('name', 'Director One')
                    ->where('phone', '0400000001')
                    ->where('email', 'director.one@business.dev')
                    ->where('hasValidPrivacyStatement', false)
                    ->has('existingRequests.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->has('link')
                        ->has('createdAt')
                        ->where('statementPeriod', StatementPeriod::NinetyDays->value)
                        ->where('requestType', RequestType::BusinessEntity->value)
                        ->where('isRevoked', false)
                        ->where('isExpired', false)
                        ->where('isCompleted', false)
                        ->where('sentViaSms', false)
                        ->has('subjects', fn (AssertableJson $json) => $json
                            ->has('0', fn (AssertableJson $json) => $json
                                ->has('id')
                                ->where('name', 'Business One')
                                ->where('type', RequestType::BusinessEntity->value)
                            ))
                    )->has('existingRequests.1', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->has('link')
                    ->has('createdAt')
                    ->where('statementPeriod', StatementPeriod::OneHundredAndEightyDays->value)
                    ->where('requestType', RequestType::Individual->value)
                    ->where('isRevoked', false)
                    ->where('isExpired', false)
                    ->where('isCompleted', false)
                    ->where('sentViaSms', false)
                    ->has('subjects', fn (AssertableJson $json) => $json
                        ->has('0', fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('name', 'Director One')
                            ->where('type', RequestType::Individual->value)
                        )
                        ->has('1', fn (AssertableJson $json) => $json
                            ->has('id')
                            ->where('name', 'Director Two')
                            ->where('type', RequestType::Individual->value)
                        ))
                    )
                )
                ->has('1', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('name', 'Director Three')
                    ->where('phone', '0400000003')
                    ->where('email', 'director.three@business.dev')
                    ->where('hasValidPrivacyStatement', true)
                    ->where('existingRequests', [])
                )
                ->has('2', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('name', 'Director Two')
                    ->where('phone', '0400000002')
                    ->where('email', 'director.two@business.dev')
                    ->where('hasValidPrivacyStatement', false)
                    ->has('existingRequests.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->has('link')
                        ->has('createdAt')
                        ->where('statementPeriod', StatementPeriod::ThreeHundredAndSixtyFiveDays->value)
                        ->where('requestType', RequestType::Individual->value)
                        ->where('isRevoked', false)
                        ->where('isExpired', false)
                        ->where('isCompleted', false)
                        ->where('sentViaSms', false)
                        ->has('subjects', fn (AssertableJson $json) => $json
                            ->has('0', fn (AssertableJson $json) => $json
                                ->has('id')
                                ->where('name', 'Director Two')
                                ->where('type', RequestType::Individual->value)
                            )
                            ->has('1', fn (AssertableJson $json) => $json
                                ->has('id')
                                ->where('name', 'Director Three')
                                ->where('type', RequestType::Individual->value)
                            ))
                    )
                )
            );
    });
});

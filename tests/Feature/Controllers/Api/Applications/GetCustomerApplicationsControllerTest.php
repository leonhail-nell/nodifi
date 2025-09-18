<?php

declare(strict_types=1);

use App\Enums\Applications\ApplicationList;
use App\Enums\Applications\ProductType;
use App\Http\Controllers\Api\Application\GetCustomerApplicationsController;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetCustomerApplicationsController::class, function () {
    it('authorises the endpoint', function () {
        getJson(
            uri: route('api.v2.applications.customer.index'),
        )->assertUnauthorized();
    });

    it('returns application data for user attached to application', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $this->actor->applications()->attach($application);

        $response = getJson(
            uri: route('api.v2.applications.customer.index', [
                'type' => ApplicationList::Drafts->value,
            ]),
            headers: $this->authenticateAsActor(),
        )->assertOk();

        expect($response->json())
            ->toHaveCount(1);
    });

    it('filters commercial lending applications', function () {
        $this->actor = $this->resolveActor('admin');

        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $commercialApplication = Application::factory()->withLoan()->commercialLending()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $this->actor->applications()->attach([
            $application,
            $commercialApplication,
        ]);

        $response = getJson(
            uri: route('api.v2.applications.customer.index'),
            headers: $this->authenticateAsActor(),
        )->assertOk();

        expect($response->json())
            ->toHaveCount(1)
            ->{0}->id->toBe($application->id);
    });

    it('returns data in correct format for consumer loan', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->withLoan([
            'product_type' => ProductType::ConsumerLoan,
        ])->withPurchases([
            'kind_id' => Kinds\Purchase::insurance()->value,
            'description' => 'Policy Insurance Purchase',
            'purchase_price' => 3000.00,
            'is_financed' => true,
        ])->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $application->purchases()->save(
            $this->purchase = Purchase::factory()->motorVehicle()->create()
        );

        $this->actor->applications()->attach($application);

        $response = getJson(
            uri: route('api.v2.applications.customer.index'),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk();

        expect($response->json())
            ->{0}->id->toBe($application->id)
            ->{0}->guid->toBe($application->guid)
            ->{0}->loanDescription->toBe(
                $application->purchases->first()->formatted_description,
            )
            ->{0}->requiredLoanAmount->value->toBe('3000.00')
            ->{0}->productType->toBe($application->loan?->product_type?->value)
            ->{0}->formType->toBe($application->application_form_type?->value)
            ->{0}->name->toBe($application->name)
            ->{0}->locked->toBeBool()
            ->{0}->status->toBe($application->status?->value)
            ->{0}->createdAt->toBeString()
            ->{0}->updatedAt->toBeString();
    });

    it('returns data in correct format for secured loan', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->withLoan([
            'loan_type' => LoanType::unsecured(),
            'product_type' => ProductType::PersonalLoan,
            'personal_loan_reason' => PersonalLoanReason::homeImprovements()->value,
        ])->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $this->actor->applications()->attach($application);

        $response = getJson(
            uri: route('api.v2.applications.customer.index'),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk();

        expect($response->json())
            ->{0}->id->toBe($application->id)
            ->{0}->guid->toBe($application->guid)
            ->{0}->loanDescription->toBe(
                $application->loan->personal_loan_reason,
            )
            ->{0}->requiredLoanAmount->value->toBe('0.00')
            ->{0}->productType->toBe($application->loan?->product_type?->value)
            ->{0}->formType->toBe($application->application_form_type?->value)
            ->{0}->name->toBe($application->name)
            ->{0}->locked->toBeBool()
            ->{0}->status->toBe($application->status?->value)
            ->{0}->createdAt->toBeString()
            ->{0}->updatedAt->toBeString();
    });

    it('returns data in desc order', function () {
        $this->actor = $this->resolveActor('user');

        $this->travelTo(Date::now()->subDay(1));

        $applicationOne = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $this->travelBack();

        $applicationTwo = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $this->actor->applications()->attach([
            $applicationOne,
            $applicationTwo,
        ]);

        $response = getJson(
            uri: route('api.v2.applications.customer.index'),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk();

        expect($response->json())
            ->{0}->createdAt->toBe($applicationTwo->created_at->format('Y-m-d'))
            ->{1}->createdAt->toBe((string) $applicationOne->created_at->format('Y-m-d'));
    });

    it('returns data in correct format when fact find submitted', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()->withLoan([
            'product_type' => ProductType::ConsumerLoan,
        ])->withPurchases([
            'kind_id' => Kinds\Purchase::insurance()->value,
            'description' => 'Policy Insurance Purchase',
            'purchase_price' => 3000.00,
            'is_financed' => true,
        ])->create([
            'owner_user_id' => $this->actor->id,
            'fact_find_locked' => true,
        ]);

        $application->purchases()->save(
            $this->purchase = Purchase::factory()->motorVehicle()->create()
        );

        $this->actor->applications()->attach($application);

        $response = getJson(
            uri: route('api.v2.applications.customer.index'),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk();

        expect($response->json())
            ->{0}->id->toBe($application->id)
            ->{0}->guid->toBe($application->guid)
            ->{0}->loanDescription->toBe(
                $application->purchases->first()->formatted_description,
            )
            ->{0}->requiredLoanAmount->value->toBe('3000.00')
            ->{0}->productType->toBe($application->loan?->product_type?->value)
            ->{0}->formType->toBe($application->application_form_type?->value)
            ->{0}->name->toBe($application->name)
            ->{0}->locked->toBeTrue()
            ->{0}->status->toBe($application->status?->value)
            ->{0}->createdAt->toBeString()
            ->{0}->updatedAt->toBeString();
    });
});

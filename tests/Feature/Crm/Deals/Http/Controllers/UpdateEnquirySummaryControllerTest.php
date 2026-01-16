<?php

declare(strict_types=1);

use App\Crm\Deals\Http\Controllers\UpdateEnquirySummaryController;
use App\Enums\Leads;
use App\Enums\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    actingAs($this->broker);
});

describe(UpdateEnquirySummaryController::class, function () {
    it('updates lead purpose', function () {
        $application = Application::factory()
            ->has(Lead::factory())
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'leadPurpose' => Leads\Purpose::MotorVehicle->value,
            'numberOfAttempts' => 0,
        ])
            ->assertOk()
            ->assertJsonPath('leadPurpose', Leads\Purpose::MotorVehicle->value);

        expect($application->lead->fresh()->purpose)->toBe(Leads\Purpose::MotorVehicle);
    });

    it('updates enquiry amount', function () {
        $application = Application::factory()
            ->has(Lead::factory())
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'enquiryAmount' => '50000',
            'numberOfAttempts' => 0,
        ])
            ->assertOk()
            ->assertJsonPath('enquiryAmount.value', '50000.00');

        expect($application->lead->fresh()->purchase_1_purchase_price)->toBe(50000.0);
    });

    it('updates best time to contact', function () {
        $application = Application::factory()
            ->has(Lead::factory())
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'bestTimeToContact' => Leads\BestTimeToContact::Evening->value,
            'numberOfAttempts' => 0,
        ])
            ->assertOk()
            ->assertJsonPath('bestTimeToContact', Leads\BestTimeToContact::Evening->value);

        expect($application->lead->fresh()->best_time_to_contact)->toBe(Leads\BestTimeToContact::Evening);
    });

    it('updates number of attempts', function () {
        $application = Application::factory()
            ->has(Lead::factory())
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'numberOfAttempts' => 5,
        ])
            ->assertOk()
            ->assertJsonPath('numberOfAttempts', 5);

        expect($application->lead->fresh()->contact_attempts)->toBe(5);
    });

    it('updates loan type to secured', function () {
        $application = Application::factory()
            ->has(Lead::factory()->state(['loan_type' => LoanType::unsecured()->value]))
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'loanType' => ProductType::Secured->value,
            'numberOfAttempts' => 0,
        ])
            ->assertOk()
            ->assertJsonPath('loanType', ProductType::Secured->value);

        expect($application->lead->fresh()->loan_type)->toBe(LoanType::assetFinance()->value);
    });

    it('updates loan type to unsecured', function () {
        $application = Application::factory()
            ->has(Lead::factory()->state(['loan_type' => LoanType::assetFinance()->value]))
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'loanType' => ProductType::Unsecured->value,
            'numberOfAttempts' => 0,
        ])
            ->assertOk()
            ->assertJsonPath('loanType', ProductType::Unsecured->value);

        expect($application->lead->fresh()->loan_type)->toBe(LoanType::unsecured()->value);
    });

    it('validates number of attempts is required', function () {
        $application = Application::factory()
            ->has(Lead::factory())
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'leadPurpose' => Leads\Purpose::MotorVehicle->value,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['numberOfAttempts']);
    });

    it('validates invalid lead purpose', function () {
        $application = Application::factory()
            ->has(Lead::factory())
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'leadPurpose' => 'invalid-purpose',
            'numberOfAttempts' => 0,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['leadPurpose']);
    });

    it('allows null values for optional fields', function () {
        $application = Application::factory()
            ->has(Lead::factory()->state([
                'purpose' => Leads\Purpose::MotorVehicle,
                'best_time_to_contact' => Leads\BestTimeToContact::Morning,
            ]))
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'leadPurpose' => null,
            'enquiryAmount' => null,
            'bestTimeToContact' => null,
            'numberOfAttempts' => 0,
        ])
            ->assertOk();

        $lead = $application->lead->fresh();
        expect($lead->purpose)->toBeNull();
        expect($lead->best_time_to_contact)->toBeNull();
    });

    it('creates a lead if one does not exist', function () {
        $application = Application::factory()
            ->has(Loan::factory())
            ->create();

        expect($application->lead)->toBeNull();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'leadPurpose' => Leads\Purpose::MotorVehicle->value,
            'numberOfAttempts' => 3,
        ])
            ->assertOk()
            ->assertJsonPath('leadPurpose', Leads\Purpose::MotorVehicle->value)
            ->assertJsonPath('numberOfAttempts', 3);

        $application->refresh();
        expect($application->lead)->not->toBeNull();
        expect($application->lead->purpose)->toBe(Leads\Purpose::MotorVehicle);
        expect($application->lead->contact_attempts)->toBe(3);
    });

    it('updates loan_type when lead already has one', function () {
        $application = Application::factory()
            ->has(Lead::factory()->state(['loan_type' => LoanType::assetFinance()->value]))
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'loanType' => ProductType::Unsecured->value,
            'numberOfAttempts' => 5,
        ])
            ->assertOk()
            ->assertJsonPath('loanType', ProductType::Unsecured->value);

        expect($application->lead->fresh()->loan_type)->toBe(LoanType::unsecured()->value);
    });

    it('sets loan_type to null when null is provided', function () {
        $application = Application::factory()
            ->has(Lead::factory()->state(['loan_type' => LoanType::assetFinance()->value]))
            ->has(Loan::factory())
            ->create();

        patchJson(route('api.v2.deals.enquiry-summary.update', $application->guid), [
            'loanType' => null,
            'numberOfAttempts' => 3,
        ])
            ->assertOk()
            ->assertJsonPath('loanType', null);

        expect($application->lead->fresh()->loan_type)->toBeNull();
    });
});

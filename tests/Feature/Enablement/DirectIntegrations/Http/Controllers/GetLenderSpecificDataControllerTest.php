<?php

declare(strict_types=1);

use App\Actions\Applications\CommitToTerm;
use App\Enablement\ApplicationValidation\Data\Responses\MessageData;
use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Data\Responses\LenderSpecificData;
use App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer\PepperConsumerData;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enablement\DirectIntegrations\Http\Controllers\GetLenderSpecificDataController;
use App\Enablement\DirectIntegrations\LenderSpecifics\PepperConsumer;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Specification;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns lender-specific data', function () {
    $application = Application::factory()
        ->owned()
        ->withLoan([
            'actual_lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first()->id,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
        ])
        ->withPrimaryIndividualApplicant()
        ->create();

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.lender-specific-data', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'data' => [
                'form' => LenderSpecificForm::PepperConsumer->value,
            ],
            'validation' => [],
        ]);
});

it('returns specification messages when supported', function () {
    app()->bind(Application::class, fn () => Application::factory()->consumerIndividual()->create());

    app()->bind(LenderSpecifics::class, fn () => new class() extends PepperConsumer
    {
        public function __construct()
        {
            parent::__construct(app(CommitToTerm::class));
        }

        public function specification(Application $application): ?Contracts\Specification
        {
            return new class() extends Specification
            {
                public function run(): array
                {
                    return [new SpecificationMessage('', '', '')];
                }
            };
        }
    });

    expect(app()->call(GetLenderSpecificDataController::class))
        ->toBeInstanceOf(LenderSpecificData::class)
        ->data->toBeInstanceOf(PepperConsumerData::class)
        ->validation->toHaveCount(1)
        ->validation->{0}->toBeInstanceOf(MessageData::class);
});

it('returns no specification messages when not supported', function () {
    app()->bind(Application::class, fn () => Application::factory()->consumerIndividual()->create());

    app()->bind(LenderSpecifics::class, fn () => new class() extends PepperConsumer
    {
        public function __construct()
        {
            parent::__construct(app(CommitToTerm::class));
        }

        public function specification(Application $application): ?Contracts\Specification
        {
            return null;
        }
    });

    expect(app()->call(GetLenderSpecificDataController::class))
        ->toBeInstanceOf(LenderSpecificData::class)
        ->data->toBeInstanceOf(PepperConsumerData::class)
        ->validation->toHaveCount(0);
});

it('fails for a lender that does not support lender-specific data', function () {
    config(['direct-integrations.supported_lenders' => [
        LenderSlug::Westpac->value => [
            LenderFeature::ConsumerSecured,
        ],
        LenderSlug::Pepper->value => [
            LenderFeature::ConsumerSecured,
        ],
    ]]);

    $application = Application::factory()
        ->owned()
        ->withLoan([
            'actual_lender_id' => Lender::whereSlug(LenderSlug::Westpac)->first()->id,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
        ])
        ->withPrimaryIndividualApplicant()
        ->create();

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.lender-specific-data', [
        'application' => $application->guid,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'application',
        ]);
});

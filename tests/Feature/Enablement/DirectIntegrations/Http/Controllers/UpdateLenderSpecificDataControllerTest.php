<?php

declare(strict_types=1);

use App\Actions\Applications\CommitToTerm;
use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Http\Controllers\UpdateLenderSpecificDataController;
use App\Enablement\DirectIntegrations\LenderSpecifics\PepperConsumer;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('updates the expected lender-specific data', function () {
    $application = Application::factory()
        ->owned()
        ->withLoan([
            'actual_lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first()->id,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
        ])
        ->create();

    app()->bind(LenderSpecifics::class, fn () => new class() extends PepperConsumer
    {
        public function __construct()
        {
            parent::__construct(app(CommitToTerm::class));
        }

        public function rules(): array
        {
            return [];
        }

        public function save(Request $request, Application $application): void
        {
            $application->update([
                'notes' => 'saved',
            ]);
        }
    });

    app()->bind(Application::class, fn () => $application);

    expect(app()->call(UpdateLenderSpecificDataController::class))
        ->toBeInstanceOf(Response::class)
        ->getStatusCode()->toBe(Response::HTTP_NO_CONTENT);

    expect($application->refresh()->notes)->toBe('saved');
});

it('runs validations on the request', function () {
    $application = Application::factory()
        ->owned()
        ->withLoan([
            'actual_lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first()->id,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
        ])
        ->create([
            'notes' => 'not saved',
        ]);

    app()->bind(LenderSpecifics::class, fn () => new class() extends PepperConsumer
    {
        public function __construct()
        {
            parent::__construct(app(CommitToTerm::class));
        }

        public function rules(): array
        {
            return [
                'property' => [
                    'required',
                ],
            ];
        }

        public function save(Request $request, Application $application): void
        {
            $application->update([
                'notes' => 'saved',
            ]);
        }
    });

    app()->bind(Application::class, fn () => $application);

    expect(fn () => app()->call(UpdateLenderSpecificDataController::class))
        ->toThrow(ValidationException::class);

    expect($application->refresh()->notes)->toBe('not saved');
});

it('fails when the application does not support lender-specific data', function () {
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
        ->create();

    actingAs($application->owner);

    postJson(route('api.v2.applications.enablement.direct-integrations.lender-specific-data.update', [
        'application' => $application->guid,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'application',
        ]);
});

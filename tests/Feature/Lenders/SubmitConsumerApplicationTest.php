<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\Requests as FinanceOneRequests;
use App\Lenders\Integrations\Macquarie\Requests as MacquarieRequests;
use App\Lenders\Integrations\MoneyPlace\Requests as MoneyPlaceRequests;
use App\Lenders\Integrations\Pepper\Requests\Consumer as PepperRequests;
use App\Lenders\Integrations\Plenti\Requests as PlentiRequests;
use App\Lenders\Integrations\Wisr\Requests as WisrRequests;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Services\LenderSubmitService;
use Database\Seeders\Tests\Applications\Consumer\FinanceOneSeeder;
use Database\Seeders\Tests\Applications\Consumer\MacquarieSeeder;
use Database\Seeders\Tests\Applications\Consumer\MoneyPlaceSeeder;
use Database\Seeders\Tests\Applications\Consumer\PepperSeeder;
use Database\Seeders\Tests\Applications\Consumer\PlentiSeeder;
use Database\Seeders\Tests\Applications\Consumer\SocietyOneSeeder;
use Database\Seeders\Tests\Applications\Consumer\WisrSeeder;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group(
    'Slow',
    'Lenders',
    'Lenders-FinanceOne',
    'Lenders-Macquarie',
    'Lenders-Money3',
    'Lenders-MoneyPlace',
    'Lenders-Pepper',
    'Lenders-SocietyOne',
    'Lenders-Wisr',
    'SubmitApplication',
    'SubmitApplicationRequests',
);

/**
 * These tests should NOT hit lender sandbox environments.
 */
beforeEach(function () {
    $this->seed(WisrSeeder::class);
    $this->seed(PepperSeeder::class);
    $this->seed(MacquarieSeeder::class);
    $this->seed(FinanceOneSeeder::class);
    $this->seed(MoneyPlaceSeeder::class);
    $this->seed(PlentiSeeder::class);
    $this->seed(SocietyOneSeeder::class);

    Storage::fake();
});

/**
 * @param  (callable(): \App\Nodifi\Enum\Values\ApplicationTarget)  $target
 */
it('submits a consumer application', function (
    string $applicationGuid,
    string $connectorTypeSlug,
    callable $target,
    array $fixture,
    ?string $fileName = null,
) {
    Saloon::fake($fixture);

    $application = Application::firstWhere('guid', $applicationGuid);

    $isDirectSubmission = $target()->equals(ApplicationTarget::lender());

    // When submitting to lender, we need to use the application owner's credentials.
    // If submitting to assister, we need to use the credit officer's credentials.
    // Removing the alternate ensures the correct owner details are being used.
    $application->forceFill([
        'target' => $target(),
        'owner_user_id' => $isDirectSubmission ? $application->owner_user_id : null,
        'credit_officer_user_id' => $isDirectSubmission ? null : $application->owner_user_id,
    ])->save();

    $application->lenderSubmissions()->delete();

    if ($fileName) {
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create("{$fileName}.pdf", $fileName), "{$fileName}.pdf");
    }

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = $request;

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $response = (string) ($service->responseData['message'] ?? '');

    // Check the message to determine success/failure
    $this->assertNotEquals('Lender Submission Failed', $response);

    /** @var \App\Models\Application\LenderSubmission */
    $submission = $application->lenderSubmissions()->latest()->first();

    // The submission is recorded in the DB.
    tap($application->fresh(), function (Application $application) use ($isDirectSubmission, $connectorTypeSlug, $submission) {
        // Application status is only updated for lender-direct submissions
        if ($isDirectSubmission) {
            EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::submittedToLender(), $application->stage);
        }

        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);

        $this->assertNotNull($application->submitted_to_lender_date);

        // When application target is is assister, we need to look at the credit officer's credentials
        $owner = $isDirectSubmission ? 'owner' : 'creditOfficer';

        // Ensure that we have recorded the correct connector against the lender submission
        $this->assertSame(
            $application->{$owner}->ownedConnectors->first(
                fn (Connector $connector) => $connector->type->slug === $connectorTypeSlug
            )->id,
            $submission->connector_id
        );
    });

    $this->assertNotEmpty(Storage::files("traces/{$submission->external_identifier}/"));
})->with('consumerLenderProvider');

it('fails with invalid request', function (string $applicationGuid, string $validationError) {
    $application = Application::firstWhere('guid', $applicationGuid);
    $application->lenderSubmissions()->delete();
    $application->getPrimaryPerson()->update([
        'first_name' => '',
    ]);

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = $request;

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    try {
        $service->run();
        $this->fail('Expected ValidationException');
    } catch (ValidationException $e) {
        expect($e->errors())->toHaveKey($validationError);
    }

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        $this->assertNotEquals(LenderSubmissionStatus::lenderSubmissionSuccessful(), $application->lenderSubmissions->last()->status);
        $this->assertNull($application->submitted_to_lender_date);
    });
})->with('invalidConsumerLenderProvider');

/**
 * @param  (callable(): \App\Nodifi\Enum\Values\ApplicationTarget)  $target
 */
it('fails and save failure message when sent with invalid request', function (
    string $applicationGuid,
    array $fixture,
    array $expectedExternalData,
) {
    $application = Application::firstWhere('guid', $applicationGuid);
    $application->lenderSubmissions()->delete();

    Saloon::fake($fixture);

    $admin = $this->resolveActor('admin');
    Passport::actingAs($admin);

    $request = Request::create('/');
    $request->setUserResolver(fn () => $admin);

    LenderSubmitService::$routeName = 'lender-submit';
    LenderSubmitService::$request = $request;

    $service = new LenderSubmitService([
        'data' => [
            'application' => $application->guid,
        ],
    ], false);

    $service->run();

    $this->assertSame(200, $service->responseStatus);
    $response = (string) ($service->responseData['message'] ?? '');

    expect($response)->toBe('Lender Submission Failed');

    tap($application->fresh(), function (Application $application) use ($expectedExternalData) {
        EnumAssertions::assertSameEnum(ApplicationTarget::lender(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::new(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::new(), $application->stage);
        EnumAssertions::assertSameEnum(LenderSubmissionStatus::lenderSubmissionFailed(), $application->lenderSubmissions->last()->status);
        expect($application->submitted_to_lender_date)->toBeNull();
        expect($application->lenderSubmission->external_data)
            ->toEqualCanonicalizing($expectedExternalData);
    });
})->with('errorResponseConsumerLenderProvider');

dataset('consumerLenderProvider', function () {
    yield 'Wisr Secured - Direct - Owner' => [
        WisrSeeder::APPLICATION_SECURED_WISR,
        ConnectorType::WISR,
        fn () => ApplicationTarget::lender(),
        [
            WisrRequests\RequestRateEstimateRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-owner-request-rate-estimate'),
            WisrRequests\CheckRateEstimateStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-owner-rate-estimate-status'),
            WisrRequests\DraftLoanApplicationRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-owner-draft-loan-application'),
            WisrRequests\CheckLoanApplicationStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-owner-check-loan-application-status'),
            WisrRequests\SubmitLoanApplicationRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-owner-submit-loan-application'),
            WisrRequests\CheckLoanApplicationStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-owner-check-loan-application-status'),
        ],
    ];

    yield 'Wisr Secured - Assister - Credit Officer' => [
        WisrSeeder::APPLICATION_SECURED_WISR,
        ConnectorType::WISR,
        fn () => ApplicationTarget::assister(),
        [
            WisrRequests\RequestRateEstimateRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-assister-request-rate-estimate'),
            WisrRequests\CheckRateEstimateStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-assister-rate-estimate-status'),
            WisrRequests\DraftLoanApplicationRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-assister-draft-loan-application'),
            WisrRequests\CheckLoanApplicationStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-assister-check-loan-application-status'),
            WisrRequests\SubmitLoanApplicationRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-assister-submit-loan-application'),
            WisrRequests\CheckLoanApplicationStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-assister-check-loan-application-status'),
        ],
    ];

    yield 'Wisr Unsecured - Direct - Owner' => [
        WisrSeeder::APPLICATION_UNSECURED_WISR,
        ConnectorType::WISR,
        fn () => ApplicationTarget::lender(),
        [
            WisrRequests\RequestRateEstimateRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-owner-request-rate-estimate'),
            WisrRequests\CheckRateEstimateStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-owner-rate-estimate-status'),
            WisrRequests\DraftLoanApplicationRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-owner-draft-loan-application'),
            WisrRequests\CheckLoanApplicationStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-owner-check-loan-application-status'),
            WisrRequests\SubmitLoanApplicationRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-owner-submit-loan-application'),
            WisrRequests\CheckLoanApplicationStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-owner-check-loan-application-status'),
        ],
    ];

    yield 'Wisr Unsecured - Assister - Credit Officer' => [
        WisrSeeder::APPLICATION_UNSECURED_WISR,
        ConnectorType::WISR,
        fn () => ApplicationTarget::assister(),
        [
            WisrRequests\RequestRateEstimateRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-assister-request-rate-estimate'),
            WisrRequests\CheckRateEstimateStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-assister-rate-estimate-status'),
            WisrRequests\DraftLoanApplicationRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-assister-draft-loan-application'),
            WisrRequests\CheckLoanApplicationStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-assister-check-loan-application-status'),
            WisrRequests\SubmitLoanApplicationRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-assister-submit-loan-application'),
            WisrRequests\CheckLoanApplicationStatusRequest::class => MockResponse::fixture('lenders/wisr/consumer/unsecured-assister-check-loan-application-status'),
        ],
    ];

    yield 'Pepper Consumer Secured - Direct - Owner' => [
        SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PEPPER,
        ConnectorType::PEPPER,
        fn () => ApplicationTarget::lender(),
        [
            PepperRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/pepper/consumer/secured-owner-submit-application'),
        ],
    ];

    yield 'Pepper Consumer Secured - Assister - Credit Officer' => [
        PepperSeeder::APPLICATION_SECURED_PEPPER,
        ConnectorType::PEPPER,
        fn () => ApplicationTarget::assister(),
        [
            PepperRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/pepper/consumer/secured-assister-submit-application'),
        ],
    ];

    yield 'Macquarie Consumer - Direct - Owner' => [
        MacquarieSeeder::APPLICATION_SECURED_MACQUARIE,
        ConnectorType::MACQUARIE,
        fn () => ApplicationTarget::lender(),
        [
            MacquarieRequests\AuthenticateRequest::class => MockResponse::fixture('lenders/macquarie/consumer/secured-owner-authenticate-request'),
            MacquarieRequests\SubmitQuoteRequest::class => MockResponse::fixture('lenders/macquarie/consumer/secured-owner-submit-quote'),
            MacquarieRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/macquarie/consumer/secured-owner-submit-application-request'),
        ],
    ];

    yield 'Macquarie Consumer - Assister - Credit Officer' => [
        MacquarieSeeder::APPLICATION_SECURED_MACQUARIE,
        ConnectorType::MACQUARIE,
        fn () => ApplicationTarget::assister(),
        [
            MacquarieRequests\AuthenticateRequest::class => MockResponse::fixture('lenders/macquarie/consumer/secured-assister-authenticate-request'),
            MacquarieRequests\SubmitQuoteRequest::class => MockResponse::fixture('lenders/macquarie/consumer/secured-assister-submit-quote'),
            MacquarieRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/macquarie/consumer/secured-assister-submit-application-request'),
        ],
    ];

    yield 'Plenti Secured - Direct - Owner' => [
        PlentiSeeder::APPLICATION_SECURED_PLENTI,
        ConnectorType::PLENTI_SECURED,
        fn () => ApplicationTarget::lender(),
        [
            PlentiRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/plenti/consumer/secured-owner-submit-application-request'),
        ],
    ];

    yield 'Plenti Secured - Assister - Credit Officer' => [
        PlentiSeeder::APPLICATION_SECURED_PLENTI,
        ConnectorType::PLENTI_SECURED,
        fn () => ApplicationTarget::assister(),
        [
            PlentiRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/plenti/consumer/secured-assister-submit-application-request'),
        ],
    ];

    yield 'Plenti Unsecured - Direct - Owner' => [
        PlentiSeeder::APPLICATION_UNSECURED_PLENTI,
        ConnectorType::PLENTI_UNSECURED,
        fn () => ApplicationTarget::lender(),
        [
            PlentiRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/plenti/consumer/unsecured-owner-submit-application-request'),
        ],
    ];

    yield 'Plenti Unsecured - Assister - Credit Officer' => [
        PlentiSeeder::APPLICATION_UNSECURED_PLENTI,
        ConnectorType::PLENTI_UNSECURED,
        fn () => ApplicationTarget::assister(),
        [
            PlentiRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/plenti/consumer/unsecured-assister-submit-application-request'),
        ],
    ];

    yield 'Finance One Secured - Direct - Owner' => [
        FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE,
        ConnectorType::FINANCE_ONE,
        fn () => ApplicationTarget::lender(),
        [
            FinanceOneRequests\SubmitDocumentRequest::class => MockResponse::fixture('lenders/finance-one/consumer/secured-owner-submit-document-request'),
            FinanceOneRequests\Consumer\SubmitApplicationRequest::class => MockResponse::fixture('lenders/finance-one/consumer/secured-owner-submit-application-request'),
        ],
        'finance-one_privacy_consent',
    ];

    yield 'Finance One Secured - Assister - Credit Officer' => [
        FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE,
        ConnectorType::FINANCE_ONE,
        fn () => ApplicationTarget::assister(),
        [
            FinanceOneRequests\SubmitDocumentRequest::class => MockResponse::fixture('lenders/finance-one/consumer/secured-assister-submit-document-request'),
            FinanceOneRequests\Consumer\SubmitApplicationRequest::class => MockResponse::fixture('lenders/finance-one/consumer/secured-assister-submit-application-request'),
        ],
        'finance-one_privacy_consent',
    ];

    /*
     * 2023-12-06 MD MoneyPlace currently sees fit to return a 500 for UpdateEstimateOfferApplication
     */
    /*    yield 'Money Place Unsecured - Direct - Owner' => [
    *        MoneyPlaceSeeder::APPLICATION_UNSECURED_MONEY_PLACE,
    *        ConnectorType::MONEY_PLACE,
    *        fn () => ApplicationTarget::lender(),
    *        [
    *            MoneyPlaceRequests\SubmitQuoteRequest::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-owner-submit-quote-request'),
    *            MoneyPlaceRequests\EstimateOfferApplication::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-owner-estimate-offer-application'),
    *            MoneyPlaceRequests\UpdateEstimateOfferApplication::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-owner-update-estimate-offer-application'),
    *            MoneyPlaceRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-owner-submit-application-request'),
    *        ],
    *    ];
    *
    *    yield 'Money Place Unsecured - Assister - Credit Officer' => [
    *        MoneyPlaceSeeder::APPLICATION_UNSECURED_MONEY_PLACE,
    *        ConnectorType::MONEY_PLACE,
    *        fn () => ApplicationTarget::assister(),
    *        [
    *            MoneyPlaceRequests\SubmitQuoteRequest::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-assister-submit-quote-request'),
    *            MoneyPlaceRequests\EstimateOfferApplication::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-assister-estimate-offer-application'),
    *            MoneyPlaceRequests\UpdateEstimateOfferApplication::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-assister-update-estimate-offer-application'),
    *            MoneyPlaceRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-assister-submit-application-request'),
    *        ],
    *    ];
    */
});

dataset('invalidConsumerLenderProvider', function () {
    yield 'Society One Unsecured' => [
        SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE,
        'firstName',
    ];

    yield 'Wisr Secured' => [
        WisrSeeder::APPLICATION_SECURED_WISR,
        'firstName',
    ];

    yield 'Wisr Unsecured' => [
        WisrSeeder::APPLICATION_UNSECURED_WISR,
        'firstName',
    ];

    yield 'Plenti Unsecured' => [
        PlentiSeeder::APPLICATION_UNSECURED_PLENTI,
        'firstName',
    ];

    yield 'Plenti Secured' => [
        PlentiSeeder::APPLICATION_SECURED_PLENTI,
        'firstName',
    ];
});

dataset('errorResponseConsumerLenderProvider', function () {
    yield 'Wisr' => [
        WisrSeeder::APPLICATION_SECURED_WISR,
        [
            WisrRequests\RequestRateEstimateRequest::class => MockResponse::fixture('lenders/wisr/consumer/secured-error-request-rate-estimate'),
        ],
        [
            'errors' => [
                'loanAmount' => [
                    "'Loan Amount' must be between 5000 and 62000. You entered 1800.",
                ],
            ],
            'reason' => 'Unable to submit Wisr application',
            'message' => 'Unable to start Wisr rate estimate: `400` - ',
        ],
    ];

    yield 'Pepper' => [
        SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PEPPER,
        [
            PepperRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/pepper/consumer/secured-error-submit-application'),
        ],
        [
            'reason' => 'Lender submission request failed',
            'status' => 400,
            'headers' => [],
            'response' => [
                'errorCode' => 'INVALID_REQUEST',
                'requestId' => 'd8d3aaf0-fa21-11ef-a143-022ea37caec5',
                'errorMessage' => 'Error validating JSON. Error: This loan term is outside of the allowable parameters.',
            ],
        ],
    ];

    yield 'Plenti' => [
        PlentiSeeder::APPLICATION_SECURED_PLENTI,
        [
            PlentiRequests\SubmitApplicationRequest::class => MockResponse::fixture('lenders/plenti/consumer/secured-error-submit-application-request'),
        ],
        [
            'reason' => 'Lender submission request failed',
            'status' => 400,
            'headers' => [],
            'response' => [
                'Id' => '00000000-0000-0000-0000-000000000000',
                'Type' => 0,
                'Errors' => [
                    '$.bank.accountNumber' => 'A valid account number is required',
                    '$.bank.bsb.inputString' => 'A valid BSB is required',
                ],
                '_links' => [
                    [
                        'Rel' => '',
                        'Href' => '/application/00000000-0000-0000-0000-000000000000',
                    ],
                ],
                'IsCompleted' => false,
            ],
        ],
    ];

    yield 'Finance One' => [
        FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE,
        [
            FinanceOneRequests\SubmitDocumentRequest::class => MockResponse::fixture('lenders/finance-one/consumer/secured-owner-submit-document-request'),
            FinanceOneRequests\Consumer\SubmitApplicationRequest::class => MockResponse::fixture('lenders/finance-one/consumer/secured-error-submit-application-request'),
        ],
        [
            'reason' => 'Lender submission request failed',
            'status' => 400,
            'headers' => [],
            'response' => [
                'errors' => [
                    'applicants' => [
                        [
                            'errors' => [
                                [
                                    'errorCode' => 'C001',
                                    'errorType' => 'Complex',
                                    'errorMessage' => "Applicant/Guarantor has provided a current employment of type 'benefit_family_tax', but has not provided an income with a matching type",
                                ],
                            ],
                        ],
                    ],
                    'application' => [],
                ],
                'message' => 'Complex validation of submitted application failed.',
            ],
        ],
    ];

    yield 'Money Place' => [
        MoneyPlaceSeeder::APPLICATION_UNSECURED_MONEY_PLACE,
        [
            MoneyPlaceRequests\SubmitQuoteRequest::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-owner-submit-quote-request'),
            MoneyPlaceRequests\EstimateOfferApplication::class => MockResponse::fixture('lenders/money-place/consumer/unsecured-error-estimate-offer-application'),
        ],
        [
            'errors' => [
                'term' => [
                    'Please loan duration.',
                ],
                'licence_number' => [
                    'Please use a test licence number.',
                ],
            ],
            'reason' => 'Unable to submit Money Place application',
            'message' => 'Unable to estimate Money Place offer: `400` - Status not provided ',
        ],
    ];
});

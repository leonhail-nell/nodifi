<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\Pepper\Specifications\PepperConsumerSpecification;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can support applications', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Capital)->id,
    ]);

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeTrue();

    expect((new SupportedDirectIntegration(LenderSlug::Westpac, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeFalse();

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::CommercialSecured))->isSupportedBy($application))
        ->toBeFalse();
});

it('can support blank applications', function () {
    $application = Application::factory()->create();

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeFalse();
});

it('returns specifications', function () {
    $application = Application::factory()->create();

    expect((new SupportedDirectIntegration(LenderSlug::Pepper, LenderFeature::ConsumerSecured))->specification($application))
        ->toBeInstanceOf(PepperConsumerSpecification::class);
});

it('returns null when no specification is found', function () {
    $application = Application::factory()->create();

    expect((new SupportedDirectIntegration(LenderSlug::Other, LenderFeature::ConsumerSecured))->specification($application))
        ->toBeNull();
});

it('resolves credentials for pepper', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($user = User::factory()->create())
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    $user->ownedConnectors()->save(Connector::factory()
        ->active()
        ->pepperConsumer()
        ->make()
    );

    $otherUser = User::factory()->create();

    $otherUser->ownedConnectors()->save(Connector::factory()
        ->active()
        ->pepperConsumer()
        ->make()
    );

    expect((new SupportedDirectIntegration(LenderSlug::Pepper, LenderFeature::ConsumerSecured))->credentials($application))
        ->toBeInstanceOf(Credentials::class);

    expect((new SupportedDirectIntegration(LenderSlug::Pepper, LenderFeature::ConsumerSecured))->credentials($application, $otherUser))
        ->toBeInstanceOf(Credentials::class);
});

it('resolves credentials for westpac', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($user = User::factory()->create())
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Westpac)->id,
        'finance_for_business_purposes' => YesNo::Yes->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    $user->ownedConnectors()->save(Connector::factory()
        ->active()
        ->westpac()
        ->make()
    );

    $otherUser = User::factory()->create();

    $otherUser->ownedConnectors()->save(Connector::factory()
        ->active()
        ->westpac()
        ->make()
    );

    expect((new SupportedDirectIntegration(LenderSlug::Westpac, LenderFeature::CommercialSecured))->credentials($application))
        ->toBeInstanceOf(Credentials::class);

    expect((new SupportedDirectIntegration(LenderSlug::Westpac, LenderFeature::CommercialSecured))->credentials($application, $otherUser))
        ->toBeInstanceOf(Credentials::class);

    $user->ownedConnectors()->delete();

    expect(fn () => new SupportedDirectIntegration(LenderSlug::Westpac, LenderFeature::CommercialSecured)->credentials($application))
        ->toThrow(CredentialsException::class);

    expect((new SupportedDirectIntegration(LenderSlug::Westpac, LenderFeature::CommercialSecured))->credentials($application, $otherUser))
        ->toBeInstanceOf(Credentials::class);
});

it('resolves credentials for capital', function () {
    $application = Application::factory()
        ->withLoan()
        ->owned($user = User::factory()->create())
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Capital)->id,
        'finance_for_business_purposes' => YesNo::Yes->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    $user->ownedConnectors()->save(Connector::factory()
        ->active()
        ->capital()
        ->make()
    );

    $otherUser = User::factory()->create();

    $otherUser->ownedConnectors()->save(Connector::factory()
        ->active()
        ->capital()
        ->make()
    );

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::CommercialSecured))->credentials($application))
        ->toBeInstanceOf(Credentials::class);

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::CommercialSecured))->credentials($application, $otherUser))
        ->toBeInstanceOf(Credentials::class);

    $user->ownedConnectors()->delete();

    expect(fn () => new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::CommercialSecured)->credentials($application))
        ->toThrow(CredentialsException::class);

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::CommercialSecured))->credentials($application, $otherUser))
        ->toBeInstanceOf(Credentials::class);
});

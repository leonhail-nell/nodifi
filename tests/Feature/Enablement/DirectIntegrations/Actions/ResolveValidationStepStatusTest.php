<?php

declare(strict_types=1);
use App\Enablement\DirectIntegrations\Actions\ResolveValidationStepStatus;
use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\PrivacyDisclosure;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Services;
use App\Nodifi\Support\Specifications\Specification;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns invalid when there are field errors', function () {
    app()->bind(SupportedDirectIntegration::class, fn () => new SupportedDirectIntegration(
        LenderSlug::Pepper,
        LenderFeature::ConsumerSecured
    ));

    app(Services\Specification::class)
        ->fake()
        ->alwaysFail()
        ->withMessages(
            new SpecificationMessage(Specification::class, 'Test Specification', 'This is the message.'),
        );

    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    expect(app(ResolveValidationStepStatus::class)->__invoke($application))->toBe(DirectIntegrationStepStatus::Invalid);
});

it('returns valid status when privacy is signed', function () {
    app()->bind(SupportedDirectIntegration::class, fn () => new SupportedDirectIntegration(
        LenderSlug::Pepper,
        LenderFeature::ConsumerSecured
    ));

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    expect(app(ResolveValidationStepStatus::class)->__invoke($application))->toBe(DirectIntegrationStepStatus::Valid);
});

it('returns invalid status when privacy is not signed', function () {
    app()->bind(SupportedDirectIntegration::class, fn () => new SupportedDirectIntegration(
        LenderSlug::Pepper,
        LenderFeature::ConsumerSecured
    ));

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->make()
    );

    expect(app(ResolveValidationStepStatus::class)->__invoke($application))->toBe(DirectIntegrationStepStatus::Invalid);
});

it('returns valid status when bid is signed', function () {
    app()->bind(SupportedDirectIntegration::class, fn () => new SupportedDirectIntegration(
        LenderSlug::Pepper,
        LenderFeature::ConsumerSecured
    ));

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    $application = Application::factory()
        ->consumerIndividual()
        ->withBid([
            'document_signed_at' => Date::now(),
        ])
        ->owned()
        ->create();

    $application->loan_writer->userSetting->update([
        'bid' => 1,
    ]);

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    expect(app(ResolveValidationStepStatus::class)->__invoke($application))->toBe(DirectIntegrationStepStatus::Valid);
});

it('returns invalid status when bid is not signed', function () {
    app()->bind(SupportedDirectIntegration::class, fn () => new SupportedDirectIntegration(
        LenderSlug::Pepper,
        LenderFeature::ConsumerSecured
    ));

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    $application = Application::factory()
        ->consumerIndividual()
        ->withBid([
            'document_signed_at' => null,
        ])
        ->owned()
        ->create();

    $application->loan_writer->userSetting->update([
        'bid' => 1,
    ]);

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    expect(app(ResolveValidationStepStatus::class)->__invoke($application))->toBe(DirectIntegrationStepStatus::Invalid);
});
